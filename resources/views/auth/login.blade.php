@extends('layouts.guest')

@section('content')
<div class="flex h-full w-full relative">
<!-- Left Panel: Hero (55%) -->
<div class="hidden md:flex flex-col justify-between w-[55%] hero-gradient text-on-primary p-12 lg:p-24 relative overflow-hidden">
<!-- Decorative Background Element -->
<div class="absolute inset-0 opacity-10 bg-[url('https://images.unsplash.com/photo-1542273917363-3b1817f69a2d?q=80&amp;w=2074&amp;auto=format&amp;fit=crop')] bg-cover bg-center mix-blend-overlay" data-alt="dense tropical forest canopy viewed from above with dappled sunlight penetrating the deep green leaves"></div>
<div class="relative z-10 flex flex-col gap-6 max-w-xl">
<h1 class="font-headline text-5xl lg:text-7xl leading-tight text-surface">
                    Selamat Datang
                </h1>
<p class="font-body text-xl lg:text-2xl text-primary-fixed-dim font-light tracking-wide">
                    Sistem Informasi Pemesanan Travel
                </p>
</div>
<div class="relative z-10 flex items-center gap-4 text-surface-tint opacity-80">
<span class="material-symbols-outlined text-3xl" style="font-variation-settings: 'FILL' 1;">eco</span>
<span class="font-headline text-xl tracking-widest">THE SANCTUARY</span>
</div>
</div>
<!-- Right Panel: Interactive Area (45%) -->
<div class="w-full md:w-[45%] bg-surface flex flex-col justify-center items-center p-8 relative z-20">
<!-- Login Card - Overlapping slightly on larger screens -->
<div class="w-full max-w-md bg-surface-container-lowest rounded-xl p-10 shadow-[0_20px_40px_rgba(15,82,56,0.05)] relative mx-auto my-auto">
<!-- Mobile Header -->
<div class="md:hidden flex flex-col items-center mb-8">
<span class="material-symbols-outlined text-4xl text-primary mb-2" style="font-variation-settings: 'FILL' 1;">eco</span>
<h2 class="font-headline text-2xl text-primary text-center">The Sanctuary</h2>
</div>
<div class="mb-8">
<h2 class="font-headline text-3xl text-on-surface mb-2">Masuk ke Akun Anda</h2>
<p class="font-body text-on-surface-variant text-sm">Silakan masukkan kredensial Anda untuk melanjutkan.</p>
</div>

<form method="POST" action="{{ route('login') }}" class="space-y-5">
    @csrf

<!-- Email Field -->
<div class="flex flex-col gap-2">
<label class="font-label text-sm font-medium text-on-surface-variant" for="email">Email</label>
<div class="relative flex items-center">
<span class="material-symbols-outlined absolute left-4 text-outline">mail</span>
<input class="w-full h-12 pl-12 pr-4 py-3 rounded-lg bg-surface-container-low border-none focus:ring-2 focus:ring-primary text-on-surface transition-shadow" id="email" name="email" value="{{ old('email') }}" required type="email"/>
</div>
@if($errors->has('email'))
    <span class="text-sm text-error mt-1">{{ $errors->first('email') }}</span>
@endif
</div>
<!-- Password Field -->
<div class="flex flex-col gap-2">
<label class="font-label text-sm font-medium text-on-surface-variant" for="password">Password</label>
<div class="relative flex items-center">
<span class="material-symbols-outlined absolute left-4 text-outline">lock</span>
<input class="w-full h-12 pl-12 pr-12 py-3 rounded-lg bg-surface-container-low border-none focus:ring-2 focus:ring-primary text-on-surface transition-shadow" id="password" name="password" required type="password"/>
<button class="absolute right-4 text-outline hover:text-primary transition-colors focus:outline-none" type="button">
<span class="material-symbols-outlined">visibility_off</span>
</button>
</div>
@if($errors->has('password'))
    <span class="text-sm text-error mt-1">{{ $errors->first('password') }}</span>
@endif
</div>
<!-- Options Row -->
<div class="flex items-center justify-between pt-1">
<label class="flex items-center gap-2 cursor-pointer group">
<input name="remember" class="rounded border-outline text-primary focus:ring-primary bg-surface-container-low" type="checkbox"/>
<span class="text-sm text-on-surface-variant group-hover:text-on-surface transition-colors">Ingat Saya</span>
</label>
@if (Route::has('password.request'))
<a class="text-sm font-medium text-primary hover:text-primary-container transition-colors" href="{{ route('password.request') }}">Lupa Password?</a>
@endif
</div>
<!-- Submit Button -->
<button class="w-full h-12 mt-6 bg-gradient-to-r from-primary to-primary-container text-on-primary font-body text-sm font-semibold rounded-lg shadow-[0_10px_20px_rgba(15,82,56,0.1)] hover:shadow-[0_15px_30px_rgba(15,82,56,0.2)] transition-all duration-300 transform hover:-translate-y-0.5" type="submit">
                        Masuk
                    </button>
</form>
<!-- Soft Separator -->
<div class="mt-8 pt-6 flex justify-center border-t border-surface-variant/50">
<p class="text-sm text-on-surface-variant">Belum punya akun? <a class="font-medium text-primary hover:text-primary-container transition-colors" href="#">Hubungi Admin</a></p>
</div>
</div>
<!-- Glass Help Badge -->
<div class="absolute bottom-8 right-8 glass-panel px-6 py-3 rounded-full flex items-center gap-3 cursor-pointer hover:bg-surface transition-colors shadow-[0_10px_20px_rgba(15,82,56,0.05)]">
<span class="material-symbols-outlined text-primary">support_agent</span>
<span class="text-sm font-medium text-primary">Bantuan</span>
</div>
</div>
</div>
@endsection
