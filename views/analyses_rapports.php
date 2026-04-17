<?php $title = 'analyses_rapports'; include __DIR__ . '/../include/header.php'; ?>
<!-- TopNavBar -->
<header class="fixed top-0 w-full z-50 bg-white/80 dark:bg-slate-950/80 backdrop-blur-md border-b border-[#c4c6d0]/15 shadow-[0_8px_24px_rgba(0,29,71,0.06)] flex items-center justify-between px-8 h-16 w-full">
<div class="flex items-center gap-8">
<span class="text-xl font-bold tracking-tighter text-[#001d47] dark:text-white">Nexus Patrimoine</span>
<nav class="hidden md:flex gap-6 items-center">
<a class="text-slate-500 hover:text-[#001d47] transition-colors text-sm font-['Inter']" href="#">Tableau de bord</a>
<a class="text-slate-500 hover:text-[#001d47] transition-colors text-sm font-['Inter']" href="#">Copropriétés</a>
<a class="text-[#001d47] font-semibold border-b-2 border-[#001d47] pb-1 text-sm font-['Inter']" href="#">Finances</a>
<a class="text-slate-500 hover:text-[#001d47] transition-colors text-sm font-['Inter']" href="#">Incidents</a>
</nav>
</div>
<div class="flex items-center gap-4">
<div class="flex items-center gap-2">
<button class="p-2 hover:bg-slate-50 rounded-md transition-all duration-200 active:scale-[0.98]">
<span class="material-symbols-outlined text-outline">settings</span>
</button>
<button class="p-2 hover:bg-slate-50 rounded-md transition-all duration-200 active:scale-[0.98]">
<span class="material-symbols-outlined text-outline">help_outline</span>
</button>
</div>
<div class="flex items-center gap-3 pl-4 border-l border-outline-variant/30">
<button class="bg-primary hover:bg-primary-container text-white px-4 py-2 rounded-md text-sm font-medium transition-all active:scale-[0.98]">
                    Nouveau Dossier
                </button>
<div class="w-8 h-8 rounded-full bg-surface-container overflow-hidden ring-2 ring-primary/10">
<img class="w-full h-full object-cover" data-alt="professional male executive in a navy suit with a clean office background, confident and trustworthy appearance" src="https://lh3.googleusercontent.com/aida-public/AB6AXuDK3POdwnc7QxD9VweV338gecxkLE3MMRfU4mLZwR_aLWXDCd717B9CzsEXeO4g91HLJv9lODCbqwfoasFex2H4bbrm7vY7bVwTAFPjB9uK9hUBoofTuT2672BDlXVW4aaVkehz5c-4sAmRhc1NRxUpkYS9pSaHh9SlmwyOXrjjOsvKN6C1czWcVWdjKX9Ush_rWQh_nRCKUJ7WJvTR5l1ZQzlNcTIsnF8N2v3hNJulgcGBknfpw6EouH6NSnZwYtootwd-ClMiuDV4"/>
</div>
</div>
</div>
</header>
<div class="flex pt-16">
<!-- SideNavBar -->
<aside class="h-screen w-64 fixed left-0 top-16 bg-[#e9eef9] dark:bg-slate-900 border-r border-[#c4c6d0]/15 flex flex-col py-6">
<div class="px-6 mb-8">
<span class="font-black text-[#001d47] uppercase tracking-widest text-xs block mb-1">Gestion Syndic</span>
<span class="text-[10px] text-slate-500 font-medium">Administration Centrale</span>
</div>
<nav class="flex-1 px-3 space-y-1">
<div class="cursor-pointer flex items-center gap-3 px-4 py-3 bg-white dark:bg-slate-800 text-[#001d47] font-bold rounded-md shadow-sm">
<span class="material-symbols-outlined" data-icon="dashboard">dashboard</span>
<span class="font-['Inter'] text-sm tracking-wide">Vue d'ensemble</span>
</div>
<div class="cursor-pointer flex items-center gap-3 px-4 py-3 text-slate-600 dark:text-slate-400 hover:bg-white/50 hover:translate-x-1 transition-transform duration-200">
<span class="material-symbols-outlined" data-icon="account_balance_wallet">account_balance_wallet</span>
<span class="font-['Inter'] text-sm tracking-wide">Comptabilité</span>
</div>
<div class="cursor-pointer flex items-center gap-3 px-4 py-3 text-slate-600 dark:text-slate-400 hover:bg-white/50 hover:translate-x-1 transition-transform duration-200">
<span class="material-symbols-outlined" data-icon="groups">groups</span>
<span class="font-['Inter'] text-sm tracking-wide">Assemblées</span>
</div>
<div class="cursor-pointer flex items-center gap-3 px-4 py-3 text-slate-600 dark:text-slate-400 hover:bg-white/50 hover:translate-x-1 transition-transform duration-200">
<span class="material-symbols-outlined" data-icon="description">description</span>
<span class="font-['Inter'] text-sm tracking-wide">Documents</span>
</div>
<div class="cursor-pointer flex items-center gap-3 px-4 py-3 text-slate-600 dark:text-slate-400 hover:bg-white/50 hover:translate-x-1 transition-transform duration-200">
<span class="material-symbols-outlined" data-icon="mail">mail</span>
<span class="font-['Inter'] text-sm tracking-wide">Messagerie</span>
</div>
<div class="cursor-pointer flex items-center gap-3 px-4 py-3 text-slate-600 dark:text-slate-400 hover:bg-white/50 hover:translate-x-1 transition-transform duration-200">
<span class="material-symbols-outlined" data-icon="settings_accessibility">settings_accessibility</span>
<span class="font-['Inter'] text-sm tracking-wide">Paramètres</span>
</div>
</nav>
<div class="px-6 mt-auto">
<button class="w-full bg-primary/5 hover:bg-primary/10 text-primary border border-primary/10 py-2.5 rounded-md text-sm font-semibold transition-all mb-4">
                    Générer Rapport
                </button>
