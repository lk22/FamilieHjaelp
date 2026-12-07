import { fireEvent, render, screen, within } from '@testing-library/react'
import { describe, expect, it, vi } from 'vitest'
import type { ReactNode } from 'react'

import Calendar from '@/pages/Profile/Calendar/Index'
import { useIsMobile } from '@/hooks/use-mobile'

vi.mock('@/layouts/profile/profile-layout', () => ({
  default: ({ children }: { children: ReactNode }) => <>{children}</>,
}))

vi.mock('@/hooks/use-mobile', () => ({
  useIsMobile: vi.fn(() => false),
}))

describe('Calendar height', () => {
  it('uses a viewport-based height on mobile and tablet, and the default height on desktop', () => {
    vi.mocked(useIsMobile).mockReturnValue(true)
    const { container, rerender } = render(<Calendar events={[]} />)
    const calendar = container.querySelector('.family-calendar')

    expect(calendar).toHaveStyle({ height: 'calc(100dvh - 10rem)' })
    expect(useIsMobile).toHaveBeenCalledWith(1024)

    vi.mocked(useIsMobile).mockReturnValue(false)
    rerender(<Calendar events={[]} />)
    expect(calendar).not.toHaveStyle({ height: 'calc(100dvh - 10rem)' })
  })
})

describe('Calendar event selection', () => {
  it('keeps the most recently clicked event selected after the dialog closes', () => {
    const now = new Date()
    const date = `${now.getFullYear()}-${String(now.getMonth() + 1).padStart(2, '0')}-${String(now.getDate()).padStart(2, '0')}`
    const common = {
      start_datetime: date,
      end_datetime: null,
      is_all_day: true,
      has_reminder: false,
      is_recurring: false,
      is_archived: false,
    }

    render(<Calendar events={[
      { ...common, id: 1, title: 'First event' },
      { ...common, id: 2, title: 'Second event' },
    ]} />)

    const first = screen.getByText('First event')
    const second = screen.getByText('Second event')
    expect(first.closest('.family-calendar-event-selected')).toBeNull()
    expect(second.closest('.family-calendar-event-selected')).toBeNull()

    fireEvent.click(first)
    expect(first.closest('.family-calendar-event-selected')).not.toBeNull()
    expect(second.closest('.family-calendar-event-selected')).toBeNull()

    fireEvent.click(within(screen.getByRole('dialog')).getByRole('button', { name: /close/i }))
    expect(first.closest('.family-calendar-event-selected')).not.toBeNull()

    fireEvent.click(second)
    expect(first.closest('.family-calendar-event-selected')).toBeNull()
    expect(second.closest('.family-calendar-event-selected')).not.toBeNull()
  })
})
