<?php $title = 'client_mon_espace'; include __DIR__ . '/../include/header.php'; ?>
<!-- SideNavBar (Authority: JSON) -->
<aside class="fixed left-0 top-0 h-full flex flex-col h-screen w-64 border-r border-slate-200/50 dark:border-slate-800/50 bg-slate-100 dark:bg-slate-900 z-[60]">
<div class="p-6 flex items-center gap-3">
<div class="w-10 h-10 rounded-lg bg-primary flex items-center justify-center text-on-primary">
<span class="material-symbols-outlined" data-icon="domain">domain</span>
</div>
<div>
<h1 class="text-lg font-black text-[#001d47] dark:text-white tracking-tighter">Gestion Syndic</h1>
<p class="text-[10px] uppercase tracking-widest text-slate-500 font-bold">Administration</p>
</div>
</div>
<nav class="mt-4 flex-1 px-4 space-y-1">
<!-- Active: Tableau de bord -->
<a class="flex items-center gap-3 px-4 py-3 rounded-lg text-[#001d47] dark:text-white font-bold border-r-4 border-[#001d47] dark:border-blue-400 bg-white/50 dark:bg-slate-800/50 transition-transform scale-95 active:scale-90" href="#">
<span class="material-symbols-outlined" data-icon="dashboard">dashboard</span>
<span class="font-['Inter'] font-medium text-sm tracking-wide">Tableau de bord</span>
</a>
<a class="flex items-center gap-3 px-4 py-3 rounded-lg text-slate-500 dark:text-slate-400 hover:text-[#001d47] dark:hover:text-white hover:bg-slate-200/50 dark:hover:bg-slate-800 transition-all duration-200" href="#">
<span class="material-symbols-outlined" data-icon="domain">domain</span>
<span class="font-['Inter'] font-medium text-sm tracking-wide">Résidences</span>
</a>
<a class="flex items-center gap-3 px-4 py-3 rounded-lg text-slate-500 dark:text-slate-400 hover:text-[#001d47] dark:hover:text-white hover:bg-slate-200/50 dark:hover:bg-slate-800 transition-all duration-200" href="#">
<span class="material-symbols-outlined" data-icon="group">group</span>
<span class="font-['Inter'] font-medium text-sm tracking-wide">Copropriétaires</span>
</a>
<a class="flex items-center gap-3 px-4 py-3 rounded-lg text-slate-500 dark:text-slate-400 hover:text-[#001d47] dark:hover:text-white hover:bg-slate-200/50 dark:hover:bg-slate-800 transition-all duration-200" href="#">
<span class="material-symbols-outlined" data-icon="payments">payments</span>
<span class="font-['Inter'] font-medium text-sm tracking-wide">Finances</span>
</a>
<a class="flex items-center gap-3 px-4 py-3 rounded-lg text-slate-500 dark:text-slate-400 hover:text-[#001d47] dark:hover:text-white hover:bg-slate-200/50 dark:hover:bg-slate-800 transition-all duration-200" href="#">
<span class="material-symbols-outlined" data-icon="build">build</span>
<span class="font-['Inter'] font-medium text-sm tracking-wide">Interventions</span>
</a>
<a class="flex items-center gap-3 px-4 py-3 rounded-lg text-slate-500 dark:text-slate-400 hover:text-[#001d47] dark:hover:text-white hover:bg-slate-200/50 dark:hover:bg-slate-800 transition-all duration-200" href="#">
<span class="material-symbols-outlined" data-icon="settings">settings</span>
<span class="font-['Inter'] font-medium text-sm tracking-wide">Paramètres</span>
</a>
</nav>
<div class="p-4 mt-auto">
<button class="w-full py-3 px-4 bg-primary text-on-primary rounded-xl font-bold flex items-center justify-center gap-2 hover:opacity-90 transition-all shadow-lg shadow-primary/20">
<span class="material-symbols-outlined text-sm" data-icon="add">add</span>
<span>Nouveau Dossier</span>
</button>
</div>
</aside>
<!-- TopNavBar (Authority: JSON) -->
<header class="fixed top-0 right-0 left-64 z-50 h-16 bg-white/80 dark:bg-slate-950/80 backdrop-blur-md border-b border-slate-200/20 dark:border-slate-800/20 flex justify-between items-center px-8 shadow-sm dark:shadow-none">
<div class="flex items-center gap-6 flex-1">
<div class="relative w-full max-w-md">
<span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-lg" data-icon="search">search</span>
<input class="w-full bg-surface-container-lowest border border-outline-variant/20 rounded-lg py-2 pl-10 pr-4 text-sm focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all" placeholder="Rechercher une facture, un document..." type="text"/>
</div>
<nav class="flex items-center gap-6">
<a class="text-[#001d47] dark:text-blue-400 font-semibold border-b-2 border-[#001d47] py-5 font-['Inter'] text-sm" href="#">Documents</a>
<a class="text-slate-600 dark:text-slate-400 hover:text-[#1a335e] dark:hover:text-blue-300 transition-all font-['Inter'] text-sm" href="#">Messagerie</a>
<a class="text-slate-600 dark:text-slate-400 hover:text-[#1a335e] dark:hover:text-blue-300 transition-all font-['Inter'] text-sm" href="#">Support</a>
</nav>
</div>
<div class="flex items-center gap-4">
<button class="w-10 h-10 flex items-center justify-center text-slate-600 dark:text-slate-400 hover:bg-slate-100 rounded-full transition-colors">
<span class="material-symbols-outlined" data-icon="notifications">notifications</span>
</button>
<button class="w-10 h-10 flex items-center justify-center text-slate-600 dark:text-slate-400 hover:bg-slate-100 rounded-full transition-colors">
<span class="material-symbols-outlined" data-icon="help_outline">help_outline</span>
</button>
<div class="h-8 w-[1px] bg-slate-200 mx-2"></div>
<div class="flex items-center gap-3">
<div class="text-right hidden sm:block">
<p class="text-xs font-bold text-primary">Jean-Marc Lefebvre</p>
<p class="text-[10px] text-slate-500">Copropriétaire #8821</p>
</div>
<img alt="Photo de profil administrateur" class="w-10 h-10 rounded-full object-cover border-2 border-white shadow-sm" data-alt="professional portrait of a middle-aged man with a friendly expression, wearing a navy blue blazer against a clean studio background" src="https://lh3.googleusercontent.com/aida-public/AB6AXuCVntbKcf44YTbNoEh5riWFni9lXCWc0n_NESTawBElWs4Y-GPbWrRhqBdDvD3s3GHylcsFQvZcTUmBg1DDuQ-nMZcUb1hRI4mcKoRL-eHzcs9YPOdUvqwYugUBnx0sUywcVNRzl4i60R1CLi-DqcgCIPbJV7YziKHLyewesuFNbxUhAcmXmQKtYNwCzeuCSV46zWeiy-wSCGFIp5UsqcF8-HbYx6yVcBFG-mHnS38FF7Dfmr3cEUPghkPV_aKUttfZM9QNadgIB1N-"/>
</div>
</div>
</header>
<!-- Main Content -->
<main class="ml-64 pt-24 px-8 pb-12">
<!-- Header Section -->
<div class="flex justify-between items-end mb-8">
<div>
<h2 class="text-3xl font-extrabold text-primary tracking-tight mb-1">Bienvenue dans votre espace</h2>
<p class="text-on-surface-variant font-medium">Résidence "Le Parc des Cèdres" — Lot #42</p>
</div>
<div class="flex gap-3">
<button class="px-5 py-2.5 bg-secondary-container text-on-secondary-container rounded-lg font-semibold text-sm hover:opacity-80 transition-all">
                    Télécharger Relevé
                </button>
