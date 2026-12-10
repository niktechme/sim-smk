<?php

namespace App\Filament\Resources\AuditLogs;

use App\Filament\Resources\AuditLogs\Pages\ListAuditLogs;
use App\Filament\Resources\AuditLogs\Pages\ViewAuditLog;
use App\Filament\Resources\AuditLogs\Schemas\AuditLogInfolist;
use App\Filament\Resources\AuditLogs\Tables\AuditLogsTable;
use App\Models\AuditLog;
use App\Models\Organization;
use App\Models\School;
use App\Models\SchoolModule;
use App\Models\User;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class AuditLogResource extends Resource
{
    protected static ?string $model = AuditLog::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedClipboardDocumentList;

    protected static ?string $modelLabel = 'log audit';

    protected static ?string $pluralModelLabel = 'log audit';

    protected static ?string $navigationLabel = 'Log Audit';

    protected static string|\UnitEnum|null $navigationGroup = 'Fondasi Platform';

    protected static ?int $navigationSort = 2;

    public static function infolist(Schema $schema): Schema
    {
        return AuditLogInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return AuditLogsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListAuditLogs::route('/'),
            'view' => ViewAuditLog::route('/{record}'),
        ];
    }

    /**
     * Label bahasa Indonesia untuk jenis objek yang diaudit.
     *
     * @return array<class-string, string>
     */
    public static function auditableTypeOptions(): array
    {
        return [
            Organization::class => 'Yayasan',
            School::class => 'Sekolah',
            SchoolModule::class => 'Modul Sekolah',
            User::class => 'Pengguna',
        ];
    }
}
