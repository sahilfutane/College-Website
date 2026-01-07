<?php
/**
 * Faculty Dashboard Helper Functions
 * Contains database operations and utility functions for faculty dashboard
 */

// Prevent direct access
if (!defined('FACULTY_FUNCTIONS_INCLUDED')) {
    define('FACULTY_FUNCTIONS_INCLUDED', true);

    /**
     * Get faculty details by username
     * @param mysqli $conn Database connection
     * @param string $username Faculty username
     * @return array|null Faculty details or null if not found
     */
    function getFacultyDetails($conn, $username) {
        $stmt = $conn->prepare("SELECT id, subject, department FROM faculty WHERE username = ?");
        if (!$stmt) {
            error_log("Prepare failed: " . $conn->error);
            return null;
        }
        
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();
        $faculty = $result->fetch_assoc();
        $stmt->close();
        
        return $faculty;
    }

    /**
     * Get students for a faculty member
     * @param mysqli $conn Database connection
     * @param string $faculty_username Faculty username
     * @return array Array of student records
     */
    function getFacultyStudents($conn, $faculty_username) {
        $sql = "
            SELECT 
                s.*, 
                u.username as prn,
                CASE 
                    WHEN s.status = 'Active' THEN 'active'
                    WHEN s.status = 'Graduated' THEN 'graduated'
                    WHEN s.status = 'Inactive' THEN 'inactive'
                    ELSE 'badge'
                END as status_class
            FROM students s
            JOIN users u ON s.user_id = u.id
            JOIN faculty f ON (
                REPLACE(REPLACE(LOWER(f.subject), ' ', ''), '.', '') = 
                REPLACE(REPLACE(LOWER(s.course), ' ', ''), '.', '')
                AND LOWER(f.department) = LOWER(s.department)
            )
            WHERE f.username = ?
            ORDER BY s.full_name ASC
        ";
        
        $stmt = $conn->prepare($sql);
        if (!$stmt) {
            error_log("Prepare failed: " . $conn->error);
            return [];
        }
        
        $stmt->bind_param("s", $faculty_username);
        $stmt->execute();
        $result = $stmt->get_result();
        $students = [];
        
        while ($row = $result->fetch_assoc()) {
            $students[] = $row;
        }
        
        $stmt->close();
        return $students;
    }

    /**
     * Get current semester based on admission year
     * @param int $admissionYear Year of admission
     * @return int|null Current semester or null if completed
     */
    function getCurrentSemester($admissionYear) {
        $currentYear = (int)date("Y");
        $currentMonth = (int)date("n");
        $yearsEnrolled = $currentYear - $admissionYear;
        
        if ($yearsEnrolled == 0) {
            return ($currentMonth >= 7) ? 2 : 1;
        } elseif ($yearsEnrolled == 1) {
            return ($currentMonth >= 7) ? 4 : 3;
        } elseif ($yearsEnrolled == 2) {
            return ($currentMonth >= 7) ? 6 : 5;
        }
        
        return null; // Completed
    }

    /**
     * Get failed semesters for a student
     * @param array $student Student data array
     * @return array Array of failed semester numbers
     */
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

    /**
     * Display student marks for a semester
     * @param array $student Student data array
     * @param int $semester Semester number
     * @return string Formatted marks display
     */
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

    /**
     * Sanitize input data
     * @param string $data Input data to sanitize
     * @return string Sanitized data
     */
    function sanitizeInput($data) {
        return htmlspecialchars(strip_tags(trim($data)), ENT_QUOTES, 'UTF-8');
    }

    /**
     * Validate PRN format
     * @param string $prn PRN to validate
     * @return bool True if valid, false otherwise
     */
    function validatePRN($prn) {
        return preg_match('/^[A-Z0-9]+$/', $prn);
    }

    /**
     * Log security events
     * @param string $action Action performed
     * @param string $username Username who performed the action
     * @param string $details Additional details
     */
    function logSecurityEvent($action, $username, $details = '') {
        error_log(date('Y-m-d H:i:s') . " - Security: $action by $username - $details");
    }
}
?>
