@extends('layouts.admin')

@section('admin-content')
<div class="max-w-3xl mx-auto bg-white rounded-2xl border border-line p-8 my-6">
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-plum">Buat Materi Edukasi Baru</h1>
        <p class="text-sm text-muted mt-1">Publikasikan artikel atau panduan edukasi untuk pengguna.</p>
    </div>

    @if($errors->any())
        <div class="mb-6 bg-danger-100 border border-danger-600 text-danger-600 p-3 rounded-xl text-sm">
            <ul class="list-disc list-inside">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('admin.edukasi.store') }}" enctype="multipart/form-data" class="space-y-6">
        @csrf

        <div>
            <label for="judul" class="block text-sm font-medium text-plum mb-1">Judul Materi</label>
            <input id="judul" type="text" name="judul" value="{{ old('judul') }}" required placeholder="Contoh: Memahami Hak Hukum Korban KDRT"
                class="w-full rounded-xl border-line bg-page focus:border-mauve focus:ring-mauve px-3 py-2 text-plum border text-sm">
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label for="kategori_id" class="block text-sm font-medium text-plum mb-1">Kategori</label>
                <select id="kategori_id" name="kategori_id" required
                    class="w-full rounded-xl border-line bg-page focus:border-mauve focus:ring-mauve px-3 py-2 text-plum border text-sm">
                    <option value="">-- Pilih Kategori --</option>
                    @foreach($kategoris as $kat)
                        <option value="{{ $kat->id }}" @selected(old('kategori_id') == $kat->id)>{{ $kat->nama_kategori }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="jenis_konten" class="block text-sm font-medium text-plum mb-1">Jenis Konten</label>
                <select id="jenis_konten" name="jenis_konten" required
                    class="w-full rounded-xl border-line bg-page focus:border-mauve focus:ring-mauve px-3 py-2 text-plum border text-sm">
                    <option value="artikel" @selected(old('jenis_konten') == 'artikel')>Artikel</option>
                    <option value="infografis" @selected(old('jenis_konten') == 'infografis')>Infografis</option>
                    <option value="video" @selected(old('jenis_konten') == 'video')>Video</option>
                </select>
            </div>
        </div>

        <div>
            <label for="gambar" class="block text-sm font-medium text-plum mb-1">Gambar sampul (opsional)</label>
            <input id="gambar" type="file" name="gambar" accept="image/jpeg,image/png,image/webp"
                class="block w-full text-sm text-muted file:mr-3 file:rounded-full file:border-0 file:bg-soft file:px-4 file:py-2 file:text-sm file:font-semibold file:text-plum hover:file:bg-sand">
            <p class="mt-1 text-xs text-muted">JPG, PNG, atau WEBP, maksimal 2 MB. Gambar berbentuk lebar (misalnya 16:9) paling pas. Tanpa gambar, artikel tampil dengan panel polos.</p>
            <img id="pratinjau-gambar" class="hidden mt-3 max-h-48 rounded-xl border border-line" alt="Pratinjau gambar">
        </div>

        <div>
            <label for="file_url" class="block text-sm font-medium text-plum mb-1">Tautan lampiran atau video (opsional)</label>
            <input id="file_url" type="url" name="file_url" value="{{ old('file_url') }}" placeholder="https://..."
                class="w-full rounded-xl border-line bg-page focus:border-mauve focus:ring-mauve px-3 py-2 text-plum border text-sm">
        </div>

        <div>
            <label class="block text-sm font-medium text-plum mb-1">Isi / Konten Materi</label>
            <div class="rounded-xl border border-line bg-white">
                <div id="editor-isi" style="min-height: 280px; font-size: 15px;"></div>
            </div>
            <input type="hidden" id="isi" name="isi" value="{{ old('isi') }}">
        </div>

        <div>
            <label for="status" class="block text-sm font-medium text-plum mb-1">Status Publikasi</label>
            <select id="status" name="status" required
                class="w-full rounded-xl border-line bg-page focus:border-mauve focus:ring-mauve px-3 py-2 text-plum border text-sm">
                <option value="draft" @selected(old('status') == 'draft')>Draft (Simpan sementara)</option>
                <option value="terbit" @selected(old('status') == 'terbit')>Terbit (Publikasikan sekarang)</option>
            </select>
        </div>

        <div class="flex items-center justify-end space-x-4 pt-4 border-t border-line">
            <a href="{{ route('admin.edukasi.index') }}" class="px-4 py-2 text-sm text-muted hover:text-mauve-dark font-medium">Batal</a>
            <button type="submit" class="px-6 py-2.5 bg-plum-dark hover:bg-plum text-white font-medium rounded-full text-sm transition">
                Simpan Materi
            </button>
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
        modules: {
            toolbar: [
                [{ header: [2, 3, false] }],
                ['bold', 'italic', 'underline', 'strike'],
                [{ list: 'ordered' }, { list: 'bullet' }],
                ['blockquote', 'link'],
                [{ align: [] }],
                ['clean']
            ]
        }
    });
    if (input.value) { quill.root.innerHTML = input.value; }
    input.form.addEventListener('submit', function (e) {
        if (quill.getText().trim().length === 0) {
            e.preventDefault();
            alert('Isi materi wajib diisi.');
            return;
        }
        input.value = quill.root.innerHTML;
    });
})();
</script>
<script>
(function () {
    var input = document.getElementById('gambar');
    var img = document.getElementById('pratinjau-gambar');
    if (!input || !img) return;
    input.addEventListener('change', function () {
        var f = input.files && input.files[0];
        if (!f) { img.classList.add('hidden'); return; }
        img.src = URL.createObjectURL(f);
        img.classList.remove('hidden');
    });
})();
</script>
@endsection
