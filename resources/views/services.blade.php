@extends('master')
@section('title', 'Services - Interior Design')
@section('content')

<script src="https://cdn.tailwindcss.com"></script>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
<script src="https://cdn.tailwindcss.com"></script>

<section class="pager-section">
    <div class="container" style="padding-left: 33%;">
        <div class="pager-info">
            <h2>Services</h2>
        </div>
        <div class="clearfix"></div>
    </div>
</section>

<section class="bg-[#1C232E] min-h-screen py-16">
    <div class="container mx-auto px-4 lg:px-8">
        <div class="text-center mb-12">
            <h6 class="text-sm uppercase text-gray-400 font-semibold tracking-widest mb-2">services</h6>
            <div class="wow fadeInUp" data-wow-duration="1000ms" style="visibility: visible; animation-duration: 1000ms; animation-name: fadeInUp;">
                <h2 class="text-4xl md:text-5xl font-bold text-white">Elevate Your Space with Elegance</h2>
            </div>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
            <div class="bg-white p-8 rounded-2xl shadow-lg flex flex-col items-center text-center">
                <div class="w-20 h-20 bg-[#e7f1ef] rounded-full flex items-center justify-center mb-6">
                    <img src="https://placehold.co/48x48/73b399/ffffff?text=Icon" alt="Space Planning Icon" class="w-12 h-12">
                </div>
                <div class="wow fadeInUp" data-wow-duration="1000ms" style="visibility: visible; animation-duration: 1000ms; animation-name: fadeInUp;">
                    <h4 class="text-xl font-bold text-stone-800 mb-2">Space Planning &amp; Layout Design</h4>
                </div>
                <p class="text-gray-600 mb-6 flex-grow">“Transform your space with expert layout design tailored to your lifestyle. Optimize flow and functionality for a home that’s both beautiful and practical.”</p>
                <a href="#" class="bg-white text-stone-600 font-semibold py-2 px-6 rounded-full uppercase text-sm tracking-wide border-2 border-stone-300 transition-colors duration-300 hover:bg-stone-200 btn-grow">
                    read more
                </a>
            </div>
            <div class="bg-white p-8 rounded-2xl shadow-lg flex flex-col items-center text-center">
                <div class="w-20 h-20 bg-[#f8e9f1] rounded-full flex items-center justify-center mb-6">
                    <img src="https://placehold.co/48x48/d193b3/ffffff?text=Icon" alt="Color & Material Icon" class="w-12 h-12">
                </div>
                <div class="wow fadeInUp" data-wow-duration="1000ms" style="visibility: visible; animation-duration: 1000ms; animation-name: fadeInUp;">
                    <h4 class="text-xl font-bold text-stone-800 mb-2">Color &amp; Material Consultation</h4>
                </div>
                <p class="text-gray-600 mb-6 flex-grow">“Elevate your home with expert color and material guidance. From harmonious palettes to luxurious textures, create spaces that resonate with your style.”</p>
                <a href="#" class="bg-white text-stone-600 font-semibold py-2 px-6 rounded-full uppercase text-sm tracking-wide border-2 border-stone-300 transition-colors duration-300 hover:bg-stone-200 btn-grow">
                    read more
                </a>
            </div>
            <div class="bg-white p-8 rounded-2xl shadow-lg flex flex-col items-center text-center">
                <div class="w-20 h-20 bg-[#e6eaf8] rounded-full flex items-center justify-center mb-6">
                    <img src="https://placehold.co/48x48/93b3d1/ffffff?text=Icon" alt="Furniture Design Icon" class="w-12 h-12">
                </div>
                <div class="wow fadeInUp" data-wow-duration="1000ms" style="visibility: visible; animation-duration: 1000ms; animation-name: fadeInUp;">
                    <h4 class="text-xl font-bold text-stone-800 mb-2">Custom Furniture &amp; Fixture Design</h4>
                </div>
                <p class="text-gray-600 mb-6 flex-grow">“Personalize your space with bespoke furniture and fixtures crafted to perfection. Elevate your interiors with unique pieces that reflect your taste and enhance your home’s ambiance.”</p>
                <a href="#" class="bg-white text-stone-600 font-semibold py-2 px-6 rounded-full uppercase text-sm tracking-wide border-2 border-stone-300 transition-colors duration-300 hover:bg-stone-200 btn-grow">
                    read more
                </a>
            </div>
            <div class="bg-white p-8 rounded-2xl shadow-lg flex flex-col items-center text-center">
                <div class="w-20 h-20 bg-[#e6eaf8] rounded-full flex items-center justify-center mb-6">
                    <img src="https://placehold.co/48x48/b3d193/ffffff?text=Icon" alt="Project Management Icon" class="w-12 h-12">
                </div>
                <div class="wow fadeInUp" data-wow-duration="1000ms" style="visibility: visible; animation-duration: 1000ms; animation-name: fadeInUp;">
                    <h4 class="text-xl font-bold text-stone-800 mb-2">Project Management &amp; Implementation</h4>
                </div>
                <p class="text-gray-600 mb-6 flex-grow">“Streamline your vision to reality with our meticulous project management. From concept to completion, we ensure every detail is executed flawlessly for your dream home.”</p>
                <a href="#" class="bg-white text-stone-600 font-semibold py-2 px-6 rounded-full uppercase text-sm tracking-wide border-2 border-stone-300 transition-colors duration-300 hover:bg-stone-200 btn-grow">
                    read more
                </a>
            </div>
        </div>
    </div>
