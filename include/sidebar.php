<!-- Sidebar Overlay for Mobile -->
<div id="sidebar-overlay" class="fixed inset-0 bg-black/50 z-40 hidden md:hidden transition-opacity duration-300 opacity-0" onclick="toggleSidebar()"></div>

<!-- Side Navigation -->
<aside id="sidebar" class="h-screen w-72 fixed left-0 top-0 border-r border-[#c4c6d0]/15 bg-slate-100 dark:bg-slate-900 flex flex-col py-6 z-50 transform -translate-x-full md:translate-x-0 transition-transform duration-300 ease-in-out shadow-2xl md:shadow-none">
    <div class="px-8 mb-10 flex justify-between items-center">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 bg-primary rounded-lg flex items-center justify-center shadow-lg shadow-primary/20">
                <span class="material-symbols-outlined text-white">domain</span>
            </div>
            <div>
                <div class="font-black text-[#001d47] dark:text-white uppercase tracking-tighter text-xl leading-none">Nexus</div>
                <div class="text-slate-500 text-[10px] uppercase tracking-[0.2em] font-bold">Patrimoine</div>
            </div>
        </div>
        <!-- Close button for mobile -->
        <button class="md:hidden text-slate-500" onclick="toggleSidebar()">
            <span class="material-symbols-outlined">close</span>
        </button>
    </div>
    
    <nav class="flex-1 px-4 space-y-1">
        <a href="?url=dashboard/index" class="flex items-center gap-3 px-5 py-3.5 text-slate-600 dark:text-slate-400 hover:bg-white/80 dark:hover:bg-slate-800 transition-all rounded-xl group <?php echo ($title == 'Tableau de Bord') ? 'bg-white dark:bg-slate-800 text-primary font-bold shadow-sm border border-slate-200/50' : ''; ?>">
            <span class="material-symbols-outlined <?php echo ($title == 'Tableau de Bord') ? 'text-primary' : 'text-slate-400'; ?>">dashboard</span>
            <span class="text-sm tracking-wide">Tableau de bord</span>
        </a>
        
        <a href="?url=residence/index" class="flex items-center gap-3 px-5 py-3.5 text-slate-600 dark:text-slate-400 hover:bg-white/80 dark:hover:bg-slate-800 transition-all rounded-xl group <?php echo (strpos($title ?? '', 'Résidence') !== false) ? 'bg-white dark:bg-slate-800 text-primary font-bold shadow-sm border border-slate-200/50' : ''; ?>">
            <span class="material-symbols-outlined <?php echo (strpos($title ?? '', 'Résidence') !== false) ? 'text-primary' : 'text-slate-400'; ?>">apartment</span>
            <span class="text-sm tracking-wide">Résidences</span>
        </a>
        
        <a href="?url=coproprietaire/index" class="flex items-center gap-3 px-5 py-3.5 text-slate-600 dark:text-slate-400 hover:bg-white/80 dark:hover:bg-slate-800 transition-all rounded-xl group <?php echo (strpos($title ?? '', 'Copropriétaire') !== false) ? 'bg-white dark:bg-slate-800 text-primary font-bold shadow-sm border border-slate-200/50' : ''; ?>">
            <span class="material-symbols-outlined <?php echo (strpos($title ?? '', 'Copropriétaire') !== false) ? 'text-primary' : 'text-slate-400'; ?>">groups</span>
            <span class="text-sm tracking-wide">Copropriétaires</span>
        </a>
        
        <a href="?url=payment/nouveau" class="flex items-center gap-3 px-5 py-3.5 text-slate-600 dark:text-slate-400 hover:bg-white/80 dark:hover:bg-slate-800 transition-all rounded-xl group <?php echo (strpos($title ?? '', 'Paiement') !== false) ? 'bg-white dark:bg-slate-800 text-primary font-bold shadow-sm border border-slate-200/50' : ''; ?>">
            <span class="material-symbols-outlined <?php echo (strpos($title ?? '', 'Paiement') !== false) ? 'text-primary' : 'text-slate-400'; ?>">payments</span>
            <span class="text-sm tracking-wide">Finances</span>
        </a>
        
        <a href="?url=settings/index" class="flex items-center gap-3 px-5 py-3.5 text-slate-600 dark:text-slate-400 hover:bg-white/80 dark:hover:bg-slate-800 transition-all rounded-xl group <?php echo ($title == 'Paramètres') ? 'bg-white dark:bg-slate-800 text-primary font-bold shadow-sm border border-slate-200/50' : ''; ?>">
            <span class="material-symbols-outlined <?php echo ($title == 'Paramètres') ? 'text-primary' : 'text-slate-400'; ?>">settings</span>
            <span class="text-sm tracking-wide">Paramètres</span>
        </a>
    </nav>

    <div class="px-6 mt-auto pt-6 border-t border-[#c4c6d0]/15">
        <a href="?url=login/logout" class="flex items-center gap-3 px-5 py-3.5 text-slate-600 hover:bg-white/50 transition-all rounded-xl group">
            <span class="material-symbols-outlined text-error opacity-70 group-hover:opacity-100">logout</span>
            <span class="text-sm tracking-wide font-medium">Déconnexion</span>
        </a>
    </div>
</aside>

<!-- Mobile Header / Menu Button -->
<div class="md:hidden fixed top-0 left-0 right-0 h-16 bg-white dark:bg-slate-900 border-b border-slate-200/50 z-40 flex items-center px-4">
    <button class="p-2 text-slate-600 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800 rounded-lg transition-colors" onclick="toggleSidebar()">
        <span class="material-symbols-outlined">menu</span>
    </button>
    <div class="ml-4 font-black text-primary uppercase text-sm tracking-tighter">Nexus Patrimoine</div>
</div>

<script>
function toggleSidebar() {
    const sidebar = document.getElementById('sidebar');
    const overlay = document.getElementById('sidebar-overlay');
    
    if (sidebar.classList.contains('-translate-x-full')) {
        sidebar.classList.remove('-translate-x-full');
        overlay.classList.remove('hidden');
        setTimeout(() => overlay.classList.add('opacity-100'), 10);
    } else {
        sidebar.classList.add('-translate-x-full');
        overlay.classList.remove('opacity-100');
        setTimeout(() => overlay.classList.add('hidden'), 300);
    }
}
</script>
