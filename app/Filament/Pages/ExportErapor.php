<?php

namespace App\Filament\Pages;

use App\Models\AcademicYear;
use App\Models\ClassGroup;
use App\Models\School;
use App\Models\Semester;
use App\Models\User;
use App\Services\EraporExportService;
use BackedEnum;
use Filament\Facades\Filament;
use Filament\Forms\Components\Select;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class ExportErapor extends Page implements HasForms
{
    use InteractsWithForms;

    protected string $view = 'filament.pages.export-erapor';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedArchiveBoxArrowDown;

    protected static ?string $navigationLabel = 'Ekspor e-Rapor';

    protected static string|\UnitEnum|null $navigationGroup = 'Penilaian';

    protected static ?int $navigationSort = 4;

    /**
     * @var array<string, mixed>|null
     */
    public ?array $data = [];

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

        return $tenant->hasModuleEnabled('M05');
    }

    public function mount(): void
    {
        $user = auth()->user();

        if ($user instanceof User && ! $user->isSuperAdminPlatform() && ! $user->can('View:ExportErapor')) {
            abort(403);
        }

        $this->getForm('form')?->fill();
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->statePath('data')
            ->components([
                Select::make('academic_year_id')
                    ->label('Tahun Ajaran')
                    ->options(fn (): array => AcademicYear::query()->orderByDesc('name')->pluck('name', 'id')->all())
                    ->required()
                    ->live(),
                Select::make('semester_id')
                    ->label('Semester')
                    ->options(fn (Get $get): array => Semester::query()
                        ->where('academic_year_id', $get('academic_year_id'))
                        ->orderBy('sequence')
                        ->pluck('name', 'id')
                        ->all())
                    ->nullable(),
                Select::make('class_group_id')
                    ->label('Rombel (opsional)')
                    ->options(fn (): array => ClassGroup::query()->orderBy('name')->pluck('name', 'id')->all())
                    ->searchable()
                    ->preload()
                    ->nullable(),
            ]);
    }

    public function export(EraporExportService $service): ?BinaryFileResponse
    {
        $tenant = Filament::getTenant();

        if (! $tenant instanceof School) {
            abort(403);
        }

        $data = $this->getForm('form')?->getState() ?? [];

        $academicYear = AcademicYear::query()->findOrFail((int) ($data['academic_year_id'] ?? 0));
        $classGroup = isset($data['class_group_id']) ? ClassGroup::query()->find((int) $data['class_group_id']) : null;

        $rows = $service->collectRows(
            $academicYear,
            isset($data['semester_id']) ? (int) $data['semester_id'] : null,
            $classGroup,
        );

        if ($rows->isEmpty()) {
            Notification::make()
                ->title('Tidak ada data nilai')
                ->body('Tidak ditemukan nilai untuk pilihan tahun ajaran/semester tersebut.')
                ->warning()
                ->send();

            return null;
        }

        $directory = 'exports';
        $fileName = 'nilai-erapor-'.$tenant->id.'-'.$academicYear->id.'-'.now()->format('YmdHis').'.xlsx';
        $storedPath = "{$directory}/{$fileName}";
        $absolutePath = Storage::disk('local')->path($storedPath);

        if (! is_dir(dirname($absolutePath))) {
            mkdir(dirname($absolutePath), 0777, true);
        }

        $service->writeXlsx($rows, $absolutePath);

        return response()
            ->download($absolutePath, $fileName, [])
            ->deleteFileAfterSend(true);
    }

    public function getTitle(): string|Htmlable
    {
        return 'Ekspor e-Rapor';
    }
}
