import AssignmentForm from '@/components/Profile/Assignments/AssignmentForm';
import {
    Dialog,
    DialogContent,
    DialogDescription,
    DialogHeader,
    DialogTitle,
} from '@/components/ui/dialog';

type CalendarEventOption = { id: number; title: string; start_datetime: string };
type MemberOption = { id: number; name: string };

interface CreateAssignmentDialogProps {
    isOpen: boolean;
    onOpenChange: (open: boolean) => void;
    calendarEvents: CalendarEventOption[];
    members: MemberOption[];
}

export default function CreateAssignmentDialog({
    isOpen,
    onOpenChange,
    calendarEvents,
    members,
}: CreateAssignmentDialogProps) {
    return (
        <Dialog open={isOpen} onOpenChange={onOpenChange}>
            <DialogContent className="max-h-[90vh] overflow-y-auto sm:max-w-2xl">
                <DialogHeader>
                    <DialogTitle>Opret opgave</DialogTitle>
                    <DialogDescription>
                        Udfyld oplysningerne for at oprette en ny opgave.
                    </DialogDescription>
                </DialogHeader>
                <AssignmentForm
                    calendarEvents={calendarEvents}
                    members={members}
                    onCancel={() => onOpenChange(false)}
                />
            </DialogContent>
        </Dialog>
    );
}