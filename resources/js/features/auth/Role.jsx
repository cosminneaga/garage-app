import { usePage } from "@inertiajs/react";

export default function Role({role, children}) {
    const { auth } = usePage().props;
    const roles = Array.isArray(role) ? role : [role];

    if (!roles.some(r => auth.roles.includes(r))) {
        return null;
    }

    return <>{children}</>;
}
