<?php include 'header.php'; ?>

<!-- Hero Section with Moving Text -->
<section class="hero">
    <div class="hero-overlay"></div>
    <div class="hero-content hidden">
        <h4 style="color:var(--neon-pink); letter-spacing:3px;">WELCOME TO THE FUTURE</h4>
        <h1>Turning Imagination<br>Into Reality</h1>
        <p class="typing-text">We create Videos | Logos | Websites | Brands</p>
        <br><br>
        <div style="display:flex; gap:20px; justify-content:center; align-items:center; flex-wrap:wrap; margin-top:30px;">
            <a href="services.php" class="btn-neon"><span>Explore Services</span></a>
            <a href="portfolio.php" class="btn-neon" style="background: linear-gradient(45deg, var(--neon-pink), #a012d4); box-shadow: 0 0 20px rgba(188, 19, 254, 0.4);"><span>View Work</span></a>
        </div>
    </div>
</section>

<!-- Marquee Bar -->
<div class="marquee">
    <div class="marquee-content">
        VIDEO EDITING &nbsp; • &nbsp; GRAPHIC DESIGN &nbsp; • &nbsp; 3D MODELING &nbsp; • &nbsp; VFX &nbsp; • &nbsp; WEB DEVELOPMENT &nbsp; • &nbsp; BRANDING &nbsp; • &nbsp; LOGO DESIGN &nbsp; • &nbsp; ANIMATION &nbsp; • &nbsp;
        VIDEO EDITING &nbsp; • &nbsp; GRAPHIC DESIGN &nbsp; • &nbsp; 3D MODELING &nbsp; • &nbsp; VFX &nbsp; • &nbsp; WEB DEVELOPMENT &nbsp; • &nbsp; BRANDING &nbsp; • &nbsp; LOGO DESIGN &nbsp; • &nbsp; ANIMATION &nbsp; • &nbsp;
    </div>
</div>

<!-- Our Expertise Section -->
<section class="container">
    <h2 class="section-title hidden" data-text="Our Expertise">Our Expertise</h2>
    <p class="text-center hidden" style="color:#888; margin-bottom:50px; font-size:1.1rem;">Discover our premium creative services designed to elevate your brand</p>
    
    <div class="grid">
        <?php
        $sql = "SELECT * FROM services LIMIT 6"; 
        $result = $conn->query($sql);
        $dummy_imgs = [
            'https://images.unsplash.com/photo-1574717024653-61fd2cf4d44c?auto=format&fit=crop&w=600&q=80',
            'https://images.unsplash.com/photo-1626785774573-4b799312afc2?auto=format&fit=crop&w=600&q=80',
            'https://images.unsplash.com/photo-1611162617474-5b21e879e113?auto=format&fit=crop&w=600&q=80',
            'https://images.unsplash.com/photo-1558655146-364adaf1fcc9?auto=format&fit=crop&w=600&q=80',
            'https://images.unsplash.com/photo-1551288049-bebda4e38f71?auto=format&fit=crop&w=600&q=80',
            'https://images.unsplash.com/photo-1561070791-2526d30994b5?auto=format&fit=crop&w=600&q=80'
        ];
        $i = 0;
        while($row = $result->fetch_assoc()):
            $img = $row['image'] && file_exists('uploads/'.$row['image']) ? 'uploads/'.$row['image'] : $dummy_imgs[$i % 6];
        ?>
        <div class="card hidden" style="transition-delay: <?php echo $i * 0.1; ?>s;">
            <img src="<?php echo htmlspecialchars($img); ?>" alt="<?php echo htmlspecialchars($row['title']); ?>" loading="lazy" onerror="this.onerror=null; this.src='<?php echo $dummy_imgs[$i % 6]; ?>';" style="width:100%; height:250px; object-fit:cover; display:block;">
            <div class="card-body">
                <h3><?php echo $row['title']; ?></h3>
                <p style="color:#aaa; font-size:0.95rem; line-height:1.6; margin:15px 0;"><?php echo substr($row['description'], 0, 100); ?>...</p>
                <div style="display:flex; justify-content:space-between; align-items:center; margin-top:25px;">
                    <span style="font-size:1.5rem; font-weight:bold; color:var(--neon-blue); font-family:var(--font-heading);">$<?php echo $row['price']; ?></span>
                    <a href="order.php?id=<?php echo $row['id']; ?>" style="color:var(--neon-pink); text-decoration:none; font-weight:600; transition:all 0.3s;">Order Now &rarr;</a>
                </div>
            </div>
        </div>
        <?php $i++; endwhile; ?>
    </div>
    <div class="text-center" style="margin-top:50px;">
        <a href="services.php" class="btn-neon"><span>View All Services</span></a>
    </div>
</section>

