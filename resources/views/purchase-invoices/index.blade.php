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
        }

        .sidebar-logo {
            padding: 1.4rem 1.25rem;
            border-bottom: 1px solid rgba(255,255,255,0.08);
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .sidebar-logo img {
            width: 44px;
            filter: brightness(0) invert(1);
        }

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

        .nav-section {
            padding: 0.75rem;
        }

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

        .nav-item:hover {
            background: rgba(255,255,255,0.07);
            color: var(--white);
        }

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

        .user-row {
            display: flex;
            align-items: center;
            gap: 0.65rem;
        }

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
        .main {
            flex: 1;
            display: flex;
            flex-direction: column;
            min-width: 0;
        }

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

        .page-title h1 {
            font-family: 'Cairo', sans-serif;
            font-weight: 900;
            font-size: 1.35rem;
            color: var(--navy);
        }

        .page-title p {
            font-size: 0.78rem;
            color: var(--muted);
            margin-top: 1px;
        }

        .topbar-right {
            display: flex;
            align-items: center;
            gap: 0.65rem;
        }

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

        .stat-info .label {
            font-size: 0.72rem;
            font-weight: 600;
            color: var(--muted);
            margin-bottom: 0.2rem;
        }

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

        .filter-field label {
            font-size: 0.72rem;
            font-weight: 600;
            color: var(--muted);
        }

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

        /* Table */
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

        table { width: 100%; border-collapse: collapse; }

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

        /* Empty */
        .empty-state {
            padding: 4rem 2rem;
            text-align: center;
        }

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

        @media (max-width: 900px) {
            .stats-row { grid-template-columns: repeat(2, 1fr); }
        }

        @media (max-width: 640px) {
            .sidebar { display: none; }
            .content { padding: 1rem; }
        }
    </style>
</head>
<body>

<!-- ── Sidebar ── -->
<aside class="sidebar">
    <div class="sidebar-logo">
        <img src="data:image/jpeg;base64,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UALRSUUALRSUUALRRRQAUUUlABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFLSUUALS0lFAD6XNMpRQA8UtMzS0gH5ozTM0ZoAdTSaKSmAZptFJQAZoozSUALSUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUtJS0AFPplKKAHg0uaSigBc0maKKQCGm0UlMApKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAWkpaSgAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigApKWkpiFooopDCiiigAooooAKKKKACiiigAooooAKKKWgAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigApKWigBKKWkoAKKKKACloooAKWkooAfmnA1HS5oAkBozUeaM0gJc0ZqPNGaAJM0ZqPNGaAH5puabmkzTAUmmmiigApKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigApaSigBaKSloAWnUyigB2aWmUUALSUUUAFFJRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFLSUUALS0lFAD6WmU6gBaSimUAFFFJQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUtACUtJRQAtFFFABSUtJQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFAC0UlFAC0lFFABRRRQAUUUUAFFFFABRRRQAtFJRQAtJRRQAUUUUAFFFFABRRRQAUUUUAFFFFAC0UlFAC0UlFAC5ozSUUALRSUUALRSUUALRSUUALSUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFAC0UlLQAUUUUAFJRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAtFFFAC0UlLQAUlFFABSUtJQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUALSUUtACUtJS0AFJS0lABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRS0AJRS0UAJRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFAC0UUUAFFFFABRRRQAlFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUALSUUUALRRRQAlFLSUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABS0lFAC0UlFAC0UlFAC0UlFAC0lFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRS0AJRS0UAJRS0UAJRRRQAtFFFABRRRQAUlLRQAlFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFADqSn02gBKKKKAEopaSgAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKWkooAWikooAWiiigAooooASiiigApaSigBaSiloASilpKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigCWkpaSgBtJT6bQAlFFFACUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUtJRQAtJRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFAE1JS0lIBKbT6ZTASiiigApKWigBKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAmpKWkpAFJS0lMBtJS0lABRRRQAUlFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRS0UAJRS0UAJRS0lABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUATUlFFIApKKbQAUlLSUwCkpaKAEopaSgAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKAClpKKAFpKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiijFABRRS0AJRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAS0UlNoAKKKSgAooooAKKKKACkpaKAEopaSgAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigBaM0lFAC0UlFAC0UlFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUtJQAUUtFACUtFFAC0lFFABRRSUALRSUUALSUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUoooAKKKKACiiloASn0UtAEdJRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFACiiiigApaSloAKfSUtABS0lOpAQUUUUwCiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAUUUCigApaSloAdS0lLSAWlpKWgCCiiimAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUmRS0AFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFAC0UUUALRRQKAHUtFFAC0tJS0gIKKKKYBRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFNbpTqQ0ITGgU+kApaGAUUUUDCiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACkpaKAEooooAWiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigBaKKKAFoop1AAKWkFLQAtLSUtICCiiimAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUALSUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUtJS0AFFFFAC06m06gBaKKKAFp1JS0gK9FFFMAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKWkpaACiiloAKdTafQAUtJS0gFpaSloAr0UUUwCiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKAEpaSigBaKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKWkooAWikpaAHCnUwU+gApaSlpALS0UUAV6KKKYBRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUALRRRQAtOFNp1AC0tIKdSAWikpRQBXooopgFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUlABRRRQAUUUUAFLSUUALSUUUAFFFFABS0lLQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUlAC0UlFAC0UUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAtFJS0AFLSUUASUUyn0AOpaZTqQEFFFFMAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACkpaSgAooooAKKKKACiiigAooooAKKKKAClpKKAFopKWgAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiikoAKKKKAFooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigApaSloAKKKKAClpKKAJKKZThQBHRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABSUtFACUUUlAC0UlFAC0UlFABS0lFAC0UlLQAUUUUAFLSUUALRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFIaTNHoJu246im5FGaLME0OopuRRmizC6HUU3NGRRZhzDqKbkUZFFmHMOopuRRkUWYcw6im5FGRRZhzDqKbkUZFFmHMOopuRRkUWYcw6im5FGRRZhzDqKbkUZFFmHMOopuRRkUWYcw7NFNyKMijlC6HUU3IoyKLMd0OopuRRketOwrodRTcj1oyPWiwXQ6im5HrRketFguh1FNyKWlaw732FopKKAFozTaKFqA6ikpaACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigBKKWigBKWiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiloAKKKSgApaSigBaUU2loASiiigAooooAKKKKACiiigApD0paDQgYwU6mgU+mJBRRRSGFFFFABRRRQAUUUUAFFFFAC0UlLQAUUUUAJRS0lACUtFFABRRS0ANpKdSUAJRS0lABRRRQAUUUUAFLSUtABRRRQAUUUUALRSUUALRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQA1s1yOs6jc284SI4GK7CuA8Qf8fY+ldOGjzSszhzCco07oq/2xe/36X+2L3+/WZRivS9lDseAsRU7mn/bF7/fo/ti+/v1mYFGKPZQ7B9YqdzT/ALXvv79H9r3v9+szFAp+yh2D6xU/mNP+173+/R/a97/frNoo9lDsH1ip/MaX9r3v9+k/te+/v1nUUeyh2D6xU/mNH+177+/R/a99/frNopeyh2D6xU7ml/a99/fo/te+/v1m0Ueyh2D6xU7ml/a99/fpf7WvP79ZlGKPZQ7B9YqfzGn/AGvd/wB+j+17v+/WZijFP2UOwfWKn8xp/wBrXn9+j+1r3/npWZijFHsodg+sVP5jT/ta9/56Uf2te/8APSszFGKPZQ7B9YqdzT/ta9/56Uf2te/89KzMUYo9lDsH1ip/Maf9rXv/AD0o/ta9/wCelZlLS9lDsH1ip/MaX9rXv/PSj+1rz+9WbSYo9lHsL29T+Y0/7WvP71IdWvP79ZuBRgUeyj2D29T+Y0f7WvP79H9rXn981nYFGBR7KHYPb1P5jVTWb0fxVOuv3a9cViUUOjB7oaxNRfaOli8SSDh1rQTxFbtgMCK4qkrKWFg9jaGOqx3Z6RDqlpLj5hV1ZY3+6wNeVcg5BNWo725iI2Oaxlg77HZTzVr4kenfSniuGt/EFxH/AK0Zrdtdbtp8BjtNc08PKJ308bTn1NyimI6OMqcinZrB6aM6076oWikopJ3GxaKKKYBRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFLSUtACUUtFACUUUUAFLSUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUtJRQAtFFFABSUtFACUUUUAFLSUtABRRRQAlJS0lABRRRQAUUUUAFFJRQAtFFFABRRRQAUtJRQAtFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABXA+IP8Aj7H0rvq4HxB/x9j6V1YP4zzsz/hmFS0lLXqo+cCiiigYUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAIaKWkpoQUg4OQaXFGKTVxrTYvW2pXNsw2sSPSupstdilIWY4NcR+FFYToRkdVHG1KezPVklSQZQ5p9ebWmpXFoRhiVrsbPV4rlACcNXn1cM46o9vDY+FTTqbVFNDZxTs1znamFFFFAwooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKSloAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigBaKBRQAUUUUAJRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUALRSUUALSUUUAFFJRQAtFJRQA6koooAKSlpKACiiigAooooAKSlpKAClpKWgAooooAWikpaACiiigAooooAKKKKACiiigAooooAKKKKACiiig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KKACiiigAooooAKWkpaAG0UUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUlLRQAlFFFABRRRQAUUUlAC0UlFAC0UUUAFFFFABRRRQAUUUUAFFFFABRRSUALS0lFAC0UUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFcD4g/4+x9K76uB8Qf8fY+ldWD+M87M/4ZhUtJS16qPnApKWko6AFdV4a++9coa6vw199658T/AAztwH8VHY0UUV5DPpkFFFFAwooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACkpaKAGmq9xbxToUlUGrVIaadtUKUVJWZ55qelvaOWUErWRXqk8STIUcAg1wuq6YbRyyj5TXo4fEX0keDjcE4PnjsYuaM0UV3eZ5dhaKQUtIGJQjlHDjgig0UrX0BO2x6BpF8LqAKT84raFea6bdm0uFbPHQ16PG6yIHB4Iry8TS5JabH0mBxHPCz3JKKSiuU7haKKKBhRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFLQAUUUUAFFFLQAlLRRQAlFFFABRSUtAAKKKKAFpKWkoASiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiikoAWkoooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAoopKAFooooAWikpaACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACuB8Qf8fY+ld9XA+IP+PsfSurB/Gedmf8MwqWkpa9VHzgUlLSUdAENdX4a++9coa6vw199658T/AAztwH8VHY0UUV5DPpkFFFFAwooooAKKKKACiiigAooooAKKKKACiiigAopKKAFoppOKZLKkKbnIFCV9EJtJXZLRXHX+vtv223ar+na3HOAkxw1bOhNK5yrGU3LlTOiopm4EAg5zSg9qxaOpO46im0tMYtFFFIAooooAKKKKACiiigAppp1FADaguIEuIijirGKWhO2qFJJ6M811Gxe0lPHyms6vSdQs0u4GGOa86ngeCUowxg162Gq8ysz5vG4b2crrYjFLSClrpOEQ0UtJimhMK7PQb4SJ9mc8rXGVbsLk2tyr574rCvDmjqdWEqunNPoenUoqON1kQMD1FPFeM1bQ+pTvqh1FFFAwooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKAFopKWgAooooAKWiigAooooASiikoAKWkpaACiiigAooooASiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigBKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigBaKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACuB8Qf8fY+ld9XA+IP+PsfSurB/Gedmf8ADMKlpKWvVR84FJS0lHQBDXV+GvvvXKGur8NffeufE/wztwH8VHY0UUV5DPpkFFFFAwopCahkuI4sbyBQlfRCbsrsnoql9vtf74pft9t/fFVyS7Gftody5RVP7fbf3xR9vtv74o5Jdg9tDuXKKp/b7X/noKfHdQyttRgTQ4NboaqweiZZopu6lqTQWikzQWxQJsKKYzqgyxwK5zUtbSIGK35PrVwpuT0M69eNJXkzWvNQhtEJYgn0rh77U57xyM4SqMs0k7lnJNRAECvTpYeMVd7nz+Jx0qukdELQCQQQcUYorot0Zwp21R0Wm600LCKc5WuyiuI5lDIQRXldX7TULizcbT8ncVyVsMnrE9TCZg4e7PY9LorLsdThvEGCA1afvXmuDi7M9yFSM1zRHUUlLSKCiiigYUUUUAFFFFABRRRQAUGig0ANrltfsNy/aEFdTUU0SzRsjdxWlKfI0zDE0VUg0zysUtXL+2NtcFO2apV7UJcyuj5WcOWTixaKTNLTJCm46U6m0b6Aju9BuTNbiIn5lroAc159odyYLsKTw1d+jZryMTDlmfS4Ctz07PoPooornO4KKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAWiiloAKdRRQAU2nUw0AFJS0lABRRS0AFFFFABRRSUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFJS0lABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUlLQAUUUUAFFFFABRRSUALRSUUALRRRQAUUUtABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAVwPiD/AI+x9K76uB8Qf8fY+ldWD+M87M/4ZhUtJS16qPnApKWko6AIa6vw19965Q11fhr771z4n+GduA/io7GiiivIZ9MgooooGITiuV8SkhEwe9dUa5TxL9yOtqCvNHJjdKTORLv6mjc/rSUV7Fj5fmfcXc/rRl/U0lFAXYu5vU1v+Hyxujk9q5+t/wAPf8fZ+lZV17jOrCN+1id10ApaB3pCQBXjPc+ouFVrm7htkJcjNZt/q8VspROWrjLm8nunJlJxXVRw7nrI8/FY+MNI7mjqGsy3JKIdq1hlix5oor0oQjDRHg1Ksqju2FLSUtaMzCiiikAUhpaQ0WuIkhleFwYiRXYabrayKIpzz61xdICQeDg1lVoxmrI6cPiZ0noesI6suQafXBafrMluQkpytdpbXMNyoZDXlVaLgz6DD4uFUsilpBS1mdYUUUUgCiiigAooooAKKKKACkNLRQD1OX8QWm9BcKOR1ri69TuYlngdD3FeYzRmKVkPY16WDndWPn8yo8s1JEdLSClrtPLCkpaaaAZLE5jkVwehr0yylE1urg9RXl2K7vw/P5ltt/u1xYyF1c9XLKtpuJ0NFGaK8098KKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKSigBaKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigBaWkpaAH0UUUANNNp9MNABSUUUAFFFFAC0UUUAFJS0lACUtJRQAtFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUlLSUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFJS0UAFFJS0AFFFFABRRRQAUUUUAFFFFABRRRQAlLSUtABS0UUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFcD4g/wCPsfSu+rgfEH/H2PpXVg/jPOzP+GYVLSUteqj5wKSlpKOgCGur8NffeuUNdX4a++9c+J/hnbgP4qOxoooryGfTIKKKKBiGuV8S/djrqjXK+Jfux1tQ+NHHjv4TOPpaKK9pny6CiiikMK3fD/8Ax9n6VhVpaXdrZytKfSsqqbg0jfDSUaibPQZZY4VLSsBXJalrhfMVv+dZN9qc1455IWs6uehhrayO3E49y92ArO7tuc5NGc0mKWu2x5bd9wooooAKKKKACiiigAooooAKTFLRQAlW7W/ms3BQ8elVKKUoRkrMqE3B80T0Ow1aG8ULna1a1eUpI8TBkJBFdXputhgIbg/jXnVsK1qj28JmClaNTc6unVEjq4DIcipa4mrHrXvqgooooAKKKKACiiigAooooAbXA67beTdluz139cz4jh3QrKByK6MNPlmcGPp81JnFilpq06vXPmwooooASum8PT7ZmSuarU0ZxHer71lXV4NHRhJ8tVM9Eoopa8W3Q+qFooooGFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAJRS0lABRRRQAUUUUAFFFLQAlLRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAopaSgUASUUyigApKKKAEooooAKKKWgAooooAKSlpKAEooooAWikooAWiiigAooooAKKKKACiiigAooooAKKKKACiiigApKWkoAKKKKACiikoAWkoooAKKKKACiiigAooooAKWkpaACiiigAooooAKKKKACiiigAooooAKSloNACUtJS0ALRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAVwPiD/j7H0rvq4HxB/x9j6V1YP4zzsz/hmFS0lLXqo+cCkpaSjoAhrq/DX33rlDXV+GvvvXPif4Z24D+KjsaKKK8hn0yCiiigYhrlfEv3Y66o1yviX7sdbUPjRx4/8AhM4+lpKWvZPl0FFFFAwooooATFGKWigAooooATNFFFNIV+4maCQKUAkgAZrf07RHncSzDC1nOpGKu2a0qM6jtFGTDazzAsqkgVA6lDhq9PhtooE2IoxWRqOjRzqXhGGrlhjE3ZnoVMslGF1ucJzSippreSByjgjFQA5NdifNqjzJRcXZjqKKKYhMUYpaKAYmKDmlooBOxsWGrS2hCucrXbWt3FdICjDNeYVatrua1cNGT9K5K+HUtUehhcdKHuy2PUDnAorE0/V47kBHOGrayDgg15soSi7NHvUqsaivFi0UUCkai0UUUgCiiigBDWVq8Yks39hWrVa8XdbSD2NVTdpJmVZXg0eXEYNLSuPnI9DSV7kXdI+RatoFFFFMAqxZvsukb0IqvT4ziVT7ipmrplU3aSZ6mhygPtT6r27boEPqKsV4j0bPr4O8UxaKKKkoKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooASiiigAooooAKKKKACloooAKKKKACiiigAopaKAEopaKAEopaKAEopaKAEooooAKKKKACiiigAooooAKKKKACiiigAooooAWikooAWiiigApKKKACiiigApaSloAKKKKACkpaKAG0UUUAFFFFABS0UUAFFFFABRRRQAUUUUAFFLSUAFFFFABRRRQAlFFFABRRRQAUUUUAJS0UUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFBooNADRTqaKdQAtFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABXA+IP+PsfSu+rgfEH/H2PpXVg/jPOzP8AhmFS0lLXqo+cCkpaSjoAhrq/DX33rlDXV+GvvvXPif4Z24D+KjsaKKK8hn0yCiiigYhrlPEv3I66rua5XxL/AKuP61tQ1mjjx38JnIUtJS17L3PlwooooGFFFFABRRRQAUUlFHqIKkihedwqDJq5ZadPduMAha7ex06C0QADLdzXNWxChojuwuClVd3sZmnaIsQEswya6RECqAPypQOtOrzZ1HLVn0FKhGnpFCUUtFZm9zPvNPhvEIYAN2NcNe6ZNZuTjK+tekEio5Yo5oyjgEGt6VeUDhxOCjVV1ueVUgNdJqWiPETLb8r6Vzbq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KACiiigAooooAKKKKACiiigAooooAKWiigAooooAKKKKACnCkp9ACCloooAKZTqZQAUUUUANooooAKKKKAClpKWgAooooAKKKKAClpKWgApKWigBKKKKACiiigAooooASiiigApaSigAooooAKKKKAFopKKACilooASilpKACiiigAooooAKKKKACiiigAooooAKKKKAClpKWgAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAK4HxB/x9j6V31cD4g/4+x9K6sH8Z52Z/wzCpaSlr1UfOBRRRQMKKKKACiiigAooooASkIoNXbWxmu2AVSB3NJyUdWVCEpuyRWRJJSFQZrq9N0QLiW4/KtPT9Kis0BIy1bAAHSvOrYlvSJ7eFy9Q96pqNjRIxhRgUrOiAljgCoLm6itUJdgDXF6jrMk+UiyFrGlRnUOuviYUVoa2o62keUgOTjrWdok7z3xdzkkVzpJPJNb/h7/j7P0rtnSjCmzyaeKnVrJvY7qloFFeWz6DsLRRRQMSuf8Q/8eo+tdBXP+If+PUfWtaHxo5sZ/CZwvpS0npS17R8swooooEFXdO/4/Y/rVKrunf8fsf1qJ/CzSj8aPSx0H0paB0H0orw2fXLYWiiigYUUUUAFFFFADCM8HpWFqOjx3ALxcNXQU3FVGbjqjKrSjNWkjyy4tpbZysq9Kgr0y7sIbxSrAZx1riL/S57RjgZWvUoYmMtGfP4rAzp6rYy6KQdDS10t31Rw+QtFFFABRRRQAUUUUAFJS0lAmPjQySKo7mvTrSIRW6J3AriNEtjNchiOFrv1GK83Fzu7HvZZRtFzfUdRRRXEesFFFFABRRRQAUUUUAFJS0UAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABS0lFAC0UUUAFFFLQAUUU6gBaKQUtABRRSUANNJRRQAUUUUANpKKWgBKWiigApaKKACiiigAooooAKU0UUAFFFFACUUtJQAlFFLQAUUUUAJRS0lABRRRQAUUUUAFFFFABRRRQAUUtFABSUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUtJRQAUtJS0AFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABXA+IP+PsfSu+rgfEH/H2PpXVg/jPOzP+GYVLSUteqj5wKKKKBhRRRQAUhpabk0Ba4tIMkgCpYomlcKoJzXX6boix4luBk1lVrxgtdzooYadV2SMjT9HluXDuCFrtYLaK2QIgxgVMiqgwowBSSSJGpZzivLq15TdkfQUMJClHUd2rJv8AVYbVCAQWrI1LXM5itzXLO7yMWYkk1vSw19ZHHicwUfdgWru8mu2y5yKp0g6UtejCKirI8Wc5Sd2Fb/h7/j7P0rArf8Pf8fZ+lZV/gZthP4qO7Heigd6K8Z7n1S6C0UUUDENc/wCIf+PX8a6CsDxD/wAeorWh8aOXF/wWjg/SlpD2pa9pHyzTCiiimFmFXdO/4/I/qKpVd07/AI/I/qKzqfCzSknzo9MH3RS0i/dFLXhyVmfXJi0UUUDCiiigAooooAKKKKADFRSxJKpRxkVLSGhaaoUlfRnF6nojoxmtx8vpXMupRtrDBr1kjIrB1LRo7hTLEAGruoYm2kjx8Xl9/egcJRUs0DQOUbqKir0Yu+p4rTjoxaKQUtABRRRQAU3ByAO9Oq9ptq9zcqoGVByamcuVNsqEHOSijrtEtfItgxHzNW4KaiBFCelPFeJOXNJs+so0+SCSFoooqTUKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKWkooAWikpaAFopKKAH0tMooAXNJRSUAFJS0lABRRRQA2iiigBaKKKAClpKWgAooooAKKKKAFooooAKKKKACiiigBKKWkoAKWkpaAEopaKAEpKWigBKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKAFooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigArgfEH/H2PpXfVwPiD/j7H0rqwfxnnZn/DMKlpKWvVR84FFFJQMM0ZooAJOAOaNtwtfRBV6zsJbt8AHbWnpuivPh7gELXYwW0dugWIAVx1sTy6I9LCYFz96RTsNLgtEHGW9a0zk04UV50pOWrPehTjBWihormvEUrxogU4BrpjXK+Jfux1pQV5q5z412pNo449c0tLRXspny6YlFLSU0IK3/D3/H2fpWBW/wCHv+Ps/SsK/wADOrCfxUd2O9FA70V4z3PqV0FooooGJUFxbR3KbJRmrFFCdtUJq+jMc6LZ5+7R/Ytn6VsUVp7WXcx+rU3ujH/sWz9KP7Fs/Stiij2su4fVqfYx/wCxbP0p8elW0Th0XkGtWih1ZPRsFh6a1SEopaKzNwooooAKKKKACiiigAooooAKaTS0nOcUNg0GazL+/S1jJJ+anX9/HZoc/ergr27lu5S7HiurD0HLVnnY3FqmuVPUhnmeeQytUVLRXqJW0R87J8zuxBS0UUwCkzS03NAmL1ru9DsRbweaR8zVzmj2H2qcMR8grv0QKoVe1cGLq/ZR7OWYb/l5IfS0CivOse2FFFFMAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKAFopKKAFopKKAFopKKACiiigAooooAbRS0UAFFFFABS0UUAFFFFABRRRQAUtJRQAtFFFABRRRQAUlFFABS0lFAC0UUlABRRRQAlFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUtFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAVwPiD/AI+x9K76uB8Qf8fY+ldWD+M87M/4ZhUtJRXqo+cFpKTt71p2OmTXbDAIWonNR1ZcKcp6RKUMEs7hYgTXY6boqQqHuOWrSs9PhtEG0Dd3NaArzq+JctEe9hMBGNnPVgEVVAAwBTqXFFcjZ6SVgooooGIa5XxL92OuqNcr4l+7HW1D40ceO/hM5Cikpa9k+XQUlLSU0AVv+Hv+Ps/SsCt/w9/x9n6VhX+BnVhP4qO7Heigd6K8Z7n1K6C0UUUDCiiigAooooAKKKKACiiigAooooAKKKKACiiigAopDSUBbqOopKillSJCzkCha6ITdtWSNWPf6tDaKQpy1Zmoa2MGOA1yjyPK5ZySa7qGFvqzysVj0tIEtzdTXTl5T+FV6WivQilFWR4Um5O7CiiimAUUlFAAakgiaeQRKKjALEADrXb6LpohQTSj5j0rKrV5EzpwuHdSaS2NSwtEtLdUH3u9aFNxTq8eTu7s+nhBQSigoooqSwooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKAEooooAKKKKAFopKWgAooooAKKKKACiiigApaSigBaSiigApKKKACiiigBaKSigBaSiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigApaKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACuB8Qf8fY+ld6TyK4LxB/x9j6V1YN++edmf8MwhSojO21Rk1Nb20tw4RATXZ6do8duA8wy1d1WuoI8ehhJVWZOm6G0jCWfoK7CKFIUCoMCpBtHAFMkkSJSzEAV5s6spnv0cNCjEeTjntUcc8crEIQSK5PU9bZsxQdPWpfDjs7uWNU8O1HmZCxqlNU4nXUUUVznYFFFFAxDXK+Jfux11RrlfEv3Y62ofGjjx/8ACZx9LSUteyfLoKSlopoBK3/D3/H2fpWBW/4e/wCPs/SsK/wM6sJ/FR3Y70UetFeM0fUrZC0UUUDCiiigAooooAKKKKACiiigAooooAKKOaTNC1FzC0hpryooySAKz5tVtIurAmqUG9iZVYR1bNHBpjSIgJcgVy1z4hAyIRzWDcahc3B+ZiBXRDCSlqzhrZjCGkdTrbzW4YAQhya5O71Ge7JyxA9KzzknNFd1OhGJ5NfG1Kml9BMGlFGKWtjjfcKKKKYBRSUUALSYzxRmuh0nSmmcTTDCis6k1BXZtRoupKyJtF0ouRPOPoK7FVCgAUiIsagKOKkryKtVzdz6XDUFSjZCUtJSioOgKKKKQBRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAJRRRQAUtJRQAtFFFABRRRQAUUUUAFFFFABRRRQAUUlFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUtACUUtFACUUtFACUtFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFACHqK5a/0yS9vgcYUCuoPWjFVCXLqjKrRVRWkUbOxhtEAUDPrV7qwpMgVhajq8dsCqHLVSUqjJlOnRVmaN1eQ2il2IzXEX+qzXbEAkLVO5upLl97k/Sq1ejSw3Lq9zw8VjZVHaOwV1Xhr771yldX4a++9VidINGeA/jJs7GiiivIZ9MgooooGIa5XxL92OuqNcr4l+7HW1D40ceP/hM4+lpKWvZPl0FFFFAwq1aXclnJvSqtIaTV9GOMnF3Rvf8ACQXXpR/wkF16Vg4oxWbow7HR9bq7XN//AISG69KP+EgufSsCil7CHYX1yr3N/wD4SC59KP8AhILn0rAoo9hDsH1yr3N//hIbr0o/4SG69KwKKPYQ7B9cq9zf/wCEgufSj/hILn0rAoo9hDsH1yr3N/8A4SC59KP+EhuvSsCij2EOwfXKvc3/APhIbr0o/wCEgufSsCij2EOwfXKvc3Tr91UD6zeP/Fismin7CCJeLqPdll7y4k+85qsWYnk0UVajFbIzc5PcKWkpaokKKKKACikzRmgBaQ0ZoJoAKMHIFPRGlIVQc11elaKoImuB9BWNWryI3w+GlVlZFTSdIMrCacYX0rs0RYlCoBilVERQFGKcBXlVarkz6PDYZUlZbiilptOrM6EFFFFAwooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigBKKKKAFopKWgAooooAKKKKACiiigAooooAKKKKAEopaSgAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAWikpaACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKAENRySpEhZzgVIRk1xfiC6lEwhBwtaUoc7sYYmt7KHMO1PWicxW351zDO0mWc5NJmivXp0owR8zWxM6juxBS0UVqYoK6rw19965Wuq8NfeeufE/AzswH8ZHY0UUV47PpkFFFFAxDXK+Jfux11RrlfEv3Y62ofGjjx/8ACZx9LSUteyfLoKKKKBhRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFJS0lNCYUUVJHDLMwVFNS5W3KUZS2I6uWtjPcsNq8VuWGgO+GuOldVb28UCBEXpXHVxaWiPTw2XOes9DNsNKhtgGYZatkAAUUtefOblqz26VKNPSIClooqTQKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigBKKKKAClpKKAFopKWgAooooAKKKKACiiigAooooAKSlooASilooASiiigAooooAKWkooAWkoooAKKKKACiiigAooooAKKKSgBaKKKACiiigBaKSigBaKSigBaKSigBaKSloAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigBCK4HxB/wAfY+ld/XA+IP8Aj7H0rqwfxnnZl/DMKiilr1Nz5wSilpKfQArqvDX33rlDXV+GvvvXPif4Z24D+KjsaKKK8hn0yCiiigYhrlfEv3Y66o1yviX7sdbUPjRx4/8AhM4+lpKWvZPl0FFFFAwpKWkNABRRRSsLfqFFFFMdgooooAKKKTmizELRScUcUWYC0UnFBoswFzRSUtOwBRRSA0rDQtFJg56VKInb7qk0m7bgot7EdFaEWmXchGENasHh6V8bzis5VoR6m8MNUlpY5rDVYhtJ5yBEpNdvBodpD1G6tWOCKIAIoFc88alojvpZW3rJnJ2nh5zhpz+FdLbWFvbgBAKuUorinXlI9SlhadPYMUUtFZnQlYKKKKQwooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigApKWigBKKKKAFooooAKKKKACiiigAooooAKKKKACiiigApKWkoAKKKKACiiigAooooAKKKKACiiigApaSigBaKSigAooooAKKKKACiiigAooooAKKKKACiiloAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAK4HxB/x9j6V31cD4g/4+x9K6sH8Z52Z/wAMwqWkpa9VHzgUlLSUdAENdX4a++9coa6vw199658T/DO3AfxUdjRRRXkM+mQUUUUDENcr4l+7HXVGuV8S/djrah8aOPH/AMJnH0tJS17J8ugooooGFW7K0e8l2KcVUrd8P/8AH2fpWVV2i2jbDwUpqLLh8OP/AHqP+Ebb+9XX0teb9Zn3PeWAorocf/wjbf3qT/hG3/vV2VGKPrM+4f2fR7HGf8I7IP4qQ+Hpf71dniko+szD+z6XY4s+HZfWm/8ACPT+tdt+FLTWJmH9nU+iOH/4R6f1o/4R6f1ruaKf1qYv7OpnC/8ACPXHrSjw7MepruaKHiZj/s6l1RxI8Oy5+9Uo8Nt3auxoqfrM+41gKS6HKp4bjHVqtJ4ftlroKKl4ib6miwdJdDJTSLNP4cmriWkCfdUVaorN1JPdmqoQjshgRV6ClxTqKk0SsJiiloosMSgUtFMAooopAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABSUUUAFLSUUALRRRQAUUUUAFFJRQAtFJRQAtFJRQAtFJS0AJRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRSGloAKKKKACiiigAooooAKKKKAFooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigArgfEH/AB9j6V31cD4g/wCPsfSurB/Gedmf8MwqWkpa9VHzgUlLSUdAENdX4a++9coa6vw199658T/DO3AfxUdjRRRXkM+mQUUUUDENcr4l+7HXVGuV8S/djrah8aOPH/wmcfS0lLXsny6CiikpoBa3vD3/AB9n6VgVv+Hv+Ps/SsK/wM6sJ/FR3YooHQ0V4z3PqV0FooooGFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAJRS0UAJRRS0AFFFFABSUtFACUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUtJRQAtJRRQAUUUUAFFFFACUUGigBaKKKACiiigAooooAKWkooAWiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACuB8Qf8AH2PpXfVwPiD/AI+x9K6sH8Z52Z/wzCpaSlr1UfOBSUtJR0AQ11fhr771yhrq/DX33rnxP8M7cB/FR2NFFFeQz6ZBRRRQMQ1yviX7sddUa5XxL92OtqHxo48f/CZx9LSUteyfLoKSlpKaAK3/AA9/x9n6VgVv+Hv+Ps/SsK/wM6sJ/FR3Y70UDvRXjPc+pXQWiiigYUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRQKAEopaSgAooooAWikooAWkoooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKAGmlpDQKAHUUUUAFFFFABRRRQAUtFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABXA+IP8Aj7H0rvq4HxB/x9j6V1YP4zzsz/hmFS0lLXqo+cCkpaSgYhrq/DX33rla6rw199658T/DOzAfxUdjRRRmvIZ9MgoozRmgYhrlfEv3Y66quU8S/cjrbD/Gjjx38JnI0UUV7TPl0FJS0lCAK3/D3/H2fpWBW/4e/wCPs/SsK/wM6sJ/FR3Y70UDvRXjPc+pXQWiiigYUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAlFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAxutKKGoFADqKKKACiiigAopaKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigArgfEH/H2PpXfVwPiD/j7H0rqwfxnnZn/DMKlpKWvVR84FJS0lNAIc44rf0K8itmbzjjNYNFZzgpqzNaNX2clJHov9r2f96j+17T+8K865o5rn+qQO/wDtSfY9F/te0/vCj+17T+8K86yaM1P1OA/7Un2PRf7YswfvVzuuX0FyEERyQa5vJpauGGUXzIyq5hKouVoTNOpKWuo8+1gpKWkpoArf8Pf8fZ+lYFb/AIe/4+z9Kwr/AAM6sJ/FR3Y70UDvRXjPc+pXQWiiigYUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRSigCLJozS4ooAATRmiloAM0tJRQAtFFFABRRRQAUUUtACUUtFACUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAMYc0op1FABRRS0AJRS0UAJS0UUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABXA+IP8Aj7H0rvq4HxB/x9j6V1YP4zzsz/hmFS0lLXqo+cCiiigYUUUUAFFFFABRRRQAlGKWigBMUtFFABSUtJTQgrf8Pf8AH2fpWBW/4e/4+z9Kwr/Azqwn8VHdjvRQO9FeM9z6ldBaKKKBhRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFAoooAbRS0YoASilooASloooAKKKKACiiigApaSloAKKKKACiiigAoopKAFpKKKACilooAKSlooASilpKACiiigAooooAKKKKACiiigAooooAWiiigApaSigBaSlpKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigA7iuB8Qf8fY+ld73rgvEH/H4PpXVhH755uZv92YVLSUV6p86haKSigYtFJRSAWikooAWikooAWikooAWikooAWkoopoArf8Pf8fZ+lYFb/h7/AI+z9Kxr/Azpwn8VHdjoaKB0NFeM9z6nohaKKKBhRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFLQAlFJRQAUUUUAFFFFABRRRQAUUUUAFLSUtABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABSUtJQAUUUUAFFFFABRRRQAUUUUAFFFFABS0lFAC0UUtABRRRQAlFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFADT61xut2dzLc70UkYrtKQqp6itKVTkdzDEUFVjys8y+wXf/ADzNH9n3f9w16ZtX0o2r7V0/XZdjgeVQ7nmf9n3f9w0f2fd/3DXpm1fajavtR9dl2F/ZUO55n9gu/wDnmaPsF3/zzNembV9qNq+1H1yXYP7Lh3PM/sF3/wA8zR9gu/8Anma9M2r7UbV9qPrkuwf2XDueZ/YLv/nmaPsF3/zzNembV9qNq+1H1yXYP7Lh3PM/sF3/AM8zR9gu/wDnma9M2r7UbV9qPrkuwf2XDueZ/wBn3f8AcNH2C7/55mvTNq+1G1faj65LsH9lw7nmf2C7/wCeZo/s+7/uGvTNq+1G1faj65LsH9lw7nmf2C7/AOeZrb0O2nhuSZVIGK7HavtQFX0qJ4pyVmaUsujCSkmL60UtFcx6YUUUUgCiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKAEooooAKKKKACiiigAooooAKKKKAClpKWgAooooAKKKKACiiigApKWigAopKKACiiloASiiigAooooAKKKKACiiigAooooAQmgEUh6ULQA6iiigBaWkpaACiiigApKWkoAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooASiiigAooooAKKKKACiiigAooooAKKKWgAooooAKKKSgBaKSloAKKKKACiiigBKKKKACiiigAooooAKKKKACiiigAooooARulItKelIKAHUUUtABS0UUAFFFFABSUtJQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFJQAtFFFABRRRQAUUUUAFFFLQAlFLRQAlFLRQAUUUUAFFFFABSUtJQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAJRRRQAUUUtACUtFFABRRRQAUUUUAFFFFABRRRQAUUUUAFJS0UAJS0UUAFFFFACUUtJQAUUUUAFFFFABRRRQAUUUUAFFFFACHpSClPSkFACinUlLQAtFFFABRRRQAUlLSUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAtFJS0AFFFFABRRRQAUtFFACUUtJQAUlLSUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFACUUtFABRRRQAUUUlABRRRQAUtJRQAtFFFABRRRQAUlLRQAlFLRQAUUUUAFFFFABRRRQAlFLRQAlFFFABRRRQAUUUUAFFFFACGkFLQKAFpaSloAWiiigAooooAKSiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigBaKSigBaKKKAFopKM0AFFFJQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFJQAtFFFABRRRQAlFFFABRRRQAUUUUAFLSUUALRSUUALRRRQAUUUUAFFFFABSUtFACUUtFACUUtJQAUUUUAFFFFABRRRQAUUUUAFFFFABS0UUALRRRQAUUUUAJRRRQAUUUUAFFFJmgBaKM0UAFFJmloAKKKKVwCijNGaoAopM0uaQBRRRQAUUUUAFFFFABRRSZoAWikzRmmAtFJmjNIBaKKKACiiigAooooAKKKKACiiigAooooAKKKKACiikzQAtFGaKACiiimAUUUCkAUUUUAFFFFABRRRQAUUZpM0wFopM0ZoAWikzRmgBaKTNGaAFopM0ZoAWikzRmgBaKTNLQAUUUUgCijNJmgBaKTNGaAFooooAKKKKACijNJmgBaKTNGaAFooooAKKKKACiiigAoooFABRSZozQAtFJmjNMBaKKKQBRRSZoAWikzRmmAtFJmjNIBaKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAoopKAFopKKAFooooAKKKKACiiigAooooAKKKKACiiigApaSigBaSiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACkpaKACiiigBKKWigBKKKKACiiloASloooAKKKKACiiigAooooASilooASilooAKSlpKACiiigAooooAKKKKACiiigBaKSloAWikooAWkoooAKKKKACiiigANVp7m3twGncJ9asmvH/AIr3E9vYRGJimWppXdhM9QGp2B6TL+dH9pWP/PZfzr4wXVdQH/LZvzpTrGpf89m/OtvY+YXPs46pYDrMv51E2s6ao5nT86+Nf7Uv2+9M351Cb+9PWVvzoVELn2W2vaWP+W6fnTf+Ei0n/nuv518afbbr/nq350n2u5/56t+dV7FCufZg8QaSf+W6/nU6a1pj9J1/Ovi37Zc/89W/OnLf3iH5ZW/Ol7Idz7aS9tZPuyKfxqwrK3IINfFcPiDVoCCk7fnXQ2fxA160YfvSwFS6TC59bZorwrSPivuKpqCV6tpPiLS9WQG2lBY9qiUGgub9FJS1CGFFFFAAazn1SxhcxSzKrDqCavv9018j+Nby5j8R3ISRgN3rVwhzCbPqb+2NM/57p+dH9saZ/wA9k/Ovi77fff8APVvzo+333/PVvzrX2PmK59o/2xpuf9en51oJKkyB4yGU9xXw+l/e7wDK3X1r648GOz6DbliSdorOcOXUaZ1lFFFQMKKKKQBRRRQAUUUUAFFFFABRRRQAUUUUAFITmlrK1q/j0zT5b1zgIp/OhK4myd9SsY2KNKoI6gmmHVtP/wCeyfnXx5qeuX97fS3HmsA7EjBqh/aN8eszfnWyo36hc+yn1zS16zL+dN/4SDSf+fhfzr40N7dk/wCtb86Ptlz/AM9G/Oq9j5iufbltd210pe3cOB3Bq0K+b/hd4jlh1BtOupMrL0zX0eKxnHlGmLRRRUIYUUUUwCqEuo2MLlZZVVh1BNXz0NfJfjq9u4/ENwqSMAD0Bq4R5tBNn1B/bOmf89k/Oj+2NM/57J+dfFv2++/56t+dL9vvv+erfnWqo+YXPtH+2NM/57J+dH9saZ/z2T86+Lvt99/z1b86Pt99/wA9W/Oj2PmK59o/2xpn/PZPzo/tjTP+eyfnXxd9vvv+erfnR9vvv+erfnR7HzC59o/2xpn/AD2T86P7Y0z/AJ7J+dfF32++/wCerfnR9vvv+erfnR7HzC59o/2xpn/PZPzo/tjTP+eyfnXxd9vvv+erfnR9vvv+erfnR7HzC59o/wBsaZ/z2T86P7Y0z/nsn518Xfb77/nq350fb77/AJ6t+dHsfMLn2j/bGmf89k/OlGr6YSAJkz9a+Lft99/z1b86sWl/em6iBlb747+9Do+Y7n22rKygqcg041n6YS1hASOdgq+elc9ugFCXUrK3cxTSqrehNR/2xpn/AD3T86+aviLdXMXiKVYpGFcGL++/56t+dbKlfW4rn2j/AGxpn/PZPzo/tjTP+e6fnXxd9vvv+erfnSi/vv8Anq350/YeYXPt+KaK4QSwsGX1FS1wHw5d5PD0Rdixrv6xatoNO4UUU31oGUZtTsYGKTSqrehNRjWdM/57J+dfNPxDurmLxFMqSMorhPt17/z1b861VK6vcVz7ROsaZ/z3X86lj1OxnYJDKpPoDXxSb+9/56t+dXdP1y/067juklY7CCRmj2QXPtiiuS8J+JrbX7FXDDzAMMK6wdKxasMWigUUIAooooAKQlQpY9BS1UuywtZSP7ppgVzq+mqSDMoI96T+2NM/57J+dfH2q314NQmAlb7571n/AG++/wCerfnWyo31uJs+0f7Y0z/nsn505dW05mCrMpJ6DNfFn2++/wCerfnWlo99eHU7cNKxBkHem6NuoXPtBW3AEU+qtnzbR/7oq1XO9NBhUbukal3OFHU1JXP+JmK6LcEEg7TQlfQC5/a+mZ/16fnR/bGmf89k/OvjOa/vRK4ErYye9Rfb77/nq3510Kj5k8x9o/2xpn/PZPzp6arYSuESZWJ9DXxX9vvv+erfnW/4Yvrptat1MrEFh3odHrcLn2KKWobf/Ur9BU1c700GFFFFAwooooAKKKKACiiigAooooAKKKKACiiigApKWigBKWiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigBKWiigAoopKAFopKKACiiigAooooAKKKWgBKWiigAopaKACiiigAooooAKKSigAooooASilpKACiiloASilpKACiiigAopaKAEpaKKACiiigAooooAKKKKACiiigArxv4vf8g+H/er2SvG/i7/yD4f96rp7iZ860mKWiuwkKKCcU0Fj2oAdRRtb0NGG9DQIMCjAow3oaMN6GgBDSYo3e1KKAFq/YareabcCa2dgV7A1QoIoavuB9I+C/iFHqe3T78hJexNeuKcqDkGvhWCeS3mWeJirIcgivp34e+Kv7Ysha3DAzRCuapTtqikz06ikzS1iyhrfdP0r4/8AHH/IyXP+9X2A3Q/Svj/xz/yMlz/vVtR3JZydFFFdJIL98V9heCf+Rft/92vj5fvivr/wT/yL9v8A7tYVikddRRRXOUFFFFABRRRQAUUUUAFFFFABRRRQAUUUUXAbXiXxW15YoF0mFuW5avY725SytJbmU4VFJr488S6q+r6tNdMcgsQK1pRu7iZzy9KXFGKWurYgMUmBS0UrgWbC8eyvIrqIkFGBr7I8PaomraVDdoeqjNfFuBXuXwo17az6VO3+7WdVXKR77RSLS1zFBRRRSAb2NfIfj3/kZLj/AHq+va+RPH6EeJLj61tS3EzjBS0AMB0NGG9DXQiAoow3oaMN6Gi4BRRyDyDikyaa1AWigUUrgFFNBY07DehpgFFGG9DRhvQ0AFT2n/H3D/vj+dQYb0NWbRW+1RcH74/nSbGj7W0z/jwh/wBwfyq8elUdM/48Yf8AcH8qvHpXG9yj5P8AiR/yMk1cFXe/Ej/kZJq4AV1R2IHCkxS0VYH1d8N/+Rbir0CvP/hv/wAi3FXoFcUty4hSGloNIZ8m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ooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACkpaKAEopaKAEooooAKKWigBKKKKAClpKKAFopKKAFopKKAFooooAKKKSgBaKSigBaKKKACiiigAoopKACiiigAooooAKKKKACiiigBaKSloAKKKKACiiigAooooAK8b+Lv/ACD4f96vZK8b+Lv/ACD4f96rp/EJnzrRRRXYSBr1P4T/APIab/drys16L8N9TtdM1Rp7tgi7amaumB9UCnVyP/CaaD/z2FH/AAmug/8APda5OVlXOuorkf8AhNNB/wCewoPjbQACfPFLlYzra5/xBrdtothJcTMN4BwK4LWfijYW6slkC7V4frfiTUNcuC9w529hWkKbe4myjrOpyatfyXkvViazabiniulaaEsKRQWYADkmlroPDGlSatq8UCjK7gTQ3YEfSXw9sPsXh+LIwzjJru6rWVslpbRwIMBFAqzXFJ3ZQ1uh+lfH/jn/AJGS5/3q+wG6H6V8f+Of+Rkuf96taO4mcnRRRXSSKv3xX1/4J/5F+3/3a+QF++K+v/BP/Iv2/wDu1hW2KR11FFFc6KCiiigAooooAKKKKACiiigApCcEUtIxAFFriOT8Zawmj6NLNuwzAgV8hXMzXMzTuTlmJNesfFHXvtl8NOiPyxda8i2110lZEt3FwKKWmHORWmwjuvAOjnVtdiBGUiO419ZRoI1CKOFGK8t+F2hiw0v7dMvzzV6otclR3ZaQprz/AOIWirquiu6DLxcg16DUM8KTQtCwyHBBFRB2dxnwuy7GZT1GRRXU+MtIfSNamhIwrEla5YDArtTuiArtfAutnR9ajySElIU1xVKjtG6upwVIINDV0C0PuiGRZY1lU5BHFS1wPgDW11bR0VmzJEADXfVxNWKTuFFFFIYUUUUAFFFFAHkfxa/5A8X+9XzbX0l8Wv8AkDxf71fNtdVH4SGAoNAoNaAetfCT/kLyf7tfSlfNfwk/5C8n+7X0pXLV3KQUUUVmMKKKKACkPSlpD0oQHyf8SP8AkZJq4AV3/wASP+RkmrgBXbDYzY6iiirA+r/ht/yLcVd/XAfDb/kW4q7+uGe5aCg0UGpGfJnxG/5GWauDXvXefEb/AJGWauDXvXbD4SGKaQnAp1JiqEe/eHvDlvr/AIMWFlHmDO014lq+l3OkXjWlwpBUnFfTHw0/5FuKofHfhGPWrVrm3XEyCsOe0rF9D5bFLiprm3ktZmgmBVlOCDUAOTW6dyBGAxiu68F+K5vD96qSkmFyARXDEUmD60mrqzGj7jsb2DULZLmBgVcZFPvf+PWX/dP8q+d/h54yNhMum3rfIx4Jr6EnkSaxkljOVKEg/hXK4WZVz4v1b/kIz/75rPFX9V/5CM/++aoCuqOxItaWj/8AIUt/98Vm1paP/wAhS3/3xQ9hH2jZ/wDHrH/uirVVbP8A49Y/90Varhe5oFc94n/5Alz/ALhroa57xP8A8gS5/wBw0LcD41l/1zfU02nS/wCub6mm13LYzErf8Mf8hy1/3hWBW/4Y/wCQ5a/7wolsB9lQf6lfoKlqKD/Ur9BUtcL3LQUUUUDCiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACkpaKAEooooAKKKKACiiigAopaSgAooooAKKKKAClpKWgAooooAKSiigApaSigBaKSigBaKSigAooooAKWiigAooooAKKKKACiiigArxv4u/8g+H/AHq9krxv4u/8g+H/AHqun8QmfOtFFFdhAUgLrnBIp1JQA4PJj7xo8x/7xptFADt8n940F3I+8aaKWgBvNJinUmRQNC0U3cKtW1rcXkoht1LuegFF7bgyKNJJpFiRSWY4AFfSvw68K/2XafbrlP3sgrH8DfD77KV1HU1+fqFNe1oiooVMAAYAFc9Wd9EUkKKdSDjilrBgNbofpXx/45/5GS5/3q+wG6H6V8f+Of8AkZLn/erajuSzk6KKK6RCr98V9f8Agn/kX7f/AHa+QF++K+v/AAT/AMi/b/7tYVtikddRRRXOigooooAKKKKACiiigAooooAQ1ieIdTTStKmumIBCnH1rczXgnxZ1/Lx6RC3u1VBXYmeL6heSX13JdSnLOxNVKaB0p1dqViBa2PD2nvqmrQ2gGQzDNY9X9M1S50m5Fza/epNX2Gj7PsbZLK1jtkwFRQKubl9RXyd/wsPxBn/W0f8ACw9f/wCetc7pNlXPrLcPUUbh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pIDVE2mgR9ZUtQ27+bCr4+8AamrlZaCiiikB5H8Wv+QPF/vV8219N/FG0uLvSkS3QuQ1fPP9h6p/zwb8q6aTsrMloyqDWt/Ymp/88G/Kg6Hqn/PBvyrW6EeifCT/AJC8n+7X0pXzz8LtNvbTVHe4jZARX0NXLVd2UgooorMYUUUUAFIelLSHpQgPk/4kf8jJNXACvUPiDpN/ceIZZYYmZTXDf2Hqn/PBvyrshJJEWMqitb+w9U/54N+VH9h6n/zxb8qrmQNH0z8Nv+Rbirv64b4fW8tt4fiimUqwrua45blIKDRSE1Iz5N+I3/IyzVwa969N8f6Vf3PiGZ4ImZa4pdA1X/ng35V2QasQ0ZNFbP8AYGq/88G/Kj/hH9W/592/KqckFj6W+HH/ACLEFd7XFeALaa08OQwzqVcV2uc1xyd2UhaKKKkEFFFFDVxjHRXUhhkEYIr55+I3gxrWVtUsE+RuoFfRNVbu1ivLdrecBlcEYqoPlE0fDJ3DqKUEV6R4y8E3emagXskLxOa40aFqn/PBvyrrjK6JZlVp6P8A8hS3/wB8U7+w9U/54N+VaWlaLqSalbs0LABwScUNoEfXtn/x6x/7oq1Va0BFsgPZRVmuJ7lhXP8Aif8A5Alz/uGugrC8SI8mj3CICSVNNbgfGE3+ub6mm1szaJqnnMRC3U9qj/sPVf8Ang35V2pkWMqt/wAMf8hy1/3hVX+w9U/54N+Vb3hrR9Rj1m3d4WAVhk4pSasFj62g/wBSv0FS1FDkRL9BUtcT3KQUUUUDCiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooASilooASilooASilpKACiiigAooooAKKKKACiiigAooooAWiiigAooooADUUkUUqgSqGA9alpKYFX7Daf88l/Kk+w2n/PJfyq3RRfsFiobC0JH7tfyqSK3gibMShT7CrFFK4rBRRRQMKKKKACiiigAooooAKKKKACiiigAqq9pbSNvaNSe5Iq1RRdrYCn9htP+eS/lR9htP+eS/lVyii7FYp/YbT/nkv5UfYbT/nkv5Vcop3YWKf2G0/55L+VH2G0/55L+VXKKLsLFP7Daf88l/Kj7Daf88l/KrlFFwsU/sNp/zyX8qPsNp/zyX8quUUXYWKZsrQdIl/KnJZ28bBkRQR3Aq1RRcLEMkMcy7XUMB61CLG0x/ql/KrdFCdh2Kn2G0/55L+VBsLTH+qX8qt0tFxWKsdrbxtlEAI7gVZxilxRSvcYUUUUAFFFFABRRRQAUUUUAFMdFdcMART6KNtgKv2S2/uLj6UfY7b+4v5VaoouwsVPsdp/zyX8qPsVr/wA81/KrdFO9gEVQqgCloopAFBoooAikijlTa6hh71D9htP+eS/lVuimnYCp9htP+eS/lSfYbT/nkv5VcoouBXS2giYtEoX6CrFFFABRRRSAKKKKACiiigCs9tbSHe8YLepFN+w2n/PJfyq1RTuFir9hs/8Ankv5UhsbP/nkv5VboougsMjRY1CoAoHYVJRRSYBScdBS0UAVXtbZ2LNGCfUikFja/wDPNfyq3RQmwKv2K1HSNfypTaW+PuL+VWaKLhYjRVVcKAB6VJRRQAUUUUAFFFFABRRRRYCGSGKX/XKGA9RUP2C0z/ql/KrlFCbAp/YbT/nkv5U4WVqCCI1z9KtUUXFYQcZxS0UUDCmOoYEEZBp9FG2wFMWNp/zyX8qPsNp/zyX8quUUXYrFP7Daf88l/KlW0tVORGoI7gVbop3GAooopAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFJRQAtFJS0AFFFFABRRRQAUlFFABRS0UAJS0UUAFFFFABRRRQAlFFFABRRRQAtFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFLSUtACUUtFACUUtFACUUtFACUUtHNACUUUUAFFFFABRRRQAUUUlAC0UlFAC0lFFABRRRQAUtJRQAtFFFABRRSUAFFFLQAUUUUAFFFFABRRRQAUUUUAJRS0UAJRRRQAtFJS0AFFFFABTc041Vu5xa2zznkIC1CAtZorySH4o2kt8LIREZbbXq0MnmxrLjG4A02rbiJaM0UEUmMbuNG6qGp3qadZyXbDIjGSK850/4nWl/fpYrEQXbFNRvqgPVxRTUbcgb1FOpAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUhzRVW+uVs7V7kjIQE0IRaJ9KM15Na/FCzudQSwERy7ba9XQ7kDeopyVguPooopDCiiigAooooAKKKKACiiigBM0mTWPruqpoti184yFrjPD/xDttdv1sEjIZqdr6iuemZOaWm85FOpDCiiigBCaTJzSmvMte+IttoeoNYPGWK00rgem55xS1k6Lqa6vYR36DCyCtak9ACiikzQwAmgVSvb+20+EzXThFA715hqnxUsLZylqN9UotiPXDmivn7/AIW7Pv4ira0/4tWssgW7jKCm6bQXPZt3OKdWJpWu6frEXm2kgb2raB4qWCFooopDCiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKQmlpKACkzzzXE+K/GMHhiVEmjLeaMirXhbxRF4lieWJSoSm46XA6zNLmqt5P9ltnuP7ik/lXz3cfFDUhqp2j90GxinGNxH0fRWdpV6NQsIroDG9Qa0al6aDCiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigApaSloAKKKKACiiigAooooAKKKKAEopaSgAooooAKSiigAooooAKKKKACiiigAooooAKKKKAClpKWgAooooAKKSigBaKKKACiiigAoopKAFpKKKACiiigApaSigBaKKKACiiigANZWtf8gyf/dNatZWtf8gu4/3TTQmfIdif+KgX/rr/AFr7Hsf+PWP/AHRXxvYf8jAn/XX+tfZFl/x6x/7orWt0BFqiiisRnN+LP+QFc/7hr5Z8M/8AIxQf9dK+pvFn/ICuf9w18teGf+Rit/8Afrek/daEz7Eh/wBUv0FS5FRRf6tfoKeeawGOyKKyr/V7DS4zLcyBQOxrzy++Kuk28hSAF6pRvsB6xRXjlv8AFuwL4ljIFd3pHizSNYQfZ5QGPY0ODWrEdRRmkUjApjuERnPRQTUjJKMivOJPiPosV0bVgdwbbXf2063MCToOHGRTatqC1LFFFZeq6jDpVq17cZ2oKVgNSiuC0nx7pesXgsrfO413gPFElYBaKzdR1O00yEz3ThFFeX6h8V7KBylqm+qUWxM9iorwVPi62/5oa7LRviNo+pOqO3lsfWqdNoEz0iioY5UmQSxEMp6EU8YzyazasA8nFFYup65p2koWupAMDpXntz8VtKhcpEpaqUGwbPXMikyK8ktfivpTuBMhFd/pWv6Xq6B7WQEntQ4NbgmblZGv/wDIIuP9w1risjX/APkE3H+4aI7g9T5K0f8A5GWH/rtX2RD/AKpfoK+NdI/5GOH/AK7V9Tap4n0vRYE+1SjdjpW1RXEjqM0tePS/FnTEchEJFdHonj/RtWcRbwjGsXB7jbO+yKKjV0cBkOQafUvQBciimO6ICZCABXF6t450XSmKPIHYdhTSb2GdvkUV4w/xbsA+EjNbOmfE3Rb1gkxMZp8jEenUVStL23vYxNbOGU+lXalqwzhfiH/yLs1eGfDX/kZY690+If8AyLk1eFfDf/kZYq2grwZL0PqzvTsikqtc3VvZxma4YKq9zWKVxlqjNeYar8TNHsXKQnzCKyoPi3YPIBLGQKpQYXPYq+T/AIi/8jNLX0dpHifS9aQfZZBu9K+cviL/AMjNLWlNWdmDZ7/4C/5Fq2/3a7KuP8B/8iza/wC7XYVlPVggqN3CKXJ4UE0+qOpbvsE+3r5Zx+VJIZ8y+PPFN5q2pvawOREhwAK0PDHw4udYiW9uzsRq8+c41k+f/wA9efzr7D0N7ZtNh+zY27RXRJ8q0JPP1+FOjBMEnNc1q/wmKIZdNkyfQ173RWaqsdj46srvWvCuqCL5kYNyvrX1Zod+dU02G6dSjMoJBqlqHhTStTvFvbiMFozmuhhiigjEUKhVAwBRJp7AiaisXW9attEtPtVz90GsLQ/Gul69dm1tSd2KhJ7jO3opBnFBpIAyKWuN1/xjp/h+ZYLvOWFaOha9aa9bfabXO0Gm1bUVzoaM1HI4jQs2cKCTXn6fETSWv/sCg7t22klcG7HomRRWTfaxY6dAJ7pwikZrzm/+K2lQSlIVL1Sg2B65kUV5BZfFfTJ3xOhSvRtL1uw1eIS2sob2ocGhmzRSCszVtUh0m0a7n+6vWpt0EalFcTofjXTNcuWtbQncBWhrXinS9FT/AEiQbvSmot6AdNRXjU/xasEfCRkitTTPifpF44ScGMmq5GCZ6jmkzVS2u7a8iE0Dh1PpVuoa1GeAfGP/AI+LX/drX+EP/HlPWP8AGP8A4+LX/drY+EH/AB4z/Wt38BJ7FNAlxE0D/dYEV5HN8KrR9RNwH/dls4r192CIXPYZrzyb4j6PFeG0OdwbbWS8ijvbO1js7dLeIYVAAKs5qG3mSeFZk6MARU2aliForK1DV7HS0L3cgTFee3vxU0iCQrCpfFUoN7Bc9XzRXkFv8WNLdsSoRXe6T4n0rWUH2aQE+lDg1uCZ0VFJTHZEUsx4FTvsMkoyK4HW/H+kaOSgYSN6CuHm+LwVz5MGRVKEmB7tRXi1j8WrSVwLuIpXp2k69p+sRB7SQNkdKHFrcDbooopAFFFFIAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAWiiigAooooAKKKKACiikoAKKKKACiiigAooooAKSlooASilooASilooASilooASilooASloooAKKKKAEopaSgBaKSigBaKKKACiiigAooooAKKKKAEopaKACiiigAooooAKyta/5Bdx/uGtWsrWv+QXcf7hoWrsJnyDZMq68rk4Al5/OvrWz1jTRbRjzl+6O9fHNykj3zCHO7ecAVvLpHicqCqS4rqnG9riR9Y/2zpv8Az2X86P7Y03/nsv518n/2N4o/uS0DR/FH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wojv4igMAP360XvLUVz7GU5FOqOLPlrnrgVJXO9CgooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKSigBaKSloAKKKKACiiigAoopKACiiigAooooAWiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiikoAWikpaACiiigAooooAKKKKAA1nasjSafMqjJKnArRNMIycHpQgPk+08N6ymtrMbdtvm5zivqq0VktkVhghRT/KjznaM/SphVSnfQVgoooqb2GYHiWGSfRp4YgWZlOBXzj4e8OavFrsMrwMFEmSSK+qyAajEcQOQoB9cVUZ8ugmrjogRGoPoKSaNJUKOAVYYIqUUVHW6GeF+Lfhs0szXmlcE8kV5wLXxVo77IRIuK+uT9KrvaW0p/exqfqK1U7biPk55fFmo/upDIc10/hz4a399MJ9SyiV9EJYWcRykSj8KtAADCgUOr0QFDTNNttLtFtLZQFUVf5p1JWbYHm/jjwXFr8RuYBidRXz9ceHtb0mcjY6lTwVr7JqtJaW0xzLGrfUVpGpYLHyjap4u1DFuhk2niu7i8AXFnoU1zcAy3Mi8Cvc47O2hP7qNV+gqcoMYIBFPn7CPmvwLoGqWWvJNcQsqivpMqGQoR8rDBoWKNeigVJUSlfUZ4Z4t+GzTzve6YevOK88SLxborbE8wAV9aHFV3tLaX76K31FUp2A+WH1nxfcr5QL1Y0jwJrWtXInuwUUnJLV9NLptinKxL+VWkREGFUAU3PogRmaLpUOj2CWkAwEAzWhcW6XUTQTAFXHINT0Vk5dwPAPFPw0mEz3Wkjqc4rioh4u0g+UnmACvrM/Sq72dtKcvGp/CtI1LbgfLEl54y1DEQ8zBrc0P4c6nqVyLjUsovfNfRSWNpHysaj8KsqqAYApup2EZmlaVbaRaLa2wwoFJrUbzaZPEgOSpArWprdKyTvqM+UdL8NavHr8M7QsFEuScV9WQgCJR7CkEUQ5CjP0qSqlK4BXn3xFsbm+0UxW6l2z0FegmmkKwww/Opi7AfP/AMM9E1LT9YaW6iZE219A9SKYqIp4UCpBRN3YHMeJPDln4htTFOoDDoa+e9W8Da5o05e1UsueCtfVdMdEcYYAj3q1O2gNHySl/wCLYFEIMoog8PeJdbmHnK7Z7tX1W2n2JbJiUn6VPHbwxfcQL9BVOqI848HeAbfRALu5Ae4r0+koqHK49jjvHNrcXegSw26l3NeO+ANB1Sy19J7mFkSvpFgGGCARTRHGvRQD9KFKysBIvSvNfGngaHXkNzbgLOtekilqVK2wHx/c+Gtf0ic+UjqQeq1Ok3i6fEKGQ19ZSW0Ev34w31FRJY2kZykSg/Stva6bAzwXw38P9R1C6W71gkKDkg1U8d+GL6TWQNPhJiRQAQK+j1AHQAU0xoxyVBNTz9QOZ8GWstp4ft4J1Kso5FdVTVUDgCn1m3cNgpvbp1p1FC0Gea+LfAVnrga5twEmrxC98Ha/pEuURiAeCtfW5zUTwxP99QfqK0UxHyEZ/E0OEzKKVdK8Sas4RlkYH1zX1odOsCcmFSfpUsVrbQn5I1H0FP2vSwjxDwn8MpIpkvdU7HIWvc4YkhRYkAVUAAAqWiolPuNEUyJMjROMqwwRXzz4x+HdzDcPd6auVckkV9GU1kVhggEURlYZ8bW0PiDTW8qASJ7DNdPpvh7xN4ilVLsuI88lq+lm06xZtxiUn6VYjhihGIlC/StPa9hHzn4y8GXNmtvBp0JcKvzECvRfhnp9xYaQyXKFG3dDXpLRo33gDQiKgwoAFQ53QEN1/wAesn+6a+OZv+RhYY6zf1r7Hu8fZpP9018bzf8AIxH/AK7f1q6TA9m8R+AXvYItR0r5JdgJArztz4x0zMGZMCvqOx/48of9wUr2ltIcvGrfUUlUtugZ8lPp/ibWJAs4kfNepeDPhz9llW/1MZYcgV7IlpbRDKIoPsKsjpSdW4JDUUIgUDAAwK4n4gf8i9NXc1w3xA/5F6apTu7g2eB+ALdLrXhbygFXUg11/iHwFqmm3L32ik7M5wtcv8Nf+RmSvqrAIORW05WYHyfJe+MYl8kmSoLbwz4i1u4HnKxJPJavrBrC0c7miUn6U+OCKH/VIB9BUOpbYDhPB3guDw/GJ3AaY16Dk5xSikPWs276jPE/itpF/qVxbfZEL4WtP4XaZe6dZzLdRlCTXq7IjclQfrTgiIPlAFVz9BEVwC1u4A5KmvlW/wDDWsPrrzJA2wy5r6wqHy0JztGfpSUrBcg01GjsIUYYIQAirUiJKhicAqwwaeBiipb1uB4b4t+Ghnma+0sYYnJFeepbeLNFcpF5gAr6zOfSq72tvJ/rEU/hWkavRgfLT6h4yvU8omStHSPh9rWrzrNqBIXOTmvpBLC0jbKxqPwq3hVwFGKfP2EY2haHa6HaC2thzjk1meKfC9v4itCj8OBwa66kOazUtbj3Pla/8G+IdDnJtN231WoU1vxfajysyV9WNFG4w4BqqdNsSctEp/CtFU7g1Y+VpLPxTr8gWcSMD61674G8B/2O4v7zmWvUo7W2i/1SKPoKsUnUvsCACloorN66jCiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiikoAKKKKACiiigBaKKKACiiigApKWkoAKKKKACiiigBaKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooASilooASloooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKADFFFFABRRRQAUmBS0UAFFFFABiiiigAxRiiigAooooAMUYoooAKTFLRQAYooooAKMUUUAFFFFABRRRRYAxRiiigAwKKKKACiiigAooooAMUUUUAFFFFABRRRQAUYoooAKKKKADFGKKKADAooooAKKKKYBiiiikAUUUUAFFFFABRgUUUAGKKKKACiiigAooooAMUUUUAFFFFAFa5VmgdVGSVIr5kk8F642tG4EJKebuzX1JTdqjtVRlyiK9ojR20SOMMqgEVaxRRSGFFFFIArkvGdhcahostvbruZhXW0hFNO2oHzv4E8J6vpmuJc3URVB3r6H6UuB6UAU5SuxC0UUVIwoxRRQAUUUUAFGKKKACiiigAooooAKMUUUAGKKKKADFGKKKADFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUlFFABRRRQAUtJS0AFFFFABRRRQAUlLSUAFFFFABRRS0AFFJRQAtFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFLRQAlFLRQAlFLSUAFFFFABRSUUALRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUWAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKAFpKWkoAKKSigBaKSigAooooAKWkpaACiiigAooooAKSlooAKKKKACiiigBKKWigBKKWigBKWiloASilpKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigApaKKACiiigAooooAKKKKACkpaSgAooooASiiigBaKSigBaKSigBaKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigBKKKKACiiloASloooAKKKKACiiigAooooAKKKKACiiigAooooAKKSigAooooAWikooAWiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigApaSigBaBRRQAUUUUAFFFFABRRRQAlFFFABRRSUAFFFFABRRRQAUUUUALRSUtABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAlLSUtABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFJS0lABRRRQAUUUUAFFFFABRRRQAtFJRQAtFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUtJRQAUtJRQAtFJRQAUUUUAFFFFABRRRQAlFFFABRRRQAUUUUAFLSUtABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRSUALRSUUALRSUUALRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUlLSUAFFFFABRRS0AJRS0lABRRRQAUUUUALRSUUALRRRQAUUUUAFFJRQAtFFFABRRRQAUUlFABRRRQAUUUUAFLRRQAUUUUAFFFFABRRRQAUUUUAFJS0UAJRRRQAUtFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUlLSUAFFFFABRS0UAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUlFAC0UlLQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAJRS0UAJRS0UAJRS0UAJRS0UAJRRRQAUUtJQAUUUUAFFFFABRRRQAUtJS0AFFFFABSUtJQAUUUUAFFFFAC0UlLQAUUUUAJRS0UAJRS0UAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUlAC0UUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFJRRQAUtJS0AFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUlABRRRQAtFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUlFFABRRRQAtFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAlLRRQAUUUUAFFFFABRRRQAlFLRQAlFLRQAlFLRQAUUUUAFFFFABRSUUAFLSUtABRRRQAUUUUAFFFFABRRRQAUUUUAFJS0UAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABSUtJQAUUUUAFLSUtABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRSUtABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFJQAUtJS0AFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUlLRQAlFLRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRSUALRSUUALRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAJRRRQAUUUUAFFFFAC0UlFAC0UlLQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABSUtJQAUtJRQAtFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRS0cUAJRRS0AJRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFJS0UAJRS0lABRRRQAUUUtACUUtFACUUUUAFLSUtABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRTc06gAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKSlpKACiiloAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiikoAWikooAWiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigApKWigBKKKKACiiigAooooAKKKKACiiigAooooAKWkooAWikooAWikpaACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKAEpM06kxQAlOpKKAFopKKAFopKWgAooooASilpKACiiigBaKKKACkpaSgAooooAWiiigAooooAKKKKACiiigApKWkoAKWkpaACiiigAooooAKKKKACiiigAooooAKKKKACikooAWikpaACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigBKKWigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKSigAooooAKWkooAWiiigAooooAKKKKACiiigAooooAKKKKACiiigAooxRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRSUAGaKKKAFooooAKKSigAooooAKKKKACiiigAooooAKKKWgApKWjNACUUUUALRRRQAUUUUAFLRRQAUlLRQAlFLRQAlFLRQAlFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRS0UAJRS0UAJRS0UAJRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAJRS0UAJS0lLQAUUUlABRRS0AJS0UUAFFFFABSUUUAFFFFABS0lFAC0UUUAFFFFABRRRQAUlFFABS0lLQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAlFLSUAFFFFABRRRQAUtFFABRSUUALRSUUALRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAJS0UUAJRS0lABRRRQAtFFFABRS0UAJRS0UAFFGKKACiiigAooooAKKKKACiiigBKKKKACiiigAopKWgApKWkoAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigBaKSloAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigApKWkoAKKKKACiiigAooooAKKKKAClpKWgAooooAKKKKACiiigBKKWkoAKKKKACiiigAooooAKKKKAFopKKAFpKWigBKKKKAClpKKAFooooAKKKKACiiigAooooAKKKKACiiigBKKKKACiiigAooooAKWiigAopKWgApKWigBKKWigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiikoAWkoooAWiilxQAlGKWigBMUtGKKACilooASilooASilpKACiiigAooooAKKKKACiiigBKKWkoAKKKKACiiigBKKWigBKKKKACiiigAooooAKWiigApKWigBKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKAClpKWgAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKSlooASloooAKKKKACiiigBKKKKACiiigAooooAKKKKACiiigApaSloAKKKKACiiigApKWigAooooAKSiigAopaKAEooooAKKKKAClpKKACiiigAooooAKKKKAFopKWgAooooAKKKKACiiigAooooAKKKKACikooAWikpaAEpaKKACkpaKAEooooAWikpaACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigApKWkoAdiilooAKKdRQA2jFOooAbRTqbQAUUUUAFFJRQAUUUUAFFFFABRRSUALRSUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAJRS0UAJRRRQAUUUUAFFFFABRRRQAUUtFACUUtJQAUUUUAFFFFABRS0UAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFJS0UAJRRRQAUUUUAFFFFABS0lLQAUUUUAFFFFABRRRQAUUUUAFFFFABSUtJQAUUUUAFFFLQAUUUUAFFFFABRRRQAlFFFABRRRQAtFFFABRRRQAUUUUAFFFFABRRSUALSUUUAFFFLQAUUUUAFFFFABRRRQAUUUUAJRRRQAtFJS0AFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFACUtFFABRRRQAUUUUASUUUUAFFFNoAdSZpKSkAtFJRTAKKKKACikooAWkoooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKAEooooAKKKWgBKKWigBKWiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKSgBaSiigAooooAWikpaACiiigAooooAKKKSgBaKSigAooooAKKKKACiiloAKKKKACiiigAooooAKKKKACiiigAooooAKSiigAooooAKWkpaACiiigAooooAKKKKACiikoAKKWigAooooAKKKKACiiigAooooAKKKKAEooooAKWkpaACiiigAooooAKKKKACiiigBKKKKAClpKWgAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACkoooAKKKKAFopKWgAooooAKKKKAHUUmaM0AFFFJQAuaKSigBaSkooAXNFJRQAtFJS0AFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABSUtFACUtFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFJQAtFFFABRRRQAUUUUAFFJS0AFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAJS0lLQAUUUUAFFFFABRRRQAUlFFABRRRQAtFJRQAtJRRQAUUUUAFLSUtABRRRQAUUUUAFFFFABSUUUAFFFFABRRRQAUtJS0AFFFFABRRRQAUUUlAC0lFFABS0lLQAUUUlAC0lFFABRRRQAtFJS0AFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFJS0lABRRRQAUtJS0AFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABSUtFACUUUUAFFFFAC0UUUAFFFFABSUtJQAtFJRQAtJRRQAUUUUAFFFFABRRRQAUtJRQAtFJRQAtFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFJS0UAJRS0lABRRRQAUUUUAFFFFABRRRQAUtJRQAtFJRQAtFJRQAtFJS0AJRRRQAUUUUAFFFLQAUUUUAFFFFABRRRQAUlLSUAFFFFABRRRQAtJRRQAUUUUAFFLRQAlLSUtABRSUUAFFFFABRS0UAJS0UUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUlLSUAFFFLQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABSUUUAFFFFABRRRQAUtJRQAtFJRQAtJRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFLSUUALRSUUALRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFJQAtFJRQAtFJS0AFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFJS0UAJRS0lABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABS0lFABS0UUAFFFFABRRRQAlFLSUAFFFFABRRRQAUUUUAFFFFABRS0UAFFFFACUUUUAFLSUtABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAlFLSUAFFFFAC0UlLQAUUUUAFFFFABRRRQAUlLRQAlLRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFJS0lABRRRQAUUUUAFFFFABRRRQAUUUtACUUtJQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUALRSUUALRSUtAC0UlFAC0UlFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABSUtFACUUtFABRRRQAUUUUAFFFFACUUtFACUUUUAFFFFABRRS0AFFFFABRRRQAlLTSaUUALRSUUALRRRQAUUUlABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFAC0UlLQAUUUUAFFFFABSUtFACUUtFACUUtFACUUUUAFFFFAC0UUUAFFFJQAUUUUALRSUtABRRRQAUUUUAFFFFABRRRQAUUUUAFFJRQAtFFFACUUtJQAUUUUAFFFLQAUUUUAFFJRQAtFJRQAtFJRQAtFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUlLSUAFFFFABRS0UAJRS0lABRRRQAUUUUAFFLRQAlFFFABSUUUALRRRQAUUUUAFFFFABRRSUAFFFFAC0UUUAFFFFABS0lFAC0UlFAC0UlFAC0UUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFJS0UAJRS0UAJRS0UAJRS0UAJRS0UAJSUtFADcU6iigAooooAKWkooAWikooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAWiiigAooooAKKKKACiiigAooooAKKKKACkpaSgAoopaACiiigApKWkoAKKKKACiiigBaKSigApaKKACiiigAooooAKSiigAooooAWikooAKKKKAFopKWgAooooAKKKKACiiigBKKKKAFooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigApKWkoAKWiigAooooAKKKKACiiigAooooAKKKKAEpKWigBKKWigBKWiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigApaSloAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKSigBaKSigAooooAWkoooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAoopaACiiigBKWiigApKWigBKKKKACiiigAooooAWkoooAWikooAWikooAKKKKACiiigBaKSigAooooAKKKKAFoopKAFpKKKACiiigAooooAWiiigBKWiigAooooAKKKKAEopaKAEopaKACkoooAKKKWgBKWiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKSgBaKKKACiiigAooooAKKKKACiiigAooooASiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKWgAooooAKSlpKACiiigBaKSigBaKSloAKKKKACikooAWiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACikzRQAtFFFABSUtJQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUALRRRQAUUUUAFJS0UAJRRRQAUUUtACUtFFABRRRQAUUUUAJRS0UAJRS4pKACiiigAooooAKKKKACiiigAooooAKKKKACiiigApaKKACiiigAooooAKKKKACiiigAooooAKKKKACkoooAKWiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKAEooooAWikpaACiiigAooooAKKKKACiiigAooooASiiigAoopaAEopaKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKSlpKAClpKKAFopKKAFooooAKKKKACiiigAooooAKKKKACiiloASilooASilpKACiiigAooooAKKKKACiiigAooooAKSlooASloooAKKKKAEopaSgAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKAClpKKAFpKKKACiiigApaKWgANFFFABRRS0AJiiloxQAlFLRigBKMUtJQAlFLiigBKSlooASilpKACiiigAooooAKKKKAClpKWgAooooAKKKKACiiigAooooAKKKKACiiigAooooASilooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigApKWkoAKKKWgBKWiigAooxRQAUUUUAFFFFABRRRQAUUUtAH//Z" alt="بلاتيني">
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
        <div class="page-title">
            <h1>فواتير المشتريات</h1>
            <p>إدارة ومتابعة جميع فواتير الموردين</p>
        </div>
        <div class="topbar-right">
            <a href="{{ route('purchase-invoices.create') }}" class="btn btn-primary">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                إضافة فاتورة
            </a>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-outline">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6,9 6,2 18,2 18,9"/><path d="M6 18H4a2 2 0 01-2-2v-5a2 2 0 012-2h16a2 2 0 012 2v5a2 2 0 01-2 2h-2"/><rect x="6" y="14" width="12" height="8"/></svg>
                    تسجيل الخروج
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

        <!-- Stats -->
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
    <div class="stat-card">
        <div class="stat-icon {{ $totalProfit >= 0 ? 'paid' : 'unpaid' }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="23,6 13.5,15.5 8.5,10.5 1,18"/><polyline points="17,6 23,6 23,12"/></svg>
        </div>
        <div class="stat-info">
            <div class="label">إجمالي الأرباح</div>
            <div class="value">{{ number_format($totalProfit, 2) }}</div>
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

        <!-- Table -->
        <div class="table-card">
            <div class="table-header">
                <span class="tname">سجلات الفواتير</span>
                <span class="count-badge">{{ $purchaseInvoices->count() }} سجل</span>
            </div>

            @if($purchaseInvoices->count() > 0)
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
                    @foreach($purchaseInvoices as $index => $invoice)
                    <tr>
                        <td>
    @if($invoice->invoice_image)
        @php
            $extension = strtolower(pathinfo($invoice->invoice_image, PATHINFO_EXTENSION));
        @endphp

        @if($extension === 'pdf')
            <a href="{{ asset('images/' . $invoice->invoice_image) }}" target="_blank">
                
                <img src="{{ asset('images/pdf.png') }}" alt="PDF File"  class="img-thumb">
            </a>
        @else
            <a href="{{ asset('images/' . $invoice->invoice_image) }}" target="_blank">
                <img src="{{ asset('images/' . $invoice->invoice_image) }}" alt="Invoice Image" class="img-thumb">
            </a>
        @endif
    @else
        <div class="img-placeholder">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                <rect x="3" y="3" width="18" height="18" rx="2"/>
                <circle cx="8.5" cy="8.5" r="1.5"/>
                <polyline points="21,15 16,10 5,21"/>
            </svg>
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
    const flash = document.querySelector('.flash');
    if (flash) {
        setTimeout(() => {
            flash.style.transition = 'opacity 0.5s';
            flash.style.opacity = '0';
            setTimeout(() => flash.remove(), 500);
        }, 4000);
    }
</script>

</body>
</html>