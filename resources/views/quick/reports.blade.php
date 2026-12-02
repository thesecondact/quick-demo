<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Quick — Reports</title>
<style>
:root {
    color-scheme: dark;
    font-family: -apple-system, BlinkMacSystemFont,
        "Segoe UI", sans-serif;
}
* { box-sizing: border-box; }
body {
    margin: 0;
    background: #0d1626;
    color: #e7edf6;
    font-size: 14px;
}
main {
    max-width: 1450px;
    margin: auto;
    padding: 24px;
}
a { color: #65dac8; text-decoration: none; }
a:hover { text-decoration: underline; }
h1 { margin: 0; font-size: 29px; }
h2 { margin: 0 0 16px; font-size: 19px; }
.muted { color: #a6b9cc; }
.top {
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 16px;
    margin-bottom: 24px;
}
.nav { display: flex; gap: 16px; }
.panel {
    background: #162338;
    border: 1px solid #293b53;
    border-radius: 12px;
    padding: 19px;
    margin-bottom: 18px;
}
.filters {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 14px;
    align-items: end;
}
label {
    display: block;
    font-size: 12px;
    font-weight: 650;
    color: #b4c6d6;
    margin-bottom: 6px;
}
input, select {
    width: 100%;
    min-width: 0;
    background: #101a2a;
    color: #e7edf6;
    border: 1px solid #3b4b60;
    padding: 10px;
    border-radius: 8px;
    font: inherit;
}
input:focus, select:focus {
    outline: 1px solid #43bcae;
}
.cards {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 15px;
    margin: 18px 0;
}
.metric {
    background: #1b2c42;
    border: 1px solid #2c4159;
    border-radius: 11px;
    padding: 19px;
}
.metric .value {
    font-size: clamp(23px, 3vw, 36px);
    font-weight: 750;
    margin-top: 8px;
    font-variant-numeric: tabular-nums;
}
.teal { color: #5ee0d1; }
.columns {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 18px;
}
.breakdown {
    display: block;
    color: inherit;
    padding: 9px 2px;
    border-bottom: 1px solid #26374e;
}
.breakdown:hover {
    background: #21344b;
    text-decoration: none;
}
.line {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 12px;
    margin-bottom: 7px;
}
.amount { font-variant-numeric: tabular-nums; }
.bar-track {
    height: 10px;
    background: #26374e;
    border-radius: 20px;
    overflow: hidden;
}
.bar {
    height: 100%;
    border-radius: 20px;
    background: #43bcae;
}
.sub {
    margin-top: 5px;
    font-size: 11px;
    color: #9eb3c8;
}
.trend {
    display: grid;
    grid-template-columns: repeat(12, minmax(0, 1fr));
    align-items: end;
    gap: 8px;
    min-height: 245px;
}
.trend-column {
    height: 225px;
    display: flex;
    flex-direction: column;
    justify-content: flex-end;
    align-items: center;
    gap: 7px;
    min-width: 0;
}
.trend-bar-box {
    height: 180px;
    width: 100%;
    display: flex;
    align-items: flex-end;
    justify-content: center;
    border-bottom: 1px solid #53647a;
}
.trend-bar {
    width: 68%;
    max-width: 44px;
    min-height: 0;
    background: #43bcae;
    border-radius: 5px 5px 0 0;
}
.trend-label {
    font-size: 11px;
    color: #a6b9cc;
    white-space: nowrap;
}
.selected .trend-bar { background: #79e4d4; }
.monthly {
    width: 100%;
    border-collapse: collapse;
    font-size: 12px;
}
.monthly th, .monthly td {
    border-bottom: 1px solid #293b53;
    padding: 10px;
    text-align: right;
}
.monthly th:first-child, .monthly td:first-child {
    text-align: left;
}
.current { background: #203b4a; }
.table-scroll { overflow-x: auto; }
.details {
    width: 100%;
    border-collapse: collapse;
}
.details th, .details td {
    padding: 10px;
    border-bottom: 1px solid #293b53;
    text-align: left;
}
.details th { color: #abc3d3; font-size: 12px; }
.details .right { text-align: right; }
.empty { padding: 22px; color: #a6b9cc; }
@media(max-width:850px) {
    .filters { grid-template-columns: repeat(2, minmax(0,1fr)); }
    .columns { grid-template-columns: 1fr; }
}
@media(max-width:550px) {
    main { padding: 12px; }
    .cards { grid-template-columns: 1fr; }
    .filters { grid-template-columns: 1fr; }
    .trend { gap: 3px; }
    .trend-label { font-size: 9px; }
}
</style>

<!-- quick-reports-clear-filters-v1 -->
<style>
.quick-report-filter-actions {
    display: flex;
    justify-content: flex-end;
    margin-top: 12px;
}

#quick-reports-clear-filters {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    padding: 7px 12px;
    border: 1px solid #3b4b60;
    border-radius: 7px;
    color: #65dac8;
    font-size: 12px;
    font-weight: 650;
    text-decoration: none;
}

#quick-reports-clear-filters:hover {
    background: #263b50;
    border-color: #43bcae;
}
</style>


<!-- quick-reports-inline-clear-v1 -->
<style>
.quick-report-merchant-heading {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 8px;
    margin-bottom: 6px;
}

.quick-report-merchant-heading label {
    margin-bottom: 0;
}

.quick-report-merchant-heading #quick-reports-clear-filters {
    padding: 0 !important;
    margin: 0 !important;
    border: 0 !important;
    background: transparent !important;
    font-size: 12px;
    white-space: nowrap;
}

.quick-report-merchant-heading #quick-reports-clear-filters:hover {
    color: #ffffff;
    text-decoration: underline;
}

#report-filters {
    align-items: end;
}
</style>


<style>
.quick-reports-print-actions {
    display: flex;
    gap: 9px;
    justify-content: flex-end;
    margin: -5px 0 15px;
}
.quick-reports-print-actions a {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border: 1px solid #3b4b60;
    border-radius: 7px;
    padding: 9px 13px;
    color: #d5e5ef;
    background: #21354d;
    font-size: 12px;
    font-weight: 650;
    text-decoration: none;
}
.quick-reports-print-actions a:hover {
    border-color: #43bcae;
    color: #5ee0d1;
}
</style>


<style>
.quick-reports-print-footer {
    display: flex;
    justify-content: flex-end;
    margin-top: 20px;
}

.quick-reports-print-footer .quick-reports-print-actions {
    margin: 0;
}
</style>


<style>
/* QUICK GRAPH SCALES V1 */

.quick-labeled-chart {
    overflow-x:auto;
    padding-top:12px;
}

.quick-chart-frame {
    position:relative;
    padding-left:72px;
    min-width:740px;
}

.quick-chart-grid {
    position:absolute;
    left:72px;
    right:0;
    bottom:23px;
    height:240px;
    pointer-events:none;
}

.quick-chart-gridline {
    position:absolute;
    left:0;
    right:0;
    border-top:1px dashed rgba(166,185,204,.22);
}

.quick-chart-gridline span {
    position:absolute;
    right:calc(100% + 12px);
    top:0;
    transform:translateY(-50%);
    font-size:11px;
    color:#a6b9cc;
    white-space:nowrap;
    font-variant-numeric:tabular-nums;
}

.quick-chart-frame .trend {
    position:relative;
    min-height:263px;
    align-items:end;
}

.quick-chart-frame .trend-column {
    height:263px;
    gap:7px;
}

.quick-chart-frame .trend-bar-box {
    height:240px;
    position:relative;
    border-bottom:1px solid #53647a;
}

.quick-chart-frame .trend-bar {
    position:relative;
}

.quick-chart-frame .trend-label {
    height:16px;
    line-height:16px;
}

.quick-bar-amount {
    position:absolute;
    left:50%;
    bottom:calc(100% + 7px);
    transform:translateX(-50%);
    font-size:11px;
    font-weight:650;
    color:#e7edf6;
    white-space:nowrap;
    font-variant-numeric:tabular-nums;
}

.quick-chart-frame .trend-column:hover {
    text-decoration:none;
}

.quick-chart-frame .trend-column:hover .trend-bar {
    filter:brightness(1.2);
}
</style>


<style id="quick-unused-category-style-v2">
.quick-unused-category-heading-v2 {
    margin: 15px 0 9px;
    padding-top: 12px;
    border-top: 1px solid #304159;
    color: #98aabb;
    font-size: 11px;
    font-weight: 700;
}

.quick-unused-category-v2 .line,
.quick-unused-category-v2 .sub {
    color: #98aabb;
}

.quick-unused-category-v2 .bar-track {
    background: #27394e;
}
</style>


<style id="quick-report-spending-scope-style-v1">
.quick-report-scope-form-v1 {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    margin-left: auto;
    flex-wrap: wrap;
}

.quick-report-scope-form-v1 label {
    font-size: 10px;
    font-weight: 700;
    color: #aabacc;
    white-space: nowrap;
}

.quick-report-scope-form-v1 select {
    width: auto;
    max-width: 190px;
    padding: 6px 8px;
    font-size: 11px;
    background: #23374f;
    color: #e3edf6;
    border: 1px solid #436078;
    border-radius: 7px;
    cursor: pointer;
}
</style>





<!-- QUICK SHARED REGISTER EDITOR STYLES V1 -->
<style>
:root{font-family:ui-sans-serif,-apple-system,BlinkMacSystemFont,"Segoe UI",sans-serif;color:#e7edf6;background:#0c1220;color-scheme:dark}*{box-sizing:border-box}body{margin:0}a{color:inherit;text-decoration:none}button,input,select{font:inherit}button{cursor:pointer}header{height:64px;border-bottom:1px solid #263246;background:#101a2a;display:flex;align-items:center;justify-content:space-between;padding:0 28px;gap:18px}.brand{font-size:25px;font-weight:850;letter-spacing:-1.5px}.brand small{font-size:12px;letter-spacing:0;font-weight:400;color:#90a3be}.header-right{display:flex;align-items:center;gap:16px;color:#adc0d4;font-size:13px}.header-right button{color:#64d6c5;background:transparent;border:0;padding:3px}.shell{display:grid;grid-template-columns:264px minmax(0,1fr);min-height:calc(100vh - 64px)}aside{border-right:1px solid #263246;background:#111b2b;padding:25px 14px}aside h2{font-size:11px;letter-spacing:.12em;color:#8ea4bb;text-transform:uppercase;margin:0 12px 15px}.account-link{display:flex;align-items:center;justify-content:space-between;gap:8px;padding:12px;margin-bottom:5px;border-radius:10px;color:#c9d4e5;font-size:14px}.account-link:hover{background:#243348}.account-link.active{background:#233b50;color:#a7ffef;box-shadow:inset 3px 0 #41c4b0}.account-link span{white-space:nowrap;overflow:hidden;text-overflow:ellipsis}.account-link strong{font-size:12px;font-variant-numeric:tabular-nums;white-space:nowrap}.side-actions{margin:18px 10px}.content{padding:27px clamp(16px,3vw,40px);min-width:0;max-width:1500px;width:100%;margin:0 auto}.heading{display:flex;align-items:flex-start;justify-content:space-between;gap:16px;flex-wrap:wrap}.heading h1{font-size:29px;letter-spacing:-.9px;margin:0 0 6px}.muted{color:#91a3ba}.heading p{margin:0;font-size:14px}.totals{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:13px;margin:24px 0}.metric{background:#172338;border:1px solid #2b3a50;border-radius:13px;padding:19px}.metric .label{font-size:12px;color:#a0b2ca}.metric .number{font-size:27px;font-weight:750;font-variant-numeric:tabular-nums;margin-top:8px}.panel{background:#172338;border:1px solid #2b3a50;border-radius:13px;overflow:hidden}.panel-head{display:flex;align-items:center;justify-content:space-between;padding:18px 20px;gap:14px;flex-wrap:wrap;border-bottom:1px solid #2b3a50}.panel h2{font-size:18px;margin:0}.tools{display:flex;align-items:center;gap:10px;flex-wrap:wrap}.search{display:flex;gap:6px}.search input{width:min(240px,42vw)}input,select{background:#101a2a;border:1px solid #3b4b60;border-radius:7px;color:#f0f5fb;padding:9px 10px;min-width:0}.btn{display:inline-block;border:0;border-radius:8px;background:#43bcae;color:#081b1c;font-weight:750;padding:10px 14px}.btn.secondary{background:#273951;color:#dce8f6}.btn.small{font-size:12px;padding:8px 10px}.tablewrap{overflow-x:auto}table{width:100%;border-collapse:collapse;min-width:700px;font-size:14px}th{text-align:left;text-transform:uppercase;letter-spacing:.06em;font-size:11px;color:#9aabc2;background:#152034}td,th{padding:14px 16px;border-bottom:1px solid #29374c}td.money,th.money{text-align:right;font-variant-numeric:tabular-nums}td.actions{text-align:right}.pos{color:#72e4b7}.neg{color:#ffa4b3}.hint{color:#8d9fb5;font-size:12px}.empty{padding:44px 20px;text-align:center;color:#a6b6ca}.delete{background:none;color:#fcb1bb;border:1px solid #6c4b59;border-radius:6px;padding:6px 8px}.pager{padding:10px 18px}.pager nav{font-size:13px}.alert{padding:12px 16px;border-radius:8px;background:#194339;color:#acffe2;margin:0 0 16px}.alert.error{background:#49242c;color:#ffced5}.modal{border:1px solid #38516a;border-radius:16px;background:#172338;color:#edf4fa;max-width:580px;width:calc(100% - 28px);padding:0;box-shadow:0 24px 80px #0009}.modal::backdrop{background:#030810bc}.modal-top{display:flex;align-items:center;justify-content:space-between;border-bottom:1px solid #2d4155;padding:19px 22px}.modal-top h2{font-size:20px;margin:0}.modal-body{padding:19px 22px 23px}.modal label{font-size:12px;color:#bacadc;display:block;margin:12px 0 6px}.modal input,.modal select{width:100%}.modal-grid{display:grid;grid-template-columns:1fr 1fr;gap:0 13px}.modal-close{background:transparent;border:0;color:#bdd0df;font-size:23px}.modal-actions{display:flex;justify-content:flex-end;margin-top:18px;gap:10px}.side-note{font-size:12px;color:#8fa4bd;margin:20px 12px}.no-account{margin-top:22px}.sidebar-balance{color:#96a9c2;font-size:12px;margin:18px 12px 6px}.sidebar-balance strong{color:#e4ebf4;font-size:20px;display:block;margin-top:5px}.quick-actions{display:flex;gap:8px;flex-wrap:wrap}.mobile-label{display:none}@media(max-width:900px){.shell{grid-template-columns:1fr}aside{border-right:0;border-bottom:1px solid #263246;padding:12px 15px}aside h2{display:none}.account-list{display:flex;overflow:auto;gap:7px}.account-link{flex:0 0 auto;margin:0}.side-actions,.sidebar-balance,.side-note{display:none}.content{padding:20px 15px}}@media(max-width:600px){header{padding:0 14px}.header-right .user-name{display:none}.totals{grid-template-columns:1fr}.metric .number{font-size:23px}.modal-grid{grid-template-columns:1fr}.heading h1{font-size:24px}.search input{width:145px}}

.quick-color-toggle {
    background:#273951;
    color:#dce8f6;
    border:1px solid #3b4b60;
    border-radius:7px;
    padding:9px 12px;
    font-size:12px;
    font-weight:650;
    cursor:pointer;
    white-space:nowrap;
}
.quick-color-toggle:hover {
    background:#344a66;
}
.quick-colors-hidden .quick-category-dot {
    display:none !important;
}


/* Full-row category highlighting */
body:not(.quick-colors-hidden) .quick-colored-row > td {
    background-color: color-mix(
        in srgb,
        var(--category-row-color) 35%,
        #172338
    );
}

body.quick-colors-hidden .quick-colored-row > td {
    background-color: transparent;
}

.quick-colored-row > td {
    transition: background-color .15s ease;
}


/* Compact transaction register rows */
.tablewrap table th {
    padding-top: 10px;
    padding-bottom: 10px;
}

.tablewrap table td {
    padding-top: 8px;
    padding-bottom: 8px;
    vertical-align: middle;
}

.quick-colored-row > td {
    padding-top: 8px;
    padding-bottom: 8px;
}

.merchant-line {
    margin-bottom: 2px;
    line-height: 1.1;
}

.merchant-label {
    line-height: 1.1;
}

.bank-description {
    margin-top: 1px;
}

.bank-description summary {
    font-size: 11px;
    line-height: 1.1;
}

.bank-description div {
    margin-top: 2px;
    line-height: 1.15;
}

.tablewrap .hint {
    margin-top: 2px;
    line-height: 1.15;
}
/* End compact transaction register rows */


/* Delete button hover effect */
.tablewrap .delete {
    transition: background-color .15s ease,
                color .15s ease,
                border-color .15s ease;
}

.tablewrap .delete:hover {
    background-color: #c93c50;
    border-color: #c93c50;
    color: #ffffff;
}

.tablewrap .delete:focus-visible {
    outline: 2px solid #ff9daa;
    outline-offset: 2px;
}


/* Bulk transaction selection */
.quick-check-column {
    width:38px;
    min-width:38px;
    text-align:center;
    padding-left:10px !important;
    padding-right:5px !important;
}

.quick-transaction-check,
#quick-select-all {
    width:16px;
    height:16px;
    cursor:pointer;
    accent-color:#43bcae;
}

.quick-delete-selected {
    background:#9d3042;
    border:1px solid #c75062;
    color:#fff;
    border-radius:7px;
    padding:9px 12px;
    font-size:12px;
    font-weight:700;
    white-space:nowrap;
    cursor:pointer;
}

.quick-delete-selected:hover:not(:disabled) {
    background:#db425a;
}

.quick-delete-selected:disabled {
    display:none;
}

.quick-colored-row.quick-selected > td {
    box-shadow:inset 0 1px 0 #65e1cf55,
               inset 0 -1px 0 #65e1cf55;
}

.quick-transaction-check:focus-visible,
#quick-select-all:focus-visible {
    outline:2px solid #9cefe0;
    outline-offset:3px;
}


/* Register row/dropdown color display modes */

/* SHOW COLORS: full colored rows, dark dropdowns */
body:not(.quick-colors-hidden) .quick-colored-row > td {
    background-color: color-mix(
        in srgb,
        var(--category-row-color) 35%,
        #172338
    ) !important;
}

body:not(.quick-colors-hidden) .quick-colored-row .inline-category {
    background-color:#101a2a !important;
    border:1px solid #3b4b60 !important;
    color:#fff !important;
}

/* HIDE COLORS: dark rows, colored dropdowns */
body.quick-colors-hidden .quick-colored-row > td {
    background-color:transparent !important;
}

body.quick-colors-hidden .quick-colored-row .inline-category {
    background-color:color-mix(
        in srgb,
        var(--category-row-color) 40%,
        #101a2a
    ) !important;
    border:1px solid var(--category-row-color) !important;
    color:#fff !important;
}

/* Uncategorized stays neutral */
body.quick-colors-hidden
.quick-colored-row[style*="transparent"] .inline-category {
    background-color:#101a2a !important;
    border-color:#3b4b60 !important;
}

/* Category squares only appear in full-row mode */
body.quick-colors-hidden .quick-category-dot {
    display:none !important;
}

/* Smooth transitions */
.quick-colored-row > td,
.quick-colored-row .inline-category {
    transition:background-color .15s ease,
               border-color .15s ease;
}


/* Prevent an empty table from collapsing the register */
.tablewrap {
    min-height: 120px;
}


/* Fix oversized Laravel pagination arrows */
.pager svg {
    width: 16px !important;
    height: 16px !important;
    max-width: 16px !important;
    max-height: 16px !important;
    display: inline-block;
    vertical-align: middle;
}

.pager nav {
    font-size: 12px;
}

.pager nav a,
.pager nav span {
    vertical-align: middle;
}


/* quick-categorize-transaction-amount-v1 */
.quick-categorize-transaction-amount {
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap:15px;
    padding:5px 14px;
    margin:10px 0 18px;
    background:#101c30;
    border:1px solid #405574;
    border-radius:7px;
}

.quick-categorize-transaction-amount span {
    color:#b6c5d6;
    font-size:13px;
    font-weight:600;
}

.quick-categorize-transaction-amount strong {
    font-size:21px;
    font-weight:800;
    white-space:nowrap;
    font-variant-numeric:tabular-nums;
}

.quick-categorize-transaction-amount .money-out {
    color:#f19b9b;
}

.quick-categorize-transaction-amount .money-in {
    color:#69d6a0;
}

</style>
<style id="quick-register-smart-style">
.inline-category { display:none !important; }
.quick-register-category-button {
    background:#101a2a;
    color:#e7edf6;
    border:1px solid #3b4b60;
    border-radius:7px;
    padding:7px 10px;
    font-size:12px;
    font-weight:600;
    cursor:pointer;
    min-width:105px;
    text-align:left;
}
.quick-register-category-button:hover { border-color:#43bcae; }
body.quick-colors-hidden .quick-colored-row
.quick-register-category-button[data-color]:not([data-color=""]) {
    background:color-mix(in srgb,var(--category-row-color) 40%,#101a2a);
    border-color:var(--category-row-color);
}
.quick-register-smart-backdrop {
    position:fixed;
    inset:0;
    z-index:99999;
    background:rgba(0,0,0,.75);
    display:flex;
    justify-content:center;
    align-items:center;
    padding:20px;
}
.quick-register-smart-dialog {
    background:#18263e;
    color:#e7edf6;
    width:min(540px,95vw);
    max-height:90vh;
    overflow:auto;
    border:1px solid #405574;
    border-radius:12px;
    padding:17px;
    box-shadow:0 20px 70px #0009;
    font-size:13px;
}
.quick-register-smart-dialog h2 { margin:0 0 9px; font-size:17px; }
.quick-register-smart-dialog p { color:#bac8db; font-size:12px; }
.quick-register-smart-dialog strong { display:block; margin:17px 0 9px; }
.quick-register-smart-grid {
    display:flex;
    flex-wrap:wrap;
    gap:6px;
}
.quick-register-smart-grid button {
    background:#253751;
    color:white;
    border:1px solid #465c7a;
    border-radius:5px;
    padding:6px 9px;
    cursor:pointer;
    font-size:12px;
}
.quick-register-smart-grid button.chosen {
    background:#176b65;
    border-color:#58cbbf;
}
.quick-register-smart-dialog label {
    display:block;
    margin:13px 0 6px;
    font-weight:600;
}
.quick-register-smart-dialog input {
    width:100%;
    box-sizing:border-box;
    background:#101c30;
    color:white;
    border:1px solid #405574;
    border-radius:5px;
    padding:9px;
}
.quick-register-smart-actions {
    display:flex;
    justify-content:flex-end;
    gap:9px;
    margin-top:20px;
}
.quick-register-smart-actions button {
    padding:9px 15px;
    border:0;
    border-radius:6px;
    cursor:pointer;
    background:#43bcae;
    color:#081c24;
    font-weight:700;
}
.quick-register-smart-actions button.secondary {
    background:#2b405e;
    color:white;
}
</style>
<style>
.quick-register-catch-toast {
    position: fixed;
    right: 22px;
    bottom: 22px;
    z-index: 99999;
    box-sizing: border-box;
    display: flex;
    align-items: center;
    gap: 12px;
    width: 395px;
    max-width: calc(100vw - 32px);
    min-height: 83px;
    padding: 12px;
    border-radius: 11px;
    background: #213a55;
    border: 1px solid #43bcae;
    box-shadow: 0 12px 30px #0008;
    color: #e7edf6;
}
.quick-register-catch-number {
    flex: 0 0 76px;
    text-align: center;
    font-size: 60px;
    font-weight: 850;
    line-height: 1;
    color: #5ee0d1;
    font-variant-numeric: tabular-nums;
}
.quick-register-catch-content {
    flex: 1;
    min-width: 0;
    display: flex;
    flex-direction: column;
    gap: 4px;
    font-size: 12px;
}
.quick-register-catch-content > strong {
    font-size: 14px;
}
.quick-register-catch-content small {
    color: #aec7db;
}
.quick-register-catch-toast > button {
    margin: 0 !important;
    padding: 4px !important;
    background: transparent !important;
    border: 0;
    color: #b8cddd;
    font-size: 20px;
}
</style>
<style id="quick-report-shared-editor-style-v1">
.quick-report-merchant-dblclick-v2 {
    cursor: pointer;
}

.quick-report-merchant-dblclick-v2:hover {
    background: #253b51;
}

.quick-report-merchant-dblclick-v2:focus-visible {
    outline: 2px solid #43bcae;
    outline-offset: 2px;
}

#quick-report-transaction-chooser-v2 {
    width: min(410px, calc(100vw - 30px));
    max-height: 85vh;
    overflow-y: auto;
    margin: auto;
    padding: 20px;
    background: #19283d;
    color: #e9f1fa;
    border: 1px solid #49647d;
    border-radius: 12px;
}

#quick-report-transaction-chooser-v2::backdrop {
    background: #000b;
}

.quick-report-chooser-head-v2 {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 14px;
}

.quick-report-chooser-head-v2 button {
    background: transparent;
    border: 0;
    color: #e6f1fa;
    font-size: 25px;
    cursor: pointer;
}

.quick-report-chooser-items-v2 {
    display: flex;
    flex-direction: column;
    gap: 7px;
}

.quick-report-chooser-item-v2 {
    display: flex;
    flex-direction: column;
    align-items: flex-start;
    gap: 5px;
    width: 100%;
    padding: 11px;
    background: #23374c;
    color: #eaf4fa;
    border: 1px solid #3c5a70;
    border-radius: 7px;
    text-align: left;
    cursor: pointer;
}

.quick-report-chooser-item-v2:hover {
    border-color: #43bcae;
}

.quick-report-chooser-item-v2 small {
    color: #a2b6c8;
}

/* Match the existing red Excluded treatment. */
.quick-register-smart-grid button {
    transition: background .12s ease;
}

.quick-register-smart-grid button[aria-pressed="true"] {
    font-weight: 800;
}
</style>

</head>
<body>
<main>
<div class="top">
    <div>
        <h1>Quick Reports</h1>
        <div class="muted">Understand your spending, month by month.</div>
    </div>
    <nav class="nav">
        <a href="{{ route('quick.index') }}">Transactions</a>
        <a href="{{ route('quick.budget.index') }}">Budget</a>
        <a href="{{ route('quick.spending.index') }}">Usual vs. Unusual</a>
        <a href="{{ route('quick.import.index') }}">Import CSV</a>
    </nav>
</div>

<div style="margin-bottom:18px">
    <a href="{{ route('quick.water-level') }}">
        ≈ Open Water Level
    </a>
</div>

<section class="panel">
    <form method="GET" action="{{ route('quick.reports.index') }}"
          class="filters" id="report-filters">
        <input type="hidden"
               id="report-range-start"
               name="range_start"
               value="{{ $rangeKey }}">
        <input type="hidden"
               id="report-selected-months"
               name="selected_months"
               value="{{ $selectedMonthsKey }}">
        <div>
            <label for="report-month">Report month</label>
            <input type="month" id="report-month" name="month"
                   value="{{ $month->format('Y-m') }}">
        </div>
        <div>
            <label for="report-account">Account</label>
            <select id="report-account" name="account">
                <option value="">All accounts</option>
                @foreach($accounts as $account)
                    <option value="{{ $account->id }}"
                        @selected($accountId === (string) $account->id)>
                        {{ $account->name }}
                    </option>
                @endforeach
            </select>
        </div>
        <div>
            <label for="report-category">Category</label>
            <select id="report-category" name="category">
                <option value="">All categories</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}"
                        @selected($categoryFilter === (string) $category->id)>
                        {{ $category->name }}
                    </option>
                @endforeach
                <option value="uncategorized"
                    @selected($categoryFilter === 'uncategorized')>
                    Uncategorized
                </option>
            </select>
        </div>
        <div>
            <div class="quick-report-merchant-heading">
                <label for="report-merchant">Merchant</label>
                <a id="quick-reports-clear-filters"
           href="{{ route('quick.reports.index', [
                'spending_scope' => $reportSpendingScope,
               'month' => $month->format('Y-m'),
                    'range_start' => $rangeKey,
                    'selected_months' => $selectedMonthsKey,
               'account' => $accountId,
           ]) }}">
            <span aria-hidden="true">×</span> Clear Filters
        </a>
            </div>
            <select id="report-merchant" name="merchant">
                <option value="">All merchants</option>
                @foreach($allMerchants as $merchant)
                    <option value="{{ $merchant }}"
                        @selected($merchantFilter === $merchant)>
                        {{ $merchant }}
                    </option>
                @endforeach
            </select>
        </div>
    </form>

