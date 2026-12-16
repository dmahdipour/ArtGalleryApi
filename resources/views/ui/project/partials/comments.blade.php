    <div id="comments-panel" class="hidden pt-5">
        @auth('web')
            <form method="POST" action="{{ route('comments.store', $item->uuid) }}" class="mb-5" id="new-comment-form">
                @csrf
                <input type="hidden" name="parent_id" id="comment-parent-id" value="">
                <div class="rounded-2xl border border-[#e3dfd5] bg-white p-2 transition focus-within:border-[#b99959] focus-within:ring-1 focus-within:ring-[#b99959]">
                    <div class="flex items-center gap-2" dir="ltr">
                        <button
                            type="submit"
                            aria-label="ارسال دیدگاه"
                            title="ارسال دیدگاه"
                            class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-[#17352a] text-white shadow-sm transition hover:scale-105 hover:bg-[#244b3b] focus:outline-none focus:ring-2 focus:ring-[#cbb982] focus:ring-offset-2"
                        >
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M22 2 11 13" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="m22 2-7 20-4-9-9-4 20-7Z" />
                            </svg>
                        </button>
                        <textarea
                            id="comment-content"
                            name="content"
                            rows="2"
                            required
                            minlength="2"
                            maxlength="3000"
                            dir="rtl"
                            class="min-h-10 w-full resize-y border-0 bg-transparent p-2 text-right text-sm leading-7 text-[#17352a] outline-none ring-0 placeholder:text-[#a39a88] focus:border-0 focus:outline-none focus:ring-0"
                            placeholder="افزودن دیدگاه..."
                        ></textarea>
                    </div>
                    <div id="mention-suggestions" class="relative z-10 hidden max-h-48 overflow-y-auto rounded-lg border border-[#e3dfd5] bg-white shadow-lg"></div>
                </div>
                <div id="selected-mentions"></div>
                @error('content')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
                <div class="mt-2 flex items-center justify-between gap-3">
                    <button type="button" id="cancel-reply" class="hidden text-xs text-gray-500 hover:text-rose-600">لغو پاسخ</button>
                    <span id="comment-form-title" class="text-xs text-[#9a917f]"></span>
                </div>
            </form>
        @endauth

        <div id="comments-list" class="space-y-4">
            @forelse($comments as $comment)
                @include('ui.project.partials.comment-item', ['comment' => $comment, 'depth' => 0])
            @empty
                <p class="py-4 text-center text-sm text-[#8b806d]">هنوز دیدگاهی ثبت نشده است.</p>
            @endforelse
        </div>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const toggle = document.getElementById('comments-toggle');
    const panel = document.getElementById('comments-panel');
    const textarea = document.getElementById('comment-content');
    const suggestions = document.getElementById('mention-suggestions');
    const selected = document.getElementById('selected-mentions');
    const parentInput = document.getElementById('comment-parent-id');
    const formTitle = document.getElementById('comment-form-title');
    const cancelReply = document.getElementById('cancel-reply');
    let timer;

    const openComments = (scroll = false, focusComposer = false) => {
        if (!panel || !toggle) return;
        panel.classList.remove('hidden');
        toggle.setAttribute('aria-expanded', 'true');

        if (scroll) {
            panel.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }

        if (focusComposer && textarea) {
            // Wait until the hidden panel is visible before focusing the textarea.
            requestAnimationFrame(() => {
                textarea.focus({ preventScroll: true });
                const end = textarea.value.length;
                textarea.setSelectionRange(end, end);
            });
        }
    };

    toggle?.addEventListener('click', () => {
        const isOpen = toggle.getAttribute('aria-expanded') === 'true';
        if (isOpen) {
            panel.classList.add('hidden');
            toggle.setAttribute('aria-expanded', 'false');
        } else {
            openComments(true, true);
        }
    });

    document.querySelectorAll('[data-reply-to]').forEach(button => {
        button.addEventListener('click', () => {
            openComments();
            if (!textarea || !parentInput) return;
            parentInput.value = button.dataset.replyTo;
            if (formTitle) formTitle.textContent = `پاسخ به ${button.dataset.replyName}`;
            cancelReply?.classList.remove('hidden');
            textarea.value = `@${button.dataset.replyName} `;
            textarea.focus();
            document.getElementById('new-comment-form')?.scrollIntoView({ behavior: 'smooth', block: 'center' });
        });
    });

    cancelReply?.addEventListener('click', () => {
        if (parentInput) parentInput.value = '';
        if (formTitle) formTitle.textContent = '';
        cancelReply.classList.add('hidden');
        if (textarea) textarea.value = '';
    });

    textarea?.addEventListener('input', () => {
        clearTimeout(timer);
        const beforeCursor = textarea.value.slice(0, textarea.selectionStart);
        const match = beforeCursor.match(/(?:^|\s)@([^@\n]{2,})$/u);
        if (!match) {
            suggestions?.classList.add('hidden');
            if (suggestions) suggestions.innerHTML = '';
            return;
        }

        const term = match[1];
        timer = setTimeout(async () => {
            try {
                const response = await fetch(`{{ route('mentions.search') }}?q=${encodeURIComponent(term)}`, {
                    headers: { 'Accept': 'application/json' }
                });
                if (!response.ok) throw new Error('Mention search failed');
                const users = await response.json();
                suggestions.innerHTML = '';
                if (!users.length) {
                    suggestions.classList.add('hidden');
                    return;
                }
                users.forEach(user => {
                    const option = document.createElement('button');
                    option.type = 'button';
                    option.className = 'block w-full px-4 py-2 text-right text-sm hover:bg-[#f7f5ef]';
                    option.textContent = user.name;
                    option.addEventListener('click', () => {
                        const value = textarea.value;
                        const cursor = textarea.selectionStart;
                        const left = value.slice(0, cursor).replace(/@[^@\n]*$/u, `@${user.name} `);
                        textarea.value = left + value.slice(cursor);
                        const hidden = document.createElement('input');
                        hidden.type = 'hidden';
                        hidden.name = 'mentions[]';
                        hidden.value = user.id;
                        hidden.dataset.userId = user.id;
                        if (!selected.querySelector(`[data-user-id="${user.id}"]`)) selected.appendChild(hidden);
                        suggestions.classList.add('hidden');
                        textarea.focus();
                    });
                    suggestions.appendChild(option);
                });
                suggestions.classList.remove('hidden');
            } catch (error) {
                suggestions?.classList.add('hidden');
            }
        }, 250);
    });

    // Open and focus the comment composer when arriving from a project card.
    const queryParams = new URLSearchParams(window.location.search);
    if (queryParams.get('open_comments') === '1') {
        openComments(true, true);
    }

    // Allow notification links such as /project/{uuid}#comment-123 to reveal the thread.
    if (window.location.hash.startsWith('#comment-')) {
        openComments();
        requestAnimationFrame(() => {
            document.querySelector(window.location.hash)?.scrollIntoView({ behavior: 'smooth', block: 'center' });
        });
    }

    // Re-open the comments area after a validation error.
    @if ($errors->has('content'))
        openComments();
    @endif
});
</script>
