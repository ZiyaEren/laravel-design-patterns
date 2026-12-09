<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Laravel Tasarım Desenleri')</title>
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
            background: #f4f6f9;
            color: #1f2937;
            line-height: 1.5;
        }
        header {
            background: #1e293b;
            color: #ffffff;
            padding: 16px 24px;
            border-bottom: 3px solid #2563eb;
        }
        .header-inner {
            max-width: 1120px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
        }
        header h1 {
            margin: 0;
            font-size: 20px;
            font-weight: 600;
        }
        header p {
            margin: 2px 0 0;
            font-size: 13px;
            color: #cbd5e1;
        }
        nav a {
            color: #e2e8f0;
            text-decoration: none;
            padding: 8px 14px;
            border-radius: 6px;
            font-size: 14px;
            font-weight: 500;
            margin-left: 8px;
            background: #334155;
        }
        nav a.active {
            background: #2563eb;
            color: #ffffff;
        }
        main {
            max-width: 1120px;
            margin: 24px auto;
            padding: 0 20px 40px;
        }
        .card {
            background: #ffffff;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
        }
        .card h2 {
            margin: 0 0 12px;
            font-size: 17px;
            color: #0f172a;
            border-bottom: 1px solid #f1f5f9;
            padding-bottom: 8px;
        }
        .alert-success {
            background: #ecfdf5;
            border: 1px solid #10b981;
            color: #065f46;
            padding: 12px 16px;
            border-radius: 8px;
            margin-bottom: 18px;
            font-size: 14px;
        }
        .alert-error {
            background: #fef2f2;
            border: 1px solid #ef4444;
            color: #991b1b;
            padding: 12px 16px;
            border-radius: 8px;
            margin-bottom: 18px;
            font-size: 14px;
        }
        .grid-2 {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }
        .form-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 14px;
        }
        label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 4px;
            color: #374151;
        }
        input, select {
            width: 100%;
            padding: 9px 10px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            font-size: 14px;
            background: #ffffff;
        }
        button {
            background: #2563eb;
            color: #ffffff;
            border: none;
            padding: 10px 18px;
            border-radius: 6px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
        }
        button:hover {
            background: #1d4ed8;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13.5px;
        }
        th, td {
            text-align: left;
            padding: 10px 10px;
            border-bottom: 1px solid #e5e7eb;
            vertical-align: top;
        }
        th {
            background: #f8fafc;
            font-weight: 600;
            color: #334155;
        }
        .badge {
            display: inline-block;
            padding: 3px 9px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 600;
            background: #e0e7ff;
            color: #1e40af;
        }
        .badge-green {
            background: #dcfce7;
            color: #166534;
        }
        .badge-amber {
            background: #fef3c7;
            color: #92400e;
        }
        pre {
            background: #0f172a;
            color: #e2e8f0;
            padding: 14px;
            border-radius: 8px;
            overflow-x: auto;
            font-size: 12.5px;
            line-height: 1.45;
            margin: 10px 0 0;
        }
        .muted {
            color: #64748b;
            font-size: 13px;
        }
        @media (max-width: 820px) {
            .grid-2, .form-grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>
<header>
    <div class="header-inner">
        <div>
            <h1>Laravel Tasarım Desenleri Uygulaması</h1>
            <p>Strategy Pattern + Factory Method Pattern + Observer Pattern (Sipariş, Ödeme ve Bildirim Sistemi)</p>
        </div>
        <nav>
            <a href="{{ route('orders.index') }}" class="{{ request()->routeIs('orders.index') ? 'active' : '' }}">Sipariş &amp; Bildirimler</a>
            <a href="{{ route('comparison.index') }}" class="{{ request()->routeIs('comparison.index') ? 'active' : '' }}">Karşılaştırmalı Analiz</a>
        </nav>
    </div>
</header>

<main>
    @if (session('status'))
        <div class="alert-success">{{ session('status') }}</div>
    @endif

    @if ($errors->any())
        <div class="alert-error">
            <strong>Lütfen formu kontrol edin:</strong>
            <ul style="margin: 6px 0 0 18px; padding: 0;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @yield('content')
</main>
</body>
</html>
