@props(['id' => 'modal-konfirmasi', 'title' => 'Konfirmasi Aksi', 'message' => 'Apakah Anda yakin?', 'action' => '', 'method' => 'POST', 'confirmText' => 'Ya, Lanjutkan', 'cancelText' => 'Batal', 'confirmColor' => 'error'])

<div id="{{ $id }}" class="fixed inset-0 z-[999] hidden items-center justify-center bg-black/40 backdrop-blur-sm transition-all"
     onclick="if(event.target===this) this.classList.add('hidden'), this.classList.remove('flex')">
    <div class="bg-surface-container-lowest rounded-xl shadow-2xl w-full max-w-md mx-4 overflow-hidden animate-[fadeIn_0.2s_ease-out]">
        {{-- Header --}}
        <div class="p-6 pb-2">
            <div class="flex items-center gap-3 mb-3">
                @if($confirmColor === 'error')
                <div class="w-10 h-10 rounded-full bg-error-container flex items-center justify-center flex-shrink-0">
                    <span class="material-symbols-outlined text-on-error-container">warning</span>
                </div>
                @else
                <div class="w-10 h-10 rounded-full bg-secondary-container flex items-center justify-center flex-shrink-0">
                    <span class="material-symbols-outlined text-on-secondary-container">help</span>
                </div>
                @endif
                <h3 class="font-headline text-lg font-bold text-on-surface" id="{{ $id }}-title">{{ $title }}</h3>
            </div>
            <p class="text-sm text-on-surface-variant leading-relaxed ml-[52px]" id="{{ $id }}-message">{{ $message }}</p>
        </div>

        {{-- Slot for extra content (e.g. input alasan) --}}
        @if($slot->isNotEmpty())
        <div class="px-6 py-2">
            {{ $slot }}
        </div>
        @endif

        {{-- Actions --}}
        <div class="flex items-center justify-end gap-3 p-6 pt-4">
            <button type="button" onclick="document.getElementById('{{ $id }}').classList.add('hidden'); document.getElementById('{{ $id }}').classList.remove('flex')"
                class="px-5 py-2 border border-outline-variant text-on-surface-variant rounded-lg hover:bg-surface-container-high transition-colors text-sm font-medium">
                {{ $cancelText }}
            </button>
            <form id="{{ $id }}-form" action="{{ $action }}" method="POST">
                @csrf
                @if(strtoupper($method) !== 'POST')
                    @method($method)
                @endif
                <button type="submit"
                    class="px-5 py-2 rounded-lg text-sm font-medium transition-all
                    {{ $confirmColor === 'error' 
                        ? 'bg-error text-on-error hover:bg-error/90 shadow-sm' 
                        : 'bg-primary text-on-primary hover:bg-primary/90 shadow-sm' }}">
                    {{ $confirmText }}
                </button>
            </form>
        </div>
    </div>
</div>

<style>
@keyframes fadeIn {
    from { opacity: 0; transform: scale(0.95); }
    to { opacity: 1; transform: scale(1); }
}
</style>