</section>

<section class="font-sans">
    <div class="font-[Inter]">
        <div class="bg-[#f2f4f1] py-16 text-[#353535] min-h-screen">
            <div class="container mx-auto px-4 lg:px-8">
                <div class="flex flex-col md:flex-row items-center gap-12">
                    <div class="md:w-1/2 flex flex-col items-center md:items-start md:text-left fade-in-element">
                        <h6 class="text-sm uppercase text-[#d1b168] font-semibold tracking-widest mb-2 opacity-75 wow fadeInLeft">Featured Services</h6>
                        <h2 class="text-3xl md:text-4xl font-bold mb-4 wow fadeInLeft">Residence or commercial, we design with your assent</h2>
                        <p class="text-sm md:text-base text-gray-600 mb-6 max-w-lg">
                            Our approach combines functionality and aesthetics to enhance your space, ensuring every aspect complements your lifestyle or business needs with precision and style.
                        </p>
                        <a href="#" class="bg-white text-gray-800 font-semibold py-3 px-8 rounded-full uppercase text-sm tracking-wide border-2 border-gray-800 transition-colors duration-300 hover:bg-gray-100 btn-grow">
                            Discover More
                        </a>
                    </div>
                    <div class="md:w-1/2 grid grid-cols-1 sm:grid-cols-2 gap-10">
                        <div class="bg-white p-8 rounded-xl flex flex-col items-center text-center fade-in-element" style="animation-delay: 0.2s;">
                            <div class="w-20 h-20 bg-[#e6f1ef] rounded-full flex items-center justify-center mb-6">
                                <i class="fa-solid fa-house-chimney fa-2x text-[#73b399]"></i>
                            </div>
                            <h4 class="text-xl font-bold mb-2">Home Interior</h4>
                            <p class="text-sm text-gray-600 mb-6">
                                Discover our expert home interior services tailored to enhance your living spaces with elegance and functionality.
                            </p>
                            <a href="#" class="mt-auto bg-white text-gray-800 font-semibold py-2 px-6 rounded-full uppercase text-sm tracking-wide border-2 border-gray-800 transition-colors duration-300 hover:bg-gray-100 btn-grow">
                                Learn More
                            </a>
                        </div>
                        <div class="bg-white p-8 rounded-xl flex flex-col items-center text-center fade-in-element" style="animation-delay: 0.4s;">
                            <div class="w-20 h-20 bg-[#f7e6f1] rounded-full flex items-center justify-center mb-6">
                                <i class="fa-solid fa-lightbulb fa-2x text-[#d193b3]"></i>
                            </div>
                            <h4 class="text-xl font-bold mb-2">Office Interior</h4>
                            <p class="text-sm text-gray-600 mb-6">
                                Transform your office environment with our comprehensive interior design services, creating functional workspaces.
                            </p>
                            <a href="#" class="mt-auto bg-white text-gray-800 font-semibold py-2 px-6 rounded-full uppercase text-sm tracking-wide border-2 border-gray-800 transition-colors duration-300 hover:bg-gray-100 btn-grow">
                                Learn More
                            </a>
                        </div>
                        <div class="bg-white p-8 rounded-xl flex flex-col items-center text-center fade-in-element" style="animation-delay: 0.6s;">
                            <div class="w-20 h-20 bg-[#e7f1f7] rounded-full flex items-center justify-center mb-6">
                                <i class="fa-solid fa-store fa-2x text-[#8cc7e6]"></i>
                            </div>
                            <h4 class="text-xl font-bold mb-2">Commercial</h4>
                            <p class="text-sm text-gray-600 mb-6">
                                Elevate your commercial space with our tailored interior design solutions, from offices to retail stores and hospitality venues.
                            </p>
                            <a href="#" class="mt-auto bg-white text-gray-800 font-semibold py-2 px-6 rounded-full uppercase text-sm tracking-wide border-2 border-gray-800 transition-colors duration-300 hover:bg-gray-100 btn-grow">
                                Learn More
                            </a>
                        </div>
                        <div class="bg-white p-8 rounded-xl flex flex-col items-center text-center fade-in-element" style="animation-delay: 0.8s;">
                            <div class="w-20 h-20 bg-[#f1f1e6] rounded-full flex items-center justify-center mb-6">
                                <i class="fa-solid fa-cubes-stacked fa-2x text-[#b3d193]"></i>
                            </div>
                            <h4 class="text-xl font-bold mb-2">Decoration</h4>
                            <p class="text-sm text-gray-600 mb-6">
                                Enhance your space with our expert decoration services, featuring designs tailored to your style and preferences.
                            </p>
                            <a href="#" class="mt-auto bg-white text-gray-800 font-semibold py-2 px-6 rounded-full uppercase text-sm tracking-wide border-2 border-gray-800 transition-colors duration-300 hover:bg-gray-100 btn-grow">
                                Learn More
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="container1" style="background-color: #1C232E">
    <div class="layout-grid">

        <div class="left-column">
            <div class="work-process-header">
                <h6 style="color:#f9fafb;">work process</h6>
                <h2 style="color: #e1c583;">our work process makes your dream true</h2>
            </div>
            <div class="work-process-steps">
                <div class="step">
                    <div class="step-number">1</div>
                    <div class="step-content">
                        <h5 style="color:#f9fafb;">Consultation & Conceptualization</h5>
                        <p style="color: #EFD8A4;">Crafting personalized design visions through collaborative consultations, ensuring your dream home takes shape beautifully.</p>
                    </div>
                </div>
                <div class="step">
                    <div class="step-number">2</div>
                    <div class="step-content">
                        <h5 style="color:#f9fafb;">Design Development & Planning</h5>
                        <p style="color: #EFD8A4;">From initial sketches to detailed plans, we meticulously develop and refine your design to ensure every detail of your dream home is perfectly executed.</p>
                    </div>
                </div>
                <div class="step">
                    <div class="step-number">3</div>
                    <div class="step-content">
                        <h5 style="color:#f9fafb;">Execution & Project Management</h5>
                        <p style="color: #EFD8A4;">Efficiently managing every phase to bring your dream home to life, ensuring quality and timeliness at every step of the project.</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="right-column wow fadeInUp" data-wow-duration="1000ms">
            <h4 class="contact-form-header">Get in Touch</h4>
            <form>
                <div class="form-group">
                    <label for="name" class="form-label">Name</label>
                    <input type="text" id="name" class="form-input" placeholder="Name">
                </div>
                <div class="form-group">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" id="email" class="form-input" placeholder="Email" required>
                </div>
                <div class="form-group">
                    <label for="subject" class="form-label">Subject</label>
                    <input type="text" id="subject" class="form-input" placeholder="Subject">
                </div>
                <div class="form-group">
                    <label for="message" class="form-label">Message</label>
                    <textarea id="message" rows="4" class="form-textarea" placeholder="Message"></textarea>
                </div>
                <button type="submit" class="form-button">Submit Now</button>
            </form>
        </div>

    </div>
