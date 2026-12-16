<?php

namespace App\Filament\Resources\Users;

use App\Filament\Resources\Users\Pages\CreateUser;
use App\Filament\Resources\Users\Pages\EditUser;
use App\Filament\Resources\Users\Pages\ListUsers;
use App\Models\User;
use App\Support\Permissions;
use BackedEnum;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Validation\Rules\Password;
use Spatie\Permission\Models\Role;
use UnitEnum;

class UserResource extends Resource
{
    protected static ?string $model = User::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedUserGroup;

    protected static string|UnitEnum|null $navigationGroup = 'System';

    protected static ?string $navigationLabel = 'Staff';

    public static function form(Schema $schema): Schema
    {
        return $schema->columns(2)->components([
            TextInput::make('name')->required()->maxLength(120),
            TextInput::make('email')->email()->required()->unique(ignoreRecord: true),
            TextInput::make('phone')->tel()->maxLength(32),
            Select::make('locale')->label('Language')->options(['en' => 'English', 'ar' => 'Arabic'])->default('en'),
            Select::make('roles')->relationship('roles', 'name')->multiple()->preload()->required()
                ->getOptionLabelFromRecordUsing(fn ($record) => str($record->name)->replace('_', ' ')->title())
                // Only super admins can hand out the super admin role.
                ->options(fn () => Role::query()
                    ->when(! auth()->user()->hasRole(Permissions::ROLE_SUPER_ADMIN), fn ($q) => $q->where('name', '!=', Permissions::ROLE_SUPER_ADMIN))
                    ->pluck('name', 'id')->map(fn ($n) => str($n)->replace('_', ' ')->title())),
            Toggle::make('is_active')->label('Can sign in')->default(true)->inline(false)
                ->disabled(fn (?User $record) => $record?->is(auth()->user())),
            TextInput::make('password')->password()->revealable()
                ->rule(Password::min(12)->mixedCase()->numbers())
                ->required(fn (string $operation) => $operation === 'create')
                ->dehydrated(fn (?string $state) => filled($state))
                ->helperText(fn (string $operation) => $operation === 'edit' ? 'Leave empty to keep the current password.' : 'At least 12 characters with upper and lower case and a number.'),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')->searchable(),
                TextColumn::make('email')->searchable(),
                TextColumn::make('roles.name')->badge()->formatStateUsing(fn ($state) => str($state)->replace('_', ' ')->title()),
                IconColumn::make('is_active')->label('Active')->boolean(),
                IconColumn::make('app_authentication_secret')->label('2FA')->boolean()
                    ->getStateUsing(fn (User $r) => filled($r->app_authentication_secret)),
                TextColumn::make('created_at')->date('d M Y'),
            ])
            ->recordActions([EditAction::make()]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListUsers::route('/'),
            'create' => CreateUser::route('/create'),
            'edit' => EditUser::route('/{record}/edit'),
        ];
    }
}
