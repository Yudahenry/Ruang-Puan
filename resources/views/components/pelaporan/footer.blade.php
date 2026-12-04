<footer class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-8 border-t border-line flex flex-col md:flex-row items-center justify-between text-xs text-muted space-y-4 md:space-y-0 pb-8 mt-16">
    <div class="flex items-center space-x-2">
        <div class="flex items-center space-x-2">
            <x-logo size="sm" :tagline="false" />
        </div>
    </div>
    
    <div class="italic text-muted font-serif">
        "Ruang untuk didengar. Bekal untuk melangkah."
    </div>
    
    <div class="flex items-center space-x-6 text-muted">
        <a href="{{ route('direktori.index') }}" class="hover:text-plum transition">Direktori bantuan</a>
    </div>
</footer>