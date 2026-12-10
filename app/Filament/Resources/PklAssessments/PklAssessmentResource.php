<?php

namespace App\Filament\Resources\PklAssessments;

use App\Filament\Resources\Concerns\GatesModuleAccess;
use App\Filament\Resources\PklAssessments\Pages\CreatePklAssessment;
use App\Filament\Resources\PklAssessments\Pages\EditPklAssessment;
use App\Filament\Resources\PklAssessments\Pages\ListPklAssessments;
use App\Models\PklAssessment;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class PklAssessmentResource extends Resource
{
    use GatesModuleAccess;

    protected static ?string $model = PklAssessment::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedClipboardDocumentCheck;

    protected static ?string $modelLabel = 'penilaian PKL';

    protected static ?string $pluralModelLabel = 'penilaian PKL';

    protected static ?string $navigationLabel = 'Penilaian PKL';

    protected static string|\UnitEnum|null $navigationGroup = 'PKL';

    protected static ?int $navigationSort = 6;

    protected static function moduleCode(): string
    {
        return 'M03';
    }

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->columns(2)
            ->components([
                Select::make('pkl_placement_id')->label('Penempatan PKL')->relationship('placement', 'id')->searchable()->preload()->required()->columnSpanFull(),
                Select::make('assessor_type')->label('Penilai Dari')->options([
                    'industri' => 'Industri',
                    'sekolah' => 'Sekolah',
                ])->required(),
                TextInput::make('assessor_name')->label('Nama Penilai')->nullable()->maxLength(255),
                DatePicker::make('assessed_at')->label('Tanggal Penilaian')->native(false),
                TextInput::make('overall_score')->label('Nilai Akhir')->numeric()->minValue(0)->maxValue(100)->nullable(),
                Repeater::make('component_scores')
                    ->defaultItems(0)
                    ->label('Komponen Rubrik')
                    ->schema([
                        TextInput::make('komponen')->label('Komponen')->required()->maxLength(255),
                        TextInput::make('nilai')->label('Nilai')->numeric()->minValue(0)->maxValue(100)->required(),
                    ])
                    ->columns(2)
                    ->columnSpanFull(),
                Textarea::make('notes')->label('Catatan')->rows(3)->nullable()->columnSpanFull(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('placement.student.name')->label('Siswa')->searchable()->sortable(),
                TextColumn::make('placement.industry.name')->label('Industri')->toggleable(),
                TextColumn::make('assessor_type_label')->label('Penilai Dari')->badge(),
                TextColumn::make('assessor_name')->label('Nama Penilai')->placeholder('—')->toggleable(),
                TextColumn::make('overall_score')->label('Nilai Akhir'),
                TextColumn::make('assessed_at')->label('Tanggal')->date('d/m/Y')->toggleable(),
            ])
            ->filters([
                SelectFilter::make('assessor_type')->label('Penilai Dari')->options([
                    'industri' => 'Industri',
                    'sekolah' => 'Sekolah',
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
            'index' => ListPklAssessments::route('/'),
            'create' => CreatePklAssessment::route('/create'),
            'edit' => EditPklAssessment::route('/{record}/edit'),
        ];
    }
}
