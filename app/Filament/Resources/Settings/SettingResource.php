<?php

namespace App\Filament\Resources\Settings;

use App\Enums\RolesEnum;
use App\Filament\Resources\Settings\Pages\CreateSetting;
use App\Filament\Resources\Settings\Pages\EditSetting;
use App\Filament\Resources\Settings\Pages\ListSettings;
use App\Filament\Resources\Settings\Schemas\SettingForm;
use App\Filament\Resources\Settings\Tables\SettingsTable;
use App\Models\Setting;
use BackedEnum;
use Filament\Facades\Filament;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Filament\Pages\Enums\SubNavigationPosition;
use Filament\Tables\Columns\SpatieMediaLibraryImageColumn;
use Filament\Tables\Columns\TextColumn;

class SettingResource extends Resource
{
    protected static ?string $model = Setting::class;

    protected static string|BackedEnum|null $navigationIcon ='heroicon-s-cog';

    protected static ?SubNavigationPosition $subNavigationPosition = SubNavigationPosition::End;

    protected static ?string $recordTitleAttribute = 'Setting';
    public static function form(Schema $schema): Schema
    {
        return $schema->schema([

        Grid::make(2)->schema([

            TextInput::make('site_name')
                ->required(),

            TextInput::make('site_email')
                ->email()
                ->required(),

            TextInput::make('phone'),

            TextInput::make('address'),

            TextInput::make('map')
                ->required(),

        ]),

        Grid::make(2)->schema([

            SpatieMediaLibraryFileUpload::make('logo')
                ->collection('logo')
                ->image(),

            SpatieMediaLibraryFileUpload::make('favicon')
                ->collection('favicon')
                ->image(),

            

        ])

    ]);
    }
    

    public static function table(Table $table): Table
    {
        return $table
        ->columns([
            TextColumn::make('site_name')
                ->searchable()
                ->sortable(),

            TextColumn::make('site_email')
                ->searchable()
                ->sortable(),

            TextColumn::make('phone')
                ->searchable()
                ->sortable(),

            TextColumn::make('address')
                ->searchable()
                ->sortable(),
            
            SpatieMediaLibraryImageColumn::make('logo')
            ->collection('logo')
            ->circular(),

            SpatieMediaLibraryImageColumn::make('favicon')
            ->collection('favicon')
            ->circular(),
        ]);
        
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListSettings::route('/'),
            'create' => CreateSetting::route('/create'),
            'edit' => EditSetting::route('/{record}/edit'),
        ];
    }

    public static function canViewAny(): bool
    {
        $user = Filament::auth()->user();
        return $user && $user->hasRole(RolesEnum::Admin);
    }
}
