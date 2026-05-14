<!-- About Start -->
<?php foreach ($news as $n): ?>
    <div class="container-xxl py-5">
        <div class="container">
            <div class="row g-5 d-flex flex-column align-items-center">
                <div class="col-12 wow fadeInUp" data-wow-delay="0.1s" style="min-height: 400px;">
                    <div class="overflow-hidden" style="aspect-ratio: 3 / 3;">
                        <img class="img-fluid" src="../upload/news/<?= $n['news_image']; ?>" alt="" style="width: 100%; height: 100%; object-fit: cover;">
                    </div>
                </div>
                <div class="col-12 wow fadeInUp text-center" data-wow-delay="0.3s">
                    <h6 class="section-title bg-white text-primary px-3 d-inline-block"><?= $n['news_date']; ?></h6>
                    <h1 class="mb-4"><?= $n['news_title']; ?></h1>
                    <p class="mb-4" style="text-align: justify;"><?= $n['news_text']; ?></p>

                </div>
            </div>
        </div>
    </div>
<?php endforeach; ?>
<!-- About End -->