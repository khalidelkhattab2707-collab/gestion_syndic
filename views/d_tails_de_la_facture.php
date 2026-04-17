<?php $title = 'd_tails_de_la_facture'; include __DIR__ . '/../include/header.php'; ?>
<!-- TopNavBar -->
<header class="fixed top-0 left-0 right-0 z-50 bg-[#f8f9ff] dark:bg-slate-950 flex justify-between items-center w-full px-8 py-4 max-w-[1440px] mx-auto">
<div class="flex items-center gap-8">
<span class="text-xl font-bold tracking-[-0.02em] text-[#001d47] dark:text-white">Nexus Patrimoine</span>
<nav class="hidden md:flex items-center gap-6">
<a class="text-slate-500 dark:text-slate-400 hover:text-[#001d47] transition-colors duration-200" href="#">Tableau de bord</a>
<a class="text-slate-500 dark:text-slate-400 hover:text-[#001d47] transition-colors duration-200" href="#">Copropriétés</a>
<a class="text-[#001d47] dark:text-white font-semibold border-b-2 border-[#001d47] dark:border-blue-400 pb-1" href="#">Finances</a>
<a class="text-slate-500 dark:text-slate-400 hover:text-[#001d47] transition-colors duration-200" href="#">Documents</a>
</nav>
</div>
<div class="flex items-center gap-4">
<button class="bg-primary text-white px-4 py-2 rounded-lg font-medium hover:bg-primary-container transition-transform active:scale-95">
                Nouvelle Facture
            </button>
<div class="flex items-center gap-2">
<button class="p-2 hover:bg-[#eef4ff] dark:hover:bg-slate-800 rounded-full transition-colors">
<span class="material-symbols-outlined text-slate-600 dark:text-slate-400" data-icon="notifications">notifications</span>
</button>
<button class="p-2 hover:bg-[#eef4ff] dark:hover:bg-slate-800 rounded-full transition-colors">
<span class="material-symbols-outlined text-slate-600 dark:text-slate-400" data-icon="settings">settings</span>
</button>
</div>
<img alt="Profil Gestionnaire" class="w-10 h-10 rounded-full border-2 border-surface-container-highest" src="https://lh3.googleusercontent.com/aida-public/AB6AXuBlBe-O82mvp-oIkLE02dxtz-7fgiZ4B170nocolhygao5QwkDhubd0dV918GS4pX5iN5A_a7oApwGxAILBV_0dQizDCLYS6ycKU6wCstMa5Lm5W6GRzLJk_XLuHIPJ0ZHfYvinBIG2s81LgZxu5qojLXJw7tqyzlT3n8QsXSSj3ZX7BFZzuZxyqysOqjKpTuOm1CbcNgffhYkGd9MFrbUdIrcLiTsISn1BWkYrGrbRLB-TUomfbfLiuWiu-kem8kvQpTk3fyqKQwvP"/>
</div>
</header>
<!-- SideNavBar -->
<aside class="fixed left-0 top-0 h-full w-64 bg-[#e9eef9] dark:bg-slate-900 border-r border-[#c4c6d0]/15 flex flex-col p-4 pt-24 z-40">
<div class="mb-8 px-2">
<div class="flex items-center gap-3">
<div class="w-10 h-10 bg-primary rounded flex items-center justify-center">
<span class="material-symbols-outlined text-white" data-icon="apartment">apartment</span>
</div>
<div>
<h2 class="font-black text-[#001d47] dark:text-blue-400 text-sm">Gestion Syndic</h2>
<p class="text-[10px] text-slate-500">Nexus Patrimoine v2.1</p>
</div>
</div>
</div>
<nav class="flex-1 flex flex-col gap-1">
<a class="flex items-center gap-3 px-3 py-2 text-slate-600 dark:text-slate-400 hover:bg-[#dde3ee] dark:hover:bg-slate-800 rounded-md transition-all" href="#">
<span class="material-symbols-outlined" data-icon="dashboard">dashboard</span>
<span class="text-sm font-medium">Vue d'ensemble</span>
</a>
<a class="flex items-center gap-3 px-3 py-2 bg-white dark:bg-slate-800 text-[#001d47] dark:text-blue-300 shadow-sm rounded-md transition-all" href="#">
<span class="material-symbols-outlined" data-icon="receipt_long">receipt_long</span>
<span class="text-sm font-medium">Facturation</span>
</a>
<a class="flex items-center gap-3 px-3 py-2 text-slate-600 dark:text-slate-400 hover:bg-[#dde3ee] dark:hover:bg-slate-800 rounded-md transition-all" href="#">
<span class="material-symbols-outlined" data-icon="calculate">calculate</span>
<span class="text-sm font-medium">Tantièmes &amp; Répartition</span>
</a>
<a class="flex items-center gap-3 px-3 py-2 text-slate-600 dark:text-slate-400 hover:bg-[#dde3ee] dark:hover:bg-slate-800 rounded-md transition-all" href="#">
<span class="material-symbols-outlined" data-icon="picture_as_pdf">picture_as_pdf</span>
<span class="text-sm font-medium">Rapports PDF</span>
</a>
<a class="flex items-center gap-3 px-3 py-2 text-slate-600 dark:text-slate-400 hover:bg-[#dde3ee] dark:hover:bg-slate-800 rounded-md transition-all" href="#">
<span class="material-symbols-outlined" data-icon="inventory_2">inventory_2</span>
<span class="text-sm font-medium">Archives</span>
</a>
</nav>
<button class="mt-4 w-full py-2 bg-primary-container text-white text-xs font-semibold rounded hover:bg-primary transition-colors flex items-center justify-center gap-2">
<span class="material-symbols-outlined text-sm" data-icon="download">download</span>
            Exporter le Grand Livre
        </button>