<button class="px-6 py-2.5 bg-gradient-to-r from-primary to-primary-container text-on-primary rounded-lg font-bold text-sm shadow-lg shadow-primary/20 hover:scale-[1.02] active:scale-95 transition-all">
                    Payer mes charges
                </button>
</div>
</div>
<!-- Bento Grid Layout -->
<div class="grid grid-cols-12 gap-6">
<!-- Financial Status Card (Solde) -->
<div class="col-span-12 lg:col-span-4 p-8 bg-surface-container-lowest rounded-xl shadow-sm border border-outline-variant/10 relative overflow-hidden flex flex-col justify-between min-h-[220px]">
<div class="absolute top-0 right-0 w-32 h-32 bg-primary/5 rounded-full -mr-16 -mt-16 blur-3xl"></div>
<div>
<p class="text-xs font-bold text-on-tertiary-container uppercase tracking-widest mb-4">Solde Actuel</p>
<h3 class="text-5xl font-black text-primary tracking-tighter">- 452,30 €</h3>
<p class="mt-2 flex items-center gap-1 text-error font-semibold text-sm">
<span class="material-symbols-outlined text-sm" data-icon="warning">warning</span>
                        À régulariser avant le 15/10
                    </p>
</div>
<div class="mt-6 pt-6 border-t border-slate-100 flex justify-between items-center">
<span class="text-xs text-slate-400 font-medium italic">Dernier paiement le 12/08</span>
<span class="text-xs font-bold text-primary underline cursor-pointer">Historique complet</span>
</div>
</div>
<!-- Profile Overview -->
<div class="col-span-12 lg:col-span-5 p-8 bg-surface-container-low rounded-xl flex items-center gap-8 border border-outline-variant/10">
<div class="relative">
<img alt="Résidence" class="w-32 h-32 rounded-full object-cover shadow-xl border-4 border-white" data-alt="architectural close-up of a modern high-end apartment building with large glass balconies and limestone facade under a clear blue sky" src="https://lh3.googleusercontent.com/aida-public/AB6AXuDK7RXs8k9ftxXxRI8ae69hOKGYQSaOqgGo-_5WPxfRiygVDDCVid4dSAI8VIG-7oGNZ5uUm2ixK39pH8qs47tocs0fZq1UaxpuFlKINn4hlet-2Qn3mMddwnAHmD4F6_q13cPYdbs7O-n3Pj_CVGVL0SRqd8DY5PLKRzGKukY7m-MQt4EZQ1Y-vjwJNySaM0d8q_KWMceZrQaw7G-UY8ReMrP99oVEB8hQbnBlXWiJB9rYjee_BMtmqHMa3OqjQb51r4UyJThrv5zX"/>
<div class="absolute -bottom-2 -right-2 bg-white p-2 rounded-full shadow-md text-primary">
<span class="material-symbols-outlined" data-icon="home_work">home_work</span>
</div>
</div>
<div class="space-y-4">
<div>
<h4 class="text-lg font-bold text-primary leading-tight">M. Lefebvre Jean-Marc</h4>
<p class="text-sm text-slate-500">Lot #42 • T3 • 2ème Étage</p>
</div>
<div class="grid grid-cols-2 gap-4">
<div class="flex items-center gap-2 text-sm text-slate-600">
<span class="material-symbols-outlined text-slate-400" data-icon="call">call</span>
<span>06.12.XX.XX.89</span>
</div>
<div class="flex items-center gap-2 text-sm text-slate-600">
<span class="material-symbols-outlined text-slate-400" data-icon="mail">mail</span>
<span>jm.l@example.com</span>
</div>
</div>
<button class="text-xs font-bold text-primary hover:underline flex items-center gap-1">
                        Modifier mes informations <span class="material-symbols-outlined text-[14px]" data-icon="arrow_forward">arrow_forward</span>
