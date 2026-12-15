
<?php
/**
 * AI Prompt:
 * Buat halaman Edit Profil SecondMove sesuai desain referensi.
 * Gunakan PHP Native, HTML, CSS, dan Bootstrap-compatible layout.
 * Tambahkan token CSRF menggunakan helper csrf_token() yang tersedia.
 */

$escape = static function ($value): string {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
};

$initial = strtoupper(substr($user['full_name'] ?? 'U', 0, 1));

$photoUrl = !empty($user['profile_photo'])
    ? $user['profile_photo']
    : null;
?>

<style>
.profile-edit-page {
    background: #fff0ed;
    min-height: calc(100vh - 80px);
    padding: 35px 20px;
    color: #282522;
    font-family: Arial, sans-serif;
}

.profile-edit-container {
    max-width: 1100px;
    margin: 0 auto;
    background: #fff;
    border-radius: 20px;
    padding: 35px 40px;
    box-shadow: 0 8px 30px rgba(100, 50, 30, .06);
}

.profile-back {
    display: inline-block;
    color: #806f68;
    text-decoration: none;
    font-size: 13px;
    margin-bottom: 28px;
}

.profile-back:hover {
    color: #ce472d;
}

.profile-top {
    display: flex;
    justify-content: space-between;
    align-items: center;
    border-bottom: 1px solid #f0e6e2;
    padding-bottom: 20px;
    margin-bottom: 25px;
}

.profile-top h2 {
    font-size: 22px;
    font-weight: 700;
    margin: 0;
}

.profile-verified {
    font-size: 11px;
    color: #ce472d;
    background: #fff0ed;
    border-radius: 20px;
    padding: 7px 12px;
}

.profile-edit-grid {
    display: grid;
    grid-template-columns: 285px 1fr;
    gap: 30px;
}

.profile-left {
    display: flex;
    flex-direction: column;
    gap: 15px;
}

.profile-photo-card,
.profile-email-card {
    background: #f7f5f4;
    border-radius: 13px;
    padding: 25px 20px;
    text-align: center;
}

.profile-avatar-wrapper {
    position: relative;
    width: 100px;
    height: 100px;
    margin: 0 auto 12px;
}

.profile-avatar {
    width: 100px;
    height: 100px;
    border-radius: 50%;
    object-fit: cover;
    border: 3px solid white;
    background: #f8ded7;
}

.profile-avatar-placeholder {
    width: 100px;
    height: 100px;
    border-radius: 50%;
    background: #f8ded7;
    color: #cf482e;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 36px;
    font-weight: 700;
    border: 3px solid white;
}

.profile-camera {
    position: absolute;
    right: 0;
    bottom: 0;
    background: #ce472d;
    color: #fff;
    width: 29px;
    height: 29px;
    border: 2px solid white;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 13px;
    cursor: pointer;
}

.profile-photo-card h4 {
    font-size: 15px;
    font-weight: 700;
    margin-bottom: 7px;
}

.profile-photo-card p {
    font-size: 11px;
    color: #897b76;
    line-height: 1.6;
    margin: 0;
}

.profile-status {
    border-top: 1px solid #eee7e3;
    padding-top: 13px;
    margin-top: 15px;
    color: #6e7777;
    font-size: 11px;
}

.profile-status span {
    color: #0794a9;
}

.profile-email-card {
    text-align: left;
    padding: 18px;
}

.profile-email-heading {
    display: flex;
    justify-content: space-between;
    font-size: 11px;
    color: #806f68;
    margin-bottom: 10px;
}

.profile-email-value {
    background: white;
    border-radius: 8px;
    padding: 11px;
    font-size: 11px;
    word-break: break-all;
}

.profile-email-note {
    color: #928781;
    font-size: 10px;
    line-height: 1.5;
    margin-top: 10px;
}

.profile-form h3 {
    font-size: 17px;
    font-weight: 700;
    margin: 0 0 20px;
}

.profile-field {
    margin-bottom: 17px;
}

.profile-field label {
    display: block;
    font-size: 12px;
    font-weight: 600;
    margin-bottom: 7px;
}

.profile-required {
    color: #ce472d;
}

.profile-input,
.profile-textarea {
    width: 100%;
    border: 1px solid #eee5e1;
    background: #f7f5f4;
    border-radius: 9px;
    padding: 12px 14px;
    color: #39332f;
    font-size: 12px;
    outline: none;
    box-sizing: border-box;
}

