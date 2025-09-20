<?php /* Template Name: with befit page */
get_header(); ?>
<?php if (have_posts()): while (have_posts()): the_post(); ?>


<div class="bg-video">
    <div class="video-shadow"></div>
    <video autoplay muted loop src="<?php the_field("bf_video"); ?>"></video>

    <div class="with-heading">
     
            <div class="with-befit-heading">
                <h1><?php the_field("with_befit_tittle"); ?></h1>
            </div>
            <div class="with-befit-heading-1">
                <h1><?php the_field("with_befit_tittle_2"); ?></h1>
            </div>
    
    </div>
</div>
<div class="container">
    <div class="with-befit-box">
             <div class="auto-change-text-withbefit"></div>
        <?php if (have_rows('with_befit_repeater')): ?>
        <?php while (have_rows('with_befit_repeater')): the_row(); ?>
        <div class="with_befit_repeater">
            <div class="row">
           
                <div class="col-8">
                    <div class="with-befit-section-repeater-content">
                        <div class="with-befit-section-repeater-tittle">
                            <?php the_sub_field("with_befit_repeater__sub_titte_1"); ?>
                        </div>
                        <div class="with-befit-section-repeater-con">
                            <?php the_sub_field("with_befit_repeater__sub_content_1"); ?>
                        </div>

                        <div class="with-befit-repeater-img">
                            <img src="<?php the_sub_field("with_befit_repeater__sub_img_1"); ?>" alt="">
                        </div>

                    </div>
                </div>
                <div class="col-4">
                    <div class="with-befit-section-repeater-content-2">

                        <div class="with-befit-section-repeater-tittle-1">
                            <?php the_sub_field("with_befit_repeater__sub_titte_2"); ?>
                        </div>

                        <div class="with-befit-section-repeater-con-1">
                            <?php the_sub_field("with_befit_repeater__sub_content_2"); ?>
                        </div>


                        <div class="with-befit-repeater-img-1">
                            <img src="<?php the_sub_field("with_befit_repeater__sub_img_2"); ?>" alt="">
                        </div>

                    </div>
                </div>
            </div>
            <div class="row second">


                <div class="col-4">
                    <div class="with-befit-section-repeater-content-2">
                        <div class="with-befit-section-repeater-tittle-1">
                            <?php the_sub_field("with_befit_repeater__sub_titte_3"); ?>
                        </div>
                        <div class="with-befit-section-repeater-con-1">
                            <?php the_sub_field("with_befit_repeater__sub_content_3"); ?>
                        </div>

                        <div class="with-befit-repeater-img-2">
                            <img src="<?php the_sub_field("with_befit_repeater__sub_img_3"); ?>" alt="">
                        </div>

                    </div>
                </div>
                <div class="col-4">
                    <div class="with-befit-section-repeater-content-2">

                        <div class="with-befit-section-repeater-tittle-1">
                            <?php the_sub_field("with_befit_repeater__sub_titte_4"); ?>
                        </div>

                        <div class="with-befit-section-repeater-con-1">
                            <?php the_sub_field("with_befit_repeater__sub_content_4"); ?>
                        </div>


                        <div class="with-befit-repeater-img-3">
                            <img src="<?php the_sub_field("with_befit_repeater__sub_img_4"); ?>" alt="">
                        </div>

                    </div>
                </div>
                <div class="col-4">
                    <div class="with-befit-section-repeater-content-2">

                        <div class="with-befit-section-repeater-tittle-1">
                            <?php the_sub_field("with_befit_repeater__sub_titte_5"); ?>
                        </div>

                        <div class="with-befit-section-repeater-con-1">
                            <?php the_sub_field("with_befit_repeater__sub_content_5"); ?>
                        </div>


                        <div class="with-befit-repeater-img-4">
                            <img src="<?php the_sub_field("with_befit_repeater__sub_img_5"); ?>" alt="">
                        </div>

                    </div>
                </div>
            </div>
        </div>
        <?php endwhile; ?>
        <?php endif; ?>


        <div class="section-2">

            <div class="_with_befit_section_2_tittle-1 " data-aos="fade-right"
     data-aos-offset="300"
     data-aos-easing="ease-in-sine">
                <img src="<?php the_field("_with_befit_section_2_tittle"); ?>" alt="">
            </div>
            <div class="_with_befit_section_2_tittle-2">
                <h1><?php the_field("_with_befit_section_2_tittle_2"); ?></h1>
            </div>


            <?php if (have_rows('_with_befit_section_2_repeater')): ?>
            <?php while (have_rows('_with_befit_section_2_repeater')): the_row(); ?>
            <div class="12-activties-content " data-aos="zoom-out-up">
                <div class="12-activites-row-1">
                    <img src="				                                       <?php the_sub_field("_with_befit_section_2_repeater_img_1"); ?>"
                        alt="">
                    <h3><?php the_sub_field("_with_befit_section_2_repeater_content_1"); ?></h3>
                </div>


                <div class="12-activites-row-2">
                    <img src="<?php the_sub_field("_with_befit_section_2_repeater_img_2"); ?>" alt="">
                    <h3><?php the_sub_field("_with_befit_section_2_repeater_content_2"); ?></h3>
                </div>


                <div class="12-activites-row-3">
                    <img src="				                                       <?php the_sub_field("_with_befit_section_2_repeater_img_3"); ?>"
                        alt="">
                    <h3><?php the_sub_field("_with_befit_section_2_repeater_content_3"); ?></h3>
                </div>


                <div class="12-activites-row-4">
                    <img src="				                                        <?php the_sub_field("_with_befit_section_2_repeater_img_4"); ?>"
                        alt="">
                    <h3><?php the_sub_field("_with_befit_section_2_repeater_content_4"); ?></h3>
                </div>


                <div class="12-activites-row-5">
                    <img src="				                                       <?php the_sub_field("_with_befit_section_2_repeater_img_5"); ?>"
                        alt="">
                    <h3><?php the_sub_field("_with_befit_section_2_repeater_content_5"); ?></h3>
                </div>

                <div class="12-activites-row-6">
                    <img src="				                                       <?php the_sub_field("_with_befit_section_2_repeater_img_6"); ?>"
                        alt="">
                    <h3><?php the_sub_field("_with_befit_section_2_repeater_content_6"); ?></h3>
                </div>

                <div class="12-activites-row-7">
                    <img src="				                                       <?php the_sub_field("_with_befit_section_2_repeater_img_7"); ?>"
                        alt="">
                    <h3><?php the_sub_field("_with_befit_section_2_repeater_content_7"); ?></h3>
                </div>
            </div>

            <div class="12-activties-content"data-aos="zoom-out-up">
                <div class="12-activites-row-8">
                    <img src="				                                       <?php the_sub_field("_with_befit_section_2_repeater_img_8"); ?>"
                        alt="">
                    <h3><?php the_sub_field("_with_befit_section_2_repeater_content_8"); ?></h3>
                </div>


                <div class="12-activites-row-9">
                    <img src="<?php the_sub_field("_with_befit_section_2_repeater_img_9"); ?>" alt="">
                    <h3><?php the_sub_field("_with_befit_section_2_repeater_content_9"); ?></h3>
                </div>


                <div class="12-activites-row-10">
                    <img src="				                                       <?php the_sub_field("_with_befit_section_2_repeater_img_10"); ?>"
                        alt="">
                    <h3><?php the_sub_field("_with_befit_section_2_repeater_content_10"); ?></h3>
                </div>


                <div class="12-activites-row-11">
                    <img src="				                                        <?php the_sub_field("_with_befit_section_2_repeater_img_11"); ?>"
                        alt="">
                    <h3><?php the_sub_field("_with_befit_section_2_repeater_content_11"); ?></h3>
                </div>


                <div class="12-activites-row-12">
                    <img src="				                                       <?php the_sub_field("_with_befit_section_2_repeater_img_12"); ?>"
                        alt="">
                    <h3><?php the_sub_field("_with_befit_section_2_repeater_content_12"); ?></h3>
                </div>

                <div class="12-activites-row-13">
                    <img src="				                                       <?php the_sub_field("_with_befit_section_2_repeater_img_13"); ?>"
                        alt="">
                    <h3><?php the_sub_field("_with_befit_section_2_repeater_content_13"); ?></h3>
                </div>

                <div class="12-activites-row-14">
                    <img src="				                                       <?php the_sub_field("_with_befit_section_2_repeater_img_14"); ?>"
                        alt="">
                    <h3><?php the_sub_field("_with_befit_section_2_repeater_content_14"); ?></h3>
                </div>
            </div>
            <?php endwhile; ?>
            <?php endif; ?>

        </div>

        <div class="section-3">
            <div class="section-3-tittle">
                <?php the_field("section_3_tlttle"); ?>
            </div>

            <div class="row">
                <div class="col-4">
                    <div class="shop-bag">
                        <div class="stayfit"
                            style="background-image: url('<?php the_field("section_3_left_img"); ?>');">
                            <?php the_field("section_3__left_content"); ?>
                        </div>

                    </div>
                </div>

                <div class="col-4">
                    <div class="free-delivery"
                        style="background-image: url('<?php the_field("section_3_right__img"); ?>');">
                        <?php the_field("section_3__right_content"); ?>
                    </div>
                </div>
            </div>


        </div>

