# Étape 5 — Règles métier et diagnostic du ticket 1

Date : 25 novembre 2026 — Code analysé : commit `27a85d2`.

## 1. Objectif et méthode

Cette étape sert à comprendre les règles réellement appliquées et à expliquer les différences entre le web et l'état officiel. Le ticket 1 demande un rapprochement chiffré pour 2024-2025 et, si nécessaire, 2025-2026.

J'ai comparé le code, l'historique Git, les classeurs Excel, les CSV, les états archivés et les résultats calculés. Les calculs du diagnostic ont été faits sur une copie temporaire de `data/serval.sqlite`.

**Aucune correction du code de l'application n'a été effectuée.** Le script ajouté sert uniquement à produire les preuves du diagnostic.

## 2. Règles métier reconstruites

HETD signifie « heures équivalent travaux dirigés ». La formule habituelle est :

**HETD = heures × groupes × coefficient × part de l'enseignant.**

| N° | Règle observée | Période attestée | Chemin concerné | Preuve | Statut |
|---|---|---|---|---|---|
| 1 | CM = 1,5 ; TD = 1 ; TP = 2/3 ; projet = 0,5 | Ancien moteur présent dans le commit d66f54a de 2016 ; encore utilisé pour les années ouvertes | Calcul officiel | Ancien calculateur, docs/REGLES_METIER.md, formules Excel | Établie pour ce chemin |
| 2 | Le nouveau moteur utilise TP = 0,67 et arrondit chaque ligne au centième | Depuis mars 2021, commit ed6c706 | Web | ServiceCalculator::etdLigne() ; passation de juin 2021 | Différence établie ; aucune décision métier autorisant le remplacement de 2/3 trouvée |
| 3 | COURS est traité comme CM, LAB comme TP, PRJ et PROJECT comme PROJET | Ancien moteur attesté en 2016 ; encore présent dans les classeurs | Ancien calcul et Excel | LegacyServiceCalculator ; formules Excel ; Parametres du classeur 2025-2026 | Établie dans ces sources ; ces alias sont ignorés par le nouveau moteur |
| 4 | Un type inconnu est compté comme du TD dans l'ancien moteur et Excel ; zéro dans le nouveau | Documentation de 2016 et code ; confirmé dans Excel 2025-2026 | Calculs concurrents | REGLES_METIER.md ; branche default de l'ancien moteur ; Parametres!A17 en 2025-2026 | Contradiction établie ; règle future du tutorat à faire arbitrer |
| 5 | Une part vide signifie 100 % dans le classeur 2024-2025 ; le web la compte à zéro | Format 2024-2025 introduit par 8192508 | Excel, ancien moteur, web | Services!I88 vide et K88 = 18 ; service SQLite 651 | Anomalie web établie pour ce cas |
| 6 | Les anciens classeurs utilisent des pourcentages ; le format 2024 utilise des fractions | Archives 2018, 2019, 2023 ; format 2024 introduit en octobre 2024 | Import Excel et calculs | Formules des classeurs ; ExcelServiceImporter ; commit 8192508 | Établie ; ne pas confondre 50 et 0,5 |
| 7 | Une valeur HETD imposée est utilisée directement, sans formule habituelle | Archives et code actuels ; colonne introduite par ee57185 en 2021 | Imports et calculateurs | ExcelServiceImporter::etdSaisi(), etd_impose ; responsabilités RESP | Établie ; le nouveau moteur arrondit cette valeur |
| 8 | Les heures négatives peuvent corriger un enseignement annulé | Cas attestés en 2024-2025 et 2025-2026 | Excel et ancien moteur | Services 594 et 697 ; commentaire de fermeture de groupe ; Services!K31 = -13,33 en 2024-2025 | Anomalie web établie : ces corrections sont ignorées |
| 9 | La valeur 999 signale une ligne à recalculer, et non 999 heures réalisées | Ancien moteur attesté en 2016 ; ajustement de 2019-2020 ; classeur 2025-2026 | Ancien moteur et Excel | Service 711 ; Services!G32 = 999 et M32 = 0 ; observation A RECALCULER | Anomalie web établie : 499,50 HETD sont ajoutées |
| 10 | Total officiel = total des enseignements + ajustements validés | Circuit documenté depuis 2019, commit 0749ff6 | État officiel | OfficialReportService::ligneEnseignant() ; adjustments ; archives/csv/ajustements_2024-2025.csv | Établie ; le total web n'inclut pas les ajustements |
| 11 | Une décharge diminue le service dû ; solde = total officiel − (service dû − décharges) | Décharges introduites en mars 2022, commit fdb9d37 | État officiel | DechargeRepository et OfficialReportService::ligneEnseignant() | Établie ; ne pas ajouter la décharge au total des enseignements |
| 12 | Après clôture, l'état officiel est relu depuis les snapshots | Depuis 2019 ; exception signée confirmée en juillet 2024 | Export officiel | PROCEDURE_CLOTURE.md ; OfficialReportService::lignes() ; PV du 4 juillet 2024 | Établie : conserver les états signés |
| 13 | L'ancien moteur additionne les lignes sans les arrondir puis le rapport arrondit au centième | Code officiel actuel et références | État officiel | LegacyServiceCalculator::total() ; ligneEnseignant() ; comparaison exacte du provisoire | Contradiction avec l'ancien document qui annonce un quart d'heure supérieur |

