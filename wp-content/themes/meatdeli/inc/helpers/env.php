<?php

/**
 * Setup environments
 *
* @package 	meatdeli
 * @author codetot
 * @since 0.0.1
 */


function meatdeli_is_localhost()
{
	return ! empty($_SERVER['HTTP_X_MEATDELI_THEME_ENV']) && 'development' === $_SERVER['HTTP_X_MEATDELI_THEME_ENV'];
}
