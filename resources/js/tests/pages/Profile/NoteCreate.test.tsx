import { fireEvent, render, screen, waitFor } from '@testing-library/react';
import { forwardRef, useImperativeHandle, useRef, useState, type ReactNode } from 'react';
import { beforeEach, describe, expect, it, vi } from 'vitest';
import CreateNote from '@/pages/Profile/Notes/Create';

const mocks = vi.hoisted(() => ({ save: vi.fn(), submit: vi.fn() }));

vi.mock('@/layouts/profile/profile-layout', () => ({
  default: ({ children }: { children: ReactNode }) => <>{children}</>,
}));

vi.mock('@/components/Editors/CreateNoteEditor', () => ({
  default: forwardRef(function Editor(_, ref) {
    useImperativeHandle(ref, () => ({ save: mocks.save }));
    return <div>Editor</div>;
  }),
}));

vi.mock('@inertiajs/react', () => ({
  useForm: (initial: { title: string; note_content: string; type: string; locale: string; family_member_ids: number[]; family_child_ids: number[] }) => {
    const [data, setFormData] = useState(initial);
    const transform = useRef((value: typeof initial) => value);
    return {
      data,
      setData: (key: keyof typeof initial, value: string | number[]) => setFormData((previous) => ({ ...previous, [key]: value })),
      transform: (callback: (value: typeof initial) => typeof initial) => { transform.current = callback; },
      post: (url: string) => mocks.submit(url, transform.current(data)),
      processing: false,
      errors: {},
    };
  },
}));

describe('Create note attachments', () => {
  beforeEach(() => {
    vi.clearAllMocks();
  });

  it('submits the selected family members and children with the latest content', async () => {
    mocks.save.mockResolvedValue({ blocks: [{ type: 'paragraph', data: { text: 'Details' } }] });
    render(<CreateNote familyMembers={[{ id: 1, name: 'Anna' }, { id: 2, name: 'Lars' }]} familyChildren={[{ id: 3, name: 'Maja' }]} />);

    fireEvent.click(screen.getByRole('checkbox', { name: 'Anna' }));
    fireEvent.click(screen.getByRole('checkbox', { name: 'Lars' }));
    fireEvent.click(screen.getByRole('checkbox', { name: 'Maja' }));
    fireEvent.click(screen.getByRole('button', { name: 'Gem note' }));

    await waitFor(() => expect(mocks.submit).toHaveBeenCalledWith('/profile.notes.create', expect.objectContaining({
      family_member_ids: [1, 2],
      family_child_ids: [3],
      note_content: JSON.stringify({ blocks: [{ type: 'paragraph', data: { text: 'Details' } }] }),
    })));
  });
});
