<?php
session_start();

// Prevent page caching
header("Cache-Control: no-cache, no-store, must-revalidate");
header("Pragma: no-cache");
header("Expires: 0");

if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: admin-login.php");
    exit();
}

// Database connection
$conn = new mysqli("localhost", "root", "", "college_portal", 3308);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$success = $error = "";
function generateSequentialPRN($year, $department, $course, $conn) {
    // Department and course codes mapping
    $dept_codes = [
        "Science" => "SC",
        "Commerce" => "CM",
        "Arts" => "AR"
    ];
    $course_codes = [
        "B.Sc. Computer Science" => "CS",
        "B.Sc. Physics" => "PH",
        "B.Sc. Chemistry" => "CH",
        "B.Sc. Information Technology" => "IT",
        "B.Com. Banking & Insurance" => "BI",
        "B.A. Hindi" => "HN",
        "B.A. English" => "EN",
        "B.A. Marathi" => "MR"
    ];

    $dept_code = $dept_codes[$department] ?? "XX";
    $course_code = $course_codes[$course] ?? "XX";

    // Get the next auto-increment ID from students table
    $sql = "SELECT AUTO_INCREMENT FROM information_schema.tables 
            WHERE table_schema = DATABASE() 
            AND table_name = 'students'";
    
    $result = $conn->query($sql);
    $next_id = 1; // Default if no rows
    
    if ($result && $row = $result->fetch_assoc()) {
        $next_id = $row['AUTO_INCREMENT'];
    }
    
    // Use last 4 digits of the next ID
    $last_four_digits = str_pad($next_id % 10000, 4, "0", STR_PAD_LEFT);

    // Create prefix with year, department code, and course code
    $prefix = $year . $dept_code . $course_code;

    return $prefix . $last_four_digits;
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $first_name = trim($_POST['first_name']);
    $surname = trim($_POST['surname']);
    $father_name = trim($_POST['father_name']);
    $mother_name = trim($_POST['mother_name']);
    $dob = $_POST['dob'];
    $gender = $_POST['gender'];
    $religion = trim($_POST['religion']);
    $caste_category = trim($_POST['caste_category']);
    $address_line = trim($_POST['address_line']);
    $city = trim($_POST['city']);
    $tehsil = trim($_POST['tehsil']);
    $district = trim($_POST['district']);
    $state = trim($_POST['state']);
    $pincode = trim($_POST['pincode']);
    $aadhaar = trim($_POST['aadhaar']);
    $department = $_POST['department'];
    $course = $_POST['course'];
    $year_of_admission = $_POST['year_of_admission'];
    $status = $_POST['status'];

            // Validate and normalize inputs
            $first_name = trim(ucwords(strtolower($_POST['first_name'])));
            $surname = trim(ucwords(strtolower($_POST['surname'])));
            $father_name = trim(ucwords(strtolower($_POST['father_name'])));
            $mother_name = trim(ucwords(strtolower($_POST['mother_name'])));
            $religion = trim(ucwords(strtolower($_POST['religion'])));
            $caste_category = trim(ucwords(strtolower($_POST['caste_category'])));
            $city = trim(ucwords(strtolower($_POST['city'])));
            $tehsil = trim(ucwords(strtolower($_POST['tehsil'])));
            $district = trim(ucwords(strtolower($_POST['district'])));
            $state = trim(ucwords(strtolower($_POST['state'])));
            
            if (
                empty($first_name) || empty($surname) || empty($father_name) || empty($mother_name) ||
                empty($dob) || empty($gender) || empty($religion) || empty($caste_category) ||
                empty($address_line) || empty($city) || empty($tehsil) || empty($district) ||
                empty($state) || empty($pincode) || empty($aadhaar) || empty($department) ||
                empty($course) || empty($year_of_admission) || empty($status)
            ) {
                $error = "All fields are required!";
            } elseif (strlen($aadhaar) != 12 || !ctype_digit($aadhaar)) {
                $error = "Aadhaar number must be 12 digits!";
            } elseif (!preg_match('/^\d{6}$/', $pincode)) {
                $error = "Pincode must be exactly 6 digits!";
            } elseif (
                !preg_match('/^[a-zA-Z0-9\s\-\.\'\&\,\(\)]+$/', $first_name) || !preg_match('/^[a-zA-Z0-9\s\-\.\'\&\,\(\)]+$/', $surname) ||
                !preg_match('/^[a-zA-Z0-9\s\-\.\'\&\,\(\)]+$/', $father_name) || !preg_match('/^[a-zA-Z0-9\s\-\.\'\&\,\(\)]+$/', $mother_name) ||
                !preg_match('/^[a-zA-Z0-9\s\-\.\'\&\,\(\)]+$/', $religion) || !preg_match('/^[a-zA-Z0-9\s\-\.\'\&\,\(\)]+$/', $caste_category) ||
                !preg_match('/^[a-zA-Z0-9\s\-\.\'\&\,\(\)]+$/', $city) || !preg_match('/^[a-zA-Z0-9\s\-\.\'\&\,\(\)]+$/', $tehsil) ||
                !preg_match('/^[a-zA-Z0-9\s\-\.\'\&\,\(\)]+$/', $district) || !preg_match('/^[a-zA-Z0-9\s\-\.\'\&\,\(\)]+$/', $state)
            ) {
                $error = "Name, Taluka, District, State, Religion, and Caste fields contain invalid characters!";
            } else {
        // Validate minimum age requirement (19 years)
        $dob_date = new DateTime($dob);
        $admission_date = new DateTime($year_of_admission . '-01-01');
        $age = $admission_date->diff($dob_date)->y;

        if ($age < 19) {
            $error = "Student must be at least 19 years old at the time of admission!";
        } else {
            // Already normalized above

            // Generate PRN
            $username = generateSequentialPRN($year_of_admission, $department, $course, $conn);
            $password = password_hash($aadhaar, PASSWORD_DEFAULT);

            // Check for duplicate PRN
            $check = $conn->prepare("SELECT id FROM users WHERE username = ?");
            $check->bind_param("s", $username);
            $check->execute();
            $check->store_result();

            if ($check->num_rows > 0) {
                $error = "Generated PRN already exists! Please try again.";
            } else {
                $conn->begin_transaction();

                try {
                    // Insert into users
                    $stmt = $conn->prepare("INSERT INTO users (username, password, role, created_at) VALUES (?, ?, 'student', NOW())");
                    $stmt->bind_param("ss", $username, $password);
                    if (!$stmt->execute()) {
                        throw new Exception("Error creating user: " . $stmt->error);
                    }
                    $user_id = $stmt->insert_id;
                    $stmt->close();

                    // Insert into students
                    $stmt2 = $conn->prepare("INSERT INTO students (user_id, first_name, surname, father_name, mother_name, dob, gender, religion, caste_category, address_line, city, tehsil, district, state, pincode, aadhaar, department, course, year_of_admission, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
                    $stmt2->bind_param("isssssssssssssssssss", $user_id, $first_name, $surname, $father_name, $mother_name, $dob, $gender, $religion, $caste_category, $address_line, $city, $tehsil, $district, $state, $pincode, $aadhaar, $department, $course, $year_of_admission, $status);
                    if (!$stmt2->execute()) {
                        throw new Exception("Error saving student details: " . $stmt2->error);
                    }
                    $stmt2->close();

                    $conn->commit();
                    $success = "Student added successfully! PRN: $username";

                    // Clear form data
                    $first_name = $surname = $father_name = $mother_name = $dob = $gender = $religion = $caste_category = $address_line = $city = $tehsil = $district = $state = $pincode = $aadhaar = $department = $course = $year_of_admission = $status = "";

                } catch (Exception $e) {
                    $conn->rollback();
                    $error = $e->getMessage();
                }
            }
            $check->close();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Add Student - Admin Panel</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <style>
    body {
      font-family: Arial, sans-serif;
      background: #f4f4f4;
      margin: 0;
    }
    .container {
      max-width: 600px;
      margin: 40px auto;
      background: white;
      padding: 30px;
      border-radius: 10px;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
    }
    h2 {
      text-align: center;
      color: #003366;
    }
    label {
      display: block;
      margin-top: 15px;
      font-weight: bold;
    }
    input, select, textarea {
      width: 100%;
      padding: 10px;
      margin-top: 5px;
      border-radius: 5px;
      border: 1px solid #ccc;
      box-sizing: border-box;
    }
    button {
      margin-top: 20px;
      width: 100%;
      padding: 10px;
      background-color: #003366;
      color: white;
      border: none;
      border-radius: 5px;
      font-weight: bold;
      cursor: pointer;
    }
    button:hover {
      background-color: #002244;
    }
    .message {
      margin-top: 15px;
      text-align: center;
      font-weight: bold;
      padding: 10px;
      border-radius: 5px;
    }
    .success {
      color: green;
      background-color: #d4edda;
      border: 1px solid #c3e6cb;
    }
    .error {
      color: red;
      background-color: #f8d7da;
      border: 1px solid #f5c6cb;
    }
    .back-link {
      display: block;
      text-align: center;
      margin-top: 20px;
      color: #003366;
      text-decoration: none;
    }
    .back-link:hover {
      text-decoration: underline;
    }
  </style>
</head>
<body>
  <div class="container">
    <h2>Add Student</h2>
    <?php if (!empty($success)): ?>
      <p class="message success"><?= htmlspecialchars($success) ?></p>
    <?php elseif (!empty($error)): ?>
      <p class="message error"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>
    <form method="POST" action="">
      <label for="first_name">First Name:</label>
      <input type="text" name="first_name" value="<?= htmlspecialchars($first_name ?? '') ?>" required />
      <label for="surname">Surname:</label>
      <input type="text" name="surname" value="<?= htmlspecialchars($surname ?? '') ?>" required />
      <label for="father_name">Father’s Name:</label>
      <input type="text" name="father_name" value="<?= htmlspecialchars($father_name ?? '') ?>" required />
      <label for="mother_name">Mother’s Name:</label>
      <input type="text" name="mother_name" value="<?= htmlspecialchars($mother_name ?? '') ?>" required />
      <label for="dob">Date of Birth:</label>
      <input type="date" name="dob" value="<?= htmlspecialchars($dob ?? '') ?>" required />
      <label for="gender">Gender:</label>
      <select name="gender" required>
        <option value="">-- Select Gender --</option>
        <option value="Male" <?= (isset($gender) && $gender === 'Male') ? 'selected' : '' ?>>Male</option>
        <option value="Female" <?= (isset($gender) && $gender === 'Female') ? 'selected' : '' ?>>Female</option>
        <option value="Other" <?= (isset($gender) && $gender === 'Other') ? 'selected' : '' ?>>Other</option>
      </select>
      <label for="religion">Religion:</label>
      <select name="religion" id="religion" required>
        <option value="">-- Select Religion --</option>
        <option value="Hindu" <?= (isset($religion) && $religion === 'Hindu') ? 'selected' : '' ?>>Hindu</option>
        <option value="Muslim" <?= (isset($religion) && $religion === 'Muslim') ? 'selected' : '' ?>>Muslim</option>
        <option value="Christian" <?= (isset($religion) && $religion === 'Christian') ? 'selected' : '' ?>>Christian</option>
        <option value="Sikh" <?= (isset($religion) && $religion === 'Sikh') ? 'selected' : '' ?>>Sikh</option>
        <option value="Buddhist" <?= (isset($religion) && $religion === 'Buddhist') ? 'selected' : '' ?>>Buddhist</option>
        <option value="Others" <?= (isset($religion) && $religion === 'Others') ? 'selected' : '' ?>>Others</option>
      </select>
      
      <label for="caste_category">Caste Category:</label>
      <select name="caste_category" id="caste_category" required>
        <option value="">-- Select Caste Category --</option>
      </select>
      
      <div id="other_religion_div" style="display: none;">
        <label for="other_religion">Please Specify Religion:</label>
        <input type="text" name="other_religion" id="other_religion" />
      </div>
      <label for="address_line">Address Line:</label>
      <textarea name="address_line" rows="2" required><?= htmlspecialchars($address_line ?? '') ?></textarea>

      
      <label for="city">City/Town/Village:</label>
      <input type="text" name="city" value="<?= htmlspecialchars($city ?? '') ?>" required />
      <label for="state">State:</label>
      <select name="state" id="state" required>
        <option value="">-- Select State --</option>
        <option value="Maharashtra" <?= (isset($state) && $state === 'Maharashtra') ? 'selected' : '' ?>>Maharashtra</option>
        <option value="Goa" <?= (isset($state) && $state === 'Goa') ? 'selected' : '' ?>>Goa</option>
      </select>
      <label for="district">District:</label>
      <select name="district" id="district" required>
        <option value="">-- Select District --</option>
      </select>
      <label for="tehsil">Tehsil:</label>
      <select name="tehsil" id="tehsil" required>
        <option value="">-- Select Tehsil --</option>
      </select>
      <label for="pincode">Pincode:</label>
      <input type="text" name="pincode" id="pincode" value="<?= htmlspecialchars($pincode ?? '') ?>" required readonly />
      <label for="aadhaar">Aadhaar Card Number:</label>
      <input type="text" name="aadhaar" value="<?= htmlspecialchars($aadhaar ?? '') ?>" required maxlength="12" minlength="12" pattern="\d{12}" title="12 digit Aadhaar number" />
      <label for="department">Department:</label>
      <select name="department" required>
        <option value="">-- Select Department --</option>
        <option value="Science" <?= (isset($department) && $department === 'Science') ? 'selected' : '' ?>>Science</option>
        <option value="Commerce" <?= (isset($department) && $department === 'Commerce') ? 'selected' : '' ?>>Commerce</option>
        <option value="Arts" <?= (isset($department) && $department === 'Arts') ? 'selected' : '' ?>>Arts</option>
      </select>
      <label for="course">Course:</label>
      <select name="course" id="course" required>
        <option value="">-- Select Course --</option>
      </select>
      <label for="year_of_admission">Year of Admission:</label>
      <input type="number" name="year_of_admission" min="2000" max="2099" value="<?= htmlspecialchars($year_of_admission ?? '') ?>" required />
      <label for="status">Status:</label>
      <select name="status" required>
        <option value="">-- Select Status --</option>
        <option value="Active" <?= (isset($status) && $status === 'Active') ? 'selected' : '' ?>>Active</option>
        <option value="Inactive" <?= (isset($status) && $status === 'Inactive') ? 'selected' : '' ?>>Inactive</option>
        <option value="Graduated" <?= (isset($status) && $status === 'Graduated') ? 'selected' : '' ?>>Graduated</option>
      </select>
      <button type="submit">Add Student</button>
    </form>
    <a href="admin-dashboard.php" class="back-link">← Back to Dashboard</a>
  </div>
  <script>
    const departmentSelect = document.querySelector('select[name="department"]');
    const courseSelect = document.getElementById('course');
    const religionSelect = document.getElementById('religion');
    const casteSelect = document.getElementById('caste_category');
    const otherReligionDiv = document.getElementById('other_religion_div');
    const otherReligionInput = document.getElementById('other_religion');
    
    const stateSelect = document.getElementById('state');
    const districtSelect = document.getElementById('district');
    const tehsilSelect = document.getElementById('tehsil');
    const pincodeInput = document.getElementById('pincode');
    
    const courses = {
      Science: [
        "B.Sc. Computer Science",
        "B.Sc. Physics",
        "B.Sc. Chemistry",
        "B.Sc. Information Technology"
      ],
      Commerce: [
        "B.Com. Banking & Insurance"
      ],
      Arts: [
        "B.A. Hindi",
        "B.A. English",
        "B.A. Marathi"
      ]
    };
    
    const casteCategories = {
      Hindu: [
        "General (Open Category)",
        "Scheduled Caste (SC)",
        "Scheduled Tribe (ST)",
        "Other Backward Classes (OBC)",
        "Economically Weaker Section (EWS)",
        "De-notified Tribes (DNT) / Nomadic Tribes (NT)"
      ],
      Muslim: [
        "General",
        "OBC (e.g., Ansari, Qureshi, Pinjari, etc.)",
        "Scheduled Caste (only in some states)",
        "Scheduled Tribe (in some states)",
        "EWS"
      ],
      Christian: [
        "General",
        "OBC (e.g., Latin Catholic, Anglo-Indian)",
        "Scheduled Caste (only in some states)",
        "Scheduled Tribe",
        "EWS"
      ],
      Sikh: [
        "General",
        "OBC (e.g., Ramgarhia, Ahluwalia)",
        "Scheduled Caste (e.g., Mazhabi, Ramdasia)",
        "Scheduled Tribe",
        "EWS"
      ],
      Buddhist: [
        "General",
        "Scheduled Caste (e.g., Neo-Buddhists in Maharashtra)",
        "Scheduled Tribe",
        "OBC",
        "EWS"
      ],
      Others: ["Others"]
    };
    
    const stateDistrictTehsilPincode = {
      "Maharashtra": {
        "Sindhudurg": {
          "Kankavli": "416602",
          "Sawantwadi": "416510",
          "Vengurla": "416516",
          "Malvan": "416606",
          "Dodamarg": "416512",
          "Devgad": "416613",
          "Kudal": "416520"
        },
        "Ratnagiri": {
          "Ratnagiri": "415612",
          "Chiplun": "415605",
          "Dapoli": "415712",
          "Sangameshwar": "415611",
          "Guhagar": "415703",
          "Lanja": "415803",
          "Rajapur": "416702",
          "Mandangad": "415203"
        },
        "Raigad": {
          "Alibag": "402201",
          "Pen": "402107",
          "Panvel": "410206",
          "Karjat": "410201",
          "Khalapur": "410202",
          "Uran": "400702",
          "Roha": "402109",
          "Mangaon": "402104",
          "Murud": "402401",
          "Mhasla": "402105",
          "Shrivardhan": "402110",
          "Mahad": "402301",
          "Poladpur": "402303"
        },
        "Kolhapur": {
          "Karvir": "416010",
          "Panhala": "416201",
          "Shirol": "416103",
          "Hatkanangale": "416109",
          "Ajra": "416505",
          "Chandgad": "416509",
          "Gaganbavada": "416206",
          "Bhudargad": "416209",
          "Radhanagari": "416212",
          "Kagal": "416216"
        },
        "Solapur": {
          "Solapur North": "413004",
          "Solapur South": "413006",
          "Akkalkot": "413216",
          "Pandharpur": "413304",
          "Sangole": "413307",
          "Mangalvedhe": "413305",
          "Barshi": "413401",
          "Karmala": "413203",
          "Madha": "413209",
          "Malshiras": "413107"
        },
        "Pune": {
          "Pune City": "411001",
          "Haveli": "411023",
          "Khed (Rajgurunagar)": "410505",
          "Maval": "410506",
          "Mulshi": "412108",
          "Shirur": "412210",
          "Baramati": "413102",
          "Daund": "413801",
          "Indapur": "413106",
          "Bhor": "412206",
          "Velhe": "412213",
          "Purandar": "412311"
        }
      },
      "Goa": {
        "North Goa": {
          "Bardez": "403515",
          "Pernem": "403512",
          "Bicholim": "403504",
          "Tiswadi": "403001",
          "Sattari": "403505"
        },
        "South Goa": {
          "Salcete": "403601",
          "Mormugao": "403802",
          "Quepem": "403705",
          "Canacona": "403702",
          "Dharbandora": "403406",
          "Ponda": "403401"
        }
      }
    };
    
    function updateCourses() {
      const dept = departmentSelect.value;
      const currentCourse = "<?= htmlspecialchars($course ?? '') ?>";
      courseSelect.innerHTML = '<option value="">-- Select Course --</option>';
      if (courses[dept]) {
        courses[dept].forEach(function(course) {
          const opt = document.createElement('option');
          opt.value = course;
          opt.textContent = course;
          if (course === currentCourse) {
          opt.selected = true;
          }
          courseSelect.appendChild(opt);
        });
      }
    }
    
    function updateCasteCategories() {
      const religion = religionSelect.value;
      const currentCaste = "<?= htmlspecialchars($caste_category ?? '') ?>";
      
      casteSelect.innerHTML = '<option value="">-- Select Caste Category --</option>';
      
      if (casteCategories[religion]) {
        casteCategories[religion].forEach(function(category) {
          const opt = document.createElement('option');
          opt.value = category;
          opt.textContent = category;
          if (category === currentCaste) {
            opt.selected = true;
          }
          casteSelect.appendChild(opt);
        });
      }
      
      // Handle "Others" religion
      if (religion === 'Others') {
        otherReligionDiv.style.display = 'block';
        otherReligionInput.required = true;
      } else {
        otherReligionDiv.style.display = 'none';
        otherReligionInput.required = false;
      }
    }
    
    function updateDistricts() {
      const state = stateSelect.value;
      const currentDistrict = "<?= htmlspecialchars($district ?? '') ?>";
      districtSelect.innerHTML = '<option value="">-- Select District --</option>';
      if (stateDistrictTehsilPincode[state]) {
        Object.keys(stateDistrictTehsilPincode[state]).forEach(function(district) {
          const opt = document.createElement('option');
          opt.value = district;
          opt.textContent = district;
          if (district === currentDistrict) {
            opt.selected = true;
          }
          districtSelect.appendChild(opt);
        });
      }
      updateTehsils();
    }
    
    function updateTehsils() {
      const state = stateSelect.value;
      const district = districtSelect.value;
      const currentTehsil = "<?= htmlspecialchars($tehsil ?? '') ?>";
      tehsilSelect.innerHTML = '<option value="">-- Select Tehsil --</option>';
      if (stateDistrictTehsilPincode[state] && stateDistrictTehsilPincode[state][district]) {
        Object.keys(stateDistrictTehsilPincode[state][district]).forEach(function(tehsil) {
          const opt = document.createElement('option');
          opt.value = tehsil;
          opt.textContent = tehsil;
          if (tehsil === currentTehsil) {
            opt.selected = true;
          }
          tehsilSelect.appendChild(opt);
        });
      }
      updatePincode();
    }
    
    function updatePincode() {
      const state = stateSelect.value;
      const district = districtSelect.value;
      const tehsil = tehsilSelect.value;
      if (stateDistrictTehsilPincode[state] && stateDistrictTehsilPincode[state][district] && stateDistrictTehsilPincode[state][district][tehsil]) {
        pincodeInput.value = stateDistrictTehsilPincode[state][district][tehsil];
      } else {
        pincodeInput.value = '';
      }
    }
    
    stateSelect.addEventListener('change', function() {
      updateDistricts();
    });
    
    districtSelect.addEventListener('change', function() {
      updateTehsils();
    });
    
    tehsilSelect.addEventListener('change', function() {
      updatePincode();
    });
    
    departmentSelect.addEventListener('change', updateCourses);
    religionSelect.addEventListener('change', updateCasteCategories);
    
    // Initialize
    updateCourses();
    updateCasteCategories();
    updateDistricts();
    updateTehsils();
    updatePincode();
  </script>
</body>
</body>
</html>