</section>

<section class="hero-section" style="margin-top: 10%;">
    <div class="hero-overlay"></div>
    <div class="wow fadeInUp" data-wow-duration="1000ms" style="visibility: visible; animation-duration: 1000ms; animation-name: fadeInUp;">
        <div class="hero-content">
            <h2>Discover the Power of Exceptional Interior Design in Your Home with our Services.</h2>
            <p>Discover the transformative power of exceptional interior design with pune’s best Interior Designer in your home with our comprehensive services. From concept to completion, we specialize in creating spaces that harmonize functionality with elegance, ensuring your vision becomes a stunning reality</p>
            <a href="#" class="hero-button">Discover More</a>
        </div>
    </div>
</section>

<section class="consultation-sec" style="padding-bottom: 2%;padding-top:5%;">
    <div class="container">
        <div class="consultation-section">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <div class="project-text">
                        <h3 class="sub-title">Discover the power of exceptional interior design in your home</h3>
                        <p>Elevating interiors with elegance and innovation! Contact us today to start designing your ideal home.</p>
                        <a href="/contact" type="submit" class="lnk-default">CONTACT US</a>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="consult-img wow slideInUp" data-wow-duration="1000ms" style="padding-top: 8%;padding-bottom: 5%;">
                        <img src="assets/images/resources/img5.webp" alt="">
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection

