<?php
/**
 * Template Name: Signup - Sunrise Software
 * Shows the Sunrise Software signup form. The page slug does not matter (see za_signup_templates() in functions.php).
 */
get_header();

include get_template_directory() . '/template-parts/signup/' . za_signup_form() . '.php';

get_footer();
