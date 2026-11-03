<?php
/**
 * Message model.
 *
 * @package WooCHAT
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Message model.
 *
 * Handles message creation, retrieval, and file handling.
 *
 * @package WooCHAT
 */
class WooCHAT_Message {

	/**
	 * Message types each sender may create.
	 *
	 * @var array
	 */
	private static $types_by_sender = array(
		'customer' => array( 'text', 'file', 'image' ),
		'agent'    => array( 'text', 'file', 'image', 'internal_note', 'order_card' ),
		'system'   => array( 'system_event' ),
		'ai'       => array( 'text' ),
	);

	/**
	 * Metadata keys a customer may attach to a message (page context only).
	 *
	 * @var array
	 */
	private static $customer_metadata_keys = array( 'page_url', 'page_title', 'product_id', 'product_name' );

	/**
	 * The pipeline instance.
	 *
	 * @var WooCHAT_Pipeline
	 */
	private $pipeline;

	/**
	 * Constructor.
	 */
	public function __construct() {
		$this->pipeline = new WooCHAT_Pipeline();
	}

	/**
	 * Allowed message types for a sender type.
	 *
	 * @param string $sender_type Sender type.
	 * @return array
	 */
	public static function allowed_types( $sender_type ) {
		$types = isset( self::$types_by_sender[ $sender_type ] ) ? self::$types_by_sender[ $sender_type ] : array();
		/**
		 * Filter the message types a sender may create.
		 *
		 * @param array  $types       Allowed types.
		 * @param string $sender_type Sender type.
		 */
		return (array) apply_filters( 'woochat_allowed_message_types', $types, $sender_type );
	}

	/**
	 * Create a new message.
	 *
	 * @param int        $session_id  The session ID.
	 * @param string     $sender_type The sender type (customer, agent, system).
	 * @param int|null   $sender_id   The sender user ID.
	 * @param string     $content     The message content.
	 * @param string     $type        The message type (text, file, image, system_event).
	 * @param array|null $file        File data from upload, if any.
	 * @param array|null $metadata    Optional metadata (already whitelisted by the caller for agents;
	 *                                customers are restricted to page-context keys here).
	 * @return int|WP_Error The message ID, or WP_Error on failure.
	 */
	public function create( $session_id, $sender_type, $sender_id, $content, $type, $file = null, $metadata = null ) {
		$session = WooCHAT_DB::get_session_by_id( $session_id );

		if ( ! $session ) {
			return new WP_Error( 'woochat_session_not_found', __( 'Session not found.', 'woochat' ), array( 'status' => 404 ) );
		}

		if ( 'closed' === $session->status ) {
			return new WP_Error( 'woochat_session_closed', __( 'Session is closed.', 'woochat' ), array( 'status' => 400 ) );
		}

		if ( ! isset( self::$types_by_sender[ $sender_type ] ) ) {
			return new WP_Error( 'woochat_invalid_field', __( 'Invalid field value.', 'woochat' ), array( 'status' => 400 ) );
		}

		if ( $file ) {
			// The server decides the type from the upload, never the client.
			$type = 'file';
		}

		if ( ! in_array( $type, self::allowed_types( $sender_type ), true ) ) {
			return new WP_Error( 'woochat_invalid_field', __( 'Invalid field value.', 'woochat' ), array( 'status' => 400 ) );
		}

		if ( 'system_event' === $type ) {
			$sanitized_content = wp_kses( $content, array() );
		} else {
			$sanitized_content = sanitize_textarea_field( (string) $content );
		}

		$message_data = array(
			'session_id'  => absint( $session_id ),
			'sender_type' => sanitize_text_field( $sender_type ),
			'sender_id'   => $sender_id ? absint( $sender_id ) : null,
			'type'        => sanitize_text_field( $type ),
			'content'     => $sanitized_content,
		);

		if ( $file ) {
			$upload = $this->handle_upload( $file );
			if ( is_wp_error( $upload ) ) {
				return $upload;
			}
			$message_data['type']      = $upload['is_image'] ? 'image' : 'file';
			$message_data['file_path'] = $upload['url'];
			$message_data['file_name'] = $upload['name'];
			$message_data['file_size'] = $upload['size'];
		}

		if ( is_array( $metadata ) && ! empty( $metadata ) ) {
			if ( 'customer' === $sender_type ) {
				$metadata = array_intersect_key( $metadata, array_flip( self::$customer_metadata_keys ) );
				if ( isset( $metadata['page_url'] ) ) {
					$metadata['page_url'] = esc_url_raw( (string) $metadata['page_url'] );
				}
				if ( isset( $metadata['page_title'] ) ) {
					$metadata['page_title'] = sanitize_text_field( (string) $metadata['page_title'] );
				}
				if ( isset( $metadata['product_name'] ) ) {
					$metadata['product_name'] = sanitize_text_field( (string) $metadata['product_name'] );
				}
				if ( isset( $metadata['product_id'] ) ) {
					$metadata['product_id'] = absint( $metadata['product_id'] );
				}
			}
			if ( ! empty( $metadata ) ) {
				$message_data['metadata'] = wp_json_encode( $metadata );
			}
		}

		$result = $this->pipeline->process( $message_data );

		if ( isset( $result['message_id'] ) && $result['message_id'] > 0 ) {
			delete_transient( 'woochat_typing_' . $session_id . '_' . $sender_type );

			if ( 'waiting_for_customer' === $session->status && 'customer' === $sender_type ) {
				$status_model = new WooCHAT_Status();
				$status_model->transition( $session_id, 'open', 'customer' );
			}

			return (int) $result['message_id'];
		}

		return new WP_Error( 'woochat_message_create_failed', __( 'Failed to create message.', 'woochat' ), array( 'status' => 500 ) );
	}

