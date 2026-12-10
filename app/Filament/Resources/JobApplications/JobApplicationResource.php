<?php

namespace App\Filament\Resources\JobApplications;

use App\Filament\Resources\Concerns\GatesModuleAccess;
use App\Filament\Resources\JobApplications\Pages\CreateJobApplication;
use App\Filament\Resources\JobApplications\Pages\EditJobApplication;
use App\Filament\Resources\JobApplications\Pages\ListJobApplications;
use App\Models\JobApplication;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class JobApplicationResource extends Resource
{
    use GatesModuleAccess;

    protected static ?string $model = JobApplication::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedClipboardDocumentList;

    protected static ?string $modelLabel = 'lamaran kerja';

    protected static ?string $pluralModelLabel = 'lamaran kerja';

    protected static ?string $navigationLabel = 'Lamaran Kerja';

    protected static string|\UnitEnum|null $navigationGroup = 'BKK & Tamatan';

    protected static ?int $navigationSort = 2;

    protected static function moduleCode(): string
    {
        return 'M06';
    }

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->columns(2)
            ->components([
                Select::make('job_vacancy_id')->label('Lowongan')->relationship('vacancy', 'title')->searchable()->preload()->required()->columnSpanFull(),
                Select::make('student_id')->label('Siswa / Alumni Terkait')->relationship('student', 'name')->searchable()->preload()->nullable(),
                TextInput::make('applicant_name')->label('Nama Pelamar')->required()->maxLength(255),
                TextInput::make('applicant_email')->label('Surel Pelamar')->email()->nullable()->maxLength(255),
                TextInput::make('applicant_phone')->label('Telepon Pelamar')->tel()->nullable()->maxLength(255),
                Select::make('status')->label('Status Lamaran')->options([
                    'baru' => 'Baru',
                    'diproses' => 'Diproses',
                    'diterima' => 'Diterima',
                    'ditolak' => 'Ditolak',
                    'ditempatkan' => 'Ditempatkan',
                ])->required()->default('baru'),
                DateTimePicker::make('applied_at')->label('Tanggal Melamar'),
                Textarea::make('notes')->label('Catatan')->rows(3)->nullable()->columnSpanFull(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('applicant_name')->label('Nama Pelamar')->searchable()->sortable(),
                TextColumn::make('vacancy.title')->label('Lowongan')->searchable()->sortable(),
                TextColumn::make('student.name')->label('Siswa / Alumni')->placeholder('—')->toggleable(),
                TextColumn::make('status_label')->label('Status')->badge()->color(fn (string $state): string => match ($state) {
                    'Diterima' => 'success',
                    'Ditempatkan' => 'success',
                    'Ditolak' => 'danger',
                    'Diproses' => 'warning',
                    default => 'gray',
                }),
                TextColumn::make('applied_at')->label('Tanggal Melamar')->dateTime('d/m/Y H:i')->toggleable(),
            ])
            ->defaultSort('applied_at', 'desc')
            ->filters([
                SelectFilter::make('status')->label('Status')->options([
                    'baru' => 'Baru',
                    'diproses' => 'Diproses',
                    'diterima' => 'Diterima',
                    'ditolak' => 'Ditolak',
                    'ditempatkan' => 'Ditempatkan',
                ]),
                SelectFilter::make('job_vacancy_id')->label('Lowongan')->relationship('vacancy', 'title')->searchable()->preload(),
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
            'index' => ListJobApplications::route('/'),
            'create' => CreateJobApplication::route('/create'),
            'edit' => EditJobApplication::route('/{record}/edit'),
        ];
    }
}