<div class="mt-auto flex flex-col gap-1 border-t border-slate-300 dark:border-slate-700 pt-4">
<a class="flex items-center gap-3 px-3 py-2 text-slate-600 dark:text-slate-400 hover:bg-[#dde3ee] rounded-md transition-all" href="#">
<span class="material-symbols-outlined" data-icon="help_outline">help_outline</span>
<span class="text-sm font-medium">Aide</span>
</a>
<a class="flex items-center gap-3 px-3 py-2 text-error hover:bg-error-container rounded-md transition-all" href="#">
<span class="material-symbols-outlined" data-icon="logout">logout</span>
<span class="text-sm font-medium">Déconnexion</span>
</a>
</div>
</aside>
<!-- Main Content Canvas -->
<main class="ml-64 pt-20 h-screen overflow-y-auto">
<div class="max-w-6xl mx-auto p-8">
<!-- Breadcrumbs -->
<nav class="flex items-center gap-2 text-sm text-on-secondary-container mb-6">
<span>Facturation</span>
<span class="material-symbols-outlined text-sm" data-icon="chevron_right">chevron_right</span>
<span class="text-primary font-medium">FAC-2023-10-001</span>
</nav>
<!-- Header Section -->
<div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-8">
<div>
<div class="flex items-center gap-3 mb-2">
<h1 class="text-4xl font-extrabold tracking-tight text-primary">FAC-2023-10-001</h1>
<span class="px-3 py-1 bg-tertiary-container text-on-tertiary-container text-xs font-bold rounded-full uppercase tracking-wider">
                            Non Payé
                        </span>
</div>
<p class="text-on-surface-variant font-medium">Émise le 15 Octobre 2023 • Période : Octobre 2023</p>
</div>
<div class="flex items-center gap-3">
<button class="flex items-center gap-2 px-5 py-2.5 bg-secondary-container text-primary font-semibold rounded-lg hover:bg-surface-container-highest transition-colors">
<span class="material-symbols-outlined" data-icon="picture_as_pdf">picture_as_pdf</span>
                        Générer PDF
                    </button>
<button class="flex items-center gap-2 px-5 py-2.5 bg-secondary-container text-primary font-semibold rounded-lg hover:bg-surface-container-highest transition-colors">
<span class="material-symbols-outlined" data-icon="mail">mail</span>
                        Envoyer par email
                    </button>
