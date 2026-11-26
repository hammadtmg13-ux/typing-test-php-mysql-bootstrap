# TypeFlow - Typing Speed Test

A clean, fast typing speed test built with HTML, CSS, JavaScript, Bootstrap, MySQL and PHP. Pick a time mode, type the passage, and get your live WPM, accuracy and a saved result with a leaderboard.

## Features

- 30, 60 and 120 second test modes
- Live WPM and accuracy while you type
- Character by character highlighting with a blinking caret
- 6 programming themed practice passages
- Results saved to MySQL with a history page
- Top 10 leaderboard by WPM
- Dark editor style theme with a lime accent

## Tech Stack

- HTML5, CSS3, JavaScript
- Bootstrap 5
- PHP 8 with PDO
- MySQL

## Setup

1. Create the database and import the schema:
   `mysql -u root -p typeflow_db < database.sql`
2. Update the database credentials in `config.php`
3. Serve the folder with PHP:
   `php -S localhost:8000`
4. Open `http://localhost:8000` in your browser

## Project Structure

- `index.php` - Dashboard with stats, modes and recent results
- `test.php` - The typing test interface
- `save_result.php` - Saves a finished test result to MySQL
- `history.php` - Full history of past test results
- `leaderboard.php` - Top 10 fastest typists by WPM
- `config.php` - PDO database connection
- `database.sql` - Schema, passages and sample results
- `assets/css/style.css` - Dark theme styles
- `assets/js/script.js` - Typing engine, timer and live stats

## Author

Hammad Khan - Web Developer | HTML, CSS, JavaScript, Bootstrap, PHP, MySQL
