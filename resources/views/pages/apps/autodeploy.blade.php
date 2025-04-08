<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $output = shell_exec('bash /var/www/html/your-app/deploy.sh 2>&1');
    echo "<pre>$output</pre>";
    exit;
}
?>
