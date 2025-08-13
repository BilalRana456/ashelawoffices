<?php
// Case Result Slider
function icon_results()
{
    $args = array(
        'post_type' => 'icon',
        'post_status' => 'publish',
        'posts_per_page' => -1,
        'orderby' => 'date',
        'order' => 'ASC',
    );

    $loop = new WP_Query($args);
    while ($loop->have_posts()) : $loop->the_post();   ?>

    <!-- Slides-->
    <div class="swiper-slide lc-block">
        <a class="planning-block">
            <div class="planning-img">
                <?php the_post_thumbnail(); ?>
            </div>

            <h4 class="text-white mb-2"><?php echo rwmb_meta('spk_icon_title') ?></h4>
            <div>
                <p><?php echo rwmb_meta('spk_icon_text') ?></p>
            </div>
        </a>
    </div>
<?php
    endwhile;
    wp_reset_postdata();
}
add_shortcode('icon_results', 'icon_results');
?>

<?php
// Case Result Slider
function case_results()
{
    $args = array(
        'post_type' => 'case-results',
        'post_status' => 'publish',
        'posts_per_page' => -1,
        'orderby' => 'date',
        'order' => 'ASC',
    );

    $loop = new WP_Query($args);
    while ($loop->have_posts()) : $loop->the_post();   ?>
       

    <div class="swiper-slide lc-block">
        <div class="fact-point text-center">
            <div class="fact-point-img">
                <?php the_post_thumbnail(); ?>
            </div>
            <h6 class="text-light"><?php the_title(); ?>
            </h6>
        </div>
    </div>
<?php
    endwhile;
    wp_reset_postdata();
}
add_shortcode('case_results', 'case_results');
?>

<?php
// Our Attorney Slider
function our_attorney()
{
    $args = array(
        'post_type' => 'our-attorney',
        'post_status' => 'publish',
        'posts_per_page' => -1,
        'orderby' => 'date',
        'order' => 'ASC',
    );

    $loop = new WP_Query($args);
    while ($loop->have_posts()) : $loop->the_post();   ?>

        <div class="swiper-slide">
            <div class="item">
                <?php echo get_the_post_thumbnail(); ?>
                <div class="member-detail text-light">
                 <h5 class=" fw-normal"><?php the_title(); ?></h5>
                <p>(<?php echo rwmb_meta('spk_attorney_designation') ?>)</p>
                <a href="<?php echo rwmb_meta('spk_attorney_profile_link') ?>" class="red-btn arrow mt-4">View Profile</a>
                </div>
            </div>
        </div>
<?php
    endwhile;
    wp_reset_postdata();
}
add_shortcode('our_attorney', 'our_attorney');
?>

<?php
// Practice area Slider
function practice_areas()
{
    $args = array(
        'post_type' => 'home_practice',
        'post_status' => 'publish',
        'posts_per_page' => -1,
        'orderby' => 'date',
        'order' => 'ASC',
    );

    $loop = new WP_Query($args);
    while ($loop->have_posts()) : $loop->the_post();   ?>

        <div class="swiper-slide">
            <div class="practice-block">
                <?php echo get_the_post_thumbnail(); ?>
                <div class="practice-block-text" editable="rich">
                    <h4 class="text-dark"><?php the_title(); ?></h4>
                </div>
            </div>
        </div>
<?php
    endwhile;
    wp_reset_postdata();
}
add_shortcode('practice_areas', 'practice_areas');
?>

<?php
// Testimonial Slider
function testimonials()
{
    $args = array(
        'post_type' => 'testimonials',
        'post_status' => 'publish',
        'posts_per_page' => -1,
        'orderby' => 'date',
        'order' => 'ASC',
    );

    $loop = new WP_Query($args);
    while ($loop->have_posts()) : $loop->the_post();   ?>

        <div class="swiper-slide">
            <div class="item">
                <p class="pb-2"><img src="<?php echo get_home_url(); ?>/wp-content/uploads/2023/12/Coma-1.png" alt="" class="first-comma"><?php the_content(); ?><img src="<?php echo get_home_url(); ?>/wp-content/uploads/2023/12/Coma-1.png" alt="" class="last-comma"></p>
                <h6 class="text-secondary text-uppercase"><?php the_title(); ?></h6>
            </div>
        </div>
<?php
    endwhile;
    wp_reset_postdata();
}
add_shortcode('testimonials', 'testimonials');
?>

