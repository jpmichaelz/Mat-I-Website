<?php
/**
 * Template Name: Mission & Vision
 *
 * @package Mat-I
 */

get_header();
?>

<main id="primary" class="site-main">

	<!-- 1. HERO SECTION -->
	<section class="mv-hero-wrapper">
		<div class="mv-hero-bg" style="background-image: url('<?php echo esc_url( get_template_directory_uri() . '/assets/images/hero.jpg' ); ?>');"></div>
		<div class="mv-hero-overlay"></div>

		<div class="container" style="position: relative; z-index: 2;">
			<div class="mv-hero-content">
				<nav aria-label="Breadcrumb" class="mv-breadcrumbs">
					<a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a>
					<span class="separator">/</span>
					<a href="<?php echo esc_url( home_url( '/#about' ) ); ?>">About Us</a>
					<span class="separator">/</span>
					<span class="active-crumb">Vision &amp; Mission</span>
				</nav>

				<h1 class="hero-title mv-hero-title">
					Our Institutional <span class="mv-hero-accent">Vision &amp; Mission</span>
				</h1>

				<p class="mv-hero-subtitle">
					Anchored on the Department of Education mandate, MAT-I National High School nurtures patriotic, competent, and resilient learners through inclusive, learner-centered basic education.
				</p>	
			</div>
		</div>
	</section>

	<!-- 3. DIAGONAL STAGE: VISION -->
	<div class="mv-diagonal-stage">
		<div class="mv-diagonal-navy-bg" aria-hidden="true"></div>
		<div class="mv-diagonal-orange-seam" aria-hidden="true"></div>

		<!-- SECTION: VISION -->
		<section id="vision" class="mv-vision-section">
			<div class="container">
				<div class="mv-diagonal-grid">

					<!-- Left (on Navy): School Seal -->
					<div class="mv-diagonal-left">
						<div class="principal-avatar-wrap">
							<div class="principal-badge-seal">
								<img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/Mat-i-logo.png' ); ?>" alt="Mat-I NHS Official Seal">
							</div>
							<div class="principal-division-title">Department of Education &middot; Division of Misamis Oriental</div>
						</div>
					</div>

					<!-- Right (on Soft Slate): Vision Statement & Pillars -->
					<div class="mv-diagonal-right">
						<span class="mv-eyebrow-light">THE DEPED VISION</span>
						<h2 class="section-title-navy mv-section-heading">Our Vision</h2>

						<div class="mv-vision-quote-card">
							<p class="mv-vision-quote-text">
								“We dream of Filipinos who passionately love their country and whose values and competencies enable them to realize their full potential and contribute meaningfully to building the nation.
								<br><br>
								As a learner-centered public institution, the Department of Education continuously improves itself to better serve its stakeholders.”
							</p>
						</div>

						<div class="mv-vision-pillars-grid">
							<div class="mv-vision-pillar-box">
								<div class="mv-vision-pillar-title">Nation-Building</div>
								<p class="mv-vision-pillar-desc">Empowering learners to become patriotic, active, and socially responsible citizens.</p>
							</div>

							<div class="mv-vision-pillar-box">
								<div class="mv-vision-pillar-title">Full Potential</div>
								<p class="mv-vision-pillar-desc">Cultivating academic excellence, moral character, and lifelong learning capabilities.</p>
							</div>

							<div class="mv-vision-pillar-box">
								<div class="mv-vision-pillar-title">Continuous Growth</div>
								<p class="mv-vision-pillar-desc">Driving innovation in learner-centered pedagogy, faculty mentorship, and school governance.</p>
							</div>
						</div>
					</div>

				</div>
			</div>
		</section>
	</div>

	<!-- 4. SECTION: MISSION (FULL-WIDTH) -->
	<section id="mission" class="mv-mission-section">
		<div class="container">
			<div class="mv-mission-layout">
				<div class="mv-mission-header">
					<span class="mv-eyebrow-light">WHAT DRIVES US</span>
					<h2 class="section-title-navy mv-mission-heading">The DepEd Mission</h2>
					<div class="mv-mission-rule" aria-hidden="true"></div>
					<p class="mv-mission-intro">
						To protect and promote the right of every Filipino to quality, equitable, culture-based, and complete basic education. MAT-I NHS fosters an inclusive educational ecosystem where:
					</p>
				</div>

				<div class="mv-mission-charter-grid">

					<article class="mv-mission-pillar">
						<div class="mv-mission-pillar-top">
							<span class="mv-mission-index">01</span>
							<span class="mv-mission-kicker">Learner Centered</span>
						</div>
						<h3 class="mv-mission-card-title">Students</h3>
						<p class="mv-mission-card-desc">
							Engage in a child-friendly, gender-sensitive, safe, and motivating learning environment that fosters academic growth and personal well-being.
						</p>
					</article>

					<article class="mv-mission-pillar">
						<div class="mv-mission-pillar-top">
							<span class="mv-mission-index">02</span>
							<span class="mv-mission-kicker">Instructional Leadership</span>
						</div>
						<h3 class="mv-mission-card-title">Teachers</h3>
						<p class="mv-mission-card-desc">
							Empower learning experiences and continuously mentor students to unlock their highest intellectual and creative potential.
						</p>
					</article>

					<article class="mv-mission-pillar">
						<div class="mv-mission-pillar-top">
							<span class="mv-mission-index">03</span>
							<span class="mv-mission-kicker">Institutional Stewardship</span>
						</div>
						<h3 class="mv-mission-card-title">Administrators &amp; Staff</h3>
						<p class="mv-mission-card-desc">
							Serve as dedicated stewards of the institution, ensuring an enabling, efficient, and supportive infrastructure for educational excellence.
						</p>
					</article>

					<article class="mv-mission-pillar">
						<div class="mv-mission-pillar-top">
							<span class="mv-mission-index">04</span>
							<span class="mv-mission-kicker">Community Stakeholders</span>
						</div>
						<h3 class="mv-mission-card-title">Family &amp; Community</h3>
						<p class="mv-mission-card-desc">
							Actively collaborate as trusted partners, sharing joint responsibility in developing resilient, lifelong learners and responsible citizens.
						</p>
					</article>

				</div>
			</div>
		</div>
	</section>

</main>

<?php
get_footer();
