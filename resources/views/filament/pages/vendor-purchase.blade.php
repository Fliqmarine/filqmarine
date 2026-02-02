<x-filament::page>
    <div style="display: flex; justify-content: flex-end; margin-bottom: 10px;">
        <x-filament::button wire:click="export">
            Export
        </x-filament::button>
    </div>
    {{ $this->table }}
    <script>

        var list = document.getElementsByClassName("red-color");
        for (var i=0; i<list.length; i++) {
            // alert();
            list[i].parentElement.parentElement.parentElement.parentElement.classList.add('red-color');
        }
    </script>
</x-filament::page>
