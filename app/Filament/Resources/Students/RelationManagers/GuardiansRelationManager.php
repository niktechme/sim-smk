<?php

namespace App\Filament\Resources\Students\RelationManagers;

use App\Models\StudentGuardian;
use Closure;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class GuardiansRelationManager extends RelationManager
{
    protected static string $relationship = 'guardians';

    protected static ?string $title = 'Orang Tua / Wali';

    public function form(Schema $schema): Schema
    {
        return $schema
            ->columns(2)
            ->components([
                TextInput::make('name')->label('Nama Orang Tua / Wali')->required()->maxLength(255)->columnSpanFull(),
                Select::make('user_id')->label('Akun Login Orang Tua')->relationship('user', 'email')->searchable()->preload()->nullable()
                    ->helperText('Opsional. Kaitkan dengan akun pengguna orang tua untuk akses portal.')
                    ->rules(function (RelationManager $livewire, ?StudentGuardian $record = null): array {
                        $ownerRecord = $livewire->getOwnerRecord();

                        return [
                            function (string $attribute, mixed $value, Closure $fail) use ($ownerRecord, $record) {
                                if (! $value) {
                                    return;
                                }

                                $exists = StudentGuardian::query()
                                    ->where('student_id', $ownerRecord->getKey())
                                    ->where('user_id', $value)
                                    ->when($record?->exists, fn ($query) => $query->whereKeyNot($record->getKey()))
                                    ->exists();

                                if ($exists) {
                                    $fail('Akun orang tua ini sudah terhubung dengan siswa tersebut.');
                                }
                            },
                        ];
                    }),
                TextInput::make('relation')->label('Hubungan')->nullable()->maxLength(50)->helperText('Contoh: Ayah, Ibu, Wali.'),
                TextInput::make('phone')->label('Nomor Telepon')->tel()->nullable()->maxLength(255),
                TextInput::make('email')->label('Surel')->email()->nullable()->maxLength(255),
                Toggle::make('is_emergency_contact')->label('Kontak Darurat Utama'),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('name')
            ->columns([
                TextColumn::make('name')->label('Nama')->searchable()->sortable(),
                TextColumn::make('relation')->label('Hubungan')->placeholder('—'),
                TextColumn::make('phone')->label('Telepon')->placeholder('—')->toggleable(),
                TextColumn::make('email')->label('Surel')->placeholder('—')->toggleable(),
                TextColumn::make('user.email')->label('Akun Portal')->placeholder('Belum terhubung')->toggleable(),
                IconColumn::make('is_emergency_contact')->label('Kontak Darurat')->boolean(),
            ])
            ->headerActions([
                CreateAction::make()->label('Tambah Orang Tua / Wali'),
            ])
            ->recordActions([
                EditAction::make()->label('Ubah'),
                DeleteAction::make()->label('Hapus'),
            ])
            ->toolbarActions([
                BulkActionGroup::make([DeleteBulkAction::make()->label('Hapus Terpilih')]),
            ]);
    }
}
