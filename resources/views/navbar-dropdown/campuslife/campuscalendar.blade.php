@extends('layouts.breadcrumbs')

@section('title', 'Campus Calendar')

@section('breadcrumbs')
<a href="/" class="hover:text-blue-600">🏠 Home</a>
    <span class="px-[1px]">></span>
    <span class="text-gray-800">Campus Life</span>
    <span class="px-[1px]">></span>
    <span class="text-gray-800 font-semibold">Campus Calendar</span>
@endsection

@section('content')
    <div class="bg-white min-h-screen pb-16 sm:pb-24 lg:pb-32">
        <x-sub-page-header title="Campus Calendar" />

        <div class="w-full max-w-6xl mx-auto py-6 sm:py-8 lg:py-12 px-4 sm:px-6">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-4 sm:gap-6">
                {{-- Left Sidebar - Today's Date and Events (NOW INTERACTIVE!) --}}
                <div class="lg:col-span-3">
                    {{-- Today Section --}}
                    <div class="bg-black text-white p-3 sm:p-4 transition-all duration-300 hover:bg-gray-900 text-center">
                        <div class="text-xs font-poppins text-gray-400 mb-1">Today</div>
                        <div id="todayDayName" class="text-sm sm:text-base font-poppins">Wednesday</div>
                    </div>

                    {{-- Large Date Display - Clickable to jump to today --}}
                    <div id="todayDateDisplay" class="bg-[#9C9C9C] text-white py-8 sm:py-10 px-6 sm:px-8 text-center cursor-pointer transition-all duration-300 hover:bg-[#8C8C8C] hover:shadow-lg group relative overflow-hidden" onclick="jumpToToday()">
                        <div class="absolute inset-0 bg-gradient-to-br from-white/10 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                        <div class="relative z-10">
                            <div id="todayDate" class="text-6xl sm:text-7xl md:text-8xl font-bold font-poppins leading-none transform transition-transform duration-300 group-hover:scale-105">28</div>
                            <div id="todayMonthYear" class="text-xs sm:text-sm font-poppins mt-2 sm:mt-3">January 2026</div>
                            <div class="text-[10px] sm:text-xs font-poppins text-gray-300 mt-2 opacity-0 group-hover:opacity-100 transition-opacity duration-200">
                                ← Click to jump to today
                            </div>
                        </div>
                    </div>

                    {{-- Events List - Shows today's events dynamically --}}
                    <div class="bg-[#D8D8D8] p-3 min-h-[250px] sm:min-h-[375px]">
                        <h3 class="font-poppins font-normal text-black text-sm sm:text-base mb-3">Events</h3>
                        <div id="todayEventsList" class="bg-[#AFADAD] rounded-sm p-2 sm:p-3 space-y-2">
                            {{-- Events will be dynamically populated --}}
                            <div class="text-xs sm:text-sm font-poppins text-gray-600 text-center py-6 sm:py-8">
                                No events today
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Right Section - Calendar --}}
                <div class="lg:col-span-9">
                    {{-- Calendar Header --}}
                    <div class="bg-[#5C5C5C] text-white mb-2 px-3 sm:px-4 md:px-6 py-3 sm:py-4 md:py-5">
                        <div class="flex items-center gap-3 sm:gap-4 md:gap-8">
                            <h2 id="monthYear" class="font-judson text-xl sm:text-2xl md:text-3xl font-normal tracking-wider uppercase flex-1"></h2>
                            <button id="prevMonth" class="hover:opacity-70 transition-opacity text-2xl sm:text-3xl font-light p-1">
                                &#60;
                            </button>
                            <button id="nextMonth" class="hover:opacity-70 transition-opacity text-2xl sm:text-3xl font-light p-1">
                                &#62;
                            </button>
                        </div>
                    </div>

                    {{-- Calendar Grid --}}
                    <div class="bg-white border-2 border-[#5C5C5C] overflow-hidden">
                        {{-- Day Headers --}}
                        <div class="grid grid-cols-7 bg-[#5C5C5C] text-white">
                            <div class="p-1.5 sm:p-2 md:p-3 text-center font-poppins text-[10px] sm:text-xs md:text-sm font-normal border-r border-gray-500">Sun</div>
                            <div class="p-1.5 sm:p-2 md:p-3 text-center font-poppins text-[10px] sm:text-xs md:text-sm font-normal border-r border-gray-500">Mon</div>
                            <div class="p-1.5 sm:p-2 md:p-3 text-center font-poppins text-[10px] sm:text-xs md:text-sm font-normal border-r border-gray-500">Tue</div>
                            <div class="p-1.5 sm:p-2 md:p-3 text-center font-poppins text-[10px] sm:text-xs md:text-sm font-normal border-r border-gray-500">Wed</div>
                            <div class="p-1.5 sm:p-2 md:p-3 text-center font-poppins text-[10px] sm:text-xs md:text-sm font-normal border-r border-gray-500">Thu</div>
                            <div class="p-1.5 sm:p-2 md:p-3 text-center font-poppins text-[10px] sm:text-xs md:text-sm font-normal border-r border-gray-500">Fri</div>
                            <div class="p-1.5 sm:p-2 md:p-3 text-center font-poppins text-[10px] sm:text-xs md:text-sm font-normal">Sat</div>
                        </div>

                        {{-- Calendar Days Container --}}
                        <div id="calendarDays" class="grid grid-cols-7">
                            {{-- Days will be generated dynamically by JavaScript --}}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Event Details Popup Card --}}
    <div id="eventModal" class="hidden fixed z-50" style="pointer-events: none;">
        <div class="bg-white rounded-lg shadow-2xl max-w-[90vw] sm:max-w-sm w-full relative border-2 border-gray-300 transform transition-all duration-300 scale-95 opacity-0" style="pointer-events: auto;" id="modalCard">
            {{-- Close Button --}}
            <button onclick="closeEventModal()" class="absolute -top-2 -right-2 bg-gray-200 hover:bg-gray-300 text-gray-600 rounded-full p-1 shadow-md transition-all duration-200 hover:scale-110 z-10">
                <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>

            {{-- Modal Content --}}
            <div id="modalContent" class="p-4 sm:p-6">
                {{-- Content will be dynamically inserted here --}}
            </div>
        </div>
    </div>

    <script>
        // Sample event data - format: 'YYYY-M-D': [events]
        const events = {
            '2026-1-1': [
                {
                    title: 'New Year\'s Day',
                    date: 'January 1, 2026',
                    time: 'All Day',
                    location: '',
                    type: 'holiday'
                }
            ],
            '2026-1-15': [
                {
                    title: 'Trail Blazing Event',
                    date: 'January 15, 2026',
                    time: '8:00 AM',
                    location: 'Main Campus',
                    type: 'event'
                }
            ],
            '2026-1-28': [
                {
                    title: 'ABM HE WEEK II Day 3',
                    date: 'January 28, 2026',
                    time: '9:00 AM - 5:00 PM',
                    location: 'New Gymnasium',
                    type: 'event'
                }
            ]
        };

