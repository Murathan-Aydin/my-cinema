<?php require './components/header.php';?>

<main class="w-full min-h-screen bg-gradient-to-br from-gray-50 to-gray-100 flex flex-col gap-8 py-8 px-4">
    
    <div class="w-full max-w-6xl m-auto flex flex-col gap-6">
        <!-- Filtres Section -->
        <div class="bg-white rounded-xl shadow-lg p-6">
            <h2 class="text-2xl font-bold text-gray-800 mb-4">Filtres de recherche</h2>
            
            <div class="flex flex-wrap gap-3 mb-4">
                <button class="filter-btn px-6 py-2.5 rounded-lg font-medium text-white bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 transition-all duration-200 shadow-md hover:shadow-lg active" id="selectAll">
                    Tous
                </button>
                <button class="filter-btn px-6 py-2.5 rounded-lg font-medium text-white bg-gradient-to-r from-blue-500 to-blue-600 hover:from-blue-600 hover:to-blue-700 transition-all duration-200 shadow-md hover:shadow-lg" data-filter="genre">
                    Genre
                </button>
                <button class="filter-btn px-6 py-2.5 rounded-lg font-medium text-white bg-gradient-to-r from-blue-500 to-blue-600 hover:from-blue-600 hover:to-blue-700 transition-all duration-200 shadow-md hover:shadow-lg" data-filter="distributeur">
                    Distributeur
                </button>
                <button class="filter-btn px-6 py-2.5 rounded-lg font-medium text-white bg-gradient-to-r from-blue-500 to-blue-600 hover:from-blue-600 hover:to-blue-700 transition-all duration-200 shadow-md hover:shadow-lg" data-filter="nom">
                    Nom
                </button>
            </div>

            <form class="flex flex-row gap-3" id="form" method="post">
                <input 
                    class="flex-1 px-4 py-3 border-2 border-gray-300 rounded-lg focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition-all duration-200 text-gray-700 placeholder-gray-400" 
                    type="text" 
                    id="nameSearch" 
                    name="nameSearch" 
                    placeholder="Rechercher un film..."
                >
                <input hidden type="text" name="select" id="select">
                <button 
                    type="submit" 
                    id="submit" 
                    name="search"
                    class="px-6 py-3 bg-gradient-to-r from-blue-600 to-blue-700 text-white font-semibold rounded-lg hover:from-blue-700 hover:to-blue-800 transition-all duration-200 shadow-md hover:shadow-lg transform hover:scale-105"
                >
                    Rechercher
                </button>
            </form>
        </div>
        
        <!-- Pagination -->
        <div id="pagination" class="flex justify-center"></div>

        <!-- Table Section -->
        <div class="bg-white rounded-xl shadow-lg overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gradient-to-r from-blue-600 to-blue-700 text-white">
                        <tr>
                            <th class="px-6 py-4 text-left font-semibold">Titre</th>
                            <th class="px-6 py-4 text-left font-semibold">Nom Producteur</th>
                            <th class="px-6 py-4 text-left font-semibold">Genre</th>
                            <th class="px-6 py-4 text-left font-semibold">Distributeur</th>
                            <th class="px-6 py-4 text-left font-semibold">Durée</th>
                            <th class="px-6 py-4 text-left font-semibold">Date de sortie</th>
                            <th class="px-6 py-4 text-left font-semibold">Le PG</th>
                        </tr>
                    </thead>
                    <tbody id="tbody" class="divide-y divide-gray-200">
                        
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</main>
<script src="../js/queryMovie.js"></script>

</body>
</html>