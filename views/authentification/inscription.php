<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription — Yoon Covoiturage</title>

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

            <a href="passager-recherche.html"
                class="text-sm text-ink-muted transition hover:text-ink">
                Je suis passager · rechercher un trajet →
            </a>

        </div>

        <div class="route-divider"></div>

    </header>

    <main class="max-w-md mx-auto px-5 py-12">

        <p class="mb-2 font-mono text-xs uppercase tracking-widest text-route">
            Espace conducteur
        </p>

        <h1 class="mb-1 font-display text-3xl font-bold">
            Deviens conducteur.
        </h1>

        <p class="mb-6 text-ink-muted">
            Crée ton compte pour proposer tes trajets.
        </p>

        <div class="mb-6 flex w-fit gap-1 rounded-full border border-asphalt-600 bg-asphalt-800 p-1">

            <a href="connexion.html"
                class="rounded-full px-5 py-1.5 text-sm font-semibold text-ink-muted">
                Connexion
            </a>

            <a href="inscription.html"
                class="rounded-full bg-route px-5 py-1.5 text-sm font-semibold text-asphalt-900">
                Inscription
            </a>

        </div>

        <form class="space-y-4 rounded-2xl border border-asphalt-600 bg-asphalt-800 p-6">

            <div class="grid grid-cols-2 gap-3">

                <div>

                    <label class="mb-1 block text-sm text-ink-muted">
                        Prénom
                    </label>

                    <input
                        type="text"
                        placeholder="Aïcha"
                        class="w-full rounded-lg border border-asphalt-600 bg-asphalt-700 px-4 py-2.5 text-sm">

                </div>

                <div>

                    <label class="mb-1 block text-sm text-ink-muted">
                        Nom
                    </label>

                    <input
                        type="text"
                        placeholder="Sène"
                        class="w-full rounded-lg border border-asphalt-600 bg-asphalt-700 px-4 py-2.5 text-sm">

                </div>

            </div>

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
                    Téléphone
                </label>

                <input
                    type="tel"
                    placeholder="+221 77 547 90 02"
                    class="w-full rounded-lg border border-asphalt-600 bg-asphalt-700 px-4 py-2.5 text-sm">

            </div>

            <div>

                <label class="mb-1 block text-sm text-ink-muted">
                    Mot de passe
                </label>

                <input
                    type="password"
                    placeholder="******"
                    class="w-full rounded-lg border border-asphalt-600 bg-asphalt-700 px-4 py-2.5 text-sm">

            </div>

            <a href="conducteur-voiture.html"
                class="block w-full rounded-lg bg-route py-2.5 text-center text-sm font-bold text-asphalt-900 transition hover:bg-route-600">
                Créer mon compte
            </a>

            <p class="text-center text-sm text-ink-muted">
                Déjà inscrit ?
                <a href="connexion.html" class="text-route hover:underline">
                    Se connecter
                </a>
            </p>

        </form>

    </main>

</body>

</html>