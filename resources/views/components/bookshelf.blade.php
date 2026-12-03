@props(['books', 'progress' => [], 'label' => null])

{{--
    The family's shelf drawn as a real bookcase (user decision 2026-12-03):
    books stand on wooden planks against a soft back wall, each cover with a
    spine shadow, a reading bar when a child has started it, and the title on
    a label under the plank. Grid cells sit edge to edge so the planks join up.
    $progress maps book id to the percent a child has read.
--}}
@php
    $palette = ['bg-plum text-white', 'bg-magenta text-white', 'bg-biru text-white', 'bg-oren text-ink', 'bg-kuning text-ink'];
@endphp

<div {{ $attributes->class(['overflow-hidden rounded-3xl border-2 border-ink bg-[#4A2C86] p-2 shadow-[0_4px_0_var(--color-ink)] sm:p-3']) }}>
    <div class="rounded-2xl bg-gradient-to-b from-[#F3EFFF] to-lavender px-2 pt-4 shadow-[inset_0_6px_14px_rgba(35,31,32,0.18)] sm:px-4">
        @if ($label)
            <p class="mb-2 px-1 font-display text-sm font-extrabold tracking-wide text-plum uppercase">{{ $label }}</p>
        @endif
        <ul class="grid grid-cols-3 sm:grid-cols-4 lg:grid-cols-6">
            @foreach ($books as $book)
                @php
                    $percent = $progress[$book->id] ?? null;
                @endphp
                <li class="flex flex-col">
                    <a href="{{ route('reader.show', $book) }}" class="group flex flex-1 flex-col"
                        aria-label="Baca {{ $book->localTitle() }}{{ $percent !== null ? ', '.$percent.'% dibaca' : '' }}">
                        {{-- The book standing on the plank --}}
                        <div class="flex flex-1 items-end justify-center px-2 pt-2 sm:px-3">
                            <div class="relative w-full origin-bottom overflow-hidden rounded-r-md rounded-l-sm shadow-[4px_4px_8px_rgba(35,31,32,0.35)] transition duration-200 motion-safe:group-hover:-translate-y-2 motion-safe:group-hover:-rotate-2 motion-safe:group-focus-visible:-translate-y-2">
                                <div class="aspect-[3/4]">
                                    @if ($book->cover_path)
                                        <img src="{{ Storage::disk('public')->url($book->cover_path) }}" alt="" loading="lazy" class="h-full w-full object-cover">
                                    @else
                                        <div class="flex h-full w-full flex-col justify-between p-2 {{ $palette[$book->id % count($palette)] }}">
                                            <span class="font-display text-[10px] font-bold tracking-wide uppercase opacity-80">ASUH</span>
                                            <span class="font-display text-sm leading-tight font-extrabold">{{ $book->localTitle() }}</span>
                                        </div>
                                    @endif
                                </div>
                                {{-- Spine: a darker strip and a crease on the left edge --}}
                                <span class="pointer-events-none absolute inset-y-0 left-0 w-[9%] bg-gradient-to-r from-black/35 via-black/10 to-white/15" aria-hidden="true"></span>
                                <span class="pointer-events-none absolute inset-y-0 left-[9%] w-px bg-white/30" aria-hidden="true"></span>
                                @if ($percent !== null)
                                    <span class="absolute inset-x-0 bottom-0 h-1.5 bg-white/70" aria-hidden="true">
                                        <span class="block h-full bg-biru" style="width: {{ max(4, $percent) }}%"></span>
                                    </span>
                                @endif
                            </div>
                        </div>
                        {{-- The plank --}}
                        <div class="relative mt-0 h-3 bg-gradient-to-b from-[#E0B07A] to-[#C08850] shadow-[0_6px_8px_-2px_rgba(35,31,32,0.35)]" aria-hidden="true">
                            <span class="absolute inset-x-0 top-0 h-px bg-white/50"></span>
                            <span class="absolute inset-x-0 bottom-0 h-1 bg-[#8E5D30]"></span>
                        </div>
                        {{-- The label under the plank --}}
                        <div class="h-[5.25rem] px-1 pt-2 text-center sm:h-[5.75rem]">
                            <p class="line-clamp-2 text-xs leading-snug font-bold text-ink group-hover:text-plum sm:text-sm">{{ $book->localTitle() }}</p>
                            <p class="mt-0.5 text-xs font-bold text-biru">
                                {{ $percent !== null ? $percent.'% dibaca' : 'Baca' }}
                            </p>
                        </div>
                    </a>
                </li>
            @endforeach
            @php
                // Empty spots finish the last row so its plank runs the whole width (3, 4 or 6 a row).
                $count = $books->count();
                $missing = ['base' => (3 - $count % 3) % 3, 'sm' => (4 - $count % 4) % 4, 'lg' => (6 - $count % 6) % 6];
            @endphp
            @for ($i = 0; $i < max($missing); $i++)
                <li @class([
                    'flex flex-col',
                    'hidden' => $i >= $missing['base'],
                    'sm:flex' => $i < $missing['sm'] && $i >= $missing['base'],
                    'sm:hidden' => $i >= $missing['sm'] && $i < $missing['base'],
                    'lg:flex' => $i < $missing['lg'],
                    'lg:hidden' => $i >= $missing['lg'],
                ]) aria-hidden="true">
                    <div class="flex-1"></div>
                    <div class="relative h-3 bg-gradient-to-b from-[#E0B07A] to-[#C08850] shadow-[0_6px_8px_-2px_rgba(35,31,32,0.35)]">
                        <span class="absolute inset-x-0 top-0 h-px bg-white/50"></span>
                        <span class="absolute inset-x-0 bottom-0 h-1 bg-[#8E5D30]"></span>
                    </div>
                    <div class="h-[5.25rem] sm:h-[5.75rem]"></div>
                </li>
            @endfor
        </ul>
    </div>
</div>
