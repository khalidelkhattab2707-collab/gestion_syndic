<?php $title = 'Gestion des Résidences'; include __DIR__ . '/../include/header.php'; ?>
<?php include __DIR__ . '/../include/sidebar.php'; ?>

<main class="md:ml-72 pt-16 min-h-screen bg-surface transition-all duration-300">
<div class="p-6 md:p-10 max-w-7xl mx-auto space-y-8">

    <?php if (isset($_GET['success'])): ?>
        <div class="p-4 bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-2xl flex items-center gap-3">
            <span class="material-symbols-outlined text-emerald-500">check_circle</span>
            <span class="text-sm font-bold">Résidence créée avec succès.</span>
        </div>
    <?php elseif (isset($_GET['deleted'])): ?>
        <div class="p-4 bg-orange-50 border border-orange-200 text-orange-700 rounded-2xl flex items-center gap-3">
            <span class="material-symbols-outlined">delete</span>
            <span class="text-sm font-bold">Résidence supprimée.</span>
        </div>
    <?php endif; ?>

    <!-- Page Header -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-end gap-4">
        <div>
            <p class="text-xs uppercase tracking-[0.3em] text-on-surface-variant mb-1">Parc Immobilier</p>
            <h1 class="text-3xl font-extrabold tracking-tight text-primary">Gestion des Résidences</h1>
            <p class="text-on-surface-variant text-sm mt-1">Visualisez et administrez l'ensemble de votre parc immobilier.</p>
        </div>
        <a href="?url=residence/nouveau" class="inline-flex items-center gap-2 px-6 py-3 bg-gradient-to-r from-primary to-primary-container text-white font-bold rounded-xl shadow-lg shadow-primary/20 hover:scale-[1.02] active:scale-95 transition-all text-sm">
            <span class="material-symbols-outlined">add_business</span>
            Ajouter une résidence
        </a>
    </div>

    <!-- Stats Bar -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        <div class="bg-surface-container-lowest p-6 rounded-xl shadow-sm border border-outline-variant/10">
            <p class="text-xs font-bold text-on-surface-variant uppercase tracking-widest mb-1">Total Résidences</p>
            <div class="text-3xl font-extrabold text-primary"><?php echo $total_residences; ?></div>
        </div>
        <div class="bg-surface-container-lowest p-6 rounded-xl shadow-sm border border-outline-variant/10">
            <p class="text-xs font-bold text-on-surface-variant uppercase tracking-widest mb-1">Unités Totales</p>
            <div class="text-3xl font-extrabold text-primary"><?php echo array_sum(array_column($residences, 'nombre_unites')) ?: '—'; ?></div>
        </div>
        <div class="bg-surface-container-lowest p-6 rounded-xl shadow-sm border border-outline-variant/10">
            <p class="text-xs font-bold text-on-surface-variant uppercase tracking-widest mb-1">Villes couvertes</p>
            <div class="text-3xl font-extrabold text-primary"><?php echo count(array_unique(array_filter(array_column($residences, 'ville')))) ?: '—'; ?></div>
        </div>
        <div class="bg-primary p-6 rounded-xl shadow-sm">
            <p class="text-xs font-bold text-on-primary/70 uppercase tracking-widest mb-1">Dernière ajoutée</p>
            <div class="text-sm font-extrabold text-white"><?php echo !empty($residences) ? htmlspecialchars($residences[0]['nom']) : '—'; ?></div>
        </div>
    </div>

    <!-- Table -->
    <div class="bg-surface-container-lowest rounded-2xl shadow-sm overflow-hidden border border-outline-variant/10">
        <div class="p-6 border-b border-outline-variant/10 flex justify-between items-center">
            <h2 class="font-bold text-primary">Liste des Résidences</h2>
            <span class="text-xs text-on-surface-variant"><?php echo $total_residences; ?> résidence(s)</span>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-surface-container-high">
                        <th class="px-6 py-4 text-[10px] font-bold uppercase tracking-widest text-on-surface-variant">Résidence</th>
                        <th class="px-6 py-4 text-[10px] font-bold uppercase tracking-widest text-on-surface-variant">Adresse</th>
                        <th class="px-6 py-4 text-[10px] font-bold uppercase tracking-widest text-on-surface-variant">Ville</th>
                        <th class="px-6 py-4 text-[10px] font-bold uppercase tracking-widest text-on-surface-variant">Unités</th>
                        <th class="px-6 py-4 text-[10px] font-bold uppercase tracking-widest text-on-surface-variant">Année</th>
                        <th class="px-6 py-4 text-right text-[10px] font-bold uppercase tracking-widest text-on-surface-variant">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant/10">
                    <?php if (empty($residences)): ?>
                        <tr>
                            <td colspan="6" class="px-6 py-16 text-center text-on-surface-variant">
                                <span class="material-symbols-outlined text-5xl mb-3 block opacity-30">apartment</span>
                                <p class="font-medium">Aucune résidence enregistrée</p>
                                <a href="?url=residence/nouveau" class="mt-4 inline-block text-primary font-bold text-sm hover:underline">+ Ajouter la première résidence</a>
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($residences as $res): ?>
                            <tr class="hover:bg-surface-container-low transition-colors group">
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        <div class="w-9 h-9 rounded-lg bg-primary/10 flex items-center justify-center text-primary shrink-0">
                                            <span class="material-symbols-outlined text-lg">apartment</span>
                                        </div>
                                        <div>
                                            <p class="font-bold text-on-surface text-sm"><?php echo htmlspecialchars($res['nom']); ?></p>
                                            <p class="text-[10px] text-on-surface-variant">Ajoutée le <?php echo date('d/m/Y', strtotime($res['created_at'])); ?></p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-sm text-on-surface-variant"><?php echo htmlspecialchars($res['adresse'] ?? '—'); ?></td>
                                <td class="px-6 py-4 text-sm font-medium text-on-surface"><?php echo htmlspecialchars($res['ville'] ?? '—'); ?></td>
                                <td class="px-6 py-4">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-secondary-container text-on-secondary-container">
                                        <?php echo $res['nombre_unites'] ?? '—'; ?>
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-sm text-on-surface-variant"><?php echo $res['annee_construction'] ?? '—'; ?></td>
                                <td class="px-6 py-4 text-right">
                                    <div class="flex items-center justify-end gap-1 opacity-0 group-hover:opacity-100 transition-opacity">
                                        <a href="?url=residence/details&id=<?php echo $res['id']; ?>" class="p-2 text-on-surface-variant hover:text-primary transition-colors" title="Détails">
                                            <span class="material-symbols-outlined text-lg">visibility</span>
                                        </a>
                                        <a href="?url=residence/supprimer&id=<?php echo $res['id']; ?>" onclick="return confirm('Confirmer la suppression de cette résidence ?')" class="p-2 text-on-surface-variant hover:text-error transition-colors" title="Supprimer">
                                            <span class="material-symbols-outlined text-lg">delete</span>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

</div>
</main>

<?php include __DIR__ . '/../include/footer.php'; ?>
