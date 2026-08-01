<?php

namespace App\Filament\Resources\Products\Pages;

use App\Enums\ProductVariationTypeEnum;
use App\Filament\Resources\Products\ProductResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;
use Filament\Schemas\Schema;
use BackedEnum;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Illuminate\Database\Eloquent\Model;
use Filament\Schemas\Components\Grid;

class ProductVariations extends EditRecord
{
    protected static string $resource = ProductResource::class;

    protected static ?string $navigationLabel = 'Product Variations';
    protected static ?string $title = 'Product Variations';
    protected static string|BackedEnum|null $navigationIcon = 'heroicon-m-clipboard-document-list';


    public function form(Schema $schema): Schema
    {
        $types = $this->record->variationTypes;
        $fields = [];

        foreach ($types as $type) {
            $fields[] = Hidden::make('variation_type_' . ($type->id) . '.id');

            $fields[] = TextInput::make('variation_type_' . ($type->id) . '.name')
                ->label($type->name);
                // ->disabled()
                // ->dehydrated(false);
        }

        return $schema->schema([
            Repeater::make(name: 'variations')
                ->label(false)
                ->collapsible()
                ->addable(false)
                ->defaultItems(count: 1)
                ->schema([
                    Section::make()
                        ->schema($fields)
                        ->columns(2),

                    Grid::make(2)->schema([
                        TextInput::make(name: 'price')
                            ->label(label: 'Price')
                            ->numeric(),

                        TextInput::make(name: 'quantity')
                            ->label(label: 'Quantity')
                            ->numeric(),
                    ]),
                ])
                ->columns(columns: 2)
                ->columnSpan(span: 2),
        ]);
    }


    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }

      protected function mutateFormDataBeforeFill(array $data): array
    {
        $variations = $this->record->variations->toArray();

        $data['variations'] = $this->mergeCartesianWithExisting(
            $this->record->variationTypes,
            $variations
        );

        return $data;
    }

    private function mergeCartesianWithExisting($variationTypes, $existingData): array
    {
        $defaultQuantity = $this->record->quantity;
        $defaultPrice = $this->record->price;

        $cartesianProduct = $this->cartesianProduct(
            $variationTypes,
            $defaultQuantity,
            $defaultPrice
        );
        $mergedResult=[];

        foreach ($cartesianProduct as $product) {
            // Extract option IDs from the current product combination
            $optionIds = collect($product)
                ->filter(fn($value, $key) => str_starts_with($key, 'variation_type_'))
                ->map(fn($option) => $option['id'])
                ->values()
                ->toArray();
        
        // Find matching entry in existing data
        $match = array_filter($existingData, function ($existingOption) use ($optionIds) {
            return $existingOption['variation_type_option_ids'] == $optionIds;
        });

        // If match is found, override quantity and price
        if (!empty($match)) {
            $existingEntry = reset($match);
            $product['id'] = $existingEntry['id'];
            $product['quantity'] = $existingEntry['quantity'];
            $product['price'] = $existingEntry['price'];
        } else {
            // Set default quantity and price if no match
            $product['quantity'] = $defaultQuantity;
            $product['price'] = $defaultPrice;
        }

        $mergedResult[] = $product;

        }

        return $mergedResult;

    }

    private function cartesianProduct($variationTypes, $defaultQuantity = null, $defaultPrice = null): array
    {
        $result = [[]];

        foreach ($variationTypes as $index => $variationType) {
            $temp = [];

            foreach ($variationType->options as $option) {
                // Add the current option to all existing combinations
                foreach ($result as $combination) {
                    $newCombination = $combination + [
                        'variation_type_' . ($variationType->id) => [
                            'id' => $option->id,
                            'name' => $option->name,
                            'label' => $variationType->name,
                        ],
                    ];

                    $temp[] = $newCombination;
                }
            }

            $result = $temp; //Update result with new combinations
        }

        // Add quantity and price to completed combinations
        foreach ($result as &$combination) {
            if (count($combination) === count($variationTypes)) {
                $combination['quantity'] = $defaultQuantity;
                $combination['price'] = $defaultPrice;
            }
        }

        return $result; 
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        // Initialize an array to hold the formatted data
        $formattedData = [];

        // Loop through each variation to restructure it
        foreach ($data['variations'] as $option) {

            $variationTypeOptionIds = [];

            foreach ($this->record->variationTypes as $i => $variationType) {
                $variationTypeOptionIds[] =
                    $option['variation_type_' . ($variationType->id)]['id'];
            }

            $quantity = $option['quantity'];
            $price = $option['price'];

            // Prepare the data structure for the database
            $formattedData[] = [
                'id' => $option['id'] ?? null,
                'variation_type_option_ids' => $variationTypeOptionIds,
                'quantity' => $quantity,
                'price' => $price,
            ];
        }

        $data['variations'] = $formattedData;
        return $data;
    }

    protected function handleRecordUpdate(Model $record, array $data): Model
    {
        $variations = $data['variations'];

        unset($data['variations']);

        $variations = collect($variations)
        ->map(function ($variation) {
            return [
                'id' => $variation['id'],
                'variation_type_option_ids' => json_encode($variation['variation_type_option_ids']),
                'quantity' => $variation['quantity'],
                'price' => $variation['price'],
            ];
        })
        ->toArray();


        //$record->update($data);

        //$record->variations()->delete();
        $record->variations()->upsert($variations,['id'],['variation_type_option_ids', 'quantity', 'price']);

        return $record;
    }

}
