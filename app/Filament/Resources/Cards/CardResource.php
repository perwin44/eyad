<?php

namespace App\Filament\Resources\Cards;

use App\Filament\Resources\Cards\Pages\CreateCard;
use App\Filament\Resources\Cards\Pages\EditCard;
use App\Filament\Resources\Cards\Pages\ListCards;
use App\Filament\Resources\Cards\Schemas\CardForm;
use App\Filament\Resources\Cards\Tables\CardsTable;
use App\Models\Card;
use BackedEnum;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\SpatieMediaLibraryImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class CardResource extends Resource 
{
    protected static ?string $model = Card::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-credit-card';

    public static function form(Schema $schema): Schema
    {
        return $schema->schema([

        TextInput::make('title')
            ->required(),

        TextInput::make('type')
            ->required(),

        TextInput::make('discount')
            ->integer(),

        TextInput::make('quantity')
            ->integer(),

        TextInput::make('price')
            ->required()
            ->numeric(),
        
        TextInput::make('offer_price')
            ->required()
            ->numeric(),

        SpatieMediaLibraryFileUpload::make('image')
            ->collection('image')
            ->image(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('title'),
                TextColumn::make('type'),
                TextColumn::make('discount'),
                TextColumn::make('quantity'),
                TextColumn::make('price'),
                TextColumn::make('offer_price'),
            SpatieMediaLibraryImageColumn::make('image')
            ->collection('image')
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
            'index' => ListCards::route('/'),
            'create' => CreateCard::route('/create'),
            'edit' => EditCard::route('/{record}/edit'),
        ];
    }
}
