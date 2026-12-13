import Can from "./auth/Can";
import useAuthorization from "./hooks/useAuthorization";

export default function Example() {
    const { hasRole, hasAnyRole, can, cannot } = useAuthorization();

    return (
        <>
            <Can permission="address-show">
                Authenticated user is able to do the action
            </Can>

            <Role role="administrator">
                <button>Manage users</button>
            </Role>

            <Role role={["administrator", "manager"]}>
                <button>Manage bookings</button>
            </Role>

            {can("address-show") && <button>Edit</button>}
            {hasRole("manager") && <button>Edit</button>}
            {hasAnyRole(["manager", "administrator"]) && <button>Edit</button>}
            {cannot("address-shows") && <button>Edit</button>}
        </>
    );
}
