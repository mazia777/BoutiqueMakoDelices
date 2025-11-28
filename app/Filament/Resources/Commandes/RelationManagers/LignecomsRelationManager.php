<?php

namespace App\Filament\Resources\Commandes\RelationManagers;



use Filament\Actions\CreateAction;
use Filament\Actions\EditAction;
use Filament\Actions\DeleteAction;
use Filament\Forms;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Resources\RelationManagers\RelationManager;


class LignecomsRelationManager extends RelationManager
{
    // Doit correspondre au nom de la relation dans le modèle Commande
    protected static string $relationship = 'lignecoms';

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Forms\Components\Select::make('product_id')
                    ->relationship('product', 'name')
                    ->label('Produit')
                    ->required(),

                Forms\Components\TextInput::make('quantity')
                    ->numeric()
                    ->label('Quantité')
                    ->required(),

                Forms\Components\TextInput::make('price')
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

            Tables\Columns\TextColumn::make('product.price')
                ->label('Prix'),
        ])
        ->headerActions([
            CreateAction::make(),
        ])
        ->recordActions([
            EditAction::make(),
            DeleteAction::make(),
        ]);
}

}
