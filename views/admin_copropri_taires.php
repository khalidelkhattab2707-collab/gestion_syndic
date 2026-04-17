<?php $title = 'admin_copropri_taires'; include __DIR__ . '/../include/header.php'; ?>
<!-- SideNavBar Shell -->
<aside class="fixed left-0 top-0 h-full flex flex-col h-screen w-64 border-r border-slate-200/50 bg-slate-100 z-[60]">
<div class="p-6 flex items-center gap-3">
<div class="w-8 h-8 bg-primary rounded flex items-center justify-center text-white font-black tracking-tighter">GS</div>
<div>
<h1 class="text-lg font-black text-[#001d47] tracking-tighter leading-none">Gestion Syndic</h1>
<p class="text-[10px] uppercase tracking-widest text-slate-500 font-bold mt-1">Administration</p>
</div>
</div>
<nav class="flex-1 px-4 mt-4 space-y-1">
<a class="flex items-center gap-3 px-4 py-3 text-slate-500 hover:text-[#001d47] hover:bg-slate-200/50 transition-colors duration-200 rounded-lg text-sm font-medium" href="#">
<span class="material-symbols-outlined" data-icon="dashboard">dashboard</span>
                Tableau de bord
            </a>
<a class="flex items-center gap-3 px-4 py-3 text-slate-500 hover:text-[#001d47] hover:bg-slate-200/50 transition-colors duration-200 rounded-lg text-sm font-medium" href="#">
<span class="material-symbols-outlined" data-icon="domain">domain</span>
                Résidences
            </a>
<!-- Active Tab: Copropriétaires -->
<a class="flex items-center gap-3 px-4 py-3 text-[#001d47] font-bold border-r-4 border-[#001d47] bg-white/50 transition-colors duration-200 rounded-lg text-sm" href="#">
<span class="material-symbols-outlined" data-icon="group">group</span>
                Copropriétaires
            </a>
<a class="flex items-center gap-3 px-4 py-3 text-slate-500 hover:text-[#001d47] hover:bg-slate-200/50 transition-colors duration-200 rounded-lg text-sm font-medium" href="#">
<span class="material-symbols-outlined" data-icon="payments">payments</span>
                Finances
            </a>
<a class="flex items-center gap-3 px-4 py-3 text-slate-500 hover:text-[#001d47] hover:bg-slate-200/50 transition-colors duration-200 rounded-lg text-sm font-medium" href="#">
<span class="material-symbols-outlined" data-icon="build">build</span>
                Interventions
            </a>
<a class="flex items-center gap-3 px-4 py-3 text-slate-500 hover:text-[#001d47] hover:bg-slate-200/50 transition-colors duration-200 rounded-lg text-sm font-medium" href="#">
<span class="material-symbols-outlined" data-icon="settings">settings</span>
                Paramètres
            </a>
</nav>
<div class="p-4 border-t border-slate-200/50">
<button class="w-full bg-primary text-white py-3 rounded-lg font-bold text-sm flex items-center justify-center gap-2 scale-95 active:scale-90 transition-transform">
<span class="material-symbols-outlined text-sm" data-icon="add">add</span>
                Nouveau Dossier
            </button>
