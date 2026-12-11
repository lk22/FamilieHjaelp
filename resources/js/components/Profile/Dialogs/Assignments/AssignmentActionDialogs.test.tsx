import { fireEvent, render, screen } from '@testing-library/react';
import { beforeEach, describe, expect, it, vi } from 'vitest';
import {
    ArchiveAssignmentDialog,
    CompleteAssignmentDialog,
    DeleteAssignmentDialog,
} from './AssignmentActionDialogs';

const assignment = {
    title: 'Prepare dinner',
    is_completed: false,
    is_archived: false,
};

const dialogProps = {
    assignment,
    isOpen: true,
    onOpenChange: vi.fn(),
    onConfirm: vi.fn(),
};

describe('assignment action dialogs', () => {
    beforeEach(() => {
        vi.clearAllMocks();
    });

    it('confirms completing an assignment', () => {
        render(<CompleteAssignmentDialog {...dialogProps} />);

        expect(screen.getByRole('heading', { name: 'Fuldfør opgave?' })).toBeInTheDocument();
        fireEvent.click(screen.getByRole('button', { name: 'Fuldfør' }));

        expect(dialogProps.onConfirm).toHaveBeenCalledOnce();
    });

    it('confirms archiving an assignment', () => {
        render(<ArchiveAssignmentDialog {...dialogProps} />);

        expect(screen.getByRole('heading', { name: 'Arkivér opgave?' })).toBeInTheDocument();
        fireEvent.click(screen.getByRole('button', { name: 'Arkivér' }));

        expect(dialogProps.onConfirm).toHaveBeenCalledOnce();
    });

    it('requires confirmation before deleting an assignment', () => {
        render(<DeleteAssignmentDialog {...dialogProps} />);

        expect(screen.getByText(/Denne handling kan ikke fortrydes/)).toBeInTheDocument();
        fireEvent.click(screen.getByRole('button', { name: 'Slet' }));

        expect(dialogProps.onConfirm).toHaveBeenCalledOnce();
    });
});
