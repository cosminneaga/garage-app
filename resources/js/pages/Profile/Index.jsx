import { Link, useForm } from "@inertiajs/react";

export default function Profile({ data, slug, label, tabs }) {
    const {
        data: formData,
        setData,
        put,
        processing,
        errors,
        isDirty,
    } = useForm({
        name: data.name,
        email: data.email,
    });

    const submit = (e) => {
        e.preventDefault();
        if (!isDirty) return;
        put(route("profile.users.update", data.id));
    };

    return (
        <>
            <div role="tablist" className="tabs">
                {tabs.map((tab) => (
                    <Link
                        role="tab"
                        href={`?tab=${tab.slug}`}
                        key={tab.slug}
                        className={`tab ${tab.slug === slug ? "tab-active" : ""}`}
                    >
                        {tab.label}
                    </Link>
                ))}
            </div>

            <div className="bg-base-200 p-4">
                <form onSubmit={submit}>
                    <fieldset className="fieldset">
                        <legend className="fieldset-legend">Name</legend>
                        <input
                            type="text"
                            name="name"
                            id="name"
                            value={formData.name}
                            className="input"
                            onChange={(e) => setData("name", e.target.value)}
                        />
                        <p className="label">John Doe</p>
                    </fieldset>
                    <fieldset className="fieldset">
                        <legend className="fieldset-legend">Email</legend>
                        <input
                            type="email"
                            name="email"
                            id="email"
                            value={formData.email}
                            className="input"
                            onChange={(e) => setData("email", e.target.value)}
                        />
                        <p className="label">johndoe@garage.com</p>
                    </fieldset>

                    <div className="mt-4">
                        <button
                            type="submit"
                            className="btn btn-primary"
                            disabled={processing || !isDirty}
                        >
                            Submit
                        </button>
                    </div>
                </form>
            </div>
        </>
    );
}
