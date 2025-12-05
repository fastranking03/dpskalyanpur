<?php
include "includes/apis.php";
?>

<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <title><?= $fee_data['data']['title'] ?? "" ?></title>
    <meta name="description" content="<?= $fee_data['data']['meta_description'] ?? "" ?>">
    <meta name="keywords" content="<?= $fee_data['data']['meta_keywords'] ?? "" ?>">
    <?php include "includes/head.php" ?>
</head>

<body>

    <?php include "includes/header.php" ?>

    <div class="main relative mb-[40px] sm:mb-[120px] mx-0 sm:mx-2">
        <div class="bg-[url('assets/images/building.webp')] bg-top flex items-center text-center h-[300px]">
            <div>
                <h1
                    class="text-[32px] sm:hidden block font-[700] text-white text-left pl-4 mb-5 sm:mb-8 hr-line relative leading-9">
                    Fee Structure
                </h1>
            </div>

            <div class="md:w-[100%]">
                <h1
                    class="sm:text-[32px] sm:block hidden font-[700] text-white text-left sm:mb-1 hr-line relative leading-9 ml-[7rem]">
                    Fee Structure
                </h1>
            </div>
        </div>
        <div class="flex m-5" aria-label="Breadcrumb">
            <ol class="inline-flex items-center space-x-1 md:space-x-2 rtl:space-x-reverse">
                <li class="inline-flex items-center">
                    <a href="/" class="inline-flex items-center text-sm font-medium text-blue-main">
                        Home
                    </a>
                </li>
                <li>
                    <div class="flex items-center">
                        <svg class="rtl:rotate-180 w-3 h-3 text-blue-main mx-1" aria-hidden="true"
                            xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 6 10">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="m1 9 4-4-4-4"></path>
                        </svg>
                        <p class="ms-1 text-sm font-medium text-blue-main">Admission
                        </p>
                    </div>
                </li>
                <li>
                    <div class="flex items-center">
                        <svg class="rtl:rotate-180 w-3 h-3 text-blue-main mx-1" aria-hidden="true"
                            xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 6 10">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="m1 9 4-4-4-4"></path>
                        </svg>
                        <a href="fee-structure" class="ms-1 text-sm font-medium text-blue-main">Fee Structure</a>
                    </div>
                </li>
            </ol>
        </div>
        <div class="mt-8 mx-3 2xl:w-[1280px] lg:w-[1024px] md:w-[767px] sm:w-[640px] sm:mx-auto sm:px-5 px-3">
            <div class="sm:mt-10 relative">

                <h1
                    class="text-[32px] sm:hidden block font-[700] text-blue-main uppercase text-center mb-5 sm:mb-8 hr-line relative leading-9">
                    Fee
                    <span class="sm:hidden"> <br></span> Structure
                </h1>
                <div>

                    <div class="md:w-[100%]">
                        <div class="my-10">

                            <div class="border-b border-slate-200 bg-blue-main px-4">
                                <button onclick="toggleAccordion(1)"
                                    class="w-full flex justify-between items-center py-2 text-slate-800">
                                    <span class="text-white font-bold">FEE STRUCTURE FOR SESSION 2026-2027</span>
                                    <span id="icon-1" class="text-slate-800 transition-transform duration-300">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16" fill="white"
                                            class="w-4 h-4">
                                            <path
                                                d="M8.75 3.75a.75.75 0 0 0-1.5 0v3.5h-3.5a.75.75 0 0 0 0 1.5h3.5v3.5a.75.75 0 0 0 1.5 0v-3.5h3.5a.75.75 0 0 0 0-1.5h-3.5v-3.5Z" />
                                        </svg>
                                    </span>
                                </button>

                                <div id="content-1"
                                    class="max-h-0 overflow-hidden transition-all duration-300 ease-in-out">
                                    <div class="max-w-4xl mx-auto bg-white p-6 rounded-lg shadow-md my-4">


                                        <div class="overflow-x-auto mt-6">
                                            <table class="w-full border-collapse border border-gray-300">
                                                <!-- Top Heading -->
                                                <thead>
                                                    <tr>
                                                        <th colspan="2"
                                                            class="text-center text-gray-900 font-bold text-lg border border-gray-300 px-4 py-3">
                                                            DELHI PUBLIC SCHOOL, KALYANPUR <br>
                                                            FEE STRUCTURE FOR SESSION 2026-2027
                                                        </th>
                                                    </tr>
                                                    <tr class="bg-gray-100 text-black font-semibold">
                                                        <th class="border border-gray-400 px-4 py-2 text-center">Class
                                                        </th>
                                                        <th class="border border-gray-400 px-4 py-2 text-center">
                                                            Quarterly Fee</th>
                                                    </tr>
                                                </thead>

                                                <!-- Table Body -->
                                                <tbody>
                                                    <tr>
                                                        <td class="border px-4 py-2 text-center">PG - IV</td>
                                                        <td class="border px-4 py-2 text-center">30200</td>
                                                    </tr>
                                                    <tr class="bg-gray-50">
                                                        <td class="border px-4 py-2 text-center">V - VIII</td>
                                                        <td class="border px-4 py-2 text-center">31000</td>
                                                    </tr>
                                                    <tr>
                                                        <td class="border px-4 py-2 text-center">IX - X</td>
                                                        <td class="border px-4 py-2 text-center">32400</td>
                                                    </tr>
                                                    <tr class="bg-gray-100">
                                                        <td class="border px-4 py-2 text-center">XI (Science Stream)
                                                        </td>
                                                        <td class="border px-4 py-2 text-center">37000</td>
                                                    </tr>
                                                    <tr>
                                                        <td class="border px-4 py-2 text-center">XI (Comm. & Hum.
                                                            Stream)</td>
                                                        <td class="border px-4 py-2 text-center">35200</td>
                                                    </tr>
                                                    <tr class="bg-gray-50">
                                                        <td class="border px-4 py-2 text-center">XII (Science Stream)
                                                        </td>
                                                        <td class="border px-4 py-2 text-center">36150</td>
                                                    </tr>
                                                    <tr>
                                                        <td class="border px-4 py-2 text-center">XII (Comm. & Hum.
                                                            Stream)</td>
                                                        <td class="border px-4 py-2 text-center">34350</td>
                                                    </tr>

                                                    <!-- Admission & Registration Fee Section -->
                                                    <tr class="bg-gray-100">
                                                        <th colspan="2"
                                                            class="text-left font-semibold border border-gray-300 px-4 py-2">
                                                            ADMISSION FEE
                                                        </th>
                                                    </tr>
                                                    <tr>
                                                        <td class="border px-4 py-2 text-center">PG - X</td>
                                                        <td class="border px-4 py-2 text-center">30000</td>
                                                    </tr>
                                                    <tr class="bg-gray-50">
                                                        <td class="border px-4 py-2 text-center">XI - XII</td>
                                                        <td class="border px-4 py-2 text-center">35000</td>
                                                    </tr>
                                                    <tr>
                                                        <td class="border px-4 py-2 text-center">Registration Fee</td>
                                                        <td class="border px-4 py-2 text-center">1000</td>
                                                    </tr>
                                                </tbody>
                                            </table>

                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="border-b border-slate-200 bg-blue-main px-4">
                                <button onclick="toggleAccordion(2)"
                                    class="w-full flex justify-between items-center py-2 text-slate-800">
                                    <span class="text-white font-bold">FEE STRUCTURE FOR SESSION 2025-2026</span>
                                    <span id="icon-2" class="text-slate-800 transition-transform duration-300">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16" fill="white"
                                            class="w-4 h-4">
                                            <path
                                                d="M8.75 3.75a.75.75 0 0 0-1.5 0v3.5h-3.5a.75.75 0 0 0 0 1.5h3.5v3.5a.75.75 0 0 0 1.5 0v-3.5h3.5a.75.75 0 0 0 0-1.5h-3.5v-3.5Z" />
                                        </svg>
                                    </span>
                                </button>

                                <div id="content-2"
                                    class="max-h-0 overflow-hidden transition-all duration-300 ease-in-out">
                                    <div class="max-w-4xl mx-auto bg-white p-6 rounded-lg shadow-md my-4">
                                        <h1 class="text-2xl font-bold mb-4 text-center">Delhi Public School, Kalyanpur
                                        </h1>
                                        <h2 class="text-xl text-center mb-4">Fee Structure (2025-26)</h2>
                                        <table class="w-full border-collapse border border-gray-200">
                                            <thead>
                                                <tr class="bg-gray-100">
                                                    <th class="border border-gray-300 px-4 py-2 text-left">Class</th>
                                                    <th class="border border-gray-300 px-4 py-2 text-left">Quarterly Fee
                                                    </th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td class="border px-4 py-2">PG - IV</td>
                                                    <td class="border px-4 py-2">27500</td>
                                                </tr>
                                                <tr class="bg-gray-50">
                                                    <td class="border px-4 py-2">V - VIII</td>
                                                    <td class="border px-4 py-2">28200</td>
                                                </tr>
                                                <tr>
                                                    <td class="border px-4 py-2">IX - X</td>
                                                    <td class="border px-4 py-2">29500</td>
                                                </tr>
                                                <tr class="bg-gray-50">
                                                    <td class="border px-4 py-2">XI (Science Stream)</td>
                                                    <td class="border px-4 py-2">33700</td>
                                                </tr>
                                                <tr>
                                                    <td class="border px-4 py-2">XI (Comm. & Hum. Stream)</td>
                                                    <td class="border px-4 py-2">32050</td>
                                                </tr>
                                                <tr class="bg-gray-50">
                                                    <td class="border px-4 py-2">XII (Science Stream)</td>
                                                    <td class="border px-4 py-2">32900</td>
                                                </tr>
                                                <tr>
                                                    <td class="border px-4 py-2">XII (Comm. & Hum. Stream)</td>
                                                    <td class="border px-4 py-2">31260</td>
                                                </tr>
                                            </tbody>
                                        </table>

                                        <h2 class="text-xl text-center mt-6 mb-4">Admission Fee & Registration</h2>
                                        <table class="w-full border-collapse border border-gray-200">
                                            <thead>
                                                <tr class="bg-gray-100">
                                                    <th class="border border-gray-300 px-4 py-2 text-left">Class</th>
                                                    <th class="border border-gray-300 px-4 py-2 text-left">Admission Fee
                                                    </th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td class="border px-4 py-2">PG - X</td>
                                                    <td class="border px-4 py-2">30000</td>
                                                </tr>
                                                <tr class="bg-gray-50">
                                                    <td class="border px-4 py-2">XI - XII</td>
                                                    <td class="border px-4 py-2">35000</td>
                                                </tr>
                                                <tr>
                                                    <td class="border px-4 py-2">Registration Fee</td>
                                                    <td class="border px-4 py-2">1000</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>


                            <div class="border-b border-slate-200 bg-blue-main px-4">
                                <button onclick="toggleAccordion(3)"
                                    class="w-full flex justify-between items-center py-2 text-slate-800">
                                    <span class="text-white font-bold">FEE STRUCTURE FOR SESSION 2024-2025</span>
                                    <span id="icon-3" class="text-slate-800 transition-transform duration-300">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16" fill="white"
                                            class="w-4 h-4">
                                            <path
                                                d="M8.75 3.75a.75.75 0 0 0-1.5 0v3.5h-3.5a.75.75 0 0 0 0 1.5h3.5v3.5a.75.75 0 0 0 1.5 0v-3.5h3.5a.75.75 0 0 0 0-1.5h-3.5v-3.5Z" />
                                        </svg>
                                    </span>
                                </button>

                                <div id="content-3"
                                    class="max-h-0 overflow-hidden transition-all duration-300 ease-in-out">
                                    <div class="max-w-4xl mx-auto bg-white p-6 rounded-lg shadow-md my-4">
                                        <h1 class="text-2xl font-bold mb-4 text-center">Delhi Public School, Kalyanpur
                                        </h1>
                                        <h2 class="text-xl text-center mb-4">Fee Structure (2024-25)</h2>

                                        <table class="w-full border-collapse border border-gray-300">
                                            <thead>
                                                <tr class="bg-gray-100 text-black text-lg">
                                                    <th class="border border-gray-400 px-4 py-2 text-center">Class</th>
                                                    <th class="border border-gray-400 px-4 py-2 text-center">Quarterly
                                                        Fee</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td class="border px-4 py-2 text-center">PG - IV</td>
                                                    <td class="border px-4 py-2 text-center">25050</td>
                                                </tr>
                                                <tr class="bg-gray-50">
                                                    <td class="border px-4 py-2 text-center">V - VIII</td>
                                                    <td class="border px-4 py-2 text-center">25655</td>
                                                </tr>
                                                <tr>
                                                    <td class="border px-4 py-2 text-center">IX - X</td>
                                                    <td class="border px-4 py-2 text-center">26890</td>
                                                </tr>
                                                <tr class="bg-gray-50 font-semibold">
                                                    <td class="border px-4 py-2 text-center">XI</td>
                                                    <td class="border px-4 py-2 text-center"> </td>
                                                </tr>
                                                <tr>
                                                    <td class="border px-4 py-2 text-center">Science</td>
                                                    <td class="border px-4 py-2 text-center">30700</td>
                                                </tr>
                                                <tr class="bg-gray-50">
                                                    <td class="border px-4 py-2 text-center">Commerce</td>
                                                    <td class="border px-4 py-2 text-center">29180</td>
                                                </tr>
                                                <tr>
                                                    <td class="border px-4 py-2 text-center">Humanities</td>
                                                    <td class="border px-4 py-2 text-center">29180</td>
                                                </tr>
                                                <tr class="bg-gray-50">
                                                    <td class="border px-4 py-2 text-center">XII Science</td>
                                                    <td class="border px-4 py-2 text-center">29950</td>
                                                </tr>
                                                <tr>
                                                    <td class="border px-4 py-2 text-center">XII Commerce, Humanities
                                                    </td>
                                                    <td class="border px-4 py-2 text-center">28450</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>





                            <!--<div class="border-b border-slate-200 bg-blue-main px-4">
                                <button onclick="toggleAccordion(4)"
                                    class="w-full flex justify-between items-center py-2 text-slate-800">
                                    <span class="text-white font-bold">FEE STRUCTURE FOR SESSION 2024-2025</span>
                                    <span id="icon-4" class="text-slate-800 transition-transform duration-300">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16" fill="white"
                                            class="w-4 h-4">
                                            <path
                                                d="M8.75 3.75a.75.75 0 0 0-1.5 0v3.5h-3.5a.75.75 0 0 0 0 1.5h3.5v3.5a.75.75 0 0 0 1.5 0v-3.5h3.5a.75.75 0 0 0 0-1.5h-3.5v-3.5Z" />
                                        </svg>
                                    </span>
                                </button>

                                <div id="content-4"
                                    class="max-h-0 overflow-hidden transition-all duration-300 ease-in-out">
                                    <div class="max-w-4xl mx-auto bg-white p-6 rounded-lg shadow-md my-4">
                                        <h1 class="text-2xl font-bold mb-4 text-center">Delhi Public School, Kalyanpur</h1>
                                        <h2 class="text-xl text-center mb-4">Fee Structure (2024-25)</h2>

                                        <table class="w-full border-collapse border border-gray-300">
                                            <thead>
                                                <tr class="bg-gray-100 text-black text-lg">
                                                    <th class="border border-gray-400 px-4 py-2 text-center">Class</th>
                                                    <th class="border border-gray-400 px-4 py-2 text-center">Quarterly Fee</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td class="border px-4 py-2 text-center">PG - IV</td>
                                                    <td class="border px-4 py-2 text-center">25050</td>
                                                </tr>
                                                <tr class="bg-gray-50">
                                                    <td class="border px-4 py-2 text-center">V - VIII</td>
                                                    <td class="border px-4 py-2 text-center">25655</td>
                                                </tr>
                                                <tr>
                                                    <td class="border px-4 py-2 text-center">IX - X</td>
                                                    <td class="border px-4 py-2 text-center">26890</td>
                                                </tr>
                                                <tr class="bg-green-50 font-semibold">
                                                    <td class="border px-4 py-2 text-center">XI</td>
                                                    <td class="border px-4 py-2 text-center"> </td>
                                                </tr>
                                                <tr>
                                                    <td class="border px-4 py-2 text-center">Science</td>
                                                    <td class="border px-4 py-2 text-center">30700</td>
                                                </tr>
                                                <tr class="bg-gray-50">
                                                    <td class="border px-4 py-2 text-center">Commerce</td>
                                                    <td class="border px-4 py-2 text-center">29180</td>
                                                </tr>
                                                <tr>
                                                    <td class="border px-4 py-2 text-center">Humanities</td>
                                                    <td class="border px-4 py-2 text-center">29180</td>
                                                </tr>
                                                <tr class="bg-gray-50">
                                                    <td class="border px-4 py-2 text-center">XII Science</td>
                                                    <td class="border px-4 py-2 text-center">29950</td>
                                                </tr>
                                                <tr>
                                                    <td class="border px-4 py-2 text-center">XII Commerce, Humanities</td>
                                                    <td class="border px-4 py-2 text-center">28450</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>



                            <div class="border-b border-slate-200 bg-blue-main px-4">
                                <button onclick="toggleAccordion(5)"
                                    class="w-full flex justify-between items-center py-2 text-slate-800">
                                    <span class="text-white font-bold">FEE STRUCTURE FOR SESSION 2024-2025</span>
                                    <span id="icon-5" class="text-slate-800 transition-transform duration-300">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16" fill="white"
                                            class="w-4 h-4">
                                            <path
                                                d="M8.75 3.75a.75.75 0 0 0-1.5 0v3.5h-3.5a.75.75 0 0 0 0 1.5h3.5v3.5a.75.75 0 0 0 1.5 0v-3.5h3.5a.75.75 0 0 0 0-1.5h-3.5v-3.5Z" />
                                        </svg>
                                    </span>
                                </button>

                                <div id="content-5"
                                    class="max-h-0 overflow-hidden transition-all duration-300 ease-in-out">
                                    <div class="max-w-4xl mx-auto bg-white p-6 rounded-lg shadow-md my-4">
                                        <h1 class="text-2xl font-bold mb-4 text-center">Delhi Public School, Kalyanpur</h1>
                                        <h2 class="text-xl text-center mb-4">Fee Structure (2024-25)</h2>

                                        <table class="w-full border-collapse border border-gray-300">
                                            <thead>
                                                <tr class="bg-gray-100 text-black text-lg">
                                                    <th class="border border-gray-400 px-4 py-2 text-center">Class</th>
                                                    <th class="border border-gray-400 px-4 py-2 text-center">Quarterly Fee</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td class="border px-4 py-2 text-center">PG - IV</td>
                                                    <td class="border px-4 py-2 text-center">25050</td>
                                                </tr>
                                                <tr class="bg-gray-50">
                                                    <td class="border px-4 py-2 text-center">V - VIII</td>
                                                    <td class="border px-4 py-2 text-center">25655</td>
                                                </tr>
                                                <tr>
                                                    <td class="border px-4 py-2 text-center">IX - X</td>
                                                    <td class="border px-4 py-2 text-center">26890</td>
                                                </tr>
                                                <tr class="bg-green-50 font-semibold">
                                                    <td class="border px-4 py-2 text-center">XI</td>
                                                    <td class="border px-4 py-2 text-center"> </td>
                                                </tr>
                                                <tr>
                                                    <td class="border px-4 py-2 text-center">Science</td>
                                                    <td class="border px-4 py-2 text-center">30700</td>
                                                </tr>
                                                <tr class="bg-gray-50">
                                                    <td class="border px-4 py-2 text-center">Commerce</td>
                                                    <td class="border px-4 py-2 text-center">29180</td>
                                                </tr>
                                                <tr>
                                                    <td class="border px-4 py-2 text-center">Humanities</td>
                                                    <td class="border px-4 py-2 text-center">29180</td>
                                                </tr>
                                                <tr class="bg-gray-50">
                                                    <td class="border px-4 py-2 text-center">XII Science</td>
                                                    <td class="border px-4 py-2 text-center">29950</td>
                                                </tr>
                                                <tr>
                                                    <td class="border px-4 py-2 text-center">XII Commerce, Humanities</td>
                                                    <td class="border px-4 py-2 text-center">28450</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>



                            <div class="border-b border-slate-200 bg-blue-main px-4">
                                <button onclick="toggleAccordion(6)"
                                    class="w-full flex justify-between items-center py-2 text-slate-800">
                                    <span class=" text-white font-bold ">FEE STRUCTURE FOR SESSION 2024-2025</span>
                                    <span id="icon-6" class="text-slate-800 transition-transform duration-300">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16" fill="white"
                                            class="w-4 h-4 ">
                                            <path
                                                d="M8.75 3.75a.75.75 0 0 0-1.5 0v3.5h-3.5a.75.75 0 0 0 0 1.5h3.5v3.5a.75.75 0 0 0 1.5 0v-3.5h3.5a.75.75 0 0 0 0-1.5h-3.5v-3.5Z" />
                                        </svg>
                                    </span>
                                </button>
                                <div id="content-6"
                                    class="max-h-0 overflow-hidden transition-all duration-300 ease-in-out ">
                                    <div class="max-w-4xl mx-auto bg-white p-6 rounded-lg shadow-md my-4">
                                        <h1 class="text-2xl font-bold mb-4 text-center">Delhi Public School, Akrampur,
                                            Unnao</h1>
                                        <h2 class="text-xl mb-4 text-center">Fee Structure (2023-24)</h2>
                                        <table class="w-full border-collapse border border-gray-200">
                                            <thead>
                                                <tr class="bg-gray-100">
                                                    <th class="border border-gray-300 px-4 py-2 text-left">Class</th>
                                                    <th class="border border-gray-300 px-4 py-2 text-left">Registration
                                                        Fee</th>
                                                    <th class="border border-gray-300 px-4 py-2 text-left">Admission Fee
                                                    </th>
                                                    <th class="border border-gray-300 px-4 py-2 text-left">Quarterly Fee
                                                    </th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td class="border border-gray-300 px-4 py-2">PG-Nur-Prep</td>
                                                    <td class="border border-gray-300 px-4 py-2">600</td>
                                                    <td class="border border-gray-300 px-4 py-2">12000</td>
                                                    <td class="border border-gray-300 px-4 py-2">14250</td>
                                                </tr>
                                                <tr class="bg-gray-50">
                                                    <td class="border border-gray-300 px-4 py-2">I-II-III-IV-V</td>
                                                    <td class="border border-gray-300 px-4 py-2">600</td>
                                                    <td class="border border-gray-300 px-4 py-2">12000</td>
                                                    <td class="border border-gray-300 px-4 py-2">16250</td>
                                                </tr>
                                                <tr>
                                                    <td class="border border-gray-300 px-4 py-2">VI-VII-VIII</td>
                                                    <td class="border border-gray-300 px-4 py-2">600</td>
                                                    <td class="border border-gray-300 px-4 py-2">12000</td>
                                                    <td class="border border-gray-300 px-4 py-2">18650</td>
                                                </tr>
                                                <tr class="bg-gray-50">
                                                    <td class="border border-gray-300 px-4 py-2">IX</td>
                                                    <td class="border border-gray-300 px-4 py-2">600</td>
                                                    <td class="border border-gray-300 px-4 py-2">12000</td>
                                                    <td class="border border-gray-300 px-4 py-2">20000</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>






                            </div>


                            <div class="border-b border-slate-200 bg-blue-main px-4">
                                <button onclick="toggleAccordion(7)"
                                    class="w-full flex justify-between items-center py-2 text-slate-800">
                                    <span class=" text-white font-bold ">FEE STRUCTURE FOR SESSION 2025-2026</span>
                                    <span id="icon-7" class="text-slate-800 transition-transform duration-300">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16" fill="white"
                                            class="w-4 h-4 ">
                                            <path
                                                d="M8.75 3.75a.75.75 0 0 0-1.5 0v3.5h-3.5a.75.75 0 0 0 0 1.5h3.5v3.5a.75.75 0 0 0 1.5 0v-3.5h3.5a.75.75 0 0 0 0-1.5h-3.5v-3.5Z" />
                                        </svg>
                                    </span>
                                </button>
                                <div id="content-7"
                                    class="max-h-0 overflow-hidden transition-all duration-300 ease-in-out">
                                    <div class="max-w-4xl mx-auto bg-white p-6 rounded-lg shadow-md my-4">
                                        <h1 class="text-2xl font-bold mb-4  text-center">Delhi Public School, Akrampur,
                                            Unnao</h1>
                                        <h2 class="text-xl  text-center mb-4">Fee Structure (2024-25)</h2>
                                        <table class="w-full border-collapse border border-gray-200">
                                            <thead>
                                                <tr class="bg-gray-100">
                                                    <th class="border border-gray-300 px-4 py-2 text-left">Class</th>
                                                    <th class="border border-gray-300 px-4 py-2 text-left">Registration
                                                        Fee</th>
                                                    <th class="border border-gray-300 px-4 py-2 text-left">Admission Fee
                                                    </th>
                                                    <th class="border border-gray-300 px-4 py-2 text-left">Quarterly Fee
                                                    </th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td class="border border-gray-300 px-4 py-2">PG-Nur-Prep</td>
                                                    <td class="border border-gray-300 px-4 py-2">600</td>
                                                    <td class="border border-gray-300 px-4 py-2">12000</td>
                                                    <td class="border border-gray-300 px-4 py-2">15655</td>
                                                </tr>
                                                <tr class="bg-gray-50">
                                                    <td class="border border-gray-300 px-4 py-2">I-II-III-IV-V</td>
                                                    <td class="border border-gray-300 px-4 py-2">600</td>
                                                    <td class="border border-gray-300 px-4 py-2">12000</td>
                                                    <td class="border border-gray-300 px-4 py-2">17855</td>
                                                </tr>
                                                <tr>
                                                    <td class="border border-gray-300 px-4 py-2">VI-VII-VIII</td>
                                                    <td class="border border-gray-300 px-4 py-2">600</td>
                                                    <td class="border border-gray-300 px-4 py-2">12000</td>
                                                    <td class="border border-gray-300 px-4 py-2">20490</td>
                                                </tr>
                                                <tr class="bg-gray-50">
                                                    <td class="border border-gray-300 px-4 py-2">IX</td>
                                                    <td class="border border-gray-300 px-4 py-2">600</td>
                                                    <td class="border border-gray-300 px-4 py-2">12000</td>
                                                    <td class="border border-gray-300 px-4 py-2">21975</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div> -->






                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    </div>
    </div>

    <?php include "includes/footer.php" ?>
    <?php include "includes/foot.php" ?>

    <script>
    function toggleAccordion(index) {
        const content = document.getElementById(`content-${index}`);
        const icon = document.getElementById(`icon-${index}`);

        // SVG for Minus icon
        const minusSVG = `
      <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16" fill="white" class="w-4 h-4">
        <path d="M3.75 7.25a.75.75 0 0 0 0 1.5h8.5a.75.75 0 0 0 0-1.5h-8.5Z" />
      </svg>
    `;

        // SVG for Plus icon
        const plusSVG = `
      <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16" fill="white" class="w-4 h-4">
        <path d="M8.75 3.75a.75.75 0 0 0-1.5 0v3.5h-3.5a.75.75 0 0 0 0 1.5h3.5v3.5a.75.75 0 0 0 1.5 0v-3.5h3.5a.75.75 0 0 0 0-1.5h-3.5v-3.5Z" />
      </svg>
    `;

        // Toggle the content's max-height for smooth opening and closing
        if (content.style.maxHeight && content.style.maxHeight !== '0px') {
            content.style.maxHeight = '0';
            icon.innerHTML = plusSVG;
        } else {
            content.style.maxHeight = content.scrollHeight + 'px';
            icon.innerHTML = minusSVG;
        }
    }
    </script>
</body>