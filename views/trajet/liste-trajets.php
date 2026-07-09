<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mes trajets — Yoon Covoiturage</title>

    <link rel="stylesheet" href="assets/css/output.css">
</head>

<body class="bg-asphalt font-body text-ink min-h-screen">

    <header class="sticky top-0 z-10 border-b border-asphalt-600 bg-asphalt-900/95 backdrop-blur">

        <div class="max-w-5xl mx-auto px-5 py-4 flex items-center justify-between">

            <div class="flex items-center gap-2">
                <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-route font-display font-bold text-asphalt-900">
                    Y
                </div>

                <span class="font-display text-xl font-bold tracking-tight">
                    Yoon
                </span>
            </div>

            <div class="flex items-center gap-3">

                <span class="hidden text-sm text-ink-muted sm:inline">
                    kiki Ndour
                </span>

            <form action="index.php?controller=authentification&action=deconnexion" method="GET">
                <button
                    type="submit"
                    class="text-sm text-danger transition hover:text-white">
                    Déconnexion
                </button>
            </form>

            </div>

        </div>

        <div class="route-divider"></div>

    </header>

    <main class="max-w-5xl mx-auto px-5 py-8">

        <nav class="mb-8 flex items-center gap-6 overflow-x-auto border-b border-asphalt-600">

            <a href="conducteur-voiture.html"
                class="whitespace-nowrap border-b-2 border-transparent pb-3 text-sm font-semibold text-ink-muted">
                1. Ma voiture
            </a>

            <a href="conducteur-trajet.html"
                class="whitespace-nowrap border-b-2 border-transparent pb-3 text-sm font-semibold text-ink-muted">
                2. Créer trajet
            </a>

            <a href="conducteur-trajets.html"
                class="whitespace-nowrap border-b-2 border-route pb-3 text-sm font-semibold text-route">
                3. Mes trajets
            </a>

        </nav>

        <h1 class="mb-1 font-display text-2xl font-bold">
            Mes trajets
        </h1>

        <p class="mb-6 text-ink-muted">
            Démarre puis termine un trajet le jour J.
        </p>

        <div class="space-y-4">

            <!-- Trajet planifié -->

            <div class="rounded-2xl border border-asphalt-600 bg-asphalt-800 p-5">

                <div class="mb-3 flex flex-wrap items-center justify-between gap-3">

                    <div>

                        <p class="font-display text-lg font-bold">
                            Dakar <span class="text-route">→</span> Thiès
                        </p>

                        <p class="font-mono text-xs text-ink-muted">
                            09/07/2026 · 08:30 · Toyota Corolla · DK-2024-AB
                        </p>

                    </div>

                    <span class="font-mono text-xs uppercase tracking-wide text-gold">
                        ● Planifié
                    </span>

                </div>

                <div class="mb-4 flex items-center justify-between text-sm">

                    <span class="text-ink-muted">
                        4/4 places restantes
                    </span>

                    <span class="font-mono text-gold">
                        2 500 FCFA / place
                    </span>

                </div>

                <a href="#trajet-encours"
                    class="block w-full rounded-lg bg-route py-2 text-center text-sm font-bold text-asphalt-900 transition hover:bg-route-600">
                    Démarrer le trajet
                </a>

            </div>

            <!-- Trajet en cours -->

            <div id="trajet-encours"
                class="scroll-mt-24 rounded-2xl border border-asphalt-600 bg-asphalt-800 p-5">

                <div class="mb-3 flex flex-wrap items-center justify-between gap-3">

                    <div>

                        <p class="font-display text-lg font-bold">
                            Dakar <span class="text-route">→</span> Mbour
                        </p>

                        <p class="font-mono text-xs text-ink-muted">
                            09/07/2026 · 07:00 · Toyota Corolla · DK-2024-AB
                        </p>

                    </div>

                    <span class="font-mono text-xs uppercase tracking-wide text-teal">
                        ● En cours
                    </span>

                </div>

                <div class="mb-4 flex items-center justify-between text-sm">

                    <span class="text-ink-muted">
                        1/4 place restante
                    </span>

                    <span class="font-mono text-gold">
                        3 000 FCFA / place
                    </span>

                </div>

                <a href="#trajet-termine"
                    class="block w-full rounded-lg bg-teal py-2 text-center text-sm font-bold text-asphalt-900 transition hover:opacity-90">
                    Terminer le trajet
                </a>

            </div>

            <!-- Trajet terminé -->

            <div id="trajet-termine"
                class="scroll-mt-24 rounded-2xl border border-asphalt-600 bg-asphalt-800 p-5">

                <div class="mb-3 flex flex-wrap items-center justify-between gap-3">

                    <div>

                        <p class="font-display text-lg font-bold">
                            Dakar <span class="text-route">→</span> Saly
                        </p>

                        <p class="font-mono text-xs text-ink-muted">
                            08/07/2026 · 09:15 · Toyota Corolla · DK-2024-AB
                        </p>

                    </div>

                    <span class="font-mono text-xs uppercase tracking-wide text-ink-muted">
                        ● Terminé
                    </span>

                </div>

                <div class="mb-4 flex items-center justify-between text-sm">

                    <span class="text-ink-muted">
                        0/4 place restante
                    </span>

                    <span class="font-mono text-gold">
                        2 000 FCFA / place
                    </span>

                </div>

                <span class="block w-full py-2 text-center text-sm text-ink-muted">
                    Trajet clôturé — paiement versé au conducteur
                </span>

            </div>

        </div>

    </main>

</body>

</html>