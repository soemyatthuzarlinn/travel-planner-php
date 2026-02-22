<?php
require_once __DIR__ . "/../app/auth.php";
require_once __DIR__ . "/../app/storage.php";
require_login();

$user = current_user();
$trips = read_json("trips.json");

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $title = trim($_POST["title"] ?? "");
    $destination = trim($_POST["destination"] ?? "");
    $start = $_POST["start_date"] ?? "";
    $end = $_POST["end_date"] ?? "";
    $budget = (float)($_POST["budget"] ?? 0);

    if ($title && $destination && $start && $end) {
        $trips[] = [
            "id" => bin2hex(random_bytes(8)),
            "user_id" => $user["id"],
            "title" => $title,
            "destination" => $destination,
            "start_date" => $start,
            "end_date" => $end,
            "budget" => $budget,
            "items" => [],
            "expenses" => [],
        ];
        write_json("trips.json", $trips);
        header("Location: /index.php");
        exit;
    }
}

$myTrips = array_values(array_filter($trips, fn($t) => ($t["user_id"] ?? "") === $user["id"]));
?>
<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>Dashboard</title>
</head>
<body class="bg-light">
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="/index.php">🌍 Travel UI</a>
        <div class="ms-auto">
            <a class="btn btn-sm btn-outline-light" href="/logout.php">Logout</a>
        </div>
    </div>
</nav>

<div class="container py-4">
    <div class="row g-4">
        <div class="col-12 col-lg-5">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h2 class="h6 mb-3">Create Trip</h2>

                    <form method="POST" class="row g-3">
                        <div class="col-12">
                            <label class="form-label">Title</label>
                            <input class="form-control" name="title" required>
                        </div>

                        <div class="col-12">
                            <label class="form-label">Destination</label>
                            <input class="form-control" name="destination" required>
                        </div>

                        <div class="col-6">
                            <label class="form-label">Start</label>
                            <input class="form-control" type="date" name="start_date" required>
                        </div>

                        <div class="col-6">
                            <label class="form-label">End</label>
                            <input class="form-control" type="date" name="end_date" required>
                        </div>

                        <div class="col-12">
                            <label class="form-label">Budget (¥)</label>
                            <input class="form-control" type="number" name="budget" value="0" min="0">
                        </div>

                        <div class="col-12">
                            <button class="btn btn-dark w-100">Create</button>
                        </div>
                    </form>

                </div>
            </div>
        </div>

        <div class="col-12 col-lg-7">
            <div class="card shadow-sm">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <h2 class="h6 mb-0">My Trips</h2>
                        <span class="badge text-bg-secondary"><?= count($myTrips) ?></span>
                    </div>

                    <?php if (!$myTrips): ?>
                        <div class="alert alert-info mb-0">No trips yet.</div>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table align-middle mb-0">
                                <thead>
                                <tr>
                                    <th>Trip</th>
                                    <th>Dates</th>
                                    <th class="text-end">Budget</th>
                                    <th class="text-end"></th>
                                </tr>
                                </thead>
                                <tbody>
                                <?php foreach ($myTrips as $t): ?>
                                    <tr>
                                        <td>
                                            <div class="fw-semibold"><?= htmlspecialchars($t["title"]) ?></div>
                                            <div class="text-muted small"><?= htmlspecialchars($t["destination"]) ?></div>
                                        </td>
                                        <td class="small text-muted"><?= htmlspecialchars($t["start_date"]) ?> → <?= htmlspecialchars($t["end_date"]) ?></td>
                                        <td class="text-end"><?= htmlspecialchars((string)$t["budget"]) ?> ¥</td>
                                        <td class="text-end">
                                            <a class="btn btn-sm btn-outline-dark" href="/trip.php?id=<?= urlencode($t["id"]) ?>">Open</a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>

                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>