<!-- QUICK REPORT MONTH BUTTONS V1 -->

<div class="quick-report-calendar">
    <div class="quick-report-calendar-year">
        {{ $month->format('Y') }}
        <span class="quick-range-label">{{ $rangeLabel }}</span>
        <span class="quick-range-hint">
            Shift-click: range · ⌘/Ctrl-click: individual months
        </span>
    </div>

    <nav class="quick-report-month-buttons"
         aria-label="Select report month">

        @foreach(range(1, 12) as $monthNumber)

            <?php
                $buttonMonth = $month->copy()
                    ->startOfYear()
                    ->addMonths($monthNumber - 1);

                $isActiveMonth =
                    $selectedMonths->contains(
                        $buttonMonth->format('Y-m')
                    );
            ?>

            <a class="quick-report-month-button
                       {{ $isActiveMonth ? 'active' : '' }}"
               href="{{ route('quick.reports.index', [
                'spending_scope' => $reportSpendingScope,
                    'month' => $buttonMonth->format('Y-m'),
                    'account' => $accountId,
                    'category' => $categoryFilter,
                    'merchant' => $merchantFilter,
               ]) }}"
               @if($isActiveMonth) aria-current="date" @endif
               data-report-month="{{ $buttonMonth->format('Y-m') }}"
               title="{{ $buttonMonth->format('F Y') }} — Shift-click to select a range">
                {{ $buttonMonth->format('M') }}
            </a>

        @endforeach

    </nav>
