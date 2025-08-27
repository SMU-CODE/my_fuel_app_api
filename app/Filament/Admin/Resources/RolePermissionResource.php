<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\RolePermissionResource\Pages;
use App\Models\RolePermission;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Grid;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\Filter;
use Illuminate\Database\Eloquent\Builder;
use Filament\Tables\Actions\Action;
use App\Exports\RolePermissionsExport;
use Filament\Notifications\Notification;

class RolePermissionResource extends Resource
{
    protected static ?string $model = RolePermission::class;

    protected static ?string $navigationIcon = 'heroicon-o-shield-check';

    protected static ?string $navigationGroup = 'المستخدمون والصلاحيات';

    protected static ?string $navigationLabel = 'صلاحيات الأدوار';

    protected static ?string $pluralLabel = 'صلاحيات الأدوار';

    protected static ?string $modelLabel = 'صلاحية الدور';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('تفاصيل صلاحية الدور')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                Forms\Components\Select::make('role_id')
                                    ->relationship('role', 'name')
                                    ->required()
                                    ->searchable()
                                    ->preload()
                                    ->label('الدور')
                                    ->disabledOn('edit'),
                                Forms\Components\TextInput::make('permission')
                                    ->required()
                                    ->maxLength(50)
                                    ->label('الصلاحية')
                                    ->helperText('مثال: "users.create", "stations.view"')
                                    ->disabledOn('edit'),
                            ]),
                        Forms\Components\Textarea::make('description')
                            ->nullable()
                            ->label('الوصف')
                            ->rows(3)
                            ->columnSpanFull(),
                        Forms\Components\TextInput::make('priority_level')
                            ->numeric()
                            ->default(1)
                            ->minValue(1)
                            ->maxValue(100)
                            ->label('مستوى الأولوية')
                            ->helperText('رقم يشير إلى أهمية الصلاحية (كلما زاد الرقم زادت الأولوية).'),
                    ])->columns(1),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('role.name')
            ->columns([
                Tables\Columns\TextColumn::make('role.name')
                    ->sortable()
                    ->searchable()
                    ->label('الدور'),
                Tables\Columns\TextColumn::make('permission')
                    ->sortable()
                    ->label('الصلاحية'),
                Tables\Columns\TextColumn::make('description')
                    ->searchable()
                    ->limit(50)
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->label('الوصف'),
                Tables\Columns\TextColumn::make('priority_level')
                    ->numeric()
                    ->sortable()
                    ->label('الأولوية'),
            ])
            ->filters([
                SelectFilter::make('role_id')
                    ->relationship('role', 'name')
                    ->searchable()
                    ->preload()
                    ->label('تصفية حسب الدور'),

                Filter::make('permission')
                    ->form([
                        Forms\Components\TextInput::make('permission')
                            ->label('البحث بالصلاحية'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        $value = $data['permission'] ?? null;
                        if (is_string($value) && !empty($value)) {
                            return $query->where('permission', 'like', "%{$value}%");
                        }
                        return $query;
                    }),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->headerActions([
                Action::make('export_excel')
                    ->label('تصدير Excel')
                    ->icon('heroicon-o-arrow-down-tray')
                    ->action(function () {
                        try {
                            return \Maatwebsite\Excel\Facades\Excel::download(new RolePermissionsExport, 'role_permissions.xlsx');
                        } catch (\Exception $e) {
                            Notification::make()
                                ->title('خطأ في التصدير')
                                ->body('حدث خطأ أثناء تصدير ملف Excel: ' . $e->getMessage())
                                ->danger()
                                ->send();
                        }
                    })
                    ->visible(fn(): bool => auth()->user()->can('export-data')),

            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getGlobalSearchEloquentQuery(): Builder
    {
        $query = parent::getGlobalSearchEloquentQuery();

        if ($search = trim(request()->query('search'))) {
            $query->where(function (Builder $subQuery) use ($search) {
                $subQuery->orWhereHas('role', function (Builder $q) use ($search) {
                    $q->where('name', 'like', "%{$search}%");
                })
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        return $query;
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListRolePermissions::route('/'),
            'create' => Pages\CreateRolePermission::route('/create'),
            'edit' => Pages\EditRolePermission::route('/{record}/edit'),
        ];
    }
}
