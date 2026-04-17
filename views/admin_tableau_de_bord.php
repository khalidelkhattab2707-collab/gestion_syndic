<?php $title = 'admin_tableau_de_bord'; include __DIR__ . '/../include/header.php'; ?>
<!-- SideNavBar Shell -->
<nav class="fixed left-0 top-0 h-full w-64 flex flex-col bg-slate-100 dark:bg-slate-900 border-r border-slate-200/50 dark:border-slate-800/50 z-50">
<div class="p-6">
<div class="flex items-center gap-3 mb-8">
<div class="w-10 h-10 bg-primary rounded-lg flex items-center justify-center">
<span class="material-symbols-outlined text-white" data-icon="domain">domain</span>
</div>
<div>
<h1 class="text-lg font-black text-[#001d47] dark:text-white tracking-tighter leading-none">Gestion Syndic</h1>
<p class="text-[10px] uppercase tracking-widest text-slate-500 font-bold mt-1">Administration</p>
</div>
</div>
<button class="w-full py-3 px-4 bg-primary text-white rounded-xl font-semibold text-sm flex items-center justify-center gap-2 shadow-lg shadow-primary/20 transition-transform active:scale-95 mb-8">
<span class="material-symbols-outlined text-sm" data-icon="add">add</span>
                Nouveau Dossier
            </button>
