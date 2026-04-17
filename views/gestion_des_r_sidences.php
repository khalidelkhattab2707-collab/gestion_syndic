<?php $title = 'gestion_des_r_sidences'; include __DIR__ . '/../include/header.php'; ?>
<!-- SideNavBar -->
<aside class="fixed left-0 top-0 h-full flex flex-col py-6 bg-slate-50 dark:bg-slate-900 h-screen w-64 border-r-0 font-inter text-sm antialiased z-50">
<div class="px-6 mb-10">
<h1 class="text-xl font-bold tracking-tight text-blue-900 dark:text-white">Gestion Syndic</h1>
<p class="text-xs text-slate-500 uppercase tracking-widest mt-1">Administration</p>
</div>
<nav class="flex-1 space-y-1">
<a class="flex items-center px-6 py-3 space-x-3 text-slate-500 dark:text-slate-400 hover:text-blue-800 dark:hover:text-blue-200 hover:bg-slate-100 dark:hover:bg-slate-800 transition-colors duration-200 cursor-pointer active:scale-95" href="#">
<span class="material-symbols-outlined" data-icon="dashboard">dashboard</span>
<span>Tableau de bord</span>
</a>
<a class="flex items-center px-6 py-3 space-x-3 text-blue-900 dark:text-white font-semibold border-r-4 border-blue-900 dark:border-blue-400 bg-blue-50/50 dark:bg-blue-900/20 cursor-pointer active:scale-95" href="#">
<span class="material-symbols-outlined" data-icon="domain" style="font-variation-settings: 'FILL' 1;">domain</span>
<span>Résidences</span>
</a>
<a class="flex items-center px-6 py-3 space-x-3 text-slate-500 dark:text-slate-400 hover:text-blue-800 dark:hover:text-blue-200 hover:bg-slate-100 dark:hover:bg-slate-800 transition-colors duration-200 cursor-pointer active:scale-95" href="#">
<span class="material-symbols-outlined" data-icon="account_balance">account_balance</span>
<span>Comptabilité</span>
</a>
<a class="flex items-center px-6 py-3 space-x-3 text-slate-500 dark:text-slate-400 hover:text-blue-800 dark:hover:text-blue-200 hover:bg-slate-100 dark:hover:bg-slate-800 transition-colors duration-200 cursor-pointer active:scale-95" href="#">
<span class="material-symbols-outlined" data-icon="groups">groups</span>
<span>Assemblées</span>
</a>
<a class="flex items-center px-6 py-3 space-x-3 text-slate-500 dark:text-slate-400 hover:text-blue-800 dark:hover:text-blue-200 hover:bg-slate-100 dark:hover:bg-slate-800 transition-colors duration-200 cursor-pointer active:scale-95" href="#">
<span class="material-symbols-outlined" data-icon="settings">settings</span>
<span>Paramètres</span>
</a>
</nav>
<div class="px-6 mt-auto">
<button class="w-full py-3 px-4 bg-primary text-on-primary rounded-lg font-semibold text-sm flex items-center justify-center space-x-2 shadow-lg shadow-primary/20 hover:opacity-90 transition-all cursor-pointer active:scale-95">
<span class="material-symbols-outlined text-sm" data-icon="add">add</span>
<span>Nouvelle Résidence</span>
</button>
</div>
</aside>
<!-- Main Content Area -->
<div class="ml-64 flex flex-col min-h-screen">
<!-- TopNavBar -->
<header class="sticky top-0 z-40 flex items-center justify-between px-8 w-full h-16 bg-white/80 dark:bg-slate-900/80 backdrop-blur-md border-b border-slate-100 dark:border-slate-800/50 shadow-sm dark:shadow-none font-inter text-sm font-medium">
<div class="flex items-center space-x-8">
<span class="text-primary font-bold text-lg">Portail Fiduciaire</span>
<nav class="flex space-x-6">
<a class="text-slate-600 dark:text-slate-400 hover:text-blue-700 dark:hover:text-blue-300 transition-all duration-200" href="#">Documents</a>
<a class="text-slate-600 dark:text-slate-400 hover:text-blue-700 dark:hover:text-blue-300 transition-all duration-200" href="#">Rapports</a>
<a class="text-slate-600 dark:text-slate-400 hover:text-blue-700 dark:hover:text-blue-300 transition-all duration-200" href="#">Assistance</a>
</nav>
</div>
<div class="flex items-center space-x-6">
<div class="relative group">
<span class="absolute inset-y-0 left-0 pl-3 flex items-center text-slate-400">
<span class="material-symbols-outlined text-sm" data-icon="search">search</span>
</span>
<input class="pl-10 pr-4 py-2 bg-surface-container-low border-none rounded-full text-xs w-64 focus:ring-2 focus:ring-primary/20 transition-all" placeholder="Rechercher une résidence..." type="text"/>
</div>
<div class="flex items-center space-x-4">
<button class="text-slate-600 dark:text-slate-400 hover:text-primary transition-colors">
<span class="material-symbols-outlined" data-icon="notifications">notifications</span>
</button>
<div class="flex items-center space-x-3 border-l pl-4 border-slate-200 dark:border-slate-700">
<div class="text-right">
<p class="text-xs font-bold text-primary">Jean Dupont</p>
<p class="text-[10px] text-slate-500">Gestionnaire Principal</p>
</div>
<img alt="Avatar Gestionnaire" class="w-8 h-8 rounded-full border border-slate-200 object-cover" data-alt="professional corporate headshot of a middle-aged man with short hair and a confident smile in a bright office setting" src="https://lh3.googleusercontent.com/aida-public/AB6AXuC_cuHjxPQaUb3ZdVr8VwWjyvKvD_SIv27Ruyfq3K1NU9i53i9kXD7N8LVAfiK31K3k2_CkzLIjmxForiLZq_3XK_ajjGyolA2_RPHC7a089kZf2pvw75-TLHCFb0UsliBs0QmsFKrX5oUvHsMaa7WYjlHivECZ_IQnwGb1txnWQkDH5efCjY4NU64y1cl09tDEiJx8SCefIa3-dbpCKgdcgY-4QcTjR6I2ZIjIuZyOjyPx5lDm27c3KF-IjMmMCz-Y_vYOnCteGeUr"/>
</div>
</div>
</div>
</header>
<!-- Page Canvas -->
<main class="p-8 space-y-8 max-w-7xl mx-auto w-full">
<!-- Hero Header Section -->
<div class="flex flex-col md:flex-row md:items-end justify-between gap-6">
<div>
<h2 class="text-3xl font-extrabold tracking-tight text-primary">Gestion des Résidences</h2>
<p class="text-on-surface-variant mt-2 max-w-xl italic">Visualisez, filtrez et administrez l'ensemble de votre parc immobilier avec précision et transparence.</p>
</div>
<div class="flex items-center space-x-3">
<button class="px-5 py-2.5 bg-secondary-container text-on-secondary-container rounded-lg font-semibold flex items-center space-x-2 hover:bg-slate-200 transition-all">
<span class="material-symbols-outlined text-lg" data-icon="file_download">file_download</span>
<span>Exporter</span>
</button>
<button class="px-5 py-2.5 bg-gradient-to-r from-primary to-primary-container text-on-primary rounded-lg font-semibold flex items-center space-x-2 shadow-lg shadow-primary/20 hover:scale-[1.02] active:scale-95 transition-all">
<span class="material-symbols-outlined text-lg" data-icon="add_business">add_business</span>
<span>Ajouter une résidence</span>
</button>
</div>
</div>
<!-- Stats Bar (Bento-ish) -->
<div class="grid grid-cols-1 md:grid-cols-4 gap-4">
<div class="bg-surface-container-lowest p-6 rounded-xl shadow-sm border border-outline-variant/10">
<p class="text-xs font-bold text-on-surface-variant uppercase tracking-widest mb-1">Total Résidences</p>
<div class="flex items-baseline space-x-2">
<span class="text-3xl font-extrabold text-primary">24</span>
<span class="text-tertiary-container text-xs font-medium">+2 ce mois</span>
</div>
</div>
<div class="bg-surface-container-lowest p-6 rounded-xl shadow-sm border border-outline-variant/10">
<p class="text-xs font-bold text-on-surface-variant uppercase tracking-widest mb-1">Unités Totales</p>
<div class="flex items-baseline space-x-2">
<span class="text-3xl font-extrabold text-primary">1,482</span>
<span class="text-tertiary-container text-xs font-medium">Occupées 98%</span>
</div>
</div>
<div class="bg-surface-container-lowest p-6 rounded-xl shadow-sm border border-outline-variant/10">
<p class="text-xs font-bold text-on-surface-variant uppercase tracking-widest mb-1">Taux de Recouvrement</p>
<div class="flex items-baseline space-x-2">
<span class="text-3xl font-extrabold text-primary">94.2%</span>
<span class="text-error text-xs font-medium">-0.4%</span>
</div>
</div>
<div class="bg-surface-container-lowest p-6 rounded-xl shadow-sm border border-outline-variant/10">
<p class="text-xs font-bold text-on-surface-variant uppercase tracking-widest mb-1">Interventions en cours</p>
<div class="flex items-baseline space-x-2">
<span class="text-3xl font-extrabold text-primary">18</span>
<span class="text-tertiary-container text-xs font-medium">8 urgentes</span>
</div>
</div>
</div>
<!-- Table Filters and List -->
<div class="bg-surface-container-lowest rounded-xl shadow-sm overflow-hidden border border-outline-variant/10">
<div class="p-6 border-b border-surface-container flex flex-wrap items-center justify-between gap-4">
<div class="flex items-center space-x-4 flex-1 min-w-[300px]">
<div class="relative flex-1">
<span class="absolute inset-y-0 left-3 flex items-center text-outline">
<span class="material-symbols-outlined text-sm" data-icon="search">search</span>
</span>
<input class="w-full pl-10 pr-4 py-2.5 bg-surface-container-low border border-outline-variant/20 rounded-lg text-sm focus:ring-1 focus:ring-primary outline-none" placeholder="Rechercher par nom, adresse..." type="text"/>
</div>
<button class="px-4 py-2.5 bg-surface-container-low text-on-surface-variant rounded-lg border border-outline-variant/20 flex items-center space-x-2 hover:bg-surface-container transition-all">
<span class="material-symbols-outlined text-sm" data-icon="filter_list">filter_list</span>
<span class="text-xs font-semibold">Filtres</span>
</button>
</div>
<div class="flex items-center space-x-2">
<span class="text-xs text-on-surface-variant font-medium">Trier par:</span>
<select class="text-xs bg-transparent border-none font-bold text-primary focus:ring-0 cursor-pointer">
<option>Nom (A-Z)</option>
<option>Plus d'unités</option>
<option>Date d'ajout</option>
</select>
</div>
</div>
<div class="overflow-x-auto">
<table class="w-full text-left border-collapse">
<thead>
<tr class="bg-surface-container-high">
<th class="px-6 py-4 text-xs font-bold text-on-surface-variant uppercase tracking-widest">Résidence</th>
<th class="px-6 py-4 text-xs font-bold text-on-surface-variant uppercase tracking-widest">Adresse</th>
<th class="px-6 py-4 text-xs font-bold text-on-surface-variant uppercase tracking-widest">Unités</th>
<th class="px-6 py-4 text-xs font-bold text-on-surface-variant uppercase tracking-widest">Gestionnaire</th>
<th class="px-6 py-4 text-xs font-bold text-on-surface-variant uppercase tracking-widest">Statut</th>
<th class="px-6 py-4 text-right text-xs font-bold text-on-surface-variant uppercase tracking-widest">Actions</th>
</tr>
</thead>
<tbody class="divide-y divide-surface-container">
<!-- Residence Row 1 -->
<tr class="hover:bg-surface-container-low transition-colors group">
<td class="px-6 py-5">
<div class="flex items-center space-x-4">
<div class="w-10 h-10 rounded-lg bg-primary-container/10 flex items-center justify-center text-primary">
<span class="material-symbols-outlined" data-icon="apartment">apartment</span>
</div>
<div>
<p class="font-bold text-primary leading-none">Les Jardins d'Émeraude</p>
<p class="text-[10px] text-on-surface-variant mt-1 uppercase tracking-tight">Réf: R-2024-001</p>
</div>
</div>
</td>
<td class="px-6 py-5">
<p class="text-sm text-on-surface-variant">12 Avenue des Champs, 75008 Paris</p>
</td>
<td class="px-6 py-5">
<div class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-secondary-container text-on-secondary-container">
                                        124 Unités
                                    </div>
