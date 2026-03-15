<!DOCTYPE html>
<html lang="en" dir="ltr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'Laravel') }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
        }
    </script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <style>
        [x-cloak] {
            display: none !important;
        }

        .custom-scrollbar::-webkit-scrollbar {
            width: 5px;
        }

        .custom-scrollbar::-webkit-scrollbar-thumb {
            background: #E5E5E5;
            border-radius: 10px;
        }
    </style>
</head>

<body x-data="{ 
        openMainSidebar: false, 
        darkMode: localStorage.getItem('theme') === 'dark' 
      }"
    x-init="$watch('darkMode', val => localStorage.setItem('theme', val ? 'dark' : 'light'))"
    :class="{ 'dark': darkMode }"
    class="antialiased bg-[#F2F2F2] dark:bg-[#0D0D0D] transition-colors duration-300">

    <div class="flex h-screen w-full overflow-hidden">

        <aside class="hidden md:flex flex-none w-[76px] h-screen bg-[#F2F2F2] dark:bg-[#1A1A1A] flex-col justify-between items-center py-[24px] border-r border-[#E5E5E5] dark:border-[#333] transition-colors duration-300">
            <div class="flex flex-col items-center gap-[24px] w-full">

                <div class="flex items-center justify-center w-[46px] h-[46px]">
                    <svg width="30" height="30" viewBox="0 0 32 40" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path fill-rule="evenodd" clip-rule="evenodd" d="M16.9481 8.42525L19.1974 5L25.574 8.23775L23.3256 11.6623C22.9307 12.263 23.5218 12.9935 24.2963 12.8623L28.6054 12.131L30 18.4888L25.6909 19.2193C18.7206 20.4013 13.399 13.8313 16.9481 8.42525Z" fill="#FF8000" />
                        <path fill-rule="evenodd" clip-rule="evenodd" d="M13.0518 31.5748L10.8026 35L4.42511 31.763L6.67434 28.3378C7.06925 27.737 6.47816 27.0065 5.70282 27.1378L1.39457 27.8683L0 21.5113L4.3091 20.7808C11.2794 19.5988 16.6001 26.1688 13.0518 31.5748Z" fill="#FF8000" />
                        <path fill-rule="evenodd" clip-rule="evenodd" d="M13.2463 8.42525L10.9979 5L4.62042 8.23775L6.86965 11.6623C7.26371 12.263 6.67347 12.9935 5.89814 12.8623L1.58903 12.131L0.196167 18.4888L4.50442 19.2193C11.4756 20.4013 16.7971 13.8313 13.2472 8.42525H13.2463Z" fill="#FF8000" />
                        <path fill-rule="evenodd" clip-rule="evenodd" d="M16.7604 31.5748L19.0079 35L25.3854 31.763L23.1362 28.3378C22.7421 27.737 23.3324 27.0065 24.1077 27.1378L28.416 27.8683L29.8105 21.5113L25.5014 20.7808C18.5311 19.5988 13.2104 26.1688 16.7587 31.5748H16.7604Z" fill="#FF8000" />
                    </svg>
                </div>

                <div class="flex flex-col items-center gap-[4px] w-full">

                    <button class="group w-full h-[44px] flex items-center justify-center transition-all">
                        <div class="w-[44px] h-[44px] flex items-center justify-center rounded-[8px] group-hover:bg-white dark:group-hover:bg-[#262626]">
                            <svg width="44" height="44" viewBox="0 0 44 44" fill="none" class="stroke-[#262626] dark:stroke-[#A3A3A3]">
                                <path d="M24.5 29.5V22.8333C24.5 22.6123 24.4122 22.4004 24.2559 22.2441C24.0996 22.0878 23.8877 22 23.6667 22H20.3333C20.1123 22 19.9004 22.0878 19.7441 22.2441C19.5878 22.4004 19.5 22.6123 19.5 22.8333V29.5" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                <path d="M14.5 20.3333C14.4999 20.0909 14.5528 19.8514 14.6548 19.6314C14.7569 19.4115 14.9057 19.2165 15.0908 19.06L20.9242 14.0608C21.225 13.8066 21.6061 13.6671 22 13.6671C22.3939 13.6671 22.775 13.8066 23.0758 14.0608L28.9092 19.06C29.0943 19.2165 29.2431 19.4115 29.3452 19.6314C29.4472 19.8514 29.5001 20.0909 29.5 20.3333V27.8333C29.5 28.2754 29.3244 28.6993 29.0118 29.0119C28.6993 29.3244 28.2754 29.5 27.8333 29.5H16.1667C15.7246 29.5 15.3007 29.3244 14.9882 29.0119C14.6756 28.6993 14.5 28.2754 14.5 27.8333V20.3333Z" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                        </div>
                    </button>

                    <button class="group w-full h-[44px] flex items-center justify-center transition-all">
                        <div class="w-[44px] h-[44px] flex items-center justify-center rounded-[8px] group-hover:bg-white dark:group-hover:bg-[#262626]">
                            <svg width="44" height="44" viewBox="0 0 44 44" fill="none" class="stroke-[#262626] dark:stroke-[#A3A3A3]">
                                <path d="M19.5 14.5H15.3333C14.8731 14.5 14.5 14.8731 14.5 15.3333V21.1667C14.5 21.6269 14.8731 22 15.3333 22H19.5C19.9602 22 20.3333 21.6269 20.3333 21.1667V15.3333C20.3333 14.8731 19.9602 14.5 19.5 14.5Z" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                <path d="M28.6666 14.5H24.5C24.0397 14.5 23.6666 14.8731 23.6666 15.3333V17.8333C23.6666 18.2936 24.0397 18.6667 24.5 18.6667H28.6666C29.1269 18.6667 29.5 18.2936 29.5 17.8333V15.3333C29.5 14.8731 29.1269 14.5 28.6666 14.5Z" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                <path d="M28.6666 22H24.5C24.0397 22 23.6666 22.3731 23.6666 22.8333V28.6667C23.6666 29.1269 24.0397 29.5 24.5 29.5H28.6666C29.1269 29.5 29.5 29.1269 29.5 28.6667V22.8333C29.5 22.3731 29.1269 22 28.6666 22Z" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                <path d="M19.5 25.3334H15.3333C14.8731 25.3334 14.5 25.7065 14.5 26.1667V28.6667C14.5 29.1269 14.8731 29.5 15.3333 29.5H19.5C19.9602 29.5 20.3333 29.1269 20.3333 28.6667V26.1667C20.3333 25.7065 19.9602 25.3334 19.5 25.3334Z" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                        </div>
                    </button>

                    <button
                        @click="openMainSidebar = !openMainSidebar"
                        class="relative w-full h-[44px] flex items-center justify-center transition-all cursor-pointer"
                        :class="openMainSidebar ? 'bg-[#FF8000] bg-opacity-10' : 'group'">
                        <div
                            x-show="openMainSidebar"
                            class="absolute left-0 w-[3px] h-full bg-[#FF8000]"
                            x-transition:enter="transition ease-out duration-200"
                            x-transition:enter-start="opacity-0"
                            x-transition:enter-end="opacity-100"></div>

                        <div
                            class="w-[44px] h-[44px] flex items-center justify-center rounded-[8px] transition-colors"
                            :class="openMainSidebar ? 'bg-[#FF8000]' : 'group-hover:bg-white dark:group-hover:bg-[#262626]'">
                            <svg width="24" height="24" viewBox="26 10 24 24" fill="none"
                                :class="openMainSidebar ? 'stroke-white' : 'stroke-[#262626] dark:stroke-[#A3A3A3]'">
                                <path d="M31.3334 28.6667H44.6667C45.1087 28.6667 45.5326 28.4911 45.8452 28.1785C46.1578 27.866 46.3334 27.442 46.3334 27V18.6667C46.3334 18.2246 46.1578 17.8007 45.8452 17.4882C45.5326 17.1756 45.1087 17 44.6667 17H38.0584C37.7838 16.9986 37.5139 16.9294 37.2726 16.7985C37.0313 16.6677 36.826 16.4793 36.675 16.25L35.9917 15.25C35.8407 15.0207 35.6354 14.8323 35.3941 14.7015C35.1528 14.5706 34.8829 14.5014 34.6084 14.5H31.3334C30.8913 14.5 30.4674 14.6756 30.1548 14.9882C29.8423 15.3007 29.6667 15.7246 29.6667 16.1667V27C29.6667 27.9167 30.4167 28.6667 31.3334 28.6667Z" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                        </div>
                    </button>

                    <button class="group w-full h-[44px] flex items-center justify-center transition-all">
                        <div class="w-[44px] h-[44px] flex items-center justify-center rounded-[8px] group-hover:bg-white dark:group-hover:bg-[#262626]">
                            <svg width="24" height="24" viewBox="26 10 24 24" fill="none" class="stroke-[#262626] dark:stroke-[#A3A3A3]">
                                <path d="M34.6667 16.1666H31.3333C30.8731 16.1666 30.5 16.5397 30.5 17V20.3333C30.5 20.7935 30.8731 21.1666 31.3333 21.1666H34.6667C35.1269 21.1666 35.5 20.7935 35.5 20.3333V17C35.5 16.5397 35.1269 16.1666 34.6667 16.1666Z" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                <path d="M30.5 26.1667L32.1667 27.8333L35.5 24.5" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                <path d="M38.8333 17H45.5" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                <path d="M38.8333 22H45.5" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                <path d="M38.8333 27H45.5" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                        </div>
                    </button>

                    <button class="group w-full h-[44px] flex items-center justify-center transition-all">
                        <div class="w-[44px] h-[44px] flex items-center justify-center rounded-[8px] group-hover:bg-white dark:group-hover:bg-[#262626]">
                            <svg width="24" height="24" viewBox="26 10 24 24" fill="none" class="stroke-[#262626] dark:stroke-[#A3A3A3]">
                                <path d="M41.3334 29.5V27.8333C41.3334 26.9493 40.9822 26.1014 40.357 25.4763C39.7319 24.8512 38.8841 24.5 38 24.5H33C32.116 24.5 31.2681 24.8512 30.643 25.4763C30.0179 26.1014 29.6667 26.9493 29.6667 27.8333V29.5" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                <path d="M35.5 21.1667C37.341 21.1667 38.8334 19.6743 38.8334 17.8333C38.8334 15.9924 37.341 14.5 35.5 14.5C33.6591 14.5 32.1667 15.9924 32.1667 17.8333C32.1667 19.6743 33.6591 21.1667 35.5 21.1667Z" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                        </div>
                    </button>

                    <button class="group w-full h-[44px] flex items-center justify-center transition-all">
                        <div class="w-[44px] h-[44px] flex items-center justify-center rounded-[8px] group-hover:bg-white dark:group-hover:bg-[#262626]">
                            <svg width="24" height="24" viewBox="26 10 24 24" fill="none" class="stroke-[#262626] dark:stroke-[#A3A3A3]">
                                <path d="M33 18.6666C33 17.3405 33.5268 16.0688 34.4645 15.1311C35.4021 14.1934 36.6739 13.6666 38 13.6666C39.3261 13.6666 40.5979 14.1934 41.5355 15.1311C42.4732 16.0688 43 17.3405 43 18.6666C43 24.5 45.5 26.1666 45.5 26.1666H30.5C30.5 26.1666 33 24.5 33 18.6666Z" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                <path d="M36.5833 29.5C36.7228 29.7537 36.9279 29.9653 37.1771 30.1127C37.4263 30.26 37.7105 30.3378 38 30.3378C38.2895 30.3378 38.5737 30.26 38.8229 30.1127C39.0721 29.9653 39.2772 29.7537 39.4166 29.5" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                        </div>
                    </button>
                </div>
            </div>

            <div class="flex flex-col items-center gap-[16px] w-[44px]">
                <div class="w-[44px] h-[88px] bg-[#E5E5E5] dark:bg-[#0D0D0D] rounded-[8px] p-[4px] flex flex-col gap-[8px]">
                    <button @click="darkMode = false" class="w-[36px] h-[36px] flex items-center justify-center rounded-[8px] transition-all" :class="!darkMode ? 'bg-[#F2F2F2] shadow-sm' : ''">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" :stroke="!darkMode ? '#262626' : '#737373'" stroke-width="1.5">
                            <circle cx="12" cy="12" r="5" />
                            <path d="M12 1v2M12 21v2M4.22 4.22l1.42 1.42M18.36 18.36l1.42 1.42M1 12h2M21 12h2M4.22 19.78l1.42-1.42M18.36 5.64l1.42-1.42" />
                        </svg>
                    </button>
                    <button @click="darkMode = true" class="w-[36px] h-[36px] flex items-center justify-center rounded-[8px] transition-all" :class="darkMode ? 'bg-[#262626] shadow-sm' : ''">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" :stroke="darkMode ? '#F2F2F2' : '#737373'" stroke-width="1.5">
                            <path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z" />
                        </svg>
                    </button>
                </div>
                <img src="https://ui-avatars.com/api/?name=Mona&background=FF8000&color=fff" class="w-[44px] h-[44px] rounded-[32px] border-2 border-transparent hover:border-[#FF8000] transition-all cursor-pointer">
            </div>
        </aside>
        <div x-show="openMainSidebar"
            x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="-translate-x-full"
            x-transition:enter-end="translate-x-0"
            class="flex-none border-r border-[#E5E5E5] dark:border-[#333] bg-white dark:bg-[#1A1A1A]">

            <x-sidebar />
        </div>

        <div class="flex-1 flex flex-col h-screen overflow-hidden">

            <div class="md:hidden flex items-center justify-between p-4 bg-[#F2F2F2] dark:bg-[#1A1A1A] border-b border-[#E5E5E5] dark:border-[#333] flex-none">
                <div class="flex items-center gap-2">
                    <div class="w-8 h-8 bg-[#FF8000] rounded-lg"></div>
                    <span class="font-bold dark:text-white">Project</span>
                </div>

                <button @click="openMainSidebar = !openMainSidebar" class="p-2 rounded-md hover:bg-white dark:hover:bg-[#262626] transition-colors">
                    <svg class="w-6 h-6 stroke-[#262626] dark:stroke-white" fill="none" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7"></path>
                    </svg>
                </button>
            </div>

            <main class="flex-1 overflow-y-auto custom-scrollbar bg-white dark:bg-[#0D0D0D]">
                <div class="p-8">
                    @yield('content')
                </div>
            </main>

        </div>
    </div>
</body>

</html>