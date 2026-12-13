export default function Home({ name, auth }) {
    return (
        <>
            <div className="h-50 p-4 border-rose-400 border">
                <h1 className="text-3xl">Hello, {name}</h1>
                <p>How are you?</p>

                <button className="btn btn-primary">Click Me</button>
            </div>

            <div data-theme="coffee">
                <div className="p-6">
                    <button className="btn btn-secondary">
                        Cupcake Button
                    </button>
                </div>
            </div>
        </>
    );
}
