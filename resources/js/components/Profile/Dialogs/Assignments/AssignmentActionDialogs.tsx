import {
    Dialog,
    DialogContent,
    DialogDescription,
    DialogFooter,
    DialogHeader,
    DialogTitle,
} from '@/components/ui/dialog';

type AssignmentActionTarget = {
    title: string;
    is_completed: boolean;
    is_archived: boolean;
};

type AssignmentActionDialogProps = {
    assignment: AssignmentActionTarget;
    isOpen: boolean;
    onOpenChange: (open: boolean) => void;
    onConfirm: () => void;
};

type ConfirmationDialogProps = {
    isOpen: boolean;
    onOpenChange: (open: boolean) => void;
    title: string;
    description: string;
    confirmLabel: string;
    onConfirm: () => void;
    destructive?: boolean;
};

function ConfirmationDialog({
    isOpen,
    onOpenChange,
    title,
    description,
    confirmLabel,
    onConfirm,
    destructive = false,
}: ConfirmationDialogProps) {
    return (
        <Dialog open={isOpen} onOpenChange={onOpenChange}>
            <DialogContent>
                <DialogHeader>
                    <DialogTitle>{title}</DialogTitle>
                    <DialogDescription>{description}</DialogDescription>
                </DialogHeader>
                <DialogFooter>
                    <button
                        type="button"
                        onClick={() => onOpenChange(false)}
                        className="rounded border px-4 py-2"
                    >
                        Annuller
                    </button>
                    <button
                        type="button"
                        onClick={onConfirm}
                        className={`rounded px-4 py-2 text-white ${destructive ? 'bg-red-700 hover:bg-red-800' : 'bg-blue-800 hover:bg-blue-900'}`}
                    >
                        {confirmLabel}
                    </button>
                </DialogFooter>
            </DialogContent>
        </Dialog>
    );
}

export function CompleteAssignmentDialog({
    assignment,
    ...props
}: AssignmentActionDialogProps) {
    const isCompleted = assignment.is_completed;
    const action = isCompleted ? 'genåbne' : 'fuldføre';

    return (
        <ConfirmationDialog
            {...props}
            title={isCompleted ? 'Genåbn opgave?' : 'Fuldfør opgave?'}
            description={`Er du sikker på, at du vil ${action} "${assignment.title}"?`}
            confirmLabel={isCompleted ? 'Genåbn' : 'Fuldfør'}
        />
    );
}

export function ArchiveAssignmentDialog({
    assignment,
    ...props
}: AssignmentActionDialogProps) {
    const isArchived = assignment.is_archived;
    const action = isArchived ? 'gendanne' : 'arkivere';

    return (
        <ConfirmationDialog
            {...props}
            title={isArchived ? 'Gendan opgave?' : 'Arkivér opgave?'}
            description={`Er du sikker på, at du vil ${action} "${assignment.title}"?`}
            confirmLabel={isArchived ? 'Gendan' : 'Arkivér'}
        />
    );
}

export function DeleteAssignmentDialog({
    assignment,
    ...props
}: AssignmentActionDialogProps) {
    return (
        <ConfirmationDialog
            {...props}
            title="Slet opgave?"
            description={`Er du sikker på, at du vil slette "${assignment.title}"? Denne handling kan ikke fortrydes.`}
            confirmLabel="Slet"
            destructive
        />
    );
}
