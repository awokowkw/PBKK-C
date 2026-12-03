<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($title ?? 'TIKETIN') ?></title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="<?= base_url('assets/css/tiketin.css') ?>" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-expand-lg tk-nav sticky-top" data-bs-theme="dark">
    <div class="container">
        <a class="navbar-brand tk-logo" href="<?= site_url('/') ?>">
            <i class="bi bi-ticket-perforated-fill"></i> TIKETIN
        </a>
        <button class="navbar-toggler border-0" data-bs-toggle="collapse" data-bs-target="#nav" aria-label="Menu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="nav">
            <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-2">
                <li class="nav-item"><a class="nav-link" href="<?= site_url('events') ?>">Acara</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= site_url('login') ?>">Masuk</a></li>
                <li class="nav-item ms-lg-2">
                    <a class="btn btn-accent btn-sm px-3" href="<?= site_url('register') ?>">Daftar</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<?= $this->renderSection('content') ?>

<footer class="tk-footer">
    <div class="container d-flex flex-column flex-md-row justify-content-between gap-2">
        <span class="tk-logo"><i class="bi bi-ticket-perforated-fill"></i> TIKETIN</span>
        <small>© <?= date('Y') ?> TIKETIN · Online Ticket Booking &amp; Management System</small>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>