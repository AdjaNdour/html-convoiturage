<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Tableau de bord — DK Convoiturage</title>

<script src="https://cdn.tailwindcss.com"></script>

</head>

<body class="bg-gray-50 text-gray-900">

<div class="flex min-h-screen">

    <!-- Sidebar -->
    <aside class="w-64 bg-blue-600 text-white p-6">

        <div class="flex items-center gap-3 text-xl font-bold mb-10">
            <div class="bg-white/20 p-2 rounded-lg">
                🚗
            </div>
            DK Convoiturage
        </div>


        <a href="#" 
           class="flex items-center gap-3 bg-white/20 px-4 py-3 rounded-lg mb-3">
            📊
            <span>Dashboard</span>
        </a>


        <a href="#" 
           class="flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-white/20">
            ✏️
            <span>Enregistrer un trajet</span>
        </a>

    </aside>



    <!-- Contenu -->
    <main class="flex-1 p-8">


        <!-- Topbar -->
        <div class="flex justify-between items-center mb-8">

            <div>
                <p class="text-sm text-gray-500">
                    Bon retour
                </p>

                <h1 class="text-2xl font-bold">
                    Tableau de bord
                </h1>
            </div>


            <div class="flex items-center gap-4">

                <div class="text-right">
                    <p class="font-semibold">
                        Amadou Tall
                    </p>

                    <p class="text-sm text-gray-500">
                        Conducteur vérifié
                    </p>
                </div>


                <div class="w-12 h-12 rounded-full bg-blue-600 text-white flex items-center justify-center font-bold">
                    AT
                </div>

            </div>

        </div>




        <!-- Statistiques -->

        <div class="grid md:grid-cols-3 gap-6 mb-10">


            <div class="bg-white rounded-xl shadow p-6">

                <div class="text-blue-600 text-3xl mb-3">
                    🚗
                </div>

                <p class="text-gray-500">
                    Trajets effectués
                </p>

                <h2 class="text-3xl font-bold">
                    142
                </h2>

            </div>




            <div class="bg-white rounded-xl shadow p-6">

                <div class="text-green-600 text-3xl mb-3">
                    💳
                </div>

                <p class="text-gray-500">
                    Gains totaux
                </p>

                <h2 class="text-3xl font-bold">
                    85 000 FCFA
                </h2>

                <p class="text-sm text-green-600">
                    Payé le 01/08
                </p>

            </div>




            <div class="flex items-center">

                <a href="#"
                   class="w-full bg-green-500 hover:bg-green-600 text-white py-4 rounded-xl text-center font-semibold">

                    + Proposer un trajet

                </a>

            </div>


        </div>





        <!-- Trajets -->

        <section>


            <div class="flex justify-between mb-5">

                <h2 class="text-xl font-bold">
                    Prochains trajets prévus
                </h2>


                <a href="#" class="text-blue-600">
                    Voir tout
                </a>

            </div>




            <!-- Trajet -->

            <div class="bg-white rounded-xl shadow p-5 mb-4 flex justify-between items-center">


                <div class="text-xl font-bold">
                    09:00
                </div>


                <div>

                    <p class="font-semibold">
                        Diamalaye
                    </p>

                    <p class="text-gray-400">
                        ↓
                    </p>

                    <p class="font-semibold">
                        Mermoz
                    </p>

                </div>



                <div>
                    <p class="text-gray-500">
                        Places disponibles
                    </p>

                    <p class="font-bold">
                        03 restants
                    </p>
                </div>



                <div>
                    <p class="text-gray-500">
                        Véhicule
                    </p>

                    <p class="font-bold">
                        Toyota Sonata
                    </p>
                </div>



                <div class="text-right">

                    <p class="text-blue-600 font-bold">
                        1000 FCFA
                    </p>

                    <p class="text-sm text-gray-500">
                        par place
                    </p>

                </div>


            </div>

        </section>


    </main>

</div>


</body>
</html>