<style>
    /* Hero Section */
    .hero-section {
        position: relative;
        min-height: 100vh;
        display: flex;
        align-items: center;
        padding: 2rem;
        background-image: url('assets/images/about-us/a14.webp');
        background-size: cover;
        background-position: center;
        color: #ffffff;
        overflow: hidden;
        /* To contain the overlay */
    }

    .hero-overlay {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(0, 0, 0, 0.4);
        /* Dark overlay with transparency */
    }

    .hero-content {
        position: relative;
        z-index: 1;
        max-width: 600px;
        margin: auto;
        text-align: left;
    }

    @media (min-width: 768px) {
        .hero-content {
            margin: auto auto auto 5%;
            /* Align to the left on desktop */
        }
    }

    /* Text and Heading Styles */
    .hero-content h2 {
        font-size: 2.5rem;
        font-weight: 700;
        line-height: 1.2;
        margin: 0 0 1rem 0;
        opacity: 0;
        animation: fadeInUp 0.8s ease-out forwards;
    }

    .hero-content p {
        font-size: 1rem;
        line-height: 1.5;
        color: #e0e0e0;
        margin: 0 0 2rem 0;
        opacity: 0;
        animation: fadeInUp 0.8s ease-out 0.2s forwards;
    }

    /* Button Style */
    .hero-button {
        display: inline-block;
        padding: 0.75rem 2rem;
        background-color: transparent;
        color: #ffffff;
        border: 1px solid #ffffff;
        text-decoration: none;
        text-transform: uppercase;
        font-weight: 600;
        border-radius: 4px;
        transition: background-color 0.3s ease, color 0.3s ease;
        opacity: 0;
        animation: fadeInUp 0.8s ease-out 0.4s forwards;
    }

    .hero-button:hover {
        background-color: #ffffff;
        color: #1f2937;
    }

    /* Animations */
    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(20px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
</style>

<style>
    .font-sans {
        font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
        margin: 0;
        padding: 0;
        background-color: #e6e9e4;
        color: #1f2937;
        display: flex;
        justify-content: center;
        align-items: center;
        min-height: 100vh;
    }

    .container1 {
        max-width: 1200px;
        margin: auto;
        padding: 4rem 1.5rem;
    }

    /* Layout */
    .layout-grid {
        display: flex;
        flex-direction: column;
        gap: 3rem;
    }

    @media (min-width: 768px) {
        .layout-grid {
            flex-direction: row;
            gap: 6rem;
            align-items: flex-start;
        }
    }

    .left-column {
        width: 100%;
    }

    @media (min-width: 768px) {
        .left-column {
            width: 50%;
        }
    }

    .right-column {
        width: 100%;
        background-color: #fff;
        padding: 2rem;
        border-radius: 0.5rem;
        box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
    }

    @media (min-width: 768px) {
        .right-column {
            width: 50%;
        }
    }

    /* Work Process Section */
    .work-process-header {
        margin-bottom: 3rem;
    }

    .work-process-header h6 {
        font-size: 0.875rem;
        text-transform: uppercase;
        color: #7a8a77;
        font-weight: 600;
        letter-spacing: 0.05em;
        margin: 0 0 0.5rem 0;
    }

    .work-process-header h2 {
        font-size: 2.25rem;
        font-weight: 700;
        line-height: 1.25;
        margin: 0;
    }

    @media (min-width: 1024px) {
        .work-process-header h2 {
            font-size: 2.5rem;
        }
    }

    .work-process-steps {
        display: flex;
        flex-direction: column;
        gap: 2rem;
    }

    .step {
        display: flex;
        align-items: flex-start;
        gap: 1rem;
    }

    .step-number {
        display: flex;
        justify-content: center;
        align-items: center;
        width: 2.5rem;
        height: 2.5rem;
        border-radius: 50%;
        background-color: #1f2937;
        color: #fff;
        font-weight: bold;
        font-size: 1.125rem;
        flex-shrink: 0;
    }

    @media (min-width: 1024px) {
        .step-number {
            width: 3rem;
            height: 3rem;
            font-size: 1.25rem;
        }
    }

    .step-content h5 {
        font-size: 1.25rem;
        font-weight: 600;
        margin: 0 0 0.25rem 0;
    }

    .step-content p {
        font-size: 1rem;
        color: #4b5563;
        margin: 0;
    }

    /* Contact Form */
    .contact-form-header {
        text-align: center;
        font-size: 1.5rem;
        font-weight: 700;
        margin-bottom: 1.5rem;
    }

    .form-group {
        margin-bottom: 1rem;
    }

    .form-group:last-of-type {
        margin-bottom: 1.5rem;
    }

    .form-label {
        display: block;
        font-size: 0.875rem;
        font-weight: 500;
        color: #4b5563;
        margin-bottom: 0.25rem;
    }

    .form-input,
    .form-textarea {
        width: 100%;
        padding: 0.75rem;
        border-radius: 0.5rem;
        border: 1px solid #d1d5db;
        background-color: #f9fafb;
        color: #1f2937;
        box-sizing: border-box;
    }

    .form-input::placeholder,
    .form-textarea::placeholder {
        color: #9ca3af;
    }

    .form-button {
        width: 100%;
        padding: 0.75rem;
        background-color: #1f2937;
        color: #fff;
        font-weight: 700;
        border-radius: 0.5rem;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        border: none;
        cursor: pointer;
        transition: background-color 0.3s ease;
    }

    .form-button:hover {
        background-color: #374151;
    }
</style>

<style>
    /* Custom CSS to handle the background overlay and the button hover effect */
    .bg-overlay {
        position: relative;
    }

    .bg-overlay::before {
        content: "";
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background-color: #1C232E;
        z-index: 0;
    }

    .card-shadow {
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
    }

    .btn-grow {
        transition: transform 0.3s ease-in-out;
    }

    .btn-grow:hover {
        transform: scale(1.05);
    }

    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateY(20px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .fade-in-element {
        opacity: 0;
        animation: fadeIn 0.8s ease-out forwards;
    }
</style>

<style>
    /* Custom styles for the button hover animation */
    .btn-grow {
        transition: transform 0.3s ease-in-out;
    }

    .btn-grow:hover {
        transform: scale(1.05);
    }

    body {
        font-family: 'Inter', sans-serif;
    }
</style>