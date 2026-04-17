<?php $title = 'Historique des Paiements'; include __DIR__ . '/../include/header.php'; ?>
<?php include __DIR__ . '/../include/sidebar.php'; ?>

<main class="md:ml-72 pt-16 min-h-screen bg-surface transition-all duration-300">
<div class="p-6 md:p-10 max-w-7xl mx-auto space-y-8">

    <?php if (isset($_GET['deleted'])): ?>
        <div class="p-4 bg-orange-50 border border-orange-200 text-orange-700 rounded-2xl flex items-center gap-3">
            <span class="material-symbols-outlined">delete</span>
            <span class="text-sm font-bold">Paiement supprimé.</span>
        </div>
    <?php endif; ?>

    <!-- Page Header -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-end gap-4">
        <div>
            <p class="text-xs uppercase tracking-[0.3em] text-on-surface-variant mb-1">Finances</p>
            <h1 class="text-3xl font-extrabold tracking-tight text-primary">Historique des Encaissements</h1>
            <p class="text-on-surface-variant text-sm mt-1">Consultez et gérez tous les paiements enregistrés.</p>
        </div>
        <a href="?url=payment/nouveau" class="inline-flex items-center gap-2 px-6 py-3 bg-gradient-to-r from-primary to-primary-container text-white font-bold rounded-xl shadow-lg shadow-primary/20 hover:scale-[1.02] active:scale-95 transition-all text-sm">
            <span class="material-symbols-outlined">add_card</span>
            Saisir un paiement
        </a>
    </div>

    <!-- Stats -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div class="bg-primary p-6 rounded-2xl shadow-xl shadow-primary/20 text-white flex items-center justify-between">
            <div>
                <p class="text-xs font-bold text-on-primary/70 uppercase tracking-widest mb-1">Total Encaissé</p>
                <div class="text-3xl font-black"><?php echo number_format($total ?? 0, 2, ',', ' '); ?> €</div>
            </div>
            <span class="material-symbols-outlined text-5xl opacity-30">account_balance_wallet</span>
        </div>
        <div class="bg-surface-container-lowest p-6 rounded-2xl shadow-sm border border-outline-variant/10">
            <p class="text-xs font-bold text-on-surface-variant uppercase tracking-widest mb-1">Nombre de Paiements</p>
            <div class="text-3xl font-extrabold text-primary"><?php echo $nb ?? 0; ?></div>
        </div>
        <div class="bg-surface-container-lowest p-6 rounded-2xl shadow-sm border border-outline-variant/10">
            <p class="text-xs font-bold text-on-surface-variant uppercase tracking-widest mb-1">Moyenne par paiement</p>
            <div class="text-3xl font-extrabold text-primary">
                <?php echo ($nb > 0) ? number_format(($total / $nb), 2, ',', ' ') . ' €' : '—'; ?>
            </div>
        </div>
    </div>

    <!-- Table -->
    <div class="bg-surface-container-lowest rounded-2xl shadow-sm overflow-hidden border border-outline-variant/10">
        <div class="p-6 border-b border-outline-variant/10 flex justify-between items-center">
            <h2 class="font-bold text-primary">Tous les Paiements</h2>
            <span class="text-xs text-on-surface-variant"><?php echo $nb; ?> enregistrement(s)</span>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-surface-container-high">
                        <th class="px-6 py-4 text-[10px] font-bold uppercase tracking-widest text-on-surface-variant">Copropriétaire</th>
                        <th class="px-6 py-4 text-[10px] font-bold uppercase tracking-widest text-on-surface-variant">Montant</th>
                        <th class="px-6 py-4 text-[10px] font-bold uppercase tracking-widest text-on-surface-variant">Date</th>
                        <th class="px-6 py-4 text-[10px] font-bold uppercase tracking-widest text-on-surface-variant">Mode</th>
                        <th class="px-6 py-4 text-[10px] font-bold uppercase tracking-widest text-on-surface-variant">Période</th>
                        <th class="px-6 py-4 text-right text-[10px] font-bold uppercase tracking-widest text-on-surface-variant">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant/10">
                    <?php if (empty($paiements)): ?>
                        <tr>
                            <td colspan="6" class="px-6 py-16 text-center text-on-surface-variant">
                                <span class="material-symbols-outlined text-5xl mb-3 block opacity-30">payments</span>
                                <p class="font-medium">Aucun paiement enregistré</p>
                                <a href="?url=payment/nouveau" class="mt-4 inline-block text-primary font-bold text-sm hover:underline">+ Saisir le premier paiement</a>
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php
                        $modes = [
                            'virement'   => ['label' => 'Virement', 'icon' => 'account_balance', 'color' => 'bg-blue-100 text-blue-700'],
                            'prelevement'=> ['label' => 'Prélèvement', 'icon' => 'sync_alt', 'color' => 'bg-purple-100 text-purple-700'],
                            'cheque'     => ['label' => 'Chèque', 'icon' => 'receipt', 'color' => 'bg-amber-100 text-amber-700'],
                            'especes'    => ['label' => 'Espèces', 'icon' => 'payments', 'color' => 'bg-emerald-100 text-emerald-700'],
                        ];
                        $mois_noms = ['', 'Janvier', 'Février', 'Mars', 'Avril', 'Mai', 'Juin', 'Juillet', 'Août', 'Septembre', 'Octobre', 'Novembre', 'Décembre'];
                        ?>
                        <?php foreach ($paiements as $p): ?>
                            <?php $mode_info = $modes[$p['mode_reglement']] ?? ['label' => $p['mode_reglement'], 'icon' => 'payments', 'color' => 'bg-slate-100 text-slate-700']; ?>
                            <tr class="hover:bg-surface-container-low transition-colors group">
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        <div class="w-9 h-9 rounded-full bg-primary/10 flex items-center justify-center font-bold text-primary text-xs shrink-0">
                                            <?php echo strtoupper(substr($p['nom'] ?? '?', 0, 1) . substr($p['prenom'] ?? '', 0, 1)); ?>
                                        </div>
                                        <div class="text-sm font-bold text-on-surface"><?php echo htmlspecialchars($p['copro_nom']); ?></div>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="text-sm font-black text-primary"><?php echo number_format($p['montant'], 2, ',', ' '); ?> €</div>
                                </td>
                                <td class="px-6 py-4 text-sm text-on-surface-variant">
                                    <?php echo date('d/m/Y', strtotime($p['date_paiement'])); ?>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-bold <?php echo $mode_info['color']; ?>">
                                        <span class="material-symbols-outlined text-xs"><?php echo $mode_info['icon']; ?></span>
                                        <?php echo $mode_info['label']; ?>
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-sm text-on-surface-variant">
                                    <?php echo ($mois_noms[$p['mois']] ?? $p['mois']) . ' ' . $p['annee']; ?>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <div class="flex items-center justify-end gap-1 opacity-0 group-hover:opacity-100 transition-opacity">
                                        <a href="?url=payment/supprimer&id=<?php echo $p['id']; ?>" onclick="return confirm('Supprimer ce paiement ?')" class="p-2 text-on-surface-variant hover:text-error transition-colors" title="Supprimer">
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