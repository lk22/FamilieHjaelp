import AssignmentForm from '@/components/Profile/Assignments/AssignmentForm';
import {
    Dialog,
    DialogContent,
    DialogDescription,
    DialogHeader,
    DialogTitle,
} from '@/components/ui/dialog';

type Assignment = {
    id: number;
    title: string;
    description: string | null;
    locale: string;
    calendar_event_id: number;
    assigned_member_id: number;
    is_important: boolean;
};

type CalendarEventOption = { id: number; title: string; start_datetime: string };
type MemberOption = { id: number; name: string };

type EditAssignmentDialogProps = {
    assignment: Assignment;
    calendarEvents: CalendarEventOption[];
    members: MemberOption[];
    isOpen: boolean;
    onOpenChange: (open: boolean) => void;
};

export default function EditAssignmentDialog({
    assignment,
    calendarEvents,
    members,
    isOpen,
    onOpenChange,
}: EditAssignmentDialogProps) {
    return (
        <Dialog open={isOpen} onOpenChange={onOpenChange}>
            <DialogContent className="max-h-[90vh] overflow-y-auto sm:max-w-2xl">
                <DialogHeader>
                    <DialogTitle>Rediger opgave</DialogTitle>
                    <DialogDescription>
                        Opdater oplysningerne for opgaven.
                    </DialogDescription>
                </DialogHeader>
                <AssignmentForm
                    assignment={assignment}
                    calendarEvents={calendarEvents}
                    members={members}
                    onCancel={() => onOpenChange(false)}
                    onSuccess={() => onOpenChange(false)}
                />
            </DialogContent>
        </Dialog>
    );
}
