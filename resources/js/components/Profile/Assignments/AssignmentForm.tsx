import { Link, useForm } from '@inertiajs/react';
import type {SubmitEvent } from 'react';

type Assignment = {
    id: number;
    title: string;
    description: string | null;
    locale: string;
    calendar_event_id: number;
    assigned_member_id: number;
    is_important: boolean;
};

type CalendarEventOption = {
    id: number;
    title: string;
    start_datetime: string;
};

type MemberOption = {
    id: number;
    name: string;
};

type AssignmentFormProps = {
    assignment?: Assignment;
    calendarEvents: CalendarEventOption[];
    members: MemberOption[];
    onCancel?: () => void;
    onSuccess?: () => void;
};

type AssignmentFormData = {
    title: string;
    description: string;
    locale: string;
    calendar_event_id: number | '';
    assigned_member_id: number | '';
    is_important: boolean;
};

export default function AssignmentForm({ assignment, calendarEvents, members, onCancel, onSuccess }: AssignmentFormProps) {
    const form = useForm<AssignmentFormData>({
        title: assignment?.title ?? '',
        description: assignment?.description ?? '',
        locale: assignment?.locale ?? 'da',
        calendar_event_id: assignment?.calendar_event_id ?? '',
        assigned_member_id: assignment?.assigned_member_id ?? '',
        is_important: assignment?.is_important ?? false,
    });

    const submit = (event: SubmitEvent<HTMLFormElement>) => {
        event.preventDefault();

        if (assignment) {
            const updateRoute = route('profile.assignments.update', { assignment: assignment.id });
            if (onSuccess) {
                form.put(updateRoute, { onSuccess });
            } else {
                form.put(updateRoute);
            }
            return;
        }

        form.post(route('profile.assignments.store'));
    };

    return (
        <form onSubmit={submit} className="max-w-2xl space-y-5">
            <div>
                <label htmlFor="assignment-title" className="mb-1 block font-medium">
                    Titel
                </label>
                <input
                    id="assignment-title"
                    value={form.data.title}
                    onChange={(event) => form.setData('title', event.target.value)}
                    required
                    maxLength={255}
                    className="w-full rounded border p-2"
                />
                {form.errors.title && (
                    <p role="alert" className="text-red-600">
                        {form.errors.title}
                    </p>
                )}
            </div>

            <div>
                <label htmlFor="assignment-description" className="mb-1 block font-medium">
                    Beskrivelse
                </label>
                <textarea
                    id="assignment-description"
                    value={form.data.description}
                    onChange={(event) => form.setData('description', event.target.value)}
                    className="w-full rounded border p-2"
                    rows={4}
                />
                {form.errors.description && (
                    <p role="alert" className="text-red-600">
                        {form.errors.description}
                    </p>
                )}
            </div>

            <div>
                <label htmlFor="assignment-event" className="mb-1 block font-medium">
                    Kalenderbegivenhed
                </label>
                <select
                    id="assignment-event"
                    value={form.data.calendar_event_id}
                    onChange={(event) => form.setData('calendar_event_id', event.target.value ? Number(event.target.value) : '')}
                    required
                    className="w-full rounded border p-2"
                >
                    <option value="">Vælg en begivenhed</option>
                    {calendarEvents.map((calendarEvent) => (
                        <option key={calendarEvent.id} value={calendarEvent.id}>
                            {calendarEvent.title}
                        </option>
                    ))}
                </select>
                {form.errors.calendar_event_id && (
                    <p role="alert" className="text-red-600">
                        {form.errors.calendar_event_id}
                    </p>
                )}
            </div>

            <div>
                <label htmlFor="assignment-member" className="mb-1 block font-medium">
                    Tildel til
                </label>
                <select
                    id="assignment-member"
                    value={form.data.assigned_member_id}
                    onChange={(event) => form.setData('assigned_member_id', event.target.value ? Number(event.target.value) : '')}
                    required
                    className="w-full rounded border p-2"
                >
                    <option value="">Vælg et familiemedlem</option>
                    {members.map((member) => (
                        <option key={member.id} value={member.id}>
                            {member.name}
                        </option>
                    ))}
                </select>
                {form.errors.assigned_member_id && (
                    <p role="alert" className="text-red-600">
                        {form.errors.assigned_member_id}
                    </p>
                )}
            </div>

            <input type="hidden" name="locale" value={form.data.locale} />
            {form.errors.locale && (
                <p role="alert" className="text-red-600">
                    {form.errors.locale}
                </p>
            )}

            <label className="flex items-center gap-2">
                <input type="checkbox" checked={form.data.is_important} onChange={(event) => form.setData('is_important', event.target.checked)} />
                Vigtig opgave
            </label>

            <div className="flex items-center gap-4">
                <button type="submit" disabled={form.processing} className="rounded bg-blue-800 px-4 py-2 text-white disabled:opacity-50">
                    {form.processing ? 'Gemmer…' : 'Gem opgave'}
                </button>
                {onCancel ? (
                    <button type="button" onClick={onCancel} className="text-blue-800">
                        Annuller
                    </button>
                ) : (
                    <Link href={route('profile.assignments.index')} className="text-blue-800">
                        Annuller
                    </Link>
                )}
            </div>
        </form>
    );
}
