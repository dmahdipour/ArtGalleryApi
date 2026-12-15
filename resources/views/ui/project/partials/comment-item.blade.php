@php
    $commentUser = $comment->user;
    $displayName = $comment->display_name;
@endphp
<article id="comment-{{ $comment->id }}" class="rounded-xl border border-[#ebe6dc] bg-white p-4" style="margin-right: {{ min($depth * 18, 54) }}px">
    <div class="flex items-start justify-between gap-3">
        <div class="min-w-0">
            <div class="flex flex-wrap items-center gap-2">
                <span class="font-bold text-[#17352a]">{{ $displayName }}</span>
                <span class="text-xs text-[#9a917f]">{{ $comment->created_at?->diffForHumans() }}</span>
            </div>
            <p class="mt-2 whitespace-pre-line break-words text-sm leading-7 text-[#514d44]">{{ $comment->content }}</p>
        </div>
        @auth('web')
            <button type="button" data-reply-to="{{ $comment->id }}" data-reply-name="{{ $displayName }}" class="shrink-0 text-xs font-bold text-[#8d7650] hover:text-[#17352a]">پاسخ</button>
        @endauth
    </div>

    @if($comment->replies->isNotEmpty())
        <div class="mt-4 space-y-3 border-r-2 border-[#e8dfc9] pr-3">
            @foreach($comment->replies as $reply)
                @include('ui.project.partials.comment-item', ['comment' => $reply, 'depth' => $depth + 1])
            @endforeach
        </div>
    @endif
</article>
