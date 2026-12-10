<?php

namespace App\Filament\Resources\Announcements;

use App\Filament\Resources\Announcements\Pages\CreateAnnouncement;
use App\Filament\Resources\Announcements\Pages\EditAnnouncement;
use App\Filament\Resources\Announcements\Pages\ListAnnouncements;
use App\Filament\Resources\Concerns\GatesModuleAccess;
use App\Models\Announcement;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;

class AnnouncementResource extends Resource
{
    use GatesModuleAccess;

    protected static ?string $model = Announcement::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedMegaphone;

    protected static ?string $modelLabel = 'pengumuman';

    protected static ?string $pluralModelLabel = 'pengumuman';

    protected static ?string $navigationLabel = 'Pengumuman';

    protected static string|\UnitEnum|null $navigationGroup = 'Portal & Pengumuman';

    protected static ?int $navigationSort = 1;

    protected static function moduleCode(): string
    {
        return 'M11';
    }

    protected static ?string $recordTitleAttribute = 'title';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')->label('Judul Pengumuman')->required()->maxLength(255),
                Select::make('audience')->label('Tujuan Pengumuman')->options([
                    'semua' => 'Semua',
                    'orang_tua' => 'Orang Tua',
                    'siswa' => 'Siswa',
                    'guru' => 'Guru',
                ])->required()->default('semua'),
                DateTimePicker::make('published_at')->label('Tanggal Terbit'),
                Toggle::make('is_published')->label('Terbitkan Sekarang')
                    ->helperText('Pengumuman terbit akan dikirim sebagai notifikasi kepada orang tua/wali terkait.'),
                RichEditor::make('body')->label('Isi Pengumuman')->required()->columnSpanFull(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('title')->label('Judul')->searchable()->sortable(),
                TextColumn::make('audience')->label('Tujuan')->badge()->formatStateUsing(fn (string $state): string => match ($state) {
                    'orang_tua' => 'Orang Tua',
                    'siswa' => 'Siswa',
                    'guru' => 'Guru',
                    default => 'Semua',
                }),
                IconColumn::make('is_published')->label('Terbit')->boolean(),
                TextColumn::make('published_at')->label('Tanggal Terbit')->dateTime('d/m/Y H:i')->placeholder('—'),
            ])
            ->defaultSort('published_at', 'desc')
            ->filters([
                SelectFilter::make('audience')->label('Tujuan')->options([
                    'semua' => 'Semua',
                    'orang_tua' => 'Orang Tua',
                    'siswa' => 'Siswa',
                    'guru' => 'Guru',
                ]),
                TernaryFilter::make('is_published')->label('Status Terbit'),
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
            'index' => ListAnnouncements::route('/'),
            'create' => CreateAnnouncement::route('/create'),
            'edit' => EditAnnouncement::route('/{record}/edit'),
        ];
    }
}