</td>
<td class="px-6 py-5">
<div class="flex items-center space-x-2">
<img alt="Manager" class="w-6 h-6 rounded-full object-cover" data-alt="close up headshot of a professional man in his 30s with a neat beard and suit" src="https://lh3.googleusercontent.com/aida-public/AB6AXuBCSSL6GPKAjTVHvt5QRLhKX80F03zDEupVr7SyjokBX8ab8O8lVccGWTwP5iy1tJsMox8TRKUHOVGUhUlhuUsLqHrNOuxEJcFEDCaQcLP5modZ9iNVKWJaTppPNAh0Oe3TD1nzshLl5m08OhwglTY5eXnRj6BiZN3t8l03omHrLIAQmsu75S3bH5K9LpHd2Y8PBRV81G0je5qDBG3lBTDrU4JzvYvHtBoQN6txm0E515cxsIjrpf3W1NkYvclNuLmiWINey1MaTGKY"/>
<span class="text-sm font-medium">Marc Lefebvre</span>
</div>
</td>
<td class="px-6 py-5">
<span class="inline-flex items-center px-2 py-1 rounded text-[10px] font-bold uppercase tracking-widest bg-tertiary-container text-on-tertiary-container">
                                        Actif
                                    </span>
</td>
<td class="px-6 py-5 text-right">
<div class="flex items-center justify-end space-x-1 opacity-0 group-hover:opacity-100 transition-opacity">
<button class="p-2 text-on-surface-variant hover:text-primary transition-colors" title="Détails">
<span class="material-symbols-outlined text-lg" data-icon="visibility">visibility</span>
</button>
<button class="p-2 text-on-surface-variant hover:text-primary transition-colors" title="Modifier">
<span class="material-symbols-outlined text-lg" data-icon="edit">edit</span>
</button>
<button class="p-2 text-on-surface-variant hover:text-error transition-colors" title="Supprimer">
<span class="material-symbols-outlined text-lg" data-icon="delete">delete</span>
</button>
</div>
</td>
</tr>
<!-- Residence Row 2 -->
<tr class="hover:bg-surface-container-low transition-colors group">
<td class="px-6 py-5">
<div class="flex items-center space-x-4">
<div class="w-10 h-10 rounded-lg bg-primary-container/10 flex items-center justify-center text-primary">
<span class="material-symbols-outlined" data-icon="villa">villa</span>
</div>
<div>
<p class="font-bold text-primary leading-none">Villa des Glycines</p>
<p class="text-[10px] text-on-surface-variant mt-1 uppercase tracking-tight">Réf: R-2024-042</p>
</div>
</div>
</td>
<td class="px-6 py-5">
<p class="text-sm text-on-surface-variant">45 Boulevard Victor Hugo, 06000 Nice</p>
</td>
<td class="px-6 py-5">
<div class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-secondary-container text-on-secondary-container">
                                        48 Unités
                                    </div>
