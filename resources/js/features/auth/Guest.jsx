import { usePage } from "@inertiajs/react";

export default function Guest({permission, children}) {
    const { auth } = usePage().props;

    if (auth) {
        return null;
    }

    return <>{children}</>;
}
