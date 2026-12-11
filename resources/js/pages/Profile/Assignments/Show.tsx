import ProfileOverviewLayout from '@/layouts/profile/profile-layout';
import { Link, router } from '@inertiajs/react';
import { useState } from 'react';

import {
    ArchiveAssignmentDialog,
    CompleteAssignmentDialog,
    DeleteAssignmentDialog,
} from '@/components/Profile/Dialogs/Assignments/AssignmentActionDialogs';
import EditAssignmentDialog from '@/components/Profile/Dialogs/Assignments/EditAssignmentDialog';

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
    calendar_event_id: number;
    assigned_member_id: number;
    calendar_event?: { title: string } | null;
    assigned_member?: { name: string } | null;
};

type CalendarEventOption = { id: number; title: string; start_datetime: string };
type MemberOption = { id: number; name: string };

export default function Show({
    assignment,
    calendarEvents,
    members,
}: {
    assignment: Assignment;
    calendarEvents: CalendarEventOption[];
    members: MemberOption[];
}) {
    const [isEditDialogOpen, setIsEditDialogOpen] = useState(false);
    const [actionDialog, setActionDialog] = useState<'complete' | 'archive' | 'delete' | null>(null);

    return (
        <ProfileOverviewLayout title={assignment.title}>
            <article className="mx-auto max-w-4xl space-y-7 px-4 py-6 sm:px-6">
                <header className="flex flex-col gap-6 border-b border-slate-300 pb-6 sm:flex-row sm:items-start sm:justify-between">
                    <div className="min-w-0 flex-1">
                        <h1 className="break-words text-3xl font-bold leading-tight text-blue-950">{assignment.title}</h1>
                        <div className="mt-4 flex flex-wrap gap-x-5 gap-y-2 text-sm font-medium">
                            <p className={assignment.is_completed ? 'text-emerald-800' : 'text-slate-700'}>
                                Status: {assignment.is_completed ? 'Fuldført' : 'Ikke fuldført'}
                            </p>
                            <p className={assignment.is_archived ? 'text-blue-800' : 'text-slate-700'}>
                                Arkiv: {assignment.is_archived ? 'Arkiveret' : 'Aktiv'}
                            </p>
                            {assignment.is_important && <p className="text-amber-900">Vigtig opgave</p>}
                        </div>
                    </div>
                    <div className="flex shrink-0 flex-wrap gap-2 sm:justify-end">
                        <button
                            type="button"
                            onClick={() => setIsEditDialogOpen(true)}
                            className="min-h-11 rounded bg-blue-800 px-4 py-2 text-white hover:bg-blue-900 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-800"
                        >
                            Rediger
                        </button>
                        <button
                            type="button"
                            onClick={() => setActionDialog('complete')}
                            className="min-h-11 rounded border border-blue-800 px-4 py-2 text-blue-900 hover:bg-blue-50 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-800"
                        >
                            {assignment.is_completed ? 'Genåbn' : 'Fuldfør'}
                        </button>
                        <button
                            type="button"
                            onClick={() => setActionDialog('archive')}
                            className="min-h-11 rounded border border-blue-800 px-4 py-2 text-blue-900 hover:bg-blue-50 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-800"
                        >
                            {assignment.is_archived ? 'Gendan' : 'Arkivér'}
                        </button>
                        <button
                            type="button"
                            onClick={() => setActionDialog('delete')}
                            className="min-h-11 rounded border border-red-700 px-4 py-2 text-red-800 hover:bg-red-50 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-red-700"
                        >
                            Slet
                        </button>
                    </div>
                </header>
                {isEditDialogOpen && (
                    <EditAssignmentDialog
                        assignment={assignment}
                        calendarEvents={calendarEvents}
                        members={members}
                        isOpen
                        onOpenChange={setIsEditDialogOpen}
                    />
                )}
                {actionDialog === 'complete' && (
                    <CompleteAssignmentDialog
                        assignment={assignment}
                        isOpen
                        onOpenChange={(open) => {
                            if (!open) setActionDialog(null);
                        }}
                        onConfirm={() => {
                            router.patch(route('profile.assignments.complete', { assignment: assignment.id }));
                            setActionDialog(null);
                        }}
                    />
                )}
                {actionDialog === 'archive' && (
                    <ArchiveAssignmentDialog
                        assignment={assignment}
                        isOpen
                        onOpenChange={(open) => {
                            if (!open) setActionDialog(null);
                        }}
                        onConfirm={() => {
                            router.patch(route('profile.assignments.archive', { assignment: assignment.id }));
                            setActionDialog(null);
                        }}
                    />
                )}
                {actionDialog === 'delete' && (
                    <DeleteAssignmentDialog
                        assignment={assignment}
                        isOpen
                        onOpenChange={(open) => {
                            if (!open) setActionDialog(null);
                        }}
                        onConfirm={() => {
                            router.delete(route('profile.assignments.destroy', { assignment: assignment.id }));
                            setActionDialog(null);
                        }}
                    />
                )}

                <dl className="grid gap-x-10 gap-y-5 border-b border-slate-300 pb-6 sm:grid-cols-2">
                    <div>
                        <dt className="text-sm font-medium text-slate-600">Kalenderbegivenhed</dt>
                        <dd className="mt-1 break-words text-lg font-semibold">{assignment.calendar_event?.title ?? 'Ukendt begivenhed'}</dd>
                    </div>
                    <div>
                        <dt className="text-sm font-medium text-slate-600">Tildelt til</dt>
                        <dd className="mt-1 break-words text-lg font-semibold">{assignment.assigned_member?.name ?? 'Ikke tildelt'}</dd>
                    </div>
                    {assignment.completed_at && (
                        <div>
                            <dt className="text-sm font-medium text-slate-600">Fuldført den</dt>
                            <dd className="mt-1">{assignment.completed_at}</dd>
                        </div>
                    )}
                </dl>
                <section aria-labelledby="assignment-description-heading" className="space-y-2">
                    <h2 id="assignment-description-heading" className="text-xl font-semibold text-slate-900">
                        Beskrivelse
                    </h2>
                    <p className="max-w-3xl break-words whitespace-pre-wrap leading-7 text-slate-800">
                        {assignment.description || 'Ingen beskrivelse.'}
                    </p>
                </section>
                <Link
                    href={route('profile.assignments.index')}
                    className="inline-flex min-h-11 items-center text-blue-800 underline underline-offset-4 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-800"
                >
                    Tilbage til opgaver
                </Link>
            </article>
        </ProfileOverviewLayout>
    );
}
