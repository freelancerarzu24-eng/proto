<?php
/**
 * Single Post Template
 *
 * @package Organic_Grocery
 */

get_header();
?>

<div class="container single-post-container">
	<main id="primary" class="site-main">
		<?php
		while ( have_posts() ) :
			the_post();
			?>
			<article id="post-<?php the_ID(); ?>" <?php post_class( 'single-post-article' ); ?>>
				<header class="entry-header">
					<div class="entry-meta">
						<span class="posted-on"><?php echo esc_html( get_the_date() ); ?></span>
						<span class="byline"> <?php esc_html_e( 'by', 'organic-grocery' ); ?> <?php the_author(); ?></span>
					</div>
					<h1 class="entry-title"><?php the_title(); ?></h1>
				</header>

				<?php if ( has_post_thumbnail() ) : ?>
					<div class="entry-thumbnail">
						<?php the_post_thumbnail( 'full' ); ?>
					</div>
				<?php endif; ?>

				<div class="entry-content">
					<?php
					the_content();
					wp_link_pages( array(
						'before' => '<div class="page-links">' . esc_html__( 'Pages:', 'organic-grocery' ),
						'after'  => '</div>',
					) );
					?>
				</div>

				<footer class="entry-footer">
					<div class="post-categories">
						<?php esc_html_e( 'Categories:', 'organic-grocery' ); ?> <?php the_category( ', ' ); ?>
					</div>
				</footer>
			</article>

			<?php
			the_post_navigation();

			if ( comments_open() || get_comments_number() ) :
				comments_template();
			endif;
		endwhile;
		?>
	</main>
</div>

<?php
get_footer();
