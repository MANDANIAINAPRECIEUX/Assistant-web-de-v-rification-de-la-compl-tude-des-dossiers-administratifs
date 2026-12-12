<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Controle;
use App\Models\Demarche;
use App\Models\Piece;
use App\Models\Question;
use App\Models\QuestionOption;
use App\Models\Regle;
use App\Models\User;
use App\Models\Verification;
use App\Models\VerificationReponse;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database with V2 reference data.
     */
    public function run(): void
    {
        // ──────────────────────────────────────────
        // 1. UTILISATEURS
        // ──────────────────────────────────────────
        $admin = User::create([
            'name'     => 'Administrateur',
            'email'    => 'admin@dossierclair.mg',
            'password' => Hash::make('admin123'),
            'role'     => 'admin',
        ]);

        $usager = User::create([
            'name'     => 'Ravo Andrianina',
            'email'    => 'usager@dossierclair.mg',
            'password' => Hash::make('password123'),
            'role'     => 'usager',
        ]);

        // ──────────────────────────────────────────
        // 2. CATÉGORIES (catégories de pièces)
        // ──────────────────────────────────────────
        $categoriesNames = [
            'Identité',
            'État civil',
            'Domicile',
            'Situation',
            'Paiement',
            'Mineur',
            'Revenus',
            'Garant',
        ];

        $categories = [];
        foreach ($categoriesNames as $cName) {
            $categories[$cName] = Category::create(['nom' => $cName]);
        }

        $yesNo = [
            ['valeur' => 'oui', 'libelle' => 'Oui'],
            ['valeur' => 'non', 'libelle' => 'Non'],
        ];

        // ──────────────────────────────────────────
        // 3. DÉMARCHE 1 : PASSEPORT
        // ──────────────────────────────────────────
        $dPass = Demarche::create([
            'slug'               => 'passeport',
            'titre'              => 'Passeport',
            'description_courte' => 'Nouvelle demande, renouvellement ou passeport perdu',
            'bureau'             => 'Service central de l\'immigration et de l\'émigration',
            'icone'              => 'passport',
            'source_label'       => 'Police nationale, liste des pièces à fournir pour le passeport',
            'source_url'         => 'https://www.pn.gov.mg/passport/liste-piece',
            'actif'              => true,
        ]);

        // Questions Passeport
        $qMotifPass = Question::create([
            'demarche_id' => $dPass->id,
            'code'        => 'motif',
            'libelle'     => 'Quelle est votre demande ?',
            'ordre'       => 1,
        ]);
        foreach ([
            ['valeur' => 'nouvelle', 'libelle' => 'Nouvelle demande'],
            ['valeur' => 'renouvellement', 'libelle' => 'Renouvellement'],
            ['valeur' => 'perte', 'libelle' => 'Passeport perdu'],
        ] as $i => $opt) {
            QuestionOption::create(array_merge($opt, ['question_id' => $qMotifPass->id, 'ordre' => $i + 1]));
        }

        $qAgePass = Question::create([
            'demarche_id' => $dPass->id,
            'code'        => 'age',
            'libelle'     => 'Quel âge a la personne qui demande le passeport ?',
            'ordre'       => 2,
        ]);
        foreach ([
            ['valeur' => '21plus', 'libelle' => '21 ans ou plus'],
            ['valeur' => '18-20', 'libelle' => '18 à 20 ans'],
            ['valeur' => 'moins18', 'libelle' => 'Moins de 18 ans'],
        ] as $i => $opt) {
            QuestionOption::create(array_merge($opt, ['question_id' => $qAgePass->id, 'ordre' => $i + 1]));
        }

        $qPlus50Pass = Question::create([
            'demarche_id' => $dPass->id,
            'code'        => 'plus50',
            'libelle'     => 'A-t-elle plus de 50 ans ?',
            'aide'        => 'Le certificat de position militaire est demandé de 18 à 50 ans.',
            'ordre'       => 3,
        ]);
        foreach ($yesNo as $i => $opt) {
            QuestionOption::create(array_merge($opt, ['question_id' => $qPlus50Pass->id, 'ordre' => $i + 1]));
        }
        // Règle d'affichage de la question plus50 : si age == 21plus
        Regle::create([
            'question_id'        => $qPlus50Pass->id,
            'question_source_id' => $qAgePass->id,
            'operateur'          => 'egal',
            'valeur'             => '21plus',
            'groupe'             => 1,
        ]);

        $qNomEtrangerPass = Question::create([
            'demarche_id' => $dPass->id,
            'code'        => 'nomEtranger',
            'libelle'     => 'Son nom a-t-il une consonance étrangère ?',
            'ordre'       => 4,
        ]);
        foreach ($yesNo as $i => $opt) {
            QuestionOption::create(array_merge($opt, ['question_id' => $qNomEtrangerPass->id, 'ordre' => $i + 1]));
        }

        // Pièces Passeport (13 pièces)
        $passPiecesDefs = [
            [
                'code' => 'photos', 'titre' => '3 photos d\'identité', 'cat' => 'Identité', 'ordre' => 1,
                'checks' => ['Récentes', 'Visage dégagé, sans lunettes ni boucles d\'oreilles', 'Trois photos identiques'],
            ],
            [
                'code' => 'acte', 'titre' => 'Copie intégrale d\'acte de naissance', 'cat' => 'État civil', 'ordre' => 2,
                'checks' => ['Datée de moins de 6 mois', 'Délivrée par la mairie du lieu de naissance'],
            ],
            [
                'code' => 'cin', 'titre' => 'Photocopie certifiée de la CIN', 'desc' => 'Ou photocopie de la carte consulaire.', 'cat' => 'Identité', 'ordre' => 3,
                'checks' => ['Certifiée conforme', 'Recto et verso lisibles'],
                'regles' => [
                    ['source' => $qAgePass, 'op' => 'different', 'val' => 'moins18', 'grp' => 1],
                ],
            ],
            [
                'code' => 'residence', 'titre' => 'Certificat de résidence', 'cat' => 'Domicile', 'ordre' => 4,
                'checks' => ['Daté de moins de 3 mois', 'Délivré par votre fokontany'],
            ],
            [
                'code' => 'profession', 'titre' => 'Justificatif de profession', 'desc' => 'Attestation d\'emploi, ou certificat de scolarité pour un élève ou un étudiant.', 'cat' => 'Situation', 'ordre' => 5,
                'checks' => ['À votre nom', 'Récent'],
            ],
            [
                'code' => 'motifVoyage', 'titre' => 'Justificatif du motif du voyage', 'desc' => 'Ordre de mission, convention de stage, lettre d\'invitation…', 'cat' => 'Situation', 'ordre' => 6,
                'checks' => ['Indique l\'objet du voyage'],
            ],
            [
                'code' => 'vignette', 'titre' => 'Vignette acquittée au Trésor public', 'desc' => '190 000 Ar d\'après la liste de la Police nationale.', 'cat' => 'Paiement', 'ordre' => 7,
                'checks' => ['Payée auprès du Trésor public', 'Reçu conservé'],
            ],
            [
                'code' => 'militaire', 'titre' => 'Certificat de position militaire', 'cat' => 'Situation', 'ordre' => 8,
                'checks' => ['À votre nom'],
                // (age == 18-20) OU (age == 21plus ET plus50 == non)
                'regles' => [
                    ['source' => $qAgePass, 'op' => 'egal', 'val' => '18-20', 'grp' => 1],
                    ['source' => $qAgePass, 'op' => 'egal', 'val' => '21plus', 'grp' => 2],
                    ['source' => $qPlus50Pass, 'op' => 'egal', 'val' => 'non', 'grp' => 2],
                ],
            ],
            [
                'code' => 'nationalite', 'titre' => 'Certificat de nationalité malagasy', 'cat' => 'État civil', 'ordre' => 9,
                'checks' => ['À votre nom'],
                'regles' => [
                    ['source' => $qNomEtrangerPass, 'op' => 'egal', 'val' => 'oui', 'grp' => 1],
                ],
            ],
            [
                'code' => 'ancienPasseport', 'titre' => 'Ancien passeport et photocopie des pages 2 et 3', 'cat' => 'Identité', 'ordre' => 10,
                'checks' => ['Original de l\'ancien passeport', 'Photocopie des pages 2 et 3'],
                'regles' => [
                    ['source' => $qMotifPass, 'op' => 'egal', 'val' => 'renouvellement', 'grp' => 1],
                ],
            ],
            [
                'code' => 'declarationPerte', 'titre' => 'Déclaration de perte', 'desc' => 'Délivrée par la police ou la gendarmerie.', 'cat' => 'Identité', 'ordre' => 11,
                'checks' => ['Original'],
                'regles' => [
                    ['source' => $qMotifPass, 'op' => 'egal', 'val' => 'perte', 'grp' => 1],
                ],
            ],
            [
                'code' => 'autorisationParentale', 'titre' => 'Autorisation parentale légalisée', 'cat' => 'Mineur', 'ordre' => 12,
                'checks' => ['Signée par les deux parents ou le tuteur', 'Signatures légalisées'],
                // age == moins18 OU age == 18-20
                'regles' => [
                    ['source' => $qAgePass, 'op' => 'egal', 'val' => 'moins18', 'grp' => 1],
                    ['source' => $qAgePass, 'op' => 'egal', 'val' => '18-20', 'grp' => 2],
                ],
            ],
            [
                'code' => 'cinParents', 'titre' => 'Photocopies certifiées des CIN des parents', 'cat' => 'Mineur', 'ordre' => 13,
                'checks' => ['Pour les deux parents ou le tuteur', 'Certifiées conformes'],
                // age == moins18 OU age == 18-20
                'regles' => [
                    ['source' => $qAgePass, 'op' => 'egal', 'val' => 'moins18', 'grp' => 1],
                    ['source' => $qAgePass, 'op' => 'egal', 'val' => '18-20', 'grp' => 2],
                ],
            ],
        ];

        $passPiecesModels = [];
        foreach ($passPiecesDefs as $pDef) {
            $p = Piece::create([
                'demarche_id'  => $dPass->id,
                'categorie_id' => $categories[$pDef['cat']]->id,
                'code'         => $pDef['code'],
                'titre'        => $pDef['titre'],
                'description'  => $pDef['desc'] ?? null,
                'facultative'  => $pDef['facultative'] ?? false,
                'ordre'        => $pDef['ordre'],
            ]);
            $passPiecesModels[$pDef['code']] = $p;

            foreach ($pDef['checks'] as $cIdx => $cLabel) {
                Controle::create([
                    'piece_id' => $p->id,
                    'libelle'  => $cLabel,
                    'ordre'    => $cIdx + 1,
                ]);
            }

            if (!empty($pDef['regles'])) {
                foreach ($pDef['regles'] as $rDef) {
                    Regle::create([
                        'piece_id'           => $p->id,
                        'question_source_id' => $rDef['source']->id,
                        'operateur'          => $rDef['op'],
                        'valeur'             => $rDef['val'],
                        'groupe'             => $rDef['grp'],
                    ]);
                }
            }
        }

        // ──────────────────────────────────────────
        // 4. DÉMARCHE 2 : CARTE D'IDENTITÉ NATIONALE (CIN)
        // ──────────────────────────────────────────
        $dCin = Demarche::create([
            'slug'               => 'cin',
            'titre'              => 'Carte d\'identité nationale',
            'description_courte' => 'Première demande ou duplicata après une perte',
            'bureau'             => 'District de votre lieu de résidence',
            'icone'              => 'id-card',
            'source_label'       => 'Torolalana, obtenir sa carte nationale d\'identité',
            'source_url'         => 'https://torolalana.gov.mg/fr/services/obtenir-sa-carte-nationale-d-identite/',
            'actif'              => true,
        ]);

        $qMotifCin = Question::create([
            'demarche_id' => $dCin->id,
            'code'        => 'motif',
            'libelle'     => 'Quelle est votre demande ?',
            'ordre'       => 1,
        ]);
        foreach ([
            ['valeur' => 'premiere', 'libelle' => 'Première demande'],
            ['valeur' => 'duplicata', 'libelle' => 'Duplicata (carte perdue)'],
        ] as $i => $opt) {
            QuestionOption::create(array_merge($opt, ['question_id' => $qMotifCin->id, 'ordre' => $i + 1]));
        }

        $qNatCin = Question::create([
            'demarche_id' => $dCin->id,
            'code'        => 'nationalite',
            'libelle'     => 'Êtes-vous né à l\'étranger, ou votre nom a-t-il une consonance étrangère ?',
            'ordre'       => 2,
        ]);
        foreach ($yesNo as $i => $opt) {
            QuestionOption::create(array_merge($opt, ['question_id' => $qNatCin->id, 'ordre' => $i + 1]));
        }

        $cinPiecesDefs = [
            [
                'code' => 'naissance', 'titre' => 'Copie ou bulletin de naissance', 'desc' => 'À demander à la mairie du lieu de naissance.', 'cat' => 'État civil', 'ordre' => 1,
                'checks' => ['Datée de moins de 3 mois'],
            ],
            [
                'code' => 'residence2', 'titre' => '2 certificats de résidence avec photo', 'desc' => 'À demander à votre fokontany, une photo d\'identité sur chaque certificat.', 'cat' => 'Domicile', 'ordre' => 2,
                'checks' => ['Datés de moins d\'un mois', 'Une photo sur chacun'],
                'regles' => [
                    ['source' => $qMotifCin, 'op' => 'egal', 'val' => 'premiere', 'grp' => 1],
                ],
            ],
            [
                'code' => 'residence1', 'titre' => 'Certificat de résidence avec photo', 'desc' => 'À demander à votre fokontany.', 'cat' => 'Domicile', 'ordre' => 3,
                'checks' => ['Récent', 'Photo d\'identité collée'],
                'regles' => [
                    ['source' => $qMotifCin, 'op' => 'egal', 'val' => 'duplicata', 'grp' => 1],
                ],
            ],
            [
                'code' => 'photos', 'titre' => '3 photos d\'identité', 'cat' => 'Identité', 'ordre' => 4,
                'checks' => ['Visage net, front et oreilles visibles', 'Sans lunettes, collier ni boucles d\'oreilles', 'Cheveux attachés'],
            ],
            [
                'code' => 'declarationPerte', 'titre' => 'Attestation de déclaration de perte', 'desc' => 'Délivrée par la police nationale.', 'cat' => 'Identité', 'ordre' => 5,
                'checks' => ['Original'],
                'regles' => [
                    ['source' => $qMotifCin, 'op' => 'egal', 'val' => 'duplicata', 'grp' => 1],
                ],
            ],
            [
                'code' => 'certNationalite', 'titre' => 'Certificat de nationalité malagasy', 'cat' => 'État civil', 'ordre' => 6,
                'checks' => ['À votre nom'],
                'regles' => [
                    ['source' => $qNatCin, 'op' => 'egal', 'val' => 'oui', 'grp' => 1],
                ],
            ],
            [
                'code' => 'timbre', 'titre' => 'Timbre fiscal', 'desc' => 'Montant et frais de service variables selon le district : renseignez-vous sur place.', 'cat' => 'Paiement', 'ordre' => 7,
                'checks' => ['Acheté avant le dépôt'],
                'facultative' => true,
            ],
        ];

        $cinPiecesModels = [];
        foreach ($cinPiecesDefs as $pDef) {
            $p = Piece::create([
                'demarche_id'  => $dCin->id,
                'categorie_id' => $categories[$pDef['cat']]->id,
                'code'         => $pDef['code'],
                'titre'        => $pDef['titre'],
                'description'  => $pDef['desc'] ?? null,
                'facultative'  => $pDef['facultative'] ?? false,
                'ordre'        => $pDef['ordre'],
            ]);
            $cinPiecesModels[$pDef['code']] = $p;

            foreach ($pDef['checks'] as $cIdx => $cLabel) {
                Controle::create([
                    'piece_id' => $p->id,
                    'libelle'  => $cLabel,
                    'ordre'    => $cIdx + 1,
                ]);
            }

            if (!empty($pDef['regles'])) {
                foreach ($pDef['regles'] as $rDef) {
                    Regle::create([
                        'piece_id'           => $p->id,
                        'question_source_id' => $rDef['source']->id,
                        'operateur'          => $rDef['op'],
                        'valeur'             => $rDef['val'],
                        'groupe'             => $rDef['grp'],
                    ]);
                }
            }
        }

        // ──────────────────────────────────────────
        // 5. DÉMARCHE 3 : DOSSIER DE LOCATION
        // ──────────────────────────────────────────
        $dLoc = Demarche::create([
            'slug'               => 'location',
            'titre'              => 'Dossier de location',
            'description_courte' => 'Pour louer une maison ou un appartement',
            'bureau'             => 'Propriétaire ou agence immobilière',
            'icone'              => 'home',
            'source_label'       => 'Pièces le plus souvent demandées par les propriétaires et les agences. Il n\'existe pas de liste officielle : demandez la leur.',
            'source_url'         => null,
            'actif'              => true,
        ]);

        $qStatutLoc = Question::create([
            'demarche_id' => $dLoc->id,
            'code'        => 'statut',
            'libelle'     => 'Quelle est votre situation ?',
            'ordre'       => 1,
        ]);
        foreach ([
            ['valeur' => 'salarie', 'libelle' => 'Salarié'],
            ['valeur' => 'etudiant', 'libelle' => 'Étudiant'],
            ['valeur' => 'independant', 'libelle' => 'Indépendant'],
            ['valeur' => 'retraite', 'libelle' => 'Retraité'],
        ] as $i => $opt) {
            QuestionOption::create(array_merge($opt, ['question_id' => $qStatutLoc->id, 'ordre' => $i + 1]));
        }

        $qGarantLoc = Question::create([
            'demarche_id' => $dLoc->id,
            'code'        => 'garant',
            'libelle'     => 'Le propriétaire demande-t-il un garant ?',
            'ordre'       => 2,
        ]);
        foreach ($yesNo as $i => $opt) {
            QuestionOption::create(array_merge($opt, ['question_id' => $qGarantLoc->id, 'ordre' => $i + 1]));
        }

        $locPiecesDefs = [
            [
                'code' => 'cin', 'titre' => 'Photocopie certifiée de la CIN', 'cat' => 'Identité', 'ordre' => 1,
                'checks' => ['Certifiée conforme', 'En cours de validité'],
            ],
            [
                'code' => 'residence', 'titre' => 'Certificat de résidence actuel', 'cat' => 'Domicile', 'ordre' => 2,
                'checks' => ['Daté de moins de 3 mois'],
            ],
            [
                'code' => 'attestationEmploi', 'titre' => 'Attestation d\'emploi', 'cat' => 'Revenus', 'ordre' => 3,
                'checks' => ['Signée par l\'employeur', 'Datée de moins de 3 mois'],
                'regles' => [
                    ['source' => $qStatutLoc, 'op' => 'egal', 'val' => 'salarie', 'grp' => 1],
                ],
            ],
            [
                'code' => 'bulletins', 'titre' => '3 derniers bulletins de salaire', 'cat' => 'Revenus', 'ordre' => 4,
                'checks' => ['Les 3 derniers mois', 'Tous lisibles'],
                'regles' => [
                    ['source' => $qStatutLoc, 'op' => 'egal', 'val' => 'salarie', 'grp' => 1],
                ],
            ],
            [
                'code' => 'scolarite', 'titre' => 'Certificat de scolarité', 'cat' => 'Situation', 'ordre' => 5,
                'checks' => ['Année en cours'],
                'regles' => [
                    ['source' => $qStatutLoc, 'op' => 'egal', 'val' => 'etudiant', 'grp' => 1],
                ],
            ],
            [
                'code' => 'carteFiscale', 'titre' => 'Carte fiscale ou carte statistique', 'cat' => 'Situation', 'ordre' => 6,
                'checks' => ['À jour'],
                'regles' => [
                    ['source' => $qStatutLoc, 'op' => 'egal', 'val' => 'independant', 'grp' => 1],
                ],
            ],
            [
                'code' => 'revenusIndependant', 'titre' => 'Justificatifs de revenus des 3 derniers mois', 'desc' => 'Relevés bancaires ou état des recettes.', 'cat' => 'Revenus', 'ordre' => 7,
                'checks' => ['Couvrent les 3 derniers mois'],
                'regles' => [
                    ['source' => $qStatutLoc, 'op' => 'egal', 'val' => 'independant', 'grp' => 1],
                ],
            ],
            [
                'code' => 'pension', 'titre' => 'Justificatif de pension de retraite', 'cat' => 'Revenus', 'ordre' => 8,
                'checks' => ['Dernier bulletin de pension'],
                'regles' => [
                    ['source' => $qStatutLoc, 'op' => 'egal', 'val' => 'retraite', 'grp' => 1],
                ],
            ],
            [
                'code' => 'garantCin', 'titre' => 'Photocopie certifiée de la CIN du garant', 'cat' => 'Garant', 'ordre' => 9,
                'checks' => ['Certifiée conforme'],
                'regles' => [
                    ['source' => $qGarantLoc, 'op' => 'egal', 'val' => 'oui', 'grp' => 1],
                ],
            ],
            [
                'code' => 'garantRevenus', 'titre' => 'Justificatif de revenus du garant', 'desc' => 'Bulletins de salaire, attestation d\'emploi ou bulletin de pension.', 'cat' => 'Garant', 'ordre' => 10,
                'checks' => ['Récent'],
                'regles' => [
                    ['source' => $qGarantLoc, 'op' => 'egal', 'val' => 'oui', 'grp' => 1],
                ],
            ],
            [
                'code' => 'garantEngagement', 'titre' => 'Engagement de caution signé par le garant', 'cat' => 'Garant', 'ordre' => 11,
                'checks' => ['Signé et daté'],
                'regles' => [
                    ['source' => $qGarantLoc, 'op' => 'egal', 'val' => 'oui', 'grp' => 1],
                ],
            ],
        ];

        $locPiecesModels = [];
        foreach ($locPiecesDefs as $pDef) {
            $p = Piece::create([
                'demarche_id'  => $dLoc->id,
                'categorie_id' => $categories[$pDef['cat']]->id,
                'code'         => $pDef['code'],
                'titre'        => $pDef['titre'],
                'description'  => $pDef['desc'] ?? null,
                'facultative'  => $pDef['facultative'] ?? false,
                'ordre'        => $pDef['ordre'],
            ]);
            $locPiecesModels[$pDef['code']] = $p;

            foreach ($pDef['checks'] as $cIdx => $cLabel) {
                Controle::create([
                    'piece_id' => $p->id,
                    'libelle'  => $cLabel,
                    'ordre'    => $cIdx + 1,
                ]);
            }

            if (!empty($pDef['regles'])) {
                foreach ($pDef['regles'] as $rDef) {
                    Regle::create([
                        'piece_id'           => $p->id,
                        'question_source_id' => $rDef['source']->id,
                        'operateur'          => $rDef['op'],
                        'valeur'             => $rDef['val'],
                        'groupe'             => $rDef['grp'],
                    ]);
                }
            }
        }

        // ──────────────────────────────────────────
        // 6. EXEMPLES DE VÉRIFICATIONS (repris de dossiers.ts)
        // ──────────────────────────────────────────
        // Exemple 1 : Passeport (Ravo Andrianina) - Complet
        $v1 = Verification::create([
            'user_id'          => $usager->id,
            'demarche_id'      => $dPass->id,
            'token'            => Str::uuid()->toString(),
            'demandeur'        => 'Ravo Andrianina',
            'notes'            => 'Dossier prêt pour dépôt à Anosy',
            'pieces_total'     => 8,
            'pieces_conformes' => 8,
            'complet'          => true,
            'created_at'       => '2026-11-23 09:15:00',
        ]);
        // Réponses : motif=nouvelle, age=21plus, plus50=non, nomEtranger=non
        $ansPass1 = [
            $qMotifPass->id => 'nouvelle',
            $qAgePass->id   => '21plus',
            $qPlus50Pass->id => 'non',
            $qNomEtrangerPass->id => 'non',
        ];
        foreach ($ansPass1 as $qId => $val) {
            $opt = QuestionOption::where('question_id', $qId)->where('valeur', $val)->first();
            VerificationReponse::create([
                'verification_id' => $v1->id,
                'question_id'     => $qId,
                'option_id'       => $opt?->id,
                'valeur'          => $val,
            ]);
        }
        // Pièces et contrôles cochés pour v1 : photos, acte, cin, residence, profession, motifVoyage, vignette, militaire
        $pCodesV1 = ['photos', 'acte', 'cin', 'residence', 'profession', 'motifVoyage', 'vignette', 'militaire'];
        foreach ($pCodesV1 as $code) {
            if (isset($passPiecesModels[$code])) {
                $pModel = $passPiecesModels[$code];
                $v1->pieces()->attach($pModel->id);
                foreach ($pModel->controles as $ctrl) {
                    $v1->controles()->attach($ctrl->id);
                }
            }
        }

        // Exemple 2 : CIN (Miora Rasoanirina) - Incomplet
        $v2 = Verification::create([
            'user_id'          => $usager->id,
            'demarche_id'      => $dCin->id,
            'token'            => Str::uuid()->toString(),
            'demandeur'        => 'Miora Rasoanirina',
            'notes'            => 'Manque la déclaration de perte',
            'pieces_total'     => 4,
            'pieces_conformes' => 2,
            'complet'          => false,
            'created_at'       => '2026-11-22 14:40:00',
        ]);
        $ansCin2 = [
            $qMotifCin->id => 'duplicata',
            $qNatCin->id   => 'non',
        ];
        foreach ($ansCin2 as $qId => $val) {
            $opt = QuestionOption::where('question_id', $qId)->where('valeur', $val)->first();
            VerificationReponse::create([
                'verification_id' => $v2->id,
                'question_id'     => $qId,
                'option_id'       => $opt?->id,
                'valeur'          => $val,
            ]);
        }
        if (isset($cinPiecesModels['naissance'])) {
            $v2->pieces()->attach($cinPiecesModels['naissance']->id);
            foreach ($cinPiecesModels['naissance']->controles as $ctrl) {
                $v2->controles()->attach($ctrl->id);
            }
        }
        if (isset($cinPiecesModels['photos'])) {
            $v2->pieces()->attach($cinPiecesModels['photos']->id);
            foreach ($cinPiecesModels['photos']->controles as $ctrl) {
                $v2->controles()->attach($ctrl->id);
            }
        }

        // Exemple 3 : Location (Tojo Rakotomalala) - Complet
        $v3 = Verification::create([
            'user_id'          => $usager->id,
            'demarche_id'      => $dLoc->id,
            'token'            => Str::uuid()->toString(),
            'demandeur'        => 'Tojo Rakotomalala',
            'notes'            => 'Complet pour visite appartement Ivandry',
            'pieces_total'     => 7,
            'pieces_conformes' => 7,
            'complet'          => true,
            'created_at'       => '2026-11-20 11:05:00',
        ]);
        $ansLoc3 = [
            $qStatutLoc->id => 'salarie',
            $qGarantLoc->id => 'oui',
        ];
        foreach ($ansLoc3 as $qId => $val) {
            $opt = QuestionOption::where('question_id', $qId)->where('valeur', $val)->first();
            VerificationReponse::create([
                'verification_id' => $v3->id,
                'question_id'     => $qId,
                'option_id'       => $opt?->id,
                'valeur'          => $val,
            ]);
        }
        $pCodesV3 = ['cin', 'residence', 'attestationEmploi', 'bulletins', 'garantCin', 'garantRevenus', 'garantEngagement'];
        foreach ($pCodesV3 as $code) {
            if (isset($locPiecesModels[$code])) {
                $pModel = $locPiecesModels[$code];
                $v3->pieces()->attach($pModel->id);
                foreach ($pModel->controles as $ctrl) {
                    $v3->controles()->attach($ctrl->id);
                }
            }
        }

        // Exemple 4 : Passeport (Hery Randria) - Incomplet
        $v4 = Verification::create([
            'user_id'          => $usager->id,
            'demarche_id'      => $dPass->id,
            'token'            => Str::uuid()->toString(),
            'demandeur'        => 'Hery Randria',
            'notes'            => 'Vignette Trésor public à régler',
            'pieces_total'     => 7,
            'pieces_conformes' => 4,
            'complet'          => false,
            'created_at'       => '2026-11-18 16:20:00',
        ]);
        $ansPass4 = [
            $qMotifPass->id => 'renouvellement',
            $qAgePass->id   => '21plus',
            $qPlus50Pass->id => 'oui',
            $qNomEtrangerPass->id => 'non',
        ];
        foreach ($ansPass4 as $qId => $val) {
            $opt = QuestionOption::where('question_id', $qId)->where('valeur', $val)->first();
            VerificationReponse::create([
                'verification_id' => $v4->id,
                'question_id'     => $qId,
                'option_id'       => $opt?->id,
                'valeur'          => $val,
            ]);
        }
        $pCodesV4 = ['photos', 'acte', 'cin', 'residence', 'ancienPasseport'];
        foreach ($pCodesV4 as $code) {
            if (isset($passPiecesModels[$code])) {
                $pModel = $passPiecesModels[$code];
                $v4->pieces()->attach($pModel->id);
                foreach ($pModel->controles as $ctrl) {
                    $v4->controles()->attach($ctrl->id);
                }
            }
        }
    }
}