</div>

<style>
.quick-report-calendar {
    margin-top:16px;
    padding-top:12px;
    border-top:1px solid #293b50;
}

.quick-report-calendar-year {
    color:#a6b9cc;
    font-size:12px;
    font-weight:700;
    margin-bottom:8px;
}

.quick-report-month-buttons {
    display:grid;
    grid-template-columns:repeat(12,minmax(42px,1fr));
    gap:7px;
    width:100%;
    overflow-x:auto;
}

.quick-report-month-button {
    display:flex;
    align-items:center;
    justify-content:center;
    box-sizing:border-box;
    height:36px;
    padding:0 4px;
    border-radius:8px;
    background:#263c53;
    border:1px solid #3b5068;
    color:#e7edf6 !important;
    font-size:13px;
    font-weight:700;
    text-decoration:none !important;
    transition:background .15s,border-color .15s;
}

.quick-report-month-button:hover {
    background:#34536c;
    border-color:#65dac8;
    color:#65dac8 !important;
}

.quick-report-month-button.active {
    background:#43bcae;
    border-color:#43bcae;
    color:#081c25 !important;
}
</style>



</section>


<!-- quick-reports-print-v1 -->


<div class="cards">
    <div class="metric">
        <div class="muted">Total money out</div>
        <div class="value teal">{{ $money($totalExpense) }}</div>
        <div class="sub">{{ $rangeLabel }} · Selected filters</div>
    </div>
    <div class="metric">
        <div class="muted">Total money in</div>
        <div class="value">{{ $money($totalIncome) }}</div>
        <div class="sub">Credits and deposits</div>
    </div>
    <div class="metric">
        <div class="muted">Net cash flow</div>
        <div class="value"
             style="color:{{ $net >= 0 ? '#75e0b7' : '#ff9b9b' }}">
            {{ $net < 0 ? '−' : '+' }}{{ $money($net) }}
        </div>
        <div class="sub">{{ $current->count() }} transactions</div>
    </div>
