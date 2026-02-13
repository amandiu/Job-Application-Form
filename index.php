<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <title>Government Job Application Form</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <link rel="stylesheet" href="style.css">

  <!-- Font Awesome (for required icon) -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>

<body>

  <main>
    <header>
      <h1>Government Job Application</h1>
      <small>Official Recruitment Portal</small>
    </header>

    <form id="jobForm" action="submit.php" method="POST" enctype="multipart/form-data">

      <!-- STEP PROGRESS (hidden radios) -->
      <input type="radio" name="step" id="step1" checked>
      <input type="radio" name="step" id="step2">
      <input type="radio" name="step" id="step3">
      <input type="radio" name="step" id="step4">
      <input type="radio" name="step" id="step5">

      <!-- NAV -->
      <nav id="stepNav">
        <label for="step1" class="active">Identity</label>
        <label for="step2">Contact</label>
        <label for="step3">Education</label>
        <label for="step4">Eligibility</label>
        <label for="step5">Review</label>
      </nav>

      <!-- STEP 1 -->
      <section class="step identity active-step" data-step="1">
        <fieldset>
          <legend>Personal & Identity Information</legend>

          <div class="grid">
            <label>
              Full Name (English)
              <i class="fa-solid fa-circle-exclamation req"></i>
              <input type="text" name="full_name_en" required autofocus>
              <small class="error"></small>
            </label>

            <label>
              Full Name (Bangla) <span class="opt">(Optional)</span>
              <input type="text" name="full_name_bn">
              <small class="error"></small>
            </label>

            <label>
              Father's Name <span class="opt">(Optional)</span>
              <input type="text" name="father_name">
              <small class="error"></small>
            </label>

            <label>
              Mother's Name <span class="opt">(Optional)</span>
              <input type="text" name="mother_name">
              <small class="error"></small>
            </label>

            <label>
              Date of Birth
              <i class="fa-solid fa-circle-exclamation req"></i>
              <input type="date" name="dob" required>
              <small class="error"></small>
            </label>

            <label>
              Birth Place <span class="opt">(Optional)</span>
              <input type="text" name="birth_place">
              <small class="error"></small>
            </label>

            <label>
              Nationality <span class="opt">(Optional)</span>
              <input type="text" name="nationality" value="Bangladeshi">
              <small class="error"></small>
            </label>

            <!-- Gender -->
            <div class="group">
              <label>Gender: <i class="fa-solid fa-circle-exclamation req"></i></label>
              <div class="checkboxes">
                <input type="radio" id="male" name="gender" value="Male" required>
                <label for="male">Male</label>

                <input type="radio" id="female" name="gender" value="Female">
                <label for="female">Female</label>

                <input type="radio" id="other" name="gender" value="Other">
                <label for="other">Other</label>
              </div>
              <small class="error"></small>
            </div>

            <!-- Marital -->
            <div class="group">
              <label>Marital Status: <i class="fa-solid fa-circle-exclamation req"></i></label>
              <div class="checkboxes">
                <input type="radio" id="single" name="marital" value="Single" required>
                <label for="single">Single</label>

                <input type="radio" id="married" name="marital" value="Married">
                <label for="married">Married</label>

                <input type="radio" id="divorced" name="marital" value="Divorced">
                <label for="divorced">Divorced</label>
              </div>
              <small class="error"></small>
            </div>

            <label>
              Blood Group <span class="opt">(Optional)</span>
              <select name="blood_group">
                <option>A+</option>
                <option>A-</option>
                <option>B+</option>
                <option>B-</option>
                <option>O+</option>
                <option>O-</option>
                <option>AB+</option>
                <option>AB-</option>
              </select>
              <small class="error"></small>
            </label>

            <label>
              Height (cm) <span class="opt">(Optional)</span>
              <input type="number" name="height">
              <small class="error"></small>
            </label>

            <label>
              Weight (kg) <span class="opt">(Optional)</span>
              <input type="number" name="weight">
              <small class="error"></small>
            </label>

            <label>
              Identification Mark <span class="opt">(Optional)</span>
              <input type="text" name="id_mark" placeholder="Example: Mole on right cheek">
              <small class="error"></small>
            </label>

            <label>
              NID Number
              <i class="fa-solid fa-circle-exclamation req"></i>
              <input type="text" name="nid_number" required>
              <small class="error"></small>
            </label>

            <label>
              NID Issue Date <span class="opt">(Optional)</span>
              <input type="date" name="nid_issue_date">
              <small class="error"></small>
            </label>

            <label>
              Passport Number <span class="opt">(Optional)</span>
              <input type="text" name="passport_number">
              <small class="error"></small>
            </label>

            <label>
              Freedom Fighter Relation <span class="opt">(Optional)</span>
              <select name="freedom_relation">
                <option>No</option>
                <option>Father</option>
                <option>Mother</option>
                <option>Grandfather</option>
              </select>
              <small class="error"></small>
            </label>

            <label>
              Photo Upload <span class="opt">(Optional)</span>
              <input type="file" name="photo" accept="image/*">
              <small class="error"></small>
            </label>
          </div>
        </fieldset>

        <div class="step-actions">
          <button type="button" class="nextBtn">Next →</button>
        </div>
      </section>

      <!-- STEP 2 -->
      <section class="step contact" data-step="2">
        <fieldset>
          <legend>Contact & Address Information</legend>

          <div class="grid">
            <label>
              Mobile Number
              <i class="fa-solid fa-circle-exclamation req"></i>
              <input type="tel" name="mobile" required placeholder="01XXXXXXXXX">
              <small class="error"></small>
            </label>

            <label>
              Email Address
              <i class="fa-solid fa-circle-exclamation req"></i>
              <input type="email" name="email" required placeholder="example@gmail.com">
              <small class="error"></small>
            </label>

            <label>
              Emergency Contact Name <span class="opt">(Optional)</span>
              <input type="text" name="emergency_name">
              <small class="error"></small>
            </label>

            <label>
              Emergency Contact Number <span class="opt">(Optional)</span>
              <input type="tel" name="emergency_phone">
              <small class="error"></small>
            </label>

            <label>
              Division <span class="opt">(Optional)</span>
              <input name="division">
              <small class="error"></small>
            </label>

            <label>
              District <span class="opt">(Optional)</span>
              <input name="district">
              <small class="error"></small>
            </label>

            <label>
              Upazila <span class="opt">(Optional)</span>
              <input name="upazila">
              <small class="error"></small>
            </label>

            <label>
              Post Office <span class="opt">(Optional)</span>
              <input name="post_office">
              <small class="error"></small>
            </label>

            <label>
              Postal Code <span class="opt">(Optional)</span>
              <input name="postal_code">
              <small class="error"></small>
            </label>

            <label>
              Present Address <span class="opt">(Optional)</span>
              <textarea name="present_address"></textarea>
              <small class="error"></small>
            </label>

            <label>
              Permanent Address <span class="opt">(Optional)</span>
              <textarea name="permanent_address"></textarea>
              <small class="error"></small>
            </label>
          </div>
        </fieldset>

        <div class="step-actions">
          <button type="button" class="prevBtn">← Back</button>
          <button type="button" class="nextBtn">Next →</button>
        </div>
      </section>

      <!-- STEP 3 -->
      <section class="step education" data-step="3">
        <fieldset>
          <legend>Educational Qualification</legend>

          <div class="grid">
            <label>
              Exam Type
              <i class="fa-solid fa-circle-exclamation req"></i>
              <select name="exam_type" required>
                <option value="">Select</option>
                <option>SSC</option>
                <option>HSC</option>
                <option>Diploma</option>
                <option>Bachelor</option>
                <option>Master</option>
              </select>
              <small class="error"></small>
            </label>

            <label>
              Group / Subject <span class="opt">(Optional)</span>
              <input name="subject">
              <small class="error"></small>
            </label>

            <label>
              Board / University <span class="opt">(Optional)</span>
              <input name="board_university">
              <small class="error"></small>
            </label>

            <label>
              Passing Year <span class="opt">(Optional)</span>
              <input type="number" name="passing_year">
              <small class="error"></small>
            </label>

            <label>
              Result Type <span class="opt">(Optional)</span>
              <select name="result_type">
                <option>GPA</option>
                <option>Division</option>
              </select>
              <small class="error"></small>
            </label>

            <label>
              GPA / Division <span class="opt">(Optional)</span>
              <input name="result_value">
              <small class="error"></small>
            </label>

            <label>
              Roll Number <span class="opt">(Optional)</span>
              <input name="roll_number">
              <small class="error"></small>
            </label>

            <label>
              Registration Number <span class="opt">(Optional)</span>
              <input name="reg_number">
              <small class="error"></small>
            </label>

            <label>
              Duration of Course <span class="opt">(Optional)</span>
              <input name="duration">
              <small class="error"></small>
            </label>

            <label>
              Medium of Instruction <span class="opt">(Optional)</span>
              <select name="medium">
                <option>Bangla</option>
                <option>English</option>
              </select>
              <small class="error"></small>
            </label>
          </div>
        </fieldset>

        <div class="step-actions">
          <button type="button" class="prevBtn">← Back</button>
          <button type="button" class="nextBtn">Next →</button>
        </div>
      </section>
      <!-- STEP 4 -->
      <section class="step eligibility" data-step="4">
        <fieldset>
          <legend>Eligibility & Quota</legend>

          <div class="grid">

            <!-- Quota -->
            <label>
              Quota Category <span class="opt">(Optional)</span>
              <select name="quota">
                <option>General</option>
                <option>Freedom Fighter</option>
                <option>Disabled</option>
                <option>Ethnic Minority</option>
              </select>
              <small class="error"></small>
            </label>

            <!-- Age -->
            <label>
              Age on Circular Date <i class="fa-solid fa-circle-exclamation req"></i>
              <input type="number" name="age" required>
              <small class="error"></small>
            </label>

            <!-- Disciplinary -->
            <label>
              <p class="group-title">
                Disciplinary Action? <i class="fa-solid fa-circle-exclamation req"></i>
              </p>
              <div class="checkboxes">
                <input type="radio" id="discipline_no" name="disciplinary" value="No" required>
                <label for="discipline_no">No</label>

                <input type="radio" id="discipline_yes" name="disciplinary" value="Yes">
                <label for="discipline_yes">Yes</label>
              </div>
              <small class="error"></small>
            </label>

            <!-- Dismissed -->
            <label>
              <p class="group-title">
                Dismissed from Service? <i class="fa-solid fa-circle-exclamation req"></i>
              </p>
              <div class="checkboxes">
                <input type="radio" id="dismiss_no" name="dismissed" value="No" required>
                <label for="dismiss_no">No</label>

                <input type="radio" id="dismiss_yes" name="dismissed" value="Yes">
                <label for="dismiss_yes">Yes</label>
              </div>
              <small class="error"></small>
            </label>


            <!-- Government Employee -->
            <label>
              Currently Govt Employee? <span class="opt">(Optional)</span>
              <select name="govt_employee">
                <option>No</option>
                <option>Yes</option>
              </select>
              <small class="error"></small>
            </label>

            <!-- Department -->
            <label>
              Department Name <span class="opt">(Optional)</span>
              <input name="department">
              <small class="error"></small>
            </label>

            <label>
              Designation <span class="opt">(Optional)</span>
              <input name="designation">
              <small class="error"></small>
            </label>

            <label>
              Service ID <span class="opt">(Optional)</span>
              <input name="service_id">
              <small class="error"></small>
            </label>

            <!-- File uploads -->
            <label class="full">
              NID Copy <span class="opt">(Optional)</span>
              <input type="file" name="nid_copy" accept=".pdf,.jpg,.jpeg,.png">
              <small class="error"></small>
            </label>

            <label class="full">
              Certificate Copy <span class="opt">(Optional)</span>
              <input type="file" name="certificate_copy" accept=".pdf,.jpg,.jpeg,.png">
              <small class="error"></small>
            </label>

            <label class="full">
              Experience Certificate <span class="opt">(Optional)</span>
              <input type="file" name="experience_copy" accept=".pdf,.jpg,.jpeg,.png">
              <small class="error"></small>
            </label>

          </div>
        </fieldset>

        <div class="step-actions">
          <button type="button" class="prevBtn">← Back</button>
          <button type="button" class="nextBtn" id="goReview">Next →</button>
        </div>
      </section>


      <!-- STEP 5 -->
      <section class="step review" data-step="5">
        <fieldset>
          <legend>Review & Final Declaration</legend>

          <div class="review-box">
            <h3>Review Your Information</h3>
            <div id="reviewData"></div>
          </div>

          <p class="declaration">
            I certify that all information provided is correct and complete.
            I understand that false information may lead to disqualification.
          </p>

          <label class="agree">
            <input type="checkbox" name="agree" required>
            I Agree <i class="fa-solid fa-circle-exclamation req"></i>
          </label>
          <small class="error"></small>
        </fieldset>

        <div class="step-actions">
          <button type="button" class="prevBtn">← Back</button>
          <button type="submit" class="submitBtn">Submit Application</button>
        </div>
      </section>

    </form>
  </main>

  <script src="script.js"></script>
</body>

</html>