</button>
</div>
</div>
<!-- Quick Action Card -->
<div class="col-span-12 lg:col-span-3 bg-tertiary-container text-on-tertiary-container rounded-xl p-6 flex flex-col justify-between border border-primary-container/20">
<div class="space-y-2">
<div class="w-10 h-10 bg-white/10 rounded-lg flex items-center justify-center">
<span class="material-symbols-outlined text-white" data-icon="construction">construction</span>
</div>
<h4 class="text-white font-bold text-lg">Signaler un incident</h4>
<p class="text-sm text-white/60">Une panne d'ascenseur ou un problème de plomberie ?</p>
</div>
<button class="w-full mt-4 py-2 bg-white/10 hover:bg-white/20 text-white rounded-lg text-sm font-bold transition-all flex items-center justify-center gap-2">
                    Créer une intervention <span class="material-symbols-outlined text-sm" data-icon="open_in_new">open_in_new</span>
</button>
</div>
<!-- Invoices Data Grid -->
<div class="col-span-12 xl:col-span-8 bg-surface-container-lowest rounded-xl shadow-sm border border-outline-variant/10 overflow-hidden">
<div class="p-6 border-b border-slate-100 flex justify-between items-center">
<h3 class="font-black text-primary tracking-tight">Dernières Factures</h3>
<div class="flex gap-2">
<button class="p-2 hover:bg-slate-50 rounded text-slate-400"><span class="material-symbols-outlined text-lg" data-icon="filter_list">filter_list</span></button>
<button class="text-xs font-bold text-primary px-3 py-1 bg-primary/5 rounded-full">Voir Tout</button>
</div>
</div>
<table class="w-full text-left border-collapse">
<thead class="bg-surface-container-high">
<tr>
<th class="px-6 py-4 text-[10px] font-black uppercase tracking-widest text-on-surface-variant">Réf. Facture</th>
<th class="px-6 py-4 text-[10px] font-black uppercase tracking-widest text-on-surface-variant">Période</th>
<th class="px-6 py-4 text-[10px] font-black uppercase tracking-widest text-on-surface-variant">Montant</th>
<th class="px-6 py-4 text-[10px] font-black uppercase tracking-widest text-on-surface-variant">Statut</th>
<th class="px-6 py-4 text-[10px] font-black uppercase tracking-widest text-on-surface-variant">Action</th>
</tr>
</thead>
<tbody class="divide-y divide-slate-50">
<tr class="hover:bg-slate-50 transition-colors group">
<td class="px-6 py-4 text-sm font-bold text-primary">FACT-2023-0942</td>
<td class="px-6 py-4 text-sm text-slate-500">T3 2023 - Provisions</td>
<td class="px-6 py-4 text-sm font-bold text-primary">452,30 €</td>
<td class="px-6 py-4">
<span class="px-3 py-1 bg-error-container text-on-error-container text-[10px] font-black rounded-full uppercase tracking-tighter">Non Payé</span>
</td>
<td class="px-6 py-4">
<button class="p-2 text-slate-400 hover:text-primary transition-colors">
<span class="material-symbols-outlined" data-icon="download">download</span>
</button>
</td>
</tr>
<tr class="hover:bg-slate-50 transition-colors group">
<td class="px-6 py-4 text-sm font-bold text-primary">FACT-2023-0618</td>
<td class="px-6 py-4 text-sm text-slate-500">T2 2023 - Provisions</td>
<td class="px-6 py-4 text-sm font-bold text-primary">452,30 €</td>
<td class="px-6 py-4">
<span class="px-3 py-1 bg-tertiary-container text-white text-[10px] font-black rounded-full uppercase tracking-tighter">Payé</span>
</td>
<td class="px-6 py-4">
<button class="p-2 text-slate-400 hover:text-primary transition-colors">
<span class="material-symbols-outlined" data-icon="download">download</span>
</button>
</td>
</tr>
<tr class="hover:bg-slate-50 transition-colors group">
<td class="px-6 py-4 text-sm font-bold text-primary">TRVX-2023-012</td>
<td class="px-6 py-4 text-sm text-slate-500">Ravalement Façade</td>
<td class="px-6 py-4 text-sm font-bold text-primary">1 250,00 €</td>
<td class="px-6 py-4">
<span class="px-3 py-1 bg-tertiary-container text-white text-[10px] font-black rounded-full uppercase tracking-tighter">Payé</span>
</td>
<td class="px-6 py-4">
<button class="p-2 text-slate-400 hover:text-primary transition-colors">
<span class="material-symbols-outlined" data-icon="download">download</span>
</button>
</td>
</tr>
</tbody>
</table>
</div>
<!-- Documents Sidebar List -->
<div class="col-span-12 xl:col-span-4 space-y-6">
<div class="bg-surface-container-lowest p-6 rounded-xl shadow-sm border border-outline-variant/10">
<h3 class="font-black text-primary tracking-tight mb-6 flex items-center justify-between">
                        Documents Utiles
                        <span class="material-symbols-outlined text-slate-300" data-icon="folder_open">folder_open</span>
