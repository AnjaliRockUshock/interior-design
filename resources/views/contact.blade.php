@extends('master')
@section('title', 'Contact Us - Interior Design')
@section('content')

<section class="pager-section">
	<div class="container" style="padding-left: 33%;">
		<div class="pager-info">
			<h2>Contacts</h2>
		</div>
		<div class="clearfix"></div>
	</div>
</section>

<section class="contact-section">
	<div class="layout-grid">
		<div class="left-column">
			<div class="contact-info-group">
				<p class="get-in-touch-text">Get in Touch</p>
				<p class="description">Ready to transform your living space into your dream home? We’re here to bring your vision to life.</p>
				<h2 class="heading wow fadeInUp">Have anything to ask ? feel free to ask us</h2>
			</div>

			<div class="contact-info">
				<div class="contact-item">
					<div class="contact-icon">
						<svg aria-hidden="true" viewBox="0 0 512 512" xmlns="http://www.w3.org/2000/svg">
							<path d="M497.39 361.8l-112-48a24 24 0 0 0-28 6.9l-49.6 60.6A370.66 370.66 0 0 1 130.6 204.11l60.6-49.6a23.94 23.94 0 0 0 6.9-28l-48-112A24.16 24.16 0 0 0 122.6.61l-104 24A24 24 0 0 0 0 48c0 256.5 207.9 464 464 464a24 24 0 0 0 23.4-18.6l24-104a24.29 24.29 0 0 0-14.01-27.6z"></path>
						</svg>
					</div>
					<div class="contact-details">
						<span class="contact-title">Contact</span>
						<span class="contact-value">7709703619</span>
					</div>
				</div>
				<div class="contact-item">
					<div class="contact-icon">
						<svg aria-hidden="true" viewBox="0 0 512 512" xmlns="http://www.w3.org/2000/svg">
							<path d="M502.3 190.8c3.9-3.1 9.7-.2 9.7 4.7V400c0 26.5-21.5 48-48 48H48c-26.5 0-48-21.5-48-48V195.6c0-5 5.7-7.8 9.7-4.7 22.4 17.4 52.1 39.5 154.1 113.6 21.1 15.4 56.7 47.8 92.2 47.6 35.7.3 72-32.8 92.3-47.6 102-74.1 131.6-96.3 154-113.7zM256 320c23.2.4 56.6-29.2 73.4-41.4 132.7-96.3 142.8-104.7 173.4-128.7 5.8-4.5 9.2-11.5 9.2-18.9v-19c0-26.5-21.5-48-48-48H48C21.5 64 0 85.5 0 112v19c0 7.4 3.4 14.3 9.2 18.9 30.6 23.9 40.7 32.4 173.4 128.7 16.8 12.2 50.2 41.8 73.4 41.4z"></path>
						</svg>
					</div>
					<div class="contact-details">
						<span class="contact-title">Email</span>
						<span class="contact-value">dreamhomeinterior2318@gmail.com</span>
					</div>
				</div>
			</div>

			<div class="map-container">
				<iframe src="https://maps.google.com/maps?q=Dream%20Home%20Interior,%20Office%20No.13,%202nd%20floor,%20Vitthal%20Heights,%2014,%20opp.%20Radisson%20Blu%20Hotel,%20Yashwant%20Nagar,%20Ahmedabad,%20Pune,%20Maharashtra%20411014&t=&z=13&ie=UTF8&iwloc=&output=embed" allowfullscreen="" loading="lazy"></iframe>
			</div>
		</div>

		<div class="right-column wow fadeInRight" data-wow-duration="1000ms">
			<div class="contact-form">
				<!-- <h4 style="text-align: center; font-size: 1.5rem; margin-bottom: 1.5rem;">Get in Touch</h4> -->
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
						<label for="interior-design-for" class="form-label">Interior Designing For</label>
						<select id="interior-design-for" class="form-select">
							<option value="1 BHK">1 BHK</option>
							<option value="2 BHK">2 BHK</option>
							<option value="3 BHK">3 BHK</option>
							<option value="4bhk ">4bhk </option>
							<option value="Bungalow">Bungalow</option>
							<option value="Row House">Row House</option>
							<option value="Commercial">Commercial</option>
							<option value="Others">Others</option>
						</select>
					</div>
					<div class="form-group">
						<label for="when-needed" class="form-label">When Do You Need The Interior Design?</label>
						<select id="when-needed" class="form-select">
							<option value="Immediate">Immediate</option>
							<option value="Within 15 days">With in 15 days</option>
							<option value="Within 30 days">With in 30 days</option>
							<option value="Within 1 month">With in 1 month</option>
							<option value="Within 2 months">With in 2 months</option>
						</select>
					</div>
					<div class="form-group">
						<label for="budget" class="form-label">Budget</label>
						<select id="budget" class="form-select">
							<option value="9 to 10 lakh ">9 to 10 lakh </option>
							<option value="11 to 15 lakh">11 to 15 lakh </option>
							<option value="15 to 20 lakh ">15 to 20 lakh </option>
							<option value="20 to 30 lakh ">20 to 30 lakh </option>
							<option value="30 to 40 lakh ">30 to 40 lakh </option>
						</select>
					</div>
					<div class="form-group">
						<label for="message" class="form-label">Message</label>
						<textarea id="message" class="form-textarea" rows="4" placeholder="Message"></textarea>
					</div>
					<button type="submit" class="form-button">Send</button>
				</form>
				<div class="social-icons">
					<a href="#" class="social-icon">
						<svg class="e-font-icon-svg e-fab-whatsapp" viewBox="0 0 448 512" xmlns="http://www.w3.org/2000/svg">
							<path d="M380.9 97.1C339 55.1 283.2 32 223.9 32c-122.4 0-222 99.6-222 222 0 39.1 10.2 77.3 29.6 111L0 480l117.7-30.9c32.4 17.7 68.9 27 106.1 27h.1c122.3 0 224.1-99.6 224.1-222 0-59.3-25.2-115-67.1-157zm-157 341.6c-33.2 0-65.7-8.9-94-25.7l-6.7-4-69.8 18.3L72 359.2l-4.4-7c-18.5-29.4-28.2-63.3-28.2-98.2 0-101.7 82.8-184.5 184.6-184.5 49.3 0 95.6 19.2 130.4 54.1 34.8 34.9 56.2 81.2 56.1 130.5 0 101.8-84.9 184.6-186.6 184.6zm101.2-138.2c-5.5-2.8-32.8-16.2-37.9-18-5.1-1.9-8.8-2.8-12.5 2.8-3.7 5.6-14.3 18-17.6 21.8-3.2 3.7-6.5 4.2-12 1.4-32.6-16.3-54-29.1-75.5-66-5.7-9.8 5.7-9.1 16.3-30.3 1.8-3.7.9-6.9-.5-9.7-1.4-2.8-12.5-30.1-17.1-41.2-4.5-10.8-9.1-9.3-12.5-9.5-3.2-.2-6.9-.2-10.6-.2-3.7 0-9.7 1.4-14.8 6.9-5.1 5.6-19.4 19-19.4 46.3 0 27.3 19.9 53.7 22.6 57.4 2.8 3.7 39.1 59.7 94.8 83.8 35.2 15.2 49 16.5 66.6 13.9 10.7-1.6 32.8-13.4 37.4-26.4 4.6-13 4.6-24.1 3.2-26.4-1.3-2.5-5-3.9-10.5-6.6z"></path>
						</svg>
					</a>
					<a href="#" class="social-icon">
						<svg class="e-font-icon-svg e-fab-instagram" viewBox="0 0 448 512" xmlns="http://www.w3.org/2000/svg">
							<path d="M224.1 141c-63.6 0-114.9 51.3-114.9 114.9s51.3 114.9 114.9 114.9S339 319.5 339 255.9 287.7 141 224.1 141zm0 189.6c-41.1 0-74.7-33.5-74.7-74.7s33.5-74.7 74.7-74.7 74.7 33.5 74.7 74.7-33.6 74.7-74.7 74.7zm146.4-194.3c0 14.9-12 26.8-26.8 26.8-14.9 0-26.8-12-26.8-26.8s12-26.8 26.8-26.8 26.8 12 26.8 26.8zm76.1 27.2c-1.7-35.9-9.9-67.7-36.2-93.9-26.2-26.2-58-34.4-93.9-36.2-37-2.1-147.9-2.1-184.9 0-35.8 1.7-67.6 9.9-93.9 36.1s-34.4 58-36.2 93.9c-2.1 37-2.1 147.9 0 184.9 1.7 35.9 9.9 67.7 36.2 93.9s58 34.4 93.9 36.2c37 2.1 147.9 2.1 184.9 0 35.9-1.7 67.7-9.9 93.9-36.2 26.2-26.2 34.4-58 36.2-93.9 2.1-37 2.1-147.8 0-184.8zM398.8 388c-7.8 19.6-22.9 34.7-42.6 42.6-29.5 11.7-99.5 9-132.1 9s-102.7 2.6-132.1-9c-19.6-7.8-34.7-22.9-42.6-42.6-11.7-29.5-9-99.5-9-132.1s-2.6-102.7 9-132.1c7.8-19.6 22.9-34.7 42.6-42.6 29.5-11.7 99.5-9 132.1-9s102.7-2.6 132.1 9c19.6 7.8 34.7 22.9 42.6 42.6 11.7 29.5 9 99.5 9 132.1s2.7 102.7-9 132.1z"></path>
						</svg>
					</a>
					<a href="#" class="social-icon">
						<svg class="e-font-icon-svg e-fab-facebook" viewBox="0 0 512 512" xmlns="http://www.w3.org/2000/svg">
							<path d="M504 256C504 119 393 8 256 8S8 119 8 256c0 123.78 90.69 226.38 209.25 245V327.69h-63V256h63v-54.64c0-62.15 37-96.48 93.67-96.48 27.14 0 55.52 4.84 55.52 4.84v61h-31.28c-30.8 0-40.41 19.12-40.41 38.73V256h68.78l-11 71.69h-57.78V501C413.31 482.38 504 379.78 504 256z"></path>
						</svg>
					</a>
					<a href="#" class="social-icon">
						<svg class="e-font-icon-svg e-fab-youtube" viewBox="0 0 576 512" xmlns="http://www.w3.org/2000/svg">
							<path d="M549.655 124.083c-6.281-23.65-24.787-42.276-48.284-48.597C458.781 64 288 64 288 64S117.22 64 74.629 75.486c-23.497 6.322-42.003 24.947-48.284 48.597-11.412 42.867-11.412 132.305-11.412 132.305s0 89.438 11.412 132.305c6.281 23.65 24.787 41.5 48.284 47.821C117.22 448 288 448 288 448s170.78 0 213.371-11.486c23.497-6.321 42.003-24.171 48.284-47.821 11.412-42.867 11.412-132.305 11.412-132.305s0-89.438-11.412-132.305zm-317.51 213.508V175.185l142.739 81.205-142.739 81.201z"></path>
						</svg>
					</a>
				</div>
			</div>
		</div>

	</div>
