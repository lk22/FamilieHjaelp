import { useForm } from '@inertiajs/react'
import FullCalendar, {
  type EventApi,
  type EventInput,
  type DateSelectInfo,
  type EventClickInfo,
  type EventDisplayInfo,
  type CalendarRef,
} from '@fullcalendar/react'
import themePlugin from '@fullcalendar/react/themes/classic'
import dayGridPlugin from '@fullcalendar/react/daygrid'
import timeGridPlugin from '@fullcalendar/react/timegrid'
import interactionPlugin from '@fullcalendar/react/interaction'
import { useEffect, useRef, useState } from 'react'

import '@fullcalendar/react/skeleton.css'
import '@fullcalendar/react/themes/classic/theme.css'
import '@fullcalendar/react/themes/classic/palette.css'

import ProfileOverviewLayout from '@/layouts/profile/profile-layout';

import {
  Dialog,
  DialogHeader,
  DialogTitle,
  DialogContent,
  DialogFooter,
  DialogDescription
} from '@/components/ui/dialog'

interface SidebarProps {
  weekendsVisible: boolean;
  handleWeekendsToggle: () => void;
  currentEvents: EventApi[];
}

interface CalendarEventForm {
  title: string;
  start: string;
  end: string;
  allDay: boolean;
}

let eventGuid = 0
const todayStr = new Date().toISOString().replace(/T.*$/, '') // YYYY-MM-DD of today

export const INITIAL_EVENTS: EventInput[] = [
  {
    id: createEventId(),
    title: 'All-day event',
    start: todayStr
  },
  {
    id: createEventId(),
    title: 'Timed event',
    start: todayStr + 'T12:30:00'
  }
]

function createEventId() {
  return String(eventGuid++)
}

export default function Index() {
  const [weekendsVisible, setWeekendsVisible] = useState<boolean>(true)
  const [currentEvents, setCurrentEvents] = useState<EventApi[]>([])
  const [createCalendarEventDialogOpen, setCreateCalendarDialogOpen] = useState<boolean>(false)
  const [deleteDialogOpen, setDeleteDialogOpen] = useState<boolean>(false)
  const [currentEventClickInfo, setCurrentEventClickInfo] = useState<EventClickInfo | null>(null)
  const [currentSelectInfo, setCurrentSelectInfo] = useState<DateSelectInfo | null>(null)
  const calendarRef = useRef<CalendarRef>(null)

  function handleWeekendsToggle() {
    setWeekendsVisible((visible) => !visible)
  }

  function handleDateSelect(selectInfo: DateSelectInfo) {
    setCurrentSelectInfo(selectInfo)
    setCreateCalendarDialogOpen(true)
    selectInfo.view.calendar.unselect()
  }

  const handleDelete = (clickInfo: EventClickInfo) => {
    setCurrentEventClickInfo(clickInfo)
    setDeleteDialogOpen(true)
    // clickInfo.event.remove()
  }

  function handleEvents(events: EventApi[]) {
    setCurrentEvents(events)
  }

  return (
    <ProfileOverviewLayout title="Calendar">
          <Sidebar
            weekendsVisible={weekendsVisible}
            handleWeekendsToggle={handleWeekendsToggle}
            currentEvents={currentEvents}
          />
          <FullCalendar
            ref={calendarRef}
            className='demo-app-calendar'
            plugins={[themePlugin, dayGridPlugin, timeGridPlugin, interactionPlugin]}
            headerToolbar={{
              left: 'prev,next today',
              center: 'title',
              right: 'dayGridMonth,timeGridWeek,timeGridDay'
            }}
            initialView='dayGridMonth'
            editable={true}
            selectable={true}
            selectMirror={true}
            dayMaxEvents={true}
            weekends={weekendsVisible}
            initialEvents={INITIAL_EVENTS} // alternatively, use the `events` setting to fetch from a feed
            select={handleDateSelect}
            eventContent={renderEventContent} // custom render function
            eventClick={handleDelete}
            eventsSet={handleEvents} // called after events are initialized/added/changed/removed
            /* you can update a remote database when these fire:
            eventAdd={function(){}}
            eventChange={function(){}}
            eventRemove={function(){}}
            */
          />
      <CreateCalendarEventDialog
        isOpen={createCalendarEventDialogOpen}
        setDialogClose={() => setCreateCalendarDialogOpen(false)}
        onCreate={(event) => {
          calendarRef.current?.getApi().addEvent({
            id: createEventId(),
            title: event.title,
            start: event.start,
            end: event.end || undefined,
            allDay: event.allDay,
          })
        }}
        selectInfo={currentSelectInfo}
      />
      <DeleteCalendarEventDialog
        isOpen={deleteDialogOpen}
        setDeleteDialogClose={() => setDeleteDialogOpen(false)}
        onDelete={(clickInfo) => {
          clickInfo.event.remove()
        }}
        clickInfo={currentEventClickInfo!}
      />
    </ProfileOverviewLayout>
  )
}

