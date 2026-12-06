# Plan de tests — Projet SERVAL

Date : 04/12/2026

Environnement : PHP 7.4.33, PHPUnit 9.6.39 et Xdebug.

## 1. Ce que je protège

| Priorité | Comportement | Preuve |
|---|---|---|
| Critique | États officiels des années clôturées | États signés dans reference/ |
| Critique | Export de paie des vacataires | Fichier accepté par la DRH le 01/07/2025 |
| Critique | Calcul des HETD | Règles métier reconstruites à l'étape 5 |
| Haute | État provisoire 2024-2025 | État transmis à la direction le 03/10/2025 |
| Haute | Protection des états figés | Déclencheurs SQLite |
| Haute | Imports Excel et CSV | Archives fournies |
| Haute | Consultation et saisie web | Comportements observés à l'étape 7 |
| Haute | Normalisation des années universitaires | Code AcademicYear et données historiques |

Le fichier reference/LISEZMOI.txt précise que les fichiers transmis à la direction et à la DRH font foi.

Mon objectif est de protéger ces comportements avant de modifier le legacy.

## 2. La pyramide des tests

| Niveau | Suite PHPUnit | Ce qui est testé | Limites | Nombre | Durée indicative |
|---|---|---|---|---:|---|
| Anciens | anciens | Tests fournis initialement | Assertions parfois insuffisantes | 17 | 0,055 s environ |
| Unitaire | unitaires | Calculs et années universitaires | Pas de parcours complet | 74 | 0,022 s |
| Fonctionnel | fonctionnels | Imports, état officiel, clôture | Pas de requête HTTP | 8 | 0,839 s |
| Bout en bout | bout-en-bout | Web, CLI et export partenaire | Pas de navigateur graphique | 3 | 0,728 s |
| Non-régression | non-regression | Comparaison avec les références | Dépend des archives disponibles | 8 | Variable |
| Régression | regression | Défauts connus | Comportements non encore corrigés | 12 | Variable |

### Données de test

Les tests unitaires utilisent des données définies directement dans les tests.

Les tests fonctionnels et E2E utilisent une copie temporaire de data/serval.sqlite.

Chaque copie est créée avant le test et supprimée après son exécution.

Les fichiers Excel et CSV proviennent des archives fournies avec SERVAL.

Les fichiers de référence ne sont jamais modifiés.

### Commandes principales

```bash
php7.4 vendor/bin/phpunit --testsuite unitaires
php7.4 vendor/bin/phpunit --testsuite fonctionnels
php7.4 vendor/bin/phpunit --testsuite bout-en-bout
php7.4 vendor/bin/phpunit --testsuite non-regression
php7.4 vendor/bin/phpunit --group defauts-connus
php7.4 vendor/bin/phpunit
```

### Résultat global

- Suite normale : 110 tests, 185 assertions, aucun échec.
- Défauts connus : 12 tests, 12 échecs attendus.
- Total : 122 tests.
- Un avertissement et un test ignoré hérités du projet initial.

### Comparaison avec les golden masters

| Référence | Résultat |
|---|---|
| État signé 2018-2019 | Identique |
| État signé 2019-2020 | Identique |
| État signé 2020-2021 | Identique |
| État signé 2021-2022 | Identique |
| État signé 2022-2023 | Identique |
| État signé 2023-2024 | Identique |
| État provisoire 2024-2025 | Identique |
| Détail provisoire 2024-2025 | Identique |
| Export de paie au 30/06/2025 | Différent |

Les huit premières références sont protégées par GoldenMasterTest.php.

L'export de paie présente des différences de séparateur, d'en-tête, de représentation des décimales, de format de date et de fins de ligne.

Les montants numériques observés correspondent, mais le format ne respecte pas le fichier accepté par la DRH.

Cette différence est protégée par un test rouge.

### Reconstruction des archives

J'ai créé une base vide indépendante avec bin/init_db.php et les cinq migrations.

J'ai ensuite importé les enseignants RH, les cinq classeurs Excel, les deux CSV de services et le fichier d'ajustements.

| Élément | Résultat |
|---|---:|
| Enseignants | 16 |
| Lignes Excel annoncées | 427 |
| Lignes CSV annoncées | 15 |
| Services réellement présents | 441 |
| Ajustements | 2 |

