<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>WebTAS Kehadiran</title>
    <meta name="description" content="WebTAS Kehadiran: staff attendance and overtime records, with a JSON API.">
    <meta name="theme-color" content="#f7f6f2" media="(prefers-color-scheme: light)">
    <meta name="theme-color" content="#16171a" media="(prefers-color-scheme: dark)">
    <link rel="icon" type="image/png" href="{{ asset('mobile/icons/favicon.png') }}">
    <style>
        :root {
            --paper: #f7f6f2;
            --ink: #1c1d1f;
            --muted: #5f6166;
            --rule: #dcdad3;
            --accent: #0b5cad;
            --code-bg: #efede7;
            --serif: "Iowan Old Style", "Palatino Linotype", Palatino, "Book Antiqua", Georgia, serif;
            --sans: ui-sans-serif, system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
            --mono: ui-monospace, SFMono-Regular, Menlo, Consolas, monospace;
        }

        @media (prefers-color-scheme: dark) {
            :root {
                --paper: #16171a;
                --ink: #e9e7e1;
                --muted: #a2a39f;
                --rule: #2e3034;
                --accent: #86b6ee;
                --code-bg: #1f2125;
            }
        }

        *,
        *::before,
        *::after {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: var(--paper);
            color: var(--ink);
            font: 16px/1.6 var(--sans);
            -webkit-font-smoothing: antialiased;
        }

        a {
            color: var(--accent);
            text-underline-offset: 3px;
            text-decoration-thickness: 1px;
        }

        a:hover {
            text-decoration-thickness: 2px;
        }

        :focus-visible {
            outline: 2px solid var(--accent);
            outline-offset: 3px;
        }

        code,
        pre {
            font-family: var(--mono);
            font-size: 0.875rem;
        }

        .wrap {
            width: min(1040px, 100% - 48px);
            margin-inline: auto;
        }

        /* Header */
        header {
            border-bottom: 1px solid var(--rule);
        }

        .masthead {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            padding: 18px 0;
        }

        .name {
            display: flex;
            align-items: center;
            gap: 10px;
            color: var(--ink);
            text-decoration: none;
            font-weight: 650;
        }

        .name img {
            width: 30px;
            height: 30px;
            border-radius: 6px;
            background: #fff;
        }

        .name span {
            color: var(--muted);
            font-weight: 400;
        }

        nav {
            display: flex;
            gap: 22px;
            font-size: 0.95rem;
        }

        nav a {
            color: var(--ink);
            text-decoration: none;
            white-space: nowrap;
        }

        nav a:hover {
            text-decoration: underline;
        }

        /* Intro */
        .intro {
            display: grid;
            grid-template-columns: minmax(0, 1fr) auto;
            gap: 64px;
            align-items: start;
            padding: 64px 0 56px;
        }

        h1 {
            font-family: var(--serif);
            font-weight: 400;
            font-size: clamp(2.4rem, 5vw, 3.6rem);
            line-height: 1.05;
            letter-spacing: -0.01em;
            margin: 0 0 24px;
        }

        .lead {
            font-size: 1.15rem;
            max-width: 36em;
            margin: 0 0 40px;
        }

        .facts {
            display: grid;
            grid-template-columns: repeat(3, auto);
            justify-content: start;
            gap: 8px 48px;
            margin: 0;
            padding-top: 20px;
            border-top: 1px solid var(--rule);
        }

        .facts dt {
            font-size: 0.78rem;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: var(--muted);
        }

        .facts dd {
            margin: 2px 0 0;
        }

        .preview {
            margin: 0;
        }

        /*
         * The app is laid out at a real phone viewport (390 x 844, an iPhone 14/15)
         * and then scaled down to fit the column, so it wraps the way it does on a phone.
         */
        .phone {
            --vw: 390px;
            --vh: 844px;
            --scale: 0.76;
            --bezel: 11px;
            position: relative;
            width: calc(var(--vw) * var(--scale) + var(--bezel) * 2);
            padding: var(--bezel);
            border-radius: 50px;
            background: #121315;
            box-shadow:
                0 0 0 1.5px #3b3d42,
                0 0 0 4px #1d1e21,
                0 24px 48px -16px rgba(0, 0, 0, 0.35);
        }

        /* Side buttons */
        .phone::before,
        .phone::after {
            content: "";
            position: absolute;
            width: 4px;
            border-radius: 2px;
            background: #2a2c30;
        }

        .phone::before {
            left: -7px;
            top: 150px;
            height: 92px;
            box-shadow: 0 -58px 0 -20px #2a2c30;
        }

        .phone::after {
            right: -7px;
            top: 180px;
            height: 70px;
        }

        .screen {
            --status: 47px;
            --app-bg: #f3f5f4;
            --app-ink: #000;
            position: relative;
            width: calc(var(--vw) * var(--scale));
            height: calc(var(--vh) * var(--scale));
            border-radius: 39px;
            overflow: hidden;
            background: var(--app-bg);
        }

        @media (prefers-color-scheme: dark) {
            .screen {
                --app-bg: #0c0f0e;
                --app-ink: #fff;
            }
        }

        /* Status bar: the iframe has no safe area, so keep the app below the island. */
        .status-bar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            height: calc(var(--status) * var(--scale));
            padding: 0 26px 0 30px;
            color: var(--app-ink);
            font: 600 11.5px/1 var(--sans);
        }

        .status-bar svg {
            display: block;
            height: 9px;
            width: auto;
            fill: currentColor;
        }

        .screen iframe {
            display: block;
            width: var(--vw);
            height: calc(var(--vh) - var(--status));
            border: 0;
            background: var(--app-bg);
            transform: scale(var(--scale));
            transform-origin: 0 0;
        }

        /* Dynamic island */
        .screen::after {
            content: "";
            position: absolute;
            top: 8px;
            left: 50%;
            width: 80px;
            height: 22px;
            border-radius: 11px;
            background: #000;
            transform: translateX(-50%);
            pointer-events: none;
        }

        .preview figcaption {
            margin-top: 18px;
            font-size: 0.85rem;
            color: var(--muted);
        }

        /* Two audiences */
        .split {
            display: grid;
            grid-template-columns: minmax(0, 5fr) minmax(0, 7fr);
            border-top: 1px solid var(--ink);
        }

        .split > section {
            padding: 32px 0 64px;
        }

        .split > section + section {
            padding-left: 48px;
            margin-left: 48px;
            border-left: 1px solid var(--rule);
        }

        h2 {
            font-family: var(--serif);
            font-weight: 400;
            font-size: 1.75rem;
            margin: 0 0 12px;
        }

        .split p {
            margin: 0 0 20px;
            max-width: 34em;
        }

        .qr {
            display: inline-block;
            padding: 10px;
            background: #fff;
            border: 1px solid var(--rule);
            border-radius: 8px;
            line-height: 0;
            margin-bottom: 24px;
        }

        .qr svg {
            width: 160px;
            height: 160px;
        }

        .button {
            display: inline-block;
            padding: 11px 20px;
            border-radius: 8px;
            background: var(--ink);
            color: var(--paper);
            font-weight: 600;
            text-decoration: none;
        }

        .button:hover {
            opacity: 0.88;
        }

        .small {
            font-size: 0.9rem;
            color: var(--muted);
        }

        .label {
            display: block;
            font-size: 0.78rem;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: var(--muted);
            margin-bottom: 6px;
        }

        .base-url {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 24px;
        }

        .base-url code {
            min-width: 0;
            overflow-x: auto;
            white-space: nowrap;
            padding: 6px 10px;
            background: var(--code-bg);
            border-radius: 6px;
        }

        .copy {
            flex: none;
            padding: 0;
            border: 0;
            background: none;
            color: var(--accent);
            font: inherit;
            font-size: 0.9rem;
            cursor: pointer;
            text-decoration: underline;
            text-underline-offset: 3px;
        }

        pre {
            margin: 0 0 28px;
            padding: 14px 16px;
            background: var(--code-bg);
            border-radius: 8px;
            overflow-x: auto;
            line-height: 1.55;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 24px;
            font-size: 0.93rem;
        }

        th {
            text-align: left;
            font-weight: 400;
            font-size: 0.78rem;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: var(--muted);
            padding: 0 12px 8px 0;
            border-bottom: 1px solid var(--rule);
        }

        td {
            padding: 9px 12px 9px 0;
            border-bottom: 1px solid var(--rule);
            vertical-align: top;
        }

        td:first-child {
            width: 52px;
            font-family: var(--mono);
            font-size: 0.8rem;
            color: var(--muted);
        }

        td code {
            white-space: nowrap;
        }

        td:last-child {
            color: var(--muted);
        }

        .links {
            display: flex;
            flex-wrap: wrap;
            gap: 8px 24px;
        }

        /* Footer */
        footer {
            border-top: 1px solid var(--rule);
            padding: 20px 0 40px;
            font-size: 0.88rem;
            color: var(--muted);
        }

        footer .wrap {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            gap: 8px 24px;
        }

        footer a {
            color: var(--muted);
        }

        .sr-only {
            position: absolute;
            width: 1px;
            height: 1px;
            overflow: hidden;
            clip-path: inset(50%);
            white-space: nowrap;
        }

        /* Narrow screens */
        @media (max-width: 900px) {
            .intro {
                grid-template-columns: minmax(0, 1fr);
                padding: 40px 0;
            }

            .preview {
                display: none;
            }

            .split {
                grid-template-columns: minmax(0, 1fr);
            }

            .split > section + section {
                padding-left: 0;
                margin-left: 0;
                border-left: 0;
                border-top: 1px solid var(--rule);
            }
        }

        @media (max-width: 600px) {
            nav .optional {
                display: none;
            }

            .name span {
                display: none;
            }

            td code {
                white-space: normal;
                word-break: break-all;
            }

            .facts {
                grid-template-columns: minmax(0, 1fr);
            }

            /* People on a phone open the app directly; the QR code is for desktops. */
            .qr {
                display: none;
            }

            .button {
                display: block;
                text-align: center;
            }

            td:last-child,
            th:last-child {
                display: none;
            }
        }
    </style>
