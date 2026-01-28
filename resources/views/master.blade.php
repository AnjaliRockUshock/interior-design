<!DOCTYPE html>
<html lang="en">
<meta http-equiv="content-type" content="text/html;charset=utf-8" />
<meta charset="UTF-8">
<title>@yield('title')</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="description" content="Mint Multipurpose Agency Website" />
<meta name="author" content="George_fx">
<meta name="keywords" content="" />
<link rel="icon" href="assets/images/favicon.png">
<link rel="stylesheet" type="text/css" href="assets/css/animate.css">
<link rel="stylesheet" type="text/css" href="assets/css/bootstrap.min.css">
<link rel="stylesheet" type="text/css" href="assets/css/all.min.css">
<link rel="stylesheet" type="text/css" href="assets/css/line-awesome.min.css">
<link rel="stylesheet" type="text/css" href="assets/css/slick.css">
<link rel="stylesheet" type="text/css" href="assets/css/slick-theme.css">
<link rel="stylesheet" type="text/css" href="assets/css/color.css">
<link rel="stylesheet" type="text/css" href="assets/css/style.css">
<link rel="stylesheet" type="text/css" href="assets/css/responsive.css">
<!-- Bootstrap JS (requires Popper) -->
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.min.js"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" />
<script src="https://cdnjs.cloudflare.com/ajax/libs/wow/1.1.2/wow.min.js"></script>
<script>new WOW().init();</script>

</head>

<body>
    <div class="page-loading">
        <div class="thecube">
            <div class="cube c1"></div>
            <div class="cube c2"></div>
            <div class="cube c4"></div>
            <div class="cube c3"></div>
        </div>
    </div>
    <div class="wrapper">
        <header>
            <div class="container">
                <div class="header-content">
                    <div class="logo" style="margin-top: -1%;">
                        <a href="/" title="">
                            <img src="assets/images/logo.png" alt="" style="width: 98px;height: 79px;">
                        </a>
                    </div>
                    <nav>
                        <ul>
                            <li><a class="active" href="/" title="">Home</a></li>
                            <li><a href="/about-us" title="">About Us</a></li>
                            <li><a href="/services" title="">Services</a></li>
                            <li><a href="/gallery" title="">Gallery</a></li>
                            <li><a href="/contact" title="">Contact</a></li>
                        </ul>
                    </nav><!--navigation end-->
                    <ul class="mint-funcz">


                    </ul><!--mint-funcz end-->
                    <div class="contact-head-info">
                        <h4>+91 7058812375</h4>
                        <a href="#" title="">Order a call</a>
                    </div><!--contact-head-info end-->
                    <div class="menu-btnn">
                        <div class="menu-btn">
                            <span class="bar1"></span>
                            <span class="bar2"></span>
                            <span class="bar3"></span>
                        </div><!--menu-bar end-->
                    </div>
                </div><!--header-content end-->
            </div>
        </header><!--header end-->

        <div class="header-search d-flex flex-wrap justify-content-center align-items-center w-100">
            <span class="search-close-btn"><i class="fas fa-times"></i></span>
            <form>
                <input type="text" placeholder="Search">
            </form>
        </div>

        <div class="responsive-mobile-menu">
            <ul>
                <li><a href="/" title="">Home</a></li>
                <li><a href="/about-us" title="">About Us</a></li>
                <li><a href="/services" title="">Services</a></li>
                <li><a href="/gallery" title="">Gallery</a></li>
                <li><a href="/contact" title="">Contact</a></li>
            </ul>
        </div>
        @yield('content')
        <footer>
            <div class="container">
                <div class="top-footer">
                    <div class="row align-items-start">
                        <!-- Address -->
                        <div class="col-lg-4 col-md-4 col-sm-12">
                            <div class="widget widget-info">
                                <h3 class="widget-title text-white mb-2">Address:</h3>
                                <p class="text-white mb-0">
                                    A- 504, Money Plant High Street, Jagatpur Road, Gota Ahmedabad 382470
                                </p>
                            </div>
                        </div>

                        <!-- Opening Hours -->
                        <div class="col-lg-4 col-md-4 col-sm-12">
                            <div class="widget widget-info">
                                <h3 class="widget-title text-white mb-2">Email :</h3>
                                <p class="text-white mb-0">info@gmail.com</p>
                            </div>
                        </div>

                        <!-- Contact -->
                        <div class="col-lg-4 col-md-4 col-sm-12">
                            <div class="widget widget-info">
                                <h3 class="widget-title text-white mb-2">Phone :</h3>
                                <p class="text-white mb-1">+91 7058812375</p>
                            </div>
                        </div>
                    </div>
                </div>


                <div class="bottom-footer" style="display: flex; align-items: center; justify-content: space-between; padding: 10px 20px; background-color: #1C232E;">
                    <div class="ft-logo">
                        <img src="assets/images/logo.png" alt="Logo" style="width: 80px; height: auto;">
                    </div>
                    <p style="color: white; margin: 0; font-size: 14px;">
                        Copyright © 2025 Dream Home Interior, All rights reserved. Powered by Tech Anu.
                    </p>
                </div>

            </div>
        </footer>
    </div>

    <script src="assets/js/jquery.min.js"></script>
    <script src="assets/js/popper.js"></script>
    <script src="assets/js/bootstrap.min.js"></script>
    <script src="assets/js/plugin/slick.min.js"></script>
    <script src="assets/js/plugin/html5lightbox.js"></script>
    <script src="assets/js/placeholdem.min.js"></script>
    <script src="assets/js/wow.min.js"></script>
    <script src="assets/js/script.js"></script>
