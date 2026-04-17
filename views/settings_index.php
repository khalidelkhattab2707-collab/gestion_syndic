<?php $title = 'Paramètres'; include __DIR__ . '/../include/header.php'; ?>
<main class="min-h-screen bg-surface py-12 px-4 sm:px-6 lg:px-12">
    <div class="mx-auto max-w-5xl">
        <div class="mb-8 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="text-xs uppercase tracking-[0.3em] text-on-surface-variant mb-2">Configuration</p>
                <h1 class="text-3xl font-extrabold text-primary">Paramètres du portail</h1>
                <p class="text-sm text-on-surface-variant mt-2">Mettez à jour les paramètres généraux du gestionnaire.</p>
            </div>
        </div>

        <section class="rounded-3xl border border-outline-variant/10 bg-white p-8 shadow-sm">
            <form action="#" method="POST" class="space-y-8">
                <div class="grid gap-6 sm:grid-cols-2">
                    <label class="block space-y-2 text-sm text-on-surface-variant">
                        <span>Nom de l'application</span>
                        <input type="text" name="app_name" value="Nexus Patrimoine" class="w-full rounded-2xl border border-outline-variant/20 bg-surface-container-lowest px-4 py-3 text-sm text-on-surface outline-none focus:border-primary focus:ring-2 focus:ring-primary/10" />
                    </label>
                    <label class="block space-y-2 text-sm text-on-surface-variant">
                        <span>Langue</span>
                        <select name="langue" class="w-full rounded-2xl border border-outline-variant/20 bg-surface-container-lowest px-4 py-3 text-sm text-on-surface outline-none focus:border-primary focus:ring-2 focus:ring-primary/10">
                            <option value="fr">Français</option>
                            <option value="en">Anglais</option>
                        </select>
                    </label>
                </div>

                <div class="grid gap-6 sm:grid-cols-2">
                    <label class="block space-y-2 text-sm text-on-surface-variant">
                        <span>Mode de couleur</span>
                        <select name="theme" class="w-full rounded-2xl border border-outline-variant/20 bg-surface-container-lowest px-4 py-3 text-sm text-on-surface outline-none focus:border-primary focus:ring-2 focus:ring-primary/10">
                            <option value="light">Clair</option>
                            <option value="dark">Sombre</option>
                        </select>
                    </label>
                    <label class="block space-y-2 text-sm text-on-surface-variant">
                        <span>Email de contact</span>
                        <input type="email" name="contact_email" value="support@nexuspatrimoine.fr" class="w-full rounded-2xl border border-outline-variant/20 bg-surface-container-lowest px-4 py-3 text-sm text-on-surface outline-none focus:border-primary focus:ring-2 focus:ring-primary/10" />
                    </label>
                </div>

                <div class="grid gap-6 sm:grid-cols-2">
                    <label class="block space-y-2 text-sm text-on-surface-variant">
                        <span>Devise par défaut</span>
                        <select name="currency" class="w-full rounded-2xl border border-outline-variant/20 bg-surface-container-lowest px-4 py-3 text-sm text-on-surface outline-none focus:border-primary focus:ring-2 focus:ring-primary/10">
                            <option value="eur">EUR</option>
                            <option value="usd">USD</option>
                        </select>
                    </label>
                    <label class="block space-y-2 text-sm text-on-surface-variant">
                        <span>Fuseau horaire</span>
                        <select name="timezone" class="w-full rounded-2xl border border-outline-variant/20 bg-surface-container-lowest px-4 py-3 text-sm text-on-surface outline-none focus:border-primary focus:ring-2 focus:ring-primary/10">
                            <option value="Europe/Paris">Europe/Paris</option>
                            <option value="UTC">UTC</option>
                        </select>
                    </label>
                </div>

                <div class="flex justify-end gap-3">
                    <button type="reset" class="rounded-2xl border border-outline-variant/20 px-6 py-3 text-sm font-semibold text-on-surface hover:bg-surface-container transition-all">Réinitialiser</button>
                    <button type="submit" class="rounded-2xl bg-primary px-6 py-3 text-sm font-semibold text-white shadow-lg shadow-primary/20 hover:bg-primary-container transition-colors">Enregistrer</button>
                </div>
            </form>
        </section>
    </div>
</main>
<?php include __DIR__ . '/../include/footer.php'; ?>