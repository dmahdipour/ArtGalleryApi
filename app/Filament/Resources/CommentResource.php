<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CommentResource\Pages\ManageComments;
use App\Models\Comment;
use BackedEnum;
use UnitEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class CommentResource extends Resource
{
    protected static ?string $model = Comment::class;
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedChatBubbleLeftRight;
    protected static string|UnitEnum|null $navigationGroup = 'پروژه';
    protected static ?string $modelLabel = 'نظر';
    protected static ?string $pluralModelLabel = 'نظرات';
    protected static ?int $navigationSort = 29;

    protected static function isAdmin(): bool
    {
        return auth()->check() && auth()->user()->hasRole(1);
    }

    public static function canViewAny(): bool
    {
        return static::isAdmin();
    }

    public static function canCreate(): bool
    {
        return false;
    }

    public static function canEdit($record): bool
    {
        return false;
    }

    public static function canDelete($record): bool
    {
        return static::isAdmin();
    }

    public static function canDeleteAny(): bool
    {
        return static::isAdmin();
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn (Builder $query) => $query->with(['project', 'user.member', 'parent']))
            ->columns([
                TextColumn::make('id')->label('شناسه')->sortable(),
                TextColumn::make('project.name_fa')->label('تابلو')->searchable(),
                TextColumn::make('display_name')->label('نویسنده')->searchable(query: function (Builder $query, string $search): Builder {
                    return $query->whereHas('user', fn (Builder $userQuery) => $userQuery->where('name', 'like', "%{$search}%")
                        ->orWhereHas('member', fn (Builder $memberQuery) => $memberQuery->where('name_fa', 'like', "%{$search}%")))
                        ->orWhere('name', 'like', "%{$search}%");
                }),
                TextColumn::make('content')->label('متن نظر')->limit(90)->wrap(),
                TextColumn::make('parent_id')->label('پاسخ به')->placeholder('نظر اصلی'),
                TextColumn::make('created_at')->label('تاریخ ثبت')->dateTime('Y/m/d H:i')->sortable(),
            ])
            ->defaultSort('created_at', 'desc')
            ->recordActions([
                DeleteAction::make()->label('حذف نظر')->requiresConfirmation(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()->label('حذف موارد انتخاب‌شده')->requiresConfirmation(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageComments::route('/'),
        ];
    }
}