</head>

<body>
    <header>
        <div class="wrap masthead">
            <a href="{{ route('home') }}" class="name">
                <img src="{{ asset('mobile/icons/128x128.png') }}" alt="" width="30" height="30">
                WebTAS <span>Kehadiran</span>
            </a>
            <nav aria-label="Main">
                <a href="{{ $appUrl }}">App</a>
                @if ($docsAvailable)
                    <a href="{{ url('/docs/api') }}">API reference</a>
                @endif
                <a href="{{ url('/up') }}" class="optional">Status</a>
            </nav>
        </div>
    </header>

    <main class="wrap">
        <div class="intro">
            <div>
                <h1>WebTAS Kehadiran</h1>
                <p class="lead">
                    Staff record when they start and finish work, including overtime, from their phone.
                    Each record keeps the time, the GPS position and, when needed, a photo.
                    Records can be searched by month and downloaded as a PDF.
                </p>
                <dl class="facts">
                    <div>
                        <dt>Runs on</dt>
                        <dd>Any phone browser</dd>
                    </div>
                    <div>
                        <dt>Sign in with</dt>
                        <dd>Staff email</dd>
                    </div>
                    <div>
                        <dt>Reports</dt>
                        <dd>PDF, last 50 records</dd>
                    </div>
                </dl>
            </div>

            <figure class="preview">
                <div class="phone">
                    <div class="screen">
                        <div class="status-bar" aria-hidden="true">
                            <span>9:41</span>
                            <svg viewBox="0 0 40 12">
                                <rect x="0" y="8" width="3" height="4" rx="1" />
                                <rect x="4.5" y="6" width="3" height="6" rx="1" />
                                <rect x="9" y="3.5" width="3" height="8.5" rx="1" />
                                <rect x="13.5" y="1" width="3" height="11" rx="1" />
                                <rect x="20" y="1" width="17" height="10" rx="3" fill="none" stroke="currentColor" stroke-width="1" opacity="0.45" />
                                <rect x="21.5" y="2.5" width="14" height="7" rx="1.6" />
                                <rect x="38" y="4.5" width="1.5" height="3" rx="0.75" opacity="0.45" />
                            </svg>
                        </div>
                        <iframe src="{{ $appUrl }}" title="WebTAS app preview" loading="lazy"></iframe>
                    </div>
                </div>
                <figcaption>The app, running live.</figcaption>
            </figure>
        </div>

        <div class="split">
            <section aria-labelledby="staff">
                <h2 id="staff">For staff</h2>
                <p>Scan with your phone camera to open the app. Use <em>Add to Home Screen</em> to keep it like any other app.</p>
                <div class="qr" role="img" aria-label="QR code that opens {{ $appUrl }}">{!! $appQrSvg !!}</div>
                <div>
                    <a href="{{ $appUrl }}" class="button">Open the app</a>
                </div>
            </section>

            <section aria-labelledby="developers">
                <h2 id="developers">For developers</h2>
                <p>The app runs on a JSON API. Sign in once, then put the token at the end of each request path.</p>

                <span class="label">Base URL</span>
                <div class="base-url">
                    <code id="base-url">{{ $apiBaseUrl }}</code>
                    <button type="button" class="copy" data-copy="base-url">Copy</button>
                </div>

                <span class="label">Sign in</span>
                <pre><code>curl -X POST {{ $apiBaseUrl }}/login \
  -H "Accept: application/json" \
  -d email=you@example.com -d password=secret</code></pre>

                <table>
                    <caption class="sr-only">Main endpoints</caption>
                    <thead>
                        <tr>
                            <th scope="col"><span class="sr-only">Method</span></th>
                            <th scope="col">Endpoint</th>
                            <th scope="col">What it does</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($endpoints as [$method, $path, $description])
                            <tr>
                                <td>{{ $method }}</td>
                                <td><code>{{ $path }}</code></td>
                                <td>{{ $description }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                @if ($docsAvailable)
                    <div class="links">
                        <a href="{{ url('/docs/api') }}">Full API reference, with a request runner</a>
                        <a href="{{ url('/docs/api.json') }}">OpenAPI JSON</a>
                    </div>
                @else
                    <p class="small">The full API reference is turned off on this server.</p>
                @endif
            </section>
        </div>
    </main>

    <footer>
        <div class="wrap">
            <span>WebTAS {{ $version }}</span>
            <a href="{{ url('/up') }}">Service status</a>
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
                    button.textContent = 'Select and copy';
                }
                setTimeout(() => (button.textContent = 'Copy'), 1600);
            });
        });
    </script>
</body>

</html>
