import { act, fireEvent, render, screen, within } from '@testing-library/react';
import { beforeEach, describe, expect, it, vi } from 'vitest';
import { router } from '@inertiajs/react';
import type { ReactNode } from 'react';
import Show from '@/pages/Profile/Notes/Show';

vi.mock('@/layouts/profile/profile-layout', () => ({
  default: ({ children }: { children: ReactNode }) => <>{children}</>,
}));

const note = {
  id: 1,
  title: 'Familiens planer',
  slug: 'familiens-planer',
  note_content: JSON.stringify({
    blocks: [{ id: '1', type: 'paragraph', data: { text: 'Husk <strong>aftalen</strong>' } }],
  }),
  created_at: '27/12-2026',
  formattedCreatedAt: 'for en dag siden',
  formattedUpdatedAt: 'for en time siden',
  created_by_member: 'Anna',
  family_member_id: 1,
  user_id: 1,
  attached_members: [{ id: 2, name: 'Anders' }],
  attached_children: [{ id: 3, name: 'Maja' }],
  is_archived: false,
};

describe('Note view', () => {
  beforeEach(() => {
    vi.clearAllMocks();
  });

  it('displays the note content and metadata with the existing edit link', () => {
    render(<Show note={note} />);

    expect(screen.getByRole('heading', { name: note.title })).toBeInTheDocument();
    expect(screen.getByText('aftalen')).toHaveTextContent('aftalen');
    expect(screen.getByText(/Oprettet d\. 27\/12-2026/)).toBeInTheDocument();
    expect(screen.getByText('Opdateret for en time siden')).toBeInTheDocument();
    expect(screen.getByText('Oprettet af: Anna')).toBeInTheDocument();
    expect(screen.getByText('Anders')).toBeInTheDocument();
    expect(screen.getByText('Maja')).toBeInTheDocument();
    expect(screen.getByRole('link', { name: 'Rediger note' })).toHaveAttribute('href', '/profile.notes.edit');
  });

  it('opens the delete dialog when the button itself is clicked', () => {
    render(<Show note={note} />);

    fireEvent.click(screen.getByRole('button', { name: 'Slet note' }));

    expect(screen.getByRole('dialog', { name: 'Slet note' })).toBeInTheDocument();
    expect(screen.getByText('Er du sikker på, at du vil slette noten "Familiens planer"?')).toBeInTheDocument();
  });

  it('confirms before archiving and submits the archive request', () => {
    render(<Show note={note} />);

    fireEvent.click(screen.getByRole('button', { name: 'Arkivér note' }));
    const dialog = screen.getByRole('dialog', { name: 'Arkivér note?' });
    expect(within(dialog).getByText(/stadig være synlig/)).toBeInTheDocument();
    fireEvent.click(within(dialog).getByRole('button', { name: 'Annuller' }));
    expect(router.post).not.toHaveBeenCalled();

    fireEvent.click(screen.getByRole('button', { name: 'Arkivér note' }));
    fireEvent.click(within(screen.getByRole('dialog', { name: 'Arkivér note?' })).getByRole('button', { name: 'Arkivér' }));
    expect(router.post).toHaveBeenCalledWith('/profile.notes.archive', {}, expect.any(Object));
    const options = vi.mocked(router.post).mock.calls[0][2];
    act(() => options?.onError?.({ note: 'Kunne ikke arkivere' }));
    expect(screen.getByRole('alert')).toHaveTextContent('Noten kunne ikke arkiveres');
  });

  it('marks archived notes and does not offer archiving again', () => {
    render(<Show note={{ ...note, is_archived: true }} />);

    expect(screen.getByText('Arkiveret')).toBeInTheDocument();
    expect(screen.queryByRole('button', { name: 'Arkivér note' })).not.toBeInTheDocument();
  });
});
