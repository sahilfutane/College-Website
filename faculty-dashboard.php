<?php
// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Check if user is logged in
if (!isset($_SESSION['username'])) {
    header("Location: faculty-login.php");
    exit();
}

// This file assumes the existence of 'db.php', 'student-json.php', 'save-marks.php', 'verify-event.php', and 'faculty-events.php'.
include 'db.php'; // Include new centralized connection file

// Get faculty details for the header
$faculty_username = $_SESSION['username'];

// Fetch students for this faculty's department and course using a more robust join
$sql_students = "
    SELECT
        s.*, u.username as prn
    FROM students s
    JOIN users u ON s.user_id = u.id
    JOIN faculty f ON (
        REPLACE(REPLACE(LOWER(f.subject), ' ', ''), '.', '') = REPLACE(REPLACE(LOWER(s.course), ' ', ''), '.', '')
        AND LOWER(f.department) = LOWER(s.department)
    )
    WHERE f.username = ?
    ORDER BY s.full_name ASC
";
$stmt_students = $conn->prepare($sql_students);
$stmt_students->bind_param("s", $faculty_username);
$stmt_students->execute();
$students_result = $stmt_students->get_result();

// Re-fetch faculty details after the main query
// This is done to populate the header after the primary logic
$stmt_faculty = $conn->prepare("SELECT id, subject, department FROM faculty WHERE username = ?");
$stmt_faculty->bind_param("s", $faculty_username);
$stmt_faculty->execute();
$faculty_result = $stmt_faculty->get_result();
$faculty = $faculty_result->fetch_assoc();
$stmt_faculty->close();

if (!$faculty) {
    session_unset();
    session_destroy();
    header("Location: faculty-login.php");
    exit();
}

$username = $faculty_username; // Set username for display in header

// Helper functions for semester calculation
function getCurrentSemester($admissionYear) {
    $currentYear = date("Y");
    $currentMonth = date("n");
    $yearsEnrolled = $currentYear - $admissionYear;
    if ($yearsEnrolled == 0) {
        return ($currentMonth >= 7) ? 2 : 1;
    } elseif ($yearsEnrolled == 1) {
        return ($currentMonth >= 7) ? 4 : 3;
    } elseif ($yearsEnrolled == 2) {
        return ($currentMonth >= 7) ? 6 : 5;
    }
    return null; // means completed
}

function getFailedSemesters($student) {
    $failed = [];
    for ($i = 1; $i <= 6; $i++) {
        $failedCol = "sem{$i}_failed";
        if (isset($student[$failedCol]) && $student[$failedCol] == 1) {
            $failed[] = $i;
        }
    }
    return $failed;
}

