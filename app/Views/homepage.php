<!-- Carousel Start -->
<div class="container-fluid p-0 mb-5">
    <div class="owl-carousel header-carousel position-relative">
        <div class="owl-carousel-item position-relative">
            <img class="img-fluid" src="upload/news/" style="width: 100%; height: 100%; object-fit: cover; aspect-ratio: 11/6;" alt="">
            <div class="position-absolute top-0 start-0 w-100 h-100 d-flex align-items-center" style="background: rgba(24, 29, 56, .7);">
                <div class="container">
                    <div class="row justify-content-start">
                        <div class="col-sm-10 col-lg-8">
                            <h5 class="text-primary text-uppercase mb-3 animated slideInDown"></h5>
                            <h1 class="display-3 text-white animated slideInDown">Selamat Datang di Era Baru Informasi Sekolah Kami!</h1>
                            <!-- <p class="fs-5 text-white mb-4 pb-2">Dalam rangka mewujudkan layanan informasi yang lebih cepat dan akurat, kami dengan bangga mengumumkan bahwa website resmi SDIT Nurul Rahmah telah diluncurkan. Kehadiran website ini menandai langkah maju menuju sekolah yang lebih modern dan terdepan. Informasi lebih cepat, sekolah lebih maju.</p> -->
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php
        $counter = 0;
        foreach (array_slice($news, 0, 2) as $n):
            $tanggalDB = esc($n['news_date']);; // Ganti dengan variable dari controller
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
            ];
        ?>
            <div class="owl-carousel-item position-relative">
                <img class="img-fluid" src="upload/news/<?= $n['news_image']; ?>" style="width: 100%; height: 100%; object-fit: cover; aspect-ratio: 11/6;" alt="">
                <div class="position-absolute top-0 start-0 w-100 h-100 d-flex align-items-center" style="background: rgba(24, 29, 56, .7);">
                    <div class="container">
                        <div class="row justify-content-start">
                            <div class="col-sm-10 col-lg-8">
                                <h5 class="text-primary text-uppercase mb-3 animated slideInDown"></h5>
                                <h1 class="display-3 text-white animated slideInDown"><?= $n['news_title']; ?></h1>
                                <p class="fs-5 text-white mb-4 pb-2"><?= word_limiter($n['news_text'], 4); ?></p>
                                <a href="detailnews/<?= $n['news_id']; ?>" class="btn btn-primary py-md-3 px-md-5 me-3 animated slideInLeft">Read More</a>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>

    </div>
</div>
<!-- Carousel End -->


<!-- Service Start -->
<!-- <div class="container-xxl py-5">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-4 col-sm-6 wow fadeInUp" data-wow-delay="0.1s">
                    <div class="service-item text-center pt-3">
                        <div class="p-4">
                            <i class="fa fa-3x fa-clock text-primary mb-4"></i>
                            <h5 class="mb-3">Full Day School</h5>
                            <p>SDIT Nurul Rahmah Kemayoran menyediakan fasilitas Full Day School yang mendukung perkembangan akademik dan karakter siswa melalui program belajar, ekstrakurikuler, serta kegiatan rohani dalam lingkungan yang aman dan nyaman.</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-sm-6 wow fadeInUp" data-wow-delay="0.3s">
                    <div class="service-item text-center pt-3">
                        <div class="p-4">
                            <i class="fa fa-3x fa-chalkboard-teacher text-primary mb-4">&nbsp;</i>
                            <h5 class="mb-3">Kelas Kecil</h5>
                            <p>Kelas Kecil di SDIT Nurul Rahmah Kemayoran, dengan rasio 1 guru untuk 15 siswa, memberikan perhatian lebih pada setiap anak, memastikan pembelajaran yang optimal, pengembangan potensi, dan kenyamanan belajar melalui pendekatan personal serta interaktif.</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-sm-6 wow fadeInUp" data-wow-delay="0.7s">
                    <div class="service-item text-center pt-3">
                        <div class="p-4">
                            <i class="fa fa-3x fa-book-open text-primary mb-4"></i>
                            <h5 class="mb-3">Tahfidz Subuh</h5>
                            <p>Program Tahfidz Subuh di SDIT Nurul Rahmah Kemayoran membimbing siswa menghafal Al-Qur'an di pagi hari, menciptakan suasana spiritual yang khusyuk dan disiplin, serta menanamkan kecintaan dan kedekatan pada Al-Qur'an sejak usia dini.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div> -->
