<?php /* Template Name: with learn page */
get_header(); ?>
<?php if (have_posts()): while (have_posts()): the_post(); ?>

<div class="container-fluid ">
<div class="section-1-heading" style="background-image: url('<?php the_field("learn_section_bg"); ?>');">
<h1> <?php the_field("learn_heading"); ?></h1>
<div class="learn-shadow"></div>
</div>


    <div class="learn-content">
        <?php if (have_rows('learn_repeater')) : ?>
        <?php while (have_rows('learn_repeater')) : the_row(); ?>
        <div class="home-lawsuit-section-repeater-description">
            <div class="row padding-top">
                
                <div class="col-4 ">
                    <div class="learn-img">
                        <img src="  <?php the_sub_field("learn_left_img_1");?>" alt="">
                    </div>

                </div>
                <div class="col-8">
                    <div class="learn-tittle">
                        <?php the_sub_field("learn_tittle_1");?>
                    </div>
                    <div class="learn-content-1">
                        <?php the_sub_field("learn_content_1");?>
                    </div>
                    <div class="learn-content-2">
                        <?php the_sub_field("learn_content_2");?>
                    </div>
                    <div class="learn-content-3">
                        <?php the_sub_field("learn_content_3");?>
                    </div>
                </div>
            </div>
        </div>
        <?php endwhile; ?>
        <?php endif; ?>
    </div>
</div>

<?php endwhile;
endif; ?>
<?php get_footer()?>
<span class="green"></span>