    <!-- Header Start -->
    <div class="container-fluid bg-primary py-5 mb-5"
        style=" background: linear-gradient(rgba(24, 29, 56, .7), rgba(24, 29, 56, .7)), url(../img/about.jpg);
        background-position: center center;
        background-repeat: no-repeat;
        background-size: cover;">
        <div class="container py-5">
            <div class="row justify-content-center">
                <div class="col-lg-10 text-center">
                    <h1 class="display-3 text-white animated slideInDown">About Us</h1>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb justify-content-center">
                            <li class="breadcrumb-item"><a class="text-white" href="#">Home</a></li>
                            <li class="breadcrumb-item"><a class="text-white" href="#">Pages</a></li>
                            <li class="breadcrumb-item text-white active" aria-current="page">About</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </div>
    <!-- Header End -->


    <!-- Service Start -->

    <!-- Service End -->


    <!-- About Start -->
    <div class="container-xxl py-5">
        <div class="container">
            <div class="row g-5">
                <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.1s" style="min-height: 400px;">
                    <div class="position-relative h-100">
                        <img class="img-fluid position-absolute w-100 h-100" src="img/kepala sekolah.jpg" alt="" style="object-fit: cover;">
                    </div>
                </div>
                <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.3s">
                    <h6 class="section-title bg-white text-start text-primary pe-3">Profil Kami </h6>
                    <h1 class="mb-4">Assalamualaikum</h1>
                    <p class="mb-4">Yayasan Nurul Rahmah Kemayoran berkomitmen untuk fokus dalam dunia pendidikan yang berbasis Islam dengan mendirikan SDIT Nurul Rahmah Kemayoran. SDIT Nurul Rahmah Kemayoran hadir untuk membentuk peserta
                        didik menjadi anak anak yang memiliki konsep diri yang matang, motivasi yang kuat, daya intelektual yang tinggi, tangguh, produktif dan mampu bersosialisasi dengan baik.</p>
                    <p class="mb-4">Kurikulum Nasional berpadu dengan kurikulum khas SDIT Nurul Rahmah
                        Kemayoran serta penanaman nilai-nilai kelslaman menjadi salah satu keunggulan SDIT Nurul Rahmah Kemayoran untuk mengembangkan potensi peserta didik secara komprehensif yang diaplikasikan di lingkungan sekolah dan rumah.</p>
                    <a class="btn btn-primary py-3 px-5 mt-2" href="visimisi">Read More</a>
                </div>
            </div>
        </div>
    </div>
    <!-- About End -->

    <div class="container-xxl py-5">
        <div class="container">
            <div class="text-center wow fadeInUp" data-wow-delay="0.5s">
                <h6 class="section-title bg-white text-center text-primary px-3">Program</h6>
                <h1 class="mb-5">Program Unggulan</h1>
            </div>
            <div class="row equal-height">
                <div class="col-lg-4 col-md-6 animate__animated animate__fadeInUp" data-wow-delay="0.1s">
                    <div class="service-item text-center pt-3">
                        <div class="p-4">
                            <div class="icon-container">
                                <i class="fa fa-3x fa-graduation-cap text-primary"></i>
                            </div>
                            <h5 class="mb-3">FULL DAY SCHOOL</h5>
                            <p>Sistem pembelajaran sepanjang hari dengan kurikulum lengkap dan kegiatan penunjang</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 animate__animated animate__fadeInUp" data-wow-delay="0.3s">
                    <div class="service-item text-center pt-3">
                        <div class="p-4">
                            <div class="icon-container">
                                <i class="fa fa-3x fa-users text-primary"></i>
                            </div>
                            <h5 class="mb-3">KELAS KECIL</h5>
                            <p>Rasio 1 Guru : 15 Siswa untuk memastikan perhatian maksimal pada setiap siswa</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 animate__animated animate__fadeInUp" data-wow-delay="0.5s">
                    <div class="service-item text-center pt-3">
                        <div class="p-4">
                            <div class="icon-container">
                                <i class="fa fa-3x fa-mosque text-primary"></i>
                            </div>
                            <h5 class="mb-3">TAHFIDZ SUBUH</h5>
                            <p>Program menghafal Al-Qur'an di waktu subuh untuk mengawali hari dengan keberkahan</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Team Start -->
    <div class="container-xxl py-5">
        <div class="container">
            <div class="text-center wow fadeInUp" data-wow-delay="0.1s">
                <h6 class="section-title bg-white text-center text-primary px-3">Staf Dan Guru</h6>
                <h1 class="mb-5"></h1>
            </div>
            <div class="slider-container position-relative">
                <div class="slider-track d-flex">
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
                        <div class="slider-item px-2 wow fadeInUp" data-wow-delay="<?= $delay ?>s">
                            <div class="team-item bg-light">
                                <div class="overflow-hidden" style="height: 300px;">
                                    <img class="img-fluid w-100 h-100" src="<?= $foto_to_show ?>"
                                        alt="<?= $g['nama_guru']; ?>" style="object-fit: cover;">
                                </div>
                                <!--<div class="position-relative d-flex justify-content-center" style="margin-top: -23px;">
                                    <div class="bg-light d-flex justify-content-center pt-2 px-1">
                                        <a class="btn btn-sm-square btn-primary mx-1" href="#"><i class="fab fa-facebook-f"></i></a>
                                        <a class="btn btn-sm-square btn-primary mx-1" href="#"><i class="fab fa-twitter"></i></a>
                                        <a class="btn btn-sm-square btn-primary mx-1" href="#"><i class="fab fa-instagram"></i></a>
                                    </div>
                                </div>-->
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

                <!-- Navigation Buttons -->
                <button class="slider-nav slider-prev position-absolute top-50 start-0 translate-middle-y">
                    <i class="fas fa-chevron-left"></i>
                </button>
                <button class="slider-nav slider-next position-absolute top-50 end-0 translate-middle-y">
                    <i class="fas fa-chevron-right"></i>
                </button>

                <!-- Indicator Dots -->

            </div>
        </div>
    </div>
    <!-- Team End -->