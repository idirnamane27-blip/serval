# Étape 7 — Tests fonctionnels et de bout en bout

Date : 04/12/2026

Commit applicatif testé : `5f6afe3` (HEAD avant enregistrement des nouveaux tests).

PHP : 7.4.33

PHPUnit : 9.6.39

## 1. Environnement de test

Mon objectif est de vérifier le fonctionnement de SERVAL dans des conditions proches de son utilisation réelle, sans modifier le code applicatif.

| Élément | Choix | Justification |
|---|---|---|
| Base de données | Copie de `data/serval.sqlite` | Utiliser le véritable schéma et les données fournies |
| Isolation | Une copie temporaire par test | Éviter les interactions entre les tests |
| Nettoyage | Suppression après chaque test | Ne pas conserver les données de test |
| Excel | Services_2024-2025.xlsx | Utiliser un classeur fourni |
| CSV | vacataires_2024-2025.csv | Tester les imports complémentaires |
| Variable d'environnement | SERVAL_DB | Rediriger l'application vers la copie |
| Serveur web | Serveur PHP sur un port libre | Tester les véritables pages web |
| Fuseau horaire | Environnement local, non forcé | Les tests ne vérifient pas les changements de date à minuit |

# Partie A — Tests fonctionnels

## 2. Fonctions couvertes

| Fonction | Classes traversées | État de départ et action | Résultat observé | Test | Avis |
|---|---|---|---|---|---|
| Import Excel | ExcelServiceImporter, repositories | Base fournie, import du classeur | 105 lignes ajoutées, 210 au total pour cette source, journal OK | testImportExcel | Douteux pour le réimport |
| Import CSV | CsvLegacyImporter, repositories | Base fournie, import des vacataires | 9 lignes ajoutées, 18 au total pour cette source, journal OK | testImportCsv | Douteux pour le réimport |
| Réimport Excel | ExcelServiceImporter | Deux imports successifs | 105 puis 210 puis 315 lignes | testReimportExcelAjouteDesDoublons | Douteux |
| Fichier absent | ExcelServiceImporter | Chemin inexistant | Exception Fichier illisible | testFichierExcelInexistant | Conforme |
| État officiel | Importateurs, OfficialReportService | Import Excel et CSV puis calcul | 16 enseignants, E001 : 386 HETD et solde de 194 | testEtatOfficielApresImports | Caractérisation |
| Clôture | OfficialReportService, SnapshotRepository, YearRepository | Année ouverte puis clôture | Année clôturée et état officiel conservé | testClotureFigeEtatOfficiel | Conforme |
| Modification d'un état signé | PDO, déclencheur SQLite | Tentative de modification | Exception PDO | testModificationEtatSigneInterdite | Conforme |
| Suppression d'un état signé | PDO, déclencheur SQLite | Tentative de suppression | Exception PDO | testSuppressionEtatSigneInterdite | Conforme |

## 3. Effets au-delà du résultat attendu

| Action | Tables concernées | Effets observés ou identifiés |
|---|---|---|
| Import Excel | services, import_log | Ajout des services et journal OK |
| Import CSV | services, import_log | Ajout des services et journal OK |
| Clôture | snapshots, annees | Création des états figés et changement du statut |
| Saisie web | services | Nouvelle ligne avec la source web |
| Insertion d'un service | cache_totaux | Invalidation prévue par le déclencheur trg_services_ai_cache |

Les insertions et le journal sont vérifiés par les tests. L'invalidation du cache est identifiée dans le schéma SQLite mais n'est pas encore vérifiée par une assertion spécifique.

## 4. La même action, deux fois

J'ai testé le réimport d'un même classeur Excel.

| État initial | Premier import | Deuxième import | Identique ? |
|---:|---:|---:|---|
| 105 lignes | 210 lignes | 315 lignes | Non |

Le programme ajoute les lignes sans remplacer celles déjà présentes.

Ce comportement montre que l'import n'est pas idempotent : répéter la même opération modifie à nouveau les données.

Je conserve ce comportement dans les tests de caractérisation, sans le corriger à cette étape.

## 5. Situations anormales

| Situation | Résultat | État de la base |
|---|---|---|
| Classeur inexistant | RuntimeException : Fichier illisible | Aucun import effectué selon le code |
| Modification d'un état signé | PDOException : modification interdite | Modification refusée |
| Suppression d'un état signé | PDOException : suppression interdite | Suppression refusée |

Les exceptions sont vérifiées automatiquement. Le contenu complet de la base et du journal après chaque erreur n'est pas encore comparé.

# Partie B — Tests de bout en bout

## 6. Parcours testés

| Parcours | Interface | Étapes et vérifications | Test |
|---|---|---|---|
| Consultation et saisie | Web HTTP | Accueil, liste des services, fiche enseignant, formulaire, ajout d'une ligne, redirection et vérification en base | testConsultationEtSaisie |
| Import et export | Ligne de commande | Import Excel, import CSV, export officiel, clôture, nouvel export identique | testParcoursImportExport |
| Export partenaire | Fichier CSV | En-tête, nombre de lignes, statut VAC, année, HETD numérique et date d'arrêté | testFichierPartenairePaie |

Pour le parcours web, j'ajoute une ligne fictive de 10 heures de TD avec le code UE_TEST_E2E.

Je vérifie que cette ligne apparaît sur la fiche de l'enseignant E001 et dans la base temporaire.

## 7. Fichiers produits

| Fichier | Destinataire | Vérifications |
|---|---|---|
| État officiel CSV | Administration | En-tête, valeurs observées pour E001, contenu identique avant et après clôture |
| Export de paie CSV | DRH | En-tête, 4 lignes de données, 7 colonnes, statut VAC, année et date d'arrêté |

