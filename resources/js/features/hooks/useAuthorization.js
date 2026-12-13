import { usePage } from "@inertiajs/react";

export default function useAuthorization() {
    const { auth } = usePage().props;

    return {
        hasRole: (role) => auth.roles.includes(role),
        hasAnyRole: (roles) => roles.some((role) => auth.roles.includes(role)),
        can: (permission) => auth.permissions.includes(permission),
        cannot: (permission) => !auth.permissions.includes(permission),
    };
}
