<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rechercher un trajet — Yoon Covoiturage</title>

    <link rel="stylesheet" href="assets/css/output.css">
</head>

<body class="bg-asphalt font-body text-ink min-h-screen">

    <header class="border-b border-asphalt-600 bg-asphalt-900/95">

        <div class="max-w-5xl mx-auto flex items-center justify-between px-5 py-4">

            <div class="flex items-center gap-2">

                <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-route font-display font-bold text-asphalt-900">
                    Y
                </div>

                <span class="font-display text-xl font-bold tracking-tight">
                    Yoon
                </span>

                <span class="ml-1 hidden text-sm text-ink-muted sm:inline">
                    — covoiturage
                </span>

            </div>

            <a href="connexion.html"
                class="text-sm text-ink-muted transition hover:text-ink">
                Espace conducteur →
            </a>

        </div>

        <div class="route-divider"></div>

    </header>

    <main class="max-w-5xl mx-auto px-5 py-8">

        <p class="mb-2 font-mono text-xs uppercase tracking-widest text-route">
            Aucune connexion requise
        </p>

        <h2 class="mb-1 font-display text-2xl font-bold">
            Trouve ton trajet
        </h2>

        <p class="mb-6 text-ink-muted">
            Cherche par ville de départ, d'arrivée et date.
        </p>

        <form class="grid gap-3 rounded-2xl border border-asphalt-600 bg-asphalt-800 p-5 md:grid-cols-4">

            <input
                type="text"
                placeholder="Départ (ex. Dakar)"
                class="rounded-lg border border-asphalt-600 bg-asphalt-700 px-4 py-2.5 text-sm">

            <input
                type="text"
                placeholder="Arrivée (ex. Thiès)"
                class="rounded-lg border border-asphalt-600 bg-asphalt-700 px-4 py-2.5 text-sm">

            <input
                type="date"
                class="rounded-lg border border-asphalt-600 bg-asphalt-700 px-4 py-2.5 text-sm">

            <a href="passager-resultats.html"
                class="block rounded-lg bg-route py-2.5 text-center text-sm font-bold text-asphalt-900 transition hover:bg-route-600">
                Rechercher
            </a>

        </form>

    </main>

</body>

</html>