<?php

namespace App\Filament\Resources;

use App\Filament\Resources\GalleryResource\Pages\ManageGalleries;
use App\Models\Gallery;
use App\Models\Project;
use BackedEnum;
use UnitEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\HtmlString;

class GalleryResource extends Resource
{
    protected static ?string $model = Gallery::class;
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;
    protected static string|UnitEnum|null $navigationGroup = 'پروژه';
    protected static ?string $modelLabel = 'گالری';
    protected static ?string $pluralModelLabel = 'گالری‌ها';
    protected static ?int $navigationSort = 22;

    public static function canViewAny(): bool
    {
        return auth()->check() && auth()->user()->hasRole(1);
    }
    public static function canCreate(): bool
    {
        return static::canViewAny();
    }
    public static function canEdit(Model $record): bool
    {
        return static::canViewAny();
    }
    public static function canDelete(Model $record): bool
    {
        return static::canViewAny();
    }
    public static function canDeleteAny(): bool
    {
        return static::canViewAny();
    }
    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')
                    ->label('عنوان گالری')
                    ->required()
                    ->maxLength(255),

                TextInput::make('slug')
                    ->label('آدرس گالری')
                    ->required()
                    ->unique(ignoreRecord: true)
                    ->maxLength(255),

                FileUpload::make('cover_image')
                    ->label('تصویر کاور')
                    ->image()
                    ->disk('public')
                    ->directory('images/galleries')
                    ->imageEditor()
                    ->columnSpanFull(),

                Textarea::make('description')
                    ->label('توضیحات گالری')
                    ->rows(4)
                    ->columnSpanFull(),

                Toggle::make('status')
                    ->label('انتشار گالری')
                    ->default(false),

                TextInput::make('sort_order')
                    ->label('ترتیب نمایش گالری')
                    ->numeric()
                    ->default(0),

                Repeater::make('galleryProjects')
                    ->label('تابلوهای گالری')
                    ->relationship()
                    ->schema([
                        Select::make('project_id')
                            ->label('انتخاب تابلو')
                            ->relationship(
                                name: 'project',
                                titleAttribute: 'name_fa',
                                modifyQueryUsing: fn (Builder $query) => $query
                                    ->where('status', 1)
                                    ->with('member')
                            )
                            ->getOptionLabelFromRecordUsing(
                                fn (Project $record) =>
                                    '<div style="display:flex;align-items:center;gap:10px;">' .
                                        ($record->thumbnail
                                            ? '<img src="' .
                                                e(Storage::disk('public')->url($record->thumbnail)) .
                                                '" style="width:48px;height:48px;object-fit:cover;border-radius:8px;" />'
                                            : '<div style="width:48px;height:48px;background:#eee;border-radius:8px;display:flex;align-items:center;justify-content:center;">-</div>'
                                        ) .
                                        '<div>' .
                                            '<div style="font-weight:600;">' .
                                                e($record->name_fa) .
                                            '</div>' .
                                            '<div style="font-size:12px;opacity:.65;">' .
                                                e($record->member?->name_fa ?? 'هنرمند نامشخص') .
                                            '</div>' .
                                        '</div>' .
                                    '</div>'
                            )
                            ->allowHtml()
                            ->preload()
                            ->required()
                            ->live()
                            ->searchable()
                            ->getSearchResultsUsing(function (string $search): array {
                                return Project::query()
                                    ->where('status', 1)
                                    ->where(function (Builder $query) use ($search) {
                                        $query->where('name_fa', 'like', "%{$search}%")
                                            ->orWhereHas('member', function (Builder $memberQuery) use ($search) {
                                                $memberQuery->where('name_fa', 'like', "%{$search}%");
                                            });
                                    })
                                    ->with('member')
                                    ->limit(50)
                                    ->get()
                                    ->mapWithKeys(fn (Project $project) => [
                                        $project->id => new HtmlString(
                                            '<div style="display:flex;align-items:center;gap:10px;">' .
                                                ($project->thumbnail
                                                    ? '<img src="' .
                                                        e(Storage::disk('public')->url($project->thumbnail)) .
                                                        '" style="width:48px;height:48px;object-fit:cover;border-radius:8px;" />'
                                                    : '<div style="width:48px;height:48px;background:#eee;border-radius:8px;display:flex;align-items:center;justify-content:center;">-</div>'
                                                ) .
                                                '<div>' .
                                                    '<div style="font-weight:600;">' .
                                                        e($project->name_fa) .
                                                    '</div>' .
                                                    '<div style="font-size:12px;opacity:.65;">' .
                                                        e($project->member?->name_fa ?? 'هنرمند نامشخص') .
                                                    '</div>' .
                                                '</div>' .
                                            '</div>'
                                        ),
                                    ])
                                    ->all();
                            })
                            ->getOptionLabelUsing(function ($value): ?HtmlString {
                                $project = Project::with('member')->find($value);

                                if (!$project) {
                                    return null;
                                }

                                return new HtmlString(
                                    '<div style="display:flex;align-items:center;gap:10px;">' .
                                        ($project->thumbnail
                                            ? '<img src="' .
                                                e(Storage::disk('public')->url($project->thumbnail)) .
                                                '" style="width:48px;height:48px;object-fit:cover;border-radius:8px;" />'
                                            : ''
                                        ) .
                                        '<div>' .
                                            '<div style="font-weight:600;">' . e($project->name_fa) . '</div>' .
                                            '<div style="font-size:12px;opacity:.65;">' .
                                                e($project->member?->name_fa ?? 'هنرمند نامشخص') .
                                            '</div>' .
                                        '</div>' .
                                    '</div>'
                                );
                            })
                    ])
                    ->orderColumn('sort_order')
                    ->reorderable()
                    ->addActionLabel('افزودن تابلو')
                    ->defaultItems(0)
                    ->columnSpanFull(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('cover_image')
                    ->label('تصویر کاور')
                    ->disk('public'),
                TextColumn::make('title')
                    ->label('عنوان گالری')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('slug')
                    ->label('آدرس گالری')
                    ->searchable(),
                TextColumn::make('projects_count')
                    ->label('تعداد تابلوها')
                    ->counts('projects'),
                IconColumn::make('status')
                    ->label('وضعیت انتشار')
                    ->boolean(),
                TextColumn::make('sort_order')
                    ->label('ترتیب نمایش')
                    ->sortable(),
                TextColumn::make('created_at')
                    ->label('تاریخ ایجاد')
                    ->dateTime('Y/m/d')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->label('آخرین ویرایش')
                    ->dateTime('Y/m/d')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('sort_order')
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->withCount('projects')
            ->orderBy('sort_order')
            ->orderByDesc('created_at');
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageGalleries::route('/'),
        ];
    }
}
