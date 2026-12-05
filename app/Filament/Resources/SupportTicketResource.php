<?php

namespace App\Filament\Resources;

use App\Filament\Resources\SupportTicketResource\Pages\ManageSupportTickets;
use App\Models\SupportTicket;
use Filament\Actions\Action;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;

class SupportTicketResource extends Resource
{
    protected static ?string $model = SupportTicket::class;
    protected static string|\BackedEnum|null $navigationIcon =
        Heroicon::OutlinedChatBubbleLeftRight;
    protected static string|\UnitEnum|null $navigationGroup = 'پشتیبانی';
    protected static ?int $navigationSort = 23;
    protected static ?string $navigationLabel = 'درخواست‌ها';
    protected static ?string $modelLabel = 'درخواست پشتیبانی';
    protected static ?string $pluralModelLabel = 'درخواست‌های پشتیبانی';

    /**
     * بررسی دسترسی به بخش پشتیبانی
     */
    public static function canViewAny(): bool
    {
        return auth()->check();
    }

    /**
     * تشخیص مدیر
     */
    protected static function isAdmin(): bool
    {
        return auth()->check() && auth()->user()->hasRole(1);
    }

    /**
     * فرم ایجاد درخواست
     */
    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Select::make('type')
                ->label('نوع درخواست')
                ->options([
                    'message' => 'ارسال پیام',
                    'callback' => 'درخواست تماس',
                ])
                ->default('message')
                ->required(),

            Textarea::make('subject')
                ->label('متن نامه')
                ->placeholder('متن درخواست خود را بنویسید...')
                ->rows(8)
                ->required()
                ->maxLength(10000)
                ->columnSpanFull(),
        ]);
    }

    /**
     * جدول درخواست‌ها
     */
    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id')
                    ->label('شماره')
                    ->sortable(),

                TextColumn::make('contact_name')
                    ->label('فرستنده')
                    ->placeholder('بدون نام'),

                TextColumn::make('contact_phone')
                    ->label('شماره تماس')
                    ->placeholder('ثبت نشده'),

                TextColumn::make('type')
                    ->label('نوع درخواست')
                    ->badge()
                    ->formatStateUsing(fn (?string $state): string => match ($state) {
                        'message' => 'ارسال پیام',
                        'callback' => 'درخواست تماس',
                        default => 'نامشخص',
                    })
                    ->color(fn (?string $state): string => match ($state) {
                        'message' => 'info',
                        'callback' => 'warning',
                        default => 'gray',
                    }),

                TextColumn::make('subject')
                    ->label('موضوع')
                    ->limit(45)
                    ->placeholder('بدون موضوع'),

                TextColumn::make('latestMessage.message')
                    ->label('آخرین پیام')
                    ->limit(50)
                    ->placeholder('بدون پیام'),

                TextColumn::make('status')
                    ->label('وضعیت')
                    ->badge()
                    ->formatStateUsing(fn (?string $state): string => match ($state) {
                        'new' => 'جدید',
                        'in_progress' => 'در حال بررسی',
                        'answered' => 'پاسخ داده شده',
                        'closed' => 'بسته شده',
                        default => 'نامشخص',
                    })
                    ->color(fn (?string $state): string => match ($state) {
                        'new' => 'danger',
                        'in_progress' => 'warning',
                        'answered' => 'success',
                        'closed' => 'gray',
                        default => 'gray',
                    }),

                TextColumn::make('last_message_at')
                    ->label('آخرین فعالیت')
                    ->dateTime('Y/m/d H:i')
                    ->sortable(),

                TextColumn::make('created_at')
                    ->label('تاریخ ثبت')
                    ->dateTime('Y/m/d H:i')
                    ->sortable(),
            ])

            ->filters([
                SelectFilter::make('type')
                    ->label('نوع درخواست')
                    ->options([
                        'message' => 'ارسال پیام',
                        'callback' => 'درخواست تماس',
                    ]),

                SelectFilter::make('status')
                    ->label('وضعیت')
                    ->options([
                        'new' => 'جدید',
                        'in_progress' => 'در حال بررسی',
                        'answered' => 'پاسخ داده شده',
                        'closed' => 'بسته شده',
                    ]),
            ])

            ->recordActions([
                /**
                 * مشاهده مکالمه و ارسال پاسخ
                 */
                Action::make('reply')
                    ->label('مشاهده و پاسخ')
                    ->icon(Heroicon::OutlinedChatBubbleLeftRight)
                    ->color('success')
                    ->modalHeading(
                        fn (SupportTicket $record): string =>
                            "درخواست شماره {$record->id}"
                    )
                    ->modalWidth('3xl')
                    ->modalSubmitActionLabel('ارسال پاسخ')

                    ->modalContent(fn (SupportTicket $record) => view(
                        'filament.support.conversation',
                        [
                            'ticket' => $record->load([
                                'user.member',
                                'messages.sender',
                            ]),
                        ]
                    ))

                    ->schema([
                        Textarea::make('message')
                            ->label('متن پاسخ')
                            ->placeholder('پاسخ خود را بنویسید...')
                            ->rows(4)
                            ->required()
                            ->maxLength(10000),
                    ])

                    ->action(function (
                        SupportTicket $record,
                        array $data
                    ): void {

                        DB::transaction(function () use ($record, $data) {

                            $isAdmin = self::isAdmin();

                            $record->messages()->create([
                                'sender_id' => auth()->id(),
                                'sender_type' => $isAdmin
                                    ? 'admin'
                                    : 'customer',
                                'message' => $data['message'],
                            ]);

                            $record->update([
                                'status' => $isAdmin
                                    ? 'answered'
                                    : 'new',
                                'last_message_at' => now(),
                            ]);
                        });
                    }),

                /**
                 * تغییر وضعیت؛ فقط برای مدیر
                 */
                Action::make('changeStatus')
                    ->label('تغییر وضعیت')
                    ->icon(Heroicon::OutlinedAdjustmentsHorizontal)
                    ->color('gray')
                    ->visible(fn (): bool => self::isAdmin())

                    ->schema([
                        Select::make('status')
                            ->label('وضعیت درخواست')
                            ->options([
                                'new' => 'جدید',
                                'in_progress' => 'در حال بررسی',
                                'answered' => 'پاسخ داده شده',
                                'closed' => 'بسته شده',
                            ])
                            ->required(),
                    ])

                    ->fillForm(fn (SupportTicket $record): array => [
                        'status' => $record->status,
                    ])

                    ->action(function (
                        SupportTicket $record,
                        array $data
                    ): void {
                        $record->update([
                            'status' => $data['status'],
                        ]);
                    }),
            ])

            ->defaultSort('last_message_at', 'desc');
    }

    /**
     * محدودسازی تیکت‌ها بر اساس کاربر
     */
    public static function getEloquentQuery(): Builder
    {
        $query = parent::getEloquentQuery()
            ->with([
                'user.member',
                'latestMessage',
            ]);

        if (self::isAdmin()) {
            return $query;
        }

        return $query->where('user_id', auth()->id());
    }

    /**
     * صفحات Resource
     */
    public static function getPages(): array
    {
        return [
            'index' => ManageSupportTickets::route('/'),
        ];
    }
}
