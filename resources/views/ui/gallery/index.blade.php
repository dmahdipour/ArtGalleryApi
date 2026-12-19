@extends('templates.ui')
@section('title', $title)
@section('describe', 'مجموعه گالری‌های هنری سمفونی رنگ')
@section('main-content')

<main dir="rtl" class="min-h-screen bg-[#faf9f5]">
    <section class="mx-auto max-w-[1500px] px-5 py-12 sm:px-8 sm:py-14">
        {{-- Header --}}
        <div class="mb-8 flex items-end justify-between sm:mb-9">
            <div>
                <span class="text-xs text-[#ad873d]">
                    مجموعه‌ها
                </span>

                <h2 class="mt-2 text-2xl font-bold text-[#17352a] sm:text-3xl">
                    گالری‌های منتشرشده
                </h2>
            </div>
            <span class="text-xs text-[#77746d]">
                {{ $galleries->count() }} گالری
            </span>
        </div>

        {{-- Galleries --}}
        @forelse($galleries as $gallery)
            @if($loop->first)
                <div
                    class="space-y-3
                           sm:grid sm:grid-cols-2 sm:gap-7
                           sm:space-y-0 lg:grid-cols-3"
                >
            @endif
                @include('ui.components.gallery-info', [
                    'gallery' => $gallery
                ])
            @if($loop->last)
                </div>
            @endif
        @empty
            <div
                class="rounded-2xl border border-dashed
                       border-[#d7d0c2] py-24 text-center"
            >
                <div class="text-5xl text-[#c6a45e]">
                    ✦
                </div>
                <h3 class="mt-5 text-xl font-bold text-[#17352a]">
                    هنوز گالری‌ای منتشر نشده است
                </h3>
                <p class="mt-3 text-sm text-[#77746d]">
                    به‌زودی مجموعه‌های هنری جدیدی در این بخش قرار خواهند گرفت.
                </p>
            </div>
        @endforelse
    </section>
</main>

@endsection

@section('page-js')
<script>
</script>
@endsection
