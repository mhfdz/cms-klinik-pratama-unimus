import 'temporal-polyfill/global';
import { Calendar } from 'fullcalendar';
import dayGridPlugin from 'fullcalendar/daygrid';
import timeGridPlugin from 'fullcalendar/timegrid';
import monarchTheme from 'fullcalendar/themes/monarch';
import idLocale from 'fullcalendar/locales/id';
import 'fullcalendar/skeleton.css';
import 'fullcalendar/themes/monarch/theme.css';
import 'fullcalendar/themes/monarch/palettes/green.css';

export function initializeCalendar() {
    const calendarElement = document.querySelector('[data-calendar]');

    if (!calendarElement) {
        return;
    }

    const filters = [...document.querySelectorAll('[data-calendar-filter]')];

    const calendar = new Calendar(calendarElement, {
        plugins: [monarchTheme, dayGridPlugin, timeGridPlugin],
        initialView: 'dayGridMonth',
        locale: idLocale,
        timeZone: 'Asia/Jakarta',
        firstDay: 1,
        height: 'auto',
        eventDisplay: 'block',

        headerToolbar: {
            left: 'prev,next today',
            center: 'title',
            right: 'dayGridMonth,timeGridWeek,timeGridDay',
        },

        buttons: {
            today: {
                text: 'Hari ini',
            },
            dayGridMonth: {
                text: 'Bulan',
            },
            timeGridWeek: {
                text: 'Minggu',
            },
            timeGridDay: {
                text: 'Hari',
            },
        },

        events: {
            url: calendarElement.dataset.eventsUrl,
            extraParams: () => Object.fromEntries(
                filters
                    .filter((filter) => filter.value !== '')
                    .map((filter) => [
                        filter.dataset.calendarFilter,
                        filter.value,
                    ]),
            ),
        },

        eventClick(info) {
            info.jsEvent.preventDefault();
            window.location.assign(info.event.url);
        },
    });

    filters.forEach((filter) => {
        filter.addEventListener('change', () => calendar.refetchEvents());
    });

    calendar.render();
}