<div class="box">
   
</div>
<div id="mySection"></div>

        <div class="section-4">
            <div class="cloths-slider">
                <?php if (have_rows('section_4_repeater')) : ?>
                        <?php while (have_rows('section_4_repeater')) : the_row(); ?>
                        <div class="home-lawsuit-section-repeater-description">
                            <div class=" cloths-img">
                                <img src="<?php the_sub_field("section_4_repeater_1");?>" alt="">
                              
                            </div>
                        </div>
                        <?php endwhile; ?>
                        <?php endif; ?>
            </div>
        </div>
    </div>
</div>


<script>
    jQuery(document).ready(function($) {
    var words = ["Your Journey to Fitness Starts Here...", "Transform Your Body, Transform Your Life...", "Where Strength Meets Dedication...", "Fitness That Fits Your Lifestyle..."];
    var index = 0;

    function changeWord() {
        $(".auto-change-text-withbefit").fadeOut(500, function() {
            index = (index + 1) % words.length;
            $(this).text(words[index]).fadeIn(500);
        });
    }

    setInterval(changeWord, 5000);
});


   jQuery('.cloths-slider').slick({
  slidesToShow: 4,
  slidesToScroll: 1,
  autoplay: true,
  autoplaySpeed: 15 00,
});



const colors = ["#abbfbe", "#282d45", "#fc4232", "#cfbbb8", "#7e677e"];

  let index = 0;
  const section = document.getElementById("mySection");

  setInterval(() => {
    section.style.backgroundColor = colors[index];
    index = (index + 1) % colors.length;
  }, 1500); // change every second
  
</script>


<?php endwhile;
endif; ?>
<?php get_footer()?>
<span class="green"></span>