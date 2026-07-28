<?php
/**
 * Template Name: About Page Template
 */

if (!defined('ABSPATH')) exit;

get_header(); ?>

<main class="main">
    <h2><?php the_title(); ?></h2>
    <?php the_content(); ?>
</main>

<?php get_footer(); ?>