<div class="space-y-1">
<!-- Tableau de bord: Active -->
<a class="flex items-center gap-3 px-4 py-3 text-[#001d47] dark:text-white font-bold border-r-4 border-[#001d47] dark:border-blue-400 bg-white/50 dark:bg-slate-800/50 transition-colors duration-200" href="#">
<span class="material-symbols-outlined" data-icon="dashboard">dashboard</span>
<span class="text-sm font-['Inter'] font-medium tracking-wide">Tableau de bord</span>
</a>
<a class="flex items-center gap-3 px-4 py-3 text-slate-500 dark:text-slate-400 hover:text-[#001d47] dark:hover:text-white hover:bg-slate-200/50 dark:hover:bg-slate-800 transition-colors duration-200" href="#">
<span class="material-symbols-outlined" data-icon="domain">domain</span>
<span class="text-sm font-['Inter'] font-medium tracking-wide">Résidences</span>
</a>
<a class="flex items-center gap-3 px-4 py-3 text-slate-500 dark:text-slate-400 hover:text-[#001d47] dark:hover:text-white hover:bg-slate-200/50 dark:hover:bg-slate-800 transition-colors duration-200" href="#">
<span class="material-symbols-outlined" data-icon="group">group</span>
<span class="text-sm font-['Inter'] font-medium tracking-wide">Copropriétaires</span>
</a>
<a class="flex items-center gap-3 px-4 py-3 text-slate-500 dark:text-slate-400 hover:text-[#001d47] dark:hover:text-white hover:bg-slate-200/50 dark:hover:bg-slate-800 transition-colors duration-200" href="#">
<span class="material-symbols-outlined" data-icon="payments">payments</span>
<span class="text-sm font-['Inter'] font-medium tracking-wide">Finances</span>
</a>
<a class="flex items-center gap-3 px-4 py-3 text-slate-500 dark:text-slate-400 hover:text-[#001d47] dark:hover:text-white hover:bg-slate-200/50 dark:hover:bg-slate-800 transition-colors duration-200" href="#">
<span class="material-symbols-outlined" data-icon="build">build</span>
<span class="text-sm font-['Inter'] font-medium tracking-wide">Interventions</span>
</a>
<a class="flex items-center gap-3 px-4 py-3 text-slate-500 dark:text-slate-400 hover:text-[#001d47] dark:hover:text-white hover:bg-slate-200/50 dark:hover:bg-slate-800 transition-colors duration-200" href="#">
<span class="material-symbols-outlined" data-icon="settings">settings</span>
<span class="text-sm font-['Inter'] font-medium tracking-wide">Paramètres</span>
</a>
</div>
</div>
<div class="mt-auto p-6">
<div class="p-4 rounded-xl bg-surface-container-high/50 border border-outline-variant/10">
<p class="text-xs text-slate-500 mb-2">Support Prioritaire</p>
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-primary text-sm" data-icon="headset_mic">headset_mic</span>
<span class="text-xs font-bold text-primary">Contactez-nous</span>
</div>
</div>
</div>
</nav>
<!-- TopNavBar Shell -->
<header class="fixed top-0 right-0 left-64 h-16 z-40 bg-white/80 dark:bg-slate-950/80 backdrop-blur-md flex justify-between items-center px-8 border-b border-slate-200/20 dark:border-slate-800/20">
<div class="flex items-center gap-6 flex-1">
<div class="relative w-96">
<span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-lg" data-icon="search">search</span>
<input class="w-full bg-surface-container-lowest border border-outline-variant/20 rounded-lg pl-10 pr-4 py-2 text-sm focus:ring-0 focus:border-primary transition-all" placeholder="Rechercher une résidence, un copropriétaire..." type="text"/>
</div>
<nav class="hidden lg:flex items-center gap-6">
<a class="text-sm text-slate-600 dark:text-slate-400 hover:text-[#1a335e] font-medium transition-all" href="#">Documents</a>
<a class="text-sm text-slate-600 dark:text-slate-400 hover:text-[#1a335e] font-medium transition-all" href="#">Messagerie</a>
<a class="text-sm text-slate-600 dark:text-slate-400 hover:text-[#1a335e] font-medium transition-all" href="#">Support</a>
</nav>
</div>
<div class="flex items-center gap-4">
<button class="relative p-2 text-slate-600 hover:bg-slate-100 rounded-full transition-colors">
<span class="material-symbols-outlined" data-icon="notifications">notifications</span>
<span class="absolute top-2 right-2 w-2 h-2 bg-error rounded-full border-2 border-white"></span>
</button>
<button class="p-2 text-slate-600 hover:bg-slate-100 rounded-full transition-colors">
<span class="material-symbols-outlined" data-icon="help_outline">help_outline</span>
</button>
<div class="h-8 w-px bg-slate-200 mx-2"></div>
<div class="flex items-center gap-3 pl-2">
<div class="text-right">
<p class="text-sm font-bold text-on-surface leading-none">Jean-Marc Vallet</p>
<p class="text-[10px] text-slate-500 font-medium">Administrateur Senior</p>
</div>
<img class="w-10 h-10 rounded-full border-2 border-white shadow-sm object-cover" data-alt="Portrait photo of a professional man in a dark blue suit, looking confident with soft studio lighting and neutral background" src="https://lh3.googleusercontent.com/aida-public/AB6AXuDDZ6bC1L8aBpsJDpuS9JCTTGu3rKG78XykMU9ZKwttToqvgR091KsLKQ40hohi-0lsXunC8ivCxV5itJdEtRziGhRywlCVNVV-NsNEfQxWULS2VOJWf6R1hJBovraLkXvlj2qkb3nS69AglsZ_g3_4r_y8BspqdlrqEe3d0C9KpQwV7XVd4UoV9DEyexoE3Fu71GEDIOYb5AVhDkGuEGpCroO2gTOUqRgMaz5cLQosEGfe_8wDJNChStko5d8kUVMFNhSWHlu5DMcU"/>
</div>
</div>
</header>
<!-- Main Content Canvas -->
<main class="ml-64 pt-16 min-h-screen p-8 bg-surface">
<div class="max-w-7xl mx-auto space-y-8">
<!-- Page Header -->
<div class="flex justify-between items-end">
<div>
<h2 class="text-3xl font-bold tracking-tight text-primary">Tableau de Bord</h2>
<p class="text-on-surface-variant mt-1">Bienvenue, voici l'état actuel de votre portefeuille immobilier.</p>
</div>
<div class="flex gap-3">
<button class="px-4 py-2 bg-surface-container-high text-on-surface text-sm font-semibold rounded-lg flex items-center gap-2 hover:bg-slate-200 transition-colors">
<span class="material-symbols-outlined text-sm" data-icon="calendar_month">calendar_month</span>
                        Derniers 30 jours
                    </button>
