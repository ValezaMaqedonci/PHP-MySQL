
<?php
$query = http_build_query([
    'check_in' => $_GET['check_in'] ?? '',
    'check_out' => $_GET['check_out'] ?? '',
    'guests' => $_GET['guests'] ?? 1
]);

header('Location: index.php?' . $query);
exit;
