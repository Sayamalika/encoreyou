@php
    $badgeClass = match ($status) {
        'aktif', 'disetujui', 'terverifikasi', 'lunas', 'selesai', 'berhasil', 'checkin' => 'badge-ok',
        'menunggu', 'diajukan', 'menunggu_bayar', 'pending', 'refund_sebagian' => 'badge-warn',
        'ditolak', 'nonaktif', 'batal', 'gagal' => 'badge-bad',
        'refund' => 'badge-info',
        default => 'badge-muted',
    };
@endphp
<span class="badge {{ $badgeClass }}">{{ str_replace('_', ' ', $status) }}</span>
