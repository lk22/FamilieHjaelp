import { fireEvent, render, screen } from '@testing-library/react';
import { useState, type ReactNode } from 'react';
import { beforeEach, describe, expect, it, vi } from 'vitest';
import AssignmentForm from './AssignmentForm';

const mocks = vi.hoisted(() => ({ post: vi.fn(), put: vi.fn() }));

vi.mock('@inertiajs/react', () => ({
    Link: ({ children, href }: { children: ReactNode; href: string }) => <a href={href}>{children}</a>,
    useForm: (initial: Record<string, unknown>) => {
        const [data, setFormData] = useState(initial);
        return {
            data,
            setData: (key: string, value: unknown) => setFormData((previous) => ({ ...previous, [key]: value })),
            post: mocks.post,
            put: mocks.put,
            processing: false,
            errors: {},
        };
    },
}));

const options = {
    calendarEvents: [{ id: 8, title: 'Family dinner', start_datetime: '2026-12-10T18:00:00' }],
    members: [{ id: 3, name: 'Alex' }],
};

describe('AssignmentForm', () => {
    beforeEach(() => {
        vi.clearAllMocks();
    });

    it('submits new assignment details', () => {
        render(<AssignmentForm {...options} />);

        fireEvent.change(screen.getByLabelText('Titel'), { target: { value: 'Prepare dinner' } });
        fireEvent.change(screen.getByLabelText('Kalenderbegivenhed'), { target: { value: '8' } });
        fireEvent.change(screen.getByLabelText('Tildel til'), { target: { value: '3' } });
        fireEvent.click(screen.getByLabelText('Vigtig opgave'));
        fireEvent.click(screen.getByRole('button', { name: 'Gem opgave' }));

        expect(mocks.post).toHaveBeenCalledWith('/profile.assignments.store');
    });

    it('uses the update route when editing an existing assignment', () => {
        render(
            <AssignmentForm
                {...options}
                assignment={{
                    id: 17,
                    title: 'Existing task',
                    description: null,
                    locale: 'da',
                    calendar_event_id: 8,
                    assigned_member_id: 3,
                    is_important: false,
                }}
            />,
        );

        fireEvent.click(screen.getByRole('button', { name: 'Gem opgave' }));

        expect(mocks.put).toHaveBeenCalledWith('/profile.assignments.update');
        expect(mocks.post).not.toHaveBeenCalled();
    });

    it('calls the provided cancel handler instead of navigating away', () => {
        const onCancel = vi.fn();
        render(<AssignmentForm {...options} onCancel={onCancel} />);

        fireEvent.click(screen.getByRole('button', { name: 'Annuller' }));

        expect(onCancel).toHaveBeenCalledOnce();
    });

    it('passes the success handler to assignment updates', () => {
        const onSuccess = vi.fn();
        render(
            <AssignmentForm
                {...options}
                assignment={{
                    id: 17,
                    title: 'Existing task',
                    description: null,
                    locale: 'da',
                    calendar_event_id: 8,
                    assigned_member_id: 3,
                    is_important: false,
                }}
                onSuccess={onSuccess}
            />,
        );

        fireEvent.click(screen.getByRole('button', { name: 'Gem opgave' }));

        expect(mocks.put).toHaveBeenCalledWith('/profile.assignments.update', { onSuccess });
    });
});
