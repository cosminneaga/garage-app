import { Link } from "@inertiajs/react";

export default function Settings({ data, slug, label, tabs }) {
		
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

            <div className="bg-base-300 p-4">{JSON.stringify(data, null, 2)}</div>
        </>
    );
}