const todayInit = new Date();
let currentMonth = todayInit.getMonth(); // Current month (0-indexed)
let currentYear = todayInit.getFullYear(); // Current year

        // Month names
        const monthNames = [
            'January', 'February', 'March', 'April', 'May', 'June',
            'July', 'August', 'September', 'October', 'November', 'December'
        ];

        // Day names
        const dayNames = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];

        // Update sidebar with today's information
        function updateSidebar() {
            const today = new Date();
            const todayKey = `${today.getFullYear()}-${today.getMonth() + 1}-${today.getDate()}`;
            const todayEvents = events[todayKey] || [];

            // Update day name
            document.getElementById('todayDayName').textContent = dayNames[today.getDay()];

            // Update date
            document.getElementById('todayDate').textContent = today.getDate();
            document.getElementById('todayMonthYear').textContent = `${monthNames[today.getMonth()]} ${today.getFullYear()}`;

            // Update events list
            const eventsList = document.getElementById('todayEventsList');
            if (todayEvents.length === 0) {
                eventsList.innerHTML = `
                    <div class="text-xs sm:text-sm font-poppins text-gray-500 text-center py-8 sm:py-12">
                        <svg class="w-10 h-10 sm:w-12 sm:h-12 mx-auto mb-2 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                        No events today
                    </div>
                `;
            } else {
                eventsList.innerHTML = todayEvents.map((event, index) => {
                    return `
                        <div class="flex items-start space-x-2 sm:space-x-3 cursor-pointer group hover:bg-gray-50 p-2 sm:p-3 rounded transition-all duration-200"
                             onclick="showEventDetails('${todayKey}', ${index}, event)">
                            <div class="w-10 h-10 sm:w-12 sm:h-12 bg-gray-200 rounded-full flex-shrink-0 flex items-center justify-center group-hover:bg-gray-300 transition-colors duration-200">
                            </div>
                            <div class="flex-1 min-w-0">
                                <div class="font-poppins text-xs sm:text-sm font-medium text-black group-hover:text-gray-900 truncate">${event.title}</div>
                                ${event.location ? `<div class="font-poppins text-[10px] sm:text-xs text-gray-600 mt-0.5">${event.location}</div>` : ''}
                            </div>
                        </div>
                    `;
                }).join('');
            }
        }

        // Jump to today's date in the calendar
        function jumpToToday() {
            const today = new Date();
            currentMonth = today.getMonth();
            currentYear = today.getFullYear();
            generateCalendar(currentMonth, currentYear);

            // Add pulse animation to today's date
            setTimeout(() => {
                const todayDateKey = `${today.getFullYear()}-${today.getMonth() + 1}-${today.getDate()}`;
                const todayCell = document.querySelector(`[data-date="${todayDateKey}"]`);
                if (todayCell) {
                    todayCell.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    todayCell.classList.add('animate-pulse');
                    setTimeout(() => todayCell.classList.remove('animate-pulse'), 2000);
                }
            }, 100);
        }

        // Show event details in modal
        function showEventDetails(dateKey, eventIndex, clickEvent) {
            clickEvent.stopPropagation();
            const eventData = events[dateKey][eventIndex];
            const dateObj = new Date(dateKey);
            openEventModal(dateObj.getDate(), [eventData], clickEvent);
        }

        // Generate calendar
        function generateCalendar(month, year) {
            const firstDay = new Date(year, month, 1).getDay();
            const daysInMonth = new Date(year, month + 1, 0).getDate();
            const today = new Date();

            // Update month/year display
            document.getElementById('monthYear').textContent = `${monthNames[month].toUpperCase()} ${year}`;

            const calendarDays = document.getElementById('calendarDays');
            calendarDays.innerHTML = '';

            // Calculate total cells needed (must be multiple of 7)
            const totalCells = Math.ceil((firstDay + daysInMonth) / 7) * 7;

            // Create calendar cells
            for (let i = 0; i < totalCells; i++) {
                const dayNumber = i - firstDay + 1;
                const isValidDay = dayNumber > 0 && dayNumber <= daysInMonth;

                const dayCell = document.createElement('div');

                if (isValidDay) {
                    const dateKey = `${year}-${month + 1}-${dayNumber}`;
                    const dayEvents = events[dateKey] || [];
                    const isToday = today.getDate() === dayNumber &&
                                   today.getMonth() === month &&
                                   today.getFullYear() === year;

                    // Determine background color
                    let bgColor = 'bg-white';
                    if (isToday) {
                        bgColor = 'bg-green-300';
                    }

                    dayCell.className = `min-h-[70px] sm:min-h-[90px] md:min-h-[110px] border-gray-400 p-1.5 sm:p-2 md:p-3 ${bgColor} cursor-pointer hover:bg-gray-50 transition-all duration-300 ${i % 7 !== 6 ? 'border-r' : ''}`;
                    dayCell.setAttribute('data-date', dateKey);

                    dayCell.innerHTML = `
                        <div class="relative">
                            <div class="font-poppins font-normal text-sm sm:text-lg md:text-xl text-gray-900 mb-1 sm:mb-2 text-center transition-transform duration-300 hover:scale-110">${dayNumber}</div>
                            ${isToday ? `
                                <div class="absolute -top-1 left-1/2 transform -translate-x-1/2 -translate-y-full">
                                    <span class="bg-black text-white text-[8px] sm:text-[9px] font-poppins font-semibold px-1.5 sm:px-2 py-0.5 rounded-full shadow-md animate-pulse">TODAY</span>
                                </div>
                            ` : ''}
                        </div>
                        <div class="space-y-0.5 sm:space-y-1">
                            ${dayEvents.map(event => {
                                const badgeColor = event.type === 'holiday' ? 'bg-yellow-300' : 'bg-green-400';
                                const badgeText = event.type === 'holiday' ? 'Holiday' : 'Event';
                                return `<div class="${badgeColor} text-[9px] sm:text-[10px] md:text-[11px] font-poppins px-1 sm:px-1.5 md:px-2 py-0.5 sm:py-1 rounded text-black hover:scale-105 transition-transform duration-200 truncate">• ${badgeText}</div>`;
                            }).join('')}
                        </div>
                    `;

                    // Add click event
                    if (dayEvents.length > 0) {
                        dayCell.addEventListener('click', function(event) {
                            event.stopPropagation();
                            openEventModal(dayNumber, dayEvents, event);
                        });
                    }
                } else {
                    // Empty cell
                    dayCell.className = `min-h-[70px] sm:min-h-[90px] md:min-h-[110px] border-gray-400 p-1.5 sm:p-2 md:p-3 bg-white ${i % 7 !== 6 ? 'border-r' : ''}`;
                }

                // Add bottom border to all rows except the last
                if (i < totalCells - 7) {
                    dayCell.classList.add('border-b');
                }

                calendarDays.appendChild(dayCell);
            }
        }

        // Open modal with event details positioned near the clicked day
        function openEventModal(day, events, clickEvent) {
            const modal = document.getElementById('eventModal');
            const modalCard = document.getElementById('modalCard');
            const modalContent = document.getElementById('modalContent');

            let contentHTML = `<div class="mb-3 sm:mb-4">
                <div class="text-3xl sm:text-4xl font-bold font-poppins text-gray-800 mb-1">${day}</div>
            </div>`;

            events.forEach(event => {
                const badgeColor = event.type === 'holiday' ? 'bg-red-500' : 'bg-green-500';
                const badgeText = event.type === 'holiday' ? 'Holiday' : 'Event';

                contentHTML += `
                    <div class="mb-3 sm:mb-4 pb-3 sm:pb-4 border-b border-gray-200 last:border-b-0 last:pb-0 last:mb-0">
                        <div class="flex items-start justify-between mb-2">
                            <h3 class="font-poppins font-semibold text-gray-800 text-sm sm:text-base">${event.title}</h3>
                            <span class="${badgeColor} text-white text-[10px] sm:text-xs font-poppins px-1.5 sm:px-2 py-0.5 sm:py-1 rounded flex-shrink-0 ml-2">${badgeText}</span>
                        </div>
                        <div class="space-y-1 text-xs sm:text-sm text-gray-600 font-poppins">
                            <div class="flex items-center">
                                <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4 mr-2 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                                ${event.date}
                            </div>
                            <div class="flex items-center">
                                <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4 mr-2 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                ${event.time}
                            </div>
                            ${event.location ? `
                                <div class="flex items-center">
                                    <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4 mr-2 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    </svg>
                                    ${event.location}
                                </div>
                            ` : ''}
                        </div>
                    </div>
                `;
            });

            // Add Google Calendar button
            contentHTML += `
                <div class="mt-3 sm:mt-4">
                    <button class="w-full bg-yellow-400 hover:bg-yellow-500 text-gray-800 font-poppins font-semibold py-2 px-3 sm:px-4 rounded flex items-center justify-center transition-all duration-300 hover:shadow-lg text-xs sm:text-sm">
                        <svg class="w-4 h-4 sm:w-5 sm:h-5 mr-2" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 0C5.372 0 0 5.373 0 12s5.372 12 12 12c6.627 0 12-5.373 12-12S18.627 0 12 0zm.14 19.018c-3.868 0-7-3.14-7-7.018s3.132-7.018 7-7.018c1.89 0 3.47.697 4.682 1.829l-1.974 1.978v-.004c-.735-.702-1.667-1.062-2.708-1.062-2.31 0-4.187 1.956-4.187 4.273 0 2.315 1.877 4.277 4.187 4.277 2.096 0 3.522-1.202 3.816-2.852H12.14v-2.737h6.585c.088.47.135.96.135 1.474 0 4.01-2.677 6.86-6.72 6.86z"/>
                        </svg>
                        Add to Google Calendar
                    </button>
                </div>
            `;

            modalContent.innerHTML = contentHTML;

            // Position the modal - mobile friendly
            const isMobile = window.innerWidth < 640;
            
            if (isMobile) {
                // Center modal on mobile
                modal.style.left = '50%';
                modal.style.top = '50%';
                modal.style.transform = 'translate(-50%, -50%)';
            } else {
                // Position near clicked element on desktop
                const rect = clickEvent.currentTarget.getBoundingClientRect();
                const modalWidth = 384;
                const modalHeight = modalCard.offsetHeight || 400;

                let left = rect.right + 10;
                let top = rect.top;

                if (left + modalWidth > window.innerWidth - 20) {
                    left = rect.left - modalWidth - 10;
                }

                if (top + modalHeight > window.innerHeight - 20) {
                    top = window.innerHeight - modalHeight - 20;
                }

                if (top < 20) {
                    top = 20;
                }

                modal.style.left = left + 'px';
                modal.style.top = top + 'px';
                modal.style.transform = 'none';
            }

            modal.classList.remove('hidden');

            // Trigger animation
            setTimeout(() => {
                modalCard.classList.remove('scale-95', 'opacity-0');
                modalCard.classList.add('scale-100', 'opacity-100');
            }, 10);
        }

        // Close modal
        function closeEventModal() {
            const modal = document.getElementById('eventModal');
            const modalCard = document.getElementById('modalCard');

            modalCard.classList.remove('scale-100', 'opacity-100');
            modalCard.classList.add('scale-95', 'opacity-0');

            setTimeout(() => {
                modal.classList.add('hidden');
            }, 300);
        }

        // Close modal when clicking outside
        document.addEventListener('click', function(event) {
            const modal = document.getElementById('eventModal');
            const modalContent = modal.querySelector('#modalCard');

            if (!modal.classList.contains('hidden') &&
                !modalContent.contains(event.target) &&
                !event.target.closest('[data-date]')) {
                closeEventModal();
            }
        });

        // Calendar navigation functionality
        document.addEventListener('DOMContentLoaded', function() {
            // Initialize sidebar
            updateSidebar();

            // Generate initial calendar
            generateCalendar(currentMonth, currentYear);

            // Previous month button
            document.getElementById('prevMonth').addEventListener('click', function() {
                currentMonth--;
                if (currentMonth < 0) {
                    currentMonth = 11;
                    currentYear--;
                }
                generateCalendar(currentMonth, currentYear);
            });

            // Next month button
            document.getElementById('nextMonth').addEventListener('click', function() {
                currentMonth++;
                if (currentMonth > 11) {
                    currentMonth = 0;
                    currentYear++;
                }
                generateCalendar(currentMonth, currentYear);
            });
        });
    </script>

    <style>
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .animate-fadeIn {
            animation: fadeIn 0.5s ease-out forwards;
            opacity: 0;
        }
    </style>

@endsection