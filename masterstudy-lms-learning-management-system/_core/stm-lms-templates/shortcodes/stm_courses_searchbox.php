<?php
stm_lms_module_styles( 'searchbox', $style );
if ( empty( $css_class ) ) {
	$css_class = '';
}
?>
<div class="stm_searchbox <?php echo esc_attr( $css_class . ' ' . $style ); ?>">

	<?php

	if ( class_exists( 'STM_LMS_Course' ) ) :
		wp_enqueue_script( 'vue-resource.js' );
		stm_lms_module_styles( 'vue-autocomplete', 'vue2-autocomplete' );
		wp_enqueue_script( 'vue2-autocomplete' );
		stm_lms_module_scripts( 'courses_search', 'courses_search' );
		$id     = wp_unique_id( 'stm_lms_courses_search_' );
		$config = array(
			'id'          => $id,
			'search'      => sanitize_text_field( wp_unslash( $_GET['search'] ?? '' ) ),
			'url'         => STM_LMS_Course::courses_page_url(),
			'endpoint'    => rest_url( 'stm-lms/v1/courses', 'json' ),
			'placeholder' => __( 'Search courses...', 'masterstudy-lms-learning-management-system' ),
			'button'      => 'style_1' === $style ? '' : __( 'Find Course', 'masterstudy-lms-learning-management-system' ),
		);
		wp_add_inline_script(
			'stm-courses_search',
			'window.stmCourseSearch = window.stmCourseSearch || []; window.stmCourseSearch.push(' . wp_json_encode( $config, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT ) . ');',
			'before'
		);
		?>
		<div id="<?php echo esc_attr( $id ); ?>"></div>
	<?php endif; ?>
</div>
