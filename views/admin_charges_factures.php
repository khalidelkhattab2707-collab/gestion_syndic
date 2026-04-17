<?php $title = 'admin_charges_factures'; include __DIR__ . '/../include/header.php'; ?>
<!-- SideNavBar Shell -->
<aside class="fixed left-0 top-0 h-full flex flex-col h-screen w-64 border-r border-slate-200/50 dark:border-slate-800/50 bg-slate-100 dark:bg-slate-900 z-50">
<div class="p-6">
<div class="text-lg font-black text-[#001d47] dark:text-white tracking-tighter mb-1">Gestion Syndic</div>
<div class="text-[10px] uppercase tracking-[0.2em] text-slate-500 font-bold">Administration</div>
</div>
<nav class="flex-1 px-4 space-y-1 mt-4">
<a class="flex items-center gap-3 px-4 py-3 rounded-lg text-slate-500 hover:bg-slate-200/50 transition-colors duration-200 font-medium text-sm tracking-wide group" href="#">
<span class="material-symbols-outlined text-lg">dashboard</span>
                Tableau de bord
            </a>
<a class="flex items-center gap-3 px-4 py-3 rounded-lg text-slate-500 hover:bg-slate-200/50 transition-colors duration-200 font-medium text-sm tracking-wide group" href="#">
<span class="material-symbols-outlined text-lg">domain</span>
                Résidences
            </a>
<a class="flex items-center gap-3 px-4 py-3 rounded-lg text-slate-500 hover:bg-slate-200/50 transition-colors duration-200 font-medium text-sm tracking-wide group" href="#">
<span class="material-symbols-outlined text-lg">group</span>
                Copropriétaires
            </a>
<a class="flex items-center gap-3 px-4 py-3 rounded-lg text-[#001d47] dark:text-white font-bold border-r-4 border-[#001d47] dark:border-blue-400 bg-white/50 dark:bg-slate-800/50 font-medium text-sm tracking-wide group" href="#">
<span class="material-symbols-outlined text-lg" style="font-variation-settings: 'FILL' 1;">payments</span>
                Finances
            </a>
<a class="flex items-center gap-3 px-4 py-3 rounded-lg text-slate-500 hover:bg-slate-200/50 transition-colors duration-200 font-medium text-sm tracking-wide group" href="#">
<span class="material-symbols-outlined text-lg">build</span>
                Interventions
            </a>
<a class="flex items-center gap-3 px-4 py-3 rounded-lg text-slate-500 hover:bg-slate-200/50 transition-colors duration-200 font-medium text-sm tracking-wide group" href="#">
<span class="material-symbols-outlined text-lg">settings</span>
                Paramètres
            </a>
</nav>
<div class="p-4 mt-auto">
<button class="w-full py-3 bg-primary text-white rounded-lg font-bold text-sm tracking-wide flex items-center justify-center gap-2 hover:opacity-90 transition-all active:scale-95">
<span class="material-symbols-outlined text-sm">add_circle</span>
                Nouveau Dossier
            </button>
