<?php

/**
 * Template Name: Full width no title
 **/
?>

<?php get_header(); ?>

<main id="main" class="full-width-no-title">
    <?php if (have_posts()) : while (have_posts()) : the_post(); ?>
            <?php the_content(); ?>
    <?php endwhile;
    endif; ?>
</main>

<?php get_footer(); ?>