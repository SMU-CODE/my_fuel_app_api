<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\PersonalAccessTokenResource\Pages;
use Laravel\Sanctum\PersonalAccessToken;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Grid;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Actions\Action;
use App\Exports\PersonalAccessTokensExport;
use Filament\Notifications\Notification;

class PersonalAccessTokenResource extends Resource
{
    protected static ?string $model = PersonalAccessToken::class;

    protected static ?string $navigationIcon = 'heroicon-o-lock-closed';

    protected static ?string $navigationGroup = 'المستخدمون والصلاحيات';

    protected static ?string $navigationLabel = 'رموز الوصول الشخصية';

    protected static ?string $pluralLabel = 'رموز الوصول الشخصية';

    protected static ?string $modelLabel = 'رمز الوصول الشخصي';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('تفاصيل رمز الوصول')
                    ->schema([
                        Forms\Components\TextInput::make('name')
                            ->required()
                            ->maxLength(255)
                            ->label('الاسم'),
                        Forms\Components\TextInput::make('token')
                            ->required()
                            ->maxLength(64)
                            ->unique(ignoreRecord: true)
                            ->label('الرمز')
                            ->helperText('لا يمكن تعديل الرمز بعد الإنشاء لأسباب أمنية.'),
                        Forms\Components\Textarea::make('abilities')
                            ->nullable()
                            ->label('الصلاحيات')
                            ->helperText('قائمة الصلاحيات مفصولة بفواصل، مثل: "server:update, task:create"')
                            ->rows(5)
                            ->columnSpanFull(),
                        Grid::make(2)
                            ->schema([
                                Forms\Components\DateTimePicker::make('last_used_at')
                                    ->nullable()
                                    ->native(false)
                                    ->displayFormat('Y-m-d H:i')
                                    ->label('آخر استخدام')
                                    ->readOnly(),
                                Forms\Components\DateTimePicker::make('expires_at')
                                    ->nullable()
                                    ->native(false)
                                    ->displayFormat('Y-m-d H:i')
                                    ->label('تاريخ الانتهاء'),
                            ]),
                    ])->columns(1),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->searchable()
                    ->sortable()
                    ->label('الاسم'),
                Tables\Columns\TextColumn::make('tokenable_type')
                    ->searchable()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->label('النوع المرتبط'),
                Tables\Columns\TextColumn::make('tokenable_id')
                    ->label('معرف المرتبط')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('last_used_at')
                    ->dateTime()
                    ->sortable()
                    ->label('آخر استخدام'),
                Tables\Columns\TextColumn::make('expires_at')
                    ->dateTime()
                    ->sortable()
                    ->label('ينتهي في'),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->label('تاريخ الإنشاء'),
            ])
            ->filters([
                Tables\Filters\Filter::make('expires_at_not_null')
                    ->query(fn (Tables\Filters\Filter $filter, \Illuminate\Database\Eloquent\Builder $query): \Illuminate\Database\Eloquent\Builder => $query->whereNotNull('expires_at'))
                    ->label('غير منتهي الصلاحية')
                    ->toggle(),
                Tables\Filters\Filter::make('expires_at_is_null')
                    ->query(fn (Tables\Filters\Filter $filter, \Illuminate\Database\Eloquent\Builder $query): \Illuminate\Database\Eloquent\Builder => $query->whereNull('expires_at'))
                    ->label('بلا تاريخ انتهاء')
                    ->toggle(),
                Tables\Filters\Filter::make('last_used_at')
                    ->form([
                        Forms\Components\DatePicker::make('last_used_from')
                            ->label('آخر استخدام من تاريخ'),
                        Forms\Components\DatePicker::make('last_used_until')
                            ->label('آخر استخدام إلى تاريخ'),
                    ])
                    ->query(function (\Illuminate\Database\Eloquent\Builder $query, array $data): \Illuminate\Database\Eloquent\Builder {
                        return $query
                            ->when(
                                $data['last_used_from'],
                                fn (\Illuminate\Database\Eloquent\Builder $query, $date): \Illuminate\Database\Eloquent\Builder => $query->whereDate('last_used_at', '>=', $date),
                            )
                            ->when(
                                $data['last_used_until'],
                                fn (\Illuminate\Database\Eloquent\Builder $query, $date): \Illuminate\Database\Eloquent\Builder => $query->whereDate('last_used_at', '<=', $date),
                            );
                    })
                    ->label('تصفية حسب آخر استخدام'),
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
                            return \Maatwebsite\Excel\Facades\Excel::download(new PersonalAccessTokensExport, 'personal_access_tokens.xlsx');
                        } catch (\Exception $e) {
                            Notification::make()
                                ->title('خطأ في التصدير')
                                ->body('حدث خطأ أثناء تصدير ملف Excel: ' . $e->getMessage())
                                ->danger()
                                ->send();
                        }
                    })
                                        ->visible(fn (): bool => auth()->user()->can('export-data')),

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
            'index' => Pages\ListPersonalAccessTokens::route('/'),
            'create' => Pages\CreatePersonalAccessToken::route('/create'),
            'edit' => Pages\EditPersonalAccessToken::route('/{record}/edit'),
        ];
    }
}
