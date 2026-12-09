import ProfileOverviewLayout from '@/layouts/profile/profile-layout';
import { Link, router } from '@inertiajs/react';

type Assignment = {
    id: number;
    title: string;
    description: string | null;
    locale: string;
    is_completed: boolean;
    is_archived: boolean;
    is_important: boolean;
    completed_at: string | null;
    archived_at: string | null;
    calendar_event?: { title: string } | null;
    assigned_member?: { name: string } | null;
};

export default function Show({ assignment }: { assignment: Assignment }) {
    return (
        <ProfileOverviewLayout title={assignment.title}>
            <article className="mx-auto max-w-5xl space-y-6 p-6">
                <header className="flex flex-wrap items-start justify-between gap-4">
                    <div>
                        <h1 className="text-3xl font-bold">{assignment.title}</h1>
                        <p className="mt-2 text-gray-700">
                            {assignment.calendar_event?.title ?? 'Ukendt begivenhed'} · {assignment.assigned_member?.name ?? 'Ikke tildelt'}
                        </p>
                    </div>
                    <div className="flex flex-wrap gap-3">
                        <Link href={route('profile.assignments.edit', { assignment: assignment.id })} className="text-blue-800 underline">
                            Rediger
                        </Link>
                        <button
                            type="button"
                            className="text-blue-800 underline"
                            onClick={() => router.patch(route('profile.assignments.complete', { assignment: assignment.id }))}
                        >
                            {assignment.is_completed ? 'Genåbn' : 'Fuldfør'}
                        </button>
                        <button
                            type="button"
                            className="text-blue-800 underline"
                            onClick={() => router.patch(route('profile.assignments.archive', { assignment: assignment.id }))}
                        >
                            {assignment.is_archived ? 'Gendan' : 'Arkivér'}
                        </button>
                        <button
                            type="button"
                            className="text-red-700 underline"
                            onClick={() => router.delete(route('profile.assignments.destroy', { assignment: assignment.id }))}
                        >
                            Slet
                        </button>
                    </div>
                </header>

                {assignment.is_important && <p className="font-semibold text-amber-700">Vigtig opgave</p>}
                <p className="whitespace-pre-wrap">{assignment.description || 'Ingen beskrivelse.'}</p>
                <dl className="grid gap-2 sm:grid-cols-2">
                    <dt className="font-semibold">Status</dt>
                    <dd>{assignment.is_completed ? 'Fuldført' : 'Ikke fuldført'}</dd>
                    <dt className="font-semibold">Arkiveret</dt>
                    <dd>{assignment.is_archived ? 'Ja' : 'Nej'}</dd>
                    {assignment.completed_at && (
                        <>
                            <dt className="font-semibold">Fuldført den</dt>
                            <dd>{assignment.completed_at}</dd>
                        </>
                    )}
                </dl>
                <Link href={route('profile.assignments.index')} className="inline-block text-blue-800 underline">
                    Tilbage til opgaver
                </Link>
            </article>
        </ProfileOverviewLayout>
    );
}
