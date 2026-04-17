<?php $title = 'Détails de la Résidence'; include __DIR__ . '/../include/header.php'; ?>
<main class="min-h-screen bg-surface py-12 px-4 sm:px-6 lg:px-12">
    <div class="mx-auto max-w-6xl">
        <div class="mb-8 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="text-xs uppercase tracking-[0.3em] text-on-surface-variant mb-2">Fiche Résidence</p>
                <h1 class="text-3xl font-extrabold text-primary">Résidence Les Jardins d'Émeraude</h1>
                <p class="text-sm text-on-surface-variant mt-2">Vue détaillée de la résidence, des unités, du gestionnaire et des interventions en cours.</p>
            </div>
            <a href="?url=residence/index" class="inline-flex items-center gap-2 rounded-full bg-primary px-5 py-3 text-sm font-bold text-white shadow-lg shadow-primary/10 hover:bg-primary-container transition-colors">
                <span class="material-symbols-outlined">arrow_back</span>
                Retour à la liste
            </a>
        </div>

        <div class="grid gap-6 lg:grid-cols-3">
            <div class="space-y-6 lg:col-span-2">
                <section class="rounded-3xl border border-outline-variant/10 bg-surface-container-lowest p-8 shadow-sm">
                    <div class="flex items-center justify-between gap-4 mb-8">
                        <div>
                            <h2 class="text-xl font-bold text-on-surface">Informations Générales</h2>
                            <p class="text-sm text-on-surface-variant">Adresse, statut, gestionnaire et description.</p>
                        </div>
                        <span class="inline-flex items-center rounded-full bg-primary/10 px-4 py-2 text-xs font-semibold text-primary">Actif</span>
                    </div>

                    <div class="grid gap-6 sm:grid-cols-2">
                        <div>
                            <p class="text-xs uppercase tracking-[0.3em] text-on-surface-variant mb-2">Adresse</p>
                            <p class="text-sm font-medium text-on-surface">12 Avenue des Champs, 75008 Paris</p>
                        </div>
                        <div>
                            <p class="text-xs uppercase tracking-[0.3em] text-on-surface-variant mb-2">Gestionnaire</p>
                            <p class="text-sm font-medium text-on-surface">Marc Lefebvre</p>
                        </div>
                        <div>
                            <p class="text-xs uppercase tracking-[0.3em] text-on-surface-variant mb-2">Nombre d'unités</p>
                            <p class="text-sm font-medium text-on-surface">124</p>
                        </div>
                        <div>
                            <p class="text-xs uppercase tracking-[0.3em] text-on-surface-variant mb-2">Dernière mise à jour</p>
                            <p class="text-sm font-medium text-on-surface">14 avril 2026</p>
                        </div>
                    </div>
                </section>

                <section class="rounded-3xl border border-outline-variant/10 bg-white p-8 shadow-sm">
                    <h2 class="text-xl font-bold mb-5">Description de la Résidence</h2>
                    <p class="text-sm leading-7 text-on-surface-variant">Cette résidence bénéficie d'une situation premium au coeur de Paris, avec un parc de 124 appartements et des espaces communs entièrement rénovés. La gestion inclut le suivi des interventions techniques, la facturation des charges et la communication avec les copropriétaires.</p>
                </section>

                <section class="rounded-3xl border border-outline-variant/10 bg-surface-container-lowest p-8 shadow-sm">
                    <h2 class="text-xl font-bold mb-5">Mise à jour rapide</h2>
                    <form action="#" method="post" class="space-y-6">
                        <div class="grid gap-6 sm:grid-cols-2">
                            <label class="block space-y-2 text-sm text-on-surface-variant">
                                <span>Gestionnaire</span>
                                <input name="gestionnaire" type="text" value="Marc Lefebvre" class="w-full rounded-2xl border border-outline-variant/20 bg-white px-4 py-3 text-sm text-on-surface outline-none focus:border-primary focus:ring-2 focus:ring-primary/10" />
                            </label>
                            <label class="block space-y-2 text-sm text-on-surface-variant">
                                <span>Statut</span>
                                <select name="statut" class="w-full rounded-2xl border border-outline-variant/20 bg-white px-4 py-3 text-sm text-on-surface outline-none focus:border-primary focus:ring-2 focus:ring-primary/10">
                                    <option>Actif</option>
                                    <option>Maintenance</option>
                                    <option>Fermé</option>
                                </select>
                            </label>
                        </div>
                        <label class="block space-y-2 text-sm text-on-surface-variant">
                            <span>Description courte</span>
                            <textarea name="description" rows="4" class="w-full rounded-2xl border border-outline-variant/20 bg-white px-4 py-3 text-sm text-on-surface outline-none focus:border-primary focus:ring-2 focus:ring-primary/10">Résidence de standing en cœur de ville, dédiée à la gestion patrimoniale et aux copropriétaires exigeants.</textarea>
                        </label>
                        <div class="flex justify-end gap-3">
                            <button type="reset" class="rounded-2xl border border-outline-variant/20 px-5 py-3 text-sm font-semibold text-on-surface hover:bg-surface-container">Réinitialiser</button>
                            <button type="submit" class="rounded-2xl bg-primary px-5 py-3 text-sm font-semibold text-white shadow-lg shadow-primary/20 hover:bg-primary-container transition-colors">Enregistrer</button>
                        </div>
                    </form>
                </section>
            </div>

            <aside class="space-y-6">
                <div class="rounded-3xl border border-outline-variant/10 bg-surface-container-lowest p-6 shadow-sm">
                    <h3 class="text-sm uppercase tracking-[0.3em] text-on-surface-variant mb-4">Statistiques</h3>
                    <div class="space-y-4 text-sm">
                        <div class="flex items-center justify-between">
                            <span>Occupancy</span>
                            <strong class="text-primary">98%</strong>
                        </div>
                        <div class="flex items-center justify-between">
                            <span>Interventions actives</span>
                            <strong class="text-primary">18</strong>
                        </div>
                        <div class="flex items-center justify-between">
                            <span>Charges mensuelles</span>
                            <strong class="text-primary">42 800 €</strong>
                        </div>
                        <div class="flex items-center justify-between">
                            <span>Prochains rendez-vous</span>
                            <strong class="text-primary">3</strong>
                        </div>
                    </div>
                </div>

                <div class="rounded-3xl border border-outline-variant/10 bg-white p-6 shadow-sm">
                    <h3 class="text-sm uppercase tracking-[0.3em] text-on-surface-variant mb-4">Actions rapides</h3>
                    <div class="space-y-3">
                        <a href="?url=payment/nouveau" class="block rounded-2xl bg-primary px-4 py-3 text-sm font-semibold text-white hover:bg-primary-container transition-colors">Enregistrer un paiement</a>
                        <a href="?url=intervention/index" class="block rounded-2xl border border-outline-variant/20 px-4 py-3 text-sm font-semibold text-on-surface hover:bg-surface-container transition-colors">Planifier une intervention</a>
                    </div>
                </div>
            </aside>
        </div>
    </div>
</main>
<?php include __DIR__ . '/../include/footer.php'; ?>