<?php
/* Template Name: About Page */
get_header(); 
?>

<!-- INSTITUTIONAL HERO HEADER BLOCK -->
<section class="press-room-header">
    <div class="press-room-container">
        <span class="press-category-tag">St. Jude Profile</span>
        <h1>Our History, Mission & Values</h1>
        <p>Shaping visionary leaders, fostering academic brilliance, and driving regional innovation since 1994.</p>
    </div>
</section>

<!-- MAIN MULTI-COLUMN CONTENT LAYOUT -->
<main class="school-main-grid" style="margin-top: 50px;">
    
    <!-- LEFT SIDE: ACADEMIC PROGRAM OVERVIEWS & MISSION CONTENT -->
    <div class="welcome-message">
        <h2>About Our Institute</h2>
        
        <div class="entry-content">
            <p>Welcome to St. Jude Academic Institute. Founded on the principles of academic rigor, character development, and civic responsibility, our institution prepares students to navigate and lead in a complex, interconnected world.</p>
            
            <p>Our holistic approach ensures that students do not just absorb information, but learn how to critically synthesize data, collaborate effectively across disciplines, and solve real-world problems with ethical integrity.</p>
            
            <!-- CONNECTING DESIGN & CONTENT TO THE HOMEPAGE "DISCOVER OUR PROGRAMS" BUTTON -->
            <h3 style="color: #0c2340; margin-top: 35px; border-bottom: 2px solid #e2e8f0; padding-bottom: 8px;">Discover Our Academic Programs</h3>
            <p>We provide comprehensive educational tracks meticulously structured to ignite curiosity and foster deep disciplinary mastery:</p>
            
            <div style="margin-top: 20px;">
                <p><strong>🔹 Advanced STEM & Robotics Initiative</strong><br>
                A specialized, immersive track centered on multi-variable mathematics, algorithmic computer science logic, and structural mechanics. Students gain hands-on training inside our advanced laboratories.</p>
                
                <p><strong>🔹 Humanities & Global Leadership</strong><br>
                Designed for future diplomats, journalists, and legal scholars. This framework prioritizes persuasive editorial composition, extensive historical critique, and cross-cultural ethical philosophies.</p>
                
                <p><strong>🔹 Fine Arts & Creative Expression</strong><br>
                An environment dedicated to classical music theory, technical studio painting, and modern digital media layout methodologies, culminating in annual regional gallery showcase exhibitions.</p>
            </div>

            <!-- NEW BALANCING SECTION: ACADEMIC CALENDAR & PROCESS (Fills the space in image_c4e478.png) -->
            <h3 style="color: #0c2340; margin-top: 40px; border-bottom: 2px solid #e2e8f0; padding-bottom: 8px;">Admissions Timeline & Next Steps</h3>
            <p>Enrolling at St. Jude is a selective, structured process designed to identify driven candidates who will thrive in our rigorous academic environment. Review our baseline milestones below:</p>
            
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-top: 20px;">
                <div style="background: #f8fafc; padding: 15px; border-left: 3px solid #0c2340; border-radius: 4px;">
                    <strong style="color: #0c2340; display: block; margin-bottom: 5px;">1. Portfolio Submission</strong>
                    <p style="font-size: 0.9rem; margin: 0; color: #4a5568;">Submit complete prior academic transcripts, standardization metrics, and a personal statement essay.</p>
                </div>
                <div style="background: #f8fafc; padding: 15px; border-left: 3px solid #d1a153; border-radius: 4px;">
                    <strong style="color: #0c2340; display: block; margin-bottom: 5px;">2. Committee Evaluation</strong>
                    <p style="font-size: 0.9rem; margin: 0; color: #4a5568;">Our academic registry reviews student profiles to align placement options with designated program tracks.</p>
                </div>
            </div>

            <p style="margin-top: 20px;">Detailed orientation guidelines, prerequisite reading requirements, and uniform distribution schedules are issued directly to accepted households ahead of the matriculation term.</p>
            
            <!-- Dynamic WordPress text output fallback zone -->
            <?php if (have_posts()) : while (have_posts()) : the_post(); ?>
                <div class="wp-custom-dashboard-content" style="margin-top: 30px;">
                    <?php the_content(); ?>
                </div>
            <?php endwhile; endif; ?>
        </div>
    </div>
    
    <!-- RIGHT SIDE: DOUBLE CARD STACK TO BALANCE THE COLUMN HEIGHT PROFILE -->
    <div class="sidebar-stack-wrapper" style="display: flex; flex-direction: column; gap: 30px;">
        
        <!-- CARD 1: QUICK STATS SIDEBAR -->
        <aside class="quick-notices">
            <h3>Institutional Profile</h3>
            <ul>
                <li><strong>Established:</strong> September 1994</li>
                <li><strong>Accreditation:</strong> Board of Academic Excellence</li>
                <li><strong>Student Body:</strong> Co-educational, Grades 9-12</li>
                <li><strong>Faculty:</strong> 100% Certified Track Records</li>
                <li><strong>Campus Footprint:</strong> 45-Acre Modern Tech Hub</li>
            </ul>
        </aside>

        <!-- CARD 2: CORE PILLARS & ACADEMIC VALUE METRICS -->
        <aside class="quick-notices">
            <h3>Our Core Pillars</h3>
            <ul>
                <li><strong style="color: #d1a153; display: block; margin-bottom: 2px;">Academic Excellence</strong>Rigorous coursework structured around higher-order logical thinking profiles.</li>
                <li><strong style="color: #d1a153; display: block; margin-bottom: 2px;">Ethical Leadership</strong>Fostering responsibility, clear community values, and institutional integrity.</li>
                <li><strong style="color: #d1a153; display: block; margin-bottom: 2px;">Global Innovation</strong>Nurturing critical adaptation through specialized technology resources.</li>
            </ul>
        </aside>

        <!-- CARD 3: ENROLLMENT ADMISSIONS ACTION PORTAL PANEL -->
        <aside class="quick-notices" style="background-color: #ffffff; color: #0c2340; border-top: 4px solid #d1a153; border-left: none;">
            <h3 style="color: #0c2340; border-bottom: 1px solid #e2e8f0;">Join Our Campus</h3>
            <p style="font-size: 0.92rem; color: #4a5568; line-height: 1.5; margin: 0 0 15px 0;">Applications for the upcoming academic cycle are now active. Reach out to enrollment specialists to book a guided campus tour layout itinerary.</p>
            <a href="<?php echo site_url('/contact'); ?>" class="btn-primary" style="text-align: center; display: block; font-size: 0.8rem; padding: 10px 15px;">Contact Admissions</a>
        </aside>

    </div>
    
</main>

<?php get_footer(); ?>