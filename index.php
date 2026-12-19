<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Registration Form</title>
    <link rel="stylesheet" href="style.css">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="script.js?v=2" defer></script>
</head>
<body>
    <main class="container">
        <div class="form-header">
            <div class="header-icon">✦</div>
            <p class="eyebrow">STUDENT PORTAL</p>
            <h1>Student Registration</h1>
            <p class="subtitle">Fill in your details to complete your registration.</p>
        </div>

        <form action="process.php" method="POST" id="regForm">
            <div class="form-grid">
                <div class="field full">
                    <label for="name">Student Name</label>
                    <input type="text" name="name" id="name" placeholder="Enter your full name" required>
                </div>

                <div class="field">
                    <label for="usn">USN</label>
                    <input type="text" name="usn" id="usn" placeholder="e.g. 2XX22CS001" required>
                </div>
                <div class="field">
                    <label for="dob">Date of Birth</label>
                    <input type="date" name="dob" id="dob" required>
                </div>

                <div class="field full">
                    <label>Gender</label>
                    <div class="gender">
                        <label class="radio-option"><input type="radio" name="gender" value="Male" required> Male</label>
                        <label class="radio-option"><input type="radio" name="gender" value="Female"> Female</label>
                        <label class="radio-option"><input type="radio" name="gender" value="Other"> Other</label>
                    </div>
                </div>

                <div class="field">
                    <label for="email">Email Address</label>
                    <input type="email" name="email" id="email" placeholder="name@example.com" required>
                </div>
                <div class="field">
                    <label for="mobile">Mobile Number</label>
                    <input type="tel" name="mobile" id="mobile" placeholder="10-digit mobile number" pattern="[0-9]{10}" maxlength="10" inputmode="numeric" required>
                </div>

                <div class="field full">
                    <label for="address">Address</label>
                    <textarea name="address" id="address" rows="3" placeholder="Enter your residential address" required></textarea>
                </div>

                <div class="field">
                    <label for="course">Course</label>
                    <select name="course" id="course" required>
                        <option value="">Select Course</option>
                        <option value="CSE">CSE</option>
                        <option value="AIML">AIML</option>
                        <option value="ECE">ECE</option>
                        <option value="ISE">ISE</option>
                    </select>
                </div>
                <div class="field">
                    <label for="semester">Semester</label>
                    <select name="semester" id="semester" required>
                        <option value="">Select Semester</option>
                        <option value="1st">1st Semester</option>
                        <option value="2nd">2nd Semester</option>
                        <option value="3rd">3rd Semester</option>
                        <option value="4th">4th Semester</option>
                        <option value="5th">5th Semester</option>
                        <option value="6th">6th Semester</option>
                        <option value="7th">7th Semester</option>
                        <option value="8th">8th Semester</option>
                    </select>
                </div>
            </div>

            <div class="buttons">
                <button type="submit" class="submit-btn">Submit Registration <span>→</span></button>
                <button type="reset" class="reset-btn">Clear Form</button>
            </div>
            <p class="privacy-note">Please check your details before submitting.</p>
        </form>
    </main>
</body>
</html>