Quatre lignes Excel sont signalées sans enseignant. Une différence d'une ligne existe entre le nombre annoncé et le nombre réellement enregistré pour 2019-2020.

Plusieurs formats d'année universitaire coexistent dans les données importées.

| Année | Comparaison avec la référence | Explication ou piste |
|---|---|---|
| 2018-2019 | Différente | Identification des enseignants et heures manquantes |
| 2019-2020 | Différente | Identification des enseignants et ajustements historiques |
| 2020-2021 | Différente | Archive absente |
| 2021-2022 | Différente | Archive absente |
| 2022-2023 | Différente | Archive absente |
| 2023-2024 | Différente | Écarts de calcul et de décharges à approfondir |
| 2024-2025 | Différente | Écarts de services et de décharges |

La reconstruction ne permet donc pas de retrouver exactement les états historiques.

Les archives sont incomplètes et certaines différences nécessitent encore une analyse détaillée.

Cela confirme l'importance de conserver les états signés.

## 3. Les tests existants à mon arrivée

| Test | Ce qu'il affirme | Ce qu'il prouve réellement | Décision |
|---|---|---|---|
| testFormeCanonique | Normalisation | Format canonique accepté | Gardé |
| testBarreOblique | Normalisation | Format avec barre oblique accepté | Gardé |
| testAnneeCourante | Année actuelle correcte | Format uniquement | Gardé |
| testCoefficients | Coefficients corrects | Quatre coefficients du moteur web | Gardé |
| testDixHeuresDeTpFontSixVirguleSept | Calcul TP | Résultat de 6,7 HETD | Gardé |
| testGroupesEtPart | Calcul des groupes et parts | Un cas de calcul | Gardé |
| testTypeInconnuNonCompte | Type inconnu ignoré | Résultat nul | Gardé |
| testHeuresNegativesIgnorees | Heures négatives ignorées | Comportement actuel | Gardé |
| testLeCalculRetourneUnResultat | Calcul correct | Résultat non nul uniquement | Gardé |
| testTotauxParEnseignant | Totaux corrects | Présence de deux résultats | Gardé |
| testDetailEnseignant | Détail correct | Présence du résultat et de la clé total | Gardé |
| testEtatOfficielContientLesColonnes | Export correct | Présence de chaînes de caractères | Gardé |
| testExportPaieNonVide | Paie correcte | Export non vide | Gardé |
| testWebEgalOfficiel | Égalité web et officiel | Rien, car le test est ignoré | Gardé |

Je n'ai supprimé ni modifié les anciens tests.

J'ai ajouté des assertions plus précises dans de nouvelles suites.

## 4. Défauts connus

Les tests suivants appartiennent au groupe defauts-connus et sont exclus de la suite normale.

| Test ou jeu de données | Défaut décrit | Attendu / observé | Ticket | Devenu vert le |
|---|---|---|---|---|
| Coefficient TP | Différence de coefficient | 20 / 20,10 | 1 | En attente |
| Alias LAB | Type non reconnu | 20 / 0 | 1 | En attente |
| Alias PRJ | Type non reconnu | 15 / 0 | 1 | En attente |
| Alias PROJECT | Type non reconnu | 15 / 0 | 1 | En attente |
| Alias COURS | Type non reconnu | 45 / 0 | 1 | En attente |
| Part vide | Participation ignorée | 18 / 0 | 1 | En attente |
| Part avec virgule | Conversion incorrecte dans le web | 12 / 0 | 1 | En attente |
| Correction négative | Correction ignorée | -13,33 / 0 | 1 | En attente |
| Heures à recalculer | Valeur spéciale 999 comptabilisée | 0 / 499,50 | 1 | En attente |
| testPartAvecVirguleOfficiel | Conversion incorrecte dans l'officiel | 12 / 24 | 1 | En attente |
| testCacheCoherent | Cache incohérent | Calcul frais différent du cache | 1 | En attente |
| testFormatPaieConformeReference | Format partenaire incorrect | Fichier différent de la référence | 7 | En attente |

Les preuves du ticket 1 proviennent du diagnostic réalisé à l'étape 5.

Les résultats attendus correspondent aux règles métier reconstruites. Certains nécessitent encore une confirmation du client avant correction.

La preuve du défaut de paie est la comparaison avec le fichier accepté par la DRH.

