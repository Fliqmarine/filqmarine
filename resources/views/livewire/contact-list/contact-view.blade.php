<div style="margin-left: 12px;margin-top: 8px;">

    <button wire:click="$dispatch('closeModal')" tabindex="-1" type="button" class="absolute top-2 right-2 rtl:right-auto rtl:left-2">
        <svg title="__('filament-support::components/modal.actions.close.label')" x-on:click="isOpen = false" tabindex="-1" class="filament-modal-close-button h-4 w-4 cursor-pointer text-gray-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
            <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"></path>
        </svg>
        <span class="sr-only">
                            Close
                        </span>
    </button>
    <div class="filament-modal-header px-4 py-2">
        <h2 class="filament-modal-heading text-xl font-bold tracking-tight">
            View contact list
        </h2>
    </div>
    <div aria-hidden="true" class="filament-hr border-t"></div>
    <div class=" px-4 py-4" >
    {{$this->form}}
    </div>
    <div class=" px-4 py-4" >
        <div class="filament-modal-actions flex flex-wrap items-center gap-4">

            <button type="button" wire:click="$dispatch('closeModal')" class="filament-button inline-flex items-center justify-center py-1 gap-1 font-medium rounded-lg border transition-colors focus:outline-none focus:ring-offset-2 focus:ring-2 focus:ring-inset min-h-[2.25rem] px-4 text-sm text-gray-800 bg-white border-gray-300 hover:bg-gray-50 focus:ring-primary-600 focus:text-primary-600 focus:bg-primary-50 focus:border-primary-600 filament-page-modal-button-action" x-on:click="isOpen = false">


        <span class="flex items-center gap-1">
                            <span class="">
                    Close
                </span>
                    </span>

            </button>

{{--            <button type="button" wire:click="copyContact()" class="filament-button inline-flex items-center justify-center py-1 gap-1 font-medium rounded-lg border transition-colors focus:outline-none focus:ring-offset-2 focus:ring-2 focus:ring-inset min-h-[2.25rem] px-4 text-sm text-gray-800 bg-white border-gray-300 hover:bg-gray-50 focus:ring-primary-600 focus:text-primary-600 focus:bg-primary-50 focus:border-primary-600 filament-page-modal-button-action" x-on:click="isOpen = false">--}}


{{--        <span class="flex items-center gap-1">--}}
{{--                            <span class="">--}}
{{--                    Copy Contact--}}
{{--                </span>--}}
{{--                    </span>--}}

{{--            </button>--}}
        </div>
    </div>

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
</div>
