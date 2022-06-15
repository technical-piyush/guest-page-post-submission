<?php
/**
 * Add Posts.
 *
 * @link       https://www.multidots.com/
 * @since      1.0.0
 *
 * @package    Guest_Post_Page_Submission
 * @subpackage Guest_Post_Page_Submission/templates
 */

$blog_post      = (object) array(
	'post_title'   => '',
	'post_content' => '',
);
$post_thumbnail = '';
?>
<div  class="guest-post-page-container">
	<div class="gpps-success-message"></div>
	<div class="guest-post-page-post-form">
		<form id="gpps-post-page" class="standard-form guest-post-page-post-form" method="post" action="" enctype="multipart/form-data" >
			<p for="guest-post-pagepost_title">
				<label><?php esc_html_e( 'Title:', 'guest-post-page-submission' ); ?></label>
				<input type="text" name="guest-post-pagepost_title" value="<?php echo esc_attr( $blog_post->post_title ); ?>" required/>
			</p>
			<p for="guest-post-pagepost_content">
				<label>
					<?php esc_html_e( 'Description:', 'guest-post-page-submission' ); ?>
				</label>
			</p>
			<?php
				wp_editor(
					$blog_post->post_content,
					'guest-post-pagepost_content',
					array(
						'media_buttons' => true,
					)
				);
				?>
			<p for="guest-post-pagepost_excerpt">
				<label>
					<?php esc_html_e( 'Post Excerpt:', 'guest-post-page-submission' ); ?>
				</label>
			</p>
			<?php
				wp_editor(
					$blog_post->post_content,
					'guest-post-pagepost_excerpt',
					array(
						'media_buttons' => true,
					)
				);
				?>
			<p for="guest-post-pagepost_featured_image">
				<label>
					<?php esc_html_e( 'Featured Image:', 'guest-post-page-submission' ); ?>
				</label>
			</p>
			<div id="gpps-image-preview"></div>
			<input type="hidden" name="guest-post-pagepost_featured_image" id="gpps_posts_image_id" value="" class="gpps-image-hidden-field" />
			<input type='button' class="button-primary" value="<?php esc_attr_e( 'Choose Image', 'guest-post-page-submission' ); ?>"  id="gpps_posts_image"/>
			<p for="guest-post-pageform_subimitted">
				<input type="hidden" name="action" value="guest-post-pagepost"/>
				<input type="hidden" value="<?php echo ( isset( $_SERVER['REQUEST_URI'] ) ) ? esc_attr( sanitize_text_field( wp_unslash( $_SERVER['REQUEST_URI'] ) ) ) : ''; ?>" name="post_form_url"/>
				<input id="submit" name="guest-post-pageform_subimitted" class="guest-post-page-btn btn button button-primary button-large" type="submit" value="Submit"/>
				<?php wp_nonce_field( 'guest-post-pagepost' ); ?>
			</p>
		</form>
	</div>
</div>
