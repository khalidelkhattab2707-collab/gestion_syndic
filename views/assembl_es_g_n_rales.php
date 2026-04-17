<?php $title = 'assembl_es_g_n_rales'; include __DIR__ . '/../include/header.php'; ?>
<!-- TopNavBar -->
<nav class="fixed top-0 w-full z-50 bg-white/80 dark:bg-slate-950/80 backdrop-blur-md border-b border-[#c4c6d0]/15 shadow-[0_8px_24px_rgba(0,29,71,0.06)] flex items-center justify-between px-8 h-16 w-full font-['Inter'] antialiased text-sm">
<div class="flex items-center gap-8">
<span class="text-xl font-bold tracking-tighter text-[#001d47] dark:text-white uppercase">Nexus Patrimoine</span>
<div class="hidden md:flex items-center gap-6">
<a class="text-slate-500 hover:text-[#001d47] transition-colors" href="#">Tableau de bord</a>
<a class="text-slate-500 hover:text-[#001d47] transition-colors" href="#">Copropriétés</a>
<a class="text-slate-500 hover:text-[#001d47] transition-colors" href="#">Finances</a>
<a class="text-slate-500 hover:text-[#001d47] transition-colors" href="#">Incidents</a>
</div>
</div>
<div class="flex items-center gap-4">
<button class="material-symbols-outlined p-2 text-slate-500 hover:bg-slate-50 rounded-full transition-all">search</button>
<button class="material-symbols-outlined p-2 text-slate-500 hover:bg-slate-50 rounded-full transition-all">notifications</button>
<div class="h-8 w-px bg-outline-variant/20 mx-2"></div>
<button class="bg-primary text-white px-4 py-2 rounded-lg font-medium flex items-center gap-2 active:scale-[0.98] transition-transform">
<span class="material-symbols-outlined text-sm">add</span>
                Nouveau Dossier
            </button>
<img alt="Profil Administrateur" class="w-8 h-8 rounded-full border border-outline-variant/30" src="https://lh3.googleusercontent.com/aida-public/AB6AXuCF0RrDI72NbjujiTufkaHkv6QabsSziOOfrZJDepW3RDdWRRHgCrs68wnPLHHWl7P_s7CpcLG6nG9zXiq4C2HLhr4UH22UpDyLtF_WTFJ4Thb32tIkWPOw1G-pjHidc86awNCJMgfRqzos1aBS8437GJENhRtVtlL8sI5KDTiqhY1usmnbB2lv5Dm21GbVneUAkq1vOh8rSnbcAd06Z-Atoh3VOSn3GE_YSDP7dMnY9xgjN_-RFlQ3Cz3-CHvVk1zy8phues-vo9oO"/>
</div>
</nav>
<!-- SideNavBar -->
<aside class="h-screen w-64 fixed left-0 top-0 border-r border-[#c4c6d0]/15 bg-[#e9eef9] dark:bg-slate-900 flex flex-col h-full py-6 z-40 mt-16">
<div class="px-6 mb-8">
<span class="font-black text-[#001d47] uppercase tracking-widest text-xs">Gestion Syndic</span>
<p class="text-[10px] text-slate-500 font-medium">Administration Centrale</p>
</div>
<div class="flex-1 space-y-1 px-4">
<div class="cursor-pointer flex items-center gap-3 px-4 py-3 text-slate-600 dark:text-slate-400 hover:bg-white/50 hover:translate-x-1 transition-transform duration-200">
<span class="material-symbols-outlined" data-icon="dashboard">dashboard</span>
<span class="font-['Inter'] text-sm tracking-wide">Vue d'ensemble</span>
</div>
<div class="cursor-pointer flex items-center gap-3 px-4 py-3 text-slate-600 dark:text-slate-400 hover:bg-white/50 hover:translate-x-1 transition-transform duration-200">
<span class="material-symbols-outlined" data-icon="account_balance_wallet">account_balance_wallet</span>
<span class="font-['Inter'] text-sm tracking-wide">Comptabilité</span>
</div>
<div class="cursor-pointer flex items-center gap-3 px-4 py-3 bg-white dark:bg-slate-800 text-[#001d47] font-bold rounded-md shadow-sm">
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
</div>
<div class="px-4 mt-auto">
<button class="w-full bg-[#001d47] text-white py-3 rounded-xl font-semibold text-xs tracking-wider uppercase flex items-center justify-center gap-2 shadow-lg shadow-blue-900/10 active:scale-[0.98] transition-transform">
<span class="material-symbols-outlined text-sm">analytics</span>
                Générer Rapport
            </button>
