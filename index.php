<?php
session_start();
include 'config/database.php';

// Fetch services from database
$services_sql = "SELECT * FROM services";
$services_result = $conn->query($services_sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Serenity Spa - Booking System</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header>
        <div class="container header-content">
            <div class="logo"><span>Chill'n Rest & Relax</span></div>
            <nav>
                <ul>
                    <li><a href="index.php">Home</a></li>
                    <li><a href="#services">Services</a></li>
                    <li><a href="#booking">Book Now</a></li>
                    <li><a href="#health">Health Tips</a></li>
                    <li><a href="#contact">Contact</a></li>
                    <li><a href="admin_login.php" class="admin-login">Admin Login</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <!-- Display success/error messages -->
    <?php if (isset($_SESSION['success'])): ?>
    <div class="container">
        <div class="alert alert-success"><?php echo $_SESSION['success']; unset($_SESSION['success']); ?></div>
    </div>
    <?php endif; ?>
    
    <?php if (isset($_SESSION['error'])): ?>
    <div class="container">
        <div class="alert alert-error"><?php echo $_SESSION['error']; unset($_SESSION['error']); ?></div>
    </div>
    <?php endif; ?>

    <section class="hero">
        <div class="container">
            <h1>Rejuvenate Your Body & Mind</h1>
            <p>Experience ultimate relaxation with our premium spa services while learning about health and wellness through our integrated health promotion programs.</p>
            <a href="#booking" class="btn">Book an Appointment</a>
        </div>
    </section>

    <section id="services" class="container">
        <h2 class="section-title">Our Services</h2>
        <div class="services">
            <?php while($service = $services_result->fetch_assoc()): ?>
            <div class="service-card">
                <div class="service-img"><?php echo $service['name']; ?></div>
                <div class="service-content">
                    <h3><?php echo $service['name']; ?></h3>
                    <p><?php echo $service['description']; ?></p>
                    <p class="price"><?php echo number_format($service['price'], 2); ?> / <?php echo $service['duration']; ?> mins</p>
                    <a href="#booking" class="btn" data-service="<?php echo $service['name']; ?>">Book Now</a>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
    </section>

    <section id="booking" class="container">
        <h2 class="section-title">Book Your Appointment</h2>
        <div class="booking-form">
            <form action="process_booking.php" method="POST" id="bookingForm">
                <div class="form-group">
                    <label for="fullname">Full Name</label>
                    <input type="text" id="fullname" name="fullname" class="form-control" required>
                </div>
                
                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input type="email" id="email" name="email" class="form-control" required>
                </div>
                
                <div class="form-group">
                    <label for="phone">Phone Number</label>
                    <input type="tel" id="phone" name="phone" class="form-control" required>
                </div>
                
                <div class="form-group">
                    <label for="service">Select Service</label>
                    <select id="service" name="service" class="form-control" required>
                        <option value="">-- Choose a Service --</option>
                        <?php 
                        $services_result->data_seek(0); // Reset pointer
                        while($service = $services_result->fetch_assoc()): ?>
                        <option value="<?php echo $service['id']; ?>"><?php echo $service['name']; ?> - ?<?php echo number_format($service['price'], 2); ?></option>
                        <?php endwhile; ?>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="date">Preferred Date</label>
                    <input type="date" id="date" name="date" class="form-control" required>
                </div>
                
                <div class="form-group">
                    <label for="time">Preferred Time</label>
                    <select id="time" name="time" class="form-control" required>
                        <option value="">-- Select Time --</option>
                        <option value="09:00">9:00 AM</option>
                        <option value="10:00">10:00 AM</option>
                        <option value="11:00">11:00 AM</option>
                        <option value="13:00">1:00 PM</option>
                        <option value="14:00">2:00 PM</option>
                        <option value="15:00">3:00 PM</option>
                        <option value="16:00">4:00 PM</option>
                        <option value="17:00">5:00 PM</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="health_concerns">Health Concerns or Notes</label>
                    <textarea id="health_concerns" name="health_concerns" class="form-control" rows="4"></textarea>
                </div>
                
                <div class="form-group">
                    <label>
                        <input type="checkbox" name="health_promo" value="1"> 
                        I would like to receive health promotion materials
                    </label>
                </div>
                
                <button type="submit" class="btn">Confirm Booking</button>
            </form>
        </div>
    </section>

    <section id="health" class="health-promo">
        <div class="container">
            <h2 class="section-title">Health & Wellness Promotion</h2>
            <div class="health-content">
                <div class="health-text">
                    <h2>Your Wellness Journey Starts Here</h2>
                    <p>At Chill'n Rest & Relax
, we believe that true wellness encompasses both relaxation and healthy living. Our integrated health promotion program provides you with resources and tips to maintain a balanced lifestyle.</p>
                    <p>When you book our services, you'll receive personalized health recommendations based on your needs and preferences.</p>
                    <a href="#" class="btn">Learn More</a>
                </div>
                
                <div class="health-tips">
                    <h3>Today's Wellness Tips</h3>
                    <?php
                    $tips_sql = "SELECT * FROM health_tips ORDER BY date_added DESC LIMIT 3";
                    $tips_result = $conn->query($tips_sql);
                    
                    while($tip = $tips_result->fetch_assoc()): ?>
                    <div class="tip">
                        <h4><?php echo $tip['title']; ?></h4>
                        <p><?php echo $tip['content']; ?></p>
                    </div>
                    <?php endwhile; ?>
                </div>
            </div>
        </div>
    </section>

    <footer id="contact">
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <h3>Chill'n Rest & Relax</h3>
                    <p>Your oasis of relaxation and wellness in the heart of the city.</p>
                </div>
                
                <div class="footer-section">
                    <h3>Contact Us</h3>
                    <p>Email: info@Chill'n Rest & Relax.com</p>
                    <p>Phone: (02) 1234-5678</p>
                    <p>Address: 123 Relaxation Street, Manila</p>
                </div>
                
                <div class="footer-section">
                    <h3>Hours</h3>
                    <p>Monday - Friday: 9am - 8pm</p>
                    <p>Saturday: 10am - 7pm</p>
                    <p>Sunday: 11am - 5pm</p>
                </div>
            </div>
            

        </div>
    </footer>

    <script src="js/script.js"></script>
</body>
</html>
<?php $conn->close(); ?>