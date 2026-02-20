<x-app-layout>
    <x-slot name="header">Project Schedule</x-slot>

    <div class="bg-white rounded-[2.5rem] p-10 border border-slate-100 shadow-sm">
        <div id="calendar"></div>
    </div>

    <script src='https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.js'></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const calendarEl = document.getElementById('calendar');

            const calendar = new FullCalendar.Calendar(calendarEl, {
                initialView: 'dayGridMonth',
                // This MUST match your web.php route exactly
                events: '/api/calendar-events',
                headerToolbar: {
                    left: 'prev,next today',
                    center: 'title',
                    right: 'dayGridMonth,listWeek'
                },
                selectable: true,
                select: function(info) {
                    if (confirm('Add project or reminder for ' + info.startStr + '?')) {
                        window.location.href = "{{ route('dashboard') }}?date=" + info.startStr;
                    }
                },
                eventClick: function(info) {
                    if (info.event.url) {
                        window.location.href = info.event.url;
                        return false;
                    }
                }
            });

            calendar.render();
        });
    </script>

    <style>
        .fc {
            --fc-border-color: #f1f5f9;
            --fc-button-bg-color: #4f46e5;
            --fc-button-border-color: #4f46e5;
        }

        .fc .fc-toolbar-title {
            font-weight: 900;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: #1e293b;
            font-size: 1.25rem;
        }

        .fc .fc-daygrid-day-number {
            font-weight: 800;
            color: #94a3b8;
            font-size: 0.8rem;
            padding: 10px;
        }

        .fc-event {
            border-radius: 8px;
            border: none;
            padding: 4px 8px;
            font-weight: 700;
            font-size: 0.7rem;
            text-transform: uppercase;
        }
    </style>
</x-app-layout>