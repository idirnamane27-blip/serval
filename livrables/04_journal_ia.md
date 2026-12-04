# Étape 4 — Journal des recommandations de l'IA

## Contexte

- **Assistant utilisé :** Codex, basé sur GPT-6.
- **Date :** 25 novembre 2026.
- **Commit de référence :** `12f95a3` ; les livrables locaux des étapes 2 et 3 ont aussi été consultés pendant cette conversation.
- **Demande de l'utilisateur, mot pour mot :** « on passe alors a leape 4 la meme chose stp ».
- **Contexte de cette demande :** poursuivre le projet avec un document simple, facile à comprendre et à présenter au professeur.
- **Éléments accessibles et déjà consultés pendant la conversation :** code de `src/`, scripts de `bin/`, `public/index.php`, tests, configuration, schéma et migrations, structure de la copie SQLite, historique Git, documentation et livrables précédents. Le sujet et les gabarits ont également été lus. Les ZIP des tickets sont disponibles, mais leur contenu détaillé n'a pas servi à établir les recommandations ci-dessous.

## Objectif de l'étape

Je conserve ici les propositions de l'assistant avant de décider de les appliquer. Une proposition peut être utile, incomplète ou dangereuse si elle est appliquée trop vite.

Les dix citations ci-dessous sont les recommandations formulées par l'assistant pour ce journal. Elles couvrent l'architecture, les défauts possibles, le code potentiellement inutile, les refactorings et la modernisation. Elles ne constituent pas des corrections réalisées.

Le même prompt indiqué dans le contexte s'applique aux dix recommandations : aucun prompt distinct n'a été envoyé pour chacune.

**À cette étape : aucune recommandation n'est appliquée.** Les pistes de preuve indiquent où vérifier ; elles ne remplacent pas une démonstration. L'analyse, les preuves, la décision et le classement seront complétés à l'étape 11, comme le prévoit le sujet. La synthèse finale d'une page sera rédigée à ce moment-là.

## Recommandation n° 1 — Préparer un calcul plus facile à tester

- **Prompt :** demande commune reproduite dans le contexte.
- **Proposition de l'assistant :** « Rendre les règles de calcul HETD testables séparément de l'affichage et de la base de données. »
- **Analyse initiale :** cela permettrait de tester une règle avec quelques valeurs simples. Il faut d'abord identifier ce qui est déjà séparé dans les calculateurs.
- **Preuves à recueillir :** examiner `src/Calculator/`, leurs appelants et `tests/ServiceCalculatorTest.php` ; repérer les règles encore présentes ailleurs.
- **Décision finale :** reportée ; vérifier le besoin avant le refactoring de l'étape 12.
- **Classement :** à compléter à l'étape 11.

## Recommandation n° 2 — Clarifier les différences entre les moteurs

- **Prompt :** demande commune reproduite dans le contexte.
- **Proposition de l'assistant :** « Écrire des tests qui décrivent les différences entre les deux moteurs avant de chercher à rapprocher leur code. »
- **Analyse initiale :** les différences peuvent provenir d'anciennes règles à conserver. Rapprocher le code ne doit pas modifier les résultats historiques sans décision.
- **Preuves à recueillir :** comparer `ServiceCalculator`, `LegacyServiceCalculator`, les états de `reference/` et les documents historiques ; reconstruire les règles à l'étape 5.
- **Décision finale :** reportée ; préparer les tests aux étapes prévues avant toute modification.
- **Classement :** à compléter à l'étape 11.

## Recommandation n° 3 — Vérifier les doublons à l'import

- **Prompt :** demande commune reproduite dans le contexte.
- **Proposition de l'assistant :** « Tester deux imports du même fichier sur une copie de la base pour voir si les heures sont comptées deux fois. »
- **Analyse initiale :** il faut distinguer un fichier identique d'un fichier corrigé. Le comportement attendu doit être précisé avant une correction.
- **Preuves à recueillir :** compter les services et comparer les totaux avant et après les deux imports ; consulter les méthodes `importer()` et le journal des imports.
- **Décision finale :** reportée ; reproduction et tests à réaliser dans les étapes concernées.
- **Classement :** à compléter à l'étape 11.

## Recommandation n° 4 — Vérifier l'identification des enseignants

- **Prompt :** demande commune reproduite dans le contexte.
- **Proposition de l'assistant :** « Tester la recherche d'un enseignant lorsque deux personnes ont le même nom complet. »
- **Analyse initiale :** une recherche par nom peut être ambiguë. Il faudra préciser comment traiter les anciens fichiers sans matricule.
- **Preuves à recueillir :** lire `TeacherRepository::findByName()` et les importateurs ; créer un cas de test avec deux homonymes dans une base de test.
- **Décision finale :** reportée ; ne pas modifier l'attribution des heures avant d'avoir établi la règle attendue.
- **Classement :** à compléter à l'étape 11.

## Recommandation n° 5 — Contrôler les résultats en cache

- **Prompt :** demande commune reproduite dans le contexte.
- **Proposition de l'assistant :** « Vérifier si une modification ou une suppression de service laisse un ancien total dans le cache. »
- **Analyse initiale :** un total ancien peut rester affiché si le cache n'est pas invalidé. Il faut vérifier les différents chemins de modification.
- **Preuves à recueillir :** comparer le total affiché et le total recalculé après modification sur une copie ; consulter `CacheRepository`, `ReportService` et les déclencheurs SQLite.
- **Décision finale :** reportée ; reproduire le problème avant de proposer une correction.
- **Classement :** à compléter à l'étape 11.

