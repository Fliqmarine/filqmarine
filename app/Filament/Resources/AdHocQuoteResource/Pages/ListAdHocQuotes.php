<?php

namespace App\Filament\Resources\AdHocQuoteResource\Pages;

use App\Filament\Resources\AdHocQuoteResource;
use App\Models\AdHocQuote;
use Filament\Pages\Actions\Action;
use Filament\Resources\Pages\ListRecords;

class ListAdHocQuotes extends ListRecords
{
    protected static string $resource = AdHocQuoteResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('New Ad Hoc Quote')->label('New Ad Hoc Quote')->action('emitAdHocQuoteModal'),
        ];
    }

    public function emitAdHocQuoteModal(): void
    {
        $this->dispatch('openModal', component: 'ad-hoc-quote.create');
    }

    public function emitEditAdHocQuoteModal(AdHocQuote $record): void
    {
        $this->dispatch('openModal', component: 'ad-hoc-quote.edit', arguments: ['adHocQouteId' => $record->id]);
    }

    public function emitSendMail(AdHocQuote $record): void
    {
        $this->dispatch('openModal', component: 'ad-hoc-quote.send-mail', arguments: ['adHocQouteId' => $record->id]);
    }

    public function emitAdHocQuoteLinkModal(AdHocQuote $record): void
    {
        $this->dispatch('openModal', component: 'ad-hoc-quote.create', arguments: ["linkRef" => $record->link_ref_no]);
    }

    public function emitCreateManifestModal(AdHocQuote $record): void
    {
        $this->dispatch('openModal', component: 'ad-hoc-quote.manifest-create', arguments: ["adHocQouteId" => $record->id]);
    }
}
