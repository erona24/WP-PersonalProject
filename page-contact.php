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
    
    <div class="welcome-message">
        <h2>Send An Administrative Message</h2>
        <p style="color: #4a5568; margin-bottom: 25px;">Fill out the fields below, and an office representative will get back to your inquiry within 24–48 business hours.</p>
        
        <!-- ADDED ID HERE: id="stJudeContactForm" -->
        <form action="#" method="POST" id="stJudeContactForm" class="st-jude-theme-form">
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
    </div>
    
    <!-- RIGHT SIDE COLUMN -->
    <aside class="quick-notices">
        <h3>Campus Directory</h3>
        <ul>
            <li style="border-bottom: 1px solid #1a365d; padding: 15px 0;">
                <strong style="color: #d1a153; display: block; margin-bottom: 4px;">Main Administrative Office</strong>
                100 Academy Boulevard<br>Suite 200, Building A
            </li>
            <li style="border-bottom: 1px solid #1a365d; padding: 15px 0;">
                <strong style="color: #d1a153; display: block; margin-bottom: 4px;">Admissions & Records Contact</strong>
                <span>📞 Phone: (555) 019-2834</span><br><span>✉️ Email: admissions@stjude.edu</span>
            </li>
        </ul>
    </aside>
</main>

<!-- PREMIUM SUCCESS POP-UP MODAL ENGINE -->
<div id="contactSuccessModal" class="st-jude-modal-overlay">
    <div class="st-jude-modal-box">
        <div class="st-jude-modal-icon">✓</div>
        <h2>Inquiry Submitted Successfully</h2>
        <p>Thank you for reaching out to St. Jude Academic Institute. Your administrative ticket has been logged, and a registry officer will review your message within 24–48 business hours.</p>
        <button id="closeModalBtn" class="btn-primary" style="border: none; width: 100%; padding: 12px;">Return to Dashboard</button>
    </div>
</div>

<!-- JAVASCRIPT CODES FOR POPUP ANIMATION INTERACTION -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('stJudeContactForm');
    const modal = document.getElementById('contactSuccessModal');
    const closeBtn = document.getElementById('closeModalBtn');

    if(form && modal) {
        form.addEventListener('submit', function(e) {
            e.preventDefault(); // Stop page from refreshing instantly
            
            // Trigger popup layout
            modal.classList.add('is-active');
            
            // Clean up the form fields
            form.reset();
        });
    }

    if(closeBtn && modal) {
        closeBtn.addEventListener('click', function() {
            modal.classList.remove('is-active');
        });
    }
});
</script>

<?php get_footer(); ?>