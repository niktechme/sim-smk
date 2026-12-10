<?php

namespace App\Filament\Pages;

use App\Models\School;
use App\Models\User;
use App\Services\DapodikImportService;
use BackedEnum;
use Filament\Facades\Filament;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class ImportDapodik extends Page implements HasForms
{
    use InteractsWithForms;

    protected string $view = 'filament.pages.import-dapodik';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedArchiveBoxArrowDown;

    protected static ?string $navigationLabel = 'Impor Dapodik';

    protected static string|\UnitEnum|null $navigationGroup = 'Master Akademik';

    protected static ?int $navigationSort = 13;

    /**
     * @var array<string, mixed>|null
     */
    public ?array $data = [];

    /**
     * @var array{created: int, updated: int, errors: array<int, array{baris: int, pesan: string}>}|null
     */
    public ?array $importReport = null;

    /**
     * @param  array<string, mixed>  $parameters
     */
    public static function canAccess(array $parameters = []): bool
    {
        $tenant = Filament::getTenant();

        if (! $tenant instanceof School) {
            return true;
        }

        $user = auth()->user();

        if ($user instanceof User && $user->isSuperAdminPlatform()) {
            return true;
        }

        return $tenant->hasModuleEnabled('M02');
    }

    public function mount(): void
    {
        $user = auth()->user();

        if ($user instanceof User && ! $user->isSuperAdminPlatform() && ! $user->can('View:ImportDapodik')) {
            abort(403);
        }

        $this->getForm('form')?->fill();
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->statePath('data')
            ->components([
                Select::make('type')
                    ->label('Jenis Data')
                    ->options([
                        'students' => 'Data Siswa',
                        'teachers' => 'Data GTK',
                    ])
                    ->required(),
                FileUpload::make('file')
                    ->label('Berkas Dapodik')
                    ->disk('local')
                    ->directory('dapodik-imports')
                    ->acceptedFileTypes([
                        'text/csv',
                        'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                        'application/vnd.ms-excel',
                        'application/vnd.oasis.opendocument.spreadsheet',
                    ])
                    ->required()
                    ->helperText('Format CSV, XLSX, atau ODS hasil ekspor Dapodik. Baris pertama berisi judul kolom.'),
            ]);
    }

    public function importData(DapodikImportService $service): void
    {
        $tenant = Filament::getTenant();

        if (! $tenant instanceof School) {
            abort(403);
        }

        $data = $this->getForm('form')?->getState() ?? [];
        [$filePath, $storedPath] = $this->resolveUploadedPath($data['file'] ?? null);

        try {
            $this->importReport = $data['type'] === 'teachers'
                ? $service->importTeachers($tenant, $filePath)
                : $service->importStudents($tenant, $filePath);
        } finally {
            if ($storedPath !== null) {
                Storage::disk('local')->delete($storedPath);
            }
        }

        Notification::make()
            ->title('Impor Dapodik selesai')
            ->body("Dibuat: {$this->importReport['created']}, diperbarui: {$this->importReport['updated']}, error: ".count($this->importReport['errors']))
            ->success()
            ->send();
    }

    public function getTitle(): string|Htmlable
    {
        return 'Impor Dapodik';
    }

    /**
     * @return array{0: string, 1: string|null}
     */
    protected function resolveUploadedPath(mixed $file): array
    {
        if ($file instanceof UploadedFile) {
            return [$file->getRealPath(), null];
        }

        if (is_array($file)) {
            foreach ($file as $nested) {
                [$path, $storedPath] = $this->resolveUploadedPath($nested);

                if ($path !== '') {
                    return [$path, $storedPath];
                }
            }

            abort(422, 'Berkas tidak ditemukan.');
        }

        if (is_string($file) && $file !== '') {
            return [Storage::disk('local')->path($file), $file];
        }

        abort(422, 'Berkas tidak ditemukan.');
    }
}
