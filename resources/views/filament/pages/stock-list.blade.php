<x-filament::page>
    <style>
        /* Absolute Center Spinner */
        .loading {
            position: fixed;
            z-index: 999;
            height: 2em;
            width: 2em;
            overflow: show;
            margin: auto;
            top: 0;
            left: 0;
            bottom: 0;
            right: 0;
        }

        /* Transparent Overlay */
        .loading:before {
            content: '';
            display: block;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: radial-gradient(rgba(20, 20, 20, .8), rgba(0, 0, 0, .8));

            background: -webkit-radial-gradient(rgba(20, 20, 20, .8), rgba(0, 0, 0, .8));
        }

        /* :not(:required) hides these rules from IE9 and below */
        .loading:not(:required) {
            /* hide "loading..." text */
            font: 0/0 a;
            color: transparent;
            text-shadow: none;
            background-color: transparent;
            border: 0;
        }

        .loading:not(:required):after {
            content: '';
            display: block;
            font-size: 10px;
            width: 1em;
            height: 1em;
            margin-top: -0.5em;
            -webkit-animation: spinner 150ms infinite linear;
            -moz-animation: spinner 150ms infinite linear;
            -ms-animation: spinner 150ms infinite linear;
            -o-animation: spinner 150ms infinite linear;
            animation: spinner 150ms infinite linear;
            border-radius: 0.5em;
            -webkit-box-shadow: rgba(255, 255, 255, 0.75) 1.5em 0 0 0, rgba(255, 255, 255, 0.75) 1.1em 1.1em 0 0, rgba(255, 255, 255, 0.75) 0 1.5em 0 0, rgba(255, 255, 255, 0.75) -1.1em 1.1em 0 0, rgba(255, 255, 255, 0.75) -1.5em 0 0 0, rgba(255, 255, 255, 0.75) -1.1em -1.1em 0 0, rgba(255, 255, 255, 0.75) 0 -1.5em 0 0, rgba(255, 255, 255, 0.75) 1.1em -1.1em 0 0;
            box-shadow: rgba(255, 255, 255, 0.75) 1.5em 0 0 0, rgba(255, 255, 255, 0.75) 1.1em 1.1em 0 0, rgba(255, 255, 255, 0.75) 0 1.5em 0 0, rgba(255, 255, 255, 0.75) -1.1em 1.1em 0 0, rgba(255, 255, 255, 0.75) -1.5em 0 0 0, rgba(255, 255, 255, 0.75) -1.1em -1.1em 0 0, rgba(255, 255, 255, 0.75) 0 -1.5em 0 0, rgba(255, 255, 255, 0.75) 1.1em -1.1em 0 0;
        }

        /* Animation */

        @-webkit-keyframes spinner {
            0% {
                -webkit-transform: rotate(0deg);
                -moz-transform: rotate(0deg);
                -ms-transform: rotate(0deg);
                -o-transform: rotate(0deg);
                transform: rotate(0deg);
            }
            100% {
                -webkit-transform: rotate(360deg);
                -moz-transform: rotate(360deg);
                -ms-transform: rotate(360deg);
                -o-transform: rotate(360deg);
                transform: rotate(360deg);
            }
        }

        @-moz-keyframes spinner {
            0% {
                -webkit-transform: rotate(0deg);
                -moz-transform: rotate(0deg);
                -ms-transform: rotate(0deg);
                -o-transform: rotate(0deg);
                transform: rotate(0deg);
            }
            100% {
                -webkit-transform: rotate(360deg);
                -moz-transform: rotate(360deg);
                -ms-transform: rotate(360deg);
                -o-transform: rotate(360deg);
                transform: rotate(360deg);
            }
        }

        @-o-keyframes spinner {
            0% {
                -webkit-transform: rotate(0deg);
                -moz-transform: rotate(0deg);
                -ms-transform: rotate(0deg);
                -o-transform: rotate(0deg);
                transform: rotate(0deg);
            }
            100% {
                -webkit-transform: rotate(360deg);
                -moz-transform: rotate(360deg);
                -ms-transform: rotate(360deg);
                -o-transform: rotate(360deg);
                transform: rotate(360deg);
            }
        }

        @keyframes spinner {
            0% {
                -webkit-transform: rotate(0deg);
                -moz-transform: rotate(0deg);
                -ms-transform: rotate(0deg);
                -o-transform: rotate(0deg);
                transform: rotate(0deg);
            }
            100% {
                -webkit-transform: rotate(360deg);
                -moz-transform: rotate(360deg);
                -ms-transform: rotate(360deg);
                -o-transform: rotate(360deg);
                transform: rotate(360deg);
            }
        }

        button.text-sm.font-medium.text-primary-600 {
            color: greenyellow !important;
        }

        .stock-dg-color {
            /*background-color: red;*/
        }

        .bg-danger {
            background-color: lightcoral;
        }

        .stock-status-yellow {
            background-color: greenyellow;
        }

    </style>
    {{ $this->table }}


    <div id="dvTable">
    </div>
    {{--    <div wire:loading>--}}
    {{--        <div class="loading">Loading&#8230;</div>--}}
    {{--    </div>--}}
    {{--    @if($isLoading)--}}
    {{--        <div x-init="setTimeout(() => { $wire.stopLoading() }, 3000);">--}}
    {{--            <div class="loading">Loading&#8230;</div>--}}
    {{--        </div>--}}
    {{--    @endif--}}
    <script>
        // const child = document.getElementById('child');
        //
        // child.closest('#parent-1').classList.add('yellow-bg');

        var list = document.getElementsByClassName("stock-dg-color");
        for (var i = 0; i < list.length; i++) {
            // alert();
            list[i].parentElement.parentElement.parentElement.parentElement.classList.add('bg-danger');
        }


        // $('.stock-dg-color').each(function() {
        //     // Change the background color of the parent <tr>
        //     alert();
        // });

        // const elTableTmp = document.querySelector('.table');
        //
        // const elTable = elTableTmp.querySelectorAll('.form-check-input:checked[type=checkbox]');
        // const btnCopyTable = document.querySelector('#btn-copy-table');
        //
        // btnCopyTable.addEventListener('click', () => copyEl(elTable));

        // this is latest working one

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
        });


        // window.addEventListener('copyClipBoardSelected', async event => {
        //     const htmlContent = event.detail[0].newName;
        //     console.log('Content to copy:', htmlContent);
        //
        //     try {
        //         if (window.ClipboardItem && navigator.clipboard.write) {
        //             // ✅ Modern method for Chrome, Edge, etc.
        //             const blob = new Blob([htmlContent], { type: 'text/html' });
        //             const clipboardItem = new ClipboardItem({ 'text/html': blob });
        //             await navigator.clipboard.write([clipboardItem]);
        //             alert('Content copied to clipboard (HTML via ClipboardItem)');
        //         } else {
        //             // ✅ Safari and fallback browsers using execCommand
        //             const tempEl = document.createElement('div');
        //             tempEl.innerHTML = htmlContent;
        //             tempEl.style.position = 'fixed';
        //             tempEl.style.left = '-9999px';
        //             document.body.appendChild(tempEl);
        //
        //             const range = document.createRange();
        //             range.selectNodeContents(tempEl);
        //             const selection = window.getSelection();
        //             selection.removeAllRanges();
        //             selection.addRange(range);
        //
        //             const successful = document.execCommand('copy');
        //             selection.removeAllRanges();
        //             document.body.removeChild(tempEl);
        //
        //             if (successful) {
        //                 alert('Content copied to clipboard (Fallback for Safari)');
        //             } else {
        //                 throw new Error('execCommand failed');
        //             }
        //         }
        //     } catch (err) {
        //         console.error('Failed to copy:', err);
        //         alert('Failed to copy content');
        //     }
        // });




        // window.addEventListener('copyClipBoardSelected', event => {
        //     console.log(event.detail[0].newName);
        //     document.getElementById('dvTable').innerHTML = '';
        //     document.getElementById('dvTable').innerHTML = event.detail[0].newName;
        //     const elTable = document.querySelector('#dvTable');
        //     setTimeout(() => {
        //         copyEl(elTable);
        //         // document.getElementById('dvTable').style.display = 'none';
        //     }, 1000);
        //     // alert()
        // });


        // window.addEventListener('copyClipBoardSelected', event => {
        //         console.log(event.detail[0].newName);
        //         document.getElementById('dvTable').innerHTML = '';
        //         document.getElementById('dvTable').innerHTML = event.detail[0].newName;
        //
        //     const copyContent = document.querySelector('#dvTable');
        //         setTimeout(() => {
        //             copyEl(copyContent);
        //             // document.getElementById('dvTable').style.display = 'none';
        //         }, 1000);
        //
        // });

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
