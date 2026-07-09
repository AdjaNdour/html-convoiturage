<!DOCTYPE html>
<html lang="fr">

<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Espace conducteur — DK Convoiturage</title>

<script src="https://cdn.tailwindcss.com"></script>

</head>


<body class="min-h-screen bg-gray-50">


<!-- Background vague -->
<div class="fixed inset-0 -z-10 overflow-hidden">

    <svg class="absolute bottom-0 w-full h-80"
         viewBox="0 0 1440 320"
         preserveAspectRatio="none">

        <path fill="#E7ECFB"
        d="M0,192 C240,260 480,120 720,150 C960,180 1200,280 1440,220 L1440,320 L0,320 Z">
        </path>

    </svg>


    <svg class="absolute bottom-0 w-full h-80 opacity-60"
         viewBox="0 0 1440 320"
         preserveAspectRatio="none">

        <path fill="#EEF2FF"
        d="M0,224 C280,160 560,260 840,220 C1120,180 1280,120 1440,160 L1440,320 L0,320 Z">
        </path>

    </svg>

</div>




<!-- Navbar -->

<header class="bg-white shadow-sm">

<div class="max-w-7xl mx-auto px-6 py-4 flex items-center justify-between">


    <a href="#" 
       class="flex items-center gap-3 text-xl font-bold text-blue-600">

        <span class="bg-blue-600 text-white p-2 rounded-lg">
            🚗
        </span>

        DK Convoiturage

    </a>




    <nav class="flex gap-8 text-gray-600">

        <a href="#" class="hover:text-blue-600">
            Voir les trajets
        </a>

        <a href="#" class="hover:text-blue-600">
            Réserver un trajet
        </a>

    </nav>


</div>

</header>





<!-- Formulaire -->

<main class="flex justify-center items-center min-h-[80vh] px-4">


<div class="bg-white w-full max-w-md rounded-2xl shadow-xl p-8">


    <!-- Icon -->

    <div class="mx-auto mb-5 w-16 h-16 rounded-full 
                bg-blue-100 flex items-center justify-center text-3xl">

        🚗

    </div>



    <h1 class="text-3xl font-bold text-center mb-2">

        Espace Conducteur

    </h1>



    <p class="text-gray-500 text-center mb-8">

        Connectez-vous pour gérer vos trajets et passagers.

    </p>





<form method="POST"
      action="index.php?controller=voiture&action=dashboard"
      class="space-y-5">



    <!-- Email -->

    <div>

        <label class="block mb-2 font-medium">
            Adresse email
        </label>


        <input
        type="email"
        name="email"
        placeholder="conducteur@dkconvoiturage.sn"
        required
        class="w-full border border-gray-300 rounded-xl px-4 py-3
               focus:ring-2 focus:ring-blue-500 outline-none">


    </div>





    <!-- Password -->

    <div>


        <label class="block mb-2 font-medium">
            Mot de passe
        </label>


        <input
        type="password"
        name="password"
        placeholder="••••••••"
        required
        class="w-full border border-gray-300 rounded-xl px-4 py-3
               focus:ring-2 focus:ring-blue-500 outline-none">


    </div>




    <div class="flex justify-end">

        <a href="#"
           class="text-sm text-blue-600 hover:underline">

            Mot de passe oublié ?

        </a>

    </div>





    <button type="submit"
            class="w-full bg-green-500 hover:bg-green-600
                   text-white font-semibold py-3 rounded-xl
                   transition">

        Se connecter

    </button>


</form>




<p class="text-center text-gray-600 mt-6">

Pas encore de compte conducteur ?

<a href="#"
   class="text-blue-600 font-semibold">

Inscrivez-vous ici

</a>

</p>



</div>


</main>


</body>
</html>