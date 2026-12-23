import { Link, Form } from "@inertiajs/react";
import FormAvatar from "../../components/FormAvatar";

export default function Profile({ data, slug, label, tabs, auth, errors }) {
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
                    <FormAvatar
                        name="image"
                        id="image"
                        defaultValue={route("files.users.avatar", data.id)}
                    />

                    <fieldset className="fieldset">
                        <legend className="fieldset-legend">Name</legend>
                        <input
                            type="text"
                            name="name"
                            id="name"
                            defaultValue={data.name}
                            className="input"
                        />
                        <p className="label">{errors.name && <span className="text-red-500">{errors.name}</span>} John Doe</p>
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
                        <p className="label">{errors.email && <span className="text-red-500">{errors.email}</span>} johndoe@garage.com</p>
                    </fieldset>
                    <fieldset className="fieldset">
                        <legend className="fieldset-legend">Password</legend>
                        <input
                            type="password"
                            name="password"
                            id="password"
                            className="input"
														autoComplete="new-password"
                        />
                        <p className="label">{errors.password && <span className="text-red-500">{errors.password}</span>} P@ssword123</p>
                    </fieldset>
                    <fieldset className="fieldset">
                        <legend className="fieldset-legend">Confirm password</legend>
                        <input
                            type="password"
                            name="confirm"
                            id="confirm"
                            className="input"
														autoComplete="new-password"
                        />
                        <p className="label">{errors.confirm ? <span className="text-red-500">{errors.confirm}</span> : 'Confirmed typed password above'} </p>
                    </fieldset>
                    <fieldset className="fieldset">
                        <legend className="fieldset-legend">Old Password</legend>
                        <input
                            type="password"
                            name="old_password"
                            id="old_password"
                            className="input"
														autoComplete="new-password"
                        />
                        <p className="label">{errors.old_password ? <span className="text-red-500">{errors.old_password}</span> : 'Enter the old password used'}</p>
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
