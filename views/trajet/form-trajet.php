<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Créer un trajet — Yoon Covoiturage</title>

    <link rel="stylesheet" href="assets/css/output.css">
</head>

<body class="bg-asphalt font-body text-ink min-h-screen">

    <?php
        require_once(dirname(__DIR__) . '/layout/header-connect.php');
    ?>

    <main class="max-w-5xl mx-auto px-5 py-8">

        <?php
            require_once(dirname(__DIR__) . '/layout/nav-conducteur.php');
        ?>

        <h1 class="font-display text-2xl font-bold mb-1">
            Publie un trajet
        </h1>

        <p class="text-ink-muted mb-6">
            Renseigne l'itinéraire, l'horaire et le tarif par place.
        </p>

        <form 
            method="POST"
            action="index.php?controller=trajet&action=creerTrajet"
            class="bg-asphalt-800 border border-asphalt-600 rounded-2xl p-6 space-y-4">

            <div>
                <label class="block mb-1 text-sm text-ink-muted">
                    Véhicule
                </label>

                <select
                    class="w-full bg-asphalt-700 border border-asphalt-600 rounded-lg px-4 py-2.5 text-sm">
                    <option>
                        Toyota Corolla · DK-2024-AB (4 places)
                    </option>
                </select>
            </div>

            <div class="grid grid-cols-2 gap-3">

                <div>
                    <label class="block mb-1 text-sm text-ink-muted">
                        Ville de départ
                    </label>

                    <input
                        type="text"
                        placeholder="Dakar"
                        class="w-full bg-asphalt-700 border border-asphalt-600 rounded-lg px-4 py-2.5 text-sm">
                </div>

                <div>
                    <label class="block mb-1 text-sm text-ink-muted">
                        Ville d'arrivée
                    </label>

                    <input
                        type="text"
                        placeholder="Thiès"
                        class="w-full bg-asphalt-700 border border-asphalt-600 rounded-lg px-4 py-2.5 text-sm">
                </div>

            </div>

            <div class="grid grid-cols-2 gap-3">

                <div>
                    <label class="block mb-1 text-sm text-ink-muted">
                        Date
                    </label>

                    <input
                        type="date"
                        class="w-full bg-asphalt-700 border border-asphalt-600 rounded-lg px-4 py-2.5 text-sm">
                </div>

                <div>
                    <label class="block mb-1 text-sm text-ink-muted">
                        Heure
                    </label>

                    <input
                        type="time"
                        class="w-full bg-asphalt-700 border border-asphalt-600 rounded-lg px-4 py-2.5 text-sm">
                </div>

            </div>

            <div>

                <label class="block mb-1 text-sm text-ink-muted">
                    Tarif par place (FCFA)
                </label>

                <input
                    type="number"
                    min="0"
                    step="100"
                    placeholder="2500"
                    class="w-full bg-asphalt-700 border border-asphalt-600 rounded-lg px-4 py-2.5 text-sm font-mono">

            </div>

            <button type="submit"
                class="block w-full text-center bg-route hover:bg-route-600 transition text-asphalt-900 font-bold rounded-lg py-2.5 text-sm">
                Publier le trajet
            </button>

        </form>

    </main>

</body>

</html>