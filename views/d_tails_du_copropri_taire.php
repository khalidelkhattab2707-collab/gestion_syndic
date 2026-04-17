<?php $title = 'd_tails_du_copropri_taire'; include __DIR__ . '/../include/header.php'; ?>
<!-- TopAppBar -->
<header class="fixed top-0 w-full z-50 bg-[#f8f9ff] dark:bg-slate-950 h-16 border-b border-outline-variant/15">
<div class="flex justify-between items-center px-8 h-16 w-full max-w-screen-2xl mx-auto">
<div class="flex items-center gap-8">
<span class="text-xl font-bold tracking-tighter text-[#001d47] dark:text-white">SyndicPro</span>
<nav class="hidden md:flex items-center gap-6 font-['Inter'] tracking-tight text-sm font-medium">
<a class="text-slate-500 dark:text-slate-400 hover:text-[#001d47] transition-colors duration-200" href="#">Dashboard</a>
<a class="text-slate-500 dark:text-slate-400 hover:text-[#001d47] transition-colors duration-200" href="#">Résidences</a>
<a class="text-[#001d47] dark:text-white border-b-2 border-[#001d47] dark:border-blue-400 pb-1" href="#">Copropriétaires</a>
<a class="text-slate-500 dark:text-slate-400 hover:text-[#001d47] transition-colors duration-200" href="#">Finances</a>
</nav>
</div>
<div class="flex items-center gap-4">
<div class="relative hidden lg:block">
<span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-outline text-sm">search</span>
<input class="bg-surface-container-low border-none rounded-md pl-10 pr-4 py-2 text-sm w-64" placeholder="Rechercher..." type="text"/>
</div>
<button class="bg-primary text-on-primary px-4 py-2 rounded-md text-sm font-medium hover:opacity-90 transition-opacity">Nouveau Dossier</button>
<img alt="Avatar Gestionnaire" class="w-8 h-8 rounded-full border border-outline-variant/20" data-alt="Professional headshot of a property manager in business attire, clean studio lighting, neutral background" src="https://lh3.googleusercontent.com/aida-public/AB6AXuB_V-XJQD62m9kADn6GJp5XLdw3ihPViCkB7IJlmBtOb3DcZZdGxz28gRKM8lkb7Y7GUJ3Blwb0Ytmk8yIYuDBWFqAAjF5Mjabaus9eZbQ-cNz1MQY84BG-eRY0Q_rmbXCX_eTfwQdhMW6qnmCpOQeTKwWQsBamcU2_gwG2vzDmFAUjAhKaFNACV_khZSDlLY9y9Tda8vPH8hP9QSB6Oh3Jcr6Gpxh2FXNzuTddtP1IWfK4aL4TfwVtEoQr4WkPXd16Ns01jPFBhyqu"/>
</div>
</div>
</header>
<!-- SideNavBar (Suppressed for focused Transactional Page but logic remains in code for layout structure if needed) -->
<!-- Content Area -->
<main class="pt-24 pb-16 px-4 md:px-8 max-w-5xl mx-auto">
<!-- Header Section -->
<div class="mb-10 flex flex-col md:flex-row md:items-end justify-between gap-4">
<div>
<div class="flex items-center gap-2 text-primary mb-2">
<span class="material-symbols-outlined text-xl">person_add</span>
<span class="text-xs font-bold tracking-[0.1em] uppercase">Fiche Administrative</span>
</div>
<h1 class="text-4xl font-extrabold tracking-tight text-primary">Nouveau Copropriétaire</h1>
<p class="text-on-surface-variant mt-2 max-w-2xl">Enregistrement d'un nouveau titre de propriété. Veuillez renseigner l'ensemble des informations fiduciaires et techniques requises.</p>
</div>
<div class="flex gap-3">
<button class="px-6 py-2.5 rounded-md text-sm font-semibold bg-secondary-container text-on-secondary-container hover:bg-surface-container-high transition-colors">Annuler</button>
<button class="px-6 py-2.5 rounded-md text-sm font-semibold bg-primary text-on-primary shadow-sm hover:opacity-95 transition-opacity">Enregistrer le dossier</button>
</div>
</div>
<form name="coproprietaire_form" class="space-y-8">
<!-- Section: Informations Personnelles (Bento Style) -->
<div class="grid grid-cols-1 md:grid-cols-12 gap-6">
<div class="md:col-span-4 bg-surface-container-low p-8 rounded-xl flex flex-col justify-center">
<h2 class="text-xl font-bold text-primary mb-4">Informations Personnelles</h2>
<p class="text-sm text-on-surface-variant leading-relaxed">Détails d'identification du titulaire. Ces données seront utilisées pour les convocations aux assemblées générales.</p>
</div>
<div class="md:col-span-8 bg-surface-container-lowest p-8 rounded-xl shadow-[8px_24px_rgba(0,29,71,0.04)]">
<div class="grid grid-cols-1 sm:grid-cols-2 gap-x-8 gap-y-6">
<div class="group">
<label class="block text-[10px] font-bold tracking-widest text-outline uppercase mb-1">Nom de famille</label>
<input name="nom" class="w-full bg-transparent border-0 border-b border-outline-variant/30 py-2 px-0 text-on-surface focus:border-primary transition-all" placeholder="ex: DURAND" type="text"/>
</div>
<div class="group">
<label class="block text-[10px] font-bold tracking-widest text-outline uppercase mb-1">Prénom</label>
<input name="prenom" class="w-full bg-transparent border-0 border-b border-outline-variant/30 py-2 px-0 text-on-surface focus:border-primary transition-all" placeholder="ex: Jean" type="text"/>
</div>
<div class="group">
<label class="block text-[10px] font-bold tracking-widest text-outline uppercase mb-1">Email professionnel</label>
<input name="email" class="w-full bg-transparent border-0 border-b border-outline-variant/30 py-2 px-0 text-on-surface focus:border-primary transition-all" placeholder="j.durand@email.com" type="email"/>
</div>
<div class="group">
<label class="block text-[10px] font-bold tracking-widest text-outline uppercase mb-1">Téléphone de contact</label>
<input name="telephone" class="w-full bg-transparent border-0 border-b border-outline-variant/30 py-2 px-0 text-on-surface focus:border-primary transition-all" placeholder="+33 6 00 00 00 00" type="tel"/>
</div>
</div>
</div>
</div>
<!-- Section: Détails du Bien (Bento Style) -->
<div class="grid grid-cols-1 md:grid-cols-12 gap-6">
<div class="md:col-span-8 bg-surface-container-lowest p-8 rounded-xl shadow-[8px_24px_rgba(0,29,71,0.04)] order-2 md:order-1">
<div class="grid grid-cols-1 sm:grid-cols-3 gap-x-8 gap-y-6">
<div class="group sm:col-span-1">
<label class="block text-[10px] font-bold tracking-widest text-outline uppercase mb-1">Numéro de titre</label>
<input name="numero_titre" class="w-full bg-transparent border-0 border-b border-outline-variant/30 py-2 px-0 text-on-surface focus:border-primary transition-all" placeholder="T-45892" type="text"/>
</div>
<div class="group sm:col-span-1">
<label class="block text-[10px] font-bold tracking-widest text-outline uppercase mb-1">Superficie (m²)</label>
<input name="superficie" class="w-full bg-transparent border-0 border-b border-outline-variant/30 py-2 px-0 text-on-surface focus:border-primary transition-all text-right" placeholder="00.00" type="number"/>
</div>
<div class="group sm:col-span-1">
<label class="block text-[10px] font-bold tracking-widest text-outline uppercase mb-1">Type de bien</label>
<select name="type_bien" class="w-full bg-transparent border-0 border-b border-outline-variant/30 py-2 px-0 text-on-surface focus:border-primary transition-all appearance-none cursor-pointer">
<option>Appartement</option>
<option>Bureau</option>
<option>Commerce</option>
</select>
</div>
<div class="group">
<label class="block text-[10px] font-bold tracking-widest text-outline uppercase mb-1">N° Appartement</label>
<input name="numero_appartement" class="w-full bg-transparent border-0 border-b border-outline-variant/30 py-2 px-0 text-on-surface focus:border-primary transition-all" placeholder="A102" type="text"/>
</div>
<div class="group">
<label class="block text-[10px] font-bold tracking-widest text-outline uppercase mb-1">Étage</label>
<input name="etage" class="w-full bg-transparent border-0 border-b border-outline-variant/30 py-2 px-0 text-on-surface focus:border-primary transition-all" placeholder="0" type="number"/>
</div>
<div class="group flex items-end pb-2">
<div class="flex items-center gap-2 bg-tertiary-container/10 px-3 py-1.5 rounded text-tertiary text-xs font-semibold">
<span class="material-symbols-outlined text-sm">verified</span>
                                Acte de propriété requis
                             </div>
