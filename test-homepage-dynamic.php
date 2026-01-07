<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Test Homepage Dynamic Content</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .section { margin: 20px 0; padding: 15px; border: 1px solid #ddd; border-radius: 5px; }
        .success { background: #d4edda; color: #155724; }
        .error { background: #f8d7da; color: #721c24; }
        .content { margin: 10px 0; padding: 10px; background: #f8f9fa; }
    </style>
</head>
<body>
    <h1>🏠 Homepage Dynamic Content Test</h1>
    
    <div class="section">
        <h2>📢 Notices</h2>
        <div id="notices-content" class="content">Loading...</div>
    </div>
    
    <div class="section">
        <h2>🏆 Achievements</h2>
        <div id="achievements-content" class="content">Loading...</div>
    </div>
    
    <div class="section">
        <h2>📅 Upcoming Events</h2>
        <div id="events-content" class="content">Loading...</div>
    </div>
    
    <div id="status" class="section"></div>

    <script>
        async function loadHomepageContent() {
            const statusDiv = document.getElementById('status');
            
            try {
                const response = await fetch('get-homepage-content.php');
                const data = await response.json();
                
                if (data.success) {
                    // Load notices
                    const noticesContent = document.getElementById('notices-content');
                    if (data.notices.length > 0) {
                        noticesContent.innerHTML = data.notices.map(notice => 
                            `<p><strong>${notice.title}</strong><br>${notice.content}</p>`
                        ).join('');
                    } else {
                        noticesContent.innerHTML = '<p>No notices available</p>';
                    }
                    
                    // Load achievements
                    const achievementsContent = document.getElementById('achievements-content');
                    if (data.achievements.length > 0) {
                        achievementsContent.innerHTML = data.achievements.map(achievement => 
                            `<p><strong>${achievement.title}</strong><br>${achievement.description}</p>`
                        ).join('');
                    } else {
                        achievementsContent.innerHTML = '<p>No achievements available</p>';
                    }
                    
                    // Load events
                    const eventsContent = document.getElementById('events-content');
                    if (data.events.length > 0) {
                        eventsContent.innerHTML = data.events.map(event => {
                            let eventText = `<strong>${event.title}</strong><br>${event.description}`;
                            if (event.venue) {
                                eventText += ` (${event.venue})`;
                            }
                            return `<p>${eventText}</p>`;
                        }).join('');
                    } else {
                        eventsContent.innerHTML = '<p>No upcoming events available</p>';
                    }
                    
                    statusDiv.innerHTML = '<div class="success">✅ Content loaded successfully!</div>';
                } else {
                    statusDiv.innerHTML = `<div class="error">❌ Error: ${data.error}</div>`;
                }
            } catch (error) {
                statusDiv.innerHTML = `<div class="error">❌ Error fetching content: ${error.message}</div>`;
            }
        }
        
        // Load content when page loads
        document.addEventListener('DOMContentLoaded', loadHomepageContent);
    </script>
</body>
</html>
