<?php
// Prevent caching
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");

require_once 'includes/config.php';
require_once 'includes/functions.php';

$stats = getParticipantStats($pdo);
$isOpen = canRegister($pdo);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Badminton Get-Together Invitation</title>
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Great+Vibes&family=Inter:wght@300;400;600;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="assets/css/style.css?v=<?= time() ?>">

    <script>
        // Placeholder for any inline scripts
    </script>
</head>

<body>
    <!-- Envelope Splash Screen -->
    <div id="envelope-overlay" class="envelope-overlay">
        <h2 class="invitation-title">INVITATION</h2>
        <div class="envelope-wrapper" id="envelope-wrapper">
            <div class="envelope">
                <div class="envelope-flap-wrapper">
                    <div class="envelope-flap"></div>
                    <div class="wax-seal">
                        <span class="" style="font-size:25px;">🏸</span>
                    </div>
                </div>
                <div class="envelope-pocket"></div>
                <div class="envelope-letter">
                    <div class="letter-border">
                        <i class="bi bi-envelope-paper invite-icon"></i>
                        <h3>Warmly inviting!</h3>
                    </div>
                </div>
            </div>
        </div>
        <div class="envelope-text" id="envelope-text">Click the envelope to open</div>
    </div>

    <div class="background-animation"></div>

    <header class="hero">
        <div class="hero-split">
            <div class="hero-text-content">
                <h1 class="hero-main-title">GET TOGETHER</h1>
                <div class="hero-divider"><span>FOR</span></div>
                <h2 class="hero-sub-title">PRESENT & PAST</h2>
                <h2 class="hero-script-title">Badminton Players</h2>
                <p class="hero-small-text">OF BADMINTON TEAM<br>RAJARATA UNIVERSITY OF SRI LANKA</p>
                <div class="countdown-wrapper">
                    <h3>Event Starts In</h3>
                    <div id="countdown" class="countdown">
                        <div class="time-box"><span id="days">00</span><small>Days</small></div>
                        <div class="time-box"><span id="hours">00</span><small>Hours</small></div>
                        <div class="time-box"><span id="minutes">00</span><small>Minutes</small></div>
                        <div class="time-box"><span id="seconds">00</span><small>Seconds</small></div>
                    </div>
                </div>
            </div>

            <div class="hero-image-content">
                <div class="hero-image-wrapper">
                    <h2 class="invitation-title-hero">INVITATION</h2>
                    <div class="images-row">
                        <div class="rotating-border-wrapper">
                            <div class="rotating-border-inner">
                                <img src="assets/images/hero_banner.png" alt="Badminton Event" class="hero-banner-img" loading="lazy">
                            </div>
                        </div>
                        <div class="rotating-border-wrapper">
                            <div class="rotating-border-inner">
                                <img src="assets/images/match_info.png" alt="Badminton Rackets" class="hero-banner-img" loading="lazy">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
    </header>

    <main class="container">

        <section class="details fade-in-section">
            <h2>Event Details</h2>
            <div class="grid-3">
                <div class="card event-card fade-in-section">
                    <div class="card-icon fade-in-section"><i class="bi bi-calendar-event"></i></div>
                    <h3>Date</h3>
                    <p>25th July 2026</p>
                </div>
                <div class="card event-card fade-in-section">
                    <div class="card-icon fade-in-section"><i class="bi bi-clock"></i></div>
                    <h3>Time</h3>
                    <p>4:00 PM to 10:00 PM</p>
                </div>
                <div class="card event-card fade-in-section">
                    <div class="card-icon fade-in-section"><i class="bi bi-geo-alt"></i></div>
                    <h3>Venue</h3>
                    <p>Friendly inn Anuradhapura</p>
                </div>
                <div class="card event-card fade-in-section">
                    <div class="card-icon fade-in-section"><i class="bi bi-person-standing-dress"></i></div>
                    <h3>Dress Code</h3>
                    <p>Smart Casual</p>
                </div>
            </div>
        </section>

        <section class="rsvp-section fade-in-section" id="rsvp">
            <h2>Submit your attendance</h2>
            <p class="rsvp-note" style="text-align:center">Please submit your attendance before 20th July 2026.</p>
            <?php if ($isOpen): ?>
                <form id="rsvp-form" class="glass-form">
                    <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">

                    <div class="form-group">
                        <label>Full Name *</label>
                        <input type="text" name="full_name" required>
                    </div>

                    <div class="form-group">
                        <label>Batch *</label>
                        <input type="text" name="batch" required placeholder="e.g. 20/21">
                    </div>

                    <div id="form-message" class="message hidden"></div>

                    <button type="submit" class="btn-primary" id="submit-btn">Submit</button>
                </form>
            <?php else: ?>
                <div class="card closed-message fade-in-section">
                    <h3>Registration Closed</h3>
                    <p>Sorry, we have reached maximum capacity or registration is currently closed.</p>
                </div>
            <?php endif; ?>
            
            <div class="card map-container" style="margin-top: 3rem; padding: 1rem;">
                <h3 style="text-align: center; margin-bottom: 1rem; color: var(--text-main);">Event Location</h3>
                <iframe 
                    src="https://maps.google.com/maps?q=Friendly+Inn+tourist+rest,+Puttalam-Anuradhapura-Trincomalee+hwy,Kurundankulama+Bodiraja+mawatha,+4th+lane,+Anuradhapura+50000&t=&z=15&ie=UTF8&iwloc=&output=embed" 
                    width="100%" 
                    height="350" 
                    style="border:0; border-radius: 12px;" 
                    allowfullscreen="" 
                    loading="lazy" 
                    referrerpolicy="no-referrer-when-downgrade">
                </iframe>
                <a href="https://maps.app.goo.gl/Zx6Qu8hMj8jqZxh5A?g_st=ic" target="_blank" class="btn-primary" style="display: block; text-align: center; margin-top: 1.5rem; text-decoration: none; max-width: 300px; margin-left: auto; margin-right: auto; padding: 0.8rem;">
                    <i class="bi bi-geo-alt-fill"></i> Open in Google Maps
                </a>
            </div>
        </section>

        <div class="organizer-contact">
            <div class="card event-card organizer-main-card fade-in-section">
                <div class="card-icon fade-in-section"><i class="bi bi-people-fill"></i></div>
                <h3>Organizer</h3>
                <p class="organizer-team-name">Rajarata University Badminton Team</p>
            </div>

            <div class="organizer-grid">
                <div class="card event-card organizer-card fade-in-section">
                    <h3>Banuka</h3>
                    <p><a href="tel:+94762865883">0762865883</a></p>
                </div>
                <div class="card event-card organizer-card fade-in-section">
                    <h3>Binula</h3>
                    <p><a href="tel:+94759442125">0759442125</a></p>
                </div>
                <div class="card event-card organizer-card fade-in-section">
                    <h3>Savindu</h3>
                    <p><a href="tel:+94763758577">0763758577</a></p>
                </div>
                <div class="card event-card organizer-card fade-in-section">
                    <h3>Chamalka</h3>
                    <p><a href="tel:+94770728201">0770728201</a></p>
                </div>
                <div class="card event-card organizer-card fade-in-section">
                    <h3>Hirunika</h3>
                    <p><a href="tel:+94704161020">0704161020</a></p>
                </div>
                <div class="card event-card organizer-card fade-in-section">
                    <h3>Nethuni</h3>
                    <p><a href="tel:+94768667996">0768667996</a></p>
                </div>
            </div>
        </div>

    </main>

    <footer class="site-footer">
        <div class="footer-content">
            <p class="footer-dev">Developed by Theekshana Thennakoon</p>
        </div>
    </footer>

    <!-- Pass event date to JS -->
    <script>
        const EVENT_DATE = "<?= EVENT_DATE ?>";
    </script>
    <script src="assets/js/main.js?v=<?= time() ?>"></script>
</body>

</html>
