<?php include 'header.php'; ?>

<div class="container" style="padding-top: 120px;">
    <h2 class="section-title hidden" data-text="Choose Your Upgrade">Choose Your Upgrade</h2>
    <p class="text-center hidden" style="color:#888; margin-bottom:50px; font-size:1.1rem;">Select a service below to start your creative journey</p>

    <div class="grid">
        <?php
        $result = $conn->query("SELECT * FROM services");
        $dummy_imgs = [
            'https://images.unsplash.com/photo-1536240478700-b869070f9279?auto=format&fit=crop&w=600&q=80',
            'https://images.unsplash.com/photo-1550745165-9bc0b252726f?auto=format&fit=crop&w=600&q=80',
            'https://images.unsplash.com/photo-1618005182384-a83a8bd57fbe?auto=format&fit=crop&w=600&q=80',
            'https://images.unsplash.com/photo-1574717024653-61fd2cf4d44c?auto=format&fit=crop&w=600&q=80',
            'https://images.unsplash.com/photo-1626785774573-4b799312afc2?auto=format&fit=crop&w=600&q=80',
            'https://images.unsplash.com/photo-1611162617474-5b21e879e113?auto=format&fit=crop&w=600&q=80',
            'https://images.unsplash.com/photo-1558655146-364adaf1fcc9?auto=format&fit=crop&w=600&q=80',
            'https://images.unsplash.com/photo-1551288049-bebda4e38f71?auto=format&fit=crop&w=600&q=80'
        ];
        $i = 0;
        while($row = $result->fetch_assoc()):
            $img = $dummy_imgs[$i % count($dummy_imgs)]; 
        ?>
        <div class="card hidden" style="transition-delay: <?php echo ($i % 3) * 0.1; ?>s;">
            <div style="height:250px; overflow:hidden; position:relative;">
                <img src="<?php echo $img; ?>" alt="<?php echo $row['title']; ?>" style="width:100%; height:100%; object-fit:cover; transition:transform 0.5s ease;">
                <div style="position:absolute; top:15px; right:15px; background:rgba(0, 243, 255, 0.9); color:#000; padding:8px 15px; border-radius:20px; font-weight:bold; font-size:0.9rem;">
                    $<?php echo $row['price']; ?>
                </div>
            </div>
            <div class="card-body" style="text-align:center;">
                <h2 style="font-family:var(--font-heading); margin-bottom:15px; color:var(--neon-blue);"><?php echo $row['title']; ?></h2>
                <p style="color:#aaa; font-size:1rem; line-height:1.8; margin-bottom:25px;"><?php echo $row['description']; ?></p>
                <div style="display:flex; gap:10px; justify-content:center; margin-bottom:20px;">
                    <span style="color:var(--neon-pink); font-size:0.9rem;"><i class="fas fa-check-circle"></i> Premium Quality</span>
                    <span style="color:var(--neon-blue); font-size:0.9rem;"><i class="fas fa-clock"></i> Fast Delivery</span>
                </div>
                <a href="order.php?id=<?php echo $row['id']; ?>" class="btn-neon" style="width:100%; display:block; text-align:center;"><span>ORDER NOW</span></a>
            </div>
        </div>
        <?php $i++; endwhile; ?>
    </div>
</div>

<!-- Additional Services Info -->
<section class="container" style="background: rgba(255,255,255,0.02); padding:100px 10%; margin-top:50px;">
    <h2 class="section-title hidden" data-text="Service Process">Service Process</h2>
    <div class="grid" style="grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));">
        <div class="feature-card hidden">
            <i class="fas fa-comments feature-icon"></i>
            <h3 style="color:var(--neon-blue); margin-bottom:15px; font-family:var(--font-heading);">1. Consultation</h3>
            <p style="color:#aaa; line-height:1.8;">Discuss your project requirements and vision with our team.</p>
        </div>
        <div class="feature-card hidden" style="transition-delay: 0.2s;">
            <i class="fas fa-pencil-alt feature-icon"></i>
            <h3 style="color:var(--neon-blue); margin-bottom:15px; font-family:var(--font-heading);">2. Design</h3>
            <p style="color:#aaa; line-height:1.8;">Our experts create stunning designs tailored to your needs.</p>
        </div>
        <div class="feature-card hidden" style="transition-delay: 0.4s;">
            <i class="fas fa-check-circle feature-icon"></i>
            <h3 style="color:var(--neon-blue); margin-bottom:15px; font-family:var(--font-heading);">3. Review</h3>
            <p style="color:#aaa; line-height:1.8;">Review and provide feedback for any adjustments needed.</p>
        </div>
        <div class="feature-card hidden" style="transition-delay: 0.6s;">
            <i class="fas fa-rocket feature-icon"></i>
            <h3 style="color:var(--neon-blue); margin-bottom:15px; font-family:var(--font-heading);">4. Delivery</h3>
            <p style="color:#aaa; line-height:1.8;">Receive your final product ready to use and impress.</p>
        </div>
    </div>
</section>

<?php include 'footer.php'; ?>