<?php
// Blog post Slider
function blog_post()
{

    $WordLimit = 28;
    $args = array(
        'post_type' => 'post',
        'post_status' => 'publish',
        'posts_per_page' => 3,
        'orderby' => 'date',
        'order' => 'DESC',
    );

    $loop = new WP_Query($args);
    while ($loop->have_posts()) : $loop->the_post();   ?>

        <div class="swiper-slide">
            <div class="item">
                <a href="<?php echo get_the_permalink(); ?>"> <?php echo get_the_post_thumbnail(); ?></a>
                <h5 class="mt-3"><?php the_title(); ?></h5>
                <!-- <hr> -->
                <div class="post-date">
                   <i class="fa-solid fa-calendar-days"></i> <?php echo get_the_date(); ?>
                </div>
                <p><?php echo SPK_Excerpt($WordLimit) ?></p>
                <a class="read-more" href="<?php echo get_the_permalink(); ?>">Read More</a>
            </div>
        </div>
<?php
    endwhile;
    wp_reset_postdata();
}
add_shortcode('blog_post', 'blog_post');
?>

<?php
// accolades Slider
function accolades()
{
    $args = array(
        'post_type' => 'accolades',
        'post_status' => 'publish',
        'posts_per_page' => -1,
        'orderby' => 'date',
        'order' => 'ASC',
    );

    $loop = new WP_Query($args);
    while ($loop->have_posts()) : $loop->the_post();   ?>

        <div class="swiper-slide">
            <div class="item">
                <a href="<?php echo rwmb_meta('spk_accolade_link') ?>" target="_blank"> <?php echo get_the_post_thumbnail(); ?></a>
            </div>
        </div>
<?php
    endwhile;
    wp_reset_postdata();
}
add_shortcode('accolades', 'accolades');
?>

<?php
// Case Tab Section
function tabs_section()
{
    $args = array(
        'post_type' => 'tab-section',
        'post_status' => 'publish',
        'posts_per_page' => -1,
        'orderby' => 'date',
        'order' => 'ASC',
    );
?>
    <!-- <div class="service_section"> -->
        <ul class="nav nav-tabs" id="myTab" role="tablist">
            <?php
            $loop = new WP_Query($args);
            $i = 1;
            while ($loop->have_posts()) : $loop->the_post();   ?>
                <li class="nav-item" role="presentation">
                    <button class="nav-link <?= $i === 1 ? 'active' : '' ?>" id="home-tab<?php echo $i ?>" data-bs-toggle="tab" data-bs-target="#tab<?php echo $i ?>" type="button" role="tab" aria-controls="home" aria-selected="true"><?php the_title(); ?></button>
                </li>
            <?php
                $i++;
            endwhile;
            ?>
        </ul>
        <!-- <div class="tab-content pt-5" id="myTabContent"> -->

        <div class="tab-content" id="myTabContent">
                
        <?php
            $loop = new WP_Query($args);
            $h = 1;
            while ($loop->have_posts()) : $loop->the_post();   ?>
            	<div class="tab-pane fade <?= $h === 1 ? 'active show' : '' ?>" id="tab<?php echo $h ?>" role="tabpanel" aria-labelledby="home-tab<?php echo $h ?>">
                    <div class="row g-0">
                        <div class="col-lg-6">
                            <div class="text-tab-block" >
                                <div class="content">
                                    <?the_content()?>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="lc-block tab-img-block Image-full-width h-100">
                                <?php the_post_thumbnail(); ?>
                            </div>
                        </div>
                    </div>
                   
            </div>
            <?php
            $h++;
            endwhile;
            ?>
        </div>
    <!-- </div> -->
<?
    wp_reset_postdata();
}
add_shortcode('tabs_section', 'tabs_section');
?>


<?php
// video Slider
function videos()
{
    $args = array(
        'post_type' => 'videos',
        'post_status' => 'publish',
        'posts_per_page' => -1,
        'orderby' => 'date',
        'order' => 'ASC',
    );

    $loop = new WP_Query($args);
    while ($loop->have_posts()) : $loop->the_post();   ?>

        <div class="swiper-slide">
            <div class="item">
                <?php echo spk_video_inner(); ?>
            </div>
        </div>
<?php
    endwhile;
    wp_reset_postdata();
}
add_shortcode('videos', 'videos');
?>



