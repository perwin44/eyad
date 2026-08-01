<?php

namespace App\Filament\Resources\Carousals;

use App\Filament\Resources\Carousals\Pages\CreateCarousal;
use App\Filament\Resources\Carousals\Pages\EditCarousal;
use App\Filament\Resources\Carousals\Pages\ListCarousals;
use App\Filament\Resources\Carousals\Schemas\CarousalForm;
use App\Filament\Resources\Carousals\Tables\CarousalsTable;
use App\Models\Carousal;
use BackedEnum;
use Filament\Forms\Components\Checkbox;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\SpatieMediaLibraryImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Support\Str;

class CarousalResource extends Resource
{
    protected static ?string $model = Carousal::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-photo';

    public static function form(Schema $schema): Schema
    {
        return $schema->schema([

        

        TextInput::make('title')
        ->required(),

        TextInput::make('text')
                ->required(),

        SpatieMediaLibraryFileUpload::make('image')
            ->collection('image')
            ->image(),

        RichEditor::make('description')
                        ->required()
                        ->toolbarButtons([
                            'blockquote',
                            'bold',
                            'bulletList',
                            'h2',
                            'h3',
                            'italic',
                            'link',
                            'orderedList',
                            'redo',
                            'strike',
                            'underline',
                            'undo',
                            'table',
                        ]),
        TextInput::make('serial')
            ->numeric()
            ->default(0)
            ->required()
            ->label('Order'),

                Checkbox::make('status'),
    ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('serial', 'asc')
            ->reorderable('serial')
            ->columns([
                TextColumn::make('title'),
                TextColumn::make('text'),
                TextColumn::make('serial'),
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
            'index' => ListCarousals::route('/'),
            'create' => CreateCarousal::route('/create'),
            'edit' => EditCarousal::route('/{record}/edit'),
        ];
    }
}
