@extends('layouts.app')

@section('title', 'Checkout — EncoreYou')

@section('content')
<div class="page-head">
    <div>
        <h1 class="page-title">Checkout</h1>
        <p class="page-sub">Maksimal 5 tiket per akun untuk satu konser, dihitung dari semua kategori dan isi paket. Kuota ditahan selama 15 menit setelah pesanan dibuat.</p>
    </div>
</div>

<div class="grid gap-6 lg:grid-cols-[minmax(0,7fr)_minmax(320px,5fr)]">
    <section class="panel panel-body">
        <h2 class="panel-header">Data Pemesan</h2>
        <form method="POST" action="{{ route('checkout.store') }}" class="space-y-5">
            @csrf

            @guest
                <div>
                    <label for="nama" class="auth-label">Nama Lengkap</label>
                    <input id="nama" name="nama" type="text" value="{{ old('nama') }}" maxlength="100" required autocomplete="name" class="auth-input">
                    @error('nama')<p class="auth-error">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label for="email" class="auth-label">Email</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" maxlength="100" required autocomplete="email" class="auth-input">
                    @error('email')<p class="auth-error">{{ $message }}</p>@enderror
                    <p class="mt-2 text-xs text-[#A7A2AE]">Email yang sudah terdaftar? <a href="{{ route('login') }}" class="font-bold text-[#F2BE4A] hover:underline">Masuk di sini</a>, keranjangmu tetap tersimpan.</p>
                </div>

                <div>
                    <label for="no_hp" class="auth-label">Nomor HP (opsional)</label>
                    <input id="no_hp" name="no_hp" type="text" value="{{ old('no_hp') }}" maxlength="20" autocomplete="tel" class="auth-input">
                    @error('no_hp')<p class="auth-error">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label for="password" class="auth-label">Buat Password</label>
                    <input id="password" name="password" type="password" required autocomplete="new-password" class="auth-input">
                    @error('password')<p class="auth-error">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label for="password_confirmation" class="auth-label">Konfirmasi Password</label>
                    <input id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password" class="auth-input">
                </div>
            @else
                <div class="rounded-lg border border-[#383242] bg-[#16151A] p-4 text-sm">
                    <p class="font-bold text-white">{{ Auth::user()->nama }}</p>
                    <p class="mt-1 text-[#A7A2AE]">{{ Auth::user()->email }}</p>
                    <p class="text-[#A7A2AE]">{{ Auth::user()->no_hp ?: 'Nomor HP belum diisi' }}</p>
                </div>
            @endguest

            <div>
                <label for="id_metode" class="auth-label">Metode Pembayaran</label>
                @if ($metodes->isNotEmpty())
                    <select id="id_metode" name="id_metode" required class="auth-input">
                        <option value="">Pilih metode pembayaran</option>
                        @foreach ($metodes as $metode)
                            <option value="{{ $metode->id_metode }}" @selected((string) old('id_metode') === (string) $metode->id_metode)>
                                {{ $metode->nama_metode }}
                            </option>
                        @endforeach
                    </select>
                @else
                    <p class="rounded-lg border border-amber-400/40 bg-amber-500/10 p-3 text-sm text-amber-200">Belum ada metode pembayaran aktif. Checkout belum dapat dilakukan.</p>
                @endif
                @error('id_metode')<p class="auth-error">{{ $message }}</p>@enderror
                <p class="mt-2 text-xs text-[#A7A2AE]">Pembayaran diperiksa admin secara manual. Informasi rekening atau instruksi pembayaran belum tersedia di aplikasi.</p>
            </div>

            @if ($canCheckout && $metodes->isNotEmpty())
                <button type="submit" class="btn btn-primary w-full">Buat Pesanan</button>
            @else
                <button type="button" disabled class="btn btn-primary w-full">Periksa Keranjang Sebelum Melanjutkan</button>
            @endif
        </form>
    </section>

    <aside class="panel panel-body h-fit">
        <h2 class="panel-header">Ringkasan Pesanan</h2>
        <div class="space-y-4">
            @foreach ($items as $item)
                <div class="flex justify-between gap-4 border-b border-[#383242] pb-3 text-sm">
                    <div>
                        <p class="font-bold text-white">{{ $item['name'] }}</p>
                        <p class="mt-1 text-[#A7A2AE]">{{ $item['quantity'] }} × Rp{{ number_format((float) $item['unit_price'], 0, ',', '.') }}</p>
                        @unless ($item['available'])
                            <p class="mt-1 text-amber-300">
                                {{ $item['limit_exceeded'] ? 'Batas 5 tiket per akun untuk konser ini terlampaui.' : 'Item tidak tersedia.' }}
                            </p>
                        @endunless
                    </div>
                    <p class="whitespace-nowrap font-mono text-white">Rp{{ number_format((float) $item['unit_price'] * $item['quantity'], 0, ',', '.') }}</p>
                </div>
            @endforeach
        </div>
        <div class="mt-5 flex justify-between gap-4 font-bold">
            <span>Total</span>
            <span class="font-mono text-[#F2BE4A]">Rp{{ number_format($total, 0, ',', '.') }}</span>
        </div>
        <a href="{{ route('cart.index') }}" class="btn btn-outline mt-5 w-full">Kembali ke Keranjang</a>
    </aside>
</div>
@endsection
