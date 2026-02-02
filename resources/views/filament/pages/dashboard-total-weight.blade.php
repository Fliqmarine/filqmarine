<x-filament::page>
    {{ $this->table }}
    <br>
    @if(Auth::user()->hasRole('Client') || Auth::user()->hasRole('Client User'))
    <livewire:client.total-vessel-weight />
    @endif
</x-filament::page>
