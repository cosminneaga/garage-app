import { Link, Form } from "@inertiajs/react";

export default function Contact({ data, slug, label, tabs, auth }) {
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

            <div className="bg-base-300 p-4">
                <Form
                    action={route("contact.user.update", [data.id, auth.id])}
                    method="PUT"
                    disableWhileProcessing
                    className="inert:opacity-50 inert:pointer-events-none"
                >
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
                    <fieldset className="fieldset">
                        <legend className="fieldset-legend">Mobile</legend>
                        <input
                            type="text"
                            name="mobile"
                            id="mobile"
                            defaultValue={data.mobile}
                            className="input"
                        />
                        <p className="label">+(469) 4536.3893</p>
                    </fieldset>
                    <fieldset className="fieldset">
                        <legend className="fieldset-legend">Landline</legend>
                        <input
                            type="text"
                            name="landline"
                            id="landline"
                            defaultValue={data.landline}
                            className="input"
                        />
                        <p className="label">+(469) 4536.3893</p>
                    </fieldset>
                    <fieldset className="fieldset">
                        <legend className="fieldset-legend">URL</legend>
                        <input
                            type="text"
                            name="url"
                            id="url"
                            defaultValue={data.url}
                            className="input"
                        />
                        <p className="label">https://www.johndoe.com</p>
                    </fieldset>
                    <fieldset className="fieldset">
                        <legend className="fieldset-legend">Info</legend>
                        <textarea
                            name="info"
                            id="info"
                            defaultValue={data.info}
                            className="textarea"
                        ></textarea>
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
