<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<?php $errors = session()->getFlashdata('errors') ?? []; ?>

<nav aria-label="Breadcrumb" class="mb-3">
    <ol class="breadcrumb small mb-0">
        <li class="breadcrumb-item"><a href="/">Home</a></li>
        <li class="breadcrumb-item active" aria-current="page">Kontak</li>
    </ol>
</nav>

<div class="mb-4">
    <h1 class="h2 fw-bold mb-1">Hubungi Kami</h1>
    <p class="text-muted mb-0">Ada pertanyaan seputar produk di katalog? Silakan hubungi kami melalui informasi atau formulir di bawah ini.</p>
</div>

<div class="row g-4">
    <!-- Info Kontak Fiktif -->
    <div class="col-lg-5">
        <div class="se-card p-4 h-100">
            <h2 class="h5 fw-bold mb-4">Informasi Kontak</h2>

            <div class="d-flex align-items-start gap-3 mb-4">
                <div class="rounded-3 p-2 bg-primary bg-opacity-10 text-primary">
                    <i class="bi bi-geo-alt fs-5" aria-hidden="true"></i>
                </div>
                <div>
                    <h3 class="h6 fw-bold mb-1">Alamat Kantor</h3>
                    <p class="small text-muted mb-0">Jl. Teknik Informatika No. 10, Surabaya, Jawa Timur 60111</p>
                </div>
            </div>

            <div class="d-flex align-items-start gap-3 mb-4">
                <div class="rounded-3 p-2 bg-primary bg-opacity-10 text-primary">
                    <i class="bi bi-envelope fs-5" aria-hidden="true"></i>
                </div>
                <div>
                    <h3 class="h6 fw-bold mb-1">Email Dukungan</h3>
                    <p class="small text-muted mb-0">halo@shopease-demo.local</p>
                </div>
            </div>

            <div class="d-flex align-items-start gap-3 mb-4">
                <div class="rounded-3 p-2 bg-primary bg-opacity-10 text-primary">
                    <i class="bi bi-telephone fs-5" aria-hidden="true"></i>
                </div>
                <div>
                    <h3 class="h6 fw-bold mb-1">Telepon / WhatsApp</h3>
                    <p class="small text-muted mb-0">+62 812-0000-1234 (Senin–Jumat, 09.00–17.00 WIB)</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Form Kontak Demo -->
    <div class="col-lg-7">
        <div class="se-card p-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h2 class="h5 fw-bold mb-0">Kirim Pesan</h2>
                <span class="badge bg-warning text-dark">Form Demo</span>
            </div>

            <form action="/contact" method="post" novalidate>
                <?= csrf_field() ?>
                <div class="mb-3">
                    <label for="contactName" class="form-label fw-semibold">Nama Lengkap</label>
                    <input id="contactName" type="text" name="name"
                           class="form-control <?= isset($errors['name']) ? 'is-invalid' : '' ?>"
                           value="<?= esc(old('name')) ?>" minlength="3" maxlength="100"
                           placeholder="Masukkan nama Anda" required>
                    <?php if (isset($errors['name'])): ?>
                        <div class="invalid-feedback"><?= esc($errors['name']) ?></div>
                    <?php endif; ?>
                </div>

                <div class="mb-3">
                    <label for="contactEmail" class="form-label fw-semibold">Email</label>
                    <input id="contactEmail" type="email" name="email"
                           class="form-control <?= isset($errors['email']) ? 'is-invalid' : '' ?>"
                           value="<?= esc(old('email')) ?>" maxlength="100"
                           placeholder="nama@email.com" required>
                    <?php if (isset($errors['email'])): ?>
                        <div class="invalid-feedback"><?= esc($errors['email']) ?></div>
                    <?php endif; ?>
                </div>

                <div class="mb-4">
                    <label for="contactMessage" class="form-label fw-semibold">Pesan</label>
                    <textarea id="contactMessage" name="message" rows="4"
                              class="form-control <?= isset($errors['message']) ? 'is-invalid' : '' ?>"
                              minlength="10" maxlength="1000"
                              placeholder="Tulis pertanyaan atau masukan Anda..." required><?= esc(old('message')) ?></textarea>
                    <?php if (isset($errors['message'])): ?>
                        <div class="invalid-feedback"><?= esc($errors['message']) ?></div>
                    <?php endif; ?>
                </div>

                <button type="submit" class="btn btn-primary btn-touch px-4">
                    <i class="bi bi-send me-2" aria-hidden="true"></i>Kirim Pesan
                </button>
            </form>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
