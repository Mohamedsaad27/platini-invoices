<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>فواتير المشتريات — بلاتيني ستور</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;500;600;700;900&family=Tajawal:wght@300;400;500;700;900&display=swap" rel="stylesheet">
    <style>
        :root {
            --sky: #38b6e8;
            --sky-dark: #2196cc;
            --sky-light: #e8f7fd;
            --sky-bg: #f0faff;
            --navy: #1a2d5a;
            --navy-light: #243770;
            --white: #ffffff;
            --grey: #f4f6fa;
            --grey-2: #e8ecf3;
            --grey-3: #d0d8ea;
            --text: #2d3a5c;
            --muted: #7a8aaa;
            --green: #27ae60;
            --green-bg: #eafaf1;
            --red: #e74c3c;
            --red-bg: #fdf0ef;
            --amber: #e67e22;
            --amber-bg: #fef4e8;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Tajawal', sans-serif;
            background: var(--grey);
            color: var(--text);
            min-height: 100vh;
            display: flex;
        }

        /* ── Sidebar ── */
        .sidebar {
            width: 230px;
            flex-shrink: 0;
            background: var(--navy);
            display: flex;
            flex-direction: column;
            position: sticky;
            top: 0;
            height: 100vh;
            overflow: hidden;
            z-index: 100;
            transition: transform 0.3s ease;
        }

        .sidebar-logo {
            padding: 1.4rem 1.25rem;
            border-bottom: 1px solid rgba(255,255,255,0.08);
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .sidebar-logo img { width: 44px; filter: brightness(0) invert(1); }

        .sidebar-logo .brand-text .name {
            font-family: 'Cairo', sans-serif;
            font-weight: 900;
            font-size: 0.95rem;
            color: var(--white);
        }

        .sidebar-logo .brand-text .sub {
            font-size: 0.65rem;
            color: rgba(255,255,255,0.4);
            margin-top: 1px;
        }

        .nav-section { padding: 0.75rem; }

        .nav-section-label {
            font-size: 0.62rem;
            font-weight: 700;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            color: rgba(255,255,255,0.3);
            padding: 0.5rem 0.5rem 0.3rem;
        }

        .nav-item {
            display: flex;
            align-items: center;
            gap: 0.65rem;
            padding: 0.65rem 0.75rem;
            border-radius: 8px;
            text-decoration: none;
            color: rgba(255,255,255,0.55);
            font-size: 0.88rem;
            font-weight: 500;
            transition: all 0.15s;
            margin-bottom: 2px;
        }

        .nav-item svg { width: 16px; height: 16px; flex-shrink: 0; }
        .nav-item:hover { background: rgba(255,255,255,0.07); color: var(--white); }

        .nav-item.active {
            background: var(--sky);
            color: var(--white);
            box-shadow: 0 4px 12px rgba(56,182,232,0.35);
        }

        .sidebar-footer {
            margin-top: auto;
            padding: 1rem;
            border-top: 1px solid rgba(255,255,255,0.08);
        }

        .user-row { display: flex; align-items: center; gap: 0.65rem; }

        .avatar {
            width: 34px; height: 34px;
            border-radius: 50%;
            background: var(--sky);
            display: flex; align-items: center; justify-content: center;
            font-family: 'Cairo', sans-serif;
            font-size: 0.85rem;
            font-weight: 700;
            color: var(--white);
            flex-shrink: 0;
        }

        .user-info .uname { font-size: 0.82rem; font-weight: 600; color: var(--white); }
        .user-info .urole { font-size: 0.68rem; color: rgba(255,255,255,0.4); margin-top: 1px; }

        /* ── Main ── */
        .main { flex: 1; display: flex; flex-direction: column; min-width: 0; }

        /* Topbar */
        .topbar {
            background: var(--white);
            border-bottom: 1px solid var(--grey-2);
            padding: 1rem 2rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            position: sticky;
            top: 0;
            z-index: 20;
        }

        .topbar-left { display: flex; align-items: center; gap: 0.75rem; }

        /* Hamburger — hidden on desktop */
        .menu-toggle {
            display: none;
            background: var(--grey);
            border: 1.5px solid var(--grey-2);
            border-radius: 8px;
            width: 36px; height: 36px;
            align-items: center; justify-content: center;
            cursor: pointer;
            color: var(--navy);
            flex-shrink: 0;
        }

        .menu-toggle svg { width: 18px; height: 18px; }

        .page-title h1 {
            font-family: 'Cairo', sans-serif;
            font-weight: 900;
            font-size: 1.35rem;
            color: var(--navy);
        }

        .page-title p { font-size: 0.78rem; color: var(--muted); margin-top: 1px; }

        .topbar-right { display: flex; align-items: center; gap: 0.65rem; }

        /* Buttons */
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 0.45rem;
            padding: 0.55rem 1.1rem;
            border-radius: 8px;
            font-size: 0.85rem;
            font-weight: 600;
            font-family: 'Tajawal', sans-serif;
            text-decoration: none;
            cursor: pointer;
            border: none;
            transition: all 0.15s;
            white-space: nowrap;
        }

        .btn svg { width: 15px; height: 15px; }

        .btn-primary {
            background: linear-gradient(135deg, var(--sky), var(--sky-dark));
            color: var(--white);
            box-shadow: 0 4px 14px rgba(56,182,232,0.3);
        }

        .btn-primary:hover { box-shadow: 0 6px 20px rgba(56,182,232,0.45); transform: translateY(-1px); }

        .btn-outline {
            background: var(--white);
            color: var(--muted);
            border: 1.5px solid var(--grey-2);
        }

        .btn-outline:hover { border-color: var(--sky); color: var(--sky-dark); }

        .btn-sm { padding: 0.4rem 0.75rem; font-size: 0.78rem; }

        .btn-view { background: var(--sky-light); color: var(--sky-dark); }
        .btn-view:hover { background: var(--sky); color: var(--white); }

        .btn-edit { background: var(--grey); color: var(--muted); border: 1.5px solid var(--grey-2); }
        .btn-edit:hover { border-color: var(--navy); color: var(--navy); }

        .btn-del { background: var(--red-bg); color: var(--red); border: 1.5px solid #fcc; }
        .btn-del:hover { background: var(--red); color: var(--white); }

        /* Content */
        .content { padding: 1.5rem 2rem 3rem; }

        /* Stats */
        .stats-row {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 1rem;
            margin-bottom: 1.5rem;
        }

        .stat-card {
            background: var(--white);
            border: 1px solid var(--grey-2);
            border-radius: 12px;
            padding: 1.1rem 1.25rem;
            display: flex;
            align-items: center;
            gap: 1rem;
            transition: box-shadow 0.15s;
        }

        .stat-card:hover { box-shadow: 0 4px 16px rgba(0,0,0,0.07); }

        .stat-icon {
            width: 44px; height: 44px;
            border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            flex-shrink: 0;
        }

        .stat-icon svg { width: 20px; height: 20px; }
        .stat-icon.total { background: var(--sky-bg); color: var(--sky-dark); }
        .stat-icon.paid { background: var(--green-bg); color: var(--green); }
        .stat-icon.unpaid { background: var(--red-bg); color: var(--red); }
        .stat-icon.partial { background: var(--amber-bg); color: var(--amber); }

        .stat-info .label { font-size: 0.72rem; font-weight: 600; color: var(--muted); margin-bottom: 0.2rem; }

        .stat-info .value {
            font-family: 'Cairo', sans-serif;
            font-weight: 900;
            font-size: 1.6rem;
            color: var(--navy);
            line-height: 1;
        }

        /* Filter bar */
        .filter-card {
            background: var(--white);
            border: 1px solid var(--grey-2);
            border-radius: 12px;
            padding: 1.1rem 1.25rem;
            margin-bottom: 1.25rem;
        }

        .filter-card form {
            display: flex;
            gap: 0.75rem;
            flex-wrap: wrap;
            align-items: flex-end;
        }

        .filter-field {
            display: flex;
            flex-direction: column;
            gap: 0.3rem;
            flex: 1;
            min-width: 130px;
        }

        .filter-field label { font-size: 0.72rem; font-weight: 600; color: var(--muted); }

        .filter-field input,
        .filter-field select {
            background: var(--grey);
            border: 1.5px solid var(--grey-2);
            border-radius: 7px;
            padding: 0.55rem 0.75rem;
            color: var(--text);
            font-family: 'Tajawal', sans-serif;
            font-size: 0.83rem;
            outline: none;
            transition: border-color 0.15s;
            direction: rtl;
            width: 100%;
        }

        .filter-field input:focus,
        .filter-field select:focus {
            border-color: var(--sky);
            box-shadow: 0 0 0 2px rgba(56,182,232,0.1);
        }

        /* Flash */
        .flash {
            display: flex;
            align-items: center;
            gap: 0.6rem;
            padding: 0.8rem 1rem;
            border-radius: 10px;
            margin-bottom: 1.25rem;
            font-size: 0.87rem;
            font-weight: 500;
        }

        .flash svg { width: 16px; height: 16px; flex-shrink: 0; }
        .flash.success { background: var(--green-bg); border: 1.5px solid #c3e6cb; color: #1a7d3e; }
        .flash.error { background: var(--red-bg); border: 1.5px solid #f5c6cb; color: #9d1212; }

        /* ── Table Card ── */
        .table-card {
            background: var(--white);
            border: 1px solid var(--grey-2);
            border-radius: 12px;
            overflow: hidden;
        }

        .table-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 1rem 1.25rem;
            border-bottom: 1px solid var(--grey-2);
        }

        .table-header .tname {
            font-family: 'Cairo', sans-serif;
            font-weight: 700;
            font-size: 0.95rem;
            color: var(--navy);
        }

        .count-badge {
            background: var(--sky-bg);
            color: var(--sky-dark);
            font-size: 0.72rem;
            font-weight: 700;
            padding: 0.25rem 0.65rem;
            border-radius: 20px;
        }

        /* ── Desktop Table ── */
        .table-wrap {
            width: 100%;
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }

        table { width: 100%; border-collapse: collapse; min-width: 640px; }

        thead th {
            background: var(--grey);
            padding: 0.75rem 1rem;
            text-align: right;
            font-size: 0.72rem;
            font-weight: 700;
            color: var(--muted);
            letter-spacing: 0.03em;
            text-transform: uppercase;
            border-bottom: 1px solid var(--grey-2);
            white-space: nowrap;
        }

        tbody tr {
            border-bottom: 1px solid var(--grey-2);
            transition: background 0.1s;
        }

        tbody tr:last-child { border-bottom: none; }
        tbody tr:hover { background: var(--sky-bg); }

        tbody td {
            padding: 0.9rem 1rem;
            font-size: 0.85rem;
            color: var(--text);
            vertical-align: middle;
            white-space: nowrap;
        }

        .td-muted { color: var(--muted); font-size: 0.8rem; }
        .td-bold { font-weight: 700; color: var(--navy); }

        /* Badges */
        .badge {
            display: inline-flex;
            align-items: center;
            gap: 0.3rem;
            padding: 0.3rem 0.7rem;
            border-radius: 20px;
            font-size: 0.73rem;
            font-weight: 700;
        }

        .badge::before {
            content: '';
            width: 5px; height: 5px;
            border-radius: 50%;
        }

        .badge-paid { background: var(--green-bg); color: var(--green); }
        .badge-paid::before { background: var(--green); }
        .badge-unpaid { background: var(--red-bg); color: var(--red); }
        .badge-unpaid::before { background: var(--red); }
        .badge-partial { background: var(--amber-bg); color: var(--amber); }
        .badge-partial::before { background: var(--amber); }

        /* Image thumb */
        .img-thumb {
            width: 36px; height: 36px;
            border-radius: 6px;
            object-fit: cover;
            border: 1.5px solid var(--grey-2);
        }

        .img-placeholder {
            width: 36px; height: 36px;
            border-radius: 6px;
            background: var(--grey);
            border: 1.5px solid var(--grey-2);
            display: flex; align-items: center; justify-content: center;
        }

        .img-placeholder svg { width: 15px; height: 15px; color: var(--muted); }

        .actions-cell { display: flex; gap: 0.35rem; align-items: center; }

        /* ── Mobile Cards (hidden on desktop) ── */
        .mobile-cards { display: none; padding: 0.75rem; }

        .invoice-card {
            background: var(--grey);
            border: 1.5px solid var(--grey-2);
            border-radius: 12px;
            padding: 1rem;
            margin-bottom: 0.75rem;
            transition: box-shadow 0.15s;
        }

        .invoice-card:last-child { margin-bottom: 0; }
        .invoice-card:hover { box-shadow: 0 4px 16px rgba(0,0,0,0.08); border-color: var(--grey-3); }

        .invoice-card-top {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            margin-bottom: 0.85rem;
        }

        .invoice-card-top .img-thumb,
        .invoice-card-top .img-placeholder { flex-shrink: 0; }

        .invoice-card-meta { flex: 1; min-width: 0; }

        .invoice-card-meta .supplier {
            font-family: 'Cairo', sans-serif;
            font-weight: 700;
            font-size: 0.95rem;
            color: var(--navy);
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .invoice-card-meta .inv-number { font-size: 0.75rem; color: var(--muted); margin-top: 2px; }

        .invoice-card-grid {
            display: grid;
            grid-template-columns: 1fr 1fr 1fr;
            gap: 0.6rem;
            margin-bottom: 0.85rem;
        }

        .ic-field { background: var(--white); border-radius: 8px; padding: 0.55rem 0.7rem; }
        .ic-field .ic-label { font-size: 0.66rem; font-weight: 600; color: var(--muted); margin-bottom: 3px; }
        .ic-field .ic-value { font-size: 0.82rem; font-weight: 700; color: var(--navy); }
        .ic-field .ic-value.muted { color: var(--muted); font-weight: 500; }

        .invoice-card-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding-top: 0.75rem;
            border-top: 1px solid var(--grey-2);
        }

        /* Overlay for mobile sidebar */
        .sidebar-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,0.45);
            z-index: 99;
            backdrop-filter: blur(2px);
        }

        /* Empty */
        .empty-state { padding: 4rem 2rem; text-align: center; }
        .empty-state svg { width: 52px; height: 52px; color: var(--grey-3); margin: 0 auto 1rem; }
        .empty-state h3 { font-family: 'Cairo', sans-serif; font-size: 1.2rem; font-weight: 700; color: var(--muted); margin-bottom: 0.5rem; }
        .empty-state p { font-size: 0.85rem; color: var(--muted); }

        /* Animations */
        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(8px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .content > * { animation: fadeUp 0.35s ease both; }
        .content > *:nth-child(1) { animation-delay: 0.05s; }
        .content > *:nth-child(2) { animation-delay: 0.1s; }
        .content > *:nth-child(3) { animation-delay: 0.15s; }
        .content > *:nth-child(4) { animation-delay: 0.2s; }

        /* ══════════════════════════════
           RESPONSIVE BREAKPOINTS
        ══════════════════════════════ */

        /* Large tablet: 4-col stats → 2-col */
        @media (max-width: 1100px) {
            .stats-row { grid-template-columns: repeat(2, 1fr); }
        }

        /* Tablet (900px): slide sidebar off-canvas */
        @media (max-width: 900px) {
            .sidebar {
                position: fixed;
                transform: translateX(100%); /* RTL: slide from right */
            }

            .sidebar.open { transform: translateX(0); }
            .sidebar-overlay.open { display: block; }
            .menu-toggle { display: flex; }
            .content { padding: 1.25rem 1.25rem 3rem; }
            .topbar { padding: 0.85rem 1.25rem; }
        }

        /* Mobile (600px): cards layout */
        @media (max-width: 600px) {
            .stats-row { grid-template-columns: 1fr 1fr; gap: 0.65rem; margin-bottom: 1rem; }
            .stat-info .value { font-size: 1.3rem; }
            .stat-card { padding: 0.85rem 0.9rem; gap: 0.65rem; }
            .stat-icon { width: 38px; height: 38px; }
            .content { padding: 1rem 0.875rem 3rem; }
            .topbar { padding: 0.75rem 1rem; }
            .page-title h1 { font-size: 1.1rem; }
            .page-title p { display: none; }

            /* Filter: 2-col on mobile */
            .filter-field { min-width: calc(50% - 0.375rem); }

            /* Swap table → cards */
            .table-wrap { display: none; }
            .mobile-cards { display: block; }

            /* Topbar label text hide */
            .btn-outline .btn-label { display: none; }
        }

        /* Very small (380px) */
        @media (max-width: 380px) {
            .invoice-card-grid { grid-template-columns: 1fr 1fr; }
            .filter-field { min-width: 100%; }
        }
    </style>
</head>
<body>

<!-- Overlay for mobile sidebar -->
<div class="sidebar-overlay" id="overlay" onclick="closeSidebar()"></div>

<!-- ── Sidebar ── -->
<aside class="sidebar" id="sidebar">
    <div class="sidebar-logo">
        <img src="{{ asset('assets/images/logo.png') }}" alt="">
        <div class="brand-text">
            <div class="name">بلاتيني ستور</div>
            <div class="sub">لوحة التحكم</div>
        </div>
    </div>

    <nav class="nav-section">
        <div class="nav-section-label">القائمة الرئيسية</div>
        <a href="#" class="nav-item">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/></svg>
            الرئيسية
        </a>
        <a href="{{ route('purchase-invoices.index') }}" class="nav-item active">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/><polyline points="14,2 14,8 20,8"/><line x1="8" y1="13" x2="16" y2="13"/><line x1="8" y1="17" x2="12" y2="17"/></svg>
            فواتير المشتريات
        </a>
        <a href="#" class="nav-item">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 00-3-3.87"/><path d="M16 3.13a4 4 0 010 7.75"/></svg>
            الموردون
        </a>
        <a href="#" class="nav-item">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 000 7h5a3.5 3.5 0 010 7H6"/></svg>
            المدفوعات
        </a>
    </nav>

    <nav class="nav-section">
        <div class="nav-section-label">الإعدادات</div>
        <a href="#" class="nav-item">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="12" r="3"/><path d="M19.07 4.93l-1.41 1.41M4.93 4.93l1.41 1.41M19.07 19.07l-1.41-1.41M4.93 19.07l1.41-1.41M12 2v2M12 20v2M2 12h2M20 12h2"/></svg>
            الإعدادات
        </a>
    </nav>

    <div class="sidebar-footer">
        <div class="user-row">
            <div class="avatar">{{ strtoupper(mb_substr(auth()->user()->name ?? 'م', 0, 1)) }}</div>
            <div class="user-info">
                <div class="uname">{{ auth()->user()->name ?? 'مدير النظام' }}</div>
                <div class="urole">مدير</div>
            </div>
        </div>
    </div>
</aside>

<!-- ── Main ── -->
<div class="main">

    <!-- Topbar -->
    <div class="topbar">
        <div class="topbar-left">
            <!-- Hamburger (visible on tablet/mobile) -->
            <button class="menu-toggle" onclick="toggleSidebar()" aria-label="القائمة">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
            </button>
            <div class="page-title">
                <h1>فواتير المشتريات</h1>
                <p>إدارة ومتابعة جميع فواتير الموردين</p>
            </div>
        </div>
        <div class="topbar-right">
            <a href="{{ route('purchase-invoices.create') }}" class="btn btn-primary">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                <span class="btn-label">إضافة فاتورة</span>
            </a>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-outline">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6,9 6,2 18,2 18,9"/><path d="M6 18H4a2 2 0 01-2-2v-5a2 2 0 012-2h16a2 2 0 012 2v5a2 2 0 01-2 2h-2"/><rect x="6" y="14" width="12" height="8"/></svg>
                    <span class="btn-label">تسجيل الخروج</span>
                </button>
            </form>
        </div>
    </div>

    <!-- Content -->
    <div class="content">

        @if(session('success'))
        <div class="flash success">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20,6 9,17 4,12"/></svg>
            {{ session('success') }}
        </div>
        @endif

        <!-- Stats Row 1 -->
        <div class="stats-row">
            <div class="stat-card">
                <div class="stat-icon total">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/><polyline points="14,2 14,8 20,8"/></svg>
                </div>
                <div class="stat-info">
                    <div class="label">إجمالي الفواتير</div>
                    <div class="value">{{ $purchaseInvoices->count() }}</div>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon paid">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 11.08V12a10 10 0 11-5.93-9.14"/><polyline points="22,4 12,14.01 9,11.01"/></svg>
                </div>
                <div class="stat-info">
                    <div class="label">مدفوعة</div>
                    <div class="value">{{ $purchaseInvoices->filter(fn($i) => strtolower($i->getRawOriginal('invoice_status') ?? $i->invoice_status) === 'paid')->count() }}</div>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon unpaid">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                </div>
                <div class="stat-info">
                    <div class="label">غير مدفوعة</div>
                    <div class="value">{{ $purchaseInvoices->filter(fn($i) => strtolower($i->getRawOriginal('invoice_status') ?? $i->invoice_status) === 'unpaid')->count() }}</div>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon partial">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12,6 12,12 16,14"/></svg>
                </div>
                <div class="stat-info">
                    <div class="label">مدفوعة جزئياً</div>
                    <div class="value">{{ $purchaseInvoices->filter(fn($i) => strtolower($i->getRawOriginal('invoice_status') ?? $i->invoice_status) === 'partial')->count() }}</div>
                </div>
            </div>
        </div>

        <!-- Stats Row 2 -->
        <div class="stats-row">
            <div class="stat-card">
                <div class="stat-icon total">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 000 7h5a3.5 3.5 0 010 7H6"/></svg>
                </div>
                <div class="stat-info">
                    <div class="label">إجمالي المبالغ</div>
                    <div class="value">{{ number_format($totalAmount, 2) }}</div>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon unpaid">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 000 7h5a3.5 3.5 0 010 7H6"/></svg>
                </div>
                <div class="stat-info">
                    <div class="label">إجمالي التكاليف</div>
                    <div class="value">{{ number_format($totalCost, 2) }}</div>
                </div>
            </div>
        </div>

        <!-- Filter bar -->
        <div class="filter-card">
            <form method="GET" action="{{ route('purchase-invoices.search') }}">
                <div class="filter-field">
                    <label>اسم المورد</label>
                    <input type="text" name="supplier_name" value="{{ request('supplier_name') }}" placeholder="بحث عن مورد...">
                </div>
                <div class="filter-field">
                    <label>رقم الفاتورة</label>
                    <input type="text" name="invoice_number" value="{{ request('invoice_number') }}" placeholder="INV-0001">
                </div>
                <div class="filter-field">
                    <label>المبلغ</label>
                    <input type="text" name="invoice_amount" value="{{ request('invoice_amount') }}" placeholder="0.00">
                </div>
                <div class="filter-field" style="max-width: 150px;">
                    <label>الحالة</label>
                    <select name="invoice_status">
                        <option value="">كل الحالات</option>
                        <option value="paid" {{ request('invoice_status') === 'paid' ? 'selected' : '' }}>مدفوعة</option>
                        <option value="unpaid" {{ request('invoice_status') === 'unpaid' ? 'selected' : '' }}>غير مدفوعة</option>
                        <option value="partial" {{ request('invoice_status') === 'partial' ? 'selected' : '' }}>مدفوعة جزئياً</option>
                    </select>
                </div>
                <div style="display:flex;gap:0.5rem;align-items:flex-end;">
                    <button type="submit" class="btn btn-primary btn-sm">
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                        بحث
                    </button>
                    @if(request()->hasAny(['supplier_name','invoice_number','invoice_amount','invoice_status']))
                    <a href="{{ route('purchase-invoices.index') }}" class="btn btn-outline btn-sm">مسح</a>
                    @endif
                </div>
            </form>
        </div>

        <!-- Table / Cards -->
        <div class="table-card">
            <div class="table-header">
                <span class="tname">سجلات الفواتير</span>
                <span class="count-badge">{{ $purchaseInvoices->count() }} سجل</span>
            </div>

            @if($purchaseInvoices->count() > 0)

            {{-- ── Desktop / Tablet scrollable table ── --}}
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>صورة</th>
                            <th>المورد</th>
                            <th>رقم الفاتورة</th>
                            <th>المبلغ</th>
                            <th>التكلفة</th>
                            <th>الحالة</th>
                            <th>التاريخ</th>
                            <th>الإجراءات</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($purchaseInvoices as $invoice)
                        <tr>
                            <td>
                                @if($invoice->invoice_image)
                                    @php $ext = strtolower(pathinfo($invoice->invoice_image, PATHINFO_EXTENSION)); @endphp
                                    @if($ext === 'pdf')
                                        <a href="{{ asset($invoice->invoice_image) }}" target="_blank">
                                            <img src="{{ asset('images/pdf.png') }}" alt="PDF" class="img-thumb">
                                        </a>
                                    @else
                                        <a href="{{ asset($invoice->invoice_image) }}" target="_blank">
                                            <img src="{{ asset($invoice->invoice_image) }}" alt="Invoice" class="img-thumb">
                                        </a>
                                    @endif
                                @else
                                    <div class="img-placeholder">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21,15 16,10 5,21"/></svg>
                                    </div>
                                @endif
                            </td>
                            <td class="td-bold">{{ $invoice->supplier_name }}</td>
                            <td class="td-muted">{{ $invoice->invoice_number }}</td>
                            <td style="font-weight:700;color:var(--navy);">{{ $invoice->invoice_amount }} جنيه مصري</td>
                            <td class="td-muted">{{ $invoice->invoice_cost }} جنيه مصري</td>
                            <td>
                                @php
                                    $rawStatus = $invoice->getRawOriginal ? $invoice->getRawOriginal('invoice_status') : strtolower($invoice->invoice_status ?? '');
                                    $statusClass = in_array($rawStatus, ['paid','unpaid','partial']) ? $rawStatus : 'unpaid';
                                    $statusMap = ['paid' => 'مدفوعة', 'unpaid' => 'غير مدفوعة', 'partial' => 'مدفوعة جزئياً'];
                                @endphp
                                <span class="badge badge-{{ $statusClass }}">{{ $statusMap[$rawStatus] ?? $invoice->invoice_status }}</span>
                            </td>
                            <td class="td-muted">{{ $invoice->created_at->format('d/m/Y') }}</td>
                            <td>
                                <div class="actions-cell">
                                    <a href="{{ route('purchase-invoices.show', $invoice) }}" class="btn btn-view btn-sm" title="عرض">
                                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                                    </a>
                                    <a href="{{ route('purchase-invoices.edit', $invoice) }}" class="btn btn-edit btn-sm" title="تعديل">
                                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 4H4a2 2 0 00-2 2v14a2 2 0 002 2h14a2 2 0 002-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                                    </a>
                                    <form method="POST" action="{{ route('purchase-invoices.destroy', $invoice) }}" style="display:inline;" onsubmit="return confirm('هل تريد حذف هذه الفاتورة؟')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-del btn-sm" title="حذف">
                                            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3,6 5,6 21,6"/><path d="M19 6l-1 14a2 2 0 01-2 2H8a2 2 0 01-2-2L5 6"/><path d="M10 11v6M14 11v6"/><path d="M9 6V4h6v2"/></svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- ── Mobile Card List (shown on small screens) ── --}}
            <div class="mobile-cards">
                @foreach($purchaseInvoices as $invoice)
                @php
                    $rawStatus = $invoice->getRawOriginal ? $invoice->getRawOriginal('invoice_status') : strtolower($invoice->invoice_status ?? '');
                    $statusClass = in_array($rawStatus, ['paid','unpaid','partial']) ? $rawStatus : 'unpaid';
                    $statusMap = ['paid' => 'مدفوعة', 'unpaid' => 'غير مدفوعة', 'partial' => 'مدفوعة جزئياً'];
                @endphp
                <div class="invoice-card">
                    {{-- Top row: image + supplier + badge --}}
                    <div class="invoice-card-top">
                        @if($invoice->invoice_image)
                            @php $ext = strtolower(pathinfo($invoice->invoice_image, PATHINFO_EXTENSION)); @endphp
                            @if($ext === 'pdf')
                                <a href="{{ asset('images/' . $invoice->invoice_image) }}" target="_blank">
                                    <img src="{{ asset('images/pdf.png') }}" alt="PDF" class="img-thumb">
                                </a>
                            @else
                                <a href="{{ asset('images/' . $invoice->invoice_image) }}" target="_blank">
                                    <img src="{{ asset('images/' . $invoice->invoice_image) }}" alt="Invoice" class="img-thumb">
                                </a>
                            @endif
                        @else
                            <div class="img-placeholder">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21,15 16,10 5,21"/></svg>
                            </div>
                        @endif

                        <div class="invoice-card-meta">
                            <div class="supplier">{{ $invoice->supplier_name }}</div>
                            <div class="inv-number">{{ $invoice->invoice_number }}</div>
                        </div>

                        <span class="badge badge-{{ $statusClass }}">{{ $statusMap[$rawStatus] ?? $invoice->invoice_status }}</span>
                    </div>

                    {{-- Data grid --}}
                    <div class="invoice-card-grid">
                        <div class="ic-field">
                            <div class="ic-label">المبلغ</div>
                            <div class="ic-value">{{ $invoice->invoice_amount }}<br><small style="font-weight:400;font-size:0.68rem;color:var(--muted)">جنيه</small></div>
                        </div>
                        <div class="ic-field">
                            <div class="ic-label">التكلفة</div>
                            <div class="ic-value muted">{{ $invoice->invoice_cost }}<br><small style="font-size:0.68rem;">جنيه</small></div>
                        </div>
                        <div class="ic-field">
                            <div class="ic-label">التاريخ</div>
                            <div class="ic-value muted">{{ $invoice->created_at->format('d/m/Y') }}</div>
                        </div>
                    </div>

                    {{-- Footer actions --}}
                    <div class="invoice-card-footer">
                        <div class="actions-cell">
                            <a href="{{ route('purchase-invoices.show', $invoice) }}" class="btn btn-view btn-sm">
                                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                                عرض
                            </a>
                            <a href="{{ route('purchase-invoices.edit', $invoice) }}" class="btn btn-edit btn-sm">
                                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 4H4a2 2 0 00-2 2v14a2 2 0 002 2h14a2 2 0 002-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                                تعديل
                            </a>
                        </div>
                        <form method="POST" action="{{ route('purchase-invoices.destroy', $invoice) }}" onsubmit="return confirm('هل تريد حذف هذه الفاتورة؟')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-del btn-sm">
                                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3,6 5,6 21,6"/><path d="M19 6l-1 14a2 2 0 01-2 2H8a2 2 0 01-2-2L5 6"/><path d="M10 11v6M14 11v6"/><path d="M9 6V4h6v2"/></svg>
                                حذف
                            </button>
                        </form>
                    </div>
                </div>
                @endforeach
            </div>

            @else
            <div class="empty-state">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.2"><path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/><polyline points="14,2 14,8 20,8"/></svg>
                <h3>لا توجد فواتير</h3>
                <p>لم يتم العثور على فواتير تطابق بحثك. <a href="{{ route('purchase-invoices.create') }}" style="color:var(--sky-dark);font-weight:600;">أضف فاتورة جديدة</a></p>
            </div>
            @endif
        </div>

    </div><!-- /content -->
</div><!-- /main -->

<script>
    // Flash auto-hide
    const flash = document.querySelector('.flash');
    if (flash) {
        setTimeout(() => {
            flash.style.transition = 'opacity 0.5s';
            flash.style.opacity = '0';
            setTimeout(() => flash.remove(), 500);
        }, 4000);
    }

    // Mobile sidebar
    function toggleSidebar() {
        document.getElementById('sidebar').classList.toggle('open');
        document.getElementById('overlay').classList.toggle('open');
    }

    function closeSidebar() {
        document.getElementById('sidebar').classList.remove('open');
        document.getElementById('overlay').classList.remove('open');
    }

    // Close sidebar on resize back to desktop
    window.addEventListener('resize', () => {
        if (window.innerWidth > 900) closeSidebar();
    });
</script>

</body>
</html>