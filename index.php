<?php
require_once 'includes/session.php';

$pageTitle = 'Home';
include 'header.php';
?>

<!-- Hero Section -->
<section class="hero-section bg-primary text-white py-5">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <h1 class="display-4 fw-bold">Find Your Perfect Livestock & Domestic Animals</h1>
                <p class="lead">Connect with verified sellers, browse through thousands of listings, and find the best deals on cattle, poultry, pets, and more.</p>
                <div class="mt-4">
                    <a href="<?php echo SITE_URL; ?>/pages/listings.php" class="btn btn-light btn-lg me-2">Browse Listings</a>
                    <?php if(!isLoggedIn()): ?>
                        <a href="<?php echo SITE_URL; ?>/pages/register.php" class="btn btn-outline-light btn-lg">Join as Seller</a>
                    <?php endif; ?>
                </div>
            </div>
            <div class="col-lg-6">
                <marquee scroll="left" class="mb-3 text-warning">
                    <strong>Trusted by over 10,000 buyers and sellers nationwide!</strong>
                </marquee>
                <img src="<?php echo SITE_URL; ?>/assets/images/goat1.webp" alt="Hero Image" class="img-fluid rounded">
                  </marquee>
            </div>
        </div>
    </div>
</section>

<!-- Search Section -->
<section class="search-section py-4 bg-light">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <form action="<?php echo SITE_URL; ?>/pages/search.php" method="GET" class="row g-3">
                    <div class="col-md-4">
                        <input type="text" class="form-control form-control-lg" name="q" placeholder="What are you looking for?">
                    </div>
                    <div class="col-md-3">
                        <select class="form-select form-select-lg" name="category">
                            <option value="">All Categories</option>
                            <?php
                            $categories = getCategoriesWithCount();
                            foreach($categories as $category):
                            ?>
                            <option value="<?php echo $category['id']; ?>"><?php echo $category['name']; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <input type="text" class="form-control form-control-lg" name="location" placeholder="Location">
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-primary btn-lg w-100">Search</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>

<!-- Categories Section -->
<section class="categories-section py-5">
    <div class="container">
        <h2 class="text-center mb-4">Browse by Categories</h2>
        <div class="row g-4">
            <?php
            $categories = getCategoriesWithCount();
            foreach($categories as $category):
            ?>
            <div class="col-md-3 col-sm-6">
                <a href="<?php echo SITE_URL; ?>/pages/listings.php?category=<?php echo $category['id']; ?>" class="text-decoration-none">
                    <div class="card category-card h-100">
                        <div class="card-body text-center">
                            <i class="fas fa-<?php 
                                echo $category['name'] == 'Cattle' ? 'cow' : 
                                     ($category['name'] == 'Sheep' ? 'sheep' : 
                                    ($category['name'] == 'Poultry' ? 'dove' : 
                                    ($category['name'] == 'Goats' ? 'goat' : 
                                    ($category['name'] == 'Pigs' ? 'pig' : 
                                    ($category['name'] == 'Horses' ? 'horse' :
                                    ($category['name'] == 'Rabbits' ? 'rabbit' :
                                    ($category['name'] == 'Fish' ? 'fish' :
                                    ($category['name'] == 'Bees' ? 'bee' :
                                    ($category['name'] == 'Pets' ? 'dog' : 'question'))))))))); 
                            ?> fa-3x text-primary mb-3"></i>
                            <h5 class="card-title"><?php echo $category['name']; ?></h5>
                            <p class="card-text text-muted"><?php echo $category['listing_count']; ?> Listings</p>
                        </div>
                    </div>
                </a>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Featured Listings -->
<section class="featured-listings py-5 bg-light">
    <div class="container">
        <h2 class="text-center mb-4">Featured Listings</h2>
        <div class="row g-4">
            <?php
            $featuredListings = getFeaturedListings(6);
            foreach($featuredListings as $listing):
            ?>
            <div class="col-md-4">
                <div class="card listing-card h-100">
                    <img src="<?php echo UPLOAD_URL . 'listings/' . ($listing['featured_image'] ?: 'default.jpg'); ?>" class="card-img-top" alt="<?php echo $listing['title']; ?>">
                    <div class="card-body">
                        <span class="badge bg-primary mb-2"><?php echo $listing['category_name']; ?></span>
                        <h5 class="card-title"><?php echo $listing['title']; ?></h5>
                        <p class="card-text text-truncate"><?php echo substr($listing['description'], 0, 100); ?>...</p>
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="h5 text-primary mb-0"><?php echo formatPrice($listing['price']); ?></span>
                            <small class="text-muted"><i class="fas fa-map-marker-alt"></i> <?php echo $listing['location']; ?></small>
                        </div>
                    </div>
                    <div class="card-footer bg-white">
                        <div class="d-flex justify-content-between align-items-center">
                            <small class="text-muted"><i class="fas fa-user"></i> <?php echo $listing['full_name']; ?></small>
                            <a href="<?php echo SITE_URL; ?>/pages/listing-detail.php?id=<?php echo $listing['id']; ?>" class="btn btn-sm btn-outline-primary">View Details</a>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <div class="text-center mt-4">
            <a href="<?php echo SITE_URL; ?>/pages/listings.php" class="btn btn-primary btn-lg">View All Listings</a>
        </div>
    </div>
</section>

<!-- Why Choose Us -->
<section class="why-choose-us py-5">
    <div class="container">
        <h2 class="text-center mb-4">Why Choose Our Marketplace</h2>
        <div class="row g-4">
            <div class="col-md-3">
                <div class="text-center">
                    <i class="fas fa-shield-alt fa-3x text-primary mb-3"></i>
                    <h5>Verified Sellers</h5>
                    <p class="text-muted">All sellers are verified with business licenses and documentation.</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="text-center">
                    <i class="fas fa-truck fa-3x text-primary mb-3"></i>
                    <h5>Safe Delivery</h5>
                    <p class="text-muted">Professional animal transportation services available.</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="text-center">
                    <i class="fas fa-hand-holding-usd fa-3x text-primary mb-3"></i>
                    <h5>Secure Payments</h5>
                    <p class="text-muted">Multiple payment options with escrow protection.</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="text-center">
                    <i class="fas fa-headset fa-3x text-primary mb-3"></i>
                    <h5>24/7 Support</h5>
                    <p class="text-muted">Round-the-clock customer support for all your needs.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Call to Action -->
<section class="cta-section bg-primary text-white py-5">
    <div class="container text-center">
        <h2 class="mb-3">Ready to Start Buying or Selling?</h2>
        <p class="lead mb-4">Join thousands of satisfied users on our platform today!</p>
        <a href="<?php echo SITE_URL; ?>/pages/register.php" class="btn btn-light btn-lg">Get Started Now</a>
    </div>
</section>

<?php include 'footer.php'; ?>