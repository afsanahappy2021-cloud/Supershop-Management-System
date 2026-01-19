<?php
/**
 * Clear Session Script
 * Use this to clear any problematic sessions
 * Access: http://localhost/ShoppingBD/clear_session.php
 */

session_start();
session_destroy();

echo "<h2>Session Cleared Successfully!</h2>";
echo "<p>Your session has been cleared. You can now try logging in again.</p>";
echo "<p><a href='index.php'>Go to Login</a></p>";

?>
