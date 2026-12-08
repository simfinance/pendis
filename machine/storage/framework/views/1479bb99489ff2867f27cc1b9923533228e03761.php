<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Hasil Pelacakan Pengajuan | Pendis Connect</title>

    <meta
        name="description"
        content="Pelacakan status dan riwayat perjalanan pengajuan Pendis Connect."
    >

    
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    
    <link
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"
        rel="stylesheet"
    >

    
    <link
        href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
        rel="stylesheet"
    >

    <style>
        :root {
            --pc-green: #064e3b;
            --pc-green-dark: #043c2c;
            --pc-green-600: #006a37;
            --pc-green-500: #008746;
            --pc-gold: #e8d276;
            --pc-gold-dark: #c9a227;
            --pc-cyan: #18b7c9;
            --pc-bg: #f6faf8;
            --pc-white: #ffffff;
            --pc-text: #10231d;
            --pc-muted: #6e8179;
            --pc-border: #dfece6;
            --pc-success: #087246;
            --pc-warning: #a97708;
            --pc-danger: #b42318;
            --pc-shadow: 0 25px 70px rgba(6, 78, 59, .10);
        }

        * {
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            margin: 0;
            font-family: "Plus Jakarta Sans", sans-serif;
            color: var(--pc-text);
            min-height: 100vh;
            background:
                radial-gradient(circle at 5% 5%, rgba(0, 135, 70, .08), transparent 24%),
                radial-gradient(circle at 95% 10%, rgba(232, 210, 118, .14), transparent 23%),
                linear-gradient(180deg, #fbfefd 0%, var(--pc-bg) 100%);
        }

        /* NAVBAR */
        .pc-navbar {
            position: sticky;
            top: 0;
            z-index: 1000;
            background: rgba(255, 255, 255, .88);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border-bottom: 1px solid rgba(6, 78, 59, .08);
            box-shadow: 0 8px 30px rgba(6, 78, 59, .04);
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            color: var(--pc-text);
            text-decoration: none;
        }

        .brand:hover {
            color: var(--pc-text);
        }

        .brand-icon {
            width: 44px;
            height: 44px;
            border-radius: 14px;
            display: grid;
            place-items: center;
            color: #fff;
            background: linear-gradient(145deg, var(--pc-green), var(--pc-green-500));
            box-shadow: 0 12px 28px rgba(0, 106, 55, .20);
        }

        .brand-name {
            font-size: 1rem;
            font-weight: 800;
            letter-spacing: -.04em;
        }

        .brand-sub {
            color: #7c8b85;
            font-size: .63rem;
            letter-spacing: .03em;
        }

        .back-button {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 15px;
            border-radius: 12px;
            color: var(--pc-green);
            background: #fff;
            border: 1px solid rgba(0, 106, 55, .13);
            text-decoration: none;
            font-size: .75rem;
            font-weight: 800;
            transition: .2s ease;
        }

        .back-button:hover {
            color: #fff;
            background: var(--pc-green);
            transform: translateY(-1px);
        }

        /* HERO */
        .tracking-page {
            position: relative;
            overflow: hidden;
            padding: 75px 0 85px;
        }

        .grid-background {
            position: absolute;
            inset: 0;
            pointer-events: none;
            opacity: .55;
            background-image:
                linear-gradient(rgba(0, 106, 55, .045) 1px, transparent 1px),
                linear-gradient(90deg, rgba(0, 106, 55, .045) 1px, transparent 1px);
            background-size: 45px 45px;
            mask-image: linear-gradient(to bottom, #000, transparent 90%);
        }

        .orb {
            position: absolute;
            border-radius: 50%;
            pointer-events: none;
            filter: blur(2px);
        }

        .orb-green {
            width: 330px;
            height: 330px;
            top: -180px;
            left: -120px;
            background: rgba(0, 135, 70, .09);
        }

        .orb-gold {
            width: 270px;
            height: 270px;
            right: -100px;
            top: 80px;
            background: rgba(232, 210, 118, .12);
        }

        .page-eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            padding: 8px 13px;
            border-radius: 999px;
            color: var(--pc-green-600);
            background: rgba(255, 255, 255, .78);
            border: 1px solid rgba(0, 106, 55, .12);
            box-shadow: 0 8px 25px rgba(6, 78, 59, .05);
            font-size: .68rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: .12em;
        }

        .eyebrow-dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: #11a86b;
            box-shadow: 0 0 0 5px rgba(17, 168, 107, .10);
        }

        .page-title {
            margin-top: 20px;
            margin-bottom: 14px;
            font-size: clamp(2rem, 4vw, 3.6rem);
            line-height: 1.05;
            font-weight: 800;
            letter-spacing: -.055em;
        }

        .page-description {
            max-width: 720px;
            color: var(--pc-muted);
            font-size: .9rem;
            line-height: 1.85;
        }

        /* SEARCH */
        .search-card {
            margin-top: 30px;
            padding: 8px;
            border-radius: 18px;
            background: #fff;
            border: 1px solid rgba(0, 106, 55, .10);
            box-shadow: 0 15px 40px rgba(6, 78, 59, .07);
        }

        .search-card .form-control {
            height: 52px;
            border: 0;
            box-shadow: none;
            font-size: .82rem;
            padding-left: 16px;
        }

        .search-card .form-control:focus {
            box-shadow: none;
        }

        .search-button {
            height: 52px;
            border: 0;
            border-radius: 13px;
            padding: 0 22px;
            color: #fff;
            background: linear-gradient(135deg, var(--pc-green), var(--pc-green-500));
            font-size: .78rem;
            font-weight: 800;
            box-shadow: 0 10px 25px rgba(0, 106, 55, .18);
            transition: .2s ease;
        }

        .search-button:hover {
            filter: brightness(1.08);
            transform: translateY(-1px);
        }

        /* RESULT CONTAINER */
        .result-card {
            position: relative;
            margin-top: 30px;
            overflow: hidden;
            border-radius: 28px;
            border: 1px solid rgba(0, 106, 55, .12);
            background: rgba(255, 255, 255, .88);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            box-shadow: var(--pc-shadow);
        }

        .result-card::before {
            content: "";
            position: absolute;
            left: 0;
            right: 0;
            top: 0;
            height: 4px;
            background: linear-gradient(
                90deg,
                var(--pc-green),
                var(--pc-green-500),
                var(--pc-cyan),
                var(--pc-gold)
            );
        }

        /* RESULT HEADER */
        .result-header {
            padding: 28px 30px;
            border-bottom: 1px solid var(--pc-border);
        }

        .label {
            margin-bottom: 6px;
            color: #84928c;
            font-size: .64rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: .12em;
        }

        .tracking-code {
            color: var(--pc-green);
            font-size: 1.35rem;
            font-weight: 800;
            letter-spacing: .02em;
            word-break: break-word;
        }

        .status-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 9px 14px;
            border-radius: 999px;
            color: var(--pc-success);
            background: #eaf8f0;
            border: 1px solid #ccebd9;
            font-size: .7rem;
            font-weight: 800;
        }

        .status-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: #13a66b;
            box-shadow: 0 0 0 5px rgba(19, 166, 107, .10);
        }

        /* INFO CARDS */
        .result-body {
            padding: 30px;
        }

        .info-card {
            height: 100%;
            padding: 19px;
            border-radius: 18px;
            border: 1px solid var(--pc-border);
            background: linear-gradient(145deg, #ffffff, #f7fbf9);
            transition: .2s ease;
        }

        .info-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 30px rgba(6, 78, 59, .06);
        }

        .info-icon {
            width: 42px;
            height: 42px;
            display: grid;
            place-items: center;
            margin-bottom: 13px;
            border-radius: 13px;
            color: var(--pc-green-600);
            background: #eaf7f0;
        }

        .info-label {
            margin-bottom: 5px;
            color: #84928c;
            font-size: .62rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: .1em;
        }

        .info-value {
            color: #1a3029;
            font-size: .82rem;
            font-weight: 700;
            line-height: 1.55;
            word-break: break-word;
        }

        /* SECTION TITLE */
        .section-heading {
            margin-bottom: 20px;
            color: var(--pc-green);
            font-size: .72rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: .11em;
        }

        /* TIMELINE */
        .timeline {
            position: relative;
            padding-left: 28px;
        }

        .timeline::before {
            content: "";
            position: absolute;
            top: 8px;
            bottom: 8px;
            left: 8px;
            width: 2px;
            background: linear-gradient(var(--pc-green-500), #dcebe5);
        }

        .timeline-item {
            position: relative;
            padding: 0 0 28px 24px;
        }

        .timeline-item:last-child {
            padding-bottom: 0;
        }

        .timeline-node {
            position: absolute;
            left: -1px;
            top: 2px;
            width: 19px;
            height: 19px;
            border-radius: 50%;
            background: #fff;
            border: 4px solid #cbded6;
            z-index: 2;
        }

        .timeline-item.done .timeline-node {
            background: var(--pc-green-600);
            border-color: var(--pc-green-600);
            box-shadow: 0 0 0 6px rgba(0, 106, 55, .08);
        }

        .timeline-item.done .timeline-node::after {
            content: "\f00c";
            position: absolute;
            left: 2px;
            top: 0;
            color: #fff;
            font-family: "Font Awesome 6 Free";
            font-weight: 900;
            font-size: 8px;
        }

        .timeline-item.active .timeline-node {
            border-color: var(--pc-green-500);
            box-shadow: 0 0 0 6px rgba(0, 135, 70, .09);
        }

        .timeline-title {
            margin-bottom: 4px;
            color: #18342a;
            font-size: .83rem;
            font-weight: 800;
        }

        .timeline-meta {
            margin-bottom: 5px;
            color: #8a9993;
            font-size: .67rem;
        }

        .timeline-description {
            color: var(--pc-muted);
            font-size: .75rem;
            line-height: 1.7;
        }

        /* CURRENT STATUS PANEL */
        .current-panel {
            position: relative;
            overflow: hidden;
            padding: 25px;
            border-radius: 22px;
            color: #fff;
            background:
                radial-gradient(circle at 90% 0%, rgba(232, 210, 118, .18), transparent 32%),
                linear-gradient(135deg, var(--pc-green-dark), #075f46 65%, #096f58);
            box-shadow: 0 22px 45px rgba(6, 78, 59, .17);
        }

        .current-panel::before {
            content: "";
            position: absolute;
            width: 250px;
            height: 250px;
            right: -140px;
            bottom: -150px;
            border-radius: 50%;
            border: 1px solid rgba(255, 255, 255, .12);
        }

        .current-label {
            color: #cce8dd;
            font-size: .63rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: .12em;
        }

        .current-title {
            margin: 8px 0;
            color: #fff;
            font-size: 1.18rem;
            font-weight: 800;
        }

        .current-description {
            margin: 0;
            color: #d3e8df;
            font-size: .74rem;
            line-height: 1.75;
        }

        /* NOTICE */
        .notice {
            display: flex;
            gap: 12px;
            margin-top: 14px;
            padding: 16px;
            border-radius: 16px;
            color: #715d20;
            background: #fffaf0;
            border: 1px solid #f1e2b1;
            font-size: .72rem;
            line-height: 1.7;
        }

        .notice i {
            margin-top: 3px;
            color: #b58b19;
        }

        /* NOT FOUND */
        .not-found {
            position: relative;
            overflow: hidden;
            margin-top: 30px;
            padding: 55px 30px;
            text-align: center;
            border-radius: 28px;
            border: 1px solid #f0dfb2;
            background: linear-gradient(145deg, #fffef9, #fffaf0);
            box-shadow: 0 25px 70px rgba(114, 91, 11, .08);
        }

        .not-found::before {
            content: "";
            position: absolute;
            width: 250px;
            height: 250px;
            top: -150px;
            right: -100px;
            border-radius: 50%;
            background: rgba(232, 210, 118, .13);
        }

        .not-found-icon {
            width: 76px;
            height: 76px;
            margin: 0 auto 20px;
            display: grid;
            place-items: center;
            border-radius: 24px;
            color: #a77b09;
            background: rgba(232, 210, 118, .18);
            border: 1px solid rgba(167, 123, 9, .15);
            font-size: 1.55rem;
        }

        .not-found-title {
            margin-bottom: 9px;
            color: #5e4e1c;
            font-size: 1.3rem;
            font-weight: 800;
        }

        .not-found-text {
            max-width: 600px;
            margin: 0 auto;
            color: #87764a;
            font-size: .78rem;
            line-height: 1.8;
        }

        .searched-code {
            display: inline-flex;
            margin-top: 18px;
            padding: 9px 13px;
            border-radius: 10px;
            color: #745b13;
            background: rgba(232, 210, 118, .15);
            border: 1px solid rgba(167, 123, 9, .12);
            font-family: monospace;
            font-size: .78rem;
            font-weight: 700;
        }

        /* RESULT COUNT */
        .result-count {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            margin-top: 22px;
            padding: 9px 14px;
            border: 1px solid rgba(0, 106, 55, .12);
            border-radius: 999px;
            background: rgba(255, 255, 255, .82);
            color: var(--pc-green);
            font-size: .72rem;
            font-weight: 800;
        }

        /* FOOTER */
        .pc-footer {
            padding: 34px 0;
            color: #b9d0c8;
            background: linear-gradient(135deg, #032b20, #052e22);
        }

        .footer-brand {
            color: #fff;
            font-weight: 800;
        }

        .footer-text {
            color: #9ebbb1;
            font-size: .68rem;
        }

        /* RESPONSIVE */
        @media (max-width: 767.98px) {
            .tracking-page {
                padding: 55px 0 65px;
            }

            .result-header,
            .result-body {
                padding: 22px;
            }

            .tracking-code {
                font-size: 1.1rem;
            }

            .status-badge {
                margin-top: 5px;
            }

            .search-card {
                padding: 6px;
            }

            .search-button {
                width: 100%;
                margin-top: 6px;
            }
        }
    </style>
</head>

<body>

<?php
    /*
     * Variabel utama untuk multi-result:
     * $submissions = koleksi hasil pencarian.
     *
     * Fallback di bawah menjaga kompatibilitas apabila controller
     * lama masih mengirim $submission tunggal.
     */
    $searchTerm = $query ?? request('query', request('nomor_tracking', ''));

    $results = $submissions
        ?? (isset($submission) && $submission
            ? collect([$submission])
            : collect());
?>


<nav class="pc-navbar">
    <div class="container">
        <div class="d-flex align-items-center justify-content-between py-2">

            <a href="<?php echo e(url('/')); ?>" class="brand">
                <div class="brand-icon">
                    <i class="fa-solid fa-network-wired"></i>
                </div>

                <div>
                    <div class="brand-name">pendisconnect.id</div>
                    <div class="brand-sub">
                        Direktorat Jenderal Pendidikan Islam
                    </div>
                </div>
            </a>

            <a href="<?php echo e(url('/')); ?>" class="back-button">
                <i class="fa-solid fa-arrow-left"></i>
                <span class="d-none d-sm-inline">Kembali</span>
            </a>

        </div>
    </div>
</nav>


<main>
    <section class="tracking-page">

        <div class="grid-background"></div>
        <div class="orb orb-green"></div>
        <div class="orb orb-gold"></div>

        <div class="container position-relative">

            
            <div class="page-eyebrow">
                <span class="eyebrow-dot"></span>
                Pelacakan Pengajuan
            </div>

            <h1 class="page-title">
                Pantau perjalanan
                <br>
                pengajuan Anda.
            </h1>

            <p class="page-description">
                Masukkan nomor tracking atau judul pengajuan untuk melihat
                status dan riwayat perjalanan pengajuan berdasarkan data
                yang tersedia pada sistem Pendis Connect.
            </p>

            
            <div class="search-card">
                <form
                    action="<?php echo e(route('tracking.search')); ?>"
                    method="GET"
                >
                    <div class="row g-2 align-items-center">

                        <div class="col">
                            <div class="input-group">

                                <span class="input-group-text bg-transparent border-0 ps-3">
                                    <i
                                        class="fa-solid fa-magnifying-glass"
                                        style="color:#71827b;"
                                    ></i>
                                </span>

                                <input
                                    type="text"
                                    name="query"
                                    value="<?php echo e($searchTerm); ?>"
                                    class="form-control"
                                    placeholder="Masukkan nomor tracking atau judul pengajuan..."
                                    autocomplete="off"
                                    required
                                >

                            </div>
                        </div>

                        <div class="col-12 col-sm-auto">
                            <button type="submit" class="search-button">
                                <i class="fa-solid fa-location-crosshairs me-2"></i>
                                Cari Pengajuan
                            </button>
                        </div>

                    </div>
                </form>
            </div>

            
            <?php if(!empty($trackingError)): ?>

                <div class="not-found">
                    <div class="not-found-icon">
                        <i class="fa-solid fa-magnifying-glass"></i>
                    </div>

                    <div class="not-found-title">
                        Pengajuan Tidak Ditemukan
                    </div>

                    <p class="not-found-text">
                        <?php echo e($trackingError); ?>

                        <br>
                        Pastikan nomor tracking atau judul pengajuan yang
                        Anda masukkan sudah benar dan sesuai dengan data
                        yang tersedia pada sistem.
                    </p>

                    <?php if($searchTerm): ?>
                        <div class="searched-code">
                            <i class="fa-solid fa-magnifying-glass me-1"></i>
                            <?php echo e($searchTerm); ?>

                        </div>
                    <?php endif; ?>
                </div>

            <?php elseif($results->isNotEmpty()): ?>

                
                <?php if($searchTerm): ?>
                    <div class="result-count">
                        <i class="fa-solid fa-list-check"></i>
                        Ditemukan <?php echo e($results->count()); ?> pengajuan
                    </div>
                <?php endif; ?>

                <?php $__currentLoopData = $results; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $submission): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

                    <?php
                        /*
                         * Riwayat dapat dikirim controller dalam array/collection
                         * $histories dengan key ID pengajuan, atau sebagai
                         * relasi/properti $submission->history.
                         */
                        $submissionHistory = $histories[$submission->id]
                            ?? ($submission->history ?? collect());

                        $submissionHistory = collect($submissionHistory);
                        $lastHistoryIndex = $submissionHistory->count() - 1;
                    ?>

                    <div class="result-card">

                        
                        <div class="result-header">
                            <div class="row align-items-center g-3">

                                <div class="col">
                                    <div class="label">
                                        Nomor Tracking
                                    </div>

                                    <div class="tracking-code">
                                        <?php echo e($submission->code ?? $submission->nomor_tracking ?? '-'); ?>

                                    </div>
                                </div>

                                <div class="col-auto">
                                    <span class="status-badge">
                                        <span class="status-dot"></span>
                                        <?php echo e($submission->nama_status ?? 'Status belum tersedia'); ?>

                                    </span>
                                </div>

                            </div>
                        </div>

                        
                        <div class="result-body">

                            
                            <div class="row g-3 mb-4">

                                <div class="col-md-6 col-lg-3">
                                    <div class="info-card">
                                        <div class="info-icon">
                                            <i class="fa-solid fa-file-lines"></i>
                                        </div>

                                        <div class="info-label">
                                            Judul Pengajuan
                                        </div>

                                        <div class="info-value">
                                            <?php echo e($submission->judul ?: '-'); ?>

                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-6 col-lg-3">
                                    <div class="info-card">
                                        <div class="info-icon">
                                            <i class="fa-solid fa-layer-group"></i>
                                        </div>

                                        <div class="info-label">
                                            Jenis Dokumen
                                        </div>

                                        <div class="info-value">
                                            <?php echo e(getJenisDokumen($submission->jenis_dokumen) ?: '-'); ?>

                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-6 col-lg-3">
                                    <div class="info-card">
                                        <div class="info-icon">
                                            <i class="fa-solid fa-building"></i>
                                        </div>

                                        <div class="info-label">
                                            Unit Pemohon
                                        </div>

                                        <div class="info-value">
                                            <?php echo e($submission->nama_unit_kerja ?: '-'); ?>

                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-6 col-lg-3">
                                    <div class="info-card">
                                        <div class="info-icon">
                                            <i class="fa-solid fa-calendar-days"></i>
                                        </div>

                                        <div class="info-label">
                                            Tanggal Pengajuan
                                        </div>

                                        <div class="info-value">
                                            <?php if($submission->created_at): ?>
                                                <?php echo e(\Illuminate\Support\Carbon::parse($submission->created_at)->format('d M Y H:i')); ?>

                                            <?php else: ?>
                                                -
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>

                            </div>

                            <div class="row g-4">

                                
                                <div class="col-lg-7">

                                    <div class="section-heading">
                                        <i class="fa-solid fa-route me-2"></i>
                                        Riwayat Perjalanan Pengajuan
                                    </div>

                                    <?php if($submissionHistory->count() > 0): ?>

                                        <div class="timeline">

                                            <?php $__currentLoopData = $submissionHistory; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

                                                <?php
                                                    $isLast = $index === $lastHistoryIndex;
                                                ?>

                                                <div class="timeline-item <?php echo e($isLast ? 'active' : 'done'); ?>">

                                                    <span class="timeline-node"></span>

                                                    <div class="timeline-title">
                                                        <?php echo e($item->activity ?: 'Aktivitas Pengajuan'); ?>

                                                    </div>

                                                    <div class="timeline-meta">

                                                        <?php if($item->created_at): ?>
                                                            <?php echo e(\Illuminate\Support\Carbon::parse($item->created_at)->format('d M Y')); ?>

                                                            &nbsp;·&nbsp;
                                                            <?php echo e(\Illuminate\Support\Carbon::parse($item->created_at)->format('H:i')); ?>

                                                        <?php endif; ?>

                                                        <?php if($item->status_tujuan): ?>
                                                            &nbsp;·&nbsp;
                                                            Status:
                                                            <span style="font-weight:bolder; color: <?php echo e(getNamaStatus($item->status_tujuan, "color")); ?>; background-color: <?php echo e(getNamaStatus($item->status_tujuan, "color")); ?>20; padding: 4px 10px; border-radius: 12px;font-size: 12px; font-weight: 600;">
                                                                <?php echo e(getNamaStatus($item->status_tujuan, "nama_status")); ?>

                                                            </span>
                                                        <?php endif; ?>

                                                    </div>

                                                    <?php if($item->catatan): ?>
                                                        <div class="timeline-description">
                                                            <?php echo e($item->catatan); ?>

                                                        </div>
                                                    <?php else: ?>
                                                        <div class="timeline-description">
                                                            Perjalanan pengajuan tercatat
                                                            dalam sistem.
                                                        </div>
                                                    <?php endif; ?>

                                                </div>

                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                                        </div>

                                    <?php else: ?>

                                        <div class="p-4 rounded-4 border bg-light">
                                            <div class="text-center text-muted">
                                                <i
                                                    class="fa-regular fa-clock mb-2"
                                                    style="font-size:1.5rem;"
                                                ></i>

                                                <div class="small">
                                                    Belum terdapat riwayat perjalanan
                                                    untuk pengajuan ini.
                                                </div>
                                            </div>
                                        </div>

                                    <?php endif; ?>

                                </div>

                                
                                <div class="col-lg-5">

                                    <div class="current-panel">

                                        <div class="current-label">
                                            Status Pengajuan
                                        </div>

                                        <div class="current-title">
                                            <?php echo e($submission->nama_status ?? 'Status belum tersedia'); ?>

                                        </div>

                                        <p class="current-description">
                                            <?php echo e($submission->deskripsi ?? ''); ?>

                                        </p>

                                    </div>

                                    <div class="notice">
                                        <i class="fa-solid fa-circle-info"></i>

                                        <div>
                                            Status di atas merupakan status
                                            pengajuan yang tersimpan pada
                                            sistem Pendis Connect. Status dan
                                            riwayat dapat berubah mengikuti
                                            proses pengajuan. Gunakan nomor
                                            tracking yang sama untuk memperoleh
                                            informasi terbaru.
                                        </div>
                                    </div>

                                </div>

                            </div>

                            
                            <div
                                class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mt-4 pt-4"
                                style="border-top:1px solid var(--pc-border);"
                            >

                                <div class="text-muted small">
                                    <i class="fa-solid fa-shield-halved me-1"></i>
                                    Informasi ditampilkan berdasarkan
                                    data pelacakan yang tersedia.
                                </div>

                                <a
                                    href="#"
                                    onclick="window.scrollTo({top:0,behavior:'smooth'}); return false;"
                                    class="back-button"
                                >
                                    <i class="fa-solid fa-magnifying-glass"></i>
                                    Lacak Pengajuan Lain
                                </a>

                            </div>

                        </div>
                    </div>

                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

            <?php elseif($searchTerm): ?>

                
                <div class="not-found">
                    <div class="not-found-icon">
                        <i class="fa-solid fa-magnifying-glass"></i>
                    </div>

                    <div class="not-found-title">
                        Pengajuan Tidak Ditemukan
                    </div>

                    <p class="not-found-text">
                        Tidak ditemukan pengajuan dengan nomor tracking
                        atau judul yang cocok. Periksa kembali kata kunci
                        pencarian Anda.
                    </p>

                    <div class="searched-code">
                        <i class="fa-solid fa-magnifying-glass me-1"></i>
                        <?php echo e($searchTerm); ?>

                    </div>
                </div>

            <?php endif; ?>

        </div>
    </section>
</main>


<footer class="pc-footer">
    <div class="container">
        <div class="row align-items-center g-3">

            <div class="col-md">
                <div class="footer-brand">
                    pendisconnect.id
                </div>

                <div class="footer-text">
                    Platform digital Direktorat Jenderal Pendidikan Islam
                </div>
            </div>

            <div class="col-md-auto">
                <div class="footer-text">
                    &copy; <?php echo e(date('Y')); ?> Pendis Connect.
                    Seluruh hak dilindungi.
                </div>
            </div>

        </div>
    </div>
</footer>

<script
    src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
></script>

</body>
</html><?php /**PATH /home/pent6488/machine/resources/views/tracking/result.blade.php ENDPATH**/ ?>