<?php
// video Slider
function locations()
{
    $args = array(
        'post_type' => 'locations',
        'post_status' => 'publish',
        'posts_per_page' => -1,
        'orderby' => 'date',
        'order' => 'ASC',
    );

    $loop = new WP_Query($args);
    while ($loop->have_posts()) : $loop->the_post();   ?>

        <div class="swiper-slide">           
             <div class="contact-info text-start mb-4 mb-lg-0">
                <div class=" mb-4">
                    <div>
                        <h6 class="text-uppercase text-white"><?php the_title(); ?></h6>
                        <hr >
                    </div>
                </div>
                <div class=" d-flex">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-geo-alt" viewBox="0 0 16 16" >
                            <path d="M12.166 8.94c-.524 1.062-1.234 2.12-1.96 3.07A31.493 31.493 0 0 1 8 14.58a31.481 31.481 0 0 1-2.206-2.57c-.726-.95-1.436-2.008-1.96-3.07C3.304 7.867 3 6.862 3 6a5 5 0 0 1 10 0c0 .862-.305 1.867-.834 2.94zM8 16s6-5.686 6-10A6 6 0 0 0 2 6c0 4.314 6 10 6 10z" ></path>
                            <path d="M8 8a2 2 0 1 1 0-4 2 2 0 0 1 0 4zm0 1a3 3 0 1 0 0-6 3 3 0 0 0 0 6z" ></path>
                        </svg>
                        <p  class="text-light text-break">
                            <!-- <strong class="text-primary">Address:</strong><br> -->
                        <?php echo rwmb_meta('spk_attorney_address') ?></p>
                </div>
                <div class=" ph-clr">
                    <div class="py-2" >
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-telephone" viewBox="0 0 16 16">
                            <path d="M3.654 1.328a.678.678 0 0 0-1.015-.063L1.605 2.3c-.483.484-.661 1.169-.45 1.77a17.568 17.568 0 0 0 4.168 6.608 17.569 17.569 0 0 0 6.608 4.168c.601.211 1.286.033 1.77-.45l1.034-1.034a.678.678 0 0 0-.063-1.015l-2.307-1.794a.678.678 0 0 0-.58-.122l-2.19.547a1.745 1.745 0 0 1-1.657-.459L5.482 8.062a1.745 1.745 0 0 1-.46-1.657l.548-2.19a.678.678 0 0 0-.122-.58L3.654 1.328zM1.884.511a1.745 1.745 0 0 1 2.612.163L6.29 2.98c.329.423.445.974.315 1.494l-.547 2.19a.678.678 0 0 0 .178.643l2.457 2.457a.678.678 0 0 0 .644.178l2.189-.547a1.745 1.745 0 0 1 1.494.315l2.306 1.794c.829.645.905 1.87.163 2.611l-1.034 1.034c-.74.74-1.846 1.065-2.877.702a18.634 18.634 0 0 1-7.01-4.42 18.634 18.634 0 0 1-4.42-7.009c-.362-1.03-.037-2.137.703-2.877L1.885.511z"></path>
                        </svg>
                        <p><strong class="text-primary">Phone:</strong> <a href="tel: <?php echo rwmb_meta('spk_attorney_contact_number') ?>" class="text-light"><?php echo rwmb_meta('spk_attorney_contact_number') ?></a></p>

                    </div>
                </div>
                <div class="">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-clock" viewBox="0 0 16 16">
                            <path d="M8 3.5a.5.5 0 0 0-1 0V9a.5.5 0 0 0 .252.434l3.5 2a.5.5 0 0 0 .496-.868L8 8.71V3.5z"></path>
                            <path d="M8 16A8 8 0 1 0 8 0a8 8 0 0 0 0 16zm7-8A7 7 0 1 1 1 8a7 7 0 0 1 14 0z"></path>
                        </svg>
                        <strong class="text-primary">Office Hours:</strong>
                        <p class="text-light"><?php echo rwmb_meta('spk_attorney_office_hours') ?></p>
                </div>
                <div class="home_map mb-4 mb-lg-0 pb-2 pb-lg-0">
                    <div id="my-fast-map" data-iframe-width="100%" data-iframe-height="430" data-iframe-src="<?php echo rwmb_meta('spk_attorneymap_link') ?>">
                       <a title="Click to activate map"><img src="<?php the_post_thumbnail_url(); ?>" alt="Click to activate map"></a>
                    </div>
                </div>
            </div>
        </div>
<?php
    endwhile;
    wp_reset_postdata();
}
add_shortcode('locations', 'locations');
?>
