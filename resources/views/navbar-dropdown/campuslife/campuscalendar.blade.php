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
    <div class="bg-white cal-page-root">
        <x-sub-page-header title="Campus Calendar" />

        <div class="cal-page-body">
            <div class="calendar-wrapper">

                {{-- Left Sidebar --}}
                <div class="sidebar">
                    {{-- Today Label --}}
                    <div class="today-label">
                        <div class="today-text">Today</div>
                        <div id="todayDayName" class="today-dayname">Monday</div>
                    </div>

                    {{-- Large Date Display --}}
                    <div id="todayDateDisplay" class="date-display" onclick="jumpToToday()">
                        <div class="date-display-inner">
                            <div id="todayDate" class="date-number">23</div>
                            <div id="todayMonthYear" class="date-monthyear">February 2026</div>
                            <div class="date-hint">↩ Jump to today</div>
                        </div>
                    </div>

                    {{-- Events Panel --}}
                    <div class="events-panel">
                        <div class="events-panel-title">Events</div>
                        <div id="todayEventsList" class="events-list">
                            <div class="no-events">
                                <svg width="32" height="32" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                                <span>No events today</span>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Right Calendar --}}
                <div class="calendar-panel">
                    {{-- Calendar Header --}}
                    <div class="cal-header">
                        <h2 id="monthYear" class="cal-month-title"></h2>
                        <div class="cal-nav">
                            <button id="prevMonth" class="cal-nav-btn">&#8249;</button>
                            <button id="nextMonth" class="cal-nav-btn">&#8250;</button>
                        </div>
                    </div>

                    {{-- Day Headers --}}
                    <div class="cal-day-headers">
                        <div>Sun</div>
                        <div>Mon</div>
                        <div>Tue</div>
                        <div>Wed</div>
                        <div>Thu</div>
                        <div>Fri</div>
                        <div>Sat</div>
                    </div>

                    {{-- Calendar Days --}}
                    <div id="calendarDays" class="cal-days-grid"></div>
                </div>

            </div>{{-- calendar-wrapper --}}
        </div>{{-- cal-page-body --}}
    </div>{{-- cal-page-root --}}

    {{-- Event Modal --}}
    <div id="eventModal" class="modal-overlay hidden" onclick="closeEventModalOutside(event)">
        <div id="modalCard" class="modal-card">
            <button onclick="closeEventModal()" class="modal-close">
                <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
            <div id="modalContent"></div>
        </div>
    </div>

    <script>
        const events = {
            '2026-1-1': [{ title: "New Year's Day", date: 'January 1, 2026', time: 'All Day', location: '', type: 'holiday' }],
            '2026-1-15': [{ title: 'Trail Blazing Event', date: 'January 15, 2026', time: '8:00 AM', location: 'Main Campus', type: 'event' }],
            '2026-1-28': [{ title: 'ABM HE WEEK II Day 3', date: 'January 28, 2026', time: '9:00 AM - 5:00 PM', location: 'New Gymnasium', type: 'event' }],
            '2026-2-14': [{ title: "Valentine's Day", date: 'February 14, 2026', time: 'All Day', location: '', type: 'holiday' }],
        };

        const todayInit = new Date();
        let currentMonth = todayInit.getMonth();
        let currentYear = todayInit.getFullYear();

        const monthNames = ['January','February','March','April','May','June','July','August','September','October','November','December'];
        const dayNames = ['Sunday','Monday','Tuesday','Wednesday','Thursday','Friday','Saturday'];

        function updateSidebar() {
            const today = new Date();
            const key = `${today.getFullYear()}-${today.getMonth()+1}-${today.getDate()}`;
            const todayEvents = events[key] || [];

            document.getElementById('todayDayName').textContent = dayNames[today.getDay()];
            document.getElementById('todayDate').textContent = today.getDate();
            document.getElementById('todayMonthYear').textContent = `${monthNames[today.getMonth()]} ${today.getFullYear()}`;

            const list = document.getElementById('todayEventsList');
            if (todayEvents.length === 0) {
                list.innerHTML = `<div class="no-events"><svg width="32" height="32" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg><span>No events today</span></div>`;
            } else {
                list.innerHTML = todayEvents.map((ev, i) => `
                    <div class="event-item" onclick="showEventDetails('${key}',${i},event)">
                        <div class="event-dot ${ev.type === 'holiday' ? 'dot-holiday' : 'dot-event'}"></div>
                        <div class="event-info">
                            <div class="event-title">${ev.title}</div>
                            ${ev.location ? `<div class="event-loc">${ev.location}</div>` : ''}
                        </div>
                    </div>`).join('');
            }
        }

        function jumpToToday() {
            const today = new Date();
            currentMonth = today.getMonth();
            currentYear = today.getFullYear();
            generateCalendar(currentMonth, currentYear);
            setTimeout(() => {
                const key = `${today.getFullYear()}-${today.getMonth()+1}-${today.getDate()}`;
                const cell = document.querySelector(`[data-date="${key}"]`);
                if (cell) { cell.scrollIntoView({behavior:'smooth',block:'center'}); }
            }, 100);
        }

        function showEventDetails(dateKey, idx, e) {
            e.stopPropagation();
            openEventModal(new Date(dateKey).getDate(), [events[dateKey][idx]], e);
        }

        function generateCalendar(month, year) {
            const firstDay = new Date(year, month, 1).getDay();
            const daysInMonth = new Date(year, month+1, 0).getDate();
            const today = new Date();

            document.getElementById('monthYear').textContent = `${monthNames[month]} ${year}`;

            const grid = document.getElementById('calendarDays');
            grid.innerHTML = '';

            const totalCells = Math.ceil((firstDay + daysInMonth) / 7) * 7;

            for (let i = 0; i < totalCells; i++) {
                const dayNum = i - firstDay + 1;
                const isValid = dayNum > 0 && dayNum <= daysInMonth;
                const cell = document.createElement('div');

                if (isValid) {
                    const key = `${year}-${month+1}-${dayNum}`;
                    const dayEvents = events[key] || [];
                    const isToday = today.getDate() === dayNum && today.getMonth() === month && today.getFullYear() === year;

                    cell.className = `cal-day${isToday ? ' cal-today' : ''}${dayEvents.length > 0 ? ' has-events' : ''}`;
                    cell.setAttribute('data-date', key);

                    cell.innerHTML = `
                        <div class="day-number-wrap">
                            <span class="day-number${isToday ? ' day-today-circle' : ''}">${dayNum}</span>
                        </div>
                        <div class="day-badges">
                            ${dayEvents.map(ev => `<div class="day-badge ${ev.type === 'holiday' ? 'badge-holiday' : 'badge-event'}">${ev.type === 'holiday' ? 'Holiday' : 'Event'}</div>`).join('')}
                        </div>
                    `;

                    if (dayEvents.length > 0) {
                        cell.addEventListener('click', function(e) {
                            e.stopPropagation();
                            openEventModal(dayNum, dayEvents, e);
                        });
                    }
                } else {
                    cell.className = 'cal-day cal-empty';
                }

                grid.appendChild(cell);
            }
        }

        function openEventModal(day, evList, clickEvent) {
            const modal = document.getElementById('eventModal');
            const card = document.getElementById('modalCard');
            const content = document.getElementById('modalContent');

            let html = `<div class="modal-day">${day}</div>`;
            evList.forEach(ev => {
                html += `
                <div class="modal-event">
                    <div class="modal-event-header">
                        <span class="modal-event-title">${ev.title}</span>
                        <span class="modal-badge ${ev.type === 'holiday' ? 'modal-badge-holiday' : 'modal-badge-event'}">${ev.type === 'holiday' ? 'Holiday' : 'Event'}</span>
                    </div>
                    <div class="modal-meta">
                        <div class="modal-meta-row">
                            <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            ${ev.date}
                        </div>
                        <div class="modal-meta-row">
                            <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            ${ev.time}
                        </div>
                        ${ev.location ? `<div class="modal-meta-row"><svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>${ev.location}</div>` : ''}
                    </div>
                </div>`;
            });
            html += `<button class="modal-gcal-btn">+ Add to Google Calendar</button>`;
            content.innerHTML = html;

            modal.classList.remove('hidden');
            modal.classList.add('visible');
            setTimeout(() => card.classList.add('modal-card-visible'), 10);
        }

        function closeEventModal() {
            const modal = document.getElementById('eventModal');
            const card = document.getElementById('modalCard');
            card.classList.remove('modal-card-visible');
            setTimeout(() => { modal.classList.remove('visible'); modal.classList.add('hidden'); }, 250);
        }

        function closeEventModalOutside(e) {
            if (e.target === document.getElementById('eventModal')) closeEventModal();
        }

        document.addEventListener('DOMContentLoaded', function() {
            updateSidebar();
            generateCalendar(currentMonth, currentYear);
            document.getElementById('prevMonth').addEventListener('click', () => {
                currentMonth--; if (currentMonth < 0) { currentMonth = 11; currentYear--; }
                generateCalendar(currentMonth, currentYear);
            });
            document.getElementById('nextMonth').addEventListener('click', () => {
                currentMonth++; if (currentMonth > 11) { currentMonth = 0; currentYear++; }
                generateCalendar(currentMonth, currentYear);
            });
        });
    </script>

    <style>
        /* ── CSS Variables ─────────────────────────────────────────── */
        :root {
            --navy-dark: #0f2044;
            --navy-mid:  #1a3260;
            --navy-light: #22408a;
            --navy-border: #2a4e9e;
            --sidebar-bg: #0f2044;
            --cal-header-bg: #1e3a6e;
            --cal-header-day-bg: #0f1a30;
            --today-circle: #3b6fd4;
            --today-cell-bg: #e8effa;
            --accent-event: #4caf8a;
            --accent-holiday: #f0b429;
            --text-white: #ffffff;
            --text-muted: #a0b4d6;
            --cell-border: #d6e0f0;
            --font-main: 'Poppins', sans-serif;

            /* Fluid sidebar width: scales 150px → 240px across viewport widths */
            --sidebar-w: clamp(150px, 18%, 240px);

            /* Fluid cell height: scales with viewport height */
            --cell-h: clamp(56px, 7.5vh, 115px);

            /* Fluid cell padding */
            --cell-pad: clamp(4px, 0.6vw, 10px);
        }

        /* ── Full-height page layout ──────────────────────────────── */
        .cal-page-root {
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }
        .cal-page-body {
            flex: 1;
            display: flex;
            flex-direction: column;
            width: 100%;
            max-width: 1400px;
            margin: 0 auto;
            padding: clamp(16px, 2.5vh, 40px) clamp(12px, 2vw, 40px);
            box-sizing: border-box;
        }

        /* ── Calendar Wrapper ─────────────────────────────────────── */
        .calendar-wrapper {
            display: flex;
            flex: 1;          /* grow to fill cal-page-body */
            width: 100%;
            border-radius: clamp(6px, 1vw, 14px);
            overflow: hidden;
            box-shadow: 0 8px 40px rgba(15, 32, 68, 0.18);
            /* keep a sensible minimum so it never collapses */
            min-height: clamp(420px, 65vh, 900px);
        }

        /* ── Sidebar ──────────────────────────────────────────────── */
        .sidebar {
            background: var(--sidebar-bg);
            display: flex;
            flex-direction: column;
            width: var(--sidebar-w);
            flex-shrink: 0;
        }

        .today-label {
            background: var(--navy-mid);
            text-align: center;
            padding: clamp(8px, 1.2vh, 16px) 8px clamp(6px, 1vh, 14px);
        }
        .today-text {
            font-family: var(--font-main);
            font-size: clamp(9px, 0.75vw, 12px);
            color: var(--text-muted);
            letter-spacing: 0.08em;
            text-transform: uppercase;
            margin-bottom: 2px;
        }
        .today-dayname {
            font-family: var(--font-main);
            font-size: clamp(12px, 1vw, 16px);
            font-weight: 600;
            color: var(--text-white);
        }

        .date-display {
            background: var(--navy-mid);
            border-top: 1px solid var(--navy-border);
            text-align: center;
            padding: clamp(16px, 3vh, 36px) clamp(8px, 1.5vw, 20px) clamp(12px, 2.5vh, 28px);
            cursor: pointer;
            transition: background 0.2s;
            position: relative;
        }
        .date-display:hover { background: var(--navy-light); }
        .date-display-inner { position: relative; z-index: 1; }

        .date-number {
            font-family: var(--font-main);
            font-size: clamp(44px, calc(var(--sidebar-w) * 0.42), 88px);
            font-weight: 700;
            color: var(--text-white);
            line-height: 1;
        }
        .date-monthyear {
            font-family: var(--font-main);
            font-size: clamp(10px, 0.8vw, 13px);
            color: var(--text-muted);
            margin-top: clamp(4px, 0.6vh, 10px);
        }
        .date-hint {
            font-family: var(--font-main);
            font-size: clamp(9px, 0.65vw, 11px);
            color: #6888b8;
            margin-top: clamp(4px, 0.6vh, 10px);
            opacity: 0;
            transition: opacity 0.2s;
        }
        .date-display:hover .date-hint { opacity: 1; }

        .events-panel {
            background: var(--navy-dark);
            border-top: 1px solid var(--navy-border);
            flex: 1;
            padding: clamp(10px, 1.5vh, 18px) clamp(8px, 1vw, 16px);
            overflow-y: auto;
        }
        .events-panel-title {
            font-family: var(--font-main);
            font-size: clamp(9px, 0.7vw, 12px);
            font-weight: 600;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 0.1em;
            margin-bottom: clamp(6px, 1vh, 12px);
        }
        .events-list { display: flex; flex-direction: column; gap: clamp(4px, 0.6vh, 8px); }
        .no-events {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: clamp(6px, 1vh, 10px);
            padding: clamp(16px, 3vh, 32px) 0;
            color: #4a6494;
            font-family: var(--font-main);
            font-size: clamp(10px, 0.75vw, 13px);
        }
        .event-item {
            display: flex;
            align-items: flex-start;
            gap: clamp(6px, 0.7vw, 10px);
            background: rgba(255,255,255,0.05);
            border-radius: 6px;
            padding: clamp(6px, 0.8vh, 10px);
            cursor: pointer;
            transition: background 0.15s;
        }
        .event-item:hover { background: rgba(255,255,255,0.1); }
        .event-dot {
            width: clamp(6px, 0.5vw, 9px);
            height: clamp(6px, 0.5vw, 9px);
            border-radius: 50%; flex-shrink: 0; margin-top: 4px;
        }
        .dot-event { background: var(--accent-event); }
        .dot-holiday { background: var(--accent-holiday); }
        .event-title {
            font-family: var(--font-main);
            font-size: clamp(10px, 0.75vw, 13px);
            font-weight: 500; color: var(--text-white);
        }
        .event-loc {
            font-family: var(--font-main);
            font-size: clamp(9px, 0.65vw, 11px);
            color: var(--text-muted); margin-top: 2px;
        }

        /* ── Calendar Panel ───────────────────────────────────────── */
        .calendar-panel {
            flex: 1;
            display: flex;
            flex-direction: column;
            min-width: 0;
            background: #ffffff;
        }

        .cal-header {
            background: var(--cal-header-bg);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: clamp(10px, 1.8vh, 22px) clamp(12px, 1.8vw, 28px);
        }
        .cal-month-title {
            font-family: var(--font-main);
            font-size: clamp(14px, 1.6vw, 24px);
            font-weight: 600;
            color: var(--text-white);
            letter-spacing: 0.03em;
        }
        .cal-nav { display: flex; gap: clamp(3px, 0.3vw, 6px); }
        .cal-nav-btn {
            background: rgba(255,255,255,0.12);
            border: none;
            color: var(--text-white);
            width: clamp(28px, 2.5vw, 40px);
            height: clamp(28px, 2.5vw, 40px);
            border-radius: 6px;
            font-size: clamp(16px, 1.5vw, 24px);
            cursor: pointer;
            display: flex; align-items: center; justify-content: center;
            transition: background 0.15s;
            line-height: 1;
        }
        .cal-nav-btn:hover { background: rgba(255,255,255,0.22); }

        .cal-day-headers {
            display: grid;
            grid-template-columns: repeat(7, 1fr);
            background: var(--cal-header-day-bg);
        }
        .cal-day-headers > div {
            font-family: var(--font-main);
            font-size: clamp(9px, 0.85vw, 14px);
            font-weight: 500;
            color: rgba(255,255,255,0.75);
            text-align: center;
            padding: clamp(6px, 0.9vh, 12px) 4px;
            border-right: 1px solid rgba(255,255,255,0.06);
        }
        .cal-day-headers > div:last-child { border-right: none; }

        .cal-days-grid {
            display: grid;
            grid-template-columns: repeat(7, 1fr);
            flex: 1;
            align-content: stretch;
        }

        .cal-day {
            border-right: 1px solid var(--cell-border);
            border-bottom: 1px solid var(--cell-border);
            padding: var(--cell-pad);
            min-height: var(--cell-h);
            background: #fff;
            transition: background 0.15s;
            display: flex;
            flex-direction: column;
        }
        .cal-day:nth-child(7n) { border-right: none; }
        .cal-day.has-events { cursor: pointer; }
        .cal-day.has-events:hover { background: #f0f5ff; }
        .cal-day.cal-today { background: var(--today-cell-bg); }
        .cal-empty { background: #fafbfd; }

        .day-number-wrap {
            display: flex;
            justify-content: center;
            margin-bottom: clamp(2px, 0.4vh, 6px);
        }
        .day-number {
            font-family: var(--font-main);
            font-size: clamp(10px, 1.1vw, 17px);
            color: #2d3748;
            width: clamp(22px, 2vw, 32px);
            height: clamp(22px, 2vw, 32px);
            display: flex; align-items: center; justify-content: center;
            border-radius: 50%;
        }
        .day-today-circle {
            background: var(--today-circle);
            color: #fff;
            font-weight: 700;
        }

        .day-badges { display: flex; flex-direction: column; gap: clamp(2px, 0.3vh, 4px); }
        .day-badge {
            font-family: var(--font-main);
            font-size: clamp(7px, 0.6vw, 11px);
            padding: clamp(1px, 0.2vh, 3px) clamp(3px, 0.4vw, 7px);
            border-radius: 3px;
            font-weight: 500;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .badge-event { background: #d4f0e4; color: #1a6644; }
        .badge-holiday { background: #fef3c7; color: #92400e; }

        /* ── Modal ────────────────────────────────────────────────── */
        .modal-overlay {
            position: fixed; inset: 0; z-index: 100;
            background: rgba(10, 20, 50, 0.5);
            backdrop-filter: blur(2px);
            display: flex; align-items: center; justify-content: center;
            opacity: 0; transition: opacity 0.25s;
        }
        .modal-overlay.visible { opacity: 1; }
        .modal-overlay.hidden { display: none; }

        .modal-card {
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 20px 60px rgba(10, 20, 50, 0.25);
            padding: clamp(16px, 2vw, 28px);
            width: 90vw;
            max-width: clamp(280px, 28vw, 400px);
            position: relative;
            transform: scale(0.92) translateY(8px);
            opacity: 0;
            transition: transform 0.25s, opacity 0.25s;
        }
        .modal-card-visible { transform: scale(1) translateY(0) !important; opacity: 1 !important; }
        .modal-close {
            position: absolute; top: 10px; right: 10px;
            background: #f1f5f9; border: none; border-radius: 50%;
            width: clamp(22px, 1.8vw, 30px);
            height: clamp(22px, 1.8vw, 30px);
            display: flex; align-items: center; justify-content: center;
            cursor: pointer; color: #64748b; transition: background 0.15s;
        }
        .modal-close:hover { background: #e2e8f0; }
        .modal-day {
            font-family: var(--font-main);
            font-size: clamp(32px, 3.5vw, 52px);
            font-weight: 700;
            color: var(--navy-dark); line-height: 1;
            margin-bottom: clamp(8px, 1.2vh, 16px);
        }
        .modal-event { margin-bottom: clamp(8px, 1.2vh, 14px); padding-bottom: clamp(8px, 1.2vh, 14px); border-bottom: 1px solid #f0f4fb; }
        .modal-event:last-of-type { border-bottom: none; }
        .modal-event-header { display: flex; align-items: flex-start; justify-content: space-between; gap: 8px; margin-bottom: clamp(4px, 0.8vh, 10px); }
        .modal-event-title { font-family: var(--font-main); font-size: clamp(12px, 1vw, 16px); font-weight: 600; color: #1a202c; }
        .modal-badge { font-size: clamp(9px, 0.65vw, 12px); font-family: var(--font-main); font-weight: 600; padding: 2px 8px; border-radius: 20px; flex-shrink: 0; }
        .modal-badge-event { background: #d4f0e4; color: #1a6644; }
        .modal-badge-holiday { background: #fef3c7; color: #92400e; }
        .modal-meta { display: flex; flex-direction: column; gap: clamp(3px, 0.5vh, 6px); }
        .modal-meta-row { display: flex; align-items: center; gap: 6px; font-family: var(--font-main); font-size: clamp(10px, 0.8vw, 13px); color: #64748b; }
        .modal-gcal-btn {
            width: 100%; margin-top: clamp(10px, 1.5vh, 18px);
            background: var(--navy-mid); color: #fff;
            border: none; border-radius: 7px;
            font-family: var(--font-main); font-size: clamp(11px, 0.85vw, 14px); font-weight: 600;
            padding: clamp(7px, 1vh, 12px) 12px; cursor: pointer;
            transition: background 0.15s;
        }
        .modal-gcal-btn:hover { background: var(--navy-light); }

        /* ── Breakpoints ──────────────────────────────────────────── */

        /* Compact laptops: 768–1280px (14"–15") */
        @media (max-width: 1280px) {
            :root {
                --sidebar-w: clamp(140px, 20%, 200px);
                --cell-h: clamp(52px, 8vh, 95px);
            }
        }

        /* Standard desktops: 1440–1920px (21"–24") */
        @media (min-width: 1440px) {
            :root {
                --sidebar-w: clamp(200px, 17%, 250px);
                --cell-h: clamp(80px, 8.5vh, 125px);
                --cell-pad: clamp(7px, 0.6vw, 13px);
            }
        }

        /* Large / 4K displays: 1920px+ */
        @media (min-width: 1920px) {
            :root {
                --sidebar-w: clamp(220px, 15%, 280px);
                --cell-h: clamp(100px, 9vh, 140px);
                --cell-pad: clamp(10px, 0.7vw, 16px);
            }
            .cal-month-title { font-size: clamp(20px, 1.4vw, 30px); }
        }

        /* Tablet / small screen: stack layout */
        @media (max-width: 768px) {
            :root {
                --cell-h: clamp(48px, 7vh, 70px);
                --cell-pad: 4px;
            }
            .calendar-wrapper {
                flex-direction: column;
                border-radius: 8px;
                min-height: unset;
            }
            .sidebar {
                width: 100%;
                flex-direction: row;
                flex-wrap: wrap;
            }
            .today-label { flex: 0 0 100%; }
            .date-display { flex: 1; min-width: 120px; }
            .date-number { font-size: clamp(36px, 10vw, 52px); }
            .events-panel {
                flex: 1; min-width: 150px;
                border-top: none;
                border-left: 1px solid var(--navy-border);
            }
        }

        /* Mobile */
        @media (max-width: 480px) {
            :root { --cell-h: 48px; --cell-pad: 3px; }
            .cal-day-headers > div { font-size: 9px; padding: 5px 2px; }
            .day-number { font-size: 10px; width: 18px; height: 18px; }
            .day-badge { font-size: 7px; padding: 1px 3px; }
        }
    </style>

@endsection