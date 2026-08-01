<?php

namespace App\Filament\Resources\ShippingRules;

use App\Filament\Resources\ShippingRules\Pages\CreateShippingRule;
use App\Filament\Resources\ShippingRules\Pages\EditShippingRule;
use App\Filament\Resources\ShippingRules\Pages\ListShippingRules;
use App\Filament\Resources\ShippingRules\Schemas\ShippingRuleForm;
use App\Filament\Resources\ShippingRules\Tables\ShippingRulesTable;
use App\Models\ShippingRule;
use BackedEnum;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;


class ShippingRuleResource extends Resource
{
    protected static ?string $model = ShippingRule::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-s-truck';

    public static function form(Schema $schema): Schema
    {
        return $schema->schema([
            TextInput::make('name')
                ->required()
                ->maxLength(255),

            TextInput::make('type')
                ->required()
                ->maxLength(255),

            TextInput::make('min_cost')
                ->numeric()
                ->nullable()
                ->label('Minimum Cost')

                // 👇 ADD HERE
                ->visible(fn (Get $get) => in_array($get('type'), ['weight', 'price']))
                ->disabled(fn (Get $get) => $get('type') === 'free'),

            TextInput::make('cost')
                ->numeric()
                ->required()
                ->label('Shipping Cost')

                // 👇 ALSO HERE if you want same logic
                ->disabled(fn (Get $get) => $get('type') === 'free'),

            Toggle::make('status')
                ->label('Active')
                ->default(true),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('type')
                    ->badge()
                    ->color(fn (string $state) => match ($state) {
                        'flat_cost' => 'success',
                        'fixed' => 'primary',
                        'weight' => 'warning',
                        'price' => 'info',
                        default => 'gray',
                    }),

                TextColumn::make('min_cost')
                    ->label('Min Cost')
                    ->money('USD')
                    ->sortable(),

                TextColumn::make('cost')
                    ->money('USD')
                    ->sortable(),

                IconColumn::make('status')
                    ->boolean(),

                TextColumn::make('created_at')
                    ->dateTime()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('type')
                    ->options([
                        'fixed' => 'Fixed',
                        'free' => 'Free Shipping',
                        'weight' => 'By Weight',
                        'price' => 'By Price',
                    ]),

                TernaryFilter::make('status'),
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
            'index' => ListShippingRules::route('/'),
            'create' => CreateShippingRule::route('/create'),
            'edit' => EditShippingRule::route('/{record}/edit'),
        ];
    }
}
