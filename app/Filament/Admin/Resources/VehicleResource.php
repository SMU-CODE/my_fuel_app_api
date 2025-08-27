<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\VehicleResource\Pages;
use App\Models\Vehicle;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables\Table;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\DatePicker;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Grid;
use Filament\Tables\Actions\EditAction;
use Filament\Tables\Actions\DeleteAction;
use Filament\Tables\Actions\BulkActionGroup;
use Filament\Tables\Actions\DeleteBulkAction;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Actions\Action;
use App\Exports\VehiclesExport;
use Filament\Notifications\Notification;
use Filament\Forms\Components\ViewField; // لإضافة عرض مخصص إذا أردت عرض QR Code كصورة لاحقًا

class VehicleResource extends Resource
{
    protected static ?string $model = Vehicle::class;

    protected static ?string $navigationIcon = 'heroicon-o-truck';

    protected static ?string $navigationGroup = 'إدارة المركبات';

    protected static ?string $navigationLabel = 'المركبات';

    protected static ?string $pluralLabel = 'المركبات';

    protected static ?string $modelLabel = 'المركبة';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('معلومات المركبة')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                TextInput::make('owner_name')
                                    ->required()
                                    ->maxLength(50)
                                    ->label('اسم المالك'),
                                TextInput::make('owner_phone')
                                    ->required()
                                    ->tel()
                                    ->maxLength(20)
                                    ->label('رقم هاتف المالك'),
                            ]),
                        Grid::make(3)
                            ->schema([
                                TextInput::make('plate_number')
                                    ->required()
                                    ->maxLength(15)
                                    ->unique(ignoreRecord: true)
                                    ->label('رقم اللوحة')
                                    ->helperText('يجب أن يكون رقم اللوحة فريدًا.'),
                                TextInput::make('type')
                                    ->required()
                                    ->maxLength(50)
                                    ->label('نوع المركبة (مثال: سيارة، دراجة نارية)'),
                                TextInput::make('model_year')
                                    ->numeric()
                                    ->nullable()
                                    ->mask('9999')
                                    ->label('سنة الموديل')
                                    ->placeholder('مثال: 2023'),
                            ]),
                        Grid::make(2)
                            ->schema([
                                Select::make('fuel_type_id')
                                    ->relationship('fuelType', 'name')
                                    ->required()
                                    ->default(1)
                                    ->searchable()
                                    ->preload()
                                    ->label('نوع الوقود'),
                                TextInput::make('color')
                                    ->maxLength(30)
                                    ->nullable()
                                    ->label('اللون'),
                            ]),
                        TextInput::make('engine_number')
                            ->required()
                            ->maxLength(50)
                            ->unique(ignoreRecord: true)
                            ->label('رقم المحرك')
                            ->helperText('يجب أن يكون رقم المحرك فريدًا.'),
                        // تم إزالة حقل qr_code من هنا لأنه يتم توليده تلقائيًا بواسطة النموذج
                        // إذا أردت عرضه للقراءة فقط في وضع التعديل، يمكنك استخدام:
                        // TextInput::make('qr_code')
                        //     ->label('رمز QR للمركبة')
                        //     ->disabled() // جعله غير قابل للتعديل
                        //     ->visibleOn('edit'), // يظهر فقط عند التعديل
                        DatePicker::make('last_refuel_date')
                            ->nullable()
                            ->native(false)
                            ->displayFormat('Y-m-d')
                            ->label('تاريخ آخر تعبئة وقود'),
                        Toggle::make('is_active')
                            ->default(true)
                            ->label('نشطة؟')
                            ->helperText('حدد ما إذا كانت المركبة نشطة حالياً في النظام.'),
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
                TextColumn::make('plate_number')
                    ->label('رقم اللوحة')
                    ->sortable()
                    ->searchable(),
                TextColumn::make('owner_name')
                    ->label('اسم المالك')
                    ->sortable()
                    ->searchable(),
                TextColumn::make('owner_phone')
                    ->label('رقم هاتف المالك')
                    ->sortable()
                    ->searchable(),
                TextColumn::make('type')
                    ->label('النوع')
                    ->sortable()
                    ->searchable(),
                TextColumn::make('fuelType.name')
                    ->label('نوع الوقود')
                    ->sortable()
                    ->searchable(),
                TextColumn::make('engine_number')
                    ->label('رقم المحرك')
                    ->sortable()
                    ->searchable(),
                TextColumn::make('model_year')
                    ->label('سنة الموديل')
                    ->sortable(),
                TextColumn::make('color')
                    ->label('اللون')
                    ->sortable()
                    ->searchable(),
                // Keep qr_code in the table for display
                TextColumn::make('qr_code')
                    ->label('رمز QR')
                    ->sortable()
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->copyable() // إضافة إمكانية نسخ رمز QR بسهولة
                    ->tooltip('انقر لنسخ رمز QR'), // تلميح عند المرور بالماوس
                TextColumn::make('last_refuel_date')
                    ->label('آخر تعبئة وقود')
                    ->date()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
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
                SelectFilter::make('fuel_type_id')
                    ->relationship('fuelType', 'name')
                    ->searchable()
                    ->preload()
                    ->label('تصفية حسب نوع الوقود'),
                TernaryFilter::make('is_active')
                    ->label('تصفية حسب الحالة')
                    ->boolean()
                    ->trueLabel('نشطة')
                    ->falseLabel('غير نشطة')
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
                            return \Maatwebsite\Excel\Facades\Excel::download(new VehiclesExport, 'vehicles.xlsx');
                        } catch (\Exception $e) {
                            Notification::make()
                                ->title('خطأ في التصدير')
                                ->body('حدث خطأ أثناء تصدير ملف Excel: ' . $e->getMessage())
                                ->danger()
                                ->send();
                        }
                    })
                    ->visible(fn(): bool => auth()->user()->can('export-data')), // تأكد من وجود هذا الإذن في نظام الأذونات الخاص بك
            ]);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListVehicles::route('/'),
            'create' => Pages\CreateVehicle::route('/create'),
            'edit' => Pages\EditVehicle::route('/{record}/edit'),
        ];
    }
}
