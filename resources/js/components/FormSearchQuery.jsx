import { useState, useEffect, useRef } from "react";
import { Search } from "lucide-react";
import debounce from "debounce";
import { useDebouncedCallback } from "use-debounce";

export default function FormSearchQuery({
    name,
    label,
    description = "",
    defaultValue = null,
    route_name,
    route_parameters = {},
    mapping = { selector: "id", label: "name" },
    onInput,
    onChange,
}) {
    const [value, setValue] = useState(defaultValue);
    const [search, setSearch] = useState("");
    const [list, setList] = useState([]);
    const render = useRef(true);

    const fetchData = async (search, parameters) => {
        const res = await fetch(
            route(route_name, { ...parameters, search: search }),
            {
                method: "QUERY",
            },
        );
        const json = await res.json();
        setList(json);
        return json;
    };
    const debounced = useDebouncedCallback((v, p) => fetchData(v, p), 750);

    useEffect(() => {
        if (render.current && defaultValue) {
            render.current = false;
            async function finit() {
                const res = await fetchData(defaultValue, route_parameters);
                res && res[0] && setSearch(res[0][mapping.label]);
            }
            finit();
            return;
        }

        debounced(search, route_parameters);
    }, [search]);

    useEffect(() => {
        onChange && onChange(value);
        onInput && onInput(value);
    }, [value]);

    const onItemClick = (item) => {
        document.activeElement?.blur();
        setSearch(item[mapping.label]);
        setValue(item[mapping.selector]);
    };

    return (
        <>
            <div className="dropdown w-full">
                <fieldset className="fieldset">
                    <legend className="fieldset-legend">{label}</legend>
                    <label className="input relative">
                        <Search size="20" />
                        <input
                            type="text"
                            required
                            placeholder="Search"
                            name={`${name}-search`}
                            id={`${name}-search`}
                            onInput={(e) => setSearch(e.target.value)}
                            onFocus={(e) => fetchData(search, route_parameters)}
                            value={search}
                            tabIndex={0}
                            className="z-1"
                        />
                        <input
                            name={name}
                            id={name}
                            className="hidden absolute top-0 left-0 z-0"
                            value={value}
                            onInput={(e) => setValue(e.target.value)}
                        />
                    </label>
                    <p className="label">{description}</p>
                </fieldset>

                <ul
                    tabIndex={-1}
                    className="dropdown-content bg-base-100 rounded-box py-2 px-4 shadow-sm z-99 max-h-45 overflow-y-auto"
                >
                    {list.map((item) => (
                        <li
                            key={item[mapping.selector]}
                            className="py-2 text-xs opacity-60 tracking-wide hover:opacity-100! hover:cursor-pointer!"
                            onClick={() => onItemClick(item)}
                        >
                            {item[mapping.label]}
                        </li>
                    ))}
                </ul>
            </div>
        </>
    );
}
