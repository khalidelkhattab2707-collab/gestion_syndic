<?php $title = 'Nouvelle Résidence'; include __DIR__ . '/../include/header.php'; ?>
<?php include __DIR__ . '/../include/sidebar.php'; ?>

<main class="md:ml-72 pt-16 md:pt-8 min-h-screen bg-surface py-12 px-4 sm:px-6 lg:px-12 transition-all duration-300">
    <div class="mx-auto max-w-4xl">
        <?php if (isset($_GET['success'])): ?>
            <div class="mb-8 p-4 bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-2xl flex items-center gap-3 animate-in fade-in slide-in-from-top-4 duration-500">
                <span class="material-symbols-outlined text-emerald-500">check_circle</span>
                <span class="text-sm font-bold">La résidence a été créée avec succès.</span>
            </div>
        <?php endif; ?>

        <?php if (isset($_GET['error'])): ?>
            <div class="mb-8 p-4 bg-error-container/30 border border-error/20 text-error rounded-2xl flex items-center gap-3 animate-in fade-in slide-in-from-top-4 duration-500">
                <span class="material-symbols-outlined text-error">error</span>
                <span class="text-sm font-bold">Une erreur est survenue lors de la création de la résidence.</span>
            </div>
        <?php endif; ?>

        <div class="mb-8 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="text-xs uppercase tracking-[0.3em] text-on-surface-variant mb-2">Parc immobilier</p>
                <h1 class="text-3xl font-extrabold text-primary">Ajouter une nouvelle résidence</h1>
                <p class="text-sm text-on-surface-variant mt-2">Complétez la fiche pour intégrer une nouvelle résidence dans le système de gestion.</p>
            </div>
            <a href="?url=residence/index" class="inline-flex items-center gap-2 rounded-full bg-primary px-5 py-3 text-sm font-bold text-white shadow-lg shadow-primary/10 hover:bg-primary-container transition-colors">
                <span class="material-symbols-outlined">arrow_back</span>
                Retour à la liste
            </a>
        </div>

        <section class="rounded-3xl border border-outline-variant/10 bg-white p-8 shadow-sm">
            <form action="?url=residence/enregistrer" method="POST" class="space-y-8">
                <div class="grid gap-6 sm:grid-cols-2">
                    <label class="block space-y-2 text-sm text-on-surface-variant">
                        <span>Nom de la résidence</span>
                        <input type="text" name="nom_residence" required class="w-full rounded-2xl border border-outline-variant/20 bg-surface-container-lowest px-4 py-3 text-sm text-on-surface outline-none focus:border-primary focus:ring-2 focus:ring-primary/10" />
                    </label>
                    <label class="block space-y-2 text-sm text-on-surface-variant">
                        <span>Ville</span>
                        <input type="text" name="ville" required class="w-full rounded-2xl border border-outline-variant/20 bg-surface-container-lowest px-4 py-3 text-sm text-on-surface outline-none focus:border-primary focus:ring-2 focus:ring-primary/10" />
                    </label>
                </div>
                <div class="grid gap-6 sm:grid-cols-2">
                    <label class="block space-y-2 text-sm text-on-surface-variant">
                        <span>Nombre d'unités</span>
                        <input type="number" name="unites" min="1" required class="w-full rounded-2xl border border-outline-variant/20 bg-surface-container-lowest px-4 py-3 text-sm text-on-surface outline-none focus:border-primary focus:ring-2 focus:ring-primary/10" />
                    </label>
                    <label class="block space-y-2 text-sm text-on-surface-variant">
                        <span>Année de construction</span>
                        <input type="number" name="annee_construction" min="1900" max="2026" required class="w-full rounded-2xl border border-outline-variant/20 bg-surface-container-lowest px-4 py-3 text-sm text-on-surface outline-none focus:border-primary focus:ring-2 focus:ring-primary/10" />
                    </label>
                </div>
                <label class="block space-y-2 text-sm text-on-surface-variant">
                    <span>Adresse complète</span>
                    <input type="text" name="adresse" required class="w-full rounded-2xl border border-outline-variant/20 bg-surface-container-lowest px-4 py-3 text-sm text-on-surface outline-none focus:border-primary focus:ring-2 focus:ring-primary/10" />
                </label>
                <label class="block space-y-2 text-sm text-on-surface-variant">
                    <span>Description</span>
                    <textarea name="description" rows="4" class="w-full rounded-2xl border border-outline-variant/20 bg-surface-container-lowest px-4 py-3 text-sm text-on-surface outline-none focus:border-primary focus:ring-2 focus:ring-primary/10"></textarea>
                </label>
                <div class="flex justify-end gap-3">
                    <button type="reset" class="rounded-2xl border border-outline-variant/20 px-6 py-3 text-sm font-semibold text-on-surface hover:bg-surface-container transition-all">Effacer</button>
                    <button type="submit" class="rounded-2xl bg-primary px-6 py-3 text-sm font-semibold text-white shadow-lg shadow-primary/20 hover:bg-primary-container transition-colors">Créer la résidence</button>
                </div>
            </form>
        </section>
    </div>
</main>
<?php include __DIR__ . '/../include/footer.php'; ?>