	/**
	 * Validate and store an uploaded file under uploads/woochat/YYYY/MM with a random name.
	 *
	 * Files are served as plain public URLs (nginx-friendly); the random name
	 * is the access control. No .htaccess is written.
	 *
	 * @param array $file $_FILES entry.
	 * @return array|WP_Error {url, name, size, is_image}
	 */
	private function handle_upload( $file ) {
		if ( ! isset( $file['size'], $file['name'], $file['tmp_name'] ) ) {
			return new WP_Error( 'woochat_file_upload_failed', __( 'File upload failed.', 'woochat' ), array( 'status' => 500 ) );
		}

		$max_size_mb = (int) woochat_get_setting( 'features.file_max_size_mb', 2 );
		$max_size    = max( 1, $max_size_mb ) * 1024 * 1024;

		if ( (int) $file['size'] > $max_size || (int) $file['size'] <= 0 ) {
			return new WP_Error( 'woochat_file_too_large', __( 'File too large.', 'woochat' ), array( 'status' => 413 ) );
		}

		$allowed_types = array_filter( array_map( 'strtolower', array_map( 'trim', explode( ',', (string) woochat_get_setting( 'features.file_allowed_types', 'jpg,jpeg,png,gif,webp,pdf' ) ) ) ) );
		$file_ext      = strtolower( pathinfo( $file['name'], PATHINFO_EXTENSION ) );

		if ( '' === $file_ext || ! in_array( $file_ext, $allowed_types, true ) ) {
			return new WP_Error( 'woochat_file_type_forbidden', __( 'File type not allowed.', 'woochat' ), array( 'status' => 415 ) );
		}

		if ( ! function_exists( 'wp_handle_upload' ) ) {
			require_once ABSPATH . 'wp-admin/includes/file.php';
		}

		$check = wp_check_filetype_and_ext( $file['tmp_name'], $file['name'] );
		if ( empty( $check['ext'] ) || empty( $check['type'] ) || strtolower( $check['ext'] ) !== $file_ext ) {
			return new WP_Error( 'woochat_file_type_forbidden', __( 'File type not allowed.', 'woochat' ), array( 'status' => 415 ) );
		}

		$random_name = 'wc-' . wp_generate_password( 24, false, false ) . '.' . $file_ext;

		add_filter( 'upload_dir', array( __CLASS__, 'override_upload_dir' ) );
		$upload = wp_handle_upload(
			$file,
			array(
				'test_form'                => false,
				'unique_filename_callback' => function () use ( $random_name ) {
					return $random_name;
				},
			)
		);
		remove_filter( 'upload_dir', array( __CLASS__, 'override_upload_dir' ) );

		if ( ! is_array( $upload ) || isset( $upload['error'] ) || empty( $upload['url'] ) ) {
			return new WP_Error( 'woochat_file_upload_failed', __( 'File upload failed.', 'woochat' ), array( 'status' => 500 ) );
		}

		self::protect_upload_dir( dirname( $upload['file'] ) );

		return array(
			'url'      => $upload['url'],
			'name'     => sanitize_file_name( $file['name'] ),
			'size'     => absint( $file['size'] ),
			'is_image' => 0 === strpos( (string) $check['type'], 'image/' ),
		);
	}

	/**
	 * Override the upload directory for WooCHAT file uploads.
	 *
	 * @param array $dirs The upload directory paths.
	 * @return array Modified upload directory paths.
	 */
	public static function override_upload_dir( $dirs ) {
		$dirs['subdir'] = '/woochat/' . gmdate( 'Y' ) . '/' . gmdate( 'm' );
		$dirs['path']   = $dirs['basedir'] . $dirs['subdir'];
		$dirs['url']    = $dirs['baseurl'] . $dirs['subdir'];

		return $dirs;
	}

	/**
	 * Drop an index.php into the upload directory (no directory listing); files
	 * stay reachable by their random URL on any web server.
	 *
	 * @param string $dir The directory path to protect.
	 */
	private static function protect_upload_dir( $dir ) {
		$index = $dir . '/index.php';
		if ( ! file_exists( $index ) ) {
			// phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_file_put_contents -- Creating silent index file
			file_put_contents( $index, '<?php // Silence is golden.' );
		}
		$htaccess = $dir . '/.htaccess';
		if ( file_exists( $htaccess ) ) {
			// Legacy "Deny from all" rules would 403 the plugin's own links on Apache.
			wp_delete_file( $htaccess );
		}
	}

	/**
	 * Get messages for a session with pagination.
	 *
	 * @param int   $session_id The session ID.
	 * @param int   $page       Page number (1-based).
	 * @param int   $per_page   Messages per page.
	 * @param array $args       Extra args passed to WooCHAT_DB::get_messages_by_session().
	 * @return array Array with 'messages', 'total', and 'total_pages'.
	 */
	public function get_messages( $session_id, $page = 1, $per_page = 20, $args = array() ) {
		$result = WooCHAT_DB::get_messages_by_session( $session_id, $per_page, $page, $args );

		$total_pages = $result['total'] > 0 ? (int) ceil( $result['total'] / $per_page ) : 0;

		return array(
			'messages'    => $result['messages'],
			'total'       => $result['total'],
			'total_pages' => $total_pages,
		);
	}
}