<div class="cursor-pointer flex items-center gap-3 px-4 py-3 text-error hover:bg-error/5 rounded-md transition-colors">
<span class="material-symbols-outlined" data-icon="logout">logout</span>
<span class="font-['Inter'] text-sm tracking-wide">Déconnexion</span>
</div>
</div>
</aside>
<!-- Main Content Canvas -->
<main class="flex-1 ml-64 p-10 space-y-8 min-h-screen">
<!-- Header Section -->
<div class="flex justify-between items-end">
<div>
<h1 class="text-3xl font-extrabold tracking-tight text-primary mb-2">Analytique Financière</h1>
<p class="text-on-surface-variant max-w-2xl font-light">Performance globale du portefeuille et suivi des flux de trésorerie consolidés pour la période en cours.</p>
</div>
<div class="flex gap-3">
<div class="bg-surface-container-high px-4 py-2 rounded-md flex items-center gap-2">
<span class="material-symbols-outlined text-sm" data-icon="calendar_today">calendar_today</span>
<span class="text-sm font-medium">T1 2024</span>
</div>
<button class="bg-surface-container-lowest border border-outline-variant/20 px-4 py-2 rounded-md shadow-sm text-sm font-semibold flex items-center gap-2 hover:bg-white">
<span class="material-symbols-outlined text-sm" data-icon="download">download</span>
                        Exporter PDF
                    </button>
