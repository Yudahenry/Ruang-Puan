@props(['materi'])
@if ($materi->gambar_url)
    <img src="{{ $materi->gambar_url }}" alt="{{ $materi->judul }}" loading="lazy" {{ $attributes }}>
@else
    <div {{ $attributes->class(['bg-soft', 'flex', 'items-center', 'justify-center', 'text-muted']) }} role="img" aria-label="Materi ini belum memiliki gambar">
        <svg class="w-10 h-10 opacity-50" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/></svg>
    </div>
@endif
