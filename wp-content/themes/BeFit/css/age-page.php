<?php /* Template Name:Age page */
get_header(); ?>
<?php if (have_posts()): while (have_posts()): the_post(); ?>



<div class="container">
<div class="Age-page">
    <div class="name-heading">
        <h1><?php the_field("age_page_tittle"); ?></h1>
    </div>
    <div class="Age-box">
        <label class="sc-b9e168da-1 fAChlv"><input placeholder="Age" autocomplete="given-name"
                class="sc-b9e168da-2 eLyoiW" type="text" value="" name="name"></label>
    </div>
<div class="age-content">
<?php the_field("age_page_conteny"); ?>
</div>

    <div class="continue-button">
        <div class="name-continue">
            <a href=".//helped-page"><?php the_field("age_page_button"); ?></a>
        </div>
    </div>

</div>
</div>

<?php endwhile;
            endif; ?>
<?php get_footer()?>