# Étape 6 — Tests unitaires et de caractérisation

Commit testé : `5f6afe3`

PHP : 7.4.33

PHPUnit : 9.6.39

## 1. Objectif

J'ai créé des tests unitaires pour vérifier le comportement actuel de SERVAL avant de modifier son code.

Un test de caractérisation vérifie ce que fait actuellement le programme, même si son comportement semble incorrect.

## 2. Périmètre des tests

| Classe testée | Objectif | Nombre de nouveaux tests |
|---|---|---:|
| ServiceCalculator | Vérifier le moteur web | 29 |
| LegacyServiceCalculator | Vérifier l'ancien moteur | 28 |
| AcademicYear | Vérifier les années universitaires | 17 |
| Total | | 74 |

Ces classes peuvent être testées sans utiliser la base de données.

## 3. Organisation des tests

J'ai créé trois fichiers dans le dossier `tests/Unit/` :

- ServiceCalculatorCaracterisationTest.php
- LegacyServiceCalculatorCaracterisationTest.php
- AcademicYearCaracterisationTest.php

J'ai également configuré `phpunit.xml.dist` pour séparer les anciens tests des nouveaux tests unitaires.

## 4. Comportements caractérisés

| Comportement | Entrée | Résultat observé |
|---|---|---|
| Coefficient CM | 10 heures | 15 HETD |
| Coefficient TD | 10 heures | 10 HETD |
| Coefficient TP web | 10 heures | 6,7 HETD |
| Coefficient projet | 10 heures | 5 HETD |
| Participation à 50 % | 10 heures TD | 5 HETD |
| HETD imposées | 25 | 25 HETD |
| Normalisation | 24/25 | 2024-2025 |
| Année incohérente | 2024-2026 | Exception |

Les autres comportements sont détaillés dans les jeux de données des trois fichiers de tests.

### 4.1. Inventaire détaillé des comportements testés

Les noms des cas correspondent aux jeux de données utilisés dans mes fichiers de tests.

#### ServiceCalculator — 29 tests

Pour les calculs suivants, la ligne de départ contient 10 heures de TD, un groupe et une participation de 100 %, sauf indication contraire.

| N° | Cas testé | Résultat observé |
|---:|---|---|
| 1 | Coefficient CM | 15 HETD |
| 2 | Coefficient TD | 10 HETD |
| 3 | Coefficient TP | 6,7 HETD |
| 4 | Coefficient projet | 5 HETD |
| 5 | Deux groupes | 20 HETD |
| 6 | Zéro groupe | 10 HETD |
| 7 | Groupe négatif (-2) | 10 HETD |
| 8 | Demi-part (0,5) | 5 HETD |
| 9 | Part en pourcentage (50) | 5 HETD |
| 10 | Part nulle (0) | 0 HETD |
| 11 | Part négative (-0,5) | -5 HETD |
| 12 | Heures négatives | 0 HETD |
| 13 | Heures nulles | 0 HETD |
| 14 | Heures 999 | 999 HETD |
| 15 | Heures très grandes (100000) | 100000 HETD |
| 16 | Type inconnu | 0 HETD |
| 17 | Type vide | 0 HETD |
| 18 | Casse et espaces (' cm ') | 15 HETD |
| 19 | HETD imposé (25) | 25 HETD |
| 20 | HETD imposé zéro | 0 HETD |
| 21 | HETD imposé vide | 10 HETD |
| 22 | Arrondi imposé (12,345) | 12,35 HETD |
| 23 | Part avec virgule ('0,5') | 0 HETD |
| 24 | Heures sous forme de texte ('12') | 12 HETD |
| 25 | Heures avec virgule ('10,5') | 10 HETD |
| 26 | Part null | 0 HETD |
| 27 | Ligne vide | 0 HETD |
| 28 | Total vide | 0 HETD |
| 29 | Total de deux lignes (10 CM + 20 TD) | 35 HETD |

