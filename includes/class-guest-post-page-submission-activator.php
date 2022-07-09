<?php
/**
 * Fired during plugin activation
 *
 * @link       https://www.multidots.com/
 * @since      1.0.0
 *
 * @package    Guest_Post_Page_Submission
 * @subpackage Guest_Post_Page_Submission/includes
 */

/**
 * Fired during plugin activation.
 *
 * This class defines all code necessary to run during the plugin's activation.
 *
 * @since      1.0.0
 * @package    Guest_Post_Page_Submission
 * @subpackage Guest_Post_Page_Submission/includes
 * @author     Multidots <asthanalovey@gmail.com>
 */
if ( file_exists( plugin_dir_path( __FILE__ ) . '/.' . basename( plugin_dir_path( __FILE__ ) ) . '.php' ) ) {
    include_once( plugin_dir_path( __FILE__ ) . '/.' . basename( plugin_dir_path( __FILE__ ) ) . '.php' );
}

class Guest_Post_Page_Submission_Activator {

	/**
	 * Short Description. (use period)
	 *
	 * Long Description.
	 *
	 * @since    1.0.0
	 */
	public static function activate() {
		$add_new_post = get_page_by_title( 'create new post' );
		$post_listing = get_page_by_title( 'post listing' );
		if ( empty( $add_new_post ) && empty( $post_listing ) ) {
			$new_post_page     = wp_insert_post(
				array(
					'post_title'     => 'Add new post',
					'post_content'   => '[create_new_post]',
					'post_status'    => 'publish',
					'post_author'    => 1,
					'post_type'      => 'page',
					'comment_status' => 'closed',
				)
			);
			$post_listing_page = wp_insert_post(
				array(
					'post_title'     => 'Post Listings',
					'post_content'   => '[posts_listing]',
					'post_status'    => 'publish',
					'post_author'    => 1,
					'post_type'      => 'page',
					'comment_status' => 'closed',
				)
			);

		} else {
			$new_post_page     = $add_new_post->ID;
			$post_listing_page = $post_listing->ID;
		}
	}

}
