<?php /* Template Name: AI-page */
get_header(); ?>
<?php if (have_posts()): while (have_posts()): the_post(); ?>


<div class="container">
    
<div class=" AI-page ">
    <div class="name-heading">
            <h1><?php the_field("ai_page_tittle"); ?></h1>
    </div>
    <div class="AI-page-img">
        <img src="<?php the_field("ai_page_img"); ?>" alt="">
    </div>
    <div class="AI-page-content">
        <?php the_field("ai_page_content"); ?>
    </div>
    <div class="AI-page-continue-button">
        <div class="name-continue">
            <a href="./with-befit"><?php the_field("ai_page_button"); ?></a>
        </div>
    </div>
</div>
</div>

<?php endwhile;
            endif; ?>
<?php get_footer()?>