<?php $title = 'configuration_des_charges'; include __DIR__ . '/../include/header.php'; ?>
<!-- TopNavBar Implementation -->
<header class="fixed top-0 w-full z-50 bg-white/80 backdrop-blur-md border-b border-[#c4c6d0]/15 shadow-[0_8px_24px_rgba(0,29,71,0.06)] flex items-center justify-between px-8 h-16 w-full font-['Inter'] antialiased text-sm">
<div class="flex items-center gap-8">
<span class="text-xl font-bold tracking-tighter text-[#001d47]">Nexus Patrimoine</span>
<nav class="hidden md:flex items-center gap-6">
<a class="text-slate-500 hover:text-[#001d47] transition-colors" href="#">Tableau de bord</a>
<a class="text-slate-500 hover:text-[#001d47] transition-colors" href="#">Copropriétés</a>
<a class="text-slate-500 hover:text-[#001d47] transition-colors" href="#">Finances</a>
<a class="text-slate-500 hover:text-[#001d47] transition-colors" href="#">Incidents</a>
</nav>
</div>
<div class="flex items-center gap-4">
<button class="bg-primary text-white px-4 py-2 rounded-lg font-medium text-xs hover:bg-primary-container active:scale-[0.98] transition-all">
                Nouveau Dossier
            </button>
<div class="flex items-center gap-2 text-slate-500">
<span class="material-symbols-outlined p-2 hover:bg-slate-50 rounded-full cursor-pointer">settings</span>
<span class="material-symbols-outlined p-2 hover:bg-slate-50 rounded-full cursor-pointer">help_outline</span>
</div>
<div class="w-8 h-8 rounded-full overflow-hidden border border-outline-variant/30">
<img class="w-full h-full object-cover" data-alt="professional portrait of a senior property administrator in a corporate setting" src="https://lh3.googleusercontent.com/aida-public/AB6AXuD8lUB0BjkHXdip3_TU5pA-65P3lWx_P1J_fOLyeqBTNsjzjIECpoAqhCDMAfq9q7IhrCJb1nElCS55kVnHxmfwaqoYHqzcIn6FG0o0DpuNRd1WGd3Qyh6fv7OWm3ZrfbwWBKKCfTy5uf8ZPTPG5sN4JYHvVQbet-_2PuzPgDmufW587XjwkQW8sGhgZIc5jfnoZONP1UmPXoSID0ukbideX25Uwr5iCoXiKbt3qjJRO-bsTc4WoHtpH_MGE65rPA1po1fa8UD4GxZx"/>
</div>
</div>
</header>
<!-- SideNavBar Implementation -->
<aside class="h-screen w-64 fixed left-0 top-0 border-r border-[#c4c6d0]/15 bg-[#e9eef9] flex flex-col h-full py-6 font-['Inter'] text-sm tracking-wide z-40 mt-16">
<div class="px-6 mb-8">
<div class="font-black text-[#001d47] uppercase tracking-widest text-xs mb-1">Gestion Syndic</div>
<div class="text-slate-500 text-[10px] font-medium">Administration Centrale</div>
</div>
<nav class="flex-1 space-y-1">
<div class="cursor-pointer flex items-center gap-3 px-6 py-3 text-slate-600 hover:bg-white/50 hover:translate-x-1 transition-transform duration-200">
<span class="material-symbols-outlined">dashboard</span>
<span>Vue d'ensemble</span>
</div>
<div class="cursor-pointer flex items-center gap-3 px-6 py-3 text-slate-600 hover:bg-white/50 hover:translate-x-1 transition-transform duration-200">
<span class="material-symbols-outlined">account_balance_wallet</span>
<span>Comptabilité</span>
</div>
<div class="cursor-pointer flex items-center gap-3 px-6 py-3 text-slate-600 hover:bg-white/50 hover:translate-x-1 transition-transform duration-200">
<span class="material-symbols-outlined">groups</span>
<span>Assemblées</span>
</div>
<div class="cursor-pointer flex items-center gap-3 px-6 py-3 text-slate-600 hover:bg-white/50 hover:translate-x-1 transition-transform duration-200">
<span class="material-symbols-outlined">description</span>
<span>Documents</span>
</div>
<div class="cursor-pointer flex items-center gap-3 px-6 py-3 text-slate-600 hover:bg-white/50 hover:translate-x-1 transition-transform duration-200">
<span class="material-symbols-outlined">mail</span>
<span>Messagerie</span>
</div>
<div class="cursor-pointer flex items-center gap-3 px-6 py-3 bg-white text-[#001d47] font-bold shadow-sm">
<span class="material-symbols-outlined">settings_accessibility</span>
<span>Paramètres</span>
</div>
</nav>
<div class="px-6 pt-6 border-t border-[#c4c6d0]/15">
<button class="w-full py-2 px-4 bg-primary text-white rounded-md text-xs font-semibold shadow-md hover:bg-primary-container transition-all">
                Générer Rapport
            </button>
