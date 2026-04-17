<?php $title = 'Connexion'; include __DIR__ . '/../include/header.php'; ?>
<!-- Left Section: Visual Narrative (Asymmetric Layout) -->
<div class="hidden lg:flex lg:w-3/5 relative items-center justify-center bg-primary overflow-hidden">
<!-- Abstract Background Pattern -->
<div class="absolute inset-0 opacity-20 pointer-events-none">
<div class="absolute top-0 left-0 w-full h-full bg-[radial-gradient(circle_at_20%_30%,#1a335e_0%,transparent_50%)]"></div>
<div class="absolute bottom-0 right-0 w-full h-full bg-[radial-gradient(circle_at_80%_70%,#475e8c_0%,transparent_60%)]"></div>
</div>
<div class="relative z-10 p-16 max-w-2xl">
<div class="mb-12">
<span class="text-primary-fixed-dim font-bold tracking-[0.2em] text-xs uppercase mb-4 block">Système de Haute Fiducie</span>
<h1 class="text-surface-bright text-5xl font-extrabold tracking-tight leading-tight mb-6">
                    L'Architecture de la <br/>
<span class="text-primary-fixed">Confiance Patrimoniale</span>
</h1>
<p class="text-on-primary-container text-lg font-light leading-relaxed">
                    Nexus Patrimoine transcende la gestion traditionnelle. Nous offrons un environnement où la rigueur technique rencontre l'élégance du luxe discret pour vos actifs immobiliers.
                </p>