Les dates indiquent ce que les sources permettent d'attester. Elles ne prouvent pas qu'une règle n'existait pas auparavant.

## 3. Diagnostic du ticket 1

### Comment lire les tableaux

- **Officiel** : total officiel, ajustements compris.
- **Web** : total obtenu par le chemin de la page Services, avec le cache fourni.
- **Écart = web − officiel** : un nombre négatif signifie que le web affiche moins.
- **TP et arrondis** regroupe le coefficient 0,67 au lieu de 2/3 et les différences d'arrondi entre les moteurs.

### Année 2024-2025

L'export officiel généré est **identique, caractère par caractère**, à `reference/etat_services_2024-2025_provisoire.csv`. Les quatre exemples du ticket sont reproduits.

| Enseignant (matricule) | Officiel | Web | Écart | Causes de l'écart, en HETD |
|---|---:|---:|---:|---|
| Sofiane BENALI (1245) | 72,00 | 0,00 | -72,00 | LAB ignoré : -21,33 ; TP et arrondis : 0,13 ; part « 0,5 » : -24,00 ; cache ancien : -26,80 |
| Claire BERNARD (E001) | 193,00 | 193,08 | 0,08 | TP et arrondis : 0,08 |
| Marc DUBOIS (E004) | 381,83 | 397,30 | 15,47 | TP et arrondis : 0,63 ; correction négative ignorée : 13,33 ; ajustement non inclus au web : 1,50 ; arrondi du total : 0,01 |
| Hervé FONTAINE (001245) | 28,50 | 8,04 | -20,46 | TP et arrondis : 0,04 ; part vide : -8,00 ; cache ancien : -12,50 |
| Inès GARCIA (E009) | 161,67 | 161,92 | 0,25 | TP et arrondis : 0,25 |
| Nicolas LAURENT (E006) | 191,33 | 191,96 | 0,63 | TP et arrondis : 0,63 |
| Maëlle LEBŒUF (E013) | 18,00 | 18,00 | 0,00 | Aucun écart |
| Élodie LEFÈVRE (E011) | 197,00 | 179,30 | -17,70 | TP et arrondis : 0,30 ; part vide : -18,00 |
| Alice MARTIN (E003) | 197,83 | 195,12 | -2,71 | TP et arrondis : 0,29 ; ajustement non inclus au web : -3,00 |
| Jean MARTIN (E007) | 195,67 | 165,84 | -29,83 | TP et arrondis : 0,17 ; PRJ ignoré : -30,00 |
| Jean MARTIN (E008) | 388,33 | 378,78 | -9,55 | TP et arrondis : 0,45 ; SOUTIEN ignoré : -10,00 |
| Sophie MOREAU (E005) | 204,33 | 208,52 | 4,19 | TP et arrondis : 0,19 ; cache ancien : 4,00 |
| Awa N'DIAYE (000872) | 45,67 | 45,76 | 0,09 | TP et arrondis : 0,09 |
| Minh NGUYEN (E012) | 97,50 | 97,62 | 0,12 | TP et arrondis : 0,12 |
| Thomas PETIT (E002) | 191,33 | 191,52 | 0,19 | TP et arrondis : 0,19 |
| Antoine ROUX (E010) | 90,67 | 90,88 | 0,21 | TP et arrondis : 0,21 |

