import { Link } from '@inertiajs/react';

type Stakeholder = {
    id: number;
    name: string;
    role: string;
    influence: number;
    organization: string;
};

type props = {
    stakeholders: Stakeholder[];
};

export default function Index({stakeholders}: props) {
    return (
        <div className='stakeholderTable'>
            <h1>Stakeholders</h1>
            <table>
                <tr>
                    <th>Name</th>
                    <th>Role</th>
                    <th>Influence</th>
                    <th>Organization</th>
                </tr>
                {stakeholders.map((stakeholder) => (
                    <tr key={stakeholder.id}>
                        <td>
                            <Link href={`/training/stakeholders/${stakeholder.id}`}>
                                detail {stakeholder.name}
                            </Link>
                        </td>
                        <td>
                            {stakeholder.role}
                        </td>
                        <td>
                            {stakeholder.influence}
                        </td>
                        <td>
                            {stakeholder.organization}
                        </td>
                    </tr>
                ))}
            </table>
        </div>
    );
}