</div>

<div class="columns">
    <section class="panel">
        <div class="quick-filter-panel-heading">
    <h2>Spending by category</h2>

    {{-- QUICK REPORT SPENDING SCOPE V1 --}}
    <form method="GET"
          action="{{ route('quick.reports.index') }}"
          class="quick-report-scope-form-v1">

        @foreach(request()->query() as $key => $value)
            @if(
                $key !== 'spending_scope' &&
                is_scalar($value)
            )
                <input type="hidden"
                       name="{{ $key }}"
                       value="{{ $value }}">
            @endif
        @endforeach

        <label for="quick-report-spending-scope-v1">
            Spending type
        </label>

        <select id="quick-report-spending-scope-v1"
                name="spending_scope"
                onchange="this.form.requestSubmit()">

            <option value="ordinary"
                @selected($reportSpendingScope === 'ordinary')>
                Except Excluded
            </option>

            <option value="all"
                @selected($reportSpendingScope === 'all')>
                Include Excluded
            </option>

            <option value="excluded"
                @selected($reportSpendingScope === 'excluded')>
                Excluded only
            </option>
        </select>
    </form>
    @if($categoryFilter !== '')
        <a class="quick-filter-reset"
           href="{{ route('quick.reports.index', [
                'spending_scope' => $reportSpendingScope,
               'month' => $month->format('Y-m'),
                    'range_start' => $rangeKey,
                    'selected_months' => $selectedMonthsKey,
               'account' => $accountId,
               'category' => '',
               'merchant' => $merchantFilter,
           ]) }}">
            × Show all
        </a>
    @endif
