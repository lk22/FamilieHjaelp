import { render, screen, within } from '@testing-library/react';
import { describe, expect, it, vi } from 'vitest';
import type { ReactNode } from 'react';
import Index from '@/pages/Profile/Notes/Index';

vi.mock('@/layouts/profile/profile-layout', () => ({
  default: ({ children }: { children: ReactNode }) => <>{children}</>,
}));

vi.mock('@/components/Profile/Dialogs/CreateNoteDialog', () => ({
  CreateNoteDialog: () => null,
}));

describe('Note list archive status', () => {
  it('keeps archived notes visible and marks them across note types', () => {
    const routeSpy = vi.spyOn(globalThis, 'route');
    const base = { note_content: '', locale: 'da', created_at: '2026-12-28' };
    render(<Index notes={[
      { ...base, id: 1, title: 'Aktiv', slug: 'aktiv', type: 'general', is_archived: false },
      { ...base, id: 2, title: 'Familie', slug: 'familie', type: 'family', is_archived: true },
      { ...base, id: 3, title: 'Andet', slug: 'andet', type: 'appointment', is_archived: true },
    ]} />);

    expect(within(screen.getByRole('link', { name: /Familie/ })).getByText('Arkiveret')).toBeInTheDocument();
    expect(within(screen.getByRole('link', { name: /Andet/ })).getByText('Arkiveret')).toBeInTheDocument();
    expect(within(screen.getByRole('link', { name: /Aktiv/ })).queryByText('Arkiveret')).not.toBeInTheDocument();
    expect(routeSpy).toHaveBeenCalledWith('profile.notes.show', { note: 'familie' });
    expect(routeSpy).toHaveBeenCalledWith('profile.notes.show', { note: 'andet' });
    routeSpy.mockRestore();
  });
});
