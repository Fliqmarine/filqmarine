<x-filament::page>
    <div>
        <style>
            .bg-green {
                background-color: #a1e55e47;
            }

        </style>
        {{ $this->table }}
        <div id="dvTable">
        </div>
        <script>
            // const child = document.getElementById('child');
            //
            // child.closest('#parent-1').classList.add('yellow-bg');

            var list = document.getElementsByClassName("dg-color");
            for (var i=0; i<list.length; i++) {
                list[i].parentElement.parentElement.parentElement.parentElement.classList.add('bg-green');
            }
        </script>
    </div>

</x-filament::page>
