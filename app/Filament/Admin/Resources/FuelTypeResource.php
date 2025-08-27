<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\FuelTypeResource\Pages;
use App\Models\FuelType;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables\Table;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\IconColumn;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Grid;
use Filament\Tables\Actions\EditAction;
use Filament\Tables\Actions\DeleteAction;
use Filament\Tables\Actions\ViewAction;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Actions\Action;
use App\Exports\FuelTypesExport;
use Filament\Notifications\Notification;

class FuelTypeResource extends Resource
{
    protected static ?string $model = FuelType::class;

    protected static ?string $navigationIcon = 'heroicon-o-fire';

    protected static ?string $navigationGroup = 'إدارة المحطات';

    protected static ?string $navigationLabel = 'أنواع الوقود';

    protected static ?string $pluralLabel = 'أنواع الوقود';

    protected static ?string $modelLabel = 'نوع الوقود';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('تفاصيل نوع الوقود')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                TextInput::make('name')
                                    ->required()
                                    ->unique(ignoreRecord: true)
                                    ->maxLength(50)
                                    ->label('الاسم'),
                                TextInput::make('price_per_liter')
                                    ->numeric()
                                    ->default(0)
                                    ->suffix('ريال يمني')
                                    ->label('السعر لكل لتر'),
                            ]),
                        Grid::make(2)
                            ->schema([
                                TextInput::make('currency')
                                    ->maxLength(3)
                                    ->default('YER')
                                    ->label('العملة'),
                                Toggle::make('is_active')
                                    ->default(true)
                                    ->label('نشط'),
                            ]),
                    ])
                    ->columns(1),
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
                TextColumn::make('name')
                    ->label('الاسم')
                    ->sortable()
                    ->searchable(),
                TextColumn::make('price_per_liter')
                    ->label('السعر لكل لتر')
                    ->money('YER', locale: 'ar')
                    ->sortable(),
                TextColumn::make('currency')
                    ->label('العملة')
                    ->sortable()
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),
                IconColumn::make('is_active')
                    ->label('نشط')
                    ->boolean(),
            ])
            ->filters([
                TernaryFilter::make('is_active')
                    ->label('الحالة')
                    ->trueLabel('نشط')
                    ->falseLabel('غير نشط')
                    ->placeholder('الكل'),
            ])
            ->actions([
                ViewAction::make(),
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->bulkActions([])
            ->headerActions([
                Action::make('export_excel')
                    ->label('تصدير Excel')
                    ->icon('heroicon-o-arrow-down-tray')
                    ->action(function () {
                        try {
                            return \Maatwebsite\Excel\Facades\Excel::download(new FuelTypesExport, 'fuel_types.xlsx');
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
            'index' => Pages\ListFuelTypes::route('/'),
            'create' => Pages\CreateFuelType::route('/create'),
            'edit' => Pages\EditFuelType::route('/{record}/edit'),
        ];
    }
}
