// import axios from "axios";
// import moment from "moment";
// import "flowbite";
// import './echo';
// import "./pagination";
// import Alpine from "alpinejs";
// import ServerRequest from "./request";
// import Dropzone from "dropzone";

import "../css/app.css";

import { createInertiaApp } from "@inertiajs/react";
import { createRoot } from "react-dom/client";

import InternalLayout from "./layouts/InternalLayout";


// window.axios = axios;
// window.axios.defaults.headers.common["X-Requested-With"] = "XMLHttpRequest";
// window.DatePicker = Datepicker;
// window.ServerRequest = ServerRequest;
// window.moment = moment;
// window.Dropzone = Dropzone;
// window.Alpine = Alpine;

// window.submitResourceDeleteForm = (formId) => {
//     const form = document.querySelector(`form#${formId}`);
//     form.submit();
// };

// window.setInputValue = (inputId) => {
//     console.log('Time has been set for input with ID: ' + inputId);
//     const input = document.getElementById(inputId);
//     input.value = moment().format('DD-MM-Y H:mm');
// };

// document.querySelectorAll('[modal-trigger]').forEach((element) => {
//     const value = element.getAttribute('modal-trigger');
//     element.setAttribute('data-modal-target', value);
//     element.setAttribute('data-modal-toggle', value);
//     element.classList.add('select-none', 'hover:bg-blue-800!', 'cursor-pointer!');
// });

createInertiaApp({
    resolve: name => {
        const pages = import.meta.glob('./pages/**/*.jsx', {eager: true});
        let page = pages[`./pages/${name}.jsx`];
        page.default.layout = page.default.layout || (page => <InternalLayout children={page} />);

        return page;
    },
    setup({ el, App, props }) {
        createRoot(el).render(<App {...props} />);
    },
});


// Alpine.store("notification", {
//     list_show: false,
//     indicator_show: false,
//     data: [],

//     showList() {
//         this.list_show = true;
//     },
//     hideList() {
//         this.list_show = false;
//     },
//     showIndicator() {
//         this.indicator_show = true;
//     },
//     hideIndicator() {
//         this.indicator_show = false;
//     },
// });

// Alpine.start();
