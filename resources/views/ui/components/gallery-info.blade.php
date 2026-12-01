
@php
    $cover = $gallery->cover_image
        ? asset('storage/' . $gallery->cover_image)
        : ($gallery->projects->first()?->thumbnail
            ? asset('storage/' . $gallery->projects->first()->thumbnail)
            : null);
@endphp

<article
    class="group overflow-hidden rounded-2xl border border-[#e7e1d6]
           bg-white shadow-sm transition duration-500
           hover:-translate-y-1 hover:shadow-xl"
>
    <a
        href="{{ route('galleryInfo', $gallery->slug) }}"
        class="relative block overflow-hidden"
    >
        @if($cover)
            <img
                src="{{ $cover }}"
                alt="{{ $gallery->title }}"
                loading="lazy"
                class="aspect-[4/3] w-full object-cover
                       transition duration-700 group-hover:scale-105"
            >
        @else
            <div class="flex aspect-[4/3] items-center justify-center bg-[#e9e5dc]">
                <span class="text-sm text-[#999]">بدون تصویر</span>
            </div>
        @endif

        <div
            class="absolute inset-0 flex items-center justify-center
                   bg-black/0 transition duration-500
                   group-hover:bg-black/30"
        >
            <span
                class="translate-y-4 rounded-full border border-white/70
                       px-6 py-2 text-sm text-white opacity-0
                       transition duration-500 group-hover:translate-y-0
                       group-hover:opacity-100"
            >
                مشاهده گالری
            </span>
        </div>

        <div
            class="absolute bottom-4 right-4 rounded-full
                   bg-[#17352a]/90 px-4 py-2 text-xs text-white"
        >
            {{ $gallery->projects->count() }} اثر
        </div>
    </a>

    <div class="p-5">
        <h3 class="text-lg font-bold text-[#17352a]">
            <a
                href="{{ route('galleryInfo', $gallery->slug) }}"
                class="transition hover:text-[#b38c3f]"
            >
                {{ $gallery->title }}
            </a>
        </h3>

        @if($gallery->description)
            <p class="mt-3 line-clamp-2 text-sm leading-7 text-[#77746d]">
                {{ $gallery->description }}
            </p>
        @endif

        <div class="mt-5 flex items-center justify-between">
            <span class="text-xs text-[#a28a5d]">
                مجموعه آثار
            </span>

            <a
                href="{{ route('galleryInfo', $gallery->slug) }}"
                class="inline-flex items-center gap-2 text-sm
                       font-semibold text-[#17352a]
                       transition hover:text-[#b38c3f]"
            >
                مشاهده آثار
                <span>←</span>
            </a>
        </div>
    </div>
</article>