<div class="mt-6 border-t border-outline-variant/10 pt-4">
<div class="cursor-pointer flex items-center gap-3 px-4 py-3 text-error hover:bg-error/5 transition-colors">
<span class="material-symbols-outlined" data-icon="logout">logout</span>
<span class="font-['Inter'] text-sm tracking-wide">Déconnexion</span>
</div>
</div>
</div>
</aside>
<!-- Main Content Canvas -->
<main class="ml-64 mt-16 p-8 min-h-screen bg-background">
<!-- Header Section -->
<header class="flex justify-between items-end mb-10">
<div>
<nav class="flex items-center gap-2 text-[10px] uppercase tracking-widest text-on-surface-variant font-bold mb-2">
<span>Gestion Immobilière</span>
<span class="material-symbols-outlined text-[12px]">chevron_right</span>
<span class="text-primary">Assemblées Générales</span>
</nav>
<h1 class="text-4xl font-black text-primary tracking-tighter">Assemblées Générales</h1>
<p class="text-on-surface-variant mt-1 font-medium">Pilotage institutionnel des processus de décision et de vote.</p>
</div>
<div class="flex gap-3">
<div class="bg-surface-container flex p-1 rounded-lg">
<button class="px-4 py-2 bg-white text-primary font-bold rounded-md shadow-sm text-sm">Vue Active</button>
<button class="px-4 py-2 text-on-surface-variant font-semibold text-sm">Archives</button>
</div>
<button class="bg-primary text-white px-6 py-2 rounded-lg font-bold flex items-center gap-2 shadow-xl shadow-primary/10 hover:bg-primary-container transition-all">
<span class="material-symbols-outlined">event_available</span>
                    Programmer une AG
                </button>
