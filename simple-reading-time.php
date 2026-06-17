<?php
/*
Plugin Name: Simple Reading Time
Plugin URI: https://example.com
Description: Displays estimated reading time for blog posts.
Version: 1.0.0
Author: Ridhika Manocha
License: GPL v2 or later
*/

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

function srt_add_reading_time( $content ) {

    if ( is_single() ) {

        $word_count = str_word_count( wp_strip_all_tags( $content ) );

        $reading_time = ceil( $word_count / 200 );

        $message = '<p><strong>⏱ Reading Time: '
            . $reading_time .
            ' minute(s)</strong></p>';

        return $message . $content;
    }

    return $content;
}

add_filter( 'the_content', 'srt_add_reading_time' );