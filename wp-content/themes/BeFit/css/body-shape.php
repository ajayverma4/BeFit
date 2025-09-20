<?php /* Template Name: body shape page */
get_header(); ?>
<?php if (have_posts()): while (have_posts()): the_post(); ?>



<div class="Body-shape">
    <div class="container">
        <div class="Body-shape-heading">
            <h1><?php the_field("body_shape_tittle"); ?></h1>
        </div>
    </div>
    <div class="slect-body">
        <?php if (have_rows('body_shape_repeater')) : ?>
        <?php while (have_rows('body_shape_repeater')) : the_row(); ?>
        <div class="body-shape-selection">
            <div class="body-shape-row-1">
                <?php the_sub_field("body_shape_content");?>
            <a href="./focus-page">    <img src=" <?php the_sub_field("body_shape_img_1");?>" alt=""></a>

            </div>
            <div class="body-shape-row-1">
                <?php the_sub_field("body_shape_content_2");?>
            <a href="./focus-page">    <img src=" <?php the_sub_field("body_shape_img_2");?>" alt=""></a>

            </div>
            <div class="body-shape-row-1">
                <?php the_sub_field("body_shape_content_3");?>
               <a href="./focus-page"> <img src=" <?php the_sub_field("body_shape_img_3");?>" alt="">
</a>
            </div>
        </div>
        <?php endwhile; ?>
        <?php endif; ?>
    </div>
</div>

<?php endwhile;
            endif; ?>
<?php get_footer()?>