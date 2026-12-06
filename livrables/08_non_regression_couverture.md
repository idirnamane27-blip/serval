# Étape 8 — Non-régression, régression et couverture

Date : 04/12/2026

## 1. Objectif

J'ai renforcé les tests de SERVAL afin de protéger les comportements existants avant de modifier le code applicatif.

## 2. Non-régression

J'ai comparé automatiquement les exports avec les fichiers du dossier reference/.

Résultat : 8 tests réussis, 14 assertions, en 0,050 seconde.

Les états officiels et le détail provisoire correspondent aux références. L'export de paie présente des différences de format.

## 3. Régression

J'ai créé 12 tests rouges pour documenter les défauts connus, notamment les écarts entre les calculs web et officiels du ticket 1.

Ces tests sont isolés dans le groupe defauts-connus.

## 4. Reconstruction des archives

J'ai reconstruit une base indépendante contenant 16 enseignants, 441 lignes de service et 2 ajustements.

Les états reconstruits diffèrent des références historiques, notamment en raison des archives manquantes, des homonymes et des ajustements historiques.

## 5. Couverture

| Indicateur | Avant | Après |
|---|---:|---:|
| Lignes | 30,43 % | 65,84 % |
| Méthodes | 30,77 % | 57,69 % |
| Classes entièrement couvertes | 5,56 % | 22,22 % |

J'ai automatisé le contrôle des seuils de couverture. Tous les seuils définis sont respectés.

## 6. Tests de mutation

| Mutation | Fichier et ligne | Anciens tests | Nouveaux tests |
|---|---|---|---|
| M1 | ServiceCalculator.php:14 | Détectée | Détectée |
| M2 | ServiceCalculator.php:16 | Détectée | Détectée |
| M3 | ServiceCalculator.php:46 | Non détectée | Détectée |
| M4 | LegacyServiceCalculator.php:55 | Non détectée | Détectée |
| M5 | AcademicYear.php:33 | Non détectée | Détectée |

Les anciens tests détectent 2 mutations sur 5, contre 5 sur 5 pour les nouveaux tests unitaires.

Les mutations ont été réalisées dans une copie temporaire du projet.

## 7. Conclusion

La suite normale contient désormais 110 tests et 185 assertions, sans échec, avec un avertissement et un test ignoré hérités du legacy.

Les 12 tests rouges restent en attente de correction.

Le code applicatif, la base originale et les références n'ont pas été modifiés.

Le plan détaillé des tests est disponible dans PLAN_DE_TESTS.md et les preuves sont conservées dans livrables/preuves/.