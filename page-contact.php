<?php
/* Template Name: Contact Page */
get_header(); 
?>

<!-- INSTITUTIONAL CONTACT HERO HEADER BLOCK -->
<section class="press-room-header">
    <div class="press-room-container">
        <span class="press-category-tag">Inquiry Desk</span>
        <h1>Connect With St. Jude Today</h1>
        <p>Have operational questions about admissions, academic tracks, or campus operations? Reach out to our offices directly.</p>
    </div>
</section>

<!-- MAIN GRID BOX CONTAINER -->
<main class="school-main-grid" style="margin-top: 50px;">
    
    <!-- LEFT SIDE COLUMN: PREMIUM FORM PANEL INTERFACE -->
    <div class="welcome-message">
        <h2>Send An Administrative Message</h2>
        <p style="color: #4a5568; margin-bottom: 25px;">Fill out the fields below, and an admissions counselor or office representative will get back to your inquiry within 24–48 business hours.</p>
        
        <?php 
        /* 
         * PRO-TIP: If you plan to use a plugin like Contact Form 7 or WPForms later,
         * you can just paste its shortcode inside the WordPress editor page.
         * The loop below will render it automatically! If the page is empty, 
         * it falls back to our clean, coded form structure below.
         */
        $has_content = false;
        if (have_posts()) : while (have_posts()) : the_post();
            if (!empty(get_the_content())) {
                the_content();
                $has_content = true;
            }
        endwhile; endif;
        
        if (!$has_content) :
        ?>
        
        <!-- DEFAULT CUSTOM STYLED HTML INQUIRY FORM -->
        <form action="#" method="POST" class="st-jude-theme-form">
            <div class="form-row-group">
                <label for="contact_name">Full Name</label>
                <input type="text" id="contact_name" name="contact_name" placeholder="John Doe" required>
            </div>
            
            <div class="form-row-group">
                <label for="contact_email">Email Address</label>
                <input type="email" id="contact_email" name="contact_email" placeholder="johndoe@example.com" required>
            </div>
            
            <div class="form-row-group">
                <label for="contact_subject">Inquiry Subject</label>
                <input type="text" id="contact_subject" name="contact_subject" placeholder="Admissions & Enrollment Processing" required>
            </div>
            
            <div class="form-row-group">
                <label for="contact_message">Message Content</label>
                <textarea id="contact_message" name="contact_message" rows="6" placeholder="Type the explicit details of your inquiry here..." required></textarea>
            </div>
            
            <button type="submit" class="btn-primary" style="border: none; cursor: pointer; display: block; margin-top: 10px;">Submit Inquiry</button>
        </form>
        
        <?php endif; ?>
    </div>
    
    <!-- RIGHT SIDE COLUMN: DIRECT CONTACT DIRECTORY INFO BLOCKS -->
    <aside class="quick-notices">
        <h3>Campus Directory</h3>
        <ul>
            <li style="border-bottom: 1px solid #1a365d; padding: 15px 0;">
                <strong style="color: #d1a153; display: block; margin-bottom: 4px;">Main Administrative Office</strong>
                100 Academy Boulevard<br>
                Suite 200, Building A<br>
                Campus Center
            </li>
            <li style="border-bottom: 1px solid #1a365d; padding: 15px 0;">
                <strong style="color: #d1a153; display: block; margin-bottom: 4px;">Admissions & Records Contact</strong>
                <span>📞 Phone: (555) 019-2834</span><br>
                <span>✉️ Email: admissions@stjude.edu</span>
            </li>
            <li style="border-top: none; padding: 15px 0 5px 0;">
                <strong style="color: #d1a153; display: block; margin-bottom: 4px;">Operating Office Hours</strong>
                Monday – Friday: 8:00 AM – 4:00 PM<br>
                Saturday & Sunday: Closed
            </li>
        </ul>
    </aside>
    
</main>

<?php get_footer(); ?>