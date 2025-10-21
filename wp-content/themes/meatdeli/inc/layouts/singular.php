<?php
/**
 * Singular Layout
 *
 * @package meatdeli
 * @author codetot
 * @since 1.9.0
 */

namespace MeatDeli;

class Singular_Layout
{
	public function __construct()
	{
		add_filter('template_include', [$this, 'template_include'], 10);
	}

	public function template_include($template)
	{
		if ( is_home() ) {
			return get_theme_file_path( 'templates/page-news.php' );
		}

		return $template;
	}
}

return new Singular_Layout();
