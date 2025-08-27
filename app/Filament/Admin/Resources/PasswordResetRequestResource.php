<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\PasswordResetRequestResource\Pages;
use App\Models\PasswordResetRequest;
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
use Filament\Forms\Components\DatePicker;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Actions\Action;
use App\Exports\PasswordResetRequestsExport;
use Filament\Notifications\Notification;

class PasswordResetRequestResource extends Resource
{
    protected static ?string $model = PasswordResetRequest::class;
    protected static ?string $navigationIcon = 'heroicon-o-key';
    protected static ?string $navigationGroup = 'إدارة المستخدمين';
    protected static ?string $navigationLabel = 'طلبات إعادة تعيين كلمة المرور';
    protected static ?string $pluralLabel = 'طلبات إعادة تعيين كلمة المرور';
    protected static ?string $modelLabel = 'طلب إعادة تعيين كلمة المرور';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('تفاصيل طلب إعادة تعيين كلمة المرور')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                Forms\Components\TextInput::make('identifier')
                                    ->required()
                                    ->maxLength(255)
                                    ->label('المعرف (بريد إلكتروني أو هاتف)')
                                    ->placeholder('أدخل البريد الإلكتروني أو رقم الهاتف'),
                                Forms\Components\Select::make('type')
                                    ->options([
                                        'email' => 'بريد إلكتروني',
                                        'phone' => 'هاتف',
                                    ])
                                    ->required()
                                    ->native(false)
                                    ->label('النوع'),
                            ]),
                        Forms\Components\TextInput::make('reset_token')
                            ->required()
                            ->maxLength(255)
                            ->label('رمز إعادة التعيين')
                            ->helperText('الرمز الفريد المستخدم لإعادة تعيين كلمة المرور.')
                            ->readOnly()
                            ->columnSpanFull(),
                        Grid::make(2)
                            ->schema([
                                Forms\Components\DateTimePicker::make('expires_at')
                                    ->required()
                                    ->native(false)
                                    ->displayFormat('Y-m-d H:i')
                                    ->label('تاريخ انتهاء الرمز')
                                    ->helperText('التاريخ والوقت الذي يصبح فيه الرمز غير صالح.'),
                                Forms\Components\DateTimePicker::make('used_at')
                                    ->nullable()
                                    ->native(false)
                                    ->displayFormat('Y-m-d H:i')
                                    ->label('تاريخ الاستخدام')
                                    ->helperText('التاريخ والوقت الذي تم فيه استخدام الرمز بنجاح.'),
                            ]),
                        Forms\Components\TextInput::make('attempts')
                            ->numeric()
                            ->default(0)
                            ->minValue(0)
                            ->label('عدد المحاولات')
                            ->helperText('عدد المحاولات الفاشلة لاستخدام هذا الرمز.'),
                        Grid::make(2)
                            ->schema([
                                Forms\Components\TextInput::make('ip_address')
                                    ->maxLength(45)
                                    ->nullable()
                                    ->label('عنوان IP')
                                    ->placeholder('عنوان IP الذي تم منه الطلب.'),
                                Forms\Components\TextInput::make('user_agent')
                                    ->maxLength(255)
                                    ->nullable()
                                    ->label('معلومات الجهاز')
                                    ->placeholder('معلومات المتصفح أو الجهاز الذي تم منه الطلب.'),
                            ]),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('identifier')
                    ->searchable()
                    ->label('المعرف')
                    ->sortable(),
                Tables\Columns\TextColumn::make('type')
                    ->label('النوع')
                    ->badge()
                    ->colors([
                        'info' => 'email',
                        'success' => 'phone',
                    ])
                    ->sortable(),
                Tables\Columns\TextColumn::make('reset_token')
                    ->label('رمز إعادة التعيين')
                    ->copyable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('expires_at')
                    ->label('ينتهي في')
                    ->dateTime()
                    ->sortable(),
                Tables\Columns\TextColumn::make('used_at')
                    ->label('استخدم في')
                    ->dateTime()
                    ->sortable()
                    ->placeholder('لم يستخدم بعد'),
                Tables\Columns\TextColumn::make('attempts')
                    ->label('المحاولات')
                    ->numeric()
                    ->sortable()
                    ->alignEnd(),
                Tables\Columns\TextColumn::make('ip_address')
                    ->label('عنوان IP')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('تاريخ الإنشاء')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('updated_at')
                    ->label('تاريخ التحديث')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('type')
                    ->options([
                        'email' => 'بريد إلكتروني',
                        'phone' => 'هاتف',
                    ])
                    ->label('تصفية حسب النوع'),
                TernaryFilter::make('used_at')
                    ->label('حالة الاستخدام')
                    ->trueLabel('مستخدم')
                    ->falseLabel('لم يستخدم')
                    ->queries(
                        true: fn(Builder $query) => $query->whereNotNull('used_at'),
                        false: fn(Builder $query) => $query->whereNull('used_at'),
                    ),
                Filter::make('expires_at')
                    ->form([
                        DatePicker::make('expires_from')
                            ->label('ينتهي من تاريخ'),
                        DatePicker::make('expires_until')
                            ->label('ينتهي إلى تاريخ'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when(
                                $data['expires_from'],
                                fn(Builder $query, $date): Builder => $query->whereDate('expires_at', '>=', $date),
                            )
                            ->when(
                                $data['expires_until'],
                                fn(Builder $query, $date): Builder => $query->whereDate('expires_at', '<=', $date),
                            );
                    })
                    ->label('تصفية حسب تاريخ الانتهاء'),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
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
                            return \Maatwebsite\Excel\Facades\Excel::download(new PasswordResetRequestsExport, 'password_reset_requests.xlsx');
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
            'index' => Pages\ListPasswordResetRequests::route('/'),
            'create' => Pages\CreatePasswordResetRequest::route('/create'),
            'edit' => Pages\EditPasswordResetRequest::route('/{record}/edit'),
        ];
    }

    public static function canCreate(): bool
    {
        return false;
    }
}
