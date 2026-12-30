import { Link } from '@inertiajs/react';

type Stakeholder = {
    id: number;
    name: string;
    email: string;
    role: string;
    influence: number;
    active: boolean;
    notes: string | null;
    organization: string;
};

type props = {
    stakeholder: Stakeholder;
};

export default function({ stakeholder }: props) {
    return (
        <div>
            <div>
                <Link href="/training/stakeholders">
                    go to stakeholders
                </Link>
            </div>
            <div>
                Stakeholder name is {stakeholder.name}
            </div>
            <div>
                Stakeholder email is {stakeholder.email}
            </div>
            <div>
                Stakeholder role is {stakeholder.role}
            </div>
            <div>
                Stakeholder influence is {stakeholder.influence}
            </div>
            <div>
                Stakeholder active status is {stakeholder.active? 'active': 'stopped'}
            </div>
            {stakeholder.notes && (
                <div>
                    Stakeholder notes:  {stakeholder.notes}
                </div>
            )}
        </div>
    );
}