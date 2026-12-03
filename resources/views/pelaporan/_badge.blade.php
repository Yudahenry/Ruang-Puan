@php
    $warna = [
        'diterima'              => 'bg-sky-100 text-sky-800 border-sky-200',
        'diverifikasi'          => 'bg-indigo-100 text-indigo-800 border-indigo-200',
        'diproses'              => 'bg-amber-100 text-amber-800 border-amber-200',
        'diteruskan_ke_lembaga' => 'bg-violet-100 text-violet-800 border-violet-200',
        'diteruskan'            => 'bg-soft text-plum border-line',
        'diterima_instansi'     => 'bg-blue-100 text-blue-800 border-blue-200',
        'ditangani'             => 'bg-indigo-100 text-indigo-800 border-indigo-200',
        'menunggu_verifikasi'   => 'bg-amber-100 text-amber-800 border-amber-200',
        'selesai'               => 'bg-emerald-100 text-emerald-800 border-emerald-200',
        'ditolak'               => 'bg-rose-100 text-rose-800 border-rose-200',
        'ditutup'               => 'bg-soft text-plum border-line',
    ];
@endphp
<span class="inline-flex px-3 py-1 rounded-xl border text-[11px] font-semibold {{ $warna[$status] ?? 'bg-soft text-plum border-line' }}">
    {{ \App\Models\Laporan::labelStatus($status) }}
</span>
