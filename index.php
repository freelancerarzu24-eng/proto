<?php
/**
 * Main Index Template
 *
 * @package Organic_Grocery
 */

get_header();
?>

<div class="container main-content-layout">
	<main id="primary" class="site-main">
		<?php if ( have_posts() ) : ?>
			<header class="page-header">
				<h1 class="page-title"><?php esc_html_e( 'Latest Blog & Recipes', 'organic-grocery' ); ?></h1>
			</header>

			<div class="posts-grid">
				<?php
				while ( have_posts() ) :
					the_post();
					?>
					<article id="post-<?php the_ID(); ?>" <?php post_class( 'blog-card' ); ?>>
						<?php if ( has_post_thumbnail() ) : ?>
							<div class="post-thumbnail">
								<a href="<?php the_permalink(); ?>"><?php the_post_thumbnail( 'medium' ); ?></a>
							</div>
						<?php endif; ?>
						<div class="post-card-content">
							<span class="post-meta"><?php echo esc_html( get_the_date() ); ?></span>
							<h2 class="post-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
							<div class="post-excerpt"><?php the_excerpt(); ?></div>
							<a href="<?php the_permalink(); ?>" class="read-more-btn"><?php esc_html_e( 'Read More', 'organic-grocery' ); ?> &rarr;</a>
						</div>
					</article>
					<?php
				endwhile;
				?>
			</div>

			<?php the_posts_pagination(); ?>
		<?php else : ?>
			<p><?php esc_html_e( 'No posts found.', 'organic-grocery' ); ?></p>
		<?php endif; ?>
	</main>
</div>

<?php
get_footer();
