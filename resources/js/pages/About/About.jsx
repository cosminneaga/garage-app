import ClientLayout from "../../layouts/ClientLayout";

function About() {
    return <h1>About page</h1>;
}

About.layout = page => <ClientLayout children={page} />
export default About;