</td>
<td class="px-6 py-5">
<div class="flex items-center space-x-2">
<img alt="Manager" class="w-6 h-6 rounded-full object-cover" data-alt="portrait of a professional woman with brown hair smiling warmly in a minimalist modern office" src="https://lh3.googleusercontent.com/aida-public/AB6AXuAuPc8zLJ_-EYqp7gxj_2L_5aGeHNfZJ-UUweVYZvCNcB6uVpIgf7M44CXi1RLjTQscVtQS_L5cgvCmgoXEFSflGBZ4KGyxKjiK9FQ5hQivfDY09TlqyBFY1I_acSeB2wM0_Cipelasfzxf_cWd56eGlI37RsFlHM4zlWNjXaUw90XIKnRcJ-h3xNbUInIkKg52VWBfNzYEPMTcAo4HKNeyLlHpu310Rd-yi5ZCU8DBK0X6if7MwZknIDodWdeGcehef1SkT5n42Z36"/>
<span class="text-sm font-medium">Sophie Martin</span>
</div>
</td>
<td class="px-6 py-5">
<span class="inline-flex items-center px-2 py-1 rounded text-[10px] font-bold uppercase tracking-widest bg-tertiary-container text-on-tertiary-container">
                                        Actif
                                    </span>
</td>
<td class="px-6 py-5 text-right">
<div class="flex items-center justify-end space-x-1 opacity-0 group-hover:opacity-100 transition-opacity">
<button class="p-2 text-on-surface-variant hover:text-primary transition-colors" title="Détails">
<span class="material-symbols-outlined text-lg" data-icon="visibility">visibility</span>
</button>
<button class="p-2 text-on-surface-variant hover:text-primary transition-colors" title="Modifier">
<span class="material-symbols-outlined text-lg" data-icon="edit">edit</span>
</button>
<button class="p-2 text-on-surface-variant hover:text-error transition-colors" title="Supprimer">
<span class="material-symbols-outlined text-lg" data-icon="delete">delete</span>
</button>
</div>
</td>
</tr>
<!-- Residence Row 3 -->
<tr class="hover:bg-surface-container-low transition-colors group">
<td class="px-6 py-5">
<div class="flex items-center space-x-4">
<div class="w-10 h-10 rounded-lg bg-primary-container/10 flex items-center justify-center text-primary">
<span class="material-symbols-outlined" data-icon="corporate_fare">corporate_fare</span>
</div>
<div>
<p class="font-bold text-primary leading-none">Résidence Le Belvédère</p>
<p class="text-[10px] text-on-surface-variant mt-1 uppercase tracking-tight">Réf: R-2023-118</p>
</div>
</div>
</td>
<td class="px-6 py-5">
<p class="text-sm text-on-surface-variant">8 Quai de la Rapée, 75012 Paris</p>
</td>
<td class="px-6 py-5">
<div class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-secondary-container text-on-secondary-container">
                                        210 Unités
                                    </div>
