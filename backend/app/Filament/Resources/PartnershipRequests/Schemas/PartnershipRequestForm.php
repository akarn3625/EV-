<?php

namespace App\Filament\Resources\PartnershipRequests\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\FileUpload;
use Filament\Schemas\Schema;

class PartnershipRequestForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Contact Information')
                    ->schema([
                        TextInput::make('full_name')
                            ->label('Full Name')
                            ->required()
                            ->maxLength(255),
                        TextInput::make('role')
                            ->required()
                            ->maxLength(255),
                        TextInput::make('organization')
                            ->required()
                            ->maxLength(255),
                        TextInput::make('email')
                            ->label('Email Address')
                            ->email()
                            ->required()
                            ->maxLength(255),
                        TextInput::make('phone')
                            ->tel()
                            ->required()
                            ->maxLength(50),
                    ])
                    ->columns(2),

                Section::make('Social Links')
                    ->schema([
                        Textarea::make('links')
                            ->label('Links (one per line)')
                            ->rows(3)
                            ->placeholder('https://github.com/username')
                            ->columnSpanFull()
                            ->formatStateUsing(function ($state) {
                                if (is_string($state)) {
                                    $links = json_decode($state, true);
                                    return is_array($links) ? implode("\n", $links) : $state;
                                }
                                return $state;
                            }),
                    ]),

                Section::make('Partnership Details')
                    ->schema([
                        Textarea::make('objective')
                            ->label('Objective')
                            ->required()
                            ->rows(4)
                            ->columnSpanFull(),
                        TextInput::make('collaboration_type')
                            ->label('Collaboration Type')
                            ->required()
                            ->maxLength(255),
                        TextInput::make('event_program')
                            ->label('Event Program')
                            ->maxLength(255),
                        Textarea::make('other_collaboration')
                            ->label('Other Collaboration Details')
                            ->rows(3)
                            ->columnSpanFull(),
                    ])
                    ->columns(2),

                Section::make('Proposal File')
                    ->schema([
                        FileUpload::make('proposal_file')
                            ->label('Proposal PDF')
                            ->disk('public')
                            ->directory('proposals')
                            ->acceptedFileTypes(['application/pdf'])
                            ->maxSize(10240) // 10MB
                            ->downloadable()
                            ->openable()
                            ->columnSpanFull(),
                    ]),

                Toggle::make('agreement')
                    ->label('I agree to the terms and conditions')
                    ->required(),
            ]);
    }
}