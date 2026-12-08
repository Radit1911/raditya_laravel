@props(['status'])

@php
    $map = [
        'pending' => 'badge-warn',
        'diterima' => 'badge-info',
        'dikirim' => 'badge-info',
        'selesai' => 'badge-ok',
        'aktif' => 'badge-ok',
        'nonaktif' => 'badge-muted',
        'draft' => 'badge-muted',
        'published' => 'badge-info',
        'baik' => 'badge-ok',
        'rusak' => 'badge-ng',
        'perbaikan' => 'badge-warn',
    ];
    $class = $map[$status] ?? 'badge-muted';
@endphp

<span class="badge {{ $class }}">{{ __('status.' . $status) }}</span>