</div>
</header>
<!-- Bento Stats Grid -->
<div class="grid grid-cols-4 gap-6 mb-10">
<div class="col-span-1 bg-surface-container-lowest p-6 rounded-xl border border-outline-variant/10 shadow-sm relative overflow-hidden group">
<div class="relative z-10">
<span class="text-[10px] uppercase font-bold tracking-widest text-on-surface-variant mb-4 block">Prochaines AG</span>
<div class="flex items-baseline gap-2">
<span class="text-4xl font-black text-primary leading-none">08</span>
<span class="text-on-surface-variant font-bold text-sm uppercase">Convoquées</span>
</div>
</div>
<span class="material-symbols-outlined absolute -bottom-4 -right-4 text-9xl text-primary/5 group-hover:scale-110 transition-transform">calendar_month</span>
</div>
<div class="col-span-1 bg-surface-container-lowest p-6 rounded-xl border border-outline-variant/10 shadow-sm relative overflow-hidden group">
<div class="relative z-10">
<span class="text-[10px] uppercase font-bold tracking-widest text-on-surface-variant mb-4 block">Taux de Participation</span>
<div class="flex items-baseline gap-2">
<span class="text-4xl font-black text-primary leading-none">82%</span>
<span class="text-on-surface-variant font-bold text-sm uppercase">Moyenne</span>
</div>
</div>
<span class="material-symbols-outlined absolute -bottom-4 -right-4 text-9xl text-primary/5 group-hover:scale-110 transition-transform">query_stats</span>
</div>
<div class="col-span-2 bg-primary p-6 rounded-xl relative overflow-hidden">
<img class="absolute inset-0 w-full h-full object-cover opacity-20 grayscale" data-alt="Modern high-end board room with glass table and designer chairs under soft architectural lighting" src="https://lh3.googleusercontent.com/aida-public/AB6AXuBid5tcTFkQAXOXbOCoUwCwH5ECSEldDnzDm3PnSnf5EGvInU7xnxIUZrGY-Cyf7GHAVKLRKdL_sKwfSboG95HMkfPiJpx68HAIAfQu0yuV7Ikw1WxtIzfcogfiZ-jH_GlIB36n4adxgqFzH3Pbx0Rup9DoJVsGHyrTue8c_VqFIA8AP73D3Th6q808PCFpsLnTnMNuO3ZjLPMg0joO8iQ_SIn0W9qKGHFYWVLBgTqx_xt0fjFsBuvvr9UrykVLmD-jbSQ-LsfxwQ0Y"/>
<div class="relative z-10 flex h-full items-center justify-between">
<div>
<span class="bg-white/20 text-white text-[10px] px-2 py-1 rounded font-bold uppercase tracking-widest backdrop-blur-md">Focus Juridique</span>
<h3 class="text-white text-xl font-bold mt-4 max-w-xs">Optimisez vos procès-verbaux avec l'IA Nexus.</h3>
</div>
<button class="bg-white text-primary px-4 py-2 rounded font-bold text-sm hover:scale-105 transition-transform">Découvrir</button>
</div>
</div>
</div>
<!-- Main Content Area -->
<div class="grid grid-cols-3 gap-8">
<!-- Left: Table of Meetings -->
<div class="col-span-2 space-y-6">
<div class="bg-surface-container-lowest rounded-xl shadow-sm border border-outline-variant/5 overflow-hidden">
<div class="px-8 py-5 flex items-center justify-between bg-surface-container-high/30">
<h2 class="font-black text-primary text-lg tracking-tight">Registre des Réunions</h2>
<div class="flex gap-4">
<span class="material-symbols-outlined text-on-surface-variant cursor-pointer hover:text-primary transition-colors">filter_list</span>
<span class="material-symbols-outlined text-on-surface-variant cursor-pointer hover:text-primary transition-colors">search</span>
</div>
</div>
<div class="divide-y divide-outline-variant/10">
<!-- Meeting Item 1 -->
<div class="px-8 py-6 hover:bg-surface-container-low/50 transition-all group flex items-center justify-between">
<div class="flex items-center gap-6">
<div class="w-14 h-14 bg-surface-container rounded-lg flex flex-col items-center justify-center border border-outline-variant/10">
<span class="text-[10px] font-black text-on-surface-variant uppercase">OCT</span>
<span class="text-xl font-black text-primary leading-tight">24</span>
</div>
<div>
<h4 class="font-bold text-primary text-base">Résidence Les Terrasses d'Azur</h4>
<div class="flex items-center gap-4 mt-1">
<span class="flex items-center gap-1 text-xs font-semibold text-on-surface-variant">
<span class="material-symbols-outlined text-sm">schedule</span> 18:30
                                        </span>
<span class="flex items-center gap-1 text-xs font-semibold text-on-surface-variant">
<span class="material-symbols-outlined text-sm">location_on</span> Visioconférence
                                        </span>
</div>
</div>
</div>
<div class="flex items-center gap-8">
<div class="flex flex-col items-end">
<span class="bg-tertiary-container text-white px-3 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider">Convoquée</span>
<span class="text-[10px] text-on-surface-variant mt-1 font-medium">12 points à l'ordre du jour</span>
</div>
<div class="flex gap-2">
<button class="w-10 h-10 rounded-full flex items-center justify-center border border-outline-variant/20 text-primary hover:bg-primary hover:text-white transition-all">
<span class="material-symbols-outlined text-lg">edit_note</span>
</button>
<button class="w-10 h-10 rounded-full flex items-center justify-center border border-outline-variant/20 text-primary hover:bg-primary hover:text-white transition-all">
<span class="material-symbols-outlined text-lg">chevron_right</span>
</button>
</div>
</div>
</div>
<!-- Meeting Item 2 -->
<div class="px-8 py-6 hover:bg-surface-container-low/50 transition-all group flex items-center justify-between">
<div class="flex items-center gap-6 opacity-60">
<div class="w-14 h-14 bg-surface-container rounded-lg flex flex-col items-center justify-center border border-outline-variant/10">
<span class="text-[10px] font-black text-on-surface-variant uppercase">SEPT</span>
<span class="text-xl font-black text-primary leading-tight">12</span>
</div>
<div>
<h4 class="font-bold text-primary text-base">Le Grand Palais - AG Ordinaire</h4>
<div class="flex items-center gap-4 mt-1">
<span class="flex items-center gap-1 text-xs font-semibold text-on-surface-variant">
<span class="material-symbols-outlined text-sm">history</span> Terminée le 12/09/2023
                                        </span>
