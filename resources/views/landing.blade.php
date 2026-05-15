<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Krayin CRM — Free & Open Source Laravel CRM for complete customer lifecycle management. Manage leads, contacts, activities, quotes, and more.">
    <title>Krayin CRM — Open Source Laravel CRM</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&family=Space+Grotesk:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">

    <!-- Lucide Icons CDN -->
    <script src="https://unpkg.com/lucide@latest/dist/umd/lucide.min.js"></script>

    <style>
        *, *::before, *::after { margin: 0; padding: 0; box-sizing: border-box; }

        :root {
            --primary: #6C3FE0;
            --primary-light: #8B5CF6;
            --primary-dark: #5521B5;
            --accent: #F59E0B;
            --accent-light: #FCD34D;
            --surface: #FFFFFF;
            --surface-alt: #F8F7FF;
            --surface-dark: #0F0A1E;
            --text: #1A1333;
            --text-muted: #6B7280;
            --text-light: #9CA3AF;
            --border: #E5E7EB;
            --gradient-1: linear-gradient(135deg, #6C3FE0 0%, #EC4899 50%, #F59E0B 100%);
            --gradient-2: linear-gradient(135deg, #8B5CF6 0%, #3B82F6 100%);
            --gradient-3: linear-gradient(135deg, #0F0A1E 0%, #1E1540 100%);
            --shadow-sm: 0 1px 2px rgba(0,0,0,0.05);
            --shadow-md: 0 4px 6px -1px rgba(0,0,0,0.1), 0 2px 4px -2px rgba(0,0,0,0.1);
            --shadow-lg: 0 10px 15px -3px rgba(0,0,0,0.1), 0 4px 6px -4px rgba(0,0,0,0.1);
            --shadow-xl: 0 20px 25px -5px rgba(0,0,0,0.1), 0 8px 10px -6px rgba(0,0,0,0.1);
            --shadow-glow: 0 0 60px rgba(108, 63, 224, 0.3);
            --radius: 12px;
            --radius-lg: 20px;
            --radius-xl: 28px;
        }

        html { scroll-behavior: smooth; }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            color: var(--text);
            background: var(--surface);
            line-height: 1.6;
            overflow-x: hidden;
        }

        /* ---- ANIMATIONS ---- */
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(40px); }
            to { opacity: 1; transform: translateY(0); }
        }
        @keyframes fadeInDown {
            from { opacity: 0; transform: translateY(-20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-20px); }
        }
        @keyframes pulse-glow {
            0%, 100% { box-shadow: 0 0 20px rgba(108, 63, 224, 0.2); }
            50% { box-shadow: 0 0 40px rgba(108, 63, 224, 0.5); }
        }
        @keyframes shimmer {
            0% { background-position: -200% center; }
            100% { background-position: 200% center; }
        }
        @keyframes slideInLeft {
            from { opacity: 0; transform: translateX(-60px); }
            to { opacity: 1; transform: translateX(0); }
        }
        @keyframes slideInRight {
            from { opacity: 0; transform: translateX(60px); }
            to { opacity: 1; transform: translateX(0); }
        }
        @keyframes scaleIn {
            from { opacity: 0; transform: scale(0.8); }
            to { opacity: 1; transform: scale(1); }
        }
        @keyframes gradientMove {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }
        @keyframes blobMove {
            0%, 100% { border-radius: 60% 40% 30% 70% / 60% 30% 70% 40%; }
            25% { border-radius: 30% 60% 70% 40% / 50% 60% 30% 60%; }
            50% { border-radius: 50% 60% 30% 60% / 30% 60% 70% 40%; }
            75% { border-radius: 60% 30% 60% 40% / 70% 40% 50% 60%; }
        }
        @keyframes countUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .animate-on-scroll {
            opacity: 0;
            transform: translateY(40px);
            transition: opacity 0.8s ease, transform 0.8s ease;
        }
        .animate-on-scroll.visible {
            opacity: 1;
            transform: translateY(0);
        }

        /* ---- UTILITY ---- */
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 24px;
        }

        .gradient-text {
            background: var(--gradient-1);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .shimmer-text {
            background: linear-gradient(90deg, var(--primary) 0%, #EC4899 25%, var(--accent) 50%, #EC4899 75%, var(--primary) 100%);
            background-size: 200% auto;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            animation: shimmer 4s linear infinite;
        }

        /* ---- NAVBAR ---- */
        .navbar {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 1000;
            padding: 16px 0;
            transition: all 0.3s ease;
            background: rgba(255,255,255,0.8);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border-bottom: 1px solid transparent;
        }
        .navbar.scrolled {
            padding: 10px 0;
            border-bottom: 1px solid var(--border);
            background: rgba(255,255,255,0.95);
        }
        .navbar .container {
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .navbar-brand {
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
            font-family: 'Space Grotesk', sans-serif;
            font-weight: 700;
            font-size: 1.5rem;
            color: var(--text);
        }
        .navbar-brand .logo-icon {
            width: 40px;
            height: 40px;
            background: var(--gradient-1);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 800;
            font-size: 1.2rem;
        }
        .navbar-links {
            display: flex;
            align-items: center;
            gap: 32px;
            list-style: none;
        }
        .navbar-links a {
            text-decoration: none;
            color: var(--text-muted);
            font-weight: 500;
            font-size: 0.95rem;
            transition: color 0.2s;
        }
        .navbar-links a:hover { color: var(--primary); }

        .btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 12px 28px;
            border-radius: 50px;
            font-weight: 600;
            font-size: 0.95rem;
            text-decoration: none;
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
            font-family: inherit;
        }
        .btn-primary {
            background: var(--gradient-2);
            color: white;
            box-shadow: 0 4px 15px rgba(108, 63, 224, 0.4);
        }
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 25px rgba(108, 63, 224, 0.5);
        }
        .btn-secondary {
            background: var(--surface);
            color: var(--primary);
            border: 2px solid var(--primary);
        }
        .btn-secondary:hover {
            background: var(--primary);
            color: white;
            transform: translateY(-2px);
        }
        .btn-lg {
            padding: 16px 36px;
            font-size: 1.05rem;
        }

        /* ---- HERO ---- */
        .hero {
            min-height: 100vh;
            display: flex;
            align-items: center;
            position: relative;
            overflow: hidden;
            padding-top: 80px;
        }
        .hero-bg {
            position: absolute;
            inset: 0;
            z-index: 0;
        }
        .hero-bg .blob {
            position: absolute;
            filter: blur(80px);
            opacity: 0.15;
            animation: blobMove 12s ease-in-out infinite;
        }
        .hero-bg .blob-1 {
            width: 600px; height: 600px;
            background: var(--primary);
            top: -200px; right: -100px;
            animation-delay: 0s;
        }
        .hero-bg .blob-2 {
            width: 500px; height: 500px;
            background: #EC4899;
            bottom: -150px; left: -100px;
            animation-delay: -4s;
        }
        .hero-bg .blob-3 {
            width: 400px; height: 400px;
            background: var(--accent);
            top: 40%; left: 50%;
            animation-delay: -8s;
        }
        .hero .container {
            position: relative;
            z-index: 1;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 60px;
            align-items: center;
        }
        .hero-content {
            animation: fadeInUp 1s ease forwards;
        }
        .hero-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 6px 16px 6px 8px;
            background: var(--surface-alt);
            border: 1px solid rgba(108, 63, 224, 0.15);
            border-radius: 50px;
            font-size: 0.85rem;
            font-weight: 500;
            color: var(--primary);
            margin-bottom: 24px;
        }
        .hero-badge .badge-dot {
            width: 8px; height: 8px;
            background: #22C55E;
            border-radius: 50%;
            animation: pulse-glow 2s ease infinite;
            box-shadow: 0 0 8px rgba(34, 197, 94, 0.5);
        }
        .hero h1 {
            font-family: 'Space Grotesk', sans-serif;
            font-size: 4rem;
            font-weight: 800;
            line-height: 1.1;
            margin-bottom: 24px;
            letter-spacing: -0.02em;
        }
        .hero p {
            font-size: 1.2rem;
            color: var(--text-muted);
            max-width: 520px;
            margin-bottom: 36px;
            line-height: 1.7;
        }
        .hero-actions {
            display: flex;
            gap: 16px;
            flex-wrap: wrap;
        }
        .hero-stats {
            display: flex;
            gap: 40px;
            margin-top: 48px;
            padding-top: 32px;
            border-top: 1px solid var(--border);
        }
        .hero-stat {
            text-align: left;
        }
        .hero-stat .number {
            font-family: 'Space Grotesk', sans-serif;
            font-size: 2rem;
            font-weight: 700;
            color: var(--primary);
        }
        .hero-stat .label {
            font-size: 0.85rem;
            color: var(--text-muted);
            margin-top: 2px;
        }

        /* Hero visual */
        .hero-visual {
            position: relative;
            animation: fadeInUp 1s ease 0.3s forwards;
            opacity: 0;
        }
        .hero-mockup {
            position: relative;
            background: var(--surface-dark);
            border-radius: var(--radius-lg);
            padding: 24px;
            box-shadow: var(--shadow-xl), var(--shadow-glow);
            animation: float 6s ease-in-out infinite;
        }
        .mockup-bar {
            display: flex;
            gap: 8px;
            margin-bottom: 20px;
        }
        .mockup-bar span {
            width: 12px; height: 12px;
            border-radius: 50%;
        }
        .mockup-bar span:nth-child(1) { background: #EF4444; }
        .mockup-bar span:nth-child(2) { background: #F59E0B; }
        .mockup-bar span:nth-child(3) { background: #22C55E; }
        .mockup-content {
            background: rgba(255,255,255,0.05);
            border-radius: var(--radius);
            padding: 20px;
        }
        .mockup-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }
        .mockup-header h3 {
            color: white;
            font-family: 'Space Grotesk', sans-serif;
            font-size: 1.1rem;
            font-weight: 600;
        }
        .mockup-header .tag {
            background: rgba(108, 63, 224, 0.3);
            color: #C4B5FD;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
        }
        .mockup-cards {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
        }
        .mockup-card {
            background: rgba(255,255,255,0.06);
            border: 1px solid rgba(255,255,255,0.08);
            border-radius: var(--radius);
            padding: 16px;
            transition: all 0.3s;
        }
        .mockup-card:hover {
            background: rgba(255,255,255,0.1);
            border-color: rgba(108, 63, 224, 0.3);
        }
        .mockup-card .card-icon {
            width: 36px; height: 36px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 12px;
            color: white;
            font-size: 0.9rem;
        }
        .mockup-card .card-value {
            color: white;
            font-family: 'Space Grotesk', sans-serif;
            font-size: 1.5rem;
            font-weight: 700;
        }
        .mockup-card .card-label {
            color: rgba(255,255,255,0.5);
            font-size: 0.8rem;
            margin-top: 2px;
        }
        .mockup-card .card-change {
            font-size: 0.75rem;
            font-weight: 600;
            margin-top: 8px;
        }
        .mockup-card .card-change.positive { color: #22C55E; }
        .mockup-card .card-change.negative { color: #EF4444; }

        /* Floating elements */
        .float-element {
            position: absolute;
            background: white;
            border-radius: var(--radius);
            padding: 12px 16px;
            box-shadow: var(--shadow-lg);
            animation: float 5s ease-in-out infinite;
            z-index: 2;
        }
        .float-element.fe-1 {
            top: 20px; right: -30px;
            animation-delay: -1s;
        }
        .float-element.fe-2 {
            bottom: 40px; left: -30px;
            animation-delay: -3s;
        }
        .float-element .fe-row {
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .float-element .fe-icon {
            width: 32px; height: 32px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 0.8rem;
        }
        .float-element .fe-text {
            font-size: 0.8rem;
            font-weight: 600;
        }
        .float-element .fe-sub {
            font-size: 0.7rem;
            color: var(--text-muted);
        }

        /* ---- FEATURES ---- */
        .features {
            padding: 120px 0;
            background: var(--surface-alt);
            position: relative;
        }
        .section-header {
            text-align: center;
            max-width: 640px;
            margin: 0 auto 64px;
        }
        .section-label {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-family: 'JetBrains Mono', monospace;
            font-size: 0.8rem;
            font-weight: 500;
            color: var(--primary);
            text-transform: uppercase;
            letter-spacing: 0.1em;
            margin-bottom: 16px;
        }
        .section-header h2 {
            font-family: 'Space Grotesk', sans-serif;
            font-size: 2.8rem;
            font-weight: 700;
            line-height: 1.15;
            margin-bottom: 16px;
            letter-spacing: -0.02em;
        }
        .section-header p {
            font-size: 1.1rem;
            color: var(--text-muted);
            line-height: 1.7;
        }

        .features-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 24px;
        }
        .feature-card {
            background: white;
            border: 1px solid var(--border);
            border-radius: var(--radius-lg);
            padding: 36px;
            transition: all 0.4s ease;
            position: relative;
            overflow: hidden;
        }
        .feature-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: var(--gradient-1);
            opacity: 0;
            transition: opacity 0.3s;
        }
        .feature-card:hover {
            transform: translateY(-8px);
            box-shadow: var(--shadow-xl);
            border-color: transparent;
        }
        .feature-card:hover::before { opacity: 1; }
        .feature-icon {
            width: 56px; height: 56px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 20px;
            color: white;
        }
        .feature-card h3 {
            font-family: 'Space Grotesk', sans-serif;
            font-size: 1.25rem;
            font-weight: 600;
            margin-bottom: 10px;
        }
        .feature-card p {
            color: var(--text-muted);
            font-size: 0.95rem;
            line-height: 1.6;
        }

        /* ---- METRICS ---- */
        .metrics {
            padding: 100px 0;
            background: var(--gradient-3);
            color: white;
            position: relative;
            overflow: hidden;
        }
        .metrics .blob {
            position: absolute;
            width: 400px; height: 400px;
            border-radius: 50%;
            filter: blur(100px);
            opacity: 0.15;
        }
        .metrics .blob-1 { background: var(--primary); top: -100px; right: -50px; }
        .metrics .blob-2 { background: #EC4899; bottom: -100px; left: -50px; }
        .metrics .section-header h2 { color: white; }
        .metrics .section-header p { color: rgba(255,255,255,0.6); }
        .metrics-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 24px;
        }
        .metric-card {
            text-align: center;
            padding: 40px 24px;
            background: rgba(255,255,255,0.05);
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: var(--radius-lg);
            backdrop-filter: blur(10px);
            transition: all 0.3s;
        }
        .metric-card:hover {
            background: rgba(255,255,255,0.1);
            transform: translateY(-4px);
        }
        .metric-card .metric-value {
            font-family: 'Space Grotesk', sans-serif;
            font-size: 3rem;
            font-weight: 800;
            margin-bottom: 8px;
        }
        .metric-card .metric-label {
            font-size: 0.95rem;
            color: rgba(255,255,255,0.6);
        }

        /* ---- HOW IT WORKS ---- */
        .how-it-works {
            padding: 120px 0;
        }
        .steps {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 32px;
            position: relative;
        }
        .steps::before {
            content: '';
            position: absolute;
            top: 44px;
            left: calc(16.66% + 28px);
            right: calc(16.66% + 28px);
            height: 2px;
            background: linear-gradient(90deg, var(--primary), #EC4899, var(--accent));
            z-index: 0;
        }
        .step {
            text-align: center;
            position: relative;
            z-index: 1;
        }
        .step-number {
            width: 56px; height: 56px;
            border-radius: 50%;
            background: var(--gradient-1);
            color: white;
            font-family: 'Space Grotesk', sans-serif;
            font-size: 1.3rem;
            font-weight: 700;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 24px;
            position: relative;
        }
        .step h3 {
            font-family: 'Space Grotesk', sans-serif;
            font-size: 1.3rem;
            font-weight: 600;
            margin-bottom: 10px;
        }
        .step p {
            color: var(--text-muted);
            font-size: 0.95rem;
            line-height: 1.6;
            max-width: 300px;
            margin: 0 auto;
        }

        /* ---- SHOWCASE ---- */
        .showcase {
            padding: 120px 0;
            background: var(--surface-alt);
        }
        .showcase-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 80px;
            align-items: center;
        }
        .showcase-grid.reverse { direction: rtl; }
        .showcase-grid.reverse > * { direction: ltr; }
        .showcase-content h2 {
            font-family: 'Space Grotesk', sans-serif;
            font-size: 2.4rem;
            font-weight: 700;
            line-height: 1.15;
            margin-bottom: 16px;
            letter-spacing: -0.02em;
        }
        .showcase-content p {
            color: var(--text-muted);
            font-size: 1.05rem;
            line-height: 1.7;
            margin-bottom: 24px;
        }
        .showcase-list {
            list-style: none;
            display: flex;
            flex-direction: column;
            gap: 12px;
        }
        .showcase-list li {
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 0.95rem;
            color: var(--text);
        }
        .showcase-list li i {
            color: #22C55E;
        }
        .showcase-visual {
            position: relative;
        }
        .showcase-img {
            width: 100%;
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow-xl);
            border: 1px solid var(--border);
            background: linear-gradient(135deg, #F3F0FF 0%, #FCE7F3 50%, #FEF3C7 100%);
            aspect-ratio: 4/3;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }
        .showcase-img-inner {
            width: 90%;
            background: white;
            border-radius: var(--radius);
            padding: 24px;
            box-shadow: var(--shadow-md);
        }
        .si-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 16px;
        }
        .si-header h4 {
            font-family: 'Space Grotesk', sans-serif;
            font-weight: 600;
            font-size: 0.95rem;
        }
        .si-header span {
            font-size: 0.75rem;
            color: var(--primary);
            font-weight: 600;
        }
        .si-bar {
            height: 8px;
            background: var(--surface-alt);
            border-radius: 4px;
            margin-bottom: 8px;
            overflow: hidden;
        }
        .si-bar-fill {
            height: 100%;
            border-radius: 4px;
            background: var(--gradient-2);
            transition: width 1.5s ease;
        }

        /* ---- TESTIMONIALS ---- */
        .testimonials {
            padding: 120px 0;
        }
        .testimonials-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 24px;
        }
        .testimonial-card {
            background: white;
            border: 1px solid var(--border);
            border-radius: var(--radius-lg);
            padding: 32px;
            transition: all 0.3s;
        }
        .testimonial-card:hover {
            box-shadow: var(--shadow-lg);
            transform: translateY(-4px);
        }
        .testimonial-stars {
            display: flex;
            gap: 4px;
            margin-bottom: 16px;
            color: var(--accent);
        }
        .testimonial-text {
            font-size: 0.95rem;
            color: var(--text);
            line-height: 1.7;
            margin-bottom: 20px;
            font-style: italic;
        }
        .testimonial-author {
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .testimonial-avatar {
            width: 44px; height: 44px;
            border-radius: 50%;
            background: var(--gradient-1);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 700;
            font-size: 0.9rem;
        }
        .testimonial-name {
            font-weight: 600;
            font-size: 0.95rem;
        }
        .testimonial-role {
            font-size: 0.8rem;
            color: var(--text-muted);
        }

        /* ---- CTA ---- */
        .cta {
            padding: 120px 0;
            background: var(--surface-alt);
            text-align: center;
        }
        .cta-box {
            background: var(--gradient-3);
            border-radius: var(--radius-xl);
            padding: 80px 60px;
            position: relative;
            overflow: hidden;
        }
        .cta-box .blob {
            position: absolute;
            width: 300px; height: 300px;
            border-radius: 50%;
            filter: blur(80px);
            opacity: 0.2;
        }
        .cta-box .blob-1 { background: var(--primary); top: -100px; left: -50px; }
        .cta-box .blob-2 { background: #EC4899; bottom: -100px; right: -50px; }
        .cta-box h2 {
            font-family: 'Space Grotesk', sans-serif;
            font-size: 3rem;
            font-weight: 800;
            color: white;
            margin-bottom: 16px;
            position: relative;
            z-index: 1;
        }
        .cta-box p {
            font-size: 1.15rem;
            color: rgba(255,255,255,0.7);
            max-width: 560px;
            margin: 0 auto 36px;
            position: relative;
            z-index: 1;
        }
        .cta-actions {
            display: flex;
            justify-content: center;
            gap: 16px;
            position: relative;
            z-index: 1;
        }
        .btn-white {
            background: white;
            color: var(--primary-dark);
            font-weight: 700;
            padding: 16px 40px;
            border-radius: 50px;
            text-decoration: none;
            transition: all 0.3s;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }
        .btn-white:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
        }
        .btn-ghost {
            background: transparent;
            color: white;
            border: 2px solid rgba(255,255,255,0.3);
            padding: 14px 36px;
            border-radius: 50px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }
        .btn-ghost:hover {
            background: rgba(255,255,255,0.1);
            border-color: rgba(255,255,255,0.6);
        }

        /* ---- FOOTER ---- */
        .footer {
            padding: 60px 0 30px;
            background: var(--surface-dark);
            color: rgba(255,255,255,0.7);
        }
        .footer-grid {
            display: grid;
            grid-template-columns: 2fr 1fr 1fr 1fr;
            gap: 48px;
            margin-bottom: 48px;
        }
        .footer-brand p {
            margin-top: 16px;
            font-size: 0.9rem;
            line-height: 1.6;
            max-width: 320px;
        }
        .footer-brand .navbar-brand {
            color: white;
        }
        .footer h4 {
            color: white;
            font-family: 'Space Grotesk', sans-serif;
            font-weight: 600;
            margin-bottom: 20px;
            font-size: 1rem;
        }
        .footer ul {
            list-style: none;
        }
        .footer ul li {
            margin-bottom: 10px;
        }
        .footer ul a {
            color: rgba(255,255,255,0.5);
            text-decoration: none;
            font-size: 0.9rem;
            transition: color 0.2s;
        }
        .footer ul a:hover { color: white; }
        .footer-bottom {
            border-top: 1px solid rgba(255,255,255,0.1);
            padding-top: 24px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 0.85rem;
        }
        .footer-social {
            display: flex;
            gap: 16px;
        }
        .footer-social a {
            color: rgba(255,255,255,0.5);
            text-decoration: none;
            transition: color 0.2s;
        }
        .footer-social a:hover { color: white; }

        /* ---- MOBILE ---- */
        .mobile-toggle {
            display: none;
            background: none;
            border: none;
            cursor: pointer;
            color: var(--text);
            padding: 8px;
        }
        @media (max-width: 1024px) {
            .hero .container {
                grid-template-columns: 1fr;
                text-align: center;
            }
            .hero p { margin: 0 auto 36px; }
            .hero-actions { justify-content: center; }
            .hero-stats { justify-content: center; }
            .hero-visual { max-width: 600px; margin: 0 auto; }
            .hero h1 { font-size: 3rem; }
            .features-grid { grid-template-columns: repeat(2, 1fr); }
            .metrics-grid { grid-template-columns: repeat(2, 1fr); }
            .showcase-grid { grid-template-columns: 1fr; gap: 40px; }
            .showcase-grid.reverse { direction: ltr; }
            .testimonials-grid { grid-template-columns: 1fr; max-width: 500px; margin: 0 auto; }
            .footer-grid { grid-template-columns: 1fr 1fr; }
        }
        @media (max-width: 768px) {
            .hero h1 { font-size: 2.4rem; }
            .section-header h2 { font-size: 2rem; }
            .features-grid { grid-template-columns: 1fr; }
            .metrics-grid { grid-template-columns: 1fr 1fr; }
            .steps { grid-template-columns: 1fr; gap: 40px; }
            .steps::before { display: none; }
            .navbar-links { display: none; }
            .mobile-toggle { display: block; }
            .hero-stats { flex-direction: column; gap: 16px; align-items: center; }
            .cta-box { padding: 48px 24px; }
            .cta-box h2 { font-size: 2rem; }
            .cta-actions { flex-direction: column; align-items: center; }
            .footer-grid { grid-template-columns: 1fr; }
            .footer-bottom { flex-direction: column; gap: 16px; text-align: center; }
        }
    </style>
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar" id="navbar">
    <div class="container">
        <a href="/" class="navbar-brand">
            <div class="logo-icon">K</div>
            Krayin CRM
        </a>
        <ul class="navbar-links">
            <li><a href="#features">Features</a></li>
            <li><a href="#how-it-works">How it Works</a></li>
            <li><a href="#showcase">Showcase</a></li>
            <li><a href="#testimonials">Testimonials</a></li>
            <li><a href="{{ url('admin/login') }}" class="btn btn-primary">Sign In</a></li>
        </ul>
        <button class="mobile-toggle" id="mobileToggle" aria-label="Menu">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
        </button>
    </div>
</nav>

<!-- HERO -->
<section class="hero">
    <div class="hero-bg">
        <div class="blob blob-1"></div>
        <div class="blob blob-2"></div>
        <div class="blob blob-3"></div>
    </div>
    <div class="container">
        <div class="hero-content">
            <div class="hero-badge">
                <span class="badge-dot"></span>
                Open Source & Free Forever
            </div>
            <h1>
                Supercharge Your
                <span class="shimmer-text">Customer Relationships</span>
            </h1>
            <p>
                The modern, open-source CRM built on Laravel. Manage leads, track deals, automate workflows, and grow your business — all in one beautiful platform.
            </p>
            <div class="hero-actions">
                <a href="{{ url('admin/login') }}" class="btn btn-primary btn-lg">
                    Get Started Free
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
                </a>
                <a href="#features" class="btn btn-secondary btn-lg">
                    Explore Features
                </a>
            </div>
            <div class="hero-stats">
                <div class="hero-stat">
                    <div class="number" data-target="10000">10,000+</div>
                    <div class="label">Active Users</div>
                </div>
                <div class="hero-stat">
                    <div class="number" data-target="50">50+</div>
                    <div class="label">Countries</div>
                </div>
                <div class="hero-stat">
                    <div class="number" data-target="5000">5,000+</div>
                    <div class="label">GitHub Stars</div>
                </div>
            </div>
        </div>
        <div class="hero-visual">
            <div class="hero-mockup">
                <div class="mockup-bar">
                    <span></span><span></span><span></span>
                </div>
                <div class="mockup-content">
                    <div class="mockup-header">
                        <h3>Dashboard Overview</h3>
                        <span class="tag">Live</span>
                    </div>
                    <div class="mockup-cards">
                        <div class="mockup-card">
                            <div class="card-icon" style="background:var(--gradient-2)">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                            </div>
                            <div class="card-value">2,847</div>
                            <div class="card-label">Total Leads</div>
                            <div class="card-change positive">↑ 12.5%</div>
                        </div>
                        <div class="mockup-card">
                            <div class="card-icon" style="background:linear-gradient(135deg,#EC4899,#F59E0B)">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
                            </div>
                            <div class="card-value">$184K</div>
                            <div class="card-label">Revenue</div>
                            <div class="card-change positive">↑ 23.1%</div>
                        </div>
                        <div class="mockup-card">
                            <div class="card-icon" style="background:linear-gradient(135deg,#22C55E,#14B8A6)">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg>
                            </div>
                            <div class="card-value">89%</div>
                            <div class="card-label">Conversion</div>
                            <div class="card-change positive">↑ 4.2%</div>
                        </div>
                        <div class="mockup-card">
                            <div class="card-icon" style="background:linear-gradient(135deg,#F59E0B,#EF4444)">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="3" width="20" height="14" rx="2" ry="2"/><line x1="8" y1="21" x2="16" y2="21"/><line x1="12" y1="17" x2="12" y2="21"/></svg>
                            </div>
                            <div class="card-value">342</div>
                            <div class="card-label">Deals Won</div>
                            <div class="card-change positive">↑ 8.7%</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="float-element fe-1">
                <div class="fe-row">
                    <div class="fe-icon" style="background:#22C55E">✓</div>
                    <div>
                        <div class="fe-text">New Deal Closed!</div>
                        <div class="fe-sub">$12,400 — Acme Corp</div>
                    </div>
                </div>
            </div>
            <div class="float-element fe-2">
                <div class="fe-row">
                    <div class="fe-icon" style="background:var(--primary)">⬆</div>
                    <div>
                        <div class="fe-text">Lead Score: 94</div>
                        <div class="fe-sub">Hot prospect detected</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- FEATURES -->
<section class="features" id="features">
    <div class="container">
        <div class="section-header animate-on-scroll">
            <div class="section-label">✦ Features</div>
            <h2>Everything You Need to <span class="gradient-text">Close More Deals</span></h2>
            <p>A comprehensive CRM toolkit designed for modern sales teams. From first contact to closed deal.</p>
        </div>
        <div class="features-grid">
            <div class="feature-card animate-on-scroll">
                <div class="feature-icon" style="background:var(--gradient-2)">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                </div>
                <h3>Contact Management</h3>
                <p>Organize all your contacts and organizations in one place with custom attributes and powerful search.</p>
            </div>
            <div class="feature-card animate-on-scroll">
                <div class="feature-icon" style="background:linear-gradient(135deg,#EC4899,#F59E0B)">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                </div>
                <h3>Lead Pipeline</h3>
                <p>Visual drag-and-drop pipeline to track every lead from prospect to customer. Never lose a deal again.</p>
            </div>
            <div class="feature-card animate-on-scroll">
                <div class="feature-icon" style="background:linear-gradient(135deg,#22C55E,#14B8A6)">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                </div>
                <h3>Activity Tracking</h3>
                <p>Log calls, meetings, notes, and tasks. Keep your entire team aligned with a complete activity timeline.</p>
            </div>
            <div class="feature-card animate-on-scroll">
                <div class="feature-icon" style="background:linear-gradient(135deg,#F59E0B,#EF4444)">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>
                </div>
                <h3>Quote Management</h3>
                <p>Create professional quotes in seconds with product catalogs, pricing, and one-click approval workflows.</p>
            </div>
            <div class="feature-card animate-on-scroll">
                <div class="feature-icon" style="background:linear-gradient(135deg,#8B5CF6,#3B82F6)">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg>
                </div>
                <h3>Workflow Automation</h3>
                <p>Automate repetitive tasks with powerful workflows. Trigger emails, update leads, and notify your team.</p>
            </div>
            <div class="feature-card animate-on-scroll">
                <div class="feature-icon" style="background:linear-gradient(135deg,#14B8A6,#22C55E)">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
                </div>
                <h3>Email Integration</h3>
                <p>Connect your inbox, track email conversations, and use templates for consistent outreach at scale.</p>
            </div>
        </div>
    </div>
</section>

<!-- METRICS -->
<section class="metrics" id="metrics">
    <div class="blob blob-1"></div>
    <div class="blob blob-2"></div>
    <div class="container">
        <div class="section-header animate-on-scroll">
            <div class="section-label" style="color:#C4B5FD">✦ By The Numbers</div>
            <h2>Trusted by Teams <span style="background:linear-gradient(90deg,#C4B5FD,#F9A8D4);-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text;">Worldwide</span></h2>
            <p>Join thousands of businesses using Krayin CRM to drive growth.</p>
        </div>
        <div class="metrics-grid">
            <div class="metric-card animate-on-scroll">
                <div class="metric-value gradient-text" style="-webkit-text-fill-color:unset;background:linear-gradient(135deg,#C4B5FD,#F9A8D4);-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text;">10K+</div>
                <div class="metric-label">Active Installations</div>
            </div>
            <div class="metric-card animate-on-scroll">
                <div class="metric-value gradient-text" style="-webkit-text-fill-color:unset;background:linear-gradient(135deg,#C4B5FD,#F9A8D4);-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text;">5K+</div>
                <div class="metric-label">GitHub Stars</div>
            </div>
            <div class="metric-card animate-on-scroll">
                <div class="metric-value gradient-text" style="-webkit-text-fill-color:unset;background:linear-gradient(135deg,#C4B5FD,#F9A8D4);-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text;">50+</div>
                <div class="metric-label">Countries</div>
            </div>
            <div class="metric-card animate-on-scroll">
                <div class="metric-value gradient-text" style="-webkit-text-fill-color:unset;background:linear-gradient(135deg,#C4B5FD,#F9A8D4);-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text;">99.9%</div>
                <div class="metric-label">Uptime</div>
            </div>
        </div>
    </div>
</section>

<!-- HOW IT WORKS -->
<section class="how-it-works" id="how-it-works">
    <div class="container">
        <div class="section-header animate-on-scroll">
            <div class="section-label">✦ How It Works</div>
            <h2>Up and Running in <span class="gradient-text">3 Simple Steps</span></h2>
            <p>Get started with Krayin CRM in minutes, not days.</p>
        </div>
        <div class="steps">
            <div class="step animate-on-scroll">
                <div class="step-number">1</div>
                <h3>Sign In</h3>
                <p>Create your account and set up your workspace in seconds. No credit card required.</p>
            </div>
            <div class="step animate-on-scroll">
                <div class="step-number">2</div>
                <h3>Import Your Data</h3>
                <p>Bring in contacts, leads, and deals from CSV or other CRMs. Our importer handles it all.</p>
            </div>
            <div class="step animate-on-scroll">
                <div class="step-number">3</div>
                <h3>Start Closing</h3>
                <p>Use the pipeline, automate follow-ups, and watch your conversion rates soar.</p>
            </div>
        </div>
    </div>
</section>

<!-- SHOWCASE -->
<section class="showcase" id="showcase">
    <div class="container">
        <div class="showcase-grid animate-on-scroll">
            <div class="showcase-content">
                <div class="section-label">✦ Pipeline View</div>
                <h2>Visual Pipeline That <span class="gradient-text">Drives Results</span></h2>
                <p>See every deal at a glance. Drag and drop leads between stages, set priorities, and get instant insights on your sales pipeline.</p>
                <ul class="showcase-list">
                    <li>
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#22C55E" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
                        Drag-and-drop deal management
                    </li>
                    <li>
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#22C55E" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
                        Custom pipeline stages
                    </li>
                    <li>
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#22C55E" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
                        Real-time revenue forecasting
                    </li>
                    <li>
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#22C55E" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
                        Lead scoring & rotten lead alerts
                    </li>
                </ul>
            </div>
            <div class="showcase-visual">
                <div class="showcase-img">
                    <div class="showcase-img-inner">
                        <div class="si-header"><h4>Pipeline Performance</h4><span>Last 30 days</span></div>
                        <div class="si-bar"><div class="si-bar-fill" style="width:85%"></div></div>
                        <div class="si-bar"><div class="si-bar-fill" style="width:62%;background:linear-gradient(135deg,#EC4899,#F59E0B)"></div></div>
                        <div class="si-bar"><div class="si-bar-fill" style="width:45%;background:linear-gradient(135deg,#22C55E,#14B8A6)"></div></div>
                        <div class="si-bar"><div class="si-bar-fill" style="width:73%;background:linear-gradient(135deg,#F59E0B,#EF4444)"></div></div>
                        <div class="si-bar"><div class="si-bar-fill" style="width:91%;background:linear-gradient(135deg,#8B5CF6,#3B82F6)"></div></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- TESTIMONIALS -->
<section class="testimonials" id="testimonials">
    <div class="container">
        <div class="section-header animate-on-scroll">
            <div class="section-label">✦ Testimonials</div>
            <h2>Loved by Teams <span class="gradient-text">Everywhere</span></h2>
            <p>Hear from businesses who transformed their sales process with Krayin CRM.</p>
        </div>
        <div class="testimonials-grid">
            <div class="testimonial-card animate-on-scroll">
                <div class="testimonial-stars">★★★★★</div>
                <p class="testimonial-text">"Krayin transformed how we manage leads. Our conversion rate jumped 40% in the first quarter. The pipeline view is a game-changer."</p>
                <div class="testimonial-author">
                    <div class="testimonial-avatar">SM</div>
                    <div>
                        <div class="testimonial-name">Sarah Mitchell</div>
                        <div class="testimonial-role">VP Sales, TechCorp</div>
                    </div>
                </div>
            </div>
            <div class="testimonial-card animate-on-scroll">
                <div class="testimonial-stars">★★★★★</div>
                <p class="testimonial-text">"We migrated from Salesforce to Krayin and haven't looked back. Open source means we can customize everything to fit our workflow."</p>
                <div class="testimonial-author">
                    <div class="testimonial-avatar">JR</div>
                    <div>
                        <div class="testimonial-name">James Rodriguez</div>
                        <div class="testimonial-role">CTO, GrowthStack</div>
                    </div>
                </div>
            </div>
            <div class="testimonial-card animate-on-scroll">
                <div class="testimonial-stars">★★★★★</div>
                <p class="testimonial-text">"The email integration and workflow automation save us hours every week. It's like having an extra team member dedicated to follow-ups."</p>
                <div class="testimonial-author">
                    <div class="testimonial-avatar">AL</div>
                    <div>
                        <div class="testimonial-name">Aisha Lee</div>
                        <div class="testimonial-role">CEO, StartupHub</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA -->
<section class="cta">
    <div class="container">
        <div class="cta-box animate-on-scroll">
            <div class="blob blob-1"></div>
            <div class="blob blob-2"></div>
            <h2>Ready to Grow Your Business?</h2>
            <p>Join thousands of teams already using Krayin CRM to close more deals and build lasting customer relationships.</p>
            <div class="cta-actions">
                <a href="{{ url('admin/login') }}" class="btn-white">
                    Get Started Free
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
                </a>
                <a href="#features" class="btn-ghost">
                    Learn More
                </a>
            </div>
        </div>
    </div>
</section>

<!-- FOOTER -->
<footer class="footer">
    <div class="container">
        <div class="footer-grid">
            <div class="footer-brand">
                <a href="/" class="navbar-brand">
                    <div class="logo-icon">K</div>
                    Krayin CRM
                </a>
                <p>Free & open source Laravel CRM for SMEs and Enterprises. Complete customer lifecycle management.</p>
            </div>
            <div>
                <h4>Product</h4>
                <ul>
                    <li><a href="#features">Features</a></li>
                    <li><a href="#how-it-works">How it Works</a></li>
                    <li><a href="#showcase">Pipeline</a></li>
                    <li><a href="#testimonials">Testimonials</a></li>
                </ul>
            </div>
            <div>
                <h4>Resources</h4>
                <ul>
                    <li><a href="https://docs.krayincrm.com" target="_blank">Documentation</a></li>
                    <li><a href="https://github.com/krayin/laravel-crm" target="_blank">GitHub</a></li>
                    <li><a href="#">API Reference</a></li>
                    <li><a href="#">Changelog</a></li>
                </ul>
            </div>
            <div>
                <h4>Company</h4>
                <ul>
                    <li><a href="#">About</a></li>
                    <li><a href="#">Blog</a></li>
                    <li><a href="#">Contact</a></li>
                    <li><a href="#">Privacy Policy</a></li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom">
            <span>&copy; {{ date('Y') }} Krayin CRM. Built with ❤️ on Laravel.</span>
            <div class="footer-social">
                <a href="#" aria-label="Twitter">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
                </a>
                <a href="#" aria-label="GitHub">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><path d="M12 0c-6.626 0-12 5.373-12 12 0 5.302 3.438 9.8 8.207 11.387.599.111.793-.261.793-.577v-2.234c-3.338.726-4.033-1.416-4.033-1.416-.546-1.387-1.333-1.756-1.333-1.756-1.089-.745.083-.729.083-.729 1.205.084 1.839 1.237 1.839 1.237 1.07 1.834 2.807 1.304 3.492.997.107-.775.418-1.305.762-1.604-2.665-.305-5.467-1.334-5.467-5.931 0-1.311.469-2.381 1.236-3.221-.124-.303-.535-1.524.117-3.176 0 0 1.008-.322 3.301 1.23.957-.266 1.983-.399 3.003-.404 1.02.005 2.047.138 3.006.404 2.291-1.552 3.297-1.23 3.297-1.23.653 1.653.242 2.874.118 3.176.77.84 1.235 1.911 1.235 3.221 0 4.609-2.807 5.624-5.479 5.921.43.372.823 1.102.823 2.222v3.293c0 .319.192.694.801.576 4.765-1.589 8.199-6.086 8.199-11.386 0-6.627-5.373-12-12-12z"/></svg>
                </a>
            </div>
        </div>
    </div>
</footer>

<script>
    // Navbar scroll effect
    const navbar = document.getElementById('navbar');
    window.addEventListener('scroll', () => {
        navbar.classList.toggle('scrolled', window.scrollY > 50);
    });

    // Smooth scroll for anchor links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        });
    });

    // Scroll animations
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('visible');
            }
        });
    }, {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    });

    document.querySelectorAll('.animate-on-scroll').forEach(el => {
        observer.observe(el);
    });

    // Counter animation
    function animateCounters() {
        document.querySelectorAll('.hero-stat .number').forEach(counter => {
            const target = counter.getAttribute('data-target');
            if (target) {
                counter.style.animation = 'countUp 0.6s ease forwards';
            }
        });
    }
    setTimeout(animateCounters, 800);

    // Parallax blobs on mouse move
    document.addEventListener('mousemove', (e) => {
        const moveX = (e.clientX - window.innerWidth / 2) * 0.01;
        const moveY = (e.clientY - window.innerHeight / 2) * 0.01;
        document.querySelectorAll('.hero-bg .blob').forEach((blob, i) => {
            const factor = (i + 1) * 0.5;
            blob.style.transform = `translate(${moveX * factor}px, ${moveY * factor}px)`;
        });
    });

    // Mobile menu toggle
    const mobileToggle = document.getElementById('mobileToggle');
    const navLinks = document.querySelector('.navbar-links');
    if (mobileToggle && navLinks) {
        mobileToggle.addEventListener('click', () => {
            navLinks.style.display = navLinks.style.display === 'flex' ? 'none' : 'flex';
            navLinks.style.position = 'absolute';
            navLinks.style.top = '100%';
            navLinks.style.left = '0';
            navLinks.style.right = '0';
            navLinks.style.background = 'white';
            navLinks.style.flexDirection = 'column';
            navLinks.style.padding = '20px';
            navLinks.style.borderBottom = '1px solid var(--border)';
            navLinks.style.boxShadow = 'var(--shadow-md)';
        });
    }
</script>

</body>
</html>