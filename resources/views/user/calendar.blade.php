<x-app-layout>
    <x-slot name="header">
        jadwal & Kalendar
    </x-slot>

    <div class="py-8">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-gradient-to-r from-[#10B981] to-[#059669] rounded-3xl p-8 sm:p-10 mb-8 shadow-xl relative overflow-hidden">
                <div class="absolute left-0 bottom-0 w-40 h-40 bg-white/10 rounded-full blur-2xl -ml-10 -mb-10"></div>
                <div class="relative z-10 flex items-center">
                    <div class="w-16 h-16 bg-white/20 rounded-2xl flex items-center justify-center text-3xl mr-6 backdrop-blur-sm border border-white/10 shadow-inner">📅</div>
                    <div>
                        <h2 class="text-3xl font-black text-white mb-1">Ketersediaan Lapangan</h2>
                        <p class="text-green-50 max-w-xl text-sm leading-relaxed">
                            Cek jadwal yang sudah ter-booking pada kalender interaktif di bawah ini untuk menemukan waktu kosong yang tepat untuk Anda bermain.
                        </p>
                    </div>
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-[0_8px_30px_rgb(0,0,0,0.04)] sm:rounded-3xl border border-gray-100 p-6 sm:p-10">

                <script src='https://cdn.jsdelivr.net/npm/fullcalendar@6.1.11/index.global.min.js'></script>

                <style>
                    #calendar {
                        max-width: 100% !important;
                        font-family: inherit;
                    }

                    /* Styling Judul Kalender (Bulan/Tahun) */
                    .fc-toolbar-title {
                        font-size: 1.5rem !important;
                        font-weight: 900 !important;
                        color: #4A3728 !important; /* Cokelat Kayu SportCGB */
                    }

                    /* Styling Tombol Navigasi FullCalendar */
                    .fc .fc-button-primary {
                        background-color: #10B981 !important; /* Hijau SportCGB */
                        border-color: #10B981 !important;
                        border-radius: 0.75rem !important; /* Rounded XL */
                        font-weight: 700 !important;
                        text-transform: capitalize !important;
                        box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
                        transition: all 0.2s;
                    }

                    .fc .fc-button-primary:hover {
                        background-color: #059669 !important; /* Hijau lebih gelap saat di-hover */
                        border-color: #059669 !important;
                    }

                    .fc .fc-button-primary:not(:disabled):active,
                    .fc .fc-button-primary:not(:disabled).fc-button-active {
                        background-color: #047857 !important;
                        border-color: #047857 !important;
                    }

                    /* Melembutkan warna garis tabel (Grid) */
                    .fc-theme-standard td, .fc-theme-standard th {
                        border-color: #f3f4f6 !important;
                    }

                    /* Styling Header Hari (Senin, Selasa, dst) */
                    .fc-col-header-cell {
                        padding: 12px 0;
                        background-color: #fbf9f6 !important;
                        color: #4A3728 !important;
                        border-bottom: 2px solid #f3f4f6 !important;
                    }

                    .fc-col-header-cell-cushion {
                        font-weight: 800 !important;
                        font-size: 0.875rem;
                        text-transform: uppercase;
                        letter-spacing: 0.05em;
                    }

                    /* Memberikan warna highlight halus pada hari ini (Today) */
                    .fc .fc-day-today {
                        background-color: #f0fdf4 !important; /* Hijau sangat soft */
                    }

                    /* Styling jarak tombol header */
                    .fc-header-toolbar {
                        margin-bottom: 2rem !important;
                    }
                </style>

                <div id='calendar'></div>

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
                            events: '{{ route('api.events') }}'
                        });
                        calendar.render();
                    });
                </script>

            </div>
        </div>
    </div>
</x-app-layout>