L'export de paie utilise actuellement la virgule comme séparateur et une date au format AAAA-MM-JJ.

Ce format est différent du contrat DRH étudié précédemment, qui demande notamment un séparateur point-virgule et une date au format JJ/MM/AAAA.

Le test caractérise le format actuel. Il ne valide pas sa conformité au contrat partenaire.

La comparaison exhaustive des fichiers avec les références archivées sera réalisée à l'étape 8.

## 8. Mise en œuvre

J'ai créé les fichiers suivants :

- `tests/Functional/DatabaseTestCase.php`
- `tests/Functional/ImportTest.php`
- `tests/Functional/OfficialReportTest.php`
- `tests/Functional/ClotureTest.php`
- `tests/E2E/CliTest.php`
- `tests/E2E/WebTest.php`

La classe DatabaseTestCase prépare une copie temporaire avant chaque test avec setUp() et la supprime avec tearDown().

Les commandes CLI utilisent PHP_BINARY pour employer la même version de PHP que PHPUnit.

Le serveur web est lancé avec proc_open() sur un port disponible. Le test attend que le serveur accepte les connexions avant d'envoyer les requêtes HTTP.

Le serveur est arrêté avec proc_terminate() et proc_close().

J'ai ajouté les suites fonctionnels et bout-en-bout dans phpunit.xml.dist.

# Partie C — Ensemble

## 9. Isolation et stabilité

### Résultats des exécutions

| Exécution | Fonctionnels | E2E |
|---|---|---|
| Initiale | 8 tests, 29 assertions, 0,839 s | 3 tests, 48 assertions, 0,728 s |
| 1 | OK — 0,688 s | OK — 0,878 s |
| 2 | OK — 0,667 s | OK — 0,908 s |
| 3 | OK — 0,715 s | OK — 0,731 s |
| Ordre aléatoire | OK — 0,757 s | OK — 0,892 s |

Graine aléatoire : 1796393844.

### Commandes utilisées

```bash
php7.4 vendor/bin/phpunit --testsuite fonctionnels
php7.4 vendor/bin/phpunit --testsuite bout-en-bout

php7.4 vendor/bin/phpunit --testsuite fonctionnels --order-by=random
php7.4 vendor/bin/phpunit --testsuite bout-en-bout --order-by=random

php7.4 vendor/bin/phpunit
```

### Protection de la base originale

J'ai utilisé la commande :

```bash
sha256sum data/serval.sqlite
```

L'empreinte obtenue avant et après les tests est identique :

```text
938c8d88d1547068b0662e2071ac46b3d1e5311b2702e4b53423bd3aaefc46b7
```

Cela confirme que le contenu de la base originale n'a pas été modifié pendant les tests.

### Résultat global

| Indicateur | Résultat |
|---|---|
| Nouveaux tests fonctionnels | 8 |
| Nouveaux tests E2E | 3 |
| Nouvelles assertions | 77 |
| Ensemble des tests | 102 |
| Ensemble des assertions | 171 |
| Échecs | 0 |
| Avertissements | 1 |
| Tests ignorés | 1 |
| Durée totale | 1,980 s |

L'avertissement concerne l'utilisation de assertRegExp() dans un ancien test. Le test ignoré était déjà présent dans le projet initial.

## 10. Ce que ces tests ont révélé

| Constat | Niveau | Pourquoi les tests unitaires ne le voyaient pas | Suite donnée |
|---|---|---|---|
| Réimport créant des doublons | Fonctionnel | Nécessite un fichier et une base | Défaut connu, étape 8 |
| Format de paie différent du contrat DRH | E2E | Nécessite l'exécution de l'export complet | Défaut connu, étape 8 |
| Protection des états signés | Fonctionnel | Dépend des déclencheurs SQLite | Comportement à conserver |
| Saisie web enregistrée correctement | E2E | Nécessite une requête HTTP et une base | Comportement à conserver |

## 11. Ce qui n'est pas couvert

Je n'ai pas encore testé exhaustivement :

- Tous les formats historiques des classeurs Excel.
- Les fichiers CSV mal formés.
- Les effets précis des imports sur le cache.
- Le refus d'une deuxième clôture.
- Les erreurs liées aux années clôturées lors des imports.
- La conformité complète du fichier DRH.
- Les changements de date et de fuseau horaire.
- Les performances avec un grand volume de données.

Ces éléments pourront alimenter les prochaines étapes du projet.

Le ticket 10, facultatif à cette étape, n'a pas été traité.

## 12. Forme des tests

Mes tests suivent trois étapes :

1. Préparation : création d'une copie de la base et des objets nécessaires.
2. Action : exécution de la fonctionnalité.
3. Vérification : comparaison du résultat obtenu avec le comportement observé.

Chaque test est indépendant et peut être exécuté plusieurs fois.

Les tests fonctionnels utilisent directement les classes de SERVAL. Les tests E2E utilisent les véritables interfaces web et CLI.

## 13. Synthèse

J'ai ajouté 11 tests fonctionnels et de bout en bout.

Ils protègent les imports, les exports, la clôture et la saisie web.

Les trois exécutions successives et l'exécution aléatoire sont réussies.

La base originale est restée intacte.

J'ai confirmé que le réimport Excel ajoute des doublons.

J'ai également identifié un écart entre le format de paie actuel et le contrat DRH.

Les états signés sont protégés par SQLite.

Je dois confirmer avec le client les règles de remplacement lors d'un réimport et le format partenaire attendu.

Aucune correction du code applicatif n'a été effectuée.

Ces tests constituent un filet de sécurité supplémentaire avant les futures modifications de SERVAL.