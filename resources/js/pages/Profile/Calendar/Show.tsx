import { Link } from '@inertiajs/react';
import { ArrowLeft, Bell, CalendarDays, Clock3, MapPin, Repeat2 } from 'lucide-react';
import ProfileOverviewLayout from '@/layouts/profile/profile-layout';

type Event = {
    title: string;
    start_datetime: string;
    end_datetime: string | null;
    is_all_day: boolean | number;
    location: string | null;
    has_reminder: boolean | number | null;
    reminder_minutes_before: number | null;
    is_recurring: boolean | number;
    recurrence_pattern: string | null;
    is_archived: boolean | number | null;
};

interface EventProps {
    event: Event;
}

function formatDateTime(value: string, allDay: boolean): string {
    const date = new Date(value);
    if (Number.isNaN(date.getTime())) return value;

    return new Intl.DateTimeFormat('da-DK', {
        dateStyle: 'long',
        ...(allDay ? {} : { timeStyle: 'short' }),
    }).format(date);
}

function recurrenceLabel(pattern: string | null): string {
    switch (pattern?.toLowerCase()) {
        case 'daily': return 'Dagligt';
        case 'weekly': return 'Ugentligt';
        case 'monthly': return 'Månedligt';
        case 'yearly': return 'Årligt';
        default: return pattern || 'Gentages';
    }
}

export default function Show({ event }: EventProps) {
    const allDay = Boolean(event.is_all_day);

    return (
        <ProfileOverviewLayout title={event.title}>
            <article className="mx-auto max-w-4xl space-y-6">
                <Link
                    href={route('profile.calendar.index')}
                    className="inline-flex min-h-11 items-center gap-2 text-sm font-semibold text-blue-800 hover:text-blue-950 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-800"
                >
                    <ArrowLeft aria-hidden="true" className="size-4" />
                    Tilbage til kalenderen
                </Link>

                <header className="rounded-xl border border-blue-300 bg-gradient-to-br from-blue-500 to-blue-900 px-6 py-8 text-white shadow-md sm:px-10 sm:py-10">
                    <p className="text-sm font-semibold uppercase tracking-wide text-blue-100">Kalenderbegivenhed</p>
                    <h1 className="mt-3 break-words text-3xl font-bold leading-tight sm:text-4xl">{event.title}</h1>
                    <div className="mt-5 flex flex-wrap gap-2 text-sm font-medium">
                        <span className="rounded-full bg-white/20 px-3 py-1">{allDay ? 'Hele dagen' : 'Begivenhed'}</span>
                        {Boolean(event.is_archived) && <span className="rounded-full bg-white/20 px-3 py-1">Arkiveret</span>}
                    </div>
                </header>

                <section aria-labelledby="event-details" className="rounded-xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
                    <h2 id="event-details" className="text-xl font-bold text-blue-950">Detaljer</h2>
                    <dl className="mt-6 grid gap-x-10 gap-y-7 sm:grid-cols-2">
                        <div className="flex items-start gap-3">
                            <CalendarDays aria-hidden="true" className="mt-0.5 size-5 shrink-0 text-blue-700" />
                            <div>
                                <dt className="text-sm font-medium text-slate-600">Start</dt>
                                <dd className="mt-1 font-semibold text-slate-900">
                                    <time dateTime={event.start_datetime}>{formatDateTime(event.start_datetime, allDay)}</time>
                                </dd>
                            </div>
                        </div>
                        <div className="flex items-start gap-3">
                            <Clock3 aria-hidden="true" className="mt-0.5 size-5 shrink-0 text-blue-700" />
                            <div>
                                <dt className="text-sm font-medium text-slate-600">Slut</dt>
                                <dd className="mt-1 font-semibold text-slate-900">
                                    {event.end_datetime
                                        ? <time dateTime={event.end_datetime}>{formatDateTime(event.end_datetime, allDay)}</time>
                                        : 'Ikke angivet'}
                                </dd>
                            </div>
                        </div>
                        <div className="flex items-start gap-3">
                            <MapPin aria-hidden="true" className="mt-0.5 size-5 shrink-0 text-blue-700" />
                            <div>
                                <dt className="text-sm font-medium text-slate-600">Sted</dt>
                                <dd className="mt-1 break-words font-semibold text-slate-900">{event.location || 'Ikke angivet'}</dd>
                            </div>
                        </div>
                        <div className="flex items-start gap-3">
                            <Bell aria-hidden="true" className="mt-0.5 size-5 shrink-0 text-blue-700" />
                            <div>
                                <dt className="text-sm font-medium text-slate-600">Påmindelse</dt>
                                <dd className="mt-1 font-semibold text-slate-900">
                                    {event.has_reminder
                                        ? event.reminder_minutes_before != null
                                            ? `${event.reminder_minutes_before} minutter før`
                                            : 'Slået til'
                                        : 'Ingen påmindelse'}
                                </dd>
                            </div>
                        </div>
                        <div className="flex items-start gap-3">
                            <Repeat2 aria-hidden="true" className="mt-0.5 size-5 shrink-0 text-blue-700" />
                            <div>
                                <dt className="text-sm font-medium text-slate-600">Gentagelse</dt>
                                <dd className="mt-1 font-semibold text-slate-900">
                                    {event.is_recurring ? recurrenceLabel(event.recurrence_pattern) : 'Gentages ikke'}
                                </dd>
                            </div>
                        </div>
                    </dl>
                </section>
                <section>
                    <div className="calendar-actions flex gap-4">
                        <button
                            type="button"
                            className="px-4 py-2 bg-blue-700 text-white rounded-md hover:bg-blue-800 transition-colors"
                        >
                            Rediger
                        </button>
                        <button
                            type="button"
                            className="px-4 py-2 bg-red-700 text-white rounded-md hover:bg-red-800 transition-colors"
                        >
                            Slet
                        </button>
                        <button
                            type="button"
                            className="px-4 py-2 bg-yellow-700 text-white rounded-md hover:bg-yellow-800 transition-colors"
                        >
                            Dupliker
                        </button>
                        <button
                            type="button"
                            className="px-4 py-2 bg-yellow-700 text-white rounded-md hover:bg-yellow-800 transition-colors"
                        >
                            Arkiver
                        </button>
                        <button
                            type="button"
                            className="px-4 py-2 bg-green-700 text-white rounded-md hover:bg-green-800 transition-colors"
                        >
                            Tilføj påmindelse
                        </button>
                    </div>
                </section>
            </article>
        </ProfileOverviewLayout>
    );
}
