<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>KantongKu — Catat & Analisis Keuangan</title>
    <style>
        /* ==========================================================
           Tokens
           ========================================================== */
        :root {
            --bg: #FAF9F6;
            --surface: #FFFFFF;
            --surface-sunken: #F2F0EB;
            --border: #E5E1D8;
            --border-strong: #D0C9BC;

            --ink: #1C1B18;
            --ink-muted: #6E6A60;
            --ink-faint: #9B968B;

            --accent: #1F6F5B;
            --accent-hover: #185A4A;
            --accent-soft: #E5F1ED;
            --accent-ink: #FFFFFF;

            --highlight: #C9962B;
            --highlight-strength: 18%;

            --danger: #B33A2E;
            --danger-soft: #FBECE9;
            --warning: #B8860B;
            --warning-soft: #FAF1D6;
            --warning-ink: #7A5800;

            --cat-1: oklch(0.60 0.10 30);
            --cat-2: oklch(0.60 0.10 75);
            --cat-3: oklch(0.60 0.10 120);
            --cat-4: oklch(0.60 0.10 165);
            --cat-5: oklch(0.60 0.10 210);
            --cat-6: oklch(0.60 0.10 255);
            --cat-7: oklch(0.60 0.10 300);
            --cat-8: oklch(0.60 0.10 345);

            --scrim: rgba(28, 27, 24, 0.4);
            --shadow-pop: 0 8px 24px rgba(28, 27, 24, 0.12);

            --font: "Geist", system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
        }

        @media (prefers-color-scheme: dark) {
            :root {
                --bg: #141311;
                --surface: #1B1A17;
                --surface-sunken: #232220;
                --border: #2E2C27;
                --border-strong: #423F38;

                --ink: #EDEAE2;
                --ink-muted: #A8A396;
                --ink-faint: #756F63;

                --accent: #5DBB98;
                --accent-hover: #74CBAA;
                --accent-soft: #1B2D26;
                --accent-ink: #0A1F17;

                --highlight-strength: 24%;

                --danger: #F28B82;
                --danger-soft: #3A1F1D;
                --warning: #E3B341;
                --warning-soft: #2E250E;
                --warning-ink: #F0C75E;

                --cat-1: oklch(0.72 0.10 30);
                --cat-2: oklch(0.72 0.10 75);
                --cat-3: oklch(0.72 0.10 120);
                --cat-4: oklch(0.72 0.10 165);
                --cat-5: oklch(0.72 0.10 210);
                --cat-6: oklch(0.72 0.10 255);
                --cat-7: oklch(0.72 0.10 300);
                --cat-8: oklch(0.72 0.10 345);

                --scrim: rgba(0, 0, 0, 0.6);
                --shadow-pop: 0 8px 24px rgba(0, 0, 0, 0.5);
            }
        }

        /* ==========================================================
           Base
           ========================================================== */
        *,
        *::before,
        *::after {
            box-sizing: border-box;
        }

        html {
            -webkit-text-size-adjust: 100%;
        }

        body {
            margin: 0;
            background: var(--bg);
            color: var(--ink);
            font: 400 14px/1.5 var(--font);
            -webkit-font-smoothing: antialiased;
        }

        /* === RESPONSIVE MOBILE & TABLET === */
       html,
        body {
            max-width: 100%;
            overflow-x: hidden;
        }

        img,
        svg,
        canvas {
            max-width: 100%;
        }

        button,
        input,
        select {
            font: inherit;
            color: inherit;
        }

        button {
            cursor: pointer;
        }

        h1,
        h2,
        h3,
        p {
            margin: 0;
        }

        .hidden {
            display: none !important;
        }

        [hidden] {
            display: none !important;
        }

        :focus-visible {
            outline: 2px solid var(--accent);
            outline-offset: 2px;
        }

        .sr-only {
            position: absolute;
            width: 1px;
            height: 1px;
            margin: -1px;
            padding: 0;
            overflow: hidden;
            clip: rect(0, 0, 0, 0);
            white-space: nowrap;
            border: 0;
        }

        .num {
            font-variant-numeric: tabular-nums;
        }

        /* ==========================================================
           Top bar
           ========================================================== */
        .topbar {
            position: sticky;
            top: 0;
            z-index: 30;
            min-height: 56px;
            background: var(--bg);
            border-bottom: 1px solid var(--border);
        }

        .topbar-inner {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            max-width: 1200px;
            min-height: 56px;
            margin: 0 auto;
            padding: 0 24px;
        }

        .brand-wrap {
            display: flex;
            align-items: center;
            gap: 12px;
            min-width: 0;
        }

        .wordmark {
            font-size: 16px;
            font-weight: 600;
            letter-spacing: -0.01em;
        }

        .topbar-right {
            display: flex;
            align-items: center;
            gap: 12px;
            min-width: 0;
        }

        .seg {
            display: inline-flex;
            gap: 2px;
            padding: 2px;
            background: color-mix(in srgb, var(--ink) 6%, transparent);
            border-radius: 6px;
        }

        .seg-btn {
            height: 28px;
            padding: 0 12px;
            border: 0;
            border-radius: 4px;
            background: transparent;
            color: var(--ink-muted);
            font-size: 13px;
            font-weight: 500;
            white-space: nowrap;
            transition: background 150ms ease-out, color 150ms ease-out;
        }

        .seg-btn:hover {
            color: var(--ink);
        }

        .seg-btn.active {
            background: var(--surface);
            color: var(--ink);
            box-shadow: 0 0 0 1px var(--border-strong);
        }

        .period {
            min-width: 0;
            overflow-x: auto;
            scrollbar-width: none;
        }

        .period::-webkit-scrollbar {
            display: none;
        }

        .logout-btn {
            height: 28px;
            padding: 0 10px;
            border: 1px solid var(--border-strong);
            border-radius: 6px;
            background: transparent;
            color: var(--ink-muted);
            font-size: 12px;
            font-weight: 500;
            white-space: nowrap;
        }

        .logout-btn:hover {
            color: var(--ink);
            background: var(--surface);
        }

        /* ==========================================================
           Layout
           ========================================================== */
        .shell {
            max-width: 1200px;
            margin: 0 auto;
            padding: 24px 24px 48px;
        }

        .grid {
            display: grid;
            grid-template-columns: repeat(12, minmax(0, 1fr));
            gap: 24px;
            align-items: start;
        }

        .panel {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 10px;
        }

        .main-col {
            grid-column: 1 / span 8;
            grid-row: 1;
            min-width: 0;
        }

        .side {
            grid-column: 9 / span 4;
            grid-row: 1;
            position: sticky;
            top: 72px;
            display: flex;
            flex-direction: column;
            gap: 16px;
            max-height: calc(100vh - 88px);
            overflow-y: auto;
            scrollbar-width: thin;
        }

        .side > .panel {
            flex: none;
        }

        /* ==========================================================
           Transaksi Rutin & Responsive Mobile
           ========================================================== */
           /* === FIX FORM TRANSAKSI RUTIN & DARK MODE === */
        .rutin-card {
            box-sizing: border-box !important;
            width: auto !important;
            margin: 16px 20px !important;
            padding: 16px !important;
            border: 1px solid var(--border) !important;
            border-radius: 10px !important;
            background: var(--bg) !important;
            overflow: hidden;
        }

        .rutin-form {
            grid-template-columns: repeat(4, minmax(0, 1fr)) !important;
            gap: 8px !important;
            margin-bottom: 12px !important;
        }

        .rutin-form input[name="item"] {
            grid-column: span 2;
        }

        .rutin-form button[type="submit"] {
            grid-column: 1 / -1;
            width: 100%;
            height: 36px;
        }

        .rutin-form input,
        .rutin-form select {
            box-sizing: border-box !important;
            width: 100% !important;
            min-width: 0 !important;
            height: 36px !important;
            padding: 0 10px !important;
            border: 1px solid var(--border-strong) !important;
            border-radius: 6px !important;
            background-color: var(--surface) !important;
            color: var(--ink) !important;
            font-size: 13px !important;
        }

        .rutin-form select option {
            background-color: var(--surface);
            color: var(--ink);
        }

        @media (max-width: 560px) {
            .rutin-card {
                margin: 12px !important;
                padding: 12px !important;
            }

            .rutin-form {
                grid-template-columns: 1fr !important;
            }

            .rutin-form input[name="item"],
            .rutin-form button[type="submit"] {
                grid-column: auto !important;
            }

            .rutin-form input,
            .rutin-form select {
                font-size: 16px !important;
            }
        }
        .rutin-card {
            box-sizing: border-box;
            margin: 16px 20px;
            padding: 16px;
            border: 1px solid var(--border);
            border-radius: 10px;
            background: var(--bg);
        }

        .rutin-head {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
            margin-bottom: 12px;
        }

        .rutin-title {
            font-size: 14px;
            font-weight: 600;
        }

        .rutin-meta {
            font-size: 12px;
            color: var(--ink-muted);
            margin-top: 2px;
        }

        .rutin-form {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 8px;
            margin-bottom: 12px;
        }

        .rutin-form input,
        .rutin-form select {
            width: 100%;
            min-width: 0;
            height: 34px;
            padding: 0 8px;
            border: 1px solid var(--border-strong);
            border-radius: 6px;
            background: var(--surface);
            font-size: 12.5px;
        }

        .rutin-list {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .rutin-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
            padding: 10px 12px;
            border: 1px solid var(--border);
            border-radius: 8px;
            background: var(--surface);
            font-size: 13px;
        }

        .rutin-item > div {
            min-width: 0;
        }

        .rutin-item.paused {
            opacity: 0.55;
        }

        .rutin-right {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            flex: none;
        }

        @media (max-width: 860px) {
            .topbar-inner {
                flex-wrap: wrap;
                padding: 10px 12px;
                gap: 8px;
            }

            .topbar-right {
                width: 100%;
                justify-content: space-between;
                flex-wrap: wrap;
                gap: 8px;
            }

            .shell {
                padding: 12px 12px 36px;
            }

            .grid {
                display: flex;
                flex-direction: column;
                gap: 16px;
            }

            .side {
                position: static;
                width: 100%;
                max-height: none;
                overflow: visible;
            }

            .main-col {
                width: 100%;
            }
        }

        @media (max-width: 560px) {
            input[type="text"],
            input[type="number"],
            input[type="date"],
            input[type="search"],
            select {
                font-size: 16px !important;
            }

            .bar,
            .bar-plain {
                flex-wrap: wrap !important;
                gap: 8px !important;
            }

            .bar .hint {
                display: none !important;
            }

            .bar input[type="text"] {
                flex: 1 1 0 !important;
                min-width: 0 !important;
            }

            .bar button[type="submit"] {
                width: 100% !important;
            }

            .manual,
            .manual-row2,
            .modal-row-2 {
                display: flex !important;
                flex-direction: column !important;
                gap: 10px !important;
            }

            .manual-row2 button[type="submit"] {
                width: 100% !important;
            }

            .rutin-card {
                margin: 12px;
                padding: 12px;
            }

            .rutin-form {
                grid-template-columns: 1fr;
            }

            .rutin-item {
                flex-direction: column;
                align-items: flex-start;
            }

            .rutin-right {
                width: 100%;
                display: grid;
                grid-template-columns: 1fr 1fr;
            }

            .toolbar {
                flex-wrap: wrap !important;
                gap: 8px !important;
            }

            .filter-select,
            .search-wrap {
                flex: 1 1 100% !important;
                width: 100% !important;
            }

            .toolbar-actions {
                width: 100%;
                display: grid;
                grid-template-columns: 1fr 1fr;
                gap: 8px;
            }

            table {
                display: block;
                width: 100%;
                overflow-x: auto;
                -webkit-overflow-scrolling: touch;
            }

            .modal {
                width: calc(100vw - 24px) !important;
                max-width: calc(100vw - 24px) !important;
                max-height: 88vh;
                overflow-y: auto;
                padding: 16px !important;
            }
        }
        /* ==========================================================
           Summary panel
           ========================================================== */
        .sum-top {
            padding: 24px;
        }

        .eyebrow {
            font-size: 13px;
            color: var(--ink-muted);
        }

        .total {
            margin-top: 8px;
            font-size: 40px;
            line-height: 1.1;
            font-weight: 600;
            letter-spacing: -0.02em;
            font-variant-numeric: tabular-nums;
        }

        .total.is-long {
            font-size: 28px;
        }

        .flow-strip {
            display: flex;
            flex-wrap: wrap;
            gap: 8px 16px;
            margin-top: 12px;
            padding-top: 12px;
            border-top: 1px solid var(--border);
            font-size: 13px;
        }

        .flow-in {
            color: var(--accent);
            font-weight: 500;
        }

        .flow-out {
            color: var(--ink);
            font-weight: 500;
        }

        .sum-meta {
            display: flex;
            flex-wrap: wrap;
            gap: 4px 12px;
            margin-top: 8px;
            font-size: 13px;
            color: var(--ink-muted);
        }

        .compare {
            font-weight: 500;
        }

        .compare.up {
            color: var(--danger);
        }

        .compare.down {
            color: var(--accent);
        }

        .sum-details > summary {
            list-style: none;
        }

        .sum-details > summary::-webkit-details-marker {
            display: none;
        }

        .sum-summary {
            display: none;
        }

        .sum-block {
            padding: 16px 24px 24px;
            border-top: 1px solid var(--border);
        }

        .block-title {
            display: flex;
            align-items: baseline;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 12px;
            font-size: 13px;
            font-weight: 500;
            color: var(--ink-muted);
        }

        .link-btn {
            padding: 0;
            border: 0;
            background: transparent;
            color: var(--accent);
            font-size: 13px;
            font-weight: 500;
            text-decoration: underline;
            text-underline-offset: 2px;
        }

        .link-btn:hover {
            color: var(--accent-hover);
        }

        .cat-list {
            display: flex;
            flex-direction: column;
            gap: 2px;
            margin: 0 -8px;
        }

        .cat-row {
            display: block;
            width: 100%;
            padding: 8px;
            border: 0;
            border-radius: 6px;
            background: transparent;
            text-align: left;
            transition: background 150ms ease-out;
        }

        .cat-row:hover {
            background: var(--surface-sunken);
        }

        .cat-row.is-active {
            background: var(--accent-soft);
        }

        .cat-line {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 13px;
        }

        .dot {
            flex: none;
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: var(--cat, var(--ink-faint));
        }

        .cat-name {
            flex: 1;
            min-width: 0;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
            text-transform: capitalize;
        }

        .cat-amt {
            font-weight: 500;
        }

        .cat-pct {
            min-width: 32px;
            text-align: right;
            color: var(--ink-muted);
        }

        .cat-bar {
            display: block;
            height: 4px;
            margin-top: 8px;
            border-radius: 2px;
            background: var(--surface-sunken);
            overflow: hidden;
        }

        .cat-row.is-active .cat-bar {
            background: var(--surface);
        }

        .cat-bar > span {
            display: block;
            height: 100%;
            border-radius: 2px;
            background: var(--cat, var(--ink-faint));
        }

        .muted-note {
            font-size: 13px;
            color: var(--ink-muted);
        }

        .spark {
            display: block;
            width: 100%;
            height: 64px;
        }

        .spark .area {
            fill: var(--accent-soft);
        }

        .spark .line {
            fill: none;
            stroke: var(--accent);
            stroke-width: 1.5;
            stroke-linejoin: round;
            stroke-linecap: round;
            vector-effect: non-scaling-stroke;
        }

        .spark .base {
            stroke: var(--border-strong);
            stroke-width: 1;
            vector-effect: non-scaling-stroke;
        }

        .spark rect {
            fill: transparent;
        }

        .spark rect:hover {
            fill: color-mix(in srgb, var(--accent) 10%, transparent);
        }

        .spark-axis {
            display: flex;
            justify-content: space-between;
            margin-top: 4px;
            font-size: 12px;
            color: var(--ink-muted);
        }

        /* ==========================================================
           Dompet panel
           ========================================================== */
        .wallet-list {
            display: flex;
            flex-direction: column;
            gap: 2px;
            margin: 12px -8px 0;
            padding-top: 8px;
            border-top: 1px solid var(--border);
        }

        .wallet-row {
            display: flex;
            align-items: center;
            gap: 8px;
            width: 100%;
            padding: 8px;
            border: 0;
            border-radius: 6px;
            background: transparent;
            font-size: 13px;
            text-align: left;
            transition: background 150ms ease-out;
        }

        .wallet-row:hover {
            background: var(--surface-sunken);
        }

        .wallet-row.is-active {
            background: var(--accent-soft);
        }

        .wallet-name {
            flex: 1;
            min-width: 0;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
            font-weight: 500;
        }

        .wallet-bal {
            font-weight: 500;
        }

        .wallet-bal.is-neg {
            color: var(--danger);
        }

        .wallet-manage-item {
            display: grid;
            grid-template-columns: minmax(0, 1.3fr) minmax(0, 1fr) auto;
            gap: 8px;
            align-items: center;
            padding: 8px 0;
        }

        .wallet-manage-item + .wallet-manage-item {
            border-top: 1px solid var(--border);
        }

        /* ==========================================================
           Controls
           ========================================================== */
        input[type="text"],
        input[type="number"],
        input[type="search"],
        input[type="date"],
        select {
            width: 100%;
            height: 40px;
            padding: 0 12px;
            border: 1px solid var(--border-strong);
            border-radius: 6px;
            background: var(--surface);
            font-size: 14px;
            transition: border-color 150ms ease-out;
        }

        input::placeholder {
            color: var(--ink-muted);
            opacity: 1;
        }

        input[type="number"] {
            -moz-appearance: textfield;
            appearance: textfield;
            font-variant-numeric: tabular-nums;
        }

        input[type="number"]::-webkit-outer-spin-button,
        input[type="number"]::-webkit-inner-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }

        input[type="search"]::-webkit-search-cancel-button {
            -webkit-appearance: none;
        }

        select {
            appearance: none;
            -webkit-appearance: none;
            padding-right: 32px;
            text-transform: capitalize;
            cursor: pointer;
        }

        .select-wrap {
            position: relative;
            display: block;
        }

        .chev {
            position: absolute;
            top: 50%;
            right: 8px;
            margin-top: -8px;
            color: var(--ink-muted);
            pointer-events: none;
        }

        .money {
            position: relative;
        }

        .money .prefix {
            position: absolute;
            top: 50%;
            left: 12px;
            transform: translateY(-50%);
            font-size: 13px;
            color: var(--ink-muted);
            pointer-events: none;
        }

        .money input {
            padding-left: 36px;
        }

        .field label {
            display: block;
            margin-bottom: 4px;
            font-size: 12px;
            font-weight: 500;
            color: var(--ink-muted);
        }

        .btn {
            height: 40px;
            padding: 0 16px;
            border: 1px solid transparent;
            border-radius: 6px;
            font-size: 14px;
            font-weight: 500;
            white-space: nowrap;
            transition: background 150ms ease-out, opacity 150ms ease-out;
        }

        .btn-primary {
            background: var(--accent);
            color: var(--accent-ink);
        }

        .btn-primary:hover:not(:disabled) {
            background: var(--accent-hover);
        }

        .btn-secondary {
            background: var(--surface);
            border-color: var(--border-strong);
            color: var(--ink);
        }

        .btn-secondary:hover:not(:disabled) {
            background: var(--surface-sunken);
        }

        .btn:disabled {
            opacity: 0.55;
            cursor: not-allowed;
        }

        /* ==========================================================
           Composer, Receipt Upload & Tanya AI Insight
           ========================================================== */
        .composer {
            padding: 16px 24px 24px;
            background: var(--surface-sunken);
            border-bottom: 1px solid var(--border);
            border-radius: 10px 10px 0 0;
        }

        .composer-head {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 8px 16px;
            margin-bottom: 12px;
        }

        .helper {
            font-size: 13px;
            color: var(--ink-muted);
        }

        .bar {
            display: flex;
            align-items: center;
            gap: 10px;
            height: 48px;
            padding: 0 5px 0 8px;
            border: 1px solid var(--border-strong);
            border-radius: 6px;
            background: var(--surface);
        }

        .bar.bar-plain {
            padding-left: 12px;
        }

        .bar:focus-within {
            outline: 2px solid var(--accent);
            outline-offset: 2px;
        }

        .scan-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex: none;
            width: 36px;
            height: 36px;
            padding: 0;
            border: 1px solid transparent;
            border-radius: 6px;
            background: transparent;
            color: var(--ink-muted);
            transition: background 150ms ease-out, color 150ms ease-out, border-color 150ms ease-out;
        }

        .scan-btn:hover:not(:disabled) {
            background: var(--surface-sunken);
            color: var(--ink);
            border-color: var(--border-strong);
        }

        .scan-btn.has-file {
            background: var(--accent-soft);
            color: var(--accent);
            border-color: color-mix(in srgb, var(--accent) 35%, transparent);
        }

        .scan-btn:disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }

        .bar input[type="text"] {
            flex: 1;
            min-width: 0;
            height: 100%;
            padding: 0;
            border: 0;
            border-radius: 0;
            background: transparent;
            outline: 0;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .bar .hint {
            font-size: 12px;
            color: var(--ink-muted);
            white-space: nowrap;
        }

        .bar .btn {
            height: 36px;
        }

        .receipt-preview {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-top: 10px;
            padding: 8px 10px;
            border: 1px solid var(--border-strong);
            border-radius: 6px;
            background: var(--surface);
        }

        .receipt-thumb {
            flex: none;
            width: 40px;
            height: 40px;
            border-radius: 4px;
            object-fit: cover;
            border: 1px solid var(--border);
            background: var(--surface-sunken);
        }

        .receipt-meta {
            flex: 1;
            min-width: 0;
        }

        .receipt-name {
            font-size: 13px;
            font-weight: 500;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .receipt-sub {
            font-size: 12px;
            color: var(--ink-muted);
        }

        .insight-chips {
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
            margin-top: 10px;
        }

        .chip-btn {
            padding: 4px 10px;
            border: 1px solid var(--border-strong);
            border-radius: 999px;
            background: var(--surface);
            color: var(--ink-muted);
            font-size: 12px;
            transition: background 120ms ease-out, color 120ms ease-out;
        }

        .chip-btn:hover {
            background: var(--accent-soft);
            color: var(--accent);
            border-color: color-mix(in srgb, var(--accent) 35%, transparent);
        }

        .insight-card {
            margin-top: 12px;
            padding: 14px 16px;
            border: 1px solid color-mix(in srgb, var(--accent) 30%, var(--border-strong));
            border-radius: 8px;
            background: var(--surface);
            animation: rise 150ms ease-out;
        }

        .insight-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            margin-bottom: 8px;
            font-size: 12px;
            font-weight: 600;
            color: var(--accent);
        }

        .insight-body {
            font-size: 14px;
            line-height: 1.6;
            color: var(--ink);
        }

        .insight-body strong {
            font-weight: 600;
            color: var(--ink);
        }

        .insight-body ul {
            margin: 6px 0 0;
            padding-left: 18px;
        }

        .insight-body li + li {
            margin-top: 4px;
        }

        .manual {
            display: grid;
            grid-template-columns: 115px minmax(0, 1.5fr) minmax(0, 1fr) minmax(0, 1fr);
            gap: 12px;
            align-items: end;
        }

        .manual-row2 {
            grid-column: 1 / -1;
            display: grid;
            grid-template-columns: minmax(0, 1fr) 160px auto;
            gap: 12px;
            align-items: end;
        }

        .progress {
            height: 2px;
            margin-top: 8px;
            border-radius: 1px;
            overflow: hidden;
            opacity: 0;
            transition: opacity 150ms ease-out;
        }

        .progress > span {
            display: block;
            width: 30%;
            height: 100%;
            background: var(--accent);
            animation: slide 1.1s ease-in-out infinite;
        }

        .composer:has(#aiSubmitBtn:disabled) .progress,
        .composer:has(#manualSubmitBtn:disabled) .progress,
        .composer:has(#tanyaSubmitBtn:disabled) .progress {
            opacity: 1;
        }

        .alert {
            margin-top: 12px;
            padding: 8px 12px;
            border-radius: 6px;
            font-size: 13px;
            line-height: 1.5;
        }

        .alert-info {
            background: var(--accent-soft);
            color: var(--accent);
        }

        .alert-error {
            background: var(--danger-soft);
            color: var(--danger);
        }

        .alert-warning {
            background: var(--warning-soft);
            color: var(--warning-ink);
        }

        .confirm-box {
            margin-top: 16px;
            padding: 12px 16px 16px;
            border: 1px solid color-mix(in srgb, var(--warning) 28%, transparent);
            border-radius: 6px;
            background: var(--warning-soft);
        }

        .confirm-box h3 {
            font-size: 14px;
            font-weight: 600;
            color: var(--warning-ink);
        }

        .confirm-box p {
            margin-top: 2px;
            font-size: 13px;
            color: var(--ink-muted);
        }

        .confirm-item {
            display: grid;
            grid-template-columns: minmax(0, 1.1fr) minmax(0, 0.9fr) minmax(0, 0.9fr) minmax(0, 0.9fr) auto;
            gap: 8px;
            align-items: center;
            margin-top: 12px;
        }

        .confirm-item-name {
            min-width: 0;
            overflow: hidden;
            font-size: 14px;
            font-weight: 500;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        /* ==========================================================
           Toolbar & table
           ========================================================== */
        .toolbar {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 12px;
            padding: 16px 24px;
            border-bottom: 1px solid var(--border);
        }

        .filter-select {
            flex: none;
            width: 170px;
        }

        .filter-select .dot {
            position: absolute;
            top: 50%;
            left: 12px;
            margin-top: -4px;
            display: none;
            pointer-events: none;
        }

        .filter-select[data-has-cat] .dot {
            display: block;
        }

        .filter-select[data-has-cat] select {
            padding-left: 28px;
        }

        .search-wrap {
            position: relative;
            flex: 1;
            min-width: 160px;
        }

        .search-wrap .ico {
            position: absolute;
            top: 50%;
            left: 12px;
            margin-top: -8px;
            color: var(--ink-muted);
            pointer-events: none;
        }

        .search-wrap input {
            padding-left: 36px;
        }

        .result-count {
            flex: none;
            font-size: 13px;
            color: var(--ink-muted);
            white-space: nowrap;
        }

        .toolbar-actions {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            flex: none;
        }

        table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            table-layout: fixed;
        }

        .col-kat {
            width: 150px;
        }

        .col-waktu {
            width: 136px;
        }

        .col-nom {
            width: 128px;
        }

        .col-act {
            width: 80px;
        }

        thead th {
            position: sticky;
            top: 56px;
            z-index: 5;
            height: 36px;
            padding: 0 12px;
            border-bottom: 1px solid var(--border);
            background: var(--surface);
            font-size: 12px;
            font-weight: 500;
            letter-spacing: 0.04em;
            text-align: left;
            color: var(--ink-muted);
        }

        th.num,
        td.num {
            text-align: right;
        }

        th:first-child,
        td:first-child {
            padding-left: 24px;
        }

        th:last-child,
        td:last-child {
            padding-right: 16px;
        }

        tbody td {
            height: 44px;
            padding: 0 12px;
            border-bottom: 1px solid var(--border);
            font-size: 14px;
            vertical-align: middle;
            transition: background 120ms ease-out;
        }

        tbody tr:last-child td {
            border-bottom: 0;
        }

        tr.row:hover td {
            background: var(--surface-sunken);
        }

        .c-item {
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .item-wallet {
            display: inline-block;
            margin-left: 6px;
            padding: 1px 6px;
            border-radius: 4px;
            background: var(--surface-sunken);
            color: var(--ink-muted);
            font-size: 11px;
            font-weight: 500;
            vertical-align: middle;
        }

        .transfer-pill {
            display: inline-flex;
            align-items: center;
            height: 26px;
            padding: 0 10px;
            border-radius: 6px;
            background: var(--surface-sunken);
            color: var(--ink-muted);
            font-size: 12px;
            font-weight: 500;
        }

        .c-waktu {
            font-size: 13px;
            color: var(--ink-muted);
            white-space: nowrap;
            font-variant-numeric: tabular-nums;
        }

        .c-nom {
            font-weight: 500;
            white-space: nowrap;
            font-variant-numeric: tabular-nums;
        }

        .c-nom.is-masuk {
            color: var(--accent);
        }

        .c-nom.is-transfer {
            color: var(--ink-muted);
        }

        tr.is-new td {
            animation: flash 2s ease-out both;
            animation-delay: var(--delay, 0ms);
        }

        tr.group-row td {
            height: 32px;
            padding-top: 0;
            padding-bottom: 0;
            background: var(--surface-sunken);
            font-size: 12px;
            color: var(--ink-muted);
        }

        tr.group-row:first-child td {
            border-top: 0;
        }

        .group-inner {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }

        .group-label {
            font-weight: 500;
            color: var(--ink);
        }

        .group-label .sub {
            margin-left: 8px;
            font-weight: 400;
            color: var(--ink-muted);
        }

        .group-sum {
            font-variant-numeric: tabular-nums;
        }

        /* Kategori chip */
        .kat-chip {
            position: relative;
            display: inline-flex;
            align-items: center;
        }

        .kat-chip .dot {
            position: absolute;
            left: 9px;
            pointer-events: none;
        }

        .kat-chip .chev {
            right: 5px;
            opacity: 0;
            transition: opacity 120ms ease-out;
        }

        .kat-select {
            width: auto;
            height: 28px;
            padding: 0 22px 0 24px;
            border: 1px solid transparent;
            background: transparent;
            font-size: 13px;
            font-weight: 500;
            text-overflow: ellipsis;
            field-sizing: content;
        }

        .kat-chip:hover .kat-select,
        .kat-select:focus-visible {
            border-color: var(--border-strong);
            background: var(--surface);
        }

        .kat-chip:hover .chev,
        .kat-chip:focus-within .chev {
            opacity: 1;
        }

        /* Row actions */
        .row-actions {
            display: flex;
            justify-content: flex-end;
            gap: 4px;
            opacity: 0;
            transition: opacity 120ms ease-out;
        }

        tr.row:hover .row-actions,
        tr.row:focus-within .row-actions,
        .row-actions:has(.is-armed) {
            opacity: 1;
        }

        .icon-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 4px;
            min-width: 28px;
            height: 28px;
            padding: 0;
            border: 1px solid transparent;
            border-radius: 6px;
            background: transparent;
            color: var(--ink-muted);
            font-size: 12px;
            font-weight: 500;
            white-space: nowrap;
            transition: background 120ms ease-out, color 120ms ease-out, border-color 120ms ease-out;
        }

        .icon-btn:hover:not(:disabled) {
            border-color: var(--border-strong);
            background: var(--surface);
            color: var(--ink);
        }

        .icon-btn.delete:hover:not(:disabled) {
            color: var(--danger);
        }

        /* Empty & no-results */
        tr.state-row td {
            height: auto;
            padding: 48px 24px;
            border-bottom: 0;
            text-align: center;
        }

        tr.state-row:hover td {
            background: transparent;
        }

        .state-title {
            font-size: 16px;
            font-weight: 600;
        }

        .state-sub {
            margin-top: 4px;
            font-size: 13px;
            color: var(--ink-muted);
        }

        .state .btn {
            margin-top: 16px;
        }

        .examples {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 8px;
            margin-top: 16px;
        }

        .example {
            max-width: 100%;
            padding: 8px 12px;
            border: 1px solid var(--border-strong);
            border-radius: 6px;
            background: var(--surface);
            font-size: 13px;
            text-align: left;
            transition: background 120ms ease-out;
        }

        .example:hover {
            background: var(--surface-sunken);
        }

        /* ==========================================================
           Anggaran
           ========================================================== */
        .budget-body {
            padding: 24px;
        }

        .budget-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }

        .budget-title {
            font-size: 14px;
            font-weight: 600;
        }

        .btn-sm {
            height: 28px;
            padding: 0 12px;
            font-size: 13px;
        }

        .budget-total {
            margin-top: 4px;
            font-size: 13px;
            color: var(--ink-muted);
            font-variant-numeric: tabular-nums;
        }

        .budget-list {
            margin-top: 16px;
            padding-top: 8px;
            border-top: 1px solid var(--border);
        }

        .budget-list .muted-note {
            margin-top: 8px;
        }

        .budget-list .btn {
            margin-top: 12px;
        }

        .bud-row {
            display: block;
            width: calc(100% + 16px);
            margin: 0 -8px 2px;
            padding: 8px;
            border: 0;
            border-radius: 6px;
            background: transparent;
            text-align: left;
            transition: background 150ms ease-out;
        }

        .bud-row:hover {
            background: var(--surface-sunken);
        }

        .bud-row.is-active {
            background: var(--accent-soft);
        }

        .bud-line {
            display: flex;
            align-items: baseline;
            gap: 8px;
            font-size: 13px;
        }

        .bud-line .dot {
            align-self: center;
        }

        .bud-name {
            flex: 1;
            min-width: 0;
            overflow: hidden;
            font-weight: 500;
            text-overflow: ellipsis;
            text-transform: capitalize;
            white-space: nowrap;
        }

        .bud-amt {
            color: var(--ink-muted);
            white-space: nowrap;
        }

        .bud-bar {
            position: relative;
            display: block;
            height: 6px;
            margin-top: 8px;
            border-radius: 2px;
            background: var(--surface-sunken);
            overflow: hidden;
        }

        .bud-row:hover .bud-bar {
            background: var(--border);
        }

        .bud-row.is-active .bud-bar {
            background: var(--surface);
        }

        .bud-bar > span {
            display: block;
            height: 100%;
            border-radius: 2px;
            background: var(--accent);
            transition: width 150ms ease-out;
        }

        .bud-bar.st-warn > span {
            background: var(--warning);
        }

        .bud-bar.st-over > span {
            background: var(--danger);
        }

        .bud-bar::after {
            content: "";
            position: absolute;
            top: 0;
            bottom: 0;
            left: 80%;
            width: 1px;
            background: var(--border-strong);
        }

        .bud-status {
            display: block;
            margin-top: 6px;
            font-size: 12px;
            color: var(--ink-muted);
        }

        .bud-status.st-warn {
            color: var(--warning-ink);
        }

        .bud-status.st-over {
            color: var(--danger);
        }

        .modal-budget {
            display: flex;
            flex-direction: column;
            max-width: 480px;
            max-height: calc(100vh - 32px);
        }

        .modal-budget h3 {
            margin-bottom: 4px;
        }

        .modal-budget form {
            display: flex;
            flex-direction: column;
            min-height: 0;
        }

        .modal-budget .alert {
            margin-top: 16px;
        }

        .modal-help {
            margin-bottom: 16px;
            font-size: 13px;
            color: var(--ink-muted);
        }

        .budget-fields {
            min-height: 0;
            margin: 0 -24px;
            padding: 0 24px;
            border-top: 1px solid var(--border);
            border-bottom: 1px solid var(--border);
            overflow-y: auto;
        }

        .bud-field {
            display: grid;
            grid-template-columns: minmax(0, 1fr) 180px;
            align-items: center;
            gap: 12px;
            padding: 8px 0;
        }

        .bud-field + .bud-field {
            border-top: 1px solid var(--border);
        }

        .bud-field label {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 14px;
            text-transform: capitalize;
        }

        /* ==========================================================
           Modal & toast
           ========================================================== */
        .modal-backdrop {
            position: fixed;
            inset: 0;
            z-index: 50;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 16px;
            background: var(--scrim);
            animation: fade 120ms ease-out;
        }

        .modal {
            width: 100%;
            max-width: 420px;
            padding: 24px;
            border: 1px solid var(--border);
            border-radius: 10px;
            background: var(--surface);
            box-shadow: var(--shadow-pop);
        }

        .modal h3 {
            margin-bottom: 16px;
            font-size: 16px;
            font-weight: 600;
        }

        .modal .field {
            margin-bottom: 12px;
        }

        .modal-row-2 {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
        }

        .modal-actions {
            display: flex;
            justify-content: flex-end;
            gap: 8px;
            margin-top: 24px;
        }

        .toast {
            position: fixed;
            right: 24px;
            bottom: 24px;
            z-index: 60;
            display: flex;
            align-items: center;
            gap: 12px;
            max-width: calc(100vw - 32px);
            padding: 10px 16px;
            border-radius: 6px;
            background: var(--ink);
            color: var(--surface);
            font-size: 13px;
            box-shadow: var(--shadow-pop);
            animation: rise 150ms ease-out;
        }

        .toast-undo {
            padding: 4px 8px;
            border: 1px solid color-mix(in srgb, var(--surface) 30%, transparent);
            border-radius: 4px;
            background: transparent;
            color: var(--highlight);
            font-size: 12px;
            font-weight: 600;
        }

        /* ==========================================================
           Motion
           ========================================================== */
        @keyframes flash {
            from {
                background: color-mix(in srgb, var(--highlight) var(--highlight-strength), transparent);
            }

            to {
                background: transparent;
            }
        }

        @keyframes slide {
            from {
                transform: translateX(-100%);
            }

            to {
                transform: translateX(340%);
            }
        }

        @keyframes fade {
            from {
                opacity: 0;
            }

            to {
                opacity: 1;
            }
        }

        @keyframes rise {
            from {
                opacity: 0;
                transform: translateY(4px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @media (prefers-reduced-motion: reduce) {
            *,
            *::before,
            *::after {
                animation-duration: 0.01ms !important;
                animation-iteration-count: 1 !important;
                transition-duration: 0.01ms !important;
            }

            .progress > span {
                width: 100%;
                opacity: 0.5;
            }
        }

        @media (hover: none) {
            .row-actions {
                opacity: 1;
            }

            .kat-chip .chev {
                opacity: 1;
            }
        }

        /* ==========================================================
           Tablet & mobile
           ========================================================== */
        @media (max-width: 899px) {
            .topbar-inner {
                padding: 0 16px;
                gap: 12px;
            }

            .seg-btn {
                height: 44px;
                padding: 0 10px;
            }

            .period {
                padding: 2px;
            }

            .period .long {
                display: none;
            }

            .shell {
                padding: 16px 16px 48px;
            }

            .grid {
                grid-template-columns: minmax(0, 1fr);
                gap: 16px;
            }

            .side {
                grid-column: 1;
                grid-row: 1;
                position: static;
                max-height: none;
                overflow: visible;
            }

            .main-col {
                grid-column: 1;
                grid-row: 2;
            }

            .sum-top {
                padding: 16px;
            }

            .total {
                font-size: 28px;
            }

            .sum-summary {
                display: flex;
                align-items: center;
                justify-content: space-between;
                min-height: 44px;
                padding: 0 16px;
                border-top: 1px solid var(--border);
                font-size: 13px;
                font-weight: 500;
                color: var(--ink-muted);
                cursor: pointer;
            }

            .sum-summary .chev {
                position: static;
                margin: 0;
                transition: transform 150ms ease-out;
            }

            .sum-details[open] .sum-summary .chev {
                transform: rotate(180deg);
            }

            .sum-block {
                padding: 16px;
            }

            .sum-details[open] > .sum-block:first-of-type {
                border-top: 0;
            }

            .budget .sum-summary {
                border-top: 0;
            }

            .budget-details[open] .sum-summary {
                border-bottom: 1px solid var(--border);
            }

            .budget-body {
                padding: 16px;
            }

            .bud-field {
                grid-template-columns: minmax(0, 1fr) 150px;
            }

            .composer {
                padding: 16px;
            }

            .toolbar {
                flex-wrap: wrap;
                padding: 12px 16px;
            }

            .filter-select {
                width: auto;
                flex: 1;
                min-width: 130px;
            }

            .search-wrap {
                flex: 2;
                min-width: 160px;
            }

            .result-count {
                width: 100%;
            }

            .seg-btn[data-tab],
            .btn,
            input[type="text"],
            input[type="number"],
            input[type="search"],
            input[type="date"],
            select {
                min-height: 44px;
            }

            .bar {
                height: 52px;
            }

            .bar .btn {
                height: 44px;
            }

            .scan-btn {
                width: 40px;
                height: 40px;
            }

            .manual {
                grid-template-columns: 1fr 1fr;
            }

            .manual-row2 {
                grid-template-columns: 1fr 1fr;
            }

            .manual-row2 .btn {
                grid-column: 1 / -1;
            }

            .confirm-item {
                grid-template-columns: minmax(0, 1fr) minmax(0, 1fr);
            }

            .confirm-item-name {
                grid-column: 1 / -1;
            }

            .confirm-item .btn {
                grid-column: 1 / -1;
            }

            table,
            tbody {
                display: block;
            }

            thead,
            colgroup {
                display: none;
            }

            tr.row {
                display: grid;
                grid-template-columns: minmax(0, 1fr) auto auto;
                align-items: center;
                column-gap: 8px;
                padding: 4px 8px 8px 16px;
                border-bottom: 1px solid var(--border);
            }

            tr.row td {
                display: block;
                height: auto;
                padding: 0;
                border: 0;
            }

            tr.row:hover td {
                background: transparent;
            }

            .c-item {
                grid-column: 1;
                grid-row: 1;
                white-space: normal;
                overflow: visible;
                font-size: 14px;
            }

            .c-nom {
                grid-column: 2;
                grid-row: 1;
                justify-self: end;
            }

            .c-act {
                grid-column: 3;
                grid-row: 1;
            }

            .c-kat {
                grid-column: 1 / 3;
                grid-row: 2;
            }

            .c-waktu {
                grid-column: 2 / 4;
                grid-row: 2;
                justify-self: end;
                padding-right: 8px;
                font-size: 12px;
                pointer-events: none;
            }

            .kat-select {
                height: 36px;
            }

            .icon-btn {
                min-width: 44px;
                height: 44px;
            }

            tr.group-row {
                display: block;
            }

            tr.group-row td {
                display: block;
                padding: 0 16px;
            }

            tr.group-row td:first-child {
                padding-left: 16px;
            }

            tr.state-row {
                display: block;
            }

            tr.state-row td {
                display: block;
                padding: 32px 16px;
            }

            .toast {
                left: 16px;
                right: 16px;
                bottom: 16px;
            }
        }

        @media (max-width: 640px) {
            input[type="text"],
            input[type="number"],
            input[type="search"],
            input[type="date"],
            select {
                font-size: 16px;
            }

            .bar .hint {
                display: none;
            }

            .bar {
                padding-left: 8px;
            }
        }

        .rutin-card {
            margin-top: 16px;
            padding: 16px;
            border: 1px solid var(--border, #E5E1D8);
            border-radius: 10px;
            background: var(--surface, #FFFFFF);
        }

        .rutin-head {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            margin-bottom: 12px;
        }

        .rutin-title {
            margin: 0;
            font-size: 14px;
            font-weight: 600;
        }

        .rutin-form {
            display: grid;
            grid-template-columns: 95px 1.4fr 110px 120px 120px 110px 125px auto;
            gap: 8px;
            margin-bottom: 12px;
        }

        .rutin-form input,
        .rutin-form select {
            height: 34px;
            padding: 0 8px;
            border: 1px solid var(--border, #D0C9BC);
            border-radius: 6px;
            background: var(--bg, #FAF9F6);
            color: var(--text, #1C1B18);
            font: inherit;
            font-size: 12.5px;
        }

        .rutin-list {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .rutin-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
            padding: 9px 12px;
            border: 1px solid var(--border, #E5E1D8);
            border-radius: 8px;
            background: var(--bg, #FAF9F6);
            font-size: 12.5px;
        }

        .rutin-item.paused {
            opacity: 0.58;
        }

        .rutin-meta {
            color: var(--muted, #6E6A60);
            font-size: 11.5px;
            margin-top: 2px;
        }

        .rutin-right {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            flex: none;
        }

        @media (max-width: 960px) {
            .rutin-form {
                grid-template-columns: 1fr 1fr;
            }
        }
    </style>
</head>
<body>

    <header class="topbar">
        <div class="topbar-inner">
            <div class="brand-wrap">
                <div class="wordmark">KantongKu</div>
            </div>
            <div class="topbar-right">
                <div class="seg period" role="group" aria-label="Periode data">
                    <button type="button" class="seg-btn" data-period="hari_ini" aria-pressed="false">Hari<span
                        class="long"> Ini</span></button>
                    <button type="button" class="seg-btn" data-period="minggu_ini" aria-pressed="false">Minggu<span
                        class="long"> Ini</span></button>
                    <button type="button" class="seg-btn active" data-period="bulan_ini" aria-pressed="true">Bulan<span
                        class="long"> Ini</span></button>
                    <button type="button" class="seg-btn" data-period="semua" aria-pressed="false">Semua</button>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="logout-btn" title="{{ auth()->user()->email }}">Keluar</button>
                </form>
            </div>
        </div>
    </header>

    <main class="shell">
        <div class="grid">

            <!-- Sidebar kanan -->
            <div class="side">
                <aside class="summary panel" aria-label="Ringkasan keuangan">
                    <div class="sum-top">
                        <div class="eyebrow">Saldo semua dompet</div>
                        <div class="total" id="saldoTotalValue">Rp {{ number_format($saldoTotal, 0, ',', '.') }}</div>
                        <div class="flow-strip">
                            <span class="flow-out num" id="periodOutLine">Keluar: Rp {{ number_format(
    $total,
    0,
    ',',
    '.'
) }}</span>
                            <span class="flow-in num" id="periodInLine">Masuk: Rp 0</span>
                        </div>
                        <div class="sum-meta">
                            <span id="totalLabel">Bulan ini</span>
                            <span id="totalCount"></span>
                            <span class="compare" id="compareLine" hidden></span>
                        </div>
                    </div>

                    <details class="sum-details" id="sumDetails" open>
                        <summary class="sum-summary">
                            <span>Rincian periode</span>
                            <svg class="chev" width="16" height="16" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"
                                aria-hidden="true" focusable="false"><path d="m6 9 6 6 6-6"/></svg>
                        </summary>

                        <section class="sum-block" aria-label="Rincian pengeluaran per kategori">
                            <h2 class="block-title">
                                <span>Pengeluaran per kategori</span>
                                <button type="button" class="link-btn" id="catReset" hidden>Lepas filter</button>
                            </h2>
                            <div class="cat-list" id="catList"></div>
                        </section>

                        <section class="sum-block" id="sparkBlock" aria-label="Tren pengeluaran harian" hidden>
                            <h2 class="block-title">
                                <span>Tren pengeluaran harian</span>
                                <span id="sparkPeak"></span>
                            </h2>
                            <div id="sparkWrap"></div>
                            <div class="spark-axis"><span id="sparkFrom"></span><span id="sparkTo"></span></div>
                        </section>
                    </details>
                </aside>

                <!-- Dompet / Sumber dana -->
                <section class="budget panel" aria-label="Dompet dan sumber dana">
                    <div class="budget-body">
                        <div class="budget-head">
                            <h2 class="budget-title">Dompet</h2>
                            <button type="button" class="btn btn-secondary btn-sm" id="dompetOpenBtn">Kelola</button>
                        </div>
                        <div class="wallet-list" id="dompetList"></div>
                    </div>
                </section>

                <!-- Anggaran bulan berjalan -->
                <section class="budget panel" aria-label="Anggaran bulanan">
                    <details class="sum-details budget-details" id="budgetDetails" open>
                        <summary class="sum-summary">
                            <span id="budgetStatusLine">Anggaran · belum diatur</span>
                            <svg class="chev" width="16" height="16" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"
                                aria-hidden="true" focusable="false"><path d="m6 9 6 6 6-6"/></svg>
                        </summary>
                        <div class="budget-body">
                            <div class="budget-head">
                                <h2 class="budget-title" id="budgetTitle">Anggaran</h2>
                                <button type="button" class="btn btn-secondary btn-sm" id="budgetOpenBtn"
                                    hidden>Atur</button>
                            </div>
                            <p class="budget-total" id="budgetTotalLine" hidden></p>
                            <div class="budget-list" id="budgetList"></div>
                        </div>
                    </details>
                </section>
            </div>
           
            <!-- Composer + riwayat -->
            <div class="main-col panel">

                <section class="composer" aria-label="Catat atau tanya keuangan">
                    <div class="composer-head">
                        <div class="seg" role="group" aria-label="Metode input">
                            <button type="button" class="seg-btn active" data-tab="ai" aria-pressed="true">Pakai
                                AI</button>
                            <button type="button" class="seg-btn" data-tab="manual" aria-pressed="false">Input
                                Manual</button>
                            <button type="button" class="seg-btn" data-tab="tanya" aria-pressed="false">Tanya
                                AI</button>
                        </div>
                        <p class="helper" id="composerHelper">Tulis santai atau unggah foto struk / nota belanja.</p>
                    </div>

                    <!-- Form AI + Scan Struk -->
                    <form id="aiForm" class="bar">
                        <input type="file" id="strukInput" class="sr-only" accept="image/jpeg,image/png,image/webp">
                        <button type="button" class="scan-btn" id="strukBtn"
                            title="Scan struk / foto nota (JPG, PNG, WebP)"
                            aria-label="Scan struk atau unggah foto nota">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"
                                focusable="false">
                                <path
                                    d="M14.5 4h-5L7 7H4a2 2 0 0 0-2 2v9a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V9a2 2 0 0 0-2-2h-3l-2.5-3z"/>
                                <circle cx="12" cy="13" r="3"/>
                            </svg>
                        </button>
                        <label class="sr-only" for="pesanInput">Tulis transaksi atau catatan struk</label>
                        <input type="text" id="pesanInput" maxlength="500" autocomplete="off"
                            placeholder="Contoh: tarik tunai cepek dari Rekening Bank ke Tunai, kopi 15rb">
                        <span class="hint">Enter untuk kirim</span>
                        <button type="submit" class="btn btn-primary" id="aiSubmitBtn">Kirim</button>
                    </form>

                    <!-- Pratinjau Foto Struk -->
                    <div id="strukPreview" class="receipt-preview hidden">
                        <img id="strukThumb" class="receipt-thumb" alt="Pratinjau foto struk">
                        <div class="receipt-meta">
                            <div class="receipt-name" id="strukName">struk.jpg</div>
                            <div class="receipt-sub" id="strukInfo">Siap dipindai AI · tambahkan catatan dompet jika
                                perlu</div>
                        </div>
                        <button type="button" class="icon-btn delete" id="strukRemoveBtn" title="Hapus foto struk"
                            aria-label="Hapus foto struk">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"
                                focusable="false">
                                <path d="M18 6 6 18"/><path d="m6 6 12 12"/>
                            </svg>
                        </button>
                    </div>

                    <!-- Form Manual -->
                    <form id="manualForm" class="manual hidden">
                        <div class="field">
                            <label for="manualTipe">Tipe</label>
                            <span class="select-wrap">
                                <select id="manualTipe" required>
                                    <option value="keluar">Keluar</option>
                                    <option value="masuk">Masuk</option>
                                    <option value="transfer">Transfer</option>
                                </select>
                                <svg class="chev" width="16" height="16" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                                    stroke-linejoin="round" aria-hidden="true" focusable="false"><path
                                        d="m6 9 6 6 6-6"/></svg>
                            </span>
                        </div>
                        <div class="field">
                            <label for="manualItem" id="manualItemLabel">Item</label>
                            <input type="text" id="manualItem" maxlength="100" placeholder="Misal: makan siang"
                                required>
                        </div>
                        <div class="field">
                            <label for="manualNominal">Nominal</label>
                            <div class="money">
                                <span class="prefix" aria-hidden="true">Rp</span>
                                <input type="number" id="manualNominal" min="1" max="50000000" placeholder="15000"
                                    required>
                            </div>
                        </div>
                        <div class="field" id="manualKategoriWrap">
                            <label for="manualKategori">Kategori</label>
                            <span class="select-wrap">
                                <select id="manualKategori" required></select>
                                <svg class="chev" width="16" height="16" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                                    stroke-linejoin="round" aria-hidden="true" focusable="false"><path
                                        d="m6 9 6 6 6-6"/></svg>
                            </span>
                        </div>
                        <div class="field hidden" id="manualDompetTujuanWrap">
                            <label for="manualDompetTujuan">Ke dompet</label>
                            <span class="select-wrap">
                                <select id="manualDompetTujuan"></select>
                                <svg class="chev" width="16" height="16" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                                    stroke-linejoin="round" aria-hidden="true" focusable="false"><path
                                        d="m6 9 6 6 6-6"/></svg>
                            </span>
                        </div>
                        <div class="manual-row2">
                            <div class="field">
                                <label for="manualDompet" id="manualDompetLabel">Dompet</label>
                                <span class="select-wrap">
                                    <select id="manualDompet"></select>
                                    <svg class="chev" width="16" height="16" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                                        stroke-linejoin="round" aria-hidden="true" focusable="false"><path
                                            d="m6 9 6 6 6-6"/></svg>
                                </span>
                            </div>
                            <div class="field">
                                <label for="manualTanggal">Tanggal</label>
                                <input type="date" id="manualTanggal" value="{{ $filterMeta['today'] }}" required>
                            </div>
                            <button type="submit" class="btn btn-primary" id="manualSubmitBtn">Simpan</button>
                        </div>
                    </form>

                    <!-- Form Tanya AI (AI Insight) -->
                    <div id="tanyaWrap" class="hidden">
                        <form id="tanyaForm" class="bar bar-plain">
                            <label class="sr-only" for="tanyaInput">Tanya kondisi keuanganmu ke AI</label>
                            <input type="text" id="tanyaInput" maxlength="300" autocomplete="off"
                                placeholder="Contoh: bulan ini paling boros di kategori apa?">
                            <span class="hint">Enter untuk tanya</span>
                            <button type="submit" class="btn btn-primary" id="tanyaSubmitBtn">Tanya</button>
                        </form>

                        <div class="insight-chips" aria-label="Contoh pertanyaan cepat">
                            <button type="button" class="chip-btn"
                                data-q="Bulan ini paling boros di kategori apa?">Paling boros di mana bulan
                                ini?</button>
                            <button type="button" class="chip-btn"
                                data-q="Sisa anggaran bulan ini aman nggak sampai akhir bulan?">Status anggaran
                                aman?</button>
                            <button type="button" class="chip-btn"
                                data-q="Bandingkan pengeluaran bulan ini dengan bulan lalu.">Bandingkan dengan bulan
                                lalu</button>
                        </div>

                        <div id="insightCard" class="insight-card hidden" aria-live="polite">
                            <div class="insight-head">
                                <span>Analisis KantongKu AI</span>
                                <button type="button" class="link-btn" id="insightClearBtn">Tutup</button>
                            </div>
                            <div class="insight-body" id="insightBody"></div>
                        </div>
                    </div>

                    <div class="progress" aria-hidden="true"><span></span></div>

                    <!-- Status -->
                    <div id="alertBox" class="alert hidden" role="status"></div>

                    <!-- Konfirmasi nominal -->
                    <div id="confirmBox" class="confirm-box hidden">
                        <h3>Perlu konfirmasi nominal</h3>
                        <p>AI belum menemukan nominalnya. Isi dulu supaya bisa disimpan.</p>
                        <div id="confirmList"></div>
                    </div>
                    </section>

                <section class="rutin-card" aria-label="Jadwal Transaksi Rutin">
                    <div class="rutin-head">
                        <div>
                            <h3 class="rutin-title">Transaksi Rutin &amp; Jadwal Otomatis</h3>
                            <div class="rutin-meta">Otomatis dicatat saat jatuh tempo (kos, kuota, uang saku)</div>
                        </div>
                        <button type="button" class="btn btn-secondary btn-sm" id="toggleRutinFormBtn">+ Jadwal Baru</button>
                    </div>

                    <form id="rutinForm" class="rutin-form" style="display: none;">
                        <select name="tipe" aria-label="Tipe transaksi rutin">
                            <option value="keluar">Keluar</option>
                            <option value="masuk">Masuk</option>
                        </select>
                        <input type="text" name="item" placeholder="Nama jadwal (mis. Bayar kos)" required maxlength="120">
                        <input type="number" name="nominal" placeholder="Nominal" required min="1">
                        <select name="kategori" aria-label="Kategori">
                            @foreach(\App\Enums\KategoriPengeluaran::cases() as $kat)
                                <option value="{{ $kat->value }}">{{ ucfirst(str_replace('_', ' ', $kat->value)) }}</option>
                            @endforeach
                        </select>
                        <select name="dompet_id" aria-label="Dompet">
                            @foreach($dompetData ?? [] as $d)
                                <option value="{{ $d['id'] }}">{{ $d['nama'] }}</option>
                            @endforeach
                        </select>
                        <select name="frekuensi" aria-label="Frekuensi">
                            <option value="bulanan" selected>Bulanan</option>
                            <option value="mingguan">Mingguan</option>
                            <option value="harian">Harian</option>
                        </select>
                        <input type="date" name="tanggal_mulai" value="{{ now()->format('Y-m-d') }}" required>
                        <button type="submit" class="btn btn-primary btn-sm">Simpan</button>
                    </form>

                    <div class="rutin-list" id="rutinList">
                        <div class="rutin-meta">Memuat jadwal rutin...</div>
                    </div>
                </section>
                </section>

                <section aria-label="Riwayat transaksi">
                    <h2 class="sr-only">Riwayat transaksi</h2>

                    <div class="toolbar">
                        <span class="select-wrap filter-select" id="filterWrap">
                            <span class="dot" aria-hidden="true"></span>
                            <select id="filterKategori" aria-label="Filter kategori">
                                <option value="">Semua Kategori</option>
                            </select>
                            <svg class="chev" width="16" height="16" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"
                                aria-hidden="true" focusable="false"><path d="m6 9 6 6 6-6"/></svg>
                        </span>
                        <span class="select-wrap filter-select">
                            <select id="filterDompet" aria-label="Filter dompet">
                                <option value="">Semua Dompet</option>
                            </select>
                            <svg class="chev" width="16" height="16" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"
                                aria-hidden="true" focusable="false"><path d="m6 9 6 6 6-6"/></svg>
                        </span>
                        <span class="search-wrap">
                            <svg class="ico" width="16" height="16" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"
                                aria-hidden="true" focusable="false"><circle cx="11" cy="11" r="8"/><path
                                    d="m21 21-4.3-4.3"/></svg>
                            <input type="search" id="searchInput" placeholder="Cari nama item"
                                aria-label="Cari transaksi" autocomplete="off">
                        </span>
                        <span class="result-count" id="resultCount" aria-live="polite"></span>
                        <div class="toolbar-actions">
                            <button type="button" class="btn btn-secondary btn-sm" id="exportCsvBtn"
                                title="Unduh CSV sesuai filter aktif">CSV</button>
                            <button type="button" class="btn btn-secondary btn-sm" id="exportPrintBtn"
                                title="Buka halaman cetak / simpan PDF">Cetak / PDF</button>
                        </div>
                    </div>

                    <table>
                        <colgroup>
                            <col>
                            <col class="col-kat">
                            <col class="col-waktu">
                            <col class="col-nom">
                            <col class="col-act">
                        </colgroup>
                        <thead>
                            <tr>
                                <th>Item</th>
                                <th>Kategori</th>
                                <th>Tanggal</th>
                                <th class="num">Nominal</th>
                                <th><span class="sr-only">Aksi</span></th>
                            </tr>
                        </thead>
                        <tbody id="historyBody"></tbody>
                    </table>
                </section>
            </div>
        </div>
    </main>

    <!-- Modal Edit -->
    <div id="editModal" class="modal-backdrop hidden" role="dialog" aria-modal="true" aria-labelledby="editModalTitle">
        <div class="modal">
            <h3 id="editModalTitle">Edit transaksi</h3>
            <form id="editForm">
                <div class="modal-row-2">
                    <div class="field">
                        <label for="editTipe">Tipe</label>
                        <span class="select-wrap">
                            <select id="editTipe" required>
                                <option value="keluar">Keluar</option>
                                <option value="masuk">Masuk</option>
                                <option value="transfer">Transfer</option>
                            </select>
                            <svg class="chev" width="16" height="16" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"
                                aria-hidden="true" focusable="false"><path d="m6 9 6 6 6-6"/></svg>
                        </span>
                    </div>
                    <div class="field">
                        <label for="editTanggal">Tanggal</label>
                        <input type="date" id="editTanggal" required>
                    </div>
                </div>
                <div class="field">
                    <label for="editItem">Item</label>
                    <input type="text" id="editItem" maxlength="100" required>
                </div>
                <div class="field">
                    <label for="editNominal">Nominal</label>
                    <div class="money">
                        <span class="prefix" aria-hidden="true">Rp</span>
                        <input type="number" id="editNominal" min="1" max="50000000" required>
                    </div>
                </div>
                <div class="modal-row-2">
                    <div class="field">
                        <label for="editDompet" id="editDompetLabel">Dompet</label>
                        <span class="select-wrap">
                            <select id="editDompet"></select>
                            <svg class="chev" width="16" height="16" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"
                                aria-hidden="true" focusable="false"><path d="m6 9 6 6 6-6"/></svg>
                        </span>
                    </div>
                    <div class="field" id="editKategoriWrap">
                        <label for="editKategori">Kategori</label>
                        <span class="select-wrap">
                            <select id="editKategori" required></select>
                            <svg class="chev" width="16" height="16" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"
                                aria-hidden="true" focusable="false"><path d="m6 9 6 6 6-6"/></svg>
                        </span>
                    </div>
                    <div class="field hidden" id="editDompetTujuanWrap">
                        <label for="editDompetTujuan">Ke dompet</label>
                        <span class="select-wrap">
                            <select id="editDompetTujuan"></select>
                            <svg class="chev" width="16" height="16" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"
                                aria-hidden="true" focusable="false"><path d="m6 9 6 6 6-6"/></svg>
                        </span>
                    </div>
                </div>
                <div id="editError" class="alert alert-error hidden"></div>
                <div class="modal-actions">
                    <button type="button" class="btn btn-secondary" id="editCancelBtn">Batal</button>
                    <button type="submit" class="btn btn-primary" id="editSaveBtn">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Anggaran -->
    <div id="budgetModal" class="modal-backdrop hidden" role="dialog" aria-modal="true"
        aria-labelledby="budgetModalTitle">
        <div class="modal modal-budget">
            <h3 id="budgetModalTitle">Atur anggaran bulanan</h3>
            <p class="modal-help">Batas berlaku tiap bulan. Kosongkan kalau tidak mau dibatasi.</p>
            <form id="budgetForm">
                <div class="budget-fields" id="budgetFields"></div>
                <div id="budgetError" class="alert alert-error hidden"></div>
                <div class="modal-actions">
                    <button type="button" class="btn btn-secondary" id="budgetCancelBtn">Batal</button>
                    <button type="submit" class="btn btn-primary" id="budgetSaveBtn">Simpan anggaran</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Kelola Dompet -->
    <div id="dompetModal" class="modal-backdrop hidden" role="dialog" aria-modal="true"
        aria-labelledby="dompetModalTitle">
        <div class="modal modal-budget">
            <h3 id="dompetModalTitle">Kelola dompet</h3>
            <p class="modal-help">Tambah atau ubah saldo awal tiap sumber dana.</p>
            <div class="budget-fields" id="dompetManageList"></div>
            <form id="dompetAddForm" style="margin-top: 16px;">
                <div class="modal-row-2">
                    <div class="field">
                        <label for="dompetNewNama">Dompet baru</label>
                        <input type="text" id="dompetNewNama" maxlength="60" placeholder="Misal: GoPay" required>
                    </div>
                    <div class="field">
                        <label for="dompetNewSaldo">Saldo awal</label>
                        <div class="money">
                            <span class="prefix" aria-hidden="true">Rp</span>
                            <input type="number" id="dompetNewSaldo" value="0" min="-1000000000" max="1000000000"
                                required>
                        </div>
                    </div>
                </div>
                <div id="dompetError" class="alert alert-error hidden"></div>
                <div class="modal-actions">
                    <button type="button" class="btn btn-secondary" id="dompetCloseBtn">Tutup</button>
                    <button type="submit" class="btn btn-primary" id="dompetAddBtn">Tambah dompet</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Toast -->
    <div id="toast" class="toast hidden" role="status"></div>

    <script>
        (() => {
            const CSRF = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
            const KATEGORI_OPTIONS = @json($kategoriOptions);
            const FILTER_META = @json($filterMeta);

            let items = @json($pengeluaranData);
            let anggaran = @json($anggaranData);
            let dompets = @json($dompetData);
            let saldoTotal = Number(@json($saldoTotal) || 0);
            let pendingConfirmations = [];
            let activePeriod = 'bulan_ini';
            let editingId = null;
            let toastTimer = null;
            let selectedStruk = null;
            let strukPreviewUrl = null;

            const PERIOD_LABELS = {
                hari_ini: 'Hari ini',
                minggu_ini: 'Minggu ini',
                bulan_ini: 'Bulan ini',
                semua: 'Semua waktu',
            };

            const MONTHS = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
            const MONTHS_FULL = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
            const WEEKDAYS = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];

            const EXAMPLES = [
                'tarik tunai cepek dari Rekening Bank ke Tunai, kopi 15rb',
                'beli gorengan goceng tunai, kemarin gajian 4,5jt masuk Rekening Bank',
                'makan siang warteg 25rb, ojol ke kampus ceban',
            ];

            const TAB_HELPERS = {
                ai: 'Tulis santai atau unggah foto struk / nota belanja.',
                manual: 'Isi detail transaksi secara manual ke dompet pilihanmu.',
                tanya: 'Tanyakan ringkasan pengeluaran, sisa anggaran, atau saran hemat ke AI.',
            };

            // Elements
            const saldoTotalValue = document.getElementById('saldoTotalValue');
            const periodOutLine = document.getElementById('periodOutLine');
            const periodInLine = document.getElementById('periodInLine');
            const totalLabel = document.getElementById('totalLabel');
            const totalCount = document.getElementById('totalCount');
            const compareLine = document.getElementById('compareLine');
            const sumDetails = document.getElementById('sumDetails');
            const catList = document.getElementById('catList');
            const catReset = document.getElementById('catReset');
            const sparkBlock = document.getElementById('sparkBlock');
            const sparkWrap = document.getElementById('sparkWrap');
            const sparkPeak = document.getElementById('sparkPeak');
            const sparkFrom = document.getElementById('sparkFrom');
            const sparkTo = document.getElementById('sparkTo');
            const resultCount = document.getElementById('resultCount');
            const filterWrap = document.getElementById('filterWrap');

            const historyBody = document.getElementById('historyBody');
            const alertBox = document.getElementById('alertBox');
            const confirmBox = document.getElementById('confirmBox');
            const confirmList = document.getElementById('confirmList');
            const filterKategori = document.getElementById('filterKategori');
            const filterDompet = document.getElementById('filterDompet');
            const searchInput = document.getElementById('searchInput');
            const composerHelper = document.getElementById('composerHelper');

            const aiForm = document.getElementById('aiForm');
            const strukInput = document.getElementById('strukInput');
            const strukBtn = document.getElementById('strukBtn');
            const strukPreview = document.getElementById('strukPreview');
            const strukThumb = document.getElementById('strukThumb');
            const strukName = document.getElementById('strukName');
            const strukInfo = document.getElementById('strukInfo');
            const strukRemoveBtn = document.getElementById('strukRemoveBtn');
            const pesanInput = document.getElementById('pesanInput');
            const aiSubmitBtn = document.getElementById('aiSubmitBtn');

            const tanyaWrap = document.getElementById('tanyaWrap');
            const tanyaForm = document.getElementById('tanyaForm');
            const tanyaInput = document.getElementById('tanyaInput');
            const tanyaSubmitBtn = document.getElementById('tanyaSubmitBtn');
            const insightCard = document.getElementById('insightCard');
            const insightBody = document.getElementById('insightBody');
            const insightClearBtn = document.getElementById('insightClearBtn');

            const manualForm = document.getElementById('manualForm');
            const manualTipe = document.getElementById('manualTipe');
            const manualItemLabel = document.getElementById('manualItemLabel');
            const manualItem = document.getElementById('manualItem');
            const manualNominal = document.getElementById('manualNominal');
            const manualKategoriWrap = document.getElementById('manualKategoriWrap');
            const manualKategori = document.getElementById('manualKategori');
            const manualDompetTujuanWrap = document.getElementById('manualDompetTujuanWrap');
            const manualDompetTujuan = document.getElementById('manualDompetTujuan');
            const manualDompetLabel = document.getElementById('manualDompetLabel');
            const manualDompet = document.getElementById('manualDompet');
            const manualTanggal = document.getElementById('manualTanggal');
            const manualSubmitBtn = document.getElementById('manualSubmitBtn');

            const editModal = document.getElementById('editModal');
            const editForm = document.getElementById('editForm');
            const editTipe = document.getElementById('editTipe');
            const editTanggal = document.getElementById('editTanggal');
            const editItem = document.getElementById('editItem');
            const editNominal = document.getElementById('editNominal');
            const editDompetLabel = document.getElementById('editDompetLabel');
            const editDompet = document.getElementById('editDompet');
            const editKategoriWrap = document.getElementById('editKategoriWrap');
            const editKategori = document.getElementById('editKategori');
            const editDompetTujuanWrap = document.getElementById('editDompetTujuanWrap');
            const editDompetTujuan = document.getElementById('editDompetTujuan');
            const editError = document.getElementById('editError');
            const editCancelBtn = document.getElementById('editCancelBtn');
            const editSaveBtn = document.getElementById('editSaveBtn');
            const toastEl = document.getElementById('toast');

            const budgetDetails = document.getElementById('budgetDetails');
            const budgetStatusLine = document.getElementById('budgetStatusLine');
            const budgetTitle = document.getElementById('budgetTitle');
            const budgetOpenBtn = document.getElementById('budgetOpenBtn');
            const budgetTotalLine = document.getElementById('budgetTotalLine');
            const budgetList = document.getElementById('budgetList');
            const budgetModal = document.getElementById('budgetModal');
            const budgetForm = document.getElementById('budgetForm');
            const budgetFields = document.getElementById('budgetFields');
            const budgetError = document.getElementById('budgetError');
            const budgetCancelBtn = document.getElementById('budgetCancelBtn');
            const budgetSaveBtn = document.getElementById('budgetSaveBtn');

            const dompetList = document.getElementById('dompetList');
            const dompetOpenBtn = document.getElementById('dompetOpenBtn');
            const dompetModal = document.getElementById('dompetModal');
            const dompetManageList = document.getElementById('dompetManageList');
            const dompetAddForm = document.getElementById('dompetAddForm');
            const dompetNewNama = document.getElementById('dompetNewNama');
            const dompetNewSaldo = document.getElementById('dompetNewSaldo');
            const dompetError = document.getElementById('dompetError');
            const dompetCloseBtn = document.getElementById('dompetCloseBtn');
            const dompetAddBtn = document.getElementById('dompetAddBtn');

            /* ---------- Helpers tampilan ---------- */

            const svg = (inner, cls = '') =>
                `<svg class="${cls}" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">${inner}</svg>`;

            const ICONS = {
                edit: svg('<path d="M17 3a2.85 2.83 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5Z"/><path d="m15 5 4 4"/>'),
                trash: svg('<path d="M3 6h18"/><path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/><path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"/><path d="M10 11v6"/><path d="M14 11v6"/>'),
                check: svg('<path d="M20 6 9 17l-5-5"/>'),
                chev: svg('<path d="m6 9 6 6 6-6"/>', 'chev'),
            };

            function el(tag, cls, text) {
                const n = document.createElement(tag);
                if (cls) n.className = cls;
                if (text !== undefined && text !== null) n.textContent = text;
                return n;
            }

            function escapeHtml(str) {
                return String(str)
                    .replace(/&/g, '&amp;')
                    .replace(/</g, '&lt;')
                    .replace(/>/g, '&gt;')
                    .replace(/"/g, '&quot;')
                    .replace(/'/g, '&#39;');
            }

            function renderInsightText(raw) {
                const lines = String(raw || '').split(/\r?\n/);
                let html = '';
                let inList = false;

                const formatInline = (txt) => escapeHtml(txt).replace(/\*\*(.+?)\*\*/g, '<strong>$1</strong>');

                lines.forEach((line) => {
                    const trimmed = line.trim();
                    if (/^[-*•]\s+/.test(trimmed)) {
                        if (!inList) {
                            html += '<ul>';
                            inList = true;
                        }
                        html += `<li>${formatInline(trimmed.replace(/^[-*•]\s+/, ''))}</li>`;
                    } else {
                        if (inList) {
                            html += '</ul>';
                            inList = false;
                        }
                        if (trimmed !== '') {
                            html += `<p style="margin-top: 6px;">${formatInline(trimmed)}</p>`;
                        }
                    }
                });

                if (inList) html += '</ul>';
                insightBody.innerHTML = html || `<p>${formatInline(raw)}</p>`;
                insightCard.classList.remove('hidden');
            }

            function formatRupiah(n) {
                const val = Number(n || 0);
                const prefix = val < 0 ? '-Rp ' : 'Rp ';
                return prefix + Math.abs(val).toLocaleString('id-ID');
            }

            function formatKategori(k) {
                return String(k || '').replace(/_/g, ' ');
            }

            function catColor(name) {
                const idx = KATEGORI_OPTIONS.indexOf(name);
                return idx < 0 ? 'var(--ink-faint)' : `var(--cat-${(idx % 8) + 1})`;
            }

            function populateKategoriSelect(selectEl, selectedVal = '', withAll = false) {
                selectEl.innerHTML = '';
                if (withAll) {
                    const allOpt = document.createElement('option');
                    allOpt.value = '';
                    allOpt.textContent = 'Semua Kategori';
                    selectEl.appendChild(allOpt);
                }
                KATEGORI_OPTIONS.forEach((opt) => {
                    const o = document.createElement('option');
                    o.value = opt;
                    o.textContent = formatKategori(opt);
                    if (opt === selectedVal) o.selected = true;
                    selectEl.appendChild(o);
                });
            }

            function syncDompetSelects() {
                const targets = [
                    { el: manualDompet, withAll: false, defaultIndex: 0 },
                    { el: manualDompetTujuan, withAll: false, defaultIndex: 1 },
                    { el: editDompet, withAll: false, defaultIndex: 0 },
                    { el: editDompetTujuan, withAll: false, defaultIndex: 1 },
                    { el: filterDompet, withAll: true, defaultIndex: 0 },
                ];

                targets.forEach(({ el: sel, withAll, defaultIndex }) => {
                    const prev = sel.value;
                    sel.innerHTML = '';
                    if (withAll) {
                        const allOpt = document.createElement('option');
                        allOpt.value = '';
                        allOpt.textContent = 'Semua Dompet';
                        sel.appendChild(allOpt);
                    }
                    dompets.forEach((d) => {
                        const o = document.createElement('option');
                        o.value = String(d.id);
                        o.textContent = d.nama;
                        sel.appendChild(o);
                    });
                    if (prev && [...sel.options].some((o) => o.value === prev)) {
                        sel.value = prev;
                    } else if (!withAll && sel.options.length > defaultIndex) {
                        sel.selectedIndex = defaultIndex;
                    }
                });
            }

            function syncManualTipeUI() {
                const isTransfer = manualTipe.value === 'transfer';
                manualKategoriWrap.classList.toggle('hidden', isTransfer);
                manualDompetTujuanWrap.classList.toggle('hidden', !isTransfer);
                manualDompetLabel.textContent = isTransfer ? 'Dari dompet' : 'Dompet';
                manualItemLabel.textContent = isTransfer ? 'Keterangan (opsional)' : 'Item';
                manualItem.placeholder = isTransfer ? 'Misal: tarik tunai ATM' : 'Misal: makan siang';
                manualItem.required = !isTransfer;
                manualKategori.required = !isTransfer;
            }

            function syncEditTipeUI() {
                const isTransfer = editTipe.value === 'transfer';
                editKategoriWrap.classList.toggle('hidden', isTransfer);
                editDompetTujuanWrap.classList.toggle('hidden', !isTransfer);
                editDompetLabel.textContent = isTransfer ? 'Dari dompet' : 'Dompet';
                editKategori.required = !isTransfer;
            }

            manualTipe.addEventListener('change', syncManualTipeUI);
            editTipe.addEventListener('change', syncEditTipeUI);

            function wrapSelect(selectEl) {
                const w = el('span', 'select-wrap');
                w.appendChild(selectEl);
                w.insertAdjacentHTML('beforeend', ICONS.chev);
                return w;
            }

            function moneyInput(inputEl) {
                const w = el('span', 'money');
                const p = el('span', 'prefix', 'Rp');
                p.setAttribute('aria-hidden', 'true');
                w.append(p, inputEl);
                return w;
            }

            /* ---------- Helpers foto struk ---------- */

            function formatFileSize(bytes) {
                if (bytes < 1024) return `${bytes} B`;
                if (bytes < 1024 * 1024) return `${Math.round(bytes / 1024)} KB`;
                return `${(bytes / (1024 * 1024)).toFixed(1)} MB`;
            }

            function setStrukFile(file) {
                if (!file) return;
                const allowed = ['image/jpeg', 'image/png', 'image/webp'];
                if (!allowed.includes(file.type)) {
                    showAlert('Format foto struk harus JPG, PNG, atau WebP.', 'error');
                    return;
                }
                if (file.size > 5 * 1024 * 1024) {
                    showAlert('Ukuran foto struk maksimal 5 MB.', 'error');
                    return;
                }

                if (strukPreviewUrl) {
                    URL.revokeObjectURL(strukPreviewUrl);
                }

                selectedStruk = file;
                strukPreviewUrl = URL.createObjectURL(file);
                strukThumb.src = strukPreviewUrl;
                strukName.textContent = file.name || 'foto-struk.jpg';
                strukInfo.textContent = `${formatFileSize(file.size)} · siap dipindai AI (opsional: tambah catatan dompet di atas)`;
                strukPreview.classList.remove('hidden');
                strukBtn.classList.add('has-file');
                pesanInput.placeholder = 'Catatan tambahan (opsional): misal "bayar pakai Rekening Bank"';
                showAlert('');
            }

            function clearStrukFile() {
                selectedStruk = null;
                if (strukPreviewUrl) {
                    URL.revokeObjectURL(strukPreviewUrl);
                    strukPreviewUrl = null;
                }
                strukInput.value = '';
                strukThumb.removeAttribute('src');
                strukPreview.classList.add('hidden');
                strukBtn.classList.remove('has-file');
                pesanInput.placeholder = 'Contoh: ' + EXAMPLES[phIdx];
            }

            strukBtn.addEventListener('click', () => strukInput.click());
            strukInput.addEventListener('change', () => {
                if (strukInput.files && strukInput.files[0]) {
                    setStrukFile(strukInput.files[0]);
                }
            });
            strukRemoveBtn.addEventListener('click', clearStrukFile);

            document.addEventListener('paste', (e) => {
                if (aiForm.classList.contains('hidden')) return;
                const itemsClip = e.clipboardData?.items;
                if (!itemsClip) return;
                for (const item of itemsClip) {
                    if (item.type && item.type.startsWith('image/')) {
                        const blob = item.getAsFile();
                        if (blob) {
                            const ext = blob.type === 'image/png' ? 'png' : blob.type === 'image/webp' ? 'webp' : 'jpg';
                            const namedFile = new File([blob], `struk-tempel.${ext}`, { type: blob.type });
                            setStrukFile(namedFile);
                            e.preventDefault();
                            break;
                        }
                    }
                }
            });

            /* ---------- Helpers tanggal ---------- */

            function parseYmd(s) {
                const parts = String(s).split('-').map(Number);
                return new Date(Date.UTC(parts[0], parts[1] - 1, parts[2]));
            }

            function toYmd(dt) { return dt.toISOString().slice(0, 10); }

            function addDays(s, n) {
                const dt = parseYmd(s);
                dt.setUTCDate(dt.getUTCDate() + n);
                return toYmd(dt);
            }

            function diffDays(a, b) {
                return Math.round((parseYmd(b) - parseYmd(a)) / 86400000);
            }

            function shortDate(s) {
                const parts = String(s).split('-').map(Number);
                return `${parts[2]} ${MONTHS[parts[1] - 1]}`;
            }

            function isYmd(s) { return /^\d{4}-\d{2}-\d{2}$/.test(String(s)); }

            function dayLabel(ymd) {
                if (!isYmd(ymd)) return String(ymd || 'Tanpa tanggal');
                const sameYear = ymd.slice(0, 4) === String(FILTER_META.today).slice(0, 4);
                const full = shortDate(ymd) + (sameYear ? '' : ' ' + ymd.slice(0, 4));
                if (ymd === FILTER_META.today) return { main: 'Hari ini', sub: full };
                if (ymd === addDays(FILTER_META.today, -1)) return { main: 'Kemarin', sub: full };
                return { main: WEEKDAYS[parseYmd(ymd).getUTCDay()], sub: full };
            }

            /* ---------- Feedback & Undo Toast ---------- */

            function showAlert(msg, type = 'info') {
                if (!msg) {
                    alertBox.classList.add('hidden');
                    alertBox.textContent = '';
                    return;
                }
                const cls = type === 'error' ? 'alert-error' : type === 'warning' ? 'alert-warning' : 'alert-info';
                alertBox.className = 'alert ' + cls;
                alertBox.textContent = msg;
            }

            function appendAlert(msg, type) {
                if (!msg) return;
                const hasText = !alertBox.classList.contains('hidden') && alertBox.textContent;
                const rank = { info: 0, warning: 1, error: 2 };
                let cur = 'info';
                if (alertBox.classList.contains('alert-error')) cur = 'error';
                else if (alertBox.classList.contains('alert-warning')) cur = 'warning';
                showAlert(hasText ? alertBox.textContent + ' ' + msg : msg, hasText && rank[cur] > rank[type] ? cur : type);
            }

            function showToast(msg, undoAction = null) {
                toastEl.innerHTML = ICONS.check;
                toastEl.appendChild(el('span', '', msg));
                if (typeof undoAction === 'function') {
                    const btn = el('button', 'toast-undo', 'Urungkan');
                    btn.type = 'button';
                    btn.addEventListener('click', () => {
                        clearTimeout(toastTimer);
                        toastEl.classList.add('hidden');
                        undoAction();
                    });
                    toastEl.appendChild(btn);
                }
                toastEl.classList.remove('hidden');
                clearTimeout(toastTimer);
                toastTimer = setTimeout(() => toastEl.classList.add('hidden'), undoAction ? 5000 : 3000);
            }

            const addedAt = new Map();
            function markNew(rows) {
                const t = Date.now();
                (Array.isArray(rows) ? rows : [rows]).forEach((r) => { if (r && r.id !== undefined) addedAt.set(r.id, t); });
            }

            function applyServerSummary(data) {
                if (Array.isArray(data.dompetData)) {
                    dompets = data.dompetData;
                    syncDompetSelects();
                }
                if (data.saldoTotal !== undefined) {
                    saldoTotal = Number(data.saldoTotal);
                }
            }

            async function apiRequest(url, method, body = null) {
                const opts = {
                    method,
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': CSRF,
                    },
                };
                if (body instanceof FormData) {
                    opts.body = body;
                } else if (body !== null) {
                    opts.headers['Content-Type'] = 'application/json';
                    opts.body = JSON.stringify(body);
                }
                const res = await fetch(url, opts);
                let data = {};
                try { data = await res.json(); } catch (_) {}

                if (!res.ok) {
                    const firstValidation = data.errors ? Object.values(data.errors).flat()[0] : null;
                    throw new Error(firstValidation || data.message || `Request gagal (HTTP ${res.status}).`);
                }
                return data;
            }

            /* ---------- Filter ---------- */

            function matchesPeriod(item) {
                if (activePeriod === 'semua') return true;
                if (activePeriod === 'hari_ini') return item.tanggal_ymd === FILTER_META.today;
                if (activePeriod === 'minggu_ini') {
                    return item.tanggal_ymd >= FILTER_META.weekStart && item.tanggal_ymd <= FILTER_META.today;
                }
                return item.bulan_ym === FILTER_META.currentMonth;
            }

            function matchesWalletFilter(item, domp) {
                if (!domp) return true;
                return String(item.dompet_id || '') === domp || String(item.dompet_tujuan_id || '') === domp;
            }

            function getFilteredItems() {
                const kat = filterKategori.value;
                const domp = filterDompet.value;
                const q = searchInput.value.trim().toLowerCase();

                return items.filter((item) => {
                    if (!matchesPeriod(item)) return false;
                    if (kat && (item.tipe === 'transfer' || item.kategori !== kat)) return false;
                    if (!matchesWalletFilter(item, domp)) return false;
                    if (q && !String(item.item).toLowerCase().includes(q)) return false;
                    return true;
                });
            }

            function passesTextFilters(item, withCategory) {
                const kat = filterKategori.value;
                const domp = filterDompet.value;
                const q = searchInput.value.trim().toLowerCase();
                if (withCategory && kat && (item.tipe === 'transfer' || item.kategori !== kat)) return false;
                if (!matchesWalletFilter(item, domp)) return false;
                if (q && !String(item.item).toLowerCase().includes(q)) return false;
                return true;
            }

            /* ---------- Panel ringkasan & dompet ---------- */

            function previousRange() {
                const today = FILTER_META.today;
                if (activePeriod === 'hari_ini') {
                    const y = addDays(today, -1);
                    return { from: y, to: y, label: 'kemarin' };
                }
                if (activePeriod === 'minggu_ini') {
                    return { from: addDays(FILTER_META.weekStart, -7), to: addDays(today, -7), label: 'minggu lalu' };
                }
                if (activePeriod === 'bulan_ini') {
                    const ym = String(FILTER_META.currentMonth).split('-').map(Number);
                    const py = ym[1] === 1 ? ym[0] - 1 : ym[0];
                    const pm = ym[1] === 1 ? 12 : ym[1] - 1;
                    const dim = new Date(Date.UTC(py, pm, 0)).getUTCDate();
                    const day = Math.min(Number(String(today).slice(8, 10)), dim);
                    const mm = String(pm).padStart(2, '0');
                    return { from: `${py}-${mm}-01`, to: `${py}-${mm}-${String(day).padStart(2, '0')}`, label: 'bulan lalu' };
                }
                return null;
            }

            function renderCompare(curKeluar) {
                compareLine.hidden = true;
                compareLine.textContent = '';
                compareLine.className = 'compare';
                compareLine.removeAttribute('title');

                const range = previousRange();
                if (!range || !isYmd(range.from) || !isYmd(range.to)) return;

                const prevSum = items.reduce((acc, r) => {
                    if ((r.tipe || 'keluar') === 'keluar' && r.tanggal_ymd >= range.from && r.tanggal_ymd <= range.to && passesTextFilters(r, true)) {
                        return acc + Number(r.nominal || 0);
                    }
                    return acc;
                }, 0);
                if (prevSum <= 0) return;

                const pct = Math.round(((curKeluar - prevSum) / prevSum) * 100);
                if (pct === 0) {
                    compareLine.textContent = `Sama seperti ${range.label}`;
                } else {
                    compareLine.textContent = `${pct > 0 ? '▲' : '▼'} ${Math.abs(pct)}% dari ${range.label}`;
                    compareLine.classList.add(pct > 0 ? 'up' : 'down');
                }
                const span = range.from === range.to ? shortDate(range.from) : `${shortDate(range.from)} – ${shortDate(range.to)}`;
                compareLine.title = `Pembanding pengeluaran: ${span} (${formatRupiah(prevSum)})`;
                compareLine.hidden = false;
            }

            function renderCategories() {
                const scope = items.filter((i) => (i.tipe || 'keluar') === 'keluar' && matchesPeriod(i) && passesTextFilters(i, false));
                const totals = new Map();
                let all = 0;
                scope.forEach((r) => {
                    const n = Number(r.nominal || 0);
                    totals.set(r.kategori, (totals.get(r.kategori) || 0) + n);
                    all += n;
                });

                const entries = [...totals.entries()].filter((e) => e[1] > 0).sort((a, b) => b[1] - a[1]);

                catList.innerHTML = '';
                catReset.hidden = !filterKategori.value;

                if (entries.length === 0) {
                    catList.style.margin = '0';
                    catList.appendChild(el('p', 'muted-note', 'Belum ada pengeluaran di periode ini.'));
                    return;
                }
                catList.style.margin = '';

                entries.forEach((entry) => {
                    const cat = entry[0];
                    const val = entry[1];
                    const pct = all > 0 ? (val / all) * 100 : 0;
                    const active = filterKategori.value === cat;

                    const btn = el('button', 'cat-row' + (active ? ' is-active' : ''));
                    btn.type = 'button';
                    btn.setAttribute('aria-pressed', String(active));
                    btn.style.setProperty('--cat', catColor(cat));

                    const line = el('span', 'cat-line');
                    const dot = el('span', 'dot');
                    dot.setAttribute('aria-hidden', 'true');
                    line.append(
                        dot,
                        el('span', 'cat-name', formatKategori(cat)),
                        el('span', 'cat-amt num', formatRupiah(val)),
                        el('span', 'cat-pct num', pct < 1 ? '<1%' : Math.round(pct) + '%')
                    );

                    const bar = el('span', 'cat-bar');
                    const fill = el('span');
                    fill.style.width = Math.max(pct, 1) + '%';
                    bar.appendChild(fill);

                    btn.append(line, bar);
                    btn.addEventListener('click', () => {
                        if (!KATEGORI_OPTIONS.includes(cat)) return;
                        filterKategori.value = filterKategori.value === cat ? '' : cat;
                        filterKategori.dispatchEvent(new Event('change'));
                    });
                    catList.appendChild(btn);
                });
            }

            function renderSpark(filtered) {
                sparkWrap.innerHTML = '';
                sparkBlock.hidden = true;
                const keluarOnly = filtered.filter((r) => (r.tipe || 'keluar') === 'keluar');
                if (activePeriod === 'hari_ini' || keluarOnly.length === 0) return;

                const perDay = new Map();
                keluarOnly.forEach((r) => {
                    if (!isYmd(r.tanggal_ymd)) return;
                    perDay.set(r.tanggal_ymd, (perDay.get(r.tanggal_ymd) || 0) + Number(r.nominal || 0));
                });
                const keys = [...perDay.keys()].sort();
                if (keys.length === 0) return;

                let start = keys[0];
                if (activePeriod === 'minggu_ini') start = FILTER_META.weekStart;
                if (activePeriod === 'bulan_ini') start = `${FILTER_META.currentMonth}-01`;
                const end = keys[keys.length - 1] > FILTER_META.today ? keys[keys.length - 1] : FILTER_META.today;
                if (!isYmd(start) || !isYmd(end)) return;

                const n = diffDays(start, end) + 1;
                if (!(n > 1)) return;

                const step = n > 365 ? 30 : n > 62 ? 7 : 1;
                const pts = [];
                for (let i = 0; i < n; i += step) {
                    const last = Math.min(i + step, n) - 1;
                    let v = 0;
                    for (let j = i; j <= last; j++) v += perDay.get(addDays(start, j)) || 0;
                    pts.push({ from: addDays(start, i), to: addDays(start, last), v });
                }
                if (pts.length < 2) return;

                const W = 300;
                const H = 64;
                const PAD = 4;
                const max = Math.max(1, ...pts.map((p) => p.v));
                const x = (i) => (i / (pts.length - 1)) * W;
                const y = (v) => H - PAD - (v / max) * (H - PAD * 2);
                const rangeText = (p) => (p.from === p.to ? shortDate(p.from) : `${shortDate(p.from)}–${shortDate(p.to)}`);

                const line = pts.map((p, i) => `${i ? 'L' : 'M'}${x(i).toFixed(1)} ${y(p.v).toFixed(1)}`).join(' ');
                const area = `${line} L${W} ${H} L0 ${H} Z`;
                const cw = W / pts.length;
                const hits = pts.map((p, i) =>
                        `<rect x="${(i * cw).toFixed(1)}" y="0" width="${cw.toFixed(1)}" height="${H}"><title>${rangeText(p)}: ${formatRupiah(p.v)}</title></rect>`
                ).join('');

                sparkWrap.innerHTML =
                    `<svg class="spark" viewBox="0 0 ${W} ${H}" preserveAspectRatio="none" role="img" aria-label="Tren pengeluaran harian">` +
                    `<path class="area" d="${area}"/>` +
                    `<path class="line" d="${line}"/>` +
                    `<line class="base" x1="0" y1="${H}" x2="${W}" y2="${H}"/>` +
                    hits +
                    `</svg>`;

                const peak = pts.reduce((a, b) => (b.v > a.v ? b : a));
                sparkPeak.textContent = `Puncak ${formatRupiah(peak.v)} · ${rangeText(peak)}`;
                sparkFrom.textContent = shortDate(start);
                sparkTo.textContent = shortDate(end);
                sparkBlock.hidden = false;
            }

            function renderDompets() {
                dompetList.innerHTML = '';
                dompets.forEach((d) => {
                    const active = filterDompet.value === String(d.id);
                    const btn = el('button', 'wallet-row' + (active ? ' is-active' : ''));
                    btn.type = 'button';
                    btn.setAttribute('aria-pressed', String(active));

                    const dot = el('span', 'dot');
                    dot.style.background = `var(--${d.ikon_warna || 'cat-4'})`;
                    dot.setAttribute('aria-hidden', 'true');

                    const bal = el('span', 'wallet-bal num' + (Number(d.saldo) < 0 ? ' is-neg' : ''), formatRupiah(d.saldo));
                    btn.append(dot, el('span', 'wallet-name', d.nama), bal);

                    btn.addEventListener('click', () => {
                        filterDompet.value = filterDompet.value === String(d.id) ? '' : String(d.id);
                        filterDompet.dispatchEvent(new Event('change'));
                    });
                    dompetList.appendChild(btn);
                });
            }

            function renderSummary(filtered, sumKeluar, sumMasuk) {
                saldoTotalValue.textContent = formatRupiah(saldoTotal);
                saldoTotalValue.classList.toggle('is-long', saldoTotalValue.textContent.length > 13);
                periodOutLine.textContent = `Keluar: ${formatRupiah(sumKeluar)}`;
                periodInLine.textContent = `Masuk: ${formatRupiah(sumMasuk)}`;
                renderCompare(sumKeluar);
                renderCategories();
                renderSpark(filtered);
                renderDompets();
            }

            function syncFilterSelect() {
                const v = filterKategori.value;
                filterWrap.toggleAttribute('data-has-cat', Boolean(v));
                filterWrap.style.setProperty('--cat', v ? catColor(v) : 'transparent');
            }

            /* ---------- Anggaran ---------- */

            function titleCase(k) {
                const t = formatKategori(k);
                return t.charAt(0).toUpperCase() + t.slice(1);
            }

            function budgetEntries() {
                const out = [];
                anggaran.forEach((a) => {
                    const limit = Number(a.batas);
                    const idx = KATEGORI_OPTIONS.indexOf(a.kategori);
                    if (idx < 0 || !(limit > 0)) return;
                    out.push({ kategori: a.kategori, limit: limit, idx: idx });
                });
                return out;
            }

            function budgetSpent() {
                const m = new Map();
                items.forEach((r) => {
                    if ((r.tipe || 'keluar') !== 'keluar') return;
                    if (r.bulan_ym !== FILTER_META.currentMonth) return;
                    m.set(r.kategori, (m.get(r.kategori) || 0) + Number(r.nominal || 0));
                });
                return m;
            }

            function budgetLevel(spent, limit) {
                if (spent >= limit) return 2;
                if (spent * 100 >= limit * 80) return 1;
                return 0;
            }

            function budgetPct(spent, limit) {
                return Math.floor((spent * 100) / limit);
            }

            function renderBudget() {
                const cm = String(FILTER_META.currentMonth).split('-').map(Number);
                budgetTitle.textContent = `Anggaran · ${MONTHS_FULL[cm[1] - 1] || ''} ${cm[0]}`.replace(/\s+/g, ' ');

                const entries = budgetEntries();
                const spentMap = budgetSpent();
                budgetList.innerHTML = '';
                budgetOpenBtn.hidden = entries.length === 0;
                budgetTotalLine.hidden = entries.length === 0;

                if (entries.length === 0) {
                    budgetStatusLine.textContent = 'Anggaran · belum diatur';
                    budgetList.appendChild(el('p', 'muted-note', 'Belum ada batas. Atur anggaran per kategori supaya kelihatan kalau mulai boros.'));
                    const b = el('button', 'btn btn-primary', 'Atur anggaran');
                    b.type = 'button';
                    b.addEventListener('click', () => openBudgetModal(b));
                    budgetList.appendChild(b);
                    return;
                }

                const rows = entries.map((e) => {
                    const spent = spentMap.get(e.kategori) || 0;
                    return Object.assign({}, e, { spent: spent, level: budgetLevel(spent, e.limit), ratio: spent / e.limit });
                });
                rows.sort((a, b) => (b.ratio - a.ratio) || (a.idx - b.idx));

                const sumSpent = rows.reduce((acc, r) => acc + r.spent, 0);
                const sumLimit = rows.reduce((acc, r) => acc + r.limit, 0);
                budgetTotalLine.textContent = `${formatRupiah(sumSpent)} dari ${formatRupiah(sumLimit)} terpakai`;

                const nOver = rows.filter((r) => r.level === 2).length;
                const nWarn = rows.filter((r) => r.level === 1).length;
                const parts = [];
                if (nOver) parts.push(`${nOver} lewat`);
                if (nWarn) parts.push(`${nWarn} hampir habis`);
                budgetStatusLine.textContent = 'Anggaran · ' + (parts.length ? parts.join(', ') : 'semua aman');

                rows.forEach((r) => {
                    const active = filterKategori.value === r.kategori;
                    const st = r.level === 2 ? 'st-over' : r.level === 1 ? 'st-warn' : '';
                    const pct = budgetPct(r.spent, r.limit);

                    const btn = el('button', 'bud-row' + (active ? ' is-active' : ''));
                    btn.type = 'button';
                    btn.setAttribute('aria-pressed', String(active));
                    btn.style.setProperty('--cat', catColor(r.kategori));

                    const line = el('span', 'bud-line');
                    const dot = el('span', 'dot');
                    dot.setAttribute('aria-hidden', 'true');
                    line.append(
                        dot,
                        el('span', 'bud-name', formatKategori(r.kategori)),
                        el('span', 'bud-amt num', `${formatRupiah(r.spent)} / ${formatRupiah(r.limit)}`)
                    );

                    const bar = el('span', 'bud-bar ' + st);
                    bar.setAttribute('role', 'img');
                    bar.setAttribute('aria-label', `${titleCase(r.kategori)}: ${pct}% dari anggaran terpakai`);
                    const fill = el('span');
                    fill.style.width = Math.min(100, (r.spent * 100) / r.limit) + '%';
                    bar.appendChild(fill);

                    let statusText = `Sisa ${formatRupiah(r.limit - r.spent)}`;
                    if (r.level === 1) statusText = `Hampir habis · sisa ${formatRupiah(r.limit - r.spent)}`;
                    if (r.level === 2) statusText = r.spent > r.limit ? `Lewat ${formatRupiah(r.spent - r.limit)}` : 'Habis · sisa Rp 0';

                    btn.append(line, bar, el('span', 'bud-status ' + st, statusText));
                    btn.addEventListener('click', () => {
                        filterKategori.value = filterKategori.value === r.kategori ? '' : r.kategori;
                        filterKategori.dispatchEvent(new Event('change'));
                    });
                    budgetList.appendChild(btn);
                });
            }

            function notifyBudget(before) {
                const now = budgetSpent();
                const msgs = [];
                let worst = null;
                budgetEntries().forEach((e) => {
                    const prevLevel = budgetLevel(before.get(e.kategori) || 0, e.limit);
                    const spent = now.get(e.kategori) || 0;
                    const level = budgetLevel(spent, e.limit);
                    if (level <= prevLevel) return;
                    const name = titleCase(e.kategori);
                    if (level === 2) {
                        msgs.push(spent > e.limit
                                ? `Anggaran ${name} terlewat ${formatRupiah(spent - e.limit)}.`
                                : `Anggaran ${name} sudah habis terpakai.`);
                        worst = 'error';
                    } else {
                        msgs.push(`Anggaran ${name} sudah ${budgetPct(spent, e.limit)}% terpakai. Sisa ${formatRupiah(e.limit - spent)}.`);
                        if (worst !== 'error') worst = 'warning';
                    }
                });
                if (msgs.length) appendAlert(msgs.join(' '), worst);
            }

            /* ---------- Tabel ---------- */

            function sizeSelect(sel) {
                if (window.CSS && CSS.supports && CSS.supports('field-sizing', 'content')) return;
                const opt = sel.options[sel.selectedIndex];
                const len = opt ? opt.textContent.length : 6;
                sel.style.width = `calc(${len}ch + 48px)`;
            }

            function buildKatChip(row) {
                if ((row.tipe || 'keluar') === 'transfer') {
                    return el('span', 'transfer-pill', 'Transfer');
                }

                const wrap = el('span', 'kat-chip');
                wrap.style.setProperty('--cat', catColor(row.kategori));
                const dot = el('span', 'dot');
                dot.setAttribute('aria-hidden', 'true');

                const katSel = document.createElement('select');
                katSel.className = 'kat-select';
                katSel.setAttribute('aria-label', `Kategori ${row.item}`);
                populateKategoriSelect(katSel, row.kategori);
                sizeSelect(katSel);
                katSel.addEventListener('change', async () => {
                    const prev = row.kategori;
                    const next = katSel.value;
                    katSel.disabled = true;
                    try {
                        const data = await apiRequest(`/pengeluaran/${row.id}`, 'PATCH', { kategori: next });
                        Object.assign(row, data.diperbarui);
                        applyServerSummary(data);
                        renderTable();
                        showToast('Kategori diperbarui');
                    } catch (err) {
                        katSel.value = prev;
                        sizeSelect(katSel);
                        showAlert(err.message, 'error');
                    } finally {
                        katSel.disabled = false;
                    }
                });

                wrap.append(dot, katSel);
                wrap.insertAdjacentHTML('beforeend', ICONS.chev);
                return wrap;
            }

            function buildRow(row) {
                const tr = el('tr', 'row');
                const tipe = row.tipe || 'keluar';
                const isMasuk = tipe === 'masuk';
                const isTransfer = tipe === 'transfer';

                const age = Date.now() - (addedAt.get(row.id) || 0);
                if (addedAt.has(row.id) && age < 2200) {
                    tr.classList.add('is-new');
                    tr.style.setProperty('--delay', `-${age}ms`);
                }

                const tdItem = el('td', 'c-item');
                tdItem.title = row.item;
                tdItem.appendChild(document.createTextNode(row.item));
                if (isTransfer && row.dompet_nama && row.dompet_tujuan_nama) {
                    tdItem.appendChild(el('span', 'item-wallet', `${row.dompet_nama} → ${row.dompet_tujuan_nama}`));
                } else if (row.dompet_nama) {
                    tdItem.appendChild(el('span', 'item-wallet', row.dompet_nama));
                }
                tr.appendChild(tdItem);

                const tdKat = el('td', 'c-kat');
                tdKat.appendChild(buildKatChip(row));
                tr.appendChild(tdKat);

                tr.appendChild(el('td', 'c-waktu', row.waktu));

                const prefix = isMasuk ? '+ ' : isTransfer ? '⇄ ' : '';
                const nomCls = 'num c-nom' + (isMasuk ? ' is-masuk' : isTransfer ? ' is-transfer' : '');
                tr.appendChild(el('td', nomCls, prefix + formatRupiah(row.nominal)));

                const tdAct = el('td', 'c-act');
                const actions = el('div', 'row-actions');

                const btnEdit = el('button', 'icon-btn edit');
                btnEdit.type = 'button';
                btnEdit.title = 'Edit';
                btnEdit.setAttribute('aria-label', `Edit ${row.item}`);
                btnEdit.innerHTML = ICONS.edit;
                btnEdit.addEventListener('click', () => openEditModal(row));

                const btnDel = el('button', 'icon-btn delete');
                btnDel.type = 'button';
                btnDel.title = 'Hapus';
                btnDel.setAttribute('aria-label', `Hapus ${row.item}`);
                btnDel.innerHTML = ICONS.trash;
                btnDel.addEventListener('click', () => handleDelete(row, btnDel));

                actions.append(btnEdit, btnDel);
                tdAct.appendChild(actions);
                tr.appendChild(tdAct);
                return tr;
            }

            function buildGroupHeader(ymd, rows) {
                const subtotalKeluar = rows.reduce((acc, r) => (r.tipe || 'keluar') === 'keluar' ? acc + Number(r.nominal || 0) : acc, 0);
                const tr = el('tr', 'group-row');
                const td = el('td');
                td.colSpan = 5;
                const inner = el('div', 'group-inner');

                const label = el('span', 'group-label');
                const dl = dayLabel(ymd);
                if (typeof dl === 'string') {
                    label.textContent = dl;
                } else {
                    label.textContent = dl.main;
                    label.appendChild(el('span', 'sub', dl.sub));
                }

                inner.append(label, el('span', 'group-sum', `Keluar ${formatRupiah(subtotalKeluar)}`));
                td.appendChild(inner);
                tr.appendChild(td);
                return tr;
            }

            function buildEmptyRow() {
                const tr = el('tr', 'state-row');
                const td = el('td');
                td.colSpan = 5;
                const box = el('div', 'state');
                box.append(
                    el('p', 'state-title', 'Belum ada transaksi'),
                    el('p', 'state-sub', 'Coba tulis salah satu ini di kolom atas atau unggah foto struk:')
                );

                const list = el('div', 'examples');
                EXAMPLES.forEach((text) => {
                    const b = el('button', 'example', text);
                    b.type = 'button';
                    b.addEventListener('click', () => {
                        const aiTab = document.querySelector('[data-tab="ai"]');
                        if (aiTab) aiTab.click();
                        pesanInput.value = text;
                        pesanInput.focus();
                        window.scrollTo({ top: 0, behavior: 'smooth' });
                    });
                    list.appendChild(b);
                });

                box.appendChild(list);
                td.appendChild(box);
                tr.appendChild(td);
                return tr;
            }

            function buildNoResultRow() {
                const tr = el('tr', 'state-row');
                const td = el('td');
                td.colSpan = 5;
                const box = el('div', 'state');
                box.append(
                    el('p', 'state-title', 'Tidak ada transaksi yang cocok'),
                    el('p', 'state-sub', 'Coba ganti periode, kategori, dompet, atau kata kunci.')
                );

                const btn = el('button', 'btn btn-secondary', 'Reset filter');
                btn.type = 'button';
                btn.addEventListener('click', () => {
                    activePeriod = 'semua';
                    filterKategori.value = '';
                    filterDompet.value = '';
                    searchInput.value = '';
                    syncPeriodButtons();
                    renderTable();
                });

                box.appendChild(btn);
                td.appendChild(box);
                tr.appendChild(td);
                return tr;
            }

            function renderTable() {
                const filtered = getFilteredItems();
                const sumKeluar = filtered.reduce((acc, row) => (row.tipe || 'keluar') === 'keluar' ? acc + Number(row.nominal || 0) : acc, 0);
                const sumMasuk = filtered.reduce((acc, row) => (row.tipe || 'keluar') === 'masuk' ? acc + Number(row.nominal || 0) : acc, 0);

                totalLabel.textContent = PERIOD_LABELS[activePeriod];
                totalCount.textContent = `· ${filtered.length} transaksi`;

                const inPeriod = items.filter(matchesPeriod).length;
                resultCount.textContent = filtered.length === inPeriod
                    ? `${filtered.length} transaksi`
                    : `${filtered.length} dari ${inPeriod} transaksi`;

                syncFilterSelect();
                renderSummary(filtered, sumKeluar, sumMasuk);
                renderBudget();

                historyBody.innerHTML = '';

                if (filtered.length === 0) {
                    historyBody.appendChild(items.length === 0 ? buildEmptyRow() : buildNoResultRow());
                    return;
                }

                if (activePeriod === 'hari_ini') {
                    filtered.forEach((row) => historyBody.appendChild(buildRow(row)));
                    return;
                }

                const groups = new Map();
                filtered.forEach((row) => {
                    const k = row.tanggal_ymd || '';
                    if (!groups.has(k)) groups.set(k, []);
                    groups.get(k).push(row);
                });

                [...groups.keys()].sort().reverse().forEach((k) => {
                    const rows = groups.get(k);
                    historyBody.appendChild(buildGroupHeader(k, rows));
                    rows.forEach((row) => historyBody.appendChild(buildRow(row)));
                });
            }

            /* ---------- Konfirmasi nominal ---------- */

            function renderConfirmBox() {
                confirmList.innerHTML = '';
                if (pendingConfirmations.length === 0) {
                    confirmBox.classList.add('hidden');
                    return;
                }
                confirmBox.classList.remove('hidden');

                pendingConfirmations.forEach((entry, idx) => {
                    const row = el('div', 'confirm-item');

                    const name = el('div', 'confirm-item-name', entry.item);
                    name.title = entry.item;

                    const nomInput = document.createElement('input');
                    nomInput.type = 'number';
                    nomInput.min = '1';
                    nomInput.max = '50000000';
                    nomInput.placeholder = 'Nominal';
                    nomInput.setAttribute('aria-label', `Nominal ${entry.item}`);

                    const katSel = document.createElement('select');
                    katSel.setAttribute('aria-label', `Kategori ${entry.item}`);
                    populateKategoriSelect(katSel, entry.kategori);

                    const dompSel = document.createElement('select');
                    dompSel.setAttribute('aria-label', `Dompet ${entry.item}`);
                    dompets.forEach((d) => {
                        const o = document.createElement('option');
                        o.value = String(d.id);
                        o.textContent = d.nama;
                        if (Number(entry.dompet_id) === Number(d.id)) o.selected = true;
                        dompSel.appendChild(o);
                    });

                    const saveBtn = el('button', 'btn btn-primary', 'Simpan');
                    saveBtn.type = 'button';
                    saveBtn.addEventListener('click', async () => {
                        const nominalVal = parseInt(nomInput.value, 10);
                        if (!nominalVal || nominalVal < 1) {
                            showAlert(`Masukkan nominal yang valid untuk "${entry.item}".`, 'error');
                            nomInput.focus();
                            return;
                        }
                        saveBtn.disabled = true;
                        try {
                            const data = await apiRequest('/pengeluaran/manual', 'POST', {
                                tipe: entry.tipe || 'keluar',
                                item: entry.item,
                                nominal: nominalVal,
                                kategori: katSel.value,
                                dompet_id: dompSel.value ? Number(dompSel.value) : null,
                                dompet_tujuan_id: entry.dompet_tujuan_id ? Number(entry.dompet_tujuan_id) : null,
                                tanggal: entry.tanggal || FILTER_META.today,
                            });
                            const budgetBefore = budgetSpent();
                            items.unshift(data.disimpan);
                            markNew(data.disimpan);
                            applyServerSummary(data);
                            pendingConfirmations.splice(idx, 1);
                            showAlert('');
                            notifyBudget(budgetBefore);
                            renderConfirmBox();
                            renderTable();
                            showToast(`"${data.disimpan.item}" disimpan`);
                        } catch (err) {
                            showAlert(err.message, 'error');
                        } finally {
                            saveBtn.disabled = false;
                        }
                    });

                    row.append(name, moneyInput(nomInput), wrapSelect(katSel), wrapSelect(dompSel), saveBtn);
                    confirmList.appendChild(row);
                });
            }

            /* ---------- Tab AI / Manual / Tanya AI ---------- */

            document.querySelectorAll('[data-tab]').forEach((btn) => {
                btn.addEventListener('click', () => {
                    const tab = btn.dataset.tab;
                    document.querySelectorAll('[data-tab]').forEach((b) => {
                        b.classList.toggle('active', b === btn);
                        b.setAttribute('aria-pressed', String(b === btn));
                    });
                    aiForm.classList.toggle('hidden', tab !== 'ai');
                    manualForm.classList.toggle('hidden', tab !== 'manual');
                    tanyaWrap.classList.toggle('hidden', tab !== 'tanya');
                    composerHelper.textContent = TAB_HELPERS[tab] || '';

                    if (tab !== 'ai') {
                        strukPreview.classList.add('hidden');
                    } else if (selectedStruk) {
                        strukPreview.classList.remove('hidden');
                    }

                    if (tab === 'tanya') {
                        tanyaInput.focus();
                    }
                    showAlert('');
                });
            });

            /* ---------- Periode & Filter ---------- */

            function syncPeriodButtons() {
                document.querySelectorAll('[data-period]').forEach((b) => {
                    const on = b.dataset.period === activePeriod;
                    b.classList.toggle('active', on);
                    b.setAttribute('aria-pressed', String(on));
                });
            }

            document.querySelectorAll('[data-period]').forEach((btn) => {
                btn.addEventListener('click', () => {
                    activePeriod = btn.dataset.period;
                    syncPeriodButtons();
                    renderTable();
                });
            });

            filterKategori.addEventListener('change', renderTable);
            filterDompet.addEventListener('change', renderTable);
            searchInput.addEventListener('input', renderTable);

            catReset.addEventListener('click', () => {
                filterKategori.value = '';
                filterKategori.dispatchEvent(new Event('change'));
            });
            function buildExportQuery() {
                const params = new URLSearchParams();
                params.set('periode', activePeriod);
                if (filterKategori.value) params.set('kategori', filterKategori.value);
                if (filterDompet.value) params.set('dompet', filterDompet.value);
                const q = searchInput.value.trim();
                if (q) params.set('q', q);
                return params.toString();
            }

            document.getElementById('exportCsvBtn').addEventListener('click', () => {
                window.location.href = `/pengeluaran/ekspor-csv?${buildExportQuery()}`;
            });

            document.getElementById('exportPrintBtn').addEventListener('click', () => {
                window.open(`/pengeluaran/laporan?${buildExportQuery()}`, '_blank', 'noopener');
            });
            /* ---------- Submit AI & Scan Struk ---------- */

            aiForm.addEventListener('submit', async (e) => {
                e.preventDefault();
                const pesan = pesanInput.value.trim();
                if (!pesan && !selectedStruk) {
                    pesanInput.focus();
                    return;
                }

                const isScanning = Boolean(selectedStruk);
                aiSubmitBtn.disabled = true;
                strukBtn.disabled = true;
                aiSubmitBtn.textContent = isScanning ? 'Membaca struk…' : 'Memproses…';
                showAlert('');

                try {
                    let payload;
                    if (isScanning) {
                        const fd = new FormData();
                        if (pesan) fd.append('pesan', pesan);
                        fd.append('struk', selectedStruk);
                        payload = fd;
                    } else {
                        payload = { pesan };
                    }

                    const data = await apiRequest('/pengeluaran/chat', 'POST', payload);
                    const budgetBefore = budgetSpent();
                    if (Array.isArray(data.disimpan) && data.disimpan.length > 0) {
                        [...data.disimpan].reverse().forEach((row) => items.unshift(row));
                        markNew(data.disimpan);
                        showToast(`${data.disimpan.length} transaksi ditambahkan`);
                    }
                    if (Array.isArray(data.perlu_konfirmasi) && data.perlu_konfirmasi.length > 0) {
                        pendingConfirmations = [...data.perlu_konfirmasi, ...pendingConfirmations];
                        renderConfirmBox();
                    }
                    if (data.catatan) {
                        showAlert(data.catatan, 'info');
                    }
                    applyServerSummary(data);
                    notifyBudget(budgetBefore);
                    pesanInput.value = '';
                    if (isScanning) clearStrukFile();
                    renderTable();
                } catch (err) {
                    showAlert(err.message, 'error');
                } finally {
                    aiSubmitBtn.disabled = false;
                    strukBtn.disabled = false;
                    aiSubmitBtn.textContent = 'Kirim';
                }
            });

            /* ---------- Submit Tanya AI (AI Insight) ---------- */

            async function submitPertanyaan(pertanyaan) {
                const q = String(pertanyaan || '').trim();
                if (!q) {
                    tanyaInput.focus();
                    return;
                }

                tanyaSubmitBtn.disabled = true;
                tanyaSubmitBtn.textContent = 'Menganalisis…';
                showAlert('');

                try {
                    const data = await apiRequest('/pengeluaran/tanya', 'POST', { pertanyaan: q });
                    renderInsightText(data.jawaban || 'Tidak ada jawaban dari AI.');
                } catch (err) {
                    showAlert(err.message, 'error');
                } finally {
                    tanyaSubmitBtn.disabled = false;
                    tanyaSubmitBtn.textContent = 'Tanya';
                }
            }

            tanyaForm.addEventListener('submit', (e) => {
                e.preventDefault();
                submitPertanyaan(tanyaInput.value);
            });

            document.querySelectorAll('[data-q]').forEach((chip) => {
                chip.addEventListener('click', () => {
                    const q = chip.dataset.q || '';
                    tanyaInput.value = q;
                    submitPertanyaan(q);
                });
            });

            insightClearBtn.addEventListener('click', () => {
                insightCard.classList.add('hidden');
                insightBody.innerHTML = '';
            });

            /* ---------- Submit manual ---------- */

            manualForm.addEventListener('submit', async (e) => {
                e.preventDefault();
                const tipeVal = manualTipe.value;
                const isTransfer = tipeVal === 'transfer';
                const itemVal = manualItem.value.trim();
                const nominalVal = parseInt(manualNominal.value, 10);
                if ((!isTransfer && !itemVal) || !nominalVal || nominalVal < 1) return;

                manualSubmitBtn.disabled = true;
                manualSubmitBtn.textContent = 'Menyimpan…';
                showAlert('');

                try {
                    const data = await apiRequest('/pengeluaran/manual', 'POST', {
                        tipe: tipeVal,
                        item: itemVal || null,
                        nominal: nominalVal,
                        kategori: isTransfer ? 'lainnya' : manualKategori.value,
                        dompet_id: manualDompet.value ? Number(manualDompet.value) : null,
                        dompet_tujuan_id: isTransfer && manualDompetTujuan.value ? Number(manualDompetTujuan.value) : null,
                        tanggal: manualTanggal.value || FILTER_META.today,
                    });
                    const budgetBefore = budgetSpent();
                    items.unshift(data.disimpan);
                    markNew(data.disimpan);
                    applyServerSummary(data);
                    notifyBudget(budgetBefore);
                    manualItem.value = '';
                    manualNominal.value = '';
                    renderTable();
                    showToast(`"${data.disimpan.item}" ditambahkan`);
                } catch (err) {
                    showAlert(err.message, 'error');
                } finally {
                    manualSubmitBtn.disabled = false;
                    manualSubmitBtn.textContent = 'Simpan';
                }
            });

            /* ---------- Modal edit ---------- */

            function openEditModal(row) {
                editingId = row.id;
                editTipe.value = row.tipe || 'keluar';
                editTanggal.value = row.tanggal_ymd || FILTER_META.today;
                editItem.value = row.item;
                editNominal.value = row.nominal;
                editKategori.value = row.kategori;
                editDompet.value = row.dompet_id ? String(row.dompet_id) : '';
                if (row.dompet_tujuan_id) {
                    editDompetTujuan.value = String(row.dompet_tujuan_id);
                }
                syncEditTipeUI();
                editError.classList.add('hidden');
                editModal.classList.remove('hidden');
                editItem.focus();
            }

            function closeEditModal() {
                editingId = null;
                editModal.classList.add('hidden');
            }

            editCancelBtn.addEventListener('click', closeEditModal);
            editModal.addEventListener('click', (e) => {
                if (e.target === editModal) closeEditModal();
            });

            editForm.addEventListener('submit', async (e) => {
                e.preventDefault();
                if (editingId === null) return;

                const tipeVal = editTipe.value;
                const isTransfer = tipeVal === 'transfer';

                editSaveBtn.disabled = true;
                editError.classList.add('hidden');

                try {
                    const data = await apiRequest(`/pengeluaran/${editingId}`, 'PATCH', {
                        tipe: tipeVal,
                        tanggal: editTanggal.value,
                        item: editItem.value.trim(),
                        nominal: parseInt(editNominal.value, 10),
                        kategori: isTransfer ? 'lainnya' : editKategori.value,
                        dompet_id: editDompet.value ? Number(editDompet.value) : null,
                        dompet_tujuan_id: isTransfer && editDompetTujuan.value ? Number(editDompetTujuan.value) : null,
                    });
                    const idx = items.findIndex((i) => i.id === editingId);
                    if (idx !== -1) items[idx] = data.diperbarui;
                    applyServerSummary(data);
                    closeEditModal();
                    renderTable();
                    showToast('Perubahan disimpan');
                } catch (err) {
                    editError.textContent = err.message;
                    editError.classList.remove('hidden');
                } finally {
                    editSaveBtn.disabled = false;
                }
            });

            /* ---------- Soft Delete + Undo ---------- */

            async function handleDelete(row, btn) {
                btn.disabled = true;
                try {
                    const data = await apiRequest(`/pengeluaran/${row.id}`, 'DELETE');
                    items = items.filter((i) => i.id !== row.id);
                    applyServerSummary(data);
                    renderTable();

                    showToast(`"${row.item}" dihapus`, async () => {
                        try {
                            const restored = await apiRequest(`/pengeluaran/${row.id}/restore`, 'POST');
                            items.unshift(restored.dipulihkan);
                            markNew(restored.dipulihkan);
                            applyServerSummary(restored);
                            renderTable();
                            showToast(`"${restored.dipulihkan.item}" dipulihkan`);
                        } catch (err) {
                            showAlert(err.message, 'error');
                        }
                    });
                } catch (err) {
                    showAlert(err.message, 'error');
                    btn.disabled = false;
                }
            }

            /* ---------- Modal anggaran ---------- */

            let budgetTrigger = null;

            function openBudgetModal(trigger) {
                budgetTrigger = trigger || null;
                budgetFields.innerHTML = '';
                const current = new Map();
                anggaran.forEach((a) => current.set(a.kategori, Number(a.batas)));

                KATEGORI_OPTIONS.forEach((cat, i) => {
                    const row = el('div', 'bud-field');
                    const label = el('label');
                    label.htmlFor = `budgetInput${i}`;
                    const dot = el('span', 'dot');
                    dot.style.setProperty('--cat', catColor(cat));
                    dot.setAttribute('aria-hidden', 'true');
                    label.append(dot, el('span', '', formatKategori(cat)));

                    const input = document.createElement('input');
                    input.type = 'number';
                    input.id = `budgetInput${i}`;
                    input.min = '1';
                    input.max = '1000000000';
                    input.step = '1';
                    input.placeholder = 'Tanpa batas';
                    input.dataset.kategori = cat;
                    if (current.get(cat) > 0) input.value = current.get(cat);

                    row.append(label, moneyInput(input));
                    budgetFields.appendChild(row);
                });

                budgetError.classList.add('hidden');
                budgetModal.classList.remove('hidden');
                const first = budgetFields.querySelector('input');
                if (first) first.focus();
            }

            function closeBudgetModal() {
                budgetModal.classList.add('hidden');
                const back = budgetTrigger && document.body.contains(budgetTrigger)
                    ? budgetTrigger
                    : (!budgetOpenBtn.hidden ? budgetOpenBtn : null);
                if (back) back.focus();
                budgetTrigger = null;
            }

            budgetOpenBtn.addEventListener('click', () => openBudgetModal(budgetOpenBtn));
            budgetCancelBtn.addEventListener('click', closeBudgetModal);
            budgetModal.addEventListener('click', (e) => {
                if (e.target === budgetModal) closeBudgetModal();
            });

            budgetForm.addEventListener('submit', async (e) => {
                e.preventDefault();
                const payload = [];
                const inputs = [...budgetFields.querySelectorAll('input')];

                for (const input of inputs) {
                    const raw = input.value.trim();
                    if (raw === '') {
                        payload.push({ kategori: input.dataset.kategori, batas: null });
                        continue;
                    }
                    const n = Number(raw);
                    if (!Number.isInteger(n) || n < 1 || n > 1000000000) {
                        budgetError.textContent = `Batas ${formatKategori(input.dataset.kategori)} harus bilangan bulat antara Rp 1 dan Rp 1.000.000.000.`;
                        budgetError.classList.remove('hidden');
                        input.focus();
                        return;
                    }
                    payload.push({ kategori: input.dataset.kategori, batas: n });
                }

                budgetSaveBtn.disabled = true;
                budgetSaveBtn.textContent = 'Menyimpan…';
                budgetError.classList.add('hidden');

                try {
                    const data = await apiRequest('/anggaran', 'PUT', { anggaran: payload });
                    anggaran = Array.isArray(data.diperbarui) ? data.diperbarui : [];
                    closeBudgetModal();
                    renderTable();
                    showToast('Anggaran disimpan');
                } catch (err) {
                    budgetError.textContent = err.message;
                    budgetError.classList.remove('hidden');
                } finally {
                    budgetSaveBtn.disabled = false;
                    budgetSaveBtn.textContent = 'Simpan anggaran';
                }
            });

            /* ---------- Modal kelola dompet ---------- */

            function renderDompetManageList() {
                dompetManageList.innerHTML = '';
                dompets.forEach((d) => {
                    const row = el('div', 'wallet-manage-item');
                    const nameInput = document.createElement('input');
                    nameInput.type = 'text';
                    nameInput.value = d.nama;
                    nameInput.maxLength = 60;

                    const saldoInput = document.createElement('input');
                    saldoInput.type = 'number';
                    saldoInput.value = d.saldo_awal;

                    const saveBtn = el('button', 'btn btn-secondary btn-sm', 'Simpan');
                    saveBtn.type = 'button';
                    saveBtn.addEventListener('click', async () => {
                        saveBtn.disabled = true;
                        dompetError.classList.add('hidden');
                        try {
                            const data = await apiRequest(`/dompet/${d.id}`, 'PATCH', {
                                nama: nameInput.value.trim(),
                                saldo_awal: parseInt(saldoInput.value || '0', 10),
                            });
                            dompets = data.dompetData;
                            saldoTotal = dompets.reduce((acc, w) => acc + Number(w.saldo || 0), 0);
                            syncDompetSelects();
                            renderDompetManageList();
                            renderTable();
                            showToast('Dompet diperbarui');
                        } catch (err) {
                            dompetError.textContent = err.message;
                            dompetError.classList.remove('hidden');
                        } finally {
                            saveBtn.disabled = false;
                        }
                    });

                    row.append(nameInput, moneyInput(saldoInput), saveBtn);
                    dompetManageList.appendChild(row);
                });
            }

            function openDompetModal() {
                dompetError.classList.add('hidden');
                renderDompetManageList();
                dompetModal.classList.remove('hidden');
                dompetNewNama.focus();
            }

            function closeDompetModal() {
                dompetModal.classList.add('hidden');
            }

            dompetOpenBtn.addEventListener('click', openDompetModal);
            dompetCloseBtn.addEventListener('click', closeDompetModal);
            dompetModal.addEventListener('click', (e) => {
                if (e.target === dompetModal) closeDompetModal();
            });

            dompetAddForm.addEventListener('submit', async (e) => {
                e.preventDefault();
                const nama = dompetNewNama.value.trim();
                if (!nama) return;

                dompetAddBtn.disabled = true;
                dompetError.classList.add('hidden');

                try {
                    const data = await apiRequest('/dompet', 'POST', {
                        nama,
                        saldo_awal: parseInt(dompetNewSaldo.value || '0', 10),
                    });
                    dompets = data.dompetData;
                    saldoTotal = dompets.reduce((acc, w) => acc + Number(w.saldo || 0), 0);
                    syncDompetSelects();
                    dompetNewNama.value = '';
                    dompetNewSaldo.value = '0';
                    renderDompetManageList();
                    renderTable();
                    showToast(`Dompet "${nama}" ditambahkan`);
                } catch (err) {
                    dompetError.textContent = err.message;
                    dompetError.classList.remove('hidden');
                } finally {
                    dompetAddBtn.disabled = false;
                }
            });

            document.addEventListener('keydown', (e) => {
                if (e.key !== 'Escape') return;
                if (!editModal.classList.contains('hidden')) closeEditModal();
                if (!budgetModal.classList.contains('hidden')) closeBudgetModal();
                if (!dompetModal.classList.contains('hidden')) closeDompetModal();
            });

            /* ---------- Panel rincian responsive ---------- */

            const desktopMq = window.matchMedia('(min-width: 900px)');
            function syncDetails() { sumDetails.open = desktopMq.matches; budgetDetails.open = desktopMq.matches; }
            syncDetails();
            if (desktopMq.addEventListener) desktopMq.addEventListener('change', syncDetails);

            /* ---------- Placeholder bergantian ---------- */

            let phIdx = 0;
            setInterval(() => {
                if (document.activeElement === pesanInput || pesanInput.value || selectedStruk) return;
                phIdx = (phIdx + 1) % EXAMPLES.length;
                pesanInput.placeholder = 'Contoh: ' + EXAMPLES[phIdx];
            }, 5000);

            /* ---------- Init ---------- */
            const rutinForm = document.getElementById('rutinForm');
            const rutinList = document.getElementById('rutinList');
            const csrfTokenRutin = document.querySelector('meta[name="csrf-token"]')?.content || '';

            document.getElementById('toggleRutinFormBtn')?.addEventListener('click', () => {
                rutinForm.style.display = rutinForm.style.display === 'none' ? 'grid' : 'none';
            });

            function renderRutinList(items) {
                if (!items || items.length === 0) {
                    rutinList.innerHTML = '<div class="rutin-meta">Belum ada jadwal rutin. Klik "+ Jadwal Baru" untuk menambahkan.</div>';
                    return;
                }
                rutinList.innerHTML = items.map(r => {
                    const tanda = r.tipe === 'masuk' ? '+' : '-';
                    const nom = Number(r.nominal).toLocaleString('id-ID');
                    const statusText = r.aktif ? `Berikutnya: ${r.tanggal_label}` : 'Dijeda';
                    return `
                <div class="rutin-item ${r.aktif ? '' : 'paused'}">
                    <div>
                        <strong>${r.item}</strong> · <span>${tanda}Rp ${nom}</span>
                        <div class="rutin-meta">${r.frekuensi.toUpperCase()} · ${r.dompet_nama} · ${r.kategori.replace('_', ' ')} · ${statusText}</div>
                    </div>
                    <div class="rutin-right">
                        <button type="button" class="btn btn-secondary btn-sm" onclick="toggleRutin(${r.id})">${r.aktif ? 'Jeda' : 'Aktifkan'}</button>
                        <button type="button" class="btn btn-secondary btn-sm" onclick="hapusRutin(${r.id})">Hapus</button>
                    </div>
                </div>
            `;
                }).join('');
            }

            async function loadRutin() {
                if (!rutinList) return;
                const res = await fetch('/transaksi-rutin', { headers: { 'Accept': 'application/json' } });
                if (res.ok) {
                    const data = await res.json();
                    renderRutinList(data.rutin);
                }
            }

            rutinForm?.addEventListener('submit', async (e) => {
                e.preventDefault();
                const fd = new FormData(rutinForm);
                const payload = Object.fromEntries(fd.entries());
                const res = await fetch('/transaksi-rutin', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfTokenRutin,
                    },
                    body: JSON.stringify(payload),
                });
                if (res.ok) {
                    const data = await res.json();
                    rutinForm.reset();
                    rutinForm.style.display = 'none';
                    if (data.autoGenerated > 0) {
                        window.location.reload();
                        return;
                    }
                    renderRutinList(data.rutin);
                }
            });

            window.toggleRutin = async function (id) {
                const res = await fetch(`/transaksi-rutin/${id}/toggle`, {
                    method: 'PATCH',
                    headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': csrfTokenRutin },
                });
                if (res.ok) {
                    const data = await res.json();
                    if (data.autoGenerated > 0) {
                        window.location.reload();
                        return;
                    }
                    renderRutinList(data.rutin);
                }
            };

            window.hapusRutin = async function (id) {
                const res = await fetch(`/transaksi-rutin/${id}`, {
                    method: 'DELETE',
                    headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': csrfTokenRutin },
                });
                if (res.ok) {
                    const data = await res.json();
                    renderRutinList(data.rutin);
                }
            };

            loadRutin();

            populateKategoriSelect(manualKategori);
            populateKategoriSelect(editKategori);
            populateKategoriSelect(filterKategori, '', true);
            syncDompetSelects();
            syncManualTipeUI();
            renderTable();
        })();
    </script>
</body>
</html>