Les matricules distinguent les deux Jean Martin. `1245` et `001245` désignent également deux personnes différentes : les zéros de tête comptent.

### Les quatre exemples du ticket, expliqués simplement

- **Alice Martin :** 195,12 − 197,83 = **−2,71**. Le web gagne 0,29 sur les TP, mais n'inclut pas l'ajustement validé de +3,00.
- **Marc Dubois :** 397,30 − 381,83 = **+15,47**. Le web ignore une correction négative (effet +13,33), utilise les règles TP du nouveau moteur (+0,63) et n'inclut pas l'ajustement de −1,50 (effet +1,50). L'arrondi du total explique le centième restant (+0,01).
- **Élodie Lefèvre :** 179,30 − 197,00 = **−17,70**. Une part vide fait perdre 18,00 au web ; les TP ajoutent 0,30.
- **Sofiane Benali :** 0,00 − 72,00 = **−72,00**. Le cache fait perdre 26,80 par rapport au calcul web frais ; LAB est ignoré (−21,33), les TP ajoutent 0,13, et la ligne avec part « 0,5 » explique −24,00 entre les moteurs.

**Attention pour Sofiane : les deux moteurs interprètent mal « 0,5 ».** Sous PHP 7.4, le nouveau moteur la convertit en zéro. L'ancien compare cette chaîne à zéro avant de remplacer la virgule et la traite comme 100 %. Pour 24 heures à mi-part, on attend arithmétiquement 12 HETD, et non zéro ou 24. L'officiel provisoire comporte donc lui aussi une anomalie : 72,00 reproduit l'archive, mais le total serait **60,00** en corrigeant seulement cette part. Cette correction reste à valider ; l'archive ne doit pas être modifiée.

### Cache : trois valeurs anciennes identifiées

| Enseignant | Web avec cache fourni | Nouveau moteur sans cache | Effet du cache |
|---|---:|---:|---:|
| Sofiane Benali | 0,00 | 26,80 | −26,80 |
| Hervé Fontaine | 8,04 | 20,54 | −12,50 |
| Sophie Moreau | 208,52 | 204,52 | +4,00 |

Ces écarts sont reproduits sans changer les services. Cela prouve que les valeurs en cache diffèrent du calcul actuel. La cause exacte de chaque ancienne écriture du cache reste à établir ; on ne peut pas l'attribuer uniquement aux déclencheurs sans preuve supplémentaire.

### Année 2025-2026

Il n'y a pas d'état archivé de référence pour cette année dans le dépôt. La colonne Officiel provient donc du calcul actuel de l'export officiel sur la copie, et ne désigne pas un état signé.

| Enseignant (matricule) | Officiel calculé | Web | Écart | Causes de l'écart, en HETD |
|---|---:|---:|---:|---|
| Sofiane BENALI (1245) | 34,67 | 13,40 | -21,27 | LAB ignoré : -21,33 ; TP et arrondis : 0,07 ; arrondi du total : -0,01 |
| Claire BERNARD (E001) | 150,00 | 150,00 | 0,00 | Aucun écart |
| Marc DUBOIS (E004) | 240,00 | 264,48 | 24,48 | correction négative ignorée : 24,00 ; TP et arrondis : 0,48 |
| Hervé FONTAINE (001245) | 8,00 | 8,04 | 0,04 | TP et arrondis : 0,04 |
| Inès GARCIA (E009) | 67,00 | 59,00 | -8,00 | TUTORAT ignoré : -8,00 |
| Maëlle LEBŒUF (E013) | 30,00 | 18,00 | -12,00 | TUTORAT ignoré : -12,00 |
| Élodie LEFÈVRE (E011) | 93,00 | 93,20 | 0,20 | TP et arrondis : 0,20 |
| Alice MARTIN (E003) | 121,00 | 121,14 | 0,14 | TP et arrondis : 0,14 |
| Jean MARTIN (E007) | 159,67 | 659,30 | 499,63 | valeur 999 comptée : 499,50 ; TP et arrondis : 0,13 |
| Jean MARTIN (E008) | 193,00 | 183,00 | -10,00 | SOUTIEN ignoré : -10,00 |
| Sophie MOREAU (E005) | 128,00 | 128,00 | 0,00 | Aucun écart |
| Awa N'DIAYE (000872) | 18,67 | 18,76 | 0,09 | TP et arrondis : 0,09 |
| Minh NGUYEN (E012) | 73,50 | 73,50 | 0,00 | Aucun écart |
| Thomas PETIT (E002) | 142,00 | 142,00 | 0,00 | Aucun écart |
| Antoine ROUX (E010) | 84,67 | 74,80 | -9,87 | TP et arrondis : 0,13 ; TUTORAT ignoré : -10,00 |

