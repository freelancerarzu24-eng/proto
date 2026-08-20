<?php
/**
 * Template Part: Recipes & Blog Loop
 * CLIENT EDITABLE: Manage blog posts in WP Admin -> Posts
 *
 * @package Organic_Grocery
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$blog_query = new WP_Query( array(
	'post_type'      => 'post',
	'posts_per_page' => 3,
	'post_status'    => 'publish',
) );
?>

<section class="recipes-blog-section">
	<div class="container">
		<div class="section-header">
			<h2 class="section-title"><?php esc_html_e( 'Healthy Recipes & Organic Living Blog', 'organic-grocery' ); ?></h2>
			<p class="section-subtitle"><?php esc_html_e( 'Discover quick meal prep ideas, organic cooking tips, and farm news.', 'organic-grocery' ); ?></p>
		</div>

		<div class="blog-cards-grid">
			<?php
			if ( $blog_query->have_posts() ) :
				while ( $blog_query->have_posts() ) :
					$blog_query->the_post();
					?>
					<article id="post-<?php the_ID(); ?>" <?php post_class( 'blog-card' ); ?>>
						<?php if ( has_post_thumbnail() ) : ?>
							<div class="post-thumbnail">
								<a href="<?php the_permalink(); ?>"><?php the_post_thumbnail( 'medium' ); ?></a>
							</div>
						<?php else : ?>
							<div class="post-thumbnail-placeholder">🥗</div>
						<?php endif; ?>
						<div class="post-card-content">
							<div class="post-categories"><?php the_category( ', ' ); ?></div>
							<h3 class="post-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
							<p class="post-excerpt"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 15 ) ); ?></p>
							<a href="<?php the_permalink(); ?>" class="read-more-link"><?php esc_html_e( 'Read Recipe / Article', 'organic-grocery' ); ?> &rarr;</a>
						</div>
					</article>
				<?php
				endwhile;
				wp_reset_postdata();
			else :
				?>
				<p class="no-posts"><?php esc_html_e( 'No blog posts or recipes published yet. Publish posts in WP Admin -> Posts.', 'organic-grocery' ); ?></p>
			<?php endif; ?>
		</div>
	</div>
</section>
