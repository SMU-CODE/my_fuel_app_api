<?php

namespace App\Filament\Admin\Resources;

use App\Exports\BookingsExport;
use App\Filament\Admin\Resources\BookingResource\Pages;
use App\Models\Booking;
use Filament\Tables\Actions\Action;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables\Table;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\ToggleButtons;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\Filter;
use Illuminate\Database\Eloquent\Builder;
use Filament\Forms\Components\Fieldset;
use Filament\Forms\Components\Grid;
use Filament\Forms\Components\Section;
use Filament\Support\Colors\Color;
use Filament\Forms\Components\DatePicker;
use Maatwebsite\Excel\Facades\Excel;
use Filament\Notifications\Notification;

class BookingResource extends Resource
{
    protected static ?string $model = Booking::class;

    protected static ?string $navigationIcon = 'heroicon-o-bookmark';

    protected static ?string $navigationGroup = 'إدارة الحجوزات';

    protected static ?string $navigationLabel = 'الحجوزات';

    protected static ?string $pluralLabel = 'الحجوزات';

    protected static ?string $modelLabel = 'حجز';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('تفاصيل الحجز')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                DateTimePicker::make('booked_at')
                                    ->required()
                                    ->native(false)
                                    ->displayFormat('Y-m-d H:i')
                                    ->label('تاريخ الحجز'),
                                ToggleButtons::make('type')
                                    ->options([
                                        'Direct' => 'مباشر',
                                        'ForFriend' => 'لصديق',
                                        'Other' => 'أخرى',
                                    ])
                                    ->colors([
                                        'Direct' => Color::Blue,
                                        'ForFriend' => Color::Green,
                                        'Other' => Color::Gray,
                                    ])
                                    ->inline()
                                    ->required()
                                    ->label('نوع الحجز'),
                                ToggleButtons::make('status')
                                    ->options([
                                        'Pending' => 'معلق',
                                        'Confirmed' => 'مؤكد',
                                        'Completed' => 'مكتمل',
                                        'Cancelled' => 'ملغي',
                                    ])
                                    ->colors([
                                        'Pending' => Color::Amber,
                                        'Confirmed' => Color::Blue,
                                        'Completed' => Color::Green,
                                        'Cancelled' => Color::Red,
                                    ])
                                    ->inline()
                                    ->required()
                                    ->default('Pending')
                                    ->label('حالة الحجز'),
                                ToggleButtons::make('payment_method')
                                    ->options([
                                        'cash' => 'نقداً',
                                        'credit_card' => 'بطاقة ائتمانية',
                                        'online' => 'دفع عبر الإنترنت', // Changed 'mobile_payment' to 'online' as per DB schema
                                    ])
                                    ->colors([
                                        'cash' => Color::Green,
                                        'credit_card' => Color::Blue,
                                        'online' => Color::Purple,
                                    ])
                                    ->inline()
                                    ->default('cash')
                                    ->label('طريقة الدفع'),
                            ]),
                        Grid::make(3)
                            ->schema([
                                TextInput::make('fuel_amount')
                                    ->numeric()
                                    ->required()
                                    ->suffix('لتر')
                                    ->label('كمية الوقود'),
                                TextInput::make('total_price')
                                    ->numeric()
                                    ->default(0)
                                    ->suffix('ريال يمني')
                                    ->label('السعر الإجمالي'),
                                Select::make('period_id')
                                    ->relationship('period', 'name')
                                    ->required()
                                    ->default(1)
                                    ->searchable()
                                    ->preload()
                                    ->label('الفترة'),
                            ]),
                        Textarea::make('notes')
                            ->nullable()
                            ->rows(3)
                            ->columnSpanFull()
                            ->label('ملاحظات'),
                    ]),

                Section::make('معلومات المستخدم والمركبة والمحطة')
                    ->schema([
                        Grid::make(3)
                            ->schema([
                                Select::make('user_id')
                                    ->relationship('user', 'name')
                                    ->required()
                                    ->searchable()
                                    ->preload()
                                    ->label('المستخدم'),
                                Select::make('station_id')
                                    ->relationship('station', 'name')
                                    ->required()
                                    ->searchable()
                                    ->preload()
                                    ->label('المحطة'),
                                Select::make('fuel_type_id')
                                    ->relationship('fuelType', 'name')
                                    ->required()
                                    ->searchable()
                                    ->preload()
                                    ->label('نوع الوقود'),
                            ]),
                        Grid::make(2)
                            ->schema([
                                Select::make('vehicle_id')
                                    ->relationship('vehicle', 'plate_number')
                                    ->required()
                                    ->searchable()
                                    ->preload()
                                    ->label('المركبة'),
                                TextInput::make('vehicle_qr_code')
                                    ->required()
                                    ->maxLength(50)
                                    ->label('رمز QR للمركبة'),
                            ]),
                        Select::make('station_daily_info_id')
                            ->relationship('stationDailyInfo', 'id')
                            ->required()
                            ->searchable()
                            ->preload()
                            ->label('معلومات المحطة اليومية'),
                    ]),

                Section::make('تواريخ إضافية')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                DateTimePicker::make('cancellation_date')
                                    ->native(false)
                                    ->displayFormat('Y-m-d H:i')
                                    ->nullable()
                                    ->label('تاريخ الإلغاء'),
                                DateTimePicker::make('completion_date')
                                    ->native(false)
                                    ->displayFormat('Y-m-d H:i')
                                    ->nullable()
                                    ->label('تاريخ الإكمال'),
                            ]),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id')
                    ->label('المعرف')
                    ->sortable(),
                TextColumn::make('user.name')
                    ->label('المستخدم')
                    ->sortable()
                    ->searchable(),
                TextColumn::make('station.name')
                    ->label('المحطة')
                    ->sortable()
                    ->searchable(),
                TextColumn::make('vehicle.plate_number')
                    ->label('لوحة المركبة')
                    ->sortable()
                    ->searchable(),
                TextColumn::make('fuelType.name')
                    ->label('نوع الوقود')
                    ->sortable()
                    ->searchable(),
                TextColumn::make('booked_at')
                    ->label('تاريخ الحجز')
                    ->dateTime()
                    ->sortable(),
                BadgeColumn::make('status')
                    ->label('الحالة')
                    ->colors([
                        'warning' => 'Pending',
                        'info' => 'Confirmed',
                        'success' => 'Completed',
                        'danger' => 'Cancelled',
                    ])
                    ->sortable(),
                TextColumn::make('fuel_amount')
                    ->label('الكمية (لتر)')
                    ->numeric(decimalPlaces: 2)
                    ->suffix(' لتر')
                    ->sortable(),
                TextColumn::make('total_price')
                    ->label('الإجمالي')
                    ->money('YER', locale: 'ar')
                    ->sortable(),
                TextColumn::make('payment_method')
                    ->label('طريقة الدفع')
                    ->badge()
                    ->colors([
                        'success' => 'cash',
                        'info' => 'credit_card',
                        'purple' => 'online', // Changed 'mobile_payment' to 'online' as per DB schema
                    ])
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('type')
                    ->label('نوع الحجز')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('period.name')
                    ->label('الفترة')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('cancellation_date')
                    ->label('تاريخ الإلغاء')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('completion_date')
                    ->label('تاريخ الإكمال')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->options([
                        'Pending' => 'معلق',
                        'Confirmed' => 'مؤكد',
                        'Completed' => 'مكتمل',
                        'Cancelled' => 'ملغي',
                    ])
                    ->label('تصفية حسب الحالة'),
                SelectFilter::make('fuel_type_id')
                    ->relationship('fuelType', 'name')
                    ->searchable()
                    ->preload()
                    ->label('تصفية حسب نوع الوقود'),
                SelectFilter::make('station_id')
                    ->relationship('station', 'name')
                    ->searchable()
                    ->preload()
                    ->label('تصفية حسب المحطة'),
                Filter::make('booked_at')
                    ->form([
                        DatePicker::make('booked_from')
                            ->label('من تاريخ'),
                        DatePicker::make('booked_until')
                            ->label('إلى تاريخ'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when(
                                $data['booked_from'],
                                fn(Builder $query, $date): Builder => $query->whereDate('booked_at', '>=', $date),
                            )
                            ->when(
                                $data['booked_until'],
                                fn(Builder $query, $date): Builder => $query->whereDate('booked_at', '<=', $date),
                            );
                    })
                    ->label('تصفية حسب تاريخ الحجز'),
            ])
            ->actions([
                // Existing actions here
            ])
            ->bulkActions([])
            ->headerActions([
                Action::make('export_excel')
                    ->label('تصدير Excel')
                    ->icon('heroicon-o-arrow-down-tray')
                    ->action(function () {
                        try {
                            return Excel::download(new BookingsExport, 'الحجوزات.xlsx');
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
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListBookings::route('/'),
            'create' => Pages\CreateBooking::route('/create'),
            'edit' => Pages\EditBooking::route('/{record}/edit'),
        ];
    }
}
