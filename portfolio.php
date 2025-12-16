<?php include 'header.php'; ?>

<div class="container" style="padding-top: 120px;">
    <h2 class="section-title hidden" data-text="Our Latest Work">Our Latest Work</h2>
    <p class="text-center hidden" style="color:#888; margin-bottom:50px; font-size:1.1rem;">Explore our portfolio of creative excellence</p>
    
    <div class="grid">
        <?php
        $result = $conn->query("SELECT * FROM portfolio");
        $portfolio_images = [
            'https://images.unsplash.com/photo-1535016120720-40c6874c3b1c?auto=format&fit=crop&w=600&q=80',
            'https://images.unsplash.com/photo-1542751371-adc38448a05e?auto=format&fit=crop&w=600&q=80',
            'https://images.unsplash.com/photo-1626544827763-d516dce335ca?auto=format&fit=crop&w=600&q=80',
            'https://images.unsplash.com/photo-1558655146-364adaf1fcc9?auto=format&fit=crop&w=600&q=80',
            'https://images.unsplash.com/photo-1551288049-bebda4e38f71?auto=format&fit=crop&w=600&q=80',
            'https://images.unsplash.com/photo-1561070791-2526d30994b5?auto=format&fit=crop&w=600&q=80',
            'https://images.unsplash.com/photo-1574717024653-61fd2cf4d44c?auto=format&fit=crop&w=600&q=80',
            'https://images.unsplash.com/photo-1626785774573-4b799312afc2?auto=format&fit=crop&w=600&q=80',
            'https://images.unsplash.com/photo-1611162617474-5b21e879e113?auto=format&fit=crop&w=600&q=80'
        ];
        
        if($result->num_rows > 0):
            $i = 0;
            while($row = $result->fetch_assoc()):
                $img = !empty($row['image_url']) && file_exists('uploads/'.$row['image_url']) 
                    ? 'uploads/'.$row['image_url'] 
                    : $portfolio_images[$i % count($portfolio_images)];
        ?>
            <div class="card hidden" style="transition-delay: <?php echo ($i % 3) * 0.1; ?>s;">
                <div style="height:300px; overflow:hidden; position:relative;">
                    <img src="<?php echo $img; ?>" alt="<?php echo $row['title']; ?>" style="width:100%; height:100%; object-fit:cover;">
                    <div style="position:absolute; top:0; left:0; width:100%; height:100%; background:linear-gradient(to bottom, transparent, rgba(0,0,0,0.8)); opacity:0; transition:opacity 0.3s ease;" class="card-overlay"></div>
                    <div style="position:absolute; bottom:20px; left:20px; right:20px; opacity:0; transition:opacity 0.3s ease;">
                        <h3 style="color:white; margin-bottom:5px; font-family:var(--font-heading);"><?php echo $row['title']; ?></h3>
                        <span style="color:var(--neon-blue); font-size:0.9rem; font-weight:600;"><?php echo $row['category']; ?></span>
                    </div>
                </div>
            </div>
        <?php 
            $i++;
            endwhile;
        else:
        ?>
            <!-- Show dummy portfolio items if database is empty -->
            <?php 
            $dummy_portfolio = [
                ['title' => 'Neon Cyberpunk Logo', 'category' => 'Logo Design', 'img' => $portfolio_images[0]],
                ['title' => 'Gaming Montage Video', 'category' => 'Video Editing', 'img' => $portfolio_images[1]],
                ['title' => 'Crypto App UI Design', 'category' => 'UI/UX Design', 'img' => $portfolio_images[2]],
                ['title' => '3D Character Model', 'category' => '3D Modeling', 'img' => $portfolio_images[3]],
                ['title' => 'Brand Identity Package', 'category' => 'Branding', 'img' => $portfolio_images[4]],
                ['title' => 'Website Redesign', 'category' => 'Web Development', 'img' => $portfolio_images[5]]
            ];
            foreach($dummy_portfolio as $idx => $item):
            ?>
            <div class="card hidden" style="transition-delay: <?php echo ($idx % 3) * 0.1; ?>s;">
                <div style="height:300px; overflow:hidden; position:relative;">
                    <img src="<?php echo $item['img']; ?>" alt="<?php echo $item['title']; ?>" style="width:100%; height:100%; object-fit:cover;">
                    <div style="position:absolute; top:0; left:0; width:100%; height:100%; background:linear-gradient(to bottom, transparent, rgba(0,0,0,0.8)); opacity:0; transition:opacity 0.3s ease;" class="card-overlay"></div>
                    <div style="position:absolute; bottom:20px; left:20px; right:20px; opacity:0; transition:opacity 0.3s ease;">
                        <h3 style="color:white; margin-bottom:5px; font-family:var(--font-heading);"><?php echo $item['title']; ?></h3>
                        <span style="color:var(--neon-blue); font-size:0.9rem; font-weight:600;"><?php echo $item['category']; ?></span>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>

<!-- Portfolio Gallery Section -->
<section class="container" style="background: rgba(255,255,255,0.02); padding:100px 10%; margin-top:50px;">
    <h2 class="section-title hidden" data-text="Creative Showcase">Creative Showcase</h2>
    <p class="text-center hidden" style="color:#888; margin-bottom:50px; font-size:1.1rem;">A visual journey through our creative process</p>
    
    <div class="image-gallery">
        <?php 
        $gallery_images = [
            'https://images.unsplash.com/photo-1535016120720-40c6874c3b1c?auto=format&fit=crop&w=600&q=80',
            'https://images.unsplash.com/photo-1542751371-adc38448a05e?auto=format&fit=crop&w=600&q=80',
            'https://images.unsplash.com/photo-1626544827763-d516dce335ca?auto=format&fit=crop&w=600&q=80',
            'https://images.unsplash.com/photo-1558655146-364adaf1fcc9?auto=format&fit=crop&w=600&q=80',
            'https://images.unsplash.com/photo-1551288049-bebda4e38f71?auto=format&fit=crop&w=600&q=80',
            'https://images.unsplash.com/photo-1561070791-2526d30994b5?auto=format&fit=crop&w=600&q=80',
            'https://images.unsplash.com/photo-1574717024653-61fd2cf4d44c?auto=format&fit=crop&w=600&q=80',
            'https://images.unsplash.com/photo-1626785774573-4b799312afc2?auto=format&fit=crop&w=600&q=80'
        ];
        foreach($gallery_images as $idx => $gimg):
        ?>
        <div class="gallery-item hidden" style="transition-delay: <?php echo $idx * 0.1; ?>s;">
            <img src="<?php echo $gimg; ?>" alt="Portfolio Work">
        </div>
        <?php endforeach; ?>
    </div>
</section>

<script>
    // Card hover effect for portfolio
    document.querySelectorAll('.card').forEach(card => {
        const overlay = card.querySelector('.card-overlay');
        const content = card.querySelector('[style*="position:absolute; bottom"]');
        
        if (overlay && content) {
            card.addEventListener('mouseenter', () => {
                overlay.style.opacity = '1';
                content.style.opacity = '1';
            });
            
            card.addEventListener('mouseleave', () => {
                overlay.style.opacity = '0';
                content.style.opacity = '0';
            });
        }
    });
</script>

<?php include 'footer.php'; ?>
