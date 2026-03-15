<aside class="w-[245px] h-screen bg-[#F2F2F2] overflow-hidden dark:bg-[#1A1A1A] border-r border-[#E5E5E5] dark:border-[#333] flex flex-col justify-between transition-colors duration-300 ">
    <div class="flex flex-col w-full overflow-y-auto flex-grow custom-scrollbar">
        <x-icons.logo />
        <div class="px-[8px] space-y-[4px]">
            <p class="w-[229px] h-[34px] mx-auto flex items-center gap-[12px] px-[12px] py-[8px] 
    text-[#666666] dark:text-[#A3A3A3] 
    hover:bg-white dark:hover:bg-[#262626] 
    hover:text-[#0D0D0D] dark:hover:text-white 
    rounded-[8px] transition-all group">Project</p>

<a href="{{ route('dashboard') }}" 
   class="w-[229px] h-[34px] mx-auto flex items-center gap-[12px] px-[12px] py-[8px] rounded-[8px] transition-all group
   {{ request()->routeIs('dashboard') 
      ? 'bg-white dark:bg-[#262626] text-[#FF8000] dark:text-white shadow-sm' 
      : 'text-[#666666] dark:text-[#A3A3A3] hover:bg-white dark:hover:bg-[#262626] hover:text-[#0D0D0D] dark:hover:text-white' }}">                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                    <rect x="3" y="3" width="7" height="7" />
                    <rect x="14" y="3" width="7" height="7" />
                    <rect x="14" y="14" width="7" height="7" />
                    <rect x="3" y="14" width="7" height="7" />
                </svg>
                <span class="text-[14px] font-medium leading-[18px]">Dashboard</span>
            </a>
        
        </div>
        <div x-data="{ open: false }" class="w-full">
            <button @click="open = !open"
                class="w-[229px] h-[34px] mx-auto flex items-center justify-between px-[12px] py-[8px] rounded-[8px] transition-all duration-200 group"
                :class="open 
        ? 'bg-[#FF8000] text-white shadow-sm' 
        : 'text-[#0D0D0D] dark:text-white hover:bg-white dark:hover:bg-[#262626]'">
                <div class="flex items-center gap-[12px]">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M21 8l-9-4-9 4v8l9 4 9-4V8z" />
                        <path d="M3 8l9 4 9-4" />
                        <path d="M12 20V12" />
                    </svg>
                    <span class="text-[14px] font-medium leading-[18px]">Orders</span>
                </div>

                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                    class="transition-transform duration-300" :class="open ? 'rotate-180' : ''">
                    <path d="M6 9l6 6 6-6" />
                </svg>
            </button>

            <div x-show="open"
                x-cloak
                x-transition:enter="transition ease-out duration-100"
                x-transition:enter-start="opacity-0 -translate-y-2"
                x-transition:enter-end="opacity-100 translate-y-0"
                class="flex flex-col items-start py-[8px] gap-[8px] w-[197px] mx-auto">

                @php
                $items = ['All Products', 'Courses', 'Coaching', 'Community', 'Podcasts', 'Newsletters', 'Downloads'];
                @endphp

                @foreach($items as $item)
                <a href="#" class="flex items-center px-[40px] w-full h-[18px] text-[14px] 
            text-[#666666] dark:text-[#A3A3A3] 
            hover:text-[#0D0D0D] dark:hover:text-white 
            hover:font-medium transition-colors">
                    {{ $item }}
                </a>
                @endforeach
            </div>
        </div>
        <a href="#" class="w-[229px] h-[34px] mx-auto flex items-center gap-[12px] px-[12px] py-[8px]text-[#666666] dark:text-[#A3A3A3] hover:bg-white dark:hover:bg-[#262626] hover:text-[#0D0D0D] dark:hover:text-white rounded-[8px] transition-all group">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2" />
                <circle cx="9" cy="7" r="4" />
                <path d="M23 21v-2a4 4 0 0 0-3-3.87" />
                <path d="M16 3.13a4 4 0 0 1 0 7.75" />
            </svg>
            <span class="text-[14px] font-medium">Customers</span>
        </a>

        <a href="#" class="w-[229px] h-[34px] mx-auto flex items-center gap-[12px] px-[12px] py-[8px]text-[#666666] dark:text-[#A3A3A3] hover:bg-white dark:hover:bg-[#262626] hover:text-[#0D0D0D] dark:hover:text-white rounded-[8px] transition-all group">

            <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg"
                class="transition-colors duration-200">
                <path d="M2 2V12.6667C2 13.0203 2.14048 13.3594 2.39052 13.6095C2.64057 13.8595 2.97971 14 3.33333 14H14"
                    stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                <path d="M4.66666 10.6667C4.99999 9.33337 5.66666 6.00004 7.33332 6.00004C8.66666 6.00004 8.66666 8.00004 9.99999 8.00004C11.6667 8.00004 13 4.66671 13.3333 3.33337"
                    stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
            </svg>

            <span class="text-[14px] font-medium">Analytics</span>
        </a>

        <div x-data="{ open: false }" class="w-full">
            <button @click="open = !open"
                class="w-[229px] h-[34px] mx-auto flex items-center justify-between px-[12px] py-[8px] rounded-[8px] transition-all duration-200 group"
                :class="open 
        ? 'bg-[#FF8000] text-white shadow-sm' 
        : 'text-[#0D0D0D] dark:text-white hover:bg-white dark:hover:bg-[#262626]'">
                <div class="flex items-center gap-[12px]">
                    <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg" class="transition-colors duration-200">
                        <path d="M1.33334 2H14.6667" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                        <path d="M14 2V9.33333C14 9.68695 13.8595 10.0261 13.6095 10.2761C13.3594 10.5262 13.0203 10.6667 12.6667 10.6667H3.33333C2.97971 10.6667 2.64057 10.5262 2.39052 10.2761C2.14048 10.0261 2 9.68695 2 9.33333V2" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                        <path d="M4.66666 14L8 10.6666L11.3333 14" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                    <span class="text-[14px] font-medium">Marketing</span>
                </div>

                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="transition-transform duration-300" :class="open ? 'rotate-180' : ''">
                    <path d="M6 9l6 6 6-6" />
                </svg>
            </button>

            <div x-show="open" x-cloak class="mt-1 flex flex-col items-start gap-[8px] w-[197px] mx-auto">
            </div>
        </div>

        <a href="#" class="w-[229px] h-[34px] mx-auto flex items-center gap-[12px] px-[12px] py-[8px]text-[#666666] dark:text-[#A3A3A3] hover:bg-white dark:hover:bg-[#262626] hover:text-[#0D0D0D] dark:hover:text-white rounded-[8px] transition-all group">
            <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                <g clip-path="url(#clip0_45_730)">
                    <path d="M2.56667 5.74669C2.46937 5.30838 2.48431 4.85259 2.61011 4.42158C2.73591 3.99058 2.9685 3.59832 3.28632 3.28117C3.60413 2.96402 3.99688 2.73225 4.42814 2.60735C4.85941 2.48245 5.31523 2.46847 5.75334 2.56669C5.99448 2.18956 6.32668 1.8792 6.71931 1.66421C7.11194 1.44923 7.55237 1.33655 8.00001 1.33655C8.44764 1.33655 8.88807 1.44923 9.28071 1.66421C9.67334 1.8792 10.0055 2.18956 10.2467 2.56669C10.6855 2.46804 11.1421 2.48196 11.574 2.60717C12.006 2.73237 12.3992 2.96478 12.7172 3.28279C13.0352 3.6008 13.2677 3.99407 13.3929 4.42603C13.5181 4.85798 13.532 5.31458 13.4333 5.75336C13.8105 5.9945 14.1208 6.32669 14.3358 6.71932C14.5508 7.11196 14.6665 7.55239 14.6665 8.00002C14.6665 8.44766 14.5508 8.88809 14.3358 9.28072C14.1208 9.67336 13.8105 10.0056 13.4333 10.2467C13.5316 10.6848 13.5176 11.1406 13.3927 11.5719C13.2678 12.0032 13.036 12.3959 12.7189 12.7137C12.4017 13.0315 12.0094 13.2641 11.5784 13.3899C11.1474 13.5157 10.6917 13.5307 10.2533 13.4334C10.0125 13.8119 9.68006 14.1236 9.28676 14.3396C8.89346 14.5555 8.45202 14.6687 8.00334 14.6687C7.55466 14.6687 7.11322 14.5555 6.71992 14.3396C6.32662 14.1236 5.99417 13.8119 5.75334 13.4334C5.31523 13.5316 4.85941 13.5176 4.42814 13.3927C3.99688 13.2678 3.60413 13.036 3.28632 12.7189C2.9685 12.4017 2.73591 12.0095 2.61011 11.5785C2.48431 11.1475 2.46937 10.6917 2.56667 10.2534C2.18664 10.0129 1.87362 9.68014 1.65671 9.28617C1.4398 8.8922 1.32605 8.44976 1.32605 8.00002C1.32605 7.55029 1.4398 7.10785 1.65671 6.71388C1.87362 6.31991 2.18664 5.9872 2.56667 5.74669Z"
                        class="stroke-current"
                        stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                    <path d="M10.6667 5.33337H6.66668C6.31305 5.33337 5.97392 5.47385 5.72387 5.7239C5.47382 5.97395 5.33334 6.31309 5.33334 6.66671C5.33334 7.02033 5.47382 7.35947 5.72387 7.60952C5.97392 7.85956 6.31305 8.00004 6.66668 8.00004H9.33334C9.68697 8.00004 10.0261 8.14052 10.2762 8.39057C10.5262 8.64061 10.6667 8.97975 10.6667 9.33337C10.6667 9.687 10.5262 10.0261 10.2762 10.2762C10.0261 10.5262 9.68697 10.6667 9.33334 10.6667H5.33334"
                        class="stroke-current"
                        stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                    <path d="M8 12V4"
                        class="stroke-current"
                        stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                </g>
                <defs>
                    <clipPath id="clip0_45_730">
                        <rect width="16" height="16" fill="white" />
                    </clipPath>
                </defs>
            </svg>
            <span class="text-[14px] font-medium leading-[18px]">Payments</span>
        </a>

        <a href="#" class="w-[229px] h-[34px] mx-auto flex items-center justify-between px-[12px] py-[8px] rounded-[8px] transition-all duration-200 group hover:bg-white dark:hover:bg-[#262626] text-[#0D0D0D] dark:text-[#A3A3A3] dark:hover:text-white">

            <div class="flex items-center gap-[12px]">
                <svg width="16" height="16" viewBox="12 9 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <g class="stroke-current" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M21.3333 21V13C21.3333 12.6463 21.1929 12.3072 20.9428 12.0572C20.6928 11.8071 20.3536 11.6666 20 11.6666H14.6667C14.3131 11.6666 13.9739 11.8071 13.7239 12.0572C13.4738 12.3072 13.3333 12.6463 13.3333 13V20.3333C13.3333 20.5101 13.4036 20.6797 13.5286 20.8047C13.6536 20.9297 13.8232 20.9297 14 21H15.3333" />
                        <path d="M22 21H18M24.6667 21H26C26.1768 21 26.3464 20.9298 26.4714 20.8048C26.5964 20.6798 26.6667 20.5102 26.6667 20.3334V17.9C26.6664 17.7487 26.6147 17.602 26.52 17.484L24.2 14.584C24.1377 14.506 24.0586 14.4429 23.9685 14.3995C23.8785 14.3561 23.7799 14.3335 23.68 14.3334H21.3333" />
                        <circle cx="23.3333" cy="21" r="1.3333" />
                        <circle cx="16.6667" cy="21" r="1.3333" />
                    </g>
                </svg>
                <span class="text-[14px] font-medium leading-[18px]">Shipping</span>
            </div>

            <span class="bg-white dark:bg-[#262626] border border-[#E5E5E5] dark:border-[#333] px-[6px] py-[1px] rounded text-[10px] font-bold shadow-sm transition-colors duration-300">
                10%
            </span>
        </a>
        <a href="#" class="w-[229px] h-[34px] mx-auto flex items-center gap-[12px] px-[12px] py-[8px]text-[#666666] dark:text-[#A3A3A3] hover:bg-white dark:hover:bg-[#262626] hover:text-[#0D0D0D] dark:hover:text-white rounded-[8px] transition-all group">
            <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                <g clip-path="url(#clip0_45_768)">
                    <path d="M14.6667 8.00004H13.0133C12.722 7.99942 12.4384 8.09424 12.2061 8.27002C11.9737 8.44579 11.8053 8.69284 11.7267 8.97337L10.16 14.5467C10.1499 14.5813 10.1289 14.6117 10.1 14.6334C10.0712 14.655 10.0361 14.6667 10 14.6667C9.96395 14.6667 9.92886 14.655 9.90001 14.6334C9.87116 14.6117 9.85011 14.5813 9.84001 14.5467L6.16001 1.45337C6.14991 1.41875 6.12886 1.38834 6.10001 1.36671C6.07116 1.34507 6.03607 1.33337 6.00001 1.33337C5.96395 1.33337 5.92886 1.34507 5.90001 1.36671C5.87116 1.38834 5.85011 1.41875 5.84001 1.45337L4.27334 7.02671C4.19499 7.30614 4.0276 7.55238 3.79659 7.72805C3.56557 7.90371 3.28356 7.99921 2.99334 8.00004H1.33334"
                        class="stroke-current"
                        stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                </g>
                <defs>
                    <clipPath id="clip0_45_768">
                        <rect width="16" height="16" fill="white" />
                    </clipPath>
                </defs>
            </svg>
            <span class="text-[14px] font-medium leading-[18px]">Activity Log</span>
        </a>

        <a href="#" class="w-[229px] h-[34px] mx-auto flex items-center gap-[12px] px-[12px] py-[8px]text-[#666666] dark:text-[#A3A3A3] hover:bg-white dark:hover:bg-[#262626] hover:text-[#0D0D0D] dark:hover:text-white rounded-[8px] transition-all group">

            <div class="flex items-center gap-[12px]">
                <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <g clip-path="url(#clip0_45_778)">
                        <path d="M8.00001 14.6667C11.6819 14.6667 14.6667 11.6819 14.6667 8.00004C14.6667 4.31814 11.6819 1.33337 8.00001 1.33337C4.31811 1.33337 1.33334 4.31814 1.33334 8.00004C1.33334 11.6819 4.31811 14.6667 8.00001 14.6667Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                        <path d="M6.06 6.00001C6.21673 5.55446 6.5261 5.17875 6.9333 4.93944C7.3405 4.70012 7.81926 4.61264 8.28478 4.69249C8.7503 4.77234 9.17254 5.01436 9.47672 5.3757C9.78089 5.73703 9.94737 6.19436 9.94666 6.66668C9.94666 8.00001 7.94666 8.66668 7.94666 8.66668" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                        <path d="M8 11.3334H8.00667" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                    </g>
                    <defs>
                        <clipPath id="clip0_45_778">
                            <rect width="16" height="16" fill="white" />
                        </clipPath>
                    </defs>
                </svg>
                <span class="text-[14px] font-medium">Help Center</span>
            </div>
        </a>
    </div>

    <div class="px-[16px] py-[16px] border-t border-[#E5E5E5] dark:border-[#333] bg-[#F2F2F2] dark:bg-[#1A1A1A]">
        <a href="#" class="w-[229px] h-[34px] mx-auto flex items-center gap-[12px] px-[12px] py-[8px] rounded-[8px] transition-all duration-200 group hover:bg-white dark:hover:bg-[#262626] text-[#0D0D0D] dark:text-[#A3A3A3] dark:hover:text-white">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" class="transition-colors">
                <path d="M12 15a3 3 0 100-6 3 3 0 000 6z" />
                <path d="M19.4 15a1.65 1.65 0 00.33 1.82l.06.06a2 2 0 010 2.83 2 2 0 01-2.83 0l-.06-.06a1.65 1.65 0 00-1.82-.33 1.65 1.65 0 00-1 1.51V21a2 2 0 01-2 2 2 2 0 01-2-2v-.09A1.65 1.65 0 009 19.4a1.65 1.65 0 00-1.82.33l-.06.06a2 2 0 01-2.83 0 2 2 0 010-2.83l.06-.06a1.65 1.65 0 00.33-1.82 1.65 1.65 0 00-1.51-1H3a2 2 0 01-2-2 2 2 0 012-2h.09A1.65 1.65 0 004.6 9a1.65 1.65 0 00-.33-1.82l-.06-.06a2 2 0 010-2.83 2 2 0 012.83 0l.06.06a1.65 1.65 0 001.82.33H9a1.65 1.65 0 001-1.51V3a2 2 0 012-2 2 2 0 012 2v.09a1.65 1.65 0 001 1.51 1.65 1.65 0 001.82-.33l.06-.06a2 2 0 012.83 0 2 2 0 010 2.83l-.06.06a1.65 1.65 0 00-.33 1.82V9a1.65 1.65 0 001.51 1H21a2 2 0 012 2 2 2 0 01-2 2h-.09a1.65 1.65 0 00-1.51 1z" />
            </svg>
            <span class="text-[14px] font-medium">Settings</span>
        </a>
    </div>

</aside>