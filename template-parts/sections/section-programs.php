<?php
/**
 * Section 4: Academic Programs & Curriculum Offerings
 *
 * @package Mat-I
 */
?>

<section id="programs" class="programs-section-architectural">
	<div class="programs-fw-header">
		<div>
			<span class="programs-fw-eyebrow">CURRICULUM OFFERINGS</span>
			<h2 class="programs-fw-heading">Academic Programs (Grades 7–12)</h2>
			<p class="programs-fw-desc">Comprehensive Junior High foundations and Senior High School specialized tracks.</p>
		</div>
	</div>

	<!-- Full-Width 2-Column Architectural Contiguous Grid (Edge-to-Edge) -->
	<div class="programs-grid">
		<!-- Offering 1: Academic Track -->
		<div class="program-card-item" data-strand="academic" role="button" tabindex="0">
			<div class="program-col-accent-bar" aria-hidden="true"></div>
			<div class="program-img-wrap">
				<img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/gallery/901975661_3105931979749970_3481659663469201980_n-academics.jpg' ); ?>" alt="Academic Track Senior High School" width="2048" height="1536" style="object-position: center 60%;" loading="lazy">
				<div class="program-img-overlay"></div>
			</div>
			<div class="program-card-body">
				<h3 class="program-title">Academic</h3>
				<p class="program-desc">Comprehensive university preparation cultivating critical thinking, scientific inquiry, communication mastery, and foundational research for higher education and professional degree programs.</p>
				<div class="program-card-footer">
					<button class="strand-details-btn" data-strand="academic" type="button">
						<span>Curriculum</span>
						<span aria-hidden="true">&rarr;</span>
					</button>
				</div>
			</div>
		</div>

		<!-- Offering 2: Tech-Pro Track -->
		<div class="program-card-item" data-strand="techpro" role="button" tabindex="0">
			<div class="program-col-accent-bar" aria-hidden="true"></div>
			<div class="program-img-wrap">
				<img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/gallery/903375128_1445388764474387_6893110152874228984_n-techpro.jpg' ); ?>" alt="Tech-Pro Track Technical Workshop" width="1536" height="2048" style="object-position: center 38%;" loading="lazy">
				<div class="program-img-overlay"></div>
			</div>
			<div class="program-card-body">
				<h3 class="program-title">Tech-Pro</h3>
				<p class="program-desc">Technical-Vocational-Livelihood & Professional specialization delivering hands-on competency training, workshop mastery, and TESDA National Certificate (NC II/III) qualifications for immediate career readiness.</p>
				<div class="program-card-footer">
					<button class="strand-details-btn" data-strand="techpro" type="button">
						<span>Curriculum</span>
						<span aria-hidden="true">&rarr;</span>
					</button>
				</div>
			</div>
		</div>
	</div>
</section>

