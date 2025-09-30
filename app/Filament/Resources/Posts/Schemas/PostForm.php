<?php

namespace App\Filament\Resources\Posts\Schemas;


use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class PostForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')
                    ->required(),
                RichEditor::make('body')
                    ->required()
                    ->toolbarButtons([
                        ['bold', 'italic', 'underline', 'strike', 'subscript', 'superscript', 'link'],
                        ['h1','h2', 'h3', 'alignStart', 'alignCenter', 'alignEnd','alignJustify','textColor'],
                        ['blockquote', 'codeBlock', 'bulletList', 'orderedList','lead'],
                        ['customBlocks','mergeTags'],
                        ['table', 'attachFiles'], // The `customBlocks` and `mergeTags` tools are also added here if those features are used.
                        ['undo', 'redo'],
                        ['grid','gridDelete','details','horizontalRule','highlight']
                    ])
                    ->fileAttachmentsDirectory('blogs')
                    ->fileAttachmentsVisibility('private')

                    ->columnSpanFull(),
                FileUpload::make('image')
                    ->image()
                ,
                DateTimePicker::make('published_at')
                ,
            ]);
    }
}