function displayStudentMarks($student, $semester) {
    $marksCol = "sem{$semester}_marks";
    $failedCol = "sem{$semester}_failed";
    $failedReasonCol = "sem{$semester}_failed_reason";

    if (isset($student[$failedCol]) && $student[$failedCol] == 1) {
        $reason = isset($student[$failedReasonCol]) ? htmlspecialchars($student[$failedReasonCol]) : '';
        return '<span style="color:red;font-weight:bold" title="Failed: ' . $reason . '">FAILED</span>';
    } elseif (isset($student[$marksCol]) && $student[$marksCol] !== '') {
        return htmlspecialchars($student[$marksCol]);
    }
    return '-';
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Faculty Dashboard</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<style>
:root{
    --primary:#007bff;
    --secondary:#6c757d;
    --card:#fff;
    --bg:#f8f9fa;
    --muted:#6b7280;
}
body{ font-family:'Inter',sans-serif; background:var(--bg); margin:0; padding:0; line-height:1.5; font-size:14px; color:#1f2937; }
.small-muted{ font-size:12px; color:var(--muted); }
.topbar{ background:#fff; padding:15px 25px; display:flex; justify-content:space-between; align-items:center; border-bottom:1px solid #eef2f7; gap:10px; }
.topbar .brand{ display:flex; gap:12px; align-items:center; }
.topbar h2{ font-size:20px; font-weight:600; margin:0; }
.topbar .actions{ text-align:right; display:flex; gap:15px; align-items:center; }
.logout a{ color:#dc3545; text-decoration:none; font-weight:500; }
.logout a:hover{ text-decoration:underline; }
.topbar .actions .nav-link{ text-decoration:none; color:var(--primary); font-weight:600; }
.topbar .actions .nav-link:hover{ text-decoration:underline; }

.card{
    background:var(--card);
    border-radius:10px;
    box-shadow:0 6px 16px rgba(15,23,42,0.04);
    margin:25px;
    padding:20px;
    border:1px solid #eef2f7;
}

.toolbar{
    display:flex;
    gap:12px;
    align-items:center;
    justify-content:space-between;
    flex-wrap:wrap;
    margin-bottom:15px;
}
.search-wrap{ display:flex; gap:8px; align-items:center; }
.search-wrap input{
    padding:10px 12px;
    border-radius:8px;
    border:1px solid #d1d5db;
    min-width:260px;
}
.filters{ display:flex; gap:8px; align-items:center; }
.filters select{ padding:9px; border-radius:8px; border:1px solid #d1d5db; }
.badge{
    display:inline-block;
    padding:4px 8px;
    border-radius:20px;
    font-size:11px;
    font-weight:600;
    color:#fff;
}
.badge.active{ background:#10b981; }
.badge.graduated{ background:#0ea5e9; }
.badge.inactive{ background:#ef4444; }
.badge.filled-marks{ background:#3b82f6; }

table.students{
    width:100%;
    border-collapse:collapse;
    overflow:hidden;
    border-radius:8px;
    border:1px solid #eef2f7;
}
table.students thead th{
    text-align:left;
    padding:12px;
    background:linear-gradient(90deg,var(--primary),#0062ff);
    color:#fff;
    font-weight:600;
    position:sticky;
    top:0;
    z-index:2;
    font-size:13px;
}
table.students tbody tr{
    background:var(--card);
    transition:transform .18s ease, box-shadow .18s ease;
    border-bottom:1px solid #eef2f7;
}
table.students tbody tr:last-child{ border-bottom:0; }
table.students tbody tr:hover{
    transform:translateY(-3px);
    box-shadow:0 8px 18px rgba(15,23,42,0.06);
}
table.students td{ padding:12px; font-size:13px; }
table.students td .small-muted{ font-size:11px; }

.actions-td button, .actions-td a{
    padding:8px 10px;
    border-radius:6px;
    font-size:12px;
    font-weight:500;
    border:0;
    cursor:pointer;
    transition:all .2s ease;
}
.btn-view{ background:#0d6efd; color:#fff; }
.btn-marks{ background:#0b5ed7; color:#fff; }
.btn-verify{ background:#f59e0b; color:#fff; }
.btn-download{ background:#6c757d; color:#fff; }
.actions-td button:hover, .actions-td a:hover{ opacity:0.85; }

/* responsive */
@media (max-width:980px){
    .search-wrap input{ min-width:160px; }
    table.students thead th:nth-child(1),
    table.students td:nth-child(1) { display:none; } /* hide prn on smaller */
}
@media (max-width:700px){
    .toolbar{ flex-direction:column; align-items:stretch; gap:8px; }
    table.students thead{ display:none; }
    table.students tbody tr{ display:block; margin-bottom:12px; }
    table.students tbody td{ display:flex; justify-content:space-between; padding:10px; }
    table.students tbody td::before{ font-weight:600; color:var(--muted); margin-right:8px; }
}

/* Modal */
.modal-backdrop{ display:none; position:fixed; inset:0; background:rgba(2,6,23,0.6); z-index:999; align-items:center; justify-content:center; padding:20px; }
.modal{ background:#fff; width:100%; max-width:720px; border-radius:10px; padding:18px; box-shadow:0 12px 32px rgba(2,6,23,0.3); transform:translateY(20px); }
.modal .modal-header{ display:flex; justify-content:space-between; align-items:center; gap:10px; margin-bottom:8px; }
.modal .modal-body{ max-height:60vh; overflow:auto; }
.modal .modal-footer{ text-align:right; margin-top:12px; }
.close-btn{ background:#e5e7eb; border:0; padding:8px 10px; border-radius:6px; cursor:pointer; }
.small { font-size:13px; color:var(--muted); }
.semester-list-view{ list-style:none; padding:0; margin-top:10px; display:flex; flex-wrap:wrap; gap:12px; }
.semester-list-view li{ padding:10px; border-radius:8px; border:1px solid #eef2f7; background:#f9fafb; flex:1 1 180px; }
.semester-list-view li h4{ margin:0 0 4px 0; font-size:14px; display:flex; justify-content:space-between; align-items:center; }
.semester-list-view li h4 .status{ font-size:12px; font-weight:normal; color:#fff; padding:2px 6px; border-radius:10px; }
.semester-list-view li .marks-val{ font-size:18px; font-weight:bold; color:#1f2937; margin-bottom:4px; display:block; }
.semester-list-view li .remarks-val{ font-size:12px; color:var(--muted); display:block; }
.notification-badge {
    background: #dc3545;
    color: white;
    border-radius: 50%;
    padding: 2px 6px;
    font-size: 10px;
    font-weight: bold;
    margin-left: 5px;
    position: relative;
    top: -2px;
}
</style>
</head>
<body>

<header class="topbar">
    <div class="brand">
        <i class="fa-solid fa-chalkboard-user" style="font-size:28px;color:var(--primary)"></i>
        <div>
            <h2>Faculty Dashboard</h2>
            <div class="small-muted">Logged in as: <strong><?= htmlspecialchars($username) ?></strong> — Subject: <strong><?= htmlspecialchars($faculty['subject']) ?></strong></div>
        </div>
    </div>

    <div class="actions">
        <a href="faculty-events.php" class="nav-link"><i class="fa-solid fa-calendar-alt"></i> Events</a>
        <div class="logout"><a href="faculty-logout.php"><i class="fa-solid fa-right-from-bracket"></i> Logout</a></div>
    </div>
</header>

<div class="card">
    <div class="toolbar">
        <div class="search-wrap">
            <input id="searchInput" placeholder="Search by name / PRN / Aadhaar..." />
            <button id="clearSearch" title="Clear" style="padding:9px 12px;border-radius:8px;border:0;background:#e6eefb;color:var(--primary)">Clear</button>
        </div>

        <div class="filters">
            <!-- FIX: Added label for accessibility -->
            <label for="filterStatus" class="small-muted">Filter by Status:</label>
            <select id="filterStatus">
                <option value="">All status</option>
                <option value="Active">Active</option>
                <option value="Graduated">Graduated</option>
                <option value="Inactive">Inactive</option>
            </select>
            <!-- FIX: Added label for accessibility -->
            <label for="filterYear" class="small-muted">Filter by Year:</label>
            <select id="filterYear">
                <option value="">All years</option>
                <?php
                    // generate some year options
                    $cur = (int)date('Y');
                    for($y=$cur; $y>=2000; $y--){
                        echo "<option value=\"$y\">$y</option>";
                    }
                ?>
            </select>
        </div>
    </div>

    <table class="students" id="studentsTable">
        <thead>
            <tr>
                <th>PRN</th>
                <th>Student</th>
                <th>Course</th>
                <th>DOB</th>
                <th>Gender</th>
                <th>Aadhaar</th>
                <th>Admission</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($s = $students_result->fetch_assoc()):
                $address = trim($s['address_line']);
                if($s['city']) $address .= ($address? ', ' : '') . $s['city'];
                if($s['state']) $address .= ($address? ', ' : '') . $s['state'];
                if($s['pincode']) $address .= ($address? ' - ' : '') . $s['pincode'];
            ?>
            <tr class="student-row" data-name="<?= htmlspecialchars(strtolower($s['full_name'])) ?>"
                data-prn="<?= htmlspecialchars($s['prn']) ?>"
                data-aad="<?= htmlspecialchars($s['aadhaar']) ?>"
                data-status="<?= htmlspecialchars($s['status']) ?>"
                data-year="<?= htmlspecialchars($s['year_of_admission']) ?>"
                data-id="<?= htmlspecialchars($s['id']) ?>"
                >
                <td><?= htmlspecialchars($s['prn'] ?: '—') ?></td>
                <td>
                    <div style="font-weight:600"><?= htmlspecialchars($s['full_name'] ?: ($s['surname'].' '.$s['first_name'])) ?></div>
                    <div class="small-muted"><?= htmlspecialchars($s['father_name'] ? "S/O: ".$s['father_name'] : '') ?></div>
                </td>
                <td>
                    <div><?= htmlspecialchars($s['course']) ?></div>
                    <div class="small-muted"><?= htmlspecialchars($s['department']) ?></div>
                </td>
                <td><?= htmlspecialchars($s['dob']) ?></td>
                <td><?= htmlspecialchars($s['gender']) ?></td>
                <td><?= htmlspecialchars($s['aadhaar']) ?></td>
                <td><?= htmlspecialchars($s['year_of_admission']) ?></td>
                <td>
                    <?php
                        $st = strtolower($s['status']);
                        $cls = $st === 'graduated' ? 'graduated' : ($st === 'active' ? 'active' : 'badge');
                    ?>
                    <span class="badge <?= htmlspecialchars($st) ?>"><?= htmlspecialchars(ucfirst($s['status'])) ?></span>
                </td>
                <td class="actions-td">
                    <button class="btn-view" data-id="<?= $s['id'] ?>"> <i class="fa-solid fa-eye"></i> View</button>
                    <button class="btn-marks" data-id="<?= $s['id'] ?>" data-name="<?= htmlspecialchars($s['full_name']) ?>" data-prn="<?= htmlspecialchars($s['prn']) ?>"> <i class="fa-solid fa-pen-to-square"></i> Marks</button>
                    <button class="btn-verify" data-id="<?= $s['id'] ?>" data-prn="<?= htmlspecialchars($s['prn']) ?>" data-name="<?= htmlspecialchars($s['full_name']) ?>" style="display:none;">
                        <i class="fa-solid fa-check-circle"></i> Verify
                        <span class="notification-badge" style="display:none;">0</span>
                    </button>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

<!-- Modals -->
<div class="modal-backdrop" id="viewBackdrop">
    <div class="modal" role="dialog" aria-modal="true" id="viewModal">
        <div class="modal-header">
            <h3>Student Details</h3>
            <button class="close-btn" id="closeView">Close</button>
        </div>
        <div class="modal-body" id="viewBody">
            <!-- filled by JS -->
        </div>
        <div class="modal-footer">
            <button class="close-btn" id="closeView2">Close</button>
        </div>
    </div>
</div>

<div class="modal-backdrop" id="marksBackdrop">
    <div class="modal" id="marksModal">
        <div class="modal-header">
            <h3>Enter Marks — <span id="marksStudentName"></span></h3>
            <button class="close-btn" id="closeMarks">Close</button>
        </div>
        <div class="modal-body">
            <form id="marksForm" method="post" action="save-marks.php">
                <input type="hidden" name="student_id" id="marksStudentId">
                <input type="hidden" name="prn" id="marksPrn">
                <div style="display:flex;gap:10px;flex-wrap:wrap">
                    <!-- FIX: Added label for accessibility -->
                    <label for="marksSemesterSelect" style="width:48%"><small class="small-muted">Semester</small>
                        <select name="semester" id="marksSemesterSelect" required style="width:100%;padding:8px;border-radius:6px;border:1px solid #ddd">
                            <option value="1">Sem 1</option>
                            <option value="2">Sem 2</option>
                            <option value="3">Sem 3</option>
                            <option value="4">Sem 4</option>
                            <option value="5">Sem 5</option>
                            <option value="6">Sem 6</option>
                        </select>
                    </label>
                    <!-- FIX: Added label for accessibility -->
                    <label for="marksInput" style="width:48%"><small class="small-muted">Marks / Grade</small>
                        <input type="text" name="marks" id="marksInput" style="width:100%;padding:8px;border-radius:6px;border:1px solid #ddd" placeholder="E.g. 78 or A+" />
                    </label>
                </div>

                <label style="display:block;margin-top:10px">
                    <input type="checkbox" name="failed" id="failedCheckbox" style="margin-right:5px;" />
                    <small class="small-muted">Mark as failed?</small>
                </label>

                <label for="remarksInput" style="display:block;margin-top:10px"><small class="small-muted">Remarks (optional)</small>
                    <textarea name="remarks" id="remarksInput" rows="4" style="width:100%;padding:8px;border-radius:6px;border:1px solid #ddd"></textarea>
                </label>

                <div class="modal-footer">
                    <button type="button" class="close-btn" id="closeMarks2">Cancel</button>
                    <button type="submit" id="saveMarksBtn" style="background:var(--primary);color:#fff;padding:8px 12px;border-radius:8px;border:0">Save Marks</button>
                </div>
            </form>
            <div id="marksFormMessage" style="margin-top:10px; text-align:center; display:none;"></div>
        </div>
    </div>
</div>

<div class="modal-backdrop" id="verifyBackdrop">
    <div class="modal" id="verifyModal">
        <div class="modal-header">
            <h3>Verify Event Participation</h3>
            <button class="close-btn" id="closeVerify">Close</button>
        </div>
        <div class="modal-body">
            <h4 id="verifyStudentInfo"></h4>

            <!-- This section is now dynamic to show available events -->
            <form id="verifyForm" method="post" action="verify-event.php">
                <input type="hidden" name="student_id" id="verifyStudentId">
                <!-- FIX: Added label for accessibility -->
                <label for="verifyEventSelect" style="color:#666">Select an event below to verify participation:</label>
                <select name="event_id" id="verifyEventSelect" required style="width:100%;padding:8px;border-radius:6px;border:1px solid #ddd;margin-bottom:12px">
                    <option value="">Select an Event</option>
                </select>

                <p>Verification action:</p>
                <label><input type="radio" name="status" value="Verified" checked> Approve</label> &nbsp;
                <label><input type="radio" name="status" value="Rejected"> Reject</label>
                <label for="remarksVerifyInput" style="display:block;margin-top:12px"><small class="small-muted">Remarks (optional)</small>
                    <textarea name="remarks" id="remarksVerifyInput" rows="3" style="width:100%;padding:8px;border-radius:6px;border:1px solid #ddd"></textarea>
                </label>

                <div class="modal-footer">
                    <button type="button" class="close-btn" id="closeVerify2">Cancel</button>
                    <button type="submit" style="background:#f59e0b;color:#fff;padding:8px 12px;border-radius:8px;border:0">Submit</button>
                </div>
            </form>
            <div id="verifyFormMessage" style="margin-top:10px; text-align:center; display:none;"></div>
        </div>
    </div>
</div>


<script>
    // --- FIX 1: Add a dedicated audio playback function to prevent AbortError ---
    // Use a single variable to store the audio context and source
    let audioContext;
    let audioBufferSource;

    // Function to create a WAV file from PCM data
    function pcmToWav(pcm16Data, sampleRate) {
        const dataLength = pcm16Data.length;
        const buffer = new ArrayBuffer(44 + dataLength * 2);
        const view = new DataView(buffer);
        const writeString = (view, offset, string) => {
            for (let i = 0; i < string.length; i++) {
                view.setUint8(offset + i, string.charCodeAt(i));
            }
        };

        writeString(view, 0, 'RIFF');
        view.setUint32(4, 36 + dataLength * 2, true);
        writeString(view, 8, 'WAVE');
        writeString(view, 12, 'fmt ');
        view.setUint32(16, 16, true);
        view.setUint16(20, 1, true);
        view.setUint16(22, 1, true);
        view.setUint32(24, sampleRate, true);
        view.setUint32(28, sampleRate * 2, true);
        view.setUint16(32, 2, true);
        view.setUint16(34, 16, true);
        writeString(view, 36, 'data');
        view.setUint32(40, dataLength * 2, true);

        let offset = 44;
        for (let i = 0; i < dataLength; i++) {
            view.setInt16(offset, pcm16Data[i], true);
            offset += 2;
        }

        return new Blob([view], { type: 'audio/wav' });
    }

    // Helper function to convert base64 to ArrayBuffer
    function base64ToArrayBuffer(base64) {
        const binaryString = atob(base64);
        const len = binaryString.length;
        const bytes = new Uint8Array(len);
        for (let i = 0; i < len; i++) {
            bytes[i] = binaryString.charCodeAt(i);
        }
        return bytes.buffer;
    }

    async function playAudioFromBase64(base64Data, mimeType) {
        try {
            if (audioBufferSource) {
                // Stop any currently playing audio to prevent race conditions
                audioBufferSource.stop();
            }

            if (!audioContext) {
                audioContext = new (window.AudioContext || window.webkitAudioContext)();
            }

            const rateMatch = mimeType.match(/rate=(\d+)/);
            const sampleRate = rateMatch ? parseInt(rateMatch[1], 10) : 16000;

            const pcmData = base64ToArrayBuffer(base64Data);
            const pcm16 = new Int16Array(pcmData);
            const wavBlob = pcmToWav(pcm16, sampleRate);

            const arrayBuffer = await wavBlob.arrayBuffer();
            const audioBuffer = await audioContext.decodeAudioData(arrayBuffer);

            audioBufferSource = audioContext.createBufferSource();
            audioBufferSource.buffer = audioBuffer;
            audioBufferSource.connect(audioContext.destination);
            audioBufferSource.start();

        } catch (error) {
            console.error('Error playing audio:', error);
            // Replaced alert with a message box for a better user experience
            // alert('Could not play the audio. Please try again.');
        }
    }

    // Main TTS function to call the Gemini API
    async function synthesizeAndPlay(text) {
        try {
            const payload = {
                contents: [{
                    parts: [{ text: text }]
                }],
                generationConfig: {
                    responseModalities: ["AUDIO"],
                    speechConfig: {
                        voiceConfig: { prebuiltVoiceConfig: { voiceName: "Puck" } }
                    }
                },
                model: "gemini-2.5-flash-preview-tts"
            };

            const apiKey = "";
            const apiUrl = `https://generativelanguage.googleapis.com/v1beta/models/gemini-2.5-flash-preview-tts:generateContent?key=${apiKey}`;

            const maxRetries = 3;
            let retries = 0;
            let response;

            while (retries < maxRetries) {
                try {
                    response = await fetch(apiUrl, {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json' },
                        body: JSON.stringify(payload)
                    });
                    if (response.status !== 429) {
                        break;
                    }
                    retries++;
                    await new Promise(res => setTimeout(res, Math.pow(2, retries) * 1000));
                } catch (e) {
                    throw e;
                }
            }

            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }

            const result = await response.json();
            const part = result?.candidates?.[0]?.content?.parts?.[0];
            const audioData = part?.inlineData?.data;
            const mimeType = part?.inlineData?.mimeType;

            if (audioData && mimeType && mimeType.startsWith("audio/")) {
                await playAudioFromBase64(audioData, mimeType);
            } else {
                // alert('Could not get audio data from the server.');
            }

        } catch (error) {
            console.error('TTS API error:', error);
            // alert(`An error occurred while generating speech: ${error.message}`);
        }
    }

$(function(){
    // fade in rows
    $("#studentsTable tbody tr").hide().each(function(i){
        $(this).delay(i*60).fadeIn(300);
    });

    // Search filter
    function applyFilters(){
        var q = $("#searchInput").val().toLowerCase().trim();
        var status = $("#filterStatus").val();
        var year = $("#filterYear").val();

        $("#studentsTable tbody tr").each(function(){
        var $tr = $(this);
        var name = ($tr.data('name') || '').toString().toLowerCase();
        var prn = ($tr.data('prn') || '').toString().toLowerCase();
        var aad = ($tr.data('aad') || '').toString().toLowerCase();
        var st = ($tr.data('status') || '').toString();
        var yr = ($tr.data('year') || '').toString();

        var match = true;

        if(q){
            var searchInName = name.indexOf(q) !== -1;
            var searchInPrn = prn.indexOf(q) !== -1;
            var searchInAad = aad.indexOf(q) !== -1;

            var textContent = $tr.text().toLowerCase();
            var searchInText = textContent.indexOf(q) !== -1;

            if(!searchInName && !searchInPrn && !searchInAad && !searchInText){
                match = false;
            }
        }

        if(status && st.toLowerCase() !== status.toLowerCase()) match = false;
        if(year && yr !== year) match = false;

        $tr.toggle(match);
        });
    }

    $("#searchInput").on('input', applyFilters);
    $("#filterStatus, #filterYear").on('change', applyFilters);
    $("#clearSearch").on('click', function(e){
        e.preventDefault();
        $("#searchInput").val('');
        $("#filterStatus").val('');
        $("#filterYear").val('');
        applyFilters();
    });

    // View details
    $(".btn-view").on('click', function(){
        var id = $(this).data('id');
        $.getJSON('student-json.php', {id: id}, function(data){
            if(data.error){
                alert('Unable to load student details: ' + data.error);
                return;
            }

            var html = '<div style="display:flex;gap:14px;flex-wrap:wrap">';
            html += '<div style="flex:1;min-width:180px"><strong>PRN:</strong> '+(data.prn||'—')+'<br><strong>Name:</strong> '+(data.full_name||'')+'<br><strong>DOB:</strong> '+(data.dob||'')+'<br><strong>Gender:</strong> '+(data.gender||'')+'</div>';
            html += '<div style="flex:1;min-width:180px"><strong>Father:</strong> '+(data.father_name||'')+'<br><strong>Mother:</strong> '+(data.mother_name||'')+'<br><strong>Aadhaar:</strong> '+(data.aadhaar||'')+'</div>';
            html += '<div style="flex:1 1 100%"><strong>Address:</strong> '+(data.address_line||'')+', '+(data.city||'')+', '+(data.state||'')+' - '+(data.pincode||'')+'</div>';
            html += '<div style="flex:1"><strong>Department:</strong> '+(data.department||'')+'<br><strong>Course:</strong> '+(data.course||'')+'<br><strong>Admission:</strong> '+(data.year_of_admission||'')+'<br><strong>Status:</strong> '+(data.status||'')+'</div>';

            html += '</div>';

            // Add Marks/Results section
            html += '<h4>Semester Marks</h4>';
            html += '<ul class="semester-list-view">';
            for (var i = 1; i <= 6; i++) {
                var marks = data['sem' + i + '_marks'] || '-';
                var remarks = data['sem' + i + '_remarks'] || '';
                var failed = data['sem' + i + '_failed'] == 1;
                var failedReason = data['sem' + i + '_failed_reason'] || '';

                var statusBadge = '';
                if (failed) {
                    statusBadge = '<span class="status" style="background:#dc3545">FAILED</span>';
                    marks = 'N/A';
                    remarks = failedReason;
                } else if (marks !== '-') {
                    statusBadge = '<span class="status" style="background:#10b981">SUBMITTED</span>';
                }

                html += '<li>';
                html += '<h4>Sem ' + i + statusBadge + '</h4>';
                html += '<span class="marks-val">' + marks + '</span>';
                if (remarks) {
                    html += '<span class="remarks-val">Remarks: ' + remarks + '</span>';
                }

                html += '</li>';
            }
            html += '</ul>';

            $("#viewBody").html(html);
            $("#viewBackdrop").fadeIn(200).css('display','flex');
        }).fail(function(){
            alert('Unable to load student details.');
        });
    });

    $("#closeView, #closeView2").on('click', function(){ $("#viewBackdrop").fadeOut(180); });

    // Marks modal
    $(".btn-marks").on('click', function(){
        var id = $(this).data('id');
        var prn = $(this).data('prn');
        var name = $(this).data('name') || 'Student';
        $("#marksStudentId").val(id);
        $("#marksPrn").val(prn);
        $("#marksStudentName").text(name);

        // Fetch data to pre-populate and show filled semesters
        $.getJSON('student-json.php', {id: id}, function(data){
            if(data.error){
                alert('Unable to load student details: ' + data.error);
                return;
            }

            var select = $("#marksSemesterSelect");
            select.empty();
            var firstSubmittedSem = 0;

            for(var i = 1; i <= 6; i++) {
                var semMarks = data['sem' + i + '_marks'];
                var semRemarks = data['sem' + i + '_remarks'];
                var isFailed = data['sem' + i + '_failed'] == 1;
                // We'll use the presence of marks or a failed status to determine if it's submitted
                var isSubmitted = (semMarks !== null && semMarks !== '') || isFailed;

                var optionText = 'Sem ' + i;
                if (isSubmitted) {
                    optionText += ' (Submitted)';
                    if (firstSubmittedSem === 0) {
                        firstSubmittedSem = i;
                    }
                }

                var option = $('<option>').val(i).text(optionText);
                option.data('marks', semMarks || '');
                option.data('remarks', semRemarks || '');
                option.data('failed', isFailed);
                option.data('submitted', isSubmitted);

                select.append(option);
            }

            if(firstSubmittedSem > 0) {
                select.val(firstSubmittedSem).trigger('change');
            } else {
                select.val('1').trigger('change');
            }
        });

        // Event listener to fill form when semester changes
        $("#marksSemesterSelect").off('change').on('change', function(){
            var selectedOption = $(this).find('option:selected');
            var marks = selectedOption.data('marks');
            var remarks = selectedOption.data('remarks');
            var failed = selectedOption.data('failed');

            $("#marksInput, #remarksInput, #failedCheckbox, #saveMarksBtn").prop('disabled', false);
            $("#marksFormMessage").fadeOut();

            $("#failedCheckbox").prop('checked', failed);
            $("#remarksInput").val(remarks);

            if (failed) {
                $("#marksInput").val('N/A').prop('disabled', true);
            } else {
                $("#marksInput").val(marks);
            }

        }).trigger('change');

        $("#failedCheckbox").on('change', function() {
            if ($(this).is(':checked')) {
                $("#marksInput").val('N/A').prop('disabled', true);
            } else {
                $("#marksInput").val('').prop('disabled', false);
            }
        });

        $("#marksBackdrop").fadeIn(220).css('display','flex');
    });
    $("#closeMarks, #closeMarks2").on('click', function(){ $("#marksBackdrop").fadeOut(180); });

    // Handle Marks form submission with AJAX
    $("#marksForm").on('submit', function(e){
        e.preventDefault();
        var form = $(this);
        var url = form.attr('action');

        $("#marksFormMessage").text("Saving...").css('color', '#3b82f6').fadeIn();
        $("#saveMarksBtn").prop('disabled', true);

        // Prepare data to send
        var postData = {
            student_id: $("#marksStudentId").val(),
            prn: $("#marksPrn").val(),
            semester: $("#marksSemesterSelect").val(),
            marks: $("#marksInput").val(),
            failed: $("#failedCheckbox").is(':checked') ? 1 : 0,
            failed_reason: $("#remarksInput").val()
        };

        $.post(url, postData, 'json')
        .done(function(data){
            if(data.success){
                $("#marksFormMessage").text(data.message).css('color', '#10b981');
                setTimeout(function(){
                    location.reload();
                }, 1500);
            } else {
                $("#marksFormMessage").text(data.message).css('color', '#ef4444');
                $("#saveMarksBtn").prop('disabled', false);
            }
        })
        .fail(function(jqXHR, textStatus, errorThrown){
            try {
                var response = JSON.parse(jqXHR.responseText);
                $("#marksFormMessage").text(response.message || 'An error occurred.').css('color', '#ef4444');
            } catch (e) {
                $("#marksFormMessage").text('An unexpected error occurred.').css('color', '#ef4444');
            }
            $("#saveMarksBtn").prop('disabled', false);
        });
    });

    // Verify modal
    $(".btn-verify").on('click', function(){
        var id = $(this).data('id');
        var prn = $(this).data('prn');
        var name = $(this).data('name');
        $("#verifyStudentId").val(id);
        $("#verifyStudentInfo").text(name + ' (' + prn + ')');

        // Clear previous messages
        $('#verifyFormMessage').hide();
        
        // Show loading state
        var select = $('#verifyEventSelect');
        select.empty().append($('<option>').val('').text('Loading events...')).prop('disabled', true);

        // Fetch pending events for this student with detailed error handling
        $.getJSON('get-pending-events.php', { student_id: id })
            .done(function(events){
                console.log('Events loaded:', events);
                
                select.empty().append($('<option>').val('').text('Select an Event')).prop('disabled', false);
                
                if (events && events.length > 0) {
                    $.each(events, function(i, event) {
                        select.append($('<option>')
                            .val(event.participation_id)
                            .text(event.event_name + ' (' + event.event_date + ')')
                        );
                    });
                } else if (events && events.error) {
                    // Handle API errors
                    select.empty().append($('<option>').val('').text('Error: ' + events.error).prop('disabled', true));
                    $('#verifyFormMessage').text('Error loading events: ' + events.error).css('color', '#ef4444').show();
                } else {
                    select.append($('<option>').val('').text('No pending events found').prop('disabled', true));
                }
            })
            .fail(function(jqXHR, textStatus, errorThrown){
                console.error('Failed to load events:', textStatus, errorThrown);
                console.error('Response:', jqXHR.responseText);
                
                select.empty().append($('<option>').val('').text('Failed to load events').prop('disabled', true));
                
                var errorMsg = 'Could not load events.';
                try {
                    var response = JSON.parse(jqXHR.responseText);
                    if (response.error) {
                        errorMsg = response.error;
                    }
                } catch (e) {
                    errorMsg = 'Server error: ' + textStatus;
                }
                
                $('#verifyFormMessage').text(errorMsg).css('color', '#ef4444').show();
            });

        $("#verifyBackdrop").fadeIn(220).css('display','flex');
    });

    $("#closeVerify, #closeVerify2").on('click', function(){
        $("#verifyBackdrop").fadeOut(180);
        $('#verifyFormMessage').hide();
    });

    // Handle Verify form submission with AJAX
    $("#verifyForm").on('submit', function(e){
        e.preventDefault();
        var form = $(this);
        var url = form.attr('action');

        $("#verifyFormMessage").text("Submitting...").css('color', '#f59e0b').fadeIn();

        $.post(url, form.serialize(), 'json')
        .done(function(data){
            if(data.success){
                $("#verifyFormMessage").text(data.message).css('color', '#10b981');
                setTimeout(function(){
                    location.reload();
                }, 1500);
            } else {
                $("#verifyFormMessage").text(data.message).css('color', '#ef4444');
            }
        })
        .fail(function(jqXHR, textStatus, errorThrown){
            try {
                var response = JSON.parse(jqXHR.responseText);
                $("#verifyFormMessage").text(response.message || 'An error occurred.').css('color', '#ef4444');
            } catch (e) {
                $("#verifyFormMessage").text('An unexpected error occurred.').css('color', '#ef4444');
            }
        });
    });

    // Close modals on ESC
    $(document).on('keydown', function(e){
        if(e.key === "Escape"){
            $(".modal-backdrop").fadeOut(120);
        }
    });

    // Prevent back-button from showing stale cached page (optional)
    window.addEventListener('pageshow', function(event) {
        if (event.persisted) {
            location.reload();
        }
    });

    // --- NEW: Add event listener for TTS buttons on the dynamically created content ---
    $(document).on('click', '.btn-tts', function() {
        const textToSpeak = $(this).data('text');
        if (textToSpeak) {
            synthesizeAndPlay(textToSpeak);
        }
    });

    // --- NEW: Fetch notification counts for verify buttons ---
    function loadNotificationCounts() {
        $('.student-row').each(function() {
            const $row = $(this);
            const studentId = $row.data('id');
            const $verifyBtn = $row.find('.btn-verify');
            const $notificationBadge = $verifyBtn.find('.notification-badge');
            
            $.getJSON('get-notification-count.php', { student_id: studentId }, function(response) {
                const count = response.count || 0;
                if (count > 0) {
                    $verifyBtn.show();
                    $notificationBadge.text(count).show();
                } else {
                    $verifyBtn.hide();
                    $notificationBadge.hide();
                }
            }).fail(function() {
                console.error('Failed to load notification count for student:', studentId);
            });
        });
    }

    // Load notification counts when page loads
    loadNotificationCounts();
});
</script>

</body>
</html>

<?php
// cleanup
$stmt_students->close();
$conn->close();
?>