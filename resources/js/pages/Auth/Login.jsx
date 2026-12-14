import { Key, UserRound, MailExclamationPoint } from "lucide-react";

export default function Login() {
    return (
        <>
            <form action={route('login.authenticate')} method="POST">
                <div className="max-w-105 mx-auto p-6">
                    <div className="divider text-xl">Login</div>

                    <fieldset className="fieldset">
                        <label htmlFor="email" className="label">
                            Email
                        </label>
                        <label className="input validator w-full">
                            <MailExclamationPoint />
                            <input
                                type="email"
                                name="email"
                                id="email"
                                placeholder="mail@site.com"
                                required
																className="input"
                            />
                        </label>
                        <div className="validator-hint hidden">
                            Enter valid email address
                        </div>
                    </fieldset>

                    <fieldset className="fieldset">
                        <label htmlFor="password" className="label">
                            Password
                        </label>
                        <label className="input validator w-full">
                            <Key />
                            <input
                                type="password"
                                name="password"
                                id="password"
                                required
                                placeholder="Password"
                                minLength={8}
                                // pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}"
                                title="Must be more than 8 characters, including number, lowercase letter, uppercase letter"
                            />
                        </label>
                        <p className="validator-hint hidden">
                            Must be more than 8 characters, including
                            <br />
                            At least one number <br />
                            At least one lowercase letter <br />
                            At least one uppercase letter
                        </p>
                    </fieldset>

                    <div className="divider"></div>
                    <fieldset className="fieldset">
                        <button className="btn btn-soft btn-success">
                            Submit
                        </button>
                    </fieldset>
                </div>
            </form>
        </>
    );
}
