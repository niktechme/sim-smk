<?php

namespace App\Filament\Resources\AuditLogs\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class AuditLogInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informasi Kejadian')
                    ->columns(2)
                    ->components([
                        TextEntry::make('created_at')
                            ->label('Waktu Kejadian')
                            ->dateTime('d/m/Y H:i:s'),
                        TextEntry::make('user.name')
                            ->label('Pengguna')
                            ->placeholder('Sistem'),
                        TextEntry::make('school.name')
                            ->label('Sekolah')
                            ->placeholder('—'),
                        TextEntry::make('event_label')
                            ->label('Kejadian'),
                        TextEntry::make('auditable_label')
                            ->label('Objek'),
                        TextEntry::make('ip_address')
                            ->label('Alamat IP')
                            ->placeholder('—'),
                    ]),
                Section::make('Nilai Sebelumnya')
                    ->components([
                        TextEntry::make('old_values')
                            ->label('Nilai Lama')
                            ->formatStateUsing(fn (mixed $state): string => self::formatValues($state))
                            ->columnSpanFull(),
                    ]),
                Section::make('Nilai Sesudahnya')
                    ->components([
                        TextEntry::make('new_values')
                            ->label('Nilai Baru')
                            ->formatStateUsing(fn (mixed $state): string => self::formatValues($state))
                            ->columnSpanFull(),
                    ]),
                Section::make('Konteks Permintaan')
                    ->components([
                        TextEntry::make('user_agent')
                            ->label('Agen Pengguna')
                            ->placeholder('—')
                            ->columnSpanFull(),
                    ]),
            ]);
    }

    protected static function formatValues(mixed $state): string
    {
        if (! is_array($state) || $state === []) {
            return '—';
        }

        return json_encode($state, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?: '—';
    }
}
