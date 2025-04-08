<?php
    $output = shell_exec('bash /var/www/html/staging/deploy.sh 2>&1');
    echo "<pre>$output</pre>";
    exit;
?>
