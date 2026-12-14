<!DOCTYPE html>
<html lang="id" data-theme="dark">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Portal digital Mojosari. Kenali profil, potensi, kegiatan, dan cerita masyarakat.">
    <meta name="theme-color" content="#071914">
    <title>Portal Padukuhan Mojosari</title>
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
            --text: #192b20;
            --muted: #627268;
            --green: #13784f;
            --lime: #d7ed64;
        }

        * {
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
            scroll-padding-top: 120px;
        }

        body {
            margin: 0;
            background: var(--page);
            color: var(--text);
            font-family: Outfit, sans-serif;
            -webkit-font-smoothing: antialiased;
        }

        a {
            color: inherit;
            text-decoration: none;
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

        .portal-links a:not(.portal-admin):hover,
        .portal-links a[aria-current="page"] {
            color: var(--green);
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

        .portal-hero {
            position: relative;
            display: grid;
            min-height: 100vh;
            min-height: max(700px, 100svh);
            place-items: center;
            overflow: hidden;
            background-color: #132d22;
            background-image:
                linear-gradient(180deg, rgb(5 19 14 / 82%) 0%, rgb(5 19 14 / 54%) 36%, rgb(5 19 14 / 78%) 100%),
                url("https://images.unsplash.com/photo-1500382017468-9049fed747ef?auto=format&fit=crop&w=2200&q=85");
            background-position: center calc(50% + var(--hero-background-shift, 0px));
            background-size: cover;
            color: #f3f5ef;
            text-align: center;
        }

        .portal-hero::before {
            position: absolute;
            inset: 0;
            background: radial-gradient(ellipse at 50% 48%, transparent 0%, rgb(3 14 10 / 20%) 68%);
            content: "";
            pointer-events: none;
        }

        .portal-hero-content {
            position: relative;
            z-index: 1;
            width: min(920px, calc(100% - 40px));
            padding-top: 84px;
            opacity: var(--hero-opacity, 1);
            transform: translate3d(0, var(--hero-sink, 0px), 0);
            will-change: transform, opacity;
        }

        .portal-pill {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            margin-bottom: 28px;
            padding: 9px 16px;
            border: 1px solid rgb(40 199 132 / 25%);
            border-radius: 999px;
            background: rgb(11 49 34 / 56%);
            color: #66e4a6;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: .1em;
            text-transform: uppercase;
        }

        .portal-pill svg {
            width: 15px;
            height: 15px;
            color: var(--lime);
        }

        .portal-hero h1 {
            margin: 0;
            font-size: clamp(58px, 9.5vw, 112px);
            font-weight: 700;
            letter-spacing: -.065em;
            line-height: .98;
        }

        .portal-hero h1 span {
            background: linear-gradient(100deg, #40d68f 10%, #d7ed64 88%);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }

        .portal-hero-copy {
            max-width: 760px;
            margin: 25px auto 0;
            color: #d2d9d4;
            font-size: clamp(16px, 2.2vw, 22px);
            font-weight: 300;
            line-height: 1.65;
        }

        .portal-hero-actions {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 14px;
            margin-top: 34px;
        }

        .portal-button {
            display: inline-flex;
            min-height: 52px;
            align-items: center;
            justify-content: center;
            gap: 10px;
            padding: 0 22px;
            border: 1px solid transparent;
            border-radius: 11px;
            background: #08a675;
            color: white;
            font-size: 14px;
            font-weight: 600;
            transition: transform .2s ease, background .2s ease, border-color .2s ease;
        }

        .portal-button:hover {
            transform: translateY(-2px);
            background: #0cbd86;
        }

        .portal-button svg {
            width: 17px;
            height: 17px;
        }

        .portal-button-secondary {
            border-color: rgb(255 255 255 / 17%);
            background: rgb(255 255 255 / 8%);
            color: #f5f7f5;
            backdrop-filter: blur(8px);
        }

        .portal-button-secondary:hover {
            border-color: rgb(255 255 255 / 34%);
            background: rgb(255 255 255 / 13%);
        }

        .portal-scroll {
            position: absolute;
            bottom: 34px;
            left: 50%;
            display: grid;
            justify-items: center;
            gap: 9px;
            transform: translate(-50%, var(--hero-sink, 0px));
            opacity: var(--hero-opacity, 1);
            color: #c3cdc6;
            font-size: 10px;
            font-weight: 600;
            letter-spacing: .16em;
            text-transform: uppercase;
            will-change: transform, opacity;
        }

        .portal-scroll svg {
            width: 19px;
            height: 19px;
            color: var(--green);
        }

        .portal-section {
            padding: 100px 0;
        }

        .portal-section-alt {
            background: #0a1e17;
        }

        .portal-section-heading {
            max-width: 670px;
            margin: 0 auto 43px;
            text-align: center;
        }

        .portal-kicker {
            margin: 0 0 13px;
            color: var(--green);
            font-size: 11px;
            font-weight: 700;
            letter-spacing: .18em;
            text-transform: uppercase;
        }

        .portal-section-heading h2,
        .portal-profile h2,
        .portal-contact h2 {
            margin: 0;
            font-size: clamp(34px, 5vw, 54px);
            font-weight: 600;
            letter-spacing: -.05em;
            line-height: 1.12;
        }

        .portal-section-heading > p,
        .portal-profile-copy {
            margin: 16px auto 0;
            color: var(--muted);
            font-size: 15px;
            line-height: 1.85;
        }

        .portal-profile {
            display: grid;
            grid-template-columns: 1fr 1fr;
            align-items: center;
            gap: 70px;
        }

        .portal-profile-statistics {
            margin-top: 54px;
        }

        .portal-profile-statistics-heading {
            display: flex;
            align-items: end;
            justify-content: space-between;
            gap: 20px;
            margin-bottom: 18px;
        }

        .portal-profile-statistics-heading h3 {
            margin: 0;
            color: var(--text);
            font-size: 19px;
            font-weight: 600;
        }

        .portal-profile-statistics-heading p {
            margin: 0;
            color: var(--muted);
            font-size: 12px;
        }

        .portal-profile-stat-stack {
            position: relative;
            isolation: isolate;
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 18px;
            margin: 0;
        }

        .portal-profile-stat-card {
            position: relative;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            gap: 14px;
            width: 100%;
            height: 194px;
            padding: 22px;
            border: 1px solid var(--border);
            border-radius: 16px;
            background: var(--surface);
            box-shadow: 0 12px 28px rgb(0 0 0 / 10%);
            color: var(--text);
            font: inherit;
            text-align: left;
            transform-origin: center top;
            transition: transform .25s ease, border-color .25s ease, box-shadow .25s ease;
        }

        .portal-profile-stat-card:hover,
        .portal-profile-stat-card:focus-visible {
            border-color: rgb(40 199 132 / 50%);
            box-shadow: 0 18px 34px rgb(0 0 0 / 18%);
        }

        .portal-profile-stat-card:focus-visible {
            outline: 3px solid var(--lime);
            outline-offset: 4px;
        }

        .portal-profile-stat-card-meta {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            color: var(--muted);
            font-size: 10px;
            font-weight: 600;
            letter-spacing: .08em;
            text-transform: uppercase;
        }

        .portal-profile-stat-card-label {
            color: var(--muted);
            font-size: 12px;
        }

        .portal-profile-stat-card-hint {
            color: var(--green);
            font-size: 11px;
        }

        .portal-profile-stat-value {
            margin: 0;
            color: var(--text);
            font-size: 21px;
            font-weight: 600;
        }

        .portal-profile-copy {
            max-width: 490px;
            margin: 18px 0 0;
        }

        .portal-profile-art {
            position: relative;
            min-height: 350px;
            overflow: hidden;
            border: 1px solid var(--border);
            border-radius: 20px;
            background:
                linear-gradient(180deg, transparent 40%, rgb(5 18 13 / 80%) 100%),
                url("https://images.unsplash.com/photo-1470770841072-f978cf4d019e?auto=format&fit=crop&w=1200&q=80") center / cover;
        }

        .portal-profile-art-caption {
            position: absolute;
            right: 24px;
            bottom: 22px;
            left: 24px;
            color: white;
            font-size: 13px;
            font-weight: 500;
        }

        .portal-values {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 14px;
            margin-top: 33px;
        }

        .portal-value {
            padding: 17px;
            border: 1px solid var(--border);
            border-radius: 12px;
            background: rgb(255 255 255 / 3%);
        }

        .portal-value strong {
            display: block;
            margin-bottom: 5px;
            color: #e8f4eb;
            font-size: 14px;
        }

        .portal-value span {
            color: var(--muted);
            font-size: 12px;
            line-height: 1.6;
        }

        .portal-cards {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 18px;
        }

        .portal-card {
            overflow: hidden;
            border: 1px solid var(--border);
            border-radius: 16px;
            background: var(--surface);
            transition: transform .25s ease, border-color .25s ease;
        }

        .portal-card:hover {
            transform: translateY(-5px);
            border-color: rgb(40 199 132 / 36%);
        }

        .portal-card-image {
            height: 205px;
            background-position: center;
            background-size: cover;
        }

        .portal-card-image-umkm {
            background-image: linear-gradient(0deg, rgb(7 25 20 / 30%), transparent), url("https://images.unsplash.com/photo-1556761175-b413da4baf72?auto=format&fit=crop&w=900&q=80");
        }

        .portal-card-image-kegiatan {
            background-image: linear-gradient(0deg, rgb(7 25 20 / 30%), transparent), url("https://images.unsplash.com/photo-1528605248644-14dd04022da1?auto=format&fit=crop&w=900&q=80");
        }

        .portal-card-image-fasilitas {
            background-image: linear-gradient(0deg, rgb(7 25 20 / 30%), transparent), url("https://images.unsplash.com/photo-1497366754035-f200968a6e72?auto=format&fit=crop&w=900&q=80");
        }

        .portal-card-image-umkm-products {
            background-image: linear-gradient(0deg, rgb(7 25 20 / 30%), transparent), url("https://images.unsplash.com/photo-1509440159596-0249088772ff?auto=format&fit=crop&w=900&q=80");
        }

        .portal-card-image-umkm-location {
            background-image: linear-gradient(0deg, rgb(7 25 20 / 30%), transparent), url("https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?auto=format&fit=crop&w=900&q=80");
        }

        .portal-card-image-facility-location {
            background-image: linear-gradient(0deg, rgb(7 25 20 / 30%), transparent), url("https://images.unsplash.com/photo-1497366811353-6870744d04b2?auto=format&fit=crop&w=900&q=80");
        }

        .portal-card-image-facility-documentation {
            background-image: linear-gradient(0deg, rgb(7 25 20 / 30%), transparent), url("https://images.unsplash.com/photo-1511818966892-d7d671e672a2?auto=format&fit=crop&w=900&q=80");
        }

        .portal-card-body {
            padding: 23px;
        }

        .portal-facility-cards {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 16px;
        }

        .portal-card-label {
            color: var(--green);
            font-size: 10px;
            font-weight: 700;
            letter-spacing: .15em;
            text-transform: uppercase;
        }

        .portal-card h3 {
            margin: 10px 0 8px;
            font-size: 19px;
            font-weight: 600;
        }

        .portal-card p {
            margin: 0;
            color: var(--muted);
            font-size: 13px;
            line-height: 1.75;
        }

        .portal-card-link {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            margin-top: 16px;
            color: var(--green);
            font-size: 12px;
            font-weight: 600;
        }

        .portal-card-link svg {
            width: 15px;
            height: 15px;
            transition: transform .2s ease;
        }

        .portal-card-link:hover svg {
            transform: translateX(3px);
        }

        .portal-news {
            display: grid;
            grid-template-columns: 1fr 1fr;
            align-items: center;
            gap: 54px;
            padding: 28px;
            border: 1px solid var(--border);
            border-radius: 20px;
            background: linear-gradient(120deg, #10271d, #0b1c16);
        }

        .portal-news-art {
            min-height: 310px;
            border-radius: 14px;
            background:
                linear-gradient(0deg, rgb(7 25 20 / 20%), transparent),
                url("https://images.unsplash.com/photo-1517457373958-b7bdd4587205?auto=format&fit=crop&w=1100&q=80") center / cover;
        }

        .portal-news-copy h3 {
            margin: 0;
            font-size: clamp(25px, 3.5vw, 37px);
            font-weight: 600;
            letter-spacing: -.04em;
            line-height: 1.2;
        }

        .portal-news-copy > p:not(.portal-kicker) {
            margin: 15px 0 24px;
            color: var(--muted);
            font-size: 14px;
            line-height: 1.8;
        }

        .portal-news-note {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            color: #d7e7dc;
            font-size: 12px;
        }

        .portal-news-note svg {
            width: 17px;
            height: 17px;
            color: var(--green);
        }

        .portal-gallery {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 14px;
        }

        .portal-gallery figure {
            position: relative;
            aspect-ratio: 4 / 3;
            overflow: hidden;
            margin: 0;
            border: 1px solid var(--border);
            border-radius: 14px;
            background: #132a20;
        }

        .portal-gallery img {
            display: block;
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform .4s ease;
        }

        .portal-gallery figure:hover img {
            transform: scale(1.04);
        }

        .portal-gallery figcaption {
            position: absolute;
            right: 0;
            bottom: 0;
            left: 0;
            display: grid;
            gap: 0;
            padding: 48px 16px 16px;
            background: linear-gradient(transparent, rgb(4 17 12 / 85%));
            color: #f2f6f3;
            transition: padding .25s ease, background .25s ease;
        }

        .portal-gallery figcaption strong {
            font-size: 13px;
            font-weight: 600;
        }

        .portal-gallery figcaption span {
            max-height: 0;
            overflow: hidden;
            margin-top: 0;
            color: #d3ddd6;
            font-size: 11px;
            line-height: 1.6;
            opacity: 0;
            transform: translateY(5px);
            transition: max-height .25s ease, margin .25s ease, opacity .2s ease, transform .2s ease;
        }

        .portal-gallery figure:hover figcaption,
        .portal-gallery figure:focus-visible figcaption {
            padding-top: 72px;
            background: linear-gradient(transparent, rgb(4 17 12 / 94%));
        }

        .portal-gallery figure:hover figcaption span,
        .portal-gallery figure:focus-visible figcaption span {
            max-height: 60px;
            margin-top: 6px;
            opacity: 1;
            transform: translateY(0);
        }

        @media (hover: none) {
            .portal-gallery figcaption {
                padding-top: 72px;
                background: linear-gradient(transparent, rgb(4 17 12 / 94%));
            }

            .portal-gallery figcaption span {
                max-height: 60px;
                margin-top: 6px;
                opacity: 1;
                transform: translateY(0);
            }
        }

        .portal-contact {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 35px;
            padding: 43px;
            border: 1px solid rgb(40 199 132 / 18%);
            border-radius: 18px;
            background: linear-gradient(110deg, #0d3425, #10251c);
            color: #f3f5ef;
        }

        .portal-contact h2 {
            max-width: 600px;
            font-size: clamp(30px, 4vw, 42px);
        }

        .portal-contact p:not(.portal-kicker) {
            max-width: 590px;
            margin: 12px 0 0;
            color: #b7c8bd;
            font-size: 14px;
            line-height: 1.75;
        }

        .portal-contact .portal-button {
            flex-shrink: 0;
            background: var(--lime);
            color: #11251a;
        }

        .portal-contact .portal-button:hover {
            background: #e7f79c;
        }

        .reveal-ready .scroll-reveal {
            opacity: 0;
            transform: translate3d(0, 22px, 0);
            transition: opacity .55s ease, transform .55s cubic-bezier(.2, .7, .2, 1);
        }

        .reveal-ready .scroll-reveal.is-visible {
            opacity: 1;
            transform: translate3d(0, 0, 0);
        }

        .reveal-ready .portal-card.is-visible:hover {
            transform: translate3d(0, -5px, 0);
        }

        .portal-values > .scroll-reveal:nth-child(2),
        .portal-cards > .scroll-reveal:nth-child(2),
        .portal-gallery > .scroll-reveal:nth-child(2) {
            transition-delay: .08s;
        }

        .portal-values > .scroll-reveal:nth-child(3),
        .portal-cards > .scroll-reveal:nth-child(3),
        .portal-gallery > .scroll-reveal:nth-child(3) {
            transition-delay: .16s;
        }

        .portal-footer {
            border-top: 1px solid var(--border);
            background: #05130f;
            color: #a4b4aa;
        }

        .portal-footer-main {
            display: grid;
            grid-template-columns: 1.5fr .8fr .8fr 1fr;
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

        .portal-footer-list a {
            color: #9aaba0;
            font-size: 12px;
            transition: color .2s ease;
        }

        .portal-footer-list a:hover,
        .portal-footer-bottom a:hover {
            color: var(--green);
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

        :root[data-theme="light"] .portal-section-alt {
            background: #eaf1eb;
        }

        :root[data-theme="light"] .portal-values .portal-value {
            border-color: var(--border);
            background: rgb(255 255 255 / 76%);
        }

        :root[data-theme="light"] .portal-value strong {
            color: #1d3426;
        }

        :root[data-theme="light"] .portal-card {
            border-color: var(--border);
            background: #ffffff;
        }

        :root[data-theme="light"] .portal-news {
            border-color: var(--border);
            background: linear-gradient(120deg, #ffffff, #edf4ee);
        }

        :root[data-theme="light"] .portal-news-note {
            color: #315a43;
        }

        :root[data-theme="light"] .portal-section-heading h2,
        :root[data-theme="light"] .portal-profile h2,
        :root[data-theme="light"] .portal-news-copy h3 {
            color: var(--text);
        }

        :root[data-theme="light"] .portal-footer {
            border-color: rgb(255 255 255 / 8%);
        }

        @media (max-width: 900px) {
            .portal-facility-cards {
                grid-template-columns: repeat(2, minmax(0, 1fr));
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

            .portal-profile {
                gap: 35px;
            }

            .portal-news {
                gap: 30px;
            }
        }

        @media (max-width: 740px) {
            .portal-shell {
                width: min(100% - 36px, 560px);
            }

            html {
                scroll-padding-top: 100px;
            }

            .portal-topbar-inner {
                min-height: 28px;
                font-size: 9px;
            }

            .portal-nav {
                min-height: 68px;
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

            .portal-hero {
                min-height: 100vh;
                min-height: max(700px, 100svh);
                background-position: 55% center;
            }

            .portal-hero-content {
                padding-top: 68px;
            }

            .portal-hero h1 {
                font-size: clamp(58px, 15vw, 84px);
            }

            .portal-hero-copy {
                margin-top: 20px;
                font-size: 16px;
            }

            .portal-section {
                padding: 76px 0;
            }

            .portal-profile {
                grid-template-columns: 1fr;
                gap: 30px;
            }

            .portal-profile-statistics {
                margin-top: 38px;
            }

            .portal-profile-statistics-heading {
                align-items: flex-start;
                flex-direction: column;
                gap: 7px;
            }

            .portal-profile-stat-stack {
                grid-template-columns: 1fr;
                gap: 12px;
            }

            .portal-profile-stat-card {
                position: relative;
                top: auto;
                z-index: auto;
                height: 184px;
                padding: 18px;
                transform: none !important;
                opacity: 1 !important;
            }

            .portal-profile-art {
                min-height: 290px;
            }

            .portal-values {
                grid-template-columns: 1fr;
                gap: 10px;
            }

            .portal-cards {
                grid-template-columns: 1fr;
                gap: 14px;
            }

            .portal-facility-cards {
                grid-template-columns: 1fr;
            }

            .portal-card-image {
                height: 220px;
            }

            .portal-news {
                grid-template-columns: 1fr;
                gap: 24px;
                padding: 17px;
            }

            .portal-news-art {
                min-height: 230px;
            }

            .portal-news-copy {
                padding: 0 5px 8px;
            }

            .portal-gallery {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 10px;
            }

            .portal-contact {
                align-items: flex-start;
                flex-direction: column;
                gap: 24px;
                padding: 26px;
            }

        }

        @media (prefers-reduced-motion: reduce) {
            *,
            *::before,
            *::after {
                scroll-behavior: auto !important;
                transition-duration: .01ms !important;
            }

            .portal-hero-content,
            .portal-scroll,
            .reveal-ready .scroll-reveal {
                will-change: auto;
                opacity: 1;
                transform: none;
                transition: none;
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
            <a class="portal-brand" href="#beranda" aria-label="Portal Mojosari, kembali ke beranda">
                <span class="portal-brand-mark" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M4 19c4-5 7-7 11-8M9 19c2-3 5-5 10-6M5 10c3 0 5 1 7 3M10 5c0 3 1 5 3 7" />
                        <path d="M14 4c3 1 5 3 6 6-3 0-5-1-7-3" />
                    </svg>
                </span>
                <span>Padukuhan Mojosari<small>INFORMASI MASYARAKAT</small></span>
            </a>

            <div class="portal-links">
                <a href="#beranda" aria-current="page">Beranda</a>
                <a href="#profil">Profil</a>
                <a href="#potensi">Potensi</a>
                <a href="#umkm">UMKM</a>
                <a href="#fasilitas">Fasilitas</a>
                <a href="#galeri">Galeri</a>
                <a href="#kontak">Kontak</a>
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
                        <path d="M12 2v2m0 16v2M4.93 4.93l1.42 1.42m11.3 11.3 1.42 1.42M2 12h2m16 0h2M4.93 19.07l1.42-1.42m11.3-11.3 1.42-1.42" />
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
                        <span class="portal-mobile-panel-label">Jelajahi Mojosari</span>
                        <a href="#beranda">Beranda</a>
                        <a href="#profil">Profil</a>
                        <a href="#potensi">Potensi</a>
                        <a href="#umkm">UMKM</a>
                        <a href="#fasilitas">Fasilitas</a>
                        <a href="#galeri">Galeri</a>
                        <a href="#kontak">Kontak</a>
                        <a class="portal-mobile-admin" href="{{ route('guest.auth.login') }}">Masuk Admin</a>
                    </div>
                </details>
            </div>
        </nav>
    </header>

    <main>
        <section class="portal-hero" id="beranda" aria-labelledby="hero-title">
            <div class="portal-hero-content">
                <p class="portal-pill">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="12" cy="12" r="9" />
                        <path d="m8 8 8 8M12 7v5l3 2" />
                    </svg>
                    Selamat datang di portal digital
                </p>
                <h1 id="hero-title">Mojosari <span>Bersama</span></h1>
                <p class="portal-hero-copy">
                    Mengenal potensi, kehidupan, dan kegiatan masyarakat Mojosari. Temukan cerita yang tumbuh dari kebersamaan.
                </p>
                <div class="portal-hero-actions">
                    <a class="portal-button" href="#profil">
                        Jelajahi Profil
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M5 12h14M13 6l6 6-6 6" />
                        </svg>
                    </a>
                    <a class="portal-button portal-button-secondary" href="#potensi">Lihat Potensi</a>
                </div>
            </div>
            <a class="portal-scroll" href="#profil">
                Scroll untuk mengenal
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="m7 10 5 5 5-5" />
                </svg>
            </a>
        </section>

        <section class="portal-section portal-section-alt" id="profil" aria-labelledby="profile-title">
            <div class="portal-shell">
                <div class="portal-profile">
                    <div>
                        <p class="portal-kicker">Kenali lebih dekat</p>
                        <h2 id="profile-title">Mojosari, ruang untuk tumbuh bersama.</h2>
                        <p class="portal-profile-copy">
                            Mojosari menyimpan beragam potensi dan cerita dari warganya. Portal ini menjadi ruang untuk mengenal kegiatan, usaha lokal, fasilitas, dan kabar yang berkembang di lingkungan masyarakat.
                        </p>
                        <div class="portal-values" aria-label="Nilai kebersamaan Mojosari">
                            <div class="portal-value scroll-reveal">
                                <strong>Gotong royong</strong>
                                <span>Bergerak bersama untuk lingkungan.</span>
                            </div>
                            <div class="portal-value scroll-reveal">
                                <strong>Potensi warga</strong>
                                <span>Mengangkat karya dan inisiatif lokal.</span>
                            </div>
                            <div class="portal-value scroll-reveal">
                                <strong>Ruang terbuka</strong>
                                <span>Menghubungkan informasi masyarakat.</span>
                            </div>
                        </div>
                    </div>
                    <div class="portal-profile-art scroll-reveal" role="img" aria-label="Ilustrasi suasana alam pedesaan">
                        <span class="portal-profile-art-caption">Suasana alam — ilustrasi</span>
                    </div>
                </div>

                <div class="portal-profile-statistics" aria-labelledby="profile-statistics-title">
                    <div class="portal-profile-statistics-heading">
                        <h3 id="profile-statistics-title">Data wilayah</h3>
                        <p>Statistik akan diperbarui setelah data resmi tersedia.</p>
                    </div>
                    <div class="portal-profile-stat-stack scroll-reveal" aria-label="Ringkasan data wilayah">
                        <article class="portal-profile-stat-card">
                            <span class="portal-profile-stat-card-meta">
                                <span>Data wilayah</span>
                                <span>01 / 03</span>
                            </span>
                            <span class="portal-profile-stat-card-label">Jumlah RT</span>
                            <strong class="portal-profile-stat-value">Belum diisi</strong>
                            <span class="portal-profile-stat-card-hint">Belum tersedia</span>
                        </article>
                        <article class="portal-profile-stat-card">
                            <span class="portal-profile-stat-card-meta">
                                <span>Data wilayah</span>
                                <span>02 / 03</span>
                            </span>
                            <span class="portal-profile-stat-card-label">Jumlah RW</span>
                            <strong class="portal-profile-stat-value">Belum diisi</strong>
                            <span class="portal-profile-stat-card-hint">Belum tersedia</span>
                        </article>
                        <article class="portal-profile-stat-card">
                            <span class="portal-profile-stat-card-meta">
                                <span>Data wilayah</span>
                                <span>03 / 03</span>
                            </span>
                            <span class="portal-profile-stat-card-label">Jumlah Kartu Keluarga</span>
                            <strong class="portal-profile-stat-value">Belum diisi</strong>
                            <span class="portal-profile-stat-card-hint">Belum tersedia</span>
                        </article>
                    </div>
                </div>
            </div>
        </section>

        <section class="portal-section" id="potensi" aria-labelledby="potential-title">
            <div class="portal-shell">
                <div class="portal-section-heading">
                    <p class="portal-kicker">Jelajahi Mojosari</p>
                    <h2 id="potential-title">Potensi yang tumbuh dari masyarakat</h2>
                    <p>Kenali berbagai sisi kehidupan lokal yang membuat Mojosari terus berkembang.</p>
                </div>
                <div class="portal-cards">
                    <article class="portal-card scroll-reveal">
                        <div class="portal-card-image portal-card-image-umkm" role="img" aria-label="Ilustrasi usaha lokal"></div>
                        <div class="portal-card-body">
                            <span class="portal-card-label">Ekonomi warga</span>
                            <h3>UMKM lokal</h3>
                            <p>Kenali usaha dan produk warga yang menjadi bagian dari potensi ekonomi Mojosari.</p>
                            <a class="portal-card-link" href="#umkm">
                                Jelajahi UMKM
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M5 12h14M13 6l6 6-6 6" />
                                </svg>
                            </a>
                        </div>
                    </article>
                    <article class="portal-card scroll-reveal">
                        <div class="portal-card-image portal-card-image-kegiatan" role="img" aria-label="Ilustrasi kebersamaan masyarakat"></div>
                        <div class="portal-card-body">
                            <span class="portal-card-label">Kebersamaan</span>
                            <h3>Kegiatan warga</h3>
                            <p>Ruang untuk berbagi aktivitas, cerita, dan kebersamaan di lingkungan masyarakat.</p>
                        </div>
                    </article>
                    <article class="portal-card scroll-reveal">
                        <div class="portal-card-image portal-card-image-fasilitas" role="img" aria-label="Ilustrasi ruang fasilitas bersama"></div>
                        <div class="portal-card-body">
                            <span class="portal-card-label">Ruang bersama</span>
                            <h3>Fasilitas umum</h3>
                            <p>Informasi fasilitas yang mendukung kebutuhan dan kegiatan masyarakat Mojosari.</p>
                            <a class="portal-card-link" href="#fasilitas">
                                Lihat fasilitas
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M5 12h14M13 6l6 6-6 6" />
                                </svg>
                            </a>
                        </div>
                    </article>
                </div>
            </div>
        </section>

        <section class="portal-section portal-section-alt" id="umkm" aria-labelledby="umkm-title">
            <div class="portal-shell">
                <div class="portal-section-heading">
                    <p class="portal-kicker">Ekonomi masyarakat</p>
                    <h2 id="umkm-title">UMKM Mojosari</h2>
                    <p>Ruang untuk mengenal profil usaha, produk, dan informasi usaha warga. Konten akan ditampilkan setelah dipublikasikan oleh pengelola.</p>
                </div>
                <div class="portal-cards">
                    <article class="portal-card scroll-reveal">
                        <div class="portal-card-image portal-card-image-umkm" role="img" aria-label="Ilustrasi pelaku usaha lokal"></div>
                        <div class="portal-card-body">
                            <span class="portal-card-label">Profil usaha</span>
                            <h3>Pelaku UMKM</h3>
                            <p>Kenali profil dan cerita para pelaku usaha di Mojosari.</p>
                        </div>
                    </article>
                    <article class="portal-card scroll-reveal">
                        <div class="portal-card-image portal-card-image-umkm-products" role="img" aria-label="Ilustrasi produk usaha lokal"></div>
                        <div class="portal-card-body">
                            <span class="portal-card-label">Karya warga</span>
                            <h3>Produk lokal</h3>
                            <p>Jelajahi produk dan hasil karya yang ditawarkan oleh UMKM.</p>
                        </div>
                    </article>
                    <article class="portal-card scroll-reveal">
                        <div class="portal-card-image portal-card-image-umkm-location" role="img" aria-label="Ilustrasi lokasi usaha"></div>
                        <div class="portal-card-body">
                            <span class="portal-card-label">Informasi usaha</span>
                            <h3>Lokasi & informasi</h3>
                            <p>Temukan alamat dan informasi usaha setelah tersedia di direktori.</p>
                        </div>
                    </article>
                </div>
            </div>
        </section>

        <section class="portal-section" id="fasilitas" aria-labelledby="facility-title">
            <div class="portal-shell">
                <div class="portal-section-heading">
                    <p class="portal-kicker">Ruang bersama</p>
                    <h2 id="facility-title">Fasilitas Mojosari</h2>
                    <p>Informasi fasilitas umum untuk membantu masyarakat mengenal ruang dan layanan di sekitarnya.</p>
                </div>
                <div class="portal-facility-cards">
                    <article class="portal-card scroll-reveal">
                        <div class="portal-card-image portal-card-image-fasilitas" role="img" aria-label="Ilustrasi fasilitas umum"></div>
                        <div class="portal-card-body">
                            <span class="portal-card-label">Direktori fasilitas</span>
                            <h3>Fasilitas umum</h3>
                            <p>Informasi fasilitas umum di Mojosari akan ditampilkan di sini setelah diterbitkan oleh pengelola.</p>
                        </div>
                    </article>
                    <article class="portal-card scroll-reveal">
                        <div class="portal-card-image portal-card-image-facility-location" role="img" aria-label="Ilustrasi lokasi fasilitas"></div>
                        <div class="portal-card-body">
                            <span class="portal-card-label">Lokasi & akses</span>
                            <h3>Temukan lokasi</h3>
                            <p>Alamat dan informasi lokasi fasilitas akan tersedia setelah data dipublikasikan.</p>
                        </div>
                    </article>
                    <article class="portal-card scroll-reveal">
                        <div class="portal-card-image portal-card-image-facility-documentation" role="img" aria-label="Ilustrasi dokumentasi fasilitas"></div>
                        <div class="portal-card-body">
                            <span class="portal-card-label">Dokumentasi</span>
                            <h3>Galeri fasilitas</h3>
                            <p>Foto dan dokumentasi fasilitas akan ditampilkan setelah diunggah oleh pengelola.</p>
                        </div>
                    </article>
                    <article class="portal-card scroll-reveal">
                        <div class="portal-card-image portal-card-image-fasilitas" role="img" aria-label="Ilustrasi informasi fasilitas"></div>
                        <div class="portal-card-body">
                            <span class="portal-card-label">Informasi umum</span>
                            <h3>Detail fasilitas</h3>
                            <p>Keterangan tambahan tentang fasilitas akan tersedia setelah datanya dipublikasikan.</p>
                        </div>
                    </article>
                </div>
            </div>
        </section>

        <section class="portal-section portal-section-alt" id="berita" aria-labelledby="news-title">
            <div class="portal-shell">
                <div class="portal-news scroll-reveal">
                    <div class="portal-news-art" role="img" aria-label="Ilustrasi warga berkegiatan bersama"></div>
                    <div class="portal-news-copy">
                        <p class="portal-kicker">Kabar dan kegiatan</p>
                        <h3 id="news-title">Cerita Mojosari, dibagikan dari waktu ke waktu.</h3>
                        <p>
                            Bagian ini menjadi ruang untuk informasi dan kegiatan terbaru. Konten akan tampil setelah dipublikasikan melalui pengelolaan portal.
                        </p>
                        <span class="portal-news-note">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M4 5.5A2.5 2.5 0 0 1 6.5 3H20v17H6.5A2.5 2.5 0 0 1 4 17.5zM4 17.5A2.5 2.5 0 0 1 6.5 15H20M8 7h8M8 10h6" />
                            </svg>
                            Informasi resmi Mojosari
                        </span>
                    </div>
                </div>
            </div>
        </section>

        <section class="portal-section" id="galeri" aria-labelledby="gallery-title">
            <div class="portal-shell">
                <div class="portal-section-heading">
                    <p class="portal-kicker">Potret dan suasana</p>
                    <h2 id="gallery-title">Galeri Mojosari</h2>
                    <p>Ruang dokumentasi visual untuk merekam momen dan kegiatan masyarakat.</p>
                </div>
                <div class="portal-gallery">
                    <figure class="scroll-reveal" tabindex="0">
                        <img src="https://images.unsplash.com/photo-1500382017468-9049fed747ef?auto=format&fit=crop&w=1000&q=80" alt="Ilustrasi hamparan alam pedesaan" loading="lazy">
                        <figcaption>
                            <strong>Suasana alam</strong>
                            <span>Ilustrasi pemandangan alam dan ruang terbuka.</span>
                        </figcaption>
                    </figure>
                    <figure class="scroll-reveal" tabindex="0">
                        <img src="https://images.unsplash.com/photo-1528605248644-14dd04022da1?auto=format&fit=crop&w=800&q=80" alt="Ilustrasi kebersamaan warga" loading="lazy">
                        <figcaption>
                            <strong>Kebersamaan warga</strong>
                            <span>Ilustrasi momen berkumpul dan berbagi cerita.</span>
                        </figcaption>
                    </figure>
                    <figure class="scroll-reveal" tabindex="0">
                        <img src="https://images.unsplash.com/photo-1556761175-b413da4baf72?auto=format&fit=crop&w=800&q=80" alt="Ilustrasi aktivitas usaha lokal" loading="lazy">
                        <figcaption>
                            <strong>Aktivitas lokal</strong>
                            <span>Ilustrasi kegiatan usaha dan karya masyarakat.</span>
                        </figcaption>
                    </figure>
                </div>
            </div>
        </section>

        <section class="portal-section portal-section-alt" id="kontak" aria-labelledby="contact-title">
            <div class="portal-shell">
                <div class="portal-contact scroll-reveal">
                    <div>
                        <p class="portal-kicker">Mari terhubung</p>
                        <h2 id="contact-title">Punya informasi atau cerita untuk Mojosari?</h2>
                        <p>Pengelola dapat memperbarui informasi portal melalui halaman admin.</p>
                    </div>
                    <a class="portal-button" href="{{ route('guest.auth.login') }}">
                        Masuk Admin
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M5 12h14M13 6l6 6-6 6" />
                        </svg>
                    </a>
                </div>
            </div>
        </section>
    </main>

    <footer class="portal-footer">
        <div class="portal-shell">
            <div class="portal-footer-main">
                <div class="portal-footer-about">
                    <a class="portal-footer-brand" href="#beranda">
                        <span class="portal-footer-mark" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M4 19c4-5 7-7 11-8M9 19c2-3 5-5 10-6M5 10c3 0 5 1 7 3M10 5c0 3 1 5 3 7" />
                                <path d="M14 4c3 1 5 3 6 6-3 0-5-1-7-3" />
                            </svg>
                        </span>
                        <span>MOJOSARI<small>PORTAL DIGITAL</small></span>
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
                        <li><a href="#profil">Profil Mojosari</a></li>
                        <li><a href="#potensi">Potensi lokal</a></li>
                        <li><a href="#umkm">UMKM</a></li>
                        <li><a href="#fasilitas">Fasilitas</a></li>
                        <li><a href="#galeri">Galeri</a></li>
                    </ul>
                </div>

                <div>
                    <h2 class="portal-footer-heading">Navigasi</h2>
                    <ul class="portal-footer-list">
                        <li><a href="#beranda">Beranda</a></li>
                        <li><a href="#profil">Tentang Mojosari</a></li>
                        <li><a href="#potensi">Usaha warga</a></li>
                        <li><a href="#kontak">Hubungi pengelola</a></li>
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
            </div>

            <section class="portal-footer-map" aria-labelledby="footer-map-title">
                <div class="portal-footer-map-frame">
                    <iframe
                        title="Peta wilayah Padukuhan Mojosari"
                        src="https://www.google.com/maps?q=Kelurahan%20Hargosari%2C%20Tanjungsari%2C%20Gunungkidul&ll=-8.0532506%2C110.6258312&z=15&output=embed"
                        loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade"
                        allowfullscreen>
                    </iframe>
                </div>
                <div class="portal-footer-location">
                    <h2 class="portal-footer-heading" id="footer-map-title">Wilayah Mojosari</h2>
                    <p class="portal-footer-location-address">
                        <strong>Padukuhan Mojosari</strong>
                        Kalurahan Hargosari, Kapanewon Tanjungsari, Kabupaten Gunungkidul, Daerah Istimewa Yogyakarta
                    </p>
                    <a class="portal-footer-location-link"
                        href="https://maps.app.goo.gl/7tex3GUBe3dqxuqu9"
                        target="_blank"
                        rel="noopener noreferrer">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M12 21s7-4.4 7-11a7 7 0 1 0-14 0c0 6.6 7 11 7 11Z" />
                            <circle cx="12" cy="10" r="2.3" />
                        </svg>
                        Buka di Google Maps
                    </a>
                </div>
            </section>

            <div class="portal-footer-bottom">
                <p>&copy; {{ date('Y') }} Portal Mojosari. Seluruh hak cipta dilindungi.</p>
                <div class="portal-footer-bottom-links">
                    <a href="#kontak">Hubungi pengelola</a>
                    <a class="portal-back-to-top" href="#beranda">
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

        const reduceMotion = window.matchMedia && window.matchMedia("(prefers-reduced-motion: reduce)").matches;
        const hero = document.querySelector(".portal-hero");

        if (hero && !reduceMotion) {
            let heroFrame = 0;
            const updateHeroScroll = () => {
                heroFrame = 0;
                const progress = Math.min(Math.max(window.scrollY / hero.offsetHeight, 0), 1);
                const textFadeDistance = hero.offsetHeight * 0.42;
                const textFadeProgress = Math.min(Math.max(window.scrollY / textFadeDistance, 0), 1);
                hero.style.setProperty("--hero-sink", `${progress * hero.offsetHeight * 1.35}px`);
                hero.style.setProperty("--hero-opacity", String(1 - textFadeProgress));
                hero.style.setProperty("--hero-background-shift", `${progress * 100}px`);
            };
            const scheduleHeroScrollUpdate = () => {
                if (!heroFrame) {
                    heroFrame = window.requestAnimationFrame(updateHeroScroll);
                }
            };

            window.addEventListener("scroll", scheduleHeroScrollUpdate, { passive: true });
            window.addEventListener("resize", scheduleHeroScrollUpdate);
            scheduleHeroScrollUpdate();
        }

        const revealItems = document.querySelectorAll(".scroll-reveal");
        if (!reduceMotion && "IntersectionObserver" in window && revealItems.length > 0) {
            document.documentElement.classList.add("reveal-ready");
            const revealObserver = new IntersectionObserver((entries) => {
                entries.forEach((entry) => {
                    entry.target.classList.toggle("is-visible", entry.isIntersecting);
                });
            }, {
                threshold: 0.16,
                rootMargin: "0px 0px -24px 0px",
            });

            revealItems.forEach((item) => revealObserver.observe(item));
        }
    </script>
</body>

</html>
