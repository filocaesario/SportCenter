<x-app-layout>
    <x-slot name="header">
        Kalender Reservasi Lapangan
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-gradient-to-r from-blue-700 to-indigo-900 rounded-3xl p-8 sm:p-10 mb-8 shadow-xl relative overflow-hidden flex flex-col md:flex-row items-center justify-between">
                <div class="absolute right-0 top-0 w-64 h-64 bg-white/5 rounded-full blur-3xl -mr-10 -mt-10 pointer-events-none"></div>

                <div class="relative z-10 flex items-center mb-6 md:mb-0">
                    <div class="w-16 h-16 bg-white/10 rounded-2xl flex items-center justify-center text-3xl mr-6 backdrop-blur-sm border border-white/10 shadow-inner shrink-0">📅</div>
                    <div>
                        <h2 class="text-3xl font-black text-white mb-1">Jadwal Operasional</h2>
                        <p class="text-blue-100 max-w-xl text-sm leading-relaxed">
                            Pantau jadwal bermain secara visual. Kotak kalender ini akan otomatis terisi dengan data reservasi yang telah disetujui.
                        </p>
                    </div>
                </div>

                <div class="relative z-10 flex space-x-3 bg-white/10 p-4 rounded-2xl backdrop-blur-sm border border-white/10">
                    <div class="flex items-center">
                        <span class="w-3 h-3 rounded-full bg-blue-500 mr-2 shadow-[0_0_8px_rgba(59,130,246,0.5)]"></span>
                        <span class="text-xs font-bold text-white uppercase tracking-widest">Jadwal Aktif</span>
                    </div>
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-[0_8px_30px_rgb(0,0,0,0.04)] sm:rounded-3xl border border-gray-100 p-6 sm:p-8">

                <script src='https://cdn.jsdelivr.net/npm/fullcalendar@6.1.11/index.global.min.js'></script>

                <div id='calendar' class="min-h-[600px] font-sans"></div>

                <script>
                    document.addEventListener('DOMContentLoaded', function() {
                        var calendarEl = document.getElementById('calendar');
                        var calendar = new FullCalendar.Calendar(calendarEl, {
                            initialView: 'timeGridWeek',
                            slotMinTime: '06:00:00',
                            slotMaxTime: '24:00:00',
                            allDaySlot: false,
                            headerToolbar: {
                                left: 'prev,next today',
                                center: 'title',
                                right: 'dayGridMonth,timeGridWeek,timeGridDay'
                            },
                            // Rute API aslimu
                            events: '{{ route('api.events') }}',
                            eventDidMount: function(info) {
                                info.el.title = info.event.title;
                            }
                        });
                        calendar.render();
                    });
                </script>

            </div>
        </div>
    </div>

    <style>
        /* Ubah warna dasar tema FullCalendar */
        :root {
            --fc-button-bg-color: #2563eb; /* blue-600 */
            --fc-button-border-color: transparent;
            --fc-button-hover-bg-color: #1d4ed8; /* blue-700 */
            --fc-button-hover-border-color: transparent;
            --fc-button-active-bg-color: #1e40af; /* blue-800 */
            --fc-button-active-border-color: transparent;
            --fc-event-bg-color: #3b82f6; /* blue-500 */
            --fc-event-border-color: transparent;
            --fc-today-bg-color: #eff6ff; /* blue-50 */
            --fc-border-color: #f3f4f6; /* gray-100 */
            --fc-page-bg-color: #ffffff;
            --fc-neutral-bg-color: #f9fafb;
        }

        /* Styling Judul Bulan/Tahun */
        .fc .fc-toolbar-title {
            font-weight: 900;
            color: #1f2937;
            font-size: 1.5rem !important;
            letter-spacing: -0.025em;
        }

        /* Styling Tombol Prev/Next/Today/View */
        .fc .fc-button {
            border-radius: 0.75rem !important;
            font-weight: 800 !important;
            text-transform: uppercase !important;
            letter-spacing: 0.05em !important;
            font-size: 0.7rem !important;
            padding: 0.6rem 1.2rem !important;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
            transition: all 0.2s ease;
        }
        .fc .fc-button:focus {
            box-shadow: 0 0 0 0.2rem rgba(37, 99, 235, 0.25) !important;
        }

        /* Styling Kotak Grid Kalender */
        .fc-theme-standard .fc-scrollgrid {
            border-radius: 1rem;
            overflow: hidden;
            border: 1px solid #f3f4f6 !important;
        }
        .fc-scrollgrid th {
            padding: 10px 0;
            background-color: #f8fafc;
            color: #64748b;
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 0.1em;
        }

        /* Styling Blok Event (Jadwal Main) */
        .fc-event {
            border-radius: 0.5rem !important;
            padding: 3px 6px;
            font-weight: bold;
            box-shadow: 0 2px 4px rgba(59, 130, 246, 0.3);
            border: none !important;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
            cursor: pointer;
        }
        .fc-event:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 6px rgba(59, 130, 246, 0.4);
            filter: brightness(1.1);
        }

        /* Hilangkan garis tebal saat klik event */
        .fc-v-event .fc-event-main-frame {
            outline: none !important;
        }
    </style>
</x-app-layout>
