<footer style="background:#000; border-top:1px solid #222; margin-top:50px;">
        <div class="container grid" style="padding:60px 10%; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 40px;">
            <div>
                <h2 class="logo" style="margin-bottom:20px;">EDIXORA<span class="dot">.</span></h2>
                <p style="color:#666; line-height:1.8; margin-bottom:20px;">Turning Imagination Into Reality.<br>The #1 Choice for creators.</p>
                <div style="display:flex; gap:15px;">
                    <a href="#" style="width:40px; height:40px; background:rgba(0, 243, 255, 0.1); border-radius:50%; display:flex; align-items:center; justify-content:center; color:var(--neon-blue); text-decoration:none; transition:all 0.3s;">
                        <i class="fab fa-instagram"></i>
                    </a>
                    <a href="#" style="width:40px; height:40px; background:rgba(0, 243, 255, 0.1); border-radius:50%; display:flex; align-items:center; justify-content:center; color:var(--neon-blue); text-decoration:none; transition:all 0.3s;">
                        <i class="fab fa-twitter"></i>
                    </a>
                    <a href="#" style="width:40px; height:40px; background:rgba(0, 243, 255, 0.1); border-radius:50%; display:flex; align-items:center; justify-content:center; color:var(--neon-blue); text-decoration:none; transition:all 0.3s;">
                        <i class="fab fa-youtube"></i>
                    </a>
                    <a href="#" style="width:40px; height:40px; background:rgba(0, 243, 255, 0.1); border-radius:50%; display:flex; align-items:center; justify-content:center; color:var(--neon-blue); text-decoration:none; transition:all 0.3s;">
                        <i class="fab fa-linkedin"></i>
                    </a>
                </div>
            </div>
            <div>
                <h4 style="color:white; margin-bottom:20px; font-family:var(--font-heading);">Quick Links</h4>
                <a href="index.php" style="color:#888; display:block; text-decoration:none; margin-bottom:10px; transition:all 0.3s;">Home</a>
                <a href="services.php" style="color:#888; display:block; text-decoration:none; margin-bottom:10px; transition:all 0.3s;">Services</a>
                <a href="portfolio.php" style="color:#888; display:block; text-decoration:none; margin-bottom:10px; transition:all 0.3s;">Portfolio</a>
                <a href="about.php" style="color:#888; display:block; text-decoration:none; margin-bottom:10px; transition:all 0.3s;">About</a>
                <a href="contact.php" style="color:#888; display:block; text-decoration:none; transition:all 0.3s;">Contact</a>
            </div>
            <div>
                <h4 style="color:white; margin-bottom:20px; font-family:var(--font-heading);">Services</h4>
                <a href="services.php" style="color:#888; display:block; text-decoration:none; margin-bottom:10px; transition:all 0.3s;">Video Editing</a>
                <a href="services.php" style="color:#888; display:block; text-decoration:none; margin-bottom:10px; transition:all 0.3s;">Graphic Design</a>
                <a href="services.php" style="color:#888; display:block; text-decoration:none; margin-bottom:10px; transition:all 0.3s;">Web Development</a>
                <a href="services.php" style="color:#888; display:block; text-decoration:none; margin-bottom:10px; transition:all 0.3s;">Branding</a>
                <a href="services.php" style="color:#888; display:block; text-decoration:none; transition:all 0.3s;">3D Modeling</a>
            </div>
            <div>
                <h4 style="color:white; margin-bottom:20px; font-family:var(--font-heading);">Contact Info</h4>
                <p style="color:#888; margin-bottom:15px; line-height:1.8;">
                    <i class="fas fa-map-marker-alt" style="color:var(--neon-blue); margin-right:10px;"></i>
                    123 Creative Street, Digital City
                </p>
                <p style="color:#888; margin-bottom:15px;">
                    <i class="fas fa-phone" style="color:var(--neon-pink); margin-right:10px;"></i>
                    <a href="tel:+923707750101" style="color:#888; text-decoration:none;">+92 370 7750101</a>
                </p>
                <p style="color:#888; margin-bottom:15px;">
                    <i class="fas fa-envelope" style="color:var(--neon-blue); margin-right:10px;"></i>
                    <a href="mailto:abdullahaslam2005@gmail.com" style="color:#888; text-decoration:none;">abdullahaslam2005@gmail.com</a>
                </p>
                <p style="color:#888;">
                    <i class="fab fa-whatsapp" style="color:#25D366; margin-right:10px;"></i>
                    <a href="https://wa.me/923707750101" target="_blank" style="color:#888; text-decoration:none;">WhatsApp: +92 370 7750101</a>
                </p>
            </div>
        </div>
        <div class="text-center" style="padding:30px; color:#444; border-top:1px solid #111;">
            <p style="margin:0;">&copy; 2025 Edixora Creative Agency. All rights reserved.</p>
        </div>
    </footer>

    <a href="https://wa.me/923707750101" target="_blank" class="whatsapp-btn" title="WhatsApp: +92 370 7750101">
        <i class="fab fa-whatsapp"></i>
    </a>

    <script>
        // Scroll Animation Observer
        const observer = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('show');
                }
            });
        }, {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        });

        const hiddenElements = document.querySelectorAll('.hidden');
        hiddenElements.forEach((el) => observer.observe(el));

        // Smooth Scroll for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });

        // Smooth parallax effect for hero section (disabled to prevent text issues)
        // window.addEventListener('scroll', () => {
        //     const scrolled = window.pageYOffset;
        //     const hero = document.querySelector('.hero');
        //     if (hero && scrolled < window.innerHeight) {
        //         hero.style.transform = `translateY(${scrolled * 0.3}px)`;
        //     }
        // });

        // Add animation to stats numbers
        const animateValue = (element, start, end, duration) => {
            let startTimestamp = null;
            const step = (timestamp) => {
                if (!startTimestamp) startTimestamp = timestamp;
                const progress = Math.min((timestamp - startTimestamp) / duration, 1);
                const current = Math.floor(progress * (end - start) + start);
                element.textContent = current + '+';
                if (progress < 1) {
                    window.requestAnimationFrame(step);
                }
            };
            window.requestAnimationFrame(step);
        };

        const statObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting && !entry.target.classList.contains('animated')) {
                    entry.target.classList.add('animated');
                    const statNumber = entry.target.querySelector('.stat-number');
                    if (statNumber) {
                        const value = parseInt(statNumber.textContent);
                        statNumber.textContent = '0+';
                        animateValue(statNumber, 0, value, 2000);
                    }
                }
            });
        });

        document.querySelectorAll('.stat-card').forEach(card => {
            statObserver.observe(card);
        });

        // Image error handling - ensure all images load
        document.querySelectorAll('img').forEach(img => {
            // Set default fallback image
            const fallbackImg = 'https://images.unsplash.com/photo-1550751827-4bd374c3f58b?auto=format&fit=crop&w=600&q=80';
            
            img.addEventListener('error', function() {
                // Fallback to a default image if original fails
                if (!this.src.includes('placeholder') && this.src !== fallbackImg) {
                    this.src = fallbackImg;
                }
            });
            
            // Ensure images are visible with fade-in
            if (!img.complete) {
                img.style.opacity = '0';
                img.style.transition = 'opacity 0.5s ease';
            }
            
            img.addEventListener('load', function() {
                this.style.opacity = '1';
            });
            
            // If image is already loaded
            if (img.complete && img.naturalHeight !== 0) {
                img.style.opacity = '1';
            }
            
            // Force load check
            if (!img.complete) {
                const tempImg = new Image();
                tempImg.onload = function() {
                    img.style.opacity = '1';
                };
                tempImg.onerror = function() {
                    img.src = fallbackImg;
                };
                tempImg.src = img.src;
            }
        });
    </script>
</body>
</html>