<div class="mt-4 flex items-center gap-3 px-4 py-3 text-slate-600 hover:bg-white/50 cursor-pointer">
<span class="material-symbols-outlined">logout</span>
<span>Déconnexion</span>
</div>
</div>
</aside>
<!-- Main Content Area -->
<main class="ml-64 mt-16 p-10 min-h-screen bg-background">
<div class="max-w-6xl mx-auto">
<!-- Page Header -->
<header class="mb-10 flex justify-between items-end">
<div>
<h1 class="text-3xl font-bold text-primary tracking-tight mb-2">Configuration des Charges</h1>
<p class="text-on-surface-variant text-sm">Gérez les catégories de dépenses pour la table <span class="font-mono bg-surface-container-high px-2 py-0.5 rounded text-xs">type_charge</span>.</p>
</div>
<button class="flex items-center gap-2 bg-primary text-white px-6 py-2.5 rounded-md text-sm font-semibold hover:bg-primary-container transition-all active:scale-95 shadow-sm">
<span class="material-symbols-outlined text-lg">add</span>
                    Ajouter un type de charge
                </button>
</header>
<!-- Bento Layout for Content -->
<div class="grid grid-cols-12 gap-6">
<!-- Quick Stats / Overview Section -->
<div class="col-span-12 lg:col-span-4 space-y-6">
<div class="bg-surface-container-lowest p-6 rounded-xl shadow-sm border border-outline-variant/10">
<div class="text-xs font-bold text-on-primary-container uppercase tracking-widest mb-4">Résumé des catégories</div>
<div class="space-y-4">
<div class="flex justify-between items-center">
<span class="text-sm text-on-surface-variant">Total catégories</span>
<span class="text-lg font-bold text-primary">12</span>
</div>
<div class="flex justify-between items-center">
<span class="text-sm text-on-surface-variant">Catégories actives</span>
<span class="text-lg font-bold text-tertiary">10</span>
</div>
<div class="w-full bg-surface-container-high h-1.5 rounded-full overflow-hidden mt-2">
<div class="bg-primary h-full w-[83%]"></div>
</div>
</div>
</div>
<div class="bg-primary text-white p-6 rounded-xl relative overflow-hidden group">
<div class="relative z-10">
<h3 class="text-lg font-bold mb-2">Guide de Saisie</h3>
<p class="text-sm text-on-primary-container leading-relaxed mb-4">Assurez-vous de classer chaque charge selon les normes comptables en vigueur pour faciliter la génération des rapports de fin d'année.</p>
<a class="text-xs font-bold uppercase tracking-widest border-b border-white/30 pb-1 hover:border-white transition-all" href="#">Consulter les normes</a>
</div>
<span class="material-symbols-outlined absolute -right-4 -bottom-4 text-white/5 text-9xl group-hover:scale-110 transition-transform">account_balance</span>
</div>
</div>
<!-- Main Data Grid Section -->
<div class="col-span-12 lg:col-span-8">
<div class="bg-surface-container-lowest rounded-xl shadow-[0_8px_24px_rgba(0,29,71,0.06)] overflow-hidden border border-outline-variant/10">
<div class="overflow-x-auto">
<table class="w-full text-left border-collapse">
<thead>
<tr class="bg-surface-container-high">
<th class="px-6 py-4 text-[10px] font-bold text-on-surface-variant uppercase tracking-widest">ID</th>
<th class="px-6 py-4 text-[10px] font-bold text-on-surface-variant uppercase tracking-widest">Type de charge</th>
<th class="px-6 py-4 text-[10px] font-bold text-on-surface-variant uppercase tracking-widest">Code Comptable</th>
<th class="px-6 py-4 text-[10px] font-bold text-on-surface-variant uppercase tracking-widest">Statut</th>
<th class="px-6 py-4 text-[10px] font-bold text-on-surface-variant uppercase tracking-widest text-right">Actions</th>
</tr>
</thead>
<tbody class="divide-y divide-outline-variant/10">
<tr class="hover:bg-surface-container-low transition-colors group">
<td class="px-6 py-5 text-sm font-mono text-outline">001</td>
<td class="px-6 py-5">
<div class="flex items-center gap-3">
<div class="w-8 h-8 bg-surface-container-highest rounded-md flex items-center justify-center text-primary">
<span class="material-symbols-outlined text-lg">water_drop</span>
</div>
<span class="font-medium text-primary">Eau froide</span>
</div>
</td>
<td class="px-6 py-5 text-sm text-on-surface-variant">601100</td>
<td class="px-6 py-5">
<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-tertiary-container text-on-tertiary-container">Actif</span>
</td>
<td class="px-6 py-5 text-right">
<div class="flex justify-end gap-2 opacity-0 group-hover:opacity-100 transition-opacity">
<button class="p-2 text-outline hover:text-primary hover:bg-white rounded transition-all">
<span class="material-symbols-outlined text-lg">edit</span>
</button>
<button class="p-2 text-outline hover:text-error hover:bg-error-container/20 rounded transition-all">
<span class="material-symbols-outlined text-lg">delete</span>
</button>
</div>
</td>
</tr>
<tr class="hover:bg-surface-container-low transition-colors group">
<td class="px-6 py-5 text-sm font-mono text-outline">002</td>
<td class="px-6 py-5">
<div class="flex items-center gap-3">
<div class="w-8 h-8 bg-surface-container-highest rounded-md flex items-center justify-center text-primary">
<span class="material-symbols-outlined text-lg">bolt</span>
</div>
<span class="font-medium text-primary">Électricité Communs</span>
</div>
</td>
<td class="px-6 py-5 text-sm text-on-surface-variant">606100</td>
<td class="px-6 py-5">
<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-tertiary-container text-on-tertiary-container">Actif</span>
</td>
<td class="px-6 py-5 text-right">
<div class="flex justify-end gap-2 opacity-0 group-hover:opacity-100 transition-opacity">
<button class="p-2 text-outline hover:text-primary hover:bg-white rounded transition-all">
<span class="material-symbols-outlined text-lg">edit</span>
</button>
<button class="p-2 text-outline hover:text-error hover:bg-error-container/20 rounded transition-all">
<span class="material-symbols-outlined text-lg">delete</span>
</button>
</div>
</td>
</tr>
<tr class="hover:bg-surface-container-low transition-colors group">
<td class="px-6 py-5 text-sm font-mono text-outline">003</td>
<td class="px-6 py-5">
<div class="flex items-center gap-3">
<div class="w-8 h-8 bg-surface-container-highest rounded-md flex items-center justify-center text-primary">
<span class="material-symbols-outlined text-lg">elevator</span>
</div>
<span class="font-medium text-primary">Ascenseur</span>
</div>
</td>
<td class="px-6 py-5 text-sm text-on-surface-variant">615200</td>
<td class="px-6 py-5">
<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-tertiary-container text-on-tertiary-container">Actif</span>
</td>
<td class="px-6 py-5 text-right">
<div class="flex justify-end gap-2 opacity-0 group-hover:opacity-100 transition-opacity">
<button class="p-2 text-outline hover:text-primary hover:bg-white rounded transition-all">
<span class="material-symbols-outlined text-lg">edit</span>
</button>
<button class="p-2 text-outline hover:text-error hover:bg-error-container/20 rounded transition-all">
<span class="material-symbols-outlined text-lg">delete</span>
</button>
</div>
</td>
</tr>
<tr class="hover:bg-surface-container-low transition-colors group">
<td class="px-6 py-5 text-sm font-mono text-outline">004</td>
<td class="px-6 py-5">
<div class="flex items-center gap-3">
<div class="w-8 h-8 bg-surface-container-highest rounded-md flex items-center justify-center text-primary">
<span class="material-symbols-outlined text-lg">cleaning_services</span>
</div>
<span class="font-medium text-primary">Entretien et Ménage</span>
</div>
</td>
<td class="px-6 py-5 text-sm text-on-surface-variant">622700</td>
<td class="px-6 py-5">
<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-tertiary-container text-on-tertiary-container">Actif</span>
</td>
<td class="px-6 py-5 text-right">
<div class="flex justify-end gap-2 opacity-0 group-hover:opacity-100 transition-opacity">
<button class="p-2 text-outline hover:text-primary hover:bg-white rounded transition-all">
<span class="material-symbols-outlined text-lg">edit</span>
</button>
<button class="p-2 text-outline hover:text-error hover:bg-error-container/20 rounded transition-all">
<span class="material-symbols-outlined text-lg">delete</span>
</button>
</div>
</td>
</tr>
<tr class="hover:bg-surface-container-low transition-colors group">
<td class="px-6 py-5 text-sm font-mono text-outline">005</td>
<td class="px-6 py-5">
<div class="flex items-center gap-3">
<div class="w-8 h-8 bg-surface-container-highest rounded-md flex items-center justify-center text-primary">
<span class="material-symbols-outlined text-lg">shield</span>
</div>
<span class="font-medium text-primary">Assurance Immeuble</span>
</div>
</td>
<td class="px-6 py-5 text-sm text-on-surface-variant">616100</td>
<td class="px-6 py-5">
<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-surface-variant text-on-surface-variant">Inactif</span>
</td>
<td class="px-6 py-5 text-right">
<div class="flex justify-end gap-2 opacity-0 group-hover:opacity-100 transition-opacity">
<button class="p-2 text-outline hover:text-primary hover:bg-white rounded transition-all">
<span class="material-symbols-outlined text-lg">edit</span>
</button>
<button class="p-2 text-outline hover:text-error hover:bg-error-container/20 rounded transition-all">
<span class="material-symbols-outlined text-lg">delete</span>
</button>
</div>
</td>
</tr>
</tbody>
</table>
</div>
<div class="bg-surface-container-low px-6 py-4 flex items-center justify-between">
<span class="text-xs text-on-surface-variant font-medium">Affichage de 5 sur 12 types enregistrés</span>
<div class="flex gap-2">
<button class="p-2 border border-outline-variant/20 rounded hover:bg-white disabled:opacity-50 transition-all">
<span class="material-symbols-outlined text-sm">chevron_left</span>
</button>
<button class="p-2 border border-outline-variant/20 rounded hover:bg-white transition-all">
<span class="material-symbols-outlined text-sm">chevron_right</span>
</button>
</div>
</div>
</div>
</div>
</div>
<!-- Contextual Help Card -->
<section class="mt-12">
<div class="bg-surface-container p-8 rounded-2xl border border-outline-variant/10 flex flex-col md:flex-row items-center gap-8">
<div class="w-24 h-24 flex-shrink-0 bg-white rounded-full flex items-center justify-center shadow-sm">
<span class="material-symbols-outlined text-4xl text-primary" style="font-variation-settings: 'FILL' 1;">info</span>
</div>
<div class="flex-1 text-center md:text-left">
<h4 class="text-xl font-bold text-primary mb-2">Besoin d'aide pour la nomenclature ?</h4>
<p class="text-on-surface-variant text-sm max-w-2xl leading-relaxed">
                            Le plan comptable des copropriétés impose des règles strictes. Si vous modifiez un type de charge déjà lié à des écritures comptables, une mise à jour globale sera effectuée pour maintenir la cohérence de vos bilans financiers.
                        </p>
</div>
<button class="bg-secondary-container text-on-secondary-container px-6 py-2.5 rounded-md text-sm font-bold hover:bg-surface-variant transition-all">
                        Documentation
                    </button>
</div>
</section>
</div>
</main>
<!-- Floating Action Background Visuals (Minimalist Geometry) -->
<div class="fixed bottom-0 right-0 p-20 opacity-5 pointer-events-none -z-10">
<div class="w-96 h-96 border-8 border-primary rounded-full absolute -bottom-24 -right-24"></div>
<div class="w-64 h-64 border-4 border-primary/40 rounded-full absolute bottom-12 right-48"></div>
</div>
<?php include __DIR__ . '/../include/footer.php'; ?>