</div>
</div>
</div>
<div class="flex items-center gap-8">
<div class="flex flex-col items-end">
<span class="bg-surface-container-high text-on-surface-variant px-3 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider">PV Publié</span>
<span class="text-[10px] text-on-surface-variant mt-1 font-medium">Quorum atteint (94%)</span>
</div>
<div class="flex gap-2">
<button class="w-10 h-10 rounded-full flex items-center justify-center border border-outline-variant/20 text-primary hover:bg-primary hover:text-white transition-all">
<span class="material-symbols-outlined text-lg">visibility</span>
</button>
<button class="w-10 h-10 rounded-full flex items-center justify-center border border-outline-variant/20 text-primary hover:bg-primary hover:text-white transition-all">
<span class="material-symbols-outlined text-lg">download</span>
</button>
</div>
</div>
</div>
<!-- Meeting Item 3 -->
<div class="px-8 py-6 hover:bg-surface-container-low/50 transition-all group flex items-center justify-between">
<div class="flex items-center gap-6">
<div class="w-14 h-14 bg-surface-container rounded-lg flex flex-col items-center justify-center border border-outline-variant/10">
<span class="text-[10px] font-black text-on-surface-variant uppercase">NOV</span>
<span class="text-xl font-black text-primary leading-tight">05</span>
</div>
<div>
<h4 class="font-bold text-primary text-base">Domaine des Pins - AG Extraordinaire</h4>
<div class="flex items-center gap-4 mt-1">
<span class="flex items-center gap-1 text-xs font-semibold text-on-surface-variant">
<span class="material-symbols-outlined text-sm">schedule</span> 09:00
                                        </span>
<span class="flex items-center gap-1 text-xs font-semibold text-on-surface-variant text-error font-bold">
<span class="material-symbols-outlined text-sm">error_outline</span> Ordre du jour incomplet
                                        </span>
</div>
</div>
</div>
<div class="flex items-center gap-8">
<div class="flex flex-col items-end">
<span class="bg-primary/10 text-primary border border-primary/20 px-3 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider">En Préparation</span>
<span class="text-[10px] text-on-surface-variant mt-1 font-medium">Brouillon interne</span>
</div>
<div class="flex gap-2">
<button class="w-10 h-10 rounded-full flex items-center justify-center border border-outline-variant/20 text-primary hover:bg-primary hover:text-white transition-all">
<span class="material-symbols-outlined text-lg">edit_note</span>
</button>
<button class="w-10 h-10 rounded-full flex items-center justify-center border border-outline-variant/20 text-primary hover:bg-primary hover:text-white transition-all">
<span class="material-symbols-outlined text-lg">chevron_right</span>
</button>
</div>
</div>
</div>
</div>
</div>
</div>
<!-- Right Column: Details/Control Panel -->
<div class="col-span-1 space-y-6">
<!-- Focus Detail Card -->
<div class="bg-white rounded-xl shadow-lg shadow-blue-900/5 border border-outline-variant/10 overflow-hidden">
<div class="h-2 w-full bg-primary"></div>
<div class="p-6">
<div class="flex justify-between items-start mb-6">
<h3 class="text-xs font-black text-primary uppercase tracking-[0.2em]">Détails AG #AG-2401</h3>
<span class="material-symbols-outlined text-on-surface-variant cursor-pointer">open_in_new</span>
</div>
<div class="space-y-6">
<div class="flex items-start gap-3">
<div class="p-2 bg-surface-container rounded-lg">
<span class="material-symbols-outlined text-primary" data-icon="ballot">ballot</span>
</div>
<div>
<p class="text-[10px] text-on-surface-variant uppercase font-bold tracking-widest">Ordre du jour</p>
<p class="text-sm font-bold text-primary mt-1">14 résolutions soumises au vote</p>
<div class="mt-2 space-y-1">
<div class="flex items-center gap-2">
<div class="h-1 flex-1 bg-surface-container rounded-full overflow-hidden">
<div class="h-full bg-primary w-[75%]"></div>
</div>
<span class="text-[10px] font-bold text-primary">75% validé</span>
</div>
</div>
</div>
</div>
<div class="flex items-start gap-3">
<div class="p-2 bg-surface-container rounded-lg">
<span class="material-symbols-outlined text-primary" data-icon="how_to_vote">how_to_vote</span>
</div>
<div>
<p class="text-[10px] text-on-surface-variant uppercase font-bold tracking-widest">Votes par Correspondance</p>
<p class="text-sm font-bold text-primary mt-1">42 reçus / 85 attendus</p>
<button class="mt-3 text-xs font-bold text-primary border-b border-primary/20 pb-0.5">Vérifier les émargements</button>
</div>
</div>
<div class="flex items-start gap-3">
<div class="p-2 bg-surface-container rounded-lg">
<span class="material-symbols-outlined text-primary" data-icon="policy">policy</span>
</div>
<div>
<p class="text-[10px] text-on-surface-variant uppercase font-bold tracking-widest">Vérification Juridique</p>
<p class="text-xs text-on-surface-variant mt-1 leading-relaxed">Conformité Loi ALUR validée par le service juridique le 05/10/2023.</p>
</div>
</div>
</div>
<div class="mt-8 pt-6 border-t border-outline-variant/10">
<button class="w-full bg-primary text-white py-3 rounded-lg font-bold text-sm shadow-md active:scale-[0.99] transition-transform">
                                Ouvrir le Terminal de Vote
                            </button>
