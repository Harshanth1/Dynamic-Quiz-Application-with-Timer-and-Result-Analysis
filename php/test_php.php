<?php
// test_php.php - Simple PHP test file
echo "<h1>PHP Test</h1>";
echo "<p>PHP Version: " . phpversion() . "</p>";
echo "<p>Current Time: " . date('Y-m-d H:i:s') . "</p>";
echo "<p>If you can see this, PHP is working correctly!</p>";

// Test session functionality
session_start();
if (!isset($_SESSION['test_counter'])) {
    $_SESSION['test_counter'] = 0;
}
$_SESSION['test_counter']++;
echo "<p>Session test - Page views this session: " . $_SESSION['test_counter'] . "</p>";
?>