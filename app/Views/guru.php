<!-- Header Start -->
<div class="container-fluid bg-primary py-5 mb-5 page-header" style=" background: linear-gradient(rgba(24, 29, 56, .7), rgba(24, 29, 56, .7)), url(../img/guru.jpg);
        background-position: center center;
        background-repeat: no-repeat;
        background-size: cover;">
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-10 text-center">
                <h1 class="display-3 text-white animated slideInDown">Our Team</h1>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb justify-content-center">
                        <li class="breadcrumb-item"><a class="text-white" href="#">Home</a></li>
                        <li class="breadcrumb-item"><a class="text-white" href="#">Pages</a></li>
                        <li class="breadcrumb-item text-white active" aria-current="page">Team</li>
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
            <h6 class="section-title bg-white text-center text-primary px-3">Tim Kami</h6>
            <h1 class="mb-5">Guru dan Staff</h1>
        </div>
        <div class="row g-4">
            <?php
            $delay = 0.1;
            foreach ($guru as $g):
                // Tentukan path foto yang akan ditampilkan
                $foto_path = 'upload/guru/' . $g['foto_guru'];
                $default_foto = 'upload/guru/avatar.jpg'; // Path ke foto default

                // Periksa apakah file foto guru ada
                if (empty($g['foto_guru']) || !file_exists($foto_path)) {
                    $foto_to_show = $default_foto;
                } else {
                    $foto_to_show = $foto_path;
                }
            ?>
                <div class="col-lg-3 col-md-6 wow fadeInUp" data-wow-delay="<?= $delay ?>">
                    <div class="team-item bg-light">
                        <div class="overflow-hidden" style="height: 300px;">
                            <img class="img-fluid w-100 h-100" src="<?= $foto_to_show ?>"
                                alt="<?= $g['nama_guru']; ?>" style="object-fit: cover;">
                        </div>
                        <div class="position-relative d-flex justify-content-center" style="margin-top: -23px;">
                            <div class="bg-light d-flex justify-content-center pt-2 px-1">
                                <a class="btn btn-sm-square btn-primary mx-1" href=""><i class="fab fa-facebook-f"></i></a>
                                <a class="btn btn-sm-square btn-primary mx-1" href=""><i class="fab fa-twitter"></i></a>
                                <a class="btn btn-sm-square btn-primary mx-1" href=""><i class="fab fa-instagram"></i></a>
                            </div>
                        </div>
                        <div class="text-center p-4">
                            <h5 class="mb-0"><?= $g['nama_guru']; ?></h5>
                            <small><?= $g['posisi_guru']; ?></small>
                        </div>
                    </div>
                </div>
            <?php
                $delay += 0.2;
            endforeach; ?>
        </div>
    </div>
</div>
<!-- Team End -->