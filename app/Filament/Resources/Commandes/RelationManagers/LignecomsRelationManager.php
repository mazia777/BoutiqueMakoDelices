<?php

namespace App\Filament\Resources\Commandes\RelationManagers;

use Filament\Tables\Table;
use Filament\Schemas\Schema;
use Forms\Components\Select;
use Filament\Actions\CreateAction;
use ProductForms\Components\TextInput;
use App\Filament\Resources\Commandes\CommandeResource;
use Filament\Resources\RelationManagers\RelationManager;

class LignecomsRelationManager extends RelationManager
{
    protected static string $relationship = 'lignecoms';

    protected static ?string $relatedResource = CommandeResource::class;
   

    public function form(Schema $schema): Schema
    {
        return $schema->schema([
            Select::make('product_id')
                ->relationship('product', 'name')
                ->label('Produit')
                ->required(),

            TextInput::make('quantity')
                ->numeric()
                ->label('Quantité')
                ->required(),

            TextInput::make('price')
                ->numeric()
                ->label('Prix')
                ->required(),
        ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('product.name')
                    ->label('Produit'),

                Tables\Columns\TextColumn::make('quantity')
                    ->label('Quantité'),

                Tables\Columns\TextColumn::make('price')
                    ->label('Prix'),
            ])
            ->headerActions([
                Tables\Actions\CreateAction::make(),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ]);
    }
}



