@if(session('success') || session('error'))
<div id="mhgFlashToast" class="fixed top-20 right-4 z-[100] max-w-sm w-[calc(100vw-2rem)] rounded-xl shadow-2xl border px-5 py-4 flex items-start gap-3 text-sm {{ session('success') ? 'bg-emerald-600 border-emerald-700 text-white' : 'bg-red-600 border-red-700 text-white' }}" role="status" aria-live="polite" aria-atomic="true">
    @if(session('success'))
        <svg class="w-5 h-5 shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        <span class="flex-1 leading-relaxed">{{ session('success') }}</span>
    @else
        <svg class="w-5 h-5 shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        <span class="flex-1 leading-relaxed">{{ session('error') }}</span>
    @endif
    <button type="button" id="mhgFlashClose" aria-label="{{ __('messages.footer.close') }}" class="opacity-80 hover:opacity-100 text-white">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
    </button>
</div>
<script>
    (function () {
        const toast = document.getElementById('mhgFlashToast');
        const close = document.getElementById('mhgFlashClose');
        if (close) close.addEventListener('click', () => toast && toast.remove());
        if (toast) setTimeout(() => toast.remove(), 10000);
    })();
</script>
@endif
