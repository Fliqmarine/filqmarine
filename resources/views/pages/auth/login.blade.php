<div>
<style>
    html {
        zoom: 1!important;
    }
    .min-h-screen {
        min-height: 100vh;
    }
    .h-screen {
        height: 88vh !important;
    }
    .max-w-md {
        max-width: none;
    }
    .tracking-tight {
        display: none;
    }
    .space-y-4>:not([hidden])~:not([hidden]) {
        margin-top: 0;
    }
    .p-8 {
        padding: 0;
    }
    @media (min-width: 640px) {
        .sm\:text-sm {
            font-size: .875rem;
            line-height: 1.5rem;
            padding:10px;
        }
    }
</style>


<section class="flex flex-col md:flex-row h-screen items-center">

    <div class="bg-blue-600 lg:block w-full md:w-1/2 xl:w-2/3 h-screen">
        <img src="{{ 'data:image/png;base64,'.base64_encode(file_get_contents(public_path('images/fliq-login.jpg'))) }}" alt="" class="w-full h-full object-cover rounded-2xl">
    </div>

    <div class="bg-white w-full md:max-w-md lg:max-w-full md:mx-auto md:mx-0 md:w-1/2 xl:w-1/3 h-screen px-6 lg:px-16 xl:px-12 rounded-2xl
          flex items-center justify-center">

        <div class="w-full h-100">

            <img src="{{ 'data:image/png;base64,'.base64_encode(file_get_contents(public_path('images/logo.png'))) }}" alt="" class="w-5/6 h-5/6 " style="width: 36%;margin-left: 27%;">
                        <h1 class="text-xl font-bold" style="width: 36%;margin-left: 27%;margin-top: 2%">4PL System</h1>
            <br>

            <form wire:submit.prevent="authenticate" class="space-y-8">
                {{ $this->form }}

                <x-filament::button style="background: blue" type="submit" form="authenticate" class="w-full  fi-btn-label  fi-btn relative grid-flow-col items-center justify-center font-semibold outline-none transition duration-75 focus-visible:ring-2 rounded-lg fi-color-custom fi-btn-color-primary fi-color-primary fi-size-md fi-btn-size-md gap-1.5 px-3 py-2 text-sm inline-grid shadow-sm bg-custom-600 text-white hover:bg-custom-500 focus-visible:ring-custom-500/50 dark:bg-custom-500 dark:hover:bg-custom-400 dark:focus-visible:ring-custom-400/50 fi-ac-action fi-ac-btn-action">
                    Login
                </x-filament::button>
            </form>
        </div>

    </div>

</section>
</div>

