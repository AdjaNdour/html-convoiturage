<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion — Yoon Covoiturage</title>

    <link rel="stylesheet" href="assets/css/output.css">
</head>

<body class="bg-asphalt font-body text-ink min-h-screen">

    <header class="border-b border-asphalt-600 bg-asphalt-900/95">

        <div class="max-w-5xl mx-auto flex items-center justify-between px-5 py-4">

            <a href="passager-recherche.html" class="flex items-center gap-2">

                <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-route font-display font-bold text-asphalt-900">
                    Y
                </div>

                <span class="font-display text-xl font-bold tracking-tight">
                    Yoon
                </span>

                <span class="hidden sm:inline ml-1 text-sm text-ink-muted">
                    — covoiturage
                </span>

            </a>
            <form action="index.php" method="GET">
                <input type="hidden" name="controller" value="trajet">
                <input type="hidden" name="action" value="listerTrajets">

                <button
                    type="submit"
                    class="text-sm text-danger transition hover:text-white">
                    Je suis passager · rechercher un trajet →
                </button>
            </form>

        </div>

        <div class="route-divider"></div>

    </header>

    <main class="max-w-md mx-auto px-5 py-12">

        <p class="mb-2 font-mono text-xs uppercase tracking-widest text-route">
            Espace conducteur
        </p>

        <h1 class="mb-1 font-display text-3xl font-bold">
            Content de te revoir.
        </h1>

        <p class="mb-6 text-ink-muted">
            Connecte-toi pour gérer tes trajets.
        </p>

        <div class="mb-6 flex w-fit gap-1 rounded-full border border-asphalt-600 bg-asphalt-800 p-1">

            <a href="connexion.html"
                class="rounded-full bg-route px-5 py-1.5 text-sm font-semibold text-asphalt-900">
                Connexion
            </a>

            <a href="inscription.html"
                class="rounded-full px-5 py-1.5 text-sm font-semibold text-ink-muted">
                Inscription
            </a>

        </div>

        <form class="space-y-4 rounded-2xl border border-asphalt-600 bg-asphalt-800 p-6">

            <div>

                <label class="mb-1 block text-sm text-ink-muted">
                    Adresse mail
                </label>

                <input
                    type="email"
                    placeholder="toi@exemple.com"
                    class="w-full rounded-lg border border-asphalt-600 bg-asphalt-700 px-4 py-2.5 text-sm">

            </div>

            <div>

                <label class="mb-1 block text-sm text-ink-muted">
                    Mot de passe
                </label>

                <input
                    type="password"
                    placeholder="••••••••"
                    class="w-full rounded-lg border border-asphalt-600 bg-asphalt-700 px-4 py-2.5 text-sm">

            </div>

            <form action="index.php" method="GET" class="space-y-4 rounded-2xl border border-asphalt-600 bg-asphalt-800 p-6">

                <input type="hidden" name="controller" value="conducteur">
                <input type="hidden" name="action" value="dashboard">

                <button
                    type="submit"
                    class="block w-full rounded-lg bg-route py-2.5 text-center text-sm font-bold text-asphalt-900 transition hover:bg-route-600">
                    Se connecter
                </button>

            </form>

            <p class="text-center text-sm text-ink-muted">
                Pas encore de compte ?
                <a href="inscription.html" class="text-route hover:underline">
                    S'inscrire
                </a>
            </p>

        </form>

    </main>

</body>

</html>