</h3>
<div class="space-y-3">
<div class="flex items-center gap-4 p-3 hover:bg-surface-container-low rounded-lg transition-all cursor-pointer group border border-transparent hover:border-outline-variant/10">
<div class="w-10 h-10 bg-error/5 text-error rounded-lg flex items-center justify-center">
<span class="material-symbols-outlined" data-icon="picture_as_pdf">picture_as_pdf</span>
</div>
<div class="flex-1">
<p class="text-sm font-bold text-primary group-hover:text-primary-container">Règlement Copropriété</p>
<p class="text-[10px] text-slate-400 uppercase tracking-widest font-bold">PDF • 4.2 MB</p>
</div>
<span class="material-symbols-outlined text-slate-300 group-hover:text-primary" data-icon="more_vert">more_vert</span>
</div>
<div class="flex items-center gap-4 p-3 hover:bg-surface-container-low rounded-lg transition-all cursor-pointer group border border-transparent hover:border-outline-variant/10">
<div class="w-10 h-10 bg-primary/5 text-primary rounded-lg flex items-center justify-center">
<span class="material-symbols-outlined" data-icon="description">description</span>
</div>
<div class="flex-1">
<p class="text-sm font-bold text-primary group-hover:text-primary-container">PV Assemblée Générale 2023</p>
<p class="text-[10px] text-slate-400 uppercase tracking-widest font-bold">PDF • 1.8 MB</p>
</div>
<span class="material-symbols-outlined text-slate-300 group-hover:text-primary" data-icon="more_vert">more_vert</span>
</div>
<div class="flex items-center gap-4 p-3 hover:bg-surface-container-low rounded-lg transition-all cursor-pointer group border border-transparent hover:border-outline-variant/10">
<div class="w-10 h-10 bg-slate-100 text-slate-600 rounded-lg flex items-center justify-center">
<span class="material-symbols-outlined" data-icon="image">image</span>
</div>
<div class="flex-1">
<p class="text-sm font-bold text-primary group-hover:text-primary-container">Carnet d'Entretien</p>
<p class="text-[10px] text-slate-400 uppercase tracking-widest font-bold">DOCX • 0.5 MB</p>
</div>
<span class="material-symbols-outlined text-slate-300 group-hover:text-primary" data-icon="more_vert">more_vert</span>
</div>
</div>
<button class="w-full mt-6 py-2.5 border-2 border-dashed border-outline-variant/40 text-on-surface-variant font-bold text-xs rounded-lg hover:bg-slate-50 transition-colors uppercase tracking-widest">
                        Accéder à tous les fichiers
                    </button>
