<?php include 'components/header.php'; ?>

<section class="contact-page container">
    <div class="section-title" style="margin-top: 40px; text-align: center;">
        <h2>Hubungi Kami</h2>
        <p>Ada pertanyaan atau ingin kustomisasi pesanan? Jangan ragu hubungi kami.</p>
    </div>

    <div class="contact-wrapper">
        <div class="contact-form">
            <h3>Kirim Pesan</h3>
            <form id="formKontak">
                <div class="form-group">
                    <label for="nama">Nama Lengkap</label>
                    <input type="text" id="nama" placeholder="Masukkan nama Anda" required>
                </div>
                <div class="form-group">
                    <label for="pesan">Pesan Anda</label>
                    <textarea id="pesan" rows="5" placeholder="Tuliskan pertanyaan atau pesanan tas Anda..." required></textarea>
                </div>
                <button type="submit" class="btn">Kirim via WhatsApp</button>
            </form>
        </div>

        <div class="contact-info">
            <h3>Informasi Toko</h3>
            <p><i class="fas fa-map-marker-alt"></i> Jl. Pengrajin Kreatif No. 12, Bandung, Indonesia</p>
            <p><i class="fas fa-phone"></i> +62 812-3456-789</p>
            <p><i class="fas fa-envelope"></i> info@taslokal-umkm.com</p>
            <div class="jam-operasional" style="margin-top: 20px; padding-top: 15px; border-top: 1px solid #eee;">
                <h4>Jam Operasional</h4>
                <p>Senin - Sabtu: 09.00 - 17.00 WIB</p>
                <p>Minggu: Libur</p>
            </div>
        </div>
    </div>
</section>

<?php include 'components/footer.php'; ?>