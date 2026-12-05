@extends('templates.ui')

@section('main-content')

<div class="min-h-screen bg-[#faf9f5] py-12 md:py-20" dir="rtl">
    <div class="container mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="mb-12 text-center">
            <h1 class="text-3xl font-bold text-[#17352a] md:text-4xl">
               SAMFONY RANG
            </h1>
            <div class="mx-auto mt-5 h-1 w-64 rounded-full bg-[#cbb982]"></div>
        </div>
        <div class="grid grid-cols-1 gap-0 lg:grid-cols-2 lg:gap-0">
            <section id="about"
                class="relative overflow-hidden rounded-3xl border border-[#e3dfd5] bg-white p-7 shadow-sm md:p-10">
                <div class="absolute -left-16 -top-16 h-48 w-48 rounded-full bg-[#cbb982]/10"></div>
                <div class="relative">
                    <h2 class="mb-3 text-2xl font-bold text-[#17352a] md:text-3xl">
                        سمفونی رنگ
                    </h2>
                    <p class="mb-8 text-lg font-medium text-[#8d7650]">
                        روایتی از هنر، رنگ و احساس
                    </p>
                    <div class="space-y-6 leading-8 text-gray-600">
                        <p>
                            سمفونی رنگ فضایی برای نمایش، معرفی و روایت آثار هنری است؛
                            جایی که هنرمندان می‌توانند حاصل خلاقیت و نگاه هنری خود را
                            با علاقه‌مندان هنر به اشتراک بگذارند.
                        </p>
                        <div>
                            <h3 class="mb-2 text-lg font-bold text-[#17352a]">
                                هنر، فراتر از تصویر
                            </h3>
                            <p>
                                هر اثر هنری داستانی از اندیشه، احساس و خلاقیت هنرمند
                                را در خود جای داده است. باور داریم که هر اثر شایسته
                                دیده‌شدن و هر هنرمند شایسته فرصتی برای معرفی است.
                            </p>
                        </div>
                        <div>
                            <h3 class="mb-3 text-lg font-bold text-[#17352a]">
                                اهداف ما
                            </h3>
                            <ul class="space-y-3">
                                <li class="flex items-start gap-3">
                                    <span class="mt-1 text-[#cbb982]">✦</span>
                                    <span>معرفی هنرمندان و نمایش آثار هنری آن‌ها</span>
                                </li>
                                <li class="flex items-start gap-3">
                                    <span class="mt-1 text-[#cbb982]">✦</span>
                                    <span>ایجاد ارتباط میان هنرمندان و علاقه‌مندان هنر</span>
                                </li>
                                <li class="flex items-start gap-3">
                                    <span class="mt-1 text-[#cbb982]">✦</span>
                                    <span>فراهم‌کردن بستری برای معرفی و عرضه آثار هنری</span>
                                </li>
                                <li class="flex items-start gap-3">
                                    <span class="mt-1 text-[#cbb982]">✦</span>
                                    <span>کمک به دیده‌شدن ارزش و زیبایی هنر و خلاقیت</span>
                                </li>
                            </ul>
                        </div>
                        <p class="border-r-4 border-[#cbb982] pr-4 font-medium text-[#17352a]">
                            سمفونی رنگ؛ جایی برای شنیدن روایت رنگ‌ها و دیدن جهان از نگاه هنرمندان.
                        </p>
                    </div>
                </div>
            </section>
            <section id="contact"
                class="rounded-3xl border border-[#e3dfd5] bg-white p-7 shadow-sm md:p-10">
                <div class="mb-8">
                    <h2 class="text-2xl font-bold text-[#17352a]">
                        با ما در ارتباط باشید
                    </h2>
                    <p class="mt-3 leading-7 text-gray-500">
                        اگر پرسشی دارید، پیشنهادی برای ما دارید یا مایلید با مجموعه
                        سمفونی رنگ در ارتباط باشید، پیام خود را از طریق فرم زیر ارسال کنید.
                    </p>
                </div>
                @if(session('success'))
                    <div class="mb-6 rounded-xl border border-green-200 bg-green-50 p-4 text-sm leading-7 text-green-800">
                        {{ session('success') }}
                    </div>
                @endif
                @if($errors->any())
                    <div class="mb-6 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
                        لطفاً خطاهای فرم را بررسی کنید.
                    </div>
                @endif
                <form action="{{ route('contact.store') }}" method="POST" class="space-y-5">
                    @csrf
                    <div>
                        <label for="name" class="mb-2 block text-sm font-semibold text-gray-700">
                            نام و نام خانوادگی
                            <span class="text-red-500">*</span>
                        </label>
                        <input
                            type="text"
                            id="name"
                            name="name"
                            value="{{ old('name') }}"
                            required
                            maxlength="150"
                            placeholder="نام خود را وارد کنید"
                            class="w-full rounded-xl border border-[#e3dfd5] bg-[#faf9f5] px-4 py-3 text-sm text-gray-700 outline-none transition focus:border-[#8d7650] focus:ring-2 focus:ring-[#cbb982]/30"
                        >
                        @error('name')
                            <p class="mt-2 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label for="phone" class="mb-2 block text-sm font-semibold text-gray-700">
                            شماره تماس
                            <span class="text-red-500">*</span>
                        </label>
                        <input
                            type="tel"
                            id="phone"
                            name="phone"
                            value="{{ old('phone') }}"
                            required
                            maxlength="30"
                            placeholder="مثلاً 09123456789"
                            class="w-full rounded-xl border border-[#e3dfd5] bg-[#faf9f5] px-4 py-3 text-sm text-gray-700 outline-none transition focus:border-[#8d7650] focus:ring-2 focus:ring-[#cbb982]/30"
                        >
                        @error('phone')
                            <p class="mt-2 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label for="email" class="mb-2 block text-sm font-semibold text-gray-700">
                            ایمیل
                            <span class="text-xs font-normal text-gray-400">(اختیاری)</span>
                        </label>
                        <input
                            type="email"
                            id="email"
                            name="email"
                            value="{{ old('email') }}"
                            maxlength="150"
                            placeholder="example@email.com"
                            dir="ltr"
                            class="w-full rounded-xl border border-[#e3dfd5] bg-[#faf9f5] px-4 py-3 text-left text-sm text-gray-700 outline-none transition focus:border-[#8d7650] focus:ring-2 focus:ring-[#cbb982]/30"
                        >
                        @error('email')
                            <p class="mt-2 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label for="message" class="mb-2 block text-sm font-semibold text-gray-700">
                            متن پیام
                            <span class="text-red-500">*</span>
                        </label>
                        <textarea
                            id="message"
                            name="message"
                            rows="5"
                            required
                            minlength="5"
                            maxlength="5000"
                            placeholder="پیام خود را اینجا بنویسید..."
                            class="w-full resize-y rounded-xl border border-[#e3dfd5] bg-[#faf9f5] px-4 py-3 text-sm leading-7 text-gray-700 outline-none transition focus:border-[#8d7650] focus:ring-2 focus:ring-[#cbb982]/30"
                        >{{ old('message') }}</textarea>
                        @error('message')
                            <p class="mt-2 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                    <button
                        type="submit"
                        class="flex w-full items-center justify-center gap-3 rounded-xl bg-[#17352a] px-6 py-4 font-semibold text-white transition hover:bg-[#244b3b] focus:outline-none focus:ring-2 focus:ring-[#cbb982] focus:ring-offset-2"
                    >
                        <span>ارسال پیام</span>
                        <span class="text-[#cbb982]">←</span>
                    </button>
                    <p class="text-center text-xs leading-6 text-gray-400">
                        اطلاعات شما صرفاً برای پیگیری و پاسخ‌گویی به پیام ارسالی استفاده می‌شود.
                    </p>
                </form>
            </section>
        </div>
    </div>
</div>

@endsection
