@if (session('success'))
    <div class="mb-4 px-4 py-3 rounded-lg bg-secondary-container text-on-secondary-container border border-secondary/20 flex items-center gap-3">
        <span class="material-symbols-outlined">check_circle</span>
        <span class="text-sm font-medium">{{ session('success') }}</span>
    </div>
@endif

@if (session('error'))
    <div class="mb-4 px-4 py-3 rounded-lg bg-error-container text-on-error-container border border-error/20 flex items-center gap-3">
        <span class="material-symbols-outlined">error</span>
        <span class="text-sm font-medium">{{ session('error') }}</span>
    </div>
@endif

@if (session('warning'))
    <div class="mb-4 px-4 py-3 rounded-lg bg-yellow-100 text-yellow-800 border border-yellow-200 flex items-center gap-3">
        <span class="material-symbols-outlined">warning</span>
        <span class="text-sm font-medium">{{ session('warning') }}</span>
    </div>
@endif

@if (session('info'))
    <div class="mb-4 px-4 py-3 rounded-lg bg-surface-variant text-on-surface-variant border border-outline-variant flex items-center gap-3">
        <span class="material-symbols-outlined">info</span>
        <span class="text-sm font-medium">{{ session('info') }}</span>
    </div>
@endif