<!-- Image Gallery Section -->
<section class="container" style="background: rgba(255,255,255,0.02); padding:100px 10%;">
    <h2 class="section-title hidden" data-text="Our Gallery">Our Gallery</h2>
    <p class="text-center hidden" style="color:#888; margin-bottom:50px; font-size:1.1rem;">A glimpse into our creative world</p>
    
    <div class="image-gallery">
        <div class="gallery-item hidden">
            <img src="https://images.unsplash.com/photo-1535016120720-40c6874c3b1c?auto=format&fit=crop&w=600&q=80" alt="Creative Work" loading="lazy" onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1550751827-4bd374c3f58b?auto=format&fit=crop&w=600&q=80';" style="width:100%; height:100%; object-fit:cover; display:block;">
        </div>
        <div class="gallery-item hidden" style="transition-delay: 0.1s;">
            <img src="https://images.unsplash.com/photo-1542751371-adc38448a05e?auto=format&fit=crop&w=600&q=80" alt="Creative Work" loading="lazy" onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1550751827-4bd374c3f58b?auto=format&fit=crop&w=600&q=80';" style="width:100%; height:100%; object-fit:cover; display:block;">
        </div>
        <div class="gallery-item hidden" style="transition-delay: 0.2s;">
            <img src="https://images.unsplash.com/photo-1626544827763-d516dce335ca?auto=format&fit=crop&w=600&q=80" alt="Creative Work" loading="lazy" onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1550751827-4bd374c3f58b?auto=format&fit=crop&w=600&q=80';" style="width:100%; height:100%; object-fit:cover; display:block;">
        </div>
        <div class="gallery-item hidden" style="transition-delay: 0.3s;">
            <img src="https://images.unsplash.com/photo-1558655146-364adaf1fcc9?auto=format&fit=crop&w=600&q=80" alt="Creative Work" loading="lazy" onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1550751827-4bd374c3f58b?auto=format&fit=crop&w=600&q=80';" style="width:100%; height:100%; object-fit:cover; display:block;">
        </div>
        <div class="gallery-item hidden" style="transition-delay: 0.4s;">
            <img src="https://images.unsplash.com/photo-1551288049-bebda4e38f71?auto=format&fit=crop&w=600&q=80" alt="Creative Work" loading="lazy" onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1550751827-4bd374c3f58b?auto=format&fit=crop&w=600&q=80';" style="width:100%; height:100%; object-fit:cover; display:block;">
        </div>
        <div class="gallery-item hidden" style="transition-delay: 0.5s;">
            <img src="https://images.unsplash.com/photo-1561070791-2526d30994b5?auto=format&fit=crop&w=600&q=80" alt="Creative Work" loading="lazy" onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1550751827-4bd374c3f58b?auto=format&fit=crop&w=600&q=80';" style="width:100%; height:100%; object-fit:cover; display:block;">
        </div>
        <div class="gallery-item hidden" style="transition-delay: 0.6s;">
            <img src="https://images.unsplash.com/photo-1574717024653-61fd2cf4d44c?auto=format&fit=crop&w=600&q=80" alt="Creative Work" loading="lazy" onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1550751827-4bd374c3f58b?auto=format&fit=crop&w=600&q=80';" style="width:100%; height:100%; object-fit:cover; display:block;">
        </div>
        <div class="gallery-item hidden" style="transition-delay: 0.7s;">
            <img src="https://images.unsplash.com/photo-1626785774573-4b799312afc2?auto=format&fit=crop&w=600&q=80" alt="Creative Work" loading="lazy" onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1550751827-4bd374c3f58b?auto=format&fit=crop&w=600&q=80';" style="width:100%; height:100%; object-fit:cover; display:block;">
        </div>
    </div>
</section>

<!-- Recent Works Section -->
<section class="container">
    <h2 class="section-title hidden" data-text="Recent Works">Recent Works</h2>
    <p class="text-center hidden" style="color:#888; margin-bottom:50px; font-size:1.1rem;">Showcasing our latest creative projects</p>
    
    <div class="grid">
        <div class="card hidden">
            <img src="https://images.unsplash.com/photo-1535016120720-40c6874c3b1c?auto=format&fit=crop&w=600&q=80" alt="Neon Cyberpunk" loading="lazy" onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1550751827-4bd374c3f58b?auto=format&fit=crop&w=600&q=80';" style="width:100%; height:250px; object-fit:cover; display:block;">
            <div class="card-body">
                <h3>Neon Cyberpunk</h3>
                <p style="color:var(--neon-blue); font-weight:600; margin-top:10px;">Logo Design</p>
                <p style="color:#aaa; margin-top:10px; font-size:0.9rem;">Futuristic logo design with neon aesthetics</p>
            </div>
        </div>
        <div class="card hidden" style="transition-delay: 0.2s;">
            <img src="https://images.unsplash.com/photo-1542751371-adc38448a05e?auto=format&fit=crop&w=600&q=80" alt="Gaming Montage" loading="lazy" onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1550751827-4bd374c3f58b?auto=format&fit=crop&w=600&q=80';" style="width:100%; height:250px; object-fit:cover; display:block;">
            <div class="card-body">
                <h3>Gaming Montage</h3>
                <p style="color:var(--neon-blue); font-weight:600; margin-top:10px;">Video Editing</p>
                <p style="color:#aaa; margin-top:10px; font-size:0.9rem;">High-energy gaming video compilation</p>
            </div>
        </div>
        <div class="card hidden" style="transition-delay: 0.4s;">
            <img src="https://images.unsplash.com/photo-1626544827763-d516dce335ca?auto=format&fit=crop&w=600&q=80" alt="Crypto App UI" loading="lazy" onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1550751827-4bd374c3f58b?auto=format&fit=crop&w=600&q=80';" style="width:100%; height:250px; object-fit:cover; display:block;">
            <div class="card-body">
                <h3>Crypto App UI</h3>
                <p style="color:var(--neon-blue); font-weight:600; margin-top:10px;">UI/UX Design</p>
                <p style="color:#aaa; margin-top:10px; font-size:0.9rem;">Modern cryptocurrency application interface</p>
            </div>
        </div>
    </div>
    <div class="text-center" style="margin-top:50px;">
        <a href="portfolio.php" class="btn-neon"><span>View Full Portfolio</span></a>
    </div>
