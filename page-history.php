<?php
/**
 * Template Name: School History & Heritage
 *
 * @package Mat-I
 */

get_header();

$milestones = array(
	array(
		'id'      => 'milestone-1980',
		'year'    => '1980',
		'title'   => 'The Founding Era',
		'summary' => 'Founded as a community barangay high school to provide secondary education access to youth in Barangay Mat-i and neighboring localities, eliminating the need for perilous daily travel.',
	),
	array(
		'id'      => 'milestone-1992',
		'year'    => '1992',
		'title'   => 'Official Nationalization',
		'summary' => 'Formally integrated and nationalized under the Department of Education, Culture and Sports (now DepEd). The school received permanent plantilla teacher items and standardized academic funding.',
	),
	array(
		'id'      => 'milestone-2005',
		'year'    => '2005',
		'title'   => 'Campus Infrastructure Expansion',
		'summary' => 'Construction of multi-story standard concrete school buildings, dedicated science laboratories, and an administrative complex to accommodate rapid enrollment growth.',
	),
	array(
		'id'      => 'milestone-2016',
		'year'    => '2016',
		'title'   => 'Senior High School Implementation',
		'summary' => 'Successfully launched the K-to-12 Senior High School Program offering full Academic Strands (STEM, HUMSS, ABM) and Technical-Vocational-Livelihood (TVL) specializations with dedicated workshop facilities.',
	),
	array(
		'id'      => 'milestone-present',
		'year'    => 'Present',
		'title'   => 'Digital Transformation & Excellence',
		'summary' => 'Mat-I NHS now serves over a thousand learners with modern ICT laboratories, research programs, competitive science fair honors, and consistent performance in national achievement assessments.',
	),
);
?>

<main id="primary" class="site-main history-page-main">

	<!-- 1. HERO BANNER -->
	<section class="history-hero-section">
		<div class="history-hero-grid-pattern"></div>

		<div class="container history-hero-inner">
			<nav aria-label="Breadcrumb" class="history-breadcrumbs">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a>
				<span class="separator" aria-hidden="true">/</span>
				<a href="<?php echo esc_url( home_url( '/#about' ) ); ?>">About Us</a>
				<span class="separator" aria-hidden="true">/</span>
				<span class="active-crumb">History &amp; Heritage</span>
			</nav>

			<div class="history-hero-copy">
				<h1 class="history-hero-title">
					The History &amp; Heritage of <br><span class="text-gradient-emerald">Mat-I National High School</span>
				</h1>
				<p class="history-hero-lead">
					Four decades of community vision, resilience, and public secondary education in Claveria, Misamis Oriental.
				</p>
			</div>
		</div>
	</section>

	<!-- 2. MAIN CONTENT -->
	<div class="history-page-wrapper">
		<div class="container">

			<!-- Flat Editorial Narrative -->
			<section class="history-narrative-card" aria-labelledby="history-narrative-heading">
				<h2 id="history-narrative-heading" class="history-narrative-title">
					A Legacy Built on Community, Resilience, and Service
				</h2>
				<p class="history-narrative-text">
					Mat-I National High School was established in 1980 through the collaborative vision of local community leaders, pioneering educators, and dedicated parents who recognized the pressing need for accessible secondary education in the rural barangays of Claveria, Misamis Oriental.
				</p>

				<blockquote class="history-quote-box">
					&ldquo;Education is the greatest equalizer. What began as makeshift classrooms and a handful of passionate volunteer educators has blossomed into a comprehensive national secondary school molding generations of scholars and community leaders.&rdquo;
				</blockquote>

				<p class="history-narrative-text">
					Throughout its decades of service under the Department of Education (DepEd), the school has consistently expanded its curriculum, improved state-of-the-art facilities, and championed holistic learner development across academic, athletic, and vocational disciplines.
				</p>
			</section>

			<!-- Chronological Alternating Milestones (Unboxed Flat Typography) -->
			<section class="history-milestones-section" aria-labelledby="history-milestones-heading">
				<div class="timeline-section-header">
					<h2 id="history-milestones-heading" class="timeline-title">Key Milestones (1980 &ndash; Present)</h2>
				</div>

				<nav class="timeline-year-nav" aria-label="Jump to milestone">
					<?php foreach ( $milestones as $idx => $item ) : ?>
						<button
							type="button"
							class="timeline-year-btn<?php echo 0 === $idx ? ' is-active' : ''; ?>"
							data-target="<?php echo esc_attr( $item['id'] ); ?>"
							<?php echo 0 === $idx ? 'aria-current="true"' : ''; ?>
						>
							<?php echo esc_html( $item['year'] ); ?>
						</button>
					<?php endforeach; ?>
				</nav>

				<div class="timeline-container" id="historyTimeline">
					<div class="timeline-progress-track" aria-hidden="true">
						<div class="timeline-progress-fill" id="timelineProgressFill"></div>
					</div>

					<ol class="timeline-list">
						<?php foreach ( $milestones as $idx => $item ) : ?>
							<li
								id="<?php echo esc_attr( $item['id'] ); ?>"
								class="timeline-node-item<?php echo 0 === $idx ? ' is-active is-passed is-revealed' : ''; ?>"
								data-year="<?php echo esc_attr( $item['year'] ); ?>"
							>
								<div class="timeline-node-sticky">
									<span class="timeline-marker-pin" aria-hidden="true"></span>
									<article class="timeline-entry-content">
										<div class="timeline-year-col">
											<time class="timeline-year"><?php echo esc_html( $item['year'] ); ?></time>
										</div>
										<h3 class="timeline-card-heading"><?php echo esc_html( $item['title'] ); ?></h3>
										<p class="timeline-card-text"><?php echo esc_html( $item['summary'] ); ?></p>
									</article>
								</div>
							</li>
						<?php endforeach; ?>
					</ol>
				</div>
			</section>

			<!-- Bottom Navigation -->
			<nav class="history-bottom-nav" aria-label="Related institutional pages">
				<a href="<?php echo esc_url( home_url( '/mission-vision/' ) ); ?>" class="btn-org-primary">
					<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><circle cx="12" cy="12" r="10"/><circle cx="12" cy="12" r="6"/><circle cx="12" cy="12" r="2"/></svg>
					<span>Vision &amp; Mission</span>
					<span aria-hidden="true">&rarr;</span>
				</a>
				<a href="<?php echo esc_url( home_url( '/school-logo/' ) ); ?>" class="history-bottom-link">
					<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
					<span>School Logo &amp; Seal</span>
				</a>
				<a href="<?php echo esc_url( home_url( '/organigram/' ) ); ?>" class="history-bottom-link">
					<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
					<span>Faculty &amp; Organigram</span>
				</a>
			</nav>

		</div>
	</div>

</main>

<?php
get_footer( null, array( 'show_footer' => false ) );
