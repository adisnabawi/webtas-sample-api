<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>WEBTAS · Attendance app and API</title>
    <meta name="description" content="Record attendance from any phone with location and photo evidence. Includes a documented REST API.">
    <meta name="theme-color" content="#005bbb">
    <link rel="icon" type="image/png" href="{{ asset('mobile/icons/favicon.png') }}">
    <style>
        :root {
            --brand: #005bbb;
            --brand-strong: #00468f;
            --accent: #00975f;
            --bg: #f6f8fb;
            --surface: #ffffff;
            --surface-muted: #eef2f8;
            --text: #0f1b2d;
            --text-muted: #51607a;
            --border: #dbe2ee;
            --code-bg: #0f1b2d;
            --code-text: #e6edf7;
            --shadow: 0 1px 2px rgb(15 27 45 / 6%), 0 12px 32px rgb(15 27 45 / 8%);
            --radius: 16px;
        }

        @media (prefers-color-scheme: dark) {
            :root {
                --brand: #4d9bff;
                --brand-strong: #7db5ff;
                --accent: #3ccf91;
                --bg: #0b1220;
                --surface: #121b2d;
                --surface-muted: #18233a;
                --text: #e8eef8;
                --text-muted: #9fb0cc;
                --border: #24324d;
                --code-bg: #070c16;
                --shadow: 0 1px 2px rgb(0 0 0 / 30%), 0 12px 32px rgb(0 0 0 / 35%);
            }
        }

        *,
        *::before,
        *::after {
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            margin: 0;
            font-family: ui-sans-serif, system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
            background: var(--bg);
            color: var(--text);
            line-height: 1.6;
            -webkit-font-smoothing: antialiased;
        }

        a {
            color: inherit;
        }

        code,
        pre {
            font-family: ui-monospace, SFMono-Regular, Menlo, Consolas, monospace;
        }

        :focus-visible {
            outline: 3px solid var(--brand);
            outline-offset: 3px;
            border-radius: 6px;
        }

        .container {
            width: min(1120px, 100% - 40px);
            margin-inline: auto;
        }

        /* Header */
        .site-header {
            position: sticky;
            top: 0;
            z-index: 10;
            background: color-mix(in srgb, var(--bg) 85%, transparent);
            backdrop-filter: saturate(180%) blur(12px);
            border-bottom: 1px solid var(--border);
        }

        .nav {
            display: flex;
            align-items: center;
            justify-content: space-between;
            height: 64px;
            gap: 16px;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 10px;
            font-weight: 700;
            font-size: 1.1rem;
            letter-spacing: 0.02em;
            text-decoration: none;
        }

        .brand img {
            width: 36px;
            height: 36px;
            background: #fff;
            border-radius: 10px;
            padding: 3px;
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 4px;
        }

        .nav-links a:not(.btn) {
            text-decoration: none;
            color: var(--text-muted);
            font-weight: 500;
            padding: 8px 12px;
            border-radius: 8px;
        }

        .nav-links a:not(.btn):hover {
            color: var(--text);
            background: var(--surface-muted);
        }

        /* Buttons */
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            min-height: 48px;
            padding: 12px 22px;
            border-radius: 12px;
            font-weight: 600;
            font-size: 1rem;
            text-decoration: none;
            border: 1px solid transparent;
            transition: transform 0.15s ease, background-color 0.15s ease, border-color 0.15s ease;
        }

        .btn:hover {
            transform: translateY(-1px);
        }

        .btn svg {
            width: 20px;
            height: 20px;
            flex: none;
        }

        .btn-primary {
            background: var(--brand);
            color: #fff;
        }

        .btn-primary:hover {
            background: var(--brand-strong);
        }

        @media (prefers-color-scheme: dark) {
            .btn-primary {
                color: #04101f;
            }
        }

        .btn-secondary {
            background: var(--surface);
            border-color: var(--border);
            color: var(--text);
        }

        .btn-secondary:hover {
            border-color: var(--brand);
        }

        .btn-sm {
            min-height: 38px;
            padding: 8px 14px;
            font-size: 0.9rem;
            border-radius: 10px;
        }

        /* Hero */
        .hero {
            padding: 72px 0 88px;
            display: grid;
            grid-template-columns: 1.1fr 0.9fr;
            gap: 56px;
            align-items: center;
        }

        .eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 6px 12px;
            border-radius: 999px;
            background: color-mix(in srgb, var(--accent) 14%, transparent);
            color: var(--accent);
            font-weight: 600;
            font-size: 0.85rem;
        }

        .eyebrow::before {
            content: "";
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: currentColor;
        }

        h1 {
            font-size: clamp(2.1rem, 4.5vw, 3.4rem);
            line-height: 1.1;
            letter-spacing: -0.02em;
            margin: 20px 0 16px;
        }

        h1 span {
            color: var(--brand);
        }

        .lead {
            font-size: 1.15rem;
            color: var(--text-muted);
            max-width: 34em;
            margin: 0 0 32px;
        }

        .cta-row {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
        }

        .hero-meta {
            display: flex;
            flex-wrap: wrap;
            gap: 8px 20px;
            margin: 28px 0 0;
            padding: 0;
            list-style: none;
            color: var(--text-muted);
            font-size: 0.92rem;
        }

        .hero-meta li {
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .hero-meta svg {
            width: 18px;
            height: 18px;
            color: var(--accent);
        }

        /* Phone preview */
        .phone-wrap {
            display: flex;
            justify-content: center;
            position: relative;
        }

        .phone-wrap::before {
            content: "";
            position: absolute;
            inset: 10% 5%;
            background: radial-gradient(closest-side, color-mix(in srgb, var(--brand) 35%, transparent), transparent);
            filter: blur(40px);
            z-index: -1;
        }

        .phone {
            width: 320px;
            aspect-ratio: 9 / 19;
            border-radius: 44px;
            padding: 12px;
            background: #0f1b2d;
            box-shadow: var(--shadow), inset 0 0 0 2px #2a3a57;
        }

        .phone iframe {
            width: 100%;
            height: 100%;
            border: 0;
            border-radius: 34px;
            background: #fff;
        }

        .phone-caption {
            text-align: center;
            color: var(--text-muted);
            font-size: 0.85rem;
            margin-top: 14px;
        }

        /* Sections */
        section {
            padding: 80px 0;
        }

        .section-alt {
            background: var(--surface);
            border-block: 1px solid var(--border);
        }

        .section-head {
            max-width: 640px;
            margin-bottom: 40px;
        }

        .section-head h2 {
            font-size: clamp(1.6rem, 3vw, 2.2rem);
            letter-spacing: -0.01em;
            line-height: 1.2;
            margin: 0 0 12px;
        }

        .section-head p {
            color: var(--text-muted);
            margin: 0;
            font-size: 1.05rem;
        }

        .features {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
        }

        .card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 24px;
        }

        .section-alt .card {
            background: var(--bg);
        }

        .card h3 {
            margin: 16px 0 6px;
            font-size: 1.05rem;
        }

        .card p {
            margin: 0;
            color: var(--text-muted);
            font-size: 0.95rem;
        }

        .icon {
            width: 44px;
            height: 44px;
            display: grid;
            place-items: center;
            border-radius: 12px;
            background: color-mix(in srgb, var(--brand) 12%, transparent);
            color: var(--brand);
        }

        .icon svg {
            width: 22px;
            height: 22px;
        }

        /* API */
        .api-grid {
            display: grid;
            grid-template-columns: minmax(0, 1fr) minmax(0, 1fr);
            gap: 24px;
            align-items: start;
        }

        .base-url {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 10px 10px 10px 16px;
            border-radius: 12px;
            background: var(--surface-muted);
            border: 1px solid var(--border);
            margin-bottom: 24px;
        }

        .base-url .label {
            font-size: 0.8rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            color: var(--text-muted);
            flex: none;
        }

        .base-url code {
            flex: 1;
            min-width: 0;
            overflow-x: auto;
            white-space: nowrap;
            font-size: 0.95rem;
        }

        .copy-btn {
            flex: none;
            cursor: pointer;
            font: inherit;
        }

        .steps {
            counter-reset: step;
            list-style: none;
            margin: 0;
            padding: 0;
            display: grid;
            grid-template-columns: minmax(0, 1fr);
            gap: 16px;
        }

        .steps li {
            counter-increment: step;
            position: relative;
            padding-left: 44px;
        }

        .steps li::before {
            content: counter(step);
            position: absolute;
            left: 0;
            top: 0;
            width: 30px;
            height: 30px;
            border-radius: 50%;
            display: grid;
            place-items: center;
            font-weight: 700;
            font-size: 0.9rem;
            background: var(--brand);
            color: #fff;
        }

        .steps strong {
            display: block;
            margin-bottom: 6px;
        }

        pre {
            margin: 0;
            padding: 14px 16px;
            border-radius: 12px;
            background: var(--code-bg);
            color: var(--code-text);
            font-size: 0.85rem;
            line-height: 1.55;
            overflow-x: auto;
        }

        .endpoints {
            width: 100%;
            border-collapse: collapse;
            font-size: 0.93rem;
        }

        .endpoints td {
            padding: 12px 8px;
            border-bottom: 1px solid var(--border);
            vertical-align: top;
        }

        .endpoints tr:last-child td {
            border-bottom: 0;
        }

        .endpoints code {
            font-size: 0.88rem;
            word-break: break-all;
        }

        .endpoints .desc {
            color: var(--text-muted);
        }

        .method {
            display: inline-block;
            min-width: 52px;
            text-align: center;
            padding: 2px 8px;
            border-radius: 6px;
            font-size: 0.75rem;
            font-weight: 700;
            font-family: ui-monospace, SFMono-Regular, Menlo, Consolas, monospace;
        }

        .method-get {
            background: color-mix(in srgb, var(--accent) 16%, transparent);
            color: var(--accent);
        }

        .method-post {
            background: color-mix(in srgb, var(--brand) 16%, transparent);
            color: var(--brand);
        }

        .card-foot {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin-top: 20px;
            padding-top: 20px;
            border-top: 1px solid var(--border);
            color: var(--text-muted);
            font-size: 0.9rem;
        }

        .notice {
            padding: 14px 16px;
            border-radius: 12px;
            border: 1px dashed var(--border);
            color: var(--text-muted);
            font-size: 0.92rem;
        }

        .sr-only {
            position: absolute;
            width: 1px;
            height: 1px;
            overflow: hidden;
            clip-path: inset(50%);
            white-space: nowrap;
        }

        /* Footer */
        footer {
            padding: 32px 0 48px;
            color: var(--text-muted);
            font-size: 0.9rem;
        }

        .footer-row {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            gap: 12px;
        }

        footer a {
            text-decoration: none;
        }

        footer a:hover {
            color: var(--text);
        }

        .footer-links {
            display: flex;
            gap: 20px;
        }

        /* Responsive */
        @media (max-width: 960px) {
            .hero {
                grid-template-columns: 1fr;
                padding: 48px 0 64px;
                text-align: center;
            }

            .lead {
                margin-inline: auto;
            }

            .cta-row,
            .hero-meta {
                justify-content: center;
            }

            .phone-wrap {
                display: none;
            }

            .features {
                grid-template-columns: repeat(2, 1fr);
            }

            .api-grid {
                grid-template-columns: minmax(0, 1fr);
            }
        }

        @media (max-width: 600px) {
            .nav-links .hide-sm {
                display: none;
            }

            section {
                padding: 56px 0;
            }

            .features {
                grid-template-columns: 1fr;
            }

            .cta-row .btn {
                width: 100%;
            }

            .endpoints td:last-child {
                display: none;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            html {
                scroll-behavior: auto;
            }

            .btn {
                transition: none;
            }

            .btn:hover {
                transform: none;
            }
        }
    </style>
</head>

<body>
    <header class="site-header">
        <nav class="container nav" aria-label="Main">
            <a href="{{ route('home') }}" class="brand">
                <img src="{{ asset('mobile/icons/128x128.png') }}" alt="" width="36" height="36">
                WEBTAS
            </a>
            <div class="nav-links">
                <a href="#features" class="hide-sm">Features</a>
                <a href="#api" class="hide-sm">API</a>
                @if ($docsAvailable)
                    <a href="{{ url('/docs/api') }}">Docs</a>
                @endif
                <a href="{{ url('/mobile/index.html') }}" class="btn btn-primary btn-sm">Open app</a>
            </div>
        </nav>
    </header>

    <main>
        <div class="container hero">
            <div>
                <span class="eyebrow">Sistem Kehadiran · Attendance</span>
                <h1>Record attendance from anywhere, <span>verified by location.</span></h1>
                <p class="lead">
                    Staff clock in and out from their phone with GPS coordinates and a photo.
                    Supervisors get a full history and PDF reports. Everything runs on a documented REST API.
                </p>
                <div class="cta-row">
                    <a href="{{ url('/mobile/index.html') }}" class="btn btn-primary">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="6" y="2" width="12" height="20" rx="2" /><path d="M11 18h2" /></svg>
                        Open mobile app
                    </a>
                    @if ($docsAvailable)
                        <a href="{{ url('/docs/api') }}" class="btn btn-secondary">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m8 6-6 6 6 6" /><path d="m16 6 6 6-6 6" /></svg>
                            API documentation
                        </a>
                    @else
                        <a href="#api" class="btn btn-secondary">API overview</a>
                    @endif
                </div>
                <ul class="hero-meta">
                    <li>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6 9 17l-5-5" /></svg>
                        Installable on any phone
                    </li>
                    <li>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6 9 17l-5-5" /></svg>
                        No app store needed
                    </li>
                    <li>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6 9 17l-5-5" /></svg>
                        Try every endpoint in the browser
                    </li>
                </ul>
            </div>

            <div class="phone-wrap">
                <div>
                    <div class="phone">
                        <iframe src="{{ url('/mobile/index.html') }}" title="WEBTAS mobile app preview" loading="lazy"></iframe>
                    </div>
                    <p class="phone-caption">Live preview: this is the real app</p>
                </div>
            </div>
        </div>

        <section id="features" class="section-alt">
            <div class="container">
                <div class="section-head">
                    <h2>Everything needed to track attendance</h2>
                    <p>Built for staff working on site, in the office or overtime, with records they can't fake.</p>
                </div>
                <div class="features">
                    <div class="card">
                        <div class="icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 22s7-6.2 7-12a7 7 0 1 0-14 0c0 5.8 7 12 7 12Z" /><circle cx="12" cy="10" r="2.5" /></svg></div>
                        <h3>GPS time in &amp; out</h3>
                        <p>Each clock-in and clock-out stores the coordinates and place name.</p>
                    </div>
                    <div class="card">
                        <div class="icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 7h3l2-3h6l2 3h3v13H4Z" /><circle cx="12" cy="13" r="3.5" /></svg></div>
                        <h3>Photo evidence</h3>
                        <p>Attach a photo to any record. Users can only add photos to their own records.</p>
                    </div>
                    <div class="card">
                        <div class="icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M14 3H6v18h12V7Z" /><path d="M14 3v4h4" /><path d="M9 13h6M9 17h6" /></svg></div>
                        <h3>History &amp; PDF reports</h3>
                        <p>Filter by month, type or place, and download the latest records as a PDF.</p>
                    </div>
                    <div class="card">
                        <div class="icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="4" y="11" width="16" height="10" rx="2" /><path d="M8 11V7a4 4 0 0 1 8 0v4" /></svg></div>
                        <h3>Secure by default</h3>
                        <p>Hashed API tokens, validated input and rate-limited sign-in.</p>
                    </div>
                </div>
            </div>
        </section>

        <section id="api">
            <div class="container">
                <div class="section-head">
                    <h2>API documentation</h2>
                    <p>
                        The mobile app uses the same JSON API you can build on.
                        Sign in once, then send the token with every request.
                    </p>
                </div>

                <div class="base-url">
                    <span class="label">Base URL</span>
                    <code id="base-url">{{ $apiBaseUrl }}</code>
                    <button type="button" class="btn btn-secondary btn-sm copy-btn" data-copy="base-url">Copy</button>
                </div>

                <div class="api-grid">
                    <div class="card">
                        <ol class="steps">
                            <li>
                                <strong>Sign in to get a token</strong>
                                <pre><code>curl -X POST {{ $apiBaseUrl }}/login \
  -H "Accept: application/json" \
  -d email=demo@example.com -d password=password</code></pre>
                            </li>
                            <li>
                                <strong>Record time in</strong>
                                <pre><code>curl -X POST {{ $apiBaseUrl }}/timein/$TOKEN \
  -H "Accept: application/json" \
  -d latitude=2.9264 -d longitude=101.6964 \
  -d place="Main office"</code></pre>
                            </li>
                            <li>
                                <strong>Read your history</strong>
                                <pre><code>curl {{ $apiBaseUrl }}/history/$TOKEN \
  -H "Accept: application/json"</code></pre>
                            </li>
                        </ol>
                    </div>

                    <div class="card">
                        <table class="endpoints">
                            <caption class="sr-only">Main API endpoints</caption>
                            <tbody>
                                @foreach ($endpoints as [$method, $path, $description])
                                    <tr>
                                        <td><span class="method method-{{ strtolower($method) }}">{{ $method }}</span></td>
                                        <td><code>{{ $path }}</code></td>
                                        <td class="desc">{{ $description }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                        <div class="card-foot">
                            @if ($docsAvailable)
                                <span>Full request and response schemas, with <strong>Send API Request</strong>.</span>
                                <a href="{{ url('/docs/api') }}" class="btn btn-primary btn-sm">Open interactive docs</a>
                            @else
                                <span class="notice">Interactive docs are turned off on this server (<code>API_DOCS_PUBLIC=false</code>).</span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <footer>
        <div class="container footer-row">
            <span>WEBTAS · Attendance app and API</span>
            <div class="footer-links">
                <a href="{{ url('/mobile/index.html') }}">Mobile app</a>
                @if ($docsAvailable)
                    <a href="{{ url('/docs/api') }}">API docs</a>
                    <a href="{{ url('/docs/api.json') }}">OpenAPI JSON</a>
                @endif
                <a href="{{ url('/up') }}">Status</a>
            </div>
        </div>
    </footer>

    <script>
        document.querySelectorAll('[data-copy]').forEach((button) => {
            button.addEventListener('click', async () => {
                const text = document.getElementById(button.dataset.copy).textContent.trim();
                try {
                    await navigator.clipboard.writeText(text);
                    button.textContent = 'Copied';
                } catch {
                    button.textContent = 'Press ⌘C';
                }
                setTimeout(() => (button.textContent = 'Copy'), 1600);
            });
        });
    </script>
</body>

</html>
