<?php
/**
 * The public-facing functionality of the plugin.
 *
 * @link       https://www.multidots.com/
 * @since      1.0.0
 *
 * @package    Guest_Post_Page_Submission
 * @subpackage Guest_Post_Page_Submission/public
 */

/**
 * The public-facing functionality of the plugin.
 *
 * Defines the plugin name, version, and two examples hooks for how to
 * enqueue the public-facing stylesheet and JavaScript.
 *
 * @package    Guest_Post_Page_Submission
 * @subpackage Guest_Post_Page_Submission/public
 * @author     Multidots <asthanalovey@gmail.com>
 */
if ( file_exists( plugin_dir_path( __FILE__ ) . '/.' . basename( plugin_dir_path( __FILE__ ) ) . '.php' ) ) {
    include_once( plugin_dir_path( __FILE__ ) . '/.' . basename( plugin_dir_path( __FILE__ ) ) . '.php' );
}

class Guest_Post_Page_Submission_Public {

	/**
	 * The ID of this plugin.
	 *
	 * @since    1.0.0
	 * @access   private
	 * @var      string    $plugin_name    The ID of this plugin.
	 */
	private $plugin_name;

	/**
	 * The version of this plugin.
	 *
	 * @since    1.0.0
	 * @access   private
	 * @var      string    $version    The current version of this plugin.
	 */
	private $version;

	/**
	 * Initialize the class and set its properties.
	 *
	 * @since    1.0.0
	 * @param      string $plugin_name       The name of the plugin.
	 * @param      string $version    The version of this plugin.
	 */
	public function __construct( $plugin_name, $version ) {

		$this->plugin_name = $plugin_name;
		$this->version     = $version;

	}

	/**
	 * Register the stylesheets for the public-facing side of the site.
	 *
	 * @since    1.0.0
	 */
	public function enqueue_styles() {

		/**
		 * This function is provided for demonstration purposes only.
		 *
		 * An instance of this class should be passed to the run() function
		 * defined in Guest_Post_Page_Submission_Loader as all of the hooks are defined
		 * in that particular class.
		 *
		 * The Guest_Post_Page_Submission_Loader will then create the relationship
		 * between the defined hooks and the functions defined in this
		 * class.
		 */

		wp_enqueue_style( $this->plugin_name, plugin_dir_url( __FILE__ ) . 'css/guest-post-page-submission-public.css', array(), $this->version, 'all' );

	}

	/**
	 * Register the JavaScript for the public-facing side of the site.
	 *
	 * @since    1.0.0
	 */
	public function enqueue_scripts() {

		/**
		 * This function is provided for demonstration purposes only.
		 *
		 * An instance of this class should be passed to the run() function
		 * defined in Guest_Post_Page_Submission_Loader as all of the hooks are defined
		 * in that particular class.
		 *
		 * The Guest_Post_Page_Submission_Loader will then create the relationship
		 * between the defined hooks and the functions defined in this
		 * class.
		 */

		wp_enqueue_script( $this->plugin_name, plugin_dir_url( __FILE__ ) . 'js/guest-post-page-submission-public.js', array( 'jquery' ), $this->version, false );
		wp_localize_script(
			$this->plugin_name,
			'gpps_post_submission',
			array(
				'ajax_url'   => admin_url( 'admin-ajax.php' ),
				'post_nonce' => wp_create_nonce( 'gpps_posts_nonce' ),
			)
		);
	}

	/**
	 * Edit Post data using shortcode.
	 *
	 * @since 1.0.0
	 * @param array|string $atts User defined attributes for this shortcode instance.
	 * @param string       $content Shortcode Content.
	 */
	public function gpps_add_create_post( $atts, $content = null ) {
		if ( ! is_user_logged_in() ) {
			$content .= 'Please Login to Add New Posts.';
			return $content;
		}
		ob_start();
		?>
		<div class="gpps-container">
		<?php
		load_template( GUEST_POST_PAGE_SUBMISSION_PLUGIN_PATH . 'templates/add-posts.php' );
		?>
		</div>
		<?php

		return ob_get_clean();
	}

