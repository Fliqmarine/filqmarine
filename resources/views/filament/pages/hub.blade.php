<x-filament::page>
    {{ $this->table }}
    <div id="dvTable">
    </div>

    <script>

        // const elTableTmp = document.querySelector('.table');
        //
        // const elTable = elTableTmp.querySelectorAll('.form-check-input:checked[type=checkbox]');
        // const btnCopyTable = document.querySelector('#btn-copy-table');

        // btnCopyTable.addEventListener('click', () => copyEl(elTable));

        window.addEventListener('copyClipBoardSelected', async event => {
            console.log(event.detail[0].newName);
            let text = event.detail[0].newName;
            try {
                await navigator.clipboard.write([
                    new ClipboardItem({

                        'text/html': new Blob([
                                text
                            ],
                            {
                                type: 'text/html',
                            }
                        )
                    })
                ]);
                alert('Content copied to clipboard');
            } catch (err) {
                console.log('Failed to copy: ', err);
            }

            // Copy the text inside the text field
            // navigator.clipboard.writeText(copyText.outerHTML);
            // const elTable = document.querySelector('#myPrintDiv');
            // setTimeout(() => {
            //     copyEl(elTable);
            //     console.log(elsTable)
            // }, 2000);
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
                alert('adads');

                try {
                    range.selectNodeContents(elToBeCopied);
                    sel.addRange(range);
                } catch (e) {
                    console.log(e);
                    range.selectNode(elToBeCopied);
                    sel.addRange(range);
                }

                window.document.execCommand('copy');
            }

            sel.removeAllRanges();

            console.log('Element Copied! Paste it in a file')

        };

    </script>
</x-filament::page>
