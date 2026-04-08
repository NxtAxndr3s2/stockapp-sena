<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'StockApp SENA') }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        :root {
            --auth-ink: #111827;
            --auth-muted: #6b7280;
            --auth-line: #e5e7eb;
            --auth-soft: #f8fafc;
            --auth-accent: #0f172a;
            --auth-accent-hover: #1f2937;
        }

        body {
            margin: 0;
            min-height: 100vh;
            color: var(--auth-ink);
            font-family: "Figtree", "Public Sans", -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            background:
                radial-gradient(circle at 12% 8%, #efe6ff 0%, transparent 28%),
                radial-gradient(circle at 88% 4%, #f6e8ff 0%, transparent 24%),
                #d7d7da;
        }

        .auth-shell {
            min-height: 100vh;
            padding: 26px;
            display: grid;
            place-items: center;
        }

        .auth-window {
            width: min(1160px, 100%);
            border-radius: 20px;
            overflow: hidden;
            border: 1px solid #d9d9dd;
            background: #f3f4f6;
            box-shadow: 0 20px 45px rgba(15, 23, 42, 0.2);
        }

        .auth-browser {
            height: 48px;
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 0 14px;
            border-bottom: 1px solid #e3e4e8;
            background: #f5f5f7;
        }

        .auth-dot {
            width: 9px;
            height: 9px;
            border-radius: 999px;
            display: inline-block;
        }

        .auth-dot.red { background: #f87171; }
        .auth-dot.yellow { background: #fbbf24; }
        .auth-dot.green { background: #4ade80; }

        .auth-address {
            margin-left: 12px;
            flex: 1;
            height: 28px;
            border-radius: 999px;
            border: 1px solid #e7e7eb;
            background: #fff;
            color: #6b7280;
            font-size: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            max-width: 340px;
        }

        .auth-content {
            min-height: 680px;
            display: grid;
            grid-template-columns: 1.12fr 0.88fr;
        }

        .auth-visual {
            position: relative;
            padding: 34px;
            background-image:
                linear-gradient(180deg, rgba(76, 29, 149, 0.48) 0%, rgba(17, 24, 39, 0.88) 84%),
                url('https://images.unsplash.com/photo-1586528116311-ad8dd3c8310d?auto=format&fit=crop&w=1700&q=80');
            background-size: cover;
            background-position: center;
        }

        .auth-back {
            color: #e5e7eb;
            text-decoration: none;
            font-size: 13px;
        }

        .auth-brand {
            font-size: 30px;
            font-weight: 900;
            letter-spacing: -0.03em;
            color: #f8fafc;
        }

        .auth-brand small {
            display: block;
            margin-top: 6px;
            font-size: 13px;
            font-weight: 500;
            color: #d1d5db;
            letter-spacing: 0;
        }

        .auth-visual-copy {
            position: absolute;
            left: 34px;
            right: 34px;
            bottom: 34px;
            color: #ffffff;
        }

        .auth-visual-copy h2 {
            margin: 0;
            font-size: clamp(30px, 3vw, 48px);
            line-height: 1.04;
            font-weight: 800;
            letter-spacing: -0.03em;
        }

        .auth-visual-copy p {
            margin: 14px 0 0;
            color: #d1d5db;
            max-width: 520px;
            font-size: 14px;
            line-height: 1.55;
        }

        .auth-panel {
            background: #ffffff;
            padding: 38px 34px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .auth-form-wrap {
            width: 100%;
            max-width: 390px;
        }

        .auth-eyebrow {
            margin: 0 0 8px;
            color: #475569;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
        }

        .auth-title {
            margin: 0;
            color: #111827;
            font-size: clamp(30px, 2.2vw, 42px);
            line-height: 1.05;
            font-weight: 800;
            letter-spacing: -0.03em;
        }

        .auth-subtitle {
            margin: 12px 0 0;
            color: var(--auth-muted);
            font-size: 14px;
            line-height: 1.5;
        }

        .auth-label {
            margin-bottom: 8px;
            color: #111827 !important;
            font-weight: 700 !important;
            font-size: 13px !important;
        }

        .auth-input {
            width: 100% !important;
            border: 1px solid var(--auth-line) !important;
            background: #ffffff !important;
            border-radius: 11px !important;
            padding: 0.72rem 0.88rem !important;
            font-size: 14px !important;
            box-shadow: none !important;
        }

        .auth-input:focus {
            border-color: #94a3b8 !important;
            box-shadow: 0 0 0 3px rgba(148, 163, 184, 0.26) !important;
        }

        .auth-remember input {
            border-radius: 6px;
            border-color: #cbd5e1;
        }

        .auth-link {
            color: #1f2937;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
        }

        .auth-link:hover {
            text-decoration: underline;
            color: #111827;
        }

        .auth-submit {
            width: 100%;
            border: 0;
            border-radius: 999px;
            padding: 0.83rem 1rem;
            background: var(--auth-accent);
            color: #ffffff;
            font-size: 15px;
            font-weight: 700;
            letter-spacing: 0.01em;
            transition: background-color 0.2s ease;
        }

        .auth-submit:hover {
            background: var(--auth-accent-hover);
        }

        .auth-divider {
            margin: 20px 0;
            color: #94a3b8;
            font-size: 12px;
            text-align: center;
            position: relative;
        }

        .auth-divider span {
            padding: 0 12px;
            background: #ffffff;
            position: relative;
            z-index: 1;
        }

        .auth-divider::before {
            content: "";
            position: absolute;
            left: 0;
            right: 0;
            top: 50%;
            border-top: 1px solid #e2e8f0;
            transform: translateY(-50%);
        }

        .auth-social {
            width: 100%;
            border: 1px solid var(--auth-line);
            border-radius: 999px;
            background: var(--auth-soft);
            color: #1f2937;
            font-size: 14px;
            font-weight: 600;
            padding: 0.74rem 0.9rem;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .auth-social img {
            width: 18px;
            height: 18px;
        }

        .auth-mobile-brand {
            display: none;
            margin-bottom: 18px;
            font-size: 24px;
            font-weight: 900;
            letter-spacing: -0.02em;
            color: #0f172a;
        }

        @media (max-width: 1000px) {
            .auth-content {
                grid-template-columns: 1fr;
                min-height: auto;
            }

            .auth-visual {
                min-height: 260px;
            }

            .auth-panel {
                padding: 28px 22px;
            }
        }

        @media (max-width: 700px) {
            .auth-shell {
                padding: 12px;
            }

            .auth-browser,
            .auth-visual {
                display: none;
            }

            .auth-window {
                border-radius: 14px;
                background: #ffffff;
            }

            .auth-mobile-brand {
                display: block;
            }
        }
    </style>
</head>
<body class="antialiased">
    <div class="auth-shell">
        <div class="auth-window">
            <div class="auth-browser">
                <span class="auth-dot red"></span>
                <span class="auth-dot yellow"></span>
                <span class="auth-dot green"></span>
                <div class="auth-address">
                    <span>SSL</span>
                    <span>{{ parse_url(config('app.url', 'http://localhost'), PHP_URL_HOST) ?: 'stockapp.local' }}</span>
                </div>
            </div>

            <div class="auth-content">
                <aside class="auth-visual">
                    <a class="auth-back" href="{{ url('/') }}">&lt;- Volver al sitio</a>

                    <div class="auth-brand mt-8">
                        StockApp SENA
                        <small>Control inteligente de inventarios</small>
                    </div>

                    <div class="auth-visual-copy">
                        <h2>Controla tu stock.<br>Mueve inventario sin errores.</h2>
                        <p>
                            Administra bodega, entradas, salidas y auditoria con trazabilidad completa en tiempo real.
                        </p>
                    </div>
                </aside>

                <section class="auth-panel">
                    <div class="auth-form-wrap">
                        <div class="auth-mobile-brand">StockApp SENA</div>
                        {{ $slot }}
                    </div>
                </section>
            </div>
        </div>
    </div>
</body>
</html>
