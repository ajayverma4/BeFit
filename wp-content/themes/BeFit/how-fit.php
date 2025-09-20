<?php /* Template Name: how fit page */
get_header(); ?>
<?php if (have_posts()): while (have_posts()): the_post(); ?>


<div class="container">

    <div class="how-fit-page">
        <div class="name-heading">
            <h1><?php the_field("how_fit_tttle"); ?></h1>
        </div>
        <?php if (have_rows('how_fit_repeater')) : ?>
        <?php while (have_rows('how_fit_repeater')) : the_row(); ?>
        <div class="how_fit_repeater">
            <div class="how-fit-content-">
                <a href="./choose-your-age"> <?php the_sub_field("how_fit__content_1"); ?></a>
            </div>
            <div class="how-fit-content-">
                <a href="./choose-your-age"> <?php the_sub_field("how_fit__content_2"); ?></a>
            </div>
            <div class="how-fit-content-">
                <a href="./choose-your-age"> <?php the_sub_field("how_fit__content_3"); ?></a>
            </div>

        </div>
        <?php endwhile; ?>
        <?php endif; ?>

        <div class="padding">
            
        </div>
    </div>
</div>

<?php endwhile;
            endif; ?>
<?php get_footer()?>