</div>
        @forelse($categoryTotals as $item)
            @php
                $link = [
                    'month' => $month->format('Y-m'),
                    'range_start' => $rangeKey,
                    'selected_months' => $selectedMonthsKey,
                    'account' => $accountId,
                    'category' => $categoryFilter ===
                        (string)($item['category_id'] ?? 'uncategorized')
                        ? '' : ($item['category_id'] ?? 'uncategorized'),
                    'merchant' => $merchantFilter,
                ];
            @endphp
            <a class="breakdown"
               href="{{ route('quick.reports.index', $link) }}">
                <div class="line">
                    <strong>{{ $item['name'] }}</strong>
                    <strong class="amount">
                        {{ $money($item['cents']) }}
                    </strong>
                </div>
                <div class="bar-track">
                    <div class="bar"
                         style="background:{{ $item['color'] }};
                                width:{{ round(100 * $item['cents'] / $maxCategory, 2) }}%">
                    </div>
                </div>
                <div class="sub">{{ $item['count'] }} transactions</div>
            </a>
        @empty
            <div class="empty">No spending matches these filters.</div>
        @endforelse

        {{-- QUICK SERVER RENDERED UNUSED CATEGORIES V2 --}}
        @if($categoryFilter === '')
            @php
                $quickUsedCategoryIds = $categoryTotals
                    ->pluck('category_id')
                    ->filter(fn ($id) => $id !== null)
                    ->map(fn ($id) => (string) $id)
                    ->all();

                $quickUnusedCategories = $categories
                    ->filter(fn ($category) =>
                        !in_array(
                            (string) $category->id,
                            $quickUsedCategoryIds,
                            true
                        )
                    )
                    ->sortBy('name');
            @endphp

            @if($quickUnusedCategories->isNotEmpty())
                <div class="quick-unused-category-heading-v2">
                    No spending in selected period
                </div>

                @foreach($quickUnusedCategories as $unusedCategory)
                    <a class="breakdown quick-unused-category-v2"
                       href="{{ route('quick.reports.index', [
                'spending_scope' => $reportSpendingScope,
                           'month' => $month->format('Y-m'),
                           'range_start' => $rangeKey,
                           'selected_months' => $selectedMonthsKey,
                           'account' => $accountId,
                           'category' => $unusedCategory->id,
                           'merchant' => $merchantFilter,
                       ]) }}">
                        <div class="line">
                            <strong>
                                {{ $unusedCategory->name }}
                            </strong>
                            <strong class="amount">$0.00</strong>
                        </div>

                        <div class="bar-track">
                            <div class="bar"
                                 style="width:0%;background:#71849a">
                            </div>
                        </div>

                        <div class="sub">0 transactions</div>
                    </a>
                @endforeach
            @endif
        @endif
    </section>

    <section class="panel">
        <div class="quick-filter-panel-heading">
    <h2>Spending by merchant</h2>
    @if($merchantFilter !== '')
        <a class="quick-filter-reset"
           href="{{ route('quick.reports.index', [
                'spending_scope' => $reportSpendingScope,
               'month' => $month->format('Y-m'),
                    'range_start' => $rangeKey,
                    'selected_months' => $selectedMonthsKey,
               'account' => $accountId,
               'merchant' => '',
               'category' => $categoryFilter,
           ]) }}">
            × Show all
        </a>
    @endif
