import { useState } from 'react'
import { useForm } from '@inertiajs/react';

import {
  Dialog,
  DialogContent,
  DialogHeader,
  DialogTitle,
  DialogDescription,
  DialogFooter
} from '@/components/ui/dialog'

interface DeleteNoteDialogProps {
  isDialogOpen: boolean;
  setIsDialogOpen: (isOpen: boolean) => void;
  note: Note
}

type Note = {
  id: number;
  title: string;
  slug: string;
}

export default function DeleteNoteDialog({ isDialogOpen, setIsDialogOpen, note }: DeleteNoteDialogProps) {
  const [processing, setProcessing] = useState(false);

  const form = useForm<Note>({
    id: note.id,
    title: note.title,
    slug: note.slug
  });

  const handleDelete = () => {
    setProcessing(true);
    form.delete(route('profile.notes.destroy', note.slug));
    setProcessing(false);
    setIsDialogOpen(false);
  }

  const handleClose = () => {
    setProcessing(false);
    setIsDialogOpen(false);
  }

  return (
    <Dialog open={isDialogOpen} onOpenChange={(open) => {
      if (!open) handleClose();
    }}>
      <DialogContent
        className="w-auto gap-0 border-0 bg-white p-6 rounded-lg shadow-lg sm:max-w-none"
        overlayClassName="bg-black/50"
      >
        <DialogHeader className="gap-0 text-left">
          <DialogTitle className="text-xl font-bold leading-normal mb-4">Slet note</DialogTitle>
        </DialogHeader>
        {processing && <p>Sletter note... vent venligst!</p>}
        <DialogDescription className="text-base text-black">Er du sikker på, at du vil slette noten "{note.title}"?</DialogDescription>
        <DialogFooter className="mt-4 flex-row justify-end">
          <button
            onClick={() => {
              handleDelete();
            }}
            className="bg-red-600 text-white px-4 py-2 rounded-md"
          >
            Slet
          </button>
        </DialogFooter>
      </DialogContent>
    </Dialog>
  );
}