@extends('layouts.admin')

@section('admin-content')
<div class="bg-white rounded-2xl border border-line p-8">

    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold text-plum">
                Kelola Direktori Lembaga Bantuan
            </h1>
            <p class="text-sm text-muted mt-1">
                Tambah dan kelola daftar lembaga mitra, UPTD PPA, LBH, dan rumah aman.
            </p>
        </div>

        <a href="{{ route('admin.direktori.create') }}"
           class="px-4 py-2 bg-plum-dark hover:bg-plum text-white font-medium rounded-full text-sm">
            + Tambah Lembaga
        </a>
    </div>

    @if(session('success'))
        <div class="mb-4 p-3 rounded-xl bg-green-100 text-green-700 text-sm">
            {{ session('success') }}
        </div>
    @endif

    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse text-sm">
            <thead>
                <tr class="bg-soft text-plum border-b border-line">
                    <th class="p-3">Nama Lembaga</th>
                    <th class="p-3">Jenis Layanan</th>
                    <th class="p-3">Wilayah</th>
                    <th class="p-3">Kontak</th>
                    <th class="p-3">Status</th>
                    <th class="p-3 text-center">Aksi</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-line">
                @forelse($lembagas as $lembaga)
                    <tr class="hover:bg-page">
                        <td class="p-3 font-medium text-plum">
                            {{ $lembaga->nama }}
                        </td>

                        <td class="p-3">
                            {{ strtoupper(str_replace('_', ' ', $lembaga->jenis_layanan)) }}
                        </td>

                        <td class="p-3">
                            {{ $lembaga->wilayah }}
                        </td>

                        <td class="p-3">
                            {{ $lembaga->kontak ?? '-' }}
                        </td>

                        <td class="p-3">
                            @if($lembaga->status === 'aktif')
                                <span class="px-3 py-1 rounded-xl bg-green-100 text-green-700 text-xs font-semibold">
                                    Aktif
                                </span>
                            @else
                                <span class="px-3 py-1 rounded-xl bg-soft text-muted text-xs font-semibold">
                                    Nonaktif
                                </span>
                            @endif
                        </td>

                        <td class="p-3">
                            <div class="flex items-center justify-center gap-2">

                                <a href="{{ route('admin.direktori.edit', $lembaga->id) }}"
                                   class="px-3 py-1 rounded-xl bg-blue-100 text-blue-700 hover:bg-blue-200 text-xs font-semibold">
                                    Edit
                                </a>

                                <form action="{{ route('admin.direktori.toggle-status', $lembaga->id) }}"
                                      method="POST">
                                    @csrf
                                    @method('PATCH')

                                    <button type="submit"
                                            class="px-3 py-1 rounded-xl text-xs font-semibold
                                            {{ $lembaga->status === 'aktif'
                                                ? 'bg-yellow-100 text-yellow-700 hover:bg-yellow-200'
                                                : 'bg-green-100 text-green-700 hover:bg-green-200' }}">
                                        {{ $lembaga->status === 'aktif' ? 'Nonaktifkan' : 'Aktifkan' }}
                                    </button>
                                </form>

                                <form action="{{ route('admin.direktori.destroy', $lembaga->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('Yakin ingin menghapus lembaga ini?')">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="px-3 py-1 rounded-xl bg-red-100 text-red-700 hover:bg-red-200 text-xs font-semibold">
                                        Hapus
                                    </button>
                                </form>

                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="p-6 text-center text-muted">
                            Belum ada lembaga bantuan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $lembagas->links() }}
    </div>

</div>
@endsection