</div>
</div>
</div>
<!-- Documentation Quick Access -->
<div class="bg-surface-container-low p-6 rounded-xl border border-outline-variant/10">
<h3 class="text-xs font-black text-primary uppercase tracking-[0.2em] mb-4">Modèles &amp; Ressources</h3>
<div class="space-y-2">
<a class="flex items-center justify-between p-3 bg-white rounded-lg group hover:translate-x-1 transition-transform border border-transparent hover:border-outline-variant/20" href="#">
<div class="flex items-center gap-3">
<span class="material-symbols-outlined text-primary text-lg">article</span>
<span class="text-xs font-bold text-on-surface-variant">Modèle Convocation 2024</span>
</div>
<span class="material-symbols-outlined text-sm opacity-0 group-hover:opacity-100 transition-opacity">download</span>
</a>
<a class="flex items-center justify-between p-3 bg-white rounded-lg group hover:translate-x-1 transition-transform border border-transparent hover:border-outline-variant/20" href="#">
<div class="flex items-center gap-3">
<span class="material-symbols-outlined text-primary text-lg">assignment_turned_in</span>
<span class="text-xs font-bold text-on-surface-variant">Feuille de présence type</span>
</div>
<span class="material-symbols-outlined text-sm opacity-0 group-hover:opacity-100 transition-opacity">download</span>
</a>
<a class="flex items-center justify-between p-3 bg-white rounded-lg group hover:translate-x-1 transition-transform border border-transparent hover:border-outline-variant/20" href="#">
<div class="flex items-center gap-3">
<span class="material-symbols-outlined text-primary text-lg">gavel</span>
<span class="text-xs font-bold text-on-surface-variant">Lexique du Vote Syndic</span>
</div>
<span class="material-symbols-outlined text-sm opacity-0 group-hover:opacity-100 transition-opacity">open_in_new</span>
</a>
</div>
</div>
</div>
</div>
</main>
<!-- Floating Action Button (FAB) -->
<button class="fixed bottom-8 right-8 w-14 h-14 bg-primary text-white rounded-full shadow-2xl flex items-center justify-center hover:scale-110 active:scale-95 transition-all group z-50">
<span class="material-symbols-outlined text-2xl">add</span>
<div class="absolute right-full mr-4 px-3 py-1 bg-primary text-white text-[10px] font-bold uppercase tracking-widest rounded whitespace-nowrap opacity-0 group-hover:opacity-100 pointer-events-none transition-opacity">
            Nouvelle AG
        </div>
</button>
<?php include __DIR__ . '/../include/footer.php'; ?>


