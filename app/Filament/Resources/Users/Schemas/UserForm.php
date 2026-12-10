<?php

namespace App\Filament\Resources\Users\Schemas;

use App\Models\Concerns\AuditLogger;
use App\Models\School;
use App\Models\User;
use Filament\Facades\Filament;
use Filament\Forms\Components\CheckboxList;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;

class UserForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(2)
            ->components([
                Section::make('Identitas Pengguna')
                    ->columns(2)
                    ->columnSpanFull()
                    ->components([
                        TextInput::make('name')
                            ->label('Nama Lengkap')
                            ->required()
                            ->maxLength(255)
                            ->columnSpanFull(),
                        TextInput::make('username')
                            ->label('Nama Pengguna')
                            ->nullable()
                            ->maxLength(255)
                            ->unique(ignoreRecord: true)
                            ->helperText('Dapat digunakan untuk masuk selain surel. Kosongkan bila tidak digunakan.'),
                        TextInput::make('email')
                            ->label('Surel')
                            ->required()
                            ->email()
                            ->maxLength(255)
                            ->unique(ignoreRecord: true),
                        TextInput::make('password')
                            ->label('Kata Sandi')
                            ->password()
                            ->revealable()
                            ->autocomplete(fn (string $context): string => $context === 'create' ? 'new-password' : 'current-password')
                            ->dehydrated(fn ($state): bool => filled($state))
                            ->required(fn (string $context): bool => $context === 'create')
                            ->minLength(8)
                            ->maxLength(255)
                            ->helperText('Kosongkan pada perubahan bila kata sandi tidak ingin diganti.')
                            ->columnSpanFull(),
                    ]),
                Section::make('Keanggotaan dan Peran Sekolah')
                    ->columns(2)
                    ->columnSpanFull()
                    ->components([
                        CheckboxList::make('schools')
                            ->label('Keanggotaan Sekolah')
                            ->relationship('schools', 'name', modifyQueryUsing: function (Builder $query) {
                                $actor = auth()->user();

                                if ($actor instanceof User && ! $actor->isSuperAdminPlatform()) {
                                    $query->whereIn('schools.id', $actor->schools()->pluck('schools.id')->all());
                                }

                                return $query;
                            })
                            ->columns(2)
                            ->searchable()
                            ->default(fn (): array => Filament::getTenant() instanceof School ? [Filament::getTenant()->getKey()] : [])
                            ->helperText('Sekolah tempat pengguna menjadi anggota. Peran ditetapkan per sekolah pada kolom di bawah saat sekolah aktif dipilih.')
                            ->columnSpanFull()
                            ->saveRelationshipsUsing(function (User $record, array $state) {
                                $newSchoolIds = collect($state)
                                    ->map(fn ($id): int => (int) $id)
                                    ->values()
                                    ->all();

                                $oldMemberships = DB::table('school_user')
                                    ->where('user_id', $record->getKey())
                                    ->pluck('role_name', 'school_id');

                                $oldSchoolIds = $oldMemberships->keys()
                                    ->map(fn ($id): int => (int) $id)
                                    ->all();

                                $actor = auth()->user();

                                if ($actor instanceof User && ! $actor->isSuperAdminPlatform()) {
                                    $allowedSchoolIds = $actor->schools()->pluck('schools.id')
                                        ->map(fn ($id): int => (int) $id)
                                        ->all();

                                    $preservedSchoolIds = array_values(array_diff($oldSchoolIds, $allowedSchoolIds));

                                    $newSchoolIds = array_values(array_unique(array_merge(
                                        $preservedSchoolIds,
                                        array_intersect($newSchoolIds, $allowedSchoolIds),
                                    )));
                                }

                                $record->schools()->sync($newSchoolIds);

                                $teamKey = config('permission.column_names.team_foreign_key', 'team_id');

                                foreach (array_diff($oldSchoolIds, $newSchoolIds) as $removedSchoolId) {
                                    DB::table(config('permission.table_names.model_has_roles', 'model_has_roles'))
                                        ->where('model_type', $record->getMorphClass())
                                        ->where('model_id', $record->getKey())
                                        ->where($teamKey, $removedSchoolId)
                                        ->delete();

                                    app(AuditLogger::class)->record(
                                        $record,
                                        'detached',
                                        [
                                            'school_id' => $removedSchoolId,
                                            'is_member' => true,
                                            'role_name' => $oldMemberships->get($removedSchoolId),
                                        ],
                                        [
                                            'school_id' => $removedSchoolId,
                                            'is_member' => false,
                                            'role_name' => null,
                                        ],
                                        $removedSchoolId,
                                    );
                                }

                                foreach (array_diff($newSchoolIds, $oldSchoolIds) as $addedSchoolId) {
                                    app(AuditLogger::class)->record(
                                        $record,
                                        'created',
                                        [
                                            'school_id' => $addedSchoolId,
                                            'is_member' => false,
                                            'role_name' => null,
                                        ],
                                        [
                                            'school_id' => $addedSchoolId,
                                            'is_member' => true,
                                            'role_name' => null,
                                        ],
                                        $addedSchoolId,
                                    );
                                }

                                $record->unsetRelation('schools')->unsetRelation('roles')->unsetRelation('permissions');
                            }),
                        Select::make('school_role')
                            ->label('Peran di Sekolah Aktif')
                            ->options(function (): array {
                                $roles = Role::query()
                                    ->whereNull('team_id')
                                    ->orderBy('name');

                                $actor = auth()->user();

                                if (! $actor instanceof User || ! $actor->isSuperAdminPlatform()) {
                                    $roles->where('name', '!=', 'Super Admin Platform');
                                }

                                return $roles->pluck('name', 'name')->all();
                            })
                            ->searchable()
                            ->preload()
                            ->helperText('Peran berlaku hanya di sekolah yang sedang aktif. Pengguna dapat memiliki peran berbeda di sekolah lain.')
                            ->columnSpanFull()
                            ->saveRelationshipsUsing(function (User $record, $state) {
                                $tenant = Filament::getTenant();

                                if ($tenant instanceof School) {
                                    $requestedRole = filled($state) ? (string) $state : null;
                                    $actor = auth()->user();

                                    if ($requestedRole === 'Super Admin Platform' && (! $actor instanceof User || ! $actor->isSuperAdminPlatform())) {
                                        $requestedRole = $record->roleNameForSchool($tenant);
                                    }

                                    $record->syncSchoolRole($tenant, $requestedRole);
                                }
                            }),
                    ]),
            ]);
    }
}
