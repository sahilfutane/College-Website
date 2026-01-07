# Homepage Content Management System

This system allows administrators to manage notices, achievements, and upcoming events for the college website homepage through a user-friendly dashboard.

## Features

### 1. **Notices Management**
- Add, edit, and delete notices
- Set priority levels (Low, Medium, High)
- Activate/deactivate notices
- Automatic date formatting

### 2. **Achievements Management**
- Add, edit, and delete achievements
- Categorize achievements (Competition, Debate, Robotics, Research, etc.)
- Set achievement dates
- Activate/deactivate achievements

### 3. **Upcoming Events Management**
- Add, edit, and delete events
- Set event dates and times
- Specify venues
- Categorize events (Hackathon, Workshop, Conference, etc.)
- Activate/deactivate events

### 4. **Dynamic Content Loading**
- Homepage automatically loads content from database
- Maintains existing JavaScript functionality (scrolling, hover effects)
- Previous Month/Last Week filtering preserved
- Continuous scrolling with duplicated content

## Setup Instructions

### 1. Database Setup
Run the SQL setup file to create the necessary tables:
```bash
# Option 1: Use the batch file (Windows)
run-homepage-content-setup.bat

# Option 2: Run SQL manually
mysql -u root -p < setup-homepage-content.sql
```

### 2. Access the Management Dashboard
1. Login to admin dashboard: `admin-dashboard.php`
2. Click on "Manage Homepage Content"
3. Use the tabbed interface to manage different content types

## Database Structure

### Notices Table
- `id` - Primary key
- `title` - Notice title
- `content` - Notice content (with date format)
- `date_posted` - Date when notice was posted
- `priority` - Priority level (low, medium, high)
- `is_active` - Whether notice is active
- `created_at`, `updated_at` - Timestamps

### Achievements Table
- `id` - Primary key
- `title` - Achievement title
- `description` - Achievement description (with date format)
- `achievement_date` - Date of achievement
- `category` - Achievement category
- `is_active` - Whether achievement is active
- `created_at`, `updated_at` - Timestamps

### Upcoming Events Table
- `id` - Primary key
- `title` - Event title
- `description` - Event description (with date format)
- `event_date` - Event date
- `event_time` - Event time (optional)
- `venue` - Event venue
- `category` - Event category
- `is_active` - Whether event is active
- `created_at`, `updated_at` - Timestamps

## API Endpoints

### Get Homepage Content
- **URL**: `get-homepage-content.php`
- **Method**: GET
- **Parameters**: 
  - `type` (optional): 'all', 'notices', 'achievements', or 'events'
- **Response**: JSON with content arrays

Example:
```json
{
  "notices": [
    "🗓️ 23rd May - UG Admission Eligibility Criteria released",
    "🗓️ 22nd May - Important Admission Dates announced"
  ],
  "achievements": [
    "🗓️ 29th May - College won AI Hackathon",
    "🗓️ 24th May - Debate Team placed 1st in Nationals"
  ],
  "events": [
    "🗓️ 1st June - Great Indian Hackathon 2025",
    "🗓️ 2nd June - Faculty Development Programme on AI"
  ]
}
```

## Content Format Guidelines

### Notices
- Format: `🗓️ [Date] - [Content]`
- Example: `🗓️ 23rd May - UG Admission Eligibility Criteria released`

### Achievements
- Format: `🗓️ [Date] - [Achievement Description]`
- Example: `🗓️ 29th May - College won AI Hackathon`

### Events
- Format: `🗓️ [Date] - [Event Description]`
- Example: `🗓️ 1st June - Great Indian Hackathon 2025`

## JavaScript Integration

The system integrates with existing JavaScript functionality:

1. **Continuous Scrolling**: Content is duplicated for seamless scrolling
2. **Hover Effects**: Scrolling stops on hover, resumes on mouse out
3. **Previous Month/Last Week**: Filtering functionality preserved
4. **Dynamic Loading**: Content loads automatically on page load

## Security Features

- Admin authentication required
- SQL injection prevention with prepared statements
- XSS prevention with htmlspecialchars()
- CSRF protection through session validation

## File Structure

```
├── manage-homepage-content.php    # Main management dashboard
├── get-homepage-content.php       # API endpoint for content
├── setup-homepage-content.sql     # Database setup
├── run-homepage-content-setup.bat # Setup script
├── index.html                     # Updated homepage
└── assets/js/script.js           # Updated JavaScript
```

## Troubleshooting

### Common Issues

1. **Content not loading**: Check if database tables exist and contain data
2. **JavaScript errors**: Ensure `get-homepage-content.php` is accessible
3. **Admin access denied**: Verify admin login session
4. **Database connection**: Check `db.php` configuration

### Debug Mode

To enable debug mode, add this to `get-homepage-content.php`:
```php
error_reporting(E_ALL);
ini_set('display_errors', 1);
```

## Future Enhancements

- Rich text editor for content
- Image upload for events
- Email notifications for new content
- Content scheduling
- Multi-language support
- Content approval workflow
- Analytics and reporting
