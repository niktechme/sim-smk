<?php

namespace App\Filament\Resources\AuditLogs\Tables;

use App\Filament\Resources\AuditLogs\AuditLogResource;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class AuditLogsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('created_at')
                    ->label('Waktu')
                    ->dateTime('d/m/Y H:i')
                    ->sortable(),
                TextColumn::make('user.name')
                    ->label('Pengguna')
                    ->placeholder('Sistem')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('school.name')
                    ->label('Sekolah')
                    ->toggleable(),
                TextColumn::make('event_label')
                    ->label('Kejadian')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'Dibuat' => 'success',
                        'Diubah' => 'warning',
                        'Dihapus' => 'danger',
                        default => 'gray',
                    }),
                TextColumn::make('auditable_type')
                    ->label('Jenis Objek')
                    ->formatStateUsing(fn (string $state): string => AuditLogResource::auditableTypeOptions()[$state] ?? class_basename($state))
                    ->toggleable(),
                TextColumn::make('auditable_id')
                    ->label('ID Objek')
                    ->sortable(),
                TextColumn::make('ip_address')
                    ->label('Alamat IP')
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('event')
                    ->label('Kejadian')
                    ->options([
                        'created' => 'Dibuat',
                        'updated' => 'Diubah',
                        'deleted' => 'Dihapus',
                        'detached' => 'Dilepas dari Sekolah',
                    ]),
                SelectFilter::make('auditable_type')
                    ->label('Jenis Objek')
                    ->options(AuditLogResource::auditableTypeOptions()),
            ])
            ->recordActions([
                ViewAction::make()->label('Lihat'),
            ]);
    }
}
