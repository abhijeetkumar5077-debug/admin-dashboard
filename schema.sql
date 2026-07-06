CREATE DATABASE IF NOT EXISTS admin_dashboard;
USE admin_dashboard;

CREATE TABLE IF NOT EXISTS tasks (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    title       VARCHAR(150)        NOT NULL,
    description TEXT,
    status      ENUM('pending','in_progress','done') NOT NULL DEFAULT 'pending',
    due_date    DATE,
    priority    ENUM('low','medium','high') NOT NULL DEFAULT 'medium',
    created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Data 
INSERT INTO tasks (title, description, status, due_date, priority) VALUES
('Renew SSL certificate', 'Cert expires end of this month, need to renew before it lapses on production', 'pending', '2026-07-15', 'high'),
('Fix login bug', 'Users get logged out after 5 minutes', 'in_progress', '2026-07-07', 'high'),
('Clean up CSS', 'Remove unused classes from style.css', 'done', '2026-07-01', 'low'),
('Update client invoice template', 'Finance team asked for GST breakdown to be added', 'pending', '2026-07-12', 'medium'),
('Database backup script', 'Set up daily cron for mysqldump and upload to S3', 'in_progress', '2026-07-09', 'high'),
('Team meeting notes - July', 'Compile action items from Monday standup and share on Slack', 'done', '2026-07-06', 'low'),
('Optimize product listing query', 'Page load is slow with 10k+ rows, check indexes on category_id', 'pending', '2026-07-14', 'medium'),
('Vendor payment follow up', 'Call accounts dept regarding pending payment to hosting vendor', 'pending', '2026-07-08', 'medium'),
('Mobile responsive fixes', 'Navbar breaks on screens below 480px, tested on iPhone SE', 'in_progress', '2026-07-11', 'high'),
('Archive old support tickets', 'Move closed tickets older than 6 months to archive table', 'done', '2026-06-28', 'low');
