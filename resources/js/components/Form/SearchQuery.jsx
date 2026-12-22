import { useState, useEffect, useRef } from "react";
import { Search } from "lucide-react";
import debounce from "debounce";
import { useDebouncedCallback } from "use-debounce";

export default function SearchQuery({
    name,
    label,
    route_name,
    mapping = { selector: "id", label: "name" },
    description = "",
    route_parameters = {},
    onInput,
    onChange,
}) {
    const isFirstRender = useRef(true);
    const listRef = useRef(null);
    const processing = useRef(false);
    const [search, setSearch] = useState({
        id: null,
        name: "",
        action: "render",
    });
    const previousSearch = useRef(search);
    const [listData, setListData] = useState([]);

    const fetchData = debounce(async (search) => {
        const res = await fetch(
            route(route_name, { search: search, ...route_parameters }),
            {
                method: "QUERY",
            },
        );
        setListData(await res.json());
        // listRef.current?.scrollTo({
        //     top: listRef.current.scrollHeight,
        //     behavior: "smooth",
        // });

        listRef.current.scrollTop = listRef.current.scrollHeight;
    }, 750);
    const debounced = useDebouncedCallback((v) => fetchData(v), 750);

    useEffect(() => {
        if (isFirstRender.current) {
            isFirstRender.current = false;
            return;
        }

				onChange(search.id)

        if (
            search.action === "input-focus" &&
            previousSearch.current.action === "input-focus"
        ) {
            return;
        }

        if (search.action === "item-click") {
            return;
        }

        debounced(search.name);
        previousSearch.current = search;
    }, [search]);

    const onItemClick = (item) => {
        document.activeElement?.blur();
        setSearch({
            id: item[mapping.selector],
            name: item[mapping.label],
            action: "item-click",
        });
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
                            onChange={(e) => {
                                setSearch({
                                    id: search.id,
                                    name: e.target.value,
                                    action: "input-value",
                                });
                            }}
                            onFocus={(e) => {
                                setSearch({
                                    id: search.id,
                                    name: e.target.value,
                                    action: "input-focus",
                                });
                            }}
                            value={search.name}
                            tabIndex={0}
                            className="z-1"
                        />
                        <input
                            name={name}
                            id={name}
                            className="hidden absolute top-0 left-0 z-0"
                            defaultValue={search.id}
                        />
                    </label>
                    <p className="label">{description}</p>
                </fieldset>

                <ul
                    tabIndex={-1}
                    className="dropdown-content bg-base-100 rounded-box py-2 px-4 shadow-sm z-99 max-h-45 overflow-y-auto"
                    ref={listRef}
                >
                    {listData.map((item) => (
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
