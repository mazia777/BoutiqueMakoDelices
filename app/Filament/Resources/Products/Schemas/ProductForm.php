<?php

namespace App\Filament\Resources\Products\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class ProductForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required(),
                Textarea::make('designation')
                    ->columnSpanFull(),
                FileUpload::make('image')
                    ->image()
                    ->disk('public')          // obligatoire
                    ->directory('products'),  // optionnel mais propr  ,
                TextInput::make('price')
                    ->required()
                    ->numeric()
                    ->prefix('$'),
                Toggle::make('new')
                    ->required(),
                TextInput::make('category_id')
                    ->required()
                    ->numeric(),
            ]);
    }
}
