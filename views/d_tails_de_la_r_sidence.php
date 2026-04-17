<?php $title = 'd_tails_de_la_r_sidence'; include __DIR__ . '/../include/header.php'; ?>
<!-- SideNavBar (Shared Component) -->
<aside class="fixed left-0 top-0 h-full flex flex-col py-6 bg-slate-50 dark:bg-slate-900 h-screen w-64 border-r-0 font-inter text-sm antialiased z-50">
<div class="px-6 mb-10">
<h1 class="text-xl font-bold tracking-tight text-blue-900 dark:text-white">Gestion Syndic</h1>
<p class="text-[10px] uppercase tracking-widest text-slate-400 mt-1">Administration</p>
</div>
<nav class="flex-1 space-y-1">
<a class="flex items-center px-6 py-3 space-x-3 text-slate-500 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800 transition-colors duration-200 cursor-pointer active:scale-95" href="#">
<span class="material-symbols-outlined">dashboard</span>
<span>Tableau de bord</span>
</a>
<a class="flex items-center px-6 py-3 space-x-3 text-blue-900 dark:text-white font-semibold border-r-4 border-blue-900 dark:border-blue-400 bg-blue-50/50 dark:bg-blue-900/20 transition-colors duration-200 cursor-pointer active:scale-95" href="#">
<span class="material-symbols-outlined">domain</span>
<span>Résidences</span>
</a>
<a class="flex items-center px-6 py-3 space-x-3 text-slate-500 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800 transition-colors duration-200 cursor-pointer active:scale-95" href="#">
<span class="material-symbols-outlined">account_balance</span>
<span>Comptabilité</span>
</a>
<a class="flex items-center px-6 py-3 space-x-3 text-slate-500 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800 transition-colors duration-200 cursor-pointer active:scale-95" href="#">
<span class="material-symbols-outlined">groups</span>
<span>Assemblées</span>
</a>
<a class="flex items-center px-6 py-3 space-x-3 text-slate-500 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800 transition-colors duration-200 cursor-pointer active:scale-95" href="#">
<span class="material-symbols-outlined">settings</span>
<span>Paramètres</span>
</a>
</nav>
<div class="px-6 mt-auto">
<button class="w-full bg-primary py-3 rounded-lg text-white font-semibold shadow-lg shadow-primary/20 flex items-center justify-center gap-2 active:scale-95 transition-transform">
<span class="material-symbols-outlined text-sm">add</span>
<span>Nouvelle Résidence</span>
</button>
</div>
</aside>
<!-- TopNavBar (Shared Component) -->
<header class="sticky top-0 z-40 flex items-center justify-between px-8 ml-64 w-[calc(100%-16rem)] h-16 bg-white/80 dark:bg-slate-900/80 backdrop-blur-md border-b border-slate-100 dark:border-slate-800/50 shadow-sm dark:shadow-none font-inter text-sm font-medium">
<div class="flex items-center gap-8">
<span class="text-blue-900 dark:text-blue-400 font-bold text-lg">Portail Fiduciaire</span>
<nav class="flex gap-6">
<a class="text-slate-600 dark:text-slate-400 hover:text-blue-700 dark:hover:text-blue-300 transition-all duration-200" href="#">Documents</a>
<a class="text-slate-600 dark:text-slate-400 hover:text-blue-700 dark:hover:text-blue-300 transition-all duration-200" href="#">Rapports</a>
<a class="text-slate-600 dark:text-slate-400 hover:text-blue-700 dark:hover:text-blue-300 transition-all duration-200" href="#">Assistance</a>
</nav>
</div>
<div class="flex items-center gap-4">
<div class="relative">
<span class="material-symbols-outlined text-slate-400 cursor-pointer hover:text-primary transition-colors">notifications</span>
<span class="absolute -top-1 -right-1 w-2 h-2 bg-error rounded-full"></span>
</div>
<div class="flex items-center gap-2 pl-4 border-l border-slate-100">
<span class="material-symbols-outlined text-slate-500">account_circle</span>
<span class="text-on-surface font-semibold">Jean Gestionnaire</span>
</div>
</div>
</header>
<!-- Main Content -->
<main class="ml-64 p-8 min-h-screen">
<div class="max-w-5xl mx-auto">
<!-- Header Section -->
<div class="mb-10 flex items-end justify-between">
<div>
<nav class="flex items-center gap-2 text-on-surface-variant text-xs mb-2 uppercase tracking-widest font-semibold">
<a class="hover:text-primary transition-colors" href="#">Résidences</a>
<span class="material-symbols-outlined text-[10px]">chevron_right</span>
<span class="text-primary">Création</span>
</nav>
<h2 class="text-3xl font-extrabold tracking-tight text-primary">Nouvelle Résidence</h2>
<p class="text-on-surface-variant mt-1">Enregistrez les informations structurelles de la nouvelle copropriété.</p>
</div>
</div>
<!-- Form Content (Asymmetric Bento Style) -->
<form name="residence_form" class="grid grid-cols-12 gap-8">
<!-- Left Column: Primary Information -->
<div class="col-span-12 lg:col-span-7 space-y-8">
<!-- Basic Info Card -->
<section class="bg-surface-container-lowest p-8 rounded-xl border border-outline-variant/15 shadow-sm">
<h3 class="text-lg font-bold text-primary mb-6 flex items-center gap-2">
<span class="material-symbols-outlined text-on-primary-container">info</span>
                            Informations Générales
                        </h3>
