<!-- Footer Start -->
<div class="container-fluid bg-dark text-light footer pt-5 mt-5 wow fadeIn" data-wow-delay="0.1s">
    <div class="container py-5">
        <div class="row g-5">
            <div class="col-lg-3 col-md-6">
                <h4 class="text-white mb-3">Kontak&nbsp;</h4>
                <p class="mb-2"><i class="fa fa-map-marker-alt me-3"></i>Jl. Teuku Umar Gang II No. 17 Kemayoran, Bangkalan</p>
                <p class="mb-2"><i class="fa fa-phone-alt me-3"></i>+012 345 67890</p>
                <p class="mb-2"><i class="fa fa-envelope me-3"></i>sdit.nurulrahmahkemayoran@gmail.com</p>
                <div class="d-flex pt-2">
                    <a class="btn btn-outline-light btn-social" href=""><i class="fab fa-instagram"></i></a>
                    <a class="btn btn-outline-light btn-social" href=""><i class="fab fa-youtube"></i></a>
                </div>
            </div>

            <!-- Logo di bagian kanan -->
            <div class="col-lg-3 col-md-6 ms-auto">
                <div class="text-center">
                    <img src="<?= base_url('img/icon.png') ?>" alt="Logo SDIT Nurul Rahmah" class="img-fluid mb-3" style="max-height: 120px;">
                    <h5 class="text-white">SDIT Nurul Rahmah Kemayoran</h5>
                </div>
            </div>
        </div>
    </div>
    <div class="container">
        <div class="copyright">
            <div class="row">
                <div class="col-md-9 text-center text-md-start mb-3 mb-md-0">
                    &copy; <a class="border-bottom" href="#">SDIT Nurul Rahmah Kemayoran</a>, All Right Reserved.

                    <!--/*** This template is free as long as you keep the footer author's credit link/attribution link/backlink. If you'd like to use the template without the footer author's credit link/attribution link/backlink, you can purchase the Credit Removal License from "https://htmlcodex.com/credit-removal". Thank you for your support. ***/-->
                    Designed By <a class="border-bottom" href="">SDIT Nurul Rahmah Kemayoran</a>
                </div>
            </div>
        </div>
    </div>
</div>


<!-- Back to Top -->
<a href="#" class="btn btn-lg btn-primary btn-lg-square back-to-top"><i class="bi bi-arrow-up"></i></a>


<!-- JavaScript Libraries -->
<script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= base_url('lib/wow/wow.min.js') ?>"></script>
<script src="<?= base_url('lib/easing/easing.min.js') ?>"></script>
<script src="<?= base_url('lib/waypoints/waypoints.min.js') ?>"></script>
<script src="<?= base_url('lib/owlcarousel/owl.carousel.min.js') ?>"></script>

<!-- Template Javascript -->
<script src="<?= base_url('js/main.js') ?>"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const track = document.querySelector('.slider-track');
        const items = document.querySelectorAll('.slider-item');
        const prevBtn = document.querySelector('.slider-prev');
        const nextBtn = document.querySelector('.slider-next');
        let currentSlide = 0;
        let autoSlideInterval;

        // Calculate item width including margin
        const itemStyle = getComputedStyle(items[0]);
        const itemWidth = items[0].offsetWidth +
            parseInt(itemStyle.marginLeft) +
            parseInt(itemStyle.marginRight);

        // Hide navigation buttons if not enough items
        if (items.length <= 4) {
            prevBtn.style.display = 'none';
            nextBtn.style.display = 'none';
        }

        // Function to move to a specific slide
        function goToSlide(slideIndex) {
            if (slideIndex < 0) slideIndex = items.length - 1;
            if (slideIndex >= items.length) slideIndex = 0;

            const position = -slideIndex * itemWidth;
            track.style.transform = `translateX(${position}px)`;
            currentSlide = slideIndex;
        }

        // Next button event
        nextBtn.addEventListener('click', function() {
            goToSlide(currentSlide + 1);
            resetAutoSlide();
        });

        // Previous button event
        prevBtn.addEventListener('click', function() {
            goToSlide(currentSlide - 1);
            resetAutoSlide();
        });

        // Auto slide function
        function startAutoSlide() {
            autoSlideInterval = setInterval(() => {
                goToSlide(currentSlide + 1);
            }, 3000); // Slide every 3 seconds
        }

        // Reset auto slide timer
        function resetAutoSlide() {
            clearInterval(autoSlideInterval);
            startAutoSlide();
        }

        // Pause auto slide on hover
        const slider = document.querySelector('.slider-container');
        slider.addEventListener('mouseenter', function() {
            clearInterval(autoSlideInterval);
        });

        // Resume auto slide when not hovering
        slider.addEventListener('mouseleave', function() {
            startAutoSlide();
        });

        // Start auto slide initially
        if (items.length > 1) {
            startAutoSlide();
        }

        // Responsive adjustments
        let resizeTimer;
        window.addEventListener('resize', function() {
            clearTimeout(resizeTimer);
            resizeTimer = setTimeout(function() {
                const newItemWidth = items[0].offsetWidth +
                    parseInt(getComputedStyle(items[0]).marginLeft) +
                    parseInt(getComputedStyle(items[0]).marginRight);
                const position = -currentSlide * newItemWidth;
                track.style.transform = `translateX(${position}px)`;
            }, 250);
        });
    });
