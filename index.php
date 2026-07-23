<?php require __DIR__ . '/ajax.php' ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <!-- Google tag (gtag.js) -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-0LY0HY7L01"></script>
    <script>
      window.dataLayer = window.dataLayer || [];
      function gtag(){dataLayer.push(arguments);}
      gtag('js', new Date());

      gtag('config', 'G-0LY0HY7L01');
    </script>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Majestic Bag Gallery - Parisian Hand-Stitched Leather Handbags, Bespoke Totes, Champagne Gold Clutches, and 24K Gold Hardware Atelier.">
    <title>Majestic Bag Gallery | Bespoke Leather Handbags & Evening Clutches</title>
    
    <!-- CSS Stylesheet -->
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <!-- Header Navigation -->
    <header>
        <nav class="navbar">
            <a href="index.php" class="logo">Majestic<span>Bag</span></a>
            <ul class="nav-links">
                <li><a href="index.php" class="active">Home</a></li>
                <li><a href="collections.html">Collections</a></li>
                <li><a href="blog/index.html">Blogs</a></li>
                <li><a href="privacy-policy.html">Privacy Policy</a></li>
                <li><a href="terms.html">Terms & Conditions</a></li>
            </ul>
            <button class="menu-btn" aria-label="Toggle Navigation">
                <span></span>
                <span></span>
                <span></span>
            </button>
        </nav>
    </header>

    <!-- Main Content -->
    <main>
        
        <!-- SECTION 1: ROYAL OBSIDIAN & VELVET GOLD HANDBAG HERO -->
        <section class="hero-majestic-section">
            <div class="hero-majestic-container">
                
                <!-- Left Text Column -->
                <div class="hero-majestic-text reveal-item">
                    <span class="hero-badge">PARISIAN HAND-STITCHED LEATHER /// ROYAL CROWN EDITION</span>
                    <h1><span class="gradient-text">Majestic Bag Gallery</span> & Bespoke Leather Atelier</h1>
                    <p class="hero-desc">Indulge in royal handbag craftsmanship. Hand-stitched full-grain French calfskin, 24K gold-plated solid brass hardware, and plush velvet-lined evening clutches.</p>
                    
                    <div class="hero-btns" style="justify-content: flex-start; margin-bottom: 2.5rem;">
                        <a href="collections.html" class="btn btn-primary">Explore Handbag Vault</a>
                        <a href="#blueprint" class="btn btn-secondary">Craft Blueprint</a>
                    </div>

                    <div style="display: flex; gap: 2rem; border-top: 1px solid rgba(212, 175, 55, 0.25); padding-top: 2rem; flex-wrap: wrap;">
                        <div><strong style="color: var(--color-primary); font-size: 1.6rem; display: block; font-family: var(--font-heading);">100% Full-Grain</strong> <span style="font-size: 0.8rem; color: var(--color-fg-muted);">French Calfskin Leather</span></div>
                        <div><strong style="color: var(--color-primary); font-size: 1.6rem; display: block; font-family: var(--font-heading);">Saddle-Stitched</strong> <span style="font-size: 0.8rem; color: var(--color-fg-muted);">Two-Needle Wax Thread</span></div>
                        <div><strong style="color: var(--color-primary); font-size: 1.6rem; display: block; font-family: var(--font-heading);">24K Gold</strong> <span style="font-size: 0.8rem; color: var(--color-fg-muted);">Solid Brass Hardware</span></div>
                    </div>
                </div>

                <!-- Right Hero Image Column with Floating VIP Review Pill -->
                <div class="hero-majestic-image reveal-item">
                    <div class="hero-majestic-img-wrapper">
                        <img src="img/hero_bag.jpg" alt="Luxury leather handbag with gold hardware" loading="lazy">
                    </div>
                    
                    <div class="floating-badge">
                        <div class="floating-badge-icon">👑</div>
                        <div>
                            <strong style="color: var(--color-fg); display: block; font-size: 1rem;">4.9 ★ (2,800+ VIP Collectors)</strong>
                            <span style="font-size: 0.8rem; color: var(--color-primary);">Majestic Leather Atelier</span>
                        </div>
                    </div>
                </div>

            </div>
        </section>

        <!-- SECTION 2: CONTINUOUS VELVET GOLD MARQUEE TICKER BAND -->
        <div class="marquee-band">
            <div class="marquee-content">
                MAJESTIC LEATHER HANDBAGS /// BESPOKE TOTE BAGS /// ROYAL EVENING CLUTCHES /// PARISIAN HAND-STITCHED ATELIER /// 24K GOLD HARDWARE ///
            </div>
            <div class="marquee-content">
                MAJESTIC LEATHER HANDBAGS /// BESPOKE TOTE BAGS /// ROYAL EVENING CLUTCHES /// PARISIAN HAND-STITCHED ATELIER /// 24K GOLD HARDWARE ///
            </div>
        </div>

        <!-- SECTION 3: 4-COLUMN MAJESTIC HANDBAG CAPSULES -->
        <section style="padding: 6rem 2rem 3rem;">
            <div class="section-title reveal-item" style="text-align: center;">
                <h2>THE HANDBAG GALLERY CAPSULES</h2>
                <p>Curated leather handbag capsules handcrafted by master Parisian artisans.</p>
            </div>

            <div class="product-grid reveal-item">
                
                <!-- Capsule 1 -->
                <div class="luxury-card" onclick="window.location.href='collections.html'">
                    <span class="blog-tag">CAPSULE 01</span>
                    <h3>Royal Crown Full-Grain Totes</h3>
                    <p class="blog-excerpt">Spacious daily totes cut from Grade-A full-grain French calfskin with reinforced double leather handles.</p>
                </div>

                <!-- Capsule 2 -->
                <div class="luxury-card" onclick="window.location.href='collections.html'">
                    <span class="blog-tag">CAPSULE 02</span>
                    <h3>Champagne Gold Evening Clutches</h3>
                    <p class="blog-excerpt">Scintillating evening clutches lined with plush silk velvet and finished with 24K gold turn-lock clasps.</p>
                </div>

                <!-- Capsule 3 -->
                <div class="luxury-card" onclick="window.location.href='collections.html'">
                    <span class="blog-tag">CAPSULE 03</span>
                    <h3>Bespoke Saddle-Stitched Satchels</h3>
                    <p class="blog-excerpt">Structured leather satchels featuring hand-burnished edges and linen wax thread saddle stitching.</p>
                </div>

            </div>
        </section>

        <!-- SECTION 4: THE 24K GOLD HARDWARE & SADDLE-STITCH BLUEPRINT & CRAFT PROTOCOL -->
        <section id="blueprint" style="background-color: var(--color-secondary); border-top: 1px solid var(--color-border); border-bottom: 1px solid var(--color-border);">
            <div class="section-title reveal-item" style="text-align: center;">
                <h2>THE SADDLE-STITCH CRAFT BLUEPRINT</h2>
                <p>Inspecting French two-needle saddle stitching, edge burnishing, and 24K gold-plated brass hardware.</p>
            </div>
            
            <div class="luxury-card manifesto-box reveal-item" style="max-width: 980px; margin: 0 auto; padding: 4rem 3.5rem;">
                <div style="display: flex; gap: 3.5rem; align-items: center; flex-wrap: wrap;">
                    <div style="flex: 1; min-width: 300px; height: 380px; border-radius: 18px; overflow: hidden; border: 1px solid var(--color-border);">
                        <img src="img/craft.jpg" alt="Artisan leather craftsman hand saddle-stitching leather with wax thread" style="width: 100%; height: 100%; object-fit: cover;">
                    </div>
                    <div style="flex: 1.3; min-width: 300px;">
                        <span class="hero-badge">CRAFT PROTOCOL</span>
                        <h3 style="font-size: 2rem; margin-top: 0.5rem; margin-bottom: 1.2rem;">Traditional Two-Needle Saddle Stitching</h3>
                        <p style="color: var(--color-fg-muted); font-size: 1.05rem; line-height: 1.9; margin-bottom: 1.5rem;">"Mass-produced handbags use single-thread sewing machines that unravel completely if one loop breaks. At Majestic Bag Gallery, master artisans hand-stitch every seam using two needles and beeswax-coated linen thread. Even if a single stitch is cut, the rest of the seam remains permanently locked."</p>
                        <p style="color: var(--color-primary); font-weight: 700; font-family: var(--font-heading); font-size: 0.9rem; letter-spacing: 1.5px;">&mdash; MASTER LEATHER ARTISAN &bull; MAJESTIC BAG GALLERY</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- SECTION 5: CURATED MAJESTIC HANDBAG GALLERY GRID -->
        <section id="bag-catalog">
            <div class="section-title reveal-item">
                <h2>CURATED HANDBAG GALLERY SELECTIONS</h2>
                <p>Order bespoke full-grain calfskin totes, satchels, and evening clutches.</p>
            </div>
            
            <div class="product-grid">
                
                <!-- Item 1 -->
                <div class="luxury-card bag-card reveal-item" data-category="tote">
                    <div class="product-img-wrapper">
                        <span class="category-tag">FULL-GRAIN TOTE</span>
                        <span class="price-badge">$950</span>
                        <img src="img/bag1.jpg" alt="Royal full-grain leather tote bag with gold lock closure" loading="lazy">
                    </div>
                    <div class="rating-stars">★★★★★ &bull; (290 VIP Reviews)</div>
                    <h3>Royal Sovereignty Full-Grain Leather Tote</h3>
                    <p class="blog-excerpt">Spacious structured tote crafted from French calfskin with 24K gold lock closure and laptop compartment.</p>
                    <div class="product-footer">
                        <span style="font-size: 0.85rem; color: var(--color-primary); font-weight: 600;">Leather: 100% Full-Grain</span>
                        <a href="collections.html" class="btn btn-primary" style="padding: 0.6rem 1.2rem; font-size: 0.75rem;">View Handbag</a>
                    </div>
                </div>

                <!-- Item 2 -->
                <div class="luxury-card bag-card reveal-item" data-category="clutch">
                    <div class="product-img-wrapper">
                        <span class="category-tag">EVENING CLUTCH</span>
                        <span class="price-badge">$450</span>
                        <img src="img/bag2.jpg" alt="Champagne gold evening clutch with velvet lining" loading="lazy">
                    </div>
                    <div class="rating-stars">★★★★★ &bull; (210 VIP Reviews)</div>
                    <h3>Champagne Gold Velvet Evening Clutch</h3>
                    <p class="blog-excerpt">Hand-burnished metallic gold evening clutch lined with midnight silk velvet and gold chain strap.</p>
                    <div class="product-footer">
                        <span style="font-size: 0.85rem; color: var(--color-primary); font-weight: 600;">Lining: Silk Velvet</span>
                        <a href="collections.html" class="btn btn-primary" style="padding: 0.6rem 1.2rem; font-size: 0.75rem;">View Handbag</a>
                    </div>
                </div>

                <!-- Item 3 -->
                <div class="luxury-card bag-card reveal-item" data-category="satchel">
                    <div class="product-img-wrapper">
                        <span class="category-tag">BESPOKE SATCHEL</span>
                        <span class="price-badge">$1,450</span>
                        <img src="img/bag3.jpg" alt="Hand-stitched leather satchel on marble surface" loading="lazy">
                    </div>
                    <div class="rating-stars">★★★★★ &bull; (380 VIP Reviews)</div>
                    <h3>Imperium Hand-Stitched Leather Satchel</h3>
                    <p class="blog-excerpt">Flagship artisan satchel featuring 220 hand-sewn saddle stitches and solid brass hardware.</p>
                    <div class="product-footer">
                        <span style="font-size: 0.85rem; color: var(--color-primary); font-weight: 600;">Hardware: 24K Gold Plated</span>
                        <a href="collections.html" class="btn btn-primary" style="padding: 0.6rem 1.2rem; font-size: 0.75rem;">View Handbag</a>
                    </div>
                </div>

            </div>
            
            <div style="text-align: center; margin-top: 4rem;" class="reveal-item">
                <a href="collections.html" class="btn btn-secondary">Explore Complete Handbag Gallery Catalog</a>
            </div>
        </section>

        <!-- SECTION 6: LEATHER QUALITY & HARDWARE DURABILITY AUDIT MATRIX TABLE -->
        <section class="comparison-section">
            <div class="section-title reveal-item">
                <h2>LEATHER QUALITY AUDIT MATRIX</h2>
                <p>Compare Majestic Bag Gallery standards against commercial synthetic polyurethane bags.</p>
            </div>
            
            <div class="luxury-card reveal-item" style="padding: 2.5rem; overflow-x: auto; border-radius: 20px;">
                <table style="width: 100%; border-collapse: collapse; text-align: left; min-width: 600px;">
                    <thead>
                        <tr style="border-bottom: 2px solid var(--color-border); font-weight: 600;">
                            <th style="padding: 1rem; font-family: var(--font-heading); font-size: 1.3rem;">Craftsmanship Standard</th>
                            <th style="padding: 1rem; color: var(--color-primary); font-family: var(--font-heading); font-size: 1.3rem;">Majestic Bag Gallery</th>
                            <th style="padding: 1rem; color: var(--color-fg-muted); font-family: var(--font-heading); font-size: 1.3rem;">Commercial Mass-Market Bags</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr style="border-bottom: 1px solid var(--color-border);">
                            <td style="padding: 1rem; font-weight: 600;">Leather Grade</td>
                            <td style="padding: 1rem; color: var(--color-primary);">100% Full-Grain French Calfskin</td>
                            <td style="padding: 1rem; color: var(--color-fg-muted);">Bonded leather or plastic PU polyurethane</td>
                        </tr>
                        <tr style="border-bottom: 1px solid var(--color-border);">
                            <td style="padding: 1rem; font-weight: 600;">Stitching Protocol</td>
                            <td style="padding: 1rem; color: var(--color-primary);">Hand Saddle-Stitched Two-Needle Wax Thread</td>
                            <td style="padding: 1rem; color: var(--color-fg-muted);">Single-thread machine lock-stitching prone to unraveling</td>
                        </tr>
                        <tr style="border-bottom: 1px solid var(--color-border);">
                            <td style="padding: 1rem; font-weight: 600;">Hardware Plating</td>
                            <td style="padding: 1rem; color: var(--color-primary);">24K Gold-Plated Solid Brass (Tarnish Free)</td>
                            <td style="padding: 1rem; color: var(--color-fg-muted);">Hollow zinc alloy with cheap lacquer coating</td>
                        </tr>
                        <tr style="border-bottom: 1px solid var(--color-border);">
                            <td style="padding: 1rem; font-weight: 600;">Edge Finishing</td>
                            <td style="padding: 1rem; color: var(--color-primary);">Multi-Layer Hand-Beveled & Heated Wax Edge Painting</td>
                            <td style="padding: 1rem; color: var(--color-fg-muted);">Single rubberized edge paint that peels off after months</td>
                        </tr>
                        <tr>
                            <td style="padding: 1rem; font-weight: 600;">Patina & Longevity</td>
                            <td style="padding: 1rem; color: var(--color-primary);">Develops Rich Golden Patina (Lifetime Wear)</td>
                            <td style="padding: 1rem; color: var(--color-fg-muted);">Cracks, peels, and degrades rapidly</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </section>

        <!-- SECTION 7: COLLECTOR REVIEWS & LOUNGE TESTIMONIALS -->
        <section id="testimonials">
            <div class="section-title reveal-item">
                <h2>VIP COLLECTOR REVIEWS</h2>
                <p>Read reviews from handbag connoisseurs, fashion editors, and luxury collectors.</p>
            </div>
            
            <div class="testimonials-grid">
                
                <!-- Review 1 -->
                <div class="luxury-card testimonial-card reveal-item">
                    <div class="quote-icon">“</div>
                    <div class="rating-stars">★★★★★</div>
                    <p style="color: var(--color-fg-muted); font-size: 1rem; line-height: 1.8;">"The full-grain calfskin leather scent and 24K gold lock detail rival Parisian luxury houses charging $10,000."</p>
                    <div class="guest-profile">
                        <div class="guest-avatar">EB</div>
                        <div>
                            <strong style="color: var(--color-fg); display: block;">Elena B.</strong>
                            <span style="font-size: 0.8rem; color: var(--color-primary);">Fashion Editor &bull; Paris</span>
                        </div>
                    </div>
                </div>

                <!-- Review 2 -->
                <div class="luxury-card testimonial-card reveal-item">
                    <div class="quote-icon">“</div>
                    <div class="rating-stars">★★★★★</div>
                    <p style="color: var(--color-fg-muted); font-size: 1rem; line-height: 1.8;">"The saddle stitching on my Imperium satchel is flawless. True heirloom craftsmanship that turns heads daily."</p>
                    <div class="guest-profile">
                        <div class="guest-avatar">VS</div>
                        <div>
                            <strong style="color: var(--color-fg); display: block;">Victoria S.</strong>
                            <span style="font-size: 0.8rem; color: var(--color-primary);">Handbag Collector &bull; London</span>
                        </div>
                    </div>
                </div>

                <!-- Review 3 -->
                <div class="luxury-card testimonial-card reveal-item">
                    <div class="quote-icon">“</div>
                    <div class="rating-stars">★★★★★</div>
                    <p style="color: var(--color-fg-muted); font-size: 1rem; line-height: 1.8;">"The Champagne Gold evening clutch was the highlight of my gala outfit. The silk velvet lining feels divine."</p>
                    <div class="guest-profile">
                        <div class="guest-avatar">CM</div>
                        <div>
                            <strong style="color: var(--color-fg); display: block;">Claire M.</strong>
                            <span style="font-size: 0.8rem; color: var(--color-primary);">VIP Patron &bull; New York</span>
                        </div>
                    </div>
                </div>

            </div>
        </section>

        <!-- SECTION 8: INTERACTIVE ACCORDION FAQ -->
        <section id="faq" style="background-color: var(--color-secondary); border-top: 1px solid var(--color-border); border-bottom: 1px solid var(--color-border);">
            <div class="section-title reveal-item" style="text-align: center;">
                <h2>FREQUENTLY ASKED QUESTIONS</h2>
                <p>Everything you need to know about full-grain calfskin, 24K gold plating, and custom saddle stitching.</p>
            </div>
            
            <div class="faq-container reveal-item">
                
                <!-- FAQ 1 -->
                <div class="faq-item active">
                    <div class="faq-question">
                        <h3>What makes full-grain calfskin superior to corrected-grain leather?</h3>
                        <span class="faq-icon">+</span>
                    </div>
                    <div class="faq-answer">
                        <p>Full-grain calfskin preserves the natural tight grain structure of the hide without sanding or plastic coatings. It is 3x more durable and develops a rich natural patina over years of use.</p>
                    </div>
                </div>

                <!-- FAQ 2 -->
                <div class="faq-item">
                    <div class="faq-question">
                        <h3>Will the 24K gold-plated brass hardware tarnish over time?</h3>
                        <span class="faq-icon">+</span>
                    </div>
                    <div class="faq-answer">
                        <p>No. We electroplate solid brass with genuine 24K gold micro-layers, sealed with a protective anti-tarnish barrier resistant to humidity and skin oils.</p>
                    </div>
                </div>

                <!-- FAQ 3 -->
                <div class="faq-item">
                    <div class="faq-question">
                        <h3>How does hand saddle-stitching differ from machine stitching?</h3>
                        <span class="faq-icon">+</span>
                    </div>
                    <div class="faq-answer">
                        <p>Hand saddle-stitching utilizes two needles crossing through each hole with waxed linen thread. If a single thread ever wears down, the opposing thread maintains seam security.</p>
                    </div>
                </div>

                <!-- FAQ 4 -->
                <div class="faq-item">
                    <div class="faq-question">
                        <h3>How should I care for and store my leather handbag?</h3>
                        <span class="faq-icon">+</span>
                    </div>
                    <div class="faq-answer">
                        <p>Store your handbag inside our included organic cotton dust bag away from direct sunlight. Apply natural beeswax leather balm once every 6 months to maintain suppleness.</p>
                    </div>
                </div>

            </div>
        </section>

        <!-- REGISTRY NEWSLETTER & FOOTER -->
        <section class="newsletter-section reveal-item">
            <div class="luxury-card newsletter-box">
                <h2>JOIN THE VIP HANDBAG REGISTRY</h2>
                <p>Subscribe to our private leather atelier registry. Receive exclusive invitations to private vault drops, custom monogramming offers, and leather care guides.</p>
                <form class="newsletter-form" onsubmit="event.preventDefault(); alert('Thank you for joining the VIP Handbag Registry!');">
                    <input type="email" class="newsletter-input" placeholder="Enter your email address" required aria-label="Email address">
                    <button type="submit" class="btn btn-primary">Subscribe</button>
                </form>
            </div>
        </section>

        <!-- Recent Gazette Articles -->
        <section class="recent-blogs">
            <div class="section-title reveal-item">
                <h2>FROM THE HANDBAG GAZETTE</h2>
                <p>Expert articles on full-grain calfskin, hand saddle-stitching, and 24K gold hardware.</p>
            </div>
            
            <div class="blog-grid">
                <!-- Blog 1 -->
                <div class="luxury-card reveal-item">
                    <div class="feature-img-wrapper">
                        <img src="img/journal1.jpg" alt="Full-grain calfskin vs bonded leather quality audit" loading="lazy">
                    </div>
                    <div class="feature-content">
                        <span class="blog-tag">Leather Audit</span>
                        <h3>Full-Grain Calfskin vs Bonded Leather</h3>
                        <p class="blog-excerpt">Understanding hide grain structures, breathability, and natural patina development.</p>
                        <a href="blog/full-grain-calfskin-vs-bonded-leather.html" class="blog-link">Read Article &rarr;</a>
                    </div>
                </div>

                <!-- Blog 2 -->
                <div class="luxury-card reveal-item">
                    <div class="feature-img-wrapper">
                        <img src="img/craft.jpg" alt="The art of traditional French hand saddle-stitching" loading="lazy">
                    </div>
                    <div class="feature-content">
                        <span class="blog-tag">Handcraft</span>
                        <h3>Art of Hand Saddle-Stitching</h3>
                        <p class="blog-excerpt">Why two-needle hand stitching outperforms industrial sewing machines in structural strength.</p>
                        <a href="blog/art-of-hand-saddle-stitching.html" class="blog-link">Read Article &rarr;</a>
                    </div>
                </div>

                <!-- Blog 3 -->
                <div class="luxury-card reveal-item">
                    <div class="feature-img-wrapper">
                        <img src="img/journal2.jpg" alt="24K gold-plated brass hardware craftsmanship" loading="lazy">
                    </div>
                    <div class="feature-content">
                        <span class="blog-tag">Gold Hardware</span>
                        <h3>24K Gold-Plated Brass Hardware</h3>
                        <p class="blog-excerpt">Exploring solid brass casting, electroplating precision, and tarnish prevention.</p>
                        <a href="blog/24k-gold-plated-hardware-craftsmanship.html" class="blog-link">Read Article &rarr;</a>
                    </div>
                </div>
            </div>
        </section>

    </main>

    <!-- Footer -->
    <footer>
        <div class="footer-container">
            <div class="footer-col" style="flex: 1.5;">
                <a href="index.php" class="logo" style="margin-bottom: 2rem; display: inline-block;">Majestic<span>Bag</span></a>
                <p>Majestic Bag Gallery produces hand-stitched full-grain French calfskin handbags, evening clutches, bespoke totes, and 24K gold-plated hardware.</p>
            </div>
            <div class="footer-col">
                <h4>Drawer Navigation</h4>
                <ul>
                    <li><a href="index.php">Home</a></li>
                    <li><a href="collections.html">Collections</a></li>
                    <li><a href="blog/index.html">Blogs / Gazette</a></li>
                </ul>
            </div>
            <div class="footer-col">
                <h4>Compliance</h4>
                <ul>
                    <li><a href="privacy-policy.html">Privacy Policy</a></li>
                    <li><a href="terms.html">Terms & Conditions</a></li>
                    <li><a href="disclaimer.html">Disclaimer</a></li>
                    <li><a href="cookies.html">Cookies Policy</a></li>
                </ul>
            </div>
            <div class="footer-col" style="flex: 1.2;">
                <h4>Atelier Headquarters</h4>
                <p><strong>Address:</strong><br>181 Mercer Street, New York, NY 10012, United States</p>
                <p><strong>Phone:</strong><br>+1-888-777-5845</p>
                <p><strong>Email:</strong><br>concierge@majesticbaggallery.com</p>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; 2026 Majestic Bag Gallery. All rights reserved.</p>
            <div class="footer-bottom-links">
                <a href="privacy-policy.html">Privacy Policy</a>
                <a href="terms.html">Terms</a>
                <a href="cookies.html">Cookies</a>
            </div>
        </div>
    </footer>

    <!-- Cookie Consent Popup Banner -->
    <div class="cookie-banner" id="cookieConsentBanner">
        <h4 class="cookie-title">We Value Your Privacy</h4>
        <p class="cookie-text">We use cookies to analyze web traffic metrics, verify order checkout security, and deliver personalized handbag recommendations. By clicking "Accept All", you agree to our policies.</p>
        <div class="cookie-btns">
            <button class="btn btn-primary" id="acceptCookiesBtn">Accept All</button>
            <button class="btn btn-secondary" id="rejectCookiesBtn">Reject</button>
        </div>
    </div>

    <!-- JS Scripts -->
    <script src="script.js"></script>
</body>
</html>
