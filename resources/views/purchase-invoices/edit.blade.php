<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تعديل فاتورة — بلاتيني ستور</title>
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
        .sidebar { width:230px; flex-shrink:0; background:var(--navy); display:flex; flex-direction:column; position:sticky; top:0; height:100vh; }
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
        .user-row { display:flex; align-items:center; gap:0.65rem; }
        .avatar { width:34px; height:34px; border-radius:50%; background:var(--sky); display:flex; align-items:center; justify-content:center; font-family:'Cairo',sans-serif; font-size:0.85rem; font-weight:700; color:#fff; flex-shrink:0; }
        .uname { font-size:0.82rem; font-weight:600; color:#fff; }
        .urole { font-size:0.68rem; color:rgba(255,255,255,0.4); margin-top:1px; }

        /* ── Main ── */
        .main { flex:1; display:flex; flex-direction:column; min-width:0; }
        .topbar { background:var(--white); border-bottom:1px solid var(--grey-2); padding:1rem 2rem; display:flex; align-items:center; justify-content:space-between; position:sticky; top:0; z-index:20; }
        .page-title h1 { font-family:'Cairo',sans-serif; font-weight:900; font-size:1.35rem; color:var(--navy); }
        .breadcrumb { display:flex; align-items:center; gap:0.5rem; font-size:0.78rem; color:var(--muted); margin-top:3px; }
        .breadcrumb a { color:var(--sky-dark); text-decoration:none; font-weight:600; }
        .breadcrumb a:hover { color:var(--navy); }

        /* Buttons */
        .btn { display:inline-flex; align-items:center; gap:0.45rem; padding:0.55rem 1.1rem; border-radius:8px; font-size:0.85rem; font-weight:600; font-family:'Tajawal',sans-serif; text-decoration:none; cursor:pointer; border:none; transition:all 0.15s; }
        .btn svg { width:15px; height:15px; }
        .btn-primary { background:linear-gradient(135deg, var(--sky), var(--sky-dark)); color:#fff; box-shadow:0 4px 14px rgba(56,182,232,0.3); }
        .btn-primary:hover { box-shadow:0 6px 20px rgba(56,182,232,0.45); transform:translateY(-1px); }
        .btn-amber { background:linear-gradient(135deg, var(--amber), #c0660f); color:#fff; box-shadow:0 4px 14px rgba(230,126,34,0.3); }
        .btn-amber:hover { box-shadow:0 6px 20px rgba(230,126,34,0.45); transform:translateY(-1px); }
        .btn-outline { background:var(--white); color:var(--muted); border:1.5px solid var(--grey-2); }
        .btn-outline:hover { border-color:var(--sky); color:var(--sky-dark); }
        .btn-danger { background:linear-gradient(135deg, var(--red), #c0392b); color:#fff; box-shadow:0 4px 14px rgba(231,76,60,0.3); }
        .btn-danger:hover { box-shadow:0 6px 20px rgba(231,76,60,0.45); transform:translateY(-1px); }

        /* Content */
        .content { padding:1.75rem 2rem 3rem; }

        /* Info banner */
        .info-banner {
            background: var(--sky-bg);
            border: 1.5px solid var(--sky-light);
            border-radius: 10px;
            padding: 0.9rem 1.1rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            margin-bottom: 1.5rem;
            font-size: 0.85rem;
            color: var(--sky-dark);
            font-weight: 500;
        }
        .info-banner svg { width: 18px; height: 18px; flex-shrink: 0; }
        .info-banner strong { color: var(--navy); }

        /* Form card */
        .form-card { background:var(--white); border:1px solid var(--grey-2); border-radius:14px; overflow:hidden; max-width:860px; animation: fadeUp 0.35s ease; }
        @keyframes fadeUp { from{opacity:0;transform:translateY(10px)} to{opacity:1;transform:translateY(0)} }
        .form-card-header { padding:1.25rem 1.5rem; border-bottom:1px solid var(--grey-2); background:var(--grey); display:flex; align-items:center; gap:0.75rem; }
        .form-card-header .icon { width:38px; height:38px; border-radius:9px; background:var(--amber-bg); color:var(--amber); display:flex; align-items:center; justify-content:center; flex-shrink:0; }
        .form-card-header .icon svg { width:18px; height:18px; }
        .form-card-header .htitle { font-family:'Cairo',sans-serif; font-weight:700; font-size:1rem; color:var(--navy); }
        .form-card-header .hsub { font-size:0.75rem; color:var(--muted); margin-top:1px; }

        .form-body { padding:1.75rem 1.5rem; }
        .form-grid { display:grid; grid-template-columns:1fr 1fr; gap:1.25rem; }
        .form-grid .full { grid-column:1 / -1; }
        .field { display:flex; flex-direction:column; gap:0.4rem; }
        .field label { font-size:0.82rem; font-weight:700; color:var(--text); display:flex; align-items:center; gap:0.3rem; }
        .field label .req { color:var(--red); font-size:0.9rem; }
        .field input, .field select, .field textarea {
            background:var(--grey); border:1.5px solid var(--grey-2);
            border-radius:8px; padding:0.8rem 0.9rem;
            color:var(--text); font-family:'Tajawal',sans-serif;
            font-size:0.9rem; font-weight:400; outline:none;
            transition:border-color 0.2s, box-shadow 0.2s, background 0.2s;
            direction:rtl; width:100%;
        }
        .field input:focus, .field select:focus, .field textarea:focus { border-color:var(--sky); background:var(--white); box-shadow:0 0 0 3px rgba(56,182,232,0.12); }
        .field input.is-invalid, .field select.is-invalid { border-color:var(--red); box-shadow:0 0 0 3px rgba(231,76,60,0.1); }
        .field .error-msg { font-size:0.75rem; color:var(--red); font-weight:500; }

        /* Status */
        .status-group { display:grid; grid-template-columns:repeat(3,1fr); gap:0.65rem; }
        .status-option { position:relative; }
        .status-option input[type="radio"] { position:absolute; opacity:0; width:0; height:0; }
        .status-option label { display:flex; flex-direction:column; align-items:center; gap:0.4rem; padding:0.9rem 0.5rem; border-radius:10px; border:2px solid var(--grey-2); background:var(--grey); cursor:pointer; transition:all 0.2s; font-size:0.82rem; font-weight:600; color:var(--muted); }
        .status-option label .dot { width:10px; height:10px; border-radius:50%; }
        .status-option input[value="paid"] ~ label .dot { background:var(--green); }
        .status-option input[value="unpaid"] ~ label .dot { background:var(--red); }
        .status-option input[value="partial"] ~ label .dot { background:var(--amber); }
        .status-option input[value="paid"]:checked ~ label { border-color:var(--green); background:var(--green-bg); color:var(--green); }
        .status-option input[value="unpaid"]:checked ~ label { border-color:var(--red); background:var(--red-bg); color:var(--red); }
        .status-option input[value="partial"]:checked ~ label { border-color:var(--amber); background:var(--amber-bg); color:var(--amber); }

        /* Current image */
        .current-image-box { border: 1.5px solid var(--grey-2); border-radius: 10px; overflow: hidden; background: var(--grey); }
        .current-image-box .img-header { padding: 0.65rem 0.9rem; font-size: 0.78rem; font-weight: 700; color: var(--muted); border-bottom: 1px solid var(--grey-2); display: flex; align-items: center; gap: 0.4rem; }
        .current-image-box .img-header svg { width: 14px; height: 14px; }
        .current-image-box img { display: block; width: 100%; max-height: 200px; object-fit: contain; padding: 0.75rem; background: #fff; }
        .current-image-box .no-image { padding: 2rem; text-align: center; color: var(--muted); font-size: 0.82rem; }

        /* File upload */
        .file-upload-area { border:2px dashed var(--grey-3); border-radius:10px; padding:1.5rem 1.5rem; text-align:center; cursor:pointer; transition:all 0.2s; position:relative; background:var(--grey); }
        .file-upload-area:hover, .file-upload-area.drag-over { border-color:var(--sky); background:var(--sky-bg); }
        .file-upload-area input[type="file"] { position:absolute; inset:0; opacity:0; cursor:pointer; width:100%; height:100%; }
        .upload-icon { width:36px; height:36px; color:var(--grey-3); margin:0 auto 0.6rem; }
        .upload-text { font-size:0.85rem; color:var(--muted); font-weight:500; }
        .upload-text span { color:var(--sky-dark); font-weight:700; }
        .upload-hint { font-size:0.72rem; color:var(--muted); margin-top:0.25rem; }
        #preview-wrap { display:none; }
        #preview-wrap img { max-height:140px; border-radius:8px; border:2px solid var(--grey-2); margin:0 auto; display:block; }
        .preview-name { font-size:0.75rem; color:var(--muted); text-align:center; margin-top:0.4rem; }
        .remove-preview { display:block; margin:0.4rem auto 0; font-size:0.75rem; color:var(--red); cursor:pointer; background:none; border:none; font-family:'Tajawal',sans-serif; font-weight:600; }

        /* Alert */
        .alert { display:flex; align-items:flex-start; gap:0.65rem; padding:0.9rem 1rem; border-radius:10px; margin-bottom:1.5rem; font-size:0.85rem; font-weight:500; }
        .alert svg { width:18px; height:18px; flex-shrink:0; margin-top:1px; }
        .alert.error { background:var(--red-bg); border:1.5px solid #fcc; color:var(--red); }
        .alert ul { margin:0; padding:0; list-style:none; }
        .alert ul li::before { content:'• '; }

        /* Form footer */
        .form-footer { padding:1.25rem 1.5rem; border-top:1px solid var(--grey-2); background:var(--grey); display:flex; justify-content:space-between; align-items:center; gap:0.75rem; }
        .form-footer-right { display:flex; gap:0.75rem; }

        /* ══════════════════════════════════
           DELETE CONFIRMATION MODAL
           ══════════════════════════════════ */
        .modal-overlay {
            position: fixed;
            inset: 0;
            background: rgba(10, 20, 50, 0.55);
            backdrop-filter: blur(4px);
            z-index: 1000;
            display: flex;
            align-items: center;
            justify-content: center;
            opacity: 0;
            visibility: hidden;
            transition: opacity 0.25s ease, visibility 0.25s ease;
        }
        .modal-overlay.active {
            opacity: 1;
            visibility: visible;
        }
        .modal {
            background: var(--white);
            border-radius: 18px;
            padding: 0;
            max-width: 420px;
            width: calc(100% - 2rem);
            box-shadow: 0 20px 60px rgba(0,0,0,0.18);
            transform: scale(0.92) translateY(16px);
            transition: transform 0.25s ease;
            overflow: hidden;
        }
        .modal-overlay.active .modal {
            transform: scale(1) translateY(0);
        }
        .modal-header {
            padding: 1.5rem 1.5rem 1rem;
            display: flex;
            align-items: center;
            gap: 0.9rem;
        }
        .modal-icon {
            width: 46px;
            height: 46px;
            border-radius: 12px;
            background: var(--red-bg);
            color: var(--red);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        .modal-icon svg { width: 22px; height: 22px; }
        .modal-title {
            font-family: 'Cairo', sans-serif;
            font-weight: 800;
            font-size: 1.05rem;
            color: var(--navy);
        }
        .modal-subtitle {
            font-size: 0.75rem;
            color: var(--muted);
            margin-top: 2px;
        }
        .modal-body {
            padding: 0 1.5rem 1.25rem;
        }
        .modal-body p {
            font-size: 0.88rem;
            color: var(--text);
            line-height: 1.7;
        }
        .modal-invoice-chip {
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            background: var(--grey);
            border: 1.5px solid var(--grey-2);
            border-radius: 8px;
            padding: 0.45rem 0.8rem;
            font-size: 0.82rem;
            font-weight: 700;
            color: var(--navy);
            margin-top: 0.75rem;
        }
        .modal-warning {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            background: #fff8f0;
            border: 1.5px solid #fde8cc;
            border-radius: 8px;
            padding: 0.65rem 0.85rem;
            margin-top: 0.9rem;
            font-size: 0.8rem;
            color: var(--amber);
            font-weight: 600;
        }
        .modal-warning svg { width: 15px; height: 15px; flex-shrink: 0; }
        .modal-footer {
            padding: 1rem 1.5rem 1.5rem;
            display: flex;
            gap: 0.7rem;
            justify-content: flex-end;
        }

        @media (max-width: 700px) {
            .form-grid { grid-template-columns:1fr; }
            .sidebar { display:none; }
            .content { padding:1rem; }
        }
    </style>
</head>
<body>

<!-- ══════════════════════════════════
     DELETE CONFIRMATION MODAL
     (standalone — NOT inside any form)
     ══════════════════════════════════ -->
<div class="modal-overlay" id="deleteModal" role="dialog" aria-modal="true" aria-labelledby="modalTitle">
    <div class="modal">
        <div class="modal-header">
            <div class="modal-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <polyline points="3,6 5,6 21,6"/>
                    <path d="M19 6l-1 14a2 2 0 01-2 2H8a2 2 0 01-2-2L5 6"/>
                    <path d="M10 11v6M14 11v6"/>
                    <path d="M9 6V4h6v2"/>
                </svg>
            </div>
            <div>
                <div class="modal-title" id="modalTitle">تأكيد حذف الفاتورة</div>
                <div class="modal-subtitle">هذا الإجراء لا يمكن التراجع عنه</div>
            </div>
        </div>

        <div class="modal-body">
            <p>هل أنت متأكد من رغبتك في حذف هذه الفاتورة؟ سيتم إزالة جميع البيانات المرتبطة بها بشكل نهائي.</p>
            <div class="modal-invoice-chip">
                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                    <path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/>
                    <polyline points="14,2 14,8 20,8"/>
                </svg>
                فاتورة رقم: <span id="modalInvoiceNum">#{{ $purchaseInvoice->invoice_number ?? 'INV-2025-001' }}</span>
            </div>
            <div class="modal-warning">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/>
                    <line x1="12" y1="9" x2="12" y2="13"/>
                    <line x1="12" y1="17" x2="12.01" y2="17"/>
                </svg>
                لا يمكن استعادة الفاتورة بعد الحذف
            </div>
        </div>

        <div class="modal-footer">
            <button type="button" class="btn btn-outline" id="cancelDelete">
                إلغاء
            </button>
            <!-- This is the ONLY delete form — standalone, outside the update form -->
            <form id="deleteForm" action="{{ route('purchase-invoices.destroy', $purchaseInvoice) }}" method="POST" style="margin:0;">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <polyline points="3,6 5,6 21,6"/>
                        <path d="M19 6l-1 14a2 2 0 01-2 2H8a2 2 0 01-2-2L5 6"/>
                        <path d="M10 11v6M14 11v6"/>
                        <path d="M9 6V4h6v2"/>
                    </svg>
                    نعم، احذف الفاتورة
                </button>
            </form>
        </div>
    </div>
</div>


<!-- Sidebar -->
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
        <div class="user-row">
            <div class="avatar">م</div>
            <div>
                <div class="uname">مدير النظام</div>
                <div class="urole">مدير</div>
            </div>
        </div>
    </div>
</aside>

<!-- Main -->
<div class="main">
    <!-- Topbar -->
    <div class="topbar">
        <div class="page-title">
            <h1>تعديل الفاتورة</h1>
            <div class="breadcrumb">
                <a href="{{ route('purchase-invoices.index') }}">فواتير المشتريات</a>
                <span>›</span>
                <span>تعديل #{{ $purchaseInvoice->invoice_number }}</span>
            </div>
        </div>
        <a href="{{ route('purchase-invoices.index') }}" class="btn btn-outline">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M19 12H5M12 19l-7-7 7-7"/></svg>
            رجوع
        </a>
    </div>

    <div class="content">

        <!-- Info banner -->
        <div class="info-banner">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
            <span>أنت تعدّل الفاتورة رقم <strong>#{{ $purchaseInvoice->invoice_number }}</strong> — اترك حقل الصورة فارغاً إذا لا تريد تغييرها.</span>
        </div>

        @if ($errors->any())
        <div class="alert error">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <!-- UPDATE FORM — no nested forms inside -->
        <div class="form-card">
            <div class="form-card-header">
                <div class="icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 4H4a2 2 0 00-2 2v14a2 2 0 002 2h14a2 2 0 002-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                </div>
                <div>
                    <div class="htitle">تعديل بيانات الفاتورة</div>
                    <div class="hsub">عدّل البيانات التي تريد تغييرها فقط</div>
                </div>
            </div>

            <form id="updateForm" action="{{ route('purchase-invoices.update', $purchaseInvoice) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="form-body">
                    <div class="form-grid">

                        <!-- Supplier Name -->
                        <div class="field">
                            <label>اسم المورد <span class="req">*</span></label>
                            <input
                                type="text"
                                name="supplier_name"
                                value="{{ old('supplier_name', $purchaseInvoice->supplier_name) }}"
                                placeholder="أدخل اسم المورد"
                                class="{{ $errors->has('supplier_name') ? 'is-invalid' : '' }}"
                            >
                            @error('supplier_name')
                                <span class="error-msg">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Invoice Number -->
                        <div class="field">
                            <label>رقم الفاتورة <span class="req">*</span></label>
                            <input
                                type="text"
                                name="invoice_number"
                                disabled
                                value="{{ old('invoice_number', $purchaseInvoice->invoice_number) }}"
                                placeholder="مثال: INV-2025-001"
                                class="{{ $errors->has('invoice_number') ? 'is-invalid' : '' }}"
                            >
                            @error('invoice_number')
                                <span class="error-msg">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Invoice Amount -->
                        <div class="field">
                            <label>مبلغ الفاتورة (جنيه مصري) <span class="req">*</span></label>
                            <input
                                type="number"
                                name="invoice_amount"
                                value="{{ old('invoice_amount', $purchaseInvoice->getRawOriginal('invoice_amount')) }}"
                                placeholder="0.00"
                                step="0.01"
                                min="0"
                                class="{{ $errors->has('invoice_amount') ? 'is-invalid' : '' }}"
                            >
                            @error('invoice_amount')
                                <span class="error-msg">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Invoice Cost -->
                        <div class="field">
                            <label>التكلفة الفعلية (جنيه مصري) <span class="req">*</span></label>
                            <input
                                type="number"
                                name="invoice_cost"
                                value="{{ old('invoice_cost', $purchaseInvoice->getRawOriginal('invoice_cost')) }}"
                                placeholder="0.00"
                                step="0.01"
                                min="0"
                                class="{{ $errors->has('invoice_cost') ? 'is-invalid' : '' }}"
                            >
                            @error('invoice_cost')
                                <span class="error-msg">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Invoice Status -->
                        <div class="field full">
                            <label>حالة الفاتورة <span class="req">*</span></label>
                            @php $currentStatus = old('invoice_status', $purchaseInvoice->getRawOriginal('invoice_status')); @endphp
                            <div class="status-group">
                                <div class="status-option">
                                    <input type="radio" name="invoice_status" id="paid" value="paid" {{ $currentStatus === 'paid' ? 'checked' : '' }}>
                                    <label for="paid"><span class="dot"></span> مدفوعة</label>
                                </div>
                                <div class="status-option">
                                    <input type="radio" name="invoice_status" id="unpaid" value="unpaid" {{ $currentStatus === 'unpaid' ? 'checked' : '' }}>
                                    <label for="unpaid"><span class="dot"></span> غير مدفوعة</label>
                                </div>
                                <div class="status-option">
                                    <input type="radio" name="invoice_status" id="partial" value="partial" {{ $currentStatus === 'partial' ? 'checked' : '' }}>
                                    <label for="partial"><span class="dot"></span> مدفوعة جزئياً</label>
                                </div>
                            </div>
                            @error('invoice_status')
                                <span class="error-msg">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Current Image -->
                        <div class="field">
                            <label>الصورة الحالية</label>
                            <div class="current-image-box">
                                <div class="img-header">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21,15 16,10 5,21"/></svg>
                                    صورة الفاتورة المحفوظة
                                </div>
                                @if($purchaseInvoice->getRawOriginal('invoice_image'))
                                    <img src="{{ asset('images/' . $purchaseInvoice->getRawOriginal('invoice_image')) }}" alt="صورة الفاتورة">
                                @else
                                    <div class="no-image">لا توجد صورة محفوظة</div>
                                @endif
                            </div>
                        </div>

                        <!-- New Image Upload -->
                        <div class="field">
                            <label>تغيير الصورة <span style="color:var(--muted);font-weight:400;font-size:0.75rem;">(اختياري)</span></label>
                            <div class="file-upload-area" id="upload-area">
                                <input type="file" name="invoice_image" id="invoice_image" accept="image/jpeg,image/png,image/webp,application/pdf">
                                <div id="upload-placeholder">
                                    <svg class="upload-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                                        <path d="M21 15v4a2 2 0 01-2 2H5a2 2 0 01-2-2v-4"/>
                                        <polyline points="17 8 12 3 7 8"/>
                                        <line x1="12" y1="3" x2="12" y2="15"/>
                                    </svg>
                                    <div class="upload-text">اختر صورة جديدة أو <span>اسحبها هنا</span></div>
                                    <div class="upload-hint">JPG, PNG, WEBP, PDF — حجم أقصى 2 ميغابايت</div>
                                </div>
                                <div id="preview-wrap">
                                    <img id="preview-img" src="#" alt="معاينة">
                                    <div class="preview-name" id="preview-name"></div>
                                    <button type="button" class="remove-preview" id="remove-btn">✕ إزالة الصورة الجديدة</button>
                                </div>
                            </div>
                            @error('invoice_image')
                                <span class="error-msg">{{ $message }}</span>
                            @enderror
                        </div>

                    </div>
                </div>

                <!-- Form footer — delete button triggers modal ONLY, does NOT submit this form -->
                <div class="form-footer">
                    <button
                        type="button"
                        id="openDeleteModal"
                        class="btn"
                        style="background:var(--red-bg);color:var(--red);border:1.5px solid #fcc;"
                    >
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <polyline points="3,6 5,6 21,6"/>
                            <path d="M19 6l-1 14a2 2 0 01-2 2H8a2 2 0 01-2-2L5 6"/>
                            <path d="M10 11v6M14 11v6"/>
                            <path d="M9 6V4h6v2"/>
                        </svg>
                        حذف الفاتورة
                    </button>

                    <div class="form-footer-right">
                        <a href="{{ route('purchase-invoices.index') }}" class="btn btn-outline">إلغاء</a>
                        <button type="submit" class="btn btn-amber">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20,6 9,17 4,12"/></svg>
                            حفظ التعديلات
                        </button>
                    </div>
                </div>

            </form><!-- /updateForm — delete form is NOT inside here -->
        </div>

    </div>
</div>

<script>
    /* ─── Image preview ─── */
    const input       = document.getElementById('invoice_image');
    const area        = document.getElementById('upload-area');
    const placeholder = document.getElementById('upload-placeholder');
    const previewWrap = document.getElementById('preview-wrap');
    const previewImg  = document.getElementById('preview-img');
    const previewName = document.getElementById('preview-name');
    const removeBtn   = document.getElementById('remove-btn');

    function showPreview(file) {
        if (!file || !file.type.startsWith('image/')) return;
        const reader = new FileReader();
        reader.onload = e => {
            previewImg.src = e.target.result;
            previewName.textContent = file.name;
            placeholder.style.display = 'none';
            previewWrap.style.display = 'block';
        };
        reader.readAsDataURL(file);
    }

    input.addEventListener('change', () => { if (input.files[0]) showPreview(input.files[0]); });

    removeBtn.addEventListener('click', () => {
        input.value = '';
        previewImg.src = '#';
        previewWrap.style.display = 'none';
        placeholder.style.display = 'block';
    });

    area.addEventListener('dragover',  e => { e.preventDefault(); area.classList.add('drag-over'); });
    area.addEventListener('dragleave', ()  => area.classList.remove('drag-over'));
    area.addEventListener('drop', e => {
        e.preventDefault();
        area.classList.remove('drag-over');
        const file = e.dataTransfer.files[0];
        if (file) {
            const dt = new DataTransfer();
            dt.items.add(file);
            input.files = dt.files;
            showPreview(file);
        }
    });

    /* ─── Delete modal ─── */
    const modal           = document.getElementById('deleteModal');
    const openDeleteBtn   = document.getElementById('openDeleteModal');
    const cancelDeleteBtn = document.getElementById('cancelDelete');

    function openModal()  { modal.classList.add('active');    document.body.style.overflow = 'hidden'; }
    function closeModal() { modal.classList.remove('active'); document.body.style.overflow = '';       }

    openDeleteBtn.addEventListener('click',  openModal);
    cancelDeleteBtn.addEventListener('click', closeModal);

    /* Close on backdrop click */
    modal.addEventListener('click', e => { if (e.target === modal) closeModal(); });

    /* Close on Escape key */
    document.addEventListener('keydown', e => { if (e.key === 'Escape' && modal.classList.contains('active')) closeModal(); });
</script>

</body>
</html>