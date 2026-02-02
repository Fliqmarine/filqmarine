<x-filament::page>
    <style>
        button[aria-controls="-stage-1-tab"] {
            background-color: rgb(14 165 233);
            color: white;
        }
        button[aria-controls="-stage-2-tab"] {
            background-color: rgb(249 115 22);
            color: white;
        }
        button[aria-controls="-stage-3-tab"] {
            background-color: rgb(239 68 68);
            color: white;
        }
        button[aria-controls="-stage-4-tab"] {
            background-color: rgb(34 197 94);
            color: white;
        }

        .filament-forms-tabs-component-button-active {
            border-top: solid;
        }

    </style>
    {{ $this->form }}
    <script>
        // var list = document.getElementsByClassName("stage1-bg");
        //     // alert();
        //     list.parentElement.classList.add('bg-danger');
    </script>
</x-filament::page>
