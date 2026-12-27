import {useState, type JSX} from 'react'
import ProfileOverviewLayout from '@/layouts/profile/profile-layout';

import DeleteNoteDialog from '@/components/Profile/Dialogs/DeleteNoteDialog';
import { Link } from '@inertiajs/react';

import { BsFillPencilFill } from "react-icons/bs";
import { FaTrash } from "react-icons/fa";

import { renderSanitizedMarkup } from '@/util/renderSanitizedMarkup';

type Note = {
  id: number;
  title: string;
  slug: string;
  note_content: string;
  created_at: string;
  family_member_id: number;
  user_id: number;
  formattedCreatedAt: string;
  formattedUpdatedAt: string;
  created_by_member: string | null;
}

interface ShowNoteProps {
  note: Note;
}

export default function Show({ note }: ShowNoteProps) {
  const [isDeleteDialogOpen, setIsDeleteDialogOpen] = useState(false);

  let noteContent: string | JSX.Element | JSX.Element[] = note.note_content;

  if (typeof note.note_content === 'string' && note.note_content.trim() !== '') {
    noteContent = note.note_content;
  }

  if (typeof note.note_content === 'string') {
    try {
      const parsedContent = JSON.parse(note.note_content);
      if (Array.isArray(parsedContent.blocks) && parsedContent.blocks.length > 0) {
        noteContent = renderSanitizedMarkup(parsedContent);
      }
    } catch (error) {
      console.error('Invalid EditorJS content:', error);
    }
  }

  return (
        <ProfileOverviewLayout
          title={`Noter for ${note.title}`}
        >
            <>
              <article className="mx-auto max-w-5xl">
                <header className="rounded-xl border-2 border-blue-300 bg-gradient-to-br from-blue-500 to-blue-900 px-6 py-8 text-white shadow-md sm:px-10 sm:py-10">
                  <h1 className="break-words text-3xl font-bold leading-tight sm:text-4xl">{note.title}</h1>
                  <div className="mt-5 flex flex-wrap gap-x-6 gap-y-2 text-sm leading-6 text-blue-50 sm:text-base">
                    <p>Oprettet d. {note.created_at} ({note.formattedCreatedAt})</p>
                    <p>Opdateret {note.formattedUpdatedAt}</p>
                    {note.created_by_member && <p>Oprettet af: {note.created_by_member}</p>}
                  </div>
                </header>
                <section aria-label="Notens indhold" className="mt-8 flex flex-col gap-6 sm:flex-row sm:items-start sm:justify-between">
                  <div className="min-w-0 max-w-3xl flex-1 break-words whitespace-pre-wrap text-base leading-7 text-blue-950 md:text-lg [&_.paragraph-block+*]:mt-4 [&_h2]:font-bold [&_h3]:font-semibold [&_h4]:font-semibold">
                    {noteContent}
                  </div>
                  <div className="flex shrink-0 flex-wrap gap-3">
                    <Link
                      href={route('profile.notes.edit', note.slug)}
                      aria-label="Rediger note"
                      className="inline-flex min-h-11 items-center gap-2 rounded-md bg-blue-800 px-4 py-2 font-semibold text-white hover:bg-blue-900 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-800"
                    >
                      <BsFillPencilFill aria-hidden="true" />
                      Rediger
                    </Link>
                    <button
                      type="button"
                      onClick={() => setIsDeleteDialogOpen(true)}
                      className="inline-flex min-h-11 items-center gap-2 rounded-md border border-red-700 px-4 py-2 font-semibold text-red-800 hover:bg-red-50 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-red-700"
                    >
                      <FaTrash aria-hidden="true" />
                      Slet note
                    </button>
                  </div>
                </section>
              </article>
              <DeleteNoteDialog isDialogOpen={isDeleteDialogOpen} setIsDialogOpen={setIsDeleteDialogOpen} note={note} />
            </>
        </ProfileOverviewLayout>
    );
}