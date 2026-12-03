<!doctype html>
<html lang="en" class="h-100">

<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="Website Web Coffe">
    <meta name="author" content="Kelompok 5">

    <!-- Title -->
    <title>Web Coffee</title>

    <!-- Favicon icon -->
    <link rel="shortcut icon" href="assets/img/coffee-logo.ico" type="image/x-icon">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-rbsA2VBKQhggwzxH7pPCaAqO46MgnOM80zW1RWuH61DGLwZJEdK2Kadq2F9CUG65" crossorigin="anonymous">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.2/font/bootstrap-icons.css">

    <!-- Font -->
    <link href="https://fonts.googleapis.com/css?family=Raleway:100,200,300,400,500,600,700,800,900&amp;display=swap" rel="stylesheet">

    <!-- Custom Style -->
    <link rel="stylesheet" href="assets/css/style.css">

    <!-- Style Section Menu -->
    <style>
        :root {
            --espresso: #2b1a12;
            --roast: #4a2c1d;
            --caramel: #c68642;
            --oat: #f3e9dc;
        }

        .porto-card { border-radius: 22px; overflow: hidden; background: #fff; box-shadow: 0 6px 22px rgba(74, 44, 29, .1); }
        .menu-item { cursor: pointer; transition: transform .25s ease, box-shadow .25s ease; }
        .menu-item:hover { transform: translateY(-6px); box-shadow: 0 12px 28px rgba(74, 44, 29, .18); }
        .porto-img { overflow: hidden; aspect-ratio: 4 / 3; background: var(--oat); }
        .porto-img img { width: 100%; height: 100%; object-fit: cover; transition: transform .7s ease; }
        .porto-card:hover .porto-img img { transform: scale(1.08); }
        .porto-card .tag { display: inline-block; font-size: .8rem; font-weight: 700; color: var(--caramel); margin-bottom: .25rem; }
        .porto-card h5 { margin-bottom: .35rem; }
        .porto-card p { color: #6b5445; margin-bottom: 0; }
    </style>
</head>

<body id="home" class="d-flex flex-column h-100">
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-light py-4 bg-nav">
        <div class="container">
            <!-- Brand -->
            <a class="navbar-brand" href="/">
                <img src="assets/img/coffee-logo.svg" alt="Digital Creative" width="42" height="42" class="d-inline-block mt--2 me-2">
                <span class="text-body fs-4 fw-bolder">COFFEE WEB</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse py-3 py-lg-1" id="navbarSupportedContent">
                <!-- Menu -->
                <ul class="navbar-nav mx-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link mx-3" href="#home">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link mx-3" href="#services">Services</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link mx-3" href="#about">About</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link mx-3" href="#menu">Menu</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link mx-3" href="#contact">Contact</a>
                    </li>
                    <li class="nav-item d-flex align-items-center ms-lg-2">
                        <a href="/login" class="btn btn-sm rounded-pill px-4 py-2 text-white bg-coffe-dark"><i class="bi bi-person-lock me-1"></i> Login Admin</a>
                    </li>
                </ul>
                <!-- Social Media -->
                <div class="d-flex mt-3 ms-3 mt-md-0 ms-md-0">
                    <a href="#" target="_blank" class="btn btn-social-media me-3">
                        <i class="bi bi-facebook"></i>
                    </a>
                    <a href="#" target="_blank" class="btn btn-social-media me-3">
                        <i class="bi bi-instagram"></i>
                    </a>
                    <a href="#" target="_blank" class="btn btn-social-media me-3">
                        <i class="bi bi-youtube"></i>
                    </a>
                    <a href="https://github.com/Aldilas059/Tugas-Akhir-IS.git" target="_blank" class="btn btn-social-media">
                        <i class="bi bi-github"></i>
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="flex-shrink-0">
        <!-- Heroes -->
        <div class="container col-xxl-8 px-4 py-5">
            <div class="row flex-lg-row-reverse align-items-center g-5">
                <div class="col-lg-5">
                    <img src="assets/img/man.svg" class="d-block mx-lg-auto img-fluid" alt="Digital Creative" loading="lazy">
                </div>
                <div class="col-lg-7">
                    <h1 class="fw-bold lh-2 mb-4">Coffee Web Find your ideal coffee</h1>
                    <p class="lead mb-5">Crafted from freshly roasted specialty beans and brewed to perfection. Explore our signature menu, check real-time availability, and place your order directly from your table or for takeaway.</p>
                    <div class="d-grid gap-2 d-md-flex justify-content-md-start">
                        <a href="https://api.whatsapp.com/send?phone=6285705041214&text=Assalamualaikum.." class="btn btn-primary rounded-pill px-4 py-2 whatsapp-btn"><i class="bi bi-whatsapp me-2"></i> Let's talk with us</a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Services -->
        <link rel="stylesheet" href="assets/css/services.css">
        <section id="services">
            <div class="container">
                <div class="sv-head sv-reveal">
                    <span class="sv-eyebrow">What We Offer</span>
                    <h2 class="sv-title">Our <em>Services</em></h2>
                    <p class="sv-lead">From your morning cup to your next celebration, here is how we bring great coffee into your day.</p>
                </div>

                <div class="sv-grid">
                    <article class="sv-card sv-reveal">
                        <div class="sv-media"><img src="assets/img/services/dine-in.jpg" alt="Warm interior of the café with tables and plants" width="900" height="675" loading="lazy"></div>
                        <div class="sv-body">
                            <span class="sv-icon" aria-hidden="true"><i class="bi bi-cup-hot"></i></span>
                            <h3>Dine-In Café</h3>
                            <p>A cosy space to slow down, work or catch up with friends over a freshly brewed cup.</p>
                            <a href="https://api.whatsapp.com/send?phone=6281377783334&amp;text=Hello%2C%20I%20would%20like%20to%20reserve%20a%20table." class="sv-link" target="_blank" rel="noopener">Reserve a table <i class="bi bi-arrow-right" aria-hidden="true"></i></a>
                        </div>
                    </article>
                    <article class="sv-card sv-reveal">
                        <div class="sv-media"><img src="assets/img/services/takeaway.jpg" alt="Customer paying for an order at the coffee counter" width="900" height="675" loading="lazy"></div>
                        <div class="sv-body">
                            <span class="sv-icon" aria-hidden="true"><i class="bi bi-bag"></i></span>
                            <h3>Takeaway &amp; Pickup</h3>
                            <p>Order ahead on our website and collect your drink at the counter, ready when you are.</p>
                            <a href="#menu" class="sv-link">Order now <i class="bi bi-arrow-right" aria-hidden="true"></i></a>
                        </div>
                    </article>
                    <article class="sv-card sv-reveal">
                        <div class="sv-media"><img src="assets/img/services/beans.jpg" alt="Sack filled with freshly roasted coffee beans" width="900" height="675" loading="lazy"></div>
                        <div class="sv-body">
                            <span class="sv-icon" aria-hidden="true"><i class="bi bi-box-seam"></i></span>
                            <h3>Fresh Roasted Beans</h3>
                            <p>Take our small-batch roasts home, whole bean or ground to suit your brewing method.</p>
                            <a href="https://api.whatsapp.com/send?phone=6281377783334&amp;text=Hello%2C%20I%20would%20like%20to%20buy%20coffee%20beans." class="sv-link" target="_blank" rel="noopener">Buy beans <i class="bi bi-arrow-right" aria-hidden="true"></i></a>
                        </div>
                    </article>
                    <article class="sv-card sv-reveal">
                        <div class="sv-media"><img src="assets/img/services/class.jpg" alt="Barista pouring milk to make latte art" width="900" height="675" loading="lazy"></div>
                        <div class="sv-body">
                            <span class="sv-icon" aria-hidden="true"><i class="bi bi-mortarboard"></i></span>
                            <h3>Barista Classes</h3>
                            <p>Hands-on sessions covering espresso, manual brew and latte art, for beginners and up.</p>
                            <a href="https://api.whatsapp.com/send?phone=6281377783334&amp;text=Hello%2C%20I%20would%20like%20to%20join%20a%20barista%20class." class="sv-link" target="_blank" rel="noopener">Join a class <i class="bi bi-arrow-right" aria-hidden="true"></i></a>
                        </div>
                    </article>
                    <article class="sv-card sv-reveal">
                        <div class="sv-media"><img src="assets/img/services/catering.jpg" alt="Friends holding three cups of coffee together" width="900" height="675" loading="lazy"></div>
                        <div class="sv-body">
                            <span class="sv-icon" aria-hidden="true"><i class="bi bi-truck"></i></span>
                            <h3>Coffee Catering</h3>
                            <p>We bring the coffee bar to your office, campus event or celebration.</p>
                            <a href="https://api.whatsapp.com/send?phone=6281377783334&amp;text=Hello%2C%20I%20would%20like%20to%20book%20coffee%20catering." class="sv-link" target="_blank" rel="noopener">Book catering <i class="bi bi-arrow-right" aria-hidden="true"></i></a>
                        </div>
                    </article>
                    <article class="sv-card sv-reveal">
                        <div class="sv-media"><img src="assets/img/services/events.jpg" alt="Leafy indoor café space set with wooden tables" width="900" height="675" loading="lazy"></div>
                        <div class="sv-body">
                            <span class="sv-icon" aria-hidden="true"><i class="bi bi-calendar-event"></i></span>
                            <h3>Private Events</h3>
                            <p>Host meetings, community gatherings and birthdays in our space with a tailored menu.</p>
                            <a href="https://api.whatsapp.com/send?phone=6281377783334&amp;text=Hello%2C%20I%20would%20like%20to%20plan%20a%20private%20event." class="sv-link" target="_blank" rel="noopener">Plan an event <i class="bi bi-arrow-right" aria-hidden="true"></i></a>
                        </div>
                    </article>
                </div>
            </div>
        </section>
        <script src="assets/js/services.js" defer></script>
        <!-- /Services -->

        <!-- About (Coffee Shop) -->
        <link rel="stylesheet" href="assets/css/about.css?v=5">
        <section id="about" class="py-5">
            <div class="container">
                <div class="ab-wrap">
                    <!-- Intro -->
                    <div class="row align-items-center g-5 ab-intro">
                        <div class="col-lg-6">
                            <div class="ab-collage">
                                <figure class="ab-photo ab-photo-main ab-reveal-img">
                                    <img src="assets/img/about/latte.jpg" alt="Latte art served on a wooden table among plants" loading="lazy" data-ab-speed="-0.06">
                                </figure>
                                <figure class="ab-photo ab-photo-sub ab-reveal-img">
                                    <img src="assets/img/about/barista.jpg" alt="Barista preparing a pour-over coffee" loading="lazy" data-ab-speed="0.05">
                                </figure>

                                <div class="ab-exp ab-reveal">
                                    <span class="ab-exp-num" data-count="9">0</span>
                                    <span class="ab-exp-txt">Years of<br>Brewing</span>
                                </div>

                                <div class="ab-seal" aria-hidden="true">
                                    <svg viewBox="0 0 200 200">
                                        <defs><path id="abSeal" d="M100,100 m-74,0 a74,74 0 1,1 148,0 a74,74 0 1,1 -148,0"/></defs>
                                        <text><textPath href="#abSeal" textLength="462" lengthAdjust="spacing">SPECIALTY COFFEE ✦ ROASTED IN-HOUSE ✦ </textPath></text>
                                    </svg>
                                    <i class="bi bi-cup-hot-fill"></i>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-6">
                            <span class="ab-eyebrow ab-reveal">About Us</span>
                            <h2 class="ab-title" data-ab-split>Crafted with passion, <em>served with soul.</em></h2>
                            <p class="ab-lead ab-reveal">We are a specialty coffee house built on one simple belief: great coffee brings people together. Every bean we serve is ethically sourced, roasted in small batches in our own roastery and brewed by baristas who truly care about the craft.</p>

                            <blockquote class="ab-quote ab-reveal">
                                <p>“Every cup tells the story of the hands that grew, roasted and poured it.”</p>
                                <footer>The Founder &amp; Head Roaster</footer>
                            </blockquote>

                            <ul class="ab-points">
                                <li class="ab-reveal"><i class="bi bi-check2"></i>Single-origin &amp; direct-trade beans</li>
                                <li class="ab-reveal"><i class="bi bi-check2"></i>Roasted fresh every single week</li>
                                <li class="ab-reveal"><i class="bi bi-check2"></i>Certified, award-winning baristas</li>
                                <li class="ab-reveal"><i class="bi bi-check2"></i>Homemade pastries &amp; desserts</li>
                            </ul>

                            <div class="ab-actions ab-reveal">
                                <a href="#contact" class="ab-btn">Visit Our Café <i class="bi bi-arrow-up-right"></i></a>
                                <div class="ab-hours">
                                    <i class="bi bi-clock"></i>
                                    <span><strong>Open Daily</strong>07:00 AM – 11:00 PM</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Marquee -->
            <div class="ab-marquee" aria-hidden="true">
                <div class="ab-marquee-track">
                    <span>Espresso</span><i>✦</i><span>Cappuccino</span><i>✦</i><span>Flat White</span><i>✦</i><span>Cold Brew</span><i>✦</i><span>Pour Over</span><i>✦</i><span>Mocha</span><i>✦</i>
                    <span>Espresso</span><i>✦</i><span>Cappuccino</span><i>✦</i><span>Flat White</span><i>✦</i><span>Cold Brew</span><i>✦</i><span>Pour Over</span><i>✦</i><span>Mocha</span><i>✦</i>
                </div>
            </div>

            <div class="container">
                <!-- Stats band -->
                <div class="ab-band ab-reveal">
                    <div class="ab-band-bg" style="background-image:url('assets/img/about/interior.jpg')" data-ab-speed="-0.08"></div>
                    <div class="ab-band-inner">
                        <div class="ab-band-head">
                            <span class="ab-eyebrow ab-eyebrow-light">Our Numbers</span>
                            <h3>A neighbourhood favourite, one cup at a time.</h3>
                        </div>
                        <div class="ab-stats">
                            <div class="ab-stat"><span class="ab-num" data-count="12" data-suffix="+">0</span><span class="ab-label">Bean Origins</span></div>
                            <div class="ab-stat"><span class="ab-num" data-count="50" data-suffix="K+">0</span><span class="ab-label">Cups Served</span></div>
                            <div class="ab-stat"><span class="ab-num" data-count="25" data-suffix="">0</span><span class="ab-label">Signature Drinks</span></div>
                            <div class="ab-stat"><span class="ab-num" data-count="4.9" data-decimals="1" data-suffix="">0</span><span class="ab-label">Guest Rating</span></div>
                        </div>
                    </div>
                </div>

                <!-- From bean to cup -->
                <div class="ab-process-head">
                    <div>
                        <span class="ab-eyebrow ab-reveal">Our Process</span>
                        <h3 class="ab-title ab-title-sm" data-ab-split>From bean <em>to cup.</em></h3>
                    </div>
                    <p class="ab-reveal">Four careful steps stand between a coffee cherry and the cup in your hands. We never skip a single one.</p>
                </div>

                <div class="ab-process">
                    <article class="ab-card ab-reveal">
                        <img src="assets/img/about/beans.jpg" alt="Freshly roasted coffee beans" loading="lazy">
                        <div class="ab-card-body">
                            <span class="ab-card-no">01</span>
                            <h4>Source</h4>
                            <p>Hand-picked beans from high-altitude farms we partner with directly.</p>
                        </div>
                    </article>
                    <article class="ab-card ab-reveal">
                        <img src="assets/img/about/roast.jpg" alt="Ground coffee and espresso tools on wood" loading="lazy">
                        <div class="ab-card-body">
                            <span class="ab-card-no">02</span>
                            <h4>Roast</h4>
                            <p>Small-batch roasting profiles designed to unlock every origin's notes.</p>
                        </div>
                    </article>
                    <article class="ab-card ab-reveal">
                        <img src="assets/img/about/brew.jpg" alt="Espresso portafilters with beans, grounds and latte" loading="lazy">
                        <div class="ab-card-body">
                            <span class="ab-card-no">03</span>
                            <h4>Brew</h4>
                            <p>Precise grind, dose and extraction, dialled in every morning.</p>
                        </div>
                    </article>
                    <article class="ab-card ab-reveal">
                        <img src="assets/img/about/enjoy.jpg" alt="Friends toasting with two latte cups" loading="lazy">
                        <div class="ab-card-body">
                            <span class="ab-card-no">04</span>
                            <h4>Share</h4>
                            <p>Served warm, with a smile, in a space made for good conversations.</p>
                        </div>
                    </article>
                </div>
            </div>
        </section>
        <script src="assets/js/about.js?v=5" defer></script>
        <!-- /About -->

        <!-- Menu (Otomatis terhubung ke Backend FastAPI) -->
        <div id="menu" class="container text-center py-5">
            <div class="row">
                <div class="col-lg-8 mx-auto">
                    <h3 class="fw-bold lh-2 mb-3">Our Menu</h3>
                    <p class="lead">Pilih menu favoritmu, cek ketersediaan stok, dan pesan langsung di sini.</p>
                </div>
            </div>

            <!-- Daftar kartu menu diisi otomatis oleh JavaScript -->
            <div id="menu-list" class="row text-start py-4">
                <div class="col-12 text-center text-muted py-4">Memuat daftar menu...</div>
            </div>
        </div>

        <!-- Modal Pop-up Pemesanan & Detail Menu -->
        <div class="modal fade" id="menuModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content border-0 overflow-hidden rounded-4 shadow">
                    <div class="position-relative">
                        <img id="modalMenuImg" src="" class="w-100" style="height: 230px; object-fit: cover;" alt="Detail Menu">
                        <button type="button" class="btn-close bg-white p-2 rounded-circle position-absolute top-0 end-0 m-3 shadow-sm" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body p-4 text-start">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span id="modalMenuTag" class="tag mb-0"></span>
                            <span id="modalMenuStockBadge" class="badge"></span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <h4 id="modalMenuTitle" class="fw-bold mb-0"></h4>
                            <span id="modalMenuPrice" class="fs-5 fw-bold text-dark"></span>
                        </div>
                        <p id="modalMenuDesc" class="text-muted small mb-3"></p>

                        <hr>

                        <!-- Alert status pesanan -->
                        <div id="order-alert" class="alert d-none py-2 small" role="alert"></div>

                        <!-- Form Pemesanan -->
                        <form id="orderForm">
                            <input type="hidden" id="orderItemId">
                            <div class="mb-3">
                                <label for="customerName" class="form-label fw-semibold small">Nama Pemesan / No. Meja</label>
                                <input type="text" id="customerName" class="form-control" placeholder="Contoh: Aldilas - Meja 3" required>
                            </div>
                            <div class="mb-3">
                                <label for="orderType" class="form-label fw-semibold small">Tipe Pesanan</label>
                                <select id="orderType" class="form-select" required>
                                    <option value="Dine In" selected>Dine In (Makan di Tempat)</option>
                                    <option value="Take Away">Take Away (Bawa Pulang)</option>
                                </select>
                            </div>
                            <div class="row g-2 mb-3">
                                <div class="col-6">
                                    <label for="orderQty" class="form-label fw-semibold small">Jumlah Pesan</label>
                                    <input type="number" id="orderQty" class="form-control" value="1" min="1" required>
                                </div>
                                <div class="col-6">
                                    <label class="form-label fw-semibold small">Total Harga</label>
                                    <input type="text" id="orderTotalPreview" class="form-control bg-light fw-bold" readonly>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label for="orderNotes" class="form-label fw-semibold small">Catatan (Opsional)</label>
                                <input type="text" id="orderNotes" class="form-control" placeholder="Less sugar, es terpisah, dll.">
                            </div>
                            <button type="submit" id="btnSubmitOrder" class="btn btn-dark w-100 rounded-pill py-2 fw-semibold">
                                <i class="bi bi-bag-check me-1"></i> Kirim Pesanan
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Contact -->
        <div id="contact" class="container text-center pt-4 pb-5">
            <div class="row">
                <div class="col-lg-8 mx-auto">
                    <h3 class="fw-bold lh-2 mb-3 text-coffe-dark">HUBUNGI KAMI</h3>
                    <p class="lead text-muted">Kunjungi toko kami atau hubungi kami untuk pemesanan kopi, reservasi tempat, dan kolaborasi event.</p>
                </div>
            </div>

            <div class="row align-items-start text-start g-5 pt-4 pb-5">
                <div class="col-lg-7">
                    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d15829.56199332462!2d110.45864428715817!3d-7.309952399999996!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e7a78633d53ebbf%3A0x18a4c33b6814677d!2sKampus%203%20Universitas%20Islam%20Negeri%20Salatiga!5e0!3m2!1sid!2sid!4v1794459893446!5m2!1sid!2sid" class="rounded-4 shadow-sm" width="100%" height="410" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="strict-origin-when-cross-origin"></iframe>
                </div> 
                <div class="col-lg-5">
                    <div class="card h-100 border-0 rounded-4 shadow-sm bg-coffe-light">
                        <div class="card-body p-4 pb-0">
                            <div class="d-flex py-2">
                                <div class="flex-shrink-0">
                                    <i class="bi bi-geo-alt text-coffe fs-3"></i>
                                </div>
                                <div class="flex-grow-1 ms-3">
                                    <h5 class="mb-1 text-coffe-dark">Alamat</h5>
                                    <p class="text-muted">UIN Salatiga</p>
                                </div>
                            </div>
                            <hr class="hr-dotted mt-0 border-coffe">
                            <div class="d-flex py-2">
                                <div class="flex-shrink-0">
                                    <i class="bi bi-whatsapp text-coffe fs-4"></i>
                                </div>
                                <div class="flex-grow-1 ms-3">
                                    <h5 class="mb-1 text-coffe-dark">WhatsApp</h5>
                                    <p class="text-muted">+62 857-0504-1214</p>
                                </div>
                            </div>
                            <hr class="hr-dotted mt-0 border-coffe">
                            <div class="d-flex py-2">
                                <div class="flex-shrink-0">
                                    <i class="bi bi-envelope text-coffe fs-4"></i>
                                </div>
                                <div class="flex-grow-1 ms-3">
                                    <h5 class="mb-1 text-coffe-dark">Email</h5>
                                    <p class="text-muted">aldilasvryan78@gmail.com</p>
                                </div>
                            </div>
                            <hr class="hr-dotted mt-0 border-coffe">
                            <div class="d-flex py-2">
                                <div class="flex-shrink-0">
                                    <i class="bi bi-clock text-coffe fs-4"></i>
                                </div>
                                <div class="flex-grow-1 ms-3">
                                    <h5 class="mb-1 text-coffe-dark">Jam Operasional</h5>
                                    <p class="text-muted">Senin - Minggu, 08.00 - 22.00 WIB</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer class="footer mt-auto py-4 bg-coffe-dark">
        <div class="container">
            <div class="d-flex flex-column flex-md-row align-items-center align-items-md-left text-light">
                <div class="copyright text-center mb-2 mb-md-0">
                    &copy; 2026 - <a href="#" class="fw-bolder text-coffe-accent text-decoration-none">Coffe Web Team</a>. All rights reserved.
                </div>
                <div class="link ms-md-auto">
                    <a href="#" class="text-light text-decoration-none footer-link">Terms & Conditions</a>
                </div>
            </div>
        </div>
    </footer>

    <!-- Popper and Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js" integrity="sha384-oBqDVmMz9ATKxIep9tiCxS/Z9fNfEXiDAYTujMAeBAsjFuCZSmKbSSUnQlmh/jp3" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.min.js" integrity="sha384-cuYeSxntonz0PPNlHhBs68uyIAVpIIOZZ5JqeqvYYIcEL727kskC66kF92t6Xl2V" crossorigin="anonymous"></script>

    <!-- Script Menu Dinamis, Stok & Pemesanan -->
    <script>
        const BACKEND_URL = "http://127.0.0.1:8000";
        const FALLBACK_IMG = "https://images.unsplash.com/photo-1509042239860-f550ce710b93?auto=format&fit=crop&w=800&q=70";
        let menuData = [];
        let selectedPrice = 0;

        function formatRupiah(num) {
            return "Rp " + Number(num).toLocaleString("id-ID");
        }

        // 1. Ambil daftar menu, foto, dan stok dari FastAPI
        async function fetchMenus() {
            const container = document.getElementById("menu-list");
            try {
                const res = await fetch(`${BACKEND_URL}/items`);
                if (!res.ok) throw new Error("Gagal mengambil data menu");
                menuData = await res.json();

                if (menuData.length === 0) {
                    container.innerHTML = '<div class="col-12 text-center text-muted py-4">Belum ada menu tersedia.</div>';
                    return;
                }

                container.innerHTML = menuData.map(({ item_id, item }) => {
                    const isHabis = item.stock <= 0;
                    const photo = item.photo || FALLBACK_IMG;
                    const stockBadge = isHabis
                        ? `<span class="badge bg-danger">Stok Habis</span>`
                        : `<span class="badge bg-success-subtle text-success border border-success-subtle">Stok: ${item.stock}</span>`;

                    return `
                    <div class="col-lg-4 col-md-6 mb-4">
                        <div class="porto-card menu-item h-100 ${isHabis ? 'opacity-75' : ''}" role="button"
                             data-bs-toggle="modal" data-bs-target="#menuModal" data-id="${item_id}">
                            <div class="porto-img">
                                <img src="${photo}" alt="${item.name}" loading="lazy" onerror="this.src='${FALLBACK_IMG}'">
                            </div>
                            <div class="p-4">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span class="tag mb-0">${item.category}</span>
                                    ${stockBadge}
                                </div>
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <h5 class="mb-0">${item.name}</h5>
                                    <span class="fw-bold text-dark">${formatRupiah(item.price)}</span>
                                </div>
                                <p class="mb-0 text-muted small">${item.description || ''}</p>
                            </div>
                        </div>
                    </div>`;
                }).join("");
            } catch (err) {
                container.innerHTML = `<div class="col-12 text-center text-danger py-4">Tidak dapat terhubung ke backend (${BACKEND_URL}). Pastikan uvicorn berjalan.</div>`;
            }
        }

        // 2. Isi data modal saat kartu menu diklik
        const menuModal = document.getElementById("menuModal");
        menuModal.addEventListener("show.bs.modal", function (event) {
            const card = event.relatedTarget;
            if (!card) return;

            const id = Number(card.getAttribute("data-id"));
            const found = menuData.find((m) => m.item_id === id);
            if (!found) return;

            const { item } = found;
            selectedPrice = item.price;

            document.getElementById("orderItemId").value = id;
            document.getElementById("modalMenuTitle").textContent = item.name;
            document.getElementById("modalMenuTag").textContent = item.category;
            document.getElementById("modalMenuPrice").textContent = formatRupiah(item.price);
            document.getElementById("modalMenuImg").src = item.photo || FALLBACK_IMG;
            document.getElementById("modalMenuDesc").textContent = item.description || "";

            const alertBox = document.getElementById("order-alert");
            alertBox.classList.add("d-none");

            const qtyInput = document.getElementById("orderQty");
            const submitBtn = document.getElementById("btnSubmitOrder");
            const stockBadge = document.getElementById("modalMenuStockBadge");

            if (item.stock <= 0) {
                stockBadge.className = "badge bg-danger";
                stockBadge.textContent = "Stok Habis";
                qtyInput.value = 0;
                qtyInput.disabled = true;
                submitBtn.disabled = true;
                submitBtn.textContent = "Stok Habis";
                document.getElementById("orderTotalPreview").value = "Rp 0";
            } else {
                stockBadge.className = "badge bg-success";
                stockBadge.textContent = `Tersedia: ${item.stock}`;
                qtyInput.disabled = false;
                qtyInput.value = 1;
                qtyInput.max = item.stock;
                submitBtn.disabled = false;
                submitBtn.innerHTML = `<i class="bi bi-bag-check me-1"></i> Kirim Pesanan`;
                document.getElementById("orderTotalPreview").value = formatRupiah(item.price);
            }
        });

        // Hitung total harga otomatis saat jumlah diubah
        document.getElementById("orderQty").addEventListener("input", function () {
            const qty = Math.max(1, Number(this.value));
            document.getElementById("orderTotalPreview").value = formatRupiah(selectedPrice * qty);
        });

        // 3. Kirim pesanan ke Backend FastAPI
        document.getElementById("orderForm").addEventListener("submit", async function (e) {
            e.preventDefault();
            const itemId = document.getElementById("orderItemId").value;
            const customerName = document.getElementById("customerName").value.trim();
            const orderType = document.getElementById("orderType").value;
            const quantity = Number(document.getElementById("orderQty").value);
            const notes = document.getElementById("orderNotes").value.trim();
            const alertBox = document.getElementById("order-alert");
            const submitBtn = document.getElementById("btnSubmitOrder");

            submitBtn.disabled = true;
            submitBtn.textContent = "Mengirim pesanan...";

            try {
                const res = await fetch(`${BACKEND_URL}/items/${itemId}/order`, {
                    method: "POST",
                    headers: { "Content-Type": "application/json" },
                    body: JSON.stringify({
                        customer_name: customerName,
                        order_type: orderType,
                        quantity: quantity,
                        notes: notes,
                    }),
                });

                const result = await res.json();
                if (!res.ok) throw new Error(result.detail || "Gagal mengirim pesanan.");

                alertBox.className = "alert alert-success py-2 small";
                alertBox.textContent = `${result.message} Total: ${formatRupiah(result.order.total_price)}. Sisa stok: ${result.remaining_stock}.`;
                alertBox.classList.remove("d-none");

                // Muat ulang daftar menu agar stok di landing page langsung berkurang
                await fetchMenus();

                setTimeout(() => {
                    bootstrap.Modal.getInstance(menuModal).hide();
                    document.getElementById("orderForm").reset();
                }, 1500);
            } catch (err) {
                alertBox.className = "alert alert-danger py-2 small";
                alertBox.textContent = err.message;
                alertBox.classList.remove("d-none");
                submitBtn.disabled = false;
                submitBtn.innerHTML = `<i class="bi bi-bag-check me-1"></i> Kirim Pesanan`;
            }
        });

        document.addEventListener("DOMContentLoaded", fetchMenus);
    </script>

</body>

</html>