<button class="flex items-center gap-2 px-6 py-2.5 bg-gradient-to-r from-primary to-primary-container text-white font-semibold rounded-lg shadow-md hover:shadow-lg transition-all active:scale-95">
<span class="material-symbols-outlined" data-icon="save">save</span>
                        Enregistrer
                    </button>
</div>
</div>
<!-- Bento Layout Content -->
<div class="grid grid-cols-12 gap-6">
<!-- Left Column: Details & Breakdown -->
<div class="col-span-12 lg:col-span-8 space-y-6">
<!-- Identification Card -->
<div class="bg-surface-container-lowest p-8 rounded-xl border border-outline-variant/15 shadow-sm">
<div class="grid grid-cols-1 md:grid-cols-2 gap-8">
<div class="space-y-4">
<label class="text-[10px] font-bold text-on-secondary-container uppercase tracking-[0.1em]">Copropriétaire</label>
<div class="flex items-center gap-4">
<div class="w-12 h-12 rounded-full overflow-hidden border border-outline-variant">
<img alt="Avatar Jean Dupont" class="w-full h-full object-cover" data-alt="close-up portrait of a mature man with graying hair and glasses, professional and friendly expression, neutral background" src="https://lh3.googleusercontent.com/aida-public/AB6AXuC_UnPK4C6Vk9LbKmDaAmfJX672kMlME_q1aXGpNvevj0MfUIq31_3Q0fHqKVTKVaLUziqBLzCvNdFjOHV3quVfHmmdUDZaUlGgmtfLiNAjxfBtMhRMxo65IB3pWNhXcLtKDTmuliGpLrmeqfqy8nPq3DDy3tLbU5fnwVZi_tLzgXc_nvZDfojyyqNbRNBzlfY2xDumSm1g_eaI25qzkzH-0IrhuPYhpFRN5c_5en_Z1ufgRzoiQ399aPn274i3RipvmcguOg0NL3LW"/>
</div>
<div>
<p class="text-lg font-bold text-primary">Jean Dupont</p>
<p class="text-sm text-on-surface-variant italic">ID: CP-7842-JD</p>
</div>
</div>
</div>
<div class="grid grid-cols-2 gap-4">
<div class="space-y-1">
<label class="text-[10px] font-bold text-on-secondary-container uppercase tracking-[0.1em]">Résidence</label>
<p class="font-semibold text-primary">Le Grand Verger</p>
<p class="text-xs text-on-surface-variant">Bâtiment B, Apt 42</p>
</div>
<div class="space-y-1">
<label class="text-[10px] font-bold text-on-secondary-container uppercase tracking-[0.1em]">Tantièmes</label>
<p class="font-semibold text-primary">125 / 1000</p>
<p class="text-xs text-on-surface-variant">Quote-part : 12.5%</p>
</div>
</div>
</div>
</div>
<!-- Financial Breakdown Card -->
<div class="bg-surface-container-lowest rounded-xl border border-outline-variant/15 shadow-sm overflow-hidden">
<div class="bg-surface-container-high px-8 py-4">
<h3 class="text-sm font-bold text-on-surface uppercase tracking-wider">Détail des charges</h3>
</div>
<div class="p-0">
<table class="w-full text-left border-collapse">
<thead>
<tr class="border-b border-outline-variant/10">
<th class="px-8 py-4 text-[10px] font-bold text-on-secondary-container uppercase tracking-[0.1em]">Description</th>
<th class="px-8 py-4 text-[10px] font-bold text-on-secondary-container uppercase tracking-[0.1em] text-right">Base de Calcul</th>
<th class="px-8 py-4 text-[10px] font-bold text-on-secondary-container uppercase tracking-[0.1em] text-right">Montant HT</th>
</tr>
</thead>
<tbody>
<tr class="hover:bg-surface-container-low transition-colors group">
<td class="px-8 py-5">
<div class="flex flex-col">
<span class="font-semibold text-primary">Charges Communes Générales</span>
<span class="text-xs text-on-surface-variant">Entretien, assurances, syndic</span>
</div>
</td>
<td class="px-8 py-5 text-right font-medium text-on-surface-variant">1,250.00 €</td>
<td class="px-8 py-5 text-right font-bold text-primary">156.25 €</td>
</tr>
<tr class="hover:bg-surface-container-low transition-colors group">
<td class="px-8 py-5">
<div class="flex flex-col">
<span class="font-semibold text-primary">Consommation d'eau froide</span>
<span class="text-xs text-on-surface-variant">Compteur individuel - 12m³</span>
</div>
</td>
<td class="px-8 py-5 text-right font-medium text-on-surface-variant">3.50 € / m³</td>
<td class="px-8 py-5 text-right font-bold text-primary">42.00 €</td>
</tr>
<tr class="hover:bg-surface-container-low transition-colors group">
<td class="px-8 py-5">
<div class="flex flex-col">
<span class="font-semibold text-primary">Électricité des communs</span>
<span class="text-xs text-on-surface-variant">Éclairage escaliers et ascenseur</span>
</div>
</td>
<td class="px-8 py-5 text-right font-medium text-on-surface-variant">Global: 450€</td>
<td class="px-8 py-5 text-right font-bold text-primary">56.25 €</td>
</tr>
<tr class="hover:bg-surface-container-low transition-colors group">
<td class="px-8 py-5">
<div class="flex flex-col">
<span class="font-semibold text-primary">Fonds de Travaux (Loi Alur)</span>
<span class="text-xs text-on-surface-variant">Cotisation obligatoire 5%</span>
</div>
</td>
<td class="px-8 py-5 text-right font-medium text-on-surface-variant">-</td>
<td class="px-8 py-5 text-right font-bold text-primary">25.00 €</td>
</tr>
</tbody>
</table>
</div>
<div class="bg-surface-container-low p-8">
<div class="flex flex-col items-end gap-2">
<div class="flex justify-between w-64 text-sm">
<span class="text-on-surface-variant">Sous-total HT</span>
<span class="font-semibold text-primary">279.50 €</span>
</div>
<div class="flex justify-between w-64 text-sm">
<span class="text-on-surface-variant">TVA (20%)</span>
<span class="font-semibold text-primary">55.90 €</span>
</div>
<div class="h-[1px] w-64 bg-outline-variant/30 my-2"></div>
<div class="flex justify-between w-64 items-baseline">
<span class="text-lg font-bold text-primary">Total TTC</span>
<span class="text-2xl font-black text-primary tracking-tight">335.40 €</span>
</div>
</div>
</div>
</div>
</div>
<!-- Right Column: Status & Timeline -->
<div class="col-span-12 lg:col-span-4 space-y-6">
<!-- Payment Status Card -->
<div class="bg-surface-container-lowest p-6 rounded-xl border border-outline-variant/15 shadow-sm">
<h4 class="text-sm font-bold text-on-surface uppercase tracking-wider mb-6">État du Paiement</h4>
<div class="flex flex-col gap-6">
<div class="p-4 bg-error-container/30 border border-error/10 rounded-lg flex items-start gap-4">
<span class="material-symbols-outlined text-error mt-0.5" data-icon="warning">warning</span>
<div>
<p class="text-sm font-bold text-error">En retard de 12 jours</p>
<p class="text-xs text-on-error-container">L'échéance était fixée au 30 Octobre 2023.</p>
</div>
</div>
<div class="space-y-4">
<div class="flex flex-col gap-1.5">
<label class="text-xs font-semibold text-on-surface-variant">Changer le statut</label>
<select class="w-full bg-surface-container-low border-none rounded-lg text-sm text-primary font-medium focus:ring-2 focus:ring-primary">
<option selected="" value="non_paye">Non Payé</option>
<option value="paye">Payé</option>
<option value="litige">En Litige</option>
</select>
</div>
<div class="flex flex-col gap-1.5">
<label class="text-xs font-semibold text-on-surface-variant">Date de réception effective</label>
<input class="w-full bg-surface-container-low border-none rounded-lg text-sm text-primary font-medium focus:ring-2 focus:ring-primary" type="date"/>
</div>
</div>
<button class="w-full py-3 bg-tertiary-container text-white text-sm font-bold rounded-lg hover:bg-tertiary transition-colors flex items-center justify-center gap-2">
<span class="material-symbols-outlined text-sm" data-icon="send">send</span>
                                Envoyer une Relance
                            </button>
