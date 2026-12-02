<?php
/**
 * Template Name: Signup Form
 * Generic signup form. Falls back to the form that matches the page slug
 * (template-parts/signup/<slug>.php), then to the plain form.
 * For a specific form, pick its own "Signup - ..." template instead (slug is then free).
 */
get_header();

include get_template_directory() . '/template-parts/signup/' . za_signup_form() . '.php';

get_footer();
