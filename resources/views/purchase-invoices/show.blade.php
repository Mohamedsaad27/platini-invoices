<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>عرض الفاتورة #{{ $purchaseInvoice->invoice_number }} — بلاتيني ستور</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;500;600;700;900&family=Tajawal:wght@300;400;500;700;900&display=swap" rel="stylesheet">
    <style>
        :root {
            --sky: #38b6e8;
            --sky-dark: #2196cc;
            --sky-light: #e8f7fd;
            --sky-bg: #f0faff;
            --navy: #1a2d5a;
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
        .sidebar { width:230px; flex-shrink:0; background:var(--navy); display:flex; flex-direction:column; position:sticky; top:0; height:100vh; overflow-y:auto; }
        .sidebar-logo { padding:1.4rem 1.25rem; border-bottom:1px solid rgba(255,255,255,0.08); display:flex; align-items:center; gap:0.75rem; }
        .sidebar-logo .name { font-family:'Cairo',sans-serif; font-weight:900; font-size:0.95rem; color:#fff; }
        .sidebar-logo .sub { font-size:0.65rem; color:rgba(255,255,255,0.4); margin-top:1px; }
        .nav-section { padding:0.75rem; }
        .nav-section-label { font-size:0.62rem; font-weight:700; letter-spacing:0.1em; text-transform:uppercase; color:rgba(255,255,255,0.3); padding:0.5rem 0.5rem 0.3rem; }
        .nav-item { display:flex; align-items:center; gap:0.65rem; padding:0.65rem 0.75rem; border-radius:8px; text-decoration:none; color:rgba(255,255,255,0.55); font-size:0.88rem; font-weight:500; transition:all 0.15s; margin-bottom:2px; }
        .nav-item svg { width:16px; height:16px; flex-shrink:0; }
        .nav-item:hover { background:rgba(255,255,255,0.07); color:#fff; }
        .nav-item.active { background:var(--sky); color:#fff; box-shadow:0 4px 12px rgba(56,182,232,0.35); }
        .sidebar-footer { margin-top:auto; padding:1rem; border-top:1px solid rgba(255,255,255,0.08); }
        .avatar { width:34px; height:34px; border-radius:50%; background:var(--sky); display:flex; align-items:center; justify-content:center; font-family:'Cairo',sans-serif; font-size:0.85rem; font-weight:700; color:#fff; flex-shrink:0; }
        .uname { font-size:0.82rem; font-weight:600; color:#fff; }
        .urole { font-size:0.68rem; color:rgba(255,255,255,0.4); margin-top:1px; }

        /* ── Main ── */
        .main { flex:1; display:flex; flex-direction:column; min-width:0; }
        .topbar { background:var(--white); border-bottom:1px solid var(--grey-2); padding:1rem 2rem; display:flex; align-items:center; justify-content:space-between; position:sticky; top:0; z-index:20; gap:1rem; flex-wrap:wrap; }
        .page-title h1 { font-family:'Cairo',sans-serif; font-weight:900; font-size:1.35rem; color:var(--navy); }
        .breadcrumb { display:flex; align-items:center; gap:0.5rem; font-size:0.78rem; color:var(--muted); margin-top:3px; }
        .breadcrumb a { color:var(--sky-dark); text-decoration:none; font-weight:600; }
        .topbar-actions { display:flex; gap:0.6rem; flex-wrap:wrap; }

        /* ── Buttons ── */
        .btn { display:inline-flex; align-items:center; gap:0.45rem; padding:0.55rem 1.1rem; border-radius:8px; font-size:0.85rem; font-weight:600; font-family:'Tajawal',sans-serif; text-decoration:none; cursor:pointer; border:none; transition:all 0.15s; white-space:nowrap; }
        .btn svg { width:15px; height:15px; flex-shrink:0; }
        .btn-primary { background:linear-gradient(135deg, var(--sky), var(--sky-dark)); color:#fff; box-shadow:0 4px 14px rgba(56,182,232,0.3); }
        .btn-primary:hover { box-shadow:0 6px 20px rgba(56,182,232,0.45); transform:translateY(-1px); }
        .btn-amber { background:linear-gradient(135deg, var(--amber), #c0660f); color:#fff; box-shadow:0 4px 14px rgba(230,126,34,0.3); }
        .btn-amber:hover { box-shadow:0 6px 20px rgba(230,126,34,0.45); transform:translateY(-1px); }
        .btn-outline { background:var(--white); color:var(--muted); border:1.5px solid var(--grey-2); }
        .btn-outline:hover { border-color:var(--sky); color:var(--sky-dark); }
        .btn-danger { background:linear-gradient(135deg, var(--red), #c0392b); color:#fff; box-shadow:0 4px 14px rgba(231,76,60,0.3); }
        .btn-danger:hover { box-shadow:0 6px 20px rgba(231,76,60,0.45); transform:translateY(-1px); }

        /* ── Content ── */
        .content { padding:1.75rem 2rem 3rem; }

        /* ── Invoice card ── */
        .invoice-card { background:var(--white); border:1px solid var(--grey-2); border-radius:14px; overflow:hidden; max-width:900px; animation:fadeUp 0.35s ease; }
        @keyframes fadeUp { from{opacity:0;transform:translateY(10px)} to{opacity:1;transform:translateY(0)} }

        /* Card header */
        .card-header { padding:1.25rem 1.5rem; background:var(--grey); border-bottom:1px solid var(--grey-2); display:flex; align-items:center; justify-content:space-between; gap:1rem; flex-wrap:wrap; }
        .card-header-left { display:flex; align-items:center; gap:0.85rem; }
        .card-icon { width:42px; height:42px; border-radius:10px; background:var(--sky-bg); color:var(--sky-dark); display:flex; align-items:center; justify-content:center; flex-shrink:0; }
        .card-icon svg { width:20px; height:20px; }
        .card-title { font-family:'Cairo',sans-serif; font-weight:800; font-size:1rem; color:var(--navy); }
        .card-sub { font-size:0.73rem; color:var(--muted); margin-top:2px; }

        /* Status badge */
        .badge { display:inline-flex; align-items:center; gap:0.35rem; padding:0.35rem 0.8rem; border-radius:20px; font-size:0.78rem; font-weight:700; }
        .badge-dot { width:7px; height:7px; border-radius:50%; }
        .badge-paid    { background:var(--green-bg); color:var(--green);   border:1.5px solid #b7eacb; }
        .badge-unpaid  { background:var(--red-bg);   color:var(--red);     border:1.5px solid #f5c6c2; }
        .badge-partial { background:var(--amber-bg); color:var(--amber);   border:1.5px solid #f5dab2; }

        /* Info grid */
        .info-section { padding:1.5rem; border-bottom:1px solid var(--grey-2); }
        .info-grid { display:grid; grid-template-columns:repeat(2,1fr); gap:1rem; }
        .info-grid.four-col { grid-template-columns:repeat(4,1fr); }
        .info-item { display:flex; flex-direction:column; gap:0.3rem; }
        .info-label { font-size:0.72rem; font-weight:700; color:var(--muted); text-transform:uppercase; letter-spacing:0.05em; }
        .info-value { font-size:0.95rem; font-weight:600; color:var(--text); }
        .info-value.money { font-family:'Cairo',sans-serif; font-size:1.05rem; font-weight:800; color:var(--navy); }
        .info-value.profit { color:var(--green); }
        .info-value.loss   { color:var(--red); }

        .divider { height:1px; background:var(--grey-2); margin:0.25rem 0; }

        /* ── FILE PREVIEW SECTION ── */
        .file-section { padding:1.5rem; }
        .file-section-title { font-size:0.82rem; font-weight:700; color:var(--muted); text-transform:uppercase; letter-spacing:0.05em; margin-bottom:1rem; display:flex; align-items:center; gap:0.4rem; }
        .file-section-title svg { width:14px; height:14px; }

        /* Image preview */
        .image-preview-wrap {
            border: 1.5px solid var(--grey-2);
            border-radius: 12px;
            overflow: hidden;
            background: #fff;
            position: relative;
        }
        .image-preview-wrap img {
            display: block;
            width: 100%;
            max-height: 520px;
            object-fit: contain;
            background: #fafafa;
            cursor: zoom-in;
            transition: transform 0.2s;
        }
        .image-toolbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0.65rem 1rem;
            background: var(--grey);
            border-top: 1px solid var(--grey-2);
            gap: 0.5rem;
            flex-wrap: wrap;
        }
        .image-toolbar .file-meta {
            font-size: 0.75rem;
            color: var(--muted);
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 0.4rem;
        }
        .image-toolbar .file-meta svg { width:13px; height:13px; }

        /* PDF preview */
        .pdf-preview-wrap {
            border: 1.5px solid var(--grey-2);
            border-radius: 12px;
            overflow: hidden;
            background: #fff;
        }
        .pdf-embed {
            display: block;
            width: 100%;
            height: 600px;
            border: none;
        }
        .pdf-toolbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0.65rem 1rem;
            background: var(--grey);
            border-top: 1px solid var(--grey-2);
            gap: 0.5rem;
            flex-wrap: wrap;
        }
        .pdf-toolbar .file-meta {
            font-size: 0.75rem;
            color: var(--muted);
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 0.4rem;
        }
        .pdf-label {
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
            background: var(--red-bg);
            color: var(--red);
            border: 1.5px solid #f5c6c2;
            border-radius: 6px;
            padding: 0.25rem 0.65rem;
            font-size: 0.72rem;
            font-weight: 700;
        }

        /* PDF fallback (when <embed> is not supported) */
        .pdf-fallback {
            display: none;
            padding: 2.5rem 1.5rem;
            text-align: center;
        }
        .pdf-fallback-icon { width:56px; height:56px; margin:0 auto 1rem; color:var(--red); opacity:0.7; }
        .pdf-fallback p { font-size:0.88rem; color:var(--muted); margin-bottom:1rem; }

        /* No file placeholder */
        .no-file {
            border: 2px dashed var(--grey-3);
            border-radius: 12px;
            padding: 3rem 1.5rem;
            text-align: center;
            color: var(--muted);
        }
        .no-file svg { width:40px; height:40px; margin:0 auto 0.75rem; opacity:0.4; display:block; }
        .no-file p { font-size:0.85rem; font-weight:500; }

        /* Lightbox */
        .lightbox-overlay {
            position: fixed;
            inset: 0;
            background: rgba(5, 10, 25, 0.92);
            z-index: 2000;
            display: flex;
            align-items: center;
            justify-content: center;
            opacity: 0;
            visibility: hidden;
            transition: opacity 0.2s ease, visibility 0.2s ease;
            cursor: zoom-out;
        }
        .lightbox-overlay.active { opacity: 1; visibility: visible; }
        .lightbox-img {
            max-width: 92vw;
            max-height: 92vh;
            border-radius: 8px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.5);
            transform: scale(0.94);
            transition: transform 0.2s ease;
            cursor: default;
        }
        .lightbox-overlay.active .lightbox-img { transform: scale(1); }
        .lightbox-close {
            position: fixed;
            top: 1.2rem;
            left: 1.2rem;
            width: 38px;
            height: 38px;
            border-radius: 50%;
            background: rgba(255,255,255,0.15);
            border: none;
            color: #fff;
            font-size: 1.2rem;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: background 0.15s;
        }
        .lightbox-close:hover { background: rgba(255,255,255,0.25); }

        /* Delete modal */
        .modal-overlay {
            position: fixed; inset: 0;
            background: rgba(10,20,50,0.55);
            backdrop-filter: blur(4px);
            z-index: 1000;
            display: flex; align-items: center; justify-content: center;
            opacity: 0; visibility: hidden;
            transition: opacity 0.25s ease, visibility 0.25s ease;
        }
        .modal-overlay.active { opacity: 1; visibility: visible; }
        .modal {
            background: var(--white); border-radius: 18px;
            max-width: 420px; width: calc(100% - 2rem);
            box-shadow: 0 20px 60px rgba(0,0,0,0.18);
            transform: scale(0.92) translateY(16px);
            transition: transform 0.25s ease; overflow: hidden;
        }
        .modal-overlay.active .modal { transform: scale(1) translateY(0); }
        .modal-header { padding:1.5rem 1.5rem 1rem; display:flex; align-items:center; gap:0.9rem; }
        .modal-icon { width:46px; height:46px; border-radius:12px; background:var(--red-bg); color:var(--red); display:flex; align-items:center; justify-content:center; flex-shrink:0; }
        .modal-icon svg { width:22px; height:22px; }
        .modal-title { font-family:'Cairo',sans-serif; font-weight:800; font-size:1.05rem; color:var(--navy); }
        .modal-subtitle { font-size:0.75rem; color:var(--muted); margin-top:2px; }
        .modal-body { padding:0 1.5rem 1.25rem; font-size:0.88rem; color:var(--text); line-height:1.7; }
        .modal-chip { display:inline-flex; align-items:center; gap:0.4rem; background:var(--grey); border:1.5px solid var(--grey-2); border-radius:8px; padding:0.45rem 0.8rem; font-size:0.82rem; font-weight:700; color:var(--navy); margin-top:0.75rem; }
        .modal-warning { display:flex; align-items:center; gap:0.5rem; background:#fff8f0; border:1.5px solid #fde8cc; border-radius:8px; padding:0.65rem 0.85rem; margin-top:0.9rem; font-size:0.8rem; color:var(--amber); font-weight:600; }
        .modal-warning svg { width:15px; height:15px; flex-shrink:0; }
        .modal-footer { padding:1rem 1.5rem 1.5rem; display:flex; gap:0.7rem; justify-content:flex-end; }

        @media(max-width:700px) {
            .sidebar { display:none; }
            .content { padding:1rem; }
            .info-grid.four-col { grid-template-columns:repeat(2,1fr); }
        }
    </style>
</head>
<body>

{{-- ── DELETE MODAL (standalone, outside all forms) ── --}}
<div class="modal-overlay" id="deleteModal" role="dialog" aria-modal="true">
    <div class="modal">
        <div class="modal-header">
            <div class="modal-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3,6 5,6 21,6"/><path d="M19 6l-1 14a2 2 0 01-2 2H8a2 2 0 01-2-2L5 6"/><path d="M10 11v6M14 11v6"/><path d="M9 6V4h6v2"/></svg>
            </div>
            <div>
                <div class="modal-title">تأكيد حذف الفاتورة</div>
                <div class="modal-subtitle">هذا الإجراء لا يمكن التراجع عنه</div>
            </div>
        </div>
        <div class="modal-body">
            <p>هل أنت متأكد من رغبتك في حذف هذه الفاتورة؟ سيتم إزالة جميع بياناتها والملف المرفق بها بشكل نهائي.</p>
            <div class="modal-chip">
                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/><polyline points="14,2 14,8 20,8"/></svg>
                فاتورة رقم: <strong>#{{ $purchaseInvoice->invoice_number }}</strong>
            </div>
            <div class="modal-warning">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
                لا يمكن استعادة الفاتورة أو ملفاتها بعد الحذف
            </div>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-outline" id="cancelDelete">إلغاء</button>
            <form action="{{ route('purchase-invoices.destroy', $purchaseInvoice) }}" method="POST" style="margin:0;">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3,6 5,6 21,6"/><path d="M19 6l-1 14a2 2 0 01-2 2H8a2 2 0 01-2-2L5 6"/><path d="M10 11v6M14 11v6"/><path d="M9 6V4h6v2"/></svg>
                    نعم، احذف الفاتورة
                </button>
            </form>
        </div>
    </div>
</div>

{{-- ── IMAGE LIGHTBOX ── --}}
<div class="lightbox-overlay" id="lightbox">
    <button class="lightbox-close" id="lightboxClose" title="إغلاق">✕</button>
    <img class="lightbox-img" id="lightboxImg" src="" alt="عرض الصورة بالحجم الكامل">
</div>

{{-- ── SIDEBAR ── --}}
<aside class="sidebar">
    <div class="sidebar-logo">
        <div>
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
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/><circle cx="9" cy="7" r="4"/></svg>
            الموردون
        </a>
        <a href="#" class="nav-item">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 000 7h5a3.5 3.5 0 010 7H6"/></svg>
            المدفوعات
        </a>
    </nav>
    <div class="sidebar-footer">
        <div style="display:flex;align-items:center;gap:0.65rem;">
            <div class="avatar">{{ strtoupper(mb_substr(auth()->user()->name ?? 'م', 0, 1)) }}</div>
            <div>
                <div class="uname">{{ auth()->user()->name ?? 'مدير النظام' }}</div>
                <div class="urole">مدير</div>
            </div>
        </div>
    </div>
</aside>

{{-- ── MAIN ── --}}
<div class="main">

    {{-- Topbar --}}
    <div class="topbar">
        <div class="page-title">
            <h1>تفاصيل الفاتورة</h1>
            <div class="breadcrumb">
                <a href="{{ route('purchase-invoices.index') }}">فواتير المشتريات</a>
                <span>›</span>
                <span>#{{ $purchaseInvoice->invoice_number }}</span>
            </div>
        </div>
        <div class="topbar-actions">
            <a href="{{ route('purchase-invoices.index') }}" class="btn btn-outline">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M19 12H5M12 19l-7-7 7-7"/></svg>
                رجوع
            </a>
            <a href="{{ route('purchase-invoices.edit', $purchaseInvoice) }}" class="btn btn-amber">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 4H4a2 2 0 00-2 2v14a2 2 0 002 2h14a2 2 0 002-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                تعديل
            </a>
            <button type="button" class="btn btn-danger" id="openDeleteModal">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3,6 5,6 21,6"/><path d="M19 6l-1 14a2 2 0 01-2 2H8a2 2 0 01-2-2L5 6"/><path d="M10 11v6M14 11v6"/><path d="M9 6V4h6v2"/></svg>
                حذف
            </button>
        </div>
    </div>

    <div class="content">
        <div class="invoice-card">

            {{-- ── Card header ── --}}
            <div class="card-header">
                <div class="card-header-left">
                    <div class="card-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/><polyline points="14,2 14,8 20,8"/><line x1="8" y1="13" x2="16" y2="13"/><line x1="8" y1="17" x2="12" y2="17"/></svg>
                    </div>
                    <div>
                        <div class="card-title">#{{ $purchaseInvoice->invoice_number }}</div>
                        <div class="card-sub">{{ $purchaseInvoice->created_at?->format('d M Y  H:i') ?? '—' }}</div>
                    </div>
                </div>
                @php
                    $status      = $purchaseInvoice->getRawOriginal('invoice_status');
                    $statusMap   = ['paid' => 'مدفوعة', 'unpaid' => 'غير مدفوعة', 'partial' => 'مدفوعة جزئياً'];
                    $statusLabel = $statusMap[$status] ?? $status;
                @endphp
                <span class="badge badge-{{ $status }}">
                    <span class="badge-dot"></span>
                    {{ $statusLabel }}
                </span>
            </div>

            {{-- ── Invoice details ── --}}
            <div class="info-section">
                <div class="info-grid four-col">
                    <div class="info-item">
                        <span class="info-label">اسم المورد</span>
                        <span class="info-value">{{ $purchaseInvoice->supplier_name }}</span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">رقم الفاتورة</span>
                        <span class="info-value">{{ $purchaseInvoice->invoice_number }}</span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">مبلغ الفاتورة</span>
                        <span class="info-value money">
                            {{ $purchaseInvoice->invoice_amount }}
                            <small style="font-size:0.72rem;font-weight:500;color:var(--muted);">ج.م</small>
                        </span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">التكلفة الفعلية</span>
                        <span class="info-value money">
                            {{ $purchaseInvoice->invoice_cost }}
                            <small style="font-size:0.72rem;font-weight:500;color:var(--muted);">ج.م</small>
                        </span>
                    </div>
                </div>

              @php
    $amount = (float) ($purchaseInvoice->invoice_amount ?? 0);
    $cost   = (float) ($purchaseInvoice->invoice_cost ?? 0);

    $profit     = $amount - $cost;
    $profitSign = $profit >= 0 ? '+' : '';
@endphp
                <div style="margin-top:1rem; padding-top:1rem; border-top:1px dashed var(--grey-2);">
                    <div class="info-grid" style="grid-template-columns:1fr 1fr 1fr;">
                        <div class="info-item">
                            <span class="info-label">الربح / الخسارة</span>
                            <span class="info-value money {{ $profit >= 0 ? 'profit' : 'loss' }}">
                                {{ $profitSign }}{{ $profit }}
                                <small style="font-size:0.72rem;font-weight:500;">ج.م</small>
                            </span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">تاريخ الإنشاء</span>
                            <span class="info-value">{{ $purchaseInvoice->created_at?->format('d/m/Y') ?? '—' }}</span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">آخر تحديث</span>
                            <span class="info-value">{{ $purchaseInvoice->updated_at?->format('d/m/Y') ?? '—' }}</span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- ── FILE / ATTACHMENT SECTION ── --}}
            <div class="file-section">
                @php
                    $rawPath  = $purchaseInvoice->getRawOriginal('invoice_image');
                    $ext      = $rawPath ? strtolower(pathinfo($rawPath, PATHINFO_EXTENSION)) : null;
                    $isPdf    = $ext === 'pdf';
                    $isImage  = in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp', 'bmp']);
                    $fileUrl  = $rawPath ? asset('images/' . $rawPath) : null;
                    $fileName = $rawPath ? basename($rawPath) : null;
                @endphp

                <div class="file-section-title">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M21.44 11.05l-9.19 9.19a6 6 0 01-8.49-8.49l9.19-9.19a4 4 0 015.66 5.66l-9.2 9.19a2 2 0 01-2.83-2.83l8.49-8.48"/>
                    </svg>
                    المستند المرفق
                </div>

                {{-- ────────── NO FILE ────────── --}}
                @if (!$rawPath)
                    <div class="no-file">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.3"><path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/><polyline points="14,2 14,8 20,8"/></svg>
                        <p>لا يوجد مستند مرفق بهذه الفاتورة</p>
                    </div>

                {{-- ────────── IMAGE ────────── --}}
                @elseif ($isImage)
                    <div class="image-preview-wrap">
                        <img
                            src="{{ $fileUrl }}"
                            alt="فاتورة {{ $purchaseInvoice->invoice_number }}"
                            id="invoiceImage"
                            title="انقر للتكبير"
                        >
                        <div class="image-toolbar">
                            <span class="file-meta">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21,15 16,10 5,21"/></svg>
                                {{ $fileName }}
                                &nbsp;·&nbsp;
                                {{ strtoupper($ext) }}
                            </span>
                            <div style="display:flex;gap:0.5rem;flex-wrap:wrap;">
                                <button type="button" class="btn btn-outline" id="zoomBtn" style="padding:0.4rem 0.8rem;font-size:0.78rem;">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width:13px;height:13px;"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/><line x1="11" y1="8" x2="11" y2="14"/><line x1="8" y1="11" x2="14" y2="11"/></svg>
                                    تكبير
                                </button>
                                <a href="{{ $fileUrl }}" download class="btn btn-primary" style="padding:0.4rem 0.8rem;font-size:0.78rem;">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width:13px;height:13px;"><path d="M21 15v4a2 2 0 01-2 2H5a2 2 0 01-2-2v-4"/><polyline points="7,10 12,15 17,10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
                                    تحميل
                                </a>
                            </div>
                        </div>
                    </div>

                {{-- ────────── PDF ────────── --}}
                @elseif ($isPdf)
                    <div class="pdf-preview-wrap">
                        {{-- Inline embed — works in Chrome, Edge, Firefox --}}
                        <embed
                            src="{{ $fileUrl }}#toolbar=1&navpanes=0&scrollbar=1&view=FitH"
                            type="application/pdf"
                            class="pdf-embed"
                            id="pdfEmbed"
                            title="فاتورة {{ $purchaseInvoice->invoice_number }}"
                        >
                        {{-- Fallback for browsers that block inline PDFs (Safari, mobile) --}}
                        <div class="pdf-fallback" id="pdfFallback">
                            <svg class="pdf-fallback-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.3"><path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/><polyline points="14,2 14,8 20,8"/><line x1="8" y1="13" x2="16" y2="13"/><line x1="8" y1="17" x2="12" y2="17"/></svg>
                            <p>لا يمكن عرض ملف PDF مباشرة في هذا المتصفح.</p>
                            <a href="{{ $fileUrl }}" target="_blank" class="btn btn-primary">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 13v6a2 2 0 01-2 2H5a2 2 0 01-2-2V8a2 2 0 012-2h6"/><polyline points="15,3 21,3 21,9"/><line x1="10" y1="14" x2="21" y2="3"/></svg>
                                فتح في تبويب جديد
                            </a>
                        </div>
                        <div class="pdf-toolbar">
                            <span class="file-meta">
                                <span class="pdf-label">
                                    <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/><polyline points="14,2 14,8 20,8"/></svg>
                                    PDF
                                </span>
                                &nbsp;{{ $fileName }}
                            </span>
                            <div style="display:flex;gap:0.5rem;flex-wrap:wrap;">
                                <a href="{{ $fileUrl }}" target="_blank" class="btn btn-outline" style="padding:0.4rem 0.8rem;font-size:0.78rem;">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width:13px;height:13px;"><path d="M18 13v6a2 2 0 01-2 2H5a2 2 0 01-2-2V8a2 2 0 012-2h6"/><polyline points="15,3 21,3 21,9"/><line x1="10" y1="14" x2="21" y2="3"/></svg>
                                    فتح
                                </a>
                                <a href="{{ $fileUrl }}" download class="btn btn-primary" style="padding:0.4rem 0.8rem;font-size:0.78rem;">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width:13px;height:13px;"><path d="M21 15v4a2 2 0 01-2 2H5a2 2 0 01-2-2v-4"/><polyline points="7,10 12,15 17,10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
                                    تحميل
                                </a>
                            </div>
                        </div>
                    </div>

                {{-- ────────── UNKNOWN TYPE ────────── --}}
                @else
                    <div class="no-file" style="border-color:var(--amber);background:var(--amber-bg);">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.3" style="color:var(--amber);opacity:0.8;"><path d="M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
                        <p style="color:var(--amber);">نوع الملف غير مدعوم للعرض المباشر ({{ strtoupper($ext) }})</p>
                        <a href="{{ $fileUrl }}" download class="btn btn-outline" style="margin-top:0.75rem;">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 01-2 2H5a2 2 0 01-2-2v-4"/><polyline points="7,10 12,15 17,10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
                            تحميل الملف
                        </a>
                    </div>
                @endif

            </div>{{-- /file-section --}}

        </div>{{-- /invoice-card --}}
    </div>{{-- /content --}}
</div>{{-- /main --}}

<script>
/* ─── Delete modal ─── */
const deleteModal   = document.getElementById('deleteModal');
const openDeleteBtn = document.getElementById('openDeleteModal');
const cancelDelete  = document.getElementById('cancelDelete');

function openModal()  { deleteModal.classList.add('active');    document.body.style.overflow = 'hidden'; }
function closeModal() { deleteModal.classList.remove('active'); document.body.style.overflow = ''; }

openDeleteBtn.addEventListener('click',  openModal);
cancelDelete.addEventListener('click',   closeModal);
deleteModal.addEventListener('click', e => { if (e.target === deleteModal) closeModal(); });
document.addEventListener('keydown',  e => { if (e.key === 'Escape') closeModal(); });

/* ─── Image lightbox ─── */
const lightbox      = document.getElementById('lightbox');
const lightboxImg   = document.getElementById('lightboxImg');
const lightboxClose = document.getElementById('lightboxClose');
const invoiceImage  = document.getElementById('invoiceImage');
const zoomBtn       = document.getElementById('zoomBtn');

function openLightbox() {
    if (!invoiceImage) return;
    lightboxImg.src = invoiceImage.src;
    lightbox.classList.add('active');
    document.body.style.overflow = 'hidden';
}
function closeLightbox() {
    lightbox.classList.remove('active');
    document.body.style.overflow = '';
}

if (invoiceImage) invoiceImage.addEventListener('click', openLightbox);
if (zoomBtn)      zoomBtn.addEventListener('click',      openLightbox);
if (lightboxClose) lightboxClose.addEventListener('click', closeLightbox);
lightbox.addEventListener('click', e => { if (e.target === lightbox) closeLightbox(); });
document.addEventListener('keydown', e => {
    if (e.key === 'Escape' && lightbox.classList.contains('active')) closeLightbox();
});

/* ─── PDF fallback detection ─── */
const pdfEmbed    = document.getElementById('pdfEmbed');
const pdfFallback = document.getElementById('pdfFallback');
if (pdfEmbed && pdfFallback) {
    // If embed height stays 0 after load, show fallback (iOS/Safari)
    setTimeout(() => {
        if (pdfEmbed.offsetHeight < 10) {
            pdfEmbed.style.display   = 'none';
            pdfFallback.style.display = 'block';
        }
    }, 1200);
}
</script>
</body>
</html>