import AssignmentForm from '@/components/Profile/Assignments/AssignmentForm';
import ProfileOverviewLayout from '@/layouts/profile/profile-layout';

type CalendarEventOption = { id: number; title: string; start_datetime: string };
type MemberOption = { id: number; name: string };

export default function Create({ calendarEvents, members }: { calendarEvents: CalendarEventOption[]; members: MemberOption[] }) {
    return (
        <ProfileOverviewLayout title="Opret opgave">
            <section className="mx-auto max-w-5xl space-y-6 p-6">
                <h1 className="text-3xl font-bold">Opret familieopgave</h1>
                <AssignmentForm calendarEvents={calendarEvents} members={members} />
            </section>
        </ProfileOverviewLayout>
    );
}
