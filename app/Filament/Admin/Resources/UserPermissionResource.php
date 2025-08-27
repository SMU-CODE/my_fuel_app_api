<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\UserPermissionResource\Pages;
use App\Models\UserPermission;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Forms\Components\Section;
use Illuminate\Database\Eloquent\Builder;
use Filament\Tables\Actions\Action;
use App\Exports\UserPermissionsExport;
use Filament\Notifications\Notification;

class UserPermissionResource extends Resource
{
    protected static ?string $model = UserPermission::class;

    protected static ?string $navigationIcon = 'heroicon-o-key';

    protected static ?string $navigationGroup = 'المستخدمون والصلاحيات';

    protected static ?string $navigationLabel = 'صلاحيات المستخدمين';

    protected static ?string $pluralLabel = 'صلاحيات المستخدمين';

    protected static ?string $modelLabel = 'صلاحية المستخدم';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('تفاصيل صلاحية المستخدم')
                    ->schema([
                        Forms\Components\Select::make('user_id')
                            ->relationship('user', 'name')
                            ->required()
                            ->searchable()
                            ->preload()
                            ->label('المستخدم')
                            ->disabledOn('edit'),
                        Forms\Components\TextInput::make('permission')
                            ->required()
                            ->maxLength(50)
                            ->label('الصلاحية')
                            ->disabledOn('edit'),
                        Forms\Components\DateTimePicker::make('created_at')
                            ->label('تاريخ الإنشاء')
                            ->disabled()
                            ->visibleOn('edit'),
                    ])->columns(1),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('id')
                    ->label('المعرف')
                    ->sortable()
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('user.name')
                    ->sortable()
                    ->searchable()
                    ->label('المستخدم'),
                Tables\Columns\TextColumn::make('permission')
                    ->sortable()
                    ->searchable()
                    ->label('الصلاحية'),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('تاريخ الإنشاء')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('user_id')
                    ->relationship('user', 'name')
                    ->searchable()
                    ->preload()
                    ->label('تصفية حسب المستخدم'),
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
                            return \Maatwebsite\Excel\Facades\Excel::download(new UserPermissionsExport, 'user_permissions.xlsx');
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

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListUserPermissions::route('/'),
            'create' => Pages\CreateUserPermission::route('/create'),
            'edit' => Pages\EditUserPermission::route('/{record}/edit'),
        ];
    }
}