</td>
<td class="px-6 py-5">
<div class="flex items-center space-x-2">
<img alt="Manager" class="w-6 h-6 rounded-full object-cover" data-alt="professional male executive in a blue shirt smiling, blurred modern architectural background" src="https://lh3.googleusercontent.com/aida-public/AB6AXuCKe6Ii_C0BeDI-KISnkYJwdzL9DRHbTJ9nnnRfgPNt3zhYMQXaE4su2i241PDD9FuiIpKkot0rmZoeLq64TjPox-e7YdDSHvpBzF9qeDUFtiy60WzsnKdLyUoeRbRZL4_o5tkC5C6ZRFh2i9mTPEfjqGU7kXDkaAXK9niys2OKaLamWXjOKQq12bXnVMWpugjzKn_W7bx-rjnVZqpUxf6Pj3P8pquabSEmd6XYohnqG1cY5xM-hb5_0DzjNeABp3qggsPZISVEkjO5"/>
<span class="text-sm font-medium">Jean Dupont</span>
</div>
</td>
<td class="px-6 py-5">
<span class="inline-flex items-center px-2 py-1 rounded text-[10px] font-bold uppercase tracking-widest bg-outline text-surface-container-lowest">
                                        En révision
                                    </span>
</td>
<td class="px-6 py-5 text-right">
<div class="flex items-center justify-end space-x-1 opacity-0 group-hover:opacity-100 transition-opacity">
<button class="p-2 text-on-surface-variant hover:text-primary transition-colors" title="Détails">
<span class="material-symbols-outlined text-lg" data-icon="visibility">visibility</span>
</button>
<button class="p-2 text-on-surface-variant hover:text-primary transition-colors" title="Modifier">
<span class="material-symbols-outlined text-lg" data-icon="edit">edit</span>
</button>
<button class="p-2 text-on-surface-variant hover:text-error transition-colors" title="Supprimer">
<span class="material-symbols-outlined text-lg" data-icon="delete">delete</span>
</button>
</div>
</td>
</tr>
</tbody>
</table>
</div>
<!-- Pagination -->
<div class="p-6 border-t border-surface-container flex items-center justify-between">
<p class="text-xs text-on-surface-variant">Affichage de <span class="font-bold">1-10</span> sur <span class="font-bold">24</span> résidences</p>
<div class="flex space-x-1">
<button class="px-3 py-1 rounded border border-outline-variant/30 text-xs font-semibold text-on-surface-variant hover:bg-surface-container-low transition-colors">Précédent</button>
<button class="px-3 py-1 rounded bg-primary text-on-primary text-xs font-bold">1</button>
<button class="px-3 py-1 rounded border border-outline-variant/30 text-xs font-semibold text-on-surface-variant hover:bg-surface-container-low transition-colors">2</button>
<button class="px-3 py-1 rounded border border-outline-variant/30 text-xs font-semibold text-on-surface-variant hover:bg-surface-container-low transition-colors">3</button>
<button class="px-3 py-1 rounded border border-outline-variant/30 text-xs font-semibold text-on-surface-variant hover:bg-surface-container-low transition-colors">Suivant</button>
</div>
</div>
</div>
<!-- Contextual Card: Map Preview -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-8">
<div class="md:col-span-2 relative h-80 rounded-2xl overflow-hidden shadow-xl border-4 border-white">
<img class="w-full h-full object-cover" data-alt="abstract stylized birds eye view map of a modern city with clean geometric streets and blue water features" data-location="Paris" src="https://lh3.googleusercontent.com/aida-public/AB6AXuB1w3Xm3EvbecShAyhFAK8VGh2qTrojoo9XX1p-c6c-CSsALS2YtVWPmz0DV7WdyFw2oDNBp83ClbjUjkByxvAknZLr6H509X8ffTAH7ttTconaHZRreZFy3mGN0-Ss2JJmM445slxxOsuXt726Xl3f9xm4xyM_emwP0asFs3eXpPrqKBSm9CTNmhP38E23dS-saqxz8rk6iWfHipBT8QcL2dKKtiSlJa4n-_f4RdY6h8uou3Q6RxM7dW8wUYmbPFSo2Bf8Ju790zvk"/>
<div class="absolute inset-0 bg-gradient-to-t from-primary/60 to-transparent"></div>
<div class="absolute bottom-6 left-6 text-white">
<h3 class="text-xl font-bold">Couverture Géographique</h3>
<p class="text-sm opacity-90">Concentration majeure sur l'Île-de-France et la Côte d'Azur.</p>
</div>
</div>
<div class="bg-primary p-8 rounded-2xl text-white flex flex-col justify-between shadow-xl">
<div>
<span class="material-symbols-outlined text-4xl opacity-50" data-icon="auto_awesome">auto_awesome</span>
<h3 class="text-xl font-bold mt-4">Insights Prédictifs</h3>
<p class="text-sm text-on-primary-container mt-2">D'après vos données actuelles, vous pourriez réduire les frais de maintenance de 12% sur les résidences de plus de 100 unités.</p>
</div>
<button class="mt-8 text-sm font-bold flex items-center space-x-2 hover:underline">
<span>Voir le rapport complet</span>
<span class="material-symbols-outlined text-sm" data-icon="arrow_forward">arrow_forward</span>
</button>
</div>
</div>
</main>
<!-- Footer -->
<footer class="mt-auto p-8 border-t border-slate-100 bg-white/50 text-center">
<p class="text-xs text-on-surface-variant">© 2024 Gestion Syndic. Tous droits réservés. Système de Gestion Fiduciaire v4.2.1</p>
</footer>
</div>
<?php include __DIR__ . '/../include/footer.php'; ?>


