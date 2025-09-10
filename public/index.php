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

<body class="hover:animate-spin">
    <?php
    // Afficher la liste des films (titre, année et genre)
    // Pour chaque film, possibilité d'accéder au détails
    require_once "database.php";
    $connexion = creerConnexion();
    require_once "films-db.php";
    $films = getAllFilms($connexion);
    ?>

    <!-- Table Section -->
    <section id="films" class="py-16">
        <div class="container mx-auto px-4">
            <div class="bg-white rounded-xl shadow-lg overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead>
                            <tr class="bg-gradient-to-r from-green-600 to-red-600">
                                <th class="px-6 py-3 text-left text-sm font-semibold text-white uppercase tracking-wider w-1/6">Titre</th>
                                <th class="hidden md:table-cell px-6 py-3 text-left text-sm font-semibold text-white uppercase tracking-wider w-1/6">Date de sortie</th>
                                <th class="hidden md:table-cell px-6 py-3 text-left text-sm font-semibold text-white uppercase tracking-wider w-1/12">Genre</th>
                                <th class="px-6 py-3 text-left text-sm font-semibold text-white uppercase tracking-wider w-1/6">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            <?php foreach ($films as $film): ?>
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-3">
                                        <div class="font-semibold text-gray-900"><?= htmlspecialchars($film['titre']) ?></div>
                                    </td>
                                    <td class="hidden md:table-cell px-6 py-3">
                                        <div class="text-sm text-gray-600">
                                            <?= htmlspecialchars($film['annee']) ?>
                                        </div>
                                    </td>
                                    <td class="hidden md:table-cell px-6 py-3">
                                        <div class="text-sm text-gray-600">
                                            <span class="inline-flex items-center px-2.5 py-1 rounded-full font-medium bg-orange-950 text-gray-100 hover:animate-bounce">
                                                <?= htmlspecialchars(getFilmGenre($connexion, $film['id'])['nom']) ?>
                                            </span>
                                        </div>
                                    </td>
                                    <td class="px-6 py-3 ">
                                        <a href="details.php?id=<?= $film['id'] ?>" class="inline-flex items-center px-3 py-1 rounded-md text-sm font-medium text-white bg-yellow-600 hover:bg-yellow-700 transition-colors duration-200 hover:animate-spin">
                                            Détails
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 ml-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                            </svg>
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>
</body>