</div>
</div>
<!-- Global Recouvrement (KPIs Highlight) -->
<div class="grid grid-cols-1 md:grid-cols-4 gap-6">
<div class="bg-surface-container-lowest p-6 rounded-xl shadow-[0_8px_24px_rgba(0,29,71,0.04)] relative overflow-hidden">
<div class="absolute top-0 right-0 p-4 opacity-10">
<span class="material-symbols-outlined text-4xl" data-icon="payments">payments</span>
</div>
<p class="text-xs font-bold uppercase tracking-widest text-on-surface-variant mb-1">Encaissements Totaux</p>
<h3 class="text-2xl font-bold text-primary">1 245 850 €</h3>
<div class="mt-4 flex items-center gap-1.5">
<span class="material-symbols-outlined text-green-600 text-sm" data-icon="trending_up">trending_up</span>
<span class="text-xs font-semibold text-green-600">+12.4% vs T4 23</span>
</div>
</div>
<div class="bg-surface-container-lowest p-6 rounded-xl shadow-[0_8px_24px_rgba(0,29,71,0.04)] relative overflow-hidden">
<p class="text-xs font-bold uppercase tracking-widest text-on-surface-variant mb-1">Taux de Recouvrement</p>
<h3 class="text-2xl font-bold text-primary">94.2%</h3>
<div class="mt-4 w-full bg-surface-container-low h-1.5 rounded-full">
<div class="bg-primary h-full w-[94.2%] rounded-full"></div>
</div>
</div>
<div class="bg-surface-container-lowest p-6 rounded-xl shadow-[0_8px_24px_rgba(0,29,71,0.04)]">
<p class="text-xs font-bold uppercase tracking-widest text-on-surface-variant mb-1">Impayés Cumulés</p>
<h3 class="text-2xl font-bold text-error">78 420 €</h3>
<div class="mt-4 flex items-center gap-1.5">
<span class="material-symbols-outlined text-error text-sm" data-icon="warning">warning</span>
<span class="text-xs font-semibold text-error">32 dossiers en contentieux</span>
</div>
</div>
<div class="bg-tertiary-container p-6 rounded-xl shadow-[0_8px_24px_rgba(0,29,71,0.04)]">
<p class="text-xs font-bold uppercase tracking-widest text-on-tertiary-container mb-1">Disponibilités</p>
<h3 class="text-2xl font-bold text-white">412 900 €</h3>
<button class="mt-4 text-xs font-bold text-on-primary-container flex items-center gap-1 hover:underline">
                        Détails comptes bancaires
                        <span class="material-symbols-outlined text-xs" data-icon="chevron_right">chevron_right</span>
