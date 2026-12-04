type Event = {
  id: number;
  title: string;

}

interface EventProps {
  event: Event;
}

export default function Show({ event }: EventProps) {
  console.log(event)
    return (
        <div>
            <h1>Event Details</h1>
            <pre>{JSON.stringify(event, null, 2)}</pre>
        </div>
    );
}