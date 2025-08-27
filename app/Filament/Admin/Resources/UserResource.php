<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\UserResource\Pages;
use App\Models\User;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables\Table;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\CheckboxList;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Filters\SelectFilter;
use Illuminate\Support\Facades\Hash;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Grid;
use Filament\Tables\Actions\EditAction;
use Filament\Tables\Actions\DeleteAction;
use Filament\Tables\Actions\BulkActionGroup;
use Filament\Tables\Actions\DeleteBulkAction;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Actions\Action;
use App\Exports\UsersExport;
use Filament\Notifications\Notification;

class UserResource extends Resource
{
    protected static ?string $model = User::class;

    protected static ?string $navigationIcon = 'heroicon-o-users';

    protected static ?string $navigationGroup = 'إدارة المستخدمين';

    protected static ?string $navigationLabel = 'المستخدمون';

    protected static ?string $pluralLabel = 'المستخدمون';

    protected static ?string $modelLabel = 'المستخدم';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('معلومات الملف الشخصي')
                    ->schema([
                        Grid::make(3)
                            ->schema([
                                FileUpload::make('image')
                                    ->nullable()
                                    ->image()
                                    ->directory('user-avatars')
                                    ->imageEditor()
                                    ->columnSpan(1)
                                    ->label('الصورة الشخصية'),
                                Grid::make(1)
                                    ->columnSpan(2)
                                    ->schema([
                                        TextInput::make('name')
                                            ->required()
                                            ->maxLength(50)
                                            ->label('الاسم الكامل'),
                                        TextInput::make('phone_number')
                                            ->required()
                                            ->unique(ignoreRecord: true)
                                            ->maxLength(20)
                                            ->tel()
                                            ->label('رقم الهاتف'),
                                    ]),
                            ]),
                        TextInput::make('email')
                            ->email()
                            ->nullable()
                            ->unique(ignoreRecord: true)
                            ->maxLength(100)
                            ->label('البريد الإلكتروني'),
                        TextInput::make('password')
                            ->password()
                            ->dehydrateStateUsing(fn(string $state): string => Hash::make($state))
                            ->dehydrated(fn(?string $state): bool => filled($state))
                            ->required(fn(string $operation): bool => $operation === 'create')
                            ->maxLength(255)
                            ->label('كلمة المرور')
                            ->helperText(fn(string $operation): string => $operation === 'edit' ? 'اترك حقل كلمة المرور فارغاً لعدم التغيير.' : ''),
                    ])->columns(1),

                Section::make('الأدوار والصلاحيات')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                Select::make('role_id')
                                    ->relationship('role', 'name')
                                    ->required()
                                    ->default(1)
                                    ->searchable()
                                    ->preload()
                                    ->label('الدور'),
                                Select::make('station_id')
                                    ->relationship('station', 'name')
                                    ->nullable()
                                    ->searchable()
                                    ->preload()
                                    ->label('المحطة المرتبطة')
                                    ->helperText('المحطة التي يعمل بها المستخدم (إذا كان من نوع "عامل محطة").'),
                            ]),
                        Toggle::make('is_active')
                            ->default(false)
                            ->label('نشط؟')
                            ->helperText('حدد ما إذا كان حساب المستخدم نشطاً.'),
                        CheckboxList::make('permissions')
                            ->relationship('permissions', 'name')
                            ->columns(2)
                            ->helperText('حدد الصلاحيات الإضافية لهذا المستخدم (تتجاوز صلاحيات الدور).')
                            ->searchable()
                            ->label('صلاحيات إضافية'),
                    ])->columns(1),

                Section::make('معلومات تسجيل الدخول والحساب')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                DateTimePicker::make('email_verified_at')
                                    ->nullable()
                                    ->native(false)
                                    ->displayFormat('Y-m-d H:i')
                                    ->label('تاريخ التحقق من البريد الإلكتروني')
                                    ->readOnly(),
                                DateTimePicker::make('last_login')
                                    ->nullable()
                                    ->native(false)
                                    ->displayFormat('Y-m-d H:i')
                                    ->label('آخر تسجيل دخول')
                                    ->hiddenOn('create')
                                    ->readOnly(),
                                DateTimePicker::make('account_expires_at')
                                    ->nullable()
                                    ->native(false)
                                    ->displayFormat('Y-m-d H:i')
                                    ->label('تاريخ انتهاء الحساب')
                                    ->helperText('اتركه فارغاً إذا كان الحساب لا ينتهي.'),
                            ]),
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
                ImageColumn::make('image')
                    ->label('الصورة')
                    ->circular(),
                TextColumn::make('name')
                    ->label('الاسم')
                    ->sortable()
                    ->searchable(),
                TextColumn::make('phone_number')
                    ->label('رقم الهاتف')
                    ->sortable()
                    ->searchable(),
                TextColumn::make('email')
                    ->label('البريد الإلكتروني')
                    ->sortable()
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('role.name')
                    ->label('الدور')
                    ->sortable()
                    ->searchable(),
                TextColumn::make('station.name')
                    ->label('المحطة')
                    ->sortable()
                    ->searchable()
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
                TextColumn::make('last_login')
                    ->label('آخر تسجيل دخول')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('role_id')
                    ->relationship('role', 'name')
                    ->searchable()
                    ->preload()
                    ->label('تصفية حسب الدور'),
                SelectFilter::make('station_id')
                    ->relationship('station', 'name')
                    ->searchable()
                    ->preload()
                    ->label('تصفية حسب المحطة'),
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
                            return \Maatwebsite\Excel\Facades\Excel::download(new UsersExport, 'users.xlsx');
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
            'index' => Pages\ListUsers::route('/'),
            'create' => Pages\CreateUser::route('/create'),
            'edit' => Pages\EditUser::route('/{record}/edit'),
        ];
    }
}