</button>
</div>
</div>
<!-- Main Analytics Grid -->
<div class="grid grid-cols-12 gap-6">
<!-- Evolution Graph (Encaissements vs Impayés) -->
<div class="col-span-12 lg:col-span-8 bg-surface-container-lowest p-8 rounded-xl shadow-[0_8px_24px_rgba(0,29,71,0.04)]">
<div class="flex justify-between items-center mb-8">
<div>
<h2 class="text-lg font-bold text-primary">Évolution des Flux</h2>
<p class="text-sm text-on-surface-variant">Comparaison mensuelle encaissements vs impayés</p>
</div>
<div class="flex gap-4 items-center text-xs font-medium">
<div class="flex items-center gap-2">
<div class="w-3 h-3 rounded-full bg-primary"></div>
<span>Encaissements</span>
</div>
<div class="flex items-center gap-2">
<div class="w-3 h-3 rounded-full bg-error-container"></div>
<span>Impayés</span>
</div>
</div>
</div>
<!-- Simplified Visual Graph Representation -->
<div class="h-64 flex items-end gap-4 px-2">
<!-- Jan -->
<div class="flex-1 flex flex-col items-center gap-1">
<div class="w-full bg-error-container rounded-t-sm h-12"></div>
<div class="w-full bg-primary rounded-t-sm h-32"></div>
<span class="text-[10px] mt-2 font-bold text-outline">JAN</span>
</div>
<!-- Feb -->
<div class="flex-1 flex flex-col items-center gap-1">
<div class="w-full bg-error-container rounded-t-sm h-16"></div>
<div class="w-full bg-primary rounded-t-sm h-40"></div>
<span class="text-[10px] mt-2 font-bold text-outline">FEV</span>
</div>
<!-- Mar -->
<div class="flex-1 flex flex-col items-center gap-1">
<div class="w-full bg-error-container rounded-t-sm h-10"></div>
<div class="w-full bg-primary rounded-t-sm h-48"></div>
<span class="text-[10px] mt-2 font-bold text-outline">MAR</span>
</div>
<!-- Apr -->
<div class="flex-1 flex flex-col items-center gap-1">
<div class="w-full bg-error-container rounded-t-sm h-8"></div>
<div class="w-full bg-primary rounded-t-sm h-52"></div>
<span class="text-[10px] mt-2 font-bold text-outline">AVR</span>
</div>
<!-- May -->
<div class="flex-1 flex flex-col items-center gap-1">
<div class="w-full bg-error-container rounded-t-sm h-20"></div>
<div class="w-full bg-primary rounded-t-sm h-36"></div>
<span class="text-[10px] mt-2 font-bold text-outline">MAI</span>
</div>
<!-- Jun -->
<div class="flex-1 flex flex-col items-center gap-1">
<div class="w-full bg-error-container rounded-t-sm h-14"></div>
<div class="w-full bg-primary rounded-t-sm h-44"></div>
<span class="text-[10px] mt-2 font-bold text-outline">JUI</span>
</div>
</div>
</div>
<!-- Répartition par Résidence -->
<div class="col-span-12 lg:col-span-4 bg-surface-container-lowest p-8 rounded-xl shadow-[0_8px_24px_rgba(0,29,71,0.04)]">
<h2 class="text-lg font-bold text-primary mb-1">Répartition des Charges</h2>
<p class="text-sm text-on-surface-variant mb-8">Poids financier par résidence</p>
<div class="space-y-6">
<div class="space-y-2">
<div class="flex justify-between items-end">
<span class="text-sm font-semibold text-primary">Les Jardins de l'Elysée</span>
<span class="text-xs font-bold">342 000 € (28%)</span>
</div>
<div class="w-full h-2 bg-surface-container-low rounded-full">
<div class="h-full bg-[#1a335e] w-[28%] rounded-full"></div>
</div>
</div>
<div class="space-y-2">
<div class="flex justify-between items-end">
<span class="text-sm font-semibold text-primary">Résidence Belle-Vue</span>
<span class="text-xs font-bold">285 400 € (22%)</span>
</div>
<div class="w-full h-2 bg-surface-container-low rounded-full">
<div class="h-full bg-primary w-[22%] rounded-full"></div>
</div>
</div>
<div class="space-y-2">
<div class="flex justify-between items-end">
<span class="text-sm font-semibold text-primary">Le Grand Horizon</span>
<span class="text-xs font-bold">198 250 € (16%)</span>
</div>
<div class="w-full h-2 bg-surface-container-low rounded-full">
<div class="h-full bg-on-primary-container w-[16%] rounded-full"></div>
</div>
</div>
<div class="space-y-2">
<div class="flex justify-between items-end">
<span class="text-sm font-semibold text-primary">Domaine des Pins</span>
<span class="text-xs font-bold">145 000 € (12%)</span>
</div>
<div class="w-full h-2 bg-surface-container-low rounded-full">
<div class="h-full bg-secondary w-[12%] rounded-full"></div>
</div>
</div>
<div class="pt-4 border-t border-outline-variant/15">
<button class="w-full py-2 text-sm font-bold text-primary hover:bg-surface-container-low rounded-md transition-colors">Voir l'ensemble du portefeuille</button>
</div>
</div>
</div>
</div>
<!-- Recent Transactions Table -->
<div class="bg-surface-container-lowest rounded-xl shadow-[0_8px_24px_rgba(0,29,71,0.04)] overflow-hidden">
<div class="p-8 flex justify-between items-center border-b border-outline-variant/15">
<div>
<h2 class="text-lg font-bold text-primary">Derniers Encaissements &amp; Contentieux</h2>
<p class="text-sm text-on-surface-variant">Suivi en temps réel des flux entrants et alertes</p>
</div>
<div class="flex gap-2">
<button class="px-4 py-2 text-xs font-bold bg-surface-container text-primary rounded-md">Tous</button>
<button class="px-4 py-2 text-xs font-bold text-slate-500 hover:bg-slate-50 rounded-md">Payés</button>
<button class="px-4 py-2 text-xs font-bold text-slate-500 hover:bg-slate-50 rounded-md">Retards</button>
</div>
</div>
<div class="overflow-x-auto">
<table class="w-full text-left">
<thead class="bg-surface-container-high">
<tr>
<th class="px-8 py-4 text-[10px] font-bold uppercase tracking-widest text-on-surface-variant">Copropriétaire</th>
<th class="px-8 py-4 text-[10px] font-bold uppercase tracking-widest text-on-surface-variant">Résidence</th>
<th class="px-8 py-4 text-[10px] font-bold uppercase tracking-widest text-on-surface-variant">Date</th>
<th class="px-8 py-4 text-[10px] font-bold uppercase tracking-widest text-on-surface-variant">Montant</th>
<th class="px-8 py-4 text-[10px] font-bold uppercase tracking-widest text-on-surface-variant">Statut</th>
<th class="px-8 py-4"></th>
</tr>
</thead>
<tbody class="divide-y divide-outline-variant/10">
<tr class="hover:bg-surface-container-low transition-colors group">
<td class="px-8 py-5">
<div class="flex items-center gap-3">
<div class="w-8 h-8 rounded bg-primary/5 flex items-center justify-center text-primary font-bold text-xs">JR</div>
<div>
<p class="text-sm font-semibold text-primary">Jean-Paul Rousseau</p>
<p class="text-[10px] text-slate-500">Lot A-42 - Charges T1</p>
</div>
</div>
</td>
<td class="px-8 py-5 text-sm font-medium text-on-surface-variant">Jardins de l'Elysée</td>
<td class="px-8 py-5 text-sm text-slate-500">12 Mai 2024</td>
<td class="px-8 py-5 text-sm font-bold text-primary">1 420.00 €</td>
<td class="px-8 py-5">
<span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-tertiary-container text-on-tertiary-container text-[10px] font-bold">
<span class="w-1.5 h-1.5 rounded-full bg-green-500"></span>
                                        PAYÉ
                                    </span>
