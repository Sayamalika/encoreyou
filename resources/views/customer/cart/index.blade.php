@extends('layouts.app')

@section('title', 'Keranjang — EncoreYou')

@section('content')
<div class="page-head">
    <div>
        <h1 class="page-title">Keranjang</h1>
        <p class="page-sub">Maksimal 5 tiket per akun untuk satu konser, termasuk semua kategori dan isi paket. Kuota ditahan saat checkout.</p>
    </div>
</div>

@if ($items === [])
    <div class="panel panel-body text-center">
        <p class="text-[#A7A2AE]">Keranjangmu masih kosong.</p>
        <a href="{{ route('konser.index') }}" class="btn btn-primary mt-4">Jelajahi Konser</a>
    </div>
@else
    <div class="space-y-4">
        @foreach ($items as $item)
            <article class="panel panel-body flex flex-col justify-between gap-5 md:flex-row md:items-center">
                <div class="min-w-0">
                    <p class="font-bold text-white">{{ $item['name'] }}</p>
                    @foreach ($item['details'] as $detail)
                        <p class="mt-1 text-sm text-[#A7A2AE]">{{ $detail }}</p>
                    @endforeach
                    <p class="mt-2 font-mono text-sm text-[#F2BE4A]">
                        Rp{{ number_format((float) $item['unit_price'], 0, ',', '.') }} / item
                    </p>
                    @unless ($item['available'])
                        <p class="mt-2 text-sm font-semibold text-amber-300">Item atau kuotanya sudah tidak tersedia. Hapus item atau kurangi jumlahnya.</p>
                    @endunless
                </div>

                <div class="flex flex-wrap items-center gap-3">
                    <form method="POST" action="{{ route('cart.update', [$item['type'], $item['id']]) }}" class="flex items-center gap-2">
                        @csrf
                        @method('PATCH')
                        <label for="quantity-{{ $item['type'] }}-{{ $item['id'] }}" class="sr-only">Jumlah</label>
                        <input id="quantity-{{ $item['type'] }}-{{ $item['id'] }}" type="number" name="quantity" min="1" max="{{ $item['max_quantity'] }}" value="{{ $item['quantity'] }}" required class="w-20 rounded-lg border border-[#383242] bg-[#16151A] px-2 py-2 text-sm text-white">
                        <button type="submit" class="btn btn-outline btn-sm">Perbarui</button>
                    </form>

                    <form method="POST" action="{{ route('cart.remove', [$item['type'], $item['id']]) }}">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                    </form>

                    <span class="min-w-32 text-right font-mono font-bold text-white">
                        Rp{{ number_format((float) $item['unit_price'] * $item['quantity'], 0, ',', '.') }}
                    </span>
                </div>
            </article>
        @endforeach
    </div>

    <div class="panel panel-body mt-6 flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
        <div>
            <p class="text-sm text-[#A7A2AE]">Total sementara</p>
            <p class="mt-1 font-mono text-2xl font-extrabold text-[#F2BE4A]">Rp{{ number_format($total, 0, ',', '.') }}</p>
        </div>
        <div class="flex flex-wrap gap-3">
            <a href="{{ route('konser.index') }}" class="btn btn-outline">Tambah Konser</a>
            @if (collect($items)->every(fn (array $item) => $item['available']))
                <a href="{{ route('checkout.create') }}" class="btn btn-primary">Lanjut Checkout</a>
            @endif
        </div>
    </div>
@endif
@endsection
