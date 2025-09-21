<?php
// Execute the 'whoami' command
$output = shell_exec('whoami');

// Display the result safely
echo "<pre>User: " . htmlspecialchars($output) . "</pre>";
?>
