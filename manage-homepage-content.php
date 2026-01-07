<?php
session_start();

// Check if admin is logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: admin-login.php");
    exit();
}

require_once 'db.php';

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        try {
            switch ($_POST['action']) {
                case 'add_notice':
                    $stmt = $conn->prepare("INSERT INTO notices (title, content, date_posted, priority) VALUES (?, ?, ?, ?)");
                    $stmt->bind_param("ssss", $_POST['title'], $_POST['content'], $_POST['date_posted'], $_POST['priority']);
                    $stmt->execute();
                    break;
                    
                case 'add_achievement':
                    $stmt = $conn->prepare("INSERT INTO achievements (title, description, achievement_date, category) VALUES (?, ?, ?, ?)");
                    $stmt->bind_param("ssss", $_POST['title'], $_POST['description'], $_POST['achievement_date'], $_POST['category']);
                    $stmt->execute();
                    break;
                    
                case 'add_event':
                    $stmt = $conn->prepare("INSERT INTO upcoming_events (title, description, event_date, event_time, venue, category) VALUES (?, ?, ?, ?, ?, ?)");
                    $stmt->bind_param("ssssss", $_POST['title'], $_POST['description'], $_POST['event_date'], $_POST['event_time'], $_POST['venue'], $_POST['category']);
                    $stmt->execute();
                    break;
                    
                case 'delete_notice':
                    $stmt = $conn->prepare("DELETE FROM notices WHERE id = ?");
                    $stmt->bind_param("i", $_POST['id']);
                    $stmt->execute();
                    break;
                    
                case 'delete_achievement':
                    $stmt = $conn->prepare("DELETE FROM achievements WHERE id = ?");
                    $stmt->bind_param("i", $_POST['id']);
                    $stmt->execute();
                    break;
                    
                case 'delete_event':
                    $stmt = $conn->prepare("DELETE FROM upcoming_events WHERE id = ?");
                    $stmt->bind_param("i", $_POST['id']);
                    $stmt->execute();
                    break;
                    
                case 'toggle_notice':
                    $stmt = $conn->prepare("UPDATE notices SET is_active = NOT is_active WHERE id = ?");
                    $stmt->bind_param("i", $_POST['id']);
                    $stmt->execute();
                    break;
                    
                case 'toggle_achievement':
                    $stmt = $conn->prepare("UPDATE achievements SET is_active = NOT is_active WHERE id = ?");
                    $stmt->bind_param("i", $_POST['id']);
                    $stmt->execute();
                    break;
                    
                case 'toggle_event':
                    $stmt = $conn->prepare("UPDATE upcoming_events SET is_active = NOT is_active WHERE id = ?");
                    $stmt->bind_param("i", $_POST['id']);
                    $stmt->execute();
                    break;
            }
            
            header("Location: manage-homepage-content.php");
            exit();
        } catch (Exception $e) {
            $error_message = "Error: " . $e->getMessage();
        }
    }
}

