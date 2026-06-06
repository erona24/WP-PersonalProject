<?php get_header(); ?>

<!-- DEFAULT FALLBACK CONTAINER -->
<main class="site-content" style="margin: 50px auto; max-width: 1200px; padding: 0 20px;">
    <div class="welcome-message" style="background: #ffffff; padding: 40px; border-radius: 6px; box-shadow: 0 4px 6px rgba(0,0,0,0.05);">
        
        <?php if (have_posts()) : while (have_posts()) : the_post(); ?>
            <h1 style="color: #0c2340; margin-top: 0; border-bottom: 2px solid #e2e8f0; padding-bottom: 10px;"><?php the_title(); ?></h1>
            <div class="entry-content" style="color: #4a5568; line-height: 1.7;">
                <?php the_content(); ?>
            </div>
        <?php endwhile; else : ?>
            <h1 style="color: #0c2340;">Page Not Found</h1>
            <p style="color: #4a5568;">Apologies, but the requested page content could not be found or loaded by the theme administration framework.</p>
        <?php endif; ?>
        
    </div>
</main>

<?php get_footer(); ?>