import { MouseEvent } from 'react';
import ProfileOverviewLayout from '@/layouts/profile/profile-layout';
import { useForm } from '@inertiajs/react';


import CreateNoteEditor, {type CreateNoteEditorHandle} from '@/components/Editors/CreateNoteEditor';

import {useState, useRef} from 'react';
import { LiaSave } from "react-icons/lia";
import NotePeopleFields, { type NotePerson } from '@/components/Profile/Notes/NotePeopleFields';

type NoteItemProps = {
  title: string;
  note_content: string;
  type: string;
  locale: string;
  family_member_ids: number[];
  family_child_ids: number[];
}

const CreateNote = ({ familyMembers, familyChildren }: { familyMembers: NotePerson[]; familyChildren: NotePerson[] }) => {
  const editorRef = useRef<CreateNoteEditorHandle>(null);
  const [saving, setSaving] = useState<boolean>(false);
  const [editorError, setEditorError] = useState<string | null>(null);

  const handleEditorChange = (content: string) => {
    setData('note_content', content);
  };

  const { data, setData, post, transform, processing, errors } = useForm<NoteItemProps>({
    title: 'Ny note',
    note_content: '',
    type: 'general',
    locale: 'da',
    family_member_ids: [],
    family_child_ids: [],
  });

  const handleCreateNote = async (e: MouseEvent<HTMLButtonElement>) => {
    e.preventDefault();
    if (saving) return;
    setSaving(true);
    setEditorError(null);

    try {
      if (!editorRef.current) throw new Error('Editor.js is not available')
      const content = JSON.stringify(await editorRef.current.save());
      transform((data) => ({ ...data, note_content: content }));
      post(route('profile.notes.create'));
    } catch (error) {
      console.error('Could not save note content', error)
      setEditorError('Kunne ikke gemme notens indhold. Prøv igen.');
    } finally {
      setSaving(false);
    }
  }

    return (
      <ProfileOverviewLayout title="Create Note">
        <div className="toolbar-header h-25 bg-white fixed top-15 left-0 w-full shadow-sm">
          <div className="flex items-center h-full m-auto justify-between max-w-[1520px]">
            <div className="flex-1">
              <select name="note-type" id="type" value={data.type} onChange={(type) => setData('type', type.target.value)}>
                <option value="general">Generel note</option>
                <option value="health">Sundheds note</option>
                <option value="milestone">Milepæls note</option>
                <option value="family">Familie note</option>
              </select>
            </div>
            <div className="flex-1 m-auto">
              <p className="text-2xl font-bold">
                {data?.title}
              </p>
            </div>
            <div className="note-title">
              <div className="toolbar-actions">
                <div className="action">
                  <button
                    className="bg-gray-100/50 hover:bg-gray-50/50 shadow-sm cursor-pointer text-blue-800 font-bold p-2 rounded focus:outline-none focus:shadow-outline"
                    type="button"
                    aria-label="Gem note"
                    onClick={(e) => handleCreateNote(e)}
                    disabled={processing}
                  >
                    <LiaSave className="inline-block text-2xl" />
                  </button>
                </div>
              </div>
            </div>
          </div>
        </div>
        <form className="mt-20">
          <div className="mb-4">
            <h1
              className="text-7xl mb-2 font-medium outline-none"
              contentEditable={true}
              suppressContentEditableWarning={true}
              onInput={(e) => setData('title', (e.target as HTMLHeadingElement).innerText)}
            >
              Ny note
            </h1>
          </div>
          <div className="mb-4">
            <CreateNoteEditor
              ref={editorRef}
              onChange={handleEditorChange}
            />
          </div>
          <NotePeopleFields
            familyMembers={familyMembers}
            familyChildren={familyChildren}
            memberIds={data.family_member_ids}
            childIds={data.family_child_ids}
            onMembersChange={(ids) => setData('family_member_ids', ids)}
            onChildrenChange={(ids) => setData('family_child_ids', ids)}
          />
          {editorError && <p role="alert" className="text-red-600">{editorError}</p>}
          {Object.values(errors).map((error, index) => <p role="alert" className="text-red-600" key={index}>{error}</p>)}
        </form>
      </ProfileOverviewLayout>
    );
};

export default CreateNote;