</div>
</aside>
<!-- TopNavBar Shell -->
<header class="fixed top-0 right-0 left-64 z-40 flex justify-between items-center px-8 bg-white/80 dark:bg-slate-950/80 backdrop-blur-md h-16 border-b border-slate-200/20 dark:border-slate-800/20">
<div class="flex items-center gap-6">
<div class="relative group">
<span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-lg">search</span>
<input class="pl-10 pr-4 py-1.5 bg-surface-container-low border-none rounded-full text-sm focus:ring-2 focus:ring-primary/20 w-64 transition-all" placeholder="Rechercher une facture..." type="text"/>
</div>
<nav class="flex gap-6">
<a class="text-slate-600 font-medium text-sm hover:text-[#1a335e] transition-all" href="#">Documents</a>
<a class="text-slate-600 font-medium text-sm hover:text-[#1a335e] transition-all" href="#">Messagerie</a>
<a class="text-slate-600 font-medium text-sm hover:text-[#1a335e] transition-all" href="#">Support</a>
</nav>
</div>
<div class="flex items-center gap-4">
<button class="text-slate-500 hover:text-primary transition-colors">
<span class="material-symbols-outlined">notifications</span>
</button>
<button class="text-slate-500 hover:text-primary transition-colors">
<span class="material-symbols-outlined">help_outline</span>
</button>
<div class="h-8 w-px bg-slate-200 mx-2"></div>
<div class="flex items-center gap-3 cursor-pointer group">
<img class="w-8 h-8 rounded-full object-cover" data-alt="portrait of a professional male administrator in a dark blue suit with a clean background" src="https://lh3.googleusercontent.com/aida-public/AB6AXuDHZSYTbPuw1em9CrMtOtSnxb6UbgZ7MC1Bf1wP6FVcUnwx09kCDYitVpB1bGKecCQuA937agveQ_Nma10vCBxOLSLtC_6H6t5v63yNHCtEnHeKIovs6LK3i04NmpNMi8V1Qkl62DW9oBciXDLPeCnmVbYOXWR_jlvH_QbPEk2EEBDVGfYWDrkkWlvbcsujIMajd3ERQePEcurLk-JxK2cQd6_q_zkvC4K7jL2o1KSGY7-ghwuZc9bttH9w-rRK3jtXdoNBiHAhmb5b"/>
<div class="flex flex-col">
<span class="text-xs font-bold text-primary">Jean Dupont</span>
<span class="text-[10px] text-slate-400">Admin Principal</span>
</div>
</div>
</div>
</header>
<!-- Main Content Area -->
<main class="ml-64 pt-24 pb-12 px-10 min-h-screen">
<!-- Header Section -->
<div class="flex justify-between items-end mb-10">
<div>
<h1 class="text-3xl font-extrabold text-primary tracking-tight mb-2">Gestion des Charges</h1>
<p class="text-slate-500 text-sm max-w-md">Administrez les appels de fonds, suivez les encaissements et gérez les factures de la copropriété avec précision.</p>
</div>
<div class="flex gap-3">
<button class="px-5 py-2.5 bg-surface-container-high text-primary rounded-lg font-bold text-sm flex items-center gap-2 hover:bg-surface-container transition-all">
<span class="material-symbols-outlined text-sm">download</span>
                    Exporter Rapport
                </button>
<button class="px-5 py-2.5 bg-primary text-white rounded-lg font-bold text-sm flex items-center gap-2 shadow-lg shadow-primary/10 hover:shadow-primary/20 transition-all active:scale-95">
<span class="material-symbols-outlined text-sm">print</span>
                    Générer Factures Mensuelles
                </button>
