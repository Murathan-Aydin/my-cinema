<?php include './components/header.php'; ?>

<main class="w-full min-h-screen bg-gradient-to-br from-gray-50 to-gray-100 flex flex-col gap-8 py-8 px-4">
    
    <div class="w-full max-w-6xl m-auto flex flex-col gap-6">
        <!-- Formulaire de recherche Section -->
        <div class="bg-white rounded-xl shadow-lg p-6">
            <h2 class="text-2xl font-bold text-gray-800 mb-4">Rechercher un membre</h2>
            
            <form class="flex flex-col sm:flex-row gap-3" id="form" method="post">
                <input 
                    class="flex-1 px-4 py-3 border-2 border-gray-300 rounded-lg focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition-all duration-200 text-gray-700 placeholder-gray-400" 
                    type="text" 
                    name="name" 
                    id="name" 
                    placeholder="Rechercher par nom ou prénom..."
                >
                <select 
                    class="px-4 py-3 border-2 border-gray-300 rounded-lg focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition-all duration-200 text-gray-700 bg-white cursor-pointer min-w-[180px]"
                    name="select" 
                    id="select"
                >
                    <option value="">-- Choisir un filtre --</option>
                    <option value="firstname">Prénom</option>
                    <option value="lastname">Nom</option>
                </select>
                <div class="flex gap-2">
                    <button 
                        type="submit"
                        class="px-6 py-3 bg-gradient-to-r from-blue-600 to-blue-700 text-white font-semibold rounded-lg hover:from-blue-700 hover:to-blue-800 transition-all duration-200 shadow-md hover:shadow-lg transform hover:scale-105 whitespace-nowrap"
                    >
                        Rechercher
                    </button>
                    <button 
                        type="button"
                        id="resetBtn"
                        class="px-6 py-3 bg-gradient-to-r from-gray-500 to-gray-600 text-white font-semibold rounded-lg hover:from-gray-600 hover:to-gray-700 transition-all duration-200 shadow-md hover:shadow-lg transform hover:scale-105 whitespace-nowrap"
                    >
                        Réinitialiser
                    </button>
                </div>
            </form>
        </div>

        <!-- Table Section -->
        <div class="bg-white rounded-xl shadow-lg overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gradient-to-r from-blue-600 to-blue-700 text-white">
                        <tr>
                            <th class="px-6 py-4 text-left font-semibold">Nom</th>
                            <th class="px-6 py-4 text-left font-semibold">Prénom</th>
                            <th class="px-6 py-4 text-left font-semibold">Email</th>
                            <th class="px-6 py-4 text-left font-semibold">Age</th>
                            <th class="px-6 py-4 text-left font-semibold">Action</th>
                        </tr>
                    </thead>
                    <tbody id="tbody" class="divide-y divide-gray-200">
                        
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</main>

    <div id="modal" style="display: none;" class="modal">
        <div class="modal_head">
            <h1>Edit user</h1>
            <button id="modalClose"><i><img src="../image/close.svg" alt=""></i></button>
        </div>
        <div class="modal_main">
            <div class="modal_main_user">
                <div class="modal_main_user_avatar"><img width="100px" src="../image/avatar.svg" alt="Avatar"></div>
                <h1 id="userName"></h1>

                <div class="modal_main_user_info">
                    <i><img width="25" src="../image/email.svg" alt=""></i>
                    <span id="userEmail"></span>
                </div>
                <div class="modal_main_user_info">
                    <i><img width="25" src="../image/calendar.svg" alt=""></i>
                    <span id="userAge"></span>
                </div>
                <div class="modal_main_user_info">
                    <i><img width="25" src="../image/gps.svg" alt=""></i>
                    <span id="userAdress"></span>
                </div>
            </div>
            <div class="modal_main_subscription_right">
                <div class="modal_main_subscription">
                    <h2>Abonnement</h2>
                    <div class="box">
                        <div class="box_card">
                            <div class="card_main">
                                <span>30j</span>
                                <span>VIP</span>
                                <span>30€</span>
                                <span>le mois compris</span>
                            </div>
                            <div class="card_action">
                                <button>Activer l'abonnement</button>
                            </div>
                        </div>
                        <div class="box_card">
                            <div class="card_main">
                                <span>30j</span>
                                <span>VIP</span>
                                <span>30€</span>
                                <span>le mois compris</span>
                            </div>
                            <div class="card_action">
                                <button>Activer l'abonnement</button>
                            </div>
                        </div>
                        <div class="box_card">
                            <div class="card_main">
                                <span>30j</span>
                                <span>VIP</span>
                                <span>30€</span>
                                <span>le mois compris</span>
                            </div>
                            <div class="card_action">
                                <button>Activer l'abonnement</button>
                            </div>
                        </div>
                        <div class="box_card">
                            <div class="card_main">
                                <span>30j</span>
                                <span>VIP</span>
                                <span>30€</span>
                                <span>le mois compris</span>
                            </div>
                            <div class="card_action">
                                <button>Activer l'abonnement</button>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal_main_history">
                    <h2>Historique</h2>
                    <table>
                        <thead>
                            <tr>
                                <th>Titre</th>
                                <th>Salle</th>
                                <th>Etage</th>
                                <th>Durée</th>
                                <th>Date de la seance</th>
                            </tr>
                        </thead>
                        <tbody id="history">
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
        <div class="modal_foot">
            <button class="button red">Supprimer</button>
            <div class="modal_footButton">
                <button class="button neutral">Annuler les modification</button>
                <button class="button blue">Modifier</button>
            </div>
        </div>
    </div>
    <div id="bgModal" style="display: none;" class="modal_backgorund"></div>

    <!-- Pagination -->
    <div id="pagination" class="flex justify-center"></div>

    <script src="../js/queryMembers.js"></script>

</body>
</html>