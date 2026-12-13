import { usePage } from "@inertiajs/react";

export default function Can({permission, children}) {
    const { auth } = usePage().props;

    if (!auth) {
        return null;
    }

    return <>{children}</>;
}
