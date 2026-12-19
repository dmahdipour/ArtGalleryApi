@php
    $cover = $gallery->cover_image
        ? asset('storage/' . $gallery->cover_image)
        : ($gallery->projects->first()?->thumbnail
            ? asset('storage/' . $gallery->projects->first()->thumbnail)
            : null);
@endphp

<article
    class="group overflow-hidden rounded-xl border border-[#e7e1d6]
           bg-white shadow-sm transition duration-300
           hover:shadow-lg sm:rounded-2xl"
>
    <a
        href="{{ route('galleryInfo', $gallery->slug) }}"
        class="flex items-center gap-4 p-3
               sm:block sm:p-0"
    >
        {{-- Image --}}
        <div
            class="relative h-24 w-24 shrink-0 overflow-hidden
                   rounded-lg sm:h-auto sm:w-full sm:rounded-none"
        >
            @if($cover)
                <img
                    src="{{ $cover }}"
                    alt="{{ $gallery->title }}"
                    loading="lazy"
                    class="h-full w-full aspect-square object-cover
                           transition duration-700 group-hover:scale-105
                           sm:aspect-[4/3]"
                >
            @else
                <div
                    class="flex aspect-square h-full w-full items-center
                           justify-center bg-[#e9e5dc]
                           sm:aspect-[4/3]"
                >
                    <span class="text-xs text-[#999]">
                        بدون تصویر
                    </span>
                </div>
            @endif

            {{-- Desktop Hover --}}
            <div
                class="absolute inset-0 hidden items-center justify-center
                       bg-black/0 transition duration-500
                       group-hover:bg-black/30 sm:flex"
            >
                <span
                    class="translate-y-4 rounded-full border border-white/70
                           px-6 py-2 text-sm text-white opacity-0
                           transition duration-500
                           group-hover:translate-y-0
                           group-hover:opacity-100"
                >
                    مشاهده گالری
                </span>
            </div>

            {{-- Project Count --}}
            <div
                class="absolute bottom-2 right-2 rounded-full
                       bg-[#17352a]/90 px-2 py-1 text-[10px]
                       text-white sm:bottom-4 sm:right-4
                       sm:px-4 sm:py-2 sm:text-xs"
            >
                {{ $gallery->projects->count() }} اثر
            </div>
        </div>

        {{-- Gallery Info --}}
        <div class="min-w-0 flex-1 p-1 sm:p-5">

            <div class="flex items-center justify-between gap-2">
                <h3
                    class="truncate text-sm font-bold text-[#17352a]
                           sm:text-lg"
                >
                    {{ $gallery->title }}
                </h3>

                <span class="shrink-0 text-[#ad873d] sm:hidden">
                    ←
                </span>
            </div>

            @if($gallery->description)
                <p
                    class="mt-2 line-clamp-2 text-xs leading-6
                           text-[#77746d] sm:mt-3 sm:text-sm sm:leading-7"
                >
                    {{ $gallery->description }}
                </p>
            @else
                <p class="mt-2 text-xs text-[#a28a5d] sm:hidden">
                    مجموعه آثار هنری
                </p>
            @endif

            <div
                class="mt-3 flex items-center justify-between
                       sm:mt-5"
            >
                <span class="hidden text-xs text-[#a28a5d] sm:inline">
                    مجموعه آثار
                </span>

                <span
                    class="inline-flex items-center gap-2 text-xs
                           font-semibold text-[#17352a]
                           transition group-hover:text-[#b38c3f]
                           sm:text-sm"
                >
                    مشاهده آثار
                    <span>←</span>
                </span>
            </div>
        </div>
    </a>
</article>
