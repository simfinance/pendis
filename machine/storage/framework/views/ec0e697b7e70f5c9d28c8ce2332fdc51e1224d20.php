

<?php $__env->startSection('header'); ?>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>

<style>
    /* =========================================================
       PENDIS CONNECT - SMART HI-TECH DASHBOARD (LIGHT)
       ========================================================= */

    .pc-dashboard
    {
        --pc-ink: #06241c;
        --pc-text: #12372d;
        --pc-mute: #5a7a6e;
        --pc-green: #047857;
        --pc-teal: #0e7490;
        --pc-cyan: #06b6d4;
        --pc-line: rgba(14, 116, 144, .16);
        --pc-mono: 'JetBrains Mono', ui-monospace, monospace;
        position: relative;
        min-height: calc(100vh - 57px);
        font-family: 'Space Grotesk', system-ui, sans-serif;
        font-size: 13px;
        color: var(--pc-text);
        -webkit-font-smoothing: antialiased;
        overflow: hidden;
    }

    .content-wrapper.pc-dashboard
    {
        background:
            radial-gradient(800px 380px at 95% 0%, rgba(6, 182, 212, .16), transparent 65%),
            radial-gradient(700px 380px at 0% 15%, rgba(52, 211, 153, .16), transparent 65%),
            #eef6f5 !important;
    }

    .pc-grid-bg
    {
        position: absolute;
        top: 0;
        right: 0;
        bottom: 0;
        left: 0;
        pointer-events: none;
        background-image:
            linear-gradient(rgba(14, 116, 144, .065) 1px, transparent 1px),
            linear-gradient(90deg, rgba(14, 116, 144, .065) 1px, transparent 1px);
        background-size: 28px 28px;
    }

    .pc-dashboard .content-header,
    .pc-dashboard .content
    {
        position: relative;
        z-index: 2;
    }

    /* HEADER */

    .pc-page-title
    {
        display: flex;
        align-items: center;
        gap: 11px;
    }

    .pc-page-icon
    {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 38px;
        height: 38px;
        color: #fff;
        background: linear-gradient(135deg, #047857, #0e7490);
        border-radius: 11px;
        box-shadow: 0 0 0 4px rgba(6, 182, 212, .14);
        font-size: 15px;
    }

    .pc-page-title h1
    {
        margin: 0;
        color: var(--pc-ink);
        font-size: 20px !important;
        font-weight: 600;
        letter-spacing: -.2px;
    }

    .pc-page-subtitle
    {
        color: var(--pc-mute);
        font-family: var(--pc-mono);
        font-size: 10.5px;
    }

    .pc-dashboard .breadcrumb
    {
        background: transparent;
        font-size: 12px;
    }

    .pc-dashboard .breadcrumb a
    {
        color: var(--pc-teal);
    }

    /* HERO */

    .pc-hero
    {
        position: relative;
        overflow: hidden;
        padding: 20px 22px;
        background: linear-gradient(120deg, #fff 0%, #effcf7 55%, #e4f8fd 100%);
        border: 1px solid rgba(6, 182, 212, .35);
        border-radius: 18px;
        box-shadow: 0 0 0 4px rgba(6, 182, 212, .07), 0 22px 44px -30px rgba(6, 36, 28, .55);
    }

    .pc-hero::before
    {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 35%;
        height: 2px;
        background: linear-gradient(90deg, transparent, #06b6d4, #34d399, transparent);
        animation: pc-scan 3.5s linear infinite;
    }

    @keyframes  pc-scan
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

    .pc-hero-content
    {
        position: relative;
        z-index: 3;
    }

    .pc-status-chip
    {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 4px 10px;
        color: var(--pc-green);
        background: #fff;
        border: 1px solid rgba(4, 120, 87, .25);
        border-radius: 999px;
        font-family: var(--pc-mono);
        font-size: 10px;
    }

    .pc-status-dot
    {
        width: 7px;
        height: 7px;
        background: #10b981;
        border-radius: 50%;
        animation: pc-pulse 1.6s ease-out infinite;
    }

    @keyframes  pc-pulse
    {
        from
        {
            box-shadow: 0 0 0 0 rgba(16, 185, 129, .55);
        }

        to
        {
            box-shadow: 0 0 0 8px rgba(16, 185, 129, 0);
        }
    }

    .pc-clock
    {
        display: inline-block;
        margin-left: 8px;
        color: var(--pc-teal);
        font-family: var(--pc-mono);
        font-size: 10.5px;
    }

    .pc-hero-title
    {
        margin: 11px 0 3px;
        color: var(--pc-ink);
        font-size: 18px;
        font-weight: 600;
    }

    .pc-hero-text
    {
        max-width: 640px;
        margin: 0;
        color: var(--pc-mute);
        line-height: 1.65;
    }

    .pc-hero-orb
    {
        position: absolute;
        right: 40px;
        bottom: -95px;
        width: 210px;
        height: 210px;
        border: 1px dashed rgba(14, 116, 144, .35);
        border-radius: 50%;
        box-shadow: 0 0 0 22px rgba(6, 182, 212, .06), 0 0 0 46px rgba(52, 211, 153, .05);
    }

    .pc-insight
    {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        margin-top: 13px;
    }

    .pc-insight-item
    {
        padding: 6px 11px;
        background: #fff;
        border: 1px solid var(--pc-line);
        border-radius: 9px;
        font-size: 11.5px;
    }

    .pc-insight-item i
    {
        margin-right: 6px;
        color: var(--pc-teal);
    }

    .pc-insight-item strong
    {
        color: var(--pc-ink);
        font-weight: 600;
    }

    /* SECTION TITLE */

    .pc-section-header
    {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 10px;
        margin: 22px 0 11px;
    }

    .pc-section-title
    {
        display: flex;
        align-items: center;
        gap: 8px;
        color: var(--pc-ink);
        font-size: 14.5px;
        font-weight: 600;
    }

    .pc-section-title i
    {
        color: var(--pc-teal);
    }

    .pc-section-caption
    {
        color: var(--pc-mute);
        font-size: 11.5px;
    }

    /* PANEL */

    .pc-kpi,
    .pc-speed-card,
    .pc-report-card,
    .pc-workflow-card,
    .pc-table-card,
    .pc-info-card,
    .pc-filter-card
    {
        background: rgba(255, 255, 255, .94);
        border: 1px solid var(--pc-line);
        border-radius: 14px;
        box-shadow: 0 16px 34px -28px rgba(6, 36, 28, .55);
    }

    /* KPI */

    .pc-kpi
    {
        --tone: #0e7490;
        --tone-soft: #e0f5fa;
        position: relative;
        overflow: hidden;
        height: 100%;
        padding: 15px 16px;
        transition: transform .2s, box-shadow .2s, border-color .2s;
    }

    .pc-kpi::after
    {
        content: '';
        position: absolute;
        right: 0;
        bottom: 0;
        left: 0;
        height: 2px;
        background: linear-gradient(90deg, var(--tone), transparent);
    }

    .pc-kpi:hover
    {
        transform: translateY(-3px);
        border-color: var(--tone);
        box-shadow: 0 0 0 3px var(--tone-soft), 0 18px 32px -24px rgba(6, 36, 28, .5);
    }

    .pc-kpi-blue
    {
        --tone: #0e7490;
        --tone-soft: #e0f5fa;
    }

    .pc-kpi-orange
    {
        --tone: #b45309;
        --tone-soft: #fef3c7;
    }

    .pc-kpi-green
    {
        --tone: #047857;
        --tone-soft: #d1fae5;
    }

    .pc-kpi-red
    {
        --tone: #b91c1c;
        --tone-soft: #fee2e2;
    }

    .pc-kpi-icon
    {
        position: absolute;
        top: 14px;
        right: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        width: 34px;
        height: 34px;
        color: var(--tone);
        background: var(--tone-soft);
        border-radius: 10px;
    }

    .pc-kpi-label
    {
        padding-right: 42px;
        color: var(--pc-mute);
        font-size: 12px !important;
        font-weight: 500;
    }

    .pc-kpi-value
    {
        margin-top: 5px;
        color: var(--pc-ink);
        font-family: var(--pc-mono);
        font-size: 24px !important;
        font-weight: 500;
        line-height: 1.2;
    }

    .pc-meter
    {
        overflow: hidden;
        height: 4px;
        margin-top: 9px;
        background: #e6efed;
        border-radius: 99px;
    }

    .pc-meter span
    {
        display: block;
        width: 0;
        height: 100%;
        background: var(--tone, #0e7490);
        border-radius: 99px;
        transition: width .7s ease;
    }

    .pc-meter-text
    {
        margin-top: 5px;
        color: var(--pc-mute);
        font-size: 10.5px;
    }

    /* SPEEDOMETER */

    .pc-speed-card
    {
        position: relative;
        overflow: hidden;
        height: 100%;
        min-height: 310px;
    }

    .pc-speed-header
    {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 15px 18px 0;
    }

    .pc-speed-title,
    .pc-report-title,
    .pc-filter-title
    {
        color: var(--pc-ink);
        font-size: 13.5px;
        font-weight: 600;
    }

    .pc-speed-subtitle,
    .pc-report-subtitle
    {
        margin-top: 2px;
        color: var(--pc-mute);
        font-size: 11px;
    }

    .pc-live
    {
        padding: 3px 8px;
        color: var(--pc-teal);
        background: #e0f5fa;
        border-radius: 6px;
        font-family: var(--pc-mono);
        font-size: 9.5px;
    }

    .pc-gauge
    {
        position: relative;
        overflow: hidden;
        width: 250px;
        height: 145px;
        margin: 26px auto 0;
    }

    .pc-gauge-svg
    {
        position: absolute;
        top: 0;
        left: 0;
        width: 250px;
        height: 145px;
        overflow: visible;
    }

    .pc-gauge-track
    {
        fill: none;
        stroke: #e3eeec;
        stroke-width: 15;
    }

    .pc-gauge-progress
    {
        fill: none;
        stroke: url(#speedGaugeGradient);
        stroke-width: 15;
        transition: stroke-dasharray .6s ease;
    }

    .pc-gauge-inner
    {
        display: none;
    }

    .pc-gauge-center
    {
        position: absolute;
        bottom: 7px;
        left: 50%;
        z-index: 3;
        width: 160px;
        text-align: center;
        transform: translateX(-50%);
    }

    .pc-gauge-value
    {
        color: var(--pc-ink);
        font-family: var(--pc-mono);
        font-size: 29px;
        font-weight: 500;
        line-height: 1;
    }

    .pc-gauge-percent
    {
        color: var(--pc-teal);
        font-size: 15px;
    }

    .pc-gauge-label
    {
        margin-top: 5px;
        color: var(--pc-mute);
        font-size: 10.5px;
    }

    .pc-gauge-status
    {
        margin-top: 4px;
        color: var(--pc-green);
        font-size: 12px;
        font-weight: 600;
        text-align: center;
    }

    .pc-speed-footer
    {
        position: absolute;
        right: 18px;
        bottom: 14px;
        left: 18px;
        display: flex;
        justify-content: space-between;
        padding-top: 10px;
        color: var(--pc-mute);
        border-top: 1px dashed var(--pc-line);
        font-size: 11px;
    }

    /* REPORT */

    .pc-report-card
    {
        overflow: hidden;
        height: 100%;
    }

    .pc-report-header
    {
        padding: 14px 18px;
        border-bottom: 1px solid var(--pc-line);
    }

    .pc-report-row
    {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        padding: 10px 18px;
        border-bottom: 1px solid #edf4f3;
    }

    .pc-report-row:last-child
    {
        border-bottom: 0;
    }

    .pc-report-row .pc-meter
    {
        flex-basis: 100%;
        margin-top: 7px;
    }

    .pc-report-row .pc-meter span
    {
        background: linear-gradient(90deg, #059669, #06b6d4);
    }

    .pc-report-left
    {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .pc-report-icon
    {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 30px;
        height: 30px;
        color: var(--pc-teal);
        background: #e0f5fa;
        border-radius: 8px;
        font-size: 11px;
    }

    .pc-report-name
    {
        color: var(--pc-ink);
        font-size: 12.5px;
        font-weight: 600;
    }

    .pc-report-description
    {
        color: var(--pc-mute);
        font-size: 10.5px;
    }

    .pc-report-number
    {
        color: var(--pc-ink);
        font-family: var(--pc-mono);
        font-size: 15px;
        font-weight: 500;
    }

    /* WORKFLOW */

    .pc-workflow-card
    {
        overflow-x: auto;
        padding: 18px 12px;
    }

    .pc-workflow
    {
        display: flex;
        counter-reset: pc-step;
    }

    .pc-workflow-line
    {
        display: none;
    }

    .pc-workflow-item
    {
        position: relative;
        flex: 1 0 135px;
        padding: 0 6px;
        text-align: center;
        counter-increment: pc-step;
    }

    .pc-workflow-item::after
    {
        content: '';
        position: absolute;
        top: 19px;
        left: calc(50% + 27px);
        width: calc(100% - 54px);
        height: 2px;
        background: linear-gradient(90deg, #059669, #06b6d4);
        opacity: .45;
    }

    .pc-workflow-item:last-child::after
    {
        display: none;
    }

    .pc-workflow-node
    {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 40px;
        height: 40px;
        margin: 0 auto 8px;
        color: var(--pc-teal);
        background: #fff;
        border: 2px solid #06b6d4;
        border-radius: 12px;
        box-shadow: 0 0 0 4px rgba(6, 182, 212, .12);
    }

    .pc-workflow-node i
    {
        display: none;
    }

    .pc-workflow-node::before
    {
        content: counter(pc-step, decimal-leading-zero);
        font-family: var(--pc-mono);
        font-size: 12px;
    }

    .pc-workflow-title
    {
        min-height: 32px;
        color: var(--pc-ink);
        font-size: 11.5px !important;
        font-weight: 600;
    }

    .pc-workflow-count
    {
        display: inline-block;
        min-width: 32px;
        padding: 2px 9px;
        color: var(--pc-teal);
        background: #e0f5fa;
        border-radius: 999px;
        font-family: var(--pc-mono);
        font-size: 11.5px !important;
    }

    .pc-workflow-item.is-peak .pc-workflow-node
    {
        color: #b45309;
        border-color: #f59e0b;
        box-shadow: 0 0 0 4px rgba(245, 158, 11, .18), 0 0 18px rgba(245, 158, 11, .4);
    }

    .pc-workflow-item.is-peak .pc-workflow-count
    {
        color: #92400e;
        background: #fef3c7;
    }

    /* TABLE */

    .pc-table-card
    {
        overflow: hidden;
    }

    .pc-table-card .table
    {
        margin-bottom: 0;
    }

    .pc-table-card .table thead th
    {
        padding: 10px 14px;
        color: #3d6558;
        background: #e5f4f1;
        border-top: 0;
        border-bottom: 1px solid var(--pc-line);
        font-family: var(--pc-mono);
        font-size: 10.5px !important;
        font-weight: 500;
        white-space: nowrap;
    }

    .pc-table-card .table td
    {
        padding: 11px 14px;
        color: var(--pc-text);
        border-top: 1px solid #edf4f3;
        font-size: 12.5px !important;
        vertical-align: middle;
    }

    .pc-table-card .table tbody tr:hover td
    {
        background: rgba(6, 182, 212, .06);
    }

    .pc-code
    {
        display: inline-block;
        padding: 3px 8px;
        color: var(--pc-teal);
        background: #eef8fa;
        border: 1px solid var(--pc-line);
        border-radius: 6px;
        font-family: var(--pc-mono);
        font-size: 11px;
        white-space: nowrap;
    }

    .pc-title
    {
        color: var(--pc-ink);
        font-weight: 600;
    }

    .pc-status
    {
        display: inline-block;
        padding: 3px 9px;
        border-radius: 999px;
        font-size: 11px !important;
        font-weight: 600;
        white-space: nowrap;
    }

    .pc-dashboard a.pc-detail-btn
    {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 5px 10px;
        color: #fff !important;
        background: linear-gradient(135deg, #047857, #0e7490);
        border-radius: 8px;
        font-size: 11.5px;
        font-weight: 600;
        text-decoration: none !important;
        white-space: nowrap;
    }

    .pc-dashboard a.pc-detail-btn:hover
    {
        box-shadow: 0 0 0 3px rgba(6, 182, 212, .25);
    }

    .pc-search
    {
        position: relative;
        width: 250px;
        max-width: 100%;
    }

    .pc-search i
    {
        position: absolute;
        top: 50%;
        left: 11px;
        color: var(--pc-mute);
        font-size: 11px;
        transform: translateY(-50%);
    }

    .pc-search input
    {
        width: 100%;
        height: 32px;
        padding: 5px 10px 5px 30px;
        color: var(--pc-ink);
        background: #fff;
        border: 1px solid rgba(14, 116, 144, .3);
        border-radius: 9px;
        font-family: inherit;
        font-size: 12px;
    }

    .pc-search input:focus,
    .pc-filter-control select:focus
    {
        border-color: var(--pc-cyan);
        outline: 0;
        box-shadow: 0 0 0 3px rgba(6, 182, 212, .18);
    }

    /* INFO CARDS */

    .pc-info-card
    {
        height: 100%;
        padding: 15px 16px;
        transition: transform .2s, border-color .2s;
    }

    .pc-info-card:hover
    {
        transform: translateY(-3px);
        border-color: var(--pc-cyan);
    }

    .pc-info-icon
    {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 34px;
        height: 34px;
        margin-bottom: 9px;
        border-radius: 10px;
    }

    .pc-info-title
    {
        color: var(--pc-ink);
        font-size: 13px;
        font-weight: 600;
    }

    .pc-info-text
    {
        margin-top: 3px;
        color: var(--pc-mute);
        font-size: 12px;
        line-height: 1.6;
    }

    /* EMPTY */

    .pc-empty
    {
        padding: 30px 20px !important;
        color: var(--pc-mute) !important;
        text-align: center;
    }

    .pc-empty i
    {
        margin-bottom: 8px;
        font-size: 24px;
    }

    /* FILTER */

    .pc-filter-card
    {
        padding: 13px 18px;
    }

    .pc-filter-control
    {
        width: 100%;
        max-width: 340px;
    }

    .pc-filter-control select
    {
        min-height: 36px;
        color: var(--pc-ink);
        border: 1px solid rgba(14, 116, 144, .3);
        border-radius: 9px;
        font-size: 12.5px;
        font-weight: 500;
    }

    .pc-filter-loading
    {
        margin-top: 10px;
        color: var(--pc-teal);
        font-size: 12px;
    }

    /* RESPONSIVE */

    @media (max-width: 767px)
    {
        .pc-hero
        {
            padding: 16px;
        }

        .pc-hero-orb
        {
            display: none;
        }

        .pc-clock
        {
            display: block;
            margin: 7px 0 0;
        }

        .pc-filter-control
        {
            max-width: 100%;
        }

        .pc-search
        {
            width: 100%;
        }
    }

    @media (prefers-reduced-motion: reduce)
    {
        .pc-dashboard *,
        .pc-dashboard *::before,
        .pc-dashboard *::after
        {
            animation: none !important;
            transition: none !important;
        }
    }
</style>

<div class="content-wrapper pc-dashboard">

    <div class="pc-grid-bg"></div>

    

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

            

            <div class="pc-hero mb-4">

                <div class="pc-hero-content">

                    <div class="pc-status-chip">

                        <span class="pc-status-dot"></span>

                        SYSTEM ONLINE

                    </div>

                    <span class="pc-clock" id="pcClock"></span>

                    <div class="pc-hero-title">

                        Selamat datang,

                        <?php echo e(Auth::user()->nama ?? Auth::user()->name ?? 'Pengguna'); ?>


                    </div>

                    <p class="pc-hero-text">

                        Pantau seluruh proses pengajuan dokumen kerja sama
                        melalui satu pusat kendali. Dashboard ini menyajikan
                        kondisi pengajuan, progres workflow, serta indikator
                        efektivitas penyelesaian secara ringkas.

                    </p>

                    <div class="pc-insight">
                        <div class="pc-insight-item">
                            <i class="fas fa-hourglass-half"></i>
                            Antrean terbanyak:
                            <strong id="insightPeak">-</strong>
                        </div>
                        <div class="pc-insight-item">
                            <i class="fas fa-times-circle"></i>
                            Tingkat penolakan:
                            <strong id="insightReject">-</strong>
                        </div>
                    </div>

                </div>

                <div class="pc-hero-orb"></div>

            </div>


            

            <div class="pc-filter-card mb-4">

                <div class="d-flex flex-wrap align-items-center justify-content-between">

                    <div class="mb-2 mb-md-0">

                        <div class="pc-filter-title">

                            <i class="fas fa-filter mr-2"></i>

                            Filter Divisi

                        </div>

                        <small class="text-muted">

                            Pilih divisi untuk melihat data pengajuan

                        </small>

                    </div>

                    <div class="pc-filter-control">

                        <select id="filterDivisi" class="form-control">

                            <option value="">

                                Semua Divisi

                            </option>

                            <?php $__currentLoopData = $divisi; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $unit): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

                                <option
                                    value="<?php echo e($unit->id); ?>"
                                    data-divisi-name="<?php echo e($unit->nama_divisi); ?>"
                                    <?php echo e(isset($selectedDivisiId) && (string) $selectedDivisiId === (string) $unit->id ? 'selected' : ''); ?>

                                >

                                    <?php echo e($unit->nama_divisi); ?>


                                </option>

                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                        </select>

                    </div>

                </div>

                <div id="filterLoading" class="pc-filter-loading" hidden>

                    <span class="spinner-border spinner-border-sm mr-2"></span>

                    Memuat data...

                </div>

            </div>


            

            <div class="row">

                <div class="col-lg-3 col-md-6 mb-3">

                    <div class="pc-kpi pc-kpi-blue">

                        <div class="pc-kpi-icon">

                            <i class="fas fa-paper-plane"></i>

                        </div>

                        <div class="pc-kpi-label">

                            Total Pengajuan

                        </div>

                        <div class="pc-kpi-value">

                            <span id="totalPengajuanValue">

                                <?php echo e(isset($total_pengajuan) ? $total_pengajuan : 0); ?>


                            </span>

                        </div>

                        <div class="pc-meter">
                            <span id="meterTotal"></span>
                        </div>

                        <div class="pc-meter-text">
                            Seluruh pengajuan sesuai filter
                        </div>

                    </div>

                </div>


                <div class="col-lg-3 col-md-6 mb-3">

                    <div class="pc-kpi pc-kpi-orange">

                        <div class="pc-kpi-icon">

                            <i class="fas fa-sync-alt"></i>

                        </div>

                        <div class="pc-kpi-label">

                            Sedang Diproses

                        </div>

                        <div class="pc-kpi-value">

                            <span id="totalProsesValue">

                                <?php echo e(isset($total_proses) ? $total_proses : 0); ?>


                            </span>

                        </div>

                        <div class="pc-meter">
                            <span id="meterProses"></span>
                        </div>

                        <div class="pc-meter-text">
                            <span id="shareProses">0%</span>
                            dari total pengajuan
                        </div>

                    </div>

                </div>


                <div class="col-lg-3 col-md-6 mb-3">

                    <div class="pc-kpi pc-kpi-green">

                        <div class="pc-kpi-icon">

                            <i class="fas fa-check-circle"></i>

                        </div>

                        <div class="pc-kpi-label">

                            Selesai / Disetujui

                        </div>

                        <div class="pc-kpi-value">

                            <span id="totalSelesaiValue">

                                <?php echo e(isset($total_selesai) ? $total_selesai : 0); ?>


                            </span>

                        </div>

                        <div class="pc-meter">
                            <span id="meterSelesai"></span>
                        </div>

                        <div class="pc-meter-text">
                            <span id="shareSelesai">0%</span>
                            dari total pengajuan
                        </div>

                    </div>

                </div>

                <div class="col-lg-3 col-md-6 mb-3">

                    <div class="pc-kpi pc-kpi-red">

                        <div class="pc-kpi-icon">

                            <i class="fas fa-times-circle"></i>

                        </div>

                        <div class="pc-kpi-label">

                            Ditolak

                        </div>

                        <div class="pc-kpi-value">

                            <span id="totalDitolakValue">

                                <?php echo e(isset($total_ditolak) ? $total_ditolak : 0); ?>


                            </span>

                        </div>

                        <div class="pc-meter">
                            <span id="meterDitolak"></span>
                        </div>

                        <div class="pc-meter-text">
                            <span id="shareDitolak">0%</span>
                            dari total pengajuan
                        </div>

                    </div>

                </div>

            </div>


            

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

                

                <div class="col-lg-5 mb-4">

                    <?php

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

                    ?>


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
                                    style="stroke-dasharray: <?php echo e($speedPercent); ?> 100;"
                                />

                            </svg>


                            <div class="pc-gauge-inner"></div>


                            <div class="pc-gauge-center">

                                <div class="pc-gauge-value">

                                    <span id="speedPercentValue">

                                        <?php echo e($speedPercent); ?>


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

                                <?php echo e($speedStatus); ?>


                            </span>

                        </div>


                        <div class="pc-speed-footer">

                            <span>

                                <i class="fas fa-folder mr-1"></i>

                                <span id="speedTotalValue">

                                    <?php echo e($speedTotal); ?>


                                </span>

                                total

                            </span>

                            <span>

                                <i class="fas fa-check mr-1"></i>

                                <span id="speedSelesaiValue">

                                    <?php echo e($speedSelesai); ?>


                                </span>

                                selesai

                            </span>

                        </div>

                    </div>

                </div>


                

                <div class="col-lg-7 mb-4">
                    <div class="pc-report-card">
                        <div class="pc-report-header">
                            <div class="pc-report-title">
                                Ringkasan Laporan Proses
                            </div>

                            <div class="pc-report-subtitle">
                                Distribusi pengajuan berdasarkan tahapan konfigurasi workflow
                            </div>
                        </div>

                        <div id="reportWorkflowSteps">
                            <?php $__empty_1 = true; $__currentLoopData = $workflow_steps; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $step): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <div class="pc-report-row">
                                    <div class="pc-report-left">
                                        <div class="pc-report-icon">
                                            <i class="fas fa-stream"></i>
                                        </div>

                                        <div>
                                            <div class="pc-report-name">
                                                <?php echo e($step->nama_tahapan); ?>

                                            </div>

                                            <div class="pc-report-description">
                                                Pengajuan pada tahap ini
                                            </div>
                                        </div>
                                    </div>

                                    <div class="pc-report-number">
                                        <span id="reportWorkflowStepValue-<?php echo e($step->id); ?>">
                                            <?php echo e($step->jumlah); ?>

                                        </span>
                                    </div>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <div class="pc-report-row">
                                    <div class="pc-report-description">
                                        Belum ada tahapan workflow yang dikonfigurasi.
                                    </div>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>

            

            <div class="pc-section-header">
                <div>
                    <div class="pc-section-title">
                        <i class="fas fa-project-diagram"></i>
                        Workflow Command Center
                    </div>

                    <div class="pc-section-caption">
                        Posisi pengajuan pada tahapan yang telah dikonfigurasi
                    </div>
                </div>
            </div>

            <div class="pc-workflow-card mb-4">
                <div class="pc-workflow" id="workflowStepsContainer">
                    <div class="pc-workflow-line"></div>

                    <?php $__empty_1 = true; $__currentLoopData = $workflow_steps; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $step): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <div class="pc-workflow-item">
                            <div class="pc-workflow-node pc-node-blue">
                                <i class="fas fa-stream"></i>
                            </div>

                            <div class="pc-workflow-title">
                                <?php echo e($step->nama_tahapan); ?>

                            </div>

                            <span class="pc-workflow-count">
                                <span id="workflowStepValue-<?php echo e($step->id); ?>">
                                    <?php echo e($step->jumlah); ?>

                                </span>
                            </span>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <div class="pc-workflow-item">
                            <div class="pc-workflow-title">
                                Belum ada tahapan workflow.
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>


            

            <div class="pc-section-header">

                <div>

                    <div class="pc-section-title">

                        <i class="fas fa-layer-group"></i>

                        Pengajuan Terbaru

                    </div>

                    <div class="pc-section-caption">

                        Aktivitas terbaru beserta pemohon, unit kerja, jenis pengajuan, dan status proses

                    </div>

                </div>

                <div class="pc-search">
                    <i class="fas fa-search"></i>
                    <input type="text" id="searchPengajuan" placeholder="Cari di daftar terbaru..." autocomplete="off" aria-label="Cari pengajuan terbaru">
                </div>

            </div>


            <div
                class="pc-table-card mb-4"
                id="pengajuanTerbaruContainer"
                data-detail-url="<?php echo e(route('workflow.detail-pengajuan', ['id' => '__ID__'])); ?>"
            >

                <div class="table-responsive">

                    <table class="table">

                        <thead>

                            <tr>

                                <th class="text-center">Kode</th>

                                <th>Judul Pengajuan</th>

                                <th>Pemohon / Divisi</th>

                                <th>Tipe Pengajuan</th>

                                <th>Jenis Dokumen</th>

                                <th class="text-center">Status</th>

                                <th class="text-center">Tanggal</th>

                                <th class="text-center">Aksi</th>

                            </tr>

                        </thead>


                        <tbody id="pengajuanTerbaruBody">

                            <?php $__empty_1 = true; $__currentLoopData = $pengajuan_terbaru; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $submission): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>

                                <tr>

                                    <td class="text-center">

                                        <span class="pc-code">

                                            <?php echo e($submission->code ?? '-'); ?>


                                        </span>

                                    </td>

                                    <td>

                                        <div class="pc-title">

                                            <?php echo e($submission->judul ?? $submission->title ?? '-'); ?>


                                        </div>

                                    </td>

                                    <td>

                                        <div class="pc-title">

                                            <?php echo e($submission->nama_pemohon ?? '-'); ?>


                                        </div>

                                        <small class="text-muted">

                                            <?php echo e($submission->nama_divisi ?? 'Divisi tidak tersedia'); ?>


                                        </small>

                                    </td>

                                    <td>

                                        <?php echo e($submission->nama_pengajuan ?? '-'); ?>


                                    </td>

                                    <td>

                                        <?php echo e($submission->nama_dokumen ?? '-'); ?>


                                    </td>

                                    <td class="text-center">

                                        <span
                                            class="pc-status"
                                            style="
                                                color: <?php echo e($submission->color ?? '#64748b'); ?>;
                                                background-color: <?php echo e($submission->color ?? '#64748b'); ?>20;
                                            "
                                        >

                                            <?php echo e($submission->nama_status ?: 'Belum ditentukan'); ?>


                                        </span>

                                    </td>

                                    <td class="text-center">

                                        <?php echo e($submission->created_at_label ?? '-'); ?>


                                    </td>

                                    <td class="text-center">

                                        <a
                                            href="<?php echo e(route('workflow.detail-pengajuan', ['id' => $submission->id])); ?>"
                                            class="pc-detail-btn"
                                        >

                                            <i class="fas fa-eye"></i>

                                            Detail

                                        </a>

                                    </td>

                                </tr>

                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>

                                <tr>

                                    <td colspan="8" class="pc-empty">

                                        <i class="fas fa-inbox d-block"></i>

                                        Belum terdapat data pengajuan.

                                    </td>

                                </tr>

                            <?php endif; ?>

                        </tbody>

                    </table>

                </div>

            </div>


            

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


<?php $__env->stopSection(); ?>

<?php $__env->startSection('js'); ?>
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

            const $tbody = $('#pengajuanTerbaruBody');

            if (!$tbody.length) {

                return;
            }

            if (!Array.isArray(items) || items.length === 0) {

                $tbody.html(`
                    <tr>
                        <td colspan="8" class="pc-empty">
                            <i class="fas fa-inbox d-block"></i>
                            Belum terdapat data pengajuan.
                        </td>
                    </tr>
                `);

                return;
            }

            const detailUrlTemplate = $('#pengajuanTerbaruContainer')
                .attr('data-detail-url') || '';

            let rows = '';

            $.each(items, function (index, submission) {

                const submissionId = submission.id || '';
                const code = submission.code || '-';
                const judul = submission.judul || submission.title || '-';
                const pemohon = submission.nama_pemohon || '-';
                const divisi = submission.nama_divisi || 'Divisi tidak tersedia';
                const tipePengajuan = submission.nama_pengajuan || '-';
                const jenisDokumen = submission.nama_dokumen || '-';
                const tanggal = submission.created_at_label || '-';

                let detailUrl = '';

                if (submissionId && detailUrlTemplate) {

                    detailUrl = detailUrlTemplate.replace(
                        '__ID__',
                        encodeURIComponent(submissionId)
                    );
                }

                rows += `
                    <tr>
                        <td class="text-center">
                            <span class="pc-code">${escapeHtml(code)}</span>
                        </td>
                        <td>
                            <div class="pc-title">${escapeHtml(judul)}</div>
                        </td>
                        <td>
                            <div class="pc-title">${escapeHtml(pemohon)}</div>
                            <small class="text-muted">${escapeHtml(divisi)}</small>
                        </td>
                        <td>${escapeHtml(tipePengajuan)}</td>
                        <td>${escapeHtml(jenisDokumen)}</td>
                        <td class="text-center">${statusBadge(submission)}</td>
                        <td class="text-center">${escapeHtml(tanggal)}</td>
                        <td class="text-center">
                            ${detailUrl
                                ? `<a href="${detailUrl}" class="pc-detail-btn"><i class="fas fa-eye"></i> Detail</a>`
                                : '<span class="text-muted">-</span>'}
                        </td>
                    </tr>
                `;
            });

            $tbody.html(rows);
        }

        /*
        |--------------------------------------------------------------------------
        | Update Dashboard
        |--------------------------------------------------------------------------
        */

                    /*
            |--------------------------------------------------------------------------
            | Dynamic Workflow Steps
            |--------------------------------------------------------------------------
            */

            function renderWorkflowSteps(steps)
            {
                let reportRows = '';
                let workflowItems = '<div class="pc-workflow-line"></div>';

                if (!Array.isArray(steps) || steps.length === 0)
                {
                    reportRows = '<div class="pc-report-row"><div class="pc-report-description">Belum ada tahapan workflow yang dikonfigurasi.</div></div>';
                    workflowItems += '<div class="pc-workflow-item"><div class="pc-workflow-title">Belum ada tahapan workflow.</div></div>';
                }
                else
                {
                    $.each(steps, function (index, step)
                    {
                        const stepName = escapeHtml(step.nama_tahapan || 'Tahapan');
                        const stepCount = numberValue(step.jumlah);
                        const stepId = encodeURIComponent(step.id);

                        reportRows += `
                            <div class="pc-report-row">
                                <div class="pc-report-left">
                                    <div class="pc-report-icon">
                                        <i class="fas fa-stream"></i>
                                    </div>
                                    <div>
                                        <div class="pc-report-name">${stepName}</div>
                                        <div class="pc-report-description">Pengajuan pada tahap ini</div>
                                    </div>
                                </div>
                                <div class="pc-report-number">
                                    <span id="reportWorkflowStepValue-${stepId}">${stepCount}</span>
                                </div>
                            </div>
                        `;

                        workflowItems += `
                            <div class="pc-workflow-item">
                                <div class="pc-workflow-node pc-node-blue">
                                    <i class="fas fa-stream"></i>
                                </div>
                                <div class="pc-workflow-title">${stepName}</div>
                                <span class="pc-workflow-count">
                                    <span id="workflowStepValue-${stepId}">${stepCount}</span>
                                </span>
                            </div>
                        `;
                    });
                }

                $('#reportWorkflowSteps').html(reportRows);
                $('#workflowStepsContainer').html(workflowItems);
            }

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

            $('#totalDitolakValue')
                .text(numberValue(summary.total_ditolak));

            renderWorkflowSteps(workflow.steps || []);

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

            refreshInsights();
            filterPengajuan();
        }

        /*
        |--------------------------------------------------------------------------
        | Ringkasan Pintar
        |--------------------------------------------------------------------------
        */

        function percentOf(value, total)
        {
            return total > 0
                ? Math.min(100, Math.round((value / total) * 100))
                : 0;
        }

        function refreshInsights()
        {
            const total = numberValue($.trim($('#totalPengajuanValue').text()));

            $('#meterTotal').css('width', (total > 0 ? 100 : 0) + '%');

            $.each(['Proses', 'Selesai', 'Ditolak'], function (index, key)
            {
                const value = numberValue($.trim($('#total' + key + 'Value').text()));
                const share = percentOf(value, total);

                $('#share' + key).text(share + '%');
                $('#meter' + key).css('width', share + '%');
            });

            const rejected = numberValue($.trim($('#totalDitolakValue').text()));

            $('#insightReject').text(total > 0 ? percentOf(rejected, total) + '%' : 'Belum ada data');

            const $rows = $('#reportWorkflowSteps .pc-report-row').has('.pc-report-number');
            let sum = 0;
            let peak = 0;
            let peakIndex = -1;

            $rows.each(function (index)
            {
                const count = numberValue($.trim($(this).find('.pc-report-number').text()));

                sum += count;

                if (count > peak)
                {
                    peak = count;
                    peakIndex = index;
                }
            });

            $rows.each(function ()
            {
                const count = numberValue($.trim($(this).find('.pc-report-number').text()));

                $(this).find('.pc-meter').remove();
                $(this).append('<div class="pc-meter"><span style="width: ' + percentOf(count, sum) + '%"></span></div>');
            });

            $('#workflowStepsContainer .pc-workflow-item').removeClass('is-peak');

            if (peakIndex < 0)
            {
                $('#insightPeak').text('Tidak ada antrean');

                return;
            }

            $('#workflowStepsContainer .pc-workflow-item').eq(peakIndex).addClass('is-peak');
            $('#insightPeak').text($.trim($rows.eq(peakIndex).find('.pc-report-name').text()) + ' (' + peak + ')');
        }

        function filterPengajuan()
        {
            const keyword = $.trim($('#searchPengajuan').val()).toLowerCase();
            const $rows = $('#pengajuanTerbaruBody tr').not('.pc-search-empty');
            let shown = 0;

            $('#pengajuanTerbaruBody .pc-search-empty').remove();

            $rows.each(function ()
            {
                const match = $(this).text().toLowerCase().indexOf(keyword) > -1;

                $(this).toggle(match);

                if (match)
                {
                    shown++;
                }
            });

            if (shown === 0)
            {
                $('#pengajuanTerbaruBody').append('<tr class="pc-search-empty"><td colspan="8" class="pc-empty">Tidak ada yang cocok dengan pencarian.</td></tr>');
            }
        }

        function updateClock()
        {
            $('#pcClock').text(new Date().toLocaleString('id-ID', {
                weekday: 'long',
                day: 'numeric',
                month: 'long',
                year: 'numeric',
                hour: '2-digit',
                minute: '2-digit'
            }));
        }

        $('#searchPengajuan').on('input', filterPengajuan);

        refreshInsights();
        updateClock();
        setInterval(updateClock, 30000);

        /*
        |--------------------------------------------------------------------------
        | FILTER DIVISI
        |--------------------------------------------------------------------------
        */

        $('#filterDivisi').on(
            'change',
            function () {

                const $select =
                    $(this);

                const divisiId =
                    $select.val();

                const divisiName =
                    $select
                        .find(':selected')
                        .data('divisi-name') || '';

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

                    url: '<?php echo e(url('/home')); ?>',

                    type: 'GET',

                    cache: false,

                    dataType: 'json',

                    data: {

                        divisi_id:
                            divisiId,

                        divisi_name:
                            divisiName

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
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.main', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\pendis\pendis\machine\resources\views/welcome.blade.php ENDPATH**/ ?>