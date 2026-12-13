<?php
/**
 * Contact Form 7 integration.
 *
 * Phase 6 adds the form widget's markup filters and the CRM webhook here.
 *
 * @package KVFilms
 */

defined( 'ABSPATH' ) || exit;

// Keep CF7 from wrapping form fields in <p> and <br>, so forms can carry the clone's markup.
add_filter( 'wpcf7_autop_or_not', '__return_false' );
