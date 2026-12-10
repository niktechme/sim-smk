<?php

namespace App\Filament\Resources\ProductionAssignments;

use App\Filament\Resources\Concerns\GatesModuleAccess;
use App\Filament\Resources\ProductionAssignments\Pages\CreateProductionAssignment;
use App\Filament\Resources\ProductionAssignments\Pages\EditProductionAssignment;
use App\Filament\Resources\ProductionAssignments\Pages\ListProductionAssignments;
use App\Models\ProductionAssignment;
use BackedEnum;
use Closure;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Support\Carbon;

class ProductionAssignmentResource extends Resource
{
    use GatesModuleAccess;

    protected static ?string $model = ProductionAssignment::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedClipboardDocumentList;

    protected static ?string $modelLabel = 'penugasan produksi';

    protected static ?string $pluralModelLabel = 'penugasan produksi';

    protected static ?string $navigationLabel = 'Penugasan Produksi';

    protected static string|\UnitEnum|null $navigationGroup = 'Teaching Factory';

    protected static ?int $navigationSort = 3;

    protected static function moduleCode(): string
    {
        return 'M09';
    }

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->columns(2)
            ->components([
                Select::make('tefa_order_id')->label('Pesanan')->relationship('order', 'code')->searchable()->preload()->required()->columnSpanFull(),
                Select::make('student_id')->label('Siswa yang Ditugaskan')->relationship('student', 'name')->searchable()->preload()->required(),
                Select::make('supervisor_teacher_id')->label('Guru Pembimbing')->relationship('supervisorTeacher', 'name')->searchable()->preload()->nullable(),
                TextInput::make('task')->label('Tugas Produksi')->required()->maxLength(255)->columnSpanFull(),
                DatePicker::make('starts_on')->label('Mulai')->native(false),
                DatePicker::make('ends_on')->label('Selesai')->native(false)
                    ->rules(function (Get $get): array {
                        return [
                            function (string $attribute, mixed $value, Closure $fail) use ($get) {
                                $startsOn = $get('starts_on');

                                if (blank($value) || blank($startsOn)) {
                                    return;
                                }

                                if (Carbon::parse($value)->lt(Carbon::parse($startsOn))) {
                                    $fail('Tanggal selesai harus sama dengan atau setelah tanggal mulai.');
                                }
                            },
                        ];
                    }),
                Select::make('status')->label('Status')->options([
                    'berlangsung' => 'Berlangsung',
                    'selesai' => 'Selesai',
                    'dibatalkan' => 'Dibatalkan',
                ])->required()->default('berlangsung'),
                Textarea::make('notes')->label('Catatan')->rows(3)->nullable()->columnSpanFull(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('order.code')->label('Kode Pesanan')->sortable(),
                TextColumn::make('student.name')->label('Siswa')->searchable()->sortable(),
                TextColumn::make('task')->label('Tugas Produksi')->limit(50),
                TextColumn::make('supervisorTeacher.name')->label('Guru Pembimbing')->placeholder('—')->toggleable(),
                TextColumn::make('status')->label('Status')->badge(),
                TextColumn::make('ends_on')->label('Selesai')->date('d/m/Y')->placeholder('—'),
            ])
            ->filters([
                SelectFilter::make('status')->label('Status')->options([
                    'berlangsung' => 'Berlangsung',
                    'selesai' => 'Selesai',
                    'dibatalkan' => 'Dibatalkan',
                ]),
            ])
            ->recordActions([
                EditAction::make()->label('Ubah'),
                DeleteAction::make()->label('Hapus'),
            ])
            ->toolbarActions([
                BulkActionGroup::make([DeleteBulkAction::make()->label('Hapus Terpilih')]),
            ]);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListProductionAssignments::route('/'),
            'create' => CreateProductionAssignment::route('/create'),
            'edit' => EditProductionAssignment::route('/{record}/edit'),
        ];
    }
}
