<?php

namespace App\Filament\Resources\Products;

use App\Enums\ProductStatusEnum;
use App\Enums\RolesEnum;
use App\Filament\Resources\Products\Pages\CreateProduct;
use App\Filament\Resources\Products\Pages\EditProduct;
use App\Filament\Resources\Products\Pages\ListProducts;
use App\Filament\Resources\Products\Pages\ProductImages;
use App\Filament\Resources\Products\Pages\ProductVariations;
use App\Filament\Resources\Products\Pages\ProductVariationTypes;
use App\Filament\Resources\Products\Schemas\ProductForm;
use App\Filament\Resources\Products\Tables\ProductsTable;
use App\Models\Product;
use BackedEnum;
use Filament\Facades\Filament;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Tables\Columns\SpatieMediaLibraryImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Str;
use Filament\Pages\Enums\SubNavigationPosition;
use Filament\Pages\Page;

class ProductResource extends Resource
{
    protected static ?string $model = Product::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-s-queue-list';

    //protected static ?string $navigationIcon = 'heroicon-s-queue-list';
    protected static ?SubNavigationPosition $subNavigationPosition = SubNavigationPosition::End;

    protected static ?string $recordTitleAttribute = 'Product';

    public static function form(Schema $schema): Schema
    {
        return $schema
        ->schema([
            Grid::make()
                ->columnSpanFull()
                ->schema([
                    TextInput::make('title')
                        ->live(onBlur: true)
                        ->required()
                        ->afterStateUpdated(function (string $operation, $state, callable $set) {
                            $set('slug', Str::slug($state));
                        }),

                    TextInput::make('slug')
                        ->required(),

                    Select::make('department_id')
                        ->relationship('department', 'name')
                        ->label(__('Department'))
                        ->preload()
                        ->searchable()
                        ->required()
                        ->reactive()
                        ->afterStateUpdated(function (callable $set) {
                            $set('category_id', null);
                        }),

                    Select::make('category_id')
                        ->relationship(
                            name: 'category',
                            titleAttribute: 'name',
                            modifyQueryUsing: function (Builder $query, callable $get) {
                                $departmentId = $get('department_id');

                                if ($departmentId) {
                                    $query->where('department_id', $departmentId);
                                }
                            }
                        )
                        ->label(__('Category'))
                        ->preload()
                        ->searchable()
                        ->required(),

                        RichEditor::make('text')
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
                        ])
                        ->columnSpan(2),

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
                        ])
                        ->columnSpan(2),

                    TextInput::make('price')
                        ->required()
                        ->numeric(),

                    TextInput::make('offer_price')
                        ->required()
                        ->numeric(),

                    TextInput::make('quantity')
                        ->integer(),

                    Select::make('status')
                        ->options(ProductStatusEnum::labels())
                        ->default(ProductStatusEnum::Draft->value)
                        ->required(),
                    // Section::make('SEO')
                    //     ->collapsible()
                    //     ->schema([
                    //         TextInput::make('meta_title'),
                    //         Textarea::make('meta_description'),
                    //     ]),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
        ->columns([
            SpatieMediaLibraryImageColumn::make('id')
                        ->collection('images')
                        ->limit('1')
                        ->label('Image')
                        ->conversion('thumb'),
            TextColumn::make('title')
                ->sortable()
                ->words(10)
                ->searchable(),
            
            TextColumn::make('status')
                ->badge()
                ->colors(ProductStatusEnum::colors()),

            TextColumn::make('department.name'),

            TextColumn::make('category.name'),

            TextColumn::make('created_at')
                ->dateTime(),
        ])
        ->Filters([
            SelectFilter::make('status')
        ->options(ProductStatusEnum::labels()),

        SelectFilter::make('department_id')
            ->relationship('department', 'name'),
        ])
        ;
    }

    public static function getRelations(): array
    {
        return [
            RelationManagers\ReviewsRelationManager::class
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListProducts::route('/'),
            'create' => CreateProduct::route('/create'),
            'edit' => EditProduct::route('/{record}/edit'),
            'images' => ProductImages::route('/{record}/images'),
            'variation-types' => ProductVariationTypes::route('/{record}/variation-types'),
            'variations' => ProductVariations::route('/{record}/variations'),
        ];
    }

    public static function getRecordSubNavigation(Page $page): array
    {
        return $page->generateNavigationItems([
            EditProduct::class,
            ProductImages::class,
            ProductVariationTypes::class,
            ProductVariations::class,
        ]);
    }



    public static function canViewAny(): bool
    {
        $user = Filament::auth()->user();
        return $user && $user->hasRole(RolesEnum::Admin);
    }
}
