<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\PricingHistoryResource\Pages;
use App\Models\PricingHistory;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables\Table;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\DateTimePicker;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Grid;
use Filament\Tables\Filters\Filter;
use Illuminate\Database\Eloquent\Builder;
use Filament\Forms\Components\DatePicker;
use Filament\Tables\Actions\EditAction;
use Filament\Tables\Actions\Action;
use App\Exports\PricingHistoriesExport;
use Filament\Notifications\Notification;

class PricingHistoryResource extends Resource
{
    protected static ?string $model = PricingHistory::class;

    protected static ?string $navigationIcon = 'heroicon-o-currency-dollar';

    protected static ?string $navigationGroup = 'إدارة المحطات';

    protected static ?string $navigationLabel = 'تاريخ التسعير';

    protected static ?string $pluralLabel = 'تاريخ التسعير';

    protected static ?string $modelLabel = 'سجل التسعير';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('تفاصيل التسعير')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                Select::make('fuel_type_id')
                                    ->relationship('fuelType', 'name')
                                    ->required()
                                    ->searchable()
                                    ->preload()
                                    ->label('نوع الوقود'),
                                TextInput::make('price_per_liter')
                                    ->required()
                                    ->numeric()
                                    ->suffix('ريال / لتر')
                                    ->label('سعر اللتر'),
                            ]),
                        Grid::make(2)
                            ->schema([
                                DateTimePicker::make('start_date')
                                    ->required()
                                    ->native(false)
                                    ->displayFormat('Y-m-d H:i')
                                    ->label('تاريخ البدء'),
                                DateTimePicker::make('end_date')
                                    ->nullable()
                                    ->native(false)
                                    ->displayFormat('Y-m-d H:i')
                                    ->label('تاريخ الانتهاء')
                                    ->helperText('اتركه فارغاً إذا كان السعر ساري المفعول حالياً.'),
                            ]),
                        Select::make('setter_id')
                            ->relationship('setter', 'name')
                            ->nullable()
                            ->searchable()
                            ->preload()
                            ->label('محدد السعر')
                            ->helperText('الشخص الذي قام بتحديد هذا السعر.'),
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
                    ->searchable(),
                TextColumn::make('fuelType.name')
                    ->label('نوع الوقود')
                    ->sortable()
                    ->searchable(),
                TextColumn::make('price_per_liter')
                    ->label('سعر اللتر')
                    ->money('YER', locale: 'ar')
                    ->sortable(),
                TextColumn::make('start_date')
                    ->label('تاريخ البدء')
                    ->dateTime()
                    ->sortable(),
                TextColumn::make('end_date')
                    ->label('تاريخ الانتهاء')
                    ->dateTime()
                    ->sortable()
                    ->formatStateUsing(function (?string $state): string {
                        return $state ? \Carbon\Carbon::parse($state)->format('Y-m-d H:i') : 'مستمر';
                    })
                    ->color(fn(?string $state) => $state === null ? 'success' : null),
                TextColumn::make('setter.name')
                    ->label('محدد السعر')
                    ->sortable()
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('fuel_type_id')
                    ->relationship('fuelType', 'name')
                    ->searchable()
                    ->preload()
                    ->label('تصفية حسب نوع الوقود'),
                SelectFilter::make('setter_id')
                    ->relationship('setter', 'name')
                    ->searchable()
                    ->preload()
                    ->label('تصفية حسب محدد السعر'),
                Filter::make('active_prices')
                    ->query(fn(Builder $query): Builder => $query->whereNull('end_date'))
                    ->label('الأسعار الحالية فقط')
                    ->toggle(),
                Filter::make('date_range')
                    ->form([
                        DatePicker::make('from')
                            ->label('من تاريخ'),
                        DatePicker::make('until')
                            ->label('إلى تاريخ'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when(
                                $data['from'],
                                fn(Builder $query, $date): Builder => $query->whereDate('start_date', '>=', $date),
                            )
                            ->when(
                                $data['until'],
                                fn(Builder $query, $date): Builder => $query->whereDate('start_date', '<=', $date),
                            );
                    })
                    ->label('تصفية حسب تاريخ البدء'),
            ])
            ->actions([
                EditAction::make(),
            ])
            ->bulkActions([])
            ->headerActions([
                Action::make('export_excel')
                    ->label('تصدير Excel')
                    ->icon('heroicon-o-arrow-down-tray')
                    ->action(function () {
                        try {
                            return \Maatwebsite\Excel\Facades\Excel::download(new PricingHistoriesExport, 'pricing_histories.xlsx');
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
            'index' => Pages\ListPricingHistories::route('/'),
            'create' => Pages\CreatePricingHistory::route('/create'),
            'edit' => Pages\EditPricingHistory::route('/{record}/edit'),
        ];
    }
}
