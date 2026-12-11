import ProfileOverviewLayout from '@/layouts/profile/profile-layout';
import { Link, router } from '@inertiajs/react';
import { useState } from 'react';

import CreateAssignmentDialog from '@/components/Profile/Dialogs/Assignments/CreateAssignmentDialog';
import {
    ArchiveAssignmentDialog,
    CompleteAssignmentDialog,
    DeleteAssignmentDialog,
} from '@/components/Profile/Dialogs/Assignments/AssignmentActionDialogs';

import { LuPencilLine } from "react-icons/lu";

type Assignment = {
    id: number;
    title: string;
    description: string | null;
    is_completed: boolean;
    is_archived: boolean;
    is_important: boolean;
    calendar_event?: { title: string } | null;
    assigned_member?: { name: string } | null;
};
type CalendarEventOption = { id: number; title: string; start_datetime: string };
type MemberOption = { id: number; name: string };

export default function Index({
    assignments,
    calendarEvents,
    members,
}: {
    assignments: Assignment[];
    calendarEvents: CalendarEventOption[];
    members: MemberOption[];
}) {
    const [isCreateDialogOpen, setIsCreateDialogOpen] = useState(false);
    const [assignmentToComplete, setAssignmentToComplete] = useState<Assignment | null>(null);
    const [assignmentToArchive, setAssignmentToArchive] = useState<Assignment | null>(null);
    const [assignmentToDelete, setAssignmentToDelete] = useState<Assignment | null>(null);

    return (
        <ProfileOverviewLayout title="Familiens opgaver">
            <section className="mx-auto max-w-5xl space-y-6 p-6">
                <header className="flex flex-wrap items-center justify-between gap-4">
                    <div>
                        <h1 className="text-3xl font-bold">Familiens opgaver</h1>
                        <p className="mt-2 text-gray-700">Opgaver knyttet til familiens kalenderbegivenheder.</p>
                    </div>
                    <div>
                        <button
                            type="button"
                            onClick={() => setIsCreateDialogOpen(true)}
                            className="text-blue-800 bg-blue-900 px-4 py-2 rounded text-white"
                        >
                            Opret opgave <LuPencilLine className="inline ml-2" />
                        </button>
                    </div>
                </header>
                <CreateAssignmentDialog
                    isOpen={isCreateDialogOpen}
                    onOpenChange={setIsCreateDialogOpen}
                    calendarEvents={calendarEvents}
                    members={members}
                />
                {assignmentToComplete && (
                    <CompleteAssignmentDialog
                        assignment={assignmentToComplete}
                        isOpen
                        onOpenChange={(open) => {
                            if (!open) setAssignmentToComplete(null);
                        }}
                        onConfirm={() => {
                            router.patch(route('profile.assignments.complete', { assignment: assignmentToComplete.id }));
                            setAssignmentToComplete(null);
                        }}
                    />
                )}
                {assignmentToArchive && (
                    <ArchiveAssignmentDialog
                        assignment={assignmentToArchive}
                        isOpen
                        onOpenChange={(open) => {
                            if (!open) setAssignmentToArchive(null);
                        }}
                        onConfirm={() => {
                            router.patch(route('profile.assignments.archive', { assignment: assignmentToArchive.id }));
                            setAssignmentToArchive(null);
                        }}
                    />
                )}
                {assignmentToDelete && (
                    <DeleteAssignmentDialog
                        assignment={assignmentToDelete}
                        isOpen
                        onOpenChange={(open) => {
                            if (!open) setAssignmentToDelete(null);
                        }}
                        onConfirm={() => {
                            router.delete(route('profile.assignments.destroy', { assignment: assignmentToDelete.id }));
                            setAssignmentToDelete(null);
                        }}
                    />
                )}

                {assignments.length === 0 ? (
                    <p>Der er endnu ingen opgaver.</p>
                ) : (
                    <ul className="space-y-3">
                        {assignments.map((assignment) => (
                            <li key={assignment.id} className="rounded-lg border bg-white p-4 shadow-sm">
                                <div className="flex flex-wrap items-start justify-between gap-4">
                                    <div>
                                        <Link
                                            href={route('profile.assignments.show', { assignment: assignment.id })}
                                            className="text-xl font-semibold text-blue-800"
                                        >
                                            {assignment.title}
                                        </Link>
                                        {assignment.is_important && <span className="ml-2 text-amber-700">Vigtig</span>}
                                        <p className="mt-1 text-sm text-gray-600">
                                            {assignment.calendar_event?.title ?? 'Ukendt begivenhed'} ·{' '}
                                            {assignment.assigned_member?.name ?? 'Ikke tildelt'}
                                        </p>
                                        {assignment.description && <p className="mt-2">{assignment.description}</p>}
                                        <p className="mt-2 text-sm">
                                            {assignment.is_completed ? 'Fuldført' : 'Ikke fuldført'}
                                            {assignment.is_archived ? ' · Arkiveret' : ''}
                                        </p>
                                    </div>
                                    <div className="flex gap-3">
                                        <button
                                            type="button"
                                            onClick={() => setAssignmentToComplete(assignment)}
                                            className="text-blue-800 underline"
                                        >
                                            {assignment.is_completed ? 'Genåbn' : 'Fuldfør'}
                                        </button>
                                        <button
                                            type="button"
                                            onClick={() => setAssignmentToArchive(assignment)}
                                            className="text-blue-800 underline"
                                        >
                                            {assignment.is_archived ? 'Gendan' : 'Arkivér'}
                                        </button>
                                        <button
                                            type="button"
                                            onClick={() => setAssignmentToDelete(assignment)}
                                            className="text-red-700 underline"
                                        >
                                            Slet
                                        </button>
                                    </div>
                                </div>
                            </li>
                        ))}
                    </ul>
                )}
            </section>
        </ProfileOverviewLayout>
    );
}
