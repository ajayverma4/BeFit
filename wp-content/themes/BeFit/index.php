<?php /* Template Name: Home page */
get_header(); ?>
<?php if (have_posts()): while (have_posts()): the_post(); ?>
<div class="homepage">

    <div class="container-fluid">
        <div class="section-1 " style="background-image: url('<?php the_field("section_1_bg_img"); ?>');">
            <div class="top-botton">

                <?php the_field("section_1_bottom"); ?>

            </div>
        </div>
    </div>


    <?php if (have_rows('section_1_top_img')): ?>
    <?php while (have_rows('section_1_top_img')): the_row(); ?>
    <div class="home-lawsuit-section-repeater-description">
        <div class="home-lawsuit-section-repeater-content">
            <div class="section-img">
                <img src="<?php the_sub_field("image_1"); ?>" alt="">

                <div class="bottom-content-img">
                    <?php the_sub_field("content_image_2"); ?>
                </div>
            </div>

            <div class="section-img">
                <img src="<?php the_sub_field("image_2"); ?>" alt="">

                <div class="bottom-content-img">
                    <?php the_sub_field("content_image_2"); ?>
                </div>
            </div>
            <div class="section-img">
                <img src="<?php the_sub_field("image_4"); ?>" alt="">
                <div class="bottom-content-img">
                    <?php the_sub_field("content_image_3"); ?>
                </div>
            </div>
            <div class="section-img">
                <img src="<?php the_sub_field("image_5"); ?>" alt="">
                <div class="bottom-content-img">
                    <?php the_sub_field("content_image_4"); ?>
                </div>
            </div>
            <div class="section-img">
                <img src="<?php the_sub_field("image_6"); ?>" alt="">
                <div class="bottom-content-img">
                    <?php the_sub_field("content_image_5"); ?>
                </div>
            </div>
            <div class="section-img">
                <img src="<?php the_sub_field("image_7"); ?>" alt="">

                <div class="bottom-content-img">
                    <?php the_sub_field("content_image_6"); ?>
                </div>
            </div>
            <div class="section-img">
                <img src="<?php the_sub_field("image_4"); ?>" alt="">
                <div class="bottom-content-img">
                    <?php the_sub_field("content_image_3"); ?>
                </div>







            </div>
        </div>

<div class="text-rotate-wrapper">
  <div class="text-rotate">
    <span>B</span>
    <span>E</span>
    <span>F</span>
    <span>I</span>
    <span>T</span>
 
  </div>
</div>


  
    <div class="box__content">ABOUT</div>
    
  </div>




        <div class="section-2">
            <div class="container">
                <div class="Personalized-workout-plan">
                    <div class="row">
                        <div class="col-6">
                            <div class="img-hover">

                                <img src="<?php the_field("_section_2_left_img"); ?>" alt="">
                            </div>
                        </div>
                        <div class="col-6 ">
                            <div class="workout-plan">
                                <div data-aos="fade-up" data-aos-duration="2500" class="workout-plan-tittle">
                                    <h2 class="auto-change-text"><?php the_field("_section_2_right_tittle"); ?></h2>
                                </div>
                                <div data-aos="fade-up" data-aos-duration="2500" class="workout-plan-content">
                                    <?php the_field("_section_2_right_content"); ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>


        <div class="section-3">
            <div class="container">
                <div class="Stronger">
                    <div class="row">
                        <div class="col-6 ">
                            <div class="Stronger-plan">
                                <div data-aos="fade-right" data-aos-duration="2500" class="Stronger-plan-tittle">
                                    <h2><?php the_field("section_3_tittle"); ?></h2>
                                </div>
                                <div data-aos="fade-right" data-aos-duration="2500" class="Stronger-plan-content">
                                    <?php the_field("section_3_left_content"); ?>
                                </div>
                            </div>
                        </div>
                        <div class="col-6">
 <div class="img-hover">
                            <img src="<?php the_field("section_3_right_img"); ?>" alt="">
                        </div>