Nicolas Laurent (E006) n'a pas de ligne de service ni d'ajustement pour cette année ; il n'apparaît dans aucun des deux rapports.

Pour Jean Martin (E007), le web compte 999 × 0,5 = **499,50 HETD** alors que le commentaire indique « à recalculer ». L'officiel exclut cette ligne et porte un avertissement. Son total est donc provisoire : il ne signifie pas que ce projet vaut définitivement zéro.

### Limite du rapprochement

Comparer les deux rapports ne détecte pas toutes les heures perdues : une ligne sans enseignant rattaché peut être absente des deux. La base contient notamment le service 677 en 2024-2025, sans teacher_id. Cette attribution doit être étudiée séparément ; je ne la modifie pas dans ce diagnostic.

## 4. Qui a raison pour chaque cause ?

| Cause | Conclusion et preuve |
|---|---|
| Coefficient TP et arrondis | Écart web par rapport aux formules historiques et au circuit officiel. Les formules utilisent 2/3 ; aucune décision trouvée pour passer à 0,67 dans les états ouverts. L'arrondi attendu reste à confirmer avec le client. |
| PRJ ou LAB ignorés | Anomalie web par rapport aux alias acceptés dans les formules Excel et l'ancien moteur. |
| Type SOUTIEN ignoré | Le web contredit la règle documentée de 2016 : type inconnu compté comme TD. Faire confirmer que cette règle est toujours applicable. |
| TUTORAT ignoré ou compté comme TD | Différence actuelle démontrée ; la règle future du tutorat nécessite l'arbitrage prévu à l'étape 14. Ne pas inventer son coefficient ni sa date d'effet. |
| Part vide comptée à zéro | Anomalie web pour les cas observés : Excel prévoit 100 %, notamment la cellule K88 du classeur 2024-2025. |
| Part « 0,5 » | Anomalie des deux moteurs sous PHP 7.4. La moitié de 24 vaut 12 ; l'officiel en compte 24 et le web zéro. |
| Correction négative ignorée | Anomalie web pour les lignes attestées : Excel calcule bien une déduction et les commentaires justifient l'annulation. |
| Valeur 999 comptée normalement | Anomalie web : le classeur donne zéro en attendant recalcul et l'ancien moteur signale la ligne. |
| Cache différent du calcul frais | Anomalie d'affichage démontrée pour les trois valeurs citées ; origine de leur ancienneté encore à préciser. |
| Ajustements absents du total web | Différence de périmètre explicable : le web affiche les enseignements, l'officiel inclut les ajustements validés. Demander si le web doit afficher aussi le total officiel ou simplement mieux nommer ses colonnes. |
| État signé 2023-2024 différent d'un recalcul | Écart historique à conserver : le PV du 4 juillet 2024 décide que l'état signé fait foi. |

## 5. Contradictions entre les sources

| Sujet | Source A | Source B | Conclusion |
|---|---|---|---|
| TP dans les anciens classeurs | Parametres!B6 affiche 0,67 | Les formules des lignes utilisent 2/3 directement | Le nombre visible dans Parametres ne suffit pas à prouver le coefficient réellement appliqué |
| TP dans le classeur 2025-2026 | Parametres!B6 affiche aussi 0,67 | Sa valeur brute est la formule =2/3 ; les lignes utilisent cette table | Le calcul utilise 2/3, malgré l'affichage arrondi |
| Arrondi | REGLES_METIER.md annonce le quart d'heure supérieur | Code et archive provisoire utilisent le centième | Ne pas réintroduire le quart d'heure sans décision client |
| Doublons | REGLES_METIER.md dit qu'ils sont supprimés à l'import | Les importateurs ajoutent des lignes sans dédoublonnage explicite repéré | Règle annoncée non démontrée ; comportement attendu à préciser avant correction |
| Moteur unique | ARCHITECTURE.md décrit tous les calculs avec le nouveau moteur | Le code et la passation de 2021 montrent une migration inachevée | La documentation décrit une cible, pas tout le fonctionnement réel |
| État 2023-2024 | Un recalcul pourrait produire d'autres valeurs | Le PV exige de conserver le signé | Le signé reste la référence pour cette année |

