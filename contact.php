<?php include 'header.php'; 

if(isset($_POST['send'])){
    $name = $conn->real_escape_string($_POST['name']);
    $email = $conn->real_escape_string($_POST['email']);
    $msg = $conn->real_escape_string($_POST['message']);
    
    $conn->query("INSERT INTO contacts (name, email, message) VALUES ('$name', '$email', '$msg')");
    echo "<script>alert('Message Sent Successfully! We will get back to you soon.');</script>";
}
?>

<div class="container" style="padding-top: 120px;">
    <h2 class="section-title hidden" data-text="Get In Touch">Get In Touch</h2>
    <p class="text-center hidden" style="color:#888; margin-bottom:50px; font-size:1.1rem;">Have a project in mind? Let's discuss how we can help bring it to life</p>

    <div style="display:grid; grid-template-columns: 1fr 1fr; gap: 60px; max-width: 1200px; margin: 0 auto;">
        <!-- Contact Form -->
        <div class="hidden">
            <div class="form-box">
                <h3 style="color:var(--neon-blue); font-family:var(--font-heading); margin-bottom:30px; text-align:center;">Send Us a Message</h3>
                <form method="POST">
                    <label><i class="fas fa-user"></i> Name</label>
                    <input type="text" name="name" required placeholder="Your Name">
                    
                    <label><i class="fas fa-envelope"></i> Email</label>
                    <input type="email" name="email" required placeholder="your.email@example.com">
                    
                    <label><i class="fas fa-comment"></i> Message</label>
                    <textarea name="message" rows="6" required placeholder="Tell us about your project..."></textarea>
                    
                    <button type="submit" name="send" class="btn-neon" style="width:100%; display:block; text-align:center; margin-top:10px;">
                        <span><i class="fas fa-paper-plane"></i> SEND MESSAGE</span>
                    </button>
                </form>
            </div>
        </div>

        <!-- Contact Info -->
        <div class="hidden" style="transition-delay: 0.2s;">
            <div style="background: var(--bg-card); backdrop-filter: blur(15px); padding: 40px; border-radius: 20px; border: 1px solid rgba(255, 255, 255, 0.1); height:fit-content;">
                <h3 style="color:var(--neon-blue); font-family:var(--font-heading); margin-bottom:30px;">Contact Information</h3>
                
                <div style="margin-bottom:30px;">
                    <div style="display:flex; align-items:center; margin-bottom:20px;">
                        <div style="width:50px; height:50px; background:rgba(0, 243, 255, 0.2); border-radius:50%; display:flex; align-items:center; justify-content:center; margin-right:20px;">
                            <i class="fas fa-map-marker-alt" style="color:var(--neon-blue); font-size:1.2rem;"></i>
                        </div>
                        <div>
                            <h4 style="color:white; margin-bottom:5px;">Address</h4>
                            <p style="color:#aaa; margin:0;">123 Creative Street<br>Digital City, DC 12345</p>
                        </div>
                    </div>

                    <div style="display:flex; align-items:center; margin-bottom:20px;">
                        <div style="width:50px; height:50px; background:rgba(188, 19, 254, 0.2); border-radius:50%; display:flex; align-items:center; justify-content:center; margin-right:20px;">
                            <i class="fas fa-phone" style="color:var(--neon-pink); font-size:1.2rem;"></i>
                        </div>
                        <div>
                            <h4 style="color:white; margin-bottom:5px;">Phone</h4>
                            <p style="color:#aaa; margin:0;">
                                <a href="tel:+923707750101" style="color:#aaa; text-decoration:none; transition:color 0.3s;">+92 370 7750101</a>
                            </p>
                        </div>
                    </div>

                    <div style="display:flex; align-items:center; margin-bottom:20px;">
                        <div style="width:50px; height:50px; background:rgba(0, 243, 255, 0.2); border-radius:50%; display:flex; align-items:center; justify-content:center; margin-right:20px;">
                            <i class="fas fa-envelope" style="color:var(--neon-blue); font-size:1.2rem;"></i>
                        </div>
                        <div>
                            <h4 style="color:white; margin-bottom:5px;">Email</h4>
                            <p style="color:#aaa; margin:0;">
                                <a href="mailto:abdullahaslam2005@gmail.com" style="color:#aaa; text-decoration:none; transition:color 0.3s;">abdullahaslam2005@gmail.com</a>
                            </p>
                        </div>
                    </div>

                    <div style="display:flex; align-items:center; margin-bottom:20px;">
                        <div style="width:50px; height:50px; background:rgba(37, 211, 102, 0.2); border-radius:50%; display:flex; align-items:center; justify-content:center; margin-right:20px;">
                            <i class="fab fa-whatsapp" style="color:#25D366; font-size:1.2rem;"></i>
                        </div>
                        <div>
                            <h4 style="color:white; margin-bottom:5px;">WhatsApp</h4>
                            <p style="color:#aaa; margin:0;">
                                <a href="https://wa.me/923707750101" target="_blank" style="color:#aaa; text-decoration:none; transition:color 0.3s;">+92 370 7750101</a>
                            </p>
                        </div>
                    </div>
                </div>

                <div style="margin-top:40px;">
                    <h4 style="color:white; margin-bottom:20px;">Follow Us</h4>
                    <div style="display:flex; gap:15px;">
                        <a href="#" style="width:45px; height:45px; background:rgba(0, 243, 255, 0.2); border-radius:50%; display:flex; align-items:center; justify-content:center; color:var(--neon-blue); text-decoration:none; transition:all 0.3s;">
                            <i class="fab fa-instagram"></i>
                        </a>
                        <a href="#" style="width:45px; height:45px; background:rgba(0, 243, 255, 0.2); border-radius:50%; display:flex; align-items:center; justify-content:center; color:var(--neon-blue); text-decoration:none; transition:all 0.3s;">
                            <i class="fab fa-twitter"></i>
                        </a>
                        <a href="#" style="width:45px; height:45px; background:rgba(0, 243, 255, 0.2); border-radius:50%; display:flex; align-items:center; justify-content:center; color:var(--neon-blue); text-decoration:none; transition:all 0.3s;">
                            <i class="fab fa-youtube"></i>
                        </a>
                        <a href="#" style="width:45px; height:45px; background:rgba(0, 243, 255, 0.2); border-radius:50%; display:flex; align-items:center; justify-content:center; color:var(--neon-blue); text-decoration:none; transition:all 0.3s;">
                            <i class="fab fa-linkedin"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Map Section -->