</div>
<!-- Residence Contact -->
<div class="bg-white p-6 rounded-xl border-l-4 border-primary shadow-sm">
<p class="text-[10px] font-black uppercase tracking-widest text-slate-400 mb-4">Votre Gestionnaire</p>
<div class="flex items-center gap-4">
<img alt="Gestionnaire" class="w-12 h-12 rounded-full object-cover" data-alt="professional woman in corporate attire, minimalist bright office setting, looking directly at camera with a confident smile" src="https://lh3.googleusercontent.com/aida-public/AB6AXuBNiaED1mw2f7xhuBCNOk5gLplaTE1-eYF9oGm768mHH-xy9ViBJqO15WrwUznH6bibCTT1OFH-WRo05Tw69oJlFALIy0hzQTVC25BBuQRlEAiUCuq9kZuOIvyNWMF5FW5F8xighyS7kkRjIHFIj_kdsW1MH_bbym9Un1mflWLFQKNCca0lCEMT1pS3mEaWfvzob0bhy8c8PvS4qionMdP8vVCca_gjuW4KVHPNO1qeHzyMzXsYDKohBkZsxDQRTt1S5cau9a4x8YkF"/>
<div>
<h5 class="text-sm font-bold text-primary">Sophie Durand</h5>
<p class="text-xs text-slate-500">Cabinet Immobilier Azur</p>
</div>
</div>
<div class="mt-4 flex gap-2">
<button class="flex-1 py-2 bg-surface-container text-primary text-xs font-bold rounded-lg hover:bg-surface-container-high transition-all">Message</button>
<button class="flex-1 py-2 bg-surface-container text-primary text-xs font-bold rounded-lg hover:bg-surface-container-high transition-all">Rappel</button>
</div>
</div>
</div>
</div>
</main>
<?php include __DIR__ . '/../include/footer.php'; ?>