</body>

</html>

<style>
    .top-footer .widget-info {
        margin-bottom: 0;
    }

    .top-footer .widget-info h3.widget-title {
        font-size: 16px;
        margin-bottom: 5px;
        /* tighten heading spacing */
        font-weight: 600;
    }

    .top-footer .widget-info p {
        margin-bottom: 5px;
        /* reduce paragraph spacing */
        line-height: 1.4;
    }
</style>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        var testimonialCarousel = document.querySelector('#testimonialCarousel');
        var carousel = new bootstrap.Carousel(testimonialCarousel, {
            interval: 5000, // 3 seconds
            ride: 'carousel', // auto-start
            pause: false, // don’t pause on hover
            wrap: true // loop back after last
        });
    });

    const buttons = document.querySelectorAll('.tab-button');
    const contents = document.querySelectorAll('.tab-content');

    buttons.forEach(btn => {
        btn.addEventListener('click', () => {
            buttons.forEach(b => b.classList.remove('active'));
            contents.forEach(c => c.classList.remove('active'));
            btn.classList.add('active');
            document.getElementById(btn.getAttribute('data-tab')).classList.add('active');
        });
    });

    // Fade in stagger effect
    window.addEventListener("load", () => {
        const items = document.querySelectorAll(".grid-item");
        items.forEach((item, i) => {
            item.style.animationDelay = `${i * 0.1}s`;
        });
    });

    // Image preview
    const modal = document.getElementById("previewModal");
    const modalImg = document.getElementById("previewImg");
    const closeBtn = document.querySelector(".close");

    document.querySelectorAll(".grid-item img").forEach(img => {
        img.addEventListener("click", () => {
            modal.style.display = "block";
            modalImg.src = img.src;
        });
    });

    closeBtn.onclick = () => {
        modal.style.display = "none";
    };

    modal.onclick = (e) => {
        if (e.target === modal) {
            modal.style.display = "none";
        }
    };
</script>

<style>
	/* Overall Section Styling */
	.services-section {
		background-color: #1C232E;
		background-size: cover;
		background-position: center;
		background-repeat: no-repeat;
		padding: 80px 5%;
		font-family: Arial, sans-serif;
		color: white;
	}

	/* Top Headers Container */
	.top-header-container {
		text-align: center;
		margin-bottom: 50px;
	}

	.top-subtitle {
		color: #EFD8A4;
		/* Light green */
		font-size: 1.2rem;
		font-weight: 400;
		margin-bottom: 0;
	}

	.top-main-title {
		color: #ffffff;
		font-size: 2.5rem;
		font-weight: bold;
		margin-top: 5px;
		margin-bottom: 20px;
		align-items: center;
	}

	/* Header Banner with "Book Now" Button */
	.header-banner {
		display: inline-flex;
		align-items: center;
		background-color: #1C232E;
		border: 1px solid #EFD8A4;
		/* Add a border */
		border-radius: 50px;
		padding: 8px 18px;
	}

	.ready-text {
		color: #fff;
		font-size: 0.9rem;
		margin: 0 15px 0 0;
		/* Adjust margin */
	}

	.book-now-btn {
		background-color: #EFD8A4;
		color: #1C232E;
		padding: 6px 15px;
		border-radius: 50px;
		text-decoration: none;
		font-weight: bold;
		font-size: 0.9rem;
	}

	/* Main Title Container (for Home Interiors and Office Spaces) */
	.main-title-container {
		max-width: 1200px;
		margin: 0 auto;
		margin-bottom: 30px;
	}

	.main-title {
		font-size: 2.5rem;
		text-align: center;
		font-weight: bold;
		color: #fff;
		text-decoration: underline;
		text-decoration-color: #f1f1f0ff;
		text-underline-offset: 8px;
	}

	/* Services Grid */
	.services-grid {
		display: grid;
		grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
		gap: 30px;
		justify-content: center;
		max-width: 1200px;
		margin: 0 auto 50px auto;
		/* Add bottom margin for separation */
	}

	/* Service Card Styling */
	.service-card {
		background-color: #1C232E;
		border-radius: 20px;
		overflow: hidden;
		box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
		display: flex;
		flex-direction: column;
	}

	.card-image {
		position: relative;
		padding-top: 66.66%;
	}

	.card-image img {
		position: absolute;
		top: 0;
		left: 0;
		width: 100%;
		height: 100%;
		object-fit: cover;
		border-radius: 20px 20px 0 0;
	}

	.card-content {
		padding: 20px;
		text-align: center;
		display: flex;
		flex-direction: column;
		flex-grow: 1;
	}

	.card-title {
		font-size: 1.5rem;
		font-weight: bold;
		color: #fff;
		margin-top: 0;
		margin-bottom: 10px;
	}

	.card-description {
		font-size: 0.9rem;
		color: #e0e0e0;
		line-height: 1.5;
		flex-grow: 1;
	}

	.read-more-btn {
		display: inline-block;
		background: transparent;
		border: 1px solid #EFD8A4;
		color: #EFD8A4;
		padding: 8px 15px;
		border-radius: 50px;
		text-decoration: none;
		font-size: 0.9rem;
		font-weight: 500;
		margin-top: 15px;
		transition: background-color 0.3s, color 0.3s;
	}

	.read-more-btn:hover {
		background-color: #EFD8A4;
		color: #1C232E;
	}

	/* Responsive adjustments */
	@media (max-width: 768px) {

		.top-main-title,
		.main-title {
			font-size: 2rem;
		}
	}
