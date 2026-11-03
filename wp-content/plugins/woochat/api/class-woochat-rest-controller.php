<?php
/**
 * Main REST API controller.
 *
 * @package WooCHAT
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Main REST API controller.
 *
 * Registers all WooCHAT REST API routes.
 *
 * @package WooCHAT
 */
class WooCHAT_REST_Controller {

	/**
	 * Run the REST controller.
	 */
	public function run() {
		add_action( 'rest_api_init', array( $this, 'register_routes' ) );
		add_filter( 'rest_pre_dispatch', array( $this, 'normalize_session_token' ), 10, 3 );
		add_filter( 'rest_post_dispatch', array( $this, 'no_store_headers' ), 10, 3 );
	}

	/**
	 * Normalize the session_token parameter.
	 *
	 * Precedence: explicit `session_token` param, `X-Woochat-Session` header,
	 * then the httpOnly guest cookie (so a reloaded page that only has the
	 * cookie keeps its session). Only 64-hex tokens are accepted.
	 *
	 * @param mixed           $result  The current pre-dispatch result.
	 * @param WP_REST_Server  $server  The REST server instance.
	 * @param WP_REST_Request $request The current request.
	 * @return mixed The unchanged result.
	 */
	public function normalize_session_token( $result, $server, $request ) {
		if ( 0 !== strpos( $request->get_route(), '/woochat/v1/' ) ) {
			return $result;
		}

		$token = (string) $request->get_param( 'session_token' );
		if ( '' === $token ) {
			$token = (string) $request->get_header( 'x-woochat-session' );
		}
		if ( '' === $token ) {
			$token = woochat_get_cookie_token();
		}

		$token = sanitize_text_field( $token );
		$request->set_param( 'session_token', preg_match( '/^[a-f0-9]{64}$/', $token ) ? $token : '' );

		return $result;
	}

	/**
	 * Chat payloads are private and change constantly: never cache them.
	 *
	 * @param WP_REST_Response $response Response.
	 * @param WP_REST_Server   $server   Server.
	 * @param WP_REST_Request  $request  Request.
	 * @return WP_REST_Response
	 */
	public function no_store_headers( $response, $server, $request ) {
		if ( $response instanceof WP_REST_Response && 0 === strpos( $request->get_route(), '/woochat/v1/' ) ) {
			$response->header( 'Cache-Control', 'no-store, private' );
		}
		return $response;
	}

	/**
	 * Register REST API routes.
	 */
	public function register_routes() {
		register_rest_route(
			'woochat/v1',
			'/',
			array(
				'methods'             => 'GET',
				'callback'            => array( $this, 'get_namespace_info' ),
				'permission_callback' => '__return_true',
			)
		);

		$sessions = new WooCHAT_REST_Sessions();
		$sessions->run();

		$messages = new WooCHAT_REST_Messages();
		$messages->run();

		$agents = new WooCHAT_REST_Agents();
		$agents->run();

		$typing = new WooCHAT_REST_Typing();
		$typing->run();

		$push = new WooCHAT_REST_Push();
		$push->run();
	}

	/**
	 * Get namespace info.
	 *
	 * @param WP_REST_Request $request The request object.
	 * @return WP_REST_Response The namespace info response.
	 */
	public function get_namespace_info( $request ) {
		return new WP_REST_Response(
			array(
				'namespace'   => 'woochat/v1',
				'version'     => 1,
				'description' => __( 'WooCHAT Live Support API', 'woochat' ),
				'routes'      => array(),
				'route'       => $request->get_route(),
			),
			200
		);
	}
}
