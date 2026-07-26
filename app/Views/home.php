<?= view('layouts/header_guest') ?>

<div class="container">
    <!-- Hero Section -->
    <div class="hero mt-4" >  <!-- background sebelas class -->
        <h1>SIPERHATI</h1>
        <p>Sistem Penentuan Wilayah Risiko Hipertensi<br>Memahami HT dan faktor risikonya untuk kesehatan masyarakat</p>
        <img src="<?= base_url('assets/img/hipertensi.png') ?>" alt="Hipertensi" style="margin-top:1rem; max-width:200px;">
    </div>

    <!-- Definisi HT -->
    <h2 class="section-title">Apa itu Hipertensi?</h2>
    <div class="row justify-content-center mb-5">
        <div class="col-md-8">
            <div class="card card-info p-4">
                <p>Hipertensi atau tekanan darah tinggi adalah kondisi medis dimana tekanan darah terhadap dinding arteri terlalu tinggi secara konsisten. Hipertensi bisa meningkatkan risiko penyakit jantung, stroke, dan komplikasi lainnya.</p>
            </div>
        </div>
    </div>

    <!-- Faktor Risiko HT -->
    <h2 class="section-title">Faktor Risiko Hipertensi</h2>
    <div class="row g-4 justify-content-center" >
        <div class="col-md-4 col-sm-6">
            <div class="card card-info p-4">
                <i class="fa fa-smoking"></i>
                <h5>Merokok</h5>
                <p>Kebiasaan merokok dapat meningkatkan tekanan darah dan risiko penyakit jantung.</p>
            </div>
        </div>
        <div class="col-md-4 col-sm-6">
            <div class="card card-info p-4">
                <i class="fa fa-burger"></i>
                <h5>Konsumsi Garam & Lemak Berlebih</h5>
                <p>Asupan garam dan lemak yang tinggi dapat meningkatkan tekanan darah dan risiko hipertensi.</p>
            </div>
        </div>
        <div class="col-md-4 col-sm-6">
            <div class="card card-info p-4">
                <i class="fa fa-bed"></i>
                <h5>Kurang Aktivitas Fisik</h5>
                <p>Kurangnya olahraga membuat jantung bekerja lebih keras dan memicu tekanan darah tinggi.</p>
            </div>
        </div>
        <div class="col-md-4 col-sm-6 mb-5">
            <div class="card card-info p-4">
                <i class="fa fa-wine-glass-alt"></i>
                <h5>Konsumsi Alkohol</h5>
                <p>Minum alkohol berlebihan dapat meningkatkan tekanan darah dan risiko penyakit jantung.</p>
            </div>
        </div>
    </div>
</div>

<?= view('layouts/footer_guest') ?>
