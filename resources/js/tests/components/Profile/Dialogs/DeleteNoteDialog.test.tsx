import { fireEvent, render, screen } from '@testing-library/react';
import { afterEach, describe, expect, it, vi } from 'vitest';
import DeleteNoteDialog from '@/components/Profile/Dialogs/DeleteNoteDialog';

const deleteNote = vi.hoisted(() => vi.fn());

vi.mock('@inertiajs/react', () => ({
  useForm: () => ({ delete: deleteNote }),
}));

const note = { id: 1, title: 'Min note', slug: 'min-note' };

afterEach(() => {
  vi.clearAllMocks();
  vi.unstubAllGlobals();
});

describe('DeleteNoteDialog', () => {
  it('renders only when open and closes without deleting', () => {
    const setIsDialogOpen = vi.fn();
    const { rerender } = render(
      <DeleteNoteDialog isDialogOpen={false} setIsDialogOpen={setIsDialogOpen} note={note} />,
    );

    expect(screen.queryByRole('dialog')).not.toBeInTheDocument();

    rerender(<DeleteNoteDialog isDialogOpen={true} setIsDialogOpen={setIsDialogOpen} note={note} />);

    expect(screen.getByRole('dialog', { name: 'Slet note' })).toBeInTheDocument();
    expect(screen.getByText('Er du sikker på, at du vil slette noten "Min note"?')).toBeInTheDocument();
    fireEvent.click(screen.getByRole('button', { name: 'Close' }));

    expect(setIsDialogOpen).toHaveBeenCalledWith(false);
    expect(deleteNote).not.toHaveBeenCalled();
  });

  it('deletes the selected note and closes the dialog', () => {
    const setIsDialogOpen = vi.fn();
    const route = vi.fn(() => '/notes/min-note');
    vi.stubGlobal('route', route);

    render(<DeleteNoteDialog isDialogOpen={true} setIsDialogOpen={setIsDialogOpen} note={note} />);
    fireEvent.click(screen.getByRole('button', { name: 'Slet' }));

    expect(route).toHaveBeenCalledWith('profile.notes.destroy', 'min-note');
    expect(deleteNote).toHaveBeenCalledWith('/notes/min-note');
    expect(setIsDialogOpen).toHaveBeenCalledWith(false);
  });
});