<!-- Service End -->


<!-- About Start -->
<div class="container-xxl py-5">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.1s" style="min-height: 400px;">
                <div class="position-relative h-100">
                    <img class="img-fluid position-absolute w-100 h-100" src="img/about.jpg" alt="" style="object-fit: cover;">
                </div>
            </div>
            <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.3s">
                <h6 class="section-title bg-white text-start text-primary pe-3">Sambutan kami&nbsp;</h6>
                <h1 class="mb-4">Selamat Datang di Website Kami</h1>
                <p class="mb-4"> Assalamualaikum Warahmatullahi Wabarakatuh,&nbsp;</p>
                <p class="mb-4">Puji syukur kepada Allah SWT atas segala karunia-Nya. SDIT Nurul Rahmah Kemayoran berkomitmen untuk mendidik generasi yang cerdas, berakhlak mulia, dan kuat dalam iman. Kami terus berupaya memberikan pendidikan terbaik yang berbasis nilai-nilai Islam.&nbsp;</p>
                <p class="mb-4">Melalui website ini, kami ingin lebih dekat dengan orang tua dan masyarakat serta memperkenalkan program-program kami. Terima kasih atas kepercayaan yang diberikan. Semoga Allah SWT senantiasa memberikan keberkahan dalam setiap langkah kita.&nbsp;</p>
                <p class="mb-4">Wassalamualaikum Warahmatullahi Wabarakatuh.&nbsp;</p>
                <!--
<div class="row gy-2 gx-4 mb-4">
            <div class="col-sm-6">
                            <p class="mb-0"><i class="fa fa-arrow-right text-primary me-2"></i>Skilled Instructors</p>
                        </div>
                        <div class="col-sm-6">
                            <p class="mb-0"><i class="fa fa-arrow-right text-primary me-2"></i>Online Classes</p>
                        </div>
                        <div class="col-sm-6">
                            <p class="mb-0"><i class="fa fa-arrow-right text-primary me-2"></i>International Certificate</p>
                        </div>
                        <div class="col-sm-6">
                            <p class="mb-0"><i class="fa fa-arrow-right text-primary me-2"></i>Skilled Instructors</p>
                        </div>
                        <div class="col-sm-6">
                            <p class="mb-0"><i class="fa fa-arrow-right text-primary me-2"></i>Online Classes</p>
                        </div>
                        <div class="col-sm-6">
                            <p class="mb-0"><i class="fa fa-arrow-right text-primary me-2"></i>International Certificate</p>
                        </div>
                    </div>
-->

            </div>
        </div>
    </div>
</div>
<!-- About End -->
<!-- berita Start -->
<div class="container-xxl py-5">
    <div class="container">
        <div class="text-center wow fadeInUp" data-wow-delay="0.1s">
            <h6 class="section-title bg-white text-center text-primary px-3">Berita &amp; Artikel</h6>
            <h1 class="mb-5">Terbaru</h1>
        </div>

        <?php if (!empty($news)): ?>
            <div class="row g-4">
                <?php
                helper('text');
                $counter = 0;
                foreach (array_slice($news, 0, 4) as $n):  ?>
                    <div class="col-lg-3 col-md-6 col-sm-3 col-6 wow zoomIn" data-wow-delay="0.1s">
                        <div class="team-item bg-light">
                            <div class="overflow-hidden" style="aspect-ratio: 3 / 3;">
                                <img class="img-fluid" src="upload/news/<?= $n['news_image']; ?>" alt="" style="width: 100%; height: 100%; object-fit: cover;">
                            </div>
                            <div class="position-relative d-flex justify-content-center" style="margin-top: -23px;">
                                <div class="bg-light d-flex justify-content-center pt-2 px-3">
                                    <span class="text-primary fw-bold"><?= $n['news_date']; ?></span>
                                </div>
                            </div>
                            <div class="text-center p-4">
                                <h5 class="mb-0"><?= $n['news_title']; ?></h5>
                                <small><?= word_limiter($n['news_text'], 3); ?></small>
                                <div class="text-center mt-4">
                                    <a href="detailnews/<?= $n['news_id']; ?>" class="btn btn-primary px-2 py-1">Selengkapnya</a>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <!-- Tombol Selengkapnya -->
            <div class="text-center mt-4">
                <a href="semua-berita.html" class="btn btn-primary px-4 py-2">Berita Lainnya</a>
            </div>

        <?php else: ?>
            <!-- Tampilan ketika tidak ada berita -->
            <div class="text-center wow fadeInUp" data-wow-delay="0.1s">
                <div class="card bg-light border-0 py-5">
                    <div class="card-body">
                        <i class="fas fa-newspaper fa-3x text-muted mb-3"></i>
                        <h4 class="text-muted">Belum Ada Berita</h4>
                        <p class="text-muted">Tidak ada berita yang tersedia untuk saat ini.</p>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- berita End -->


