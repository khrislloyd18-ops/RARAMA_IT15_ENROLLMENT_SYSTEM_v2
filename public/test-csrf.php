<?php
session_start();
echo "<h2>CSRF Test</h2>";
echo "Session ID: " . session_id() . "<br>";
echo "Session save path: " . session_save_path() . "<br>";

if (isset($_GET['set'])) {
    $_SESSION['test'] = 'Working';
    echo "Session variable set!<br>";
}

echo '<a href="?check=1">Check Session</a><br>';

if (isset($_GET['check'])) {
    echo "Session value: " . ($_SESSION['test'] ?? 'Not set');
}