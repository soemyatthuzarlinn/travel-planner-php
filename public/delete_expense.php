<?php
require_once __DIR__ . "/../app/auth.php";
require_once __DIR__ . "/../app/storage.php";
require_login();

$user = current_user();
$tripId = $_GET["trip_id"] ?? "";
$expenseId = $_GET["id"] ?? "";

$trips = read_json("trips.json");
$ti = -1;

for ($i=0; $i<count($trips); $i++) {
    if (($trips[$i]["id"] ?? "") === $tripId && ($trips[$i]["user_id"] ?? "") === $user["id"]) {
        $ti = $i; break;
    }
}

if ($ti !== -1) {
    $expenses = $trips[$ti]["expenses"] ?? [];
    $idx = find_index_by_id($expenses, $expenseId);
    if ($idx !== -1) {
        array_splice($expenses, $idx, 1);
        $trips[$ti]["expenses"] = $expenses;
        write_json("trips.json", $trips);
    }
}

header("Location: /trip.php?id=" . urlencode($tripId));
exit;