Le réimport Excel créant des doublons est actuellement couvert par un test de caractérisation. Un test rouge décrivant le remplacement attendu reste à ajouter après confirmation de la règle métier.

## 5. Couverture

J'ai utilisé Xdebug pour mesurer la couverture des lignes exécutables.

| Classe | Avant | Après | Seuil | Justification |
|---|---:|---:|---:|---|
| AcademicYear | 57,58 % | 96,97 % | 95 % | Normalisation utilisée dans toute l'application |
| ServiceCalculator | 88,89 % | 100 % | 100 % | Calcul des services web |
| LegacyServiceCalculator | 70 % | 100 % | 100 % | Calcul officiel et paie |
| CsvLegacyImporter | 0 % | 92,31 % | 90 % | Import des données complémentaires |
| ExcelServiceImporter | 0 % | 44,29 % | 44 % | Préserver le niveau atteint avant migration |
| OfficialReportService | 82,14 % | 95,24 % | 95 % | Production des états officiels |
| Ensemble du code | 30,43 % | 65,84 % | 65 % | Empêcher une baisse importante de couverture |

Les seuils sont choisis à partir des mesures réelles.

La couverture globale a augmenté de 35,41 points.

Les rapports XML contiennent les mesures détaillées pour les autres classes.

### Commandes de mesure

```bash
XDEBUG_MODE=coverage php7.4 vendor/bin/phpunit \
    --testsuite anciens \
    --coverage-clover build/couverture/avant.xml

XDEBUG_MODE=coverage php7.4 vendor/bin/phpunit \
    --coverage-clover build/couverture/apres.xml
```

### Contrôle automatique

```bash
php7.4 livrables/preuves/08_verifier_couverture.php
```

Résultat : code retour 0.

Tous les seuils sont respectés.

Le script retourne un code différent de zéro si un seuil n'est pas atteint.

Il sera intégré au workflow GitHub Actions à l'étape 9.

### Rapports conservés

- livrables/preuves/couverture/avant.xml
- livrables/preuves/couverture/apres.xml

### Limites

La couverture mesure l'exécution du code, pas la justesse des résultats.

Les processus PHP séparés utilisés dans les tests E2E ne sont pas automatiquement inclus dans cette mesure.

## 6. Ce que la couverture ne dit pas

J'ai introduit cinq erreurs volontaires, une à la fois, dans une copie temporaire du projet.

| N° | Erreur introduite | Anciens tests | Nouveaux tests unitaires | Commentaire |
|---|---|---|---|---|
| M1 | ServiceCalculator : coefficient CM de 1,5 à 1 | Détectée, 1 échec | Détectée, 3 échecs | Calcul CM et total protégés |
| M2 | ServiceCalculator : coefficient TP de 0,67 à 1 | Détectée, 2 échecs | Détectée, 1 échec | Coefficient TP protégé |
| M3 | ServiceCalculator : suppression de la division par 100 | Non détectée | Détectée, 1 échec | Conversion des pourcentages protégée |
| M4 | LegacyServiceCalculator : coefficient TP de 2/3 à 1 | Non détectée | Détectée, 2 échecs | Ancien moteur et alias LAB protégés |
| M5 | AcademicYear : suppression du contrôle des années consécutives | Non détectée | Détectée, 3 échecs | Années invalides protégées |

### Score de mutation

| Suite | Mutations détectées | Score |
|---|---:|---:|
| Anciens tests | 2/5 | 40 % |
| Nouveaux tests unitaires | 5/5 | 100 % |

### Preuves

- livrables/preuves/08_mutations.py
- livrables/preuves/08_mutations_resultats.txt
- livrables/preuves/08_mutations_anciens.txt

Chaque mutation a été annulée avant la suivante.

Les suites fonctionnent de nouveau après restauration.

Le code applicatif original n'a pas été modifié.

L'empreinte SHA256 de la base originale est restée identique.

### Conclusion

J'ai augmenté la couverture globale de 30,43 % à 65,84 %.

Les nouveaux tests détectent cinq mutations contre deux pour les anciens.

Les golden masters protègent les états officiels existants.

Les défauts connus sont isolés dans une suite rouge en attendant leur correction.

La couverture et les mutations renforcent la confiance dans les tests, sans garantir l'absence de tous les défauts.