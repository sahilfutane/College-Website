// This script updates the index.html file to use dynamic content loading
// Run this script to update the static content with dynamic divs

const fs = require('fs');

// Read the index.html file
let content = fs.readFileSync('index.html', 'utf8');

// Replace achievements content
content = content.replace(
    /<p>🗓️ 29th May - College won AI Hackathon<\/p>\s*<p>🗓️ 24th May - Debate Team placed 1st in Nationals<\/p>\s*<p>🗓️ 31st May - Maharaja's College completed 150 years<\/p>\s*<!-- duplicate -->\s*<p>🗓️ 29th May - College won AI Hackathon<\/p>\s*<p>🗓️ 24th May - Debate Team placed 1st in Nationals<\/p>\s*<p>🗓️ 31st May - Maharaja's College completed 150 years<\/p>/s,
    '<div id="achievements-content">\n                    <!-- Content will be loaded dynamically -->\n                </div>'
);

// Replace events content
content = content.replace(
    /<p>🗓️ 1st June - Great Indian Hackathon 2025<\/p>\s*<p>🗓️ 2nd June - Faculty Development Programme on AI<\/p>\s*<p>🗓️ 4th June - National Conference on Electric Vehicles<\/p>\s*<p>🗓️ 12th June - AI-driven Automation Workshop<\/p>\s*<p>🗓️ 5th June - National Robotics Championship<\/p>\s*<p>🗓️ 7th June - Cybersecurity Awareness Workshop<\/p>\s*<p>🗓️ 10th June - AI & Machine Learning Hackathon<\/p>\s*<p>🗓️ 15th June - Inter-College Debate Competition<\/p>\s*<p>🗓️ 20th June - Startup Pitch Fest<\/p>\s*<p>🗓️ 25th June - Annual Cultural Fest<\/p>/s,
    '<div id="events-content">\n                    <!-- Content will be loaded dynamically -->\n                </div>'
);

// Write the updated content back to the file
fs.writeFileSync('index.html', content);

console.log('index.html has been updated with dynamic content divs!');
