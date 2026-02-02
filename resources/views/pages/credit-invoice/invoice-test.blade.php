<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tailwind CSS Invoce </title>
    <link href="https://unpkg.com/tailwindcss@^2.0/dist/tailwind.min.css" rel="stylesheet">

</head>

<body>
<div class="flex items-center justify-center min-h-screen bg-gray-100">
    <div class="w-full bg-white shadow-lg">
        <div class="flex justify-between p-4">
            <div>
                <img src="{{ 'data:image/png;base64,'.base64_encode(file_get_contents(public_path('images/logo.png'))) }}">
                <p class="mt-1 text-xs italic">Let's Move It!</p>
                <p class="text-base mt-1">Fliq Marine Pte. Ltd.</p>
                <p class="text-base">Contact Person : Frank</p>
            </div>

            <div class="w-40">
                <address class="text-sm">
                    {{--                    <span class="font-bold"> Billed To : </span>--}}
                    Oneloop Logistics<br>
                    69J Tuas South Ave 1,
                    Singapore 637508<br>
                    P: +65 6278 8233 <br> F: +65 6278 3881<br>
                    Mail:rajeev.b@onelooplogistics.com
                </address>
            </div>
            <div class="p-2">
                <ul class="flex">
                    <li class="flex flex-col items-center p-2 border-l-2 border-indigo-200">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-blue-600" fill="none"
                             viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9" />
                        </svg>
                        <span class="text-sm">
                                    operations@fliqmarine.com
                                </span>
                        <span class="text-sm">
                                    www.fliqmarine.com
                                </span>
                        <span class="text-sm">
                                    (+65)-8106-1822
                                </span>
                    </li>
                    <li class="flex flex-col p-2 border-l-2 border-indigo-200">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-blue-600" fill="none"
                             viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                        <span class="text-sm">

                            FLIQ MARINE PTE. LTD.
                            1 C'WEALTH LN
                            #06-17
                            SINGAPORE 149544.
                                </span>
                    </li>
                </ul>
            </div>
        </div>
        <div class="w-full h-0.5 bg-indigo-500"></div>
        <div class="flex justify-between p-4">
            <div>
                <h6 class="font-bold">Vessel Name : <span class="text-sm font-medium"> KNUT OLDENDORFF</span></h6>
                <h6 class="font-bold">Job Number/ Invoice Number : <span class="text-sm font-medium"> FLQ221009</span></h6>
                <h6 class="font-bold">Invoice Date : <span class="text-sm font-medium"> 12/12/2022</span></h6>
                <h6 class="font-bold">Payment Due Date : <span class="text-sm font-medium"> 12/12/2022</span></h6>
            </div>
            <div class="w-100">
                <address class="text-sm">
{{--                    <span class="font-bold">Ship To :</span>--}}
                    Account Holder Name: FLIQ MARINE PTE. LTD.<br>
                    Account no/IBAN: 601421431201<br>
                    Bank name: OVERSEA-CHINESE BANKING CORPORATION LIMITED<br>
                    Bank SWIFT/BIC: OCBCSGSGXXX<br>
                    Bank country: Singapore<br>
                </address>
            </div>
            <div></div>
        </div>
        <div class="flex justify-center p-4">
            <div class="border-b border-gray-200 shadow">
                <table class="">
                    <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-2 text-xs text-gray-500 ">
                            Product
                        </th>
                        <th class="px-4 py-2 text-xs text-gray-500 ">
                            Currency
                        </th>
                        <th class="px-4 py-2 text-xs text-gray-500 ">
                            Amount
                        </th>
                    </tr>
                    </thead>
                    <tbody class="bg-white">
                    <tr class="whitespace-nowrap">
                        <td class="px-6 py-4">
                            <div class="text-sm text-gray-900">
                                Import Clearance charges at LPA Airport and alongside delivery charges
                            </div>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-500">
                            USD
                        </td>
                        <td class="px-6 py-4">
                            30
                        </td>
                    </tr>
                    <tr class="whitespace-nowrap">
                        <td class="px-6 py-4">
                            <div class="text-sm text-gray-900">
                                Import Clearance charges at LPA Airport and alongside delivery charges
                            </div>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-500">
                            USD
                        </td>
                        <td class="px-6 py-4">
                            30
                        </td>
                    </tr>
                    <tr class="border-b-2 whitespace-nowrap">
                        <td class="px-6 py-4">
                            <div class="text-sm text-gray-900">
                                Import Clearance charges at LPA Airport and alongside delivery charges
                            </div>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-500">
                            USD
                        </td>
                        <td class="px-6 py-4">
                            30
                        </td>
                    </tr>
                    <tr class="">
                        <td colspan="1"></td>
                        <td class="text-sm font-bold">Sub Total</td>
                        <td class="text-sm font-bold tracking-wider"><b>$950</b></td>
                    </tr>
                    <tr class="">
                        <td colspan="1"></td>
                        <td class="text-sm font-bold">GST</td>
                        <td class="text-sm font-bold tracking-wider"><b>$950</b></td>
                    </tr>
                    <!--end tr-->
                    <tr>
                        <th colspan="1"></th>
                        <td class="text-sm font-bold"><b>Tax Rate</b></td>
                        <td class="text-sm font-bold"><b>$1.50%</b></td>
                    </tr>
                    <!--end tr-->
                    <tr class="text-white bg-gray-800">
                        <th colspan="1"></th>
                        <td class="text-sm font-bold"><b>Total</b></td>
                        <td class="text-sm font-bold"><b>$999.0</b></td>
                    </tr>
                    <!--end tr-->

                    </tbody>
                </table>
            </div>
        </div>
        <div class="flex justify-between p-4">
            <div>
                <h3 class="text-xl">Terms And Condition :</h3>
                <ul class="text-xs list-disc list-inside">
                    <li> Any objections / queries to this invoice must be notified to FLIQ MARINE within the payment terms.</li>
                    <li> After such time this invoice is considered payable as presented.</li>
                </ul>
            </div>
{{--            <div class="p-4">--}}
{{--                <h3>Signature</h3>--}}
{{--                <div class="text-4xl italic text-indigo-500"></div>--}}
{{--            </div>--}}
        </div>
        <div class="w-full h-0.5 bg-indigo-500"></div>

        <div class="p-4">
            <div class="flex items-center justify-center">
                Thank you very much for doing business with us.
            </div>
{{--            <div class="flex items-end justify-end space-x-3">--}}
{{--                <button class="px-4 py-2 text-sm text-green-600 bg-green-100">Print</button>--}}
{{--                <button class="px-4 py-2 text-sm text-blue-600 bg-blue-100">Save</button>--}}
{{--                <button class="px-4 py-2 text-sm text-red-600 bg-red-100">Cancel</button>--}}
{{--            </div>--}}
        </div>

    </div>
</div>
{{--<div class="flex items-center justify-center min-h-screen bg-gray-100">--}}
{{--    <div class="w-6/12 mt-4 text-left bg-white shadow-lg">--}}
{{--        <div class="flex justify-between px-8 py-6">--}}
{{--            <div class="flex items-center">--}}
{{--                sale invoice--}}
{{--            </div>--}}
{{--            <div class="flex items-center gap-4">--}}
{{--                <button class="px-2 py-1 bg-gray-200 hover:bg-gray-400">Save</button>--}}
{{--                <button class="px-2 py-1 bg-gray-200 hover:bg-gray-400">Print</button>--}}
{{--            </div>--}}
{{--        </div>--}}
{{--        <div class="w-full h-0.5 bg-gray-800"></div>--}}

{{--    </div>--}}
{{--</div>--}}
</body>

</html>
