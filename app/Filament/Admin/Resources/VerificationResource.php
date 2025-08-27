<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\VerificationResource\Pages;
use App\Models\Verification;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Grid;
use Filament\Tables\Actions\EditAction;
use Filament\Tables\Actions\DeleteAction;
use Filament\Tables\Actions\BulkActionGroup;
use Filament\Tables\Actions\DeleteBulkAction;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\Filter;
use Illuminate\Database\Eloquent\Builder;
use Filament\Tables\Actions\Action;
use App\Exports\VerificationsExport;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\TextColumn;

class VerificationResource extends Resource
{
    protected static ?string $model = Verification::class;

    protected static ?string $navigationIcon = 'heroicon-o-check-badge';

    protected static ?string $navigationGroup = 'المستخدمون والصلاحيات';

    protected static ?string $navigationLabel = 'عمليات التحقق';

    protected static ?string $pluralLabel = 'عمليات التحقق';

    protected static ?string $modelLabel = 'عملية تحقق';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('تفاصيل عملية التحقق')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                Forms\Components\Select::make('type')
                                    ->options([
                                        'email' => 'بريد إلكتروني',
                                        'phone' => 'هاتف',
                                    ])
                                    ->required()
                                    ->label('النوع'),
                                Forms\Components\TextInput::make('identifier')
                                    ->required()
                                    ->maxLength(255)
                                    ->label('المعرف (البريد الإلكتروني أو رقم الهاتف)'),
                            ]),
                        Grid::make(2)
                            ->schema([
                                Forms\Components\TextInput::make('code')
                                    ->maxLength(20)
                                    ->nullable()
                                    ->label('الرمز'),
                                Forms\Components\TextInput::make('token')
                                    ->maxLength(255)
                                    ->nullable()
                                    ->label('الرمز المميز (للاستخدام الداخلي)'),
                            ]),
                        Grid::make(2)
                            ->schema([
                                Forms\Components\Select::make('channel')
                                    ->options([
                                        'sms' => 'رسالة نصية',
                                        'email' => 'بريد إلكتروني',
                                    ])
                                    ->required()
                                    ->default('sms')
                                    ->label('قناة التحقق'),
                                Forms\Components\TextInput::make('attempts')
                                    ->numeric()
                                    ->default(0)
                                    ->label('عدد المحاولات')
                                    ->minValue(0),
                            ]),
                        Grid::make(2)
                            ->schema([
                                Forms\Components\DateTimePicker::make('verified_at')
                                    ->nullable()
                                    ->native(false)
                                    ->displayFormat('Y-m-d H:i')
                                    ->label('وقت التحقق')
                                    ->helperText('الوقت الذي تم فيه التحقق بنجاح.'),
                                Forms\Components\DateTimePicker::make('expires_at')
                                    ->required()
                                    ->native(false)
                                    ->displayFormat('Y-m-d H:i')
                                    ->label('ينتهي في')
                                    ->helperText('الوقت الذي ينتهي فيه صلاحية رمز التحقق.'),
                            ]),
                        Forms\Components\TextInput::make('ip_address')
                            ->maxLength(45)
                            ->nullable()
                            ->label('عنوان IP')
                            ->readOnly()
                            ->helperText('عنوان IP الذي تم منه طلب التحقق.'),
                        Forms\Components\TextInput::make('user_agent')
                            ->maxLength(255)
                            ->nullable()
                            ->label('معلومات الجهاز (User Agent)')
                            ->readOnly()
                            ->helperText('معلومات المتصفح/الجهاز الذي تم استخدامه.'),
                    ])->columns(1),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id')
                    ->label('المعرف')
                    ->sortable()
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('type')
                    ->label('النوع')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('identifier')
                    ->label('المعرف')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('code')
                    ->label('الرمز')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('channel')
                    ->label('القناة')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('attempts')
                    ->numeric()
                    ->sortable()
                    ->label('المحاولات'),
                Tables\Columns\IconColumn::make('verified_at')
                    ->boolean()
                    ->label('تم التحقق')
                    ->trueIcon('heroicon-o-check-circle')
                    ->falseIcon('heroicon-o-x-circle')
                    ->trueColor('success')
                    ->falseColor('danger'),
                TextColumn::make('expires_at')
                    ->label('ينتهي في')
                    ->dateTime()
                    ->sortable(),
                TextColumn::make('created_at')
                    ->label('تاريخ الإنشاء')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('ip_address')
                    ->label('عنوان IP')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('user_agent')
                    ->label('معلومات الجهاز')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->limit(50)
                    ->tooltip(function (TextColumn $column): ?string {
                        $state = $column->getState();
                        if (strlen($state) <= $column->limit()) {
                            return null;
                        }
                        return $state;
                    }),
            ])
            ->filters([
                SelectFilter::make('type')
                    ->options([
                        'email' => 'بريد إلكتروني',
                        'phone' => 'هاتف',
                    ])
                    ->label('تصفية حسب النوع'),
                SelectFilter::make('channel')
                    ->options([
                        'sms' => 'رسالة نصية',
                        'email' => 'بريد إلكتروني',
                    ])
                    ->label('تصفية حسب القناة'),
                Filter::make('verified_status')
                    ->label('حالة التحقق')
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when($data['is_verified'] === true, fn(Builder $query) => $query->whereNotNull('verified_at'))
                            ->when($data['is_verified'] === false, fn(Builder $query) => $query->whereNull('verified_at'));
                    })
                    ->form([
                        Forms\Components\Toggle::make('is_verified')
                            ->label('تم التحقق؟')
                            ->nullable(),
                    ]),
                Filter::make('expires_at')
                    ->label('تاريخ الانتهاء')
                    ->form([
                        Forms\Components\DatePicker::make('expires_from')
                            ->label('من تاريخ')
                            ->native(false)
                            ->displayFormat('Y-m-d'),
                        Forms\Components\DatePicker::make('expires_to')
                            ->label('إلى تاريخ')
                            ->native(false)
                            ->displayFormat('Y-m-d'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when(
                                $data['expires_from'],
                                fn(Builder $query, $date): Builder => $query->whereDate('expires_at', '>=', $date),
                            )
                            ->when(
                                $data['expires_to'],
                                fn(Builder $query, $date): Builder => $query->whereDate('expires_at', '<=', $date),
                            );
                    }),
            ])
            ->actions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->bulkActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ])
            ->headerActions([
                Action::make('export_excel')
                    ->label('تصدير Excel')
                    ->icon('heroicon-o-arrow-down-tray')
                    ->action(function () {
                        try {
                            return \Maatwebsite\Excel\Facades\Excel::download(new VerificationsExport, 'verifications.xlsx');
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
            'index' => Pages\ListVerifications::route('/'),
            'create' => Pages\CreateVerification::route('/create'),
            'edit' => Pages\EditVerification::route('/{record}/edit'),
        ];
    }
}
