@php
    $viewer = auth()->guard('web')->user();

    $likedByViewer = $viewer
        ? $item->likes()->where('user_id', $viewer->id)->exists()
        : false;

    $likeCount = (int) $item->likes()->count();

    $countReplies = function ($comment) use (&$countReplies) {
        return $comment->replies->sum(function ($reply) use (&$countReplies) {
            return 1 + $countReplies($reply);
        });
    };

    $commentCount = $comments->sum(function ($comment) use (&$countReplies) {
        return 1 + $countReplies($comment);
    });
@endphp

<section id="artwork-interactions" class="mx-auto my-5 w-full max-w-2xl px-5">
    <div class="flex items-center justify-center gap-8 border-y border-[#e8e2d5] py-3">

        @auth('web')
            <form
                method="POST"
                action="{{ route('projects.like', $item->uuid) }}"
                data-like-form
            >
                @csrf

                <button
                    type="submit"
                    data-like-button
                    aria-label="{{ $likedByViewer ? 'لغو پسندیدن تابلو' : 'پسندیدن تابلو' }}"
                    title="{{ $likedByViewer ? 'لغو پسندیدن' : 'پسندیدن' }}"
                    class="inline-flex items-center gap-2 text-sm transition hover:scale-105 {{ $likedByViewer ? 'text-rose-600' : 'text-[#17352a]' }}"
                >
                    <svg
                        data-like-icon
                        class="h-6 w-6"
                        viewBox="0 0 24 24"
                        fill="{{ $likedByViewer ? 'currentColor' : 'none' }}"
                        stroke="currentColor"
                        stroke-width="1.7"
                    >
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            d="M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.7l-1.1-1.1a5.5 5.5 0 0 0-7.8 7.8l1.1 1.1L12 21l7.8-7.5 1.1-1.1a5.5 5.5 0 0 0-.1-7.8Z"
                        />
                    </svg>

                    <span data-like-count class="font-semibold tabular-nums">
                        {{ number_format($likeCount) }}
                    </span>
                </button>
            </form>
        @else
            <div
                class="inline-flex items-center gap-2 text-sm text-[#17352a]"
                aria-label="تعداد پسندیدن‌ها"
            >
                <svg
                    class="h-6 w-6"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="1.7"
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

        <button
            type="button"
            id="comments-toggle"
            aria-controls="comments-panel"
            aria-expanded="false"
            class="inline-flex items-center gap-2 text-sm text-[#17352a] transition hover:scale-105"
        >
            <svg
                class="h-6 w-6"
                viewBox="0 0 24 24"
                fill="none"
                stroke="currentColor"
                stroke-width="1.7"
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
        </button>

    </div>
</section>