</div>
                    </div>
                </div>
            </div>

        </div>
        <div class="section-4" style="background-image: url('<?php the_field("section_4_bg_im"); ?>');">
            <div class="home-lawsuit-section-repeater-description">
                <div class="slider-heading">
                    <h1><?php the_field("section_4_slider_heading"); ?></h1>
                </div>


                <div class="autoplay">
                    <?php if (have_rows('section_4_slider')): ?>
                    <?php while (have_rows('section_4_slider')): the_row(); ?>

                    <div class="slider-img-1">
                        <img src="<?php the_sub_field("slider_img_1"); ?>" alt="">
                        <?php the_sub_field("slider_img_1_content"); ?>
                    </div>
                    <div class="slider-img-1">
                        <img src="<?php the_sub_field("slider_img_2"); ?>" alt="">
                        <?php the_sub_field("slider_img_1_content"); ?>

                    </div>
                    <div class="slider-img-1">
                        <img src="<?php the_sub_field("slider_img_3"); ?>" alt="">
                        <?php the_sub_field("slider_img_1_content"); ?>

                    </div>
                    <div class="slider-img-1">
                        <img src="<?php the_sub_field("slider_img_4"); ?>" alt="">
                        <?php the_sub_field("slider_img_1_content"); ?>

                    </div>
                    <div class="slider-img-1">
                        <img src="<?php the_sub_field("slider_img_5"); ?>" alt="">
                        <?php the_sub_field("slider_img_1_content"); ?>

                    </div>




                    <?php endwhile; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <div class="section-5">
            <div class="section-bg-color">
                <div class="row">

                    <div class="col-8">
                        <div class="section-4-content">
                            <div class="text-rotate-wrapper">
                            <div class="text-rotate">
                                <h1><?php the_field("section_5_muscle_building"); ?></h1>
                            </div>
                              </div>
                            <div class="peronalizeid">
                                <?php the_field("section_5_personalized_"); ?>
                            </div>
                            <div class="bottom-botton">
                                <div class="Button">
                                    <a href="./Start Now"> START NOW</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-4">
                        <img src="<?php the_field("section_5_muscle_building_img"); ?>" alt="">
                    </div>

                </div>



            </div>

        </div>


        


        <div class="footer-secton">

            <div class="container-fluid">
                <div class="row just-choose">

                    <div class="col-5">

                        <div class="left_content" data-aos="fade-right" data-aos-duration="2500">

                            <h1><?php the_field("section_6_left_content"); ?></h1>
                        </div>
                    </div>

                    <div class="col-7">
                        <div class="row Right-content">

                            <div class="col-2">
                            
                                <img src="<?php the_field("footer_right_img"); ?>" alt="">
                            
                            </div>
                            <div class="col-6">

                                <div class="box">
                                    <h3 ><?php the_field("footer_right_15_year"); ?></h3>
                                    <?php the_field("15year_content"); ?>
                                    <div class="hover-lines"></div>
                                </div>


                            </div>
                            <div class="col-4">
                                <div class="10 Million">
                                    <h3> <?php the_field("footer_right_10_million"); ?></h3>
                                    <?php the_field("10_year_content"); ?>
                                </div>
                            </div>
                        </div>
                        <div class="row bottom-right">

                            <div class="col-4">
                                <div class="Excise-box">
                                    <h3><?php the_field("100+"); ?></h3>
                                    <?php the_field("100+_content"); ?>

                                </div>
                            </div>

                            <div class="col-4">
                                <div class="Excise-box">
                                    <h3><?php the_field("100%"); ?></h3>
                                    <?php the_field("100%_content"); ?>
                                </div>
                            </div>

                            <div class="col-4">
                                <div class="Excise-box">
                                    <h3><?php the_field("free"); ?></h3>
                                    <?php the_field("free_content"); ?>

                                </div>
                            </div>


                        </div>
                    </div>


                </div>
            </div>

<script>
    jQuery(document).ready(function($) {
    var words = ["Personalized...", "workout...", "plan...", "Food & Beverages..."];
    var index = 0;

    function changeWord() {
        $(".auto-change-text").fadeOut(500, function() {
            index = (index + 1) % words.length;
            $(this).text(words[index]).fadeIn(500);
        });
    }

    setInterval(changeWord, 5000);
});
</script>

            <?php endwhile; ?>
            <?php endif; ?>


            <?php endwhile;
            endif; ?>
            <?php get_footer()?>