<?php

namespace Tests\Unit;

use App\Models\Demarche;
use App\Models\Piece;
use App\Services\MoteurReglesService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MoteurReglesServiceTest extends TestCase
{
    use RefreshDatabase;

    protected bool $seed = true;
    private MoteurReglesService $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = new MoteurReglesService();
    }

    public function test_passeport_questions_visibles_et_condition_plus50(): void
    {
        $passeport = Demarche::where('slug', 'passeport')->firstOrFail();

        // Sans réponse : plus50 ne doit pas être visible
        $visiblesSansAge = $this->service->visibleQuestions($passeport, []);
        $codes = $visiblesSansAge->pluck('code')->all();
        $this->assertContains('motif', $codes);
        $this->assertContains('age', $codes);
        $this->assertContains('nomEtranger', $codes);
        $this->assertNotContains('plus50', $codes);

        // Avec age = 21plus : plus50 devient visible
        $qAge = $passeport->questions()->where('code', 'age')->firstOrFail();
        $visibles21Plus = $this->service->visibleQuestions($passeport, [$qAge->id => '21plus']);
        $this->assertContains('plus50', $visibles21Plus->pluck('code')->all());

        // Avec age = 18-20 : plus50 redevient masquée et cleanAnswers la supprime
        $qPlus50 = $passeport->questions()->where('code', 'plus50')->firstOrFail();
        $cleaned = $this->service->cleanAnswers($passeport, [
            $qAge->id => '18-20',
            $qPlus50->id => 'non',
        ]);
        $this->assertArrayHasKey($qAge->id, $cleaned);
        $this->assertArrayNotHasKey($qPlus50->id, $cleaned);
    }

    public function test_passeport_condition_composee_certificat_position_militaire(): void
    {
        $passeport = Demarche::where('slug', 'passeport')->firstOrFail();
        $qMotif = $passeport->questions()->where('code', 'motif')->firstOrFail();
        $qAge = $passeport->questions()->where('code', 'age')->firstOrFail();
        $qPlus50 = $passeport->questions()->where('code', 'plus50')->firstOrFail();
        $qNom = $passeport->questions()->where('code', 'nomEtranger')->firstOrFail();

        // Cas 1 : 18-20 ans -> militaire requis (groupe 1)
        $pieces1820 = $this->service->getRequiredPieces($passeport, [
            $qMotif->id => 'nouvelle',
            $qAge->id => '18-20',
            $qNom->id => 'non',
        ])->pluck('code')->all();
        $this->assertContains('militaire', $pieces1820);
        $this->assertContains('autorisationParentale', $pieces1820);
        $this->assertContains('cin', $pieces1820);

        // Cas 2 : 21plus ET plus50 = non -> militaire requis (groupe 2)
        $pieces21Non = $this->service->getRequiredPieces($passeport, [
            $qMotif->id => 'nouvelle',
            $qAge->id => '21plus',
            $qPlus50->id => 'non',
            $qNom->id => 'non',
        ])->pluck('code')->all();
        $this->assertContains('militaire', $pieces21Non);
        $this->assertNotContains('autorisationParentale', $pieces21Non);

        // Cas 3 : 21plus ET plus50 = oui -> militaire NON requis
        $pieces21Oui = $this->service->getRequiredPieces($passeport, [
            $qMotif->id => 'nouvelle',
            $qAge->id => '21plus',
            $qPlus50->id => 'oui',
            $qNom->id => 'non',
        ])->pluck('code')->all();
        $this->assertNotContains('militaire', $pieces21Oui);

        // Cas 4 : moins18 -> ni militaire, ni cin, mais autorisationParentale + cinParents
        $piecesMoins18 = $this->service->getRequiredPieces($passeport, [
            $qMotif->id => 'nouvelle',
            $qAge->id => 'moins18',
            $qNom->id => 'non',
        ])->pluck('code')->all();
        $this->assertNotContains('militaire', $piecesMoins18);
        $this->assertNotContains('cin', $piecesMoins18);
        $this->assertContains('autorisationParentale', $piecesMoins18);
        $this->assertContains('cinParents', $piecesMoins18);
    }

    public function test_statut_piece_et_completude_avec_pieces_facultatives(): void
    {
        $cin = Demarche::where('slug', 'cin')->firstOrFail();
        $qMotif = $cin->questions()->where('code', 'motif')->firstOrFail();
        $qNat = $cin->questions()->where('code', 'nationalite')->firstOrFail();

        $pieces = $this->service->getRequiredPieces($cin, [
            $qMotif->id => 'premiere',
            $qNat->id => 'non',
        ]);

        // CIN première demande sans nationalité étrangère : 3 obligatoires + 1 facultative (timbre)
        $obligatoires = $pieces->where('facultative', false);
        $facultatives = $pieces->where('facultative', true);
        $this->assertCount(3, $obligatoires);
        $this->assertCount(1, $facultatives);

        // Cocher uniquement la première pièce sans ses contrôles -> a-verifier
        $premiere = $obligatoires->first();
        $this->assertEquals('manquante', $this->service->pieceStatus($premiere, [], []));
        $this->assertEquals('a-verifier', $this->service->pieceStatus($premiere, [$premiere->id], []));

        // Cocher toutes les pièces obligatoires + leurs contrôles, sans toucher à la facultative
        $checkedPieces = $obligatoires->pluck('id')->all();
        $checkedControles = $obligatoires->flatMap(fn (Piece $p) => $p->controles->pluck('id'))->all();

        $completude = $this->service->computeCompleteness($pieces, $checkedPieces, $checkedControles);
        $this->assertEquals(3, $completude['total']);
        $this->assertEquals(3, $completude['conformes']);
        $this->assertEquals(100, $completude['percent']);
        $this->assertTrue($completude['complete']);
    }

    public function test_demarche_sans_piece_est_incomplete_a_zero_pourcent(): void
    {
        $completude = $this->service->computeCompleteness(collect(), [], []);
        $this->assertEquals(0, $completude['total']);
        $this->assertEquals(0, $completude['conformes']);
        $this->assertEquals(0, $completude['percent']);
        $this->assertFalse($completude['complete']);
    }

    public function test_regle_different_avec_reponse_absente_identique_et_differente(): void
    {
        $regle = new \App\Models\Regle([
            'question_source_id' => 999,
            'operateur'          => 'different',
            'valeur'             => 'oui',
            'groupe'             => 1,
        ]);

        // Réponse absente : ne doit pas matcher 'different'
        $this->assertFalse($this->service->matchesConditions([$regle], []));
        // Réponse identique : ne doit pas matcher 'different'
        $this->assertFalse($this->service->matchesConditions([$regle], [999 => 'oui']));
        // Réponse différente : doit matcher 'different'
        $this->assertTrue($this->service->matchesConditions([$regle], [999 => 'non']));
    }
}
