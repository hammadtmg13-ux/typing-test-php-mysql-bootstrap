-- TypeFlow - Typing Speed Test
-- Database schema and sample data
-- Import: mysql -u root -p typeflow_db < database.sql

CREATE DATABASE IF NOT EXISTS typeflow_db;
USE typeflow_db;

CREATE TABLE IF NOT EXISTS results (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_name VARCHAR(100) NOT NULL DEFAULT 'Hammad Khan',
    mode INT NOT NULL DEFAULT 60,
    wpm INT NOT NULL,
    accuracy DECIMAL(5,2) NOT NULL,
    correct_chars INT NOT NULL,
    total_chars INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS passages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(150) NOT NULL,
    content TEXT NOT NULL
);

INSERT INTO passages (title, content) VALUES
('The Programmer', 'The best programmers are not just good at writing code. They are good at reading it, understanding it, and knowing when to delete it. Simplicity is the soul of good software.'),
('Clean Code', 'Clean code is simple and direct. It reads like well written prose. It never obscures the intent of the designer but rather is full of crisp abstractions and straightforward lines of control.'),
('Debugging', 'Debugging is twice as hard as writing the code in the first place. Therefore, if you write the code as cleverly as possible, you are by definition not smart enough to debug it.'),
('The Web', 'The web was built on simple ideas. A link connects one page to another. A form sends data to a server. A script makes the page come alive. Small pieces, loosely joined, changed the world.'),
('Keep Learning', 'Every expert was once a beginner. Every project you finish teaches you something the tutorials never will. Type fast, ship often, and never stop building things that matter to you.'),
('Focus', 'Deep work is the ability to focus without distraction on a cognitively demanding task. It allows you to master complicated information and produce better results in less time.');

INSERT INTO results (user_name, mode, wpm, accuracy, correct_chars, total_chars, created_at) VALUES
('Hammad Khan', 60, 87, 97.50, 435, 446, NOW() - INTERVAL 1 DAY),
('Hammad Khan', 30, 82, 96.20, 205, 213, NOW() - INTERVAL 1 DAY),
('Hammad Khan', 60, 79, 95.80, 392, 409, NOW() - INTERVAL 2 DAY),
('Hammad Khan', 120, 74, 94.60, 738, 780, NOW() - INTERVAL 2 DAY),
('Hammad Khan', 30, 71, 93.40, 178, 190, NOW() - INTERVAL 3 DAY),
('Hammad Khan', 60, 68, 92.10, 339, 368, NOW() - INTERVAL 3 DAY);