</td>
<td class="px-8 py-5 text-right">
<button class="opacity-0 group-hover:opacity-100 material-symbols-outlined text-outline hover:text-primary transition-all">more_vert</button>
</td>
</tr>
<tr class="hover:bg-surface-container-low transition-colors group">
<td class="px-8 py-5">
<div class="flex items-center gap-3">
<div class="w-8 h-8 rounded bg-error/5 flex items-center justify-center text-error font-bold text-xs">ML</div>
<div>
<p class="text-sm font-semibold text-primary">Marie Laurent</p>
<p class="text-[10px] text-slate-500">Lot B-15 - Travaux Facade</p>
</div>
</div>
</td>
<td class="px-8 py-5 text-sm font-medium text-on-surface-variant">Domaine des Pins</td>
<td class="px-8 py-5 text-sm text-slate-500">08 Mai 2024</td>
<td class="px-8 py-5 text-sm font-bold text-primary">4 850.20 €</td>
<td class="px-8 py-5">
<span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-error-container text-on-error-container text-[10px] font-bold">
<span class="w-1.5 h-1.5 rounded-full bg-error"></span>
                                        IMPAYÉ
                                    </span>
</td>
<td class="px-8 py-5 text-right">
<button class="opacity-0 group-hover:opacity-100 material-symbols-outlined text-outline hover:text-primary transition-all">more_vert</button>
</td>
</tr>
<tr class="hover:bg-surface-container-low transition-colors group">
<td class="px-8 py-5">
<div class="flex items-center gap-3">
<div class="w-8 h-8 rounded bg-primary/5 flex items-center justify-center text-primary font-bold text-xs">CD</div>
<div>
<p class="text-sm font-semibold text-primary">Christian Durand</p>
<p class="text-[10px] text-slate-500">Lot C-03 - Provision Eau</p>
</div>
</div>
</td>
<td class="px-8 py-5 text-sm font-medium text-on-surface-variant">Résidence Belle-Vue</td>
<td class="px-8 py-5 text-sm text-slate-500">05 Mai 2024</td>
<td class="px-8 py-5 text-sm font-bold text-primary">280.15 €</td>
<td class="px-8 py-5">
<span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-tertiary-container text-on-tertiary-container text-[10px] font-bold">
<span class="w-1.5 h-1.5 rounded-full bg-green-500"></span>
                                        PAYÉ
                                    </span>
</td>
<td class="px-8 py-5 text-right">
<button class="opacity-0 group-hover:opacity-100 material-symbols-outlined text-outline hover:text-primary transition-all">more_vert</button>
</td>
</tr>
</tbody>
</table>
</div>
<div class="p-4 bg-surface-container-low text-center">
<button class="text-xs font-bold text-primary uppercase tracking-widest hover:underline">Voir l'historique complet</button>
</div>
</div>
</main>
</div>
<?php include __DIR__ . '/../include/footer.php'; ?>


