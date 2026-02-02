<x-filament::page>

    <style>
        .bg-green {
            background-color: #a1e55e47;
        }

    </style>
        {{ $this->table }}
    <div id="dvTable">
    </div>

    <script>

        // const elTableTmp = document.querySelector('.table');
        //
        // const elTable = elTableTmp.querySelectorAll('.form-check-input:checked[type=checkbox]');
        // const btnCopyTable = document.querySelector('#btn-copy-table');

        // btnCopyTable.addEventListener('click', () => copyEl(elTable));

        window.addEventListener('copyClipBoardSelected', event => {
            console.log(event.detail.newName);
            document.getElementById('dvTable').innerHTML = '';
            document.getElementById('dvTable').innerHTML = event.detail.newName;
            const elTable = document.querySelector('#dvTable');
            setTimeout(() => {
                copyEl(elTable);
                document.getElementById('dvTable').style.display = 'none';
            }, 1000);
            // alert()
        });

        const copyEl = (elToBeCopied) => {
            let range, sel;

            // Ensure that range and selection are supported by the browsers
            if (document.createRange && window.getSelection) {

                range = document.createRange();
                sel = window.getSelection();
                // unselect any element in the page
                sel.removeAllRanges();

                try {
                    range.selectNodeContents(elToBeCopied);
                    sel.addRange(range);
                } catch (e) {
                    console.log(e);
                    range.selectNode(elToBeCopied);
                    sel.addRange(range);
                }

                document.execCommand('copy');
            }

            sel.removeAllRanges();

            console.log('Element Copied! Paste it in a file')

        };

    </script>
    <script>
        // const child = document.getElementById('child');
        //
        // child.closest('#parent-1').classList.add('yellow-bg');


        var list = document.getElementsByClassName("dg-color");

        for (var i = 0; i < list.length; i++) {
            list[i].parentElement.parentElement.parentElement.classList.add('bg-green');
        }
    </script>
</x-filament::page>
