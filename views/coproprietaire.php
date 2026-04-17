<?php $title = 'Gestion des Copropriétaires'; include __DIR__ . '/../include/header.php'; ?>
<?php include __DIR__ . '/../include/sidebar.php'; ?>

<main class="md:ml-72 pt-16 min-h-screen bg-surface transition-all duration-300">
<div class="p-6 md:p-10 max-w-7xl mx-auto space-y-8">

    <?php if (isset($_GET['success'])): ?>
        <div class="p-4 bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-2xl flex items-center gap-3">
            <span class="material-symbols-outlined text-emerald-500">check_circle</span>
            <span class="text-sm font-bold">Copropriétaire ajouté avec succès.</span>
        </div>
    <?php elseif (isset($_GET['deleted'])): ?>
        <div class="p-4 bg-orange-50 border border-orange-200 text-orange-700 rounded-2xl flex items-center gap-3">
            <span class="material-symbols-outlined">delete</span>
            <span class="text-sm font-bold">Copropriétaire supprimé.</span>
        </div>
    <?php endif; ?>

    <!-- Page Header -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-end gap-4">
        <div>
            <p class="text-xs uppercase tracking-[0.3em] text-on-surface-variant mb-1">Copropriété</p>
            <h1 class="text-3xl font-extrabold tracking-tight text-primary">Gestion des Copropriétaires</h1>
            <p class="text-on-surface-variant text-sm mt-1">Gérez la base de données de vos résidents et leurs informations de lot.</p>
        </div>
        <a href="?url=coproprietaire/nouveau" class="inline-flex items-center gap-2 px-6 py-3 bg-gradient-to-r from-primary to-primary-container text-white font-bold rounded-xl shadow-lg shadow-primary/20 hover:scale-[1.02] active:scale-95 transition-all text-sm">
            <span class="material-symbols-outlined">person_add</span>
            Ajouter un copropriétaire
        </a>
    </div>

    <!-- Stats -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        <div class="col-span-2 bg-primary p-6 rounded-xl shadow-md flex items-center justify-between">
            <div>
                <p class="text-xs font-bold text-on-primary/70 uppercase tracking-widest mb-1">Total Copropriétaires</p>
                <div class="text-4xl font-black text-white"><?php echo $total; ?></div>
            </div>
            <div class="w-14 h-14 bg-white/10 rounded-full flex items-center justify-center">
                <span class="material-symbols-outlined text-3xl text-white">groups</span>
            </div>
        </div>
        <div class="bg-surface-container-lowest p-6 rounded-xl shadow-sm border border-outline-variant/10">
            <p class="text-xs font-bold text-on-surface-variant uppercase tracking-widest mb-1">Résidences</p>
            <div class="text-3xl font-extrabold text-primary"><?php echo count($residences); ?></div>
        </div>
        <div class="bg-surface-container-lowest p-6 rounded-xl shadow-sm border border-outline-variant/10">
            <p class="text-xs font-bold text-on-surface-variant uppercase tracking-widest mb-1">Avec email</p>
            <div class="text-3xl font-extrabold text-primary"><?php echo count(array_filter(array_column($coproprietaires, 'email'))); ?></div>
        </div>
    </div>

    <!-- Filter by Residence -->
    <?php if (!empty($residences)): ?>
    <div class="bg-surface-container-lowest p-4 rounded-xl border border-outline-variant/10 flex flex-wrap items-center gap-3">
        <span class="text-xs font-bold uppercase tracking-widest text-on-surface-variant">Filtrer :</span>
        <a href="?url=coproprietaire/index" class="px-4 py-1.5 rounded-lg text-xs font-bold <?php echo !isset($_GET['res']) ? 'bg-primary text-white' : 'bg-surface-container text-on-surface-variant hover:bg-surface-container-high'; ?> transition-colors">Tous</a>
        <?php foreach ($residences as $res): ?>
            <a href="?url=coproprietaire/index&res=<?php echo $res['id']; ?>" class="px-4 py-1.5 rounded-lg text-xs font-bold <?php echo (isset($_GET['res']) && $_GET['res'] == $res['id']) ? 'bg-primary text-white' : 'bg-surface-container text-on-surface-variant hover:bg-surface-container-high'; ?> transition-colors">
                <?php echo htmlspecialchars($res['nom']); ?>
            </a>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>

    <!-- Table -->
    <div class="bg-surface-container-lowest rounded-2xl shadow-sm overflow-hidden border border-outline-variant/10">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-surface-container-high">
                        <th class="px-6 py-4 text-[10px] font-bold uppercase tracking-widest text-on-surface-variant">Copropriétaire</th>
                        <th class="px-6 py-4 text-[10px] font-bold uppercase tracking-widest text-on-surface-variant">Contact</th>
                        <th class="px-6 py-4 text-[10px] font-bold uppercase tracking-widest text-on-surface-variant">Lot / Appt.</th>
                        <th class="px-6 py-4 text-[10px] font-bold uppercase tracking-widest text-on-surface-variant">Résidence</th>
                        <th class="px-6 py-4 text-[10px] font-bold uppercase tracking-widest text-on-surface-variant">Superficie</th>
                        <th class="px-6 py-4 text-right text-[10px] font-bold uppercase tracking-widest text-on-surface-variant">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant/10">
                    <?php
                    $filtered = $coproprietaires;
                    if (isset($_GET['res']) && is_numeric($_GET['res'])) {
                        $filtered = array_filter($coproprietaires, fn($c) => $c['residence_id'] == $_GET['res']);
                    }
                    ?>
                    <?php if (empty($filtered)): ?>
                        <tr>
                            <td colspan="6" class="px-6 py-16 text-center text-on-surface-variant">
                                <span class="material-symbols-outlined text-5xl mb-3 block opacity-30">groups</span>
                                <p class="font-medium">Aucun copropriétaire enregistré</p>
                                <a href="?url=coproprietaire/nouveau" class="mt-4 inline-block text-primary font-bold text-sm hover:underline">+ Ajouter le premier copropriétaire</a>
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($filtered as $copro): ?>
                            <?php
                            $initials = strtoupper(substr($copro['nom'], 0, 1) . substr($copro['prenom'] ?? '', 0, 1));
                            ?>
                            <tr class="hover:bg-surface-container-low transition-colors group">
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 rounded-full bg-primary/10 flex items-center justify-center font-bold text-primary text-sm shrink-0">
                                            <?php echo $initials; ?>
                                        </div>
                                        <div>
                                            <div class="text-sm font-bold text-on-surface"><?php echo htmlspecialchars($copro['nom'] . ' ' . ($copro['prenom'] ?? '')); ?></div>
                                            <div class="text-[10px] text-on-surface-variant"><?php echo htmlspecialchars($copro['type_bien'] ?? 'appartement'); ?></div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="text-sm text-on-surface"><?php echo htmlspecialchars($copro['email'] ?? '—'); ?></div>
                                    <div class="text-xs text-on-surface-variant"><?php echo htmlspecialchars($copro['telephone'] ?? '—'); ?></div>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="text-sm font-bold text-primary"><?php echo htmlspecialchars($copro['numero_appartement'] ?? '—'); ?></div>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="text-sm text-on-surface-variant"><?php echo htmlspecialchars($copro['residence_nom'] ?? '—'); ?></div>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="text-sm font-bold text-on-surface"><?php echo $copro['superficie'] ? $copro['superficie'] . ' m²' : '—'; ?></div>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <div class="flex items-center justify-end gap-1 opacity-0 group-hover:opacity-100 transition-opacity">
                                        <a href="?url=payment/nouveau" class="p-2 text-on-surface-variant hover:text-primary transition-colors" title="Saisir un paiement">
                                            <span class="material-symbols-outlined text-lg">payments</span>
                                        </a>
                                        <a href="?url=coproprietaire/supprimer&id=<?php echo $copro['id']; ?>" onclick="return confirm('Confirmer la suppression ?')" class="p-2 text-on-surface-variant hover:text-error transition-colors" title="Supprimer">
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
        <div class="px-6 py-4 border-t border-outline-variant/10 text-xs text-on-surface-variant">
            Affichage de <?php echo count($filtered ?? $coproprietaires); ?> sur <?php echo $total; ?> copropriétaire(s)
        </div>
    </div>

</div>
</main>

<?php include __DIR__ . '/../include/footer.php'; ?>