<button class="px-4 py-2 bg-surface-container-high text-on-surface text-sm font-semibold rounded-lg flex items-center gap-2 hover:bg-slate-200 transition-colors">
<span class="material-symbols-outlined text-sm" data-icon="download">download</span>
                        Exporter
                    </button>
</div>
</div>
<!-- Stats Bento Grid -->
<div class="grid grid-cols-1 md:grid-cols-4 gap-6">
<!-- Stat Card: Total Encaissé -->
<div class="bg-surface-container-lowest p-6 rounded-xl ghost-border flex flex-col justify-between h-40">
<div class="flex justify-between items-start">
<span class="text-xs font-bold uppercase tracking-widest text-on-tertiary-container">Total Encaissé</span>
<div class="w-8 h-8 rounded-lg bg-tertiary-fixed flex items-center justify-center">
<span class="material-symbols-outlined text-primary text-lg" data-icon="account_balance_wallet">account_balance_wallet</span>
</div>
</div>
<div>
<div class="text-3xl font-black text-primary tracking-tighter">142.850 €</div>
<div class="text-xs font-semibold text-emerald-600 mt-1 flex items-center gap-1">
<span class="material-symbols-outlined text-xs" data-icon="trending_up">trending_up</span>
                            +12.5% vs mois dernier
                        </div>
</div>
</div>
<!-- Stat Card: Impayés -->
<div class="bg-surface-container-lowest p-6 rounded-xl ghost-border flex flex-col justify-between h-40">
<div class="flex justify-between items-start">
<span class="text-xs font-bold uppercase tracking-widest text-on-tertiary-container">Impayés</span>
<div class="w-8 h-8 rounded-lg bg-error-container/30 flex items-center justify-center">
<span class="material-symbols-outlined text-error text-lg" data-icon="warning">warning</span>
</div>
</div>
<div>
<div class="text-3xl font-black text-primary tracking-tighter">8.420 €</div>
<div class="text-xs font-semibold text-error mt-1 flex items-center gap-1">
<span class="material-symbols-outlined text-xs" data-icon="report">report</span>
                            4 dossiers critiques
                        </div>
</div>
</div>
<!-- Stat Card: Résidences -->
<div class="bg-surface-container-lowest p-6 rounded-xl ghost-border flex flex-col justify-between h-40">
<div class="flex justify-between items-start">
<span class="text-xs font-bold uppercase tracking-widest text-on-tertiary-container">Résidences</span>
<div class="w-8 h-8 rounded-lg bg-secondary-fixed flex items-center justify-center">
<span class="material-symbols-outlined text-primary text-lg" data-icon="apartment">apartment</span>
</div>
</div>
<div>
<div class="text-3xl font-black text-primary tracking-tighter">12</div>
<div class="text-xs font-semibold text-on-surface-variant mt-1">Actuellement sous gestion</div>
</div>
</div>
<!-- Stat Card: Interventions -->
<div class="bg-surface-container-lowest p-6 rounded-xl ghost-border flex flex-col justify-between h-40">
<div class="flex justify-between items-start">
<span class="text-xs font-bold uppercase tracking-widest text-on-tertiary-container">Taux de Collecte</span>
<div class="w-8 h-8 rounded-lg bg-on-primary-fixed/10 flex items-center justify-center">
<span class="material-symbols-outlined text-primary text-lg" data-icon="pie_chart">pie_chart</span>
</div>
</div>
<div>
<div class="text-3xl font-black text-primary tracking-tighter">94.2%</div>
<div class="w-full bg-slate-100 h-1.5 rounded-full mt-2 overflow-hidden">
<div class="bg-primary h-full w-[94.2%]"></div>
</div>
</div>
</div>
</div>
<!-- Main Dashboard Layout: 2/3 and 1/3 Split -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-8 items-start">
<!-- Revenue Chart Section -->
<div class="lg:col-span-2 space-y-6">
<div class="bg-surface-container-lowest p-8 rounded-xl ghost-border">
<div class="flex justify-between items-center mb-8">
<h3 class="text-lg font-bold text-primary">Évolution des revenus mensuels</h3>
<div class="flex gap-2">
<span class="flex items-center gap-2 text-xs font-semibold text-slate-500">
<span class="w-3 h-3 bg-primary rounded-full"></span>
                                    Réalisé
                                </span>
