<!-- Header Start -->
<div class="container-fluid bg-primary py-5 mb-5"
    style=" background: linear-gradient(rgba(24, 29, 56, .7), rgba(24, 29, 56, .7)), url(../img/MUSEUM-TUGU-PAHLAWAN_11zon1.jpg);
    background-position: center center;
    background-repeat: no-repeat;
    background-size: cover;">
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-10 text-center">
                <h1 class="display-3 text-white animated slideInDown">Galeri</h1>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb justify-content-center">
                        <li class="breadcrumb-item"><a class="text-white" href="<?= base_url(''); ?>">Home</a></li>
                        <li class="breadcrumb-item"><a class="text-white" href="<?= base_url(''); ?>">Pages</a></li>
                        <li class="breadcrumb-item text-white active" aria-current="page">Berita</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</div>
<!-- Header End -->


<!-- Team Start -->
<div class="container-xxl py-5">
    <div class="container">
        <div class="text-center wow fadeInUp" data-wow-delay="0.1s">
            <h6 class="section-title bg-white text-center text-primary px-3">Galeri</h6>
            <h1 class="mb-5">Event</h1>
        </div>
        <div class="row g-4">
            <?php
            foreach ($galery as $g):
                $tanggalDB = esc($g['galery_date']);; // Ganti dengan variable dari controller
                $namaBulan = [
                    'Januari',
                    'Februari',
                    'Maret',
                    'April',
                    'Mei',
                    'Juni',
                    'Juli',
                    'Agustus',
                    'September',
                    'Oktober',
                    'November',
                    'Desember'
                ]; ?>

                <div class="col-lg-3 col-md-6 wow fadeInUp" data-wow-delay="0.1s">
                    <a href="<?= $g['galery_link']; ?>" target="_blank" rel="noopener noreferrer" class="text-decoration-none">
                        <div class="team-item bg-light">
                            <div class="overflow-hidden" style="aspect-ratio: 3 / 3;">
                                <img class="img-fluid" src="upload/galery/<?= $g['galery_thumnail']; ?>" alt="" style="width: 100%; height: 100%; object-fit: cover;">
                            </div>
                            <div class="position-relative d-flex justify-content-center" style="margin-top: -23px;">
                                <div class="bg-light d-flex justify-content-center pt-2 px-3">
                                    <span class="text-primary fw-bold"><?= date('d', strtotime($tanggalDB)) . ' ' . $namaBulan[date('n', strtotime($tanggalDB)) - 1] . ' ' . date('Y', strtotime($tanggalDB)) ?></span>
                                </div>
                            </div>
                            <div class="text-center p-4">
                                <h5 class="mb-0"><?= $g['galery_title']; ?></h5>
                                <small><?= $g['galery_jumlah']; ?> Foto</small>
                            </div>
                        </div>
                    </a>
                </div>

            <?php endforeach; ?>
        </div>
    </div>
</div>
<!-- Team End -->