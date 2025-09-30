<?php

namespace App\Filament\Resources\Posts\Schemas;


use Filament\Forms\Components\RichEditor\RichContentRenderer;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class PostInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components(fn($record) =>[

                TextEntry::make('body')
                    ->state(fn ($record): string => RichContentRenderer::make($record->body)
                        ->fileAttachmentsVisibility('private')
                        ->toHtml()
                    )
                    ->columnSpanFull()
                    ->prose()

            ]);
    }
}
