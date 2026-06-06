<?php get_header(); ?>

<!-- 1. ACADEMIC HERO BANNER -->
<section class="school-hero">
    <div class="hero-overlay">
        <h1>St. Jude Academic Institute</h1>
        <p>Fostering Excellence, Leadership, and Innovation Since 1994</p>
        <a href="<?php echo site_url('/about'); ?>" class="btn-primary">Discover Our Programs</a>
    </div>
</section>

<!-- 2. QUICK LINKS / FEATURES GRID -->
<section class="school-features">
    <div class="feature-card">
        <div class="icon">🎓</div>
        <h3>Academics</h3>
        <p>Explore our rigorous curriculum, specialized AP courses, and dedicated faculty tracks.</p>
    </div>
    <div class="feature-card">
        <div class="icon">⚽</div>
        <h3>Campus Life</h3>
        <p>Discover over 40 extracurricular clubs, championship athletics, and student government panels.</p>
    </div>
    <div class="feature-card">
        <div class="icon">🏛️</div>
        <h3>Admissions</h3>
        <p>Review our enrollment process, key calendar deadlines, and campus tour schedules.</p>
    </div>
</section>

<!-- 3. WELCOME & DYNAMIC DASHBOARD BLOCK -->
<main class="school-main-grid">
    <div class="welcome-message">
        <h2>Welcome from the Office of the Principal</h2>
        <p>At St. Jude, we believe in cultivating a safe, challenging, and inclusive learning ecosystem. Our dedicated educators challenge students to think critically, communicate effectively, and act with integrity in an ever-evolving global society.</p>
        
        <!-- Pulls any extra custom dashboard layout text here -->
        <?php if (have_posts()) : while (have_posts()) : the_post(); ?>
            <div class="dashboard-text">
                <?php the_content(); ?>
            </div>
        <?php endwhile; endif; ?>
    </div>
    
    <aside class="quick-notices">
        <h3>Important Notices</h3>
        <ul>
            <li><strong>June 15:</strong> Final Term Examinations Begin</li>
            <li><strong>June 22:</strong> Summer Camp Registration Deadline</li>
            <li><strong>July 01:</strong> Administrative Offices Closed</li>
        </ul>
    </aside>
</main>

<?php get_footer(); ?>
