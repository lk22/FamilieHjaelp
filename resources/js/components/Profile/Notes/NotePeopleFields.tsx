export type NotePerson = {
  id: number;
  name: string;
};

type Props = {
  familyMembers: NotePerson[];
  familyChildren: NotePerson[];
  memberIds: number[];
  childIds: number[];
  onMembersChange: (ids: number[]) => void;
  onChildrenChange: (ids: number[]) => void;
};

export default function NotePeopleFields({
  familyMembers,
  familyChildren,
  memberIds,
  childIds,
  onMembersChange,
  onChildrenChange,
}: Props) {
  const toggle = (ids: number[], id: number, checked: boolean) =>
    checked ? [...ids, id] : ids.filter((selected) => selected !== id);

  return (
    <fieldset className="my-6 border-t border-slate-300 pt-5">
      <legend className="px-1 text-lg font-semibold text-blue-900">Hvem handler noten om?</legend>
      <p className="mb-4 text-sm text-slate-600">Vælg de familiemedlemmer og børn, som noten handler om.</p>
      <div className="flex flex-wrap gap-x-12 gap-y-4">
        <fieldset>
          <legend className="mb-2 font-semibold text-slate-800">Familiemedlemmer</legend>
          {familyMembers.length === 0 && <p className="text-sm text-slate-600">Ingen familiemedlemmer.</p>}
          {familyMembers.map((member) => (
            <label key={member.id} className="flex min-h-10 items-center gap-2">
              <input
                type="checkbox"
                checked={memberIds.includes(member.id)}
                onChange={(event) => onMembersChange(toggle(memberIds, member.id, event.target.checked))}
                className="size-4 accent-blue-800"
              />
              {member.name}
            </label>
          ))}
        </fieldset>
        <fieldset>
          <legend className="mb-2 font-semibold text-slate-800">Børn</legend>
          {familyChildren.length === 0 && <p className="text-sm text-slate-600">Ingen børn.</p>}
          {familyChildren.map((child) => (
            <label key={child.id} className="flex min-h-10 items-center gap-2">
              <input
                type="checkbox"
                checked={childIds.includes(child.id)}
                onChange={(event) => onChildrenChange(toggle(childIds, child.id, event.target.checked))}
                className="size-4 accent-blue-800"
              />
              {child.name}
            </label>
          ))}
        </fieldset>
      </div>
    </fieldset>
  );
}
