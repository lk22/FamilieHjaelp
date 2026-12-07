import FullCalendar, {
  type CalendarRef,
  type DateSelectInfo,
  type EventApi,
  type EventClickInfo,
  type EventInput,
  type EventDisplayInfo
} from '@fullcalendar/react'
import { useEffect, useRef, useState } from 'react'
import {useForm, Link} from '@inertiajs/react'
import themePlugin from '@fullcalendar/react/themes/monarch'
import dayGridPlugin from '@fullcalendar/react/daygrid'
import timeGridPlugin from '@fullcalendar/react/timegrid'
import interactionPlugin from '@fullcalendar/react/interaction'
import listPlugin from '@fullcalendar/react/list'
import { useIsMobile } from '@/hooks/use-mobile'

import { Checkbox } from '@/components/ui/checkbox';

import '@fullcalendar/react/skeleton.css'
import '@fullcalendar/react/themes/monarch/theme.css'
import '@fullcalendar/react/themes/monarch/palettes/blue.css'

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
  start_datetime: string;
  end_datetime: string;
  is_all_day: boolean;
  category_id?: number;
  color_code?: string;
  location?: string;
  has_reminder: boolean;
  reminder_minutes_before?: number;
  is_recurring: boolean;
  recurrence_pattern?: string;
  is_archived: boolean;
}

interface CalendarEventItem {
  id: number;
  title: string;
  slug: string;
  start_datetime: string;
  end_datetime: string | null;
  is_all_day: boolean;
  category_id?: number;
  color_code?: string;
  location?: string;
  has_reminder: boolean;
  reminder_minutes_before?: number;
  is_recurring: boolean;
  recurrence_pattern?: string;
  is_archived: boolean;
}

interface EventCalendarProps {
  events: CalendarEventItem[]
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

export default function Index({events}: EventCalendarProps) {
  const [weekendsVisible, setWeekendsVisible] = useState<boolean>(true)
  const [currentEvents, setCurrentEvents] = useState<EventApi[]>([])
  const [createCalendarEventDialogOpen, setCreateCalendarDialogOpen] = useState<boolean>(false)
  const [deleteDialogOpen, setDeleteDialogOpen] = useState<boolean>(false)
  const [currentEventClickInfo, setCurrentEventClickInfo] = useState<EventClickInfo | null>(null)
  const [currentSelectInfo, setCurrentSelectInfo] = useState<DateSelectInfo | null>(null)
  const calendarRef = useRef<CalendarRef>(null)

  const isMobile = window.innerWidth <= 768
  const isMobileOrTablet = useIsMobile(1024)

  const [selectedEvent, setSelectedEvent] = useState<EventApi | null>(null)
  const [selectedEventId, setSelectedEventId] = useState<string | null>(null)

  useEffect(() => {
    calendarRef.current?.getApi().changeView(isMobile ? 'timeGridDay' : 'dayGridMonth')
  }, [isMobile])

  function handleWeekendsToggle() {
    setWeekendsVisible((visible) => !visible)
  }

  function handleDateSelect(selectInfo: DateSelectInfo) {
    console.log("selecting event", selectInfo)
    setCurrentSelectInfo(selectInfo)
    setCreateCalendarDialogOpen(true)
    selectInfo.view.calendar.unselect()
  }

  const handleDelete = (clickInfo: EventClickInfo) => {
    setCurrentEventClickInfo(clickInfo)
    console.log(currentEventClickInfo)
    // setDeleteDialogOpen(true)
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
            className='family-calendar'
            colorScheme="light"
            plugins={[themePlugin, dayGridPlugin, timeGridPlugin, interactionPlugin]}
            headerToolbar={{
              left: 'prev,next today',
              center: 'title',
              right: isMobile ? 'listWeek,timeGridDay' : 'dayGridMonth,timeGridWeek,timeGridDay,listWeek',
            }}
            initialView='dayGridMonth'
            height={isMobileOrTablet ? 'calc(100dvh - 10rem)' : undefined}
            eventDisplay='block'
            editable={true}
            selectable={true}
            selectMirror={true}
            dayMaxEvents={true}
            weekends={weekendsVisible}
            initialEvents={events.map(event => ({
              id: String(event.id),
              title: event.title,
              start: event.start_datetime,
              end: event.end_datetime || undefined,
              allDay: event.is_all_day,
              color: event.color_code || undefined,
              extendedProps: {
                location: event.location || undefined,
                slug: event.slug || undefined,
              }
            }))} // alternatively, use the `events` setting to fetch from a feed
            select={handleDateSelect}
            eventContent={renderEventContent} // custom render function
            eventClass={(info) => info.event.id === selectedEventId ? 'family-calendar-event-selected' : ''}
            eventClick={(info) => {
              setSelectedEventId(info.event.id)
              setSelectedEvent(info.event)
            }}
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
        onCreate={async (event) => {
          calendarRef.current?.getApi().addEvent({
            id: `new-${createEventId()}`,
            title: event.title,
            start: event.start_datetime,
            end: event.end_datetime || undefined,
            allDay: event.is_all_day,
          })
        }}
        selectInfo={currentSelectInfo}
      />
      <DeleteCalendarEventDialog
        isOpen={deleteDialogOpen}
        setDeleteDialogClose={() => setDeleteDialogOpen(false)}
        onDelete={(clickInfo) => {
          clickInfo.event.remove()
          handleDelete
        }}
        clickInfo={currentEventClickInfo!}
      />
      <Dialog open={selectedEvent !== null} onOpenChange={(open) => {
        if (!open) setSelectedEvent(null)
      }}>
        <DialogContent>
          <DialogHeader>
            <DialogTitle>{selectedEvent?.title}</DialogTitle>
            <DialogDescription>
              Details for the selected event.
            </DialogDescription>
          </DialogHeader>
          <div>
            <p>Start: {selectedEvent?.start?.toISOString()}</p>
            <p>End: {selectedEvent?.end?.toISOString()}</p>
            <p>All Day: {selectedEvent?.allDay ? 'Yes' : 'No'}</p>
            <p>Location: {selectedEvent?.extendedProps?.location || 'N/A'}</p>
            <Link href={route('profile.calendar.event.show', {event: selectedEvent?.extendedProps?.slug || ''})}>
              View Event
            </Link>
          </div>
        </DialogContent>
      </Dialog>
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
    start_datetime: '',
    end_datetime: '',
    is_all_day: false,
    category_id: undefined,
    color_code: '',
    location: '',
    has_reminder: false,
    reminder_minutes_before: undefined,
    is_recurring: false,
    recurrence_pattern: '',
    is_archived: false
  })

