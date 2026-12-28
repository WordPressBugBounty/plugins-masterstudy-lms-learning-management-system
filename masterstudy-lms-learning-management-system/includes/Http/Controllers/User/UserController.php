<?php

namespace MasterStudy\Lms\Http\Controllers\User;

use WP_REST_Request;

class UserController extends \WP_REST_Users_Controller {
	public function search( WP_REST_Request $request ) {
		$wp_request = $this->prepare_wp_request( $request );
		$permission = $this->get_items_permissions_check( $wp_request );

		if ( is_wp_error( $permission ) || true !== $permission ) {
			return $permission;
		}

		$roles = array( 'stm_lms_instructor' );
		// The Featured Teacher editor also offers administrators to authorized editors.
		if ( 'edit' === $wp_request['context'] && 'stm_lms_instructor,administrator' === $request['roles'] ) {
			$roles[] = 'administrator';
		}
		$wp_request->set_param( 'roles', $roles );
		return $this->get_items( $wp_request );
	}

	/**
	 * Prepare a WP_REST_Request with collection params.
	 */
	private function prepare_wp_request( WP_REST_Request $request ) {
		$params      = $this->get_collection_params();
		$new_request = new WP_REST_Request();

		foreach ( $params as $key => $value ) {
			if ( isset( $value['default'] ) ) {
				$new_request->set_param( $key, $value['default'] );
			}
		}

		if ( 'edit' === $request['context'] && current_user_can( 'list_users' ) ) {
			$new_request->set_param( 'context', 'edit' );
		}
		$new_request->set_route( $request->get_route() );
		$new_request->set_param( 'page', max( 1, (int) ( $request['page'] ?? 1 ) ) );
		$new_request->set_param( 'per_page', min( 100, max( 1, (int) ( $request['per_page'] ?? 10 ) ) ) );
		$new_request->set_param( 'order', 'desc' === $request['order'] ? 'desc' : 'asc' );
		if ( in_array( $request['orderby'], array( 'name', 'registered_date', 'rating', 'include', 'id' ), true ) ) {
			$new_request->set_param( 'orderby', $request['orderby'] );
		}
		if ( ! empty( $request['include'] ) ) {
			$new_request->set_param( 'include', wp_parse_id_list( $request['include'] ) );
		}

		return $new_request;
	}
}