J'ai lu les valeurs brutes, les formules et les valeurs affichées des classeurs. Exemple important : un affichage « 0,67 » peut cacher la formule exacte `=2/3`.

## 6. Propositions, par ordre de priorité

Ces propositions sont soumises à validation ; aucune n'est appliquée ici.

1. **Avant toute signature :** faire vérifier la part de Sofiane, les corrections négatives et les lignes « à recalculer ». Ne pas considérer l'export actuel comme automatiquement exact.
2. **Rétablir un affichage fiable :** traiter le cache ancien et les pertes d'heures dues aux parts vides, aux alias et aux corrections négatives, après tests.
3. **Clarifier les règles communes :** faire valider le coefficient TP, les arrondis, les types inconnus et l'affichage des ajustements. Préserver les états déjà signés.
4. **Corriger sous protection :** écrire les tests attendus à l'étape 8, puis traiter les corrections à l'étape 15 selon l'ordre du sujet. L'évolution tutorat reste à l'étape 14.

## 7. Tests à préparer pour l'étape 8

Le sujet place les tests de régression du ticket 1 à l'étape 8. Le tableau décrit les cas à écrire ; ce ne sont pas encore des tests automatisés réalisés.

| Cas | Ce qu'il faudra vérifier |
|---|---|
| TP et arrondis | 30 h de TP à pleine part donnent 20 HETD selon les formules historiques ; fixer les cas d'arrondi après arbitrage |
| Alias | LAB donne le même résultat que TP ; PRJ et PROJECT que PROJET ; COURS que CM |
| Type inconnu | Fixer l'attendu pour SOUTIEN après confirmation de la règle ; séparer le futur TUTORAT |
| Part vide | La ligne de 18 h de TD sans part donne 18 HETD comme Excel |
| Part décimale avec virgule | 24 h de TD à « 0,5 » donnent 12 HETD ; couvrir les deux moteurs |
| Correction négative | La ligne de −20 h de TP diminue le total de 13,333… avant arrondi final |
| Valeur 999 | La ligne n'ajoute pas 499,50 HETD et reste signalée comme à recalculer |
| Cache | Comparer résultat affiché et résultat frais ; tester insertions, modifications, suppressions et variantes d'année |
| Ajustements | Alice : +3,00 ; Marc : −1,50 ; distinguer enseignements et total officiel |
| Responsabilité imposée | Une valeur etd_impose est conservée ; vérifier aussi les cas particuliers de priorité des règles |
| Décharge | Diminue le service dû dans le calcul du solde |
| Années clôturées | Les six exports signés restent identiques aux références, notamment 2023-2024 |

Les tests décrivant un défaut attendu seront rangés dans le groupe « défauts connus » tant que le défaut n'est pas corrigé. Les tests de caractérisation conserveront séparément la trace du comportement actuel.

## 8. Preuves et reproduction

Le script [05_diagnostic.php](preuves/05_diagnostic.php) crée sa propre copie temporaire de la base, appelle les services existants avec et sans cache, détaille les lignes et lit des cellules Excel représentatives.

Depuis la racine du dépôt :

```bash
php7.4 livrables/preuves/05_diagnostic.php
```

Les résultats de cette analyse sont conservés dans [05_resultats.json](preuves/05_resultats.json). Ce fichier annexe contient les chiffres détaillés ; il n'est pas nécessaire de le présenter ligne par ligne à l'oral.

Les six comparaisons d'exports signés sont identiques aux archives, ainsi que le provisoire 2024-2025. Ce sont des vérifications de reproduction, pas une validation de toutes les règles métier.

Les questions à faire trancher figurent dans [QUESTIONS_CLIENT.md](../QUESTIONS_CLIENT.md). Elles sont préparées dans le dépôt et n'ont pas été envoyées au professeur ; aucune réponse client n'est supposée.

## 9. Ce que je peux expliquer au professeur

« J'ai reproduit les différences du ticket sur une copie de la base. Elles ont plusieurs causes : les règles des deux moteurs, les ajustements et un ancien cache. J'ai aussi montré que l'officiel peut contenir une erreur. J'ai comparé les résultats aux formules Excel et aux archives, puis distingué les anomalies, les différences normales et les décisions à demander au client. Je n'ai corrigé aucun code. »
