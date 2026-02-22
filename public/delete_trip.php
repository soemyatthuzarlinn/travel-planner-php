<?php
require_once __DIR__ . "/../app/auth.php";
require_once __DIR__ . "/../app/storage.php";
require_login();

$user = current_user();
$id = $_GET["id"] ?? "";

$trips = read_json("trips.json");
$idx = -1;

foreach ($trips as $i => $t) {
    if (($t["id"] ?? "") === $id && ($t["user_id"] ?? "") === $user["id"]) {
        $idx = $i; break;
    }
}

if ($idx !== -1) {
    array_splice($trips, $idx, 1);
    write_json("trips.json", $trips);
}
header("Location: /index.php");
exit;