</section>

<!-- Features Section -->
<section class="container" style="background: rgba(255,255,255,0.02); padding:100px 10%;">
    <h2 class="section-title hidden" data-text="Why Choose Us">Why Choose Us</h2>
    <p class="text-center hidden" style="color:#888; margin-bottom:60px; font-size:1.1rem;">What makes us the best choice for your creative needs</p>
    
    <div class="grid">
        <div class="feature-card hidden">
            <i class="fas fa-rocket feature-icon"></i>
            <h3 style="color:var(--neon-blue); margin-bottom:15px; font-family:var(--font-heading);">Fast Delivery</h3>
            <p style="color:#aaa; line-height:1.8;">We deliver high-quality work within your deadline, every time.</p>
        </div>
        <div class="feature-card hidden" style="transition-delay: 0.2s;">
            <i class="fas fa-star feature-icon"></i>
            <h3 style="color:var(--neon-blue); margin-bottom:15px; font-family:var(--font-heading);">Premium Quality</h3>
            <p style="color:#aaa; line-height:1.8;">Top-tier creative work that stands out from the competition.</p>
        </div>
        <div class="feature-card hidden" style="transition-delay: 0.4s;">
            <i class="fas fa-users feature-icon"></i>
            <h3 style="color:var(--neon-blue); margin-bottom:15px; font-family:var(--font-heading);">Expert Team</h3>
            <p style="color:#aaa; line-height:1.8;">Skilled professionals with years of industry experience.</p>
        </div>
        <div class="feature-card hidden" style="transition-delay: 0.6s;">
            <i class="fas fa-headset feature-icon"></i>
            <h3 style="color:var(--neon-blue); margin-bottom:15px; font-family:var(--font-heading);">24/7 Support</h3>
            <p style="color:#aaa; line-height:1.8;">Round-the-clock customer support for all your needs.</p>
        </div>
    </div>
</section>

<!-- Stats Section -->
<section class="container">
    <h2 class="section-title hidden" data-text="Our Achievements">Our Achievements</h2>
    <div class="stats-grid">
        <div class="stat-card hidden">
            <div class="stat-number">500+</div>
            <div class="stat-label">Projects Completed</div>
        </div>
        <div class="stat-card hidden" style="transition-delay: 0.1s;">
            <div class="stat-number">200+</div>
            <div class="stat-label">Happy Clients</div>
        </div>
        <div class="stat-card hidden" style="transition-delay: 0.2s;">
            <div class="stat-number">50+</div>
            <div class="stat-label">Team Members</div>
        </div>
        <div class="stat-card hidden" style="transition-delay: 0.3s;">
            <div class="stat-number">10+</div>
            <div class="stat-label">Years Experience</div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="container" style="background: linear-gradient(135deg, rgba(0, 243, 255, 0.1), rgba(188, 19, 254, 0.1)); padding:100px 10%; border-radius:30px; margin:50px 10%; text-align:center;">
    <h2 class="section-title hidden" data-text="Ready to Start?">Ready to Start?</h2>
    <p class="hidden" style="color:#aaa; font-size:1.2rem; margin-bottom:40px; max-width:600px; margin-left:auto; margin-right:auto;">Let's bring your vision to life. Get in touch with us today!</p>
    <div style="display:flex; gap:20px; justify-content:center; flex-wrap:wrap;">
        <a href="contact.php" class="btn-neon hidden"><span>Contact Us</span></a>
        <a href="services.php" class="btn-neon hidden" style="background: linear-gradient(45deg, var(--neon-pink), #a012d4); box-shadow: 0 0 20px rgba(188, 19, 254, 0.4);"><span>View Services</span></a>
    </div>
</section>

<?php include 'footer.php'; ?>
