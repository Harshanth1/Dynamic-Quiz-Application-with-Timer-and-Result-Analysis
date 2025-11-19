<?php
// config.php - Configuration file for the Quiz Application

// Start session if not already started
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Error reporting for development
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Set content type for JSON responses
header('Content-Type: application/json');

// CORS headers for local development
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

// Handle preflight requests
if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
    exit(0);
}

// Quiz configuration
define('QUIZ_TIMER_EASY', 30);
define('QUIZ_TIMER_MEDIUM', 25);
define('QUIZ_TIMER_HARD', 20);

// Initialize session variables if not set
if (!isset($_SESSION['quiz_state'])) {
    $_SESSION['quiz_state'] = [
        'current_category' => null,
        'current_difficulty' => null,
        'current_question_index' => 0,
        'user_answers' => [],
        'time_spent_per_question' => [],
        'quiz_started' => false,
        'quiz_completed' => false
    ];
}
?>