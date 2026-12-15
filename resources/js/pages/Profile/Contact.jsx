import { Link, useForm } from "@inertiajs/react";

export default function Contact({ data, slug, label, tabs, auth }) {
    const {
        data: formData,
        setData,
        put,
        processing,
        errors,
        isDirty,
    } = useForm({
        email: data.email,
        mobile: data.mobile,
        landline: data.landline,
        url: data.url,
        info: data.info,
    });

    const submit = (e) => {
        e.preventDefault();
        if (!isDirty) return;
        put(route("contact.user.update", [data.id, auth.id]));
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
                    <fieldset className="fieldset">
                        <legend className="fieldset-legend">Mobile</legend>
                        <input
                            type="text"
                            name="mobile"
                            id="mobile"
                            value={formData.mobile}
                            className="input"
                            onChange={(e) => setData("mobile", e.target.value)}
                        />
                        <p className="label">+(469) 4536.3893</p>
                    </fieldset>
                    <fieldset className="fieldset">
                        <legend className="fieldset-legend">Landline</legend>
                        <input
                            type="text"
                            name="landline"
                            id="landline"
                            value={formData.landline}
                            className="input"
                            onChange={(e) => setData("landline", e.target.value)}
                        />
                        <p className="label">+(469) 4536.3893</p>
                    </fieldset>
                    <fieldset className="fieldset">
                        <legend className="fieldset-legend">URL</legend>
                        <input
                            type="text"
                            name="url"
                            id="url"
                            value={formData.url}
                            className="input"
                            onChange={(e) => setData("url", e.target.value)}
                        />
                        <p className="label">https://www.johndoe.com</p>
                    </fieldset>
                    <fieldset className="fieldset">
                        <legend className="fieldset-legend">Info</legend>
												<textarea
													name="info"
													id="info"
													value={formData.info}
													className="textarea"
													onChange={(e) => setData("info", e.target.value)}
												></textarea>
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
