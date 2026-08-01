<?php

namespace App\Filament\Resources\Orders;

use App\Filament\Resources\Orders\Pages\CreateOrder;
use App\Filament\Resources\Orders\Pages\EditOrder;
use App\Filament\Resources\Orders\Pages\ListOrders;
use App\Filament\Resources\Orders\Pages\ViewOrder;
use App\Filament\Resources\Orders\Schemas\OrderForm;
use App\Filament\Resources\Orders\Tables\OrdersTable;
use App\Models\Order;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Illuminate\Database\Eloquent\Builder;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class OrderResource extends Resource
{
    protected static ?string $model = Order::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-s-shopping-bag';

    public static function form(Schema $schema): Schema
    {
        return $schema->schema([
            // Add form fields here if needed for create/edit
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('invoice_id')
                    ->label('Invoice ID')
                    ->searchable(),

                TextColumn::make('buyer')
                    ->label('Buyer')
                    ->getStateUsing(fn ($record) =>  (trim($record->first_name . ' ' . $record->last_name) ?: 'Guest')
                    )
                    ->searchable(query: function ($query, $search) {
                        $query->where('first_name', 'like', "%{$search}%")
                            ->orWhere('last_name', 'like', "%{$search}%")
                            ->orWhereHas('user', fn ($q) => $q->where('name', 'like', "%{$search}%"));
                    }),

                TextColumn::make('amount')
                    ->money('USD')
                    ->sortable(),

                TextColumn::make('transaction.payment_method')
                    ->label('Payment Method')
                    ->default('N/A'),

                TextColumn::make('payment_status')
                    ->label('Payment')
                    ->formatStateUsing(fn ($state) => $state === 'pending' ? 'Pending' : 'Completed')
                    ->badge()
                    ->color(fn ($state) => match($state) {
                        'completed' => 'success',
                        'pending'   => 'warning',
                        default     => 'gray',
                    }),

                TextColumn::make('order_status')
                    ->label('Order Status')
                    ->formatStateUsing(fn ($state) => ucfirst($state))
                    ->badge()
                    ->color(fn ($state) => match($state) {
                        'pending'   => 'warning',
                        'completed' => 'success',
                        'cancelled' => 'danger',
                        default     => 'gray',
                    }),

                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable(),
            ])
            
            ->defaultSort('created_at', 'desc');
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->with(['user', 'transaction', 'orderProducts']);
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
            'index' => ListOrders::route('/'),
            'create' => CreateOrder::route('/create'),
            'edit' => EditOrder::route('/{record}/edit'),
            'view'   => ViewOrder::route('/{record}'),
        ];
    }
}