</div>
</div>
</div>
<div class="md:col-span-4 bg-surface-container p-8 rounded-xl flex flex-col justify-center order-1 md:order-2">
<h2 class="text-xl font-bold text-primary mb-4">Détails du Bien</h2>
<p class="text-sm text-on-surface-variant leading-relaxed">Spécifications techniques et juridiques du lot rattaché à la copropriété.</p>
</div>
</div>
<!-- Section: Localisation & Résidence (Full Width Overlay Style) -->
<div class="relative bg-surface-container-lowest rounded-xl overflow-hidden shadow-[8px_24px_rgba(0,29,71,0.04)]">
<div class="grid grid-cols-1 md:grid-cols-2">
<div class="p-8">
<div class="flex items-center gap-2 mb-6">
<span class="material-symbols-outlined text-primary">location_on</span>
<h2 class="text-xl font-bold text-primary">Localisation</h2>
</div>
<div class="space-y-6">
<div class="group">
<label class="block text-[10px] font-bold tracking-widest text-outline uppercase mb-1">Sélection de la Résidence</label>
<select class="w-full bg-transparent border-0 border-b border-outline-variant/30 py-2 px-0 text-on-surface focus:border-primary transition-all appearance-none cursor-pointer font-medium">
<option>Résidence les Pins Bleus</option>
<option>Le Grand Large</option>
<option>Horizon 2000</option>
<option>Villa Medicis</option>
</select>
</div>
<div class="group">
<label class="block text-[10px] font-bold tracking-widest text-outline uppercase mb-1">Numéro d'immeuble / Bloc</label>
<input class="w-full bg-transparent border-0 border-b border-outline-variant/30 py-2 px-0 text-on-surface focus:border-primary transition-all" placeholder="Bâtiment C" type="text"/>
</div>
<div class="mt-8 p-4 rounded-lg bg-surface-container-low border-l-4 border-primary">
<p class="text-[11px] font-semibold text-primary uppercase mb-1">Note administrative</p>
<p class="text-xs text-on-surface-variant">L'adresse fiscale du copropriétaire sera automatiquement mise à jour selon l'adresse de la résidence sélectionnée sauf mention contraire.</p>
</div>
</div>
</div>
<div class="relative h-64 md:h-auto min-h-[300px]">
<img alt="Building Facade" class="absolute inset-0 w-full h-full object-cover" data-alt="Modern high-end glass office building with clean lines reflecting a bright blue sky, corporate and professional atmosphere" src="https://lh3.googleusercontent.com/aida-public/AB6AXuBcqRv7AU04yetlPghwVUZxk0qywro1J2Zzr7NkPtY8Fpie4Y5QqUQcHoc-cBXSEriiLLGskOPnwQlMSkne09voWLk35yUNovCkfQuBiE8tRtirdRkFV0YmO1wwAH8GhDtWkmz6-R07P--QfrWsz8KfH8gJj1XI1sGqssQX9rGdTk8Zf8DGpe1SrsXnuBQ-n35EE0OHuA7kyl09K1SXYrlQ-LIel1Si8OvO49o7sKEeqkJQDfuOMBVALPSlRO2vTrJ87i-PniA-Bdqp"/>
<div class="absolute inset-0 bg-gradient-to-r from-surface-container-lowest via-transparent to-transparent"></div>
<div class="absolute inset-0 bg-primary/10 mix-blend-multiply"></div>
</div>
</div>
</div>
<!-- Action Bar Mobile -->
<div class="md:hidden fixed bottom-0 left-0 w-full bg-surface-container-lowest p-4 flex gap-3 border-t border-outline-variant/20">
<button class="flex-1 py-3 rounded-md text-sm font-semibold bg-secondary-container text-on-secondary-container">Annuler</button>
<button class="flex-[2] py-3 rounded-md text-sm font-semibold bg-primary text-on-primary">Enregistrer</button>
</div>
</form>
<!-- Audit Log Preview (Optional modern touch) -->
<div class="mt-16 pt-8 border-t border-outline-variant/10">
<div class="flex items-center justify-between mb-6">
<h3 class="text-sm font-bold text-outline uppercase tracking-widest">Historique de modification</h3>
<span class="text-xs text-on-surface-variant italic">Dernière modification : Jamais (Nouveau dossier)</span>
</div>
<div class="bg-surface-container-low/50 rounded-xl p-6 border border-dashed border-outline-variant/30 text-center">
<span class="material-symbols-outlined text-outline-variant mb-2">history</span>
<p class="text-sm text-on-surface-variant">Aucun historique disponible pour ce nouveau dossier de copropriété.</p>
</div>
</div>
</main>
<!-- Footer Space -->
<footer class="h-16 flex items-center justify-center text-xs text-on-surface-variant border-t border-outline-variant/10 mt-12">
        © 2024 SyndicPro - Logiciel de Gestion Fiduciaire Certifié. Tous droits réservés.
    </footer>
<?php include __DIR__ . '/../include/footer.php'; ?>


