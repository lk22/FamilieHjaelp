import { render, screen, within } from '@testing-library/react';
import { describe, expect, it, vi } from 'vitest';
import type { ReactNode } from 'react';
import Show from '@/pages/Profile/Calendar/Show';

vi.mock('@/layouts/profile/profile-layout', () => ({
    default: ({ children }: { children: ReactNode }) => <>{children}</>,
}));

const event = {
    title: 'Familietur',
    start_datetime: '2026-07-12T10:00:00.000000Z',
    end_datetime: '2026-07-12T12:00:00.000000Z',
    is_all_day: 0,
    location: 'Parken',
    has_reminder: 1,
    reminder_minutes_before: 30,
    is_recurring: 1,
    recurrence_pattern: 'WEEKLY',
    is_archived: 0,
};

describe('Calendar event details', () => {
    it('shows the event details and a link back to the calendar', () => {
        render(<Show event={event} />);

        expect(screen.getByRole('heading', { name: 'Familietur' })).toBeInTheDocument();
        expect(screen.getByText('Parken')).toBeInTheDocument();
        expect(screen.getByText('30 minutter før')).toBeInTheDocument();
        expect(screen.getByText('Ugentligt')).toBeInTheDocument();
        expect(screen.getByRole('link', { name: 'Tilbage til kalenderen' })).toHaveAttribute('href', '/profile.calendar.index');
        const details = screen.getByRole('region', { name: 'Detaljer' });
        expect(within(details).getByText(new Intl.DateTimeFormat('da-DK', { dateStyle: 'long', timeStyle: 'short' }).format(new Date(event.start_datetime)))).toHaveAttribute('datetime', event.start_datetime);
    });

    it('handles an all-day event with optional details missing', () => {
        render(<Show event={{
            ...event,
            is_all_day: 1,
            end_datetime: null,
            location: null,
            has_reminder: 0,
            is_recurring: 0,
            is_archived: 1,
        }} />);

        expect(screen.getByText('Hele dagen')).toBeInTheDocument();
        expect(screen.getByText('Arkiveret')).toBeInTheDocument();
        expect(screen.getAllByText('Ikke angivet')).toHaveLength(2);
        expect(screen.getByText('Ingen påmindelse')).toBeInTheDocument();
        expect(screen.getByText('Gentages ikke')).toBeInTheDocument();
        expect(screen.getByText(new Intl.DateTimeFormat('da-DK', { dateStyle: 'long' }).format(new Date(event.start_datetime)))).toBeInTheDocument();
    });
});
