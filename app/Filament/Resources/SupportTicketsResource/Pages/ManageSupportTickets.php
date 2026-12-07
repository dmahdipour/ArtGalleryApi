<?php

namespace App\Filament\Resources\SupportTicketResource\Pages;

use App\Filament\Resources\SupportTicketResource;
use App\Models\SupportTicket;
use Filament\Actions;
use Filament\Resources\Pages\ManageRecords;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ManageSupportTickets extends ManageRecords
{
    protected static string $resource = SupportTicketResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make()
                ->label('ایجاد درخواست جدید')
                ->using(function (array $data): SupportTicket {
                    return DB::transaction(function () use ($data) {
                        $user = auth()->user();
                        $member = $user->member;
                        $message = trim($data['subject']);
                        $ticket = SupportTicket::create([
                            'user_id' => $user->id,
                            'type' => $data['type'],
                            'name' => $member?->name_fa,
                            'phone' => $member?->phone,
                            'email' => $user->email,
                            'subject' => Str::limit(
                                preg_replace('/\s+/', ' ', $message),
                                200
                            ),
                            'status' => 'new',
                            'last_message_at' => now(),
                        ]);

                        $ticket->messages()->create([
                            'sender_id' => $user->id,
                            'sender_type' => 'customer',
                            'message' => $message,
                        ]);

                        return $ticket;
                    });
                })
        ];
    }
}