<span class="flex items-center gap-2 text-xs font-semibold text-slate-500 ml-4">
<span class="w-3 h-3 bg-slate-200 rounded-full"></span>
                                    Prévu
                                </span>
</div>
</div>
<!-- Visual representation of a chart using divs -->
<div class="h-64 flex items-end justify-between gap-4 px-2">
<div class="flex-1 flex flex-col items-center gap-2 group">
<div class="w-full bg-slate-200 rounded-t-lg h-[40%] transition-all group-hover:bg-slate-300"></div>
<div class="w-full bg-primary rounded-t-lg h-[35%] transition-all"></div>
<span class="text-[10px] font-bold text-slate-400 mt-2">JAN</span>
</div>
<div class="flex-1 flex flex-col items-center gap-2 group">
<div class="w-full bg-slate-200 rounded-t-lg h-[50%] transition-all group-hover:bg-slate-300"></div>
<div class="w-full bg-primary rounded-t-lg h-[45%] transition-all"></div>
<span class="text-[10px] font-bold text-slate-400 mt-2">FEV</span>
</div>
<div class="flex-1 flex flex-col items-center gap-2 group">
<div class="w-full bg-slate-200 rounded-t-lg h-[45%] transition-all group-hover:bg-slate-300"></div>
<div class="w-full bg-primary rounded-t-lg h-[42%] transition-all"></div>
<span class="text-[10px] font-bold text-slate-400 mt-2">MAR</span>
</div>
<div class="flex-1 flex flex-col items-center gap-2 group">
<div class="w-full bg-slate-200 rounded-t-lg h-[60%] transition-all group-hover:bg-slate-300"></div>
<div class="w-full bg-primary rounded-t-lg h-[58%] transition-all"></div>
<span class="text-[10px] font-bold text-slate-400 mt-2">AVR</span>
</div>
<div class="flex-1 flex flex-col items-center gap-2 group">
<div class="w-full bg-slate-200 rounded-t-lg h-[75%] transition-all group-hover:bg-slate-300"></div>
<div class="w-full bg-primary rounded-t-lg h-[72%] transition-all"></div>
<span class="text-[10px] font-bold text-slate-400 mt-2">MAI</span>
</div>
<div class="flex-1 flex flex-col items-center gap-2 group">
<div class="w-full bg-slate-200 rounded-t-lg h-[85%] transition-all group-hover:bg-slate-300"></div>
<div class="w-full bg-primary rounded-t-lg h-[82%] transition-all"></div>
<span class="text-[10px] font-bold text-slate-400 mt-2">JUIN</span>
</div>
<div class="flex-1 flex flex-col items-center gap-2 group">
<div class="w-full bg-slate-200 rounded-t-lg h-[65%] transition-all group-hover:bg-slate-300"></div>
<div class="w-full bg-primary rounded-t-lg h-[30%] transition-all"></div>
<span class="text-[10px] font-bold text-primary mt-2">JUIL</span>
</div>
</div>
</div>
<!-- Recent Alerts / Table Section -->
<div class="bg-surface-container-lowest rounded-xl ghost-border overflow-hidden">
<div class="p-6 border-b border-outline-variant/10 flex justify-between items-center">
<h3 class="text-lg font-bold text-primary">Alertes de paiement récents</h3>
<button class="text-sm font-bold text-primary hover:underline">Voir tout</button>
</div>
<div class="overflow-x-auto">
<table class="w-full text-left">
<thead class="bg-surface-container-high/50">
<tr>
<th class="px-6 py-4 text-[10px] font-bold uppercase tracking-wider text-on-surface-variant">Copropriétaire</th>
<th class="px-6 py-4 text-[10px] font-bold uppercase tracking-wider text-on-surface-variant">Résidence</th>
<th class="px-6 py-4 text-[10px] font-bold uppercase tracking-wider text-on-surface-variant">Montant</th>
<th class="px-6 py-4 text-[10px] font-bold uppercase tracking-wider text-on-surface-variant">Retard</th>
<th class="px-6 py-4 text-[10px] font-bold uppercase tracking-wider text-on-surface-variant">Statut</th>
</tr>
</thead>
<tbody class="divide-y divide-outline-variant/10">
<tr class="hover:bg-surface-container-low transition-colors group">
<td class="px-6 py-4 flex items-center gap-3">
<div class="w-8 h-8 rounded-full bg-slate-200 flex items-center justify-center text-xs font-bold text-primary">RD</div>
<span class="text-sm font-semibold text-on-surface">Robert Durand</span>
</td>
<td class="px-6 py-4 text-sm text-on-surface-variant">Le Belvédère A</td>
<td class="px-6 py-4 text-sm font-bold text-primary">1.250 €</td>
<td class="px-6 py-4 text-sm text-error font-medium">15 jours</td>
<td class="px-6 py-4">
<span class="px-2 py-1 bg-error-container text-on-error-container text-[10px] font-bold rounded-md">CRITIQUE</span>
</td>
</tr>
<tr class="hover:bg-surface-container-low transition-colors group">
<td class="px-6 py-4 flex items-center gap-3">
<div class="w-8 h-8 rounded-full bg-slate-200 flex items-center justify-center text-xs font-bold text-primary">ML</div>
<span class="text-sm font-semibold text-on-surface">Marie Lefebvre</span>
</td>
<td class="px-6 py-4 text-sm text-on-surface-variant">Les Glycines</td>
<td class="px-6 py-4 text-sm font-bold text-primary">450 €</td>
<td class="px-6 py-4 text-sm text-error font-medium">8 jours</td>
<td class="px-6 py-4">
<span class="px-2 py-1 bg-tertiary-container text-on-tertiary-container text-[10px] font-bold rounded-md">RELANCE</span>
</td>
</tr>
<tr class="hover:bg-surface-container-low transition-colors group">
<td class="px-6 py-4 flex items-center gap-3">
<div class="w-8 h-8 rounded-full bg-slate-200 flex items-center justify-center text-xs font-bold text-primary">PB</div>
<span class="text-sm font-semibold text-on-surface">Pierre Bertrand</span>
</td>
<td class="px-6 py-4 text-sm text-on-surface-variant">Le Belvédère B</td>
<td class="px-6 py-4 text-sm font-bold text-primary">890 €</td>
<td class="px-6 py-4 text-sm text-error font-medium">5 jours</td>
<td class="px-6 py-4">
<span class="px-2 py-1 bg-tertiary-container text-on-tertiary-container text-[10px] font-bold rounded-md">RELANCE</span>
</td>
</tr>
</tbody>
</table>
</div>
</div>
</div>
<!-- Right Column: Residence Overview & Quick Actions -->
<div class="space-y-8">
<!-- Residence Distribution -->
<div class="bg-surface-container-lowest p-6 rounded-xl ghost-border">
<h3 class="text-lg font-bold text-primary mb-6">Répartition par Résidence</h3>
<div class="space-y-6">
<div>
<div class="flex justify-between text-xs font-bold mb-2">
<span class="text-on-surface">Le Belvédère (A+B)</span>
<span class="text-primary">42%</span>
</div>
<div class="h-2 bg-slate-100 rounded-full overflow-hidden">
<div class="bg-primary h-full w-[42%]"></div>
</div>
</div>
<div>
<div class="flex justify-between text-xs font-bold mb-2">
<span class="text-on-surface">Les Glycines</span>
<span class="text-primary">28%</span>
</div>
<div class="h-2 bg-slate-100 rounded-full overflow-hidden">
<div class="bg-primary-container h-full w-[28%]"></div>
</div>
</div>
<div>
<div class="flex justify-between text-xs font-bold mb-2">
<span class="text-on-surface">Résidence du Parc</span>
<span class="text-primary">15%</span>
</div>
<div class="h-2 bg-slate-100 rounded-full overflow-hidden">
<div class="bg-on-primary-container h-full w-[15%]"></div>
</div>
</div>
<div>
<div class="flex justify-between text-xs font-bold mb-2">
<span class="text-on-surface">Autres</span>
<span class="text-primary">15%</span>
</div>
<div class="h-2 bg-slate-100 rounded-full overflow-hidden">
<div class="bg-slate-300 h-full w-[15%]"></div>
</div>
</div>
</div>
</div>
<!-- Quick Actions Card -->
<div class="bg-primary text-white p-6 rounded-xl shadow-xl shadow-primary/20 relative overflow-hidden">
<div class="relative z-10">
<h3 class="text-lg font-bold mb-2">Action Rapide</h3>
<p class="text-xs text-on-primary-container mb-6">Générez les appels de fonds pour le prochain trimestre en un clic.</p>
<button class="w-full py-3 bg-white text-primary font-bold rounded-lg text-sm transition-transform active:scale-95">
                                Lancer les Appels de Fonds
                            </button>
