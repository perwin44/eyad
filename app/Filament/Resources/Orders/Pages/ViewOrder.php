<?php

namespace App\Filament\Resources\Orders\Pages;

use App\Filament\Resources\Orders\OrderResource;
use Filament\Actions\Action;
use Filament\Forms\Components\Select;
use Filament\Resources\Pages\ViewRecord;
use Filament\Schemas\Schema;
use Filament\Schemas\Components\Section;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\RepeatableEntry;
use Filament\Support\Enums\FontWeight;

class ViewOrder extends ViewRecord
{
    protected static string $resource = OrderResource::class;

    public function infolist(Schema $infolist): Schema
    {
        return $infolist->schema([

            Section::make('Customer Information')
                ->columns(2)
                ->schema([
                    TextEntry::make('first_name')->label('First Name'),
                    TextEntry::make('last_name')->label('Last Name'),
                    TextEntry::make('email')->label('Email'),
                    TextEntry::make('mobile')->label('Mobile'),
                    TextEntry::make('country')->label('Country'),
                    TextEntry::make('city')->label('City'),
                    TextEntry::make('address')->label('Address')->columnSpanFull(),
                ]),

            Section::make('Order Summary')
                ->columns(2)
                ->schema([
                    TextEntry::make('transaction.transaction_id')
                        ->label('Transaction ID'),

                    TextEntry::make('transaction.payment_method')
                        ->label('Payment Method'),

                    TextEntry::make('sub_total')
                        ->label('Subtotal')
                        ->money('USD'),

                    TextEntry::make('shipping_cost')
                        ->label('Shipping Cost')
                        ->money('USD'),

                    TextEntry::make('amount')
                        ->label('Total Amount')
                        ->money('USD')
                        ->weight(FontWeight::Bold),

                    TextEntry::make('payment_status')
                        ->label('Payment Status')
                        ->badge()
                        ->color(fn ($state) => match($state) {
                            'completed' => 'success',
                            'pending'   => 'warning',
                            default     => 'gray',
                        }),

                    TextEntry::make('order_status')
                        ->label('Order Status')
                        ->badge()
                        ->color(fn ($state) => match($state) {
                            'completed' => 'success',
                            'cancelled' => 'danger',
                            'pending'   => 'warning',
                            default     => 'gray',
                        }),
                ]),

            Section::make('Order Products')
                ->schema([
                    RepeatableEntry::make('orderProducts')
                        ->label('')
                        ->columns(4)
                        ->schema([
                            TextEntry::make('product_name')->label('Product'),

                            TextEntry::make('variants')
                                ->label('Variants')
                                ->formatStateUsing(function ($state) {
                                    if (!$state) return '—';
                                    $decoded = is_string($state) ? json_decode($state, true) : $state;
                                    return is_array($decoded) ? implode(', ', $decoded) : '—';
                                }),

                            TextEntry::make('unit_price')->label('Unit Price')->money('USD'),
                            TextEntry::make('qty')->label('Qty'),
                        ]),
                ]),
        ]);
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('updateOrderStatus')
                ->label('Update Order Status')
                ->icon('heroicon-o-truck')
                ->color('primary')
                ->form([
                    Select::make('order_status')
                        ->label('Order Status')
                        ->options([
                            'pending'   => 'Pending',
                            'completed' => 'Completed',
                            'cancelled' => 'Cancelled',
                        ])
                        ->default(fn () => $this->record->order_status)
                        ->required(),
                ])
                ->action(function (array $data) {
                    $this->record->update(['order_status' => $data['order_status']]);
                    $this->refreshFormData(['order_status']);
                }),

            Action::make('updatePaymentStatus')
                ->label('Update Payment Status')
                ->icon('heroicon-o-credit-card')
                ->color('warning')
                ->form([
                    Select::make('payment_status')
                        ->label('Payment Status')
                        ->options([
                            'pending'   => 'Pending',
                            'completed' => 'Completed',
                        ])
                        ->default(fn () => $this->record->payment_status)
                        ->required(),
                ])
                ->action(function (array $data) {
                    $this->record->update(['payment_status' => $data['payment_status']]);
                    $this->refreshFormData(['payment_status']);
                }),
        ];
    }
}