Preuve : `ServiceCalculator::etdLigne()` et `ServiceCalculator::total()`.

Observation : les calculs habituels fonctionnent selon les coefficients du moteur web. Les participations négatives, les nombres avec virgule et les heures égales à 999 nécessitent une attention particulière.

#### LegacyServiceCalculator — 28 tests

La ligne de départ contient cette fois 30 heures de TD, un groupe et une participation de 100 %, sauf indication contraire.

| N° | Cas testé | Résultat observé |
|---:|---|---|
| 1 | Coefficient CM | 45 HETD |
| 2 | Coefficient TD | 30 HETD |
| 3 | Coefficient TP | 20 HETD |
| 4 | Coefficient projet | 15 HETD |
| 5 | Alias COURS | 45 HETD |
| 6 | Alias LAB | 20 HETD |
| 7 | Alias PRJ | 15 HETD |
| 8 | Alias PROJECT | 15 HETD |
| 9 | Type inconnu | 30 HETD |
| 10 | Type vide | 30 HETD |
| 11 | Type commenté (#TD) | 0 HETD |
| 12 | Zéro groupe | 30 HETD |
| 13 | Groupe négatif (-1) | -30 HETD |
| 14 | Part zéro | 30 HETD |
| 15 | Demi-part (0,5) | 15 HETD |
| 16 | Part en pourcentage (50) | 15 HETD |
| 17 | Part avec virgule ('0,5') | 30 HETD |
| 18 | Part négative (-0,5) | -15 HETD |
| 19 | Heures négatives (-10) | -10 HETD |
| 20 | Heures 999 | 0 HETD |
| 21 | Heures très grandes (100000) | 100000 HETD |
| 22 | HETD imposé (25) | 25 HETD |
| 23 | HETD imposé zéro | 0 HETD |
| 24 | HETD imposé vide | 30 HETD |
| 25 | Absence d'arrondi (12,345) | 12,345 HETD |
| 26 | Casse et espaces (' cm ') | 45 HETD |
| 27 | Compteur à recalculer après une ligne 999 | 1 |
| 28 | Total vide | 0 HETD |

Preuve : `LegacyServiceCalculator::calculerLigne()` et `LegacyServiceCalculator::total()`.

Observation : l'ancien moteur accepte davantage de types d'enseignement. Certaines règles sont différentes du moteur web et doivent être confirmées avec le client.

#### AcademicYear — 17 tests

| N° | Entrée | Résultat observé |
|---:|---|---|
| 1 | 2024-2025 | 2024-2025 |
| 2 | 2024/2025 | 2024-2025 |
| 3 | 24-25 | 2024-2025 |
| 4 | 24/25 | 2024-2025 |
| 5 | 20242025 | 2024-2025 |
| 6 | '2024' | 2024-2025 |
| 7 | Nombre entier 2024 | 2024-2025 |
| 8 | Année avec espaces | 2024-2025 |
| 9 | 98-99 | 1998-1999 |
| 10 | 99-00 | 1999-2000 |
| 11 | Texte 'bonjour' | Exception |
| 12 | Chaîne vide | Exception |
| 13 | null | Exception |
| 14 | 2024-2026 | Exception |
| 15 | 2025-2024 | Exception |
| 16 | 69-70 | Exception |
| 17 | Variantes de 2024 | Les six formats reconnus |

Preuve : `AcademicYear::normalize()` et `AcademicYear::variants()`.

Observation : la normalisation accepte plusieurs formats et rejette les années incohérentes. La limite 69-70 est liée à la règle utilisée pour déterminer le siècle.

### Avis sur les comportements

| Comportement | Avis |
|---|---|
| Calculs avec les coefficients habituels | Conforme aux coefficients de chaque moteur |
| Différence du coefficient TP | À faire arbitrer |
| Participation égale à zéro | À faire arbitrer |
| Participation écrite avec une virgule | Douteux |
| Participation ou groupes négatifs | Douteux |
| Traitement des heures 999 | À faire arbitrer |
| Arrondis différents | À faire arbitrer |
| Normalisation des années | Conforme aux formats documentés |
| Limite 69-70 | À faire arbitrer |

Les 74 tests caractérisent le comportement actuel du programme. Leur réussite ne signifie pas que toutes les règles métier sont correctes.

## 5. Cas limites

J'ai testé des valeurs inhabituelles pour observer les réactions du programme.

| Paramètre | Valeurs testées |
|---|---|
| Heures | Zéro, négatives, 999, très grandes, texte |
| Groupes | Zéro, négatifs, plusieurs groupes |
| Participation | Zéro, négative, pourcentage, virgule, null |
| Type | Vide, inconnu, minuscules, espaces |
| HETD imposées | Zéro, vide, valeur décimale |
| Année | Vide, invalide, formats courts, changement de siècle |

## 6. Comparaison des deux moteurs

Pour une ligne de 30 heures avec un groupe :

| Cas | Moteur web | Ancien moteur |
|---|---:|---:|
| TP à 100 % | 20,10 | 20 |
| TD avec participation à zéro | 0 | 30 |
| TD avec participation '0,5' | 0 | 30 |
| Type inconnu à 100 % | 0 | 30 |
| TD avec 999 heures à 100 % | 999 | 0 |

Ces différences confirment que les deux moteurs n'appliquent pas toujours les mêmes règles.

## 7. Découverte pendant les tests

Un test a initialement échoué pour une participation écrite sous la forme '0,5'.

Je pensais obtenir 15 HETD avec l'ancien moteur, mais le résultat observé était de 30 HETD.

En PHP 7.4, la comparaison avec zéro entraîne le remplacement de cette participation par 100 %.

J'ai adapté la valeur attendue du test pour caractériser le comportement réel, sans corriger le calculateur.

## 8. Analyse des anciens tests

| Test existant | Limite constatée |
|---|---|
| testLeCalculRetourneUnResultat | Ne vérifie pas la valeur exacte du résultat |
| testTotauxParEnseignant | Vérifie le nombre de résultats, pas les montants |
| testDetailEnseignant | Vérifie la présence du total, pas sa valeur |
| testEtatOfficielContientLesColonnes | Vérifie seulement la présence de certains textes |
| testExportPaieNonVide | Ne vérifie pas la conformité du fichier |
| testWebEgalOfficiel | Test ignoré |
| testAnneeCourante | Vérifie uniquement le format de l'année |

Les anciens tests ont été conservés sans modification.

## 9. Éléments non testés unitairement

| Élément | Raison |
|---|---|
| Imports Excel | Nécessitent des fichiers |
| Repositories | Nécessitent une base SQLite |
| Exports officiels | Nécessitent des données |
| Clôture des années | Nécessite une base de données |
| Bascule au 1er septembre | Dépend de l'horloge système |

Ces éléments seront étudiés dans les prochaines étapes.

## 10. Résultats des tests

Commande principale :

`php7.4 vendor/bin/phpunit --testsuite unitaires`

| Exécution | Tests | Assertions | Échecs | Durée |
|---|---:|---:|---:|---:|
| Tests unitaires | 74 | 74 | 0 | 0,022 s |
| Ordre aléatoire | 74 | 74 | 0 | 0,028 s |
| Suite complète | 91 | 94 | 0 | 0,055 s |

Les nouveaux tests ne nécessitent ni base de données, ni fichier de données, ni horloge système.

La suite complète conserve un avertissement lié à assertRegExp() et un ancien test ignoré.

## 11. Conclusion

J'ai ajouté 74 tests pour caractériser le fonctionnement actuel de SERVAL.

Les tests ont confirmé plusieurs différences entre les deux moteurs de calcul, notamment concernant les coefficients, les participations et les valeurs particulières.

Ces comportements devront être confrontés aux règles métier avant toute correction.

Tous les nouveaux tests passent, même dans un ordre aléatoire.

Aucun code applicatif n'a été modifié.