<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\PeriodResource\Pages;
use App\Models\Period;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables\Table;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\IconColumn;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Grid;
use Filament\Tables\Actions\EditAction;
use Filament\Tables\Actions\DeleteAction;
use Filament\Tables\Actions\BulkActionGroup;
use Filament\Tables\Actions\DeleteBulkAction;
use Filament\Tables\Actions\Action;
use App\Exports\PeriodsExport;
use Filament\Notifications\Notification;

class PeriodResource extends Resource
{
    protected static ?string $model = Period::class;

    protected static ?string $navigationIcon = 'heroicon-o-calendar';

    protected static ?string $navigationGroup = 'إدارة المحطات';
    protected static ?string $navigationLabel = 'الفترات';

    protected static ?string $pluralLabel = 'الفترات';

    protected static ?string $modelLabel = 'فترة';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('تفاصيل الفترة')
                    ->schema([
                        TextInput::make('name')
                            ->required()
                            ->maxLength(50)
                            ->label('اسم الفترة')
                            ->placeholder('مثال: صباحي، مسائي، ليلي'),
                        Toggle::make('is_active')
                            ->default(true)
                            ->label('نشط')
                            ->helperText('تحديد ما إذا كانت هذه الفترة نشطة وقابلة للاستخدام.'),
                        DateTimePicker::make('updated_at')
                            ->label('تاريخ آخر تحديث')
                            ->hiddenOn('create')
                            ->readOnly()
                            ->native(false)
                            ->displayFormat('Y-m-d H:i'),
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
                IconColumn::make('is_active')
                    ->label('نشط')
                    ->boolean(),
                TextColumn::make('updated_at')
                    ->label('تاريخ التحديث')
                    ->dateTime()
                    ->sortable(),
            ])
            ->filters([])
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
                            return \Maatwebsite\Excel\Facades\Excel::download(new PeriodsExport, 'periods.xlsx');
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
            'index' => Pages\ListPeriods::route('/'),
            'create' => Pages\CreatePeriod::route('/create'),
            'edit' => Pages\EditPeriod::route('/{record}/edit'),
        ];
    }
}
