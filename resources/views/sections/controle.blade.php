<!-- 6. SECTION CONTRÔLE : Mécanique et Hybride/Électrique dans la même place (2 schémas) -->
@php
    $categories = [
        [
            'id' => 'moteur', 'titre' => 'Moteur & mécanique', 'total' => 28, 'zones' => ['hood'],
            'desc' => "Le cœur de la voiture, contrôlé à froid puis à chaud.",
            'icon' => 'M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z M15 12a3 3 0 11-6 0 3 3 0 016 0z',
            'points' => ["Démarrage à froid", "Fuites d'huile et liquides", "Courroies et durites", "Bruits moteur", "Fumée à l'échappement", "Boîte de vitesses", "Embrayage", "Supports moteur"],
        ],
        [
            'id' => 'carrosserie', 'titre' => 'Carrosserie & peinture', 'total' => 26, 'zones' => ['body', 'hood', 'trunk'],
            'desc' => "Détection des retouches, du mastic et des traces d'accident.",
            'icon' => 'M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z',
            'points' => ["Épaisseur de peinture", "Pièces repeintes", "Mastic et réparations", "Alignement des panneaux", "Traces d'accident", "Châssis et longerons", "Rouille et corrosion", "Soudures d'origine"],
        ],
        [
            'id' => 'interieur', 'titre' => 'Intérieur', 'total' => 24, 'zones' => ['cabin'],
            'desc' => "L'usure intérieure doit correspondre au kilométrage annoncé.",
            'icon' => 'M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z',
            'points' => ["Sièges et garnitures", "Volant et pédalier", "Ceintures de sécurité", "Climatisation", "Vitres électriques", "Écran et autoradio", "Humidité et odeurs", "Témoins airbags"],
        ],
        [
            'id' => 'diagnostic', 'titre' => 'Diagnostic électronique', 'total' => 18, 'zones' => ['dash'],
            'desc' => "Lecture des calculateurs avec notre valise de diagnostic.",
            'icon' => 'M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m18-6h-2m2 6h-2M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2zM9 9h6v6H9V9z',
            'points' => ["Codes défauts (OBD)", "Calculateur moteur", "ABS / ESP", "Airbags", "Témoins du tableau de bord", "Cohérence du kilométrage", "Capteurs", "Batterie (véhicules électriques)"],
        ],
        [
            'id' => 'externes', 'titre' => 'Éléments externes', 'total' => 20, 'zones' => ['wheels', 'mirrors'],
            'desc' => "Pneus, trains roulants, éclairage et vitrages.",
            'icon' => 'M12 21a9 9 0 100-18 9 9 0 000 18z M12 14a2 2 0 100-4 2 2 0 000 4z',
            'points' => ["Pneus (usure, date)", "Jantes", "Disques et plaquettes", "Amortisseurs", "Rotules et triangles", "Phares et feux", "Rétroviseurs", "Pare-brise et vitres"],
        ],
        [
            'id' => 'consommables', 'titre' => 'Consommables', 'total' => 14, 'zones' => ['bay'],
            'desc' => "Niveaux et état des liquides et filtres.",
            'icon' => 'M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z',
            'points' => ["Huile moteur", "Liquide de refroidissement", "Liquide de frein", "Filtre à air", "Batterie 12V", "Lave-glace", "Courroie d'accessoires"],
        ],
        [
            'id' => 'essai', 'titre' => 'Essai routier', 'total' => 14, 'zones' => ['wheels', 'body'],
            'note' => "Réalisé si le propriétaire l'autorise",
            'desc' => "Le comportement réel du véhicule sur route.",
            'icon' => 'M13 10V3L4 14h7v7l9-11h-7z',
            'points' => ["Accélération et reprise", "Passage des vitesses", "Freinage en roulant", "Tenue de route", "Direction (tire ?)", "Vibrations du volant", "Bruits de suspension", "Température moteur"],
        ],
        [
            'id' => 'documents', 'titre' => 'Documents & historique', 'total' => 10, 'zones' => ['glove'],
            'desc' => "Vérification administrative pour éviter toute mauvaise surprise.",
            'icon' => 'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z',
            'points' => ["Carte grise", "Numéro de châssis (VIN)", "Contrôle technique", "Carnet d'entretien", "Assurance et vignette", "Nombre de propriétaires", "Factures d'entretien"],
        ],
    ];
@endphp

