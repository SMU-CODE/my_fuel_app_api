<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\UserVehicleResource\Pages;
use App\Models\UserVehicle;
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
use Filament\Tables\Actions\EditAction;
use Filament\Tables\Actions\DeleteAction;
use Filament\Tables\Actions\BulkActionGroup;
use Filament\Tables\Actions\DeleteBulkAction;
use Filament\Tables\Filters\Filter;
use Illuminate\Database\Eloquent\Builder;
use Filament\Tables\Actions\Action;
use App\Exports\UserVehiclesExport;
use Filament\Notifications\Notification;

class UserVehicleResource extends Resource
{
    protected static ?string $model = UserVehicle::class;

    protected static ?string $navigationIcon = 'heroicon-o-link';

    protected static ?string $navigationGroup = 'إدارة المركبات';

    protected static ?string $navigationLabel = 'مركبات المستخدمين';

    protected static ?string $pluralLabel = 'مركبات المستخدمين';

    protected static ?string $modelLabel = 'مركبة المستخدم';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('ربط المركبة بالمستخدم')
                    ->schema([
                        Grid::make(1)
                            ->schema([
                                Select::make('user_id')
                                    ->relationship('user', 'name')
                                    ->required()
                                    ->searchable()
                                    ->preload()
                                    ->label('المستخدم'),

                                Select::make('vehicle_id')
                                    ->relationship('vehicle', 'plate_number')
                                    ->required()
                                    ->searchable()
                                    ->preload()
                                    ->label('المركبة (رقم اللوحة)')
                                    ->reactive()
                                    ->afterStateUpdated(function (callable $set, $state) {
                                        if ($state) {
                                            $vehicle = \App\Models\Vehicle::find($state);
                                            if ($vehicle) {
                                                $set('vehicle_qr_code', $vehicle->qr_code);
                                            }
                                        }
                                    }),

                                TextInput::make('vehicle_qr_code')
                                    ->label('رمز QR للمركبة')
                                    ->helperText('الرمز التعريفي لـ QR الخاص بالمركبة.')
                                    ->required()
                                    ->disabled() // لمنع التعديل اليدوي
                                    ->dehydrated() // لإرسال القيمة إلى قاعدة البيانات
                                    ->default(fn($record) => optional($record?->vehicle)->qr_code),

                                DateTimePicker::make('link_date')
                                    ->required()
                                    ->native(false)
                                    ->displayFormat('Y-m-d H:i')
                                    ->label('تاريخ الربط')
                                    ->default(now()),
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
                    ->sortable()
                    ->searchable(),
                TextColumn::make('user.name')
                    ->label('اسم المستخدم')
                    ->sortable()
                    ->searchable(),
                TextColumn::make('vehicle.plate_number')
                    ->label('رقم لوحة المركبة')
                    ->sortable()
                    ->searchable(),
                TextColumn::make('vehicle_qr_code')
                    ->label('رمز QR للمركبة')
                    ->sortable()
                    ->searchable(),
                TextColumn::make('link_date')
                    ->label('تاريخ الربط')
                    ->dateTime()
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('user_id')
                    ->relationship('user', 'name')
                    ->searchable()
                    ->preload()
                    ->label('تصفية حسب المستخدم'),
                SelectFilter::make('vehicle_id')
                    ->relationship('vehicle', 'plate_number')
                    ->searchable()
                    ->preload()
                    ->label('تصفية حسب المركبة'),
                Filter::make('link_date')
                    ->form([
                        DateTimePicker::make('link_from')
                            ->label('تاريخ الربط من')
                            ->native(false)
                            ->displayFormat('Y-m-d H:i'),
                        DateTimePicker::make('link_to')
                            ->label('تاريخ الربط إلى')
                            ->native(false)
                            ->displayFormat('Y-m-d H:i'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when(
                                $data['link_from'],
                                fn(Builder $query, $date): Builder => $query->where('link_date', '>=', $date),
                            )
                            ->when(
                                $data['link_to'],
                                fn(Builder $query, $date): Builder => $query->where('link_date', '<=', $date),
                            );
                    })
                    ->label('تصفية حسب تاريخ الربط'),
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
                            return \Maatwebsite\Excel\Facades\Excel::download(new UserVehiclesExport, 'user_vehicles.xlsx');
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
            'index' => Pages\ListUserVehicles::route('/'),
            'create' => Pages\CreateUserVehicle::route('/create'),
            'edit' => Pages\EditUserVehicle::route('/{record}/edit'),
        ];
    }
}
