    @extends('layouts.app')

    @section('title', 'Cerita Lebaran — Ramadhan Kareem')

    @section('styles')
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,600;1,300;1,400&family=DM+Sans:wght@300;400;500;600&family=Amiri&display=swap" rel="stylesheet">

    <style>
        /* ===== SHARED CSS VARIABLES (used by home + sidebar) ===== */
        :root {
            /* New minimal palette */
            --ink: #0f1419;
            --ink-soft: #3a4450;
            --ink-muted: #8a9aaa;
            --paper: #f7f9f8;
            --paper-alt: #eef2f1;
            --teal: #2a8f9e;
            --teal-pale: #e6f4f6;
            --gold: #b08d57;
            --gold-pale: #f5eedf;
            --line: rgba(15, 20, 25, 0.08);

            /* Aliases so sidebar still works */
            --teal-mid: #2a9dab;
            --teal-deep: #1a6b7a;
            --teal-light: #a7d8db;
            --dark: #0f1419;
            --text-body: #3a4450;
            --radius-lg: 20px;
            --radius-xl: 32px;
            --ease-out: cubic-bezier(0.16, 1, 0.3, 1);
        }

        /* ===== RESET ===== */
        *,
        *::before,
        *::after {
            box-sizing: border-box;
        }

        /* ===== PARTICLE CANVAS ===== */
        #particle-canvas {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            z-index: 0;
            opacity: 0.5;
        }

        /* ===== SCROLL REVEAL ===== */
        .reveal {
            opacity: 0;
            transform: translateY(40px);
            transition: opacity 0.85s var(--ease-out), transform 0.85s var(--ease-out);
        }

        .reveal.revealed {
            opacity: 1;
            transform: translateY(0);
        }

        .reveal-left {
            transform: translateX(-40px);
        }

        .reveal-right {
            transform: translateX(40px);
        }

        .reveal-left.revealed,
        .reveal-right.revealed {
            transform: translateX(0);
        }

        .reveal-scale {
            transform: scale(0.92);
        }

        .reveal-scale.revealed {
            transform: scale(1);
        }

        .rd1 {
            transition-delay: 0.08s;
        }

        .rd2 {
            transition-delay: 0.16s;
        }

        .rd3 {
            transition-delay: 0.24s;
        }

        .rd4 {
            transition-delay: 0.32s;
        }

        .rd5 {
            transition-delay: 0.42s;
        }

        /* ===== HERO ===== */
        .hero {
            position: relative;
            min-height: 100vh;
            display: flex;
            align-items: center;
            padding: 100px 60px 80px;
            overflow: hidden;
            background: var(--paper);
            z-index: 1;
        }

        /* Animated mesh blobs */
        .hero-blob {
            position: absolute;
            border-radius: 50%;
            pointer-events: none;
            filter: blur(70px);
        }

        .hero-blob-1 {
            width: 560px;
            height: 560px;
            background: radial-gradient(circle, rgba(42, 143, 158, 0.1), transparent 70%);
            top: -100px;
            right: 5%;
            animation: blobDrift1 12s ease-in-out infinite;
        }

        .hero-blob-2 {
            width: 380px;
            height: 380px;
            background: radial-gradient(circle, rgba(176, 141, 87, 0.08), transparent 70%);
            bottom: 0;
            left: 10%;
            animation: blobDrift2 15s ease-in-out infinite;
        }

        .hero-blob-3 {
            width: 260px;
            height: 260px;
            background: radial-gradient(circle, rgba(42, 143, 158, 0.06), transparent 70%);
            top: 40%;
            left: 35%;
            animation: blobDrift3 10s ease-in-out infinite;
        }

        @keyframes blobDrift1 {

            0%,
            100% {
                transform: translate(0, 0) scale(1);
            }

            33% {
                transform: translate(-30px, 40px) scale(1.06);
            }

            66% {
                transform: translate(20px, -20px) scale(0.95);
            }
        }

        @keyframes blobDrift2 {

            0%,
            100% {
                transform: translate(0, 0) scale(1);
            }

            50% {
                transform: translate(40px, -30px) scale(1.08);
            }
        }

        @keyframes blobDrift3 {

            0%,
            100% {
                transform: translate(0, 0);
            }

            50% {
                transform: translate(-20px, 25px);
            }
        }

        /* Horizontal shimmer line */
        .hero-shimmer {
            position: absolute;
            top: 0;
            left: -100%;
            width: 60%;
            height: 1px;
            background: linear-gradient(90deg, transparent, rgba(42, 143, 158, 0.25), transparent);
            animation: shimmerLine 6s ease-in-out infinite;
        }

        @keyframes shimmerLine {
            0% {
                left: -60%;
                top: 30%;
            }

            100% {
                left: 120%;
                top: 68%;
            }
        }

        .hero-layout {
            display: grid;
            grid-template-columns: 1fr 480px;
            gap: 60px;
            align-items: center;
            width: 100%;
            max-width: 1200px;
            margin: 0 auto;
            position: relative;
            z-index: 2;
        }

        /* ── Hero Text ── */
        .hero-eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            font-family: 'DM Sans', sans-serif;
            font-size: 0.68rem;
            font-weight: 500;
            letter-spacing: 2.5px;
            text-transform: uppercase;
            color: var(--teal);
            margin-bottom: 22px;
        }

        .hero-eyebrow span {
            display: block;
            width: 28px;
            height: 1px;
            background: var(--teal);
            opacity: 0.5;
        }

        .hero-title {
            font-family: 'Cormorant Garamond', serif;
            font-weight: 300;
            font-size: clamp(3rem, 5.5vw, 5rem);
            line-height: 1.05;
            color: var(--ink);
            margin-bottom: 28px;
            letter-spacing: -0.02em;
        }

        .hero-title strong {
            font-weight: 600;
            color: var(--teal);
            display: block;
        }

        .hero-title em {
            font-style: italic;
            color: var(--gold);
        }

        .hero-desc {
            font-family: 'DM Sans', sans-serif;
            font-size: 0.95rem;
            line-height: 1.95;
            color: var(--ink-soft);
            max-width: 400px;
            margin-bottom: 36px;
            font-weight: 300;
        }

        .hero-actions {
            display: flex;
            gap: 14px;
            flex-wrap: wrap;
            margin-bottom: 48px;
        }

        .btn-primary {
            padding: 14px 32px;
            background: var(--ink);
            color: white;
            border: none;
            border-radius: 100px;
            font-family: 'DM Sans', sans-serif;
            font-size: 0.85rem;
            font-weight: 500;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: background 0.3s, transform 0.3s var(--ease-out), box-shadow 0.3s;
            letter-spacing: 0.3px;
            position: relative;
            overflow: hidden;
        }

        .btn-primary::after {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(135deg, transparent 40%, rgba(255, 255, 255, 0.08));
            opacity: 0;
            transition: opacity 0.3s;
        }

        .btn-primary:hover {
            background: var(--teal);
            transform: translateY(-2px);
            box-shadow: 0 12px 32px rgba(42, 143, 158, 0.28);
        }

        .btn-primary:hover::after {
            opacity: 1;
        }

        .btn-outline {
            padding: 14px 32px;
            background: transparent;
            color: var(--ink);
            border: 1.5px solid rgba(15, 20, 25, 0.15);
            border-radius: 100px;
            font-family: 'DM Sans', sans-serif;
            font-size: 0.85rem;
            font-weight: 500;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s var(--ease-out);
        }

        .btn-outline:hover {
            border-color: var(--teal);
            color: var(--teal);
            transform: translateY(-2px);
        }

        /* Stats */
        .hero-stats {
            display: flex;
            gap: 0;
            border-top: 1px solid var(--line);
            padding-top: 30px;
        }

        .stat-item {
            flex: 1;
            padding-right: 24px;
            border-right: 1px solid var(--line);
            margin-right: 24px;
        }

        .stat-item:last-child {
            border-right: none;
            margin-right: 0;
            padding-right: 0;
        }

        .stat-num {
            font-family: 'Cormorant Garamond', serif;
            font-size: 2.2rem;
            font-weight: 600;
            color: var(--ink);
            display: block;
            line-height: 1;
            margin-bottom: 4px;
        }

        .stat-label {
            font-family: 'DM Sans', sans-serif;
            font-size: 0.66rem;
            color: var(--ink-muted);
            text-transform: uppercase;
            letter-spacing: 1.5px;
            font-weight: 500;
        }

        /* ── Mosque Visual ── */
        .hero-visual {
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .mosque-wrap {
            position: relative;
            width: 100%;
        }

        .mosque-wrap svg {
            width: 100%;
            filter: drop-shadow(0 32px 60px rgba(26, 107, 122, 0.18));
            animation: floatMosque 6s ease-in-out infinite;
        }

        @keyframes floatMosque {

            0%,
            100% {
                transform: translateY(0);
            }

            50% {
                transform: translateY(-16px);
            }
        }

        .mosque-glow {
            position: absolute;
            bottom: -24px;
            left: 50%;
            transform: translateX(-50%);
            width: 300px;
            height: 56px;
            background: radial-gradient(ellipse, rgba(42, 143, 158, 0.22), transparent 70%);
            border-radius: 50%;
            animation: glowPulse 6s ease-in-out infinite;
        }

        @keyframes glowPulse {

            0%,
            100% {
                opacity: 0.55;
                transform: translateX(-50%) scaleX(1);
            }

            50% {
                opacity: 1;
                transform: translateX(-50%) scaleX(1.12);
            }
        }

        /* Orbiting dots around mosque */
        .orbit-ring {
            position: absolute;
            top: 50%;
            left: 50%;
            border-radius: 50%;
            border: 1px dashed rgba(42, 143, 158, 0.2);
            transform: translate(-50%, -50%);
            pointer-events: none;
        }

        .orbit-ring-1 {
            width: 340px;
            height: 340px;
            animation: orbitSpin 20s linear infinite;
        }

        .orbit-ring-2 {
            width: 420px;
            height: 420px;
            animation: orbitSpin 30s linear infinite reverse;
        }

        @keyframes orbitSpin {
            from {
                transform: translate(-50%, -50%) rotate(0deg);
            }

            to {
                transform: translate(-50%, -50%) rotate(360deg);
            }
        }

        .orbit-dot {
            position: absolute;
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: var(--teal);
            opacity: 0.5;
        }

        .orbit-ring-1 .orbit-dot {
            top: -3px;
            left: 50%;
        }

        .orbit-ring-2 .orbit-dot {
            top: 50%;
            right: -3px;
            background: var(--gold);
        }

        /* ===== DIVIDER ===== */
        .divider {
            height: 1px;
            background: var(--line);
            margin: 0 60px;
        }

        /* ===== SECTION BASE ===== */
        .section {
            padding: 96px 60px;
            position: relative;
            z-index: 1;
            background: var(--paper);
        }

        .section.alt {
            background: var(--paper-alt);
        }

        .section-inner {
            max-width: 1100px;
            margin: 0 auto;
        }

        .section-eyebrow {
            font-family: 'DM Sans', sans-serif;
            font-size: 0.68rem;
            font-weight: 500;
            letter-spacing: 2.5px;
            text-transform: uppercase;
            color: var(--teal);
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 14px;
        }

        .section-eyebrow::after {
            content: '';
            display: block;
            height: 1px;
            width: 36px;
            background: var(--teal);
            opacity: 0.4;
        }

        .section-title {
            font-family: 'Cormorant Garamond', serif;
            font-size: clamp(2rem, 3.5vw, 2.8rem);
            font-weight: 300;
            color: var(--ink);
            line-height: 1.15;
            letter-spacing: -0.02em;
        }

        .section-title em {
            font-style: italic;
            color: var(--teal);
            font-weight: 400;
        }

        /* ===== CERITA ===== */
        .cerita-grid {
            display: grid;
            grid-template-columns: 260px 1fr;
            gap: 0;
            margin-top: 52px;
        }

        .cerita-nav {
            position: sticky;
            top: 80px;
            height: fit-content;
            padding-right: 44px;
            border-right: 1px solid var(--line);
        }

        .cerita-nav-item {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            padding: 14px 0;
            cursor: pointer;
            border-bottom: 1px solid var(--line);
            transition: color 0.2s;
        }

        .cerita-nav-item:last-child {
            border-bottom: none;
        }

        .cerita-nav-dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: var(--ink-muted);
            flex-shrink: 0;
            margin-top: 5px;
            transition: background 0.25s, transform 0.25s;
        }

        .cerita-nav-item.active .cerita-nav-dot,
        .cerita-nav-item:hover .cerita-nav-dot {
            background: var(--teal);
            transform: scale(1.5);
        }

        .cerita-nav-label {
            font-family: 'DM Sans', sans-serif;
            font-size: 0.76rem;
            color: var(--ink-muted);
            font-weight: 400;
            line-height: 1.4;
            transition: color 0.2s;
        }

        .cerita-nav-item.active .cerita-nav-label,
        .cerita-nav-item:hover .cerita-nav-label {
            color: var(--ink);
        }

        .cerita-content {
            padding-left: 52px;
        }

        .cerita-block {
            padding-bottom: 60px;
            border-bottom: 1px solid var(--line);
            margin-bottom: 60px;
        }

        .cerita-block:last-child {
            border-bottom: none;
            margin-bottom: 0;
            padding-bottom: 0;
        }

        .cerita-tag {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            font-family: 'DM Sans', sans-serif;
            font-size: 0.67rem;
            font-weight: 500;
            letter-spacing: 2px;
            text-transform: uppercase;
            color: var(--gold);
            margin-bottom: 14px;
        }

        .cerita-block h3 {
            font-family: 'Cormorant Garamond', serif;
            font-size: 1.75rem;
            font-weight: 400;
            color: var(--ink);
            margin-bottom: 18px;
            line-height: 1.2;
        }

        .cerita-block p {
            font-family: 'DM Sans', sans-serif;
            font-size: 0.91rem;
            line-height: 2;
            color: var(--ink-soft);
            font-weight: 300;
        }

        .cerita-block p+p {
            margin-top: 14px;
        }

        .cerita-quote {
            margin: 28px 0;
            padding: 26px 30px;
            border-left: 2px solid var(--gold);
            background: var(--gold-pale);
            border-radius: 0 var(--radius-lg) var(--radius-lg) 0;
            position: relative;
            overflow: hidden;
        }

        .cerita-quote::before {
            content: '"';
            position: absolute;
            top: -12px;
            left: 16px;
            font-family: 'Cormorant Garamond', serif;
            font-size: 5rem;
            color: var(--gold);
            opacity: 0.12;
            line-height: 1;
        }

        .cerita-quote p {
            font-family: 'Cormorant Garamond', serif;
            font-style: italic;
            font-size: 1.12rem;
            color: var(--ink);
            line-height: 1.7;
            position: relative;
        }

        /* ===== TRADISI ===== */
        .tradisi-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 1px;
            background: var(--line);
            border: 1px solid var(--line);
            border-radius: var(--radius-xl);
            overflow: hidden;
            margin-top: 48px;
        }

        .tradisi-card {
            background: var(--paper);
            padding: 34px 26px;
            transition: background 0.3s;
            position: relative;
            overflow: hidden;
        }

        .tradisi-card-bg {
            position: absolute;
            bottom: -12px;
            right: -12px;
            font-size: 5.5rem;
            opacity: 0.04;
            line-height: 1;
            transition: opacity 0.3s, transform 0.4s var(--ease-out);
            pointer-events: none;
        }

        .tradisi-card:hover {
            background: var(--teal-pale);
        }

        .tradisi-card:hover .tradisi-card-bg {
            opacity: 0.09;
            transform: scale(1.12) rotate(8deg);
        }

        .tradisi-emoji {
            font-size: 1.5rem;
            margin-bottom: 14px;
            display: block;
        }

        .tradisi-card h3 {
            font-family: 'Cormorant Garamond', serif;
            font-size: 1.08rem;
            font-weight: 600;
            color: var(--ink);
            margin-bottom: 8px;
        }

        .tradisi-card p {
            font-family: 'DM Sans', sans-serif;
            font-size: 0.79rem;
            line-height: 1.75;
            color: var(--ink-soft);
            font-weight: 300;
        }

        /* ===== GALERI ===== */
        .gallery-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 12px;
            margin-top: 44px;
        }

        .gallery-item {
            position: relative;
            border-radius: var(--radius-lg);
            overflow: hidden;
            aspect-ratio: 1;
            background: var(--paper-alt);
            cursor: pointer;
            transition: transform 0.5s var(--ease-out), box-shadow 0.5s;
        }

        .gallery-item:hover {
            transform: scale(0.97);
            box-shadow: 0 20px 50px rgba(15, 20, 25, 0.12);
        }

        .gallery-item.wide {
            grid-column: span 2;
            aspect-ratio: 2/1;
        }

        .gallery-item img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.7s var(--ease-out), opacity 0.4s;
            opacity: 0;
        }

        .gallery-item img.loaded {
            opacity: 1;
        }

        .gallery-item:hover img {
            transform: scale(1.07);
        }

        .gallery-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(180deg, transparent 48%, rgba(15, 20, 25, 0.62) 100%);
            opacity: 0;
            transition: opacity 0.35s;
            display: flex;
            align-items: flex-end;
            padding: 16px;
        }

        .gallery-item:hover .gallery-overlay {
            opacity: 1;
        }

        .gallery-caption {
            font-family: 'DM Sans', sans-serif;
            color: white;
            font-size: 0.77rem;
            font-weight: 500;
        }

        .photo-placeholder {
            width: 100%;
            height: 100%;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 10px;
            background: var(--paper-alt);
        }

        .ph-icon {
            font-size: 2rem;
            opacity: 0.32;
        }

        .ph-text {
            font-family: 'DM Sans', sans-serif;
            font-size: 0.71rem;
            color: var(--ink-muted);
            text-align: center;
            line-height: 1.5;
            padding: 0 14px;
        }

        /* ===== VIDEO ===== */
        .video-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
            margin-top: 44px;
        }

        .video-card {
            border-radius: var(--radius-lg);
            overflow: hidden;
            background: var(--ink);
            position: relative;
            aspect-ratio: 16/9;
            cursor: pointer;
            transition: transform 0.4s var(--ease-out), box-shadow 0.4s;
        }

        .video-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 24px 56px rgba(15, 20, 25, 0.18);
        }

        .video-thumb {
            width: 100%;
            height: 100%;
            object-fit: cover;
            opacity: 0.62;
            transition: opacity 0.3s, transform 0.6s var(--ease-out);
        }

        .video-card:hover .video-thumb {
            opacity: 0.44;
            transform: scale(1.06);
        }

        .video-placeholder {
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, #1a2a35, var(--ink));
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 10px;
            color: rgba(255, 255, 255, 0.28);
        }

        .video-play-btn {
            position: absolute;
            inset: 0;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 12px;
        }

        .video-play-circle {
            width: 52px;
            height: 52px;
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(8px);
            border: 1.5px solid rgba(255, 255, 255, 0.28);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
            color: white;
            transition: all 0.3s var(--ease-out);
        }

        .video-card:hover .video-play-circle {
            background: var(--teal);
            border-color: var(--teal);
            transform: scale(1.18);
        }

        .video-label {
            font-family: 'DM Sans', sans-serif;
            font-size: 0.79rem;
            font-weight: 500;
            color: rgba(255, 255, 255, 0.82);
        }

        /* ===== PANDUAN ===== */
        .panduan-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 18px;
            margin-top: 44px;
        }

        .panduan-card {
            background: white;
            border: 1px solid var(--line);
            border-radius: var(--radius-lg);
            padding: 30px;
        }

        .panduan-card h3 {
            font-family: 'Cormorant Garamond', serif;
            font-size: 1.12rem;
            font-weight: 600;
            color: var(--ink);
            margin-bottom: 14px;
        }

        .panduan-card ol {
            font-family: 'DM Sans', sans-serif;
            font-size: 0.79rem;
            line-height: 1.95;
            color: var(--ink-soft);
            padding-left: 17px;
            font-weight: 300;
        }

        .code-block {
            margin-top: 14px;
            background: var(--paper-alt);
            border-radius: 10px;
            padding: 12px 16px;
            font-family: 'DM Mono', 'Fira Code', monospace;
            font-size: 0.71rem;
            color: var(--teal);
            line-height: 1.7;
            border: 1px solid var(--line);
        }

        code {
            font-family: 'DM Mono', 'Fira Code', monospace;
            background: var(--teal-pale);
            color: var(--teal);
            padding: 1px 5px;
            border-radius: 4px;
            font-size: 0.85em;
        }

        /* ===== LIGHTBOX ===== */
        .lightbox {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(15, 20, 25, 0.94);
            z-index: 2000;
            align-items: center;
            justify-content: center;
            backdrop-filter: blur(14px);
        }

        .lightbox.active {
            display: flex;
            animation: fadeIn 0.3s ease;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
            }

            to {
                opacity: 1;
            }
        }

        .lightbox img {
            max-width: 88%;
            max-height: 80vh;
            border-radius: var(--radius-lg);
            box-shadow: 0 40px 100px rgba(0, 0, 0, 0.5);
        }

        .lightbox-close {
            position: absolute;
            top: 22px;
            right: 22px;
            color: rgba(255, 255, 255, 0.55);
            font-size: 1rem;
            cursor: pointer;
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.12);
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.2s;
            font-family: 'DM Sans', sans-serif;
        }

        .lightbox-close:hover {
            background: rgba(255, 255, 255, 0.18);
            color: white;
        }

        /* ===== VIDEO MODAL ===== */
        .video-modal {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(15, 20, 25, 0.94);
            z-index: 2000;
            align-items: center;
            justify-content: center;
            backdrop-filter: blur(14px);
        }

        .video-modal.active {
            display: flex;
            animation: fadeIn 0.3s ease;
        }

        .video-modal-inner {
            width: 90%;
            max-width: 820px;
            background: #111820;
            border-radius: var(--radius-xl);
            overflow: hidden;
            position: relative;
            box-shadow: 0 40px 100px rgba(0, 0, 0, 0.5);
        }

        .video-modal-inner video,
        .video-modal-inner iframe {
            width: 100%;
            aspect-ratio: 16/9;
            display: block;
            border: none;
        }

        .video-modal-info {
            padding: 18px 22px;
            color: white;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .video-modal-title {
            font-family: 'Cormorant Garamond', serif;
            font-size: 1.05rem;
        }

        .video-modal-sub {
            font-family: 'DM Sans', sans-serif;
            font-size: 0.7rem;
            opacity: 0.38;
        }

        .vm-close {
            position: absolute;
            top: 13px;
            right: 13px;
            color: rgba(255, 255, 255, 0.55);
            font-size: 1rem;
            cursor: pointer;
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            width: 36px;
            height: 36px;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.2s;
            z-index: 10;
            font-family: 'DM Sans', sans-serif;
        }

        .vm-close:hover {
            background: rgba(255, 255, 255, 0.18);
            color: white;
        }

        /* ===== RESPONSIVE ===== */
        @media (max-width: 960px) {
            .hero {
                padding: 72px 28px 60px;
                min-height: auto;
            }

            .hero-layout {
                grid-template-columns: 1fr;
                gap: 48px;
            }

            .hero-visual {
                max-width: 340px;
                margin: 0 auto;
            }

            .orbit-ring-1,
            .orbit-ring-2 {
                display: none;
            }

            .section {
                padding: 64px 28px;
            }

            .divider {
                margin: 0 28px;
            }

            .cerita-grid {
                grid-template-columns: 1fr;
            }

            .cerita-nav {
                display: none;
            }

            .cerita-content {
                padding-left: 0;
            }

            .tradisi-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .video-grid {
                grid-template-columns: 1fr;
            }

            .panduan-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 600px) {
            .hero-title {
                font-size: 2.5rem;
            }

            .gallery-grid {
                grid-template-columns: 1fr 1fr;
            }

            .gallery-item.wide {
                grid-column: span 2;
                aspect-ratio: 2/1;
            }

            .tradisi-grid {
                grid-template-columns: 1fr;
            }

            .hero-stats {
                flex-wrap: wrap;
                gap: 18px;
            }

            .stat-item {
                border-right: none;
                margin-right: 0;
                flex: 0 0 44%;
            }
        }
    </style>

    {{-- ===== MODAL UCAPAN GLOBAL ===== --}}
    <div class="modal-overlay" id="ucapanModal" onclick="closeUcapan(event)">
        <div class="modal-box">
            <span class="modal-emoji">🌙✨</span>
            <h3 class="modal-title">Selamat Hari Raya</h3>
            <div class="modal-arabic">عِيدٌ مُبَارَكٌ</div>
            <p class="modal-text">
                Taqabbalallahu minna wa minkum.<br>
                Semoga Allah menerima amal ibadah kita semua.<br><br>
                <strong>Mohon Maaf Lahir & Batin 🙏</strong>
            </p>
            <button class="modal-close" onclick="closeUcapan()">Aamiin, Terima Kasih ✨</button>
        </div>
    </div>
    @endsection

    {{-- ==================== HERO ==================== --}}
    @section('hero')

    <canvas id="particle-canvas"></canvas>

    <section class="hero" id="beranda">

        {{-- Animated background blobs --}}
        <div class="hero-blob hero-blob-1"></div>
        <div class="hero-blob hero-blob-2"></div>
        <div class="hero-blob hero-blob-3"></div>
        <div class="hero-shimmer"></div>

        <div class="hero-layout">

            {{-- Left: Text --}}
            <div class="hero-text">
                <div class="hero-eyebrow reveal">
                    <span></span>
                    Ramadhan 1447 H
                </div>

                <h1 class="hero-title reveal rd1">
                    Selamat Hari Raya<br>
                    <strong>Idul Fitri</strong>
                    <em>1447 H</em>
                </h1>

                <p class="hero-desc reveal rd2">
                    Sebuah perjalanan hati dari fajar Ramadhan hingga kegembiraan Idul Fitri — kenangan yang selalu dirindukan, momen-momen yang tak tergantikan.
                </p>

                <div class="hero-actions reveal rd3">
                    <a href="#cerita" class="btn-primary">Baca Cerita →</a>
                    <a href="#galeri" class="btn-outline">Lihat Galeri</a>
                </div>

                <div class="hero-stats reveal rd4">
                    <div class="stat-item">
                        <span class="stat-num">30</span>
                        <span class="stat-label">Hari Puasa</span>
                    </div>
                    <div class="stat-item">
                        <span class="stat-num">5</span>
                        <span class="stat-label">Cerita</span>
                    </div>
                    <div class="stat-item">
                        <span class="stat-num">4</span>
                        <span class="stat-label">Foto</span>
                    </div>
                    <div class="stat-item">
                        <span class="stat-num">2</span>
                        <span class="stat-label">Video</span>
                    </div>
                </div>
            </div>

            {{-- Right: Mosque + orbiting rings --}}
            <div class="hero-visual reveal reveal-right rd2">
                <div class="mosque-wrap">

                    {{-- Orbiting rings --}}
                    <div class="orbit-ring orbit-ring-1">
                        <div class="orbit-dot"></div>
                    </div>
                    <div class="orbit-ring orbit-ring-2">
                        <div class="orbit-dot"></div>
                    </div>

                    <svg viewBox="0 0 440 420" xmlns="http://www.w3.org/2000/svg" fill="none">
                        <defs>
                            <radialGradient id="skyG" cx="50%" cy="40%" r="60%">
                                <stop offset="0%" stop-color="#e6f4f6" stop-opacity="0.7" />
                                <stop offset="100%" stop-color="#f7f9f8" stop-opacity="0" />
                            </radialGradient>
                            <radialGradient id="domeG" cx="38%" cy="28%" r="70%">
                                <stop offset="0%" stop-color="#3db5c5" />
                                <stop offset="100%" stop-color="#1a6b7a" />
                            </radialGradient>
                            <filter id="glow">
                                <feGaussianBlur stdDeviation="3" result="blur" />
                                <feMerge>
                                    <feMergeNode in="blur" />
                                    <feMergeNode in="SourceGraphic" />
                                </feMerge>
                            </filter>
                        </defs>

                        <ellipse cx="220" cy="388" rx="210" ry="28" fill="url(#skyG)" />
                        <circle cx="352" cy="56" r="35" fill="#ddeef0" opacity="0.5" />
                        <path d="M360 37 A25 25 0 1 1 360 77 A19 19 0 1 0 360 37Z" fill="#b0d8dd" />

                        {{-- Stars --}}
                        <circle cx="88" cy="64" r="2.5" fill="#b08d57" opacity="0.6" />
                        <circle cx="172" cy="40" r="1.8" fill="#b08d57" opacity="0.5" />
                        <circle cx="58" cy="105" r="1.4" fill="#b08d57" opacity="0.4" />
                        <circle cx="282" cy="30" r="2" fill="#b08d57" opacity="0.55" />
                        <circle cx="132" cy="20" r="1.2" fill="#b08d57" opacity="0.35" />

                        {{-- Ground --}}
                        <rect x="20" y="350" width="400" height="36" rx="10" fill="#cce4e8" opacity="0.32" />
                        <ellipse cx="220" cy="368" rx="186" ry="17" fill="#a8d4d8" opacity="0.2" />

                        {{-- Trees --}}
                        <rect x="52" y="286" width="9" height="68" rx="4" fill="#2a9dab" opacity="0.42" />
                        <ellipse cx="56" cy="273" rx="23" ry="28" fill="#2a9dab" opacity="0.32" />
                        <rect x="370" y="294" width="9" height="60" rx="4" fill="#2a9dab" opacity="0.42" />
                        <ellipse cx="374" cy="282" rx="19" ry="22" fill="#2a9dab" opacity="0.32" />

                        {{-- Main building --}}
                        <rect x="116" y="240" width="188" height="116" rx="4" fill="#1a6b7a" />

                        {{-- Main dome --}}
                        <ellipse cx="210" cy="240" rx="94" ry="57" fill="url(#domeG)" />
                        <ellipse cx="210" cy="196" rx="60" ry="37" fill="#2a9dab" />
                        <ellipse cx="210" cy="165" rx="35" ry="23" fill="#1a6b7a" />

                        {{-- Gold crescent --}}
                        <path d="M206 145 A14 14 0 1 1 206 171 A10 10 0 1 0 206 145Z" fill="#b08d57" filter="url(#glow)" />
                        <circle cx="219" cy="143" r="3" fill="#b08d57" opacity="0.7" />

                        {{-- Outer minarets --}}
                        <rect x="88" y="210" width="28" height="146" rx="4" fill="#2a9dab" />
                        <ellipse cx="102" cy="210" rx="14" ry="8" fill="#1a6b7a" />
                        <polygon points="102,184 94,210 110,210" fill="#1a6b7a" />
                        <circle cx="102" cy="182" r="5.5" fill="#b08d57" filter="url(#glow)" />

                        <rect x="304" y="210" width="28" height="146" rx="4" fill="#2a9dab" />
                        <ellipse cx="318" cy="210" rx="14" ry="8" fill="#1a6b7a" />
                        <polygon points="318,184 310,210 326,210" fill="#1a6b7a" />
                        <circle cx="318" cy="182" r="5.5" fill="#b08d57" filter="url(#glow)" />

                        {{-- Inner minarets --}}
                        <rect x="144" y="250" width="14" height="106" rx="3" fill="#0d3d47" />
                        <polygon points="151,234 144,250 158,250" fill="#0d3d47" />
                        <circle cx="151" cy="232" r="4" fill="#b08d57" />

                        <rect x="262" y="250" width="14" height="106" rx="3" fill="#0d3d47" />
                        <polygon points="269,234 262,250 276,250" fill="#0d3d47" />
                        <circle cx="269" cy="232" r="4" fill="#b08d57" />

                        {{-- Entrance arch --}}
                        <rect x="188" y="286" width="44" height="70" rx="22 22 4 4" fill="#0d3d47" />

                        {{-- Windows --}}
                        <rect x="130" y="264" width="18" height="27" rx="9 9 3 3" fill="#0d3d47" opacity="0.72" />
                        <rect x="162" y="267" width="14" height="22" rx="7 7 3 3" fill="#0d3d47" opacity="0.55" />
                        <rect x="244" y="267" width="14" height="22" rx="7 7 3 3" fill="#0d3d47" opacity="0.55" />
                        <rect x="272" y="264" width="18" height="27" rx="9 9 3 3" fill="#0d3d47" opacity="0.72" />

                        {{-- Path --}}
                        <path d="M172 354 Q210 334 248 354" stroke="#a8d4d8" stroke-width="10" stroke-linecap="round" opacity="0.42" />
                    </svg>

                    <div class="mosque-glow"></div>
                </div>
            </div>

        </div>
    </section>
    @endsection

    {{-- ==================== CONTENT ==================== --}}
    @section('content')

    <div class="divider"></div>

    {{-- ===== CERITA RAMADHAN ===== --}}
    <section class="section" id="cerita">
        <div class="section-inner">
            <div class="section-eyebrow reveal">📖 Perjalanan Spiritual</div>
            <h2 class="section-title reveal rd1">Cerita dari <em>Ramadhan</em><br>hingga Lebaran</h2>

            <div class="cerita-grid">
                <nav class="cerita-nav">
                    <div class="cerita-nav-item active" onclick="scrollToBlock('block1',this)">
                        <div class="cerita-nav-dot"></div>
                        <div class="cerita-nav-label">🌙 Malam Pertama Ramadhan</div>
                    </div>
                    <div class="cerita-nav-item" onclick="scrollToBlock('block2',this)">
                        <div class="cerita-nav-dot"></div>
                        <div class="cerita-nav-label">☀️ Hari-hari Penuh Berkah</div>
                    </div>
                    <div class="cerita-nav-item" onclick="scrollToBlock('block3',this)">
                        <div class="cerita-nav-dot"></div>
                        <div class="cerita-nav-label">🕌 Sholat Tarawih</div>
                    </div>
                    <div class="cerita-nav-item" onclick="scrollToBlock('block4',this)">
                        <div class="cerita-nav-dot"></div>
                        <div class="cerita-nav-label">🎁 Malam Takbiran</div>
                    </div>
                    <div class="cerita-nav-item" onclick="scrollToBlock('block5',this)">
                        <div class="cerita-nav-dot"></div>
                        <div class="cerita-nav-label">🌸 Hari Raya Idul Fitri</div>
                    </div>
                </nav>

                <div class="cerita-content">
                    <div class="cerita-block reveal" id="block1">
                        <div class="cerita-tag">🌙 Malam Pertama Ramadhan</div>
                        <h3>Selamat Datang, Bulan Suci</h3>
                        <p>Langit malam itu berbeda. Bukan karena bintang-bintangnya lebih terang — tetapi karena hati seakan menyambut sesuatu yang sangat dirindukan. Suara takbir mengalun dari masjid kampung, membangunkan jiwa yang terlelap dalam rutinitas.</p>
                        <p>Ibu sudah menyiapkan sahur pertama jauh sebelum adzan berkumandang. Aroma nasi hangat memenuhi dapur kecil kami. "Ramadhan datang lagi," bisik beliau sambil tersenyum.</p>
                        <div class="cerita-quote">
                            <p>"Ramadhan adalah bulan di mana pintu langit dibuka, pintu neraka ditutup, dan setan-setan dibelenggu. Sebuah undangan agung untuk bertamu kepada Allah."</p>
                        </div>
                    </div>

                    <div class="cerita-block reveal" id="block2">
                        <div class="cerita-tag">☀️ Hari-hari Penuh Berkah</div>
                        <h3>Rutinitas yang Bermakna</h3>
                        <p>Setiap pagi membawa kesempatan baru. Subuh yang biasanya terasa berat kini terasa ringan — ada semangat yang berbeda ketika tahu bahwa hari ini adalah hari Ramadhan.</p>
                        <p>Siang hari, meski lapar dan dahaga, ada kedamaian yang tak biasa. Di sinilah rahasia Ramadhan — ketika kita melemahkan raga, jiwa kita menguat.</p>
                        <p>Menjelang maghrib adalah saat yang paling ditunggu. Lima menit sebelum adzan, suasana begitu hening — semua berdoa dalam diam.</p>
                    </div>

                    <div class="cerita-block reveal" id="block3">
                        <div class="cerita-tag">🕌 Sholat Tarawih</div>
                        <h3>Malam yang Selalu Dirindukan</h3>
                        <p>Ada sesuatu yang magical dari sholat tarawih berjamaah. Shaf yang panjang, suara imam yang merdu melantunkan ayat-ayat panjang, napas-napas khusyuk di kanan-kiri kita.</p>
                        <p>Di malam-malam ganjil sepuluh hari terakhir, masjid semakin penuh. Tidak ada yang tahu pasti kapan Lailatul Qadar, tapi itulah yang membuat semua malam Ramadhan terasa istimewa.</p>
                    </div>

                    <div class="cerita-block reveal" id="block4">
                        <div class="cerita-tag">🎁 Malam Takbiran</div>
                        <h3>Gema Kemenangan Membahana</h3>
                        <p>Malam terakhir Ramadhan adalah malam yang emosional. Ada rasa haru yang sulit dijelaskan: sedih karena Ramadhan pergi, tapi bahagia menyambut kemenangan.</p>
                        <p>Ibu menyiapkan ketupat dari sore. Tangan-tangan beliau yang sudah tidak semuda dulu masih cekatan menganyam daun kelapa muda dengan rapi.</p>
                        <div class="cerita-quote">
                            <p>"Allahu Akbar, Allahu Akbar, Allahu Akbar. Laa ilaaha illallahu wallahu akbar. Allahu akbar wa lillahil hamd." — Gema takbir yang selalu menggetarkan hati.</p>
                        </div>
                    </div>

                    <div class="cerita-block reveal" id="block5">
                        <div class="cerita-tag">🌸 Hari Raya Idul Fitri</div>
                        <h3>Pagi yang Penuh Cahaya</h3>
                        <p>Subuh hari raya terasa berbeda. Pakaian baru terlipat rapi di kursi kamar. Aroma ketupat dan opor ayam sudah menguar sejak dini hari.</p>
                        <p>Sholat Ied di lapangan desa — tradisi yang tidak pernah berubah. Ribuan orang duduk bershaf, bukan kemenangan atas orang lain, tapi kemenangan atas diri sendiri.</p>
                        <p>Dan kemudian, satu per satu kita bersalaman. Air mata mengalir saat memeluk orang tua.</p>
                        <div class="cerita-quote">
                            <p>Taqabbalallahu minna wa minkum. Semoga Allah menerima ibadah kita semua, dan semoga kita dipertemukan kembali dengan Ramadhan yang akan datang. 🌙</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <div class="divider"></div>

    {{-- ===== TRADISI ===== --}}
    <section class="section alt" id="tradisi">
        <div class="section-inner">
            <div class="section-eyebrow reveal">🎊 Warisan Budaya</div>
            <h2 class="section-title reveal rd1">Tradisi <em>Lebaran</em><br>yang Tak Terlupakan</h2>

            <div class="tradisi-grid reveal rd2">
                <div class="tradisi-card">
                    <span class="tradisi-emoji">🫙</span>
                    <h3>Kue Lebaran</h3>
                    <p>Nastar, kastengel, putri salju, sagu keju — toples-toples berjejer menanti tamu yang datang bersilaturahmi.</p>
                    <div class="tradisi-card-bg">🫙</div>
                </div>
                <div class="tradisi-card">
                    <span class="tradisi-emoji">🍲</span>
                    <h3>Ketupat & Opor</h3>
                    <p>Menu wajib yang disiapkan sejak malam. Ketupat yang dianyam sendiri, opor kuning yang gurih — perpaduan sempurna.</p>
                    <div class="tradisi-card-bg">🍲</div>
                </div>
                <div class="tradisi-card">
                    <span class="tradisi-emoji">🤝</span>
                    <h3>Saling Bermaafan</h3>
                    <p>Tradisi saling mengunjungi yang mempererat tali silaturahmi. Dari rumah ke rumah dengan senyum tulus.</p>
                    <div class="tradisi-card-bg">🤝</div>
                </div>
                <div class="tradisi-card">
                    <span class="tradisi-emoji">💌</span>
                    <h3>THR & Amplop</h3>
                    <p>Kebahagiaan anak-anak kecil yang tak ternilai — amplop dari paman, bibi, dan orangtua yang selalu dinantikan.</p>
                    <div class="tradisi-card-bg">💌</div>
                </div>
            </div>
        </div>
    </section>

    <div class="divider"></div>

    {{-- ===== GALERI ===== --}}
    <section class="section" id="galeri">
        <div class="section-inner">
            <div class="section-eyebrow reveal">📸 Kenangan Indah</div>
            <h2 class="section-title reveal rd1"><em>Galeri</em> Foto Bersama</h2>

            <div class="gallery-grid">
                {{-- Foto 1 - Lebar --}}
                <div class="gallery-item wide reveal" onclick="openLightbox(this)">
                    <img src="{{ asset('images/lebaran/foto1.jpg') }}" alt="Keluarga Besar" class="loaded">
                    <div class="gallery-overlay"><span class="gallery-caption">👨‍👩‍👧‍👦 Keluarga Besar</span></div>
                </div>

                {{-- Foto 2 --}}
                <div class="gallery-item reveal rd1" onclick="openLightbox(this)">
                    <img src="{{ asset('images/lebaran/foto2.jpg') }}" alt="Buka Puasa" class="loaded">
                    <div class="gallery-overlay"><span class="gallery-caption">🌙 Buka Puasa Bersama</span></div>
                </div>

                {{-- Foto 3 --}}
                <div class="gallery-item reveal rd3" onclick="openLightbox(this)">
                    <img src="{{ asset('images/lebaran/foto3.jpg') }}" alt="Foto" class="loaded">
                    <div class="gallery-overlay"><span class="gallery-caption">🤝 Mohon Maaf Lahir Batin</span></div>
                </div>

                <div class="gallery-item wide reveal" onclick="openLightbox(this)">
                    <img src="{{ asset('images/lebaran/foto4.jpg') }}" alt="Keluarga Besar" class="loaded">
                    <div class="gallery-overlay"><span class="gallery-caption">👨‍👩‍👧‍👦 Keluarga Besar</span></div>
                </div>
            </div>
        </div>
    </section>

    <div class="divider"></div>

    {{-- ===== VIDEO ===== --}}
    <section class="section alt" id="video">
        <div class="section-inner">
            <div class="section-eyebrow reveal">🎬 Momen Bergerak</div>
            <h2 class="section-title reveal rd1">Video <em>Kenangan</em></h2>

            <div class="video-grid">
                {{-- Video 1 --}}
                <div class="video-card reveal">
                    <video src="{{ asset('videos/sholat ied.mp4') }}" poster="{{ asset('images/lebaran/thumbnail-video.jpg') }}" controls style="width:100%; height:100%; object-fit:cover;"></video>
                </div>

                {{-- Video 2 --}}
                <div class="video-card reveal rd1">
                    <video src="{{ asset('videos/bukber.mp4') }}" controls style="width:100%; height:100%; object-fit:cover;"></video>
                </div>
            </div>
        </div>
    </section>

    {{-- Hapus bagian LIGHTBOX & VIDEO MODAL yang lama jika ingin benar-benar bersih --}}
    <div class="lightbox" id="lightbox" onclick="closeLightbox()">
        <button class="lightbox-close">✕</button>
        <img id="lightbox-img" src="" alt="">
    </div>

    <div class="divider"></div>


    {{-- LIGHTBOX --}}
    <div class="lightbox" id="lightbox" onclick="closeLightbox()">
        <button class="lightbox-close">✕</button>
        <img id="lightbox-img" src="" alt="">
    </div>

    {{-- VIDEO MODAL --}}
    <div class="video-modal" id="videoModal">
        <div class="video-modal-inner">
            <button class="vm-close" onclick="closeVideo()">✕</button>
            <div id="videoEmbed">
                <div style="aspect-ratio:16/9;background:#111820;display:flex;align-items:center;justify-content:center;flex-direction:column;gap:14px;color:rgba(255,255,255,0.28);">
                    <div style="font-size:3rem">🎬</div>
                    <p style="font-family:'DM Sans',sans-serif;font-size:0.82rem;text-align:center;padding:0 24px;line-height:1.7;">Tambahkan URL video di variabel <code style="color:#2a9dab;">videoSources</code></p>
                </div>
            </div>
            <div class="video-modal-info">
                <div>
                    <div class="video-modal-title" id="videoTitle">Video Lebaran</div>
                    <div class="video-modal-sub">Klik ✕ untuk menutup</div>
                </div>
            </div>
        </div>
    </div>

    @endsection

    {{-- ==================== SCRIPTS ==================== --}}
    @section('scripts')
    <script>
        // ===== PARTICLES =====
        (function() {
            const canvas = document.getElementById('particle-canvas');
            if (!canvas) return;
            const ctx = canvas.getContext('2d');
            let W, H, pts = [];

            function resize() {
                W = canvas.width = window.innerWidth;
                H = canvas.height = window.innerHeight;
            }
            resize();
            window.addEventListener('resize', resize);

            const COLORS = ['#b08d57', '#2a9dab', '#d4c4a0', '#a8d4d8', '#e8d8b8', '#7fc8d2'];
            const rand = (a, b) => Math.random() * (b - a) + a;

            for (let i = 0; i < 120; i++) {
                pts.push({
                    x: rand(0, W),
                    y: rand(-20, H),
                    r: rand(0.5, 2.4),
                    col: COLORS[Math.floor(Math.random() * COLORS.length)],
                    vy: rand(0.18, 0.6),
                    vx: rand(-0.18, 0.18),
                    a: rand(0.2, 0.85),
                    fl: rand(0.005, 0.018),
                    fd: 1
                });
            }

            function draw() {
                ctx.clearRect(0, 0, W, H);
                pts.forEach(p => {
                    p.a += p.fl * p.fd;
                    if (p.a > 0.88 || p.a < 0.12) p.fd *= -1;
                    p.y += p.vy;
                    p.x += p.vx;
                    if (p.y > H + 10) {
                        p.y = -10;
                        p.x = rand(0, W);
                    }
                    if (p.x > W + 10) p.x = -10;
                    if (p.x < -10) p.x = W + 10;

                    ctx.save();
                    ctx.globalAlpha = p.a;
                    ctx.fillStyle = p.col;
                    if (p.r > 1.6) {
                        // 4-point star
                        ctx.translate(p.x, p.y);
                        ctx.beginPath();
                        for (let k = 0; k < 4; k++) {
                            ctx.rotate(Math.PI / 2);
                            ctx.lineTo(0, p.r * 2.4);
                            ctx.lineTo(p.r * 0.45, p.r * 0.45);
                        }
                        ctx.closePath();
                        ctx.fill();
                    } else {
                        ctx.beginPath();
                        ctx.arc(p.x, p.y, p.r, 0, Math.PI * 2);
                        ctx.fill();
                    }
                    ctx.restore();
                });
                requestAnimationFrame(draw);
            }
            draw();
        })();

        // ===== SCROLL REVEAL =====
        (function() {
            const els = document.querySelectorAll('.reveal');
            const obs = new IntersectionObserver(entries => {
                entries.forEach(e => {
                    if (e.isIntersecting) {
                        e.target.classList.add('revealed');
                        obs.unobserve(e.target);
                    }
                });
            }, {
                threshold: 0.1,
                rootMargin: '0px 0px -36px 0px'
            });
            els.forEach(el => obs.observe(el));

            // Trigger hero immediately
            document.querySelectorAll('.hero .reveal').forEach(el => {
                const d = el.className.match(/rd(\d)/);
                setTimeout(() => el.classList.add('revealed'), d ? parseInt(d[1]) * 130 : 0);
            });
        })();

        // ===== STICKY NAV =====
        (function() {
            const ids = ['block1', 'block2', 'block3', 'block4', 'block5'];
            const navs = document.querySelectorAll('.cerita-nav-item');
            window.addEventListener('scroll', () => {
                let cur = '';
                ids.forEach(id => {
                    const el = document.getElementById(id);
                    if (el && el.getBoundingClientRect().top < window.innerHeight * 0.42) cur = id;
                });
                navs.forEach((n, i) => n.classList.toggle('active', `block${i+1}` === cur));
            });
        })();

        function scrollToBlock(id, navEl) {
            document.getElementById(id)?.scrollIntoView({
                behavior: 'smooth',
                block: 'start'
            });
            document.querySelectorAll('.cerita-nav-item').forEach(n => n.classList.remove('active'));
            navEl?.classList.add('active');
        }

        // ===== UCAPAN MODAL =====
        function showUcapan() {
            const modal = document.getElementById('ucapanModal');
            if (modal) {
                modal.classList.add('active');
                document.body.style.overflow = 'hidden';
            }
        }

        function closeUcapan(e) {
            if (!e || e.target.id === 'ucapanModal') {
                const modal = document.getElementById('ucapanModal');
                if (modal) {
                    modal.classList.remove('active');
                    document.body.style.overflow = '';
                }
            }
        }

        // ===== LAZY IMAGES =====
        document.addEventListener('DOMContentLoaded', () => {
            const imgs = document.querySelectorAll('img.lazy,img[data-src]');
            if ('IntersectionObserver' in window) {
                const obs = new IntersectionObserver(entries => {
                    entries.forEach(e => {
                        if (e.isIntersecting) {
                            const img = e.target;
                            if (img.dataset.src) {
                                img.src = img.dataset.src;
                                img.onload = () => img.classList.add('loaded');
                                img.removeAttribute('data-src');
                            }
                            obs.unobserve(img);
                        }
                    });
                }, {
                    rootMargin: '100px'
                });
                imgs.forEach(img => obs.observe(img));
            } else {
                imgs.forEach(img => {
                    if (img.dataset.src) img.src = img.dataset.src;
                });
            }
        });

        // ===== VIDEO =====
        const videoSources = {
            video1: '',
            video2: '{{ asset("videos/sholat ied.mp4") }}',
            video3: '{{ asset("videos/bukber.mp4") }}',
            video4: '',
        };

        function openVideo(id, title) {
            const src = videoSources[id];
            const embed = document.getElementById('videoEmbed');
            document.getElementById('videoTitle').textContent = title;
            if (src && src.includes('youtube')) {
                embed.innerHTML = `<iframe src="${src}?autoplay=1" allow="autoplay;fullscreen" allowfullscreen></iframe>`;
            } else if (src && src.length > 10 && !src.endsWith('/')) {
                embed.innerHTML = `<video src="${src}" controls autoplay style="width:100%;aspect-ratio:16/9;background:#000;"></video>`;
            } else {
                embed.innerHTML = `<div style="aspect-ratio:16/9;background:#111820;display:flex;align-items:center;justify-content:center;flex-direction:column;gap:14px;color:rgba(255,255,255,0.28);padding:24px;text-align:center;"><div style="font-size:3rem">🎬</div><p style="font-family:'DM Sans',sans-serif;font-size:0.82rem;line-height:1.7;">Tambahkan URL di <code style="color:#2a9dab;">videoSources['${id}']</code></p></div>`;
            }
            document.getElementById('videoModal').classList.add('active');
            document.body.style.overflow = 'hidden';
        }

        function closeVideo() {
            document.getElementById('videoModal').classList.remove('active');
            document.getElementById('videoEmbed').innerHTML = '';
            document.body.style.overflow = '';
        }
        document.getElementById('videoModal').addEventListener('click', function(e) {
            if (e.target === this) closeVideo();
        });
        document.addEventListener('keydown', e => {
            if (e.key === 'Escape') {
                closeLightbox();
                closeVideo();
            }
        });

        // Fungsi untuk mematikan video lain saat satu video diputar
        document.addEventListener('play', function(e) {
            const allVideos = document.querySelectorAll('video');
            for (let i = 0; i < allVideos.length; i++) {
                if (allVideos[i] != e.target) {
                    allVideos[i].pause();
                }
            }
        }, true);
    </script>
    @endsection