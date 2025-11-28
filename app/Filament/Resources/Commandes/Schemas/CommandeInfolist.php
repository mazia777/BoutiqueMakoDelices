<?php

namespace App\Filament\Resources\Commandes\Schemas;

use Filament\Schemas\Schema;
use Filament\Schemas\Components\Section;
use Filament\Infolists\Components\TextEntry;

class CommandeInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->schema([
            Section::make('Commande')
                ->schema([
                    TextEntry::make('id')
                        ->label('Numéro de commande'),

                    TextEntry::make('user.name')
                        ->label('Client'),

                    TextEntry::make('user.email')
                        ->label('Email'),

                    TextEntry::make('montant')
                        ->label('Montant')
                        ->money('EUR'),

                    TextEntry::make('payed')
                        ->label('Payé')
                        ->badge()
                        ->color(fn ($state) => $state ? 'success' : 'danger')
                        ->formatStateUsing(fn ($state) => $state ? 'Oui' : 'Non'),

                    TextEntry::make('created_at')
                        ->label('Créée le')
                        ->dateTime('d/m/Y H:i:s'),

                    TextEntry::make('updated_at')
                        ->label('Mise à jour le')
                        ->dateTime('d/m/Y H:i:s'),
                ]),
        ]);
    }
}