</div>
        @forelse($merchantTotals as $item)
            <div class="breakdown quick-report-merchant-dblclick-v2" role="button" tabindex="0" title="Double-click to edit transactions"
               href="{{ route('quick.reports.index', [
                'spending_scope' => $reportSpendingScope,
                    'month' => $month->format('Y-m'),
                    'range_start' => $rangeKey,
                    'selected_months' => $selectedMonthsKey,
                    'account' => $accountId,
                    'category' => $categoryFilter,
                    'merchant' => $merchantFilter === $item['name']
                        ? '' : $item['name'],
               ]) }}">
                <div class="line">
                    <strong>{{ $item['name'] }}</strong>
                    <strong class="amount">
                        {{ $money($item['cents']) }}
                    </strong>
                </div>
                <div class="sub">{{ $item['count'] }} transactions</div>
            </div>

            {{-- QUICK REPORT MERCHANT DOUBLE CLICK V2 --}}
            @php
                $quickMerchantMatches = $spending
                    ->filter(fn ($transaction) =>
                        mb_strtolower($merchantName($transaction)) ===
                        mb_strtolower($item['name'])
                    )
                    ->sortByDesc('posted_on');
            @endphp


            <table class="quick-report-hidden-transactions-v2"
                   hidden aria-hidden="true">
                <tbody>
                @foreach($quickMerchantMatches as $transaction)
                    <tr>
                        <td>
                            <span class="merchant-label">
                                {{ $transaction->display_merchant }}
                            </span>

                            <div class="merchant-editor" hidden>
                                <input value="{{ $transaction->display_merchant }}">
                            </div>

                            <span class="bank-description" hidden>
                                {{ $transaction->payee }}
                            </span>

                            <div class="quick-register-salad"></div>
                        </td>

                        <td>
                            <span class="quick-category-dot"></span>

                            <select class="inline-category"
                                data-url="{{ route(
                                    'quick.transactions.category',
                                    $transaction
                                ) }}"
                                data-original="{{ $transaction->category_id ?? '' }}">

                                <option value="">
                                    Uncategorized
                                </option>

                                @foreach($categories as $category)
                                    <option
                                        value="{{ $category->id }}"
                                        data-color="{{ $category->color }}"
                                        @selected($transaction->category_id === $category->id)>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                        </td>

                        <td
                            data-transaction-amount-cents="{{ $transaction->amount_cents }}"
                            data-spending-class="{{ \App\Support\QuickSpending::classification(
                                $transaction,
                                $reportSpendingDefaults
                            ) }}">
                        </td>

                        <td>
                            <button type="button"
                                class="quick-report-edit-transaction-v1"
                                data-date="{{ $transaction->posted_on->format('M j, Y') }}"
                                data-amount="{{ $money($transaction->amount_cents) }}"
                                data-merchant="{{ $transaction->display_merchant }}">
                            </button>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>

        @empty
            <div class="empty">No merchants match these filters.</div>
        @endforelse
    </section>
</div>

<section class="panel">
    <h2>Month-to-month spending</h2>
    <div class="muted" style="margin-bottom:15px">
        The 12 months ending {{ $month->format('F Y') }}.
        The selected account, category, and merchant filters apply
        throughout the comparison.
    </div>

    <?php
        $graphPeak = max(
            100,
            collect($months)->max('expense') ?? 0
        );

        $rawStep = $graphPeak / 5;
        $magnitude = pow(10, floor(log10($rawStep)));
        $normalizedStep = $rawStep / $magnitude;

        $graphStep = (
            $normalizedStep <= 1 ? 1 :
            ($normalizedStep <= 2 ? 2 :
            ($normalizedStep <= 2.5 ? 2.5 :
            ($normalizedStep <= 5 ? 5 : 10)))
        ) * $magnitude;

        $graphStep = max(1, $graphStep);
        $graphCeiling = ceil(
            ($graphPeak * 1.12) / $graphStep
        ) * $graphStep;

        $averageExpense = collect($months)->avg('expense') ?? 0;
        $averageHeight = $graphCeiling > 0
            ? max(0, min(100, 100 * $averageExpense / $graphCeiling))
            : 0;
    ?>

    <div class="quick-labeled-chart">
    <div class="quick-chart-frame">

        <div class="quick-chart-grid" aria-hidden="true">
            @for($tick = 0; $tick <= $graphCeiling; $tick += $graphStep)
                <div class="quick-chart-gridline"
                     style="bottom:{{ 100*$tick/$graphCeiling }}%">
                    <span>${{ number_format($tick/100, $graphStep < 100 ? 2 : 0) }}</span>
                </div>
            @endfor

            @if($averageExpense > 0)
                <div class="quick-chart-average-line"
                     style="bottom:{{ $averageHeight }}%">
                    <span>
                        Avg ${{ number_format($averageExpense / 100, $graphCeiling < 10000 ? 2 : 0) }}
                    </span>
                </div>
            @endif
        </div>

    <div class="trend">
        @foreach($months as $item)
            @php
                $height = max(
                    0, 100 * $item['expense'] / $graphCeiling
                );
            @endphp
            <a class="trend-column
                {{ $selectedMonths->contains($item['key'])
                    ? 'selected' : '' }}"
               title="{{ $item['label'] }}: {{ $money($item['expense']) }}"
               href="{{ route('quick.reports.index', [
                'spending_scope' => $reportSpendingScope,
                    'month' => $item['key'],
                    'account' => $accountId,
                    'category' => $categoryFilter,
                    'merchant' => $merchantFilter,
               ]) }}">
                <div class="trend-bar-box">
                    <div class="trend-bar"
                         style="height:{{ $height }}%">
                        @if($item['expense'] > 0)
                            <span class="quick-bar-amount">
                                ${{ number_format($item['expense']/100, $graphCeiling < 10000 ? 2 : 0) }}
                            </span>
                        @endif
                    </div>
                </div>
                <span class="trend-label">{{ $item['short'] }}</span>
            </a>
        @endforeach
    </div>

    </div>
    </div>

    <div class="table-scroll" style="margin-top:20px">
        <table class="monthly">
            <thead>
                <tr>
                    <th>Month</th><th>Money in</th>
                    <th>Money out</th><th>Net</th>
                </tr>
            </thead>
            <tbody>
                @foreach($months as $item)
                    <tr @class([
                        'current' =>
                            $selectedMonths->contains($item['key'])
                    ])>
                        <td>{{ $item['label'] }}</td>
                        <td>{{ $money($item['income']) }}</td>
                        <td>{{ $money($item['expense']) }}</td>
                        <td>
                            {{ $item['net'] < 0 ? '−' : '+' }}
                            {{ $money($item['net']) }}
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</section>

