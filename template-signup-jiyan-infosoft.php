<?php
/**
 * Template Name: Signup - Jiyan Infosoft
 * Shows the Jiyan Infosoft signup form. The page slug does not matter (see za_signup_templates() in functions.php).
 */
get_header();

include get_template_directory() . '/template-parts/signup/' . za_signup_form() . '.php';

get_footer();
