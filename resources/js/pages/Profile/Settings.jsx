import { Link, useForm } from "@inertiajs/react";

export default function Settings({ data, slug, label, tabs, auth }) {

    const {
        data: formData,
        setData,
        put,
        processing,
        errors,
        isDirty,
    } = useForm({
        default_company: data.default_company,
    });

    const submit = (e) => {
        e.preventDefault();
        if (!isDirty) return;
        put(route("users.settings.update", auth.id));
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

            <div className="bg-base-300 p-4">
                <form onSubmit={submit}>
                    <legend className="fieldset-legend">
                        Select a company
                    </legend>
                    <fieldset className="fieldset">
                        <select
                            name="default_company"
                            id="default_company"
                            className="input"
                            defaultValue={formData.default_company}
														onChange={(e) => setData("default_company", e.target.value)}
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