</div>
<!-- Stats/Bento Element -->
<div class="grid grid-cols-2 gap-4">
<div class="bg-primary-container/40 p-6 rounded-xl border border-on-primary/10 backdrop-blur-sm">
<span class="material-symbols-outlined text-primary-fixed-dim mb-3">account_balance</span>
<div class="text-2xl font-bold text-white">4.2B €</div>
<div class="text-primary-fixed-dim text-xs uppercase tracking-wider font-semibold">Sous Gestion</div>
</div>
<div class="bg-primary-container/40 p-6 rounded-xl border border-on-primary/10 backdrop-blur-sm">
<span class="material-symbols-outlined text-primary-fixed-dim mb-3">verified_user</span>
<div class="text-2xl font-bold text-white">99.9%</div>
<div class="text-primary-fixed-dim text-xs uppercase tracking-wider font-semibold">Conformité Auditée</div>
</div>
</div>
</div>
<!-- Background Image with data-alt -->
<div class="absolute inset-0 z-0">
<img alt="Professional modern architecture" class="w-full h-full object-cover opacity-30 mix-blend-overlay" data-alt="Modern minimalist skyscraper glass facade reflecting a clear blue sky with sharp architectural lines and elegant professional atmosphere" src="https://lh3.googleusercontent.com/aida-public/AB6AXuCK60rVUoZIuO2oUkikbibs_6lxhHHn9EEV75yU03jSgewqw7QJrpv8V2Lb78HeC9KYVZAlblOtPtiBqUT3ejQlLU5m-A6BuOOC6mm7Quh35_YTJ7FY9YN0MCZ_tLquU9ELwSOb8YAqvuU2dJPwpGD8elJmrtRYowLOWZ6O3r9KhG2MFvGLbeadKxJ744GRTmgMH4LX3_IzJTQ7N-jPZWgAw77j8lxHAUD6nBEjSdUxJdUUeaEyz4U2g0CdeDHJUqFQYN3fcg8VZVOx"/>
</div>
</div>
<!-- Right Section: Login Form -->
<div class="w-full lg:w-2/5 flex flex-col justify-center px-8 sm:px-16 lg:px-20 bg-surface-container-lowest">
<div class="max-w-md w-full mx-auto">
<!-- Brand Anchor -->
<div class="mb-12 flex items-center gap-3">
<div class="w-10 h-10 bg-primary flex items-center justify-center rounded-lg">
<span class="material-symbols-outlined text-white" style="font-variation-settings: 'FILL' 1;">domain</span>
</div>
<span class="text-xl font-extrabold tracking-tight text-primary">Nexus Patrimoine</span>
</div>
<div class="mb-10">
<h2 class="text-3xl font-bold text-on-surface tracking-tight mb-2">Bon retour.</h2>
<p class="text-on-surface-variant font-medium">Connectez-vous à votre portail fiduciaire.</p>
</div>
<form action="?url=login/authenticate" method="POST" class="space-y-6">
<!-- Email Field -->
<div class="space-y-2">
<label class="block text-[10px] font-bold uppercase tracking-widest text-outline" for="email">Adresse Email</label>
<div class="relative group">
<input class="w-full bg-surface-container-low border-0 border-b-2 border-outline-variant/30 px-0 py-3 text-on-surface focus:ring-0 focus:border-primary transition-all duration-300 placeholder:text-outline/50" id="email" name="email" placeholder="nom@cabinet-patrimoine.fr" required="" type="email"/>
<div class="absolute right-0 top-1/2 -translate-y-1/2 opacity-30 group-focus-within:opacity-100 transition-opacity">
<span class="material-symbols-outlined text-primary text-xl">alternate_email</span>
</div>
</div>
</div>
<!-- Password Field -->
<div class="space-y-2">
<div class="flex justify-between items-end">
<label class="block text-[10px] font-bold uppercase tracking-widest text-outline" for="password">Mot de Passe</label>
<a class="text-xs font-semibold text-primary hover:text-on-primary-fixed-variant transition-colors" href="#">Oublié ?</a>
</div>
<div class="relative group">
<input class="w-full bg-surface-container-low border-0 border-b-2 border-outline-variant/30 px-0 py-3 text-on-surface focus:ring-0 focus:border-primary transition-all duration-300 placeholder:text-outline/50" id="password" name="password" placeholder="••••••••••••" required="" type="password"/>
<div class="absolute right-0 top-1/2 -translate-y-1/2 opacity-30 group-focus-within:opacity-100 transition-opacity cursor-pointer">
<span class="material-symbols-outlined text-primary text-xl">visibility_off</span>
</div>
</div>
</div>
<!-- Remember Me -->
<div class="flex items-center space-x-3 pt-2">
<input class="w-4 h-4 rounded border-outline-variant text-primary focus:ring-primary/20 cursor-pointer" id="remember" type="checkbox"/>
<label class="text-sm font-medium text-on-surface-variant cursor-pointer select-none" for="remember">Rester connecté sur cet appareil</label>
</div>
<!-- CTA Button -->
<div class="pt-4">
<button class="w-full py-4 px-6 bg-gradient-to-r from-primary to-primary-container text-on-primary font-semibold rounded-lg shadow-lg shadow-primary/10 hover:shadow-primary/20 hover:scale-[1.01] active:scale-[0.98] transition-all duration-200 flex items-center justify-center gap-2" type="submit">
                        Se connecter
                        <span class="material-symbols-outlined text-lg">arrow_forward</span>
</button>
</div>
</form>
<!-- Secondary Actions -->
<div class="mt-12 pt-8 border-t border-outline-variant/10 text-center">
<p class="text-sm text-on-surface-variant mb-6">Accès restreint aux gestionnaires certifiés.</p>
<div class="flex justify-center gap-6">
<a class="flex items-center gap-2 text-xs font-bold text-outline uppercase tracking-wider hover:text-primary transition-colors" href="#">
<span class="material-symbols-outlined text-sm">support_agent</span>
                        Assistance
                    </a>
<a class="flex items-center gap-2 text-xs font-bold text-outline uppercase tracking-wider hover:text-primary transition-colors" href="#">
<span class="material-symbols-outlined text-sm">security</span>
                        Sécurité
                    </a>
</div>
</div>
</div>
<!-- Footer Policy -->
<div class="mt-auto pb-8 text-center">
<p class="text-[10px] text-outline uppercase tracking-widest leading-loose">
                © 2024 Nexus Patrimoine S.A. <br/>
                Solutions de gestion de fonds immobiliers. Tous droits réservés.
            </p>
</div>
</div>
<?php include __DIR__ . '/../include/footer.php'; ?>



