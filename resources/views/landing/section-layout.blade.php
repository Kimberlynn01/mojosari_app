<!DOCTYPE html>
<html lang="id" data-theme="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#071914">
    <title>Website Resmi Padukuhan Mojosari</title>
    <script>
        const savedTheme = localStorage.getItem("mojosari-theme");
        if (savedTheme === "light" || savedTheme === "dark") {
            document.documentElement.dataset.theme = savedTheme;
        } else if (window.matchMedia && window.matchMedia("(prefers-color-scheme: light)").matches) {
            document.documentElement.dataset.theme = "light";
        }
    </script>
    @vite('resources/css/app.css')
    <style>
        :root {
            color-scheme: dark;
            --page: #071914;
            --surface: #0c211a;
            --surface-raised: #10291f;
            --border: rgb(255 255 255 / 9%);
            --line: var(--border);
            --text: #f3f5ef;
            --muted: #a4b4aa;
            --green: #28c784;
            --lime: #d7ed64;
        }

        :root[data-theme="light"] {
            color-scheme: light;
            --page: #f5f8f4;
            --surface: #ffffff;
            --surface-raised: #e8f0e9;
            --border: rgb(25 55 37 / 13%);
            --line: var(--border);
            --text: #192b20;
            --muted: #627268;
            --green: #13784f;
            --lime: #d7ed64;
        }

        * {
            box-sizing: border-box;
        }

        html {
            min-width: 320px;
            scroll-behavior: smooth;
        }

        body {
            min-width: 320px;
            margin: 0;
            background:
                radial-gradient(ellipse at 82% 0, rgb(55 126 80 / 15%), transparent 34rem),
                var(--page);
            color: var(--text);
            font-family: Outfit, sans-serif;
            -webkit-font-smoothing: antialiased;
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        .site-shell {
            width: min(1120px, calc(100% - 48px));
            margin-inline: auto;
        }

        .portal-shell {
            width: min(1180px, calc(100% - 48px));
            margin-inline: auto;
        }

        .portal-header {
            position: fixed;
            z-index: 5;
            inset: 0 0 auto;
            background: rgb(7 25 20 / 78%);
            backdrop-filter: blur(14px);
        }

        .portal-topbar {
            border-bottom: 1px solid rgb(255 255 255 / 7%);
            background: rgb(0 0 0 / 12%);
        }

        .portal-topbar-inner {
            display: flex;
            min-height: 31px;
            align-items: center;
            justify-content: space-between;
            gap: 18px;
            color: #a7b8ad;
            font-size: 10px;
            letter-spacing: .04em;
        }

        .portal-topbar-label {
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .portal-topbar-dot {
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: var(--green);
            box-shadow: 0 0 0 4px rgb(40 199 132 / 12%);
        }

        .portal-nav {
            display: flex;
            min-height: 76px;
            align-items: center;
            justify-content: space-between;
            border-bottom: 1px solid rgb(255 255 255 / 14%);
        }

        .portal-brand {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            color: #f3f5ef;
            font-size: 19px;
            font-weight: 700;
            letter-spacing: -.03em;
        }

        .portal-brand-mark {
            display: grid;
            width: 43px;
            height: 43px;
            place-items: center;
            border: 1px solid rgb(40 199 132 / 50%);
            border-radius: 50%;
            background: rgb(40 199 132 / 10%);
            color: var(--green);
        }

        .portal-brand-mark svg {
            width: 23px;
            height: 23px;
        }

        .portal-brand small {
            display: block;
            margin-top: 2px;
            color: #a8b7ad;
            font-size: 10px;
            font-weight: 500;
            letter-spacing: .11em;
        }

        .portal-links {
            display: flex;
            align-items: center;
            gap: 27px;
            color: #d2dcd5;
            font-size: 13px;
            font-weight: 500;
        }

        .portal-links a:not(.portal-admin) {
            border: 1px solid transparent;
            border-radius: 9px;
            transition: color .2s ease, background .2s ease, border-color .2s ease, transform .2s ease;
        }

        .portal-links a:not(.portal-admin):hover,
        .portal-links a:not(.portal-admin):focus-visible,
        .portal-links a[aria-current="page"] {
            transform: translateY(-2px);
            border-color: rgb(40 199 132 / 24%);
            background: rgb(40 199 132 / 9%);
            color: #d7ed64;
        }

        .portal-links a:not(.portal-admin):active {
            transform: translateY(0) scale(.96);
            background: rgb(40 199 132 / 18%);
        }

        .portal-admin {
            display: inline-flex;
            min-height: 40px;
            align-items: center;
            gap: 8px;
            padding: 0 14px;
            border: 1px solid rgb(255 255 255 / 17%);
            border-radius: 9px;
            background: rgb(255 255 255 / 5%);
            transition: border-color .2s ease, background .2s ease;
        }

        .portal-admin:hover {
            border-color: rgb(40 199 132 / 55%);
            background: rgb(40 199 132 / 10%);
        }

        .portal-admin svg {
            width: 16px;
            height: 16px;
            color: var(--green);
        }

        .portal-theme-toggle {
            display: inline-grid;
            width: 38px;
            height: 38px;
            flex: 0 0 auto;
            place-items: center;
            border: 1px solid rgb(255 255 255 / 17%);
            border-radius: 9px;
            background: rgb(255 255 255 / 5%);
            color: #e7eee8;
            cursor: pointer;
            transition: border-color .2s ease, background .2s ease, color .2s ease;
        }

        .portal-theme-toggle:hover {
            border-color: rgb(40 199 132 / 55%);
            background: rgb(40 199 132 / 10%);
            color: var(--lime);
        }

        .portal-theme-toggle svg {
            width: 17px;
            height: 17px;
        }

        .portal-theme-toggle-moon,
        :root[data-theme="light"] .portal-theme-toggle-sun {
            display: none;
        }

        :root[data-theme="light"] .portal-theme-toggle-moon {
            display: block;
        }

        .portal-mobile-actions {
            display: none;
            align-items: center;
            gap: 9px;
        }

        .portal-mobile-nav {
            display: none;
            position: relative;
        }

        .portal-mobile-nav summary {
            display: grid;
            width: 42px;
            height: 42px;
            place-items: center;
            border: 1px solid var(--border);
            border-radius: 10px;
            cursor: pointer;
            list-style: none;
        }

        .portal-mobile-nav summary::-webkit-details-marker {
            display: none;
        }

        .portal-mobile-nav summary svg {
            width: 20px;
            height: 20px;
        }

        .portal-mobile-panel {
            position: absolute;
            top: 52px;
            right: 0;
            display: grid;
            width: 215px;
            gap: 3px;
            padding: 9px;
            border: 1px solid var(--border);
            border-radius: 12px;
            background: #10261e;
            box-shadow: 0 18px 45px rgb(0 0 0 / 35%);
        }

        .portal-mobile-panel-label {
            padding: 8px 10px 6px;
            color: #7f9989;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: .14em;
            text-transform: uppercase;
        }

        .portal-mobile-panel a {
            padding: 10px;
            border-radius: 7px;
            color: #e4ebe6;
            font-size: 14px;
        }

        .portal-mobile-panel a:hover {
            background: rgb(255 255 255 / 7%);
        }

        .portal-mobile-panel .portal-mobile-admin {
            margin-top: 5px;
            border: 1px solid rgb(40 199 132 / 25%);
            background: rgb(40 199 132 / 9%);
            color: #8de8b7;
        }

        .page-hero {
            position: relative;
            overflow: hidden;
            padding: clamp(160px, 19vw, 220px) 0 80px;
            border-bottom: 1px solid var(--line);
        }

        .page-hero::after {
            position: absolute;
            top: 20px;
            right: max(4vw, calc((100vw - 1120px) / 2));
            width: clamp(150px, 25vw, 300px);
            aspect-ratio: 1;
            border: 1px solid rgb(101 213 152 / 15%);
            border-radius: 50%;
            background: radial-gradient(circle, rgb(101 213 152 / 10%), transparent 68%);
            content: "";
            pointer-events: none;
        }

        .page-hero-content {
            position: relative;
            z-index: 1;
            max-width: 760px;
        }

        .page-eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            margin: 0 0 18px;
            color: var(--green);
            font-size: 11px;
            font-weight: 700;
            letter-spacing: .17em;
            text-transform: uppercase;
        }

        .page-eyebrow::before {
            width: 22px;
            height: 1px;
            background: currentColor;
            content: "";
        }

        .page-hero h1 {
            max-width: 760px;
            margin: 0;
            font-size: clamp(42px, 7vw, 76px);
            font-weight: 650;
            letter-spacing: -.065em;
            line-height: 1.02;
        }

        .page-hero-copy {
            max-width: 650px;
            margin: 22px 0 0;
            color: var(--muted);
            font-size: clamp(14px, 1.7vw, 17px);
            line-height: 1.85;
        }

        .page-content {
            padding: 58px 0 92px;
        }

        .page-section-heading {
            max-width: 650px;
            margin-bottom: 28px;
        }

        .page-section-heading h2 {
            margin: 0;
            font-size: clamp(25px, 4vw, 38px);
            letter-spacing: -.045em;
        }

        .page-section-heading p {
            margin: 10px 0 0;
            color: var(--muted);
            font-size: 14px;
            line-height: 1.75;
        }

        .info-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 16px;
        }

        .info-card {
            position: relative;
            display: flex;
            min-height: 210px;
            flex-direction: column;
            align-items: flex-start;
            padding: 23px;
            overflow: hidden;
            border: 1px solid var(--line);
            border-radius: 16px;
            background: linear-gradient(145deg, rgb(255 255 255 / 3%), transparent 70%), var(--surface);
            transition: transform .24s ease, border-color .24s ease, background .24s ease, box-shadow .24s ease;
        }

        .info-card:hover {
            transform: translateY(-5px);
            border-color: rgb(101 213 152 / 38%);
            background-color: var(--surface-raised);
            box-shadow: 0 18px 35px rgb(0 0 0 / 18%);
        }

        .info-card-icon {
            display: grid;
            width: 42px;
            height: 42px;
            margin-bottom: 24px;
            place-items: center;
            border: 1px solid rgb(101 213 152 / 20%);
            border-radius: 12px;
            background: rgb(101 213 152 / 9%);
            color: var(--green);
            font-size: 18px;
        }

        .info-card-label {
            margin-bottom: 7px;
            color: var(--green);
            font-size: 10px;
            font-weight: 700;
            letter-spacing: .13em;
            text-transform: uppercase;
        }

        .info-card h2,
        .info-card h3 {
            margin: 0;
            font-size: 18px;
            font-weight: 620;
            letter-spacing: -.02em;
        }

        .info-card p {
            margin: 9px 0 0;
            color: var(--muted);
            font-size: 13px;
            line-height: 1.75;
        }

        .info-card-link {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            margin-top: auto;
            padding-top: 18px;
            color: var(--lime);
            font-size: 12px;
            font-weight: 650;
        }

        .info-card-link:hover {
            color: var(--green);
        }

        .info-card-link span {
            transition: transform .2s ease;
        }

        .info-card-link:hover span {
            transform: translateX(4px);
        }

        .page-note {
            margin-top: 20px;
            padding: 14px 16px;
            border-left: 2px solid var(--green);
            background: rgb(101 213 152 / 6%);
            color: var(--muted);
            font-size: 12px;
            line-height: 1.7;
        }

        .gallery-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 16px;
        }

        .gallery-item {
            position: relative;
            aspect-ratio: 4 / 3;
            overflow: hidden;
            margin: 0;
            border: 1px solid var(--line);
            border-radius: 16px;
            background: var(--surface);
        }

        .gallery-item img {
            display: block;
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform .45s ease;
        }

        .gallery-item:hover img,
        .gallery-item:focus-visible img {
            transform: scale(1.05);
        }

        .gallery-item figcaption {
            position: absolute;
            right: 0;
            bottom: 0;
            left: 0;
            padding: 40px 18px 17px;
            background: linear-gradient(transparent, rgb(3 14 9 / 94%));
            color: #f5f8f2;
        }

        .gallery-item figcaption strong {
            display: block;
            font-size: 14px;
            font-weight: 650;
        }

        .gallery-item figcaption span {
            display: block;
            max-height: 0;
            overflow: hidden;
            color: #c3d1c6;
            font-size: 11px;
            line-height: 1.6;
            opacity: 0;
            transform: translateY(5px);
            transition: max-height .25s ease, opacity .25s ease, transform .25s ease;
        }

        .gallery-item:hover figcaption span,
        .gallery-item:focus-visible figcaption span {
            max-height: 48px;
            margin-top: 5px;
            opacity: 1;
            transform: translateY(0);
        }

        .portal-footer {
            border-top: 1px solid var(--border);
            background: #05130f;
            color: #a4b4aa;
        }

        .portal-footer-main {
            display: grid;
            grid-template-columns: 1.5fr repeat(4, minmax(0, .8fr));
            gap: 42px;
            padding-top: 58px;
            padding-bottom: 48px;
        }

        .portal-footer-brand {
            display: inline-flex;
            align-items: center;
            gap: 11px;
            color: #f3f5ef;
            font-size: 17px;
            font-weight: 700;
            letter-spacing: -.02em;
        }

        .portal-footer-mark {
            display: grid;
            width: 39px;
            height: 39px;
            place-items: center;
            border: 1px solid rgb(40 199 132 / 42%);
            border-radius: 50%;
            background: rgb(40 199 132 / 9%);
            color: var(--green);
        }

        .portal-footer-mark svg {
            width: 20px;
            height: 20px;
        }

        .portal-footer-brand small {
            display: block;
            margin-top: 3px;
            color: #829589;
            font-size: 9px;
            font-weight: 500;
            letter-spacing: .13em;
        }

        .portal-footer-about > p {
            max-width: 290px;
            margin: 18px 0;
            color: #98a99e;
            font-size: 13px;
            line-height: 1.8;
        }

        .portal-footer-tag {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: #86a091;
            font-size: 10px;
            letter-spacing: .06em;
        }

        .portal-footer-tag svg {
            width: 15px;
            height: 15px;
            color: var(--green);
        }

        .portal-footer-heading {
            margin: 4px 0 18px;
            color: #e8eee9;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: .1em;
            text-transform: uppercase;
        }

        .portal-footer-list {
            display: grid;
            gap: 12px;
            margin: 0;
            padding: 0;
            list-style: none;
        }

        .portal-footer-list a,
        .portal-footer-contact-item {
            color: #9aaba0;
            font-size: 12px;
        }

        .portal-footer-list a {
            transition: color .2s ease;
        }

        .portal-footer-list a:hover,
        .portal-footer-bottom a:hover {
            color: var(--green);
        }

        .portal-footer-contact-item {
            line-height: 1.6;
            overflow-wrap: anywhere;
        }

        .portal-footer-admin-copy {
            margin: 0 0 17px;
            color: #9aaba0;
            font-size: 12px;
            line-height: 1.75;
        }

        .portal-footer-admin {
            display: inline-flex;
            min-height: 39px;
            align-items: center;
            gap: 9px;
            padding: 0 13px;
            border: 1px solid rgb(40 199 132 / 27%);
            border-radius: 8px;
            background: rgb(40 199 132 / 8%);
            color: #98e3b6;
            font-size: 12px;
            font-weight: 600;
            transition: background .2s ease, border-color .2s ease;
        }

        .portal-footer-admin:hover {
            border-color: rgb(40 199 132 / 56%);
            background: rgb(40 199 132 / 15%);
        }

        .portal-footer-admin svg {
            width: 15px;
            height: 15px;
        }

        .portal-footer-map {
            display: grid;
            grid-template-columns: minmax(0, 1.8fr) minmax(220px, .7fr);
            gap: 24px;
            align-items: stretch;
            padding-bottom: 42px;
        }

        .portal-footer-map-frame,
        .portal-footer-location {
            border: 1px solid rgb(255 255 255 / 9%);
            border-radius: 14px;
            background: rgb(255 255 255 / 3%);
        }

        .portal-footer-map-frame {
            min-height: 280px;
            overflow: hidden;
        }

        .portal-footer-map-frame iframe {
            width: 100%;
            height: 100%;
            min-height: 280px;
            border: 0;
            filter: saturate(.78) contrast(.92);
        }

        .portal-footer-location {
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 28px;
        }

        .portal-footer-location-address {
            margin: 0 0 18px;
            color: #e8eee9;
            font-size: 14px;
            line-height: 1.8;
        }

        .portal-footer-location-address strong {
            display: block;
            margin-bottom: 4px;
            color: var(--green);
            font-size: 16px;
        }

        .portal-footer-location-link {
            display: inline-flex;
            width: fit-content;
            min-height: 40px;
            align-items: center;
            gap: 8px;
            padding: 0 13px;
            border: 1px solid rgb(40 199 132 / 28%);
            border-radius: 8px;
            background: rgb(40 199 132 / 8%);
            color: #98e3b6;
            font-size: 12px;
            font-weight: 600;
            transition: background .2s ease, border-color .2s ease;
        }

        .portal-footer-location-link:hover {
            border-color: rgb(40 199 132 / 56%);
            background: rgb(40 199 132 / 15%);
        }

        .portal-footer-location-link svg {
            width: 15px;
            height: 15px;
        }

        .portal-footer-bottom {
            display: flex;
            min-height: 62px;
            align-items: center;
            justify-content: space-between;
            gap: 18px;
            border-top: 1px solid var(--border);
            color: #819287;
            font-size: 11px;
        }

        .portal-footer-bottom p {
            margin: 0;
        }

        .portal-footer-bottom-links {
            display: flex;
            align-items: center;
            gap: 22px;
        }

        .portal-footer-bottom a {
            transition: color .2s ease;
        }

        .portal-footer-bottom .portal-back-to-top {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            color: #b6c4ba;
        }

        .portal-back-to-top svg {
            width: 14px;
            height: 14px;
        }

        :root[data-theme="light"] .portal-footer {
            border-color: rgb(255 255 255 / 8%);
        }

        :focus-visible {
            outline: 3px solid var(--lime);
            outline-offset: 4px;
        }

        @media (max-width: 900px) {
            .portal-links {
                gap: 16px;
                font-size: 12px;
            }

            .portal-footer-main {
                grid-template-columns: 1.3fr 1fr 1fr;
                gap: 32px;
            }

            .portal-footer-about {
                grid-column: span 3;
            }
        }

        @media (max-width: 740px) {
            .portal-shell,
            .site-shell {
                width: min(100% - 36px, 560px);
            }

            .portal-topbar-inner {
                min-height: 28px;
                font-size: 9px;
            }

            .portal-nav {
                min-height: 66px;
            }

            .portal-links {
                display: none;
            }

            .portal-mobile-nav {
                display: block;
            }

            .portal-mobile-actions {
                display: flex;
            }

            .page-hero {
                padding: 138px 0 62px;
            }

            .page-hero::after {
                top: 20px;
                right: -80px;
            }

            .page-content {
                padding: 42px 0 68px;
            }

            .info-grid,
            .gallery-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 12px;
            }

            .portal-footer-main {
                grid-template-columns: 1fr 1fr;
                gap: 32px 22px;
                padding-top: 42px;
                padding-bottom: 36px;
            }

            .portal-footer-about {
                grid-column: span 2;
            }

            .portal-footer-map {
                grid-template-columns: 1fr;
                padding-bottom: 32px;
            }

            .portal-footer-map-frame,
            .portal-footer-map-frame iframe {
                min-height: 220px;
            }

            .portal-footer-location {
                padding: 22px;
            }

            .portal-footer-bottom {
                align-items: flex-start;
                flex-direction: column;
                justify-content: center;
                padding: 16px 0;
            }

            .portal-footer-bottom-links {
                justify-content: space-between;
                width: 100%;
            }

            .info-card {
                min-height: 205px;
                padding: 18px;
            }
        }

        @media (max-width: 480px) {
            .portal-topbar-inner > :last-child {
                display: none;
            }

            .info-grid,
            .gallery-grid {
                grid-template-columns: 1fr;
            }

            .info-card {
                min-height: 185px;
            }

            .info-card-icon {
                margin-bottom: 18px;
            }
        }

        @media (hover: none) {
            .gallery-item figcaption span {
                max-height: 48px;
                margin-top: 5px;
                opacity: 1;
                transform: translateY(0);
            }
        }

        @media (prefers-reduced-motion: reduce) {
            *,
            *::before,
            *::after {
                scroll-behavior: auto !important;
                transition-duration: .01ms !important;
            }
        }

        .page-content--no-hero {
            padding-top: 146px;
        }

        @media (max-width: 760px) {
            .page-content--no-hero {
                padding-top: 118px;
            }
        }
    </style>
