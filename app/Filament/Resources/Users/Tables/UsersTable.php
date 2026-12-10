<?php

namespace App\Filament\Resources\Users\Tables;

use App\Models\User;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class UsersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->label('Nama Lengkap')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('username')
                    ->label('Nama Pengguna')
                    ->searchable()
                    ->toggleable(),
                TextColumn::make('email')
                    ->label('Surel')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('schools.name')
                    ->label('Sekolah')
                    ->badge()
                    ->toggleable(),
                IconColumn::make('email_verified_at')
                    ->label('Surel Terverifikasi')
                    ->boolean(),
                TextColumn::make('created_at')
                    ->label('Dibuat Pada')
                    ->dateTime('d/m/Y H:i')
                    ->sortable()
                    ->toggleable(),
            ])
            ->checkIfRecordIsSelectableUsing(fn (User $record): bool => self::canBeManagedByCurrentUser($record))
            ->recordActions([
                EditAction::make()->label('Ubah')
                    ->visible(fn (User $record): bool => self::canBeManagedByCurrentUser($record)),
                DeleteAction::make()->label('Hapus')
                    ->visible(fn (User $record): bool => self::canBeManagedByCurrentUser($record)),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()->label('Hapus Terpilih'),
                ]),
            ]);
    }

    protected static function canBeManagedByCurrentUser(User $record): bool
    {
        $actor = auth()->user();

        if (! $actor instanceof User || $actor->is($record)) {
            return false;
        }

        if ($record->isSuperAdminPlatform() && ! $actor->isSuperAdminPlatform()) {
            return false;
        }

        return true;
    }
}
