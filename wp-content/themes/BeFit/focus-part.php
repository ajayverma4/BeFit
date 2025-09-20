<?php /* Template Name:focus-page */
get_header(); ?>
<?php if (have_posts()): while (have_posts()): the_post(); ?>


<div class="container">
    
<div class="focus-page">
    <div class="name-heading">
        <h1><?php the_field("focus_tittle"); ?></h1>
    </div>
    <div class="row">
        <div class="col-6">
        <div class="focus-img">
        <img src="<?php the_field("focus_img"); ?>" alt="">
    </div>
        </div>
        <div class="col-6">
        <?php if (have_rows('_focus_repeater')) : ?>
                        <?php while (have_rows('_focus_repeater')) : the_row(); ?>
                        <div class="focus-right-content-box">
                            <div class="focus-right-content">
                            <a href=""><?php the_sub_field("focus_sub_tittle_1");?>
                            </a>

                            </div>
                            <div class="focus-right-content">
                            <a href=""><?php the_sub_field("focus_sub_tittle_2");?>
                            </a>

                            </div>
                           
                            <div class="focus-right-content">
                            <a href=""><?php the_sub_field("focus_sub_tittle_3");?>
                            </a>

                            </div>
                           
                            <div class="focus-right-content">
                            <a href=""><?php the_sub_field("focus_sub_tittle_4");?>
                            </a>

                            </div>
                           
                           
                            </a>
                            </div>
                        </div>
                        <?php endwhile; ?>
                        <?php endif; ?>
        </div>
    </div>
    <div class="focus-content">
        <?php the_field("helped_page_content"); ?>
    </div>
    <div class="focus-continue-button">
        <div class="name-continue">
            <a href="./helped-page"><?php the_field("focus_button"); ?></a>
        </div>
    </div>
</div>
</div>

<?php endwhile;
            endif; ?>
<?php get_footer()?>