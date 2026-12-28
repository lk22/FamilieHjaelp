import {useState} from 'react'
import ProfileOverviewLayout from '@/layouts/profile/profile-layout';

import {CreateNoteDialog} from '@/components/Profile/Dialogs/CreateNoteDialog';

import { FaArrowRightLong } from "react-icons/fa6";

import { Link } from '@inertiajs/react';

type Note = {
  id: number;
  title: string;
  slug: string;
  type: string;
  note_content: string;
  locale: string;
  created_at: string;
  is_archived: boolean;
}

function ArchivedLabel({ note }: { note: Note }) {
  return note.is_archived ? <p className="mt-2 text-sm font-semibold">Arkiveret</p> : null;
}

interface NoteListProps {
  notes: Note[];
}

export default function ProfileNotesIndex({notes}: NoteListProps) {
    const [isCreateNoteDialogOpen, setIsCreateNoteDialogOpen] = useState<boolean>(false);

    return (
        <ProfileOverviewLayout
          title="Notater"
        >
            <>
              <section className="bg-gradient-to-br from-blue-500 to-blue-900 rounded-xl h-45 shadow-md px-10 py-8 md:px-16 md:py-12 flex flex-col md:flex-col gap-4 border-2 border-blue-300">
                <h1 className="text-3xl text-blue-800 font-bold mb-2 md:mb-0 text-white">Familiens noter</h1>
                <p className="text-base md:text-lg leading-relaxed max-w-2xl text-white">
                    Her kan du få et hurtigt overblik over familiens noter.
                </p>
              </section>
              <section className="mt-4 min-h-65 md:px-16 md:py-12 pb-20">
                <h3 className="text-3xl font-bold mb-4">Generelle noter</h3>
                <p className="mb-4 text-gray-700">Her finder du alle generelle noter, der ikke er knyttet til specifikke aftaler.</p>
                <div className="grid grid-cols-2 gap-4">
                  {notes.filter(note => note.type === 'general').map((note) => (
                    <Link key={note.id} href={route('profile.notes.show', {note: note.slug})}>
                      <div className="note-item note-item-status-pending bg-blue-200 hover:bg-blue-300 transition duration-300 rounded-md p-6">
                        <div className="flex justify-between">
                          <div className="note-title">
                            <h3 className="text-xl font-bold">{note.title}</h3>
                          </div>
                          <div className="note-icon">
                            <FaArrowRightLong className="inline -ml-px"/>
                          </div>
                        </div>
                        <div className="note-type">
                          {note.type}
                        </div>
                        <ArchivedLabel note={note} />
                      </div>
                    </Link>
                  ))}
                  {!notes.filter(note => note.type === 'general').length && (
                    <p className="text-gray-700">Ingen generelle noter fundet.</p>
                  )}
                </div>
              </section>
              <section className="mt-4 min-h-65 md:px-16 md:py-12 gap-4 pb-20">
                <h3 className="text-3xl font-bold mb-4">Sundheds noter</h3>
                <p className="mb-4 text-gray-700">Her finder du alle sundheds noter, der ikke er knyttet til specifikke aftaler.</p>
                <div className="grid grid-cols-2 gap-4">
                  {notes.filter(note => note.type === 'health').map((note) => (
                    <Link key={note.id} href={route('profile.notes.show', {note: note.slug})}>
                      <div className="note-item note-item-status-pending bg-red-200 hover:bg-red-300 transition duration-300 rounded-md p-6">
                        <div className="flex justify-between">
                          <div className="note-title">
                            <h3 className="text-xl font-bold">{note.title}</h3>
                          </div>
                          <div className="note-icon">
                            <FaArrowRightLong className="inline -ml-px"/>
                          </div>
                        </div>
                        <div className="note-type">
                          Sundheds note
                        </div>
                        {!note.is_archived && <p className="text-gray-700">Dette er en note, der er i venteposition.</p>}
                        <ArchivedLabel note={note} />
                      </div>
                    </Link>
                  ))}
                  {!notes.filter(note => note.type === 'health').length && (
                    <p className="text-gray-700">Ingen sundheds noter fundet.</p>
                  )}
                </div>
              </section>
              <section className="mt-4 min-h-65 md:px-16 md:py-12 gap-4 pb-20">
                <h3 className="text-3xl font-bold mb-4">Familie noter</h3>
                <p className="mb-4 text-gray-700">Her finder du alle familie noter, der ikke er knyttet til specifikke aftaler.</p>
                <div className="grid grid-cols-2 gap-4">
                  {notes.filter(note => note.type === 'family' || note.type === 'Familie').map((note) => (
                    <Link key={note.id} href={route('profile.notes.show', {note: note.slug})}>
                      <div className="note-item note-item-status-pending bg-red-200 hover:bg-red-300 transition duration-300 rounded-md p-6">
                        <div className="flex justify-between">
                          <div className="note-title">
                            <h3 className="text-xl font-bold">{note.title}</h3>
                          </div>
                          <div className="note-icon">
                            <FaArrowRightLong className="inline -ml-px"/>
                          </div>
                        </div>
                        <div className="note-type">
                          Familie note
                        </div>
                        {!note.is_archived && <p className="text-gray-700">Dette er en note, der er i venteposition.</p>}
                        <ArchivedLabel note={note} />
                      </div>
                    </Link>
                  ))}
                  {!notes.some(note => note.type === 'family' || note.type === 'Familie') && (
                    <p className="text-gray-700">Ingen familie noter fundet.</p>
                  )}
                </div>
              </section>
              <section className="mt-4 min-h-65 md:px-16 md:py-12 gap-4 pb-20">
                <h3 className="text-3xl font-bold mb-4">Milepæls noter</h3>
                <p className="mb-4 text-gray-700">Her finder du alle familie noter, der ikke er knyttet til specifikke aftaler.</p>
                <div className="grid grid-cols-2 gap-4">
                  {notes.filter(note => note.type === 'milestone').map((note) => (
                    <Link key={note.id} href={route('profile.notes.show', {note: note.slug})}>
                      <div className="note-item note-item-status-pending bg-orange-200 hover:bg-orange-300 transition duration-300 rounded-md p-6">
                        <div className="flex justify-between">
                          <div className="note-title">
                            <h3 className="text-xl font-bold">{note.title}</h3>
                          </div>
                          <div className="note-icon">
                            <FaArrowRightLong className="inline -ml-px"/>
                          </div>
                        </div>
                        <div className="note-type">
                          Milepæls note
                        </div>
                        {!note.is_archived && <p className="text-gray-700">Dette er en note, der er i venteposition.</p>}
                        <ArchivedLabel note={note} />
                      </div>
                    </Link>
                  ))}
                  {!notes.filter(note => note.type === 'milestone').length && (
                    <p className="text-gray-700">Ingen milepæls noter fundet.</p>
                  )}
                </div>
              </section>
              {notes.some(note => !['general', 'health', 'family', 'Familie', 'milestone'].includes(note.type)) && (
                <section className="mt-4 md:px-16 md:py-12 pb-20">
                  <h3 className="text-3xl font-bold mb-4">Øvrige noter</h3>
                  <div className="grid grid-cols-2 gap-4">
                    {notes.filter(note => !['general', 'health', 'family', 'Familie', 'milestone'].includes(note.type)).map(note => (
                      <Link key={note.id} href={route('profile.notes.show', {note: note.slug})}>
                        <div className="note-item bg-blue-200 hover:bg-blue-300 transition duration-300 rounded-md p-6">
                          <h3 className="text-xl font-bold">{note.title}</h3>
                          <ArchivedLabel note={note} />
                        </div>
                      </Link>
                    ))}
                  </div>
                </section>
              )}
              <section className="notes-section mt-4 mx-15 relative bottom-10">
                <Link href={route('profile.notes.create')}>
                  <button
                      className="bg-blue-800 text-white px-4 py-2 rounded hover:bg-blue-900 transition-colors"
                  >
                      Opret note <FaArrowRightLong className="inline ml-2" />
                  </button>
                </Link>
                <CreateNoteDialog
                    isDialogOpen={isCreateNoteDialogOpen}
                    setIsDialogOpen={setIsCreateNoteDialogOpen}
                />
              </section>
            </>
        </ProfileOverviewLayout>
    );
}