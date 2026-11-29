<?php
session_start();
require_once 'config.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mini Hackathon</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <!-- Header & Navigation -->
    <header>
        <div class="container">
            <nav>
                <a href="#" class="logo">MiniHackathon</a>
                <ul class="nav-links">
                    <li><a href="#about">About</a></li>
                    <li><a href="#schedule">Schedule</a></li>
                    <li><a href="#prizes">Prizes</a></li>
                    <li><a href="#faq">FAQ</a></li>
                    <?php if(isset($_SESSION['user_id'])): ?>
                        <li><a href="dashboard.php" class="btn">Dashboard</a></li>
                        <li><a href="logout.php" class="btn">Logout</a></li>
                    <?php else: ?>
                        <li><a href="login.php" class="btn">Login</a></li>
                        <li><a href="#register" class="btn">Register Now</a></li>
                    <?php endif; ?>
                </ul>
            </nav>
        </div>
    </header>

    <!-- Hero Section -->
    <section class="hero">
        <div class="container">
            <h1>IT'S HACKATION TIME!</h1>
            <p>ARE YOU READY? The Official Mini Hackathon website is now live! Discover the details of the competition.</p>
            <a href="#register" class="btn">Register Now</a>
        </div>
    </section>

    <!-- About Section -->
    <section id="about" class="about">
        <div class="container">
            <h2>About The Hackathon</h2>
            <p>Join us for an exciting 24-hour coding marathon where developers, designers, and innovators come together to build amazing projects, solve real-world problems, and compete for awesome prizes.</p>
            <p>Whether you're a beginner or an experienced hacker, this event is perfect for anyone looking to learn, network, and have fun while creating something incredible.</p>
        </div>
    </section>

    <!-- Countdown Timer -->
    <section class="countdown">
        <div class="container">
            <h2>Time Until Hackathon</h2>
            <div class="timer">
                <div class="timer-unit">
                    <div class="timer-value" id="days">00</div>
                    <div class="timer-label">Days</div>
                </div>
                <div class="timer-unit">
                    <div class="timer-value" id="hours">00</div>
                    <div class="timer-label">Hours</div>
                </div>
                <div class="timer-unit">
                    <div class="timer-value" id="minutes">00</div>
                    <div class="timer-label">Minutes</div>
                </div>
                <div class="timer-unit">
                    <div class="timer-value" id="seconds">00</div>
                    <div class="timer-label">Seconds</div>
                </div>
            </div>
        </div>
    </section>

    <!-- Registration Form -->
    <section id="register" class="registration">
        <div class="container">
            <h2>Register Now</h2>
            <div class="form-container">
                <form id="registrationForm" action="register.php" method="POST">
                    <div class="form-group">
                        <label for="name">Full Name</label>
                        <input type="text" id="name" name="name" required>
                    </div>
                    <div class="form-group">
                        <label for="email">Email Address</label>
                        <input type="email" id="email" name="email" required>
                    </div>
                    <div class="form-group">
                        <label for="phone">Phone Number</label>
                        <input type="tel" id="phone" name="phone">
                    </div>
                    <div class="form-group">
                        <label for="team">Team Name (if applicable)</label>
                        <input type="text" id="team" name="team">
                    </div>
                    <div class="form-group">
                        <label for="experience">Experience Level</label>
                        <select id="experience" name="experience">
                            <option value="beginner">Beginner</option>
                            <option value="intermediate">Intermediate</option>
                            <option value="advanced">Advanced</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="password">Password</label>
                        <input type="password" id="password" name="password" required>
                    </div>
                    <div class="form-group">
                        <label for="confirm_password">Confirm Password</label>
                        <input type="password" id="confirm_password" name="confirm_password" required>
                    </div>
                    <div class="form-group">
                        <label for="message">Why do you want to participate?</label>
                        <textarea id="message" name="message"></textarea>
                    </div>
                    <button type="submit" class="btn">Submit Registration</button>
                </form>
            </div>
        </div>
    </section>

    <!-- Schedule Section -->
    <section id="schedule" class="schedule">
        <div class="container">
            <h2>Event Schedule</h2>
            <div class="timeline">
                <div class="timeline-item">
                    <div class="timeline-content">
                        <h3>Day 1 - Opening</h3>
                        <p>10:00 AM - Registration & Breakfast</p>
                        <p>11:00 AM - Welcome Speech</p>
                        <p>12:00 PM - Hackathon Begins</p>
                    </div>
                </div>
                <div class="timeline-item">
                    <div class="timeline-content">
                        <h3>Day 1 - Afternoon</h3>
                        <p>1:00 PM - Lunch</p>
                        <p>2:00 PM - Coding Continues</p>
                        <p>6:00 PM - Mentor Sessions</p>
                    </div>
                </div>
                <div class="timeline-item">
                    <div class="timeline-content">
                        <h3>Day 1 - Evening</h3>
                        <p>8:00 PM - Dinner</p>
                        <p>9:00 PM - Night Coding Session</p>
                    </div>
                </div>
                <div class="timeline-item">
                    <div class="timeline-content">
                        <h3>Day 2 - Finale</h3>
                        <p>8:00 AM - Breakfast</p>
                        <p>12:00 PM - Hackathon Ends</p>
                        <p>1:00 PM - Project Presentations</p>
                        <p>4:00 PM - Awards Ceremony</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Prizes Section -->
    <section id="prizes" class="prizes">
        <div class="container">
            <h2>Amazing Prizes</h2>
            <div class="prize-cards">
                <div class="prize-card">
                    <h3>First Prize</h3>
                    <p>$5,000</p>
                    <p>+ Mentorship</p>
                </div>
                <div class="prize-card">
                    <h3>Second Prize</h3>
                    <p>$3,000</p>
                    <p>+ Tech Gadgets</p>
                </div>
                <div class="prize-card">
                    <h3>Third Prize</h3>
                    <p>$1,000</p>
                    <p>+ Swag Pack</p>
                </div>
                <div class="prize-card">
                    <h3>People's Choice</h3>
                    <p>$500</p>
                    <p>+ Special Gift</p>
                </div>
            </div>
        </div>
    </section>

    <!-- FAQ Section -->
    <section id="faq" class="faq">
        <div class="container">
            <h2>Frequently Asked Questions</h2>
            <div class="accordion">
                <div class="accordion-item">
                    <div class="accordion-header">Who can participate? <span>+</span></div>
                    <div class="accordion-content">
                        <p>Anyone with a passion for coding and innovation! Students, professionals, and hobbyists are all welcome. Teams can have up to 4 members.</p>
                    </div>
                </div>
                <div class="accordion-item">
                    <div class="accordion-header">What should I bring? <span>+</span></div>
                    <div class="accordion-content">
                        <p>Bring your laptop, chargers, any hardware you plan to use, and of course your creativity! We'll provide food, drinks, and snacks.</p>
                    </div>
                </div>
                <div class="accordion-item">
                    <div class="accordion-header">Do I need to have a team? <span>+</span></div>
                    <div class="accordion-content">
                        <p>No, you can participate alone or join a team at the event. We'll have team formation activities at the beginning for those looking for teammates.</p>
                    </div>
                </div>
                <div class="accordion-item">
                    <div class="accordion-header">What are the judging criteria? <span>+</span></div>
                    <div class="accordion-content">
                        <p>Projects will be judged based on creativity, technical complexity, usability, and potential impact. There will also be special category prizes.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="container">
            <h3>Mini Hackathon</h3>
            <p>Join us for an unforgettable coding experience</p>
            <div class="social-links">
                <a href="https://facebook.com" target="_blank"><i class="fab fa-facebook-f"></i></a>
                <a href="https://twitter.com" target="_blank"><i class="fab fa-twitter"></i></a>
                <a href="https://instagram.com" target="_blank"><i class="fab fa-instagram"></i></a>
                <a href="https://linkedin.com" target="_blank"><i class="fab fa-linkedin-in"></i></a>
            </div>
            <p>&copy; 2025 Mini Hackathon. All rights reserved.</p>
        </div>
    </footer>

    <script src="script.js"></script>
</body>
</html>