// Fetch data
try {
    $notices = $conn->query("SELECT * FROM notices ORDER BY date_posted DESC, priority DESC");
    $achievements = $conn->query("SELECT * FROM achievements ORDER BY achievement_date DESC");
    $events = $conn->query("SELECT * FROM upcoming_events ORDER BY event_date ASC");
} catch (Exception $e) {
    $error_message = "Database error: " . $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Homepage Content - Admin Dashboard</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, sans-serif; background: #f4f4f4; padding: 20px; }
        .container { max-width: 1200px; margin: 0 auto; background: white; border-radius: 10px; box-shadow: 0 0 20px rgba(0,0,0,0.1); }
        .header { background: #003366; color: white; padding: 20px; text-align: center; border-radius: 10px 10px 0 0; }
        .nav-tabs { display: flex; background: #f8f9fa; border-bottom: 2px solid #e9ecef; }
        .nav-tab { flex: 1; padding: 15px; text-align: center; background: none; border: none; cursor: pointer; font-size: 16px; font-weight: bold; }
        .nav-tab.active { background: white; color: #003366; border-bottom: 3px solid #003366; }
        .tab-content { display: none; padding: 20px; }
        .tab-content.active { display: block; }
        .section-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
        .btn { padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer; text-decoration: none; display: inline-block; margin: 5px; }
        .btn-primary { background: #003366; color: white; }
        .btn-success { background: #28a745; color: white; }
        .btn-danger { background: #dc3545; color: white; }
        .btn-warning { background: #ffc107; color: #212529; }
        .btn-sm { padding: 5px 10px; font-size: 14px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid #ddd; }
        th { background: #f8f9fa; font-weight: bold; }
        tr:hover { background: #f5f5f5; }
        .status-active { background: #d4edda; color: #155724; padding: 5px 10px; border-radius: 15px; font-size: 12px; }
        .status-inactive { background: #f8d7da; color: #721c24; padding: 5px 10px; border-radius: 15px; font-size: 12px; }
        .priority-high { background: #f8d7da; color: #721c24; }
        .priority-medium { background: #fff3cd; color: #856404; }
        .priority-low { background: #d1ecf1; color: #0c5460; }
        .back-btn { background: #003366; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; position: fixed; top: 20px; left: 20px; }
        .modal { display: none; position: fixed; z-index: 1000; left: 0; top: 0; width: 100%; height: 100%; background-color: rgba(0,0,0,0.5); }
        .modal-content { background-color: white; margin: 5% auto; padding: 20px; border-radius: 10px; width: 90%; max-width: 500px; }
        .close { color: #aaa; float: right; font-size: 28px; font-weight: bold; cursor: pointer; }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; margin-bottom: 5px; font-weight: bold; }
        .form-group input, .form-group textarea, .form-group select { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px; }
        .form-group textarea { height: 100px; resize: vertical; }
        .error { background: #f8d7da; color: #721c24; padding: 10px; border-radius: 5px; margin: 10px 0; }
    </style>
</head>
<body>
    <a href="admin-dashboard.php" class="back-btn">
        <i class="fas fa-arrow-left"></i> Back to Dashboard
    </a>

    <div class="container">
        <div class="header">
            <h1><i class="fas fa-home"></i> Manage Homepage Content</h1>
            <p>Update notices, achievements, and upcoming events</p>
        </div>

        <?php if (isset($error_message)): ?>
            <div class="error"><?= htmlspecialchars($error_message) ?></div>
        <?php endif; ?>

        <div class="nav-tabs">
            <button class="nav-tab active" onclick="showTab('notices')">
                <i class="fas fa-bullhorn"></i> Notices
            </button>
            <button class="nav-tab" onclick="showTab('achievements')">
                <i class="fas fa-trophy"></i> Achievements
            </button>
            <button class="nav-tab" onclick="showTab('events')">
                <i class="fas fa-calendar-alt"></i> Upcoming Events
            </button>
        </div>

        <!-- Notices Tab -->
        <div id="notices" class="tab-content active">
            <div class="section-header">
                <h2>Manage Notices</h2>
                <button class="btn btn-primary" onclick="openModal('addNoticeModal')">
                    <i class="fas fa-plus"></i> Add New Notice
                </button>
            </div>

            <table>
                <thead>
                    <tr>
                        <th>Title</th>
                        <th>Content</th>
                        <th>Date Posted</th>
                        <th>Priority</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($notices && $notices->num_rows > 0): ?>
                        <?php while ($notice = $notices->fetch_assoc()): ?>
                        <tr>
                            <td><strong><?= htmlspecialchars($notice['title']) ?></strong></td>
                            <td><?= htmlspecialchars($notice['content']) ?></td>
                            <td><?= date('d M Y', strtotime($notice['date_posted'])) ?></td>
                            <td><span class="priority-<?= $notice['priority'] ?>"><?= ucfirst($notice['priority']) ?></span></td>
                            <td>
                                <span class="<?= $notice['is_active'] ? 'status-active' : 'status-inactive' ?>">
                                    <?= $notice['is_active'] ? 'Active' : 'Inactive' ?>
                                </span>
                            </td>
                            <td>
                                <form method="POST" style="display: inline;">
                                    <input type="hidden" name="action" value="toggle_notice">
                                    <input type="hidden" name="id" value="<?= $notice['id'] ?>">
                                    <button type="submit" class="btn btn-sm <?= $notice['is_active'] ? 'btn-warning' : 'btn-success' ?>">
                                        <?= $notice['is_active'] ? 'Deactivate' : 'Activate' ?>
                                    </button>
                                </form>
                                <form method="POST" style="display: inline;" onsubmit="return confirm('Delete this notice?')">
                                    <input type="hidden" name="action" value="delete_notice">
                                    <input type="hidden" name="id" value="<?= $notice['id'] ?>">
                                    <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                                </form>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="6" style="text-align: center;">No notices found</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- Achievements Tab -->
        <div id="achievements" class="tab-content">
            <div class="section-header">
                <h2>Manage Achievements</h2>
                <button class="btn btn-primary" onclick="openModal('addAchievementModal')">
                    <i class="fas fa-plus"></i> Add New Achievement
                </button>
            </div>

            <table>
                <thead>
                    <tr>
                        <th>Title</th>
                        <th>Description</th>
                        <th>Date</th>
                        <th>Category</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($achievements && $achievements->num_rows > 0): ?>
                        <?php while ($achievement = $achievements->fetch_assoc()): ?>
                        <tr>
                            <td><strong><?= htmlspecialchars($achievement['title']) ?></strong></td>
                            <td><?= htmlspecialchars($achievement['description']) ?></td>
                            <td><?= date('d M Y', strtotime($achievement['achievement_date'])) ?></td>
                            <td><?= htmlspecialchars($achievement['category']) ?></td>
                            <td>
                                <span class="<?= $achievement['is_active'] ? 'status-active' : 'status-inactive' ?>">
                                    <?= $achievement['is_active'] ? 'Active' : 'Inactive' ?>
                                </span>
                            </td>
                            <td>
                                <form method="POST" style="display: inline;">
                                    <input type="hidden" name="action" value="toggle_achievement">
                                    <input type="hidden" name="id" value="<?= $achievement['id'] ?>">
                                    <button type="submit" class="btn btn-sm <?= $achievement['is_active'] ? 'btn-warning' : 'btn-success' ?>">
                                        <?= $achievement['is_active'] ? 'Deactivate' : 'Activate' ?>
                                    </button>
                                </form>
                                <form method="POST" style="display: inline;" onsubmit="return confirm('Delete this achievement?')">
                                    <input type="hidden" name="action" value="delete_achievement">
                                    <input type="hidden" name="id" value="<?= $achievement['id'] ?>">
                                    <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                                </form>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="6" style="text-align: center;">No achievements found</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- Events Tab -->
        <div id="events" class="tab-content">
            <div class="section-header">
                <h2>Manage Upcoming Events</h2>
                <button class="btn btn-primary" onclick="openModal('addEventModal')">
                    <i class="fas fa-plus"></i> Add New Event
                </button>
            </div>

            <table>
                <thead>
                    <tr>
                        <th>Title</th>
                        <th>Description</th>
                        <th>Date & Time</th>
                        <th>Venue</th>
                        <th>Category</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($events && $events->num_rows > 0): ?>
                        <?php while ($event = $events->fetch_assoc()): ?>
                        <tr>
                            <td><strong><?= htmlspecialchars($event['title']) ?></strong></td>
                            <td><?= htmlspecialchars($event['description']) ?></td>
                            <td>
                                <?= date('d M Y', strtotime($event['event_date'])) ?>
                                <?php if ($event['event_time']): ?>
                                    <br><small><?= date('h:i A', strtotime($event['event_time'])) ?></small>
                                <?php endif; ?>
                            </td>
                            <td><?= htmlspecialchars($event['venue']) ?></td>
                            <td><?= htmlspecialchars($event['category']) ?></td>
                            <td>
                                <span class="<?= $event['is_active'] ? 'status-active' : 'status-inactive' ?>">
                                    <?= $event['is_active'] ? 'Active' : 'Inactive' ?>
                                </span>
                            </td>
                            <td>
                                <form method="POST" style="display: inline;">
                                    <input type="hidden" name="action" value="toggle_event">
                                    <input type="hidden" name="id" value="<?= $event['id'] ?>">
                                    <button type="submit" class="btn btn-sm <?= $event['is_active'] ? 'btn-warning' : 'btn-success' ?>">
                                        <?= $event['is_active'] ? 'Deactivate' : 'Activate' ?>
                                    </button>
                                </form>
                                <form method="POST" style="display: inline;" onsubmit="return confirm('Delete this event?')">
                                    <input type="hidden" name="action" value="delete_event">
                                    <input type="hidden" name="id" value="<?= $event['id'] ?>">
                                    <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                                </form>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="7" style="text-align: center;">No events found</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Add Notice Modal -->
    <div id="addNoticeModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeModal('addNoticeModal')">&times;</span>
            <h2>Add New Notice</h2>
            <form method="POST">
                <input type="hidden" name="action" value="add_notice">
                
                <div class="form-group">
                    <label>Title:</label>
                    <input type="text" name="title" required>
                </div>
                
                <div class="form-group">
                    <label>Content (with date format):</label>
                    <textarea name="content" placeholder="🗓️ 23rd May - Your notice content here" required></textarea>
                </div>
                
                <div class="form-group">
                    <label>Date Posted:</label>
                    <input type="date" name="date_posted" required>
                </div>
                
                <div class="form-group">
                    <label>Priority:</label>
                    <select name="priority" required>
                        <option value="low">Low</option>
                        <option value="medium" selected>Medium</option>
                        <option value="high">High</option>
                    </select>
                </div>
                
                <button type="submit" class="btn btn-primary">Add Notice</button>
                <button type="button" class="btn btn-danger" onclick="closeModal('addNoticeModal')">Cancel</button>
            </form>
        </div>
    </div>

    <!-- Add Achievement Modal -->
    <div id="addAchievementModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeModal('addAchievementModal')">&times;</span>
            <h2>Add New Achievement</h2>
            <form method="POST">
                <input type="hidden" name="action" value="add_achievement">
                
                <div class="form-group">
                    <label>Title:</label>
                    <input type="text" name="title" required>
                </div>
                
                <div class="form-group">
                    <label>Description (with date format):</label>
                    <textarea name="description" placeholder="🗓️ 29th May - Your achievement description here" required></textarea>
                </div>
                
                <div class="form-group">
                    <label>Achievement Date:</label>
                    <input type="date" name="achievement_date" required>
                </div>
                
                <div class="form-group">
                    <label>Category:</label>
                    <select name="category" required>
                        <option value="General">General</option>
                        <option value="Competition">Competition</option>
                        <option value="Debate">Debate</option>
                        <option value="Robotics">Robotics</option>
                        <option value="Research">Research</option>
                        <option value="Sports">Sports</option>
                        <option value="Cultural">Cultural</option>
                        <option value="Academic">Academic</option>
                        <option value="Milestone">Milestone</option>
                    </select>
                </div>
                
                <button type="submit" class="btn btn-primary">Add Achievement</button>
                <button type="button" class="btn btn-danger" onclick="closeModal('addAchievementModal')">Cancel</button>
            </form>
        </div>
    </div>

    <!-- Add Event Modal -->
    <div id="addEventModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeModal('addEventModal')">&times;</span>
            <h2>Add New Event</h2>
            <form method="POST">
                <input type="hidden" name="action" value="add_event">
                
                <div class="form-group">
                    <label>Title:</label>
                    <input type="text" name="title" required>
                </div>
                
                <div class="form-group">
                    <label>Description (with date format):</label>
                    <textarea name="description" placeholder="🗓️ 1st June - Your event description here" required></textarea>
                </div>
                
                <div class="form-group">
                    <label>Event Date:</label>
                    <input type="date" name="event_date" required>
                </div>
                
                <div class="form-group">
                    <label>Event Time (optional):</label>
                    <input type="time" name="event_time">
                </div>
                
                <div class="form-group">
                    <label>Venue:</label>
                    <input type="text" name="venue" placeholder="e.g., Main Auditorium">
                </div>
                
                <div class="form-group">
                    <label>Category:</label>
                    <select name="category" required>
                        <option value="General">General</option>
                        <option value="Hackathon">Hackathon</option>
                        <option value="Workshop">Workshop</option>
                        <option value="Conference">Conference</option>
                        <option value="Competition">Competition</option>
                        <option value="Debate">Debate</option>
                        <option value="Cultural">Cultural</option>
                        <option value="Sports">Sports</option>
                        <option value="Quiz">Quiz</option>
                        <option value="Seminar">Seminar</option>
                    </select>
                </div>
                
                <button type="submit" class="btn btn-primary">Add Event</button>
                <button type="button" class="btn btn-danger" onclick="closeModal('addEventModal')">Cancel</button>
            </form>
        </div>
    </div>

    <script>
        function showTab(tabName) {
            const tabContents = document.querySelectorAll('.tab-content');
            tabContents.forEach(content => content.classList.remove('active'));
            
            const navTabs = document.querySelectorAll('.nav-tab');
            navTabs.forEach(tab => tab.classList.remove('active'));
            
            document.getElementById(tabName).classList.add('active');
            event.target.classList.add('active');
        }

        function openModal(modalId) {
            document.getElementById(modalId).style.display = 'block';
        }

        function closeModal(modalId) {
            document.getElementById(modalId).style.display = 'none';
        }

        window.onclick = function(event) {
            const modals = document.querySelectorAll('.modal');
            modals.forEach(modal => {
                if (event.target === modal) {
                    modal.style.display = 'none';
                }
            });
        }

        document.addEventListener('DOMContentLoaded', function() {
            const today = new Date().toISOString().split('T')[0];
            document.querySelector('input[name="date_posted"]').value = today;
            document.querySelector('input[name="achievement_date"]').value = today;
            document.querySelector('input[name="event_date"]').value = today;
        });
    </script>
</body>
</html>
