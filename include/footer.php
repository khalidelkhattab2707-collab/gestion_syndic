<!-- Contextual Toast Notification (Decorative) -->
<div class="fixed bottom-8 right-8 flex items-center gap-4 bg-[#151f2f] text-white px-6 py-4 rounded-lg shadow-2xl z-50">
    <div class="w-8 h-8 rounded-full bg-primary-container/30 flex items-center justify-center">
        <span class="material-symbols-outlined text-[18px]">info</span>
    </div>
    <div class="pr-4">
        <div class="text-xs font-bold">Base de données connectée</div>
        <div class="text-[10px] text-on-primary-container">Synchronisation SQL active en temps réel.</div>
    </div>
    <button class="material-symbols-outlined text-white/40 hover:text-white transition-colors">close</button>
</div>
<script>
function toggleMenu() {
    const sidebar = document.getElementById('sidebar');
    if (sidebar) {
        sidebar.classList.toggle('hidden');
    }
}
</script>
</body>
</html>

