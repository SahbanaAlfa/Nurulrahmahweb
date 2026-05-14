<!-- Header Start -->
<div class="container-fluid bg-primary py-5 mb-5"
    style=" background: linear-gradient(rgba(24, 29, 56, .7), rgba(24, 29, 56, .7)), url(../img/berita.jpg);
    background-position: center center;
    background-repeat: no-repeat;
    background-size: cover;">
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-10 text-center">
                <h1 class="display-3 text-white animated slideInDown">Berita</h1>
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
            <h6 class="section-title bg-white text-center text-primary px-3">Berita &amp; Artikel</h6>
            <h1 class="mb-5">Terbaru</h1>
        </div>

        <?php if (!empty($news)): ?>
            <div class="row g-4">
                <?php foreach ($news as $n): ?>
                    <div class="col-lg-3 col-md-6 wow fadeInUp" data-wow-delay="0.1s">
                        <a href="detailnews/<?= $n['news_id']; ?>" class="news-link">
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
                                    <small><?= word_limiter($n['news_text'], 4); ?></small>
                                </div>
                            </div>
                        </a>
                    </div>
                <?php endforeach; ?>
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
<!-- Team End -->