@extends('layouts.admin')
@section('title', 'Ubah Materi')

@section('admin-content')
<style>
    .ed-wrap{max-width:860px}
    .ed-field{margin-bottom:20px}
    .ed-field label{display:block;font-size:14px;font-weight:600;margin-bottom:6px;color:#53364B}
    .ed-field input,.ed-field select{width:100%;border:1px solid #EBE1DB;background:#F6F2EF;border-radius:10px;padding:10px 12px;font-size:14px;color:#53364B}
    .ed-field input:focus,.ed-field select:focus{outline:none;border-color:#53364B;box-shadow:0 0 0 2px rgba(83,54,75,.2)}
    .ed-err{background:#fde8e8;color:#9b1c1c;border-radius:10px;padding:12px 16px;margin-bottom:20px;font-size:14px}
    .ed-btns{display:flex;gap:12px;margin-top:8px}
    .ed-simpan{background:#53364B;color:#fff;font-weight:700;border:0;border-radius:999px;padding:12px 28px;cursor:pointer}
    .ed-batal{background:#F3EDE9;color:#53364B;font-weight:700;border-radius:999px;padding:12px 28px;text-decoration:none}
    #editor-isi{height:320px;background:#fff;font-size:16px}
    .ql-toolbar.ql-snow{border-radius:10px 10px 0 0;background:#F6F2EF;border-color:#EBE1DB}
    .ql-container.ql-snow{border-radius:0 0 10px 10px;border-color:#EBE1DB}
</style>

<div class="ed-wrap">
    <h1 style="font-size:26px;font-weight:700;margin-bottom:20px">Ubah Materi</h1>

    @if ($errors->any())
        <div class="ed-err">
            @foreach ($errors->all() as $e)<div>{{ $e }}</div>@endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('admin.edukasi.update', $materi->id) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="ed-field">
            <label for="judul">Judul Materi</label>
            <input id="judul" type="text" name="judul" value="{{ old('judul', $materi->judul) }}" required placeholder="Contoh: Memahami Hak Hukum Korban KDRT">
        </div>

        <div class="ed-field">
            <label for="kategori_id">Kategori</label>
            <select id="kategori_id" name="kategori_id" required>
                @foreach($kategoris as $kat)
                    <option value="{{ $kat->id }}" @selected(old('kategori_id', $materi->kategori_id) == $kat->id)>{{ $kat->nama_kategori }}</option>
                @endforeach
            </select>
        </div>

        <div class="ed-field">
            <label for="jenis_konten">Jenis Konten</label>
            <select id="jenis_konten" name="jenis_konten" required>
                <option value="artikel" @selected(old('jenis_konten', $materi->jenis_konten) == 'artikel')>Artikel</option>
                <option value="infografis" @selected(old('jenis_konten', $materi->jenis_konten) == 'infografis')>Infografis</option>
                <option value="video" @selected(old('jenis_konten', $materi->jenis_konten) == 'video')>Video</option>
            </select>
        </div>

        <div class="ed-field">
            <label for="gambar">Gambar sampul (opsional)</label>
            @if($materi->gambar_url)
                <img src="{{ $materi->gambar_url }}" alt="Gambar saat ini" style="max-height:180px;border-radius:12px;border:1px solid #EBE1DB;margin-bottom:10px;display:block">
                <label style="font-weight:500;display:flex;align-items:center;gap:8px;margin-bottom:10px">
                    <input type="checkbox" name="hapus_gambar" value="1" style="width:auto"> Hapus gambar ini
                </label>
            @endif
            <input id="gambar" type="file" name="gambar" accept="image/jpeg,image/png,image/webp">
            <p style="font-size:12px;color:#6F5A69;margin-top:6px">JPG, PNG, atau WEBP, maksimal 2 MB. Memilih gambar baru akan menggantikan yang lama.</p>
            <img id="pratinjau-gambar" class="hidden" style="margin-top:10px;max-height:180px;border-radius:12px" alt="Pratinjau gambar">
        </div>

        <div class="ed-field">
            <label for="file_url">Tautan lampiran atau video (opsional)</label>
            <input id="file_url" type="url" name="file_url" value="{{ old('file_url', $materi->file_url) }}" placeholder="https://...">
        </div>

        <div class="ed-field">
            <label>Isi / Konten Materi</label>
            <div id="editor-isi"></div>
            <input type="hidden" id="isi" name="isi" value="{{ old('isi', $materi->isi) }}">
        </div>

        <div class="ed-field">
            <label for="status">Status</label>
            <select id="status" name="status" required>
                <option value="draft" @selected(old('status', $materi->status) == 'draft')>Draft (Simpan sementara)</option>
                <option value="terbit" @selected(old('status', $materi->status) == 'terbit')>Terbit (Publikasikan sekarang)</option>
            </select>
        </div>

        <div class="ed-btns">
            <button type="submit" class="ed-simpan">Simpan Perubahan</button>
            <a href="{{ route('admin.edukasi.index') }}" class="ed-batal">Batal</a>
        </div>
    </form>
</div>

<link href="{{ asset('vendor/quill/quill.snow.css') }}" rel="stylesheet">
<script src="{{ asset('vendor/quill/quill.min.js') }}"></script>
<script>
(function () {
    var input = document.getElementById('isi');
    var quill = new Quill('#editor-isi', {
        theme: 'snow',
        placeholder: 'Tuliskan isi materi selengkapnya di sini...',
        modules: { toolbar: [ [{ header: [2, 3, false] }], ['bold','italic','underline','strike'], [{ list: 'ordered' }, { list: 'bullet' }], ['blockquote','link'], [{ align: [] }], ['clean'] ] }
    });
    var awal = input.value || '';
    if (awal && awal === awal.replace(/<[^>]*>/g, '')) {
        awal = '<p>' + awal.replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/\n/g, '</p><p>') + '</p>';
    }
    quill.root.innerHTML = awal;
    input.form.addEventListener('submit', function (e) {
        if (quill.getText().trim().length === 0) { e.preventDefault(); alert('Isi materi wajib diisi.'); return; }
        input.value = quill.root.innerHTML;
    });
})();
</script>
@endsection
