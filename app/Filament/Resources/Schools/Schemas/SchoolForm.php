<?php

namespace App\Filament\Resources\Schools\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class SchoolForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(2)
            ->components([
                Section::make('Identitas Sekolah')
                    ->columns(2)
                    ->columnSpanFull()
                    ->components([
                        Select::make('organization_id')
                            ->label('Yayasan')
                            ->relationship('organization', 'name')
                            ->searchable()
                            ->preload()
                            ->required()
                            ->columnSpanFull(),
                        TextInput::make('name')
                            ->label('Nama Sekolah')
                            ->required()
                            ->maxLength(255)
                            ->columnSpanFull(),
                        TextInput::make('npsn')
                            ->label('NPSN')
                            ->required()
                            ->maxLength(8)
                            ->minLength(8)
                            ->regex('/^[0-9]{8}$/')
                            ->unique(ignoreRecord: true)
                            ->helperText('Nomor Pokok Sekolah Nasional, tepat 8 digit angka.'),
                        TextInput::make('phone')
                            ->label('Nomor Telepon')
                            ->tel()
                            ->maxLength(255),
                        TextInput::make('email')
                            ->label('Surel Sekolah')
                            ->email()
                            ->maxLength(255),
                        Toggle::make('is_active')
                            ->label('Aktif')
                            ->default(true),
                        Textarea::make('address')
                            ->label('Alamat Sekolah')
                            ->required()
                            ->rows(3)
                            ->columnSpanFull(),
                    ]),
                Section::make('Identitas Visual dan Dokumen')
                    ->columns(2)
                    ->columnSpanFull()
                    ->components([
                        FileUpload::make('logo_path')
                            ->label('Logo Sekolah')
                            ->disk('public')
                            ->directory('logo-sekolah')
                            ->image()
                            ->helperText('Berkas gambar logo resmi sekolah.')
                            ->columnSpanFull(),
                        Textarea::make('kop_surat')
                            ->label('Kop Surat')
                            ->rows(5)
                            ->helperText('Teks kop surat resmi yang digunakan pada dokumen sekolah.')
                            ->columnSpanFull(),
                    ]),
            ]);
    }
}
