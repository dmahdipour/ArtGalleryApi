<?php

namespace App\Http\Controllers;

use App\Models\SupportTicket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ContactController extends Controller
{
    public function index()
    {
        return view('ui.contact.index');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'phone' => ['required', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:150'],
            'message' => ['required', 'string', 'min:5', 'max:5000'],
        ], [
            'name.required' => 'لطفاً نام خود را وارد کنید.',
            'phone.required' => 'لطفاً شماره تماس خود را وارد کنید.',
            'email.email' => 'فرمت ایمیل معتبر نیست.',
            'message.required' => 'لطفاً متن پیام خود را وارد کنید.',
            'message.min' => 'متن پیام باید حداقل ۵ کاراکتر باشد.',
            'message.max' => 'متن پیام نمی‌تواند بیشتر از ۵۰۰۰ کاراکتر باشد.',
        ]);

        DB::transaction(function () use ($validated) {
            $message = trim($validated['message']);

            $ticket = SupportTicket::create([
                'user_id' => null,
                'type' => 'message',
                'name' => $validated['name'],
                'phone' => $validated['phone'],
                'email' => $validated['email'] ?? null,
                'subject' => Str::limit(
                    preg_replace('/\s+/', ' ', $message),
                    200
                ),
                'status' => 'new',
                'last_message_at' => now(),
            ]);

            $ticket->messages()->create([
                'sender_id' => null,
                'sender_type' => 'guest',
                'message' => $message,
            ]);
        });

        return redirect()
            ->route('about')
            ->with('success', 'پیام شما با موفقیت ارسال شد. از ارتباط شما سپاسگزاریم.');
    }
}
