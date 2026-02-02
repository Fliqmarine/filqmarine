<x-filament::page>
    <style>
        .stock-dg-color{
            /*background-color: red;*/
        }
        /*.bg-danger {*/
        /*    background-color: lightcoral;*/
        /*}*/

    </style>
    {{ $this->table }}
    <script>

            var list = document.getElementsByClassName("stock-dg-color");
            for (var i=0; i<list.length; i++) {
            // alert();
            list[i].parentElement.parentElement.parentElement.parentElement.classList.add('bg-danger');
        }
    </script>
</x-filament::page>
