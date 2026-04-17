<?php $title = 'Interventions'; include __DIR__ . '/../include/header.php'; ?>
<main class="min-h-screen bg-surface py-12 px-4 sm:px-6 lg:px-12">
    <div class="mx-auto max-w-6xl">
        <div class="mb-8 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="text-xs uppercase tracking-[0.3em] text-on-surface-variant mb-2">Maintenance</p>
                <h1 class="text-3xl font-extrabold text-primary">Interventions programmées</h1>
                <p class="text-sm text-on-surface-variant mt-2">Affichez les interventions techniques planifiées et créez de nouvelles demandes d'intervention.</p>
            </div>
            <a href="?url=intervention/index" class="inline-flex items-center gap-2 rounded-full bg-primary px-5 py-3 text-sm font-bold text-white shadow-lg shadow-primary/10 hover:bg-primary-container transition-colors">
                <span class="material-symbols-outlined">add</span>
                Nouvelle intervention
            </a>
        </div>

        <section class="rounded-3xl border border-outline-variant/10 bg-white p-8 shadow-sm">
            <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between mb-6">
                <div>
                    <h2 class="text-xl font-bold text-on-surface">Liste des interventions</h2>
                    <p class="text-sm text-on-surface-variant">Suivi des interventions sur les résidences et les lots.</p>
                </div>
                <input class="rounded-2xl border border-outline-variant/20 bg-surface-container-lowest px-4 py-3 text-sm text-on-surface outline-none focus:border-primary focus:ring-2 focus:ring-primary/10" placeholder="Rechercher une intervention" type="search" />
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-sm">
                    <thead>
                        <tr class="bg-surface-container-high">
                            <th class="px-5 py-4 uppercase tracking-[0.2em] text-on-surface-variant text-xs">Résidence</th>
                            <th class="px-5 py-4 uppercase tracking-[0.2em] text-on-surface-variant text-xs">Lot</th>
                            <th class="px-5 py-4 uppercase tracking-[0.2em] text-on-surface-variant text-xs">Type</th>
                            <th class="px-5 py-4 uppercase tracking-[0.2em] text-on-surface-variant text-xs">Statut</th>
                            <th class="px-5 py-4 uppercase tracking-[0.2em] text-on-surface-variant text-xs">Date prévue</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-surface-container">
                        <tr>
                            <td class="px-5 py-4">Les Jardins d'Émeraude</td>
                            <td class="px-5 py-4">402</td>
                            <td class="px-5 py-4">Plomberie</td>
                            <td class="px-5 py-4"><span class="inline-flex rounded-full bg-secondary-container px-3 py-1 text-[10px] font-semibold uppercase tracking-[0.2em] text-on-secondary-container">Planifié</span></td>
                            <td class="px-5 py-4">18 avril 2026</td>
                        </tr>
                        <tr class="bg-surface-container-lowest">
                            <td class="px-5 py-4">Villa des Glycines</td>
                            <td class="px-5 py-4">105</td>
                            <td class="px-5 py-4">Électricité</td>
                            <td class="px-5 py-4"><span class="inline-flex rounded-full bg-tertiary-container px-3 py-1 text-[10px] font-semibold uppercase tracking-[0.2em] text-on-tertiary-container">En cours</span></td>
                            <td class="px-5 py-4">19 avril 2026</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </section>
    </div>
</main>
<?php include __DIR__ . '/../include/footer.php'; ?>