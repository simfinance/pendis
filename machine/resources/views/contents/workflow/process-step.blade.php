@extends('layouts.main')

@section('header')
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">

    <style>
        /* ==========================================================
           Detail Tahapan Alur - smart hi-tech light theme
           ========================================================== */
        .tg
        {
            --tg-canvas: #ecf5f3;
            --tg-ink: #06241c;
            --tg-text: #12372d;
            --tg-mute: #5a7a6e;
            --tg-line: rgba(0, 107, 60, .14);
            --tg-line-strong: rgba(0, 107, 60, .30);
            --tg-field: #f5faf8;
            --tg-emerald: #059669;
            --tg-emerald-deep: #047857;
            --tg-teal: #0e7490;
            --tg-cyan: #06b6d4;
            --tg-mint: #34d399;
            --tg-danger: #b91c1c;
            --tg-radius: 12px;
            --tg-mono: 'JetBrains Mono', ui-monospace, monospace;
            font-family: 'Space Grotesk', system-ui, sans-serif;
            font-size: .82rem;
            color: var(--tg-text);
            -webkit-font-smoothing: antialiased;
        }

        .content-wrapper.tg
        {
            background-color: var(--tg-canvas) !important;
            background-image:
                radial-gradient(820px 380px at 92% -6%, rgba(6, 182, 212, .20), transparent 62%),
                radial-gradient(700px 360px at 0% 8%, rgba(52, 211, 153, .20), transparent 62%),
                linear-gradient(rgba(14, 116, 144, .07) 1px, transparent 1px),
                linear-gradient(90deg, rgba(14, 116, 144, .07) 1px, transparent 1px) !important;
            background-size: auto, auto, 28px 28px, 28px 28px !important;
        }

        /* ---------- Tombol kembali ---------- */
        .content-wrapper.tg a.btn.tg-back,
        .content-wrapper.tg a.btn.tg-back:link,
        .content-wrapper.tg a.btn.tg-back:visited,
        .content-wrapper.tg a.btn.tg-back:hover,
        .content-wrapper.tg a.btn.tg-back:focus
        {
            padding: 7px 14px;
            color: #fff !important;
            background: linear-gradient(135deg, #047857, #0e7490) !important;
            border: 0 !important;
            border-radius: 9px;
            box-shadow: 0 10px 20px -12px rgba(4, 120, 87, .9);
            font-family: inherit;
            font-size: .76rem;
            font-weight: 600;
        }

        .content-wrapper.tg a.btn.tg-back i
        {
            color: #fff !important;
        }

        .content-wrapper.tg a.btn.tg-back:hover
        {
            transform: translateY(-1px);
            box-shadow: 0 12px 22px -10px rgba(14, 116, 144, .9);
        }

        /* ---------- Panel utama (hero) ---------- */
        .tg-hero
        {
            position: relative;
            overflow: hidden;
            margin-bottom: 14px;
            padding: 18px 20px;
            background: linear-gradient(120deg, #fff 0%, #effcf7 55%, #e8f9fd 100%);
            border: 1px solid rgba(6, 182, 212, .35);
            border-radius: 16px;
            box-shadow: 0 0 0 4px rgba(6, 182, 212, .07), 0 22px 44px -30px rgba(6, 36, 28, .55);
        }

        .tg-hero::before
        {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 35%;
            height: 2px;
            background: linear-gradient(90deg, transparent, var(--tg-cyan), var(--tg-mint), transparent);
            animation: tg-scan 3.5s linear infinite;
        }

        @keyframes tg-scan
        {
            from
            {
                transform: translateX(-100%);
            }

            to
            {
                transform: translateX(300%);
            }
        }

        .tg-crumb
        {
            color: var(--tg-teal);
            font-family: var(--tg-mono);
            font-size: .68rem;
        }

        .tg .page-heading
        {
            margin: 3px 0 0;
            color: var(--tg-ink) !important;
            font-size: 1.22rem;
            font-weight: 600;
            letter-spacing: -.01em;
        }

        .tg-live
        {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            margin-top: 8px;
            padding: 4px 11px;
            color: #92400e;
            background: #fffbeb;
            border: 1px solid #fcd34d;
            border-radius: 999px;
            font-size: .72rem;
            font-weight: 600;
        }

        .tg-dot
        {
            width: 7px;
            height: 7px;
            background: #f59e0b;
            border-radius: 50%;
            animation: tg-pulse 1.6s ease-out infinite;
        }

        @keyframes tg-pulse
        {
            from
            {
                box-shadow: 0 0 0 0 rgba(245, 158, 11, .55);
            }

            to
            {
                box-shadow: 0 0 0 8px rgba(245, 158, 11, 0);
            }
        }

        /* ---------- Alur proses ---------- */
        .tg-flow
        {
            display: flex;
            margin: 16px 0 0;
            padding: 0;
            list-style: none;
        }

        .tg-flow li
        {
            position: relative;
            flex: 1;
            padding: 0 6px;
            text-align: center;
        }

        .tg-flow li::after
        {
            content: '';
            position: absolute;
            top: 15px;
            left: calc(50% + 22px);
            width: calc(100% - 44px);
            height: 2px;
            background: var(--tg-line-strong);
        }

        .tg-flow li.is-done::after
        {
            background: linear-gradient(90deg, var(--tg-emerald), var(--tg-cyan));
        }

        .tg-flow li:last-child::after
        {
            display: none;
        }

        .tg-node
        {
            display: grid;
            place-items: center;
            width: 32px;
            height: 32px;
            margin: 0 auto 6px;
            color: var(--tg-mute);
            background: #fff;
            border: 1px solid var(--tg-line-strong);
            border-radius: 10px;
            font-size: .75rem;
        }

        .tg-flow li.is-done .tg-node
        {
            color: #fff;
            background: linear-gradient(135deg, var(--tg-emerald), var(--tg-teal));
            border: 0;
        }

        .tg-flow li.is-active .tg-node
        {
            color: var(--tg-teal);
            border: 2px solid var(--tg-cyan);
            box-shadow: 0 0 0 5px rgba(6, 182, 212, .16), 0 0 18px rgba(6, 182, 212, .45);
        }

        .tg-flow-label
        {
            color: var(--tg-ink);
            font-size: .72rem;
            font-weight: 600;
            overflow-wrap: anywhere;
        }

        /* ---------- Ringkasan ---------- */
        .tg-stat
        {
            position: relative;
            display: flex;
            align-items: center;
            gap: 12px;
            height: 100%;
            padding: 12px 15px;
            background: rgba(255, 255, 255, .92);
            border: 1px solid var(--tg-line);
            border-radius: var(--tg-radius);
            box-shadow: 0 14px 30px -24px rgba(6, 36, 28, .45);
            transition: transform .18s, border-color .18s, box-shadow .18s;
        }

        .tg-stat:hover
        {
            transform: translateY(-2px);
            border-color: var(--tg-cyan);
            box-shadow: 0 0 0 3px rgba(6, 182, 212, .12), 0 18px 30px -22px rgba(6, 36, 28, .5);
        }

        .tg-stat-icon
        {
            flex: none;
            display: grid;
            place-items: center;
            width: 36px;
            height: 36px;
            color: var(--tg-teal);
            background: linear-gradient(135deg, rgba(52, 211, 153, .18), rgba(6, 182, 212, .18));
            border: 1px solid rgba(6, 182, 212, .35);
            border-radius: 10px;
        }

        .tg-stat-body
        {
            flex: 1;
            min-width: 0;
        }

        .tg-stat-label,
        .tg-label
        {
            display: block;
            color: var(--tg-mute);
            font-family: var(--tg-mono);
            font-size: .66rem;
        }

        .tg-stat-value
        {
            color: var(--tg-ink);
            font-size: .86rem;
            font-weight: 600;
            overflow-wrap: anywhere;
        }

        .tg-stat-value.is-code
        {
            font-family: var(--tg-mono);
            font-size: .78rem;
        }

        .tg-copy
        {
            flex: none;
            width: 30px;
            height: 30px;
            padding: 0;
            color: var(--tg-teal);
            background: #fff;
            border: 1px solid var(--tg-line-strong);
            border-radius: 8px;
        }

        /* ---------- Kartu ---------- */
        .tg .card
        {
            position: relative;
            color: var(--tg-text);
            background: rgba(255, 255, 255, .96) !important;
            border: 1px solid var(--tg-line) !important;
            border-radius: var(--tg-radius);
            box-shadow: 0 18px 40px -26px rgba(6, 36, 28, .35);
        }

        .tg .card::before,
        .tg .card::after
        {
            content: '';
            position: absolute;
            z-index: 2;
            width: 18px;
            height: 18px;
            border: 2px solid var(--tg-cyan);
            pointer-events: none;
        }

        .tg .card::before
        {
            top: -1px;
            left: -1px;
            border-right: 0;
            border-bottom: 0;
            border-top-left-radius: var(--tg-radius);
        }

        .tg .card::after
        {
            right: -1px;
            bottom: -1px;
            border-top: 0;
            border-left: 0;
            border-bottom-right-radius: var(--tg-radius);
        }

        .tg .card-header
        {
            padding: 12px 18px;
            background: linear-gradient(90deg, rgba(52, 211, 153, .12), rgba(6, 182, 212, .06), #fff) !important;
            border-bottom: 1px solid var(--tg-line);
            border-radius: var(--tg-radius) var(--tg-radius) 0 0;
        }

        .tg .card-header::before,
        .tg .card-header::after
        {
            display: none !important;
        }

        .tg .card-title
        {
            float: none;
            display: flex;
            align-items: center;
            gap: 9px;
            margin: 0;
            color: var(--tg-ink);
            font-size: .88rem;
            font-weight: 600;
        }

        .tg .card-title i
        {
            color: var(--tg-teal);
        }

        .tg .card-body
        {
            padding: 16px 18px;
        }

        /* ---------- Detail ---------- */
        .tg-title
        {
            margin: 2px 0 14px;
            color: var(--tg-ink);
            font-size: 1rem;
            font-weight: 600;
            overflow-wrap: anywhere;
        }

        .tg-field
        {
            height: calc(100% - 12px);
            margin-bottom: 12px;
            padding: 9px 12px;
            background: var(--tg-field);
            border: 1px solid var(--tg-line);
            border-radius: 9px;
        }

        .tg-field p
        {
            margin: 2px 0 0;
            color: var(--tg-ink);
            font-weight: 500;
            overflow-wrap: anywhere;
        }

        .tg .tg-desc
        {
            margin-top: 3px;
            background: var(--tg-field);
            border: 1px solid var(--tg-line) !important;
            border-left: 3px solid var(--tg-cyan) !important;
            line-height: 1.7;
            overflow-wrap: anywhere;
        }

        .tg-docs
        {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-top: 5px;
        }

        .tg .tg-docs .btn
        {
            padding: 6px 13px;
            color: var(--tg-emerald-deep);
            background: #fff;
            border: 1px solid var(--tg-line-strong);
            border-radius: 9px;
            font-family: inherit;
            font-size: .75rem;
            font-weight: 600;
        }

        .tg .tg-docs .btn:hover
        {
            color: var(--tg-teal);
            border-color: var(--tg-cyan);
            box-shadow: 0 0 0 3px rgba(6, 182, 212, .14);
        }

        /* ---------- Pemeriksaan otomatis ---------- */
        .tg-check
        {
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .tg-ring
        {
            flex: none;
            display: grid;
            place-items: center;
            width: 82px;
            height: 82px;
            border-radius: 50%;
            background: conic-gradient(var(--tg-emerald) calc(var(--wf-score) * 1%), #dcebe6 0);
        }

        .tg-ring span
        {
            display: grid;
            place-items: center;
            width: 66px;
            height: 66px;
            color: var(--tg-ink);
            background: #fff;
            border-radius: 50%;
            font-family: var(--tg-mono);
            font-size: .9rem;
            font-weight: 500;
        }

        .tg-check-list
        {
            flex: 1;
            margin: 0;
            padding: 0;
            list-style: none;
            font-size: .73rem;
        }

        .tg-check-list li
        {
            display: flex;
            align-items: center;
            gap: 7px;
            padding: 1px 0;
        }

        .tg-check-list .is-ok i
        {
            color: var(--tg-emerald);
        }

        .tg-check-list .is-miss
        {
            color: #b45309;
            font-weight: 600;
        }

        .tg-hint
        {
            margin-top: 10px;
            color: var(--tg-mute);
            font-size: .68rem;
        }

        /* ---------- Panel keputusan ---------- */
        .tg-sticky
        {
            position: -webkit-sticky;
            position: sticky;
            top: 72px;
        }

        .tg label
        {
            color: var(--tg-ink);
            font-size: .76rem;
            font-weight: 600;
        }

        .tg-templates
        {
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
            margin-bottom: 8px;
        }

        .tg-templates button
        {
            padding: 3px 10px;
            color: var(--tg-teal);
            background: rgba(6, 182, 212, .08);
            border: 1px solid rgba(6, 182, 212, .35);
            border-radius: 999px;
            font-family: inherit;
            font-size: .68rem;
            font-weight: 600;
        }

        .tg-templates button:hover
        {
            background: rgba(6, 182, 212, .18);
        }

        .tg textarea.form-control
        {
            resize: vertical;
            color: var(--tg-ink);
            background: var(--tg-field);
            border: 1px solid var(--tg-line-strong);
            border-radius: 9px;
            font-family: inherit;
            font-size: .8rem;
        }

        .tg textarea.form-control:focus
        {
            background: #fff;
            border-color: var(--tg-cyan);
            box-shadow: 0 0 0 3px rgba(6, 182, 212, .18), 0 0 18px rgba(6, 182, 212, .25);
        }

        .tg-counter
        {
            display: flex;
            justify-content: space-between;
            margin-top: 4px;
            color: var(--tg-mute);
            font-family: var(--tg-mono);
            font-size: .65rem;
        }

        .tg-actions .btn
        {
            display: block;
            width: 100%;
            padding: 9px 12px;
            border-radius: 9px;
            font-family: inherit;
            font-size: .79rem;
            font-weight: 600;
            transition: transform .15s, box-shadow .2s;
        }

        .tg-actions .btn + .btn
        {
            margin-top: 8px;
        }

        .tg .tg-actions .btn-success
        {
            color: #fff;
            background: linear-gradient(135deg, var(--tg-emerald-deep), var(--tg-teal));
            border: 0;
            box-shadow: 0 10px 20px -10px rgba(14, 116, 144, .9);
        }

        .tg .tg-actions .btn-danger
        {
            color: var(--tg-danger);
            background: #fff;
            border: 1px solid rgba(185, 28, 28, .35);
        }

        .tg .tg-actions .btn:not(:disabled):hover
        {
            transform: translateY(-1px);
        }

        .tg .btn:focus-visible,
        .tg-copy:focus-visible,
        .tg-templates button:focus-visible
        {
            outline: 2px solid var(--tg-teal);
            outline-offset: 2px;
        }

        /* ---------- Tabel pada riwayat ---------- */
        .tg .table
        {
            color: var(--tg-text);
            font-size: .78rem;
        }

        .tg .table thead th
        {
            color: #3d6558;
            background: #e5f4ef;
            border: 0;
            border-bottom: 1px solid var(--tg-line-strong);
            font-family: var(--tg-mono);
            font-size: .68rem;
            font-weight: 500;
        }

        .tg .table tbody td
        {
            vertical-align: middle;
            border-color: var(--tg-line);
        }

        .tg .table tbody tr:hover td
        {
            background: rgba(6, 182, 212, .06);
        }

        @media (max-width: 991.98px)
        {
            .tg-sticky
            {
                position: static;
            }
        }

        @media (max-width: 575.98px)
        {
            .tg-hero
            {
                padding: 14px;
            }

            .tg-node
            {
                width: 28px;
                height: 28px;
            }

            .tg-check
            {
                flex-direction: column;
                align-items: flex-start;
            }
        }

        @media (prefers-reduced-motion: reduce)
        {
            .tg *,
            .tg *::before,
            .tg *::after
            {
                transition: none !important;
                animation: none !important;
            }
        }
    </style>
@endsection

@section('content')
@php
    $wfChecks = [
        'Judul pengajuan' => filled($submission->judul),
        'Jenis pengajuan' => filled($submission->nama_pengajuan),
        'Divisi pemohon' => filled($submission->nama_divisi),
        'Nama pemohon' => filled($submission->nama_pemohon),
        'Email pemohon' => filter_var($submission->email_pemohon, FILTER_VALIDATE_EMAIL) !== false,
        'Deskripsi' => filled($submission->ruang_lingkup),
        'Dokumen lampiran' => filled($submission->dokumen_awal),
    ];

    $wfScore = (int) round(count(array_filter($wfChecks)) / count($wfChecks) * 100);
@endphp
<div class="content-wrapper tg">
    <div class="content-header">
        <div class="container-fluid">
            <div class="tg-hero">
                <div class="row mb-2">
                    <div class="col-sm-8">
                        <div class="tg-crumb">
                            WORKFLOW / DETAIL TAHAPAN
                        </div>
                        <h1 class="m-0 page-heading">{{ $title }}</h1>
                        <div class="tg-live">
                            <span class="tg-dot"></span>
                            Menunggu keputusan Anda
                        </div>
                    </div>

                    <div class="col-sm-4 text-sm-right">
                        <a href="{{ route('workflow.steps') }}" class="btn btn-secondary btn-sm tg-back">
                            <i class="fas fa-arrow-left mr-1"></i>
                            Kembali ke Worksheet Pengajuan
                        </a>
                    </div>
                </div>

                <ol class="tg-flow">
                    <li class="is-done">
                        <span class="tg-node">
                            <i class="fas fa-paper-plane"></i>
                        </span>
                        <span class="tg-flow-label">Diajukan</span>
                    </li>
                    <li class="is-active">
                        <span class="tg-node">
                            <i class="fas fa-user-check"></i>
                        </span>
                        <span class="tg-flow-label">{{ $submission->nama_tahapan }}</span>
                    </li>
                    <li>
                        <span class="tg-node">
                            <i class="fas fa-flag-checkered"></i>
                        </span>
                        <span class="tg-flow-label">Diteruskan / Ditolak</span>
                    </li>
                </ol>
            </div>
        </div>
    </div>

    <div class="content">
        <div class="container-fluid">

            <!-- Ringkasan -->
            <div class="row mb-3">
                <div class="col-md-4 mb-2 mb-md-0">
                    <div class="tg-stat">
                        <div class="tg-stat-icon">
                            <i class="fas fa-fingerprint"></i>
                        </div>
                        <div class="tg-stat-body">
                            <div class="tg-stat-label">
                                Kode Pengajuan
                            </div>
                            <div class="tg-stat-value is-code">
                                {{ $submission->code }}
                            </div>
                        </div>
                        <button type="button" class="tg-copy" data-code="{{ $submission->code }}" onclick="copyWorkflowCode(this)" title="Salin kode" aria-label="Salin kode">
                            <i class="fas fa-copy"></i>
                        </button>
                    </div>
                </div>

                <div class="col-md-4 mb-2 mb-md-0">
                    <div class="tg-stat">
                        <div class="tg-stat-icon">
                            <i class="fas fa-layer-group"></i>
                        </div>
                        <div class="tg-stat-body">
                            <div class="tg-stat-label">
                                Jenis Pengajuan
                            </div>
                            <div class="tg-stat-value">
                                {{ $submission->nama_pengajuan ?: '-' }}
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="tg-stat">
                        <div class="tg-stat-icon">
                            <i class="fas fa-building"></i>
                        </div>
                        <div class="tg-stat-body">
                            <div class="tg-stat-label">
                                Divisi Pemohon
                            </div>
                            <div class="tg-stat-value">
                                {{ $submission->nama_divisi ?: '-' }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <!-- Detail pengajuan -->
                <div class="col-lg-8">
                    <div class="card card-success card-outline mb-3">
                        <div class="card-header">
                            <h3 class="card-title">
                                <i class="fas fa-file-alt"></i>
                                Detail Pengajuan
                            </h3>
                        </div>

                        <div class="card-body">
                            <span class="tg-label">
                                Judul
                            </span>
                            <div class="tg-title">
                                {{ $submission->judul }}
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="tg-field">
                                        <span class="tg-label">
                                            Nama Pemohon
                                        </span>
                                        <p>{{ $submission->nama_pemohon }}</p>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="tg-field">
                                        <span class="tg-label">
                                            Email Pemohon
                                        </span>
                                        <p>{{ $submission->email_pemohon }}</p>
                                    </div>
                                </div>

                                <div class="col-md-12">
                                    <span class="tg-label">
                                        Deskripsi
                                    </span>
                                    <div class="border rounded p-3 mb-3 tg-desc">
                                        {!! nl2br(e($submission->ruang_lingkup ?: '-')) !!}
                                    </div>
                                </div>

                                <div class="col-md-12">
                                    <span class="tg-label">
                                        Dokumen Lampiran
                                    </span>
                                    <div class="tg-docs">
                                        @if($submission->dokumen_awal)
                                            <a href="{{ route('workflow.document', $submission->id) }}" target="_blank" class="btn btn-outline-primary btn-sm">
                                                <i class="fas fa-eye mr-1"></i>
                                                Lihat Dokumen Pengajuan
                                            </a>

                                            <a href="{{ route('workflow.document-download', $submission->id) }}" class="btn btn-outline-success btn-sm">
                                                <i class="fas fa-download mr-1"></i>
                                                Unduh Dokumen Pengajuan
                                            </a>
                                        @else
                                            <span class="text-muted">Tidak ada dokumen lampiran.</span>
                                        @endif
                                    </div>
                                </div>

                                <div class="col-md-12 mt-3">
                                    <span class="tg-label">
                                        Dokumen dari Tahapan Sebelumnya
                                    </span>

                                    @forelse($stepDocuments as $stepDocument)
                                        <div class="d-flex flex-wrap align-items-center justify-content-between border rounded p-2 mb-2">
                                            <div>
                                                <div class="font-weight-bold">
                                                    {{ $stepDocument->original_name }}
                                                </div>
                                                <small class="text-muted">
                                                    {{ $stepDocument->nama_tahapan }} ·
                                                    {{ $stepDocument->nama_pengunggah ?: 'Petugas' }} ·
                                                    {{ $stepDocument->created_at ? \Carbon\Carbon::parse($stepDocument->created_at)->format('d-m-Y H:i') : '-' }}
                                                </small>
                                            </div>
                                            <div class="tg-docs">
                                                <a href="{{ route('workflow.step-document', $stepDocument->id) }}" target="_blank" class="btn btn-outline-primary btn-sm">
                                                    <i class="fas fa-eye mr-1"></i>
                                                    Lihat
                                                </a>
                                                <a href="{{ route('workflow.step-document-download', $stepDocument->id) }}" class="btn btn-outline-success btn-sm">
                                                    <i class="fas fa-download mr-1"></i>
                                                    Unduh
                                                </a>
                                            </div>
                                        </div>
                                    @empty
                                        <span class="text-muted">Belum ada dokumen dari tahapan sebelumnya.</span>
                                    @endforelse
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card mb-3">
                        <div class="card-header">
                            <h3 class="card-title">
                                <i class="fas fa-shield-alt"></i>
                                Pemeriksaan Kelengkapan Otomatis
                            </h3>
                        </div>

                        <div class="card-body">
                            <div class="tg-check">
                                <div class="tg-ring" style="--wf-score: {{ $wfScore }};">
                                    <span>{{ $wfScore }}%</span>
                                </div>

                                <ul class="tg-check-list">
                                    @foreach($wfChecks as $wfLabel => $wfOk)
                                        <li class="{{ $wfOk ? 'is-ok' : 'is-miss' }}">
                                            <i class="fas {{ $wfOk ? 'fa-check-circle' : 'fa-exclamation-triangle' }}"></i>
                                            {{ $wfLabel }}{{ $wfOk ? '' : ' belum lengkap' }}
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                            <div class="tg-hint">
                                Hanya memeriksa apakah data terisi. Kebenaran isi tetap perlu Anda periksa.
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Keputusan -->
                <div class="col-lg-4">
                    <div class="tg-sticky">
                        <div class="card card-success card-outline mb-3">
                            <div class="card-header">
                                <h3 class="card-title">
                                    <i class="fas fa-bolt"></i>
                                    Tahap: {{ $submission->nama_tahapan }}
                                </h3>
                            </div>

                            <div class="card-body">
                                <form id="workflow-step-form" enctype="multipart/form-data">
                                    @csrf

                                    @if((int) $submission->allow_document_upload === 1)
                                        <div class="form-group">
                                            <label for="step_document">
                                                Dokumen Tahapan
                                                @if((int) $submission->require_document_upload === 1)
                                                    <span class="text-danger">*</span>
                                                    <small class="text-danger">(Wajib)</small>
                                                @else
                                                    <small class="text-muted">(Opsional)</small>
                                                @endif
                                            </label>
                                            <input
                                                type="file"
                                                name="step_document"
                                                id="step_document"
                                                class="form-control-file"
                                                accept=".pdf,.doc,.docx"
                                                {{ (int) $submission->require_document_upload === 1 ? 'required' : '' }}
                                            >
                                            <small class="form-text text-muted">Format PDF, DOC, DOCX. Maksimal 10 MB.</small>
                                        </div>
                                    @endif

                                    <div class="form-group">
                                        <label for="catatan">Catatan Tahapan</label>
                                        <div class="tg-templates">
                                            <button type="button" data-note="Data sudah diperiksa dan sesuai." onclick="insertWorkflowNote(this)">
                                                Data sesuai
                                            </button>
                                            <button type="button" data-note="Mohon lengkapi dokumen lampiran." onclick="insertWorkflowNote(this)">
                                                Lengkapi dokumen
                                            </button>
                                            <button type="button" data-note="Mohon perjelas ruang lingkup pengajuan." onclick="insertWorkflowNote(this)">
                                                Perjelas lingkup
                                            </button>
                                        </div>
                                        <textarea name="catatan" id="catatan" class="form-control" rows="5" placeholder="Tambahkan catatan proses (opsional)"></textarea>
                                        <div class="tg-counter">
                                            <span id="catatan-status">Draf tersimpan otomatis</span>
                                            <span>
                                                <span id="catatan-count">0</span> karakter
                                            </span>
                                        </div>
                                    </div>

                                    <div class="form-group mb-0 tg-actions">
                                        <button type="button" class="btn btn-success" onclick="submitWorkflowStep('approve')">
                                            <i class="fas fa-check mr-1"></i>
                                            Setujui dan Teruskan
                                        </button>

                                        <button type="button" class="btn btn-danger" onclick="submitWorkflowStep('reject')">
                                            <i class="fas fa-times mr-1"></i>
                                            Tolak Pengajuan
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            @include('contents.workflow.history')
        </div>
    </div>
</div>
@endsection

@section('js')
<script>
    var workflowSubmitting = false;
    var workflowDraftKey   = 'wf-note-{{ auth()->id() }}-{{ $submission->id }}-{{ \Illuminate\Support\Str::slug($submission->nama_tahapan) }}';

    $(function ()
    {
        try
        {
            $('#catatan').val(localStorage.getItem(workflowDraftKey) || '');
        }
        catch (error)
        {
            $('#catatan-status').text('Draf otomatis tidak tersedia');
        }

        $('#catatan').on('input', function ()
        {
            var value = $(this).val();

            $('#catatan-count').text(value.length);

            try
            {
                localStorage.setItem(workflowDraftKey, value);
            }
            catch (error)
            {
                $('#catatan-status').text('Draf otomatis tidak tersedia');
            }
        }).trigger('input');
    });

    function insertWorkflowNote(button)
    {
        var field   = $('#catatan');
        var current = $.trim(field.val());
        var note    = $(button).attr('data-note');

        field.val(current ? current + '\n' + note : note).trigger('input').focus();
    }

    function submitWorkflowStep(decision)
    {
        if (workflowSubmitting)
        {
            return;
        }

        var confirmation = decision === 'approve'
            ? 'Setujui tahapan ini dan teruskan pengajuan?'
            : 'Tolak pengajuan ini?';

        if (typeof Swal === 'undefined')
        {
            if (confirm(confirmation))
            {
                sendWorkflowStep(decision);
            }

            return;
        }

        Swal.fire({
            icon: decision === 'approve' ? 'question' : 'warning',
            title: 'Konfirmasi',
            text: confirmation,
            showCancelButton: true,
            confirmButtonText: decision === 'approve' ? 'Ya, setujui' : 'Ya, tolak',
            confirmButtonColor: decision === 'approve' ? '#047857' : '#b91c1c',
            cancelButtonText: 'Batal',
            reverseButtons: true
        }).then(function (result)
        {
            if (result.value)
            {
                sendWorkflowStep(decision);
            }
        });
    }

    function sendWorkflowStep(decision)
    {
        if (workflowSubmitting)
        {
            return;
        }

        var buttons = $('#workflow-step-form .tg-actions button');
        var icon    = $('#workflow-step-form .btn-' + (decision === 'approve' ? 'success' : 'danger') + ' i');
        var classes = icon.attr('class');

        workflowSubmitting = true;
        buttons.prop('disabled', true);
        icon.attr('class', 'fas fa-spinner fa-spin mr-1');

        var formData = new FormData($('#workflow-step-form')[0]);

        formData.append('decision', decision);

        $.ajax({
            url: '{{ route('workflow.steps.submit', $submission->id) }}',
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function (response)
            {
                try
                {
                    localStorage.removeItem(workflowDraftKey);
                }
                catch (error)
                {
                }

                showWorkflowMessage('success', response.message, function ()
                {
                    window.location.href = '{{ route('workflow.steps') }}';
                });
            },
            error: function (xhr)
            {
                var message = xhr.responseJSON && xhr.responseJSON.message
                    ? xhr.responseJSON.message
                    : 'Gagal memproses tahapan workflow.';

                workflowSubmitting = false;
                buttons.prop('disabled', false);
                icon.attr('class', classes);

                showWorkflowMessage('error', message);
            }
        });
    }

    function showWorkflowMessage(type, message, done)
    {
        if (typeof Swal === 'undefined')
        {
            alert(message);

            if (done)
            {
                done();
            }

            return;
        }

        Swal.fire({
            icon: type,
            text: message,
            confirmButtonColor: '#047857'
        }).then(function ()
        {
            if (done)
            {
                done();
            }
        });
    }

    function copyWorkflowCode(button)
    {
        var code = String($(button).attr('data-code'));
        var icon = $(button).find('i');
        var done = function ()
        {
            icon.attr('class', 'fas fa-check');

            setTimeout(function ()
            {
                icon.attr('class', 'fas fa-copy');
            }, 1500);
        };

        if (navigator.clipboard && window.isSecureContext)
        {
            navigator.clipboard.writeText(code).then(done);

            return;
        }

        var helper = $('<textarea>').val(code).appendTo('body');

        helper[0].select();

        if (document.execCommand('copy'))
        {
            done();
        }

        helper.remove();
    }
</script>
@endsection