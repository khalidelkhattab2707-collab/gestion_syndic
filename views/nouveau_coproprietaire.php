<?php $title = 'Nouveau Copropriétaire'; include __DIR__ . '/../include/header.php'; ?>
<?php 
include __DIR__ . '/../include/sidebar.php'; 
require_once __DIR__ . '/../models/Residence.php';
$resModel = new Residence();
$residences = $resModel->getAll();
?>

<main class="md:ml-72 pt-16 md:pt-8 min-h-screen bg-surface py-12 px-4 sm:px-6 lg:px-12 transition-all duration-300">
    <div class="mx-auto max-w-4xl">
        <?php if (isset($_GET['success'])): ?>
            <div class="mb-8 p-4 bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-2xl flex items-center gap-3 animate-in fade-in slide-in-from-top-4 duration-500">
                <span class="material-symbols-outlined text-emerald-500">check_circle</span>
                <span class="text-sm font-bold">Le copropriétaire a été ajouté avec succès.</span>
            </div>
        <?php endif; ?>

        <?php if (isset($_GET['error'])): ?>
            <div class="mb-8 p-4 bg-error-container/30 border border-error/20 text-error rounded-2xl flex items-center gap-3 animate-in fade-in slide-in-from-top-4 duration-500">
                <span class="material-symbols-outlined text-error">error</span>
                <span class="text-sm font-bold">Une erreur est survenue lors de l'ajout du copropriétaire.</span>
            </div>
        <?php endif; ?>

        <div class="mb-8 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="text-xs uppercase tracking-[0.3em] text-on-surface-variant mb-2">Copropriété</p>
                <h1 class="text-3xl font-extrabold text-primary">Ajouter un nouveau copropriétaire</h1>
                <p class="text-sm text-on-surface-variant mt-2">Saisissez les informations du propriétaire, le lot et les coordonnées pour la gestion du syndic.</p>
            </div>
            <a href="?url=coproprietaire/index" class="inline-flex items-center gap-2 rounded-full bg-primary px-5 py-3 text-sm font-bold text-white shadow-lg shadow-primary/10 hover:bg-primary-container transition-colors">
                <span class="material-symbols-outlined">arrow_back</span>
                Retour à la liste
            </a>
        </div>

        <section class="rounded-3xl border border-outline-variant/10 bg-white p-8 shadow-sm">
            <form action="?url=coproprietaire/enregistrer" method="POST" class="space-y-8">
                <div class="grid gap-6 sm:grid-cols-2">
                    <label class="block space-y-2 text-sm text-on-surface-variant">
                        <span>Nom complet</span>
                        <input type="text" name="nom" required class="w-full rounded-2xl border border-outline-variant/20 bg-surface-container-lowest px-4 py-3 text-sm text-on-surface outline-none focus:border-primary focus:ring-2 focus:ring-primary/10" />
                    </label>
                    <label class="block space-y-2 text-sm text-on-surface-variant">
                        <span>Email</span>
                        <input type="email" name="email" required class="w-full rounded-2xl border border-outline-variant/20 bg-surface-container-lowest px-4 py-3 text-sm text-on-surface outline-none focus:border-primary focus:ring-2 focus:ring-primary/10" />
                    </label>
                    <label class="block space-y-2 text-sm text-on-surface-variant">
                        <span>Téléphone</span>
                        <input type="tel" name="telephone" required class="w-full rounded-2xl border border-outline-variant/20 bg-surface-container-lowest px-4 py-3 text-sm text-on-surface outline-none focus:border-primary focus:ring-2 focus:ring-primary/10" />
                    </label>
                    <label class="block space-y-2 text-sm text-on-surface-variant">
                        <span>Référence du lot</span>
                        <input type="text" name="lot_reference" required class="w-full rounded-2xl border border-outline-variant/20 bg-surface-container-lowest px-4 py-3 text-sm text-on-surface outline-none focus:border-primary focus:ring-2 focus:ring-primary/10" />
                    </label>
                </div>

                <div class="grid gap-6 sm:grid-cols-2">
                    <label class="block space-y-2 text-sm text-on-surface-variant">
                        <span>Résidence</span>
                        <select name="residence" required class="w-full rounded-2xl border border-outline-variant/20 bg-surface-container-lowest px-4 py-3 text-sm text-on-surface outline-none focus:border-primary focus:ring-2 focus:ring-primary/10">
                            <option value="">Sélectionner...</option>
                            <?php foreach ($residences as $res): ?>
                                <option value="<?php echo $res['id']; ?>"><?php echo htmlspecialchars($res['nom']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </label>
                    <label class="block space-y-2 text-sm text-on-surface-variant">
                        <span>Superficie</span>
                        <input type="text" name="surface" class="w-full rounded-2xl border border-outline-variant/20 bg-surface-container-lowest px-4 py-3 text-sm text-on-surface outline-none focus:border-primary focus:ring-2 focus:ring-primary/10" placeholder="Ex: 84 m²" />
                    </label>
                </div>

                <div class="grid gap-6 sm:grid-cols-2">
                    <label class="block space-y-2 text-sm text-on-surface-variant">
                        <span>Type de lot</span>
                        <select name="type_lot" class="w-full rounded-2xl border border-outline-variant/20 bg-surface-container-lowest px-4 py-3 text-sm text-on-surface outline-none focus:border-primary focus:ring-2 focus:ring-primary/10">
                            <option value="">Sélectionner...</option>
                            <option value="f1">F1</option>
                            <option value="f2">F2</option>
                            <option value="f3">F3</option>
                            <option value="f4">F4</option>
                        </select>
                    </label>
                    <label class="block space-y-2 text-sm text-on-surface-variant">
                        <span>Statut du lot</span>
                        <select name="statut_lot" class="w-full rounded-2xl border border-outline-variant/20 bg-surface-container-lowest px-4 py-3 text-sm text-on-surface outline-none focus:border-primary focus:ring-2 focus:ring-primary/10">
                            <option value="occupé">Occupé</option>
                            <option value="vacant">Vacant</option>
                        </select>
                    </label>
                </div>

                <div class="flex justify-end gap-3">
                    <button type="reset" class="rounded-2xl border border-outline-variant/20 px-6 py-3 text-sm font-semibold text-on-surface hover:bg-surface-container transition-all">Effacer</button>
                    <button type="submit" class="rounded-2xl bg-primary px-6 py-3 text-sm font-semibold text-white shadow-lg shadow-primary/20 hover:bg-primary-container transition-colors">Valider</button>
                </div>
            </form>
        </section>
    </div>
</main>
<?php include __DIR__ . '/../include/footer.php'; ?>