<!-- Categories Start -->
<div class="container-xxl py-5 category">
    <div class="container">
        <div class="text-center wow fadeInUp" data-wow-delay="0.1s">
            <h6 class="section-title bg-white text-center text-primary px-3">Galeri&nbsp;</h6>
            <h1 class="mb-5">Event&nbsp;</h1>
        </div>

        <div class="row g-4">
            <?php foreach ($galeries as $g): ?>
                <div class="col-lg-6 col-md-6 wow zoomIn" data-wow-delay="0.1s">
                    <a class="position-relative d-block overflow-hidden" href="<?= $g['galery_link']; ?>">
                        <img class="img-fluid" src="upload/galery/<?= $g['galery_thumnail']; ?>" alt="" style="width: 100%; height: 100%; object-fit: cover; aspect-ratio: 3/2;">
                        <div class="bg-white text-center position-absolute bottom-0 end-0 py-2 px-3" style="margin: 1px;">
                            <h5 class="m-0"><?= $g['galery_title']; ?></h5>
                            <small class="text-primary"><?= $g['galery_jumlah']; ?> Foto</small>
                        </div>
                    </a>
                </div>
            <?php endforeach; ?>
        </div>
        <div class="text-center mt-4">
            <a href="/galery" class="btn btn-primary px-4 py-2">Selengkapnya</a>
        </div>
    </div>
</div>
<!-- Categories Start -->


