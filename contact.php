<?php 
require_once 'includes/db.php';

$success = false;
$error = '';

if($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = isset($_POST['name']) ? trim($conn->real_escape_string($_POST['name'])) : '';
    $email = isset($_POST['email']) ? trim($conn->real_escape_string($_POST['email'])) : '';
    $message = isset($_POST['message']) ? trim($conn->real_escape_string($_POST['message'])) : '';
    
    if(empty($name) || empty($email) || empty($message)) {
        $error = "Please fill in all mandatory fields.";
    } else {
        $stmt = $conn->prepare("INSERT INTO messages (name, email, message) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $name, $email, $message);
        if($stmt->execute()) {
            $success = true;
        } else {
            $error = "An error occurred while sending your message. Please try again later.";
        }
    }
}
include 'includes/header.php'; 
?>

<style>
    .contact-grid { display: grid; gap: 2rem; grid-template-columns: 1fr; }
    .form-row { display: grid; gap: 1.5rem; grid-template-columns: 1fr; margin-bottom: 1.5rem; }
    .contact-card, .form-card { padding: 1.5rem; }
    @media(min-width: 768px) {
        .contact-grid { grid-template-columns: 1fr 1.5fr; gap: 3rem; }
        .form-row { grid-template-columns: 1fr 1fr; }
        .contact-card, .form-card { padding: 3rem; }
    }
    @media(min-width: 1024px) {
        .contact-grid { grid-template-columns: 1fr 2fr; gap: 4rem; }
    }
</style>
<div class="container animate-fade-in" style="padding: 2rem 1rem; min-height: 70vh;">
    <div style="max-width: 1000px; margin: 0 auto;">
        <div style="text-align: center; margin-bottom: 4rem;">
            <span style="color: var(--primary); font-weight: 700; letter-spacing: 1px; text-transform: uppercase;">Get In Touch</span>
            <h1 class="title" style="margin-top: 0.5rem; margin-bottom: 1rem;">Contact Our Support Team</h1>
            <p style="color: var(--text-muted); font-size: 1.125rem; max-width: 600px; margin: 0 auto;">
                Whether you have a question about properties, our products, shipping logistics, or anything else, our team is ready to answer all your questions.
            </p>
        </div>

        <?php if($success): ?>
            <div class="alert alert-success animate-fade-in" style="display: flex; align-items: center; gap: 1rem;">
                <i class="fas fa-check-circle" style="font-size: 1.5rem;"></i>
                <div>
                    <strong>Message sent successfully!</strong>
                    <p style="margin: 0; font-size: 0.875rem;">Thank you for writing to us. We will respond at our earliest convenience.</p>
                </div>
            </div>
        <?php endif; ?>
        
        <?php if($error): ?>
            <div class="alert alert-error animate-fade-in"><i class="fas fa-exclamation-triangle"></i> <?php echo $error; ?></div>
        <?php endif; ?>

        <div class="contact-grid">
            <div class="contact-card" style="background: var(--surface); border-radius: var(--radius); box-shadow: 0 4px 6px rgba(0,0,0,0.05); height: fit-content;">
                <h3 style="margin-bottom: 2rem; font-size: 1.5rem;">Contact Information</h3>
                
                <div style="display: flex; flex-direction: column; gap: 2rem;">
                    <div style="display: flex; align-items: flex-start; gap: 1.25rem;">
                        <div style="width: 40px; height: 40px; background: rgba(79, 70, 229, 0.1); border-radius: 50%; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                            <i class="fas fa-map-marker-alt" style="color: var(--primary);"></i>
                        </div>
                        <div>
                            <strong style="display: block; margin-bottom: 0.25rem; color: var(--secondary);">Our Office</strong>
                            <p style="color: var(--text-muted); margin: 0; font-size: 0.875rem; line-height: 1.6;">123 Modern Street,<br>Suite 400<br>New York, NY 10001</p>
                        </div>
                    </div>
                    
                    <div style="display: flex; align-items: flex-start; gap: 1.25rem;">
                        <div style="width: 40px; height: 40px; background: rgba(79, 70, 229, 0.1); border-radius: 50%; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                            <i class="fas fa-phone-alt" style="color: var(--primary);"></i>
                        </div>
                        <div>
                            <strong style="display: block; margin-bottom: 0.25rem; color: var(--secondary);">Phone Line</strong>
                            <p style="color: var(--text-muted); margin: 0; font-size: 0.875rem;">+20 1066019765</p>
                        </div>
                    </div>
                    
                    <div style="display: flex; align-items: flex-start; gap: 1.25rem;">
                        <div style="width: 40px; height: 40px; background: rgba(79, 70, 229, 0.1); border-radius: 50%; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                            <i class="fas fa-envelope" style="color: var(--primary);"></i>
                        </div>
                        <div>
                            <strong style="display: block; margin-bottom: 0.25rem; color: var(--secondary);">Email Support</strong>
                            <p style="color: var(--text-muted); margin: 0; font-size: 0.875rem;">support@nxtstore.com<br>info@nxtstore.com</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="form-card" style="background: var(--surface); border-radius: var(--radius); box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);">
                <form action="contact.php" method="POST">
                    <h3 style="margin-bottom: 2rem; font-size: 1.5rem; color: var(--secondary);">Send a Message</h3>
                    
                    <div class="form-row">
                        <div class="form-group" style="margin-bottom: 0;">
                            <label for="name" style="color: var(--text); font-size: 0.875rem; margin-bottom: 0.5rem; display: block;">Your Name <span style="color: var(--error);">*</span></label>
                            <input type="text" id="name" name="name" class="form-control" required placeholder="Helmy" style="padding: 0.875rem;">
                        </div>
                        <div class="form-group" style="margin-bottom: 0;">
                            <label for="email" style="color: var(--text); font-size: 0.875rem; margin-bottom: 0.5rem; display: block;">Email Address <span style="color: var(--error);">*</span></label>
                            <input type="email" id="email" name="email" class="form-control" required placeholder="helmy@example.com" style="padding: 0.875rem;">
                        </div>
                    </div>
                    
                    <div class="form-group" style="margin-bottom: 2rem;">
                        <label for="message" style="color: var(--text); font-size: 0.875rem; margin-bottom: 0.5rem; display: block;">Your Message <span style="color: var(--error);">*</span></label>
                        <textarea id="message" name="message" class="form-control" required placeholder="How can we help you?" style="resize: vertical; min-height: 180px; padding: 1rem;"></textarea>
                    </div>
                    
                    <button type="submit" class="btn btn-primary btn-lg" style="width: 100%; padding: 1rem 1.5rem; font-size: 1.125rem;">
                        <i class="fas fa-paper-plane" style="margin-right: 0.5rem;"></i> Send Message
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
