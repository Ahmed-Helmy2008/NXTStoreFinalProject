<?php include 'includes/header.php'; ?>

<div class="container animate-fade-in" style="padding: 4rem 1.5rem; min-height: 70vh;">
    <div style="max-width: 900px; margin: 0 auto; text-align: center;">
        <span style="color: var(--primary); font-weight: 700; letter-spacing: 1px; text-transform: uppercase;">Our Story</span>
        <h1 class="title" style="margin-top: 0.5rem; margin-bottom: 1.5rem; font-size: 3rem;">About NXT Store</h1>
        
        <p style="font-size: 1.25rem; color: var(--text-muted); line-height: 1.8; margin-bottom: 3rem; text-align: left;">
            Welcome to NXT Store, your premier destination for exceptional, modern furniture. Our journey started with a simple vision: to make high-quality, aesthetically pleasing furniture accessible to everyone. We firmly believe that your living space should be a reflection of your personality—a beautiful sanctuary that perfectly combines functionality with unparalleled elegance.
        </p>
        
        <div style="position: relative; margin-bottom: 4rem; overflow: hidden; border-radius: var(--radius); box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);">
            <img src="https://images.unsplash.com/photo-1555041469-a586c61ea9bc?w=1000&q=80" alt="About Us" style="width: 100%; transition: transform 0.5s ease;" onmouseover="this.style.transform='scale(1.05)'" onmouseout="this.style.transform='scale(1)'">
        </div>
        
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 3rem; text-align: left;">
            <div style="background: var(--surface); padding: 2rem; border-radius: var(--radius); box-shadow: 0 4px 6px rgba(0,0,0,0.05);">
                <div style="width: 60px; height: 60px; background: rgba(79, 70, 229, 0.1); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin-bottom: 1.5rem;">
                    <i class="fas fa-bullseye" style="font-size: 1.5rem; color: var(--primary);"></i>
                </div>
                <h3 style="color: var(--secondary); margin-bottom: 1rem; font-size: 1.5rem;">Our Mission</h3>
                <p style="color: var(--text-muted); line-height: 1.7;">To seamlessly blend superior craftsmanship with modern utility. We carefully curate and design products that elevate everyday living, ensuring everything we offer passes rigorous standards of quality and resilience.</p>
            </div>
            
            <div style="background: var(--surface); padding: 2rem; border-radius: var(--radius); box-shadow: 0 4px 6px rgba(0,0,0,0.05);">
                <div style="width: 60px; height: 60px; background: rgba(16, 185, 129, 0.1); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin-bottom: 1.5rem;">
                    <i class="fas fa-leaf" style="font-size: 1.5rem; color: var(--success);"></i>
                </div>
                <h3 style="color: var(--secondary); margin-bottom: 1rem; font-size: 1.5rem;">Sustainability First</h3>
                <p style="color: var(--text-muted); line-height: 1.7;">We are incredibly conscious of our footprint. We actively partner with eco-friendly manufacturers and use recyclable packaging materials to support the environment without compromising on our premium feel.</p>
            </div>
        </div>

        <div style="margin-top: 5rem; text-align: center; background: var(--surface); border: 1px solid var(--border); padding: 4rem 2rem; border-radius: var(--radius); box-shadow: 0 4px 6px rgba(0,0,0,0.05);">
            <h2 style="color: var(--secondary); margin-bottom: 1rem;">Ready to upgrade your home?</h2>
            <p style="color: var(--text-muted); margin-bottom: 2rem; max-width: 500px; margin-left: auto; margin-right: auto;">Browse our latest collection and discover pieces that speak entirely to your taste.</p>
            <a href="products.php" class="btn btn-primary btn-lg">Explore Collection</a>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