</head>
<body>
    <header class="portal-header">
        <div class="portal-topbar">
            <div class="portal-shell portal-topbar-inner">
                <span class="portal-topbar-label">
                    <span class="portal-topbar-dot" aria-hidden="true"></span>
                    Portal Digital Mojosari
                </span>
                <span>Mengenal potensi dan cerita masyarakat</span>
            </div>
        </div>
        <nav class="portal-nav portal-shell" aria-label="Navigasi utama">
            <a class="portal-brand" href="{{ route('guest.index') }}" aria-label="Portal Mojosari, kembali ke beranda">
                <span class="portal-brand-mark" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M4 19c4-5 7-7 11-8M9 19c2-3 5-5 10-6M5 10c3 0 5 1 7 3M10 5c0 3 1 5 3 7" />
                        <path d="M14 4c3 1 5 3 6 6-3 0-5-1-7-3" />
                    </svg>
                </span>
                <span>Padukuhan Mojosari<small>Hargosari, Tanjungsari, Gunungkidul</small></span>
            </a>

            <div class="portal-links">
                <a href="{{ route('guest.index') }}">Beranda</a>
                <a href="{{ route('guest.profil') }}" @if(request()->routeIs('guest.profil')) aria-current="page" @endif>Profil</a>
                <a href="{{ route('guest.umkm') }}" @if(request()->routeIs('guest.umkm')) aria-current="page" @endif>UMKM</a>
                <a href="{{ route('guest.fasilitas') }}" @if(request()->routeIs('guest.fasilitas')) aria-current="page" @endif>Fasilitas</a>
                <a href="{{ route('guest.kegiatan') }}" @if(request()->routeIs('guest.kegiatan')) aria-current="page" @endif>Kegiatan</a>
                <a href="{{ route('guest.galeri') }}" @if(request()->routeIs('guest.galeri')) aria-current="page" @endif>Galeri</a>
                <button class="portal-theme-toggle" type="button" data-theme-toggle aria-label="Aktifkan mode terang" title="Aktifkan mode terang" aria-pressed="false">
                    <svg class="portal-theme-toggle-sun" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="12" cy="12" r="4" />
                        <path d="M12 2v2m0 16v2M4.93 4.93l1.42 1.42m11.3 11.3 1.42 1.42M2 12h2m16 0h2M4.93 19.07l1.42-1.42m11.3-11.3 1.42-1.42" />
                    </svg>
                    <svg class="portal-theme-toggle-moon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M20.2 15.1A8.5 8.5 0 0 1 8.9 3.8 8.5 8.5 0 1 0 20.2 15.1Z" />
                    </svg>
                </button>
                <a class="portal-admin" href="{{ route('guest.auth.login') }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <rect x="4" y="10" width="16" height="11" rx="2" />
                        <path d="M8 10V7a4 4 0 0 1 8 0v3M12 14v3" />
                    </svg>
                    Admin
                </a>
            </div>

            <div class="portal-mobile-actions">
                <button class="portal-theme-toggle" type="button" data-theme-toggle aria-label="Aktifkan mode terang" title="Aktifkan mode terang" aria-pressed="false">
                    <svg class="portal-theme-toggle-sun" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="12" cy="12" r="4" />
                        <path d="M12 2v2m0 16v2M4.93 4.93l1.42 1.42m11.3 11.3 1.42 1.42M2 12h2m16 0h2M4.93 19.07l-1.42-1.42m11.3-11.3-1.42-1.42" />
                    </svg>
                    <svg class="portal-theme-toggle-moon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M20.2 15.1A8.5 8.5 0 0 1 8.9 3.8 8.5 8.5 0 1 0 20.2 15.1Z" />
                    </svg>
                </button>
                <details class="portal-mobile-nav">
                    <summary aria-label="Buka menu navigasi">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true">
                            <path d="M4 7h16M4 12h16M4 17h16" />
                        </svg>
                    </summary>
                    <div class="portal-mobile-panel">
                        <span class="portal-mobile-panel-label">Jelajahi Padukuhan Mojosari</span>
                        <a href="{{ route('guest.index') }}">Beranda</a>
                        <a href="{{ route('guest.profil') }}" @if(request()->routeIs('guest.profil')) aria-current="page" @endif>Profil</a>
                        <a href="{{ route('guest.umkm') }}" @if(request()->routeIs('guest.umkm')) aria-current="page" @endif>UMKM</a>
                        <a href="{{ route('guest.fasilitas') }}" @if(request()->routeIs('guest.fasilitas')) aria-current="page" @endif>Fasilitas</a>
                        <a href="{{ route('guest.kegiatan') }}" @if(request()->routeIs('guest.kegiatan')) aria-current="page" @endif>Kegiatan</a>
                        <a href="{{ route('guest.galeri') }}" @if(request()->routeIs('guest.galeri')) aria-current="page" @endif>Galeri</a>
                        <a class="portal-mobile-admin" href="{{ route('guest.auth.login') }}">Masuk Admin</a>
                    </div>
                </details>
            </div>
        </nav>
    </header>

    <main>
        @unless (request()->routeIs('guest.profil', 'guest.umkm', 'guest.fasilitas', 'guest.kegiatan', 'guest.galeri'))
            <section class="page-hero">
                <div class="site-shell page-hero-content">
                    <p class="page-eyebrow">@yield('eyebrow')</p>
                    <h1>@yield('heading')</h1>
                    <p class="page-hero-copy">@yield('description')</p>
                </div>
            </section>
        @endunless
        <section class="site-shell page-content @if (request()->routeIs('guest.profil', 'guest.umkm', 'guest.fasilitas', 'guest.kegiatan', 'guest.galeri')) page-content--no-hero @endif" aria-label="@yield('heading')">
            @yield('content')
        </section>
    </main>

    <footer class="portal-footer">
        <div class="portal-shell">
            <div class="portal-footer-main">
                <div class="portal-footer-about">
                    <a class="portal-footer-brand" href="{{ route('guest.index') }}">
                        <span class="portal-footer-mark" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M4 19c4-5 7-7 11-8M9 19c2-3 5-5 10-6M5 10c3 0 5 1 7 3M10 5c0 3 1 5 3 7" />
                                <path d="M14 4c3 1 5 3 6 6-3 0-5-1-7-3" />
                            </svg>
                        </span>
                        <span>Padukuhan Mojosari<small>PORTAL DIGITAL</small></span>
                    </a>
                    <p>Ruang informasi untuk mengenal potensi, kegiatan, dan cerita masyarakat Mojosari.</p>
                    <span class="portal-footer-tag">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M12 21s7-4.4 7-11a7 7 0 1 0-14 0c0 6.6 7 11 7 11Z" />
                            <circle cx="12" cy="10" r="2.3" />
                        </svg>
                        Informasi masyarakat Mojosari
                    </span>
                </div>

                <div>
                    <h2 class="portal-footer-heading">Jelajahi</h2>
                    <ul class="portal-footer-list">
                        <li><a href="{{ route('guest.profil') }}">Profil Mojosari</a></li>
                        <li><a href="{{ route('guest.umkm') }}">UMKM</a></li>
                        <li><a href="{{ route('guest.fasilitas') }}">Fasilitas</a></li>
                        <li><a href="{{ route('guest.kegiatan') }}">Kegiatan</a></li>
                        <li><a href="{{ route('guest.galeri') }}">Galeri</a></li>
                    </ul>
                </div>

                <div>
                    <h2 class="portal-footer-heading">Navigasi</h2>
                    <ul class="portal-footer-list">
                        <li><a href="{{ route('guest.index') }}">Beranda</a></li>
                        <li><a href="{{ route('guest.profil') }}">Tentang Mojosari</a></li>
                        <li><a href="{{ route('guest.umkm') }}">Usaha warga</a></li>
                        <li><a href="{{ route('guest.index') }}#kontak">Hubungi pengelola</a></li>
                    </ul>
                </div>

                <div>
                    <h2 class="portal-footer-heading">Pengelola</h2>
                    <p class="portal-footer-admin-copy">Kelola informasi dan cerita yang ditampilkan di portal Mojosari.</p>
                    <a class="portal-footer-admin" href="{{ route('guest.auth.login') }}">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <rect x="4" y="10" width="16" height="11" rx="2" />
                            <path d="M8 10V7a4 4 0 0 1 8 0v3M12 14v3" />
                        </svg>
                        Masuk Admin
                    </a>
                </div>

                <div>
                    <h2 class="portal-footer-heading">Kontak</h2>
                    <ul class="portal-footer-list">
                        <li><span class="portal-footer-contact-item">Telepon: 08xx-xxxx-xxxx</span></li>
                        <li><span class="portal-footer-contact-item">Email: email@contoh.com</span></li>
                    </ul>
                </div>
            </div>

            <section class="portal-footer-map" id="kontak" aria-labelledby="footer-map-title">
                <div class="portal-footer-map-frame">
                    <iframe
                        title="Peta Kelurahan Hargosari, Tanjungsari"
                        src="https://www.google.com/maps?q=Hargosari%2C%20Kec.%20Tanjungsari%2C%20Kabupaten%20Gunungkidul%2C%20Daerah%20Istimewa%20Yogyakarta&z=15&output=embed"
                        loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade"
                        allowfullscreen>
                    </iframe>
                </div>
                <div class="portal-footer-location">
                    <h2 class="portal-footer-heading" id="footer-map-title">Wilayah Hargosari</h2>
                    <p class="portal-footer-location-address">
                        <strong>Padukuhan Mojosari</strong>
                        Kalurahan Hargosari, Kapanewon Tanjungsari, Kabupaten Gunungkidul, Daerah Istimewa Yogyakarta
                    </p>
                    <a class="portal-footer-location-link" href="https://maps.app.goo.gl/7tex3GUBe3dqxuqu9" target="_blank" rel="noopener noreferrer">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M12 21s7-4.4 7-11a7 7 0 1 0-14 0c0 6.6 7 11 7 11Z" />
                        </svg>
                        Buka di Google Maps
                    </a>
                </div>
            </section>

            <div class="portal-footer-bottom">
                <p>&copy; {{ date('Y') }} Portal Padukuhan Mojosari. Seluruh hak cipta dilindungi.</p>
                <div class="portal-footer-bottom-links">
                    <a class="portal-back-to-top" href="#">
                        Kembali ke atas
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M12 19V5M6 11l6-6 6 6" />
                        </svg>
                    </a>
                </div>
            </div>
        </div>
    </footer>
    <script>
        document.querySelectorAll(".portal-mobile-panel a").forEach((link) => {
            link.addEventListener("click", () => {
                link.closest("details").open = false;
            });
        });

        const themeRoot = document.documentElement;
        const themeMeta = document.querySelector('meta[name="theme-color"]');
        const themeButtons = document.querySelectorAll("[data-theme-toggle]");

        const applyTheme = (theme, savePreference) => {
            themeRoot.dataset.theme = theme;
            const targetTheme = theme === "dark" ? "light" : "dark";

            themeButtons.forEach((button) => {
                button.setAttribute("aria-label", `Aktifkan mode ${targetTheme}`);
                button.setAttribute("aria-pressed", String(theme === "light"));
                button.title = `Aktifkan mode ${targetTheme}`;
            });

            if (themeMeta) {
                themeMeta.content = theme === "light" ? "#f5f8f4" : "#071914";
            }

            if (savePreference) {
                localStorage.setItem("mojosari-theme", theme);
            }
        };

        themeButtons.forEach((button) => {
            button.addEventListener("click", () => {
                applyTheme(themeRoot.dataset.theme === "light" ? "dark" : "light", true);
            });
        });

        applyTheme(themeRoot.dataset.theme, false);
    </script>
</body>
</html>
