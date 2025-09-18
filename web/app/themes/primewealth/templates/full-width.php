<?php

/**
 * Template Name: Full width 
 **/
?>

<?php get_header(); ?>

<main id="main" class="full-width">
    <?php if (have_posts()) : while (have_posts()) : the_post(); ?>
            <h1><?php the_title(); ?></h1>
            <?php the_content(); ?>
    <?php endwhile;
    endif; ?>
</main>

<?php get_footer(); ?>