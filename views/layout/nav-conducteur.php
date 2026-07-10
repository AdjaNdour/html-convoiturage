 <nav class="mb-8 flex items-center gap-6 overflow-x-auto border-b border-asphalt-600">


            <form action="index.php" method="GET">
                <input type="hidden" name="controller" value="voiture">
                <input type="hidden" name="action" value="afficherFormulaireVoiture">

                <button
                    type="submit"
                    class="whitespace-nowrap border-b-2 border-transparent pb-3 text-sm font-semibold text-ink-muted">
                    1. Ma voiture
                </button>
            </form>


            <form action="index.php" method="GET">
                <input type="hidden" name="controller" value="trajet">
                <input type="hidden" name="action" value="afficherFormulaireTrajet">

                <button
                    type="submit"
                    class="whitespace-nowrap border-b-2 border-transparent pb-3 text-sm font-semibold text-ink-muted">
                    2. Créer trajet
                </button>
            </form>


            <form action="index.php" method="GET">
                <input type="hidden" name="controller" value="conducteur">
                <input type="hidden" name="action" value="dashboard">

                <button
                    type="submit"
                    class="whitespace-nowrap border-b-2 border-route pb-3 text-sm font-semibold text-route">
                    3. Mes trajets
                </button>
            </form>

        </nav>