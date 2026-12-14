(function () {
    'use strict';

    const STORAGE_KEY = 'unievent-demo-v1';
    const STATE_VERSION = 1;
    const COURSES = [
        'BBIT',
        'BIT',
        'Computer Science',
        'Information Technology',
        'Business Management',
        'Engineering'
    ];
    const YEARS = ['1', '2', '3', '4', '5', '6'];
    const MONTHS_SHORT = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
    const MONTHS_LONG = ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'];
    const DAYS_SHORT = ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'];
    const DAYS_LONG = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];

    const EVENT_TEMPLATES = [
        {
            id: 1,
            title: 'Tech Innovators Summit',
            category: 'Technology',
            description: 'A day of student-led demos, AI talks and hands-on workshops with industry mentors.',
            venue: 'Main Auditorium',
            dayOffset: 7,
            start_time: '09:00:00',
            end_time: '12:00:00'
        },
        {
            id: 2,
            title: 'Entrepreneurship Bootcamp',
            category: 'Career',
            description: 'Turn an idea into a pitch with practical sessions on business models, funding and presentation.',
            venue: 'Business School Hall',
            dayOffset: 7,
            start_time: '10:30:00',
            end_time: '13:30:00'
        },
        {
            id: 3,
            title: 'Campus Sports Day',
            category: 'Sports',
            description: 'Inter-faculty tournaments, relays and friendly matches. Come ready to play or cheer.',
            venue: 'University Sports Grounds',
            dayOffset: 14,
            start_time: '08:00:00',
            end_time: '14:00:00'
        },
        {
            id: 4,
            title: 'Career & Internship Fair',
            category: 'Career',
            description: 'Meet recruiters, explore internships and get your CV reviewed by career coaches.',
            venue: 'Great Hall',
            dayOffset: 21,
            start_time: '10:00:00',
            end_time: '15:00:00'
        },
        {
            id: 5,
            title: 'Cultural Night',
            category: 'Entertainment',
            description: 'Music, dance and food from across the university community, hosted under the stars.',
            venue: 'Amphitheatre',
            dayOffset: 28,
            start_time: '18:00:00',
            end_time: '22:00:00'
        }
    ];

    const ICON = {
        calendar: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="4" width="18" height="18" rx="2"></rect><path d="M16 2v4"></path><path d="M8 2v4"></path><path d="M3 10h18"></path></svg>',
        calendarCheck: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="4" width="18" height="18" rx="2"></rect><path d="M16 2v4"></path><path d="M8 2v4"></path><path d="M3 10h18"></path><path d="m9 16 2 2 4-4"></path></svg>',
        clock: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"></circle><path d="M12 7v5l3 2"></path></svg>',
        pin: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"></path><circle cx="12" cy="10" r="3"></circle></svg>',
        arrowRight: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"></path><path d="m13 6 6 6-6 6"></path></svg>',
        arrowLeft: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M19 12H5"></path><path d="m11 18-6-6 6-6"></path></svg>',
        check: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6 9 17l-5-5"></path></svg>',
        warning: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 9v4"></path><path d="M12 17h.01"></path><path d="M10.3 3.9 1.8 18a2 2 0 0 0 1.7 3h17a2 2 0 0 0 1.7-3L13.7 3.9a2 2 0 0 0-3.4 0Z"></path></svg>',
        users: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>',
        download: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 3v12"></path><path d="m7 10 5 5 5-5"></path><path d="M5 21h14"></path></svg>',
        printer: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 9V2h12v7"></path><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"></path><rect x="6" y="14" width="12" height="8"></rect></svg>',
        shield: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10Z"></path><path d="m9 12 2 2 4-4"></path></svg>',
        graduation: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 10 12 5 2 10l10 5 10-5Z"></path><path d="M6 12.5V16c0 1.66 2.69 3 6 3s6-1.34 6-3v-3.5"></path><path d="M22 10v6"></path></svg>',
        info: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"></circle><path d="M12 11v5"></path><path d="M12 8h.01"></path></svg>',
        refresh: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 12a9 9 0 0 1-15.5 6.2L3 16"></path><path d="M3 21v-5h5"></path><path d="M3 12a9 9 0 0 1 15.5-6.2L21 8"></path><path d="M21 3v5h-5"></path></svg>',
        ticket: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 7V5a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v2"></path><path d="M4 17v2a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-2"></path><path d="M8 12h8"></path><path d="M12 8v8"></path></svg>'
    };

    let storageAvailable = true;
    let pendingFlash = null;
    let loginError = null;
    let loginValues = { registration_number: '', email: '' };
    let registerValues = null;
    let registerErrors = {};
    let activeReserveEventId = null;

    const app = document.getElementById('app');
    const nav = document.getElementById('siteNav');
    const brandLink = document.getElementById('brandLink');
    const dialog = document.getElementById('enrollDialog');
    const dialogEvent = document.getElementById('enrollDialogEvent');
    const confirmEnroll = document.getElementById('confirmEnroll');

    function pad2(value) {
        return String(value).padStart(2, '0');
    }

    function dateOffset(days) {
        const date = new Date();
        date.setHours(12, 0, 0, 0);
        date.setDate(date.getDate() + Number(days || 0));
        return date.getFullYear() + '-' + pad2(date.getMonth() + 1) + '-' + pad2(date.getDate());
    }

    function parseDateOnly(value) {
        const match = /^(\d{4})-(\d{2})-(\d{2})/.exec(String(value || ''));
        if (!match) {
            return null;
        }
        return new Date(Number(match[1]), Number(match[2]) - 1, Number(match[3]));
    }

    function formatDate(value, pattern) {
        const date = parseDateOnly(value);
        if (!date) {
            return String(value || '');
        }

        switch (pattern) {
            case 'd':
                return pad2(date.getDate());
            case 'M':
                return MONTHS_SHORT[date.getMonth()];
            case 'D':
                return DAYS_SHORT[date.getDay()];
            case 'j M':
                return date.getDate() + ' ' + MONTHS_SHORT[date.getMonth()];
            case 'j M Y':
                return date.getDate() + ' ' + MONTHS_SHORT[date.getMonth()] + ' ' + date.getFullYear();
            case 'l, j F Y':
                return DAYS_LONG[date.getDay()] + ', ' + date.getDate() + ' ' + MONTHS_LONG[date.getMonth()] + ' ' + date.getFullYear();
            case 'D, j M Y':
            default:
                return DAYS_SHORT[date.getDay()] + ', ' + date.getDate() + ' ' + MONTHS_SHORT[date.getMonth()] + ' ' + date.getFullYear();
        }
    }

    function formatTimeFromDate(date) {
        const hours = date.getHours();
        const minutes = date.getMinutes();
        const suffix = hours >= 12 ? 'PM' : 'AM';
        return (hours % 12 || 12) + ':' + pad2(minutes) + ' ' + suffix;
    }

    function formatTime(value) {
        const match = /^(\d{1,2}):(\d{2})/.exec(String(value || ''));
        if (!match) {
            return String(value || '');
        }
        const hours = Number(match[1]);
        const minutes = Number(match[2]);
        const suffix = hours >= 12 ? 'PM' : 'AM';
        return (hours % 12 || 12) + ':' + pad2(minutes) + ' ' + suffix;
    }

    function formatEventTime(startTime, endTime) {
        return formatTime(startTime) + ' - ' + formatTime(endTime);
    }

    function formatYear(value) {
        const year = String(value || '').trim();
        return /^\d+$/.test(year) ? 'Year ' + year : year;
    }

    function formatRegisteredAt(value) {
        const date = value instanceof Date ? value : new Date(value);
        if (Number.isNaN(date.getTime())) {
            return String(value || '');
        }
        return date.getDate() + ' ' + MONTHS_SHORT[date.getMonth()] + ' ' + date.getFullYear() + ', ' + formatTimeFromDate(date);
    }

    function eventStartMs(event) {
        if (!event) {
            return NaN;
        }
        const date = parseDateOnly(event.event_date);
        const match = /^(\d{1,2}):(\d{2})(?::(\d{2}))?/.exec(String(event.start_time || ''));
        if (!date || !match) {
            return NaN;
        }
        date.setHours(Number(match[1]), Number(match[2]), Number(match[3] || 0), 0);
        return date.getTime();
    }

    function eventEndMs(event) {
        if (!event) {
            return NaN;
        }
        const date = parseDateOnly(event.event_date);
        const match = /^(\d{1,2}):(\d{2})(?::(\d{2}))?/.exec(String(event.end_time || ''));
        if (!date || !match) {
            return NaN;
        }
        date.setHours(Number(match[1]), Number(match[2]), Number(match[3] || 0), 0);
        return date.getTime();
    }

    function isEventPast(event) {
        const end = eventEndMs(event);
        return Number.isFinite(end) && end < Date.now();
    }

    function eventsOverlap(first, second) {
        return first.event_date === second.event_date
            && first.start_time < second.end_time
            && first.end_time > second.start_time;
    }

    function compareEvents(first, second) {
        const dateCompare = String(first.event_date).localeCompare(String(second.event_date));
        if (dateCompare !== 0) {
            return dateCompare;
        }
        return String(first.start_time).localeCompare(String(second.start_time));
    }

    function categoryClass(category) {
        const classes = {
            academic: 'tag--academic',
            technology: 'tag--technology',
            career: 'tag--career',
            sports: 'tag--sports',
            entertainment: 'tag--entertainment'
        };
        return classes[String(category || '').trim().toLowerCase()] || 'tag--neutral';
    }

    function studentFirstName(name) {
        const parts = String(name || '').trim().split(/\s+/);
        return parts[0] || String(name || '');
    }

    function studentInitial(name) {
        return studentFirstName(name).charAt(0).toUpperCase() || 'S';
    }

    function isValidEmail(value) {
        const email = String(value || '').trim();
        return email.length <= 100 && /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
    }

    function escapeHtml(value) {
        return String(value == null ? '' : value).replace(/[&<>"']/g, function (character) {
            return {
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#39;'
            }[character];
        });
    }

    function safeDecode(value) {
        try {
            return decodeURIComponent(value);
        } catch (error) {
            return value;
        }
    }

    function nextId(items) {
        return items.reduce(function (max, item) {
            return Math.max(max, Number(item.id) || 0);
        }, 0) + 1;
    }

    function consumeFlash() {
        const flash = pendingFlash;
        pendingFlash = null;
        return flash;
    }

    function flashHtml(flash) {
        if (!flash) {
            return '';
        }

        const type = ['success', 'error', 'info'].indexOf(flash.type) !== -1 ? flash.type : 'info';
        const icons = {
            success: '<path d="M20 6 9 17l-5-5"></path>',
            error: '<circle cx="12" cy="12" r="9"></circle><path d="M12 8v5"></path><path d="M12 17h.01"></path>',
            info: '<circle cx="12" cy="12" r="9"></circle><path d="M12 11v5"></path><path d="M12 8h.01"></path>'
        };

        return '<div class="flash flash--' + type + '" role="' + (type === 'error' ? 'alert' : 'status') + '">'
            + '<span class="flash-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">' + icons[type] + '</svg></span>'
            + '<span class="flash-copy"><strong>' + escapeHtml(flash.title || '') + '</strong><span>' + escapeHtml(flash.message || '') + '</span></span>'
            + '</div>';
    }

    function alertHtml(title, messages) {
        const list = (messages || []).filter(Boolean);
        if (!list.length) {
            return '';
        }

        return '<div class="form-alert" role="alert">'
            + '<span class="form-alert-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"></circle><path d="M12 8v5"></path><path d="M12 17h.01"></path></svg></span>'
            + '<div><strong>' + escapeHtml(title) + '</strong><ul>' + list.map(function (message) {
                return '<li>' + escapeHtml(message) + '</li>';
            }).join('') + '</ul></div>'
            + '</div>';
    }

    function formAlertHtml(errors) {
        return alertHtml('Please check the form', Object.keys(errors || {}).map(function (key) {
            return errors[key];
        }));
    }

    function fieldError(errors, key) {
        return errors && errors[key]
            ? '<p class="field-error" id="' + key + '-error">' + escapeHtml(errors[key]) + '</p>'
            : '';
    }

    function controlClass(errors, key) {
        return 'control' + (errors && errors[key] ? ' control--error' : '');
    }

    function ariaInvalid(errors, key) {
        return errors && errors[key]
            ? ' aria-invalid="true" aria-describedby="' + key + '-error"'
            : '';
    }

    function seedEvents() {
        return EVENT_TEMPLATES.map(function (template) {
            return {
                id: template.id,
                title: template.title,
                category: template.category,
                description: template.description,
                venue: template.venue,
                event_date: dateOffset(template.dayOffset),
                start_time: template.start_time,
                end_time: template.end_time
            };
        });
    }

    function createSeedState() {
        const now = Date.now();
        return {
            version: STATE_VERSION,
            students: [
                {
                    id: 1,
                    student_name: 'Demo Student',
                    registration_number: 'DEMO/001/2026',
                    email: 'demo.student@university.ac.ke',
                    course: 'Computer Science',
                    year_of_study: 3,
                    demo: true,
                    created_at: new Date(now).toISOString()
                },
                {
                    id: 2,
                    student_name: 'Demo Leader',
                    registration_number: 'DEMO/002/2026',
                    email: 'demo.leader@university.ac.ke',
                    course: 'BBIT',
                    year_of_study: 4,
                    demo: true,
                    created_at: new Date(now).toISOString()
                }
            ],
            events: seedEvents(),
            registrations: [
                {
                    id: 1,
                    student_id: 1,
                    event_id: 1,
                    ticket_code: 'UE-7F3A9C2D10',
                    registered_at: new Date(now - 2 * 60 * 60 * 1000).toISOString()
                },
                {
                    id: 2,
                    student_id: 2,
                    event_id: 3,
                    ticket_code: 'UE-B84E6A1F92',
                    registered_at: new Date(now - 60 * 60 * 1000).toISOString()
                }
            ],
            sessionStudentId: null
        };
    }

    function isValidState(candidate) {
        return Boolean(candidate)
            && candidate.version === STATE_VERSION
            && Array.isArray(candidate.students)
            && Array.isArray(candidate.events)
            && Array.isArray(candidate.registrations);
    }

    function refreshEventSchedule(candidate) {
        if (!Array.isArray(candidate.events) || candidate.events.length === 0) {
            candidate.events = seedEvents();
            return true;
        }

        const endTimes = candidate.events.map(eventEndMs).filter(Number.isFinite);
        const latest = endTimes.length ? Math.max.apply(null, endTimes) : 0;
        if (latest >= Date.now()) {
            return false;
        }

        candidate.events = candidate.events.map(function (event) {
            const template = EVENT_TEMPLATES.find(function (item) {
                return item.id === Number(event.id);
            });
            if (!template) {
                return event;
            }
            return {
                ...event,
                event_date: dateOffset(template.dayOffset),
                start_time: template.start_time,
                end_time: template.end_time
            };
        });
        return true;
    }

    function loadState() {
        try {
            const raw = localStorage.getItem(STORAGE_KEY);
            if (raw) {
                const parsed = JSON.parse(raw);
                if (isValidState(parsed)) {
                    let changed = false;
                    if (!parsed.students.some(function (student) {
                        return student.id === parsed.sessionStudentId;
                    })) {
                        parsed.sessionStudentId = null;
                        changed = true;
                    }
                    if (refreshEventSchedule(parsed)) {
                        changed = true;
                    }
                    if (changed) {
                        localStorage.setItem(STORAGE_KEY, JSON.stringify(parsed));
                    }
                    return parsed;
                }
            }
        } catch (error) {
            storageAvailable = false;
        }

        const seeded = createSeedState();
        try {
            localStorage.setItem(STORAGE_KEY, JSON.stringify(seeded));
            storageAvailable = true;
        } catch (error) {
            storageAvailable = false;
        }
        return seeded;
    }

    function saveState() {
        try {
            localStorage.setItem(STORAGE_KEY, JSON.stringify(state));
            storageAvailable = true;
        } catch (error) {
            storageAvailable = false;
        }
    }

    let state = loadState();

    function getEvent(eventId) {
        return state.events.find(function (event) {
            return event.id === Number(eventId);
        }) || null;
    }

    function currentStudent() {
        return state.students.find(function (student) {
            return student.id === state.sessionStudentId;
        }) || null;
    }

    function registrationFor(studentId, eventId) {
        return state.registrations.find(function (registration) {
            return registration.student_id === studentId && registration.event_id === Number(eventId);
        }) || null;
    }

    function studentRegistrations(studentId) {
        return state.registrations
            .filter(function (registration) {
                return registration.student_id === studentId;
            })
            .map(function (registration) {
                return { ...registration, event: getEvent(registration.event_id) };
            })
            .filter(function (registration) {
                return Boolean(registration.event);
            })
            .sort(function (first, second) {
                return compareEvents(first.event, second.event);
            });
    }

    function findConflict(studentId, event) {
        const match = studentRegistrations(studentId).find(function (registration) {
            return eventsOverlap(event, registration.event);
        });
        return match ? match.event : null;
    }

    function allEventsSorted() {
        return state.events.slice().sort(compareEvents);
    }

    function allReservations() {
        return state.registrations
            .map(function (registration) {
                return {
                    ...registration,
                    student: state.students.find(function (student) {
                        return student.id === registration.student_id;
                    }) || null,
                    event: getEvent(registration.event_id)
                };
            })
            .filter(function (registration) {
                return Boolean(registration.student && registration.event);
            })
            .sort(function (first, second) {
                const firstTime = new Date(first.registered_at).getTime() || 0;
                const secondTime = new Date(second.registered_at).getTime() || 0;
                return secondTime - firstTime || second.id - first.id;
            });
    }

    function generateTicketCode() {
        let code = '';
        do {
            const bytes = new Uint8Array(5);
            if (window.crypto && typeof window.crypto.getRandomValues === 'function') {
                window.crypto.getRandomValues(bytes);
            } else {
                for (let index = 0; index < bytes.length; index++) {
                    bytes[index] = Math.floor(Math.random() * 256);
                }
            }
            code = 'UE-' + Array.from(bytes, function (byte) {
                return byte.toString(16).padStart(2, '0');
            }).join('').toUpperCase();
        } while (state.registrations.some(function (registration) {
            return registration.ticket_code === code;
        }));
        return code;
    }

    function buildTicketFromCode(code) {
        const student = currentStudent();
        if (!student) {
            return null;
        }
        const registration = state.registrations.find(function (item) {
            return item.ticket_code === code && item.student_id === student.id;
        });
        if (!registration) {
            return null;
        }
        const event = getEvent(registration.event_id);
        if (!event) {
            return null;
        }
        return {
            ...event,
            student_name: student.student_name,
            registration_number: student.registration_number,
            email: student.email,
            course: student.course,
            year_of_study: student.year_of_study,
            ticket_code: registration.ticket_code,
            registered_at: registration.registered_at
        };
    }

    function setPage(options) {
        document.title = options.title + ' | UniEvent';
        const meta = document.querySelector('meta[name="description"]');
        if (meta) {
            meta.setAttribute('content', options.description || '');
        }
        document.body.className = 'demo-page' + (options.bodyClass ? ' ' + options.bodyClass : '');
    }

    function navLinksFor(route, student) {
        if (route === 'admin') {
            return student
                ? [
                    { label: 'My dashboard', href: '#/dashboard' },
                    { label: 'Log out', href: '#/logout' }
                ]
                : [
                    { label: 'Student sign in', href: '#/login', primary: true }
                ];
        }

        if (student) {
            return [
                { label: 'My tickets', href: '#/dashboard?focus=tickets', scroll: 'my-tickets', active: route === 'dashboard' || route === 'ticket' },
                { label: 'Admin', href: '#/admin', active: route === 'admin' },
                { label: 'Log out', href: '#/logout' }
            ];
        }

        if (route === 'register') {
            return [
                { label: 'Sign in', href: '#/login', primary: true },
                { label: 'Admin', href: '#/admin', active: route === 'admin' }
            ];
        }

        return [
            { label: 'Create profile', href: '#/register', primary: true },
            { label: 'Admin', href: '#/admin', active: route === 'admin' }
        ];
    }

    function renderNav(route, student) {
        if (!nav) {
            return;
        }

        nav.innerHTML = navLinksFor(route, student).map(function (link) {
            const classes = ['nav-link'];
            if (link.primary) {
                classes.push('nav-link--primary');
            }
            if (link.active) {
                classes.push('is-active');
            }

            let attributes = '';
            if (link.active) {
                attributes += ' aria-current="page"';
            }
            if (link.scroll) {
                attributes += ' data-scroll="' + escapeHtml(link.scroll) + '"';
            }

            return '<a class="' + classes.join(' ') + '" href="' + escapeHtml(link.href) + '"' + attributes + '>' + escapeHtml(link.label) + '</a>';
        }).join('');
    }

    function loginAlertHtml() {
        if (!loginError) {
            return '';
        }
        return alertHtml(loginError.title || 'We could not sign you in', loginError.messages || []);
    }

    function demoAccountsHtml() {
        const accounts = state.students.filter(function (student) {
            return student.demo;
        });

        if (!accounts.length) {
            return '';
        }

        const storageNote = storageAvailable
            ? 'Demo data is saved in this browser only. No real student records are used.'
            : 'Browser storage is unavailable, so this demo will reset when you reload the page.';

        return '<div class="demo-access">'
            + '<div class="demo-access-head"><strong>Demo accounts</strong><span>One-click sign in</span></div>'
            + accounts.map(function (account) {
                return '<button class="demo-access-account" type="button" data-action="demo-login" data-student-id="' + escapeHtml(account.id) + '">'
                    + '<span class="demo-access-avatar" aria-hidden="true">' + escapeHtml(studentInitial(account.student_name)) + '</span>'
                    + '<span class="demo-access-copy"><strong>' + escapeHtml(account.student_name) + '</strong><small>' + escapeHtml(account.registration_number) + ' &middot; ' + escapeHtml(account.email) + '</small></span>'
                    + '<span class="demo-access-go">Sign in ' + ICON.arrowRight + '</span>'
                    + '</button>';
            }).join('')
            + '<p class="demo-access-note">' + escapeHtml(storageNote) + '</p>'
            + '</div>';
    }

    function renderLoginPage() {
        const flash = consumeFlash();
        const events = allEventsSorted();
        const upcoming = events.filter(function (event) {
            return eventEndMs(event) >= Date.now();
        });
        const preview = upcoming.slice(0, 3);
        const eventCount = events.length;

        setPage({
            title: 'Student sign in',
            description: 'Sign in to the UniEvent student portal to browse university events, reserve your place, and download your entry ticket.',
            bodyClass: ''
        });
        renderNav('login', null);

        const ribbon = preview.length
            ? '<div class="event-ribbon" aria-label="A preview of upcoming events">'
                + '<div class="event-ribbon-head"><span>Coming up</span><span class="event-ribbon-count">' + eventCount + ' ' + (eventCount === 1 ? 'event' : 'events') + '</span></div>'
                + preview.map(function (event) {
                    return '<div class="ribbon-event">'
                        + '<span class="ribbon-date" aria-hidden="true"><strong>' + escapeHtml(formatDate(event.event_date, 'd')) + '</strong><span>' + escapeHtml(formatDate(event.event_date, 'M').toUpperCase()) + '</span></span>'
                        + '<span class="ribbon-body"><strong>' + escapeHtml(event.title) + '</strong><small>' + escapeHtml(event.category) + ' &middot; ' + escapeHtml(event.venue) + ' &middot; ' + escapeHtml(formatTime(event.start_time)) + '</small></span>'
                        + '</div>';
                }).join('')
                + '</div>'
            : '';

        return '<main class="container auth-main" id="main-content">'
            + flashHtml(flash)
            + '<section class="auth-layout">'
            + '<div class="auth-copy">'
            + '<span class="eyebrow">Student event portal</span>'
            + '<h1>Every campus event. One student portal.</h1>'
            + '<p class="hero-lead">Sign in to see what is happening across the university, reserve your place, and keep every entry ticket in one safe place.</p>'
            + '<p class="demo-intro-note">' + ICON.info + ' Live browser demo &middot; no real student data</p>'
            + '<ul class="feature-list">'
            + '<li><span class="feature-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2"></rect><path d="M16 2v4"></path><path d="M8 2v4"></path><path d="M3 10h18"></path></svg></span><span class="feature-text"><strong>Browse every event</strong><small>Technology, sports, culture, careers and more in one lineup.</small></span></li>'
            + '<li><span class="feature-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 12l2 2 4-4"></path><path d="M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"></path></svg></span><span class="feature-text"><strong>Never double-book</strong><small>Events that overlap in time are automatically locked.</small></span></li>'
            + '<li><span class="feature-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 7V5a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v2"></path><path d="M4 17v2a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-2"></path><path d="M8 12h8"></path><path d="M12 8v8"></path></svg></span><span class="feature-text"><strong>Tickets on demand</strong><small>Download a polished PDF ticket as soon as you register.</small></span></li>'
            + '</ul>'
            + ribbon
            + '</div>'
            + '<div class="auth-panel">'
            + '<div class="form-card auth-card">'
            + '<div class="form-card-header"><span class="form-step">Student sign in</span><h2>Welcome back</h2><p>Use the registration number and email you signed up with.</p></div>'
            + loginAlertHtml()
            + '<form id="loginForm" novalidate>'
            + '<div class="field"><label for="registration_number">Registration number</label><input class="control" type="text" id="registration_number" name="registration_number" value="' + escapeHtml(loginValues.registration_number) + '" placeholder="e.g. DEMO/001/2026" autocomplete="username" spellcheck="false" required></div>'
            + '<div class="field"><label for="email">Email address</label><input class="control" type="email" id="email" name="email" value="' + escapeHtml(loginValues.email) + '" placeholder="you@university.ac.ke" autocomplete="email" required></div>'
            + '<button class="btn btn-primary btn-block" type="submit">Sign in to the portal ' + ICON.arrowRight + '</button>'
            + '<p class="form-note">' + ICON.shield + ' Your details are only used for event planning.</p>'
            + '</form>'
            + demoAccountsHtml()
            + '<div class="auth-divider"><span>New to UniEvent?</span></div>'
            + '<a class="btn btn-ghost btn-block" href="#/register">Create your student profile</a>'
            + '</div>'
            + '<p class="auth-admin-link">Event organiser? <a href="#/admin">Open the admin panel</a></p>'
            + '</div>'
            + '</section>'
            + '</main>';
    }

    function renderRegisterPage() {
        const values = registerValues || {
            student_name: '',
            registration_number: '',
            email: '',
            course: '',
            year_of_study: ''
        };
        const errors = registerErrors || {};

        setPage({
            title: 'Create student profile',
            description: 'Create your UniEvent student profile to browse university events, reserve a place, and download entry tickets.',
            bodyClass: ''
        });
        renderNav('register', null);

        return '<main class="container auth-main" id="main-content">'
            + '<section class="auth-layout">'
            + '<div class="auth-copy">'
            + '<span class="eyebrow">Student profile</span>'
            + '<h1>Your campus events start with one profile.</h1>'
            + '<p class="hero-lead">Create your student profile once, then use it to browse every event, manage your schedule, and collect entry tickets.</p>'
            + '<ul class="feature-list">'
            + '<li><span class="feature-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg></span><span class="feature-text"><strong>One student profile</strong><small>No password to remember - your registration number and email get you in.</small></span></li>'
            + '<li><span class="feature-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M8 2v4"></path><path d="M16 2v4"></path><rect x="3" y="4" width="18" height="18" rx="2"></rect><path d="M3 10h18"></path><path d="m9 16 2 2 4-4"></path></svg></span><span class="feature-text"><strong>A clash-free schedule</strong><small>UniEvent blocks overlapping events so you never double-book.</small></span></li>'
            + '<li><span class="feature-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 7V5a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v2"></path><path d="M4 17v2a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-2"></path><path d="M8 12h8"></path><path d="M12 8v8"></path></svg></span><span class="feature-text"><strong>Tickets ready instantly</strong><small>Download a PDF entry ticket right after you reserve your spot.</small></span></li>'
            + '</ul>'
            + '</div>'
            + '<div class="auth-panel">'
            + '<div class="form-card auth-card">'
            + '<div class="form-card-header"><span class="form-step">New student</span><h2>Create your profile</h2><p>Tell us who you are. All fields are required.</p></div>'
            + formAlertHtml(errors)
            + '<form id="registerForm" novalidate>'
            + '<div class="field"><label for="student_name">Full name</label><input class="' + controlClass(errors, 'student_name') + '" type="text" id="student_name" name="student_name" value="' + escapeHtml(values.student_name) + '" placeholder="e.g. Jane Wanjiku" autocomplete="name" maxlength="100" required' + ariaInvalid(errors, 'student_name') + '>' + fieldError(errors, 'student_name') + '</div>'
            + '<div class="field"><label for="registration_number">Registration number</label><input class="' + controlClass(errors, 'registration_number') + '" type="text" id="registration_number" name="registration_number" value="' + escapeHtml(values.registration_number) + '" placeholder="e.g. BBIT/001/2024" autocomplete="username" spellcheck="false" maxlength="30" required' + ariaInvalid(errors, 'registration_number') + '>' + fieldError(errors, 'registration_number') + '</div>'
            + '<div class="field"><label for="email">Email address</label><input class="' + controlClass(errors, 'email') + '" type="email" id="email" name="email" value="' + escapeHtml(values.email) + '" placeholder="you@university.ac.ke" autocomplete="email" maxlength="100" required' + ariaInvalid(errors, 'email') + '>' + fieldError(errors, 'email') + '</div>'
            + '<div class="field-row">'
            + '<div class="field"><label for="course">Course</label><select class="' + controlClass(errors, 'course') + '" id="course" name="course" required' + ariaInvalid(errors, 'course') + '><option value="" disabled' + (values.course === '' ? ' selected' : '') + '>Select course</option>' + COURSES.map(function (course) {
                return '<option value="' + escapeHtml(course) + '"' + (values.course === course ? ' selected' : '') + '>' + escapeHtml(course) + '</option>';
            }).join('') + '</select>' + fieldError(errors, 'course') + '</div>'
            + '<div class="field"><label for="year_of_study">Year of study</label><select class="' + controlClass(errors, 'year_of_study') + '" id="year_of_study" name="year_of_study" required' + ariaInvalid(errors, 'year_of_study') + '><option value="" disabled' + (values.year_of_study === '' ? ' selected' : '') + '>Select year</option>' + YEARS.map(function (year) {
                return '<option value="' + escapeHtml(year) + '"' + (String(values.year_of_study) === year ? ' selected' : '') + '>Year ' + escapeHtml(year) + '</option>';
            }).join('') + '</select>' + fieldError(errors, 'year_of_study') + '</div>'
            + '</div>'
            + '<button class="btn btn-primary btn-block" type="submit">Create my profile ' + ICON.arrowRight + '</button>'
            + '<p class="form-note">' + ICON.shield + ' You can use these details to sign in at any time.</p>'
            + '</form>'
            + '<div class="auth-divider"><span>Already have a profile?</span></div>'
            + '<a class="btn btn-ghost btn-block" href="#/login">Sign in instead</a>'
            + '</div>'
            + '</div>'
            + '</section>'
            + '</main>';
    }

    function eventCardHtml(event, registration, conflict, now) {
        const end = eventEndMs(event);
        const isPast = Number.isFinite(end) && end < now;
        const classes = ['event-card'];
        if (registration) {
            classes.push('is-registered');
        }
        if (conflict) {
            classes.push('is-clash');
        }
        if (isPast) {
            classes.push('is-past');
        }

        let footer = '';
        if (registration) {
            footer = '<span class="status-badge status-badge--going">' + ICON.check + (isPast ? 'Registered' : "You're going") + '</span>'
                + '<a class="btn btn-ghost btn-sm" href="#/ticket/' + encodeURIComponent(registration.ticket_code) + '">View ticket ' + ICON.arrowRight + '</a>';
        } else if (isPast) {
            footer = '<span class="status-badge status-badge--past">Event has ended</span>';
        } else if (conflict) {
            footer = '<div class="event-clash">'
                + '<span class="status-badge status-badge--clash">' + ICON.warning + 'Time clash</span>'
                + '<p>Overlaps with <strong>' + escapeHtml(conflict.title) + '</strong> (' + escapeHtml(formatEventTime(conflict.start_time, conflict.end_time)) + ').</p>'
                + '</div>';
        } else {
            footer = '<button class="btn btn-primary btn-sm" type="button" data-action="reserve" data-event-id="' + escapeHtml(event.id) + '">Reserve spot ' + ICON.arrowRight + '</button>';
        }

        return '<article class="' + classes.join(' ') + '" aria-labelledby="event-title-' + escapeHtml(event.id) + '">'
            + '<div class="event-card-top">'
            + '<div class="date-badge" aria-label="' + escapeHtml(formatDate(event.event_date, 'D, j M Y')) + '">'
            + '<span class="date-day">' + escapeHtml(formatDate(event.event_date, 'd')) + '</span>'
            + '<span class="date-month">' + escapeHtml(formatDate(event.event_date, 'M').toUpperCase()) + '</span>'
            + '<span class="date-weekday">' + escapeHtml(formatDate(event.event_date, 'D')) + '</span>'
            + '</div>'
            + '<span class="tag ' + categoryClass(event.category) + '">' + escapeHtml(event.category) + '</span>'
            + '</div>'
            + '<h3 id="event-title-' + escapeHtml(event.id) + '">' + escapeHtml(event.title) + '</h3>'
            + '<p class="event-description">' + escapeHtml(event.description) + '</p>'
            + '<ul class="event-meta">'
            + '<li>' + ICON.calendar + '<span>' + escapeHtml(formatDate(event.event_date, 'D, j M Y')) + '</span></li>'
            + '<li>' + ICON.clock + '<span>' + escapeHtml(formatEventTime(event.start_time, event.end_time)) + '</span></li>'
            + '<li>' + ICON.pin + '<span>' + escapeHtml(event.venue) + '</span></li>'
            + '</ul>'
            + '<div class="event-footer">' + footer + '</div>'
            + '</article>';
    }

    function miniTicketHtml(registration) {
        return '<a class="mini-ticket" href="#/ticket/' + encodeURIComponent(registration.ticket_code) + '">'
            + '<span class="mini-date" aria-hidden="true"><strong>' + escapeHtml(formatDate(registration.event.event_date, 'd')) + '</strong><span>' + escapeHtml(formatDate(registration.event.event_date, 'M').toUpperCase()) + '</span></span>'
            + '<span class="mini-body"><strong>' + escapeHtml(registration.event.title) + '</strong><small>' + escapeHtml(formatTime(registration.event.start_time)) + ' &middot; ' + escapeHtml(registration.event.venue) + '</small><span class="mini-code">' + escapeHtml(registration.ticket_code) + '</span></span>'
            + '<svg class="mini-arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"></path><path d="m13 6 6 6-6 6"></path></svg>'
            + '</a>';
    }

    function renderDashboardPage() {
        const student = currentStudent();
        if (!student) {
            return '';
        }

        const flash = consumeFlash();
        const events = allEventsSorted();
        const registrations = studentRegistrations(student.id);
        const registrationsByEvent = new Map();
        registrations.forEach(function (registration) {
            registrationsByEvent.set(registration.event_id, registration);
        });

        const now = Date.now();
        const conflicts = new Map();
        events.forEach(function (event) {
            if (registrationsByEvent.has(event.id)) {
                return;
            }
            const conflict = registrations.find(function (registration) {
                return eventsOverlap(event, registration.event);
            });
            if (conflict) {
                conflicts.set(event.id, conflict.event);
            }
        });

        const upcoming = events.filter(function (event) {
            return eventEndMs(event) >= now;
        });
        const nextRegistration = registrations.find(function (registration) {
            return eventEndMs(registration.event) >= now;
        }) || null;
        const firstName = studentFirstName(student.student_name);
        const initial = studentInitial(student.student_name);

        setPage({
            title: 'Events',
            description: 'Browse every upcoming event at your university, reserve your place, and download your entry ticket.',
            bodyClass: 'portal-page'
        });
        renderNav('dashboard', student);

        const eventCards = events.map(function (event) {
            return eventCardHtml(event, registrationsByEvent.get(event.id) || null, conflicts.get(event.id) || null, now);
        }).join('');

        const eventsBody = events.length
            ? '<div class="event-grid">' + eventCards + '</div>'
            : '<div class="table-card"><div class="empty-state">'
                + '<span class="empty-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M4 5h16v14H4z"></path><path d="M4 9h16"></path><path d="M8 13h8"></path></svg></span>'
                + '<h3>No events published yet</h3><p>The events office has not added anything to the lineup. Check back soon.</p>'
                + '</div></div>';

        const ticketsBody = registrations.length
            ? '<div class="mini-ticket-list">' + registrations.map(miniTicketHtml).join('') + '</div>'
            : '<div class="mini-empty">'
                + '<span class="empty-icon" aria-hidden="true">' + ICON.ticket + '</span>'
                + '<strong>No tickets yet</strong><p>Reserve an event and your entry pass will appear here.</p>'
                + '</div>';

        const upcomingLabel = upcoming.length === 1 ? 'Upcoming event' : 'Upcoming events';
        const ticketLabel = registrations.length === 1 ? 'Ticket in hand' : 'Tickets in hand';
        const nextDate = nextRegistration ? formatDate(nextRegistration.event.event_date, 'j M') : '&mdash;';
        const nextDetail = nextRegistration ? nextRegistration.event.title : 'Reserve your first event';

        return '<main class="container portal-main" id="main-content">'
            + flashHtml(flash)
            + '<section class="portal-welcome">'
            + '<div class="welcome-copy"><span class="eyebrow">Student portal</span><h1>Hello, ' + escapeHtml(firstName) + '.</h1><p class="page-subtitle">Everything happening on campus is right here. Pick what excites you - UniEvent will keep your schedule clash-free and your tickets ready.</p></div>'
            + '<div class="student-chip"><span class="student-avatar" aria-hidden="true">' + escapeHtml(initial) + '</span><span class="student-chip-copy"><strong>' + escapeHtml(student.student_name) + '</strong><small>' + escapeHtml(student.registration_number) + ' &middot; ' + escapeHtml(formatYear(student.year_of_study)) + '</small></span></div>'
            + '</section>'
            + '<section class="stats-grid" aria-label="Your portal summary">'
            + '<article class="stat-card"><span class="stat-icon stat-icon--purple" aria-hidden="true">' + ICON.calendar + '</span><span class="stat-copy"><span class="stat-value">' + upcoming.length + '</span><span class="stat-label">' + upcomingLabel + '</span><span class="stat-detail">Across your campus</span></span></article>'
            + '<article class="stat-card"><span class="stat-icon stat-icon--orange" aria-hidden="true">' + ICON.ticket + '</span><span class="stat-copy"><span class="stat-value">' + registrations.length + '</span><span class="stat-label">' + ticketLabel + '</span><span class="stat-detail">View or download anytime</span></span></article>'
            + '<article class="stat-card"><span class="stat-icon stat-icon--green" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2v4"></path><path d="m16.2 7.8 2.9-2.9"></path><path d="M18 12h4"></path><path d="M12 22a7 7 0 0 0 7-7c0-4-7-11-7-11S5 11 5 15a7 7 0 0 0 7 7Z"></path></svg></span><span class="stat-copy"><span class="stat-value">' + nextDate + '</span><span class="stat-label">Next event</span><span class="stat-detail">' + escapeHtml(nextDetail) + '</span></span></article>'
            + '</section>'
            + '<div class="portal-layout">'
            + '<section class="events-section" aria-labelledby="events-heading">'
            + '<div class="section-head"><div><h2 id="events-heading">All events at your university</h2><p>Reserve a spot in seconds. Only one event can be attended at a time.</p></div><span class="count-pill">' + events.length + ' ' + (events.length === 1 ? 'event' : 'events') + '</span></div>'
            + eventsBody
            + '</section>'
            + '<aside class="portal-sidebar" id="my-tickets" aria-labelledby="my-tickets-heading">'
            + '<section class="sidebar-card">'
            + '<div class="sidebar-head"><h2 id="my-tickets-heading">My tickets</h2><span class="count-pill">' + registrations.length + '</span></div>'
            + ticketsBody
            + '</section>'
            + '<section class="sidebar-card sidebar-card--soft">'
            + '<span class="sidebar-icon" aria-hidden="true">' + ICON.shield + '</span>'
            + '<h2>One event at a time</h2><p>If two events overlap, UniEvent locks the second one automatically so your schedule never double-books.</p>'
            + '<p class="demo-side-note">' + ICON.info + ' Demo data stays in this browser. <button class="demo-link-button" type="button" data-action="reset-demo">Reset demo</button></p>'
            + '</section>'
            + '</aside>'
            + '</div>'
            + '</main>';
    }

    function ticketNotFoundPage(student) {
        setPage({
            title: 'Ticket not found',
            description: 'The requested UniEvent ticket could not be found.',
            bodyClass: 'ticket-page'
        });
        renderNav('ticket', student);
        const flash = consumeFlash();

        return '<main class="container ticket-main" id="main-content">'
            + flashHtml(flash)
            + '<div class="table-card"><div class="empty-state">'
            + '<span class="empty-icon" aria-hidden="true">' + ICON.ticket + '</span>'
            + '<h3>Ticket not found</h3><p>That ticket does not exist, or it belongs to a different student profile.</p>'
            + '<a class="btn btn-primary btn-sm" href="#/dashboard">Back to your dashboard</a>'
            + '</div></div>'
            + '</main>';
    }

    function renderTicketPage(code, params) {
        const student = currentStudent();
        if (!student) {
            return '';
        }

        const ticket = buildTicketFromCode(code);
        if (!ticket) {
            return ticketNotFoundPage(student);
        }

        const isNew = params && params.get('new') === '1';
        const flash = consumeFlash() || (isNew ? {
            type: 'success',
            title: 'You are registered for ' + ticket.title + '.',
            message: 'Your ticket is ready. Download the PDF or print it before the event.'
        } : null);

        setPage({
            title: 'Your ticket',
            description: 'View and download your UniEvent entry ticket.',
            bodyClass: 'ticket-page'
        });
        renderNav('ticket', student);

        return '<main class="container ticket-main" id="main-content">'
            + flashHtml(flash)
            + '<div class="ticket-page-head">'
            + '<div><span class="eyebrow">Entry pass</span><h1>' + (isNew ? 'Your ticket is ready.' : 'Your entry ticket.') + '</h1><p class="page-subtitle">Keep this page or download the PDF. Present the ticket at the entrance together with your student ID.</p></div>'
            + '<a class="btn btn-ghost btn-sm" href="#/dashboard">' + ICON.arrowLeft + ' Back to events</a>'
            + '</div>'
            + '<article class="ticket" aria-label="Entry ticket for ' + escapeHtml(ticket.title) + '">'
            + '<div class="ticket-body">'
            + '<div class="ticket-brand">'
            + '<span class="brand-mark brand-mark--small" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M22 10 12 5 2 10l10 5 10-5Z"></path><path d="M6 12.5V16c0 1.66 2.69 3 6 3s6-1.34 6-3v-3.5"></path><path d="M22 10v6"></path></svg></span>'
            + '<span class="ticket-brand-copy"><strong>UniEvent</strong><small>Official student entry ticket</small></span>'
            + '<span class="ticket-status">' + ICON.check + ' Confirmed</span>'
            + '</div>'
            + '<div class="ticket-event-head"><span class="tag ' + categoryClass(ticket.category) + '">' + escapeHtml(ticket.category) + '</span><h2>' + escapeHtml(ticket.title) + '</h2><p>' + escapeHtml(ticket.description) + '</p></div>'
            + '<div class="ticket-primary">'
            + '<div class="ticket-primary-item"><span>Date</span><strong>' + escapeHtml(formatDate(ticket.event_date, 'D, j M Y')) + '</strong></div>'
            + '<div class="ticket-primary-item"><span>Time</span><strong>' + escapeHtml(formatEventTime(ticket.start_time, ticket.end_time)) + '</strong></div>'
            + '<div class="ticket-primary-item ticket-primary-item--wide"><span>Venue</span><strong>' + escapeHtml(ticket.venue) + '</strong></div>'
            + '</div>'
            + '<dl class="ticket-detail-grid">'
            + '<div><dt>Attendee</dt><dd>' + escapeHtml(ticket.student_name) + '</dd></div>'
            + '<div><dt>Registration number</dt><dd>' + escapeHtml(ticket.registration_number) + '</dd></div>'
            + '<div><dt>Course</dt><dd>' + escapeHtml(ticket.course) + '</dd></div>'
            + '<div><dt>Year of study</dt><dd>' + escapeHtml(formatYear(ticket.year_of_study)) + '</dd></div>'
            + '</dl>'
            + '<p class="ticket-issued">Booked on ' + escapeHtml(formatRegisteredAt(ticket.registered_at)) + '</p>'
            + '</div>'
            + '<div class="ticket-stub">'
            + '<span class="ticket-stub-top">Admit one</span>'
            + '<span class="ticket-stub-code-label">Entry code</span>'
            + '<strong class="ticket-code">' + escapeHtml(ticket.ticket_code) + '</strong>'
            + '<div class="ticket-barcode" aria-hidden="true"></div>'
            + '<span class="ticket-stub-note">Present this ticket at the entrance. Valid for one entry.</span>'
            + '<span class="ticket-stub-brand">unievent</span>'
            + '</div>'
            + '</article>'
            + '<div class="ticket-actions">'
            + '<button class="btn btn-primary" type="button" data-action="download-pdf" data-code="' + escapeHtml(ticket.ticket_code) + '">' + ICON.download + ' Download PDF ticket</button>'
            + '<button class="btn btn-ghost" type="button" data-action="print-ticket">' + ICON.printer + ' Print ticket</button>'
            + '<a class="btn btn-ghost" href="#/dashboard">Back to dashboard</a>'
            + '</div>'
            + '<p class="ticket-help">This ticket is linked to ' + escapeHtml(ticket.registration_number) + '. You can view or download it anytime from your student dashboard.</p>'
            + '</main>';
    }

    function renderAdminPage() {
        const student = currentStudent();
        const flash = consumeFlash();
        const events = allEventsSorted();
        const reservations = allReservations();
        const totalStudents = state.students.length;
        const totalEvents = events.length;
        const totalTickets = reservations.length;

        setPage({
            title: 'Admin overview',
            description: 'An overview of students, the university event lineup, and issued UniEvent tickets.',
            bodyClass: 'admin-page'
        });
        renderNav('admin', student);

        const eventRows = events.length
            ? events.map(function (event) {
                const attending = state.registrations.filter(function (registration) {
                    return registration.event_id === event.id;
                }).length;
                return '<tr>'
                    + '<td class="cell-name" data-label="Event">' + escapeHtml(event.title) + '</td>'
                    + '<td data-label="Category"><span class="tag ' + categoryClass(event.category) + '">' + escapeHtml(event.category) + '</span></td>'
                    + '<td data-label="Schedule"><span class="cell-stack"><strong>' + escapeHtml(formatDate(event.event_date, 'D, j M Y')) + '</strong><small>' + escapeHtml(formatEventTime(event.start_time, event.end_time)) + '</small></span></td>'
                    + '<td data-label="Venue">' + escapeHtml(event.venue) + '</td>'
                    + '<td data-label="Attending"><span class="count-badge">' + attending + ' ' + (attending === 1 ? 'student' : 'students') + '</span></td>'
                    + '</tr>';
            }).join('')
            : '<tr class="empty-row"><td colspan="5" class="empty-cell"><div class="empty-state">'
                + '<span class="empty-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M4 5h16v14H4z"></path><path d="M4 9h16"></path><path d="M8 13h8"></path></svg></span>'
                + '<h3>No events published</h3><p>Reset the demo to restore the seeded event lineup.</p>'
                + '</div></td></tr>';

        const reservationRows = reservations.length
            ? reservations.map(function (reservation) {
                return '<tr>'
                    + '<td class="cell-name" data-label="Student"><span class="cell-stack"><strong>' + escapeHtml(reservation.student.student_name) + '</strong><small>' + escapeHtml(reservation.student.email) + '</small></span></td>'
                    + '<td data-label="Registration number"><span class="reg-code">' + escapeHtml(reservation.student.registration_number) + '</span></td>'
                    + '<td data-label="Event"><span class="cell-stack"><strong>' + escapeHtml(reservation.event.title) + '</strong><small>' + escapeHtml(formatDate(reservation.event.event_date, 'D, j M Y')) + ' &middot; ' + escapeHtml(formatTime(reservation.event.start_time)) + '</small></span></td>'
                    + '<td data-label="Ticket code"><span class="reg-code">' + escapeHtml(reservation.ticket_code) + '</span></td>'
                    + '<td data-label="Reserved">' + escapeHtml(formatRegisteredAt(reservation.registered_at)) + '</td>'
                    + '</tr>';
            }).join('')
            : '<tr class="empty-row"><td colspan="5" class="empty-cell"><div class="empty-state">'
                + '<span class="empty-icon" aria-hidden="true">' + ICON.ticket + '</span>'
                + '<h3>No reservations yet</h3><p>Tickets will appear here as soon as students reserve an event.</p>'
                + '<a class="btn btn-primary btn-sm" href="' + (student ? '#/dashboard' : '#/login') + '">Open the student portal</a>'
                + '</div></td></tr>';

        const studentProfileLabel = totalStudents === 1 ? 'Student profile' : 'Student profiles';
        const eventsPublishedLabel = totalEvents === 1 ? 'Event' : 'Events';
        const ticketsIssuedLabel = totalTickets === 1 ? 'Ticket' : 'Tickets';
        const portalHref = student ? '#/dashboard' : '#/login';
        const portalLabel = student ? 'Open student portal' : 'Open sign in';

        return '<main class="container admin-main" id="main-content">'
            + flashHtml(flash)
            + '<div class="admin-heading">'
            + '<div class="admin-intro"><span class="eyebrow">Admin overview</span><h1>Event operations at a glance.</h1><p class="page-subtitle">Students, events and issued tickets across the UniEvent portal, all in one place.</p></div>'
            + '<div class="admin-heading-actions demo-admin-actions">'
            + '<button class="btn btn-ghost btn-sm" type="button" data-action="reset-demo">' + ICON.refresh + ' Reset demo data</button>'
            + '<a class="btn btn-ghost btn-sm" href="' + portalHref + '">' + portalLabel + ' ' + ICON.arrowRight + '</a>'
            + '</div>'
            + '</div>'
            + '<p class="demo-admin-note">' + ICON.info + '<span>This admin view is read-only and reflects the demo data saved in this browser. Reset the demo to restore the seeded accounts and reservations.</span></p>'
            + '<section class="stats-grid admin-stats" aria-label="Portal totals">'
            + '<article class="stat-card"><span class="stat-icon stat-icon--purple" aria-hidden="true">' + ICON.users + '</span><span class="stat-copy"><span class="stat-value">' + totalStudents + '</span><span class="stat-label">' + studentProfileLabel + '</span><span class="stat-detail">Registered in the portal</span></span></article>'
            + '<article class="stat-card"><span class="stat-icon stat-icon--orange" aria-hidden="true">' + ICON.calendar + '</span><span class="stat-copy"><span class="stat-value">' + totalEvents + '</span><span class="stat-label">' + eventsPublishedLabel + ' published</span><span class="stat-detail">In the current lineup</span></span></article>'
            + '<article class="stat-card"><span class="stat-icon stat-icon--green" aria-hidden="true">' + ICON.ticket + '</span><span class="stat-copy"><span class="stat-value">' + totalTickets + '</span><span class="stat-label">' + ticketsIssuedLabel + ' issued</span><span class="stat-detail">Across all events</span></span></article>'
            + '</section>'
            + '<section class="admin-section" aria-labelledby="lineup-heading">'
            + '<div class="section-head"><div><h2 id="lineup-heading">Event lineup</h2><p>Every event published to students, with its current reservation count.</p></div><span class="count-pill">' + totalEvents + ' ' + (totalEvents === 1 ? 'event' : 'events') + '</span></div>'
            + '<div class="table-card"><div class="table-container"><table>'
            + '<thead><tr><th scope="col">Event</th><th scope="col">Category</th><th scope="col">Schedule</th><th scope="col">Venue</th><th scope="col">Attending</th></tr></thead>'
            + '<tbody>' + eventRows + '</tbody>'
            + '</table></div></div>'
            + '</section>'
            + '<section class="admin-section" aria-labelledby="reservations-heading">'
            + '<div class="section-head"><div><h2 id="reservations-heading">Recent reservations</h2><p>The latest tickets issued to students, newest first.</p></div><span class="count-pill">' + totalTickets + ' ' + (totalTickets === 1 ? 'ticket' : 'tickets') + '</span></div>'
            + '<div class="table-card"><div class="table-container"><table>'
            + '<thead><tr><th scope="col">Student</th><th scope="col">Registration number</th><th scope="col">Event</th><th scope="col">Ticket code</th><th scope="col">Reserved</th></tr></thead>'
            + '<tbody>' + reservationRows + '</tbody>'
            + '</table></div></div>'
            + '</section>'
            + '</main>';
    }

    function renderNotFoundPage() {
        const student = currentStudent();
        const flash = consumeFlash();

        setPage({
            title: 'Page not found',
            description: 'The requested UniEvent demo page could not be found.',
            bodyClass: ''
        });
        renderNav('login', student);

        return '<main class="container auth-main" id="main-content">'
            + flashHtml(flash)
            + '<div class="table-card"><div class="empty-state">'
            + '<span class="empty-icon" aria-hidden="true">' + ICON.info + '</span>'
            + '<h3>Page not found</h3><p>The page you were looking for does not exist in this demo.</p>'
            + '<a class="btn btn-primary btn-sm" href="' + (student ? '#/dashboard' : '#/login') + '">' + (student ? 'Back to your dashboard' : 'Back to sign in') + '</a>'
            + '</div></div>'
            + '</main>';
    }

    function parseRoute() {
        const raw = String(location.hash || '').replace(/^#\/?/, '');
        const queryIndex = raw.indexOf('?');
        const pathPart = queryIndex === -1 ? raw : raw.slice(0, queryIndex);
        const queryPart = queryIndex === -1 ? '' : raw.slice(queryIndex + 1);
        const segments = pathPart.split('/').filter(Boolean);
        const route = segments[0] ? safeDecode(segments[0]) : 'login';

        return {
            route: route,
            segments: segments,
            params: new URLSearchParams(queryPart)
        };
    }

    function render() {
        const parsed = parseRoute();
        let route = parsed.route;
        let segments = parsed.segments;
        let params = parsed.params;
        let student = currentStudent();

        if (route === 'logout') {
            state.sessionStudentId = null;
            saveState();
            loginError = null;
            loginValues = { registration_number: '', email: '' };
            registerValues = null;
            registerErrors = {};
            pendingFlash = {
                type: 'info',
                title: 'Signed out',
                message: 'You have been signed out of the demo portal.'
            };
            history.replaceState(null, '', '#/login');
            route = 'login';
            segments = ['login'];
            params = new URLSearchParams();
            student = null;
        }

        if ((route === 'login' || route === 'register') && student) {
            history.replaceState(null, '', '#/dashboard');
            route = 'dashboard';
            segments = ['dashboard'];
            params = new URLSearchParams();
        }

        if ((route === 'dashboard' || route === 'ticket') && !student) {
            loginError = null;
            loginValues = { registration_number: '', email: '' };
            pendingFlash = {
                type: 'info',
                title: 'Please sign in',
                message: 'Sign in with your registration number and email to browse events and open your tickets.'
            };
            history.replaceState(null, '', '#/login');
            route = 'login';
            segments = ['login'];
            params = new URLSearchParams();
        }

        if (route !== 'login') {
            loginError = null;
            loginValues = { registration_number: '', email: '' };
        }
        if (route !== 'register') {
            registerValues = null;
            registerErrors = {};
        }

        let html = '';
        if (route === 'login') {
            html = renderLoginPage();
        } else if (route === 'register') {
            html = renderRegisterPage();
        } else if (route === 'dashboard') {
            html = renderDashboardPage();
        } else if (route === 'ticket') {
            html = renderTicketPage(segments[1] ? safeDecode(segments[1]) : '', params);
        } else if (route === 'admin') {
            html = renderAdminPage();
        } else {
            html = renderNotFoundPage();
        }

        app.innerHTML = html;

        const activeStudent = currentStudent();
        renderNav(route, activeStudent);
        if (brandLink) {
            brandLink.setAttribute('href', activeStudent ? '#/dashboard' : '#/login');
        }

        if (route === 'dashboard' && params.get('focus') === 'tickets') {
            setTimeout(function () {
                const tickets = document.getElementById('my-tickets');
                if (tickets) {
                    tickets.scrollIntoView({ block: 'start' });
                }
            }, 0);
        } else {
            window.scrollTo(0, 0);
        }
    }

    function pdfAscii(value) {
        let text = String(value == null ? '' : value);
        if (typeof text.normalize === 'function') {
            text = text.normalize('NFKD').replace(/[\u0300-\u036f]/g, '');
        }
        return text
            .replace(/[\u2018\u2019\u201A\u201B]/g, "'")
            .replace(/[\u201C\u201D\u201E\u201F]/g, '"')
            .replace(/[\u2013\u2014\u2212]/g, '-')
            .replace(/\u2026/g, '...')
            .replace(/\u00A0/g, ' ')
            .replace(/[\u2022\u00B7]/g, '-')
            .replace(/\u00AE/g, '(R)')
            .replace(/\u00A9/g, '(C)')
            .replace(/\u2122/g, '(TM)')
            .replace(/[^\x20-\x7E\n\r\t]/g, '?')
            .replace(/\s+/g, ' ')
            .trim();
    }

    function pdfEscape(value) {
        return pdfAscii(value)
            .replace(/\\/g, '\\\\')
            .replace(/\(/g, '\\(')
            .replace(/\)/g, '\\)');
    }

    function pdfWrap(value, maxCharacters) {
        const words = pdfAscii(value).split(/\s+/).filter(Boolean);
        const lines = [];
        let current = '';

        words.forEach(function (word) {
            const candidate = current === '' ? word : current + ' ' + word;
            if (candidate.length > maxCharacters && current !== '') {
                lines.push(current);
                current = word;
            } else {
                current = candidate;
            }
        });

        if (current !== '') {
            lines.push(current);
        }

        return lines.length ? lines : [''];
    }

    function pdfNumber(value, digits) {
        return Number(value).toFixed(typeof digits === 'number' ? digits : 2);
    }

    function pdfRect(x, y, width, height, color) {
        return color.map(function (channel) {
            return pdfNumber(channel, 3);
        }).join(' ') + ' rg ' + pdfNumber(x) + ' ' + pdfNumber(y) + ' ' + pdfNumber(width) + ' ' + pdfNumber(height) + ' re f\n';
    }

    function pdfStrokeRect(x, y, width, height, color, lineWidth) {
        return 'q ' + color.map(function (channel) {
            return pdfNumber(channel, 3);
        }).join(' ') + ' RG ' + pdfNumber(lineWidth) + ' w ' + pdfNumber(x) + ' ' + pdfNumber(y) + ' ' + pdfNumber(width) + ' ' + pdfNumber(height) + ' re S Q\n';
    }

    function pdfLine(x1, y1, x2, y2, color, lineWidth, dash) {
        return 'q ' + color.map(function (channel) {
            return pdfNumber(channel, 3);
        }).join(' ') + ' RG ' + pdfNumber(lineWidth) + ' w ' + (dash ? dash + ' ' : '') + pdfNumber(x1) + ' ' + pdfNumber(y1) + ' m ' + pdfNumber(x2) + ' ' + pdfNumber(y2) + ' l S Q\n';
    }

    function pdfText(font, size, color, x, y, text, characterSpacing) {
        return 'BT /' + font + ' ' + pdfNumber(size) + ' Tf ' + color.map(function (channel) {
            return pdfNumber(channel, 3);
        }).join(' ') + ' rg ' + pdfNumber(characterSpacing || 0) + ' Tc 1 0 0 1 ' + pdfNumber(x) + ' ' + pdfNumber(y) + ' Tm (' + pdfEscape(text) + ') Tj ET\n';
    }

    function buildTicketPdf(ticket) {
        const pageWidth = 841.89;
        const pageHeight = 595.28;

        const purple = [0.416, 0.051, 0.678];
        const purpleDeep = [0.235, 0.031, 0.392];
        const purpleSoft = [0.957, 0.937, 0.992];
        const orange = [1.000, 0.478, 0.000];
        const ink = [0.141, 0.110, 0.192];
        const muted = [0.435, 0.396, 0.486];
        const line = [0.902, 0.871, 0.953];
        const white = [1.000, 1.000, 1.000];
        const stubText = [0.925, 0.890, 0.965];
        const barcode = [0.945, 0.918, 0.998];

        let content = '';

        content += pdfRect(0, 0, pageWidth, pageHeight, purpleSoft);
        content += pdfRect(36, 36, pageWidth - 72, pageHeight - 72, white);
        content += pdfRect(36, 36, 220, pageHeight - 72, purple);
        content += pdfRect(36, pageHeight - 44, pageWidth - 72, 8, orange);
        content += pdfStrokeRect(36, 36, pageWidth - 72, pageHeight - 72, line, 1.2);

        content += pdfText('F2', 27, white, 64, 500, 'UniEvent', 0.2);
        content += pdfText('F1', 8.5, stubText, 64, 482, 'CAMPUS EVENTS, SIMPLIFIED', 1.1);
        content += pdfLine(64, 462, 228, 462, [0.580, 0.420, 0.760], 0.7);
        content += pdfText('F2', 12, white, 64, 424, 'ADMIT ONE', 2.2);
        content += pdfText('F1', 8.5, stubText, 64, 406, 'Official student entry ticket', 0);
        content += pdfLine(64, 340, 228, 340, [0.580, 0.420, 0.760], 0.7);
        content += pdfText('F1', 8, stubText, 64, 205, 'ENTRY CODE', 1.2);
        content += pdfText('F2', 16, white, 64, 184, ticket.ticket_code, 0.4);
        content += pdfText('F1', 7.5, stubText, 64, 162, 'PRESENT THIS TICKET AT THE ENTRANCE', 0.5);

        const barcodeSeed = pdfAscii(ticket.ticket_code);
        let barX = 64.0;
        for (let index = 0; index < 28; index++) {
            const first = barcodeSeed.charCodeAt(index % Math.max(barcodeSeed.length, 1)) || 0;
            const second = barcodeSeed.charCodeAt((index + 7) % Math.max(barcodeSeed.length, 1)) || 0;
            const barWidth = 2.0 + (first % 4);
            const barHeight = 34.0 + (second % 30);
            if (index % 2 === 0) {
                content += pdfRect(barX, 68, barWidth, barHeight, barcode);
            }
            barX += barWidth + 2.0;
        }
        content += pdfText('F1', 6.5, stubText, 64, 52, 'UNIEVENT / ' + String(ticket.ticket_code).toUpperCase(), 0.4);

        content += pdfLine(256, 56, 256, pageHeight - 56, [0.720, 0.620, 0.860], 1.0, '[4 4] 0 d');

        content += pdfText('F2', 8.5, orange, 290, 518, 'OFFICIAL ENTRY TICKET', 1.3);

        let titleLines = pdfWrap(ticket.title, 34);
        if (titleLines.length > 2) {
            titleLines = titleLines.slice(0, 2);
            titleLines[1] = titleLines[1].slice(0, 30).replace(/\s+$/, '') + '...';
        }

        let titleBaseline = 478.0;
        let lastTitleBaseline = titleBaseline;
        titleLines.forEach(function (titleLine) {
            content += pdfText('F2', 24, purpleDeep, 290, titleBaseline, titleLine, 0);
            lastTitleBaseline = titleBaseline;
            titleBaseline -= 29;
        });

        const pillY = lastTitleBaseline - 32;
        const categoryLabel = pdfAscii(ticket.category).toUpperCase();
        const pillWidth = Math.max(96.0, 14.0 + categoryLabel.length * 5.6);
        content += pdfRect(290, pillY, pillWidth, 22, orange);
        content += pdfText('F2', 8.5, white, 301, pillY + 7.2, categoryLabel, 0.8);

        const rowOneLabel = pillY - 38;
        const rowOneValue = rowOneLabel - 17;
        const rowTwoLabel = rowOneValue - 42;
        const rowTwoValue = rowTwoLabel - 17;
        const rowThreeLabel = rowTwoValue - 42;
        const rowThreeValue = rowThreeLabel - 17;

        content += pdfText('F1', 7.5, muted, 290, rowOneLabel, 'ATTENDEE', 1.1);
        content += pdfText('F2', 12, ink, 290, rowOneValue, ticket.student_name, 0);
        content += pdfText('F1', 7.5, muted, 560, rowOneLabel, 'REGISTRATION NUMBER', 1.1);
        content += pdfText('F2', 11, ink, 560, rowOneValue, ticket.registration_number, 0.2);

        content += pdfText('F1', 7.5, muted, 290, rowTwoLabel, 'DATE', 1.1);
        content += pdfText('F2', 12, ink, 290, rowTwoValue, formatDate(ticket.event_date, 'l, j F Y'), 0);
        content += pdfText('F1', 7.5, muted, 560, rowTwoLabel, 'TIME', 1.1);
        content += pdfText('F2', 12, ink, 560, rowTwoValue, formatEventTime(ticket.start_time, ticket.end_time), 0);

        content += pdfText('F1', 7.5, muted, 290, rowThreeLabel, 'VENUE', 1.1);
        const venueLines = pdfWrap(ticket.venue, 54);
        let venueBaseline = rowThreeValue;
        venueLines.slice(0, 2).forEach(function (venueLine) {
            content += pdfText('F2', 11, ink, 290, venueBaseline, venueLine, 0);
            venueBaseline -= 13;
        });
        content += pdfText('F1', 7.5, muted, 560, rowThreeLabel, 'COURSE / YEAR', 1.1);
        content += pdfText('F2', 11, ink, 560, rowThreeValue, ticket.course + ' / ' + formatYear(ticket.year_of_study), 0);

        content += pdfLine(290, 196, 806, 196, [0.850, 0.820, 0.920], 0.8, '[3 3] 0 d');
        const footerNote = pdfWrap('Present this ticket at the entrance. It is valid for one entry, is non-transferable, and may be checked against your student ID.', 100);
        let footerBaseline = 174.0;
        footerNote.slice(0, 2).forEach(function (footerLine) {
            content += pdfText('F1', 9, muted, 290, footerBaseline, footerLine, 0);
            footerBaseline -= 14;
        });
        content += pdfText('F1', 7.5, muted, 290, 122, 'BOOKED ON', 1.1);
        content += pdfText('F2', 10, ink, 290, 106, formatRegisteredAt(ticket.registered_at), 0);
        content += pdfText('F1', 7.5, muted, 560, 122, 'BOOKING REFERENCE', 1.1);
        content += pdfText('F2', 10, ink, 560, 106, ticket.ticket_code, 0.3);
        content += pdfText('F1', 7.5, muted, 290, 72, 'UniEvent - University Event Registration System', 0.3);

        const objects = {
            1: '<< /Type /Catalog /Pages 2 0 R >>',
            2: '<< /Type /Pages /Kids [3 0 R] /Count 1 >>',
            3: '<< /Type /Page /Parent 2 0 R /MediaBox [0 0 ' + pdfNumber(pageWidth) + ' ' + pdfNumber(pageHeight) + '] /Resources << /Font << /F1 4 0 R /F2 5 0 R >> >> /Contents 6 0 R >>',
            4: '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica /Encoding /WinAnsiEncoding >>',
            5: '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica-Bold /Encoding /WinAnsiEncoding >>',
            6: '<< /Length ' + content.length + ' >>\nstream\n' + content + 'endstream'
        };

        let pdf = '%PDF-1.4\n%UniEvent Ticket\n';
        const offsets = [0];

        for (let index = 1; index <= 6; index++) {
            offsets[index] = pdf.length;
            pdf += index + ' 0 obj\n' + objects[index] + '\nendobj\n';
        }

        const xrefOffset = pdf.length;
        pdf += 'xref\n';
        pdf += '0 7\n';
        pdf += '0000000000 65535 f \n';
        for (let index = 1; index <= 6; index++) {
            pdf += String(offsets[index]).padStart(10, '0') + ' 00000 n \n';
        }
        pdf += 'trailer\n';
        pdf += '<< /Size 7 /Root 1 0 R >>\n';
        pdf += 'startxref\n';
        pdf += xrefOffset + '\n';
        pdf += '%%EOF';

        return pdf;
    }

    function pdfFilename(ticket) {
        const base = String(ticket.title || 'Ticket')
            .replace(/[^A-Za-z0-9]+/g, '-')
            .replace(/^-+|-+$/g, '') || 'Ticket';
        return 'UniEvent-' + base + '-' + ticket.ticket_code + '.pdf';
    }

    function downloadTicketPdf(ticket) {
        const pdf = buildTicketPdf(ticket);
        const bytes = new TextEncoder().encode(pdf);
        const blob = new Blob([bytes], { type: 'application/pdf' });
        const url = URL.createObjectURL(blob);
        const link = document.createElement('a');

        link.href = url;
        link.download = pdfFilename(ticket);
        link.style.display = 'none';
        document.body.appendChild(link);
        link.click();
        link.remove();

        setTimeout(function () {
            URL.revokeObjectURL(url);
        }, 1500);
    }

    function navigate(hash) {
        if (location.hash === hash) {
            render();
            return;
        }
        location.hash = hash;
    }

    function handleLogin(registrationNumber, email) {
        const registration = String(registrationNumber || '').trim();
        const address = String(email || '').trim();
        const messages = [];

        if (!registration || !address) {
            messages.push('Enter both your registration number and email address.');
        } else if (!isValidEmail(address)) {
            messages.push('Enter the email address linked to your student profile.');
        }

        let student = null;
        if (!messages.length) {
            student = state.students.find(function (item) {
                return item.registration_number.toLowerCase() === registration.toLowerCase()
                    && item.email.toLowerCase() === address.toLowerCase();
            });
            if (!student) {
                messages.push('We could not find that profile. Check your registration number and email, or create a student profile if you are new.');
            }
        }

        if (messages.length) {
            loginError = {
                title: 'We could not sign you in',
                messages: messages
            };
            loginValues = {
                registration_number: registration,
                email: address
            };
            render();
            return;
        }

        state.sessionStudentId = student.id;
        saveState();
        loginError = null;
        loginValues = { registration_number: '', email: '' };
        pendingFlash = {
            type: 'success',
            title: 'Welcome back, ' + studentFirstName(student.student_name) + '.',
            message: 'Browse the event lineup and reserve your next campus experience.'
        };
        navigate('#/dashboard');
    }

    function handleDemoLogin(studentId) {
        const student = state.students.find(function (item) {
            return item.id === Number(studentId) && item.demo;
        });

        if (!student) {
            pendingFlash = {
                type: 'error',
                title: 'Demo account unavailable',
                message: 'Reset the demo to restore the seeded accounts.'
            };
            render();
            return;
        }

        state.sessionStudentId = student.id;
        saveState();
        loginError = null;
        loginValues = { registration_number: '', email: '' };
        pendingFlash = {
            type: 'success',
            title: 'Welcome back, ' + studentFirstName(student.student_name) + '.',
            message: 'Browse the event lineup and reserve your next campus experience.'
        };
        navigate('#/dashboard');
    }

    function handleRegister(data) {
        const values = {
            student_name: String(data.student_name || '').trim(),
            registration_number: String(data.registration_number || '').trim(),
            email: String(data.email || '').trim(),
            course: String(data.course || '').trim(),
            year_of_study: String(data.year_of_study || '').trim()
        };
        const errors = {};

        if (values.student_name === '') {
            errors.student_name = 'Enter your full name.';
        } else if (values.student_name.length < 2 || values.student_name.length > 100) {
            errors.student_name = 'Your name must be between 2 and 100 characters.';
        } else if (!/^[\p{L}\p{M}' .-]+$/u.test(values.student_name)) {
            errors.student_name = 'Use letters, spaces, apostrophes, hyphens or full stops only.';
        }

        if (values.registration_number === '') {
            errors.registration_number = 'Enter your university registration number.';
        } else if (!/^[A-Za-z0-9][A-Za-z0-9\-\/. _]{2,29}$/.test(values.registration_number)) {
            errors.registration_number = 'Use 3 to 30 letters, numbers, spaces, full stops, slashes, hyphens or underscores.';
        }

        if (values.email === '') {
            errors.email = 'Enter your email address.';
        } else if (!isValidEmail(values.email)) {
            errors.email = 'Enter a valid email address, for example name@university.ac.ke.';
        }

        if (COURSES.indexOf(values.course) === -1) {
            errors.course = 'Select your course.';
        }

        if (YEARS.indexOf(values.year_of_study) === -1) {
            errors.year_of_study = 'Select your year of study.';
        }

        if (!errors.registration_number && state.students.some(function (student) {
            return student.registration_number.toLowerCase() === values.registration_number.toLowerCase();
        })) {
            errors.registration_number = 'That registration number already has a profile. Sign in instead.';
        }

        if (!errors.email && state.students.some(function (student) {
            return student.email.toLowerCase() === values.email.toLowerCase();
        })) {
            errors.email = 'That email is already linked to a profile. Sign in instead.';
        }

        if (Object.keys(errors).length) {
            registerValues = values;
            registerErrors = errors;
            render();
            return;
        }

        const student = {
            id: nextId(state.students),
            student_name: values.student_name,
            registration_number: values.registration_number,
            email: values.email,
            course: values.course,
            year_of_study: Number(values.year_of_study),
            demo: false,
            created_at: new Date().toISOString()
        };

        state.students.push(student);
        state.sessionStudentId = student.id;
        saveState();
        registerValues = null;
        registerErrors = {};
        pendingFlash = {
            type: 'success',
            title: 'Your profile is ready, ' + studentFirstName(student.student_name) + '.',
            message: 'Browse the event lineup, reserve a place, and download your ticket instantly.'
        };
        navigate('#/dashboard');
    }

    function handleResetDemo() {
        if (!window.confirm('Reset all demo data? This clears profiles, reservations, and tickets created in this browser.')) {
            return;
        }

        try {
            localStorage.removeItem(STORAGE_KEY);
        } catch (error) {
            storageAvailable = false;
        }

        state = createSeedState();
        saveState();
        loginError = null;
        loginValues = { registration_number: '', email: '' };
        registerValues = null;
        registerErrors = {};
        pendingFlash = {
            type: 'info',
            title: 'Demo reset',
            message: 'The demo accounts and event lineup have been restored.'
        };
        history.replaceState(null, '', '#/login');
        render();
    }

    function openReserveDialog(eventId) {
        const student = currentStudent();
        const event = getEvent(eventId);
        if (!student || !event) {
            return;
        }

        if (isEventPast(event)) {
            pendingFlash = {
                type: 'error',
                title: 'This event has ended',
                message: 'Registration for "' + event.title + '" is now closed.'
            };
            render();
            return;
        }

        const existing = registrationFor(student.id, event.id);
        if (existing) {
            navigate('#/ticket/' + encodeURIComponent(existing.ticket_code));
            return;
        }

        const conflict = findConflict(student.id, event);
        if (conflict) {
            pendingFlash = {
                type: 'error',
                title: 'That event clashes with your schedule',
                message: event.title + ' runs ' + formatEventTime(event.start_time, event.end_time)
                    + ' on ' + formatDate(event.event_date, 'D, j M Y')
                    + ' and overlaps with ' + conflict.title
                    + ' (' + formatEventTime(conflict.start_time, conflict.end_time) + ').'
                    + ' You can only attend one event at a time, so choose the one you want to keep.'
            };
            render();
            return;
        }

        activeReserveEventId = event.id;
        if (dialogEvent) {
            dialogEvent.textContent = formatDate(event.event_date, 'D, j M Y')
                + ' at ' + formatEventTime(event.start_time, event.end_time)
                + ' - ' + event.venue;
        }
        if (confirmEnroll) {
            confirmEnroll.disabled = false;
            confirmEnroll.textContent = 'Reserve spot';
        }

        if (dialog && typeof dialog.showModal === 'function') {
            if (!dialog.open) {
                dialog.showModal();
            }
        } else if (window.confirm('Reserve your spot for ' + event.title + '?')) {
            confirmReservation();
        }
    }

    function confirmReservation() {
        const eventId = activeReserveEventId;
        const student = currentStudent();
        const event = getEvent(eventId);

        if (dialog && dialog.open && typeof dialog.close === 'function') {
            dialog.close();
        }
        activeReserveEventId = null;

        if (!student || !event) {
            return;
        }

        if (isEventPast(event)) {
            pendingFlash = {
                type: 'error',
                title: 'This event has ended',
                message: 'Registration for "' + event.title + '" is now closed.'
            };
            render();
            return;
        }

        const existing = registrationFor(student.id, event.id);
        if (existing) {
            navigate('#/ticket/' + encodeURIComponent(existing.ticket_code));
            return;
        }

        const conflict = findConflict(student.id, event);
        if (conflict) {
            pendingFlash = {
                type: 'error',
                title: 'That event clashes with your schedule',
                message: event.title + ' overlaps with ' + conflict.title
                    + ' (' + formatEventTime(conflict.start_time, conflict.end_time) + ').'
                    + ' You can only attend one event at a time.'
            };
            render();
            return;
        }

        const registration = {
            id: nextId(state.registrations),
            student_id: student.id,
            event_id: event.id,
            ticket_code: generateTicketCode(),
            registered_at: new Date().toISOString()
        };

        state.registrations.push(registration);
        saveState();
        pendingFlash = {
            type: 'success',
            title: 'You are registered for ' + event.title + '.',
            message: 'Your ticket is ready. Download the PDF or print it before the event.'
        };
        navigate('#/ticket/' + encodeURIComponent(registration.ticket_code) + '?new=1');
    }

    function closeReserveDialog() {
        if (dialog && dialog.open && typeof dialog.close === 'function') {
            dialog.close();
        }
        activeReserveEventId = null;
    }

    function scrollToTickets() {
        const tickets = document.getElementById('my-tickets');
        if (tickets) {
            tickets.scrollIntoView({ block: 'start' });
        }
    }

    document.addEventListener('click', function (event) {
        if (!(event.target instanceof Element)) {
            return;
        }

        const actionElement = event.target.closest('[data-action]');
        if (actionElement) {
            const action = actionElement.getAttribute('data-action');
            if (action === 'demo-login') {
                event.preventDefault();
                handleDemoLogin(actionElement.getAttribute('data-student-id'));
                return;
            }
            if (action === 'reserve') {
                event.preventDefault();
                openReserveDialog(actionElement.getAttribute('data-event-id'));
                return;
            }
            if (action === 'download-pdf') {
                event.preventDefault();
                const ticket = buildTicketFromCode(actionElement.getAttribute('data-code') || '');
                if (ticket) {
                    downloadTicketPdf(ticket);
                }
                return;
            }
            if (action === 'print-ticket') {
                event.preventDefault();
                window.print();
                return;
            }
            if (action === 'reset-demo') {
                event.preventDefault();
                handleResetDemo();
                return;
            }
            if (action === 'cancel-dialog') {
                event.preventDefault();
                closeReserveDialog();
                return;
            }
            if (action === 'scroll-tickets') {
                event.preventDefault();
                scrollToTickets();
                return;
            }
        }

        const scrollLink = event.target.closest('[data-scroll]');
        if (scrollLink && parseRoute().route === 'dashboard') {
            event.preventDefault();
            scrollToTickets();
        }
    });

    document.addEventListener('submit', function (event) {
        const form = event.target;
        if (!(form instanceof HTMLFormElement)) {
            return;
        }

        if (form.id === 'loginForm') {
            event.preventDefault();
            const data = new FormData(form);
            handleLogin(data.get('registration_number'), data.get('email'));
            return;
        }

        if (form.id === 'registerForm') {
            event.preventDefault();
            const data = new FormData(form);
            handleRegister({
                student_name: data.get('student_name'),
                registration_number: data.get('registration_number'),
                email: data.get('email'),
                course: data.get('course'),
                year_of_study: data.get('year_of_study')
            });
        }
    });

    if (dialog) {
        dialog.addEventListener('click', function (event) {
            if (event.target === dialog) {
                closeReserveDialog();
            }
        });

        dialog.addEventListener('close', function () {
            activeReserveEventId = null;
            if (confirmEnroll) {
                confirmEnroll.disabled = false;
                confirmEnroll.textContent = 'Reserve spot';
            }
        });
    }

    if (confirmEnroll) {
        confirmEnroll.addEventListener('click', function (event) {
            event.preventDefault();
            confirmReservation();
        });
    }

    function boot() {
        const year = document.getElementById('footerYear');
        if (year) {
            year.textContent = String(new Date().getFullYear());
        }

        if (!location.hash || location.hash === '#') {
            history.replaceState(null, '', '#/' + (state.sessionStudentId ? 'dashboard' : 'login'));
        }

        window.addEventListener('hashchange', render);
        render();
    }

    boot();
})();