.profile-input:focus,
.profile-textarea:focus {
    border-color: #ce472d;
    background: #fff;
}

.profile-input[readonly] {
    background: #f1efee;
    cursor: not-allowed;
}

.profile-help {
    font-size: 10px;
    color: #928781;
    margin-top: 6px;
}

.profile-textarea {
    resize: vertical;
    min-height: 75px;
}

.profile-location-info {
    background: #f2f0ef;
    padding: 12px;
    border-radius: 9px;
    display: flex;
    align-items: center;
    gap: 12px;
    font-size: 11px;
    color: #786c66;
}

.profile-location-icon {
    color: #ce472d;
    font-size: 17px;
}

.profile-actions {
    display: flex;
    gap: 12px;
    border-top: 1px solid #eee5e1;
    margin-top: 22px;
    padding-top: 18px;
}

.profile-btn-save {
    background: #ce472d;
    color: #fff;
    border: none;
    border-radius: 9px;
    padding: 12px 22px;
    font-size: 12px;
    font-weight: 700;
    cursor: pointer;
}

.profile-btn-save:hover {
    background: #b83b25;
}

.profile-btn-cancel {
    background: #f4f1ef;
    color: #665b55;
    border: none;
    border-radius: 9px;
    padding: 12px 20px;
    font-size: 12px;
    text-decoration: none;
}

.profile-alert {
    padding: 12px 15px;
    border-radius: 9px;
    margin-bottom: 18px;
    font-size: 12px;
}

.profile-alert.error {
    background: #fff0ed;
    color: #c0392b;
}

.profile-alert.success {
    background: #e9f8ef;
    color: #21834e;
}

.profile-footer {
    border-top: 1px solid #eee5e1;
    margin-top: 25px;
    padding-top: 20px;
    display: flex;
    justify-content: space-between;
    font-size: 11px;
    color: #80736d;
}

@media(max-width: 768px) {
    .profile-edit-container {
        padding: 22px 17px;
    }

    .profile-edit-grid {
        grid-template-columns: 1fr;
    }

    .profile-left {
        max-width: 100%;
    }

    .profile-top h2 {
        font-size: 19px;
    }

    .profile-footer {
        flex-direction: column;
        gap: 10px;
    }
}
</style>

