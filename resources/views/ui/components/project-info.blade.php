@php
    $likeCount = (int) ($project->likes_count ?? 0);
    $commentCount = (int) ($project->comments_count ?? 0);
    $likedByViewer = (bool) ($project->liked_by_viewer ?? false);
@endphp

<article
    class="group overflow-hidden rounded-2xl
    border border-[#e7e1d6] bg-white
    shadow-sm transition duration-500
    hover:-translate-y-1 hover:shadow-xl"
>
    {{-- Image --}}
    <a
        href="{{ route('projectInfo', $project->uuid) }}"
        class="relative block overflow-hidden"
    >
        @if($project->thumbnail)
            <img
                src="{{ asset('storage/' . $project->thumbnail) }}"
                alt="{{ $project->name_fa }}"
                loading="lazy"
                class="aspect-[4/5] w-full
                object-cover transition duration-700
                group-hover:scale-105"
            >
        @else
            <div
                class="flex aspect-[4/5] items-center
                justify-center bg-[#e9e5dc]"
            >
                <span class="text-sm text-[#999]">
                    بدون تصویر
                </span>
            </div>
        @endif

        {{-- Hover --}}
        <div
            class="absolute inset-x-0 bottom-0
            translate-y-full bg-gradient-to-t
            from-black/70 to-transparent p-5 pt-16
            text-white transition duration-500
            group-hover:translate-y-0"
        >
            <span class="text-xs text-[#e1c37e]">
                مشاهده اثر
            </span>
        </div>
    </a>

    {{-- Card Info --}}
    <div class="p-5">
        <h3 class="text-lg font-semibold text-[#24352d]">
            {{ $project->name_fa }}

            @if($project->member)
                <span class="text-sm text-gold">
                    ({{ $project->member->name_fa }})
                </span>
            @endif

            <span class="text-sm">
                - {{ $project->year }}
            </span>
        </h3>

        <div class="mt-3 flex flex-wrap items-center gap-2 text-xs text-[#85827a]">

            @if($project->technique)
                <a
                    href="{{ route('projectTag', [
                        'tag' => 'technique',
                        'id' => $project->technique->id
                    ]) }}"
                    title="تکنیک {{ $project->technique->name_fa }}"
                >
                    {{ $project->technique->name_fa }}
                </a>
            @endif

            @if($project->style)
                <span class="text-[#c5bba9]">|</span>

                <a
                    href="{{ route('projectTag', [
                        'tag' => 'style',
                        'id' => $project->style->id
                    ]) }}"
                    title="سبک {{ $project->style->name_fa }}"
                >
                    {{ $project->style->name_fa }}
                </a>
            @endif

            @if($project->subject)
                <span class="text-[#c5bba9]">|</span>

                <a
                    href="{{ route('projectTag', [
                        'tag' => 'subject',
                        'id' => $project->subject->id
                    ]) }}"
                    title="موضوع {{ $project->subject->name_fa }}"
                >
                    {{ $project->subject->name_fa }}
                </a>
            @endif

        </div>

        {{-- Likes and comments --}}
        <div class="mt-4 flex items-center gap-5 border-t border-[#eee9df] pt-3">

            @auth('web')
                <form
                    method="POST"
                    action="{{ route('projects.like', $project->uuid) }}"
                    data-like-form
                >
                    @csrf

                    <button
                        type="submit"
                        data-like-button
                        aria-label="{{ $likedByViewer ? 'لغو پسندیدن تابلو' : 'پسندیدن تابلو' }}"
                        title="{{ $likedByViewer ? 'لغو پسندیدن' : 'پسندیدن' }}"
                        class="inline-flex items-center gap-1.5 rounded-lg text-sm transition hover:scale-105 focus:outline-none focus:ring-2 focus:ring-rose-200 {{ $likedByViewer ? 'text-rose-600' : 'text-[#6f746d] hover:text-rose-600' }}"
                    >
                        <svg
                            data-like-icon
                            class="h-5 w-5"
                            viewBox="0 0 24 24"
                            fill="{{ $likedByViewer ? 'currentColor' : 'none' }}"
                            stroke="currentColor"
                            stroke-width="1.7"
                            aria-hidden="true"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                d="M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.7l-1.1-1.1a5.5 5.5 0 0 0-7.8 7.8l1.1 1.1L12 21l7.8-7.5 1.1-1.1a5.5 5.5 0 0 0-.1-7.8Z"
                            />
                        </svg>

                        <span
                            data-like-count
                            class="font-semibold tabular-nums"
                        >
                            {{ number_format($likeCount) }}
                        </span>
                    </button>
                </form>
            @else
                <div
                    class="inline-flex items-center gap-1.5 text-sm text-[#6f746d]"
                    aria-label="تعداد پسندیدن‌ها"
                >
                    <svg
                        class="h-5 w-5"
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="1.7"
                        aria-hidden="true"
                    >
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            d="M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.7l-1.1-1.1a5.5 5.5 0 0 0-7.8 7.8l1.1 1.1L12 21l7.8-7.5 1.1-1.1a5.5 5.5 0 0 0-.1-7.8Z"
                        />
                    </svg>

                    <span class="font-semibold tabular-nums">
                        {{ number_format($likeCount) }}
                    </span>
                </div>
            @endauth

            <a
                href="{{ route('projectInfo', $project->uuid) }}?open_comments=1#comments-panel"
                aria-label="مشاهده {{ number_format($commentCount) }} نظر و پاسخ"
                title="مشاهده نظرات"
                class="inline-flex items-center gap-1.5 rounded-lg text-sm text-[#6f746d] transition hover:scale-105 hover:text-[#17352a] focus:outline-none focus:ring-2 focus:ring-[#cbb982]"
            >
                <svg
                    class="h-5 w-5"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="1.7"
                    aria-hidden="true"
                >
                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        d="M7.5 8.25h9m-9 3.75h5.25M12 3.75c-4.556 0-8.25 3.134-8.25 7 0 1.95.98 3.713 2.56 4.98-.19 1.18-.7 2.26-1.56 3.27 1.83-.09 3.45-.64 4.7-1.52.81.18 1.67.27 2.55.27 4.556 0 8.25-3.134 8.25-7s-3.694-7-8.25-7Z"
                    />
                </svg>

                <span class="font-semibold tabular-nums">
                    {{ number_format($commentCount) }}
                </span>
            </a>
        </div>
    </div>
</article>
