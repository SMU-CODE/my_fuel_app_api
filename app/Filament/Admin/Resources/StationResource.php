<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\StationResource\Pages;
use App\Models\Station;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables\Table;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Toggle;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\IconColumn;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Grid;
use Filament\Tables\Actions\EditAction;
use Filament\Tables\Actions\DeleteAction;
use Filament\Tables\Actions\BulkActionGroup;
use Filament\Tables\Actions\DeleteBulkAction;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Actions\Action;
use App\Exports\StationsExport;
use Filament\Notifications\Notification;

class StationResource extends Resource
{
    protected static ?string $model = Station::class;

    protected static ?string $navigationIcon = 'heroicon-o-building-storefront';

    protected static ?string $navigationGroup = 'إدارة المحطات';

    protected static ?string $navigationLabel = 'المحطات';

    protected static ?string $pluralLabel = 'المحطات';

    protected static ?string $modelLabel = 'المحطة';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('معلومات المحطة')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                TextInput::make('name')
                                    ->required()
                                    ->maxLength(100)
                                    ->label('الاسم'),
                                TextInput::make('location')
                                    ->required()
                                    ->maxLength(255)
                                    ->label('الموقع'),
                            ]),
                        Textarea::make('about')
                            ->nullable()
                            ->maxLength(255)
                            ->rows(3)
                            ->columnSpanFull()
                            ->label('نبذة عن المحطة'),
                        FileUpload::make('image')
                            ->nullable()
                            ->image()
                            ->directory('station-images')
                            ->imageEditor()
                            ->label('صورة المحطة')
                            ->helperText('ارفع صورة للمحطة (اختياري).'),
                        Toggle::make('is_active')
                            ->default(true)
                            ->label('نشطة؟')
                            ->helperText('حدد ما إذا كانت المحطة نشطة حالياً.'),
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
                TextColumn::make('name')
                    ->label('الاسم')
                    ->sortable()
                    ->searchable(),
                TextColumn::make('location')
                    ->label('الموقع')
                    ->sortable()
                    ->searchable(),
                ImageColumn::make('image')
                    ->label('الصورة')
                    ->rounded()
                    ->toggleable(),
                IconColumn::make('is_active')
                    ->label('الحالة')
                    ->boolean()
                    ->sortable()
                    ->trueIcon('heroicon-o-check-circle')
                    ->falseIcon('heroicon-o-x-circle')
                    ->trueColor('success')
                    ->falseColor('danger'),
                TextColumn::make('created_at')
                    ->label('تاريخ الإنشاء')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->label('آخر تحديث')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                TernaryFilter::make('is_active')
                    ->label('الحالة')
                    ->boolean()
                    ->trueLabel('نشط')
                    ->falseLabel('غير نشط')
                    ->placeholder('الكل'),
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
                            return \Maatwebsite\Excel\Facades\Excel::download(new StationsExport, 'stations.xlsx');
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
            'index' => Pages\ListStations::route('/'),
            'create' => Pages\CreateStation::route('/create'),
            'edit' => Pages\EditStation::route('/{record}/edit'),
        ];
    }
}
