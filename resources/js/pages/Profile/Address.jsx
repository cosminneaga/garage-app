import { Link, Form } from "@inertiajs/react";
import { useState } from "react";
import FormSearchQuery from "../../components/FormSearchQuery";

export default function Address({ data, slug, label, tabs, auth }) {
    const [address, setAddress] = useState({
        country_id: data.country_id,
        state_id: data.state_id,
        city_id: data.city_id,
    });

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
                    action={route("address.user.update", [data.id, auth.id])}
                    method="PUT"
                    disableWhileProcessing
                    className="inert:opacity-50 inert:pointer-events-none grid gap-2 grid-cols-1 md:grid-cols-3"
                >
                    <FormSearchQuery
                        name="country_id"
                        label="Country"
                        description="Select one of the countries listed"
                        mapping={{ selector: "id", label: "name" }}
                        route_name="search.countries"
												defaultValue={data.country_id}
                        onChange={(id) => setAddress({ ...address, country_id: id })}
                    />

                    <FormSearchQuery
                        name="state_id"
                        label="State"
                        description="Select one of the states listed"
                        mapping={{ selector: "id", label: "name" }}
                        route_name="search.countries.states"
                        route_parameters={{ country: address.country_id }}
												defaultValue={data.state_id}
                        onChange={(id) =>
                            setAddress({ ...address, state_id: id })
                        }
                        key={`state-${address.country_id}`}
                    />

                    <FormSearchQuery
                        name="city_id"
                        label="City"
                        description="Select one of the cities listed"
                        mapping={{ selector: "id", label: "name" }}
                        route_name="search.states.cities"
                        route_parameters={{ state: address.state_id }}
												defaultValue={data.city_id}
                        onChange={(id) =>
                            setAddress({ ...address, city_id: id })
                        }
                        key={`city-${address.state_id}`}
                    />

                    <fieldset className="fieldset">
                        <legend className="fieldset-legend">Street Name</legend>
                        <input
                            type="text"
                            name="name"
                            id="name"
                            defaultValue={data.name}
                            className="input"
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
                            defaultValue={data.number}
                            className="input"
                        />
                        <p className="label">Flower Street</p>
                    </fieldset>
                    <fieldset className="fieldset">
                        <legend className="fieldset-legend">Postcode</legend>
                        <input
                            type="text"
                            name="postcode"
                            id="postcode"
                            defaultValue={data.postcode}
                            className="input"
                        />
                        <p className="label">362 9203</p>
                    </fieldset>
                    <fieldset className="fieldset">
                        <legend className="fieldset-legend">Unit</legend>
                        <input
                            type="text"
                            name="unit"
                            id="unit"
                            defaultValue={data.unit}
                            className="input"
                        />
                        <p className="label">Unit 1B</p>
                    </fieldset>
                    <fieldset className="fieldset">
                        <legend className="fieldset-legend">Floor</legend>
                        <input
                            type="text"
                            name="floor"
                            id="floor"
                            defaultValue={data.floor}
                            className="input"
                        />
                        <p className="label">3rd</p>
                    </fieldset>
                    <fieldset className="fieldset">
                        <legend className="fieldset-legend">Building</legend>
                        <input
                            type="text"
                            name="building"
                            id="building"
                            defaultValue={data.building}
                            className="input"
                        />
                        <p className="label">2T</p>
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