<!-- Courses Start -->
<!-- <div class="container-xxl py-5">
        <div class="container">
            <div class="text-center wow fadeInUp" data-wow-delay="0.1s">
                <h6 class="section-title bg-white text-center text-primary px-3">Courses</h6>
                <h1 class="mb-5">Popular Courses</h1>
            </div>
            <div class="row g-4 justify-content-center">
                <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.1s">
                    <div class="course-item bg-light">
                        <div class="position-relative overflow-hidden">
                            <img class="img-fluid" src="img/course-1.jpg" alt="">
                            <div class="w-100 d-flex justify-content-center position-absolute bottom-0 start-0 mb-4">
                                <a href="#" class="flex-shrink-0 btn btn-sm btn-primary px-3 border-end" style="border-radius: 30px 0 0 30px;">Read More</a>
                                <a href="#" class="flex-shrink-0 btn btn-sm btn-primary px-3" style="border-radius: 0 30px 30px 0;">Join Now</a>
                            </div>
                        </div>
                        <div class="text-center p-4 pb-0">
                            <h3 class="mb-0">$149.00</h3>
                            <div class="mb-3">
                                <small class="fa fa-star text-primary"></small>
                                <small class="fa fa-star text-primary"></small>
                                <small class="fa fa-star text-primary"></small>
                                <small class="fa fa-star text-primary"></small>
                                <small class="fa fa-star text-primary"></small>
                                <small>(123)</small>
                            </div>
                            <h5 class="mb-4">Web Design & Development Course for Beginners</h5>
                        </div>
                        <div class="d-flex border-top">
                            <small class="flex-fill text-center border-end py-2"><i class="fa fa-user-tie text-primary me-2"></i>John Doe</small>
                            <small class="flex-fill text-center border-end py-2"><i class="fa fa-clock text-primary me-2"></i>1.49 Hrs</small>
                            <small class="flex-fill text-center py-2"><i class="fa fa-user text-primary me-2"></i>30 Students</small>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.3s">
                    <div class="course-item bg-light">
                        <div class="position-relative overflow-hidden">
                            <img class="img-fluid" src="img/course-2.jpg" alt="">
                            <div class="w-100 d-flex justify-content-center position-absolute bottom-0 start-0 mb-4">
                                <a href="#" class="flex-shrink-0 btn btn-sm btn-primary px-3 border-end" style="border-radius: 30px 0 0 30px;">Read More</a>
                                <a href="#" class="flex-shrink-0 btn btn-sm btn-primary px-3" style="border-radius: 0 30px 30px 0;">Join Now</a>
                            </div>
                        </div>
                        <div class="text-center p-4 pb-0">
                            <h3 class="mb-0">$149.00</h3>
                            <div class="mb-3">
                                <small class="fa fa-star text-primary"></small>
                                <small class="fa fa-star text-primary"></small>
                                <small class="fa fa-star text-primary"></small>
                                <small class="fa fa-star text-primary"></small>
                                <small class="fa fa-star text-primary"></small>
                                <small>(123)</small>
                            </div>
                            <h5 class="mb-4">Web Design & Development Course for Beginners</h5>
                        </div>
                        <div class="d-flex border-top">
                            <small class="flex-fill text-center border-end py-2"><i class="fa fa-user-tie text-primary me-2"></i>John Doe</small>
                            <small class="flex-fill text-center border-end py-2"><i class="fa fa-clock text-primary me-2"></i>1.49 Hrs</small>
                            <small class="flex-fill text-center py-2"><i class="fa fa-user text-primary me-2"></i>30 Students</small>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.5s">
                    <div class="course-item bg-light">
                        <div class="position-relative overflow-hidden">
                            <img class="img-fluid" src="img/course-3.jpg" alt="">
                            <div class="w-100 d-flex justify-content-center position-absolute bottom-0 start-0 mb-4">
                                <a href="#" class="flex-shrink-0 btn btn-sm btn-primary px-3 border-end" style="border-radius: 30px 0 0 30px;">Read More</a>
                                <a href="#" class="flex-shrink-0 btn btn-sm btn-primary px-3" style="border-radius: 0 30px 30px 0;">Join Now</a>
                            </div>
                        </div>
                        <div class="text-center p-4 pb-0">
                            <h3 class="mb-0">$149.00</h3>
                            <div class="mb-3">
                                <small class="fa fa-star text-primary"></small>
                                <small class="fa fa-star text-primary"></small>
                                <small class="fa fa-star text-primary"></small>
                                <small class="fa fa-star text-primary"></small>
                                <small class="fa fa-star text-primary"></small>
                                <small>(123)</small>
                            </div>
                            <h5 class="mb-4">Web Design & Development Course for Beginners</h5>
                        </div>
                        <div class="d-flex border-top">
                            <small class="flex-fill text-center border-end py-2"><i class="fa fa-user-tie text-primary me-2"></i>John Doe</small>
                            <small class="flex-fill text-center border-end py-2"><i class="fa fa-clock text-primary me-2"></i>1.49 Hrs</small>
                            <small class="flex-fill text-center py-2"><i class="fa fa-user text-primary me-2"></i>30 Students</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Courses End -->




<!-- Testimonial Start -->
<div class="container-xxl py-5 wow fadeInUp" data-wow-delay="0.1s">
    <div class="container">
        <div class="text-center">
            <h6 class="section-title bg-white text-center text-primary px-3">Testimoni</h6>
            <h1 class="mb-5">Kata Orang Tua Murid!&nbsp;&nbsp;</h1>
        </div>
        <div class="owl-carousel testimonial-carousel position-relative">
            <?php foreach ($testi as $t): ?>
                <div class="testimonial-item text-center">
                    <img class="border rounded-circle p-2 mx-auto mb-3" src="upload/testi/<?= $t['thumnail_testi']; ?>" style="width: 80px; height: 80px;">
                    <h5 class="mb-0"><?= $t['nama_testi']; ?></h5>
                    <p>Orang Tua Dari <?= $t['murid_testi']; ?></p>
                    <div class="testimonial-text bg-light text-center p-4">
                        <p class="mb-0"><?= $t['isi_testi']; ?></p>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>
<!-- Testimonial End -->