</div>
<!-- Decorative element -->
<span class="material-symbols-outlined absolute -bottom-4 -right-4 text-9xl text-white/5 pointer-events-none" data-icon="receipt_long">receipt_long</span>
</div>
<!-- Messaging/Support Teaser -->
<div class="bg-surface-container-lowest p-6 rounded-xl ghost-border">
<div class="flex items-center gap-4 mb-4">
<div class="w-12 h-12 rounded-full overflow-hidden">
<img class="w-full h-full object-cover" data-alt="Portrait of a professional woman with a friendly smile, office setting, soft natural lighting" src="https://lh3.googleusercontent.com/aida-public/AB6AXuCn5DUIewTSJpqW0R2bc4njxZATWPlFW5RNW-Jsz203q0MHL2WuC4z-SIxDvVuKIT609_aUlHVhrxXtWDWGPSggHEWwOJNljayVzQXiR5ELjdq-QD9uBnq8kUvusbR5CBSzoUJZSYXSVW1cD3jm_SSR29XfJgntP9hmATgUUn3wKo2azWDEp2ZvnI-dsXvvc_bsRhQZYPyjXhICEwfA8Ts48fKOlqT2_ZmBR3bzED0aP9AJysotiqvBUk6_7pPcrx41h2Ws46_T8wt0"/>
</div>
<div>
<h4 class="text-sm font-bold text-on-surface">Sophie Martin</h4>
<p class="text-xs text-slate-500">Conseillère Juridique</p>
</div>
</div>
<div class="bg-surface p-3 rounded-lg text-xs text-on-surface-variant leading-relaxed mb-4">
                            "Bonjour Jean-Marc, j'ai révisé les contrats de maintenance pour 'Le Belvédère'. Tout est prêt pour signature."
                        </div>
<button class="w-full py-2 border border-primary text-primary font-bold rounded-lg text-xs hover:bg-primary hover:text-white transition-all">
                            Répondre au message
                        </button>
</div>
</div>
</div>
</div>
</main>
<!-- FAB for specific dashboard task -->
<button class="fixed bottom-8 right-8 w-14 h-14 bg-primary text-white rounded-full shadow-2xl flex items-center justify-center transition-transform hover:scale-110 active:scale-90 z-50">
<span class="material-symbols-outlined text-2xl" data-icon="edit_square" data-weight="fill" style="font-variation-settings: 'FILL' 1;">edit_square</span>
</button>
<?php include __DIR__ . '/../include/footer.php'; ?>


