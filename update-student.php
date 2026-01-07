<?php
session_start();

// Prevent caching
header("Cache-Control: no-cache, no-store, must-revalidate");
header("Pragma: no-cache");
header("Expires: 0");

// Check if user is logged in as admin or faculty
if (!isset($_SESSION['username']) || !isset($_SESSION['role'])) {
    if (isset($_SESSION['admin_logged_in'])) {
        // Admin is logged in, set admin role
        $_SESSION['username'] = $_SESSION['admin_logged_in'];
        $_SESSION['role'] = 'admin';
    } else {
        header("Location: faculty-login.php");
        exit();
    }
}

$role = $_SESSION['role'];
$username = $_SESSION['username'];

// Database Connection
$conn = new mysqli("localhost", "root", "", "college_portal", 3308);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get faculty subject if role is faculty
$faculty_subject = null;
if ($role === 'faculty') {
    $stmt = $conn->prepare("SELECT subject FROM faculty WHERE username=?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows === 0) {
        die("Faculty subject not found.");
    }
    $faculty = $result->fetch_assoc();
    $faculty_subject = $faculty['subject'];
    $stmt->close();
}

// Handle GET request (show student data for editing)
if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['id'])) {
    $student_id = (int)$_GET['id'];

    // Fetch student data with user info
    $stmt = $conn->prepare("SELECT s.*, u.username FROM students s INNER JOIN users u ON s.user_id = u.id WHERE s.id = ?");
    $stmt->bind_param("i", $student_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 0) {
        header("Location: manage-students.php?message=Student not found&type=error");
        exit();
    }

    $student = $result->fetch_assoc();
    $stmt->close();

    // Access control: faculty can only edit students in their subject/course
    if ($role === 'faculty') {
        $faculty_course = str_replace([' ', '.'], '', $faculty_subject);
        $student_course = str_replace([' ', '.'], '', $student['course']);
        if ($faculty_course !== $student_course) {
            die("Access denied: You can only edit students in your assigned course.");
        }
    }
}

