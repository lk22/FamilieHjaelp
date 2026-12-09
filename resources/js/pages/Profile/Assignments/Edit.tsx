import AssignmentForm from '@/components/Profile/Assignments/AssignmentForm';
import ProfileOverviewLayout from '@/layouts/profile/profile-layout';

type Assignment = {
    id: number;
    title: string;
    description: string | null;
    locale: string;
    calendar_event_id: number;
    assigned_member_id: number;
    is_important: boolean;
};
type CalendarEventOption = { id: number; title: string; start_datetime: string };
type MemberOption = { id: number; name: string };

export default function Edit({
    assignment,
    calendarEvents,
    members,
}: {
    assignment: Assignment;
    calendarEvents: CalendarEventOption[];
    members: MemberOption[];
}) {
    return (
        <ProfileOverviewLayout title="Rediger opgave">
            <section className="mx-auto max-w-5xl space-y-6 p-6">
                <h1 className="text-3xl font-bold">Rediger familieopgave</h1>
                <AssignmentForm assignment={assignment} calendarEvents={calendarEvents} members={members} />
            </section>
        </ProfileOverviewLayout>
    );
}
