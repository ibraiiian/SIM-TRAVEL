@extends('layouts.app')

@section('title', 'Cari Jadwal Perjalanan')

@section('content')
<!-- Hero Search Section -->
<section class="relative w-full rounded-2xl overflow-hidden mb-8 shadow-sm">
    <div class="absolute inset-0 bg-gradient-to-br from-[#1B4332] to-[#2D6A4F] opacity-90 z-0"></div>
    <img alt="Serene mountain landscape" class="absolute inset-0 w-full h-full object-cover mix-blend-overlay opacity-30 z-0" src="https://lh3.googleusercontent.com/aida-public/AB6AXuBmqKrrxbZsM983bhEar4iIYr_JBVUnfgRZj-D3C-Obsl3XuoaJpv6hXQhoWnoTJpELNN2xx0J4GstroKrWEivU9tHx_a1FRncK-XsVhnHULNUliOfxkUHmYJBv8w_1sjN9r766CU2QeF_BothSLkxRR6jnUovrsGcMhN3-DomrYWSNILAb8-D6URTGL5jTsHXXTEeaKtTQRg57clzfNinEuBtzTlfcr7TwvPSTVhvcNP6k-pxziWBMlEWIeF35BJB6qaNQRPRcLeQ"/>
    
    <div class="relative z-10 p-8 md:p-12 lg:p-16 text-center lg:text-left">
        <h1 class="text-4xl md:text-5xl font-headline text-white mb-4">Temukan Perjalananmu</h1>
        <p class="text-lg text-primary-fixed-dim font-body mb-8 max-w-2xl">Cari jadwal travel terbaik untuk tujuanmu</p>
        
        <x-alert />

        <!-- Search Form Container -->
        <form action="{{ route('pemesanan.cari') }}" method="GET" class="bg-surface-container-lowest rounded-xl p-4 shadow-[0_20px_40px_rgba(15,82,56,0.05)] w-full max-w-6xl mx-auto lg:mx-0 flex flex-col lg:flex-row items-end gap-4 relative mt-8">
            <div class="w-full lg:w-1/4 text-left">
                <label class="block text-sm font-label text-on-surface-variant mb-1">Kota Asal</label>
                <div class="relative">
                    <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-primary">location_on</span>
                    <input name="kota_asal" value="{{ request('kota_asal') }}" class="w-full bg-surface-container-low border-0 rounded-lg py-3 pl-10 pr-4 text-on-background focus:ring-2 focus:ring-primary focus:outline-none font-body" type="text" placeholder="Semua asal"/>
                </div>
            </div>
            <div class="w-full lg:w-1/4 text-left">
                <label class="block text-sm font-label text-on-surface-variant mb-1">Kota Tujuan</label>
                <div class="relative">
                    <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-primary">location_on</span>
                    <input name="kota_tujuan" value="{{ request('kota_tujuan') }}" class="w-full bg-surface-container-low border-0 rounded-lg py-3 pl-10 pr-4 text-on-background focus:ring-2 focus:ring-primary focus:outline-none font-body" type="text" placeholder="Semua tujuan"/>
                </div>
            </div>
            <div class="w-full lg:w-1/4 text-left">
                <label class="block text-sm font-label text-on-surface-variant mb-1">Tanggal</label>
                <div class="relative">
                    <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-primary">calendar_today</span>
                    <input name="tanggal_berangkat" value="{{ request('tanggal_berangkat', date('Y-m-d')) }}" required class="w-full bg-surface-container-low border-0 rounded-lg py-3 pl-10 pr-4 text-on-background focus:ring-2 focus:ring-primary focus:outline-none font-body" type="date"/>
                </div>
            </div>
            <div class="w-full lg:w-1/4 text-left">
                <label class="block text-sm font-label text-on-surface-variant mb-1">Penumpang</label>
                <div class="relative">
                    <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-primary">person</span>
                    <select name="jumlah_penumpang" class="w-full bg-surface-container-low border-0 rounded-lg py-3 pl-10 pr-4 text-on-background focus:ring-2 focus:ring-primary focus:outline-none font-body appearance-none cursor-pointer">
                        @for($i=1; $i<=6; $i++)
                            <option value="{{ $i }}" {{ request('jumlah_penumpang', 1) == $i ? 'selected' : '' }}>{{ $i }} Orang</option>
                        @endfor
                    </select>
                </div>
            </div>
            <button type="submit" class="w-full lg:w-auto px-8 py-3 bg-gradient-to-br from-primary to-primary-container text-white rounded-lg font-medium shadow-md hover:shadow-lg transition-all whitespace-nowrap h-[48px] flex items-center justify-center font-body">
                Cari Jadwal
            </button>
        </form>
    </div>