<div class="profile-edit-page">
    <div class="profile-edit-container">

        <a href="index.php?page=profile" class="profile-back">
            ← Kembali ke Kelola Profil
        </a>

        <div class="profile-top">
            <h2>Edit Profil Akun</h2>

            <span class="profile-verified">
                🛡 Terverifikasi
            </span>
        </div>

        <?php if (!empty($errors)): ?>
            <div class="profile-alert error">
                <?php foreach ($errors as $error): ?>
                    <div>• <?= $escape($error) ?></div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <?php if (!empty($success)): ?>
            <div class="profile-alert success">
                <?= $escape($success) ?>
            </div>
        <?php endif; ?>

        <form
            action="index.php?page=profile-edit"
            method="POST"
            enctype="multipart/form-data"
        >

            <!-- Token CSRF -->
            <input
                type="hidden"
                name="csrf_token"
                value="<?= $escape(csrf_token()) ?>"
            >

            <div class="profile-edit-grid">

                <div class="profile-left">

                    <div class="profile-photo-card">

                        <div class="profile-avatar-wrapper">

                            <?php if ($photoUrl): ?>
                                <img
                                    src="<?= $escape($photoUrl) ?>"
                                    class="profile-avatar"
                                    id="profilePreview"
                                    alt="Foto Profil"
                                >
                            <?php else: ?>
                                <div
                                    class="profile-avatar-placeholder"
                                    id="profilePlaceholder"
                                >
                                    <?= $escape($initial) ?>
                                </div>
                                <img
                                    src=""
                                    class="profile-avatar"
                                    id="profilePreview"
                                    alt="Foto Profil"
                                    style="display:none;"
                                >
                            <?php endif; ?>

                            <label
                                for="profile_photo"
                                class="profile-camera"
                                title="Ganti Foto Profil"
                            >
                                📷
                            </label>

                        </div>

                        <h4>Foto Profil Kamu</h4>

                        <p>
                            Ketuk ikon kamera untuk mengganti
                            foto profil (JPG, PNG maks. 2MB).
                        </p>

                        <input
                            type="file"
                            name="profile_photo"
                            id="profile_photo"
                            accept="image/jpeg,image/png,image/webp"
                            hidden
                        >

                        <div class="profile-status">
                            <span>●</span> Status Akun Aktif
                        </div>

                    </div>

                    <div class="profile-email-card">

                        <div class="profile-email-heading">
                            <strong>Email Mahasiswa / Akun</strong>
                            <span>🔒 Terkunci</span>
                        </div>

                        <div class="profile-email-value">
                            ✉ <?= $escape($user['email']) ?>
                        </div>

                        <div class="profile-email-note">
                            Email terikat sebagai identitas login
                            utama akun SecondMove.
                        </div>

                    </div>

                </div>

                <div class="profile-form">

                    <h3>Identitas Pengguna</h3>

                    <div class="profile-field">

                        <label for="full_name">
                            Nama Lengkap
                            <span class="profile-required">*</span>
                        </label>

                        <input
                            type="text"
                            name="full_name"
                            id="full_name"
                            class="profile-input"
                            value="<?= $escape($user['full_name']) ?>"
                            maxlength="100"
                            required
                        >

                        <div class="profile-help">
                            Gunakan nama asli untuk mempermudah
                            verifikasi saat transaksi.
                        </div>

                    </div>

                    <div class="profile-field">

                        <label for="whatsapp_number">
                            Nomor WhatsApp
                            <span class="profile-required">*</span>
                        </label>

                        <input
                            type="tel"
                            name="whatsapp_number"
                            id="whatsapp_number"
                            class="profile-input"
                            value="<?= $escape($user['whatsapp_number'] ?? '') ?>"
                            maxlength="20"
                            placeholder="Contoh: 0812-3456-7890"
                            required
                        >

                        <div class="profile-help">
                            Nomor ini digunakan penjual/pembeli
                            untuk konfirmasi titik temu dan COD kampus.
                        </div>

                    </div>

                    <div class="profile-field">

                        <label for="address">
                            Alamat Kos / Domisili
                            <span class="profile-required">*</span>
                        </label>

                        <textarea
                            name="address"
                            id="address"
                            class="profile-textarea"
                            maxlength="255"
                            placeholder="Masukkan alamat kos atau domisili lengkap"
                            required
                        ><?= $escape($user['address'] ?? '') ?></textarea>

                    </div>

                    <div class="profile-location-info">
                        <span class="profile-location-icon">♧</span>

                        <div>
                            <strong>Titik COD Sekitar Kampus</strong>
                            <div>
                                Alamat digunakan untuk mempermudah
                                koordinasi transaksi COD.
                            </div>
                        </div>
                    </div>

                    <div class="profile-actions">

                        <button
                            type="submit"
                            class="profile-btn-save"
                        >
                            ✓ Simpan Perubahan
                        </button>

                        <a
                            href="index.php?page=profile"
                            class="profile-btn-cancel"
                        >
                            Batal
                        </a>

                    </div>

                </div>

            </div>

        </form>

        <div class="profile-footer">
            <span>♧ Transaksi Terproteksi & COD Aman Kampus</span>
            <span>● 100% Bebas Biaya Admin Penjual</span>
        </div>

    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const photoInput = document.getElementById('profile_photo');
    const preview = document.getElementById('profilePreview');
    const placeholder = document.getElementById('profilePlaceholder');

    if (!photoInput || !preview) {
        return;
    }

    photoInput.addEventListener('change', function () {
        const file = this.files[0];

        if (!file) {
            return;
        }

        const allowedTypes = [
            'image/jpeg',
            'image/png',
            'image/webp'
        ];

        if (!allowedTypes.includes(file.type)) {
            alert('Format foto harus JPG, PNG, atau WEBP.');
            this.value = '';
            return;
        }

        if (file.size > 2 * 1024 * 1024) {
            alert('Ukuran foto maksimal 2 MB.');
            this.value = '';
            return;
        }

        const reader = new FileReader();

        reader.onload = function (event) {
            preview.src = event.target.result;
            preview.style.display = 'block';

            if (placeholder) {
                placeholder.style.display = 'none';
            }
        };

        reader.readAsDataURL(file);
    });
});
</script>