</section>

<section class="testimonial-section py-5" style="position: relative; padding-top: 60px; padding-bottom: 80px; background-color: rgba(238, 246, 247, 1);">
	<div class="container">
		<div class="row align-items-center">

			<div class="col-lg-6 col-md-12 mb-4 mb-lg-0 position-relative">
				<div class="row g-3">

					<div class="col-lg-7 col-md-12 mb-3 mb-lg-0">
						<img src="assets/images/about-us/a6.webp"
							width="1920" height="1280"
							class="img-fluid rounded shadow w-100"
							alt="Testimonial Image 1">
					</div>

					<div class="col-lg-5 col-md-12 d-flex align-items-start">
						<img src="assets/images/gallery/c1.webp"
							width="1280" height="853"
							class="img-fluid rounded shadow mt-lg-5 w-100"
							alt="Testimonial Image 2">
					</div>
				</div>

				<div class="stats-box bg-dark text-white d-flex flex-column flex-md-row justify-content-md-between justify-content-lg-around align-items-center shadow p-4 rounded position-lg-absolute start-50 translate-middle-x"
					style="bottom:-40px; min-width:70%;">
					<div class="text-center px-4 mb-3 mb-md-0">
						<h3 class="fw-bold mb-0">5k <sup>+</sup></h3>
						<small>Happy Client</small>
					</div>
					<div class="text-center px-4">
						<h3 class="fw-bold mb-0">795 <sup>+</sup></h3>
						<small>Project Done</small>
					</div>
				</div>
			</div>

			<div class="col-lg-6 col-md-12" style="padding-top: 10%;">
				<p class="text-uppercase text-muted mb-2 text-center">Testimonial</p>
				<h2 class="fw-bold mb-4 display-5 text-center">What they say about our works ?</h2>

				<div id="testimonialCarousel" class="carousel slide" data-bs-ride="carousel" data-bs-interval="3000">
					<div class="carousel-inner">
						<div class="carousel-item active">
							<p class="mb-4">
								<span class="quote-icon" style="font-size: 20px; color:#d1b168; margin-left:8px;">&#10077;&#10077;</span>
								I honestly didn’t know where to start when it came to doing up my new flat in Ahmedabad. I had a bunch of ideas but no clue how to bring them together. That’s when I found these interior designers in Ahmedabad — and let me tell you, they were a blessing! It was clear from the start that they truly understood what I was going for.They suggested practical yet stylish solutions, kept me in the loop, and made sure every corner of my home had a purpose. Today, my 2BHK feels like something straight out of a design magazine!
								<span style="font-size: 20px; color:#d1b168;">&#10078;&#10078;</span>
							</p>
							<h3 class="fw-bold">- Aarti Nair</h3>
						</div>

						<div class="carousel-item">
							<p class="mb-4">
								<span class="quote-icon" style="font-size: 20px; color:#d1b168; margin-left:8px;">&#10077;&#10077;</span>
								With a busy work schedule, I didn’t have time to micro-manage things, so I was really hoping to find someone I could trust. These interior designers in Ahmedabad were just what I needed. They took care of everything — right from the layout to the tiniest décor detail — and made my dream home a reality. They respected my budget, worked on time, and honestly, the final look exceeded my expectations!
								<span style="font-size: 20px; color:#d1b168;">&#10078;&#10078;</span>
							</p>
							<h3 class="fw-bold">- Aditya Pati</h3>
						</div>

						<div class="carousel-item">
							<p class="mb-4">
								<span class="quote-icon" style="font-size: 20px; color:#d1b168; margin-left:8px;">&#10077;&#10077;</span>
								My husband and I recently moved to Ahmedabad, and we wanted a home that felt like ‘us’ — warm, minimal, and a little quirky.
								We reached out to a few places, but these interior designers in Ahmedabad just stood out.
								They listened. They got to know us. And then gave us a space that feels totally ‘ours’.
								Every guest who visits compliments our living room — it’s our happy place now!
								<span style="font-size: 20px; color:#d1b168;">&#10078;&#10078;</span>
							</p>
							<h3 class="fw-bold">- Sneha & Amit Rao</h3>
						</div>
						<div class="carousel-item">
							<p class="mb-4">
								<span class="quote-icon" style="font-size: 20px; color:#d1b168; margin-left:8px;">&#10077;&#10077;</span>
								I was opening my first café in Ahmedabad and needed a team that could bring my brand vision to life. I came across these interior designers in Ahmedabad and decided to give them a shot. Best decision ever! They blended functionality with design so beautifully — my café now has such a chill vibe, and people love hanging out here. Plus, they delivered everything before the opening date, which was a huge bonus!
								<span style="font-size: 20px; color:#d1b168;">&#10078;&#10078;</span>
							</p>
							<h3 class="fw-bold">- Jay Shah</h3>
						</div>
						<div class="carousel-item">
							<p class="mb-4">
								<span class="quote-icon" style="font-size: 20px; color:#d1b168; margin-left:8px;">&#10077;&#10077;</span>
								Life gets hectic with two kids, so I needed a home that was both beautiful and completely fuss-free to maintain.These interior designers in Ahmedabad were super patient and really listened to what we needed as a family. They came up with smart storage solutions, used kid-friendly materials, and made sure every space was functional yet stylish. The best part?From start to finish, they made everything feel easy and completely hassle-free.
								<span style="font-size: 20px; color:#d1b168;">&#10078;&#10078;</span>
							</p>
							<h3 class="fw-bold">- Meenal Khurana</h3>
						</div>
					</div>
				</div>
			</div>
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
	/* Main Section */
	.contact-section {
		font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
		margin: 0;
		padding: 0;
		background-color: #fff;
		padding: 4rem 1.5rem;
	}

	/* Layout Grid */
	.layout-grid {
		max-width: 1200px;
		margin: auto;
		display: flex;
		flex-direction: column;
		gap: 2rem;
	}

	@media (min-width: 768px) {
		.layout-grid {
			flex-direction: row;
			gap: 2rem;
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
	}

	@media (min-width: 768px) {
		.right-column {
			width: 50%;
		}
	}

	/* Left Column Content */
	.get-in-touch-text {
		color: #4b5563;
		text-transform: uppercase;
		font-size: 1rem;
		font-weight: 600;
	}

	.heading {
		font-size: 2rem;
		line-height: 1.2;
		margin: 1rem 0;
	}

	.description {
		color: #4b5563;
		margin-bottom: 2rem;
	}

	/* Contact Info */
	.contact-info {
		display: flex;
		flex-direction: column;
		gap: 1rem;
		margin-bottom: 2rem;
	}

	@media (min-width: 768px) {
		.contact-info {
			flex-direction: row;
		}
	}

	.contact-item {
		display: flex;
		align-items: center;
		gap: 0.5rem;
	}

	.contact-icon {
		width: 2.5rem;
		height: 2.5rem;
		display: flex;
		justify-content: center;
		align-items: center;
		border-radius: 50%;
		background-color: #f0f0f0;
	}

	.contact-icon svg {
		width: 1rem;
		height: 1rem;
		fill: #1f2937;
	}

	.contact-details {
		display: flex;
		flex-direction: column;
	}

	.contact-title {
		font-weight: 600;
	}

	.contact-value {
		font-size: 0.9rem;
		color: #4b5563;
	}

	/* Map Embed */
	.map-container {
		width: 100%;
		height: 300px;
		border-radius: 8px;
		overflow: hidden;
		box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
	}

	.map-container iframe {
		width: 100%;
		height: 100%;
		border: 0;
	}

	/* Right Column Form */
	.contact-form {
		background-image: url('assets/images/gallery/c2.webp');
		/* Pattern image */
		background-size: cover;
		background-position: center;
		border-radius: 8px;
		padding: 2rem;
		box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
		color: #fff;
	}

	.form-group {
		margin-bottom: 1rem;
	}

	.form-label {
		display: block;
		margin-bottom: 0.25rem;
		font-size: 0.9rem;
	}

	.form-input,
	.form-select,
	.form-textarea {
		width: 100%;
		padding: 0.75rem;
		border-radius: 4px;
		border: 1px solid #ddd;
		background-color: #fff;
		box-sizing: border-box;
	}

	.form-input::placeholder,
	.form-textarea::placeholder {
		color: #999;
	}

	.form-button {
		width: 100%;
		padding: 0.75rem;
		background-color: #1f2937;
		color: #fff;
		border: none;
		border-radius: 4px;
		text-transform: uppercase;
		font-weight: 600;
		cursor: pointer;
		transition: background-color 0.3s;
	}

	.form-button:hover {
		background-color: #374151;
	}

	/* Social Icons */
	.social-icons {
		display: flex;
		justify-content: center;
		gap: 1rem;
		margin-top: 1.5rem;
	}

	.social-icon {
		display: flex;
		justify-content: center;
		align-items: center;
		width: 2.5rem;
		height: 2.5rem;
		border-radius: 50%;
		background-color: rgba(255, 255, 255, 0.2);
		transition: background-color 0.3s;
	}

	.social-icon:hover {
		background-color: rgba(255, 255, 255, 0.4);
	}

	.social-icon svg {
		width: 1.2rem;
		height: 1.2rem;
		fill: #fff;
	}
</style>