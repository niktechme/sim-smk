<?php

namespace App\Filament\Resources\CompetencySchemes;

use App\Filament\Resources\CompetencySchemes\Pages\CreateCompetencyScheme;
use App\Filament\Resources\CompetencySchemes\Pages\EditCompetencyScheme;
use App\Filament\Resources\CompetencySchemes\Pages\ListCompetencySchemes;
use App\Filament\Resources\Concerns\GatesModuleAccess;
use App\Models\CompetencyScheme;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Facades\Filament;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Validation\Rules\Unique;

class CompetencySchemeResource extends Resource
{
    use GatesModuleAccess;

    protected static ?string $model = CompetencyScheme::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedClipboardDocumentCheck;

    protected static ?string $modelLabel = 'skema uji kompetensi';

    protected static ?string $pluralModelLabel = 'skema uji kompetensi';

    protected static ?string $navigationLabel = 'Skema UKK';

    protected static string|\UnitEnum|null $navigationGroup = 'Uji Kompetensi';

    protected static ?int $navigationSort = 1;

    protected static function moduleCode(): string
    {
        return 'M07';
    }

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->columns(2)
            ->components([
                TextInput::make('code')->label('Kode Skema')->required()->maxLength(100)
                    ->unique(
                        table: 'competency_schemes',
                        column: 'code',
                        ignoreRecord: true,
                        modifyRuleUsing: fn (Unique $rule): Unique => $rule->where('school_id', Filament::getTenant()?->getKey()),
                    ),
                TextInput::make('name')->label('Nama Skema')->required()->maxLength(255),
                Select::make('expertise_concentration_id')->label('Konsentrasi Keahlian')->relationship('expertiseConcentration', 'name')->searchable()->preload()->nullable()->columnSpanFull(),
                Textarea::make('description')->label('Keterangan')->rows(3)->nullable()->columnSpanFull(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')->label('Nama Skema')->searchable()->sortable(),
                TextColumn::make('code')->label('Kode')->searchable(),
                TextColumn::make('expertiseConcentration.name')->label('Konsentrasi Keahlian')->placeholder('—')->toggleable(),
                TextColumn::make('competency_tests_count')->label('Jumlah Jadwal Uji')->counts('competencyTests'),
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
            'index' => ListCompetencySchemes::route('/'),
            'create' => CreateCompetencyScheme::route('/create'),
            'edit' => EditCompetencyScheme::route('/{record}/edit'),
        ];
    }
}
