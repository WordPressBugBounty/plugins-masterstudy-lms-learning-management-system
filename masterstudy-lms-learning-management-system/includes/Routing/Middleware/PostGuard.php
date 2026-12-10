<?php

namespace MasterStudy\Lms\Routing\Middleware;

use MasterStudy\Lms\Http\WpResponseFactory;
use MasterStudy\Lms\Routing\MiddlewareInterface;

/**
 * Checks if user can access to the post
 */
final class PostGuard implements MiddlewareInterface {
	public function process( $request, callable $next ) {
		if ( current_user_can( 'administrator' ) ) {
			return $next( $request );
		}

		$access = new CoInstructor();
		foreach ( $this->get_post_ids( $request ) as $post_id ) {
			$post = $post_id > 0 ? get_post( $post_id ) : null;
			if ( ! $post ) {
				return WpResponseFactory::not_found();
			}
			if ( ! $access->passes( $post ) ) {
				return WpResponseFactory::forbidden();
			}
		}

		return $next( $request );
	}

	/**
	 * @param \WP_REST_Request $request
	 */
	private function get_post_ids( $request ): array {
		$url_params = $request->get_url_params();

		$params = array( 'course_id', 'lesson_id', 'quiz_id', 'question_id', 'assignment_id' );
		$ids    = array();

		foreach ( $params as $param_name ) {
			if ( array_key_exists( $param_name, $url_params ) ) {
				$ids[] = (int) $url_params[ $param_name ];
			}
		}

		return $ids;
	}
}