@php
    // ===== HYBRIDE / ÉLECTRIQUE : tous les points dans le même schéma =====
    // k = null : commun aux deux | 'ev' : électrique seulement | 'hy' : hybride seulement
    $both = fn ($t) => ['t' => $t, 'k' => null];
    $ev   = fn ($t) => ['t' => $t, 'k' => 'ev'];
    $hy   = fn ($t) => ['t' => $t, 'k' => 'hy'];

    $categoriesHe = [
        [
            'id' => 'batterie', 'titre' => 'Batterie haute tension', 'zones' => ['battery'],
            'desc' => "Le composant le plus cher de la voiture : on vérifie sa vraie santé.",
            'icon' => 'M13 10V3L4 14h7v7l9-11h-7z',
            'points' => [
                $both("État de santé de la batterie (SOH %)"),
                $ev("Capacité réelle restante (kWh)"),
                $hy("Tension totale de la batterie"),
                $both("Écart de tension entre les cellules / blocs"),
                $both("Température des cellules"),
                $both("Historique des défauts de batterie (BMS)"),
                $ev("Fuites ou dommages sous la batterie"),
                $both("Système et ventilateur de refroidissement de la batterie"),
                $ev("Signes d'ouverture ou de réparation du pack"),
                $hy("Recherche de défauts d'isolation électrique"),
            ],
        ],
        [
            'id' => 'thermique', 'titre' => 'Moteur thermique (hybride)', 'zones' => ['engine', 'cooling'],
            'desc' => "Pour les hybrides : le moteur à essence est contrôlé comme sur une voiture classique.",
            'icon' => 'M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z M15 12a3 3 0 11-6 0 3 3 0 016 0z',
            'points' => [
                $hy("Démarrage à froid"),
                $hy("Fumée à l'échappement"),
                $hy("Bruits anormaux"),
                $hy("Fuites d'huile et de liquide de refroidissement"),
                $hy("État du turbo si équipé"),
                $hy("État du système de refroidissement"),
                $hy("Analyse des paramètres moteur avec valise"),
            ],
        ],
        [
            'id' => 'moteur', 'titre' => 'Moteur électrique', 'zones' => ['motor'],
            'desc' => "Fonctionnement, bruits et récupération d'énergie.",
            'icon' => 'M13 7l5 5m0 0l-5 5m5-5H6',
            'points' => [
                $both("Bruits et vibrations du moteur électrique"),
                $ev("Vibrations pendant l'accélération"),
                $hy("Fonctionnement en mode électrique"),
                $hy("Passage entre moteur thermique et électrique"),
                $hy("Fonctionnement du générateur électrique"),
                $both("Récupération d'énergie (régénération)"),
            ],
        ],
        [
            'id' => 'transmission', 'titre' => 'Transmission & réducteur', 'zones' => ['transmission'],
            'desc' => "Réducteur (électrique) ou boîte / e-CVT (hybride).",
            'icon' => 'M12 21a9 9 0 100-18 9 9 0 000 18z M12 14a2 2 0 100-4 2 2 0 000 4z',
            'points' => [
                $ev("État du réducteur"),
                $hy("Boîte de vitesses ou système e-CVT"),
                $hy("À-coups au démarrage"),
                $hy("Bruits anormaux"),
                $both("Fuites d'huile (réducteur / boîte)"),
                $hy("Fonctionnement en marche arrière"),
            ],
        ],
        [
            'id' => 'electronique', 'titre' => 'Système électrique & électronique', 'zones' => ['inverter', 'charger', 'dash'],
            'desc' => "Électronique de puissance, circuit haute tension et calculateurs.",
            'icon' => 'M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m18-6h-2m2 6h-2M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2zM9 9h6v6H9V9z',
            'points' => [
                $both("Onduleur (Inverter)"),
                $both("Convertisseur DC/DC"),
                $both("Chargeur embarqué (OBC / PHEV)"),
                $ev("Câblage haute tension"),
                $both("Connecteurs et prises haute tension"),
                $hy("Calculateur hybride"),
                $hy("Système de gestion de batterie"),
                $both("Diagnostic des calculateurs avec la valise"),
            ],
        ],
        [
            'id' => 'recharge', 'titre' => 'Recharge', 'zones' => ['port', 'charger'],
            'desc' => "Prise, recharge lente et rapide, puissance acceptée.",
            'icon' => 'M17 8l4 4m0 0l-4 4m4-4H3',
            'points' => [
                $ev("État de la prise de recharge"),
                $ev("Fonctionnement de la recharge AC"),
                $ev("Fonctionnement de la recharge DC rapide"),
                $ev("Vérification du verrouillage de la prise"),
                $ev("Temps de recharge et puissance acceptée"),
            ],
        ],
        [
            'id' => 'mecanique', 'titre' => 'Partie mécanique & sécurité', 'zones' => ['wheels', 'body'],
            'desc' => "Freinage, trains roulants, châssis et sécurité.",
            'icon' => 'M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z',
            'points' => [
                $both("Freins et disques"),
                $both("Suspension et amortisseurs"),
                $both("Pneumatiques"),
                $both("Direction"),
                $both("Châssis et soubassement"),
                $both("Climatisation et chauffage électrique"),
                $both("Systèmes ABS, ESP et airbags"),
            ],
        ],
    ];

    // Le nombre de points de chaque catégorie = nombre de points listés
    $categoriesHe = array_map(fn ($c) => $c + ['total' => count($c['points'])], $categoriesHe);
@endphp


@include('partials.controle-module', [
    'moduleId'  => 'controle',
    'kicker'    => 'Mécanique, hybride et électrique',
    'titre'     => 'Chaque détail est contrôlé.',
    'sousTitre' => 'Choisissez le type de voiture, puis une catégorie pour voir les zones inspectées par nos experts.',
    'modes'     => [
        ['id' => 'thermique', 'label' => 'Mécanique',            'icone' => '🔧', 'theme' => 'blue',
         'categories' => $categories,   'schema' => 'partials.schema-thermique'],
        ['id' => 'hev',       'label' => 'Hybride / Électrique', 'icone' => '⚡', 'theme' => 'green',
         'categories' => $categoriesHe, 'schema' => 'partials.schema-hybride-electrique'],
    ],
])