<?php

namespace App\Filament\Resources\MonitoringVisits;

use App\Filament\Resources\Concerns\GatesModuleAccess;
use App\Filament\Resources\MonitoringVisits\Pages\CreateMonitoringVisit;
use App\Filament\Resources\MonitoringVisits\Pages\EditMonitoringVisit;
use App\Filament\Resources\MonitoringVisits\Pages\ListMonitoringVisits;
use App\Models\MonitoringVisit;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class MonitoringVisitResource extends Resource
{
    use GatesModuleAccess;

    protected static ?string $model = MonitoringVisit::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedEye;

    protected static ?string $modelLabel = 'kunjungan monitoring';

    protected static ?string $pluralModelLabel = 'kunjungan monitoring';

    protected static ?string $navigationLabel = 'Monitoring PKL';

    protected static string|\UnitEnum|null $navigationGroup = 'PKL';

    protected static ?int $navigationSort = 5;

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
                Select::make('teacher_id')->label('Guru Pembimbing')->relationship('teacher', 'name')->searchable()->preload()->required(),
                DatePicker::make('visit_date')->label('Tanggal Kunjungan')->native(false)->required(),
                TextInput::make('student_condition')->label('Kondisi Siswa')->nullable()->maxLength(255),
                FileUpload::make('photo_path')->label('Foto Kunjungan')->disk('local')->directory('monitoring-pkl')->image()->nullable()->columnSpanFull(),
                Textarea::make('notes')->label('Catatan Monitoring')->rows(4)->required()->columnSpanFull(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('visit_date')->label('Tanggal')->date('d/m/Y')->sortable(),
                TextColumn::make('placement.student.name')->label('Siswa')->searchable()->sortable(),
                TextColumn::make('placement.industry.name')->label('Industri')->toggleable(),
                TextColumn::make('teacher.name')->label('Guru Pembimbing'),
                TextColumn::make('student_condition')->label('Kondisi Siswa')->placeholder('—')->toggleable(),
                TextColumn::make('notes')->label('Catatan')->limit(50),
            ])
            ->defaultSort('visit_date', 'desc')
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
            'index' => ListMonitoringVisits::route('/'),
            'create' => CreateMonitoringVisit::route('/create'),
            'edit' => EditMonitoringVisit::route('/{record}/edit'),
        ];
    }
}