<section class="container" style="background: rgba(255,255,255,0.02); padding:80px 10%; margin-top:50px;">
    <h2 class="section-title hidden" data-text="Find Us">Find Us</h2>
    <div class="hidden" style="margin-top:40px; border-radius:20px; overflow:hidden; box-shadow: 0 20px 60px rgba(0, 243, 255, 0.2);">
        <div style="width:100%; height:400px; background:linear-gradient(135deg, rgba(0, 243, 255, 0.1), rgba(188, 19, 254, 0.1)); display:flex; align-items:center; justify-content:center; color:#aaa;">
            <div style="text-align:center;">
                <i class="fas fa-map-marked-alt" style="font-size:4rem; color:var(--neon-blue); margin-bottom:20px;"></i>
                <p style="font-size:1.2rem;">Interactive Map Coming Soon</p>
            </div>
        </div>
    </div>
</section>

<style>
    .form-box a:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 30px rgba(0, 243, 255, 0.3);
    }
    
    .container a[href^="tel:"]:hover,
    .container a[href^="mailto:"]:hover,
    .container a[href^="https://wa.me"]:hover {
        color: var(--neon-blue) !important;
        text-shadow: 0 0 10px var(--neon-blue);
    }
    
    .container a[href^="https://wa.me"]:hover {
        color: #25D366 !important;
        text-shadow: 0 0 10px #25D366;
    }
</style>

<?php include 'footer.php'; ?>