<div class="space-y-6">
<div class="group">
<label class="block text-xs font-bold uppercase tracking-widest text-on-surface-variant mb-2">Nom de la résidence</label>
<input name="nom_residence" class="w-full bg-surface-container-low border-0 border-b-2 border-outline-variant/20 focus:border-primary focus:ring-0 px-4 py-3 text-on-surface transition-all placeholder:text-slate-400" placeholder="ex: Les Jardins d'Émeraude" type="text"/>
</div>
<div class="group">
<label class="block text-xs font-bold uppercase tracking-widest text-on-surface-variant mb-2">Description</label>
<textarea name="description" class="w-full bg-surface-container-low border-0 border-b-2 border-outline-variant/20 focus:border-primary focus:ring-0 px-4 py-3 text-on-surface transition-all placeholder:text-slate-400" placeholder="Précisions sur la copropriété (nombre de lots, équipements communs...)" rows="4"></textarea>
</div>
</div>
</section>
<!-- Location Card -->
<section class="bg-surface-container-lowest p-8 rounded-xl border border-outline-variant/15 shadow-sm">
<h3 class="text-lg font-bold text-primary mb-6 flex items-center gap-2">
<span class="material-symbols-outlined text-on-primary-container">location_on</span>
                            Localisation
                        </h3>
<div class="space-y-6">
<div class="group">
<label class="block text-xs font-bold uppercase tracking-widest text-on-surface-variant mb-2">Adresse complète</label>
<input name="adresse" class="w-full bg-surface-container-low border-0 border-b-2 border-outline-variant/20 focus:border-primary focus:ring-0 px-4 py-3 text-on-surface transition-all" placeholder="128 Avenue de la Libération" type="text"/>
</div>
<div class="grid grid-cols-2 gap-6">
<div class="group">
<label class="block text-xs font-bold uppercase tracking-widest text-on-surface-variant mb-2">Code Postal</label>
<input name="code_postal" class="w-full bg-surface-container-low border-0 border-b-2 border-outline-variant/20 focus:border-primary focus:ring-0 px-4 py-3 text-on-surface transition-all" placeholder="75000" type="text"/>
</div>
<div class="group">
<label class="block text-xs font-bold uppercase tracking-widest text-on-surface-variant mb-2">Ville</label>
<input name="ville" class="w-full bg-surface-container-low border-0 border-b-2 border-outline-variant/20 focus:border-primary focus:ring-0 px-4 py-3 text-on-surface transition-all" placeholder="Paris" type="text"/>
</div>
</div>
</div>
</section>
</div>
<!-- Right Column: Media & Actions -->
<div class="col-span-12 lg:col-span-5 space-y-8">
<!-- Image Upload Card -->
<section class="bg-surface-container-lowest p-8 rounded-xl border border-outline-variant/15 shadow-sm overflow-hidden flex flex-col">
<h3 class="text-lg font-bold text-primary mb-6 flex items-center gap-2">
<span class="material-symbols-outlined text-on-primary-container">photo_camera</span>
                            Photographie
                        </h3>
