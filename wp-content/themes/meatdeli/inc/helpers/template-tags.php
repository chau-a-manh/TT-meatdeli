<?php

/**
 * Template Tags
 *
 * @package meatdeli
 * @author codetot
 * @since 0.0.1
 */

function meatdeli_get_svg_icon($name)
{
	$value = '';

	switch ($name):
		case 'chevron-left':
			$value = '<svg  xmlns="http://www.w3.org/2000/svg"  width="24"  height="24"  viewBox="0 0 24 24"  fill="none"  stroke="currentColor"  stroke-width="2"  stroke-linecap="round"  stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M15 6l-6 6l6 6" /></svg>';
			break;

		case 'chevron-right':
			$value = '<svg  xmlns="http://www.w3.org/2000/svg"  width="24"  height="24"  viewBox="0 0 24 24"  fill="none"  stroke="currentColor"  stroke-width="2"  stroke-linecap="round"  stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M9 6l6 6l-6 6" /></svg>';
			break;
	endswitch;

	return $value;
}