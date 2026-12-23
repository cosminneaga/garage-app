import { Link, Form } from "@inertiajs/react";

export default function Profile({ data, slug, label, tabs, auth }) {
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
                <Form
                    action={route("profile.users.update", auth.id)}
                    method="PUT"
                    disableWhileProcessing
                    className="inert:opacity-50 inert:pointer-events-none"
								>
                    <fieldset className="fieldset">
                        <legend className="fieldset-legend">Name</legend>
                        <input
                            type="text"
                            name="name"
                            id="name"
                            defaultValue={data.name}
                            className="input"
                        />
                        <p className="label">John Doe</p>
                    </fieldset>
                    <fieldset className="fieldset">
                        <legend className="fieldset-legend">Email</legend>
                        <input
                            type="email"
                            name="email"
                            id="email"
                            defaultValue={data.email}
                            className="input"
                        />
                        <p className="label">johndoe@garage.com</p>
                    </fieldset>

                    <div className="mt-4">
                        <button
                            type="submit"
                            className="btn btn-primary"
                        >
                            Update
                        </button>
                    </div>
                </Form>
            </div>
        </>
    );
}