</div>
</div>
<!-- KPI Bento Grid -->
<div class="grid grid-cols-12 gap-6 mb-10">
<div class="col-span-12 lg:col-span-4 bg-primary p-6 rounded-xl flex flex-col justify-between text-white relative overflow-hidden">
<div class="relative z-10">
<span class="text-[10px] uppercase tracking-widest text-primary-container font-bold bg-white/10 px-2 py-1 rounded">Solde Global</span>
<div class="mt-4">
<span class="text-4xl font-black tracking-tighter">142 850,00 €</span>
<div class="flex items-center gap-1 text-xs mt-2 text-white/70">
<span class="material-symbols-outlined text-sm text-green-400">trending_up</span>
<span>+4.2% par rapport au mois dernier</span>
</div>
</div>
</div>
<div class="absolute -right-4 -bottom-4 opacity-10">
<span class="material-symbols-outlined text-[120px]" style="font-variation-settings: 'wght' 200;">account_balance</span>
</div>
</div>
<div class="col-span-12 md:col-span-6 lg:col-span-4 bg-white p-6 rounded-xl border border-slate-200/50 shadow-sm flex flex-col justify-between">
<div>
<span class="text-[10px] uppercase tracking-widest text-slate-400 font-bold">Paiements en attente</span>
<div class="mt-4 flex items-end justify-between">
<span class="text-3xl font-extrabold text-primary tracking-tight">12 430,00 €</span>
<span class="text-xs text-error font-bold mb-1">14 dossiers</span>
</div>
</div>
<div class="mt-6 h-1.5 w-full bg-surface-container rounded-full overflow-hidden">
<div class="h-full bg-error w-[15%] rounded-full"></div>
</div>
</div>
<div class="col-span-12 md:col-span-6 lg:col-span-4 bg-white p-6 rounded-xl border border-slate-200/50 shadow-sm flex flex-col justify-between">
<div>
<span class="text-[10px] uppercase tracking-widest text-slate-400 font-bold">Taux de recouvrement</span>
<div class="mt-4 flex items-end justify-between">
<span class="text-3xl font-extrabold text-primary tracking-tight">92,4 %</span>
<span class="text-xs text-tertiary-container font-bold mb-1">Moyenne annuelle</span>
</div>
</div>
<div class="mt-6 h-1.5 w-full bg-surface-container rounded-full overflow-hidden">
<div class="h-full bg-tertiary-container w-[92%] rounded-full"></div>
</div>
</div>
</div>
<!-- Filters & Table Section -->
<div class="bg-white rounded-xl shadow-sm border border-slate-200/50 overflow-hidden">
<!-- Table Controls -->
<div class="p-6 border-b border-slate-100 flex flex-wrap items-center justify-between gap-4">
<div class="flex items-center gap-4">
<div class="flex items-center gap-2 bg-surface-container-low p-1 rounded-lg">
<button class="px-4 py-1.5 bg-white text-primary text-xs font-bold rounded shadow-sm">Tout</button>
<button class="px-4 py-1.5 text-slate-500 text-xs font-bold hover:text-primary transition-colors">Payé</button>
<button class="px-4 py-1.5 text-slate-500 text-xs font-bold hover:text-primary transition-colors">En attente</button>
<button class="px-4 py-1.5 text-slate-500 text-xs font-bold hover:text-primary transition-colors">Retard</button>
</div>
<div class="h-6 w-px bg-slate-200"></div>
<select class="bg-transparent border-none text-xs font-bold text-slate-600 focus:ring-0 cursor-pointer">
<option>Octobre 2023</option>
<option>Septembre 2023</option>
<option>Août 2023</option>
</select>
</div>
<div class="flex items-center gap-2">
<span class="text-xs text-slate-400 mr-2">Afficher 15 par page</span>
<button class="p-2 text-slate-400 hover:text-primary transition-colors">
<span class="material-symbols-outlined text-lg">tune</span>
</button>
</div>
</div>
<!-- Data Table -->
<div class="overflow-x-auto">
<table class="w-full text-left border-collapse">
<thead>
<tr class="bg-surface-container-high">
<th class="px-6 py-4 text-[10px] uppercase tracking-widest font-bold text-on-surface-variant">Réf. Facture</th>
<th class="px-6 py-4 text-[10px] uppercase tracking-widest font-bold text-on-surface-variant">Copropriétaire / Lot</th>
<th class="px-6 py-4 text-[10px] uppercase tracking-widest font-bold text-on-surface-variant">Date Émission</th>
<th class="px-6 py-4 text-[10px] uppercase tracking-widest font-bold text-on-surface-variant">Montant HT</th>
<th class="px-6 py-4 text-[10px] uppercase tracking-widest font-bold text-on-surface-variant">Statut</th>
<th class="px-6 py-4 text-[10px] uppercase tracking-widest font-bold text-on-surface-variant text-right">Actions</th>
</tr>
</thead>
<tbody class="divide-y divide-slate-100">
<!-- Row 1 -->
<tr class="hover:bg-surface-container-low transition-colors group">
<td class="px-6 py-5">
<span class="text-xs font-mono font-bold text-primary">FAC-2023-10-001</span>
</td>
<td class="px-6 py-5">
<div class="flex flex-col">
<span class="text-sm font-bold text-primary">Marc Vasseur</span>
<span class="text-[11px] text-slate-400">Lot #102 - Bâtiment A</span>
</div>
</td>
<td class="px-6 py-5 text-sm text-slate-600">01 Oct 2023</td>
<td class="px-6 py-5 text-sm font-bold text-primary">845,00 €</td>
<td class="px-6 py-5">
<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-tertiary-container text-on-tertiary-container">Payé</span>
</td>
<td class="px-6 py-5 text-right">
<div class="flex items-center justify-end gap-1 opacity-0 group-hover:opacity-100 transition-opacity">
<button class="p-2 hover:bg-white rounded-lg text-slate-400 hover:text-primary transition-all" title="Éditer">
<span class="material-symbols-outlined text-lg">edit</span>
</button>
<button class="p-2 hover:bg-white rounded-lg text-slate-400 hover:text-primary transition-all" title="Relancer">
<span class="material-symbols-outlined text-lg">mail</span>
</button>
<button class="p-2 hover:bg-white rounded-lg text-slate-400 hover:text-error transition-all" title="Supprimer">
<span class="material-symbols-outlined text-lg">delete</span>
</button>
</div>
</td>
</tr>
<!-- Row 2 -->
<tr class="hover:bg-surface-container-low transition-colors group">
<td class="px-6 py-5">
<span class="text-xs font-mono font-bold text-primary">FAC-2023-10-002</span>
</td>
<td class="px-6 py-5">
<div class="flex flex-col">
<span class="text-sm font-bold text-primary">Sophie Lefebvre</span>
<span class="text-[11px] text-slate-400">Lot #205 - Bâtiment B</span>
</div>
</td>
<td class="px-6 py-5 text-sm text-slate-600">02 Oct 2023</td>
<td class="px-6 py-5 text-sm font-bold text-primary">1 120,50 €</td>
<td class="px-6 py-5">
<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-secondary-container text-on-secondary-container">En attente</span>
</td>
<td class="px-6 py-5 text-right">
<div class="flex items-center justify-end gap-1 opacity-0 group-hover:opacity-100 transition-opacity">
<button class="p-2 hover:bg-white rounded-lg text-slate-400 hover:text-primary transition-all" title="Éditer">
<span class="material-symbols-outlined text-lg">edit</span>
</button>
<button class="p-2 hover:bg-white rounded-lg text-slate-400 hover:text-primary transition-all" title="Relancer">
<span class="material-symbols-outlined text-lg">mail</span>
</button>
<button class="p-2 hover:bg-white rounded-lg text-slate-400 hover:text-error transition-all" title="Supprimer">
<span class="material-symbols-outlined text-lg">delete</span>
</button>
</div>
</td>
</tr>
<!-- Row 3 -->
<tr class="hover:bg-surface-container-low transition-colors group">
<td class="px-6 py-5">
<span class="text-xs font-mono font-bold text-primary">FAC-2023-10-003</span>
</td>
<td class="px-6 py-5">
<div class="flex flex-col">
<span class="text-sm font-bold text-primary">Antoine Gauthier</span>
<span class="text-[11px] text-slate-400">Lot #003 - Rez-de-chaussée</span>
</div>
</td>
<td class="px-6 py-5 text-sm text-slate-600">03 Oct 2023</td>
<td class="px-6 py-5 text-sm font-bold text-primary">450,00 €</td>
<td class="px-6 py-5">
<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-error-container text-on-error-container">Retard (J+15)</span>
</td>
<td class="px-6 py-5 text-right">
<div class="flex items-center justify-end gap-1 opacity-0 group-hover:opacity-100 transition-opacity">
<button class="p-2 hover:bg-white rounded-lg text-slate-400 hover:text-primary transition-all" title="Éditer">
<span class="material-symbols-outlined text-lg">edit</span>
</button>
<button class="p-2 hover:bg-white rounded-lg text-slate-400 hover:text-primary transition-all" title="Relancer">
<span class="material-symbols-outlined text-lg">notifications_active</span>
</button>
<button class="p-2 hover:bg-white rounded-lg text-slate-400 hover:text-error transition-all" title="Supprimer">
<span class="material-symbols-outlined text-lg">delete</span>
</button>
</div>
</td>
</tr>
<!-- Row 4 -->
<tr class="hover:bg-surface-container-low transition-colors group">
<td class="px-6 py-5">
<span class="text-xs font-mono font-bold text-primary">FAC-2023-10-004</span>
</td>
<td class="px-6 py-5">
<div class="flex flex-col">
<span class="text-sm font-bold text-primary">Lucie Martin</span>
<span class="text-[11px] text-slate-400">Lot #302 - Bâtiment C</span>
</div>
</td>
<td class="px-6 py-5 text-sm text-slate-600">05 Oct 2023</td>
<td class="px-6 py-5 text-sm font-bold text-primary">980,75 €</td>
<td class="px-6 py-5">
<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-tertiary-container text-on-tertiary-container">Payé</span>
</td>
<td class="px-6 py-5 text-right">
<div class="flex items-center justify-end gap-1 opacity-0 group-hover:opacity-100 transition-opacity">
<button class="p-2 hover:bg-white rounded-lg text-slate-400 hover:text-primary transition-all" title="Éditer">
<span class="material-symbols-outlined text-lg">edit</span>
</button>
<button class="p-2 hover:bg-white rounded-lg text-slate-400 hover:text-primary transition-all" title="Relancer">
<span class="material-symbols-outlined text-lg">mail</span>
</button>
<button class="p-2 hover:bg-white rounded-lg text-slate-400 hover:text-error transition-all" title="Supprimer">
<span class="material-symbols-outlined text-lg">delete</span>
</button>
</div>
</td>
</tr>
</tbody>
</table>
</div>
<!-- Pagination -->
<div class="p-6 border-t border-slate-100 flex items-center justify-between">
<p class="text-[11px] text-slate-500 font-medium">Affichage de 1 à 4 sur 142 factures</p>
<div class="flex gap-2">
<button class="p-2 rounded-lg hover:bg-surface-container transition-colors disabled:opacity-30" disabled="">
<span class="material-symbols-outlined text-sm">chevron_left</span>
</button>
<button class="px-3 py-1 rounded-lg bg-primary text-white text-xs font-bold">1</button>
<button class="px-3 py-1 rounded-lg text-slate-600 hover:bg-surface-container text-xs font-bold">2</button>
<button class="px-3 py-1 rounded-lg text-slate-600 hover:bg-surface-container text-xs font-bold">3</button>
<button class="p-2 rounded-lg hover:bg-surface-container transition-colors">
<span class="material-symbols-outlined text-sm">chevron_right</span>
</button>
</div>
</div>
</div>
<!-- Sidebar / Details Preview Bento (Secondary Info) -->
<div class="mt-10 grid grid-cols-1 md:grid-cols-2 gap-6">
<div class="bg-white p-6 rounded-xl border border-slate-200/50 shadow-sm">
<h3 class="text-sm font-bold text-primary mb-4 flex items-center gap-2">
<span class="material-symbols-outlined text-lg text-secondary">trending_up</span>
                    Analyse des Flux
                </h3>
