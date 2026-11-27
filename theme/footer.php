<?php
/**
 * Підвал сайту.
 *
 * @package domowy
 */

?>
</main>

<footer class="site-footer">
	<div class="container site-footer__inner">
		<p>&copy; <?php echo esc_html( wp_date( 'Y' ) ); ?> <?php bloginfo( 'name' ); ?></p>
		<?php
		wp_nav_menu(
			array(
				'theme_location' => 'footer',
				'container'      => 'nav',
				'menu_class'     => 'site-footer__menu',
				'fallback_cb'    => false,
				'depth'          => 1,
			)
		);
		?>
	</div>
</footer>

<div id="domowy-back-to-top"></div>
<?php wp_footer(); ?>
</body>
</html>
