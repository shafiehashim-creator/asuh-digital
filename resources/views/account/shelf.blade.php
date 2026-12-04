<x-layouts.account title="Rak buku saya" heading="Rak buku saya" intro="Buku yang dibaca keluarga dan buku yang dibeli." :$activePass :$pendingPass :$shelfOpen :$plusUpgradePrice>
    <div class="space-y-6">
        <div class="flex flex-wrap items-center justify-between gap-3">
            @if ($canReadAll)
                <p class="text-ink/80">Langganan anda membuka <strong>semua buku</strong> dalam katalog.</p>
            @endif
            <a href="{{ route('catalog.index') }}" class="btn-gelap">{{ $canReadAll ? 'Pilih buku lain' : 'Lihat katalog' }}</a>
        </div>

        @if ($recentBooks->isNotEmpty())
            <section aria-labelledby="recent-heading">
                <h2 id="recent-heading" class="mb-3 font-display text-xl font-bold text-plum">📖 Sambung membaca</h2>
                <x-bookshelf :books="$recentBooks" :$progress />
            </section>
        @endif

        @if ($ownedBooks->isNotEmpty())
            <section aria-labelledby="owned-heading">
                <h2 id="owned-heading" class="mb-3 font-display text-xl font-bold text-plum">🛍️ Buku yang dibeli</h2>
                <x-bookshelf :books="$ownedBooks" :$progress />
            </section>
        @endif

        @if ($recentBooks->isEmpty() && $ownedBooks->isEmpty())
            <div class="rounded-3xl border-2 border-dashed border-ink/30 bg-white p-8 text-center">
                <p class="text-4xl" aria-hidden="true">📚</p>
                <p class="mt-2 text-ink/80">
                    {{ $canReadAll ? 'Rak masih kosong. Pilih buku pertama untuk anak anda dalam katalog.' : 'Rak anda masih kosong. Buku yang dibeli atau dibaca akan dipaparkan di sini.' }}
                </p>
            </div>
        @endif
    </div>
</x-layouts.account>
