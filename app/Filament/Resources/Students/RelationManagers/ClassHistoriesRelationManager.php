<?php

namespace App\Filament\Resources\Students\RelationManagers;

use App\Models\ClassGroup;
use App\Models\StudentClassHistory;
use Closure;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class ClassHistoriesRelationManager extends RelationManager
{
    protected static string $relationship = 'classHistories';

    protected static ?string $title = 'Riwayat Rombel';

    public function form(Schema $schema): Schema
    {
        return $schema
            ->columns(2)
            ->components([
                Select::make('academic_year_id')
                    ->label('Tahun Ajaran')
                    ->relationship('academicYear', 'name', modifyQueryUsing: fn (Builder $query) => $query->where('is_closed', false))
                    ->searchable()
                    ->preload()
                    ->required()
                    ->rules(function (RelationManager $livewire, ?StudentClassHistory $record = null): array {
                        $ownerRecord = $livewire->getOwnerRecord();

                        return [
                            function (string $attribute, mixed $value, Closure $fail) use ($ownerRecord, $record) {
                                if (! $value) {
                                    return;
                                }

                                $exists = StudentClassHistory::query()
                                    ->where('student_id', $ownerRecord->getKey())
                                    ->where('academic_year_id', $value)
                                    ->when($record?->exists, fn ($query) => $query->whereKeyNot($record->getKey()))
                                    ->exists();

                                if ($exists) {
                                    $fail('Siswa ini sudah memiliki riwayat rombel pada tahun ajaran tersebut.');
                                }
                            },
                        ];
                    })
                    ->live(),
                Select::make('class_group_id')
                    ->label('Rombel')
                    ->options(fn (Get $get): array => ClassGroup::query()
                        ->where('academic_year_id', $get('academic_year_id'))
                        ->orderBy('name')
                        ->pluck('name', 'id')
                        ->all())
                    ->searchable()
                    ->preload()
                    ->required(),
                DatePicker::make('enrolled_on')
                    ->label('Tanggal Masuk Rombel')
                    ->native(false)
                    ->nullable(),
                Textarea::make('notes')
                    ->label('Catatan')
                    ->rows(3)
                    ->nullable()
                    ->columnSpanFull(),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('id')
            ->columns([
                TextColumn::make('academicYear.name')
                    ->label('Tahun Ajaran')
                    ->sortable(),
                TextColumn::make('classGroup.name')
                    ->label('Rombel')
                    ->sortable(),
                TextColumn::make('enrolled_on')
                    ->label('Tanggal Masuk')
                    ->date('d/m/Y'),
                TextColumn::make('notes')
                    ->label('Catatan')
                    ->limit(40)
                    ->toggleable(),
            ])
            ->headerActions([
                CreateAction::make()->label('Tambah Riwayat'),
            ])
            ->recordActions([
                EditAction::make()->label('Ubah')
                    ->visible(fn (StudentClassHistory $record): bool => ! $record->academicYear->is_closed),
                DeleteAction::make()->label('Hapus')
                    ->visible(fn (StudentClassHistory $record): bool => ! $record->academicYear->is_closed),
            ]);
    }
}
