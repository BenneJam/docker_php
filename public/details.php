<?php
// Afficher les détails d'un film
require_once "database.php";
$connexion = creerConnexion();
require_once "films-db.php";
$film = getFilmDetails($connexion, (int)$_GET['id']);
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TP Films</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
        }
    </style>
</head>

<body class="bg-[url('https://www.lyceepergaud.fr/wp-content/uploads/2024/11/2024_Lycee_Pergaud_Exterieur_LD_002-1024x683.jpg')] min-h-screen flex flex-col bg-no-repeat bg-cover bg-center">
    <!-- Navigation -->
    <nav class="relative z-10">
        <div class="container mx-auto px-4 py-6">
            <a href="index.php" class="inline-flex items-center text-white hover:text-indigo-200 transition-colors">
                <svg class="w-6 h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                Retour à la liste
            </a>
        </div>
    </nav>

    <!-- Contenu principal du hero -->
    <div class="relative z-10 container mx-auto px-4 pt-20 pb-32">
        <div class="max-w-6xl mx-auto">
            <div class="md:flex items-start gap-12">
                <!-- Informations du film -->
                <div class="md:w-2/3 text-white">
                    <h1 class="text-4xl md:text-5xl font-bold mb-4">
                        <?= htmlspecialchars($film['titre']) ?>
                    </h1>

                    <!-- Badges d'informations -->
                    <div class="flex flex-wrap gap-3 mb-8">
                        <span class="px-4 py-2 rounded-full bg-gradient-to-r from-green-600 to-red-600 text-white text-sm font-medium">
                            <?= htmlspecialchars($film['note']) ?>
                            / 10
                        </span>
                        <span class="px-4 py-2 rounded-full bg-gradient-to-r from-green-600 to-red-600 text-white text-sm font-medium">
                            <?= htmlspecialchars($film['annee']) ?>
                        </span>
                        <span class="px-4 py-2 rounded-full bg-gradient-to-r from-green-600 to-red-600 text-white text-sm font-medium">
                            <?= htmlspecialchars($film['genre']) ?>
                        </span>
                        <span class="px-4 py-2 rounded-full bg-gradient-to-r from-green-600 to-red-600 text-white text-sm font-medium">
                            <?= htmlspecialchars($film['realisateur']) ?>
                        </span>
                        <span class="px-4 py-2 rounded-full bg-gradient-to-r from-green-600 to-red-600 text-white text-sm font-medium inline-flex items-center">
                            <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <?= htmlspecialchars($film['duree']) ?>
                        </span>
                    </div>

                    <!-- Date de sortie détaillée -->
                    <div>
                        <h2 class="text-xl font-semibold mb-4 text-indigo-700">Année de sortie</h2>
                        <p class="text-indigo-700 text-lg">
                            <?= htmlspecialchars($film['annee']) ?>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Section des détails supplémentaires -->
    <section class="py-16">
        <div class="container mx-auto px-4">
            <div class="max-w-4xl mx-auto">
                <h2 class="text-3xl font-bold text-red-600 mb-8 text-center">Synopsis</h2>
                <div class="bg-gradient-to-r from-green-600 to-red-600 rounded-xl p-8 shadow-lg">
                    <p class="text-gray-300 leading-relaxed text-lg">
                        <?= htmlspecialchars($film['synopsis']) ?>
                    </p>
                </div>
            </div>
        </div>
    </section>