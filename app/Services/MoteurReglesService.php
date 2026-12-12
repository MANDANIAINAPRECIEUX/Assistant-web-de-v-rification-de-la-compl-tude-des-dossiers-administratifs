<?php

namespace App\Services;

use App\Models\Demarche;
use App\Models\Piece;
use App\Models\Question;
use App\Models\Regle;
use Illuminate\Support\Collection;

class MoteurReglesService
{
    /**
     * Évalue si une collection de règles est satisfaite par les réponses fournies.
     * - Sans règle : toujours vrai.
     * - Règles dans un même `groupe` : ET logique.
     * - Groupes distincts : OU logique.
     *
     * @param Collection<int, Regle>|array $regles
     * @param array<int|string, string|null> $reponses Indexées par question_id ou question.code
     */
    public function matchesConditions(Collection|array $regles, array $reponses): bool
    {
        $regles = $regles instanceof Collection ? $regles : collect($regles);

        if ($regles->isEmpty()) {
            return true;
        }

        $groupes = $regles->groupBy(fn (Regle $r) => $r->groupe ?? 1);

        foreach ($groupes as $reglesDuGroupe) {
            $groupeValide = true;

            foreach ($reglesDuGroupe as $regle) {
                if (!$this->evalSingleRule($regle, $reponses)) {
                    $groupeValide = false;
                    break;
                }
            }

            if ($groupeValide) {
                return true;
            }
        }

        return false;
    }

    /**
     * Évalue une règle unitaire ('egal' ou 'different').
     */
    private function evalSingleRule(Regle $regle, array $reponses): bool
    {
        $sourceId = $regle->question_source_id;
        $val = null;

        if ($sourceId !== null && array_key_exists($sourceId, $reponses)) {
            $val = $reponses[$sourceId];
        } elseif ($sourceId !== null && array_key_exists((string) $sourceId, $reponses)) {
            $val = $reponses[(string) $sourceId];
        } elseif ($regle->relationLoaded('questionSource') && $regle->questionSource) {
            $code = $regle->questionSource->code;
            if (array_key_exists($code, $reponses)) {
                $val = $reponses[$code];
            }
        } elseif ($sourceId !== null) {
            $source = $regle->questionSource;
            if ($source && array_key_exists($source->code, $reponses)) {
                $val = $reponses[$source->code];
            }
        }

        $valeurAttendue = (string) $regle->valeur;
        $valeurReponse = $val === null ? null : (string) $val;

        return match ($regle->operateur) {
            'different' => $valeurReponse !== null && $valeurReponse !== $valeurAttendue,
            default     => $valeurReponse === $valeurAttendue, // 'egal'
        };
    }

    /**
     * Retourne les questions visibles pour une démarche selon les réponses courantes.
     *
     * @return Collection<int, Question>
     */
    public function visibleQuestions(Demarche $demarche, array $reponses = []): Collection
    {
        $demarche->loadMissing([
            'questions.options',
            'questions.regles.questionSource',
        ]);

        return $demarche->questions
            ->filter(fn (Question $q) => $this->matchesConditions($q->regles, $reponses))
            ->values();
    }

    /**
     * Nettoie les réponses pour ne conserver que celles des questions visibles
     * avec une option valide.
     */
    public function cleanAnswers(Demarche $demarche, array $reponses): array
    {
        $demarche->loadMissing([
            'questions.options',
            'questions.regles.questionSource',
        ]);

        $visible = $this->visibleQuestions($demarche, $reponses);
        $out = [];

        foreach ($visible as $question) {
            $val = $reponses[$question->id] ?? ($reponses[$question->code] ?? null);
            if ($val !== null && $question->options->contains('valeur', (string) $val)) {
                $out[$question->id] = (string) $val;
            }
        }

        return $out;
    }

    /**
     * Vérifie si toutes les questions visibles ont une réponse valide.
     */
    public function isSituationComplete(Demarche $demarche, array $reponses): bool
    {
        $visible = $this->visibleQuestions($demarche, $reponses);

        foreach ($visible as $question) {
            $val = $reponses[$question->id] ?? ($reponses[$question->code] ?? null);
            if ($val === null || !$question->options->contains('valeur', (string) $val)) {
                return false;
            }
        }

        return true;
    }

    /**
     * Retourne les pièces applicables pour une démarche et un jeu de réponses.
     *
     * @return Collection<int, Piece>
     */
    public function getRequiredPieces(Demarche $demarche, array $reponses = []): Collection
    {
        $demarche->loadMissing([
            'pieces.categorie',
            'pieces.controles',
            'pieces.regles.questionSource',
        ]);

        return $demarche->pieces
            ->filter(fn (Piece $p) => $this->matchesConditions($p->regles, $reponses))
            ->values();
    }

    /**
     * Calcule le statut d'une pièce : 'manquante', 'a-verifier' ou 'conforme'.
     */
    public function pieceStatus(Piece $piece, array $checkedPieceIds, array $checkedControleIds): string
    {
        $pieceMap = array_flip(array_map('intval', $checkedPieceIds));
        if (!isset($pieceMap[(int) $piece->id])) {
            return 'manquante';
        }

        $piece->loadMissing('controles');
        $controlesMap = array_flip(array_map('intval', $checkedControleIds));

        foreach ($piece->controles as $controle) {
            if (!isset($controlesMap[(int) $controle->id])) {
                return 'a-verifier';
            }
        }

        return 'conforme';
    }

    /**
     * Calcule la complétude globale d'un dossier sur les pièces obligatoires.
     *
     * @param Collection<int, Piece>|array $pieces
     * @param array<int> $checkedPieceIds
     * @param array<int> $checkedControleIds
     * @return array{
     *     total: int,
     *     conformes: int,
     *     a_verifier: Collection<int, Piece>,
     *     manquantes: Collection<int, Piece>,
     *     percent: int,
     *     complete: bool
     * }
     */
    public function computeCompleteness(Collection|array $pieces, array $checkedPieceIds, array $checkedControleIds): array
    {
        $pieces = $pieces instanceof Collection ? $pieces : collect($pieces);
        $required = $pieces->filter(fn (Piece $p) => !$p->facultative)->values();

        $conformes = 0;
        $aVerifier = collect();
        $manquantes = collect();

        foreach ($required as $piece) {
            $status = $this->pieceStatus($piece, $checkedPieceIds, $checkedControleIds);
            if ($status === 'conforme') {
                $conformes++;
            } elseif ($status === 'a-verifier') {
                $aVerifier->push($piece);
            } else {
                $manquantes->push($piece);
            }
        }

        $total = $required->count();
        $percent = $total === 0 ? 0 : (int) round(($conformes / $total) * 100);
        $complete = $total > 0 && $conformes === $total;

        return [
            'total'      => $total,
            'conformes'  => $conformes,
            'a_verifier' => $aVerifier,
            'manquantes' => $manquantes,
            'percent'    => $percent,
            'complete'   => $complete,
        ];
    }
}