</div>
</aside>
<!-- TopNavBar Shell -->
<header class="fixed top-0 right-0 left-64 z-50 flex justify-between items-center px-8 h-16 bg-white/80 backdrop-blur-md border-b border-slate-200/20 shadow-sm">
<div class="flex items-center flex-1 max-w-xl">
<div class="relative w-full">
<span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-lg" data-icon="search">search</span>
<input class="w-full bg-surface-container-low border-none rounded-full pl-10 pr-4 py-2 text-sm focus:ring-2 focus:ring-primary/20" placeholder="Rechercher un copropriétaire ou un lot..." type="text"/>
</div>
</div>
<div class="flex items-center gap-6">
<div class="flex items-center gap-4">
<a class="text-slate-600 text-sm font-medium hover:text-[#1a335e] transition-all" href="#">Documents</a>
<a class="text-slate-600 text-sm font-medium hover:text-[#1a335e] transition-all" href="#">Messagerie</a>
<a class="text-slate-600 text-sm font-medium hover:text-[#1a335e] transition-all" href="#">Support</a>
</div>
<div class="h-6 w-px bg-slate-200"></div>
<div class="flex items-center gap-3">
<button class="text-slate-600 opacity-80 hover:opacity-100 transition-opacity">
<span class="material-symbols-outlined" data-icon="notifications">notifications</span>
</button>
<button class="text-slate-600 opacity-80 hover:opacity-100 transition-opacity">
<span class="material-symbols-outlined" data-icon="help_outline">help_outline</span>
</button>
<img alt="Photo de profil administrateur" class="w-8 h-8 rounded-full border border-slate-200 object-cover" data-alt="professional portrait of a confident middle-aged male administrator in a clean office setting, soft corporate lighting" src="https://lh3.googleusercontent.com/aida-public/AB6AXuCrjt0ZzFnzsr7rwYHHxlMMr-LsWr_Qu0Wev8fiF5N5DcVpmIzlwii4V_6EdyONWIqjLlK6UkmBV6DCMWbm_aSUPIJz-6jnrnqCNdBKzOyjhH_H_OoHA1dVlOnXCRdWS_MTf4sLtNlu-SqU0RDxVBYLpaA9vh8gDTbRmYMtbUIF9CWhGwHpi7skBn8OabaNRuXjTpQ_FhSPr793o2D5QjOuQ0rrrxX-5nIM9cV809CKsWGohAIrmsfhFffq6HsgguBqwpLIP1qE05yL"/>
</div>
</div>
</header>
<!-- Main Content Shell -->
<main class="pl-64 pt-16 min-h-screen">
<div class="p-8 max-w-[1600px] mx-auto">
<!-- Page Header Section -->
<div class="flex justify-between items-end mb-8">
<div>
<h2 class="text-3xl font-extrabold tracking-tight text-primary">Gestion des Copropriétaires</h2>
<p class="text-on-surface-variant text-sm mt-1">Gérez la base de données de vos résidents et leurs informations de lot.</p>
</div>
<button class="bg-gradient-to-r from-primary to-primary-container text-white px-6 py-3 rounded-lg font-bold text-sm shadow-md hover:shadow-lg transition-all flex items-center gap-2">
<span class="material-symbols-outlined" data-icon="person_add">person_add</span>
                    Ajouter un copropriétaire
                </button>
</div>
<!-- Dashboard Filters & Quick Stats -->
<div class="grid grid-cols-12 gap-6 mb-8">
<!-- Residence Filter Card -->
<div class="col-span-8 bg-surface-container-lowest p-6 rounded-xl border border-outline-variant/10 shadow-sm flex items-center gap-8">
<div class="flex-1">
<label class="text-[10px] font-bold uppercase tracking-widest text-on-surface-variant mb-2 block">Filtrer par Résidence</label>
<select class="w-full bg-surface-container-low border-none rounded-lg text-sm font-medium focus:ring-primary/20">
<option>Toutes les résidences</option>
<option>Résidence Les Palmiers</option>
<option>Le Grand Large</option>
<option>Jardins d'Hiver</option>
<option>Horizon Azur</option>
</select>
</div>
<div class="flex-1">
<label class="text-[10px] font-bold uppercase tracking-widest text-on-surface-variant mb-2 block">Statut du lot</label>
<div class="flex gap-2">
<button class="bg-primary-container text-on-primary-fixed-variant px-4 py-2 rounded-lg text-xs font-bold">Tous</button>
<button class="bg-surface-container text-on-surface-variant px-4 py-2 rounded-lg text-xs font-medium hover:bg-surface-container-high transition-colors">Occupé</button>
<button class="bg-surface-container text-on-surface-variant px-4 py-2 rounded-lg text-xs font-medium hover:bg-surface-container-high transition-colors">Vacant</button>
</div>
</div>
<button class="flex items-center gap-2 text-primary font-bold text-sm px-4 py-2 hover:bg-surface-container-low rounded-lg transition-colors">
<span class="material-symbols-outlined" data-icon="filter_list">filter_list</span>
                        Filtres avancés
                    </button>
