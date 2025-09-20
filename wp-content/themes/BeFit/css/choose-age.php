<?php /* Template Name:Choose Your Age page */
get_header(); ?>
<?php if (have_posts()): while (have_posts()): the_post(); ?>



<div class="start-now">
    <div class="container">
        <div class="choose-age-heading">
            <h1><?php the_field("choose_age_tittle"); ?></h1>
        </div>
    </div>

    <div class="choose-age-img">
        <?php if (have_rows('choose_your_age_img')) : ?>
        <?php while (have_rows('choose_your_age_img')) : the_row(); ?>
        <div class="choose-age-row">
            <div class="choose-age-row-1">
                <div class="choose-content">
                    <a href="./body-shape"> <img src="<?php the_sub_field("choose_your_age_img_1");?>" alt=""></a>
                    <?php the_sub_field("age_content_1");?>
                </div>

                <div class="choose-content">
                    <a href="./body-shape"> <img src="<?php the_sub_field("choose_your_age_img_2");?>" alt=""></a>
                    <?php the_sub_field("age_content_2");?>
                </div>

            </div>
            <div class="choose-age-row-1">
                <div class="choose-content">
                    <a href="./body-shape">
                        <img src=" <?php the_sub_field("choose_your_age_img_3");?>" alt=""></a>
                    <?php the_sub_field("age_content_3");?>
                </div>
                <div class="choose-content">
                    <a href="./body-shape"> <img src=" <?php the_sub_field("choose_your_age_img_4");?>" alt=""></a>
                    <?php the_sub_field("age_content_4");?>
                </div>
            </div>

        </div>
        <?php endwhile; ?>
        <?php endif; ?>
    </div>


</div>
</div>

<?php endwhile;
            endif; ?>
<?php get_footer()?>