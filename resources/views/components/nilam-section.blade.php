@props(['books' => null])

{{--
    Program NILAM (Nadi Ilmu Amalan Membaca, KPM): pupils log what they read
    in AINS NILAM, where "Buku / e-Buku" is a reading type, with a summary and
    the lesson learned. The national target is around 40 readings a year.
    User decision 2026-12-01: speak to parents about NILAM on the sales pages.
--}}
<section {{ $attributes->class(['mx-auto max-w-5xl px-4']) }} aria-labelledby="nilam-heading">
    <div class="overflow-hidden rounded-3xl border-2 border-ink bg-white shadow-[0_6px_0_var(--color-ink)]">
        <div class="grid gap-6 bg-kuning px-5 py-7 sm:px-8 md:grid-cols-[1fr_auto] md:items-center">
            <div>
                <p class="text-sm font-extrabold tracking-wide text-plum uppercase">📒 {{ __('Program NILAM sekolah') }}</p>
                <h2 id="nilam-heading" class="mt-2 font-display text-3xl leading-tight font-extrabold text-ink sm:text-4xl">{{ __('Cikgu minta rekod NILAM, tapi buku di rumah dah habis dibaca?') }}</h2>
                <p class="mt-3 max-w-2xl text-lg font-semibold">
                    {{ __('Sasaran NILAM sekitar 40 bahan bacaan setahun. Itu hampir sebuah buku seminggu.') }}
                    @if ($books)
                        {{ __('Dengan ASUH Digital, anak ada :count e-book Islamik di rak sendiri, dan tajuk baharu terus ditambah.', ['count' => $books]) }}
                    @else
                        {{ __('Dengan ASUH Digital, anak ada rak e-book Islamik sendiri, dan tajuk baharu terus ditambah.') }}
                    @endif
                </p>
            </div>
            <div class="hidden rounded-2xl border-2 border-ink bg-white px-5 py-4 text-center md:block" aria-hidden="true">
                <p class="font-display text-5xl font-extrabold text-magenta">1</p>
                <p class="text-sm font-extrabold">{{ __('buku seminggu') }}</p>
                <p class="mt-1 text-xs font-bold text-ink/70">{{ __('= sasaran NILAM tercapai') }}</p>
            </div>
        </div>

        <ul class="grid gap-4 p-5 sm:grid-cols-2 sm:p-8">
            @foreach ([
                ['📱', __('e-Buku boleh direkod'), __('Dalam AINS NILAM, murid boleh memilih jenis bahan “Buku / e-Buku”. Bacaan di ASUH direkod seperti buku biasa: tajuk, penulis dan penerbit tertera pada setiap buku.')],
                ['✍️', __('Senang tulis ringkasan dan pengajaran'), __('Setiap buku ASUH ada nilai murni yang jelas. Kuiz selepas membaca membantu anak faham jalan cerita sebelum menulis ringkasan dan pengajaran dengan ayat sendiri.')],
                ['🕌', __('Bacaan yang ibu bapa yakin'), __('Semua buku disemak syariah. Setiap tajuk dalam rekod NILAM anak ialah bacaan yang membentuk akhlak, bukan sekadar cukupkan bilangan.')],
                ['📊', __('Ibu bapa nampak progres'), __('Lihat buku yang dibaca dan minit membaca setiap anak dalam akaun anda, dan terima laporan bacaan mingguan melalui e-mel.')],
            ] as [$icon, $title, $text])
                <li class="flex gap-3">
                    <span class="grid size-11 shrink-0 place-items-center rounded-full border-2 border-ink bg-lavender text-xl" aria-hidden="true">{{ $icon }}</span>
                    <div>
                        <p class="font-display text-lg font-bold text-plum">{{ $title }}</p>
                        <p class="text-ink/85">{{ $text }}</p>
                    </div>
                </li>
            @endforeach
        </ul>

        <div class="flex flex-col gap-3 border-t-2 border-ink/10 px-5 py-5 sm:flex-row sm:items-center sm:justify-between sm:px-8">
            <p class="text-xs text-ink/70">{{ __('ASUH Digital tidak bersekutu dengan KPM. Cara merekod NILAM ditetapkan oleh sekolah, jadi semak dengan guru NILAM anak anda.') }}</p>
            <a href="{{ route('pass.show') }}" class="btn-utama shrink-0">{{ __('Mula kumpul bacaan NILAM') }}</a>
        </div>
    </div>
</section>
