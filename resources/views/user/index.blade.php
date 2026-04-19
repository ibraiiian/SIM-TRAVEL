@extends('layouts.app')

@section('title', 'Manajemen Pengguna')

@section('content')
<div class="flex flex-col md:flex-row justify-between items-start md:items-end mb-8 gap-4">
    <div>
        <nav aria-label="Breadcrumb" class="flex text-sm text-on-surface-variant mb-2 font-label">
            <ol class="inline-flex items-center space-x-1 md:space-x-3">
                <li class="inline-flex items-center">
                    <a class="hover:text-primary transition-colors" href="{{ route('dashboard') }}">Dashboard</a>
                </li>
                <li>
                    <div class="flex items-center">
                        <span class="material-symbols-outlined text-sm mx-1">chevron_right</span>
                        <span class="text-primary font-medium">Kelola User</span>
                    </div>
                </li>
            </ol>
        </nav>
        <h1 class="text-3xl font-headline font-bold text-primary-container">Manajemen Pengguna</h1>
    </div>
    <a href="{{ route('user.create') }}" class="flex items-center gap-2 px-6 py-2.5 bg-primary text-on-primary rounded-lg shadow-sm hover:shadow-md transition-all font-medium text-sm">
        <span class="material-symbols-outlined text-lg">person_add</span>
        Tambah User
    </a>
</div>

<x-alert />

<!-- Filter Bar -->
<div class="bg-surface-container-lowest rounded-xl shadow-sm border border-outline-variant/30 p-4 mb-6">
    <form action="{{ route('user.index') }}" method="GET" class="flex flex-col md:flex-row gap-4 items-end">
        <div class="flex-1 w-full">
            <label class="block text-xs font-label text-on-surface-variant mb-1">Cari Nama/Email</label>
            <div class="relative">
                <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-outline-variant">search</span>
                <input name="q" type="text" placeholder="Ketik kata kunci..." value="{{ request('q') }}"
                    class="w-full bg-surface-container-low border-none rounded-lg py-2 pl-10 pr-4 text-sm text-on-surface focus:ring-2 focus:ring-primary-container h-10"/>
            </div>
        </div>
        <div class="w-full md:w-48">
            <label class="block text-xs font-label text-on-surface-variant mb-1">Filter Role</label>
            <select name="role" class="w-full bg-surface-container-low border-none rounded-lg text-sm text-on-surface focus:ring-2 focus:ring-primary-container h-10">
                <option value="">Semua Role</option>
                <option value="super_admin" {{ request('role') == 'super_admin' ? 'selected' : '' }}>Super Admin</option>
                <option value="admin_operasional" {{ request('role') == 'admin_operasional' ? 'selected' : '' }}>Admin Ops</option>
                <option value="pelanggan" {{ request('role') == 'pelanggan' ? 'selected' : '' }}>Pelanggan</option>
            </select>
        </div>
        <div>
            <button type="submit" class="h-10 px-6 bg-primary-container text-on-primary rounded-lg text-sm font-medium hover:bg-primary transition-colors flex items-center gap-2">
                <span class="material-symbols-outlined text-sm">filter_list</span>
                Saring
            </button>
        </div>
    </form>
</div>

<!-- Table Area -->
<div class="bg-surface-container-lowest rounded-xl shadow-sm border border-outline-variant/30 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-surface-container-low text-on-surface-variant text-xs uppercase tracking-wider font-label border-b border-surface-container-high/50">
                    <th class="px-6 py-4 font-medium">User Profile</th>
                    <th class="px-6 py-4 font-medium">Role Akses</th>
                    <th class="px-6 py-4 font-medium">Tanggal Daftar</th>
                    <th class="px-6 py-4 font-medium text-center">Status</th>
                    <th class="px-6 py-4 font-medium text-right">Opsi</th>
                </tr>
            </thead>
            <tbody class="text-sm font-body text-on-surface divide-y divide-surface-container-high/50">
                @forelse($users as $user)
                <tr class="hover:bg-surface-container-low/50 transition-colors">
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-full bg-secondary-fixed text-on-secondary-fixed flex items-center justify-center font-bold uppercase shadow-sm">
                                {{ substr($user->name, 0, 1) }}
                            </div>
                            <div class="flex flex-col">
                                <span class="font-medium text-on-surface">{{ $user->name }}</span>
                                <span class="text-xs text-on-surface-variant">{{ $user->email }}</span>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4">
                        @php $roleName = $user->roles->pluck('name')->first(); @endphp
                        @if($roleName === 'super_admin')
                            <span class="bg-tertiary-container text-on-tertiary-container px-2 py-1 rounded text-xs font-bold uppercase tracking-wider">Super Admin</span>
                        @elseif($roleName === 'admin_operasional')
                            <span class="bg-primary-fixed text-on-primary-fixed-variant px-2 py-1 rounded text-xs font-bold uppercase tracking-wider">Admin Ops</span>
                        @else
                            <span class="bg-surface-variant text-on-surface-variant px-2 py-1 rounded text-xs px-2 font-medium capitalize">Pelanggan</span>
                        @endif
                    </td>
                    <td class="px-6 py-4 text-on-surface-variant">
                        {{ \Carbon\Carbon::parse($user->created_at)->format('d M Y') }}
                    </td>
                    <td class="px-6 py-4 text-center">
                        @if($user->is_active)
                            <span class="inline-flex items-center gap-1 text-[10px] bg-secondary-fixed text-on-secondary-fixed px-2 py-0.5 rounded-full font-bold uppercase tracking-wider">
                                <span class="w-1.5 h-1.5 rounded-full bg-primary"></span> Aktif
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1 text-[10px] bg-error-container text-on-error-container px-2 py-0.5 rounded-full font-bold uppercase tracking-wider">
                                <span class="w-1.5 h-1.5 rounded-full bg-error"></span> Nonaktif
                            </span>
                        @endif
                    </td>
                    <td class="px-6 py-4 text-right">
                        <div class="flex items-center justify-end gap-2">
                            <a href="{{ route('user.edit', $user->id) }}" class="p-1.5 text-primary hover:bg-primary-container hover:text-on-primary rounded transition-colors" title="Edit">
                                <span class="material-symbols-outlined text-[20px]">edit_note</span>
                            </a>
                            @if(auth()->id() !== $user->id && $user->is_active)
                            <form action="{{ route('user.destroy', $user->id) }}" method="POST" class="inline" onsubmit="return confirm('Nonaktifkan akun ini? Pengguna tidak akan bisa login.');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="p-1.5 text-error hover:bg-error-container hover:text-on-error-container rounded transition-colors" title="Nonaktifkan">
                                    <span class="material-symbols-outlined text-[20px]">person_off</span>
                                </button>
                            </form>
                            @else
                            <button disabled class="p-1.5 text-outline-variant cursor-not-allowed" title="Mengamankan diri sendiri/sudah nonaktif">
                                <span class="material-symbols-outlined text-[20px]">person_off</span>
                            </button>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-6 py-8 text-center text-on-surface-variant font-medium">Belum ada pengguna ditemukan.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="px-6 py-4 border-t border-surface-container-high/50 bg-surface-container-lowest">
        {{ $users->links() }}
    </div>
</div>
@endsection
