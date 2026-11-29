<style type="text/css">

    /* =========================================
       THEME
    ========================================= */

    :root {
        --primary: #172554;
        --accent: #2563eb;
        --text: #334155;
        --muted: #435369;
        --border: #e2e8f0;
        --surface: #f8fafc;
        --white: #ffffff;
    }

    /* =========================================
       PAGE
    ========================================= */

    @page {
        margin: 42px 42px 70px 42px;
    }

    *,
    *::before,
    *::after {
        box-sizing: border-box;
    }

    html {
        font-size: 16px;
        line-height: 1.5;
    }

    body {
        margin: 0;
        color: var(--text);
        background: var(--white);
        font-family: DejaVu Sans, sans-serif;
        font-size: 14px;
        line-height: 1.55;
        text-align: left;
    }

    div.invoice-container {
        max-width: 650px;
        margin: auto;
    }

    /* =========================================
       RESET
    ========================================= */

    blockquote,
    dl,
    dd,
    h1, h2, h3, h4, h5, h6,
    hr, figure, p, pre {
        margin: 0;
    }

    h1, h2, h3, h4, h5, h6 {
        font-size: inherit;
        font-weight: inherit;
    }

    strong, b {
        font-weight: bold;
    }

    a {
        color: var(--accent);
        text-decoration: none;
    }

    img {
        max-width: 100%;
        height: auto;
        border: 0;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        border-spacing: 0;
    }

    /* =========================================
       ORIGINAL UTILITY CLASSES
    ========================================= */

    .block { display: block; }
    .inline-block { display: inline-block; }
    .fixed { position: fixed; }

    .-top-12 { top: -42px; }
    .-left-12 { left: -42px; }
    .-right-12 { right: -42px; }
    .-bottom-14 { bottom: -56px; }
    .-bottom-20 { bottom: -70px; }

    .w-full { width: 100%; }
    .min-w-28 { min-width: 112px; }
    .w-28 { width: 112px; }

    .size-1 {
        width: 4px;
        height: 4px;
    }

    .-mt-px { margin-top: -1px; }

    .mx-12 {
        margin-left: 42px;
        margin-right: 42px;
    }

    .mt-12 { margin-top: 42px; }

    .mb-1 { margin-bottom: 4px; }
    .mb-2 { margin-bottom: 8px; }
    .mb-3 { margin-bottom: 12px; }
    .mb-5 { margin-bottom: 20px; }
    .mb-6 { margin-bottom: 24px; }
    .mb-8 { margin-bottom: 28px; }
    .mb-12 { margin-bottom: 42px; }

    .-ml-12 { margin-left: -42px; }
    .-mr-12 { margin-right: -42px; }

    .p-0 { padding: 0; }
    .p-px { padding: 1px; }
    .py-px {
        padding-top: 1px;
        padding-bottom: 1px;
    }

    .py-1, .pt-1 { padding-top: 4px; }
    .pb-1 { padding-bottom: 4px; }

    .pr-2 { padding-right: 8px; }
    .pl-2 { padding-left: 8px; }

    .py-2 {
        padding-top: 8px;
        padding-bottom: 8px;
    }

    .p-2 { padding: 8px; }
    .pr-5 { padding-right: 20px; }

    .py-6 {
        padding-top: 24px;
        padding-bottom: 24px;
    }

    .px-12 {
        padding-left: 42px;
        padding-right: 42px;
    }

    /* =========================================
       TYPOGRAPHY
    ========================================= */

    .font-normal { font-weight: normal; }

    .text-xs {
        font-size: 12px;
        line-height: 1.5;
    }

    .text-sm {
        font-size: 14px;
        line-height: 1.5;
    }

    .text-2xl {
        font-size: 30px;
        line-height: 1.2;
    }

    .text-left { text-align: left; }
    .text-right { text-align: right; }

    .align-top { vertical-align: top; }

    .whitespace-nowrap { white-space: nowrap; }
    .whitespace-pre-line { white-space: pre-line; }

    /* =========================================
       COLORS
    ========================================= */

    .text-gray-500 { color: var(--muted); }

    .bg-white { background-color: var(--white); }
    .bg-zinc-100 { background-color: var(--surface); }

    /* =========================================
       BORDERS
    ========================================= */

    .border-gray-200 {
        border-color: var(--border);
    }

    .border-b {
        border-bottom: 1px solid var(--border);
    }

    .border-t {
        border-top: 1px solid var(--border);
    }

    .border-2 {
        border: 2px solid var(--primary);
    }

    .rounded-full {
        border-radius: 9999px;
    }

    /* =========================================
       MAIN INVOICE CONTAINER
    ========================================= */

    body > div {
        width: 100% !important;
        border: 0 !important;
    }

    /* =========================================
       INVOICE HEADER
    ========================================= */

    body > div > table:first-child {
        margin-bottom: 34px;
        border-bottom: 2px solid var(--primary);
    }

    body > div > table:first-child > tbody > tr > td {
        padding-bottom: 22px;
    }

    body > div > table:first-child h1 {
        color: var(--primary);
        font-size: 30px;
        line-height: 1.2;
        letter-spacing: 1px;
        font-weight: bold;
        text-transform: uppercase;
    }

    body > div > table:first-child h1 + p {
        color: var(--accent);
        font-size: 12px;
        font-weight: bold;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    /* Header metadata */

    body > div > table:first-child td table td {
        padding: 3px 8px 3px 0;
        color: var(--muted);
        font-size: 12px;
        vertical-align: top;
    }

    body > div > table:first-child td table td strong {
        color: var(--primary);
    }

    body > div > table:first-child td table tr:first-child td {
        color: var(--primary);
        font-size: 13px;
    }

    /* Logo */

    body > div > table:first-child > tbody > tr > td:last-child {
        text-align: right;
    }

    body > div > table:first-child img {
        display: inline-block;
        max-width: 150px;
        max-height: 85px;
        object-fit: contain;
    }

    /* =========================================
       SELLER / BUYER / SHIPPING
    ========================================= */

    body > div > table:nth-child(2) {
        margin-bottom: 32px;
    }

    body > div > table:nth-child(2) > tbody > tr > td {
        padding: 0 16px 0 0;
        vertical-align: top;
    }

    body > div > table:nth-child(2) > tbody > tr > td:last-child {
        padding-right: 0;
    }

    body > div > table:nth-child(2) > tbody > tr > td > p:first-child {
        margin-bottom: 12px;
        padding-bottom: 7px;
        border-bottom: 1px solid var(--border);
        color: var(--accent);
        font-size: 12px;
        font-weight: bold;
        letter-spacing: 1px;
        text-transform: uppercase;
    }

    /* Party and address content */

    body > div > table:nth-child(2) td {
        color: var(--text);
        font-size: 12px;
        line-height: 1.7;
    }

    /* =========================================
       INVOICE ITEMS TABLE
    ========================================= */

    body > div > table:nth-child(3) {
        margin-bottom: 24px;
        border-collapse: collapse;
    }

    body > div > table:nth-child(3) thead {
        display: table-header-group;
    }

    body > div > table:nth-child(3) thead tr {
        background: var(--primary);
    }

    body > div > table:nth-child(3) thead th {
        padding: 11px 9px;
        border: 0;
        color: var(--white);
        font-size: 12px;
        font-weight: bold;
        letter-spacing: .6px;
        text-transform: uppercase;
    }

    body > div > table:nth-child(3) thead th:first-child {
        padding-left: 12px;
    }

    body > div > table:nth-child(3) thead th:last-child {
        padding-right: 12px;
        text-align: right;
    }

    body > div > table:nth-child(3) tbody td {
        padding: 12px 9px;
        border-bottom: 1px solid var(--border);
        color: var(--text);
        font-size: 12px;
        vertical-align: top;
    }

    body > div > table:nth-child(3) tbody tr:nth-child(even):not(:last-child) {
        background: var(--surface);
    }

    body > div > table:nth-child(3) tbody td:first-child {
        padding-left: 12px;
    }

    body > div > table:nth-child(3) tbody td:last-child {
        padding-right: 12px;
    }

    /* Item name */

    body > div > table:nth-child(3) tbody td strong {
        color: var(--primary);
        font-size: 14px;
    }

    /* Item description */

    body > div > table:nth-child(3) tbody td p + p {
        padding-top: 4px;
        color: var(--muted);
        font-size: 12px;
        line-height: 1.5;
    }

    /* =========================================
       FINANCIAL SUMMARY
    ========================================= */

    /* All summary rows */

    body > div > table:nth-child(3) tbody tr:has(td[colspan]) td {
        padding-top: 8px;
        padding-bottom: 8px;
        border-bottom: 1px solid var(--border);
    }

    /* Summary labels */

    body > div > table:nth-child(3) tbody tr:has(td[colspan]) td:nth-child(2) {
        color: var(--muted);
        font-size: 12px;
    }

    /* Summary values */

    body > div > table:nth-child(3) tbody tr:has(td[colspan]) td:last-child {
        color: var(--text);
        font-size: 12px;
        font-weight: bold;
        text-align: right;
    }

    /* Total row */

    body > div > table:nth-child(3) tbody tr:last-child td {
        padding-top: 15px;
        padding-bottom: 15px;
        border-top: 2px solid var(--primary);
        border-bottom: 0;
        background: var(--accent-light);
        color: var(--primary);
        font-size: 14px;
        font-weight: bold;
    }

    body > div > table:nth-child(3) tbody tr:last-child td:last-child {
        font-size: 16px;
    }

    /* =========================================
       DESCRIPTIONS
    ========================================= */

    body > div > div {
        color: var(--muted);
        font-size: 12px;
        line-height: 1.7;
    }

    /* =========================================
       PAYMENT INSTRUCTIONS
    ========================================= */

    body > div > div.mt-12 {
        margin-top: 32px;
        padding-top: 16px;
        border-top: 1px solid var(--border);
    }

    /* =========================================
       PAGE NUMBER
    ========================================= */

    .dompdf-page:after {
        content: counter(page);
    }

</style>
