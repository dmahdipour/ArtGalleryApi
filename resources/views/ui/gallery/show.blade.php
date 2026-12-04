
@extends('templates.ui')

@section('title', $gallery->title . ' | سمفونی رنگ')
@section('describe', $gallery->description ?? $gallery->title)

@section('main-content')

<main dir="rtl" class="min-h-screen bg-[#faf9f5]">
    <section class="mx-auto max-w-[1200px] px-4 py-10 sm:px-8">

        @if($gallery->projects->isNotEmpty())

            <div
                id="gallery-player"
                class="overflow-hidden rounded-2xl border border-[#e3dfd5] bg-[#17352a] shadow-xl"
                tabindex="0"
            >

                {{-- Progress --}}
                <div id="gallery-progress" class="flex gap-1 px-3 pt-3">
                    @foreach($gallery->projects as $project)
                        <div class="h-1 flex-1 overflow-hidden rounded-full bg-white/20">
                            <div
                                class="gallery-progress-bar h-full w-0 bg-[#d7bd80]"
                                data-index="{{ $loop->index }}"
                            ></div>
                        </div>
                    @endforeach
                </div>

                {{-- Slideshow Image --}}
                <div
                    id="gallery-stage"
                    class="relative flex h-[70svh] min-h-[350px] max-h-[750px] items-center justify-center overflow-hidden bg-[#10271f] sm:h-[75svh] sm:min-h-[550px]"
                >

                    @foreach($gallery->projects as $project)

                        <div
                            class="gallery-slide absolute inset-0 flex items-center justify-center opacity-0 transition-opacity duration-500 {{ $loop->first ? 'active opacity-100' : 'pointer-events-none' }}"
                            data-index="{{ $loop->index }}"
                        >

                            @php
                                $image = $project->image ?: $project->thumbnail;
                            @endphp

                            @if($image)
                                <img
                                    src="{{ asset('storage/' . $image) }}"
                                    alt="{{ $project->name_fa }}"
                                    class="block max-h-full max-w-full object-contain select-none"
                                    draggable="false"
                                >
                            @else
                                <div class="p-10 text-center text-white/50">
                                    تصویری برای این اثر ثبت نشده است.
                                </div>
                            @endif

                            {{-- Artwork Info --}}
                            <div
                                class="pointer-events-none absolute inset-x-0 bottom-0 bg-gradient-to-t from-black/90 via-black/40 to-transparent px-5 pb-6 pt-20 text-white sm:px-10"
                            >
                                <h2 class="text-xl font-bold sm:text-2xl">
                                    {{ $project->name_fa }}
                                </h2>

                                @if($project->member)
                                    <p class="mt-2 text-sm text-white/70">
                                        {{ $project->member->name_fa }}
                                    </p>
                                @endif

                                @if($project->year)
                                    <p class="mt-2 text-xs text-[#d7bd80]">
                                        {{ $project->year }}
                                    </p>
                                @endif
                            </div>

                        </div>

                    @endforeach

                    {{-- Previous --}}
                    <button
                        type="button"
                        id="gallery-prev"
                        aria-label="اثر قبلی"
                        class="absolute right-3 top-1/2 z-20 flex h-11 w-11 -translate-y-1/2 items-center justify-center rounded-full border border-white/30 bg-black/30 text-2xl text-white backdrop-blur transition hover:bg-black/60 sm:right-6"
                    >
                        ‹
                    </button>

                    {{-- Next --}}
                    <button
                        type="button"
                        id="gallery-next"
                        aria-label="اثر بعدی"
                        class="absolute left-3 top-1/2 z-20 flex h-11 w-11 -translate-y-1/2 items-center justify-center rounded-full border border-white/30 bg-black/30 text-2xl text-white backdrop-blur transition hover:bg-black/60 sm:left-6"
                    >
                        ›
                    </button>

                    {{-- Fullscreen --}}
                    <button
                        type="button"
                        id="gallery-fullscreen"
                        aria-label="نمایش تمام صفحه"
                        class="absolute left-4 top-5 z-30 flex h-10 w-10 items-center justify-center rounded-full bg-black/40 text-white transition hover:bg-black/70"
                    >
                        <svg
                            class="h-5 w-5"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="1.7"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                d="M8 3H5a2 2 0 0 0-2 2v3m13-5h3a2 2 0 0 1 2 2v3M3 16v3a2 2 0 0 0 2 2h3m13-5v3a2 2 0 0 1-2 2h-3"
                            />
                        </svg>
                    </button>

                    {{-- Counter --}}
                    <div
                        class="absolute right-4 top-5 z-30 rounded-full bg-black/40 px-4 py-2 text-xs text-white"
                    >
                        <span id="gallery-current">1</span>
                        /
                        <span id="gallery-total">{{ $gallery->projects->count() }}</span>
                    </div>

                </div>

                {{-- Player Controls --}}
                <div
                    id="gallery-controls"
                    class="flex flex-wrap items-center justify-between gap-4 px-5 py-5 text-white sm:px-8"
                >

                    <div class="flex items-center gap-3">
                        <button
                            type="button"
                            id="gallery-play"
                            class="flex h-11 w-11 items-center justify-center rounded-full bg-[#c6a45e] text-[#17352a] transition hover:bg-[#dfc47f]"
                            aria-label="توقف"
                        >
                            <svg
                                id="gallery-pause-icon"
                                class="h-5 w-5"
                                viewBox="0 0 24 24"
                                fill="currentColor"
                            >
                                <path d="M7 5h4v14H7zM15 5h4v14h-4z"/>
                            </svg>

                            <svg
                                id="gallery-play-icon"
                                class="hidden h-5 w-5"
                                viewBox="0 0 24 24"
                                fill="currentColor"
                            >
                                <path d="M7 4v16l13-8z"/>
                            </svg>
                        </button>

                        <span id="gallery-status" class="text-xs text-white/60">
                            پخش خودکار فعال است
                        </span>
                    </div>

                    <div class="text-xs text-white/50">
                        برای توقف، انگشت خود را روی تصویر نگه دارید.
                    </div>

                </div>

            </div>

        @else

            <div class="rounded-2xl border border-dashed border-[#d7d0c2] bg-white py-24 text-center">
                <div class="text-5xl text-[#c6a45e]">✦</div>

                <h2 class="mt-5 text-xl font-bold text-[#17352a]">
                    اثری در این گالری وجود ندارد
                </h2>

                <a
                    href="{{ route('galleryIndex') }}"
                    class="mt-6 inline-block rounded-full bg-[#17352a] px-6 py-3 text-sm text-white transition hover:bg-[#244b3b]"
                >
                    بازگشت به گالری‌ها
                </a>
            </div>

        @endif

    </section>
