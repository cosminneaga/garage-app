import { useState, useEffect, useRef } from "react";
import { Search } from "lucide-react";
import debounce from "debounce";
import { useDebouncedCallback } from "use-debounce";

export default function SearchQuery({ name, label, description = "" }) {
    const isFirstRender = useRef(true);
    const [value, setValue] = useState("");
		const [selected, setSelected] = useState(null);
    const [data, setData] = useState([]);
    const [dropdown, setDropdown] = useState(true);

    const fetchData = debounce(async (search) => {
        const res = await fetch(route("search.countries", { search: search }), {
            method: "QUERY",
        });
        setData(await res.json());
    }, 750);

    const debounced = useDebouncedCallback((v) => fetchData(v), 750);
    useEffect(() => debounced(value), [value]);

    return (
        <>
            <div className="dropdown">
                <fieldset className="fieldset">
                    <legend className="fieldset-legend">{label}</legend>
                    <label className="input">
                        <Search size="20" />
                        <input
                            type="search"
                            required
                            placeholder="Search"
                            name={`${name}-search`}
                            id={`${name}-search`}
                            // onKeyUp={(e) => setValue(e.target.value)}
                            onChange={(e) => setValue(e.target.value)}
                            defaultValue={value}
                            tabIndex={0}
                        />
												<input
													name={name}
													id={name}
													className="hidden"
													defaultValue={selected}
													onChange={() => setDropdown(false)}
												/>
                    </label>
                    <p className="label">{description}</p>
                </fieldset>

                <ul
                    tabIndex={-1}
                    className="dropdown-content menu bg-base-100 rounded-box z-1 p-2 shadow-sm w-full"
                >
                    {data.map((d) => (
                        <li
                            key={d.id}
                            className="py-2 text-xs opacity-60 tracking-wide hover:opacity-100! hover:cursor-pointer!"
														onClick={() => {setDropdown(false); setSelected(d.id); setValue(d.name);}}
                        >
                            {d.name}
                        </li>
                    ))}
                </ul>
            </div>
        </>
    );
}
