<?php

namespace App\Filament\Resources\TefaCompetencyAssessments;

use App\Filament\Resources\Concerns\GatesModuleAccess;
use App\Filament\Resources\TefaCompetencyAssessments\Pages\CreateTefaCompetencyAssessment;
use App\Filament\Resources\TefaCompetencyAssessments\Pages\EditTefaCompetencyAssessment;
use App\Filament\Resources\TefaCompetencyAssessments\Pages\ListTefaCompetencyAssessments;
use App\Models\TefaCompetencyAssessment;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class TefaCompetencyAssessmentResource extends Resource
{
    use GatesModuleAccess;

    protected static ?string $model = TefaCompetencyAssessment::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedClipboardDocumentCheck;

    protected static ?string $modelLabel = 'penilaian kompetensi TEFA';

    protected static ?string $pluralModelLabel = 'penilaian kompetensi TEFA';

    protected static ?string $navigationLabel = 'Penilaian Kompetensi TEFA';

    protected static string|\UnitEnum|null $navigationGroup = 'Teaching Factory';

    protected static ?int $navigationSort = 4;

    protected static function moduleCode(): string
    {
        return 'M09';
    }

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->columns(2)
            ->components([
                Select::make('production_assignment_id')->label('Penugasan Produksi')->relationship('productionAssignment', 'task')->searchable()->preload()->required()->columnSpanFull(),
                Select::make('student_id')->label('Siswa')->relationship('student', 'name')->searchable()->preload()->required(),
                TextInput::make('competency_name')->label('Nama Kompetensi')->required()->maxLength(255),
                TextInput::make('score')->label('Nilai')->numeric()->minValue(0)->maxValue(100)->nullable(),
                DatePicker::make('assessed_at')->label('Tanggal Penilaian')->native(false),
                Textarea::make('notes')->label('Catatan')->rows(3)->nullable()->columnSpanFull(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('student.name')->label('Siswa')->searchable()->sortable(),
                TextColumn::make('competency_name')->label('Kompetensi')->searchable()->sortable(),
                TextColumn::make('productionAssignment.task')->label('Tugas Produksi')->limit(40)->toggleable(),
                TextColumn::make('score')->label('Nilai'),
                TextColumn::make('assessed_at')->label('Tanggal')->date('d/m/Y')->toggleable(),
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
            'index' => ListTefaCompetencyAssessments::route('/'),
            'create' => CreateTefaCompetencyAssessment::route('/create'),
            'edit' => EditTefaCompetencyAssessment::route('/{record}/edit'),
        ];
    }
}