interface DeleteCalendarEventDialogProps {
  isOpen: boolean
  setDeleteDialogClose: () => void
  onDelete: (clickInfo: EventClickInfo) => void
  clickInfo: EventClickInfo
}

interface CreateCalendarEventDialogProps {
  isOpen: boolean
  setDialogClose: () => void
  onCreate: (event: CalendarEventForm) => void
  selectInfo: DateSelectInfo | null
}


const CreateCalendarEventDialog = ({isOpen, setDialogClose, onCreate, selectInfo}: CreateCalendarEventDialogProps) => {
  const { post, data, setData, processing } = useForm<CalendarEventForm>({
    title: '',
    start: '',
    end: '',
    allDay: false
  })

  useEffect(() => {
    if (selectInfo) {
      setData({
        title: '',
        start: selectInfo.startStr,
        end: selectInfo.endStr,
        allDay: selectInfo.allDay,
      })
    }
  }, [selectInfo, setData])

  const handleCreateEvent = (event: React.SubmitEvent<HTMLFormElement>) => {
    event.preventDefault()
    onCreate(data)
    post(route('profile.calendar.event.store'))
    setDialogClose()
  }

  return (
    <Dialog open={isOpen} onOpenChange={(open) => {
      if (!open) setDialogClose()
    }}>
      <DialogContent>
        <DialogHeader>
          <DialogTitle>Create Event</DialogTitle>
          <DialogDescription>
            Fill in the details for the new event.
          </DialogDescription>
        </DialogHeader>
        <form onSubmit={handleCreateEvent}>
          <label>
            Event Title:
            <input
              type="text"
              name="event-title"
              value={data.title}
              required
              onChange={(e) => setData('title', e.target.value)}
            />
          </label>
          <div className="flex gap-4">
            <div className="start">
              <input className="p-2" type="datetime-local" name="event-start" id="event-start" value={data.start} onChange={(e) => setData('start', e.target.value)} />
            </div>
            <div className="end">
              <input className="p-2" type="datetime-local" name="event-end" id="event-end" value={data.end} onChange={(e) => setData('end', e.target.value)} />
            </div>
          </div>
          <div className="whole-day-event">
            <label>
              Whole Day Event:
              <input
                type="checkbox"
                name="all-day"
                checked={data.allDay}
                onChange={(e) => setData('allDay', e.target.checked)}
              />
            </label>
          </div>
          <DialogFooter>
            <button type="submit" disabled={processing}>Create</button>
          </DialogFooter>
        </form>
      </DialogContent>
    </Dialog>
  )
}

function DeleteCalendarEventDialog({isOpen, setDeleteDialogClose, onDelete, clickInfo}: DeleteCalendarEventDialogProps) {
  return (
    <Dialog open={isOpen} onOpenChange={(open) => {
      if (!open) setDeleteDialogClose()
    }}>
      <DialogContent>
        <DialogHeader>
          <DialogTitle>Delete Event</DialogTitle>
          <DialogDescription>
            Are you sure you want to delete this event?
          </DialogDescription>
        </DialogHeader>
        <DialogFooter>
          <button onClick={() => {
            onDelete(clickInfo)
            setDeleteDialogClose()
          }}>Delete</button>
        </DialogFooter>
      </DialogContent>
    </Dialog>
  )
}

function renderEventContent(eventInfo: EventDisplayInfo) {
  return (
    <>
      <b>{eventInfo.timeText}</b>
      <i>{eventInfo.event.title}</i>
      <p>Leo Knudsen laursen</p>
    </>
  )
}

function Sidebar({
  weekendsVisible,
  handleWeekendsToggle,
  currentEvents,
}: SidebarProps) {
  return (
    <div>
      <h2>Sidebar</h2>
      <div>
        <label>
          <input
            type="checkbox"
            checked={weekendsVisible}
            onChange={handleWeekendsToggle}
          />
          Show Weekends
        </label>
      </div>
      <div>
        <h3>Current Events</h3>
        <ul>
          {currentEvents.map(event => (
            <li key={event.id}>{event.title}</li>
          ))}
        </ul>
      </div>
    </div>
  )
}