</div>
</div>
<!-- History / Activity -->
<div class="bg-surface-container-lowest p-6 rounded-xl border border-outline-variant/15 shadow-sm">
<h4 class="text-sm font-bold text-on-surface uppercase tracking-wider mb-6">Historique</h4>
<div class="space-y-6 relative before:content-[''] before:absolute before:left-[11px] before:top-2 before:bottom-2 before:w-[2px] before:bg-surface-container-highest">
<div class="relative pl-8">
<div class="absolute left-0 top-1 w-6 h-6 bg-surface-container-lowest flex items-center justify-center">
<div class="w-3 h-3 rounded-full bg-primary shadow-sm shadow-primary/40"></div>
</div>
<p class="text-xs font-bold text-primary">Génération automatique</p>
<p class="text-[10px] text-on-surface-variant">15 Oct 2023, 08:32</p>
<p class="text-xs text-on-surface mt-1">Facture générée par le système pour le cycle mensuel.</p>
</div>
<div class="relative pl-8">
<div class="absolute left-0 top-1 w-6 h-6 bg-surface-container-lowest flex items-center justify-center">
<div class="w-3 h-3 rounded-full bg-outline-variant"></div>
</div>
<p class="text-xs font-bold text-primary">Notification envoyée</p>
<p class="text-[10px] text-on-surface-variant">15 Oct 2023, 09:05</p>
<p class="text-xs text-on-surface mt-1">Lien de consultation envoyé à l'adresse j.dupont@email.com</p>
</div>
<div class="relative pl-8">
<div class="absolute left-0 top-1 w-6 h-6 bg-surface-container-lowest flex items-center justify-center">
<div class="w-3 h-3 rounded-full bg-outline-variant"></div>
</div>
<p class="text-xs font-bold text-primary">Consultée par le propriétaire</p>
<p class="text-[10px] text-on-surface-variant">17 Oct 2023, 18:14</p>
<p class="text-xs text-on-surface mt-1 text-on-secondary-container">IP: 192.168.1.45 (Paris, FR)</p>
</div>
</div>
</div>
<!-- Internal Note -->
<div class="bg-surface-container-lowest p-6 rounded-xl border border-outline-variant/15 shadow-sm">
<h4 class="text-sm font-bold text-on-surface uppercase tracking-wider mb-4">Note interne</h4>
<textarea class="w-full bg-surface-container-low border-none rounded-lg text-sm text-on-surface placeholder:text-on-secondary-container p-3 focus:ring-1 focus:ring-primary min-h-[100px]" placeholder="Ajouter une note de gestion..."></textarea>
</div>
</div>
</div>
<!-- Bottom Navigation Bar (Mobile Only) -->
<div class="md:hidden fixed bottom-0 left-0 right-0 bg-white shadow-[0_-4px_20px_rgba(0,0,0,0.05)] px-6 py-3 flex justify-between items-center z-50">
<div class="flex flex-col items-center gap-1">
<span class="material-symbols-outlined text-primary" data-icon="dashboard">dashboard</span>
<span class="text-[10px] font-medium text-primary">Accueil</span>
</div>
<div class="flex flex-col items-center gap-1">
<span class="material-symbols-outlined text-slate-400" data-icon="receipt_long" style="font-variation-settings: 'FILL' 1;">receipt_long</span>
<span class="text-[10px] font-medium text-slate-400">Factures</span>
</div>
<div class="flex flex-col items-center gap-1">
<span class="material-symbols-outlined text-slate-400" data-icon="apartment">apartment</span>
<span class="text-[10px] font-medium text-slate-400">Immeubles</span>
</div>
<div class="flex flex-col items-center gap-1">
<span class="material-symbols-outlined text-slate-400" data-icon="person">person</span>
<span class="text-[10px] font-medium text-slate-400">Profil</span>
</div>
</div>
</div>
</main>
<?php include __DIR__ . '/../include/footer.php'; ?>


