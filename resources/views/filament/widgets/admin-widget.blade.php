<x-filament-widgets::widget>
    <style>
        .filament-widgets-container {
            margin-top: 0;
        }

        .filament-widget-custom {
            background: #305899;
            padding: 10px 20px 20px;
            border-radius: 1rem;
            margin-bottom: 20px;
        }

        .filament-widget-custom h1 {
            color: white;
            font-weight: bold;
            margin-bottom: 10px;
        }

        .filament-widget-custom .text-right {
            flex: auto;
        }

        .filament-widget-custom .text-center {
            /*background: #305899;*/
            /*border-radius: 50%;*/
            /*padding: 5px;*/
        }
    </style>

    <div class="filament-widget-custom" style="width: 50%">
        <h1>VESSELS</h1>
        <div class="flex -mx-3">

            <div class="w-full max-w-full px-3 sm:w-1/2 sm:flex-none xl:mb-0 xl:w-1/2">
                <a href="{{ \App\Filament\Resources\VesselResource::getUrl() }}">
                    <div
                        class="relative flex flex-col min-w-0 break-words bg-white shadow-xl dark:bg-slate-850 dark:shadow-dark-xl rounded-xl bg-clip-border">
                        <div class="flex-auto p-4">
                            <div class="flex flex-row -mx-3">
                                <div class="flex-none w-2/3 max-w-full px-3">
                                    <div>
                                        <p class="mb-0 font-sans text-sm font-semibold leading-normal uppercase dark:text-white dark:opacity-60">
                                            Total Vessels</p>
                                        <h5 class="font-bold text-primary-600 dark:text-white">{{ $dashboardCountArr['totalVessels'] }}</h5>
                                    </div>
                                </div>
                                <div class="px-3 text-right basis-1/3">
                                    <div class="inline-block text-center rounded-circle bg-gradient-to-tl ">
                                        <img src="{{ 'data:image/png;base64,'.base64_encode(file_get_contents(public_path('images/total_vessels.png'))) }}" style="height: 40px">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </a>
            </div>

            <div class="w-full max-w-full px-3 sm:w-1/2 sm:flex-none xl:mb-0 xl:w-1/2">
                <a href="{{ \App\Filament\Resources\VesselResource::getUrl() }}?tableFilters[is_active][isActive]=1">
                    <div
                        class="relative flex flex-col min-w-0 break-words bg-white shadow-xl dark:bg-slate-850 dark:shadow-dark-xl rounded-xl bg-clip-border">
                        <div class="flex-auto p-4">
                            <div class="flex flex-row -mx-3">
                                <div class="flex-none w-2/3 max-w-full px-3">
                                    <div>
                                        <p class="mb-0 font-sans text-sm font-semibold leading-normal uppercase dark:text-white dark:opacity-60">
                                            Active Vessels</p>
                                        <h5 class="font-bold text-primary-600 dark:text-white">{{ $dashboardCountArr['activeVessels'] }}</h5>
                                    </div>
                                </div>
                                <div class="px-3 text-right basis-1/3">
                                    <div class="inline-block w-12 h-12 text-center rounded-circle bg-gradient-to-tl ">
                                        <svg fill="#305899" version="1.1" id="Capa_1" xmlns="http://www.w3.org/2000/svg"
                                             xmlns:xlink="http://www.w3.org/1999/xlink" viewBox="0 0 490.115 490.115"
                                             xml:space="preserve"><g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                            <g id="SVGRepo_tracerCarrier" stroke-linecap="round"
                                               stroke-linejoin="round"></g>
                                            <g id="SVGRepo_iconCarrier">
                                                <g>
                                                    <g>
                                                        <path
                                                            d="M199.962,188.7c-11.5,0-20.9,9.4-20.9,20.9v8.3c0,11.5,9.4,20.9,20.9,20.9s19.8-9.4,20.9-20.9v-8.3 C220.862,198.1,211.462,188.7,199.962,188.7z"></path>
                                                        <path
                                                            d="M262.562,188.7c-11.5,0-20.9,9.4-20.9,20.9v8.3c0,11.5,9.4,20.9,20.9,20.9s19.8-9.4,20.9-20.9v-8.3 C283.362,198.1,273.962,188.7,262.562,188.7z"></path>
                                                        <path
                                                            d="M325.062,188.7c-11.5,0-20.9,9.4-20.9,20.9v8.3c0,11.5,9.4,20.9,20.9,20.9c10.4,0,19.8-9.4,20.9-20.9v-8.3 C345.962,198.1,336.562,188.7,325.062,188.7z"></path>
                                                        <path
                                                            d="M483.562,454.6c0,0-16.8-17.2-21.9-20.2V294c0-11.5-9.4-20.9-20.9-20.9h-22.9V133.4c0-11.5-9.4-20.9-20.9-20.9h-205.3 V21.3c0-10.8-8-20.2-18.8-21.2c-12.4-1.2-22.9,8.6-22.9,20.8v91.7h-22.9c-11.5,0-20.9,9.4-20.9,20.9v139.7h-85.5 c-23.2,1-23.7,24.6-15.6,33.4l101.1,124c-5.5,3.6-27,24-27,24c-8.3,8.3-8.3,20.9,0,29.2c3.6,3.6,17.6,12,28.1,0l11.5-11.5 c19.8-20.9,53.2-20.9,74,0c13.2,15.9,38.5,16.4,51.1,0c19.8-20.9,53.2-20.9,74,0c13.3,15.4,38.8,16.2,51.1,0 c19.8-20.9,53.2-20.9,74,0c0,0,21.4,30.7,40.7,11.5C491.862,475.4,491.862,462.9,483.562,454.6z M147.862,154.3h229.4v118.9 h-229.4V154.3z M419.962,417.5c-26.7-3.9-54.8,3.6-76.1,22.5c-35.4-31.3-89.7-31.3-125.1,0c-20.2-18.5-46.4-26.4-71.9-23.8 l-83.5-101.3h356.6L419.962,417.5L419.962,417.5z"></path>
                                                    </g>
                                                </g>
                                            </g></svg>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </a>
            </div>

        </div>
    </div>

    <div class="filament-widget-custom">
        <h1>STOCKS</h1>
        <div class="flex -mx-3">

            <div class="w-full max-w-full px-3 sm:w-1/2 sm:flex-none xl:mb-0 xl:w-1/4">
                <a href="{{ \App\Filament\Pages\StockList::getUrl() }}?stocks=1">
                    <div
                        class="relative flex flex-col min-w-0 break-words bg-white shadow-xl dark:bg-slate-850 dark:shadow-dark-xl rounded-xl bg-clip-border">
                        <div class="flex-auto p-4">
                            <div class="flex flex-row -mx-3">
                                <div class="flex-none w-2/3 max-w-full px-3">
                                    <div>
                                        <p class="mb-0 font-sans text-sm font-semibold leading-normal uppercase dark:text-white dark:opacity-60">
                                            StockList</p>
                                        <h5 class="font-bold text-primary-600 dark:text-white">{{ $dashboardCountArr['stocks'] }}</h5>
                                    </div>
                                </div>
                                <div class="px-3 text-right basis-1/3">
                                    <div class="inline-block w-12 h-12 text-center rounded-circle bg-gradient-to-tl ">
                                        <svg fill="#305899" version="1.2" baseProfile="tiny" id="inventory"
                                             xmlns="http://www.w3.org/2000/svg"
                                             xmlns:xlink="http://www.w3.org/1999/xlink" viewBox="0 0 256 219.3"
                                             xml:space="preserve"><g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                            <g id="SVGRepo_tracerCarrier" stroke-linecap="round"
                                               stroke-linejoin="round"></g>
                                            <g id="SVGRepo_iconCarrier">
                                                <path
                                                    d="M118.8,209.6h-59v-59h22.7v18.8h13.5v-18.8h22.7V209.6z M195.9,209.6h-59v-59h22.7v18.8h13.5v-18.8h22.7V209.6z M157.8,132.5h-59v-59h22.7v18.8h13.5V73.5h22.7V132.5z M246.6,78.9l-16.1-7.5v139.9h-18.2V62.6l-84.5-39.9L43.5,62.6v148.5H25.3 V71.3L9.2,78.9L1.4,62.4L127.8,2.7l126.7,59.6L246.6,78.9z"></path>
                                            </g></svg>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </a>
            </div>

            <div class="w-full max-w-full px-3 sm:w-1/2 sm:flex-none xl:mb-0 xl:w-1/4">
                <a href="{{ \App\Filament\Pages\StockList::getUrl() }}?stock60Days=1">
                    <div
                        class="relative flex flex-col min-w-0 break-words bg-white shadow-xl dark:bg-slate-850 dark:shadow-dark-xl rounded-xl bg-clip-border">
                        <div class="flex-auto p-4">
                            <div class="flex flex-row -mx-3">
                                <div class="flex-none w-2/3 max-w-full px-3">
                                    <div>
                                        <p class="mb-0 font-sans text-sm font-semibold leading-normal uppercase dark:text-white dark:opacity-60">
                                            Stocks 30+ days</p>
                                        <h5 class="font-bold text-primary-600 dark:text-white">{{ $dashboardCountArr['stocks90Days'] }}</h5>
                                    </div>
                                </div>
                                <div class="px-3 text-right basis-1/3">
                                    <div class="inline-block w-12 h-12 text-center rounded-circle bg-gradient-to-tl ">
                                        <svg fill="#305899" version="1.1" id="Layer_1"
                                             xmlns="http://www.w3.org/2000/svg"
                                             xmlns:xlink="http://www.w3.org/1999/xlink" viewBox="0 0 256 252"
                                             enable-background="new 0 0 256 252" xml:space="preserve"><g
                                                id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                            <g id="SVGRepo_tracerCarrier" stroke-linecap="round"
                                               stroke-linejoin="round"></g>
                                            <g id="SVGRepo_iconCarrier">
                                                <path
                                                    d="M67.182,200H16.063v-51.12h19.708v16.323h11.703V148.88h19.708V200z M134.063,200H82.944v-51.12h19.708 v16.323h11.703V148.88h19.708V200z M101.022,133.12H49.903V82h19.708v16.323h11.703V82h19.708V133.12z M198.608,91.221 c-1.756-1.828-1.698-4.734,0.13-6.491s4.734-1.698,6.491,0.13s1.698,4.734-0.13,6.491S200.364,93.049,198.608,91.221z M229.263,82.637c1.828-1.756,1.887-4.662,0.13-6.491s-4.662-1.887-6.491-0.13c-1.828,1.756-1.887,4.662-0.13,6.491 S227.434,84.394,229.263,82.637z M171.883,56.775c1.828-1.756,1.887-4.662,0.13-6.491c-1.756-1.828-4.662-1.887-6.491-0.13 s-1.887,4.662-0.13,6.491S170.055,58.532,171.883,56.775z M239.094,60.108c1.828-1.756,1.887-4.662,0.13-6.491 s-4.662-1.887-6.491-0.13s-1.887,4.662-0.13,6.491C234.36,61.806,237.266,61.864,239.094,60.108z M204.274,24.598 c1.828-1.756,1.887-4.662,0.13-6.491c-1.756-1.828-4.662-1.887-6.491-0.13s-1.887,4.662-0.13,6.491 C199.54,26.296,202.445,26.354,204.274,24.598z M229.857,35.032c1.828-1.756,1.887-4.662,0.13-6.491 c-1.756-1.828-4.662-1.887-6.491-0.13s-1.887,4.662-0.13,6.491C225.123,36.73,228.029,36.788,229.857,35.032z M182.436,34.261 c1.828-1.756,1.887-4.662,0.13-6.491c-1.756-1.828-4.662-1.887-6.491-0.13s-1.887,4.662-0.13,6.491S180.607,36.017,182.436,34.261z M190.179,61.832l-16.368,15.724l-1.58,6.822l6.88-1.305l16.368-15.724c4.637,2.618,10.782,2.02,15.012-2.044 c5.15-4.947,5.309-12.88,0.362-18.03s-12.88-5.309-18.03-0.362C188.593,50.978,187.573,56.91,190.179,61.832z M253.968,54.72 c0,21.672-13.201,40.348-31.968,48.417V119h-15.232v88.777c0,17.087-13.772,30.858-30.859,30.858h-26.12v11.181H2V215h148v13.484 l26.675-0.05c11.476,0,20.657-9.181,20.657-20.657V119H182v-15.814c-18.828-8.041-32.083-26.75-32.083-48.466 c0-29.073,23.463-52.536,52.536-52.536C231.271,2.184,254.989,25.646,253.968,54.72z M241.747,34.102 c-11.375-21.68-38.232-30.052-59.912-18.677c-21.68,11.375-30.052,38.232-18.677,59.912c11.375,21.68,38.232,30.052,59.912,18.677 C244.75,82.639,253.122,55.782,241.747,34.102z"></path>
                                            </g></svg>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </a>
            </div>

            <div class="w-full max-w-full px-3 sm:w-1/2 sm:flex-none xl:mb-0 xl:w-1/4">
                <a href="{{ \App\Filament\Pages\StockList::getUrl() }}?stockWithoutDocs=1">
                    <div
                        class="relative flex flex-col min-w-0 break-words bg-white shadow-xl dark:bg-slate-850 dark:shadow-dark-xl rounded-xl bg-clip-border">
                        <div class="flex-auto p-4">
                            <div class="flex flex-row -mx-3">
                                <div class="flex-none w-2/3 max-w-full px-3">
                                    <div>
                                        <p class="mb-0 font-sans text-sm font-semibold leading-normal uppercase dark:text-white dark:opacity-60">
                                            Cargos without supplier docs</p>
                                        <h5 class="font-bold text-primary-600 dark:text-white">{{ $dashboardCountArr['stocksWithoutMediaCount'] }}</h5>
                                    </div>
                                </div>
                                <div class="px-3 text-right basis-1/3">
                                    <div class="inline-block w-12 h-12 text-center rounded-circle bg-gradient-to-tl ">
                                        <svg fill="#305899" version="1.1" id="Capa_1" xmlns="http://www.w3.org/2000/svg"
                                             xmlns:xlink="http://www.w3.org/1999/xlink" viewBox="0 0 297 297"
                                             xml:space="preserve"><g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                            <g id="SVGRepo_tracerCarrier" stroke-linecap="round"
                                               stroke-linejoin="round"></g>
                                            <g id="SVGRepo_iconCarrier">
                                                <g>
                                                    <path
                                                        d="M291.219,78.753L153.176,9.732c-2.943-1.473-6.409-1.473-9.353,0L5.781,78.753C2.238,80.525,0,84.145,0,88.107v189.808 c0,5.775,4.682,10.458,10.458,10.458h34.511c5.775,0,10.458-4.682,10.458-10.458V115.82h186.148v162.095 c0,5.775,4.682,10.458,10.458,10.458h34.511c5.775,0,10.458-4.682,10.458-10.458V88.107C297,84.145,294.762,80.525,291.219,78.753z M276.085,267.457h-13.595V105.362c0-5.775-4.682-10.458-10.458-10.458H44.968c-5.775,0-10.458,4.682-10.458,10.458v162.095H20.915 V94.57L148.5,30.778L276.085,94.57V267.457z"></path>
                                                    <path
                                                        d="M217.521,132.552H148.5c-4.043,0-7.32,3.277-7.32,7.32v61.701H79.479c-4.043,0-7.32,3.277-7.32,7.32v69.021 c0,4.043,3.277,7.32,7.32,7.32h138.042c4.043,0,7.32-3.277,7.32-7.32V139.873C224.842,135.829,221.564,132.552,217.521,132.552z M155.82,226.568l16.837,16.837l-16.837,16.837V226.568z M141.18,260.241l-16.837-16.837l16.837-16.837V260.241z M166.174,216.214 h33.673l-16.837,16.837L166.174,216.214z M166.174,201.573l16.837-16.837l16.837,16.837H166.174z M210.201,191.22l-16.836-16.837 l16.836-16.837V191.22z M183.011,164.03l-16.837-16.837h33.673L183.011,164.03z M172.657,174.383L155.82,191.22v-33.673 L172.657,174.383z M113.989,233.051l-16.837-16.837h33.673L113.989,233.051z M103.636,243.404l-16.837,16.837v-33.673 L103.636,243.404z M113.989,253.758l16.837,16.837H97.153L113.989,253.758z M183.01,253.758l16.837,16.837h-33.673L183.01,253.758z M193.364,243.404l16.837-16.837v33.673L193.364,243.404z"></path>
                                                </g>
                                            </g></svg>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </a>
            </div>

            <div class="w-full max-w-full px-3 sm:w-1/2 sm:flex-none xl:mb-0 xl:w-1/4">
                <a href="{{ \App\Filament\Pages\DashboardTotalWeight::getUrl() }}">
                    <div
                        class="relative flex flex-col min-w-0 break-words bg-white shadow-xl dark:bg-slate-850 dark:shadow-dark-xl rounded-xl bg-clip-border">
                        <div class="flex-auto p-4">
                            <div class="flex flex-row -mx-3">
                                <div class="flex-none w-2/3 max-w-full px-3">
                                    <div>
                                        <p class="mb-0 font-sans text-sm font-semibold leading-normal uppercase dark:text-white dark:opacity-60">
                                            Total Weight</p>
                                        <h5 class="font-bold text-primary-600 dark:text-white">{{ round($dashboardCountArr['totalWeight'] / 1000, 2) }}
                                            T</h5>
                                    </div>
                                </div>
                                <div class="px-3 text-right basis-1/3">
                                    <div class="inline-block w-12 h-12 text-center rounded-circle bg-gradient-to-tl ">
                                        <svg fill="#305899" version="1.1" id="Layer_1"
                                             xmlns="http://www.w3.org/2000/svg"
                                             xmlns:xlink="http://www.w3.org/1999/xlink" viewBox="0 0 512 512"
                                             xml:space="preserve"><g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                            <g id="SVGRepo_tracerCarrier" stroke-linecap="round"
                                               stroke-linejoin="round"></g>
                                            <g id="SVGRepo_iconCarrier">
                                                <g transform="translate(1 1)">
                                                    <g>
                                                        <g>
                                                            <path
                                                                d="M509.293,451.267c0-5.12-3.413-8.533-8.533-8.533h-34.133V145.199C492.79,132.911,511,106.579,511,75.8 C511,33.133,476.867-1,434.2-1s-76.8,34.133-76.8,76.8c0,30.499,17.446,56.63,42.667,69.058v297.876h-34.133V178.2 c0-23.893-18.773-42.667-42.667-42.667h-59.733c0-5.12-3.413-8.533-8.533-8.533H152.6c-5.12,0-8.533,3.413-8.533,8.533H84.333 c-23.893,0-42.667,18.773-42.667,42.667v264.533H7.533c-5.12,0-8.533,3.413-8.533,8.533v12.8C-1,491.373,16.92,511,41.667,511 h426.667c24.747,0,42.667-19.627,40.96-46.933V451.267z M374.467,75.8c0-33.28,26.453-59.733,59.733-59.733 S493.933,42.52,493.933,75.8c0,25.051-15.475,46.23-37.322,55.173c-0.37,0.082-0.733,0.178-1.078,0.293 c-1.095,0.479-2.211,0.905-3.337,1.308c-5.943,1.913-12.277,2.959-18.85,2.959C400.92,135.533,374.467,109.08,374.467,75.8z M245.613,144.067c0,1.47,0.291,2.654,0.853,3.722v85.878l-37.547-28.16c-3.413-2.56-6.827-2.56-10.24,0l-37.547,28.16v-89.6 H245.613z M58.733,178.2c0-14.507,11.093-25.6,25.6-25.6h59.733v89.6c0,5.973,3.413,11.093,8.533,12.8 c5.12,1.707,11.093,0,14.507-3.413l36.693-28.16l36.693,27.307c2.56,2.56,5.973,4.267,9.387,4.267c1.707,0,3.413,0,5.12-0.853 c5.12-2.56,8.533-6.827,8.533-12.8V152.6h59.733c14.507,0,25.6,11.093,25.6,25.6v264.533H58.733V178.2z M493.933,464.067 c0,15.36-7.68,29.867-25.6,29.867H41.667c-17.92,0-25.6-14.507-25.6-29.867V459.8H50.2h307.2h51.2 c5.12,0,8.533-3.413,8.533-8.533V150.893c11.093,2.56,23.04,2.56,34.133,0v300.373c0,5.12,3.413,8.533,8.533,8.533h34.133 V464.067z"></path>
                                                            <path
                                                                d="M459.8,109.933c2.56,0,4.267-0.853,5.973-2.56c3.413-3.413,3.413-8.533,0-11.947l-25.6-25.6 c-3.413-3.413-8.533-3.413-11.947,0s-3.413,8.533,0,11.947l25.6,25.6C455.533,109.08,457.24,109.933,459.8,109.933z"></path>
                                                            <path
                                                                d="M161.133,365.933h-76.8c-5.12,0-8.533,3.413-8.533,8.533v42.667c0,5.12,3.413,8.533,8.533,8.533h76.8 c5.12,0,8.533-3.413,8.533-8.533v-42.667C169.667,369.347,166.253,365.933,161.133,365.933z M152.6,408.6H92.867V383H152.6V408.6 z"></path>
                                                        </g>
                                                    </g>
                                                </g>
                                            </g></svg>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </a>
            </div>

            <div class="w-full max-w-full px-3 sm:w-1/2 sm:flex-none xl:mb-0 xl:w-1/4">
                <a href="{{ \App\Filament\Pages\TransitList::getUrl() }}">
                    <div
                        class="relative flex flex-col min-w-0 break-words bg-white shadow-xl dark:bg-slate-850 dark:shadow-dark-xl rounded-xl bg-clip-border">
                        <div class="flex-auto p-4">
                            <div class="flex flex-row -mx-3">
                                <div class="flex-none w-2/3 max-w-full px-3">
                                    <div>
                                        <p class="mb-0 font-sans text-sm font-semibold leading-normal uppercase dark:text-white dark:opacity-60">
                                            Cargos in Transit</p>
                                        <h5 class="font-bold text-primary-600 dark:text-white">{{ $dashboardCountArr['preAlertCount'] }} </h5>
                                    </div>
                                </div>
                                <div class="px-3 text-right basis-1/3">
                                    <div class="inline-block w-12 h-12 text-center rounded-circle bg-gradient-to-tl ">
                                        <svg width="64px" height="44px" viewBox="0 0 24 24" fill="none"
                                             xmlns="http://www.w3.org/2000/svg">
                                            <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                            <g id="SVGRepo_tracerCarrier" stroke-linecap="round"
                                               stroke-linejoin="round"></g>
                                            <g id="SVGRepo_iconCarrier">
                                                <path opacity="0.4"
                                                      d="M11.9998 14H12.9998C14.0998 14 14.9998 13.1 14.9998 12V2H5.99976C4.49976 2 3.18977 2.82999 2.50977 4.04999"
                                                      stroke="#305899" stroke-width="1.5" stroke-linecap="round"
                                                      stroke-linejoin="round"></path>
                                                <path
                                                    d="M2 17C2 18.66 3.34 20 5 20H6C6 18.9 6.9 18 8 18C9.1 18 10 18.9 10 20H14C14 18.9 14.9 18 16 18C17.1 18 18 18.9 18 20H19C20.66 20 22 18.66 22 17V14H19C18.45 14 18 13.55 18 13V10C18 9.45 18.45 9 19 9H20.29L18.58 6.01001C18.22 5.39001 17.56 5 16.84 5H15V12C15 13.1 14.1 14 13 14H12"
                                                    stroke="#305899" stroke-width="1.5" stroke-linecap="round"
                                                    stroke-linejoin="round"></path>
                                                <path
                                                    d="M8 22C9.10457 22 10 21.1046 10 20C10 18.8954 9.10457 18 8 18C6.89543 18 6 18.8954 6 20C6 21.1046 6.89543 22 8 22Z"
                                                    stroke="#305899" stroke-width="1.5" stroke-linecap="round"
                                                    stroke-linejoin="round"></path>
                                                <path
                                                    d="M16 22C17.1046 22 18 21.1046 18 20C18 18.8954 17.1046 18 16 18C14.8954 18 14 18.8954 14 20C14 21.1046 14.8954 22 16 22Z"
                                                    stroke="#305899" stroke-width="1.5" stroke-linecap="round"
                                                    stroke-linejoin="round"></path>
                                                <path
                                                    d="M22 12V14H19C18.45 14 18 13.55 18 13V10C18 9.45 18.45 9 19 9H20.29L22 12Z"
                                                    stroke="#305899" stroke-width="1.5" stroke-linecap="round"
                                                    stroke-linejoin="round"></path>
                                                <path d="M2 8H8" stroke="#305899" stroke-width="1.5"
                                                      stroke-linecap="round" stroke-linejoin="round"></path>
                                                <path d="M2 11H6" stroke="#305899" stroke-width="1.5"
                                                      stroke-linecap="round" stroke-linejoin="round"></path>
                                                <path d="M2 14H4" stroke="#305899" stroke-width="1.5"
                                                      stroke-linecap="round" stroke-linejoin="round"></path>
                                            </g>
                                        </svg>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </a>
            </div>

        </div>
    </div>

    <div class="filament-widget-custom" style="width: 25%">
        <h1>QUOTES</h1>
        <div class="flex -mx-3">

            <div class="w-full max-w-full px-3 sm:w-1/2 sm:flex-none xl:mb-0 xl:w-1/2">
                <a href="{{ \App\Filament\Pages\QuoteFollowup::getUrl() }}">
                    <div
                        class="relative flex flex-col min-w-0 break-words bg-white shadow-xl dark:bg-slate-850 dark:shadow-dark-xl rounded-xl bg-clip-border">
                        <div class="flex-auto p-4">
                            <div class="flex flex-row -mx-3">
                                <div class="flex-none w-2/3 max-w-full px-3">
                                    <div>
                                        <p class="mb-0 font-sans text-sm font-semibold leading-normal uppercase dark:text-white dark:opacity-60">
                                            Quote Followup</p>
                                        <h5 class="font-bold text-primary-600 dark:text-white">{{ $dashboardCountArr['quotedStatusCount'] }}</h5>
                                    </div>
                                </div>
                                <div class="px-3 text-right basis-1/3">
                                    <div class="inline-block w-12 h-12 text-center rounded-circle bg-gradient-to-tl ">
                                        <svg viewBox="0 0 24 24" version="1.1" xml:space="preserve"
                                             xmlns="http://www.w3.org/2000/svg"
                                             xmlns:xlink="http://www.w3.org/1999/xlink" fill="#305899"><g
                                                id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                            <g id="SVGRepo_tracerCarrier" stroke-linecap="round"
                                               stroke-linejoin="round"></g>
                                            <g id="SVGRepo_iconCarrier">
                                                <style type="text/css"> .st0 {
                                                        opacity: 0.2;
                                                        fill: none;
                                                        stroke: #000000;
                                                        stroke-width: 5.000000e-02;
                                                        stroke-miterlimit: 10;
                                                    } </style>
                                                <g id="Layer_Grid"></g>
                                                <g id="Layer_2">
                                                    <path
                                                        d="M13,2h-2C9.9,2,9,2.9,9,4v1.4C7.8,5.9,6.8,7.2,6.6,8.7l-0.3,2.5l-2.6,1c-0.3,0.1-0.5,0.3-0.6,0.6C3,13,3,13.3,3.1,13.6 L5.8,19C5.3,19.1,5,19.5,5,20c0,0.6,0.4,1,1,1c0.5,0,0.6,0.1,1,0.3L7,21.4C7.5,21.7,8,22,9,22c1.1,0,1.6-0.4,2.1-0.7 c0.3-0.2,0.5-0.3,0.9-0.3c0.5,0,0.6,0.1,1,0.3c0.4,0.3,1,0.7,2.1,0.7c1,0,1.5-0.3,2-0.6l0.1-0.1c0.3-0.2,0.5-0.3,1-0.3 c0.6,0,1-0.4,1-1c0-0.5-0.3-0.8-0.8-1l2.7-5.4c0.1-0.3,0.1-0.5,0-0.8c-0.1-0.3-0.3-0.5-0.6-0.6l-2.6-1l-0.3-2.5 c-0.2-1.6-1.2-2.8-2.4-3.4V4C15,2.9,14.1,2,13,2z M11,4h2v1h-2V4z M16.5,12.8C16.5,12.8,16.5,12.8,16.5,12.8l2.2,0.8l-3,6.2 C15.4,19.9,15.3,20,15,20c-0.4,0-0.6-0.1-0.9-0.4c-0.4-0.3-1-0.8-2.1-0.8c-1.1,0-1.7,0.4-2.1,0.8C9.6,19.9,9.4,20,9,20 c-0.3,0-0.4-0.1-0.6-0.2l-3-6.2l2.1-0.8c0,0,0,0,0,0l3.5-1.4V17c0,0.6,0.4,1,1,1s1-0.4,1-1v-5.5L16.5,12.8z M15.4,9l0.2,1.3 l-3.2-1.3c-0.2-0.1-0.5-0.1-0.7,0l-3.2,1.3L8.6,9c0.2-1.2,1-2,2-2h2.9C14.4,7,15.3,7.8,15.4,9z"></path>
                                                </g>
                                            </g></svg>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </a>
            </div>

        </div>
    </div>

    <div class="filament-widget-custom" style="width: 75%">
        <h1>SHIPMENTS</h1>
        <div class="flex -mx-3">

            <div class="w-full max-w-full px-3 sm:w-1/2 sm:flex-none xl:mb-0 xl:w-1/3">
                <a href="{{ \App\Filament\Pages\ManifestList::getUrl() }}">
                    <div
                        class="relative flex flex-col min-w-0 break-words bg-white shadow-xl dark:bg-slate-850 dark:shadow-dark-xl rounded-xl bg-clip-border">
                        <div class="flex-auto p-4">
                            <div class="flex flex-row -mx-3">
                                <div class="flex-none w-2/3 max-w-full px-3">
                                    <div>
                                        <p class="mb-0 font-sans text-sm font-semibold leading-normal uppercase dark:text-white dark:opacity-60">
                                            Manifested</p>
                                        <h5 class="font-bold text-primary-600 dark:text-white">{{ $dashboardCountArr['manifestedCount'] }}</h5>
                                    </div>
                                </div>
                                <div class="px-3 text-right basis-1/3">
                                    <div class="inline-block w-12 h-12 text-center rounded-circle bg-gradient-to-tl ">
                                        <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                            <g id="SVGRepo_tracerCarrier" stroke-linecap="round"
                                               stroke-linejoin="round"></g>
                                            <g id="SVGRepo_iconCarrier">
                                                <path fill-rule="evenodd" clip-rule="evenodd"
                                                      d="M15.6111 1.5837C17.2678 1.34703 18.75 2.63255 18.75 4.30606V5.68256C19.9395 6.31131 20.75 7.56102 20.75 9.00004V19C20.75 21.0711 19.0711 22.75 17 22.75H7C4.92893 22.75 3.25 21.0711 3.25 19V5.00004C3.25 4.99074 3.25017 4.98148 3.2505 4.97227C3.25017 4.95788 3.25 4.94344 3.25 4.92897C3.25 4.02272 3.91638 3.25437 4.81353 3.12621L15.6111 1.5837ZM4.75 6.75004V19C4.75 20.2427 5.75736 21.25 7 21.25H17C18.2426 21.25 19.25 20.2427 19.25 19V9.00004C19.25 7.7574 18.2426 6.75004 17 6.75004H4.75ZM5.07107 5.25004H17.25V4.30606C17.25 3.54537 16.5763 2.96104 15.8232 3.06862L5.02566 4.61113C4.86749 4.63373 4.75 4.76919 4.75 4.92897C4.75 5.10629 4.89375 5.25004 5.07107 5.25004ZM7.25 12C7.25 11.5858 7.58579 11.25 8 11.25H16C16.4142 11.25 16.75 11.5858 16.75 12C16.75 12.4143 16.4142 12.75 16 12.75H8C7.58579 12.75 7.25 12.4143 7.25 12ZM7.25 15.5C7.25 15.0858 7.58579 14.75 8 14.75H13.5C13.9142 14.75 14.25 15.0858 14.25 15.5C14.25 15.9143 13.9142 16.25 13.5 16.25H8C7.58579 16.25 7.25 15.9143 7.25 15.5Z"
                                                      fill="#305899"></path>
                                            </g>
                                        </svg>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </a>
            </div>

            <div class="w-full max-w-full px-3 sm:w-1/2 sm:flex-none xl:mb-0 xl:w-1/3">
                <a href="{{ \App\Filament\Pages\PendingInvoice::getUrl() }}">
                    <div
                        class="relative flex flex-col min-w-0 break-words bg-white shadow-xl dark:bg-slate-850 dark:shadow-dark-xl rounded-xl bg-clip-border">
                        <div class="flex-auto p-4">
                            <div class="flex flex-row -mx-3">
                                <div class="flex-none w-2/3 max-w-full px-3">
                                    <div>
                                        <p class="mb-0 font-sans text-sm font-semibold leading-normal uppercase dark:text-white dark:opacity-60">
                                            Pending Invoice</p>
                                        <h5 class="font-bold text-primary-600 dark:text-white">{{ $dashboardCountArr['pendingInvoiceCount'] }}</h5>
                                    </div>
                                </div>
                                <div class="px-3 text-right basis-1/3">
                                    <div class="inline-block w-12 h-12 text-center rounded-circle bg-gradient-to-tl ">
                                        <svg fill="#305899" version="1.1" id="Layer_1"
                                             xmlns="http://www.w3.org/2000/svg"
                                             xmlns:xlink="http://www.w3.org/1999/xlink" viewBox="0 0 512 512"
                                             xml:space="preserve"><g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                            <g id="SVGRepo_tracerCarrier" stroke-linecap="round"
                                               stroke-linejoin="round"></g>
                                            <g id="SVGRepo_iconCarrier">
                                                <g>
                                                    <g>
                                                        <rect x="289.391" y="128" width="66.783" height="33.391"></rect>
                                                    </g>
                                                </g>
                                                <g>
                                                    <g>
                                                        <rect x="289.391" y="350.609" width="222.609"
                                                              height="33.391"></rect>
                                                    </g>
                                                </g>
                                                <g>
                                                    <g>
                                                        <rect x="289.391" y="194.783" width="133.565"
                                                              height="33.391"></rect>
                                                    </g>
                                                </g>
                                                <g>
                                                    <g>
                                                        <rect x="289.391" y="272.696" width="166.957"
                                                              height="33.391"></rect>
                                                    </g>
                                                </g>
                                                <g>
                                                    <g>
                                                        <path
                                                            d="M0,128v256h256V128H0z M189.217,228.174H66.783v-33.391h122.435V228.174z"></path>
                                                    </g>
                                                </g>
                                            </g></svg>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </a>
            </div>

            <div class="w-full max-w-full px-3 sm:w-1/2 sm:flex-none xl:mb-0 xl:w-1/3">
                <a href="{{ \App\Filament\Pages\SaleInvoice::getUrl() }}?invoice=1">
                    <div
                        class="relative flex flex-col min-w-0 break-words bg-white shadow-xl dark:bg-slate-850 dark:shadow-dark-xl rounded-xl bg-clip-border">
                        <div class="flex-auto p-4">
                            <div class="flex flex-row -mx-3">
                                <div class="flex-none w-2/3 max-w-full px-3">
                                    <div>
                                        <p class="mb-0 font-sans text-sm font-semibold leading-normal uppercase dark:text-white dark:opacity-60">
                                            Invoice Completed</p>
                                        <h5 class="font-bold text-primary-600 dark:text-white">{{ $dashboardCountArr['invoiceCount'] }}</h5>
                                    </div>
                                </div>
                                <div class="px-3 text-right basis-1/3">
                                    <div class="inline-block w-12 h-12 text-center rounded-circle bg-gradient-to-tl ">
                                        <svg viewBox="0 0 1024 1024" class="icon" version="1.1"
                                             xmlns="http://www.w3.org/2000/svg" fill="#305899">
                                            <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                            <g id="SVGRepo_tracerCarrier" stroke-linecap="round"
                                               stroke-linejoin="round"></g>
                                            <g id="SVGRepo_iconCarrier">
                                                <path
                                                    d="M731.15 585.97c-100.99 0-182.86 81.87-182.86 182.86s81.87 182.86 182.86 182.86 182.86-81.87 182.86-182.86-81.87-182.86-182.86-182.86z m0 292.57c-60.5 0-109.71-49.22-109.71-109.71s49.22-109.71 109.71-109.71c60.5 0 109.71 49.22 109.71 109.71s-49.21 109.71-109.71 109.71z"
                                                    fill="#305899"></path>
                                                <path
                                                    d="M718.01 778.55l-42.56-38.12-36.6 40.86 84.02 75.26 102.98-118.46-41.4-36zM219.51 474.96h219.43v73.14H219.51z"
                                                    fill="#305899"></path>
                                                <path
                                                    d="M182.61 365.86h585.62v179.48h73.14V145.21c0-39.96-32.5-72.48-72.46-72.48h-27.36c-29.18 0-55.04 16.73-65.88 42.59-5.71 13.64-27.82 13.66-33.57-0.02-10.86-25.86-36.71-42.57-65.88-42.57h-18.16c-29.18 0-55.04 16.73-65.88 42.59-5.71 13.64-27.82 13.66-33.57-0.02-10.86-25.86-36.71-42.57-65.88-42.57H375.3c-29.18 0-55.04 16.73-65.88 42.59-5.71 13.64-27.82 13.66-33.57-0.02-10.86-25.86-36.71-42.57-65.88-42.57H182.4c-39.96 0-72.48 32.52-72.48 72.48v805.14h401.21v-73.14H183.04l-0.43-511.35z m25.81-222.29c14.25 34.09 47.32 56.11 84.23 56.11 36.89 0 69.96-22.02 82.66-53.8l15.86-2.3c14.25 34.09 47.32 56.11 84.23 56.11 36.89 0 69.96-22.02 82.66-53.8l16.59-2.3c14.25 34.09 47.32 56.11 84.23 56.11 36.89 0 69.96-22.02 82.66-53.8l26.68-0.66v147.5H182.54l-0.13-146.84 26.01-2.33z"
                                                    fill="#305899"></path>
                                            </g>
                                        </svg>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </a>
            </div>

        </div>
    </div>
</x-filament-widgets::widget>