</div>
<!-- Stats Side Card -->
<div class="col-span-4 bg-primary-container text-white p-6 rounded-xl shadow-md flex items-center justify-between">
<div>
<p class="text-on-primary-container text-xs font-medium uppercase tracking-wider">Total Copropriétaires</p>
<h3 class="text-4xl font-black mt-1">142</h3>
</div>
<div class="w-12 h-12 bg-white/10 rounded-full flex items-center justify-center">
<span class="material-symbols-outlined text-3xl" data-icon="groups">groups</span>
</div>
</div>
</div>
<!-- Data Table Section -->
<div class="bg-surface-container-lowest rounded-xl shadow-sm border border-outline-variant/10 overflow-hidden">
<div class="overflow-x-auto">
<table class="w-full text-left border-collapse">
<thead>
<tr class="bg-surface-container-high">
<th class="px-6 py-4 text-[11px] font-bold uppercase tracking-widest text-on-surface-variant">Copropriétaire</th>
<th class="px-6 py-4 text-[11px] font-bold uppercase tracking-widest text-on-surface-variant">Contact</th>
<th class="px-6 py-4 text-[11px] font-bold uppercase tracking-widest text-on-surface-variant">Référence Lot</th>
<th class="px-6 py-4 text-[11px] font-bold uppercase tracking-widest text-on-surface-variant">Localisation</th>
<th class="px-6 py-4 text-[11px] font-bold uppercase tracking-widest text-on-surface-variant">Superficie</th>
<th class="px-6 py-4 text-[11px] font-bold uppercase tracking-widest text-on-surface-variant text-right">Actions</th>
</tr>
</thead>
<tbody class="divide-y divide-outline-variant/10">
<!-- Row 1 -->
<tr class="hover:bg-surface-container-low transition-colors group">
<td class="px-6 py-4">
<div class="flex items-center gap-3">
<div class="w-10 h-10 rounded-full bg-secondary-fixed flex items-center justify-center font-bold text-primary">JD</div>
<div>
<div class="text-sm font-bold text-on-surface">Jean Dupont</div>
<div class="text-xs text-on-surface-variant">Titulaire : T-8829/B</div>
</div>
</div>
</td>
<td class="px-6 py-4">
<div class="text-sm font-medium text-on-surface">j.dupont@email.fr</div>
<div class="text-xs text-on-surface-variant">+33 6 12 34 56 78</div>
</td>
<td class="px-6 py-4">
<div class="text-sm font-bold text-primary">Appt. 402</div>
<div class="text-[10px] text-on-surface-variant font-medium">Résidence Les Palmiers</div>
</td>
<td class="px-6 py-4">
<div class="text-sm font-medium text-on-surface">4ème Étage</div>
<div class="text-xs text-on-surface-variant">Bâtiment C</div>
</td>
<td class="px-6 py-4">
<div class="text-sm font-bold text-on-surface">84 m²</div>
<div class="text-[10px] text-on-surface-variant uppercase font-bold">Type F3</div>
</td>
<td class="px-6 py-4 text-right">
<div class="flex justify-end gap-2">
<button class="p-2 text-slate-400 hover:text-primary transition-colors">
<span class="material-symbols-outlined text-lg" data-icon="visibility">visibility</span>
</button>
<button class="p-2 text-slate-400 hover:text-primary transition-colors">
<span class="material-symbols-outlined text-lg" data-icon="edit">edit</span>
</button>
</div>
</td>
</tr>
<!-- Row 2 -->
<tr class="hover:bg-surface-container-low transition-colors group">
<td class="px-6 py-4">
<div class="flex items-center gap-3">
<div class="w-10 h-10 rounded-full bg-secondary-fixed flex items-center justify-center font-bold text-primary">ML</div>
<div>
<div class="text-sm font-bold text-on-surface">Marie Laurent</div>
<div class="text-xs text-on-surface-variant">Titulaire : T-9051/A</div>
</div>
</div>
</td>
<td class="px-6 py-4">
<div class="text-sm font-medium text-on-surface">m.laurent@outlook.com</div>
<div class="text-xs text-on-surface-variant">+33 7 88 99 00 11</div>
</td>
<td class="px-6 py-4">
<div class="text-sm font-bold text-primary">Appt. 105</div>
<div class="text-[10px] text-on-surface-variant font-medium">Le Grand Large</div>
</td>
<td class="px-6 py-4">
<div class="text-sm font-medium text-on-surface">1er Étage</div>
<div class="text-xs text-on-surface-variant">Bâtiment A</div>
</td>
<td class="px-6 py-4">
<div class="text-sm font-bold text-on-surface">112 m²</div>
<div class="text-[10px] text-on-surface-variant uppercase font-bold">Type F4</div>
</td>
<td class="px-6 py-4 text-right">
<div class="flex justify-end gap-2">
<button class="p-2 text-slate-400 hover:text-primary transition-colors">
<span class="material-symbols-outlined text-lg" data-icon="visibility">visibility</span>
</button>
<button class="p-2 text-slate-400 hover:text-primary transition-colors">
<span class="material-symbols-outlined text-lg" data-icon="edit">edit</span>
</button>
</div>
</td>
</tr>
<!-- Row 3 -->
<tr class="hover:bg-surface-container-low transition-colors group">
<td class="px-6 py-4">
<div class="flex items-center gap-3">
<div class="w-10 h-10 rounded-full bg-secondary-fixed flex items-center justify-center font-bold text-primary">RB</div>
<div>
<div class="text-sm font-bold text-on-surface">Robert Bernard</div>
<div class="text-xs text-on-surface-variant">Titulaire : T-7732/C</div>
</div>
</div>
</td>
<td class="px-6 py-4">
<div class="text-sm font-medium text-on-surface">r.bernard@gmail.com</div>
<div class="text-xs text-on-surface-variant">+33 6 45 67 89 01</div>
</td>
<td class="px-6 py-4">
<div class="text-sm font-bold text-primary">Appt. 012</div>
<div class="text-[10px] text-on-surface-variant font-medium">Jardins d'Hiver</div>
</td>
<td class="px-6 py-4">
<div class="text-sm font-medium text-on-surface">RDC</div>
<div class="text-xs text-on-surface-variant">Bâtiment B</div>
</td>
<td class="px-6 py-4">
<div class="text-sm font-bold text-on-surface">45 m²</div>
<div class="text-[10px] text-on-surface-variant uppercase font-bold">Type F1</div>
</td>
<td class="px-6 py-4 text-right">
<div class="flex justify-end gap-2">
<button class="p-2 text-slate-400 hover:text-primary transition-colors">
<span class="material-symbols-outlined text-lg" data-icon="visibility">visibility</span>
</button>
<button class="p-2 text-slate-400 hover:text-primary transition-colors">
<span class="material-symbols-outlined text-lg" data-icon="edit">edit</span>
</button>
</div>
</td>
</tr>
<!-- Row 4 -->
<tr class="hover:bg-surface-container-low transition-colors group">
<td class="px-6 py-4">
<div class="flex items-center gap-3">
<div class="w-10 h-10 rounded-full bg-secondary-fixed flex items-center justify-center font-bold text-primary">SM</div>
<div>
<div class="text-sm font-bold text-on-surface">Sophie Morel</div>
<div class="text-xs text-on-surface-variant">Titulaire : T-1142/F</div>
</div>
</div>
</td>
<td class="px-6 py-4">
<div class="text-sm font-medium text-on-surface">s.morel@corp.fr</div>
<div class="text-xs text-on-surface-variant">+33 6 99 88 77 66</div>
</td>
<td class="px-6 py-4">
<div class="text-sm font-bold text-primary">Appt. 601</div>
<div class="text-[10px] text-on-surface-variant font-medium">Horizon Azur</div>
</td>
<td class="px-6 py-4">
<div class="text-sm font-medium text-on-surface">6ème Étage</div>
<div class="text-xs text-on-surface-variant">Penthouse</div>
</td>
<td class="px-6 py-4">
<div class="text-sm font-bold text-on-surface">156 m²</div>
<div class="text-[10px] text-on-surface-variant uppercase font-bold">Type F5 Duplex</div>
</td>
<td class="px-6 py-4 text-right">
<div class="flex justify-end gap-2">
<button class="p-2 text-slate-400 hover:text-primary transition-colors">
<span class="material-symbols-outlined text-lg" data-icon="visibility">visibility</span>
</button>
<button class="p-2 text-slate-400 hover:text-primary transition-colors">
<span class="material-symbols-outlined text-lg" data-icon="edit">edit</span>
</button>
</div>
</td>
</tr>
</tbody>
</table>
</div>
<!-- Table Footer / Pagination -->
<div class="bg-surface-container-low px-6 py-4 flex items-center justify-between border-t border-outline-variant/10">
<p class="text-xs text-on-surface-variant font-medium">Affichage de 4 sur 142 copropriétaires</p>
<div class="flex items-center gap-1">
<button class="p-2 rounded-lg hover:bg-surface-container-high text-on-surface-variant disabled:opacity-30" disabled="">
<span class="material-symbols-outlined text-lg" data-icon="chevron_left">chevron_left</span>
</button>
<button class="w-8 h-8 rounded-lg bg-primary text-white text-xs font-bold">1</button>
<button class="w-8 h-8 rounded-lg hover:bg-surface-container-high text-on-surface-variant text-xs font-bold">2</button>
<button class="w-8 h-8 rounded-lg hover:bg-surface-container-high text-on-surface-variant text-xs font-bold">3</button>
<span class="text-on-surface-variant px-1">...</span>
<button class="w-8 h-8 rounded-lg hover:bg-surface-container-high text-on-surface-variant text-xs font-bold">36</button>
<button class="p-2 rounded-lg hover:bg-surface-container-high text-on-surface-variant">
<span class="material-symbols-outlined text-lg" data-icon="chevron_right">chevron_right</span>
</button>
</div>
</div>
</div>
<!-- Contextual Cards Section (Asymmetric) -->
<div class="mt-8 grid grid-cols-12 gap-6">
<div class="col-span-4 bg-white p-6 rounded-xl border border-outline-variant/10 shadow-sm">
<div class="flex items-center gap-4 mb-4">
<div class="w-10 h-10 rounded-lg bg-tertiary-container flex items-center justify-center text-on-tertiary-container">
<span class="material-symbols-outlined" data-icon="warning">warning</span>
</div>
<h4 class="font-bold text-primary">Informations Incomplètes</h4>
</div>
<p class="text-sm text-on-surface-variant mb-4">12 dossiers de copropriétaires n'ont pas de numéro de titre ou de superficie renseignée.</p>
<button class="text-primary font-bold text-sm flex items-center gap-1 group">
                        Régulariser les dossiers
                        <span class="material-symbols-outlined text-sm group-hover:translate-x-1 transition-transform" data-icon="arrow_forward">arrow_forward</span>
