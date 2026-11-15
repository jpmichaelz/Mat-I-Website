<?php
/**
 * Template Name: Admissions & Enrollment
 *
 * Dedicated page for MAT-I National High School admissions, DepEd BEEF
 * requirements, and the 4-step enrollment pathway.
 *
 * @package Mat-I
 */

get_header();

$mat_i_adm_data = get_option( 'mat_i_admissions_settings', array() );
$adm_badge      = ! empty( $mat_i_adm_data['badge'] ) ? $mat_i_adm_data['badge'] : 'OFFICIAL ADMISSIONS';
$adm_title      = ! empty( $mat_i_adm_data['title'] ) ? $mat_i_adm_data['title'] : 'Enroll at MAT-I National High School';
$adm_desc       = ! empty( $mat_i_adm_data['description'] ) ? $mat_i_adm_data['description'] : 'Join a nurturing public academic community committed to character formation, scholastic competence, and leadership development.';
$adm_img        = ! empty( $mat_i_adm_data['image_url'] ) ? $mat_i_adm_data['image_url'] : get_template_directory_uri() . '/assets/images/hero.jpg';
$adm_steps      = ! empty( $mat_i_adm_data['steps'] ) && is_array( $mat_i_adm_data['steps'] ) ? $mat_i_adm_data['steps'] : array(
	array(
		'num'   => '1',
		'title' => 'Submit BEEF Form',
		'desc'  => 'Accomplish the official DepEd Basic Education Enrollment Form online or at the Registrar\'s Office.',
	),
	array(
		'num'   => '2',
		'title' => 'Document Verification',
		'desc'  => 'Present PSA Birth Certificate and SF9 / Form 138 for Learner Information System (LIS) LRN validation.',
	),
	array(
		'num'   => '3',
		'title' => 'Strand Assessment',
		'desc'  => 'Incoming Senior High School applicants undergo career profiling and strand interview (STEM, HUMSS, ABM, TVL).',
	),
	array(
		'num'   => '4',
		'title' => 'Section Assignment',
		'desc'  => 'Receive your official Certificate of Enrollment, class section assignment, and schedule.',
	),
);

$mat_i_global  = get_option( 'mat_i_global_settings', array() );
$adm_phone     = ! empty( $mat_i_global['phone'] ) ? $mat_i_global['phone'] : '09606255099';
$adm_email     = ! empty( $mat_i_global['email'] ) ? $mat_i_global['email'] : 'mat-i.nhs@deped.gov.ph';
$adm_hours     = ! empty( $mat_i_global['office_hours'] ) ? $mat_i_global['office_hours'] : 'Mon–Fri: 8:00 AM – 5:00 PM';
$adm_address   = ! empty( $mat_i_global['campus_address'] ) ? $mat_i_global['campus_address'] : 'Mat-I, Claveria, Misamis Oriental, 9004 Philippines';

$beef_checklist = array(
	array(
		'title' => 'PSA Authenticated Birth Certificate',
		'note'  => 'Original copy for verification plus 2 clear photocopies.',
	),
	array(
		'title' => 'SF9 / Form 138 (Final Report Card)',
		'note'  => 'Must show Learner Reference Number (LRN) and eligibility for next grade level.',
	),
	array(
		'title' => 'Certificate of Good Moral Character',
		'note'  => 'Issued and signed by the previous school principal or guidance designate.',
	),
	array(
		'title' => '2 pcs 2x2 Recent ID Pictures',
		'note'  => 'White background with learner nametag.',
	),
	array(
		'title' => 'Duly Accomplished DepEd BEEF Registration Form',
		'note'  => 'Basic Education Enrollment Form available at the Registrar\'s Office.',
	),
);
?>

