<?php

namespace MasterStudy\Lms\Http\Controllers\Media;

use MasterStudy\Lms\Plugin\Media;
use MasterStudy\Lms\Validation\Validator;
use WP_REST_Request;

class UploadController {
	public static function can_upload( WP_REST_Request $request ): bool {
		if ( ! is_user_logged_in() || isset( $request['id'] ) || isset( $request['author'] ) || isset( $request['post'] ) ) {
			return false;
		}
		if ( current_user_can( 'upload_files' ) ) {
			return true;
		}

		$course_id     = $request->get_param( 'course_id' );
		$assignment_id = $request->get_param( 'assignment_id' );
		if ( ! rest_sanitize_boolean( $request->get_param( 'assignment' ) ) || ! is_numeric( $course_id ) || ! is_numeric( $assignment_id ) ) {
			return false;
		}

		return 'stm-courses' === get_post_type( (int) $course_id )
			&& 'publish' === get_post_status( (int) $course_id )
			&& 'stm-assignments' === get_post_type( (int) $assignment_id )
			&& 'publish' === get_post_status( (int) $assignment_id )
			&& ( new \MasterStudy\Lms\Repositories\CurriculumMaterialRepository() )->find_by_course_lesson( (int) $course_id, (int) $assignment_id )
			&& \STM_LMS_Course::get_user_course( get_current_user_id(), (int) $course_id )
			&& \STM_LMS_User::has_course_access( (int) $course_id, (int) $assignment_id, false );
	}

	public function __invoke( WP_REST_Request $request ) {
		if ( ! self::can_upload( $request ) ) {
			return new \WP_REST_Response(
				array(
					'error_code' => 'media_upload_access_error',
					'message'    => esc_html__( 'You do not have permission to upload media files.', 'masterstudy-lms-learning-management-system' ),
				),
				403
			);
		}

		$extensions = implode( ';', array_keys( apply_filters( 'upload_mimes', Media::MIMES ) ) );
		$validator  = new Validator(
			$request->get_file_params(),
			array(
				'file' => 'required|extension,' . str_replace( '|', ';', $extensions ),
			)
		);

		if ( $validator->fails() ) {
			return new \WP_REST_Response(
				array(
					'error_code' => 'media_upload_validation_error',
					'errors'     => $validator->get_errors_array(),
				),
				422
			);
		}

		return ( new \WP_REST_Attachments_Controller( 'attachment' ) )->create_item( $request );
	}
}