<section class="panel">
    <div class="line">
        <h2>Matching transactions</h2>
        <span class="muted">{{ $current->count() }} total</span>
    </div>
    <div class="table-scroll">
        <table class="details">
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Merchant</th>
                    <th>Category</th>
                    <th class="right">Amount</th>
                </tr>
            </thead>
            <tbody>
                @forelse($details as $transaction)
                    <tr>
                        <td style="white-space:nowrap">
                            {{ $transaction->posted_on->format('M j, Y') }}
                        </td>
                        <td>{{ $merchantName($transaction) }}</td>
                        <td>{{ $categoryName($transaction) }}</td>
                        <td class="right amount">
                            {{ $transaction->amount_cents < 0 ? '−' : '+' }}
                            {{ $money($transaction->amount_cents) }}
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="empty">
                        No transactions found.
                    </td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($current->count() > 100)
        <p class="muted">Showing the first 100 matching transactions.</p>
    @endif
</section>

<p class="muted" style="font-size:12px">
    Reporting v1 classifies negative amounts as money out and
    positive amounts as money in. Transfers and refunds are not
    automatically distinguished from expenses or income yet.
</p>

<div id="water-level-graph">
@include('quick.partials.historical-trends')
</div>

<!-- quick-reports-print-buttons-bottom-v1 -->
<div class="quick-reports-print-footer">
<div class="quick-reports-print-actions">
    <a target="_blank" rel="noopener"
       href="{{ route('quick.reports.print', [
           'detail' => 'summary',
           'month' => $month->format('Y-m'),
                    'range_start' => $rangeKey,
                    'selected_months' => $selectedMonthsKey,
           'account' => $accountId,
           'category' => $categoryFilter,
           'merchant' => $merchantFilter,
       ]) }}">Print Summary</a>
    <a target="_blank" rel="noopener"
       href="{{ route('quick.reports.print', [
           'detail' => 'detailed',
           'month' => $month->format('Y-m'),
                    'range_start' => $rangeKey,
                    'selected_months' => $selectedMonthsKey,
           'account' => $accountId,
           'category' => $categoryFilter,
           'merchant' => $merchantFilter,
       ]) }}">Print Detailed</a>
</div>
</div>

</main>

<script>
document.querySelectorAll('#report-filters input, #report-filters select')
    .forEach(field => {
        field.addEventListener('change', () => {
            document.getElementById('report-filters').requestSubmit();
        });
    });
</script>

<style>
/* QUICK GRAPH WIDTH FIX V2 */

.quick-labeled-chart {
    display:block !important;
    width:100% !important;
    box-sizing:border-box !important;
    overflow-x:auto !important;
}

.quick-labeled-chart .quick-chart-frame {
    display:block !important;
    position:relative !important;
    width:100% !important;
    min-width:900px !important;
    padding-left:72px !important;
    padding-right:12px !important;
    box-sizing:border-box !important;
}

.quick-labeled-chart .quick-chart-frame > .trend {
    display:grid !important;
    grid-template-columns:repeat(12,minmax(0,1fr)) !important;
    gap:8px !important;
    width:100% !important;
    max-width:none !important;
    min-height:263px !important;
    height:263px !important;
    padding:0 !important;
    margin:0 !important;
    border:0 !important;
    background:transparent !important;
    box-sizing:border-box !important;
}

.quick-labeled-chart .trend-column {
    display:flex !important;
    flex-direction:column !important;
    justify-content:flex-end !important;
    align-items:center !important;
    width:100% !important;
    max-width:none !important;
    min-width:0 !important;
    height:263px !important;
    padding:0 !important;
    margin:0 !important;
    gap:7px !important;
}

.quick-labeled-chart .trend-bar-box {
    display:flex !important;
    align-items:flex-end !important;
    justify-content:center !important;
    flex:0 0 240px !important;
    width:100% !important;
    height:240px !important;
    padding:0 !important;
    margin:0 !important;
}

.quick-labeled-chart .trend-bar {
    width:65% !important;
    max-width:44px !important;
    position:relative !important;
    flex-shrink:0 !important;
}

.quick-labeled-chart .trend-label {
    height:16px !important;
    line-height:16px !important;
    margin:0 !important;
    padding:0 !important;
}

.quick-labeled-chart .quick-chart-grid {
    left:72px !important;
    right:12px !important;
    bottom:23px !important;
    height:240px !important;
}

.quick-labeled-chart .quick-bar-amount {
    font-size:12px !important;
    white-space:nowrap !important;
}
</style>


<style>
/* QUICK GRAPH AVERAGE LINE V1 */
.quick-chart-average-line{
    position:absolute;
    left:0;
    right:0;
    border-top:2px solid #f0d34a;
    z-index:3;
    pointer-events:none;
}
.quick-chart-average-line span{
    position:absolute;
    right:0;
    top:0;
    transform:translateY(-50%);
    background:#f0d34a;
    color:#1f2937;
    font-size:11px;
    font-weight:800;
    line-height:1;
    padding:4px 8px;
    border-radius:999px;
    box-shadow:0 2px 8px rgba(0,0,0,.25);
    white-space:nowrap;
}
</style>


<style>
/* QUICK GRAPH AXIS ALIGNMENT V3 */

.quick-labeled-chart .quick-chart-frame {
    padding-top:32px !important;
    padding-bottom:0 !important;
}

.quick-labeled-chart .quick-chart-frame > .trend {
    position:relative !important;
    display:grid !important;
    height:263px !important;
    min-height:263px !important;
    align-items:end !important;
    overflow:visible !important;
}

.quick-labeled-chart .trend-column {
    display:grid !important;
    grid-template-rows:240px 16px !important;
    row-gap:7px !important;
    height:263px !important;
    justify-content:stretch !important;
    align-items:end !important;
}

.quick-labeled-chart .trend-bar-box {
    height:240px !important;
    min-height:240px !important;
    max-height:240px !important;
    box-sizing:content-box !important;
    border:0 !important;
    margin:0 !important;
    padding:0 !important;
}

.quick-labeled-chart .quick-chart-grid {
    position:absolute !important;
    top:32px !important;
    bottom:auto !important;
    height:240px !important;
    left:72px !important;
    right:12px !important;
    margin:0 !important;
    padding:0 !important;
    z-index:2 !important;
    pointer-events:none !important;
}

.quick-labeled-chart .trend-bar {
    min-height:0 !important;
}

.quick-labeled-chart .trend-label {
    text-align:center !important;
}
</style>







<style>
/* QUICK REPORT FILTER TOGGLES V1 */

.quick-filter-panel-heading {
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap:12px;
    margin-bottom:12px;
}

.quick-filter-panel-heading h2 {
    margin:0;
}

.quick-filter-reset {
    display:inline-flex;
    align-items:center;
    background:#234e50;
    border:1px solid #43bcae;
    color:#a7fff0 !important;
    padding:7px 11px;
    border-radius:7px;
    font-size:12px;
    font-weight:700;
    text-decoration:none !important;
    white-space:nowrap;
}

.quick-filter-reset:hover {
    background:#43bcae;
    color:#081c25 !important;
}
</style>


<style>
/* QUICK REPORT MONTH RANGE V1 */

.quick-report-calendar-year {
    display:flex;
    align-items:center;
    gap:12px;
    flex-wrap:wrap;
}

.quick-range-label {
    color:#65dac8;
    font-weight:750;
    font-size:13px;
}

