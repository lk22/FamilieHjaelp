import ProfileOverviewLayout from '@/layouts/profile/profile-layout';

type Event = {
  id: number;
  title: string;
  date: string;
}

interface EventProps {
  event: Event;
}

export default function Show({ event }: EventProps) {
  console.log(event)
    return (
        <ProfileOverviewLayout title={event.title}>
            <div>
                <h1>Event Details</h1>
                <pre>{JSON.stringify(event, null, 2)}</pre>
            </div>
        </ProfileOverviewLayout>
    );
}