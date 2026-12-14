
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Online Registration | Student Portal</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="page-wrapper">

    <header class="header">
        <div class="logo">✦ EduRegister</div>
        <span class="header-label">STUDENT PORTAL</span>
    </header>

    <main class="main-container">

        <div class="heading">
            <span class="eyebrow">WELCOME TO OUR INSTITUTION</span>
            <h1>Online Registration</h1>
            <p>Complete the form below to register. Please ensure all details are accurate.</p>
        </div>

        <section class="form-card">

            <div class="card-heading">
                <div>
                    <h2>Registration Details</h2>
                    <p>Fields marked with * are mandatory.</p>
                </div>
                <div class="step">01 / 01</div>
            </div>

            <form id="registrationForm" action="submit.php" method="POST">

                <h3 class="section-title">Personal Information</h3>

                <div class="form-grid">

                    <div class="form-group">
                        <label for="name">Full Name *</label>
                        <input type="text" id="name" name="name"
                               placeholder="Enter your full name"
                               maxlength="100" required>
                    </div>

                    <div class="form-group">
                        <label for="email">Email Address *</label>
                        <input type="email" id="email" name="email"
                               placeholder="example@email.com"
                               maxlength="150" required>
                    </div>

                    <div class="form-group">
                        <label for="phone">Phone Number *</label>
                        <input type="tel" id="phone" name="phone"
                               placeholder="Enter phone number"
                               pattern="[0-9+\-\s()]{7,20}" required>
                    </div>

                    <div class="form-group">
                        <label for="dob">Date of Birth *</label>
                        <input type="date" id="dob" name="dob"
                               max="<?php echo date('Y-m-d'); ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="gender">Gender *</label>
                        <select id="gender" name="gender" required>
                            <option value="">Select gender</option>
                            <option value="Female">Female</option>
                            <option value="Male">Male</option>
                            <option value="Non-binary">Non-binary</option>
                            <option value="Prefer not to say">Prefer not to say</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="course">Choose Program *</label>
                        <select id="course" name="course" required>
                            <option value="">Select a program</option>
                            <option value="Computer Science">Computer Science</option>
                            <option value="Business Administration">Business Administration</option>
                            <option value="Engineering">Engineering</option>
                            <option value="Design">Design</option>
                            <option value="Information Technology">Information Technology</option>
                            <option value="Other">Other</option>
                        </select>
                    </div>

                    <div class="form-group full-width">
                        <label for="address">Residential Address *</label>
                        <textarea id="address" name="address"
                                  placeholder="Enter your complete address"
                                  maxlength="500" required></textarea>
                    </div>

                    <div class="form-group full-width">
                        <label for="about">Additional Information</label>
                        <textarea id="about" name="about"
                                  placeholder="Tell us something about yourself (optional)"
                                  maxlength="1000"></textarea>
                    </div>

                </div>

                <div class="consent">
                    <input type="checkbox" id="consent" name="consent"
                           value="yes" required>
                    <label for="consent">
                        I confirm that all the information provided above is
                        accurate and complete.
                    </label>
                </div>

                <button type="submit" class="submit-btn">
                    Submit Registration <span>→</span>
                </button>

                <p class="secure-note">Your registration details will be processed securely.</p>

            </form>
        </section>

        <footer>
            © <?php echo date('Y'); ?> EduRegister. All rights reserved.
        </footer>

    </main>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="script.js"></script>

</body>
</html>
