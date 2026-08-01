<?php

namespace App\Filament\Resources\Products\RelationManagers;

use Filament\Actions\AssociateAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\DissociateAction;
use Filament\Actions\DissociateBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Notifications\Notification;
use Filament\Tables\Table;


class ReviewsRelationManager extends RelationManager
{
    protected static string $relationship = 'reviews';

    public function form(Schema $schema): Schema
    {
        return $schema
        ->components([
            TextInput::make('name')
                ->required()
                ->maxLength(255),

            TextInput::make('email')
                ->email()
                ->required(),

            Select::make('rating')
                ->options([
                    1 => '⭐',
                    2 => '⭐⭐',
                    3 => '⭐⭐⭐',
                    4 => '⭐⭐⭐⭐',
                    5 => '⭐⭐⭐⭐⭐',
                ])
                ->required(),

            Textarea::make('review')
                ->rows(4)
                ->required()
                ->columnSpanFull(),

            Toggle::make('status')
                ->label('Approved')
                ->default(false),
        ]);
    }

    public function table(Table $table): Table
    {
        return $table
        ->columns([
            TextColumn::make('user.name')->label('User')->default('Guest'),

            TextColumn::make('user.email')->label('Email'),

            TextColumn::make('rating')
                ->formatStateUsing(fn ($state) => str_repeat('⭐', $state) . " ($state/5)"),

            TextColumn::make('review')->limit(50),

            ToggleColumn::make('status')
                ->label('Approved')
                ->onColor('success')
                ->offColor('danger')
                ->updateStateUsing(function ($record, $state) {
                    $record->update(['status' => $state]);

                    Notification::make()
                        ->title($state ? 'Review Approved ✅' : 'Review Unapproved ❌')
                        ->success()
                        ->send();
                }),
        ]);
    }
}
