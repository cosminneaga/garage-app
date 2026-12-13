import { usePage, Link } from "@inertiajs/react";
import Auth from "../features/auth/Auth";
import Guest from "../features/auth/Guest";

import { Logs, House, Settings } from "lucide-react";

export default function InternalLayout({ children }) {
    const { logo } = usePage().props;

    return (
        <>
            <header>
                <div className="drawer lg:drawer-open">
                    <input
                        id="my-drawer-4"
                        type="checkbox"
                        className="drawer-toggle inline"
                    />
                    <div className="drawer-content">
                        {/* Navbar */}
                        <nav className="navbar w-full bg-base-300">
                            <label
                                htmlFor="my-drawer-4"
                                aria-label="open sidebar"
                                className="btn btn-square btn-ghost drawer-button"
                            >
                                {/* Sidebar toggle icon */}
                                <Logs />
                            </label>
                            <div className="flex flex-row justify-between items-center w-full">
                                <div>
                                    <h3>Garage Application</h3>
                                </div>
                                <div className="flex flex-row gap-4 items-center">
                                    <Auth>
                                        {/* <x-navigation::dropdown /> */}
                                    </Auth>

                                    <Guest>
                                        <div className="border-y-2 border-transparent hover:border-white transition-all delay-100 duration-80 ease-in-out">
                                            <Link
                                                href="/login"
                                                className="no-underline!"
                                            >
                                                Login
                                            </Link>
                                        </div>
                                        <div className="border-y-2 border-transparent hover:border-white transition-all delay-100 duration-80 ease-in-out">
                                            <Link
                                                href="/client/login"
                                                className="no-underline!"
                                            >
                                                Client Portal
                                            </Link>
                                        </div>
                                    </Guest>
                                </div>
                            </div>
                        </nav>
                        {/* Page content here */}
                        <main id="internal-layout" className="p-4">
                            {children}
                        </main>
                    </div>

                    <div className="drawer-side is-drawer-close:overflow-visible">
                        <label
                            htmlFor="my-drawer-4"
                            aria-label="close sidebar"
                            className="drawer-overlay"
                        ></label>
                        <div className="flex min-h-full flex-col items-start bg-base-200 is-drawer-close:w-14 is-drawer-open:w-64 p-2">
                            <div className="w-full flex flex-row justify-end">
                                <img
                                    src={logo}
                                    alt="logo"
                                    height="80"
                                    width="140"
                                    className="border"
                                />
                            </div>
                            {/* Sidebar content here */}
                            <ul className="menu w-full grow space-y-3 -mx-4">
                                {/* List item */}
                                <li>
                                    <button
                                        className="is-drawer-close:tooltip is-drawer-close:tooltip-right"
                                        data-tip="Homepage"
                                    >
                                        {/* Home icon */}
                                        <House size={20} />
                                        <span className="is-drawer-close:hidden">
                                            Homepage
                                        </span>
                                    </button>
                                </li>

                                {/* List item */}
                                <li>
                                    <button
                                        className="is-drawer-close:tooltip is-drawer-close:tooltip-right"
                                        data-tip="Settings"
                                    >
                                        {/* Settings icon */}
                                        <Settings size={20} />
                                        <span className="is-drawer-close:hidden">
                                            Settings
                                        </span>
                                    </button>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </header>
        </>
    );
}
