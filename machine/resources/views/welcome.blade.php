
@extends('layouts.main')

@section('content')

<style>
    /* =========================================================
       PENDIS CONNECT - FUTURISTIC DASHBOARD
       ========================================================= */

    .pc-dashboard {

        --pc-green: #006a37;
        --pc-green-dark: #004d29;
        --pc-green-light: #00a65a;
        --pc-cyan: #06b6d4;
        --pc-blue: #2563eb;
        --pc-purple: #7c3aed;
        --pc-orange: #f59e0b;
        --pc-red: #ef4444;
        --pc-gray: #64748b;

        min-height: calc(100vh - 57px);

        background:
            radial-gradient(circle at 10% 10%, rgba(0, 106, 55, .10), transparent 25%),
            radial-gradient(circle at 90% 15%, rgba(6, 182, 212, .08), transparent 25%),
            radial-gradient(circle at 50% 100%, rgba(124, 58, 237, .05), transparent 30%),
            #f5f8f7;

        font-size: 15px;
        overflow: hidden;
    }

    .pc-grid-bg {

        position: absolute;
        inset: 0;
        pointer-events: none;
        opacity: .35;

        background-image:
            linear-gradient(rgba(0,106,55,.035) 1px, transparent 1px),
            linear-gradient(90deg, rgba(0,106,55,.035) 1px, transparent 1px);

        background-size: 32px 32px;
    }

    .pc-dashboard .content-header,
    .pc-dashboard .content {

        position: relative;
        z-index: 2;
    }

    /* HEADER */

    .pc-page-title {

        display: flex;
        align-items: center;
        gap: 12px;
    }

    .pc-page-icon {

        width: 46px;
        height: 46px;
        border-radius: 14px;

        display: flex;
        align-items: center;
        justify-content: center;

        background: linear-gradient(135deg, #004d29, #00a65a);

        color: #fff;

        box-shadow:
            0 8px 25px rgba(0,106,55,.25),
            0 0 0 5px rgba(0,106,55,.05);

        font-size: 20px;
    }

    .pc-page-title h1 {

        margin: 0;
        font-size: 28px !important;
        font-weight: 800;
        letter-spacing: -.4px;
    }

    .pc-page-subtitle {

        color: #64748b;
        font-size: 14px;
        margin-top: 2px;
    }

    .pc-dashboard .breadcrumb {

        font-size: 14px;
        background: transparent;
    }

    /* HERO */

    .pc-hero {

        position: relative;
        overflow: hidden;

        min-height: 185px;
        border-radius: 24px;
        padding: 30px;

        color: #fff;

        background:
            radial-gradient(circle at 90% 10%, rgba(0,255,153,.18), transparent 25%),
            linear-gradient(135deg, #003d21 0%, #006a37 48%, #008746 100%);

        box-shadow:
            0 18px 45px rgba(0, 106, 55, .18),
            inset 0 1px 0 rgba(255,255,255,.12);
    }

    .pc-hero:before {

        content: "";
        position: absolute;
        inset: 0;
        opacity: .15;

        background-image:
            linear-gradient(rgba(255,255,255,.2) 1px, transparent 1px),
            linear-gradient(90deg, rgba(255,255,255,.2) 1px, transparent 1px);

        background-size: 25px 25px;

        mask-image: linear-gradient(to right, black, transparent);
    }

    .pc-hero:after {

        content: "";
        position: absolute;

        width: 300px;
        height: 300px;

        right: -100px;
        top: -150px;

        border-radius: 50%;

        border: 1px solid rgba(255,255,255,.14);

        box-shadow:
            0 0 0 35px rgba(255,255,255,.025),
            0 0 0 70px rgba(255,255,255,.02);
    }

    .pc-hero-content {

        position: relative;
        z-index: 3;
    }

    .pc-status-chip {

        display: inline-flex;
        align-items: center;
        gap: 8px;

        padding: 7px 12px;
        border-radius: 999px;

        background: rgba(255,255,255,.10);
        border: 1px solid rgba(255,255,255,.16);

        backdrop-filter: blur(10px);

        font-size: 12px;
        font-weight: 700;
        letter-spacing: .5px;
    }

    .pc-status-dot {

        width: 8px;
        height: 8px;

        border-radius: 50%;

        background: #4ade80;

        box-shadow: 0 0 12px #4ade80;
    }

    .pc-hero-title {

        margin: 15px 0 5px;

        font-size: 25px;
        font-weight: 800;
    }

    .pc-hero-text {

        margin: 0;
        max-width: 700px;

        color: rgba(255,255,255,.78);

        font-size: 16px;
        line-height: 1.7;
    }

    .pc-hero-orb {

        position: absolute;

        right: 40px;
        bottom: -90px;

        width: 230px;
        height: 230px;

        border-radius: 50%;

        border: 1px solid rgba(255,255,255,.12);

        box-shadow:
            0 0 0 20px rgba(255,255,255,.025),
            0 0 0 40px rgba(255,255,255,.018),
            0 0 50px rgba(0,255,153,.12);
    }

    /* SECTION TITLE */

    .pc-section-header {

        display: flex;
        align-items: center;
        justify-content: space-between;

        margin: 28px 0 15px;
    }

    .pc-section-title {

        display: flex;
        align-items: center;
        gap: 10px;

        font-size: 18px;
        font-weight: 800;

        color: #0f172a;
    }

    .pc-section-title i {

        color: var(--pc-green);
    }

    .pc-section-caption {

        font-size: 13px;
        color: #64748b;
    }

    /* KPI */

    .pc-kpi {

        position: relative;
        overflow: hidden;

        min-height: 145px;
        padding: 21px;

        border: 1px solid rgba(15,23,42,.06);
        border-radius: 20px;

        background: rgba(255,255,255,.82);

        backdrop-filter: blur(15px);

        box-shadow: 0 10px 30px rgba(15,23,42,.06);

        transition: .25s ease;
    }

    .pc-kpi:hover {

        transform: translateY(-4px);

        box-shadow:
            0 18px 40px rgba(15,23,42,.10);
    }

    .pc-kpi:after {

        content: "";

        position: absolute;

        width: 90px;
        height: 90px;

        right: -35px;
        bottom: -40px;

        border-radius: 50%;

        background: rgba(0,106,55,.04);
    }

    .pc-kpi-icon {

        width: 46px;
        height: 46px;

        border-radius: 14px;

        display: flex;
        align-items: center;
        justify-content: center;

        font-size: 19px;

        margin-bottom: 12px;
    }

    .pc-kpi-green .pc-kpi-icon {

        color: #047857;
        background: #d1fae5;
    }

    .pc-kpi-blue .pc-kpi-icon {

        color: #1d4ed8;
        background: #dbeafe;
    }

    .pc-kpi-orange .pc-kpi-icon {

        color: #f59e0b;
        background: #ede9fe;
    }

    .pc-kpi-label {

        font-size: 14px !important;
        font-weight: 700;
        color: #64748b;
    }

    .pc-kpi-value {

        font-size: 31px !important;
        font-weight: 800;
        color: #0f172a;

        line-height: 1.1;

        margin-top: 4px;
    }

    /* =========================================================
       SPEEDOMETER
       ========================================================= */

    .pc-speed-card {

        position: relative;
        overflow: hidden;

        height: 100%;
        min-height: 330px;

        border-radius: 24px;

        background:
            radial-gradient(circle at 50% 60%, rgba(0,166,90,.10), transparent 35%),
            linear-gradient(145deg, #071b13, #0a2920 60%, #062016);

        color: #fff;

        border: 1px solid rgba(0,166,90,.22);

        box-shadow:
            0 18px 45px rgba(0,55,35,.16),
            inset 0 1px 0 rgba(255,255,255,.05);
    }

    .pc-speed-card:before {

        content: "";

        position: absolute;
        inset: 0;

        opacity: .08;

        background-image:
            linear-gradient(rgba(255,255,255,.25) 1px, transparent 1px),
            linear-gradient(90deg, rgba(255,255,255,.25) 1px, transparent 1px);

        background-size: 24px 24px;
    }

    .pc-speed-header {

        position: relative;
        z-index: 2;

        padding: 20px 22px 0;

        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .pc-speed-title {

        font-size: 16px;
        font-weight: 800;
    }

    .pc-speed-subtitle {

        font-size: 12px;
        color: rgba(255,255,255,.50);

        margin-top: 3px;
    }

    .pc-live {

        padding: 5px 9px;

        border-radius: 8px;

        color: #86efac;

        background: rgba(34,197,94,.10);

        border: 1px solid rgba(34,197,94,.18);

        font-size: 10px;
        font-weight: 800;
        letter-spacing: 1px;
    }

    .pc-gauge {

        position: relative;

        width: 250px;
        height: 145px;

        margin: 35px auto 0;

        overflow: hidden;
    }

    .pc-gauge-svg {

        position: absolute;

        left: 0;
        top: 0;

        width: 250px;
        height: 145px;

        overflow: visible;
    }

    .pc-gauge-track {

        fill: none;

        stroke: rgba(255,255,255,.08);

        stroke-width: 18;

        stroke-linecap: butt;
    }

    .pc-gauge-progress {

        fill: none;

        stroke: url(#speedGaugeGradient);

        stroke-width: 18;

        stroke-linecap: butt;

        stroke-dashoffset: 0;

        transition: stroke-dasharray .6s ease;
    }

    .pc-gauge-inner {

        position: absolute;

        left: 50%;
        bottom: -6px;

        transform: translateX(-50%);

        width: 185px;
        height: 95px;

        border-radius: 185px 185px 0 0;

        background: #071b13;

        border-top: 1px solid rgba(255,255,255,.04);

        z-index: 2;
    }

    .pc-gauge-center {

        position: absolute;

        left: 50%;
        bottom: 5px;

        transform: translateX(-50%);

        text-align: center;

        z-index: 3;

        width: 160px;
    }

    .pc-gauge-value {

        font-size: 42px;

        line-height: 1;

        font-weight: 900;

        letter-spacing: -2px;

        color: #ecfdf5;

        text-shadow:
            0 0 20px rgba(74,222,128,.25);
    }

    .pc-gauge-percent {

        font-size: 19px;

        color: #4ade80;

        margin-left: 2px;
    }

    .pc-gauge-label {

        margin-top: 6px;

        font-size: 11px;

        color: rgba(255,255,255,.48);

        text-transform: uppercase;

        letter-spacing: 1.5px;
    }

    .pc-gauge-status {

        position: relative;

        z-index: 4;

        text-align: center;

        margin-top: 4px;

        font-size: 13px;

        font-weight: 700;

        color: #86efac;
    }

    .pc-speed-footer {

        position: absolute;
        z-index: 4;

        bottom: 18px;

        left: 22px;
        right: 22px;

        display: flex;

        justify-content: space-between;

        color: rgba(255,255,255,.50);

        font-size: 11px;
    }

    /* REPORT */

    .pc-report-card {

        height: 100%;

        border-radius: 24px;

        background: rgba(255,255,255,.86);

        border: 1px solid rgba(15,23,42,.06);

        box-shadow: 0 15px 40px rgba(15,23,42,.06);

        overflow: hidden;
    }

    .pc-report-header {

        padding: 20px 22px;

        border-bottom: 1px solid #eef2f7;
    }

    .pc-report-title {

        font-size: 17px;

        font-weight: 800;

        color: #0f172a;
    }

    .pc-report-subtitle {

        font-size: 13px;

        color: #64748b;

        margin-top: 3px;
    }

    .pc-report-row {

        display: flex;

        align-items: center;

        justify-content: space-between;

        padding: 15px 22px;

        border-bottom: 1px solid #f1f5f9;
    }

    .pc-report-row:last-child {

        border-bottom: 0;
    }

    .pc-report-left {

        display: flex;

        align-items: center;

        gap: 12px;
    }

    .pc-report-icon {

        width: 38px;
        height: 38px;

        border-radius: 11px;

        display: flex;

        align-items: center;
        justify-content: center;

        background: #ecfdf5;

        color: #047857;
    }

    .pc-report-name {

        font-size: 14px;

        font-weight: 700;

        color: #334155;
    }

    .pc-report-description {

        font-size: 11px;

        color: #94a3b8;

        margin-top: 2px;
    }

    .pc-report-number {

        font-size: 20px;

        font-weight: 800;

        color: #0f172a;
    }

    /* WORKFLOW */

    .pc-workflow-card {

        border-radius: 24px;

        background: rgba(255,255,255,.86);

        border: 1px solid rgba(15,23,42,.06);

        box-shadow: 0 15px 40px rgba(15,23,42,.06);

        padding: 25px 20px 28px;

        overflow: hidden;
    }

    .pc-workflow {

        position: relative;

        display: flex;

        justify-content: space-between;

        margin-top: 28px;
    }

    /*
     * Sekarang workflow hanya 5 tahap.
     */
    .pc-workflow-line {

        position: absolute;

        left: 10%;
        right: 10%;

        top: 24px;

        height: 3px;

        border-radius: 99px;

        background:
            linear-gradient(
                90deg,
                #22c55e,
                #06b6d4,
                #7c3aed,
                #f59e0b,
                #22c55e
            );

        opacity: .28;
    }

    .pc-workflow-item {

        position: relative;

        z-index: 2;

        width: 20%;

        text-align: center;
    }

    .pc-workflow-node {

        width: 50px;
        height: 50px;

        margin: 0 auto 11px;

        border-radius: 16px;

        display: flex;

        align-items: center;
        justify-content: center;

        color: #fff;

        border: 4px solid #f8fafc;

        box-shadow:
            0 7px 20px rgba(15,23,42,.12);

        font-size: 17px;
    }

    .pc-node-blue {

        background: #2563eb;
    }

    .pc-node-purple {

        background: #7c3aed;
    }

    .pc-node-cyan {

        background: #0891b2;
    }

    .pc-node-green {

        background: #16a34a;
    }

    .pc-node-emerald {

        background: #059669;
    }

    .pc-workflow-title {

        font-size: 13px !important;

        font-weight: 700;

        color: #334155;

        min-height: 34px;
    }

    .pc-workflow-count {

        display: inline-block;

        margin-top: 5px;

        min-width: 32px;

        padding: 3px 8px;

        border-radius: 999px;

        background: #f1f5f9;

        color: #475569;

        font-size: 12px !important;

        font-weight: 800;
    }

    /* TABLE */

    .pc-table-card {

        border-radius: 24px;

        background: rgba(255,255,255,.88);

        border: 1px solid rgba(15,23,42,.06);

        box-shadow: 0 15px 40px rgba(15,23,42,.06);

        overflow: hidden;
    }

    .pc-table-card .table {

        margin-bottom: 0;
    }

    .pc-table-card .table thead th {

        border-top: 0;

        border-bottom: 1px solid #e8edf2;

        background: #f8fafc;

        color: #64748b;

        font-size: 12px !important;

        text-transform: uppercase;

        letter-spacing: .5px;

        padding: 14px 18px;
    }

    .pc-table-card .table td {

        vertical-align: middle;

        border-top: 1px solid #f1f5f9;

        padding: 15px 18px;

        font-size: 14px !important;

        color: #334155;
    }

    .pc-code {

        display: inline-flex;

        padding: 5px 9px;

        border-radius: 8px;

        background: #f1f5f9;

        color: #475569;

        font-size: 12px;

        font-weight: 800;

        font-family: monospace;
    }

    .pc-title {

        font-weight: 700;

        color: #1e293b;
    }

    .pc-status {

        display: inline-flex;

        align-items: center;

        padding: 6px 10px;

        border-radius: 999px;

        font-size: 11px;

        font-weight: 800;

        white-space: nowrap;
    }

    .pc-detail-btn {

        display: inline-flex;

        align-items: center;

        gap: 5px;

        padding: 7px 10px;

        border-radius: 9px;

        color: #047857;

        background: #ecfdf5;

        font-size: 12px;

        font-weight: 700;

        text-decoration: none !important;

        transition: .2s;
    }

    .pc-detail-btn:hover {

        background: #d1fae5;

        color: #065f46;
    }

    /* INFO CARDS */

    .pc-info-card {

        height: 100%;

        position: relative;

        overflow: hidden;

        border-radius: 20px;

        padding: 20px;

        background: #fff;

        border: 1px solid #e8edf2;

        transition: .25s;
    }

    .pc-info-card:hover {

        transform: translateY(-3px);

        box-shadow: 0 15px 30px rgba(15,23,42,.07);
    }

    .pc-info-icon {

        width: 43px;
        height: 43px;

        border-radius: 13px;

        display: flex;

        align-items: center;
        justify-content: center;

        margin-bottom: 13px;
    }

    .pc-info-title {

        font-size: 15px;

        font-weight: 800;

        color: #1e293b;
    }

    .pc-info-text {

        margin-top: 5px;

        color: #64748b;

        font-size: 13px;

        line-height: 1.6;
    }

    /* EMPTY */

    .pc-empty {

        padding: 35px 20px !important;

        text-align: center;

        color: #94a3b8;
    }

    .pc-empty i {

        font-size: 30px;

        margin-bottom: 8px;
    }

    /* FILTER */

    .pc-filter-card {

        position: relative;

        padding: 20px 22px;

        background: rgba(255,255,255,.9);

        border: 1px solid rgba(15,23,42,.07);

        border-radius: 18px;

        box-shadow: 0 10px 30px rgba(15,23,42,.05);
    }

    .pc-filter-title {

        color: #0f172a;

        font-size: 15px;

        font-weight: 800;
    }

    .pc-filter-control {

        width: 100%;

        max-width: 340px;
    }

    .pc-filter-control select {

        min-height: 44px;

        border: 1px solid #dce5e1;

        border-radius: 11px;

        font-weight: 600;

        color: #334155;

        box-shadow: none;
    }

    .pc-filter-control select:focus {

        border-color: #008746;

        box-shadow: 0 0 0 3px rgba(0,135,70,.10);
    }

    .pc-filter-loading {

        margin-top: 12px;

        color: #047857;

        font-size: 13px;

        font-weight: 600;
    }

    /* RESPONSIVE */

    @media (max-width: 991px) {

        .pc-workflow {

            overflow-x: auto;

            justify-content: flex-start;

            min-width: 850px;

            padding-bottom: 8px;
        }

        .pc-workflow-card {

            overflow-x: auto;
        }

        .pc-workflow-line {

            left: 10%;
            right: 10%;
        }

        .pc-workflow-item {

            min-width: 170px;
        }

        .pc-hero-orb {

            opacity: .4;
        }
    }

    @media (max-width: 767px) {

        .pc-page-title h1 {

            font-size: 23px !important;
        }

        .pc-hero {

            padding: 23px;
        }

        .pc-hero-title {

            font-size: 21px;
        }

        .pc-hero-text {

            font-size: 14px;
        }

        .pc-hero-orb {

            display: none;
        }

        .pc-kpi-value {

            font-size: 27px !important;
        }

        .pc-filter-control {

            max-width: 100%;
        }
    }

    @media (prefers-reduced-motion: reduce) {

        .pc-kpi,
        .pc-info-card,
        .pc-detail-btn {

            transition: none !important;
        }
    }
</style>

<div class="content-wrapper pc-dashboard">

    <div class="pc-grid-bg"></div>

    {{-- =====================================================
         CONTENT HEADER
         ===================================================== --}}

    <div class="content-header">

        <div class="container-fluid">

            <div class="row align-items-center mb-2">

                <div class="col-sm-7">

                    <div class="pc-page-title">

                        <div class="pc-page-icon">

                            <i class="fas fa-tachometer-alt"></i>

                        </div>

                        <div>

                            <h1>Dashboard</h1>

                            <div class="pc-page-subtitle">

                                Pendis Connect Command Center

                            </div>

                        </div>

                    </div>

                </div>

                <div class="col-sm-5">

                    <ol class="breadcrumb float-sm-right mb-0">

                        <li class="breadcrumb-item">

                            <a href="#">

                                <i class="fas fa-home mr-1"></i>

                                Home

                            </a>

                        </li>

                        <li class="breadcrumb-item active">

                            Dashboard

                        </li>

                    </ol>

                </div>

            </div>

        </div>

    </div>


    <div class="content">

        <div class="container-fluid">

            {{-- =================================================
                 HERO
                 ================================================= --}}

            <div class="pc-hero mb-4">

                <div class="pc-hero-content">

                    <div class="pc-status-chip">

                        <span class="pc-status-dot"></span>

                        SYSTEM ONLINE

                    </div>

                    <div class="pc-hero-title">

                        Selamat datang,

                        {{ Auth::user()->nama ?? Auth::user()->name ?? 'Pengguna' }}

                    </div>

                    <p class="pc-hero-text">

                        Pantau seluruh proses pengajuan dokumen kerja sama
                        melalui satu pusat kendali. Dashboard ini menyajikan
                        kondisi pengajuan, progres workflow, serta indikator
                        efektivitas penyelesaian secara ringkas dan real-time.

                    </p>

                </div>

                <div class="pc-hero-orb"></div>

            </div>


            {{-- =================================================
                 FILTER UNIT KERJA
                 ================================================= --}}

            <div class="pc-filter-card mb-4">

                <div class="d-flex flex-wrap align-items-center justify-content-between">

                    <div class="mb-2 mb-md-0">

                        <div class="pc-filter-title">

                            <i class="fas fa-filter mr-2"></i>

                            Filter Unit Kerja

                        </div>

                        <small class="text-muted">

                            Pilih unit kerja untuk melihat data pengajuan

                        </small>

                    </div>

                    <div class="pc-filter-control">

                        <select id="filterUnitKerja" class="form-control">

                            <option value="">

                                Semua Unit Kerja

                            </option>

                            @foreach ($unit_kerja as $unit)

                                <option
                                    value="{{ $unit->id }}"
                                    data-unit-name="{{ $unit->nama_unit_kerja }}"
                                    {{ isset($selectedUnitKerjaId) && (string) $selectedUnitKerjaId === (string) $unit->id ? 'selected' : '' }}
                                >

                                    {{ $unit->nama_unit_kerja }}

                                </option>

                            @endforeach

                        </select>

                    </div>

                </div>

                <div id="filterLoading" class="pc-filter-loading" hidden>

                    <span class="spinner-border spinner-border-sm mr-2"></span>

                    Memuat data...

                </div>

            </div>


            {{-- =================================================
                 KPI
                 ================================================= --}}

            <div class="row">

                <div class="col-lg-4 col-md-6 mb-3">

                    <div class="pc-kpi pc-kpi-blue">

                        <div class="pc-kpi-icon">

                            <i class="fas fa-paper-plane"></i>

                        </div>

                        <div class="pc-kpi-label">

                            Total Pengajuan

                        </div>

                        <div class="pc-kpi-value">

                            <span id="totalPengajuanValue">

                                {{ isset($total_pengajuan) ? $total_pengajuan : 0 }}

                            </span>

                        </div>

                    </div>

                </div>


                <div class="col-lg-4 col-md-6 mb-3">

                    <div class="pc-kpi pc-kpi-orange">

                        <div class="pc-kpi-icon">

                            <i class="fas fa-sync-alt"></i>

                        </div>

                        <div class="pc-kpi-label">

                            Sedang Diproses

                        </div>

                        <div class="pc-kpi-value">

                            <span id="totalProsesValue">

                                {{ isset($total_proses) ? $total_proses : 0 }}

                            </span>

                        </div>

                    </div>

                </div>


                <div class="col-lg-4 col-md-12 mb-3">

                    <div class="pc-kpi pc-kpi-green">

                        <div class="pc-kpi-icon">

                            <i class="fas fa-check-circle"></i>

                        </div>

                        <div class="pc-kpi-label">

                            Selesai / Disetujui

                        </div>

                        <div class="pc-kpi-value">

                            <span id="totalSelesaiValue">

                                {{ isset($total_selesai) ? $total_selesai : 0 }}

                            </span>

                        </div>

                    </div>

                </div>

            </div>


            {{-- =================================================
                 PERFORMANCE SECTION
                 ================================================= --}}

            <div class="pc-section-header">

                <div>

                    <div class="pc-section-title">

                        <i class="fas fa-chart-line"></i>

                        Performa Proses

                    </div>

                    <div class="pc-section-caption">

                        Ringkasan efektivitas penyelesaian pengajuan

                    </div>

                </div>

            </div>


            <div class="row mb-2">

                {{-- SPEEDOMETER --}}

                <div class="col-lg-5 mb-4">

                    @php

                        $speedTotal = isset($total_pengajuan)
                            ? (int) $total_pengajuan
                            : 0;

                        $speedSelesai = isset($total_selesai)
                            ? (int) $total_selesai
                            : 0;

                        $speedPercent = $speedTotal > 0
                            ? round(($speedSelesai / $speedTotal) * 100)
                            : 0;

                        $speedPercent = max(
                            0,
                            min(100, $speedPercent)
                        );

                        if ($speedPercent >= 80) {

                            $speedStatus = 'Sangat Baik';

                        } elseif ($speedPercent >= 60) {

                            $speedStatus = 'Baik';

                        } elseif ($speedPercent >= 40) {

                            $speedStatus = 'Normal';

                        } elseif ($speedPercent > 0) {

                            $speedStatus = 'Perlu Perhatian';

                        } else {

                            $speedStatus = 'Belum Ada Data';

                        }

                    @endphp


                    <div class="pc-speed-card">

                        <div class="pc-speed-header">

                            <div>

                                <div class="pc-speed-title">

                                    Rating Penyelesaian

                                </div>

                                <div class="pc-speed-subtitle">

                                    Rasio pengajuan yang telah selesai

                                </div>

                            </div>

                            <div class="pc-live">

                                LIVE

                            </div>

                        </div>


                        <div class="pc-gauge">

                            <svg
                                class="pc-gauge-svg"
                                viewBox="0 0 220 125"
                                xmlns="http://www.w3.org/2000/svg"
                                aria-hidden="true"
                            >

                                <defs>

                                    <linearGradient
                                        id="speedGaugeGradient"
                                        x1="0%"
                                        y1="0%"
                                        x2="100%"
                                        y2="0%"
                                    >

                                        <stop
                                            offset="0%"
                                            stop-color="#ef4444"
                                        />

                                        <stop
                                            offset="30%"
                                            stop-color="#f59e0b"
                                        />

                                        <stop
                                            offset="55%"
                                            stop-color="#eab308"
                                        />

                                        <stop
                                            offset="75%"
                                            stop-color="#22c55e"
                                        />

                                        <stop
                                            offset="100%"
                                            stop-color="#10b981"
                                        />

                                    </linearGradient>

                                </defs>


                                <path
                                    class="pc-gauge-track"
                                    d="M 10 110 A 100 100 0 0 1 210 110"
                                    pathLength="100"
                                />


                                <path
                                    class="pc-gauge-progress"
                                    id="speedGaugeProgress"
                                    d="M 10 110 A 100 100 0 0 1 210 110"
                                    pathLength="100"
                                    style="stroke-dasharray: {{ $speedPercent }} 100;"
                                />

                            </svg>


                            <div class="pc-gauge-inner"></div>


                            <div class="pc-gauge-center">

                                <div class="pc-gauge-value">

                                    <span id="speedPercentValue">

                                        {{ $speedPercent }}

                                    </span>

                                    <span class="pc-gauge-percent">

                                        %

                                    </span>

                                </div>

                                <div class="pc-gauge-label">

                                    Completion Rate

                                </div>

                            </div>

                        </div>


                        <div class="pc-gauge-status">

                            <i
                                class="fas fa-circle mr-1"
                                style="font-size:6px;"
                            ></i>

                            <span id="speedStatusValue">

                                {{ $speedStatus }}

                            </span>

                        </div>


                        <div class="pc-speed-footer">

                            <span>

                                <i class="fas fa-folder mr-1"></i>

                                <span id="speedTotalValue">

                                    {{ $speedTotal }}

                                </span>

                                total

                            </span>

                            <span>

                                <i class="fas fa-check mr-1"></i>

                                <span id="speedSelesaiValue">

                                    {{ $speedSelesai }}

                                </span>

                                selesai

                            </span>

                        </div>

                    </div>

                </div>


                {{-- REPORT --}}

                <div class="col-lg-7 mb-4">

                    <div class="pc-report-card">

                        <div class="pc-report-header">

                            <div class="pc-report-title">

                                Ringkasan Laporan Proses

                            </div>

                            <div class="pc-report-subtitle">

                                Distribusi pengajuan berdasarkan kondisi workflow

                            </div>

                        </div>


                        <div class="pc-report-row">

                            <div class="pc-report-left">

                                <div class="pc-report-icon">

                                    <i class="fas fa-paper-plane"></i>

                                </div>

                                <div>

                                    <div class="pc-report-name">

                                        Pengajuan Baru

                                    </div>

                                    <div class="pc-report-description">

                                        Menunggu proses verifikasi

                                    </div>

                                </div>

                            </div>

                            <div class="pc-report-number">

                                <span id="reportPengajuanBaruValue">

                                    {{ isset($workflow_pengajuan_baru) ? $workflow_pengajuan_baru : 0 }}

                                </span>

                            </div>

                        </div>


                        <div class="pc-report-row">

                            <div class="pc-report-left">

                                <div
                                    class="pc-report-icon"
                                    style="background:#ede9fe;color:#6d28d9;"
                                >

                                    <i class="fas fa-user-check"></i>

                                </div>

                                <div>

                                    <div class="pc-report-name">

                                        Verifikasi OKH

                                    </div>

                                    <div class="pc-report-description">

                                        Pengajuan dalam tahap verifikasi

                                    </div>

                                </div>

                            </div>

                            <div class="pc-report-number">

                                <span id="reportVerifikasiOkhValue">

                                    {{ isset($workflow_verifikasi_okh) ? $workflow_verifikasi_okh : 0 }}

                                </span>

                            </div>

                        </div>


                        <div class="pc-report-row">

                            <div class="pc-report-left">

                                <div
                                    class="pc-report-icon"
                                    style="background:#cffafe;color:#0e7490;"
                                >

                                    <i class="fas fa-search"></i>

                                </div>

                                <div>

                                    <div class="pc-report-name">

                                        Reviu Substansi

                                    </div>

                                    <div class="pc-report-description">

                                        Sedang dalam proses reviu

                                    </div>

                                </div>

                            </div>

                            <div class="pc-report-number">

                                <span id="reportReviewValue">

                                    {{ isset($workflow_review) ? $workflow_review : 0 }}

                                </span>

                            </div>

                        </div>


                        <div class="pc-report-row">

                            <div class="pc-report-left">

                                <div
                                    class="pc-report-icon"
                                    style="background:#dcfce7;color:#15803d;"
                                >

                                    <i class="fas fa-stamp"></i>

                                </div>

                                <div>

                                    <div class="pc-report-name">

                                        Persetujuan

                                    </div>

                                    <div class="pc-report-description">

                                        Menunggu proses persetujuan

                                    </div>

                                </div>

                            </div>

                            <div class="pc-report-number">

                                <span id="reportPersetujuanValue">

                                    {{ isset($workflow_persetujuan) ? $workflow_persetujuan : 0 }}

                                </span>

                            </div>

                        </div>

                    </div>

                </div>

            </div>


            {{-- =================================================
                 WORKFLOW COMMAND CENTER
                 ================================================= --}}

            <div class="pc-section-header">

                <div>

                    <div class="pc-section-title">

                        <i class="fas fa-project-diagram"></i>

                        Workflow Command Center

                    </div>

                    <div class="pc-section-caption">

                        Posisi pengajuan pada setiap tahapan proses

                    </div>

                </div>

            </div>


            <div class="pc-workflow-card mb-4">

                <div class="pc-workflow">

                    <div class="pc-workflow-line"></div>


                    {{-- 1 --}}

                    <div class="pc-workflow-item">

                        <div class="pc-workflow-node pc-node-blue">

                            <i class="fas fa-paper-plane"></i>

                        </div>

                        <div class="pc-workflow-title">

                            Pengajuan Baru

                        </div>

                        <span class="pc-workflow-count">

                            <span id="workflowPengajuanBaruValue">

                                {{ isset($workflow_pengajuan_baru) ? $workflow_pengajuan_baru : 0 }}

                            </span>

                        </span>

                    </div>


                    {{-- 2 --}}

                    <div class="pc-workflow-item">

                        <div class="pc-workflow-node pc-node-purple">

                            <i class="fas fa-user-check"></i>

                        </div>

                        <div class="pc-workflow-title">

                            Verifikasi OKH

                        </div>

                        <span class="pc-workflow-count">

                            <span id="workflowVerifikasiOkhValue">

                                {{ isset($workflow_verifikasi_okh) ? $workflow_verifikasi_okh : 0 }}

                            </span>

                        </span>

                    </div>


                    {{-- 3 --}}

                    <div class="pc-workflow-item">

                        <div class="pc-workflow-node pc-node-cyan">

                            <i class="fas fa-search"></i>

                        </div>

                        <div class="pc-workflow-title">

                            Reviu Substansi

                        </div>

                        <span class="pc-workflow-count">

                            <span id="workflowReviewValue">

                                {{ isset($workflow_review) ? $workflow_review : 0 }}

                            </span>

                        </span>

                    </div>


                    {{-- 4 --}}

                    <div class="pc-workflow-item">

                        <div class="pc-workflow-node pc-node-green">

                            <i class="fas fa-stamp"></i>

                        </div>

                        <div class="pc-workflow-title">

                            Persetujuan

                        </div>

                        <span class="pc-workflow-count">

                            <span id="workflowPersetujuanValue">

                                {{ isset($workflow_persetujuan) ? $workflow_persetujuan : 0 }}

                            </span>

                        </span>

                    </div>


                    {{-- 5 --}}

                    <div class="pc-workflow-item d-none">

                        <div class="pc-workflow-node pc-node-emerald">

                            <i class="fas fa-check-double"></i>

                        </div>

                        <div class="pc-workflow-title">

                            Selesai

                        </div>

                        <span class="pc-workflow-count">

                            <span id="workflowSelesaiValue">

                                {{ isset($workflow_selesai) ? $workflow_selesai : 0 }}

                            </span>

                        </span>

                    </div>

                </div>

            </div>


            {{-- =================================================
                 PENGAJUAN TERBARU
                 ================================================= --}}

            <div class="pc-section-header">

                <div>

                    <div class="pc-section-title">

                        <i class="fas fa-layer-group"></i>

                        Pengajuan Terbaru

                    </div>

                    <div class="pc-section-caption">

                        Aktivitas pengajuan terbaru yang tercatat dalam sistem

                    </div>

                </div>

            </div>


            <div
                class="pc-table-card mb-4"
                id="pengajuanTerbaruContainer"
                data-detail-url="{{ route('workflow.detail-pengajuan', ['id' => '__ID__']) }}"
            >

                <div class="table-responsive">

                    <table class="table">

                        <thead>

                            <tr>

                                <th class="text-center" style="width:130px;">

                                    Kode

                                </th>

                                <th class="text-center">

                                    Judul Pengajuan

                                </th>

                                <th class="text-center">

                                    Jenis Dokumen

                                </th>

                                <th class="text-center">

                                    Status

                                </th>

                                <th class="text-center" style="width:120px;">

                                    Aksi

                                </th>

                            </tr>

                        </thead>


                        <tbody id="pengajuanTerbaruBody">

                            @if(isset($pengajuan_terbaru) && count($pengajuan_terbaru) > 0)

                                @foreach($pengajuan_terbaru as $submission)

                                    @php

                                        $submissionId = isset($submission->id)
                                            ? $submission->id
                                            : null;

                                    @endphp

                                    <tr>

                                        <td class="text-center">

                                            <span class="pc-code">

                                                {{ $submission->code ?? '-' }}

                                            </span>

                                        </td>

                                        <td>

                                            <div class="pc-title">

                                                {{ $submission->judul ?? $submission->title ?? '-' }}

                                            </div>

                                        </td>

                                        <td class="text-center">

                                            {{ $submission->nama_dokumen
                                                ?? '-' }}

                                        </td>

                                        <td class="text-center">

                                            <span
                                                class="pc-status"
                                                style="
                                                    color: {{ $submission->color ?? '#64748b' }};
                                                    background-color: {{ $submission->color ?? '#64748b' }}20;
                                                    padding: 4px 10px;
                                                    border-radius: 12px;
                                                    font-size: 12px;
                                                    font-weight: 600;
                                                "
                                            >

                                                {{ $submission->nama_status ?: 'Belum ditentukan' }}

                                            </span>

                                        </td>

                                        <td class="text-center"
                                        >

                                            @if($submissionId)

                                                <a
                                                    href="{{ route('workflow.detail-pengajuan', ['id' => $submissionId]) }}"
                                                    class="pc-detail-btn"
                                                >

                                                    <i class="fas fa-eye"></i>

                                                    Detail

                                                </a>

                                            @else

                                                <span class="text-muted">

                                                    -

                                                </span>

                                            @endif

                                        </td>

                                    </tr>

                                @endforeach

                            @else

                                <tr>

                                    <td
                                        colspan="5"
                                        class="pc-empty"
                                    >

                                        <i class="fas fa-inbox d-block"></i>

                                        Belum terdapat data pengajuan.

                                    </td>

                                </tr>

                            @endif

                        </tbody>

                    </table>

                </div>

            </div>


            {{-- =================================================
                 INFORMATION
                 ================================================= --}}

            <div class="pc-section-header">

                <div>

                    <div class="pc-section-title">

                        <i class="fas fa-compass"></i>

                        Pusat Layanan

                    </div>

                    <div class="pc-section-caption">

                        Akses cepat ke modul utama Pendis Connect

                    </div>

                </div>

            </div>


            <div class="row mb-4">

                <div class="col-lg-4 mb-3">

                    <div class="pc-info-card">

                        <div
                            class="pc-info-icon"
                            style="background:#ecfdf5;color:#047857;"
                        >

                            <i class="fas fa-file-contract"></i>

                        </div>

                        <div class="pc-info-title">

                            Penyusunan MoU

                        </div>

                        <div class="pc-info-text">

                            Pengelolaan pengajuan penyusunan
                            Nota Kesepahaman secara terstruktur
                            melalui workflow Pendis Connect.

                        </div>

                    </div>

                </div>


                <div class="col-lg-4 mb-3">

                    <div class="pc-info-card">

                        <div
                            class="pc-info-icon"
                            style="background:#eff6ff;color:#2563eb;"
                        >

                            <i class="fas fa-search"></i>

                        </div>

                        <div class="pc-info-title">

                            Telaah MoU & PKS

                        </div>

                        <div class="pc-info-text">

                            Mendukung proses telaah dokumen,
                            reviu substansi, hingga dokumen
                            siap untuk proses berikutnya.

                        </div>

                    </div>

                </div>


                <div class="col-lg-4 mb-3">

                    <div class="pc-info-card">

                        <div
                            class="pc-info-icon"
                            style="background:#f5f3ff;color:#7c3aed;"
                        >

                            <i class="fas fa-archive"></i>

                        </div>

                        <div class="pc-info-title">

                            Repository

                        </div>

                        <div class="pc-info-text">

                            Menjadi pusat penyimpanan dan
                            akses dokumen kerja sama yang
                            telah menyelesaikan proses.

                        </div>

                    </div>

                </div>

            </div>


            {{-- =================================================
                 FOOTER STATUS
                 ================================================= --}}

            <div class="text-center pb-4">

                <small class="text-muted">

                    <i class="fas fa-shield-alt mr-1"></i>

                    Pendis Connect &mdash;

                    Monitoring Workflow Dokumen

                </small>

            </div>

        </div>

    </div>

</div>


@endsection

@section('js')
<script>
    $(function () {

        let requestAktif = null;

        /*
        |--------------------------------------------------------------------------
        | Helper
        |--------------------------------------------------------------------------
        */

        function escapeHtml(value) {

            return $('<div>')
                .text(value == null ? '' : value)
                .html();
        }

        function numberValue(value) {

            const number = parseInt(value, 10);

            return isNaN(number) ? 0 : number;
        }

        /*
        |--------------------------------------------------------------------------
        | Speedometer
        |--------------------------------------------------------------------------
        */

        function updateSpeedometer(total, selesai) {

            total = numberValue(total);
            selesai = numberValue(selesai);

            let percent = 0;

            if (total > 0) {

                percent = Math.round(
                    (selesai / total) * 100
                );

            }

            percent = Math.max(
                0,
                Math.min(100, percent)
            );

            let status = 'Belum Ada Data';

            if (percent >= 80) {

                status = 'Sangat Baik';

            } else if (percent >= 60) {

                status = 'Baik';

            } else if (percent >= 40) {

                status = 'Normal';

            } else if (percent > 0) {

                status = 'Perlu Perhatian';

            }

            $('#speedPercentValue')
                .text(percent);

            $('#speedTotalValue')
                .text(total);

            $('#speedSelesaiValue')
                .text(selesai);

            $('#speedStatusValue')
                .text(status);

            $('#speedGaugeProgress')
                .css(
                    'stroke-dasharray',
                    percent + ' 100'
                );
        }

        /*
        |--------------------------------------------------------------------------
        | Status Badge
        |--------------------------------------------------------------------------
        */

        function statusBadge(submission) {

            const color =
                submission.color || '#64748b';

            const status =
                submission.nama_status ||
                'Belum ditentukan';

            return `
                <span
                    class="pc-status"
                    style="
                        color: ${escapeHtml(color)};
                        background-color: ${escapeHtml(color)}20;
                        padding: 4px 10px;
                        border-radius: 12px;
                        font-size: 12px;
                        font-weight: 600;
                    "
                >
                    ${escapeHtml(status)}
                </span>
            `;
        }

        /*
        |--------------------------------------------------------------------------
        | Pengajuan Terbaru
        |--------------------------------------------------------------------------
        */

        function renderPengajuanTerbaru(items) {

            const $tbody =
                $('#pengajuanTerbaruBody');

            if (!$tbody.length) {

                return;
            }

            if (
                !Array.isArray(items) ||
                items.length === 0
            ) {

                $tbody.html(`
                    <tr>
                        <td
                            colspan="5"
                            class="pc-empty"
                        >
                            <i class="fas fa-inbox d-block"></i>
                            Belum terdapat data pengajuan.
                        </td>
                    </tr>
                `);

                return;
            }

            const detailUrlTemplate =
                $('#pengajuanTerbaruContainer')
                    .attr('data-detail-url') || '';

            let rows = '';

            $.each(
                items,
                function (index, submission) {

                console.log(submission)

                    const submissionId =
                        submission.id || '';

                    const code =
                        submission.code || '-';

                    const judul =
                        submission.judul ||
                        submission.title ||
                        '-';

                    const jenisDokumen =
                        submission.nama_dokumen ||
                        '-';

                    let detailUrl = '';

                    if (
                        submissionId &&
                        detailUrlTemplate
                    ) {

                        detailUrl =
                            detailUrlTemplate.replace(
                                '__ID__',
                                encodeURIComponent(
                                    submissionId
                                )
                            );
                    }

                    rows += `
                        <tr>

                            <td class="text-center">

                                <span class="pc-code">

                                    ${escapeHtml(code)}

                                </span>

                            </td>

                            <td>

                                <div class="pc-title">

                                    ${escapeHtml(judul)}

                                </div>

                            </td>

                            <td class="text-center">

                                ${escapeHtml(jenisDokumen)}

                            </td>

                            <td class="text-center">

                                ${statusBadge(submission)}

                            </td>

                            <td class="text-center">

                                ${
                                    detailUrl
                                    ? `
                                        <a
                                            href="${detailUrl}"
                                            class="pc-detail-btn"
                                        >
                                            <i class="fas fa-eye"></i>
                                            Detail
                                        </a>
                                    `
                                    : `
                                        <span class="text-muted">
                                            -
                                        </span>
                                    `
                                }

                            </td>

                        </tr>
                    `;
                }
            );

            $tbody.html(rows);
        }

        /*
        |--------------------------------------------------------------------------
        | Update Dashboard
        |--------------------------------------------------------------------------
        */

        function updateDashboard(response) {

            if (
                !response ||
                response.success !== true
            ) {

                toastr.error(
                    'Respons data dashboard tidak valid.'
                );

                return;
            }

            const summary =
                response.summary || {};

            const workflow =
                response.workflow || {};

            /*
            |--------------------------------------------------------------------------
            | Summary
            |--------------------------------------------------------------------------
            */

            const totalPengajuan =
                numberValue(
                    summary.total_pengajuan
                );

            const totalProses =
                numberValue(
                    summary.total_proses
                );

            const totalSelesai =
                numberValue(
                    summary.total_selesai
                );

            $('#totalPengajuanValue')
                .text(totalPengajuan);

            $('#totalProsesValue')
                .text(totalProses);

            $('#totalSelesaiValue')
                .text(totalSelesai);

            /*
            |--------------------------------------------------------------------------
            | Report
            |--------------------------------------------------------------------------
            */

            $('#reportPengajuanBaruValue')
                .text(
                    numberValue(
                        workflow.pengajuan_baru
                    )
                );

            $('#reportVerifikasiOkhValue')
                .text(
                    numberValue(
                        workflow.verifikasi_okh
                    )
                );

            $('#reportReviewValue')
                .text(
                    numberValue(
                        workflow.review
                    )
                );

            $('#reportPersetujuanValue')
                .text(
                    numberValue(
                        workflow.persetujuan
                    )
                );

            /*
            |--------------------------------------------------------------------------
            | Workflow
            |--------------------------------------------------------------------------
            */

            $('#workflowPengajuanBaruValue')
                .text(
                    numberValue(
                        workflow.pengajuan_baru
                    )
                );

            $('#workflowVerifikasiOkhValue')
                .text(
                    numberValue(
                        workflow.verifikasi_okh
                    )
                );

            $('#workflowReviewValue')
                .text(
                    numberValue(
                        workflow.review
                    )
                );

            $('#workflowPersetujuanValue')
                .text(
                    numberValue(
                        workflow.persetujuan
                    )
                );

            $('#workflowSelesaiValue')
                .text(
                    numberValue(
                        workflow.selesai
                    )
                );

            /*
            |--------------------------------------------------------------------------
            | Speedometer
            |--------------------------------------------------------------------------
            */

            updateSpeedometer(
                totalPengajuan,
                totalSelesai
            );

            /*
            |--------------------------------------------------------------------------
            | Table
            |--------------------------------------------------------------------------
            */

            renderPengajuanTerbaru(
                response.pengajuan_terbaru || []
            );
        }

        /*
        |--------------------------------------------------------------------------
        | FILTER UNIT KERJA
        |--------------------------------------------------------------------------
        */

        $('#filterUnitKerja').on(
            'change',
            function () {

                const $select =
                    $(this);

                const unitId =
                    $select.val();

                const unitName =
                    $select
                        .find(':selected')
                        .data('unit-name') || '';

                /*
                |--------------------------------------------------------------------------
                | Batalkan request sebelumnya
                |--------------------------------------------------------------------------
                */

                if (requestAktif) {

                    requestAktif.abort();

                }

                $('#filterLoading')
                    .prop(
                        'hidden',
                        false
                    );

                $select.prop(
                    'disabled',
                    true
                );

                /*
                |--------------------------------------------------------------------------
                | AJAX
                |--------------------------------------------------------------------------
                |
                | Tetap menggunakan /home.
                | URL browser tidak berubah.
                |--------------------------------------------------------------------------
                */

                requestAktif = $.ajax({

                    url: '{{ url('/home') }}',

                    type: 'GET',

                    cache: false,

                    dataType: 'json',

                    data: {

                        unit_kerja_id:
                            unitId,

                        unit_kerja_name:
                            unitName

                    },

                    headers: {

                        'X-Requested-With':
                            'XMLHttpRequest'

                    }

                })

                .done(
                    function (response) {

                        updateDashboard(
                            response
                        );

                    }
                )

                .fail(
                    function (
                        xhr,
                        status,
                        error
                    ) {

                        if (
                            status === 'abort'
                        ) {

                            return;
                        }

                        console.error(
                            'Dashboard AJAX Error:',
                            xhr.status,
                            error,
                            xhr.responseText
                        );

                        toastr.error(
                            'Data dashboard gagal dimuat. Silakan coba kembali.'
                        );
                    }
                )

                .always(
                    function () {

                        $('#filterLoading')
                            .prop(
                                'hidden',
                                true
                            );

                        $select.prop(
                            'disabled',
                            false
                        );

                        requestAktif = null;

                    }
                );
            }
        );

    });
</script>
@endsection