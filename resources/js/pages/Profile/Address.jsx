import { Link, useForm } from "@inertiajs/react";
import SearchQuery from "../../components/Form/SearchQuery";

export default function Address({ data, slug, label, tabs }) {
    const {
        data: formData,
        setData,
        put,
        processing,
        errors,
        isDirty,
    } = useForm({
        name: data.name,
        number: data.number,
        postcode: data.postcode,
        unit: data.unit,
        floor: data.floor,
        building: data.building,
        country_id: data.country_id,
        state_id: data.state_id,
        city_id: data.city_id,
    });

    const submit = (e) => {
        e.preventDefault();
        if (!isDirty) return;
        put(route("address.user.update", [data.id, auth.id]));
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
                    {/* country_id */}
                    <div className="flex gap-2">
                        <SearchQuery
                            name="country_id"
                            label="Country"
                            description="Select one of the countries listed"
                            mapping={{ selector: "id", label: "name" }}
                            route_name="search.countries"
                            onChange={(country_id) =>
                                setData("country_id", country_id)
                            }
                        />

                        <SearchQuery
                            name="state_id"
                            label="State"
                            description="Select one of the states listed"
                            mapping={{ selector: "id", label: "name" }}
                            route_name="search.countries.states"
                            route_parameters={{ country: formData.country_id }}
                            onChange={(state_id) =>
                                setData("state_id", state_id)
                            }
                            key={`state-${formData.country_id}`}
                        />

                        <SearchQuery
                            name="city_id"
                            label="City"
                            description="Select one of the cities listed"
                            mapping={{ selector: "id", label: "name" }}
                            route_name="search.states.cities"
                            route_parameters={{ state: formData.state_id }}
                            onChange={(state_id) => setData("city_id", city_id)}
                            key={`city-${formData.state_id}`}
                        />
                    </div>

                    <fieldset className="fieldset">
                        <legend className="fieldset-legend">Street Name</legend>
                        <input
                            type="text"
                            name="name"
                            id="name"
                            value={formData.name}
                            className="input"
                            onChange={(e) => setData("name", e.target.value)}
                        />
                        <p className="label">Flower Street</p>
                    </fieldset>
                    <fieldset className="fieldset">
                        <legend className="fieldset-legend">
                            Street Number
                        </legend>
                        <input
                            type="text"
                            name="number"
                            id="number"
                            value={formData.number}
                            className="input"
                            onChange={(e) => setData("number", e.target.value)}
                        />
                        <p className="label">Flower Street</p>
                    </fieldset>
                    <fieldset className="fieldset">
                        <legend className="fieldset-legend">Postcode</legend>
                        <input
                            type="text"
                            name="postcode"
                            id="postcode"
                            value={formData.postcode}
                            className="input"
                            onChange={(e) =>
                                setData("postcode", e.target.value)
                            }
                        />
                        <p className="label">362 9203</p>
                    </fieldset>
                    <fieldset className="fieldset">
                        <legend className="fieldset-legend">Unit</legend>
                        <input
                            type="text"
                            name="unit"
                            id="unit"
                            value={formData.unit}
                            className="input"
                            onChange={(e) => setData("unit", e.target.value)}
                        />
                        <p className="label">Unit 1B</p>
                    </fieldset>
                    <fieldset className="fieldset">
                        <legend className="fieldset-legend">Floor</legend>
                        <input
                            type="text"
                            name="floor"
                            id="floor"
                            value={formData.floor}
                            className="input"
                            onChange={(e) => setData("floor", e.target.value)}
                        />
                        <p className="label">3rd</p>
                    </fieldset>
                    <fieldset className="fieldset">
                        <legend className="fieldset-legend">Building</legend>
                        <input
                            type="text"
                            name="building"
                            id="building"
                            value={formData.building}
                            className="input"
                            onChange={(e) =>
                                setData("building", e.target.value)
                            }
                        />
                        <p className="label">2T</p>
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
