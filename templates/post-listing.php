<?php
/**
 * Posts Listing.
 *
 * @link       https://www.multidots.com/
 * @since      1.0.0
 *
 * @package    Guest_Post_Page_Submission
 * @subpackage Guest_Post_Page_Submission/templates
 */

// Exit if accessed directly.
defined( 'ABSPATH' ) || exit;
$query_paged   = ( get_query_var( 'paged' ) ) ? get_query_var( 'paged' ) : 1;
$post_per_page = get_option( 'posts_per_page' );
$args          = array(
	'post_type'      => 'md-posts',
	'post_status'    => 'any',
	'posts_per_page' => $post_per_page,
	'paged'          => $query_paged,
	'orderby'        => 'title',
	'order'          => 'ASC',
);
$loop          = new WP_Query( $args );
?>
<div class="gpps-posts-listing-container">
	<div class="gpps-posts-listing">
		<?php
		if ( $loop->have_posts() ) {
			echo '<ul>';
			while ( $loop->have_posts() ) :
				$loop->the_post();
				$post_status   = get_post_status( get_the_ID() );
				$attachment_id = get_post_meta( get_the_ID(), '_thumbnail_id', true );
				$img_url       = '';
				if ( ! empty( $attachment_id ) ) {
					$img_url = wp_get_attachment_url( $attachment_id );
				}
				echo '<li>';
				if ( $img_url ) {
					echo '<img src="' . esc_url( $img_url ) . '">';
				}
				echo '<p><strong>';
				echo '<a href="' . esc_url( get_permalink() ) . '" target="blank">';
				echo esc_html( the_title() );
				echo '</a>';
				echo '</strong></p>';
				echo '<small>';
				echo esc_html( the_excerpt() );
				echo '</small>';
				echo '<span><strong>' . esc_html( 'Status - ' ) . '</strong> ' . esc_html( $post_status ) . '</span>';
				echo '</li>';
			endwhile;
				$total_pages = $loop->max_num_pages;
			if ( $total_pages > 1 ) {
				?>
				<div class="review-pagination">
						<?php
						$current_page = max( 1, get_query_var( 'paged' ) );
						echo wp_kses_post(
							paginate_links(
								array(
									'base'      => get_pagenum_link( 1 ) . '%_%',
									'format'    => 'page/%#%',
									'current'   => $current_page,
									'total'     => $total_pages,
									'prev_text' => esc_html__( 'prev', 'guest-post-page-submission' ),
									'next_text' => esc_html__( 'next', 'guest-post-page-submission' ),
								)
							)
						);
						?>

				</div>
					<?php
			}
			wp_reset_postdata();
			echo '</ul>';
		} else {
			echo '<p>' . esc_html__( 'Sorry, no posts were found.', 'guest-post-page-submission' ) . '</p>';
			?>
			</div>
		<?php } ?>
</div>
