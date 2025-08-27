<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\StationDailyInfoResource\Pages;
use App\Models\StationDailyInfo;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables\Table;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\ToggleButtons;
use Filament\Forms\Components\Textarea;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\Filter;
use Illuminate\Database\Eloquent\Builder;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Grid;
use Filament\Support\Colors\Color;
use Filament\Tables\Actions\EditAction;
use Filament\Tables\Actions\DeleteAction;
use Filament\Tables\Actions\BulkActionGroup;
use Filament\Tables\Actions\DeleteBulkAction;
use Filament\Tables\Actions\Action;
use App\Exports\StationDailyInfosExport;
use Filament\Notifications\Notification;

class StationDailyInfoResource extends Resource
{
    protected static ?string $model = StationDailyInfo::class;

    protected static ?string $navigationIcon = 'heroicon-o-clipboard-document';

    protected static ?string $navigationGroup = 'إدارة المحطات';

    protected static ?string $navigationLabel = 'البيانات اليومية للمحطة';

    protected static ?string $pluralLabel = 'البيانات اليومية للمحطة';

    protected static ?string $modelLabel = 'بيانات يومية للمحطة';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('معلومات المحطة اليومية')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                Select::make('station_id')
                                    ->relationship('station', 'name')
                                    ->nullable()
                                    ->searchable()
                                    ->preload()
                                    ->label('المحطة'),
                                Select::make('fuel_type_id')
                                    ->relationship('fuelType', 'name')
                                    ->required()
                                    ->default(1)
                                    ->searchable()
                                    ->preload()
                                    ->label('نوع الوقود'),
                            ]),
                        DateTimePicker::make('info_date')
                            ->required()
                            ->native(false)
                            ->displayFormat('Y-m-d')
                            ->label('تاريخ المعلومات'),
                        Grid::make(3)
                            ->schema([
                                TextInput::make('shipped_amount')
                                    ->required()
                                    ->numeric()
                                    ->suffix('لتر')
                                    ->label('الكمية المشحونة'),
                                TextInput::make('received_amount')
                                    ->required()
                                    ->numeric()
                                    ->suffix('لتر')
                                    ->label('الكمية المستلمة'),
                                TextInput::make('remaining_amount')
                                    ->numeric()
                                    ->nullable()
                                    ->default(0)
                                    ->suffix('لتر')
                                    ->label('الكمية المتبقية')
                                    ->disabled(),
                            ]),
                        Grid::make(2)
                            ->schema([
                                TextInput::make('max_bookings')
                                    ->numeric()
                                    ->default(0)
                                    ->label('الحد الأقصى للحجوزات'),
                                TextInput::make('expected_shipment')
                                    ->numeric()
                                    ->nullable()
                                    ->default(0)
                                    ->suffix('لتر')
                                    ->label('الشحنات المتوقعة'),
                            ]),
                        ToggleButtons::make('status')
                            ->options([
                                '1' => 'نشط',
                                '0' => 'غير نشط',
                            ])
                            ->colors([
                                '1' => Color::Green,
                                '0' => Color::Red,
                            ])
                            ->required()
                            ->inline()
                            ->default('1')
                            ->label('الحالة'),
                        Textarea::make('notes')
                            ->nullable()
                            ->rows(3)
                            ->columnSpanFull()
                            ->label('ملاحظات'),
                        DateTimePicker::make('updated_at')
                            ->label('آخر تحديث')
                            ->native(false)
                            ->displayFormat('Y-m-d H:i')
                            ->hiddenOn('create')
                            ->readOnly(),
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
                TextColumn::make('station.name')
                    ->label('المحطة')
                    ->sortable()
                    ->searchable(),
                TextColumn::make('fuelType.name')
                    ->label('نوع الوقود')
                    ->sortable()
                    ->searchable(),
                TextColumn::make('info_date')
                    ->label('تاريخ المعلومات')
                    ->date()
                    ->sortable(),
                TextColumn::make('max_bookings')
                    ->label('الحد الأقصى للحجوزات')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('shipped_amount')
                    ->label('الكمية المشحونة (لتر)')
                    ->numeric(decimalPlaces: 2)
                    ->suffix(' لتر')
                    ->sortable(),
                TextColumn::make('received_amount')
                    ->label('الكمية المستلمة (لتر)')
                    ->numeric(decimalPlaces: 2)
                    ->suffix(' لتر')
                    ->sortable(),
                TextColumn::make('remaining_amount')
                    ->label('الكمية المتبقية (لتر)')
                    ->numeric(decimalPlaces: 2)
                    ->suffix(' لتر')
                    ->sortable(),

                TextColumn::make('expected_shipment')
                    ->label('الشحنات المتوقعة (لتر)')
                    ->numeric(decimalPlaces: 2)
                    ->suffix(' لتر')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                BadgeColumn::make('status')
                    ->label('الحالة')
                    ->colors([
                        'success' => '1',
                        'danger' => '0',
                    ])
                    ->formatStateUsing(fn(string $state): string => $state === '1' ? 'نشط' : 'غير نشط')
                    ->sortable(),
                TextColumn::make('updated_at')
                    ->label('آخر تحديث')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('station_id')
                    ->relationship('station', 'name')
                    ->searchable()
                    ->preload()
                    ->label('تصفية حسب المحطة'),
                SelectFilter::make('fuel_type_id')
                    ->relationship('fuelType', 'name')
                    ->searchable()
                    ->preload()
                    ->label('تصفية حسب نوع الوقود'),
                Filter::make('info_date')
                    ->form([
                        DateTimePicker::make('date_from')
                            ->label('من تاريخ')
                            ->native(false)
                            ->displayFormat('Y-m-d'),
                        DateTimePicker::make('date_to')
                            ->label('إلى تاريخ')
                            ->native(false)
                            ->displayFormat('Y-m-d'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when(
                                $data['date_from'],
                                fn(Builder $query, $date): Builder => $query->whereDate('info_date', '>=', $date),
                            )
                            ->when(
                                $data['date_to'],
                                fn(Builder $query, $date): Builder => $query->whereDate('info_date', '<=', $date),
                            );
                    })
                    ->label('تصفية حسب التاريخ'),
                SelectFilter::make('status')
                    ->options([
                        '1' => 'نشط',
                        '0' => 'غير نشط',
                    ])
                    ->label('تصفية حسب الحالة'),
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
                            return \Maatwebsite\Excel\Facades\Excel::download(new StationDailyInfosExport, 'station_daily_infos.xlsx');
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
            'index' => Pages\ListStationDailyInfos::route('/'),
            'create' => Pages\CreateStationDailyInfo::route('/create'),
            'edit' => Pages\EditStationDailyInfo::route('/{record}/edit'),
        ];
    }
}
