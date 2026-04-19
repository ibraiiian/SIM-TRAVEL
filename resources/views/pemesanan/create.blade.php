@extends('layouts.app')

@section('title', 'Pesan Tiket')

@section('content')
<div class="relative pb-32">
    <!-- Header & Breadcrumb -->
    <header class="mb-8">
        <div class="flex items-center space-x-2 text-sm text-on-surface-variant font-label mb-2">
            <a class="hover:text-primary transition-colors" href="{{ route('dashboard') }}">Dashboard</a>
            <span class="material-symbols-outlined text-sm">chevron_right</span>
            <a class="hover:text-primary transition-colors" href="{{ route('pemesanan.cari') }}">Pemesanan</a>
            <span class="material-symbols-outlined text-sm">chevron_right</span>
            <span class="text-primary font-medium">Pesan Tiket</span>
        </div>
        <h2 class="font-headline text-3xl font-bold text-on-surface">Pesan Tiket</h2>
        <x-alert />
    </header>

    <!-- Journey Summary Bar -->
    <div class="bg-gradient-to-br from-[#1B4332] to-[#2D6A4F] text-on-primary rounded-xl p-6 mb-10 shadow-lg" style="box-shadow: 0 20px 40px rgba(27, 67, 50, 0.15);">
        <div class="flex flex-col md:flex-row justify-between items-center gap-6">
            <div class="flex items-center space-x-4">
                <div class="flex flex-col items-center">
                    <span class="text-sm text-primary-fixed opacity-80 font-label">Asal</span>
                    <span class="font-headline font-bold text-xl uppercase">{{ $jadwal->rute->kota_asal }}</span>
                </div>
                <span class="material-symbols-outlined text-primary-fixed opacity-50">arrow_right_alt</span>
                <div class="flex flex-col items-center">
                    <span class="text-sm text-primary-fixed opacity-80 font-label">Tujuan</span>
                    <span class="font-headline font-bold text-xl uppercase">{{ $jadwal->rute->kota_tujuan }}</span>
                </div>
            </div>
            <div class="flex flex-wrap justify-center gap-4 md:gap-8 opacity-90 text-sm font-medium md:border-l border-primary-fixed/20 md:pl-8">
                <div class="flex items-center space-x-2">
                    <span class="material-symbols-outlined">calendar_today</span>
                    <span>{{ \Carbon\Carbon::parse($jadwal->tanggal_berangkat)->translatedFormat('l, d M Y') }}</span>
                </div>
                <div class="flex items-center space-x-2">
                    <span class="material-symbols-outlined">schedule</span>
                    <span>{{ \Carbon\Carbon::parse($jadwal->jam_berangkat)->format('H:i') }} WIB</span>
                </div>
                <div class="flex items-center space-x-2">
                    <span class="material-symbols-outlined">directions_bus</span>
                    <span>{{ $jadwal->armada->nama }}</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Form -->
    <form action="{{ route('pemesanan.store') }}" method="POST" id="booking-form">
        @csrf
        <input type="hidden" name="jadwal_id" value="{{ $jadwal->id }}">
        <input type="hidden" name="jumlah_penumpang" value="{{ $jumlahPenumpang }}">
        <input type="hidden" id="harga_per_tiket" value="{{ $jadwal->harga }}">

        <!-- 2 Column Layout -->
        <div class="flex flex-col lg:flex-row gap-8">
            <!-- LEFT: Seat Selection -->
            <div class="w-full lg:w-[55%] flex flex-col gap-6">
                <div class="bg-surface-container-lowest rounded-xl p-8 relative overflow-hidden" style="box-shadow: 0 10px 30px rgba(15, 82, 56, 0.03);">
                    <!-- Decorative background shift -->
                    <div class="absolute top-0 right-0 w-32 h-32 bg-surface-container-low rounded-bl-full -z-10 opacity-50"></div>
                    <h3 class="font-headline text-xl font-bold text-primary mb-6 border-b border-surface-container-high pb-4">Step 1: Pilih Kursi</h3>
                    
                    <!-- Legend -->
                    <div class="flex justify-center flex-wrap gap-6 mb-8 text-sm font-label text-on-surface-variant">
                        <div class="flex items-center space-x-2">
                            <div class="w-5 h-5 rounded bg-surface border border-primary-container opacity-50"></div>
                            <span>Tersedia</span>
                        </div>
                        <div class="flex items-center space-x-2">
                            <div class="w-5 h-5 rounded bg-error-container"></div>
                            <span>Terpesan</span>
                        </div>
                        <div class="flex items-center space-x-2">
                            <div class="w-5 h-5 rounded bg-[#2D6A4F]"></div>
                            <span>Dipilih</span>
                        </div>
                    </div>

                    <!-- Seat Grid Container -->
                    <div class="bg-surface-container-low rounded-xl p-6 mx-auto max-w-sm border border-outline-variant/15 relative">
                        <div class="text-center font-bold text-xs text-on-surface-variant mb-6 tracking-wider">DEPAN (Sopir)</div>
                        
                        @php
                            $groupedKursi = [];
                            foreach($jadwal->armada->kursis as $k) {
                                preg_match('/(\D+)(\d+)/', $k->nomor_kursi, $matches);
                                $row = count($matches) === 3 ? (int)$matches[2] : 1;
                                $groupedKursi[$row][] = $k;
                            }
                            ksort($groupedKursi);
                        @endphp

                        <div class="grid grid-cols-[auto_1fr_auto] gap-x-6 gap-y-4 max-w-[280px] mx-auto mb-6">
                            @foreach($groupedKursi as $rowNum => $kursisRow)
                                @php
                                    $leftSeats = array_slice($kursisRow, 0, 2);
                                    $rightSeats = array_slice($kursisRow, 2);
                                @endphp
                                
                                <!-- Left Side -->
                                <div class="flex gap-2">
                                    @foreach($leftSeats as $kursi)
                                        @php $isBooked = in_array($kursi->id, $kursiTerpesan); @endphp
                                        <button type="button" 
                                            class="seat-btn w-10 h-10 rounded flex items-center justify-center font-medium text-xs transition-all {{ $isBooked ? 'bg-error-container text-on-error-container cursor-not-allowed' : 'bg-surface border border-primary-container/30 text-on-surface hover:bg-surface-container-highest' }}"
                                            data-id="{{ $kursi->id }}" data-nomor="{{ $kursi->nomor_kursi }}" {{ $isBooked ? 'disabled' : '' }}>
                                            {{ $kursi->nomor_kursi }}
                                        </button>
                                    @endforeach
                                </div>
                                
                                <!-- Aisle -->
                                <div class="w-8 flex items-center justify-center text-xs text-outline-variant">{{ $rowNum }}</div>
                                
                                <!-- Right Side -->
                                <div class="flex gap-2">
                                    @foreach($rightSeats as $kursi)
                                        @php $isBooked = in_array($kursi->id, $kursiTerpesan); @endphp
                                        <button type="button" 
                                            class="seat-btn w-10 h-10 rounded flex items-center justify-center font-medium text-xs transition-all {{ $isBooked ? 'bg-error-container text-on-error-container cursor-not-allowed' : 'bg-surface border border-primary-container/30 text-on-surface hover:bg-surface-container-highest' }}"
                                            data-id="{{ $kursi->id }}" data-nomor="{{ $kursi->nomor_kursi }}" {{ $isBooked ? 'disabled' : '' }}>
                                            {{ $kursi->nomor_kursi }}
                                        </button>
                                    @endforeach
                                </div>
                            @endforeach
                        </div>
                        
                        <div class="text-center font-bold text-xs text-on-surface-variant mt-6 tracking-wider">BELAKANG</div>
                    </div>

                    <div class="mt-8 flex justify-between items-center bg-secondary-fixed/30 p-4 rounded-lg">
                        <span class="text-on-secondary-container font-medium">Kamu memilih:</span>
                        <span class="font-headline font-bold text-primary-container text-lg"><span id="selected-count">0</span>/{{ $jumlahPenumpang }} kursi</span>
                    </div>
                </div>
            </div>

            <!-- RIGHT: Passenger Data -->
            <div class="w-full lg:w-[45%] flex flex-col gap-6">
                <div class="bg-surface-container-lowest rounded-xl p-8" style="box-shadow: 0 10px 30px rgba(15, 82, 56, 0.03);">
                    <h3 class="font-headline text-xl font-bold text-primary mb-6 border-b border-surface-container-high pb-4">Step 2: Data Penumpang</h3>
                    
                    <div id="passenger-forms-container" class="space-y-6">
                        <!-- Default empty state -->
                        <div class="text-center p-8 text-on-surface-variant bg-surface-container-low rounded-xl border border-dashed border-outline-variant">
                            Silakan pilih kursi terlebih dahulu untuk mengisi data penumpang.
                        </div>
                    </div>

                    <!-- Order Summary Mini Card -->
                    <div class="mt-8 bg-[#F8F4E9] border border-[#2D6A4F]/20 rounded-xl p-6 flex justify-between items-end">
                        <div>
                            <span class="block text-sm text-on-surface-variant mb-1">Total Pembayaran</span>
                            <span class="font-headline font-bold text-2xl text-[#2D6A4F]" id="total-price-display">Rp 0</span>
                        </div>
                        <div class="text-right text-xs text-on-surface-variant">
                            Termasuk pajak & biaya layanan
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Hidden input for selected seats via JS will be appended inside #booking-form -->
        <div id="hidden-inputs-container"></div>

        <!-- Sticky Bottom CTA -->
        <div class="fixed bottom-0 left-0 md:left-64 right-0 bg-surface/90 backdrop-blur-md border-t border-surface-container-high p-4 md:p-6 flex justify-end z-40" style="box-shadow: 0 -10px 40px rgba(15, 82, 56, 0.05);">
            <button type="submit" id="submit-btn" disabled class="bg-gradient-to-r from-primary to-primary-container text-on-primary font-bold py-4 px-10 rounded-xl shadow-lg hover:shadow-xl transition-all w-full md:w-auto text-lg flex justify-center items-center gap-2 opacity-50 cursor-not-allowed">
                Konfirmasi Pemesanan
                <span class="material-symbols-outlined">arrow_forward</span>
            </button>
        </div>
    </form>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const maxSeats = {{ $jumlahPenumpang }};
        const hargaPerTiket = parseInt(document.getElementById('harga_per_tiket').value);
        let selectedSeats = []; // Array of objects mapping index -> {id, nomor}
        
        const seatBtns = document.querySelectorAll('.seat-btn:not([disabled])');
        const passengerFormsContainer = document.getElementById('passenger-forms-container');
        const hiddenInputsContainer = document.getElementById('hidden-inputs-container');
        const selectedCountEl = document.getElementById('selected-count');
        const totalPriceEl = document.getElementById('total-price-display');
        const submitBtn = document.getElementById('submit-btn');

        function formatRupiah(number) {
            return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(number);
        }

        function updateUI() {
            // Update Selected Count
            selectedCountEl.textContent = selectedSeats.length;
            
            // Update Price
            const total = selectedSeats.length * hargaPerTiket;
            totalPriceEl.textContent = formatRupiah(total);

            // Update Submit Button State
            if (selectedSeats.length === maxSeats) {
                submitBtn.removeAttribute('disabled');
                submitBtn.classList.remove('opacity-50', 'cursor-not-allowed');
            } else {
                submitBtn.setAttribute('disabled', 'disabled');
                submitBtn.classList.add('opacity-50', 'cursor-not-allowed');
            }

            // Regenerate hidden inputs
            hiddenInputsContainer.innerHTML = '';
            selectedSeats.forEach((seat, i) => {
                const input = document.createElement('input');
                input.type = 'hidden';
                input.name = `kursi_ids[${i}]`;
                input.value = seat.id;
                hiddenInputsContainer.appendChild(input);
            });

            // Regenerate forms
            if (selectedSeats.length === 0) {
                passengerFormsContainer.innerHTML = `
                    <div class="text-center p-8 text-on-surface-variant bg-surface-container-low rounded-xl border border-dashed border-outline-variant">
                        Silakan pilih kursi terlebih dahulu untuk mengisi data penumpang.
                    </div>
                `;
            } else {
                passengerFormsContainer.innerHTML = '';
                selectedSeats.forEach((seat, index) => {
                    const html = `
                        <div class="bg-surface p-6 rounded-xl border border-surface-container-high slide-up">
                            <div class="flex items-center gap-3 mb-6 bg-secondary-container text-on-secondary-container w-max px-4 py-1.5 rounded-full text-sm font-medium">
                                <span class="material-symbols-outlined text-sm">person</span>
                                Penumpang ${index + 1} — Kursi ${seat.nomor}
                            </div>
                            <div class="space-y-5">
                                <div>
                                    <label class="block font-label text-sm text-on-surface-variant mb-2">Nama Lengkap <span class="text-error">*</span></label>
                                    <input required name="penumpang[${index}][nama]" class="w-full bg-[#FDF8F0] border border-outline-variant/50 rounded-lg px-4 py-3 text-on-surface focus:ring-2 focus:ring-[#2D6A4F] focus:border-transparent transition-all outline-none" type="text" placeholder="John Doe">
                                </div>
                                <div>
                                    <label class="block font-label text-sm text-on-surface-variant mb-2">No. HP <span class="text-error">*</span></label>
                                    <input required pattern="^08[0-9]{8,11}$" title="Format no HP valid: 08..." name="penumpang[${index}][no_hp]" class="w-full bg-[#FDF8F0] border border-outline-variant/50 rounded-lg px-4 py-3 text-on-surface focus:ring-2 focus:ring-[#2D6A4F] focus:border-transparent transition-all outline-none" type="tel" placeholder="081234567890">
                                </div>
                                <div>
                                    <label class="block font-label text-sm text-on-surface-variant mb-2">NIK (Opsional)</label>
                                    <input pattern="[0-9]{16}" title="NIK harus 16 digit angka" name="penumpang[${index}][nik]" class="w-full bg-[#FDF8F0] border border-outline-variant/50 rounded-lg px-4 py-3 text-on-surface focus:ring-2 focus:ring-[#2D6A4F] focus:border-transparent transition-all outline-none" placeholder="Masukkan NIK 16 digit angka" type="text">
                                </div>
                            </div>
                        </div>
                    `;
                    passengerFormsContainer.insertAdjacentHTML('beforeend', html);
                });
            }
        }

        seatBtns.forEach(btn => {
            btn.addEventListener('click', function() {
                const seatId = this.dataset.id;
                const nomor = this.dataset.nomor;

                const index = selectedSeats.findIndex(s => s.id === seatId);
                
                if (index > -1) {
                    // Deselect
                    selectedSeats.splice(index, 1);
                    this.classList.remove('bg-[#2D6A4F]', 'text-on-primary', 'shadow-md', 'ring-2', 'ring-primary-container/50', 'ring-offset-2', 'ring-offset-surface-container-low', 'font-bold');
                    this.classList.add('bg-surface', 'border', 'border-primary-container/30', 'text-on-surface');
                } else {
                    // Select
                    if (selectedSeats.length >= maxSeats) {
                        alert(`Anda hanya dapat memilih maksimal ${maxSeats} kursi sesuai jumlah penumpang.`);
                        return;
                    }
                    selectedSeats.push({id: seatId, nomor: nomor});
                    this.classList.add('bg-[#2D6A4F]', 'text-on-primary', 'shadow-md', 'ring-2', 'ring-primary-container/50', 'ring-offset-2', 'ring-offset-surface-container-low', 'font-bold');
                    this.classList.remove('bg-surface', 'border', 'border-primary-container/30', 'text-on-surface');
                }

                updateUI();
            });
        });
    });
</script>
<style>
    .slide-up {
        animation: slideUp 0.3s ease-out forwards;
    }
    @keyframes slideUp {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }
</style>
@endpush
@endsection