.quick-range-hint {
    margin-left:auto;
    color:#91a3ba;
    font-size:11px;
    font-weight:400;
}

.quick-report-month-buttons {
    user-select:none;
}

.quick-report-month-button.active {
    background:#43bcae;
    border-color:#43bcae;
}
</style>

<script>
(() => {
    const calendar = document.querySelector(
        '.quick-report-month-buttons'
    );


    const selectedMonths = @json($selectedMonths->values()->all());
    const anchorMonth = selectedMonths[0];

    if (calendar) {
        calendar.addEventListener('click', event => {
            const button = event.target.closest(
                '[data-report-month]'
            );

            if (!button) return;

            const toggle = event.metaKey || event.ctrlKey;

            if (!toggle && !event.shiftKey) return;

            event.preventDefault();

            const clicked = button.dataset.reportMonth;
            const url = new URL(button.href, location.origin);

            url.searchParams.delete('range_start');
            url.searchParams.delete('selected_months');

            if (toggle) {
                const next = new Set(selectedMonths);

                if (next.has(clicked)) {
                    if (next.size === 1) return;
                    next.delete(clicked);
                } else {
                    next.add(clicked);
                }

                const keys = [...next].sort();

                url.searchParams.set(
                    'month', keys[keys.length - 1]
                );

                if (keys.length > 1) {
                    url.searchParams.set(
                        'selected_months', keys.join(',')
                    );
                }
            } else {
                const [first, last] = [
                    anchorMonth, clicked
                ].sort();

                url.searchParams.set('month', last);

                if (first !== last) {
                    url.searchParams.set('range_start', first);
                }
            }

            window.location.assign(url.toString());
        });

        // Prevent macOS Control-click from opening
        // the context menu over these month buttons.
        calendar.addEventListener('contextmenu', event => {
            if (event.ctrlKey &&
                event.target.closest('[data-report-month]')) {

                event.preventDefault();

                event.target.closest('[data-report-month]')
                    .dispatchEvent(new MouseEvent('click', {
                        bubbles: true,
                        cancelable: true,
                        ctrlKey: true
                    }));
            }
        });
    }

    // Using the original month selector restores single-month mode.
    document.getElementById('report-month')
        ?.addEventListener('change', () => {
            const range = document.getElementById(
                'report-range-start'
            );
            if (range) range.value = '';

            const selected = document.getElementById(
                'report-selected-months'
            );

            if (selected) selected.value = '';
        }, true);
})();
</script>








<script id="quick-report-scope-persistence-v1">
(() => {
    const scope =
        @json($reportSpendingScope);

    function initialize() {
        document.querySelectorAll('form').forEach(form => {
            if (
                form.method.toLowerCase() !== 'get' ||
                form.classList.contains('quick-report-scope-form-v1')
            ) return;

            const action = new URL(
                form.getAttribute('action') ||
                window.location.href,
                window.location.href
            );

            if (action.pathname !== window.location.pathname) {
                return;
            }

            let input = form.querySelector(
                'input[name="spending_scope"]'
            );

            if (!input) {
                input = document.createElement('input');
                input.type = 'hidden';
                input.name = 'spending_scope';
                form.appendChild(input);
            }

            input.value = scope;
        });

        document.querySelectorAll('a[href]').forEach(link => {
            const target = new URL(
                link.href, window.location.href
            );

            if (
                target.origin !== window.location.origin ||
                target.pathname !== window.location.pathname
            ) return;

            target.searchParams.set('spending_scope', scope);
            link.href = target.toString();
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener(
            'DOMContentLoaded', initialize, {once: true}
        );
    } else {
        initialize();
    }
})();
</script>





<!-- QUICK SHARED REPORT EDITOR CONNECTOR V1 -->
<div id="quick-report-shared-editor-rows" hidden></div>
@include('quick.partials.smart-categorizer')

<script id="quick-report-shared-editor-connector-v1">
(() => {
    // This page now uses the exact register categorizer.
    // No separate Reports save implementation.

    const chooser = document.createElement('dialog');
    chooser.id = 'quick-report-transaction-chooser-v2';
    chooser.setAttribute(
        'aria-label', 'Choose transaction to edit'
    );

    chooser.innerHTML = `
        <div class="quick-report-chooser-head-v2">
            <strong>Choose transaction</strong>
            <button type="button" aria-label="Close">×</button>
        </div>
        <div class="quick-report-chooser-items-v2"></div>
    `;

    document.body.appendChild(chooser);

    chooser.querySelector(
        '.quick-report-chooser-head-v2 button'
    ).addEventListener('click', () => chooser.close());

    chooser.addEventListener('click', event => {
        if (event.target === chooser) chooser.close();
    });

    function openOriginalEditor(button) {
        const row = button.closest('tr');
        const trigger = row?.querySelector(
            '.quick-register-category-button'
        );

        if (!trigger) {
            console.error(
                'Quick: original categorizer did not initialize.'
            );
            return;
        }

        trigger.click();
    }

    function openMerchant(row) {
        const holder = row.nextElementSibling;

        if (!holder?.classList.contains(
            'quick-report-hidden-transactions-v2'
        )) return;

        const buttons = Array.from(
            holder.querySelectorAll(
                '.quick-report-edit-transaction-v1'
            )
        );

        if (buttons.length === 1) {
            openOriginalEditor(buttons[0]);
            return;
        }

        if (!buttons.length) return;

        const list = chooser.querySelector(
            '.quick-report-chooser-items-v2'
        );

        list.replaceChildren();

        buttons.forEach(button => {
            const item = document.createElement('button');
            item.type = 'button';
            item.className = 'quick-report-chooser-item-v2';

            const heading = document.createElement('strong');
            heading.textContent =
                button.dataset.date + ' · ' +
                button.dataset.amount;

            const merchant = document.createElement('small');
            merchant.textContent = button.dataset.merchant;

            item.append(heading, merchant);

            item.addEventListener('click', () => {
                chooser.close();
                openOriginalEditor(button);
            });

            list.appendChild(item);
        });

        chooser.showModal();
    }

    // QUICK REPORT SINGLE CLICK FILTER V1
    // One click follows the existing Laravel report link.
    // Two clicks open the original categorization editor.
    // Delay navigation briefly so a double-click can cancel it.

    document.querySelectorAll(
        '.quick-report-merchant-dblclick-v2'
    ).forEach(row => {
        let navigationTimer = null;

        row.title =
            'Click to filter report; double-click to edit';

        row.addEventListener('click', event => {
            if (navigationTimer !== null) {
                clearTimeout(navigationTimer);
                navigationTimer = null;
            }

            if (
                event.button !== 0 ||
                event.ctrlKey ||
                event.metaKey ||
                event.altKey ||
                event.shiftKey ||
                event.detail !== 1
            ) return;

            const destination = row.getAttribute('href');

            if (!destination) return;

            navigationTimer = window.setTimeout(() => {
                navigationTimer = null;
                window.location.assign(destination);
            }, 350);
        });

        row.addEventListener('dblclick', event => {
            if (navigationTimer !== null) {
                clearTimeout(navigationTimer);
                navigationTimer = null;
            }

            event.preventDefault();
            openMerchant(row);
        });

        row.addEventListener('keydown', event => {
            if (event.key === 'Enter' || event.key === ' ') {
                event.preventDefault();
                openMerchant(row);
            }
        });
    });
})();
</script>

</body>
</html>
