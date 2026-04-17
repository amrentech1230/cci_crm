<?php
/**

 * Template Name: Blog Details
 */
include('component/header.php');?>
<style>
    ol li span {
    color: #565969;
    font-weight: 400;
    font-size: 13px;
    line-height: 32px;
}
</style>

<?php
$image_id = get_post_thumbnail_id();
$alt_text = get_post_meta($image_id, '_wp_attachment_image_alt', true);
?>
<div class="blog-details-area pt-5 pd-4">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="single-blog-inner style-2">
                    <?php if (have_posts()) : while (have_posts()) : the_post(); ?>
                    <div class="thumb">
                        <?php if (has_post_thumbnail()) : ?>
                            <img src="<?php the_post_thumbnail_url('full'); ?>" alt="<?php echo esc_attr($alt_text); ?>" />
                        <?php else : ?>
                            <img src="<?php echo get_template_directory_uri(); ?>/img/blog/default-image.png" alt="Default Image" />
                        <?php endif; ?>
                    </div>
                    <div class="details">
                        <ul class="blog-meta">
                            <li>
                                <i class="fa fa-user"></i> By <?php the_author(); ?>
                            </li>
                            <li>
                                <i class="fa fa-calendar"></i> <?php the_date('d F, Y'); ?>
                            </li>
                            <li>
                                <i class="fa fa-comment"></i> Comments(<?php comments_number('0', '1', '%'); ?>)
                            </li>
                            <li>
                                <i class="fa fa-tags"></i> <?php the_tags(); ?>
                            </li>
                        </ul>
                        <div class="col-md-12">
                            <h1><?php the_title(); ?></h1>
                            <p><?php the_content(); ?></p>
                        </div>
                    </div>
                    <?php endwhile; endif; ?>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="sidebar-area">
                    <div class="widget widget_catagory">
                        <h4 class="widget-title">CATEGORIES<span class="dot"></span>
                        </h4>
                        <ul class="catagory-items">
                            <?php $categories = get_categories(); 
                                foreach ($categories as $category) : 
                            ?>
                                <li><a href="<?php echo get_category_link($category->term_id); ?>"><?php echo $category->name; ?><i class="fa fa-arrow-right"></i></a></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>

                    <div class="widget widget-recent-post">
                        <h4 class="widget-title">
                            RECENT POST<span class="dot"></span>
                        </h4>
                        <ul>
                            <?php
                            $recent_posts = wp_get_recent_posts(array(
                                'numberposts' => 5,
                                'post_status' => 'publish',
                            ));
                            foreach ($recent_posts as $post) : ?>
                                <li>
                                    <div class="single-recent-post">
                                        <div class="thumb">
                                            <?php if (has_post_thumbnail($post['ID'])) : ?>
                                                <img src="<?php echo get_the_post_thumbnail_url($post['ID'], 'thumbnail'); ?>" alt="<?php echo $post['post_title']; ?>" />
                                            <?php else : ?>
                                                <img src="<?php echo get_template_directory_uri(); ?>/img/widget/default.png" alt="Default Image" />
                                            <?php endif; ?>
                                        </div>
                                        <div class="details">
                                        <h6>
                                            <a href="<?php echo get_permalink($post['ID']); ?>">
                                                <?php 
                                                    $full_title = $post['post_title'];
                                                    $short_title = mb_strimwidth($full_title, 0, 30, '...');
                                                    echo esc_html($short_title);
                                                ?>
                                            </a>
                                        </h6>
                                            <p><i class="fa fa-calendar"></i> <?php echo date('d F, Y', strtotime($post['post_date'])); ?></p>
                                        </div>
                                    </div>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>



<?php
include('component/footer.php');?>
