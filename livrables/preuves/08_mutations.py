from pathlib import Path
import tempfile
import shutil
import subprocess
import re

racine = Path(__file__).resolve().parents[2]

mutations = [
    (
        "M1 - Coefficient CM",
        "src/Calculator/ServiceCalculator.php",
        "'CM'     => 1.5",
        "'CM'     => 1.0"
    ),
    (
        "M2 - Coefficient TP",
        "src/Calculator/ServiceCalculator.php",
        "'TP'     => 0.67",
        "'TP'     => 1.0"
    ),
    (
        "M3 - Conversion pourcentage",
        "src/Calculator/ServiceCalculator.php",
        "$part = $part / 100;",
        "$part = $part;"
    ),
    (
        "M4 - Ancien coefficient TP",
        "src/Calculator/LegacyServiceCalculator.php",
        "$coef = 2 / 3;",
        "$coef = 1;"
    ),
    (
        "M5 - Validation des annees",
        "src/AcademicYear.php",
        "if ($fin != $debut + 1)",
        "if (false)"
    )
]

def tester(projet):
    return subprocess.run(
        [
            "php7.4",
            "vendor/bin/phpunit",
            "--testsuite",
            "anciens"
        ],
        cwd=projet,
        capture_output=True,
        text=True
    )

detectees = 0

with tempfile.TemporaryDirectory() as dossier:
    projet = Path(dossier) / "serval"

    shutil.copytree(
        racine,
        projet,
        ignore=shutil.ignore_patterns(
            ".git", "build", "var",
            ".phpunit.result.cache"
        )
    )

    initial = tester(projet)

    if initial.returncode != 0:
        print(initial.stdout, initial.stderr)
        raise SystemExit("La suite initiale doit etre verte")

    print("Suite initiale : OK")

    for nom, chemin, avant, apres in mutations:
        fichier = projet / chemin
        original = fichier.read_text()

        if original.count(avant) != 1:
            raise SystemExit("Mutation introuvable : " + nom)

        try:
            fichier.write_text(original.replace(avant, apres, 1))

            resultat = tester(projet)
            sortie = resultat.stdout + resultat.stderr

            echecs = re.search(r"Failures:\s*(\d+)", sortie)

            print("\n===", nom, "===")
            print(sortie)

            if echecs and int(echecs.group(1)) > 0:
                print("Mutation detectee")
                detectees += 1
            elif resultat.returncode == 0:
                print("Mutation survivante")
            else:
                print("Resultat non concluant")

        finally:
            fichier.write_text(original)

    final = tester(projet)

    print("\nSuite apres restauration :", final.returncode)

print(f"\nScore de mutation : {detectees}/5")