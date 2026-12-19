@extends('templates.ui')
@section('title', 'سمفونی رنگ (هنرمندان)')
@section('describe','siteDescribe')

@section('main-content')
@if ($message = Session::get('error'))
    <div class="text-center p-3 text-sm"> {{ $message }} </div>
@endif
{{-- ======================= users ========================= --}}
<main class="mx-auto max-w-[1500px] px-5 py-12 sm:px-8">
    <div class="mb-8 flex items-end justify-between">
        <div>
            <span
                class="text-[10px] tracking-[0.3em]
                text-[#ad873d]"
            >
            </span>
            <h2
                class="mt-2 text-2xl font-semibold
                text-[#17352a] sm:text-3xl"
            >
                هنرمندان
            </h2>
        </div>
        <div class="text-xs text-[#77746d]">
            {{ $users->count() }}
            هنرمند
        </div>
    </div>

    
    {{-- Cards --}}
    <div class="space-y-3 sm:grid sm:grid-cols-2 sm:gap-6 sm:space-y-0 lg:grid-cols-4">
        @forelse($users as $user)
            {{-- Mobile List / Desktop Card --}}
            <article
                class="group overflow-hidden rounded-xl
                border border-[#e7e1d6] bg-white
                shadow-sm transition duration-300
                hover:shadow-lg
                sm:rounded-2xl"
            >
                <a
                    href="{{ route('projectIndex', ['member' => $user->member->uuid]) }}"
                    class="flex items-center gap-4 p-3
                    sm:block sm:p-0"
                >
                    {{-- Image --}}
                    <div
                        class="relative h-24 w-24 shrink-0
                        overflow-hidden rounded-lg
                        sm:h-auto sm:w-full sm:rounded-none"
                    >
                        @if($user->avatar)
                            <img
                                src="{{ asset('storage/' . $user->avatar) }}"
                                alt="{{ $user->name_fa }}"
                                loading="lazy"
                                class="h-full w-full object-cover
                                aspect-square transition duration-700
                                group-hover:scale-105
                                sm:aspect-[4/5]"
                            >
                        @else
                            <div
                                class="flex h-full w-full items-center
                                justify-center bg-[#e9e5dc]
                                aspect-square sm:aspect-[4/5]"
                            >
                                <span class="text-xs text-[#999]">
                                    بدون تصویر
                                </span>
                            </div>
                        @endif

                        {{-- Desktop Hover --}}
                        <div
                            class="absolute inset-x-0 bottom-0 hidden
                            translate-y-full bg-gradient-to-t
                            from-black/80 to-transparent p-5 pt-16
                            text-center text-white transition duration-500
                            group-hover:translate-y-0 sm:block"
                        >
                            <span class="text-xs text-[#e1c37e]">
                                مشاهده آثار
                            </span>
                        </div>
                    </div>

                    {{-- Card Info --}}
                    <div class="min-w-0 flex-1 py-1 sm:px-4 sm:py-5">
                        <div class="flex items-center justify-between gap-2">
                            <h3 class="truncate text-sm font-semibold text-[#8d7650]">
                                {{ $user->member->name_fa }}
                            </h3>
                            {{-- Mobile Arrow --}}
                            <span class="shrink-0 text-[#ad873d] sm:hidden">
                                ←
                            </span>
                        </div>

                        @if($user->member->name_en)
                            <h4 class="mt-1 truncate text-xs text-left text-[#8d7650]">
                                {{ $user->member->name_en }}
                            </h4>
                        @endif

                        <hr class="my-2 border-[#e7e1d6] sm:my-3">
                        <p class="line-clamp-2 text-xs leading-6 text-gray-500">
                            {{ $user->member->activities }}
                        </p>
                        <span class="mt-2 inline-block text-[10px] text-[#ad873d] sm:hidden">
                            مشاهده آثار هنرمند
                        </span>
                    </div>
                </a>
            </article>
        @empty
            <div
                class="col-span-full rounded-2xl
                border border-dashed border-[#d7d0c2]
                py-24 text-center"
            >
                <p class="text-lg text-[#777]">
                    هنرمندی برای نمایش پیدا نشد.
                </p>
                <a
                    href="{{ route('home') }}"
                    class="mt-5 inline-block text-sm
                    text-[#aa8139] hover:underline"
                >
                    رفتن به صفحه اول
                </a>
            </div>
        @endforelse
    </div>
    <!-- Pagination -->
    <div class="mt-12">
        {{ $users->links() }}
    </div>
</main>
@endsection

@section('page-js')
<script>
</script>
@endsection