<div class="space-y-4">
<div class="flex justify-between items-center">
<span class="text-xs text-slate-500">Appels de fonds</span>
<span class="text-xs font-bold text-primary">85 200 €</span>
</div>
<div class="w-full bg-surface-container h-1 rounded-full">
<div class="bg-primary h-full w-[80%] rounded-full"></div>
</div>
<div class="flex justify-between items-center">
<span class="text-xs text-slate-500">Charges travaux</span>
<span class="text-xs font-bold text-primary">57 650 €</span>
</div>
<div class="w-full bg-surface-container h-1 rounded-full">
<div class="bg-secondary h-full w-[45%] rounded-full"></div>
</div>
</div>
</div>
<div class="bg-white p-6 rounded-xl border border-slate-200/50 shadow-sm flex items-center gap-6">
<div class="h-20 w-20 rounded-full border-4 border-primary/10 flex items-center justify-center">
<span class="text-sm font-black text-primary">68%</span>
</div>
<div>
<h3 class="text-sm font-bold text-primary mb-1">Prélèvements Automatiques</h3>
<p class="text-[11px] text-slate-500 mb-3">68% des copropriétaires utilisent le prélèvement SEPA.</p>
<button class="text-[10px] font-bold text-primary underline underline-offset-4 uppercase tracking-tighter">Voir la configuration</button>
</div>
</div>
</div>
</main>
<!-- Floating Action Background Pattern -->
<div class="fixed bottom-0 right-0 p-12 -z-10 pointer-events-none opacity-[0.03]">
<span class="material-symbols-outlined text-[300px]" style="font-variation-settings: 'wght' 100;">receipt_long</span>
</div>
<?php include __DIR__ . '/../include/footer.php'; ?>


