<?php
/**

 * Template Name: Blog
 */
include('component/header.php');?>
<style>
ul.page-numbers {
    display: flex;
    justify-content: center; /* Center pagination */
    align-items: center;
    list-style: none;
    gap: 12px; /* space between items */
    padding: 12px 20px;
    margin: 30px auto;
    background: #a6ce3a;
    box-shadow: 0 3px 8px rgba(0, 0, 0, 0.1);
}

/* Page number links */
ul.page-numbers li a {
    display: inline-block;
    padding: 8px 14px;
    text-decoration: none;
    color: #fff;
    font-weight: 500;
    border-radius: 50%;
    transition: all 0.3s ease;
}

/* Active page */
ul.page-numbers li span.current {
    background: #fff;
    color: #a6ce3a;
    font-weight: bold;
    padding: 8px 14px;
    border-radius: 50%;
}

/* Hover effect */
ul.page-numbers li a:hover {
    background: #fff;
    color: #a6ce3a;
}

</style>
<div class="breadcrumb-area-new"
  style="background-image: url('<?php echo get_template_directory_uri(); ?>/img/banner/breadcrumb.png');">
  <div class="breadcrumb-overlay"></div>
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-12 col-md-10 text-center">
        <div class="breadcrumb-content">
          <h1 class="breadcrumb-title">
            <?php the_title();?>
          </h1>

          <ul class="breadcrumb-list">
            <li>
              <a href="<?php echo site_url('/'); ?>">Home</a>
            </li>
            <li>
              <?php the_title();?>
            </li>
          </ul>
        </div>
      </div>
    </div>
  </div>
</div>

<div class="blog-details-area pt-5 pd-4">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <?php 
                // Get current page number
                $paged = (get_query_var('paged')) ? get_query_var('paged') : ((get_query_var('page')) ? get_query_var('page') : 1);
                
                // WP_Query to get the latest blog posts with pagination
                $args = array(
                    'post_type' => 'post',
                    'posts_per_page' => 4,
                    'paged' => $paged
                );
                $query = new WP_Query($args);

                if($query->have_posts()):
                    while($query->have_posts()): $query->the_post();
                ?>
                <div class="single-blog-inner style-2">
                    <div class="thumb">
                        <?php if(has_post_thumbnail()): ?>
                            <img src="<?php the_post_thumbnail_url('full'); ?>" alt="<?php the_title(); ?>" />
                        <?php endif; ?>
                    </div>
                    <div class="details">
                        <ul class="blog-meta">
                            <li><i class="fa fa-user"></i> By <?php the_author(); ?></li>
                            <li><i class="fa fa-calendar"></i> <?php the_date(); ?></li>
                            <li><i class="fa fa-comment"></i> Comments(<?php echo get_comments_number(); ?>)</li>
                            <li><i class="fa fa-tags"></i> <?php the_category(', '); ?></li>
                        </ul>
                        <h2>
                            <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                        </h2>
                        <p><?php echo wp_trim_words(get_the_excerpt(), 20, '...'); ?></p>
                        <a class="btn btn-base" href="<?php the_permalink(); ?>">READ MORE</a>
                    </div>
                </div>
                <?php endwhile; ?>
                
                <!-- Pagination -->
                <div class="pagination-area text-center pt-4">
                    <?php
                    $big = 999999999;
                    echo paginate_links(array(
                        'base' => str_replace($big, '%#%', esc_url(get_pagenum_link($big))),
                        'format' => '?paged=%#%',
                        'current' => max(1, get_query_var('paged')),
                        'total' => $query->max_num_pages,
                        'prev_text' => '&laquo; Previous',
                        'next_text' => 'Next &raquo;',
                        'type' => 'list'
                    ));
                    ?>
                </div>
                
                <?php wp_reset_postdata(); ?>
                <?php else: ?>
                    <p>No blog posts found.</p>
                <?php endif; ?>
            </div>

            <div class="col-lg-4">
                <div class="sidebar-area">
                    <div class="widget widget_catagory">
                        <h4 class="widget-title">CATEGORIES<span class="dot"></span></h4>
                        <ul class="catagory-items">
                            <?php 
                            // Fetching categories dynamically
                            $categories = get_categories();
                            foreach($categories as $category): ?>
                                <li><a href="<?php echo get_category_link($category->term_id); ?>"><?php echo $category->name; ?> <i class="fa fa-arrow-right"></i></a></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>

                    <div class="widget widget-recent-post">
                        <h4 class="widget-title">RECENT POST<span class="dot"></span></h4>
                        <ul>
                            <?php 
                            // Fetching recent posts dynamically
                            $recent_posts = wp_get_recent_posts(array(
                                'numberposts' => 3, // Limit to 3 recent posts
                                'post_status' => 'publish',
                            ));
                            foreach($recent_posts as $post): ?>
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
                                            <p><i class="fa fa-calendar"></i> <?php echo get_the_date('', $post['ID']); ?></p>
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
include('component/footer.php');
?>
