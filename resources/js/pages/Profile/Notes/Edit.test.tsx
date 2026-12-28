import { fireEvent, render, screen, waitFor } from '@testing-library/react';
import { forwardRef, useImperativeHandle, useRef, useState, type ReactNode } from 'react';
import { beforeEach, describe, expect, it, vi } from 'vitest';
import EditNote from './Edit';

const mocks = vi.hoisted(() => ({ save: vi.fn(), put: vi.fn(), transform: vi.fn() }));

vi.mock('@/layouts/profile/profile-layout', () => ({
  default: ({ children }: { children: ReactNode }) => <div>{children}</div>,
}));

vi.mock('@/components/Editors/UpdateNoteEditor', () => ({
  default: forwardRef(function Editor({ initialContent }: { initialContent: string }, ref) {
    useImperativeHandle(ref, () => ({ save: mocks.save }));
    return <div data-testid="editor">{initialContent}</div>;
  }),
}));

vi.mock('@inertiajs/react', () => ({
  Link: ({ children, href }: { children: ReactNode, href: string }) => <a href={href}>{children}</a>,
  useForm: (initial: { title: string, note_content: string, type: string, family_member_ids: number[], family_child_ids: number[] }) => {
    const [data, setFormData] = useState(initial);
    const transform = useRef((value: typeof initial) => value);
    return {
      data,
      setData: (key: keyof typeof initial, value: string | number[]) => setFormData((previous) => ({ ...previous, [key]: value })),
      transform: (callback: (value: typeof initial) => typeof initial) => {
        mocks.transform(callback);
        transform.current = callback;
      },
      put: (url: string) => mocks.put(url, transform.current(data)),
      processing: false,
      errors: {},
    };
  },
}));

const note = { title: 'Existing title', slug: 'existing-title', note_content: 'Original content', type: 'health', family_member_ids: [1], family_child_ids: [] };
const familyMembers = [{ id: 1, name: 'Anna' }, { id: 2, name: 'Lars' }];
const familyChildren = [{ id: 3, name: 'Maja' }];

describe('EditNote', () => {
  beforeEach(() => {
    vi.clearAllMocks();
  });

  it('loads the note and submits the latest editor content and selected type', async () => {
    mocks.save.mockResolvedValue({ blocks: [{ type: 'paragraph', data: { text: 'Latest' } }] });
    render(<EditNote note={note} familyMembers={familyMembers} familyChildren={familyChildren} />);

    expect(screen.getByRole('textbox', { name: 'Notens titel' })).toHaveTextContent(note.title);
    expect(screen.getByTestId('editor')).toHaveTextContent(note.note_content);
    expect(screen.getByRole('combobox', { name: 'Notetype' })).toHaveValue('health');
    const title = screen.getByRole('textbox', { name: 'Notens titel' });
    title.innerText = 'Changed';
    fireEvent.input(title);
    expect(screen.getByText('Changed', { selector: 'p' })).toBeInTheDocument();
    fireEvent.change(screen.getByRole('combobox', { name: 'Notetype' }), { target: { value: 'family' } });
    expect(screen.getByRole('checkbox', { name: 'Anna' })).toBeChecked();
    fireEvent.click(screen.getByRole('checkbox', { name: 'Anna' }));
    fireEvent.click(screen.getByRole('checkbox', { name: 'Lars' }));
    fireEvent.click(screen.getByRole('checkbox', { name: 'Maja' }));
    fireEvent.click(screen.getByRole('button', { name: 'Gem note' }));

    await waitFor(() => expect(mocks.put).toHaveBeenCalledWith('/profile.notes.update', {
      title: 'Changed',
      note_content: JSON.stringify({ blocks: [{ type: 'paragraph', data: { text: 'Latest' } }] }),
      type: 'family',
      family_member_ids: [2],
      family_child_ids: [3],
    }));
  });

  it('keeps an existing type outside the create options', () => {
    render(<EditNote note={{ ...note, type: 'appointment' }} familyMembers={familyMembers} familyChildren={familyChildren} />);
    expect(screen.getByRole('combobox', { name: 'Notetype' })).toHaveValue('appointment');
  });

  it('shows an error and does not submit if the editor cannot save', async () => {
    mocks.save.mockRejectedValue(new Error('save failed'));
    const log = vi.spyOn(console, 'error').mockImplementation(() => {});
    render(<EditNote note={note} familyMembers={familyMembers} familyChildren={familyChildren} />);

    fireEvent.click(screen.getByRole('button', { name: 'Gem note' }));
    expect(await screen.findByRole('alert')).toHaveTextContent('Kunne ikke gemme');
    expect(mocks.put).not.toHaveBeenCalled();
    log.mockRestore();
  });
});