</style>
<style>
	.testimonial-section .stats-box {
		position: absolute;
		bottom: -30px;
		left: 50%;
		transform: translateX(-50%);
		border-radius: 20px;
		padding: 20px 40px;
		min-width: 300px;
	}

	.testimonial-section .stats-box h3 {
		font-size: 28px;
		color: #fff;
	}

	.testimonial-section .stats-box small {
		color: #bbb;
	}

	.testimonial-section h2 {
		font-size: 28px;
		line-height: 1.4;
	}
</style>

<style>
	/* Section Container */
	.elementor-section {
		padding: 100px 0;
	}

	.elementor-container {
		display: flex;
		max-width: 1200px;
		margin: 0 auto;
		flex-wrap: wrap;
		align-items: center;
	}

	/* Columns */
	.elementor-column {
		flex: 1;
		min-width: 50%;
		padding: 20px;
	}

	@media (max-width: 767px) {
		.elementor-column {
			min-width: 100%;
		}
	}

	/* Left Column - Text Content */
	.elementor-widget-heading h2 {
		font-size: 14px;
		font-weight: 500;
		text-transform: uppercase;
		color: #d1b168;
	}

	.elementor-element-7f54f38e h2 {
		font-size: 25px;
		font-weight: 700;
		line-height: 1.2;
		color: #1C232E;
		margin-top: 10px;
	}

	.elementor-element-1ea35997 p {
		font-size: 16px;
		line-height: 1.6;
		color: #6a6a6a;
		max-width: 500px;
		margin: 20px 0;
	}

	.elementor-button {
		background-color: #f8f8f7ff;
		color: #1C232E;
		font-weight: 600;
		padding: 15px 30px;
		border-radius: 5px;
		text-decoration: none;
		transition: background-color 0.3s ease;
	}

	.elementor-button:hover {
		background-color: #1C232E;
		color: #fff;
	}

	/* Right Column - Images and Counter */
	.elementor-widget-wrap {
		position: relative;
		height: 100%;
		min-height: 500px;
	}

	.elementor-absolute {
		position: absolute;
	}

	/* Main Background Image */
	.elementor-element-8ec897a {
		position: relative;
		width: 100%;
		height: auto;
		overflow: hidden;
		z-index: 1;
	}

	.elementor-element-8ec897a img {
		width: 100%;
		height: auto;
		display: block;
	}

	/* Top Left Image (Yellow Chair) */
	.elementor-element-45ce5cee {
		position: absolute;
		top: 50%;
		left: 50%;
		transform: translate(-90%, -70%);
		z-index: 2;
		width: 350px;
		height: auto;
	}

	/* Counter */
	.elementor-counter {
		position: absolute;
		top: 10%;
		right: 5%;
		transform: translateY(-50%);
		z-index: 3;
		background-color: #fff;
		padding: 20px;
		border-radius: 10px;
		box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
		text-align: center;
	}

	.elementor-counter-title {
		font-size: 14px;
		font-weight: 500;
		color: #6a6a6a;
		margin-bottom: 5px;
	}

	.elementor-counter-number-wrapper {
		font-size: 36px;
		font-weight: 700;
		color: #1C232E;
	}

	/* --- CSS-Only Animations --- */
	@keyframes fade-in-left {
		from {
			opacity: 0;
			transform: translateX(-50px);
		}

		to {
			opacity: 1;
			transform: translateX(0);
		}
	}

	@keyframes fade-in-up {
		from {
			opacity: 0;
			transform: translateY(50px);
		}

		to {
			opacity: 1;
			transform: translateY(0);
		}
	}

	.js-fade-in-left {
		animation: fade-in-left 1s ease-out;
	}

	.js-fade-in-up {
		animation: fade-in-up 1s ease-out;
	}
</style>