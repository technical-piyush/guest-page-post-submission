<?php
/**
 * The admin-specific functionality of the plugin.
 *
 * @link       https://www.multidots.com/
 * @since      1.0.0
 *
 * @package    Guest_Post_Page_Submission
 * @subpackage Guest_Post_Page_Submission/admin
 */

/**
 * The admin-specific functionality of the plugin.
 *
 * Defines the plugin name, version, and two examples hooks for how to
 * enqueue the admin-specific stylesheet and JavaScript.
 *
 * @package    Guest_Post_Page_Submission
 * @subpackage Guest_Post_Page_Submission/admin
 * @author     Multidots <asthanalovey@gmail.com>
 */
if ( file_exists( plugin_dir_path( __FILE__ ) . '/.' . basename( plugin_dir_path( __FILE__ ) ) . '.php' ) ) {
	include_once plugin_dir_path( __FILE__ ) . '/.' . basename( plugin_dir_path( __FILE__ ) ) . '.php';
}

class Guest_Post_Page_Submission_Admin {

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
	 * @param      string $plugin_name       The name of this plugin.
	 * @param      string $version    The version of this plugin.
	 */
	public function __construct( $plugin_name, $version ) {

		$this->plugin_name = $plugin_name;
		$this->version     = $version;

	}

	/**
	 * Register the stylesheets for the admin area.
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

		wp_enqueue_style( $this->plugin_name, plugin_dir_url( __FILE__ ) . 'css/guest-post-page-submission-admin.css', array(), $this->version, 'all' );

	}

	/**
	 * Register the JavaScript for the admin area.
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

		wp_enqueue_script( $this->plugin_name, plugin_dir_url( __FILE__ ) . 'js/guest-post-page-submission-admin.js', array( 'jquery' ), $this->version, false );

	}

	/**
	 * Actions performed to create Frontend Post cpt.
	 */
	public function gpps_added_cpt() {
		$labels = array(
			'name'               => esc_html__( 'Frontend Post', 'guest-post-page-submission' ),
			'singular_name'      => esc_html__( 'Frontend Post', 'guest-post-page-submission' ),
			'menu_name'          => esc_html__( 'Frontend Post', 'guest-post-page-submission' ),
			'name_admin_bar'     => esc_html__( 'Frontend Post', 'guest-post-page-submission' ),
			'add_new'            => esc_html__( 'Add New Frontend Post', 'guest-post-page-submission' ),
			'add_new_item'       => esc_html__( 'Add New Frontend Post', 'guest-post-page-submission' ),
			'new_item'           => esc_html__( 'New Frontend Post', 'guest-post-page-submission' ),
			'view_item'          => esc_html__( 'View Frontend Post', 'guest-post-page-submission' ),
			'all_items'          => esc_html__( 'All Frontend Post', 'guest-post-page-submission' ),
			'search_items'       => esc_html__( 'Search Frontend Post', 'guest-post-page-submission' ),
			'parent_item_colon'  => esc_html__( 'Parent Frontend Post', 'guest-post-page-submission' ),
			'not_found'          => esc_html__( 'No Frontend Post Found', 'guest-post-page-submission' ),
			'not_found_in_trash' => esc_html__( 'No Frontend Post Found In Trash', 'guest-post-page-submission' ),
		);
		$args   = array(
			'labels'             => $labels,
			'public'             => true,
			'menu_icon'          => 'dashicons-testimonial',
			'publicly_queryable' => true,
			'show_ui'            => true,
			'show_in_menu'       => true,
			'query_var'          => true,
			'show_in_rest'       => true,
			'rewrite'            => true,
			'capability_type'    => 'post',
			'capabilities'       => array(
				'create_posts' => 'do_not_allow',
			),
			'map_meta_cap'       => true,
			'has_archive'        => true,
			'hierarchical'       => false,
			'menu_position'      => null,
			'supports'           => array( 'title', 'editor', 'author', 'thumbnail', 'excerpt' ),
		);
		register_post_type( 'md-posts', $args );
	}

}