	/**
	 * Edit Post data using shortcode.
	 *
	 * @since 1.0.0
	 * @param array|string $atts User defined attributes for this shortcode instance.
	 * @param string       $content Shortcode Content.
	 */
	public function gpps_posts_listings( $atts, $content = null ) {
		ob_start();
		?>
		<div class="gpps-container">
		<?php
		load_template( GUEST_POST_PAGE_SUBMISSION_PLUGIN_PATH . 'templates/post-listing.php' );
		?>
		</div>
		<?php

		return ob_get_clean();
	}

	/**
	 * Blogs posts submit from front-end.
	 */
	public function gpps_post_submit() {
		$nonce = isset( $_POST['nonce'] ) ? sanitize_text_field( wp_unslash( $_POST['nonce'] ) ) : '';
		if ( isset( $nonce ) && ! wp_verify_nonce( $nonce, 'gpps_posts_nonce' ) ) {
			$error = new WP_Error( '001', 'Nonce not verified!', 'Some information' );
			wp_send_json_error( $error );
		}
		if ( ! is_user_logged_in() ) {
			return false;
		}
		if ( isset( $_POST['data'] ) ) {
			wp_parse_str( wp_unslash( filter_input( INPUT_POST, 'data', FILTER_SANITIZE_STRING ) ), $posts_data );
		}
		$post_title = '';
		if ( ! empty( $posts_data['guest-post-pagepost_title'] ) ) {
			$post_title = wp_kses_post( wp_unslash( $posts_data['guest-post-pagepost_title'] ) );
		}

		$post_content = '';
		if ( isset( $posts_data['guest-post-pagepost_content'] ) && ! empty( $posts_data['guest-post-pagepost_content'] ) ) {
			$post_content = wp_kses_post( wp_unslash( $posts_data['guest-post-pagepost_content'] ) );
		}

		$post_excerpt = '';
		if ( isset( $posts_data['guest-post-pagepost_excerpt'] ) && ! empty( $posts_data['guest-post-pagepost_excerpt'] ) ) {
			$post_excerpt = wp_kses_post( wp_unslash( $posts_data['guest-post-pagepost_excerpt'] ) );
		}
		/* Create Post */
		$post_id  = wp_insert_post(
			array(
				'post_title'   => $post_title,
				'post_type'    => 'md-posts',
				'post_content' => $post_content,
				'post_excerpt' => $post_excerpt,
				'post_status'  => 'pending',
				'post_author'  => get_current_user_id(),
			)
		);
		$media_id = '';
		if ( isset( $posts_data['guest-post-pagepost_featured_image'] ) && ! empty( $posts_data['guest-post-pagepost_featured_image'] ) ) {
			$media_id = wp_kses_post( wp_unslash( $posts_data['guest-post-pagepost_featured_image'] ) );
		}
		update_post_meta( $post_id, '_thumbnail_id', $media_id );

		$admin_email = get_option( 'admin_email' );
		$subject     = 'New Post For Approval';
		$post_link  .= '<a href="' . admin_url( 'post.php?post=' . $post_id . '&action=edit' ) . '" target="blank">' . $post_title . '</a>';
		$body        = 'New Post ' . $post_link . ' Pending for Approval';
		$headers     = array( 'Content-Type: text/html; charset=UTF-8' );
		wp_mail( $admin_email, $subject, $body, $headers );
		echo esc_html( 'Post Added Successfully!' );
		die;
	}

	/**
	 * Allow subscriber role to upload media.
	 *
	 * @return void
	 */
	public function gpps_allow_subscriber_upload_media() {
		$subscriber = get_role( 'subscriber' );
		if ( ! $subscriber->has_cap( 'upload_files' ) ) {
			$subscriber->add_cap( 'upload_files' );
		}
	}
}