</button>
</div>
<div class="col-span-8 relative rounded-xl overflow-hidden group min-h-[160px]">
<div class="absolute inset-0 bg-primary/80 backdrop-blur-sm z-10 p-8 flex flex-col justify-center">
<h4 class="text-white text-xl font-bold mb-2">Exportation de la Base de Données</h4>
<p class="text-blue-100/70 text-sm max-w-md mb-4">Générez un rapport Excel ou PDF complet de tous les copropriétaires avec leurs coordonnées et informations de lot pour l'assemblée générale.</p>
<div class="flex gap-3">
<button class="bg-white text-primary px-4 py-2 rounded-lg text-xs font-bold flex items-center gap-2">
<span class="material-symbols-outlined text-sm" data-icon="description">description</span>
                                Export PDF
                            </button>
<button class="bg-primary-container text-white px-4 py-2 rounded-lg text-xs font-bold flex items-center gap-2">
<span class="material-symbols-outlined text-sm" data-icon="table_view">table_view</span>
                                Export Excel (CSV)
                            </button>
</div>
</div>
<img alt="Bureau moderne avec architecture" class="absolute inset-0 w-full h-full object-cover" data-alt="modern minimalist office desk with architectural blueprints and a digital tablet, high-end corporate aesthetics, cool lighting" src="https://lh3.googleusercontent.com/aida-public/AB6AXuA7ZCIL3g8RQg6iSAJjmxW8UZNIepPkBnIBng-EWuyeIDBcM-VCztm7KUIUd5bPUdUdY1QeKm6lHggvXUNsVFTYBikTUzMNQTjOphmkDIhhloH8bzOe3hfjdnEbrPLZmZdNqmekQpxLH0Rx77XDQAAC_qX70LcUJw7I_jPtc-IZlpu1Eq4Esfw9V7ZHPFm0nvgi2avB-e49Ss0zy0U8wv1MZHjotAPJL8JJrw1I_O936IvpTU25R1yIP7JOqTbxUGfoltqpaqO-UIKW"/>
</div>
</div>
</div>
</main>
<?php include __DIR__ . '/../include/footer.php'; ?>


