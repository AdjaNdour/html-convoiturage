<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ma voiture — Yoon Covoiturage</title>

    <link rel="stylesheet" href="assets/css/output.css">
</head>

<body class="bg-asphalt font-body text-ink min-h-screen">

    <header class="sticky top-0 z-10 border-b border-asphalt-600 bg-asphalt-900/95 backdrop-blur">

        <div class="max-w-5xl mx-auto px-5 py-4 flex items-center justify-between">

            <div class="flex items-center gap-2">
                <div class="w-9 h-9 rounded-lg bg-route flex items-center justify-center font-display font-bold text-asphalt-900">
                    Y
                </div>

                <span class="font-display text-xl font-bold tracking-tight">
                    Yoon
                </span>
            </div>

            <div class="flex items-center gap-3">

                <span class="hidden sm:inline text-sm text-ink-muted">
                    Aïcha Sène
                </span>

                <a href="connexion.html"
                    class="text-sm text-danger hover:text-white transition">
                    Déconnexion
                </a>

            </div>

        </div>

        <div class="route-divider"></div>

    </header>

    <main class="max-w-5xl mx-auto px-5 py-8">

        <?php
            require_once(dirname(__DIR__) . '/layout/nav-conducteur.php');
        ?>

        <h1 class="font-display text-2xl font-bold mb-1">
            Ajoute ta voiture
        </h1>

        <p class="text-ink-muted mb-6">
            Une voiture enregistrée est nécessaire pour proposer un trajet.
        </p>

        <div class="grid gap-8 md:grid-cols-2">

        <form 
            method="POST"
            action="index.php?controller=voiture&action=creerVoiture"
            class="bg-asphalt-800 border border-asphalt-600 rounded-2xl p-6 space-y-4">

                <div>

                    <label class="block mb-1 text-sm text-ink-muted">
                        Marque 
                    </label>

                    <input
                        type="text"
                        name="marque"
                        placeholder="Toyota"
                        class="w-full rounded-lg border border-asphalt-600 bg-asphalt-700 px-4 py-2.5 text-sm">

                </div>

                <div>

                    <label class="block mb-1 text-sm text-ink-muted">
                        Modèle 
                    </label>

                    <input
                        type="text"
                        name="modele"
                        placeholder="Corolla"
                        class="w-full rounded-lg border border-asphalt-600 bg-asphalt-700 px-4 py-2.5 text-sm">

                </div>

                <div>

                    <label class="block mb-1 text-sm text-ink-muted">
                        Immatriculation
                    </label>

                    <input
                        type="text"
                        name="immatriculation"
                        placeholder="DK-2024-AB"
                        class="w-full rounded-lg border border-asphalt-600 bg-asphalt-700 px-4 py-2.5 text-sm font-mono">

                </div>


                <div class="grid grid-cols-2 gap-3">

                    <div>

                        <label class="block mb-1 text-sm text-ink-muted">
                            Couleur
                        </label>

                        <input
                            type="text"
                            name="couleur"
                            placeholder="Gris"
                            class="w-full rounded-lg border border-asphalt-600 bg-asphalt-700 px-4 py-2.5 text-sm">

                    </div>


                    <div>

                        <label class="block mb-1 text-sm text-ink-muted">
                            Places dispo.
                        </label>

                        <input
                            type="number"
                            name="places"
                            min="1"
                            max="8"
                            value="4"
                            class="w-full rounded-lg border border-asphalt-600 bg-asphalt-700 px-4 py-2.5 text-sm">

                    </div>

                </div>


                <button type="submit"
                    class="block w-full rounded-lg bg-route py-2.5 text-center text-sm font-bold text-asphalt-900 transition hover:bg-route-600">
                    Enregistrer la voiture
                </button>

            </form>

            <div>

                <p class="mb-3 font-mono text-sm uppercase tracking-wide text-ink-muted">
                    Mes véhicules
                </p>

                //foreach ici a faire 

                <div class="flex items-center justify-between rounded-xl border border-asphalt-600 bg-asphalt-800 p-4">
                    <div>
                        <p class="font-semibold">
                            Toyota Corolla
                        </p>
                        <p class="font-mono text-xs text-ink-muted">
                            DK-2024-AB · Gris · 4 places
                        </p>
                    </div>
                    <span class="font-mono text-xs text-teal">
                        actif
                    </span>
                </div>


            </div>
        </div>
    </main>
</body>

</html>