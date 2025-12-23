<?php

namespace App\Filament\Resources\PartnershipRequests\Schemas;

use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class PartnershipRequestInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('full_name')
                    ->label('Full Name')
                    ->size('lg')
                    ->weight('bold'),
                    
                TextEntry::make('role')
                    ->label('Role'),
                    
                TextEntry::make('organization')
                    ->label('Organization'),
                    
                TextEntry::make('email')
                    ->label('Email Address')
                    ->copyable()
                    ->icon('heroicon-m-envelope'),
                    
                TextEntry::make('phone')
                    ->label('Phone')
                    ->copyable()
                    ->icon('heroicon-m-phone'),
                    
                TextEntry::make('links')
                    ->label('Social Links')
                    ->formatStateUsing(function ($state) {
                        if (is_string($state)) {
                            $links = json_decode($state, true);
                            if (is_array($links) && !empty($links)) {
                                return collect($links)->map(function($link) {
                                    // Clean the link (remove escaped slashes)
                                    $cleanLink = str_replace('\/', '/', $link);
                                    return '🔗 ' . $cleanLink;
                                })->join("\n");
                            }
                        }
                        return 'No links provided';
                    })
                    ->columnSpanFull(),
                    
                TextEntry::make('objective')
                    ->label('Objective')
                    ->columnSpanFull(),
                    
                TextEntry::make('collaboration_type')
                    ->label('Collaboration Type')
                    ->badge()
                    ->color('success'),
                    
                TextEntry::make('event_program')
                    ->label('Event Program')
                    ->placeholder('Not specified'),
                    
                TextEntry::make('other_collaboration')
                    ->label('Other Collaboration')
                    ->placeholder('None')
                    ->columnSpanFull(),
                    
                TextEntry::make('proposal_file')
                    ->label('Proposal PDF')
                    ->formatStateUsing(function ($state) {
                        if ($state) {
                            $url = asset('storage/' . $state);
                            return '<a href="' . $url . '" target="_blank" class="inline-flex items-center gap-2 text-primary-600 hover:text-primary-700 font-medium">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                </svg>
                                📥 Download Proposal PDF
                            </a>';
                        }
                        return '<span class="text-gray-500">No proposal uploaded</span>';
                    })
                    ->html()
                    ->columnSpanFull(),
                    
                IconEntry::make('agreement')
                    ->label('Terms Agreement')
                    ->boolean()
                    ->trueIcon('heroicon-o-check-circle')
                    ->falseIcon('heroicon-o-x-circle')
                    ->trueColor('success')
                    ->falseColor('danger'),
                    
                TextEntry::make('created_at')
                    ->label('Submitted At')
                    ->dateTime('M j, Y - g:i A')
                    ->icon('heroicon-m-clock'),
                    
                TextEntry::make('updated_at')
                    ->label('Last Updated')
                    ->dateTime('M j, Y - g:i A')
                    ->icon('heroicon-m-arrow-path'),
            ]);
    }
}