  useEffect(() => {
    if (selectInfo) {
      setData({
        title: '',
        start_datetime: selectInfo.startStr,
        end_datetime: selectInfo.endStr,
        is_all_day: selectInfo.allDay,
      })
    }
  }, [selectInfo, setData])

  const handleCreateEvent = async (event: React.SubmitEvent<HTMLFormElement>) => {
    event.preventDefault()

    console.log('Creating event with data:', data)

    const response = await fetch(route('api.profile.calendar.event.store'), {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'Accept': 'application/json',
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
      },
      body: JSON.stringify(data)
    })

    const dataResponse = await response.json()

    if (response.status === 201) {
      onCreate(dataResponse); // set the event on the calendar if the api saves the event successfully
    }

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
          <div className="flex gap-4 my-4">
            <div className="start">
              <label htmlFor="event-start">Start dato</label>
              <input className="p-2" type="datetime-local" name="event-start" id="event-start" value={data.start_datetime} onChange={(e) => setData('start_datetime', e.target.value)} />
            </div>
            <div className="end">
              <label htmlFor="event-end">Slut dato</label>
              <input className="p-2" type="datetime-local" name="event-end" id="event-end" value={data.end_datetime} onChange={(e) => setData('end_datetime', e.target.value)} />
            </div>
          </div>
          <div className="whole-day-event my-4">
            <label htmlFor="all-day">
              Er det en heldagsbegivenhed?
              <input
                type="checkbox"
                id="all-day"
                name="all-day"
                checked={data.is_all_day}
                onChange={(e) => setData('is_all_day', e.target.checked)}
              />
            </label>
          </div>
          <div className="category-picker my-4">
            <label htmlFor="category-id">
              Category:
              <select
                id="category-id"
                name="category-id"
                value={data.category_id}
                className="w-full h-10"
                onChange={(e) => setData('category_id', Number(e.target.value))}
              >
                <option value="">Select a category</option>
                <option value="1">Work</option>
                <option value="2">Personal</option>
                <option value="3">Other</option>
              </select>
            </label>
          </div>
          <div className="color-code-picker my-4">
            <label htmlFor="color-code">
              Color Code: {data?.color_code ?? '#000000'}
              <input
                type="color"
                id="color-code"
                name="color-code"
                value={data.color_code}
                className="w-full h-10"
                onChange={(e) => setData('color_code', e.target.value)}
              />
            </label>
          </div>
          <div className="location-picker my-4">
            <label htmlFor="location">
              Location:
              <input
                type="text"
                id="location"
                name="location"
                value={data.location}
                onChange={(e) => setData('location', e.target.value)}
              />
            </label>
          </div>
          <div className="map-selection my-4">
            {/* this renders a map for selecting the location address */}
          </div>
          <div className="grid gap-3 grid-cols-2">
            <div className="has-reminder-field my-4">
              <label htmlFor="has-reminder">
                Has Reminder:
                <Checkbox
                  id="has-reminder"
                  name="has-reminder"
                  checked={data.has_reminder}
                  onCheckedChange={(checked) => setData('has_reminder', checked)}
                />
              </label>
            </div>
            <div className="reminder-minutes-before-field my-4">
              <label htmlFor="reminder-minutes-before">
                Reminder Minutes Before:
                <input
                  type="number"
                  id="reminder-minutes-before"
                  name="reminder-minutes-before"
                  className="w-full h-10"
                  value={data.reminder_minutes_before}
                  onChange={(e) => setData('reminder_minutes_before', Number(e.target.value))}
                />
              </label>
            </div>
          </div>
          <div className="grid gap-3 grid-cols-2">
            <div className="flex items-center is-recurring-field my-4 w-auto">
              <label htmlFor="is-recurring">
                Is Recurring:
                <Checkbox
                  id="is-recurring"
                  name="is-recurring"
                  checked={data.is_recurring}
                  onCheckedChange={(checked) => setData('is_recurring', checked)}
                />
              </label>
            </div>
            <div className="recurrences-pattern-field my-4 w-auto">
              <label htmlFor="recurrences-pattern">
                Recurrences Pattern:
                <input
                  type="text"
                  id="recurrences-pattern"
                  name="recurrences-pattern"
                  className="w-full h-10 flex items-center"
                  value={data.recurrence_pattern}
                  onChange={(e) => setData('recurrence_pattern', e.target.value)}
                />
              </label>
            </div>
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
    </div>
  )
}