</script>
<script>
    const events = [{
            date: "2025-01-20",
            title: "Event A",
            description: "Deskripsi Event A"
        },
        {
            date: "2025-01-25",
            title: "Event B",
            description: "Deskripsi Event B"
        },
        {
            date: "2025-02-05",
            title: "Event C",
            description: "Deskripsi Event C"
        },
        {
            date: "2025-02-15",
            title: "Event D",
            description: "Deskripsi Event D"
        },
    ];

    let currentMonth = new Date().getMonth();
    let currentYear = new Date().getFullYear();
    const today = new Date().toISOString().split("T")[0];
    let selectedDate = null;

    function renderCalendar() {
        const daysContainer = document.getElementById("calendarDays");
        const monthYearLabel = document.getElementById("monthYear");
        const eventDetails = document.getElementById("eventDetails");
        const eventList = document.getElementById("eventListItems");

        daysContainer.innerHTML = "";
        eventDetails.innerHTML = "<p><strong>Event Selanjutnya:</strong> Klik tanggal untuk melihat detail.</p>";
        eventList.innerHTML = "";

        const monthNames = [
            "Januari", "Februari", "Maret", "April", "Mei", "Juni",
            "Juli", "Agustus", "September", "Oktober", "November", "Desember"
        ];
        const daysInMonth = new Date(currentYear, currentMonth + 1, 0).getDate();
        const firstDay = new Date(currentYear, currentMonth, 1).getDay();

        monthYearLabel.textContent = `${monthNames[currentMonth]} ${currentYear}`;

        // Tambahkan kotak kosong untuk hari sebelum tanggal 1
        for (let i = 0; i < firstDay; i++) {
            daysContainer.innerHTML += `<div></div>`;
        }

        // Render tanggal dalam bulan
        for (let day = 1; day <= daysInMonth; day++) {
            const date = `${currentYear}-${String(currentMonth + 1).padStart(2, "0")}-${String(day).padStart(2, "0")}`;
            const event = events.filter(e => e.date === date);
            const dayElement = document.createElement("div");

            dayElement.textContent = day;
            dayElement.onclick = () => {
                const previouslySelected = document.querySelector(".calendar-days .selected");
                if (previouslySelected) {
                    previouslySelected.classList.remove("selected");
                }
                dayElement.classList.add("selected");
                selectedDate = date;

                if (event.length > 0) {
                    eventDetails.innerHTML = `
                            <h3>${event[0].title}</h3>
                            <p><strong>Tanggal:</strong> ${event[0].date}</p>
                            <p>${event[0].description}</p>
                        `;
                } else {
                    eventDetails.innerHTML = `
                            <p><strong>Tanggal:</strong> ${date}</p>
                            <p>Tidak ada agenda untuk tanggal ini.</p>
                        `;
                }
            };

            if (event.length > 0) {
                dayElement.classList.add("event");
            }

            if (date === today) {
                dayElement.classList.add("today");
            }

            if (date === selectedDate) {
                dayElement.classList.add("selected");
            }

            daysContainer.appendChild(dayElement);
        }

        // Tampilkan semua event dalam bulan ini
        const monthEvents = events.filter(event => {
            const eventDate = new Date(event.date);
            return eventDate.getMonth() === currentMonth && eventDate.getFullYear() === currentYear;
        });

        if (monthEvents.length > 0) {
            monthEvents.forEach(event => {
                const listItem = document.createElement("li");
                listItem.innerHTML = `<strong>${event.title}</strong> - ${event.date}<br>${event.description}`;
                eventList.appendChild(listItem);
            });
        } else {
            eventList.innerHTML = "<li>Tidak ada agenda untuk bulan ini.</li>";
        }
    }

    function prevMonth() {
        currentMonth--;
        if (currentMonth < 0) {
            currentMonth = 11;
            currentYear--;
        }
        selectedDate = null; // Reset pilihan saat pindah bulan
        renderCalendar();
    }

    function nextMonth() {
        currentMonth++;
        if (currentMonth > 11) {
            currentMonth = 0;
            currentYear++;
        }
        selectedDate = null; // Reset pilihan saat pindah bulan
        renderCalendar();
    }

    renderCalendar();
</script>
</body>

</html>