// Handle POST request (update student data)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $student_id = (int)$_POST['student_id'];
    // Validate and normalize inputs
    $first_name = trim(ucwords(strtolower($_POST['first_name'])));
    $surname = trim(ucwords(strtolower($_POST['surname'])));
    $father_name = trim(ucwords(strtolower($_POST['father_name'])));
    $mother_name = trim(ucwords(strtolower($_POST['mother_name'])));
    $dob = $_POST['dob'];
    $gender = $_POST['gender'];
    $religion = trim(ucwords(strtolower($_POST['religion'])));
    $caste_category = trim(ucwords(strtolower($_POST['caste_category'])));
    $city = trim(ucwords(strtolower($_POST['city'])));
    $tehsil = trim(ucwords(strtolower($_POST['tehsil'])));
    $district = trim(ucwords(strtolower($_POST['district'])));
    $state = trim(ucwords(strtolower($_POST['state'])));
    $address_line = trim($_POST['address_line']);
    $pincode = trim($_POST['pincode']);
    $aadhaar = trim($_POST['aadhaar']);
    $department = $_POST['department'];
    $course = $_POST['course'];
    $year_of_admission = $_POST['year_of_admission'];
    $status = $_POST['status'];
    $username_new = trim($_POST['username']);

    $success = false;
    $error_message = "";

    // Validate inputs
    if (empty($first_name) || empty($surname) || empty($father_name) || empty($mother_name) || empty($dob) || empty($gender) || empty($religion) || empty($caste_category) || empty($address_line) || empty($city) || empty($tehsil) || empty($district) || empty($state) || empty($pincode) || empty($aadhaar) || empty($department) || empty($course) || empty($year_of_admission) || empty($status)) {
        $error_message = "All fields are required!";
    } elseif (strlen($aadhaar) != 12 || !ctype_digit($aadhaar)) {
        $error_message = "Aadhaar number must be 12 digits!";
    } else {
        // Access control: faculty can only update students in their course
        if ($role === 'faculty') {
            $faculty_course = str_replace([' ', '.'], '', $faculty_subject);
            $student_course = str_replace([' ', '.'], '', $course);
            if ($faculty_course !== $student_course) {
                die("Access denied: You can only update students in your assigned course.");
            }
        }

        $conn->begin_transaction();

        try {
            // Get user_id for this student
            $get_user_stmt = $conn->prepare("SELECT user_id FROM students WHERE id = ?");
            $get_user_stmt->bind_param("i", $student_id);
            $get_user_stmt->execute();
            $result = $get_user_stmt->get_result();

            if ($result->num_rows === 0) {
                throw new Exception("Student not found!");
            }

            $user_data = $result->fetch_assoc();
            $user_id = $user_data['user_id'];
            $get_user_stmt->close();

            // Update students table - simplified without username changes
            $update_student_stmt = $conn->prepare("UPDATE students SET first_name = ?, surname = ?, father_name = ?, mother_name = ?, dob = ?, gender = ?, religion = ?, caste_category = ?, address_line = ?, city = ?, tehsil = ?, district = ?, state = ?, pincode = ?, aadhaar = ?, department = ?, course = ?, year_of_admission = ?, status = ? WHERE id = ?");
            $update_student_stmt->bind_param("sssssssssssssssssssi", $first_name, $surname, $father_name, $mother_name, $dob, $gender, $religion, $caste_category, $address_line, $city, $tehsil, $district, $state, $pincode, $aadhaar, $department, $course, $year_of_admission, $status, $student_id);

            if (!$update_student_stmt->execute()) {
                throw new Exception("Error updating student details: " . $update_student_stmt->error);
            }

            $update_student_stmt->close();

            // Commit transaction
            $conn->commit();
            $success = true;

        } catch (Exception $e) {
            // Rollback transaction on error
            $conn->rollback();
            $error_message = $e->getMessage();
        }
    }

    $conn->close();

    // Redirect back to manage students page with status
    if ($success) {
        header("Location: manage-students.php?message=Student updated successfully&type=success");
    } else {
        header("Location: manage-students.php?message=" . urlencode($error_message) . "&type=error");
    }
    exit();
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Student - Admin/Faculty Panel</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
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
        .button-group {
            margin-top: 20px;
            display: flex;
            gap: 10px;
        }
        button {
            flex: 1;
            padding: 10px;
            border: none;
            border-radius: 5px;
            font-weight: bold;
            cursor: pointer;
        }
        .update-btn {
            background-color: #007bff;
            color: white;
        }
        .update-btn:hover {
            background-color: #0056b3;
        }
        .cancel-btn {
            background-color: #6c757d;
            color: white;
        }
        .cancel-btn:hover {
            background-color: #545b62;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Edit Student</h2>
        <?php if (!empty($error_message)): ?>
            <p class="message error"><?= htmlspecialchars($error_message) ?></p>
        <?php endif; ?>
        <form method="POST" action="">
            <input type="hidden" name="student_id" value="<?= $student['id'] ?>" />
            <label for="first_name">First Name:</label>
            <input type="text" name="first_name" value="<?= htmlspecialchars($student['first_name']) ?>" required />
            <label for="surname">Surname:</label>
            <input type="text" name="surname" value="<?= htmlspecialchars($student['surname']) ?>" required />
            <label for="father_name">Father’s Name:</label>
            <input type="text" name="father_name" value="<?= htmlspecialchars($student['father_name']) ?>" required />
            <label for="mother_name">Mother’s Name:</label>
            <input type="text" name="mother_name" value="<?= htmlspecialchars($student['mother_name']) ?>" required />
            <label for="dob">Date of Birth:</label>
            <input type="date" name="dob" value="<?= isset($student['dob']) ? htmlspecialchars($student['dob']) : '' ?>" required />
            <label for="gender">Gender:</label>
            <select name="gender" required>
                <option value="">-- Select Gender --</option>
                <option value="Male" <?= $student['gender'] === 'Male' ? 'selected' : '' ?>>Male</option>
                <option value="Female" <?= $student['gender'] === 'Female' ? 'selected' : '' ?>>Female</option>
                <option value="Other" <?= $student['gender'] === 'Other' ? 'selected' : '' ?>>Other</option>
            </select>
            <label for="religion">Religion:</label>
            <select name="religion" id="religion" required>
                <option value="">-- Select Religion --</option>
                <option value="Hindu" <?= $student['religion'] === 'Hindu' ? 'selected' : '' ?>>Hindu</option>
                <option value="Muslim" <?= $student['religion'] === 'Muslim' ? 'selected' : '' ?>>Muslim</option>
                <option value="Christian" <?= $student['religion'] === 'Christian' ? 'selected' : '' ?>>Christian</option>
                <option value="Sikh" <?= $student['religion'] === 'Sikh' ? 'selected' : '' ?>>Sikh</option>
                <option value="Buddhist" <?= $student['religion'] === 'Buddhist' ? 'selected' : '' ?>>Buddhist</option>
                <option value="Others" <?= $student['religion'] === 'Others' ? 'selected' : '' ?>>Others</option>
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
            <textarea name="address_line" rows="2" required><?= htmlspecialchars($student['address_line']) ?></textarea>
            
            <label for="state">State:</label>
            <select name="state" id="state" required>
                <option value="">-- Select State --</option>
                <option value="Maharashtra" <?= $student['state'] === 'Maharashtra' ? 'selected' : '' ?>>Maharashtra</option>
                <option value="Goa" <?= $student['state'] === 'Goa' ? 'selected' : '' ?>>Goa</option>
            </select>
            
            <label for="district">District:</label>
            <select name="district" id="district" required>
                <option value="">-- Select District --</option>
            </select>
            
            <label for="tehsil">Tehsil:</label>
            <select name="tehsil" id="tehsil" required>
                <option value="">-- Select Tehsil --</option>
            </select>
            
            <label for="city">City/Town/Village:</label>
            <input type="text" name="city" value="<?= htmlspecialchars($student['city']) ?>" required />
            
            <label for="pincode">Pincode:</label>
            <input type="text" name="pincode" id="pincode" value="<?= htmlspecialchars($student['pincode']) ?>" required readonly />
            <label for="aadhaar">Aadhaar Card Number:</label>
            <input type="text" name="aadhaar" value="<?= htmlspecialchars($student['aadhaar']) ?>" required maxlength="12" minlength="12" pattern="\d{12}" title="12 digit Aadhaar number" />
            <label for="department">Department:</label>
            <select name="department" id="department" required>
                <option value="">-- Select Department --</option>
                <option value="Science" <?= $student['department'] === 'Science' ? 'selected' : '' ?>>Science</option>
                <option value="Commerce" <?= $student['department'] === 'Commerce' ? 'selected' : '' ?>>Commerce</option>
                <option value="Arts" <?= $student['department'] === 'Arts' ? 'selected' : '' ?>>Arts</option>
            </select>
            <label for="course">Course:</label>
            <select name="course" id="course" required>
                <option value="">-- Select Course --</option>
            </select>
            <label for="year_of_admission">Year of Admission:</label>
            <input type="number" name="year_of_admission" min="2000" max="2099" value="<?= htmlspecialchars($student['year_of_admission']) ?>" required />
            <label for="status">Status:</label>
            <select name="status" required>
                <option value="">-- Select Status --</option>
                <option value="Active" <?= $student['status'] === 'Active' ? 'selected' : '' ?>>Active</option>
                <option value="Inactive" <?= $student['status'] === 'Inactive' ? 'selected' : '' ?>>Inactive</option>
                <option value="Graduated" <?= $student['status'] === 'Graduated' ? 'selected' : '' ?>>Graduated</option>
            </select>
            <label for="username">Username (PRN):</label>
            <input type="text" name="username" value="<?= htmlspecialchars($student['username']) ?>" readonly />
            <div class="button-group">
                <button type="submit" class="update-btn">Update Student</button>
                <button type="button" class="cancel-btn" onclick="window.location.href='manage-students.php'">Cancel</button>
            </div>
        </form>
    </div>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const departmentSelect = document.getElementById('department');
            const courseSelect = document.getElementById('course');
            const religionSelect = document.getElementById('religion');
            const casteSelect = document.getElementById('caste_category');
            const otherReligionDiv = document.getElementById('other_religion_div');
            const otherReligionInput = document.getElementById('other_religion');
            const yearOfAdmissionInput = document.querySelector('input[name="year_of_admission"]');
            const usernameInput = document.querySelector('input[name="username"]');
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
                const currentCourse = "<?= htmlspecialchars($student['course']) ?>";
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
                updatePRN();
                // Set the current course after repopulating options
                if (currentCourse) {
                    courseSelect.value = currentCourse;
                }
            }

            function updateCasteCategories() {
                const religion = religionSelect.value;
                const currentCaste = "<?= htmlspecialchars($student['caste_category']) ?>";
                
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
                const currentDistrict = "<?= htmlspecialchars($student['district']) ?>";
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
                const currentTehsil = "<?= htmlspecialchars($student['tehsil']) ?>";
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

            function updatePRN() {
                const year = yearOfAdmissionInput.value;
                const dept = departmentSelect.value;
                const course = courseSelect.value;

                if (!year || !dept || !course) {
                    usernameInput.value = '';
                    return;
                }

                const deptCodes = {
                    "Science": "SC",
                    "Commerce": "CM",
                    "Arts": "AR"
                };
                const courseCodes = {
                    "B.Sc. Computer Science": "CS",
                    "B.Sc. Physics": "PH",
                    "B.Sc. Chemistry": "CH",
                    "B.Sc. Information Technology": "IT",
                    "B.Com. Banking & Insurance": "BI",
                    "B.A. Hindi": "HN",
                    "B.A. English": "EN",
                    "B.A. Marathi": "MR"
                };

                const deptCode = deptCodes[dept] || "XX";
                const courseCode = courseCodes[course] || "XX";

                // For update, we cannot generate the last 4 digits here, so just show prefix
                usernameInput.value = year + deptCode + courseCode + "####";
            }

            if(departmentSelect && courseSelect && yearOfAdmissionInput && usernameInput) {
                departmentSelect.addEventListener('change', updateCourses);
                courseSelect.addEventListener('change', updatePRN);
                courseSelect.addEventListener('focus', function() {
                    if (courseSelect.options.length <= 1) { // only default option present
                        updateCourses();
                    }
                });
                yearOfAdmissionInput.addEventListener('input', updatePRN);
                religionSelect.addEventListener('change', updateCasteCategories);
                stateSelect.addEventListener('change', updateDistricts);
                districtSelect.addEventListener('change', updateTehsils);
                tehsilSelect.addEventListener('change', updatePincode);

                updateCourses();
                updateCasteCategories();
                updateDistricts();
                updateTehsils();
                updatePincode();
            }
        });
    </script>
</body>
</html>