<div class="relative group cursor-pointer border-2 border-dashed border-outline-variant/30 rounded-xl p-4 transition-colors hover:border-primary/40 bg-surface-container-low/50">
<div class="aspect-video rounded-lg overflow-hidden bg-surface-container relative">
<img class="w-full h-full object-cover opacity-60 mix-blend-multiply" data-alt="Modern luxury residential building architecture with clean glass lines and landscaping in bright daylight" src="https://lh3.googleusercontent.com/aida-public/AB6AXuBxe27pkV6oDlvTQawIStp7RHgn80amWdIQS-AdGEM7gyt2XpqAdZReSa2V9g7A3LR9UToXwC_gwzpypI0DVrSi4vEeTIakp1kSNUBUMEzXJ7phH3_i4rWCB1kutg4Wmbv7ytTkn8g_77YAnGT0O_T5pExA_dKpPqdBefHA-VUH97Wi63eNUluhKhi2-vAuEKPPcBHoL7gjAgwrOMkGreq-mj0aDPnS4KAwYmE0mMGJoCp5UqwRJT75-T_vDKNsHKYxGXiGNgKuEWOv"/>
<div class="absolute inset-0 flex flex-col items-center justify-center text-center p-6">
<span class="material-symbols-outlined text-4xl text-primary mb-3">cloud_upload</span>
<p class="text-primary font-semibold">Télécharger une photo</p>
<p class="text-xs text-on-surface-variant mt-1">PNG, JPG jusqu'à 10MB</p>
</div>
</div>
</div>
<div class="mt-4 flex items-start gap-3 p-3 bg-tertiary-fixed rounded-lg text-on-tertiary-fixed-variant text-xs">
<span class="material-symbols-outlined text-sm">lightbulb</span>
<p>Une photo de haute qualité facilite l'identification de la résidence sur le portail copropriétaire.</p>
</div>
</section>
<!-- Preview Map Placeholder -->
<section class="bg-surface-container-lowest p-4 rounded-xl border border-outline-variant/15 shadow-sm">
<div class="h-48 rounded-lg overflow-hidden relative">
<img class="w-full h-full object-cover" data-alt="Minimalist architectural map showing urban block layout with clean blue and gray tones" data-location="Paris" src="https://lh3.googleusercontent.com/aida-public/AB6AXuDLHkyBDAK8z4kvSij3L6C2U09Oh3mYDzGYWlQImA_F43KYxTFHQ_gE_InW2F-4-5OoWMpMXUqkVNQj4CC0Gn2uUZ-bj7wCfn7A68oQKI6DupUvluxIHkiSBEJ05_jqfDpu59HHIkJQAf14ZYpbsHpmVzhPOPdhn9oGNPdbRiglas-QrFhMye39QqCpRgg1VPhnFmhSX7nZTYPHqqiGsGkbNpx40THYivzSk1-ZgfkIB9IBeDImqOy7FwVamavs_S0bBCFFzwFEzXA4"/>
<div class="absolute inset-0 bg-primary/10 backdrop-blur-[1px]"></div>
<div class="absolute bottom-4 left-4 right-4 glass-panel p-3 rounded-lg flex items-center gap-3">
<span class="material-symbols-outlined text-primary">pin_drop</span>
<div class="text-[10px] uppercase font-bold tracking-widest text-primary">Aperçu Géographique</div>
</div>
</div>
</section>
<!-- Form Actions -->
<div class="flex flex-col gap-4">
<button class="w-full py-4 px-6 rounded-lg bg-gradient-to-r from-primary to-primary-container text-white font-bold text-lg shadow-xl shadow-primary/10 hover:shadow-primary/20 active:scale-[0.98] transition-all flex items-center justify-center gap-3" type="submit">
<span class="material-symbols-outlined">save</span>
                            Enregistrer la résidence
                        </button>
<button class="w-full py-4 px-6 rounded-lg bg-secondary-container text-on-secondary-container font-semibold text-lg hover:bg-surface-container-high transition-colors active:scale-[0.98]" type="button">
                            Annuler
                        </button>
</div>
</div>
</form>
</div>
</main>
<!-- Contextual FAB (Suppressed as per rules for detailed form pages) -->
<!-- The FAB is suppressed on transactional/creation screens to focus on the form submission flow -->
<?php include __DIR__ . '/../include/footer.php'; ?>


