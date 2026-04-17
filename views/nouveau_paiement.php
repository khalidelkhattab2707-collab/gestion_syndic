<?php $title = 'Saisie d\'un Paiement'; include __DIR__ . '/../include/header.php'; ?>
<?php include __DIR__ . '/../include/sidebar.php'; ?>
<!-- Main Content -->
<main class="md:ml-72 pt-16 min-h-screen md:pt-20 transition-all duration-300">
    <div class="max-w-5xl mx-auto p-4 md:p-12">
        <!-- Header Section -->
        <div class="mb-10">
            <?php if (isset($_GET['success'])): ?>
                <div class="mb-6 p-4 bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-lg flex items-center gap-3 animate-in fade-in slide-in-from-top-4 duration-500">
                    <span class="material-symbols-outlined text-emerald-500">check_circle</span>
                    <span class="text-sm font-bold">Le paiement a été enregistré avec succès et lettré automatiquement.</span>
                </div>
            <?php endif; ?>

            <?php if (isset($_GET['error'])): ?>
                <div class="mb-6 p-4 bg-error-container/30 border border-error/20 text-error rounded-lg flex items-center gap-3 animate-in fade-in slide-in-from-top-4 duration-500">
                    <span class="material-symbols-outlined text-error">error</span>
                    <span class="text-sm font-bold">Erreur : Les informations saisies sont incorrectes ou le copropriétaire est introuvable.</span>
                </div>
            <?php endif; ?>

            <nav class="flex items-center gap-2 text-xs font-medium text-on-surface-variant/60 uppercase tracking-widest mb-4">
                <span>Finances</span>
                <span class="material-symbols-outlined text-[14px]">chevron_right</span>
                <span>Enaissement</span>
            </nav>
            <h1 class="text-4xl font-extrabold text-primary tracking-tight mb-2">Saisie d'un Paiement</h1>
            <p class="text-on-surface-variant max-w-2xl leading-relaxed">Enregistrez les fonds reçus pour le compte de la copropriété. Cette transaction sera automatiquement lettrée avec les appels de fonds correspondants.</p>
        </div>
        <!-- Bento Grid Layout -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Main Form Area -->
            <div class="lg:col-span-2 space-y-8">
                <section class="bg-surface-container-lowest p-8 rounded-xl shadow-[0_8px_24px_rgba(0,29,71,0.04)] border border-outline-variant/10">
                    <form action="?url=payment/enregistrer" class="space-y-8" method="POST">
                        <!-- Step 1: Identification -->
                        <div class="space-y-6">
                            <div class="flex items-center gap-3 border-b border-outline-variant/15 pb-4">
                                <div class="w-8 h-8 rounded-full bg-primary flex items-center justify-center text-white text-xs font-bold">01</div>
                                <h2 class="text-lg font-bold text-primary">Identification du Copropriétaire</h2>
                            </div>
                            <div class="relative">
                                <label class="block text-[10px] font-bold text-on-surface-variant uppercase tracking-widest mb-2" for="coproprietaire">Copropriétaire (Recherche Nom/Lot)</label>
                                <div class="relative">
                                    <span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-outline">search</span>
                                    <input class="w-full pl-12 pr-4 py-4 bg-surface-container-lowest border-0 border-b-2 border-outline-variant/20 focus:border-primary focus:ring-0 transition-all text-on-surface font-medium placeholder:text-outline-variant/60" id="coproprietaire" name="coproprietaire" placeholder="Ex: Jean Dupont ou Lot 42" type="text" required/>
                                </div>
                                <div class="mt-2 text-[11px] text-on-surface-variant italic">Indiquez le nom ou le numéro de lot pour filtrer les résultats.</div>
                            </div>
                        </div>
                        <!-- Step 2: Détails Financiers -->
                        <div class="space-y-6">
                            <div class="flex items-center gap-3 border-b border-outline-variant/15 pb-4 pt-4">
                                <div class="w-8 h-8 rounded-full bg-primary flex items-center justify-center text-white text-xs font-bold">02</div>
                                <h2 class="text-lg font-bold text-primary">Détails du Règlement</h2>
                            </div>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div class="space-y-2">
                                    <label class="block text-[10px] font-bold text-on-surface-variant uppercase tracking-widest mb-2" for="montant">Montant Reçu (€)</label>
                                    <input class="w-full px-4 py-4 bg-surface-container-lowest border-0 border-b-2 border-outline-variant/20 focus:border-primary focus:ring-0 transition-all text-xl font-bold text-primary" id="montant" name="montant" placeholder="0.00" step="0.01" type="number" required/>
                                </div>
                                <div class="space-y-2">
                                    <label class="block text-[10px] font-bold text-on-surface-variant uppercase tracking-widest mb-2" for="date_paiement">Date de Valeur</label>
                                    <input class="w-full px-4 py-4 bg-surface-container-lowest border-0 border-b-2 border-outline-variant/20 focus:border-primary focus:ring-0 transition-all text-on-surface font-medium" id="date_paiement" name="date_paiement" type="date" required/>
                                </div>
                            </div>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div class="space-y-2">
                                    <label class="block text-[10px] font-bold text-on-surface-variant uppercase tracking-widest mb-2" for="mode_reglement">Mode de Règlement</label>
                                    <select class="w-full px-4 py-4 bg-surface-container-lowest border-0 border-b-2 border-outline-variant/20 focus:border-primary focus:ring-0 transition-all text-on-surface font-medium appearance-none" id="mode_reglement" name="mode_reglement" required>
                                        <option value="">Sélectionner...</option>
                                        <option value="virement">Virement Bancaire</option>
                                        <option value="prelevement">Prélèvement SEPA</option>
                                        <option value="cheque">Chèque</option>
                                        <option value="especes">Espèces</option>
                                    </select>
                                </div>
                                <div class="grid grid-cols-2 gap-4">
                                    <div class="space-y-2">
                                        <label class="block text-[10px] font-bold text-on-surface-variant uppercase tracking-widest mb-2" for="mois">Mois concerné</label>
                                        <select class="w-full px-4 py-4 bg-surface-container-lowest border-0 border-b-2 border-outline-variant/20 focus:border-primary focus:ring-0 transition-all text-on-surface font-medium" id="mois" name="mois" required>
                                            <option value="01">Janvier</option>
                                            <option value="02">Février</option>
                                            <option value="03">Mars</option>
                                            <option value="04">Avril</option>
                                            <option value="05">Mai</option>
                                            <option value="06">Juin</option>
                                            <option value="07">Juillet</option>
                                            <option value="08">Août</option>
                                            <option value="09">Septembre</option>
                                            <option value="10">Octobre</option>
                                            <option value="11">Novembre</option>
                                            <option value="12">Décembre</option>
                                        </select>
                                    </div>
                                    <div class="space-y-2">
                                        <label class="block text-[10px] font-bold text-on-surface-variant uppercase tracking-widest mb-2" for="annee">Année</label>
                                        <input class="w-full px-4 py-4 bg-surface-container-lowest border-0 border-b-2 border-outline-variant/20 focus:border-primary focus:ring-0 transition-all text-on-surface font-medium" id="annee" name="annee" type="number" value="2024" required/>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- Form Actions -->
                        <div class="flex items-center justify-end gap-4 pt-8 border-t border-outline-variant/15">
                            <button class="px-8 py-3 text-sm font-bold text-primary hover:bg-surface-container-low rounded-md transition-all" type="button">Annuler</button>
                            <button class="px-10 py-3 bg-gradient-to-r from-primary to-primary-container text-white text-sm font-bold rounded-md shadow-lg shadow-primary/20 active:scale-[0.98] transition-all" type="submit">Valider l'Encaissement</button>
                        </div>
                    </form>
                </section>
            </div>
            <!-- Contextual Sidebar / Information Cards -->
            <div class="space-y-8">
                <!-- Helper Card -->
                <div class="bg-primary text-white p-8 rounded-xl shadow-xl">
                    <span class="material-symbols-outlined text-4xl mb-4 opacity-50">shield</span>
                    <h3 class="text-xl font-bold mb-3">Conformité Fiduciaire</h3>
                    <p class="text-on-primary-container text-sm leading-relaxed mb-6">Tous les paiements saisis sont tracés selon la norme comptable en vigueur. Veillez à bien vérifier le libellé du virement.</p>
                    <ul class="space-y-3 text-xs">
                        <li class="flex items-center gap-2">
                            <span class="material-symbols-outlined text-[14px]">check_circle</span>
                            Lettrage automatique
                        </li>
                        <li class="flex items-center gap-2">
                            <span class="material-symbols-outlined text-[14px]">check_circle</span>
                            Exportation SQL 'paiement'
                        </li>
                        <li class="flex items-center gap-2">
                            <span class="material-symbols-outlined text-[14px]">check_circle</span>
                            Notification au copropriétaire
                        </li>
                    </ul>
                </div>
                <!-- Summary / Last Payments -->
                <div class="bg-surface-container-low p-6 rounded-xl border border-outline-variant/10">
                    <h3 class="text-xs font-black text-primary uppercase tracking-[0.2em] mb-6">Derniers Encaissements</h3>
                    <div class="space-y-4">
                        <div class="flex items-center justify-between group">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded bg-white flex items-center justify-center text-primary-container shadow-sm">
                                    <span class="material-symbols-outlined">account_balance</span>
                                </div>
                                <div>
                                    <div class="text-sm font-bold text-on-surface">M. Bernard</div>
                                    <div class="text-[10px] text-on-surface-variant font-medium">Il y a 2h • Virement</div>
                                </div>
                            </div>
                            <div class="text-sm font-bold text-primary">450.00€</div>
                        </div>
                        <div class="flex items-center justify-between group">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded bg-white flex items-center justify-center text-primary-container shadow-sm">
                                    <span class="material-symbols-outlined">payments</span>
                                </div>
                                <div>
                                    <div class="text-sm font-bold text-on-surface">Mme Laroche</div>
                                    <div class="text-[10px] text-on-surface-variant font-medium">Il y a 5h • Chèque</div>
                                </div>
                            </div>
                            <div class="text-sm font-bold text-primary">1 230.50€</div>
                        </div>
                    </div>
                    <button class="w-full mt-8 py-3 text-[10px] font-black uppercase tracking-widest text-primary border border-primary/10 rounded-md hover:bg-primary/5 transition-all">Consulter l'historique</button>
                </div>
                <!-- Visual Accent Card -->
                <div class="relative h-48 rounded-xl overflow-hidden shadow-lg group">
                    <img class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110" data-alt="modern glass and concrete architectural facade with clean lines and blue sky reflecting in windows, symbolizing real estate and wealth" src="https://lh3.googleusercontent.com/aida-public/AB6AXuBFUSBOncrXqJ9pBtXCKPaPuqWJxgg9CnEiAhPa5qa-2dplXKJdgm24v7g14-hHGyomt00TMXFOrdDmd1_zxoxZsZ5mQagkdvuRYfxImdBYIAghxQi4Crit3yF-e8ukSTeinkIN9lnXQGyukjHy4BRr3LMRyGA1xgRrwUTLCj2riqVXgX9vNEpOhQyPZovKAic8KQLeAqc3fKuGzcx1GpW_4MkqEUWTYT4JgbOyB4WTfg3Zfjdg0_Lc5i3oMXpmugO5i-bAL0k9IqAc"/>
                    <div class="absolute inset-0 bg-gradient-to-t from-[#001d47]/80 to-transparent p-6 flex flex-col justify-end">
                        <div class="text-white text-xs font-bold uppercase tracking-widest">Patrimoine Actif</div>
                        <div class="text-white/70 text-[10px]">Résidence Le Parc • 12 Lots</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>
<?php include __DIR__ . '/../include/footer.php'; ?>



