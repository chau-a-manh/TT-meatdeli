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
		add_filter('template_include', [$this, 'template_include']);
	}

	function template_include($template) {
		if ( is_singular('culinary') ) {
			return get_theme_file_path('templates/single-culinary.php');
		}

		return $template;
	}
}

return new Singular_Layout();