</main>

@endsection


@section('page-js')

@if($gallery->projects->isNotEmpty())

<style>
    /*
    |--------------------------------------------------------------------------
    | Fullscreen fallback for mobile browsers
    |--------------------------------------------------------------------------
    */

    #gallery-player.is-gallery-fullscreen {
        position: fixed !important;
        inset: 0 !important;
        z-index: 99999 !important;
        width: 100vw !important;
        height: 100vh !important;
        height: 100dvh !important;
        max-width: none !important;
        border-radius: 0 !important;
        overflow: hidden !important;
        display: flex !important;
        flex-direction: column !important;
    }

    #gallery-player.is-gallery-fullscreen #gallery-progress {
        flex-shrink: 0;
    }

    #gallery-player.is-gallery-fullscreen #gallery-stage {
        flex: 1 !important;
        width: 100% !important;
        height: auto !important;
        min-height: 0 !important;
        max-height: none !important;
    }

    #gallery-player.is-gallery-fullscreen #gallery-controls {
        flex-shrink: 0;
    }

    /*
    |--------------------------------------------------------------------------
    | Native fullscreen
    |--------------------------------------------------------------------------
    */

    #gallery-player:fullscreen {
        width: 100vw;
        height: 100vh;
        height: 100dvh;
        max-width: none;
        border-radius: 0;
        overflow: hidden;
        display: flex;
        flex-direction: column;
        background: #17352a;
    }

    #gallery-player:fullscreen #gallery-progress {
        flex-shrink: 0;
    }

    #gallery-player:fullscreen #gallery-stage {
        flex: 1;
        width: 100%;
        height: auto;
        min-height: 0;
        max-height: none;
    }

    #gallery-player:fullscreen #gallery-controls {
        flex-shrink: 0;
    }

    /*
    |--------------------------------------------------------------------------
    | Images
    |--------------------------------------------------------------------------
    */

    #gallery-stage img {
        width: auto;
        height: auto;
        max-width: 100%;
        max-height: 100%;
        object-fit: contain;
        object-position: center;
    }

    /*
    |--------------------------------------------------------------------------
    | Mobile fullscreen
    |--------------------------------------------------------------------------
    */

    @media (max-width: 640px) {
        #gallery-player.is-gallery-fullscreen #gallery-controls,
        #gallery-player:fullscreen #gallery-controls {
            padding-top: 10px;
            padding-bottom: 10px;
        }
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const player = document.getElementById('gallery-player');
    const stage = document.getElementById('gallery-stage');

    const slides = Array.from(
        document.querySelectorAll('.gallery-slide')
    );

    const progressBars = Array.from(
        document.querySelectorAll('.gallery-progress-bar')
    );

    const prevButton = document.getElementById('gallery-prev');
    const nextButton = document.getElementById('gallery-next');
    const playButton = document.getElementById('gallery-play');
    const fullscreenButton = document.getElementById('gallery-fullscreen');

    const currentLabel = document.getElementById('gallery-current');
    const statusLabel = document.getElementById('gallery-status');

    const pauseIcon = document.getElementById('gallery-pause-icon');
    const playIcon = document.getElementById('gallery-play-icon');

    const duration = 5000;

    let currentIndex = 0;
    let isPlaying = true;
    let isHolding = false;

    let startedAt = Date.now();
    let elapsed = 0;
    let animationFrame = null;

    let fallbackFullscreen = false;

    /*
    |--------------------------------------------------------------------------
    | Progress
    |--------------------------------------------------------------------------
    */

    function updateProgress() {

        progressBars.forEach((bar, index) => {

            if (index < currentIndex) {
                bar.style.width = '100%';
            } else {
                bar.style.width = '0%';
            }

        });

    }

    /*
    |--------------------------------------------------------------------------
    | Render slide
    |--------------------------------------------------------------------------
    */

    function renderSlide() {

        slides.forEach((slide, index) => {

            const active = index === currentIndex;

            slide.classList.toggle('opacity-100', active);
            slide.classList.toggle('opacity-0', !active);
            slide.classList.toggle('pointer-events-none', !active);

        });

        currentLabel.textContent = currentIndex + 1;

        elapsed = 0;
        startedAt = Date.now();

        updateProgress();

    }

    /*
    |--------------------------------------------------------------------------
    | Timer
    |--------------------------------------------------------------------------
    */

    function updateTimer() {

        if (!isPlaying || isHolding || document.hidden) {
            animationFrame = null;
            return;
        }

        const now = Date.now();
        const currentElapsed = elapsed + (now - startedAt);

        const percentage = Math.min(
            (currentElapsed / duration) * 100,
            100
        );

        progressBars[currentIndex].style.width = percentage + '%';

        if (currentElapsed >= duration) {
            nextSlide();
            return;
        }

        animationFrame = requestAnimationFrame(updateTimer);

    }

    function startTimer() {

        cancelAnimationFrame(animationFrame);

        if (!isPlaying || isHolding || document.hidden) {
            return;
        }

        startedAt = Date.now();

        animationFrame = requestAnimationFrame(updateTimer);

    }

    /*
    |--------------------------------------------------------------------------
    | Navigation
    |--------------------------------------------------------------------------
    */

    function nextSlide() {

        currentIndex = (currentIndex + 1) % slides.length;

        renderSlide();

        if (isPlaying) {
            startTimer();
        }

    }

    function previousSlide() {

        currentIndex = (currentIndex - 1 + slides.length) % slides.length;

        renderSlide();

        if (isPlaying) {
            startTimer();
        }

    }

    /*
    |--------------------------------------------------------------------------
    | Play / Pause
    |--------------------------------------------------------------------------
    */

    function pause() {

        if (!isPlaying) return;

        elapsed += Date.now() - startedAt;

        isPlaying = false;

        cancelAnimationFrame(animationFrame);

        pauseIcon.classList.add('hidden');
        playIcon.classList.remove('hidden');

        statusLabel.textContent = 'پخش متوقف شده است';

        playButton.setAttribute('aria-label', 'پخش');

    }

    function play() {

        if (isPlaying) return;

        isPlaying = true;

        pauseIcon.classList.remove('hidden');
        playIcon.classList.add('hidden');

        statusLabel.textContent = 'پخش خودکار فعال است';

        playButton.setAttribute('aria-label', 'توقف');

        startTimer();

    }

    function togglePlay() {

        if (isPlaying) {
            pause();
        } else {
            play();
        }

    }

    prevButton.addEventListener('click', previousSlide);
    nextButton.addEventListener('click', nextSlide);
    playButton.addEventListener('click', togglePlay);

    /*
    |--------------------------------------------------------------------------
    | Hold to pause
    |--------------------------------------------------------------------------
    */

    stage.addEventListener('pointerdown', function (event) {

        if (event.target.closest('button')) return;

        isHolding = true;

        if (isPlaying) {

            elapsed += Date.now() - startedAt;

            cancelAnimationFrame(animationFrame);

            statusLabel.textContent = 'پخش موقتاً متوقف شده است';

        }

    });

    function releaseHold() {

        if (!isHolding) return;

        isHolding = false;

        if (isPlaying) {

            statusLabel.textContent = 'پخش خودکار فعال است';

            startTimer();

        }

    }

    stage.addEventListener('pointerup', releaseHold);
    stage.addEventListener('pointercancel', releaseHold);
    stage.addEventListener('pointerleave', releaseHold);

    window.addEventListener('pointerup', releaseHold);

    /*
    |--------------------------------------------------------------------------
    | Fullscreen
    |--------------------------------------------------------------------------
    */

    function isFullscreen() {

        return Boolean(
            document.fullscreenElement ||
            fallbackFullscreen
        );

    }

    async function enterFullscreen() {

        // Native Fullscreen API
        if (player.requestFullscreen) {

            try {

                await player.requestFullscreen();

                return true;

            } catch (error) {

                console.warn('Native fullscreen unavailable:', error);

            }

        }

        // Mobile fallback
        fallbackFullscreen = true;

        player.classList.add('is-gallery-fullscreen');

        document.body.style.overflow = 'hidden';

        return true;

    }

    async function exitFullscreen() {

        // Exit native fullscreen
        if (document.fullscreenElement) {

            try {

                await document.exitFullscreen();

                return;

            } catch (error) {

                console.warn('Exit fullscreen error:', error);

            }

        }

        // Exit fallback fullscreen
        fallbackFullscreen = false;

        player.classList.remove('is-gallery-fullscreen');

        document.body.style.overflow = '';

    }

    fullscreenButton.addEventListener('click', async function (event) {

        event.preventDefault();
        event.stopPropagation();

        if (isFullscreen()) {

            await exitFullscreen();

        } else {

            await enterFullscreen();

        }

    });

    /*
    |--------------------------------------------------------------------------
    | Sync native fullscreen state
    |--------------------------------------------------------------------------
    */

    document.addEventListener('fullscreenchange', function () {

        if (!document.fullscreenElement && fallbackFullscreen) {

            fallbackFullscreen = false;

            player.classList.remove('is-gallery-fullscreen');

            document.body.style.overflow = '';

        }

    });

    /*
    |--------------------------------------------------------------------------
    | Keyboard navigation
    |--------------------------------------------------------------------------
    */

    document.addEventListener('keydown', function (event) {

        if (event.key === 'ArrowRight') {
            previousSlide();
        }

        if (event.key === 'ArrowLeft') {
            nextSlide();
        }

        if (
            event.code === 'Space' &&
            !['INPUT', 'TEXTAREA'].includes(document.activeElement.tagName)
        ) {

            event.preventDefault();

            togglePlay();

        }

        if (event.key === 'Escape' && isFullscreen()) {

            exitFullscreen();

        }

    });

    /*
    |--------------------------------------------------------------------------
    | Pause when page is not visible
    |--------------------------------------------------------------------------
    */

    document.addEventListener('visibilitychange', function () {

        if (document.hidden && isPlaying) {

            elapsed += Date.now() - startedAt;

            cancelAnimationFrame(animationFrame);

            return;

        }

        if (!document.hidden && isPlaying && !isHolding) {

            startTimer();

        }

    });

    /*
    |--------------------------------------------------------------------------
    | Initialize
    |--------------------------------------------------------------------------
    */

    renderSlide();

    startTimer();

});
</script>

@endif

@endsection
