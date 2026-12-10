<?php

namespace App\Filament\Resources\JobVacancies;

use App\Filament\Resources\Concerns\GatesModuleAccess;
use App\Filament\Resources\JobVacancies\Pages\CreateJobVacancy;
use App\Filament\Resources\JobVacancies\Pages\EditJobVacancy;
use App\Filament\Resources\JobVacancies\Pages\ListJobVacancies;
use App\Models\JobVacancy;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;

class JobVacancyResource extends Resource
{
    use GatesModuleAccess;

    protected static ?string $model = JobVacancy::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBriefcase;

    protected static ?string $modelLabel = 'lowongan kerja';

    protected static ?string $pluralModelLabel = 'lowongan kerja';

    protected static ?string $navigationLabel = 'Lowongan Kerja';

    protected static string|\UnitEnum|null $navigationGroup = 'BKK & Tamatan';

    protected static ?int $navigationSort = 1;

    protected static function moduleCode(): string
    {
        return 'M06';
    }

    protected static ?string $recordTitleAttribute = 'title';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->columns(2)
            ->components([
                TextInput::make('title')->label('Judul Lowongan')->required()->maxLength(255)->columnSpanFull(),
                Select::make('industry_id')->label('Perusahaan / DUDIKA')->relationship('industry', 'name')->searchable()->preload()->nullable(),
                TextInput::make('location')->label('Lokasi Penempatan')->nullable()->maxLength(255),
                TextInput::make('employment_type')->label('Jenis Pekerjaan')->nullable()->maxLength(50)->helperText('Contoh: Tetap, Kontrak, Magang.'),
                DatePicker::make('application_deadline')->label('Batas Lamaran')->native(false),
                Toggle::make('is_published')->label('Terbitkan Lowongan')->default(false),
                Textarea::make('description')->label('Deskripsi Pekerjaan')->rows(4)->nullable()->columnSpanFull(),
                Textarea::make('requirements')->label('Persyaratan')->rows(4)->nullable()->columnSpanFull(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('title')->label('Judul Lowongan')->searchable()->sortable(),
                TextColumn::make('industry.name')->label('Perusahaan')->placeholder('—')->toggleable(),
                TextColumn::make('location')->label('Lokasi')->placeholder('—')->toggleable(),
                TextColumn::make('employment_type')->label('Jenis')->placeholder('—')->toggleable(),
                IconColumn::make('is_published')->label('Terbit')->boolean(),
                TextColumn::make('application_deadline')->label('Batas Lamaran')->date('d/m/Y')->placeholder('—'),
                TextColumn::make('applications_count')->label('Jumlah Pelamar')->counts('applications'),
            ])
            ->filters([
                TernaryFilter::make('is_published')->label('Status Terbit'),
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
            'index' => ListJobVacancies::route('/'),
            'create' => CreateJobVacancy::route('/create'),
            'edit' => EditJobVacancy::route('/{record}/edit'),
        ];
    }
}
