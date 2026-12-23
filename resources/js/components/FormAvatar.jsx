import { useRef, useState } from "react";
import { Camera } from "lucide-react";

export default function FormAvatar({ id, name, defaultValue }) {
    const [image, setImage] = useState(null);
    const input = useRef(null);

    const handleFileChange = (event) => {
        const file = event.target.files[0];

        if (file) {
            setImage(URL.createObjectURL(file));
        }
    };

    return (
        <fieldset className="avatar relative w-24">
            <div className="mask mask-squircle relative group">
                <img
                    alt="Tailwind-CSS-Avatar-component"
                    src={image ?? defaultValue}
                    className="z-5"
                />

                <div
                    onClick={(e) => input.current.click()}
                    className="z-2 top-0 left-0 right-0 bottom-0 bg-black/60 group-hover:block absolute hidden group-hover:cursor-pointer"
                >
                    <Camera
                        className="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2"
                        size={24}
                    />
                </div>
            </div>

            <input
                ref={input}
                id={id}
                name={name}
                type="file"
                accept="image/*"
                className="hidden absolute z-0"
                onChange={handleFileChange}
            />
        </fieldset>
    );
}
