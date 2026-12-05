<div class="space-y-4 max-h-[500px] overflow-y-auto p-2">
    <div class="rounded-xl bg-gray-50 dark:bg-gray-800 p-4 space-y-3">
        <div class="flex justify-between items-center">
            <span class="font-bold">اطلاعات درخواست</span>
            <span class="text-sm text-gray-500">
                شماره {{ $ticket->id }}
            </span>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-sm">
            <div>
                <span class="text-gray-500">نام فرستنده:</span>
                <span class="font-medium">
                    {{ $ticket->contact_name ?? 'ثبت نشده' }}
                </span>
            </div>
            <div>
                <span class="text-gray-500">شماره تماس:</span>
                <span class="font-medium" dir="ltr">
                    {{ $ticket->contact_phone ?? 'ثبت نشده' }}
                </span>
            </div>
            <div>
                <span class="text-gray-500">ایمیل:</span>
                <span class="font-medium">
                    {{ $ticket->email ?? $ticket->user?->email ?? 'ثبت نشده' }}
                </span>
            </div>
            <div>
                <span class="text-gray-500">نوع درخواست:</span>
                <span class="font-medium">
                    {{ $ticket->type === 'callback' ? 'درخواست تماس' : 'ارسال پیام' }}
                </span>
            </div>
            <div>
                <span class="text-gray-500">وضعیت:</span>
                <span class="font-medium">
                    {{ match($ticket->status) {
                        'new' => 'جدید',
                        'in_progress' => 'در حال بررسی',
                        'answered' => 'پاسخ داده شده',
                        'closed' => 'بسته شده',
                        default => 'نامشخص',
                    } }}
                </span>
            </div>
        </div>
    </div>

    <div class="space-y-3">
        <h3 class="font-bold text-sm">
            تاریخچه مکالمات
        </h3>
        @forelse($ticket->messages as $message)
            @php
                $isAdmin = $message->sender_type === 'admin';

                $senderLabel = match ($message->sender_type) {
                    'admin' => 'پشتیبانی',
                    'guest' => 'بازدیدکننده',
                    'customer' => $ticket->contact_name ?? 'کاربر',
                    default => 'نامشخص',
                };
            @endphp

            <div class="flex {{ $isAdmin ? 'justify-start' : 'justify-end' }}">
                <div @class([
                    'max-w-[85%] rounded-xl p-3 space-y-2',
                    'bg-green-50 dark:bg-green-950/40' => $isAdmin,
                    'bg-gray-100 dark:bg-gray-800' => !$isAdmin,
                ])>
                    <div class="flex justify-between items-center gap-4 text-xs">
                        <span class="font-bold">
                            {{ $senderLabel }}
                        </span>
                        <span class="text-gray-500" dir="ltr">
                            {{ $message->created_at->format('Y/m/d H:i') }}
                        </span>
                    </div>
                    <div class="text-sm whitespace-pre-wrap break-words leading-7">{{ $message->message }}</div>
                </div>
            </div>
        @empty
            <div class="text-center text-gray-500 py-8">
                هنوز پیامی برای این درخواست ثبت نشده است.
            </div>
        @endforelse
    </div>
</div>