</section>

<!-- Results Section -->
<section class="max-w-6xl mx-auto pb-20 mt-10">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-lg font-headline text-on-background">
            @if(request()->has('tanggal_berangkat') && request()->has('kota_asal'))
                Menampilkan {{ count($hasil) }} jadwal tersedia
            @else
                Silakan cari jadwal terlebih dahulu
            @endif
        </h2>
    </div>

    <div class="space-y-4">
        @if(request()->has('tanggal_berangkat'))
            @forelse($hasil as $jadwal)
                <!-- Result Card -->
                <div class="bg-surface-container-lowest rounded-xl p-6 shadow-sm hover:shadow-[0_20px_40px_rgba(15,82,56,0.05)] transition-all duration-300 relative overflow-hidden flex flex-col md:flex-row items-center justify-between gap-6 border-l-4 border-l-primary border-y border-y-outline-variant/15 border-r border-r-outline-variant/15">
                    
                    <div class="flex items-center gap-4 w-full md:w-1/3">
                        <div class="w-12 h-12 bg-surface-container-high rounded-full flex items-center justify-center text-primary shrink-0">
                            <span class="material-symbols-outlined">directions_bus</span>
                        </div>
                        <div>
                            <h3 class="font-bold text-on-background font-body text-lg uppercase">{{ $jadwal->rute->kota_asal }} &rarr; {{ $jadwal->rute->kota_tujuan }}</h3>
                            <p class="text-sm text-on-surface-variant font-body">{{ $jadwal->armada->jenis }} • {{ $jadwal->armada->nama }}</p>
                        </div>
                    </div>
                    
                    <div class="flex items-center justify-center gap-6 w-full md:w-1/3 text-center">
                        <div>
                            <p class="font-headline text-xl text-on-background">{{ \Carbon\Carbon::parse($jadwal->jam_berangkat)->format('H:i') }}</p>
                            <p class="text-xs text-on-surface-variant font-body">WIB</p>
                        </div>
                        <div class="flex flex-col items-center">
                            <span class="text-xs text-on-surface-variant font-body mb-1">±{{ $jadwal->rute->durasi_menit }} mnt</span>
                            <div class="w-24 h-[1px] bg-outline-variant relative">
                                <div class="absolute left-1/2 top-1/2 -translate-x-1/2 -translate-y-1/2 w-2 h-2 bg-primary rounded-full"></div>
                            </div>
                            <span class="text-xs text-primary font-body mt-1">Langsung</span>
                        </div>
                        <div>
                            <p class="font-headline text-xl text-on-background">{{ $jadwal->jam_tiba ? \Carbon\Carbon::parse($jadwal->jam_tiba)->format('H:i') : '-' }}</p>
                            <p class="text-xs text-on-surface-variant font-body">WIB</p>
                        </div>
                    </div>
                    
                    <div class="flex flex-col md:items-end justify-center w-full md:w-1/3 gap-3">
                        <div class="text-left md:text-right w-full">
                            <p class="font-headline text-2xl text-primary font-bold">Rp {{ number_format($jadwal->harga, 0, ',', '.') }}</p>
                            <p class="text-xs text-primary font-body mt-1">Sisa {{ $jadwal->sisa_kursi }} kursi</p>
                        </div>
                        <a href="{{ route('pemesanan.create', ['jadwal' => $jadwal->id, 'jumlah_penumpang' => request('jumlah_penumpang', 1)]) }}" class="w-full md:w-auto px-6 py-2 bg-gradient-to-br from-primary to-primary-container text-white rounded-lg font-medium shadow-md hover:shadow-lg transition-all font-body text-sm inline-block text-center cursor-pointer">
                            Pesan Sekarang
                        </a>
                    </div>
                </div>
            @empty
                <div class="bg-surface-container-low text-center p-12 rounded-xl text-on-surface-variant">
                    <span class="material-symbols-outlined text-5xl mb-4 text-outline-variant">search_off</span>
                    <h3 class="text-xl font-headline font-semibold text-on-surface mb-2">Jadwal Tidak Ditemukan</h3>
                    <p>Maaf, tidak ada jadwal travel yang sesuai dengan pencarian Anda untuk tanggal tersebut. Coba cari dengan tanggal atau kota lain.</p>
                </div>
            @endforelse
        @endif
    </div>
</section>
@endsection
