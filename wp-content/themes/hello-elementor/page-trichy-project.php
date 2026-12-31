<?php
/**
 * Template Name: Trichy Project
 * Description: Custom page template for Oakwood Homes Trichy Project matching the Figma design.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$assets_url  = content_url( 'uploads/trichy-project' );
$logo_url    = content_url( 'uploads/2023/01/oakwood-logo.png' );
$theme_url   = get_template_directory_uri();
$home_url    = home_url( '/' );
$aldine_font = content_url( 'uploads/2023/03/Aldine-721-Light-BT.ttf' );
$brochure    = content_url( 'uploads/2023/12/OAKWOOD-HOMES.pdf' );

$amenities = array(
	array(
		'title' => 'Wide Roads',
		'desc'  => '9.00m and 7.20m wide internal roads across the layout with connectivity to Kidavankudi Road and NH 38.',
		'icon'  => 'amenity-1-wide-roads.svg',
		'img'   => 'amenities-preview.png',
		'white' => true,
	),
	array(
		'title' => 'Storm Water Drainage',
		'desc'  => 'Well-planned storm water drains along all internal roads to prevent waterlogging.',
		'icon'  => 'amenity-2-drainage.svg',
		'img'   => 'gallery-1.png',
		'white' => false,
	),
	array(
		'title' => 'Street Lighting & Power',
		'desc'  => 'LED street lighting and electrical distribution lines ready for residential connection.',
		'icon'  => 'amenity-3-lighting.svg',
		'img'   => 'gallery-2.png',
		'white' => false,
	),
	array(
		'title' => 'Gated Entry & Compound Wall',
		'desc'  => 'Secured perimeter compound wall with a dedicated gated entrance arch.',
		'icon'  => 'amenity-4-gated.svg',
		'img'   => 'gallery-3.png',
		'white' => false,
	),
	array(
		'title' => 'Avenue Plantation',
		'desc'  => 'Shaded tree-lined avenues across Central Park for a green, serene neighbourhood.',
		'icon'  => 'amenity-5-plantation.svg',
		'img'   => 'gallery-4.png',
		'white' => false,
	),
	array(
		'title' => 'Park & Play Area',
		'desc'  => 'Dedicated park and public purpose zones (PP-1 & PP-2) planned within the layout.',
		'icon'  => 'amenity-6-park.svg',
		'img'   => 'gallery-5.png',
		'white' => false,
	),
	array(
		'title' => 'CCTV at Entry',
		'desc'  => '24/7 CCTV camera coverage at the entry gate for round-the-clock security.',
		'icon'  => 'amenity-7-cctv.svg',
		'img'   => 'gallery-6.png',
		'white' => false,
	),
	array(
		'title' => 'Ready to Build',
		'desc'  => '65 clearly numbered, FMB-demarcated plots ready for future home construction or long-term investment.',
		'icon'  => 'amenity-8-ready.svg',
		'img'   => 'about-plotted-layout.png',
		'white' => false,
	),
);
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<?php $viewport_content = apply_filters( 'hello_elementor_viewport_content', 'width=device-width, initial-scale=1' ); ?>
	<meta name="viewport" content="<?php echo esc_attr( $viewport_content ); ?>">
	<link rel="profile" href="https://gmpg.org/xfn/11">
	<?php wp_head(); ?>
	<link rel="preconnect" href="https://fonts.googleapis.com">
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
	<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
	<style>
		@font-face {
			font-family: 'Aldine721 BT';
			src: url('<?php echo esc_url( $aldine_font ); ?>') format('truetype');
			font-weight: 400;
			font-style: normal;
			font-display: swap;
		}
	</style>
	<link rel="stylesheet" href="<?php echo esc_url( $theme_url . '/assets/trichy-project.css?v=' . filemtime( get_template_directory() . '/assets/trichy-project.css' ) ); ?>">
</head>
<body <?php body_class( 'trichy-project-body' ); ?>>
<?php
if ( function_exists( 'hello_elementor_body_open' ) ) {
	hello_elementor_body_open();
} else {
	wp_body_open();
}
?>

	<header class="oh-header">
		<div class="oh-header-inner">
			<div class="oh-header-logo-col">
				<a class="oh-brand-logo" href="<?php echo esc_url( $home_url ); ?>">
					<img src="<?php echo esc_url( $logo_url ); ?>" width="600" height="150" alt="Oakwood Homes">
				</a>
			</div>

			<div class="oh-nav-wrap">
				<nav class="oh-nav" aria-label="Trichy Project navigation">
					<ul class="oh-nav-list">
						<li><a class="oh-nav-link" href="#about">About</a></li>
						<li><a class="oh-nav-link" href="#location">Location</a></li>
						<li><a class="oh-nav-link" href="#plots-emi">Plots &amp; EMI</a></li>
						<li><a class="oh-nav-link" href="#amenities">Amenities</a></li>
						<li><a class="oh-nav-link" href="#gallery">Gallery</a></li>
						<li><a class="oh-nav-link" href="#our-story">Our Story</a></li>
						<li><a class="oh-nav-link" href="#contact">Contact Us</a></li>
						<li><a class="oh-nav-link oh-nav-link--chennai" href="<?php echo esc_url( $home_url ); ?>">Chennai Project</a></li>
					</ul>
				</nav>

				<div class="oh-header-actions">
					<a class="oh-btn oh-btn--nav-brochure" href="#download-brochure" data-open-brochure>Download Brochure</a>
				</div>
			</div>

			<button type="button" id="ohMenuToggle" class="oh-menu-toggle" aria-label="Menu" aria-expanded="false">&#9776;</button>
		</div>

		<div id="ohMobileDrawer" class="oh-mobile-drawer">
			<div class="oh-mobile-links">
				<a href="#about">About</a>
				<a href="#location">Location</a>
				<a href="#plots-emi">Plots &amp; EMI</a>
				<a href="#amenities">Amenities</a>
				<a href="#gallery">Gallery</a>
				<a href="#our-story">Our Story</a>
				<a href="#contact">Contact Us</a>
				<a href="<?php echo esc_url( $home_url ); ?>">Chennai Project</a>
			</div>
			<div class="oh-mobile-actions">
				<a class="oh-btn oh-btn--nav-brochure" href="#download-brochure" data-open-brochure>Download Brochure</a>
			</div>
		</div>
	</header>

	<main>
		<!-- Section 1: Project Banner -->
		<section class="oh-hero" aria-label="Project Banner">
			<div class="oh-hero-slides">
				<div class="oh-hero-slide is-active" role="img" aria-label="Approved plots in Trichy" style="background-image: url('<?php echo esc_url( $assets_url . '/hero-banner.png' ); ?>');"></div>
				<div class="oh-hero-slide" role="img" aria-label="Aerial view of plotted layout" style="background-image: url('<?php echo esc_url( $assets_url . '/about-plotted-layout.png' ); ?>');"></div>
				<div class="oh-hero-slide" role="img" aria-label="Open green land in Trichy" style="background-image: url('<?php echo esc_url( $assets_url . '/gallery-1.png' ); ?>');"></div>
			</div>
			<div class="oh-hero-gradient"></div>

			<div class="oh-hero-content">
				<h1 class="oh-hero-title">Central Park</h1>
				<p class="oh-hero-subtitle">Residential plots nearby Trichy &mdash; A Place for What Lies Ahead.</p>

				<div class="oh-hero-bottom">
					<div class="oh-hero-buttons">
						<a class="oh-btn oh-btn--lg-solid" href="#contact">Enquire Now</a>
						<a class="oh-btn oh-btn--lg-outline-white" href="#download-brochure" data-open-brochure>Download Brochure</a>
					</div>

					<div class="oh-carousel-controls" aria-label="Banner slideshow controls">
						<button type="button" id="ohHeroPrev" class="oh-carousel-btn" aria-label="Previous image">&lsaquo;</button>
						<div class="oh-carousel-dots">
							<button type="button" class="oh-carousel-dot is-active" aria-label="Image 1" aria-current="true"></button>
							<button type="button" class="oh-carousel-dot" aria-label="Image 2" aria-current="false"></button>
							<button type="button" class="oh-carousel-dot" aria-label="Image 3" aria-current="false"></button>
						</div>
						<button type="button" id="ohHeroNext" class="oh-carousel-btn" aria-label="Next image">&rsaquo;</button>
					</div>
				</div>
			</div>

			<a href="#about" class="oh-hero-scroll-arrow" aria-label="Scroll to About Central Park">
				<svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
					<polyline points="6 9 12 15 18 9"></polyline>
				</svg>
			</a>
		</section>

		<!-- Section 2: About the Project -->
		<section id="about" class="oh-section">
			<div class="oh-container">
				<div class="oh-about-grid">
					<h2 class="oh-h2 oh-h2--sm oh-about-title">About Central Park</h2>

					<div class="oh-about-copy">
						<p>Owning land is a decision made with the future in mind. It may be the beginning of a home, an investment held for years, or something meaningful to leave for the next generation &mdash; and because that decision matters, so does the place.</p>
						<p>At Oakwood Homes, we believe choosing the right piece of land deserves careful thought, from its location to the way it is developed. Introducing <strong>Central Park</strong> at Boothakudi (off NH 38, Trichy&ndash;Madurai Highway), surrounded by major industrial hubs, educational institutions, and upcoming infrastructure in Trichy.</p>
						<p>Central Park&rsquo;s FMB-demarcated layout provides 65 clearly numbered plots, defined boundaries, dedicated park areas (PP-1 &amp; PP-2), and 9.00m &amp; 7.20m wide internal roads &mdash; giving buyers complete clarity on size, frontage, and position.</p>
					</div>

					<div class="oh-about-media">
						<div class="oh-about-photo">
							<img src="<?php echo esc_url( $assets_url . '/about-plotted-layout.png' ); ?>" alt="Aerial view of Central Park plotted layout">
						</div>

						<div class="oh-specs">
							<div class="oh-spec-row">
								<span class="oh-spec-term">Project name</span>
								<span class="oh-spec-val">Central Park</span>
							</div>
							<div class="oh-spec-row">
								<span class="oh-spec-term">Location</span>
								<span class="oh-spec-val">Boothakudi, off NH 38 (Trichy)</span>
							</div>
							<div class="oh-spec-row">
								<span class="oh-spec-term">Total plots</span>
								<span class="oh-spec-val">65 plots (+ PP-1 &amp; PP-2)</span>
							</div>
							<div class="oh-spec-row">
								<span class="oh-spec-term">Internal roads</span>
								<span class="oh-spec-val">9.00m &amp; 7.20m wide roads</span>
							</div>
							<div class="oh-spec-row">
								<span class="oh-spec-term">Survey numbers</span>
								<span class="oh-spec-val">S.F. Nos. 51, 52, 53 (FMB)</span>
							</div>
						</div>
					</div>
				</div>
			</div>
		</section>

		<!-- Section 3: Location -->
		<section id="location" class="oh-section oh-section--cream">
			<div class="oh-container">
				<h2 class="oh-h2">About the Location</h2>
				<p class="oh-loc-subtitle">A Location Chosen for Its Potential &mdash; Boothakudi corridor off NH 38 (Trichy&ndash;Madurai Highway).</p>

				<div class="oh-location-grid">
					<div>
						<div class="oh-loc-tabs" role="tablist" aria-label="Location categories">
							<button type="button" role="tab" aria-selected="true" class="oh-loc-tab is-active" data-loc-target="transit">Location &amp; Transit</button>
							<button type="button" role="tab" aria-selected="false" class="oh-loc-tab" data-loc-target="industry">Industry</button>
							<button type="button" role="tab" aria-selected="false" class="oh-loc-tab" data-loc-target="education">Schools &amp; Colleges</button>
							<button type="button" role="tab" aria-selected="false" class="oh-loc-tab" data-loc-target="healthcare">Healthcare</button>
							<button type="button" role="tab" aria-selected="false" class="oh-loc-tab" data-loc-target="worship">Worship</button>
						</div>

						<div class="oh-loc-panel is-active" data-loc-panel="transit">
							<h3 class="oh-loc-heading">Connectivity &amp; Landmarks</h3>
							<div class="oh-loc-row"><span>From NH 38</span><span class="oh-loc-time">2.5 KM</span></div>
							<div class="oh-loc-row"><span>Boothakudi Toll Plaza</span><span class="oh-loc-time">3 KM</span></div>
							<div class="oh-loc-row"><span>ZF Rane Bus Stop</span><span class="oh-loc-time">4 KM</span></div>
							<div class="oh-loc-row"><span>ITC Bus Stop</span><span class="oh-loc-time">5 KM</span></div>
							<div class="oh-loc-row"><span>Viralimalai Bus Stand</span><span class="oh-loc-time">7 KM</span></div>
							<div class="oh-loc-row"><span>Sub Registrar Office</span><span class="oh-loc-time">9 KM</span></div>
							<div class="oh-loc-row"><span>Jothi Theatre</span><span class="oh-loc-time">9.5 KM</span></div>
							<div class="oh-loc-row"><span>Samudram Railway Station</span><span class="oh-loc-time">13 KM</span></div>
							<div class="oh-loc-row"><span>Panjappur IBT</span><span class="oh-loc-time">14.9 KM</span></div>
						</div>

						<div class="oh-loc-panel" data-loc-panel="industry">
							<h3 class="oh-loc-heading">Nearby Industrial Hubs</h3>
							<div class="oh-loc-row"><span>Aditya Autoproducts Engineering India Pvt. Ltd</span><span class="oh-loc-time">3.9 KM</span></div>
							<div class="oh-loc-row"><span>Envision</span><span class="oh-loc-time">4 KM</span></div>
							<div class="oh-loc-row"><span>Indutch Composites Pvt Ltd</span><span class="oh-loc-time">4 KM</span></div>
							<div class="oh-loc-row"><span>SRF Ltd, Belting Fabrics Factory</span><span class="oh-loc-time">4 KM</span></div>
							<div class="oh-loc-row"><span>ZF Rane Automotive India Pvt Ltd Plant-1</span><span class="oh-loc-time">4 KM</span></div>
							<div class="oh-loc-row"><span>ITC ICML, Trichy</span><span class="oh-loc-time">4.1 KM</span></div>
							<div class="oh-loc-row"><span>Global TVS Limited</span><span class="oh-loc-time">4.5 KM</span></div>
						</div>

						<div class="oh-loc-panel" data-loc-panel="education">
							<h3 class="oh-loc-heading">Schools &amp; Colleges</h3>
							<div class="oh-loc-row"><span>Panchayat Union Primary School</span><span class="oh-loc-time">2.5 KM</span></div>
							<div class="oh-loc-row"><span>MAR Polytechnic College</span><span class="oh-loc-time">4 KM</span></div>
							<div class="oh-loc-row"><span>MAR College of Engineering &amp; Technology</span><span class="oh-loc-time">4.1 KM</span></div>
							<div class="oh-loc-row"><span>IIIT College &ndash; Trichy</span><span class="oh-loc-time">4.9 KM</span></div>
							<div class="oh-loc-row"><span>Govt. Polytechnic College &ndash; Srirangam</span><span class="oh-loc-time">5.8 KM</span></div>
							<div class="oh-loc-row"><span>SVI College of Education</span><span class="oh-loc-time">5.9 KM</span></div>
							<div class="oh-loc-row"><span>St. Patrick Hr. Sec. School</span><span class="oh-loc-time">6.5 KM</span></div>
							<div class="oh-loc-row"><span>Govt. College of Engineering &ndash; Srirangam</span><span class="oh-loc-time">7.1 KM</span></div>
							<div class="oh-loc-row"><span>Vivega School</span><span class="oh-loc-time">7.2 KM</span></div>
							<div class="oh-loc-row"><span>Govt. Boys Hr. Sec. School</span><span class="oh-loc-time">7.4 KM</span></div>
							<div class="oh-loc-row"><span>Govt. Girls Hr. Sec. School</span><span class="oh-loc-time">7.5 KM</span></div>
						</div>

						<div class="oh-loc-panel" data-loc-panel="healthcare">
							<h3 class="oh-loc-heading">Healthcare</h3>
							<div class="oh-loc-row"><span>Sagaya Matha Hospital, St. Thomas</span><span class="oh-loc-time">2.3 KM</span></div>
							<div class="oh-loc-row"><span>Fathima Health Care Centre</span><span class="oh-loc-time">5.5 KM</span></div>
							<div class="oh-loc-row"><span>Child Jesus Health Centre</span><span class="oh-loc-time">8.2 KM</span></div>
							<div class="oh-loc-row"><span>Government Hospital Viralimalai</span><span class="oh-loc-time">8.5 KM</span></div>
						</div>

						<div class="oh-loc-panel" data-loc-panel="worship">
							<h3 class="oh-loc-heading">Places of Worship</h3>
							<div class="oh-loc-row"><span>Pambalamman Kovil</span><span class="oh-loc-time">200 Mtrs</span></div>
							<div class="oh-loc-row"><span>Periyandavar Koil</span><span class="oh-loc-time">700 Mtrs</span></div>
							<div class="oh-loc-row"><span>CSI Christ Church</span><span class="oh-loc-time">2 KM</span></div>
							<div class="oh-loc-row"><span>St. Anthony&rsquo;s Church</span><span class="oh-loc-time">2.5 KM</span></div>
							<div class="oh-loc-row"><span>RC Church</span><span class="oh-loc-time">2.5 KM</span></div>
							<div class="oh-loc-row"><span>TNTJ Mosque Viralimalai</span><span class="oh-loc-time">7 KM</span></div>
						</div>

						<div class="oh-loc-cta">
							<a class="oh-btn oh-btn--lg-outline-brown" href="https://www.google.com/maps/search/?api=1&query=Boothakudi,Viralimalai,Tiruchirappalli,Tamil+Nadu" target="_blank" rel="noopener">View on Map</a>
						</div>
					</div>

					<div class="oh-map-wrap">
						<iframe
							title="Boothakudi, Trichy Location Map"
							src="https://maps.google.com/maps?q=Boothakudi,Viralimalai,Tiruchirappalli,Tamil+Nadu&t=&z=12&ie=UTF8&iwloc=&output=embed"
							loading="lazy"
							referrerpolicy="no-referrer-when-downgrade"
							allowfullscreen>
						</iframe>
					</div>
				</div>

				<div class="oh-growth-grid">
					<div class="oh-growth-card">
						<h3>Luxury Housing Demand</h3>
						<p>Trichy land prices rose nearly 25% over two years, supported by airport expansion, industrial estates, and TIDEL Park.</p>
					</div>
					<div class="oh-growth-card">
						<h3>Panjappur IBT Hub</h3>
						<p>Trichy&rsquo;s &#8377;246.1 crore Integrated Bus Terminus at Panjappur (14.9 KM away) operates along the Trichy&ndash;Madurai NH.</p>
					</div>
					<div class="oh-growth-card">
						<h3>TIDEL Park &ndash; 6,000 Jobs</h3>
						<p>Upcoming &#8377;403 crore IT Park at Panjappur brings 5.5 lakh sq. ft. of office space and ~6,000 jobs to the corridor.</p>
					</div>
					<div class="oh-growth-card">
						<h3>50% Project Growth</h3>
						<p>Active residential projects in Trichy grew from 60 in 2024 to 90 in 2025, attracting NRIs and regional investors.</p>
					</div>
				</div>
			</div>
		</section>

		<!-- Section 4: Plot Layout & Pricing -->
		<section id="plots-emi" class="oh-section oh-section--pricing">
			<div class="oh-container">
				<h2 class="oh-h2">Plot Layout &amp; Pricing</h2>

				<div class="oh-price-strip">
					<div class="oh-market-price">65 numbered plots across S.F. Nos. 51, 52 &amp; 53</div>
					<div class="oh-oakwood-price">Pricing <strong>On Request*</strong></div>
				</div>

				<div class="oh-table-scroll">
					<table class="oh-pricing-table">
						<thead>
							<tr>
								<th>Plot block</th>
								<th>FMB Dimensions (m)</th>
								<th>Road access</th>
								<th>Price / Cost sheet</th>
								<th>Availability</th>
							</tr>
						</thead>
						<tbody>
							<tr>
								<td>Plots 01 &ndash; 06</td>
								<td>~7.69&ndash;8.36m &times; 11.57&ndash;12.19m</td>
								<td>9.00m Wide Road (51/3A1A)</td>
								<td>On Request</td>
								<td><span class="oh-status oh-status--available">Enquire</span></td>
							</tr>
							<tr>
								<td>Plots 07 &ndash; 27</td>
								<td>6.12m &times; 9.18m (corner lots larger)</td>
								<td>9.00m &amp; 7.20m Wide Roads</td>
								<td>On Request</td>
								<td><span class="oh-status oh-status--available">Enquire</span></td>
							</tr>
							<tr>
								<td>Plots 28 &ndash; 31</td>
								<td>7.26&ndash;8.61m &times; 5.96&ndash;13.49m</td>
								<td>7.20m Wide Road (52/1A)</td>
								<td>On Request</td>
								<td><span class="oh-status oh-status--available">Enquire</span></td>
							</tr>
							<tr>
								<td>Plots 32 &ndash; 56</td>
								<td>6.70m &times; 8.28m (end lots up to 10.35m)</td>
								<td>9.00m &amp; 7.20m Wide Roads</td>
								<td>On Request</td>
								<td><span class="oh-status oh-status--available">Enquire</span></td>
							</tr>
							<tr>
								<td>Plots 57 &ndash; 65</td>
								<td>7.05m &times; 13.97&ndash;16.36m (corner 64&ndash;65)</td>
								<td>9.00m Road (53/1B1C) &amp; Kidavankudi Rd</td>
								<td>On Request</td>
								<td><span class="oh-status oh-status--available">Enquire</span></td>
							</tr>
							<tr>
								<td>PP-1 &amp; PP-2</td>
								<td>Dedicated Park &amp; Public Purpose Zones</td>
								<td>Internal 7.20m &amp; Kidavankudi Rd</td>
								<td>Common Amenity</td>
								<td><span class="oh-status oh-status--few">Layout Reserve</span></td>
							</tr>
						</tbody>
					</table>
				</div>

				<p class="oh-pricing-note">*Dimensions are as per the Central Park FMB layout plan (in metres). Rates, individual plot areas, and availability are provided in the official cost sheet upon request.</p>

				<a class="oh-btn oh-btn--lg-solid" href="#contact">Get Cost Sheet</a>
			</div>
		</section>

		<!-- Section 5: EMI Calculator -->
		<section class="oh-section oh-section--cream">
			<div class="oh-container">
				<h2 class="oh-h2 oh-h2--sm">EMI Calculator</h2>

				<div class="oh-emi-grid">
					<div class="oh-sliders">
						<div class="oh-slider-group">
							<div class="oh-slider-header">
								<label class="oh-slider-label" for="ohEmiCost">Plot cost</label>
								<span id="ohEmiCostVal" class="oh-slider-value">&#8377; 30,00,000</span>
							</div>
							<input id="ohEmiCost" class="oh-range" type="range" min="1000000" max="15000000" step="100000" value="3000000">
						</div>

						<div class="oh-slider-group">
							<div class="oh-slider-header">
								<label class="oh-slider-label" for="ohEmiDown">Down payment</label>
								<span id="ohEmiDownVal" class="oh-slider-value">20% (&#8377; 6,00,000)</span>
							</div>
							<input id="ohEmiDown" class="oh-range" type="range" min="10" max="60" step="5" value="20">
						</div>

						<div class="oh-slider-group">
							<div class="oh-slider-header">
								<label class="oh-slider-label" for="ohEmiRate">Interest rate (p.a.)</label>
								<span id="ohEmiRateVal" class="oh-slider-value">9.0%</span>
							</div>
							<input id="ohEmiRate" class="oh-range" type="range" min="7" max="14" step="0.25" value="9">
						</div>

						<div class="oh-slider-group">
							<div class="oh-slider-header">
								<label class="oh-slider-label" for="ohEmiTenure">Loan tenure</label>
								<span id="ohEmiTenureVal" class="oh-slider-value">15 years</span>
							</div>
							<input id="ohEmiTenure" class="oh-range" type="range" min="3" max="25" step="1" value="15">
						</div>
					</div>

					<div class="oh-emi-card">
						<div class="oh-emi-kicker">Monthly EMI</div>
						<div id="ohEmiMonthly" class="oh-emi-amount">&#8377; 24,342</div>

						<div class="oh-emi-row">
							<span>Loan amount</span>
							<strong id="ohEmiPrincipal">&#8377; 24,00,000</strong>
						</div>
						<div class="oh-emi-row">
							<span>Total interest</span>
							<strong id="ohEmiInterest">&#8377; 19,81,632</strong>
						</div>
						<div class="oh-emi-row">
							<span>Total payable</span>
							<strong id="ohEmiTotal">&#8377; 43,81,632</strong>
						</div>

						<p class="oh-emi-note">Indicative figures. Actual rates and eligibility depend on the lending bank.</p>
					</div>
				</div>
			</div>
		</section>

		<!-- Section 6: Amenities -->
		<section id="amenities" class="oh-section oh-section--light">
			<div class="oh-container">
				<h2 class="oh-h2">Amenities</h2>

				<div class="oh-amenities-box">
					<div class="oh-amenities-tabs" role="tablist" aria-label="Amenities">
						<?php foreach ( $amenities as $idx => $item ) :
							$is_first   = ( 0 === $idx );
							$icon_class = 'oh-amenity-icon' . ( $item['white'] ? ' oh-amenity-icon--white' : '' ) . ( $is_first ? ' is-active-icon' : '' );
						?>
							<button
								type="button"
								role="tab"
								aria-selected="<?php echo $is_first ? 'true' : 'false'; ?>"
								class="oh-amenity-tab<?php echo $is_first ? ' is-active' : ''; ?>"
								data-title="<?php echo esc_attr( $item['title'] ); ?>"
								data-desc="<?php echo esc_attr( $item['desc'] ); ?>"
								data-img="<?php echo esc_url( $assets_url . '/' . $item['img'] ); ?>">
								<img class="<?php echo esc_attr( $icon_class ); ?>" src="<?php echo esc_url( $assets_url . '/' . $item['icon'] ); ?>" width="22" height="22" alt="">
								<span><?php echo esc_html( $item['title'] ); ?></span>
							</button>
						<?php endforeach; ?>
					</div>

					<div class="oh-amenity-preview">
						<img id="ohAmenityImg" src="<?php echo esc_url( $assets_url . '/amenities-preview.png' ); ?>" alt="Wide Roads">
						<div class="oh-amenity-preview-gradient"></div>
						<div class="oh-amenity-preview-caption">
							<h3 id="ohAmenityTitle">Wide Roads</h3>
							<p id="ohAmenityDesc">Black-top / CC internal roads with easy access to every plot.</p>
						</div>
					</div>
				</div>
			</div>
		</section>

		<!-- Section 7: Gallery -->
		<section id="gallery" class="oh-section">
			<div class="oh-container">
				<h2 class="oh-h2">Gallery</h2>

				<div class="oh-gallery-grid">
					<div class="oh-gallery-item"><img src="<?php echo esc_url( $assets_url . '/gallery-1.png' ); ?>" alt="Open green land"></div>
					<div class="oh-gallery-item"><img src="<?php echo esc_url( $assets_url . '/gallery-2.png' ); ?>" alt="Residential street"></div>
					<div class="oh-gallery-item"><img src="<?php echo esc_url( $assets_url . '/gallery-3.png' ); ?>" alt="Modern house"></div>
					<div class="oh-gallery-item"><img src="<?php echo esc_url( $assets_url . '/gallery-4.png' ); ?>" alt="Tree cover"></div>
					<div class="oh-gallery-item"><img src="<?php echo esc_url( $assets_url . '/gallery-5.png' ); ?>" alt="Villa"></div>
					<div class="oh-gallery-item"><img src="<?php echo esc_url( $assets_url . '/gallery-6.png' ); ?>" alt="Home exterior"></div>
				</div>
			</div>
		</section>

		<!-- Section 8: Our Story -->
		<section id="our-story" class="oh-section oh-section--light">
			<div class="oh-container">
				<h2 class="oh-h2">About Oakwood Homes</h2>
				<p class="oh-loc-subtitle" style="max-width:820px;">A Legacy of Trust. A Commitment to Excellence. Oakwood Homes carries forward a second-generation legacy in real estate development, combining established experience with contemporary perspectives &mdash; from Taj by Oakwood Homes in Nungambakkam, Chennai to Central Park nearby Trichy.</p>

				<div class="oh-story-list">
					<div class="oh-story-item">
						<strong>Legacy of Expertise:</strong> Drawing from a rich heritage of industry knowledge and time-tested strategies, Oakwood Homes builds on a strong foundation for sustained success.
					</div>
					<div class="oh-story-item">
						<strong>Established Trust:</strong> We carry forward a well-established reputation and a loyal client base, nurtured by years of trust and reliability instilled by the founding generation.
					</div>
					<div class="oh-story-item">
						<strong>Innovative Vision:</strong> We blend modern technologies with fresh perspectives while honouring the core values behind our initial success.
					</div>
					<div class="oh-story-item">
						<strong>Market Mastery:</strong> Deep insight from historical data and long-standing relationships helps us navigate market trends and make informed, strategic decisions.
					</div>
					<div class="oh-story-item">
						<strong>Commitment to Excellence:</strong> A strong sense of responsibility to uphold our standards and continue our growth.
					</div>
				</div>

				<div class="oh-team-grid">
					<div class="oh-team-card">
						<div class="oh-team-photo">
							<img src="<?php echo esc_url( $assets_url . '/irfan-pasha.png' ); ?>" alt="Irfan Pasha">
						</div>
						<div class="oh-team-bio">
							<h3 class="oh-team-name">Irfan Pasha</h3>
							<p class="oh-team-role">Managing Partner</p>
							<p><strong>Core strengths:</strong> Strategic visionary in civil construction and financial oversight.</p>
							<p><strong>Impact:</strong> Architect of fiscal strategies and project successes, steering Oakwood Homes towards groundbreaking achievements.</p>
						</div>
					</div>

					<div class="oh-team-card">
						<div class="oh-team-photo">
							<img src="<?php echo esc_url( $assets_url . '/syed-irfanullah.png' ); ?>" alt="Syed Irfanullah">
						</div>
						<div class="oh-team-bio">
							<h3 class="oh-team-name">Syed Irfanullah</h3>
							<p class="oh-team-role">Partner</p>
							<p><strong>Core strengths:</strong> Innovator in sales and marketing with a sharp focus on market trends.</p>
							<p><strong>Impact:</strong> Catalyst for business growth, orchestrating operational excellence and expanding market footprint.</p>
						</div>
					</div>
				</div>
			</div>
		</section>

		<!-- Section 9: Frequently Asked Questions -->
		<section class="oh-section oh-section--cream">
			<div class="oh-container">
				<h2 class="oh-h2">Frequently Asked Questions</h2>

				<div class="oh-faq-list">
					<div class="oh-faq-item is-open">
						<button type="button" class="oh-faq-trigger" aria-expanded="true">
							<span>What is the payment structure?</span>
							<span class="oh-faq-symbol">&ndash;</span>
						</button>
						<div class="oh-faq-answer">
							Flexible milestone payment schedules and bank loan assistance are available. Request the Central Park cost sheet or contact our sales team for the exact booking and registration schedule.
						</div>
					</div>

					<div class="oh-faq-item">
						<button type="button" class="oh-faq-trigger" aria-expanded="false">
							<span>How is Central Park connected to Trichy and NH 38?</span>
							<span class="oh-faq-symbol">+</span>
						</button>
						<div class="oh-faq-answer">
							Central Park at Boothakudi is 2.5 KM from NH 38 (Trichy&ndash;Madurai Highway), 3 KM from Boothakudi Toll Plaza, 4.9 KM from IIIT Trichy, and 14.9 KM from the new Panjappur Integrated Bus Terminus (IBT).
						</div>
					</div>

					<div class="oh-faq-item">
						<button type="button" class="oh-faq-trigger" aria-expanded="false">
							<span>Can I visit the site before booking?</span>
							<span class="oh-faq-symbol">+</span>
						</button>
						<div class="oh-faq-answer">
							Yes. You can book a free guided site visit to Central Park through our Contact Us form or by calling +91 99520 85474 / +91 98840 60544.
						</div>
					</div>

					<div class="oh-faq-item">
						<button type="button" class="oh-faq-trigger" aria-expanded="false">
							<span>What plot options and internal road widths are available?</span>
							<span class="oh-faq-symbol">+</span>
						</button>
						<div class="oh-faq-answer">
							The layout comprises 65 clearly numbered, FMB-demarcated plots (Plots 01&ndash;65) plus two park/public purpose zones (PP-1 &amp; PP-2), served by 9.00m and 7.20m wide internal roads and Kidavankudi Road.
						</div>
					</div>
				</div>
			</div>
		</section>

		<!-- Section 10: Contact Us -->
		<section id="contact" class="oh-section">
			<div class="oh-container">
				<div class="oh-contact-grid">
					<div>
						<h2 class="oh-h2">Contact Us</h2>
						<p class="oh-contact-intro">Book a free site visit or ask for the brochure and cost sheet. We call back within 24 hours.</p>

						<ul class="oh-contact-list">
							<li><strong>+91 99520 85474 | +91 98840 60544</strong></li>
							<li><a class="oh-contact-strong" href="mailto:enquiry@oakwoodhomes.in">enquiry@oakwoodhomes.in</a></li>
							<li>No. 12, Mc Nicholas Road, 4th Lane, Chetpet, Chennai &ndash; 600034</li>
							<li>Monday to Saturday, <strong>9:00 to 20:00</strong></li>
						</ul>
					</div>

					<form id="ohContactForm" class="oh-form" novalidate>
						<label class="oh-field-label">
							<span>Full name*</span>
							<input id="ohFullName" class="oh-input" type="text" required>
						</label>

						<label class="oh-field-label">
							<span>Mobile number*</span>
							<input id="ohMobile" class="oh-input" type="tel" required>
						</label>

						<label class="oh-field-label">
							<span>Email*</span>
							<input id="ohEmail" class="oh-input" type="email" required>
						</label>

						<label class="oh-field-label">
							<span>Preferred plot block</span>
							<select id="ohPlotSize" class="oh-select">
								<option value="">Select</option>
								<option value="Plots 01-06 (9.00m Road)">Plots 01&ndash;06 (9.00m Wide Road)</option>
								<option value="Plots 07-27 (9.00m & 7.20m Roads)">Plots 07&ndash;27 (9.00m &amp; 7.20m Roads)</option>
								<option value="Plots 28-31 (7.20m Road)">Plots 28&ndash;31 (7.20m Wide Road)</option>
								<option value="Plots 32-56 (9.00m & 7.20m Roads)">Plots 32&ndash;56 (9.00m &amp; 7.20m Roads)</option>
								<option value="Plots 57-65 (9.00m Road / Kidavankudi Rd)">Plots 57&ndash;65 (9.00m Road / Kidavankudi Rd)</option>
							</select>
						</label>

						<label class="oh-consent">
							<input id="ohConsent" type="checkbox" required>
							<span>I authorise Oakwood Homes to contact me via call, SMS, WhatsApp and email. This overrides DND/NDNC.</span>
						</label>

						<button type="submit" class="oh-btn oh-btn--solid-brown oh-submit-btn">Submit</button>
						<div id="ohContactMsg" class="oh-form-msg" aria-live="polite"></div>
					</form>
				</div>
			</div>
		</section>

		<!-- Section 11: RERA Registration No. -->
		<section class="oh-rera">
			<div class="oh-container oh-container--narrow">
				<div class="oh-rera-inner">
					<div class="oh-rera-qr">Central Park<br>S.F. 51, 52, 53</div>
					<div>
						<h3 class="oh-rera-title">RERA &amp; Layout Approvals</h3>
						<p class="oh-rera-code">Registration &amp; approval details available upon request &mdash; verify on the official Tamil Nadu RERA website.</p>
					</div>
				</div>
			</div>
		</section>
	</main>

	<footer class="oh-footer">
		<div class="oh-container oh-container--narrow">
			<div class="oh-footer-top">
				<span>&copy; 2026 Oakwood Homes | All Rights Reserved</span>
				<a href="mailto:enquiry@oakwoodhomes.in">enquiry@oakwoodhomes.in</a>
			</div>
			<p class="oh-footer-disclaimer">
				Images and specifications are indicative. Prices and availability are subject to change without notice. Please verify RERA details on the official Tamil Nadu RERA website before purchase.
			</p>
		</div>
	</footer>

	<!-- Gallery Lightbox -->
	<div id="ohLightbox" class="oh-modal-backdrop" role="dialog" aria-modal="true" aria-label="Gallery preview">
		<button type="button" id="ohLightboxClose" class="oh-modal-close" style="color:#fff;font-size:32px;top:16px;right:24px;" aria-label="Close">&times;</button>
		<img id="ohLightboxImg" class="oh-lightbox-img" src="" alt="">
	</div>

	<!-- Download Brochure Modal -->
	<div id="ohBrochureModal" class="oh-modal-backdrop" role="dialog" aria-modal="true" aria-labelledby="ohBrochureHeading">
		<div class="oh-modal">
			<button type="button" id="ohBrochureClose" class="oh-modal-close" aria-label="Close">&times;</button>
			<h3 id="ohBrochureHeading" class="oh-h2 oh-h2--sm" style="margin-bottom:8px;">Download Brochure</h3>
			<p style="margin:0 0 18px;font-size:14px;color:#554c44;">Enter your details to view the Oakwood Homes brochure.</p>
			<form id="ohBrochureForm" class="oh-form" data-pdf-url="<?php echo esc_url( $brochure ); ?>">
				<label class="oh-field-label">
					<span>Full name*</span>
					<input class="oh-input" type="text" required>
				</label>
				<label class="oh-field-label">
					<span>Phone number*</span>
					<input class="oh-input" type="tel" required>
				</label>
				<label class="oh-field-label">
					<span>Email*</span>
					<input class="oh-input" type="email" required>
				</label>
				<button type="submit" class="oh-btn oh-btn--solid-brown oh-submit-btn">Download Brochure</button>
				<div id="ohBrochureMsg" class="oh-form-msg" aria-live="polite"></div>
			</form>
		</div>
	</div>

	<!-- Floating WhatsApp Button (matches main site) -->
	<a class="oh-whatsapp-float" href="https://wa.me/919952085474" target="_blank" rel="noopener" aria-label="Chat on WhatsApp">
		<svg viewBox="0 0 448 512" width="24" height="24" fill="currentColor" aria-hidden="true">
			<path d="M380.9 97.1C339 55.1 283.2 32 223.9 32c-122.4 0-222 99.6-222 222 0 39.1 10.2 77.3 29.6 111L0 480l117.7-30.9c32.4 17.7 68.9 27 106.1 27h.1c122.3 0 224.1-99.6 224.1-222 0-59.3-25.2-115-67.1-157zm-157 341.6c-33.2 0-65.7-8.9-94-25.7l-6.7-4-69.8 18.3L72 359.2l-4.4-7c-18.5-29.4-28.2-63.3-28.2-98.2 0-101.7 82.8-184.5 184.6-184.5 49.3 0 95.6 19.2 130.4 54.1 34.8 34.9 56.2 81.2 56.1 130.5 0 101.8-84.9 184.6-186.6 184.6zm101.2-138.2c-5.5-2.8-32.8-16.2-37.9-18-5.1-1.9-8.8-2.8-12.5 2.8-3.7 5.6-14.3 18-17.6 21.8-3.2 3.7-6.5 4.2-12 1.4-32.6-16.3-54-29.1-75.5-66-5.7-9.8 5.7-9.1 16.3-30.3 1.8-3.7.9-6.9-.5-9.7-1.4-2.8-12.5-30.1-17.1-41.2-4.5-10.8-9.1-9.3-12.5-9.5-3.2-.2-6.9-.2-10.6-.2-3.7 0-9.7 1.4-14.8 6.9-5.1 5.6-19.4 19-19.4 46.3 0 27.3 19.9 53.7 22.6 57.4 2.8 3.7 39.1 59.7 94.8 83.8 35.2 15.2 49 16.5 66.6 13.9 10.7-1.6 32.8-13.4 37.4-26.4 4.6-13 4.6-24.1 3.2-26.4-1.3-2.5-5-3.9-10.5-6.6z"/>
		</svg>
	</a>

	<script src="<?php echo esc_url( $theme_url . '/assets/trichy-project.js?v=' . filemtime( get_template_directory() . '/assets/trichy-project.js' ) ); ?>"></script>
	<?php wp_footer(); ?>
</body>
</html>
