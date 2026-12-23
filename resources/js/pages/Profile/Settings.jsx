import { Link, Form } from "@inertiajs/react";

export default function Settings({ data, slug, label, tabs, auth }) {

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
                    action={route("users.settings.update", auth.id)}
                    method="PUT"
                    disableWhileProcessing
                    className="inert:opacity-50 inert:pointer-events-none"
                    onSuccess={(d) => window.location.reload()}
                >
                    <legend className="fieldset-legend">
                        Select a company
                    </legend>
                    <fieldset className="fieldset">
                        <select
                            name="default_company"
                            id="default_company"
                            className="input"
                            defaultValue={auth.settings.default_company}
                        >
                            {data.available_companies.map((company) => (
                                <option key={company.id} value={company.id}>
                                    {company.name}
                                </option>
                            ))}
                        </select>
                        <p className="label">
                            Companies that you are linked to
                        </p>
                    </fieldset>
                    <fieldset className="fieldset">
                        <select
                            name="theme"
                            id="theme"
                            className="input"
                            defaultValue={auth.settings.theme}
                        >
                            {data.themes.map((t) => (
                                <option key={t.value} value={t.value}>
                                    {t.label}
                                </option>
                            ))}
                        </select>
                        <p className="label">
                            Choose the desired application theme
                        </p>
                    </fieldset>

                    <div className="mt-4">
                        <button type="submit" className="btn btn-primary">
                            Update
                        </button>
                    </div>
                </Form>
            </div>
        </>
    );
}