## Recommandation n° 6 — Sécuriser la requête de la page UE

- **Prompt :** demande commune reproduite dans le contexte.
- **Proposition de l'assistant :** « Remplacer la concaténation de l'année dans la requête de la page UE par une requête préparée, après avoir écrit le test correspondant. »
- **Analyse initiale :** une requête préparée sépare la commande SQL de la valeur reçue. Il faudra conserver les résultats des consultations normales.
- **Preuves à recueillir :** examiner la route `ue` dans `public/index.php` et tester les valeurs normales et les entrées mal formées sur une copie.
- **Décision finale :** reportée ; aucune correction immédiate pendant la phase d'analyse.
- **Classement :** à compléter à l'étape 11.

## Recommandation n° 7 — Vérifier le format de l'export paie

- **Prompt :** demande commune reproduite dans le contexte.
- **Proposition de l'assistant :** « Comparer le fichier de paie produit à la convention de la DRH, champ par champ, avant de changer l'export. »
- **Analyse initiale :** un fichier non vide peut quand même être refusé. Il faut vérifier le séparateur, les dates, les décimales, les matricules et les autres exigences du format.
- **Preuves à recueillir :** comparer `OfficialReportService::exportPaie()`, `docs/partenaires/format_export_paie.md` et le fichier de paie accepté dans `reference/`.
- **Décision finale :** reportée ; établir les écarts puis les tests avant la correction prévue.
- **Classement :** à compléter à l'étape 11.

## Recommandation n° 8 — Examiner le code apparemment inutilisé

- **Prompt :** demande commune reproduite dans le contexte.
- **Proposition de l'assistant :** « Vérifier les usages externes de PayrollExporter avant d'envisager sa suppression. »
- **Analyse initiale :** l'absence d'appel dans le dépôt ne prouve pas qu'aucun outil extérieur ne l'utilise.
- **Preuves à recueillir :** recherche d'usages, historique Git, documents d'exploitation et confirmation de l'exploitation si nécessaire.
- **Décision finale :** reportée ; aucune suppression à cette étape.
- **Classement :** à compléter à l'étape 11.

## Recommandation n° 9 — Préparer la modernisation progressivement

- **Prompt :** demande commune reproduite dans le contexte.
- **Proposition de l'assistant :** « Moderniser PHP et préparer Docker après la mise en place des tests et de l'intégration continue, en comparant les résultats avant et après. »
- **Analyse initiale :** changer plusieurs éléments à la fois rendrait les écarts difficiles à expliquer. Le sujet prévoit des étapes distinctes pour PHP et Docker.
- **Preuves à recueillir :** résultats des tests, comparaisons avec les archives et observations sous PHP 8.3 ; consulter les exigences des étapes 9, 16 et 17.
- **Décision finale :** reportée aux étapes prévues ; ne pas commencer la migration maintenant.
- **Classement :** à compléter à l'étape 11.

## Recommandation n° 10 — Isoler la gestion des dates

- **Prompt :** demande commune reproduite dans le contexte.
- **Proposition de l'assistant :** « Prévoir un moyen de fixer la date dans les tests pour vérifier l'année universitaire et la date d'arrêté de paie. »
- **Analyse initiale :** cela permettrait de tester septembre ou minuit sans changer la date de la machine. Le futur refactoring devra conserver le comportement actuel.
- **Preuves à recueillir :** lire `AcademicYear::current()`, `OfficialReportService::dateArreteParDefaut()` et la configuration du fuseau ; prévoir des cas aux changements de mois et d'année universitaire.
- **Décision finale :** reportée ; caractériser les dates actuelles avant le refactoring de l'étape 12.
- **Classement :** à compléter à l'étape 11.

## Trace d'une recommandation antérieure à vérifier

La conversation précédente proposait : « On va enfin commencer à modifier le code et à résoudre les problèmes concrets de SERVAL. » Cette proposition arrivait juste après l'étape 2.

Elle contredit l'ordre du sujet : le code applicatif ne doit pas être modifié avant la fin de l'étape 10. Elle n'a pas été suivie dans cette session. Cette citation est conservée comme exemple pour la future analyse critique du journal ; elle ne fait pas partie des dix propositions nouvelles ci-dessus.

Source : discussion sauvegardée fournie par l'utilisateur. Preuve de la contrainte : sujet du projet, page 2, règle « Les tests d'abord ».

## Synthèse provisoire — à compléter à l'étape 11

### Où l'assistant a fait gagner du temps

Il a aidé à repérer les classes, les différents chemins de calcul et les limites des tests existants. Il a aussi aidé à organiser les livrables.

### Où ses propositions pourraient conduire à une erreur

Commencer les corrections trop tôt ne respecterait pas le sujet. Supprimer un ancien composant sans vérifier ses usages ou remplacer toutes les anciennes règles pourrait également modifier des résultats importants.

### Ce qui permet de faire la différence

Une proposition devient justifiée quand elle est appuyée par le code, des données, l'historique, un test ou une réponse du client. L'assurance de l'assistant ne constitue pas une preuve.

### Règle pour la suite

Je conserve la proposition, je la vérifie et j'écris la décision avant de l'appliquer. Les vérifications futures compléteront ce journal ; elles ne doivent pas être présentées aujourd'hui comme déjà réalisées.

**Bilan de l'étape 4 :** dix recommandations conservées, aucune appliquée. Le classement final et la synthèse d'une page restent à compléter à l'étape 11.
