import { usePage, Link } from "@inertiajs/react";
import Auth from "../features/auth/Auth";
import Guest from "../features/auth/Guest";

import {
    Logs,
    House,
    Settings,
    Rss,
    Info,
    UserRound,
    HouseArrowRight,
} from "lucide-react";

export default function InternalLayout({ children }) {
    const { logo, auth } = usePage().props;

    return (
        <>
            <header>
                {/* <img src={route('files.users.avatar', auth.id)} alt="" /> */}
                <div className="drawer lg:drawer-open">
                    <input
                        id="my-drawer-4"
                        type="checkbox"
                        className="drawer-toggle inline"
                    />
                    <div className="drawer-content">
                        {/* Navbar */}
                        <nav className="navbar w-full bg-base-300">
                            <div>
                                <Guest>
                                    <Link href={route('home')} className="w-full flex flex-row justify-end pr-3">
                                        <img
                                            src={logo}
                                            alt="logo"
                                            height="50"
                                            width="80"
                                        />
                                    </Link>
                                </Guest>
                                <Auth>
                                    <label
                                        htmlFor="my-drawer-4"
                                        aria-label="open sidebar"
                                        className="btn btn-square btn-ghost drawer-button"
                                    >
                                        {/* Sidebar toggle icon */}
                                        <Logs />
                                    </label>
                                </Auth>
                            </div>
                            <div className="flex flex-row justify-between items-center w-full">
                                <div>
                                    <h3>Garage Application</h3>
                                </div>
                                <div className="flex flex-row gap-4 items-center">
                                    <Auth>
                                        <ul className="menu bg-base-200 lg:menu-horizontal">
                                            <li>
                                                <Link
                                                    href="#"
                                                    className="text-xs"
                                                >
                                                    <House size={17} />
                                                    Inbox
                                                    <span className="badge badge-xs">
                                                        + 99
                                                    </span>
                                                </Link>
                                            </li>
                                            <li>
                                                <Link
                                                    href="#"
                                                    className="text-xs"
                                                >
                                                    <Rss size={17} />
                                                    Updates
                                                    <span className="badge badge-xs badge-warning">
                                                        NEW
                                                    </span>
                                                </Link>
                                            </li>
                                            <li>
                                                <Link
                                                    href="#"
                                                    className="text-xs"
                                                >
                                                    <Info size={17} />
                                                    Stats
                                                    <span className="badge badge-xs badge-info"></span>
                                                </Link>
                                            </li>
                                            <li>
                                                <details>
                                                    <summary>
                                                        Profile
                                                        <div className="avatar">
                                                            <div className="w-5 rounded-full">
                                                                <img
                                                                    src={
                                                                        auth
                                                                            ? route(
                                                                                  "files.users.avatar",
                                                                                  auth.id,
                                                                              )
                                                                            : ""
                                                                    }
                                                                    alt=""
                                                                />
                                                            </div>
                                                        </div>
                                                    </summary>

                                                    <ul className="right-0">
                                                        <li>
                                                            <Link
                                                                href={route(
                                                                    "profile.users.edit",
                                                                )}
                                                                className="text-green-600"
                                                            >
                                                                <UserRound
                                                                    size={18}
                                                                />
                                                                Profile &
                                                                Settings
                                                            </Link>
                                                        </li>
                                                        <li>
                                                            <Link
                                                                href={route(
                                                                    "logout",
                                                                )}
                                                                className="text-red-600"
                                                            >
                                                                <HouseArrowRight
                                                                    size={18}
                                                                />
                                                                Logout
                                                            </Link>
                                                        </li>
                                                    </ul>
                                                </details>
                                            </li>
                                        </ul>
                                    </Auth>

                                    <Guest>
                                        <div className="border-y-2 border-transparent hover:border-white transition-all delay-100 duration-80 ease-in-out">
                                            <Link
                                                href="/login"
                                                className="no-underline! text-sm"
                                            >
                                                Login
                                            </Link>
                                        </div>
                                        <div className="border-y-2 border-transparent hover:border-white transition-all delay-100 duration-80 ease-in-out">
                                            <Link
                                                href={route('client.login')}
                                                className="no-underline! text-sm"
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

                    <Auth>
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
                    </Auth>
                </div>
            </header>
        </>
    );
}
