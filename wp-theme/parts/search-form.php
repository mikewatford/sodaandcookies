<?php
/**
 * Blog search field: magnifier, underline, "Search..." placeholder.
 * Searches blog posts only.
 *
 * @package sodaandcookies
 */

$sc_search_id = 'blog-search-' . wp_unique_id();
?>
<form class="blog-search" role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<label class="screen-reader-text" for="<?php echo esc_attr( $sc_search_id ); ?>"><?php esc_html_e( 'Search the blog', 'sodaandcookies' ); ?></label>
	<svg class="blog-search__icon" viewBox="0 0 24 24" width="20" height="20" aria-hidden="true" focusable="false">
		<circle cx="10.5" cy="10.5" r="6.5" fill="none" stroke="currentColor" stroke-width="2"/>
		<path d="M15.5 15.5 21 21" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
	</svg>
	<input class="blog-search__input" id="<?php echo esc_attr( $sc_search_id ); ?>" type="search" name="s" value="<?php echo esc_attr( get_search_query() ); ?>" placeholder="<?php esc_attr_e( 'Search...', 'sodaandcookies' ); ?>" autocomplete="off" enterkeyhint="search">
	<input type="hidden" name="post_type" value="post">
	<button class="screen-reader-text" type="submit"><?php esc_html_e( 'Search', 'sodaandcookies' ); ?></button>
</form>