<main id="primary" class="site-main admissions-page-main">

	<!-- 1. HERO BANNER -->
	<section class="admissions-hero-section">
		<div class="admissions-hero-grid-pattern"></div>

		<div class="container admissions-hero-inner">
			<nav aria-label="Breadcrumb" class="admissions-breadcrumbs">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a>
				<span aria-hidden="true">/</span>
				<span class="active-crumb">Admissions</span>
			</nav>

			<div class="admissions-hero-top-row">
				<span class="admissions-badge-pill">
					<span class="admissions-badge-dot" aria-hidden="true"></span>
					<span id="admissionsBadge"><?php echo esc_html( $adm_badge ); ?></span>
				</span>

				<?php if ( current_user_can( 'edit_theme_options' ) ) : ?>
					<button type="button" class="btn-fast-edit-section" data-section="admissions" title="Edit Admissions & Pathway" style="background: rgba(255,133,26,0.92); border: none; color: #FFFFFF; font-size: 11px; font-weight: 700; padding: 4px 10px; border-radius: 9999px; cursor: pointer; display: inline-flex; align-items: center; gap: 4px;">
						<svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path></svg>
						<span>Edit Admissions</span>
					</button>
				<?php endif; ?>
			</div>

			<h1 class="admissions-hero-title" id="admissionsTitle"><?php echo esc_html( $adm_title ); ?></h1>
			<p class="admissions-hero-lead" id="admissionsDesc"><?php echo esc_html( $adm_desc ); ?></p>

			<div class="admissions-hero-actions">
				<a href="#enrollment-steps" class="btn-adm-primary">
					<span>4-Step Enrollment Pathway</span>
					<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
				</a>
				<a href="#document-checklist" class="btn-adm-secondary">
					<span>Document Checklist</span>
				</a>
				<button type="button" onclick="window.print()" class="btn-adm-secondary">
					<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><polyline points="6 9 6 2 18 2 18 9"/><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><rect x="6" y="14" width="12" height="8"/></svg>
					<span>Print Checklist</span>
				</button>
			</div>
		</div>
	</section>

	<!-- 2. MAIN CONTENT -->
	<div class="admissions-body-wrapper">
		<div class="container">

			<!-- Overview Split Card -->
			<section class="admissions-section-block" aria-label="Enrollment Overview">
				<div class="admissions-overview-card">
					<div class="admissions-visual-panel" id="enrollmentBgImg" style="background-image: url('<?php echo esc_url( $adm_img ); ?>');">
						<div class="admissions-visual-overlay" aria-hidden="true"></div>
						<div class="admissions-visual-caption">
							<div class="admissions-pulse-row">
								<span class="admissions-badge-dot" aria-hidden="true"></span>
								<span>DepEd Public Secondary School</span>
							</div>
							<div class="admissions-pulse-sub">Free Basic Education · Strict No Collection Policy</div>
						</div>
					</div>

					<div class="admissions-overview-content">
						<div>
							<span class="admissions-eyebrow">DepEd Citizen's Charter</span>
							<h2 class="admissions-h2" style="margin-bottom: 0.4rem;">Transparent &amp; Accessible Enrollment</h2>
							<p class="admissions-sub">
								Mat-I National High School welcomes incoming Grade 7 learners, Senior High School applicants, transferees, and returning learners under Department of Education enrollment guidelines.
							</p>
						</div>

						<div class="admissions-meta-grid">
							<div class="admissions-meta-box">
								<div class="admissions-meta-label">Programs Covered</div>
								<div class="admissions-meta-val">Junior High (Gr. 7–10) &amp; Senior High (Gr. 11–12)</div>
							</div>
							<div class="admissions-meta-box">
								<div class="admissions-meta-label">Enrollment Fees</div>
								<div class="admissions-meta-val is-free">No Fees (Free Public Education)</div>
							</div>
							<div class="admissions-meta-box">
								<div class="admissions-meta-label">Processing Time</div>
								<div class="admissions-meta-val">15 – 60 Minutes (Registrar &amp; Guidance)</div>
							</div>
							<div class="admissions-meta-box">
								<div class="admissions-meta-label">Official Form</div>
								<div class="admissions-meta-val">DepEd BEEF (Basic Education Enrollment Form)</div>
							</div>
						</div>
					</div>
				</div>
			</section>

			<!-- 4-Step Enrollment Pathway -->
			<section id="enrollment-steps" class="admissions-section-block" aria-labelledby="pathway-heading">
				<div class="admissions-section-head">
					<span class="admissions-eyebrow">Step-by-Step Guide</span>
					<h2 id="pathway-heading" class="admissions-h2">4-Step Enrollment Pathway</h2>
					<p class="admissions-sub">Follow these four steps at the school campus to complete learner registration and LIS validation.</p>
				</div>

				<div class="enroll-steps-grid" id="admissionsStepsGrid">
					<?php foreach ( $adm_steps as $step_idx => $step ) :
						$step_num = ! empty( $step['num'] ) ? $step['num'] : ( $step_idx + 1 );
					?>
						<article class="enroll-step-item">
							<div class="enroll-step-header">
								<span class="enroll-step-num"><?php echo esc_html( $step_num ); ?></span>
								<span class="enroll-step-tag">Step <?php echo esc_html( $step_num ); ?></span>
							</div>
							<h3 class="enroll-step-title"><?php echo esc_html( $step['title'] ?? '' ); ?></h3>
							<p class="enroll-step-desc"><?php echo esc_html( $step['desc'] ?? '' ); ?></p>
							<?php if ( '3' === (string) $step_num ) : ?>
								<a href="<?php echo esc_url( home_url( '/#programs' ) ); ?>" class="enroll-step-link">
									<span>Explore SHS Strands</span>
									<span aria-hidden="true">&rarr;</span>
								</a>
							<?php endif; ?>
						</article>
					<?php endforeach; ?>
				</div>
			</section>

			<!-- BEEF Document Checklist & Applicant Categories -->
			<section id="document-checklist" class="admissions-section-block" aria-labelledby="checklist-heading">
				<div class="admissions-section-head">
					<span class="admissions-eyebrow">Requirements</span>
					<h2 id="checklist-heading" class="admissions-h2">Basic Education Enrollment Form (BEEF) &amp; Checklist</h2>
					<p class="admissions-sub">Prepare the following documentary requirements before visiting the Registrar's Office.</p>
				</div>

				<div class="admissions-checklist-layout">
					<div class="admissions-card">
						<div class="admissions-card-header">
							<div>
								<span class="admissions-card-badge">DepEd Official Checklist</span>
								<h3 class="admissions-card-title">Required Documents (Incoming Grade 7 &amp; SHS)</h3>
							</div>
						</div>

						<ul class="admissions-req-list">
							<?php foreach ( $beef_checklist as $req ) : ?>
								<li class="admissions-req-item">
									<span class="admissions-req-icon" aria-hidden="true">
										<svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><polyline points="20 6 9 17 4 12"/></svg>
									</span>
									<div>
										<div class="admissions-req-title"><?php echo esc_html( $req['title'] ); ?></div>
										<div class="admissions-req-note"><?php echo esc_html( $req['note'] ); ?></div>
									</div>
								</li>
							<?php endforeach; ?>
						</ul>
					</div>

					<div class="admissions-track-stack">
						<div class="admissions-track-card">
							<h3 class="admissions-track-title">Incoming Grade 7 Learners</h3>
							<p class="admissions-track-desc">Present Elementary SF9 (Grade 6 Report Card), PSA Birth Certificate, Certificate of Good Moral Character, and accomplished BEEF.</p>
						</div>

						<div class="admissions-track-card is-shs">
							<h3 class="admissions-track-title">Senior High School (Grades 11–12)</h3>
							<p class="admissions-track-desc">Bring Grade 10 SF9 / Junior High Completion Certificate, PSA Birth Certificate, and attend Guidance strand profiling (STEM, HUMSS, ABM, or TVL).</p>
						</div>

						<div class="admissions-track-card is-transferee">
							<h3 class="admissions-track-title">Transferees &amp; Balik-Aral Learners</h3>
							<p class="admissions-track-desc">Submit latest SF9 / Report Card, PSA Birth Certificate, Good Moral Certificate, and coordinate with the Registrar for SF10 (Form 137) school-to-school transfer and LIS verification.</p>
						</div>
					</div>
				</div>
			</section>

			<!-- Registrar Contact & Quick Links -->
			<section class="admissions-section-block" aria-label="Registrar Assistance">
				<div class="admissions-registrar-card">
					<div class="admissions-registrar-info">
						<h2 class="admissions-registrar-title">Need Enrollment Assistance?</h2>
						<p style="margin: 0; font-size: 14px; color: rgba(255, 255, 255, 0.86); line-height: 1.6;">
							Visit or contact the MAT-I National High School Registrar and Guidance Office during regular office hours.
						</p>
						<div class="admissions-registrar-meta">
							<span><strong>Campus:</strong> <?php echo esc_html( $adm_address ); ?></span>
							<span><strong>Hours:</strong> <?php echo esc_html( $adm_hours ); ?></span>
							<span><strong>Phone:</strong> <a href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', $adm_phone ) ); ?>"><?php echo esc_html( $adm_phone ); ?></a></span>
							<span><strong>Email:</strong> <a href="mailto:<?php echo esc_attr( $adm_email ); ?>"><?php echo esc_html( $adm_email ); ?></a></span>
						</div>
					</div>

					<div class="admissions-registrar-actions">
						<a href="<?php echo esc_url( home_url( '/services/' ) ); ?>" class="adm-outline-link">
							<span>View Citizen's Charter</span>
							<span aria-hidden="true">&rarr;</span>
						</a>
						<a href="<?php echo esc_url( home_url( '/news/?category=admissions' ) ); ?>" class="btn-adm-secondary">
							<span>Admissions Bulletins</span>
						</a>
					</div>
				</div>
			</section>

		</div>
	</div>

</main>

<?php
get_footer();
