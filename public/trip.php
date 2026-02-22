<?php
require_once __DIR__ . "/../app/auth.php";
require_once __DIR__ . "/../app/storage.php";
require_login();

$user = current_user();
$tripId = $_GET["id"] ?? "";

$trips = read_json("trips.json");
$ti = -1;

for ($i=0; $i<count($trips); $i++) {
    if (($trips[$i]["id"] ?? "") === $tripId && ($trips[$i]["user_id"] ?? "") === $user["id"]) {
        $ti = $i; break;
    }
}
if ($ti === -1) { header("Location: /index.php"); exit; }

$trip = $trips[$ti];

/* Add itinerary */
if (isset($_POST["add_item"])) {
    $day_date = $_POST["day_date"] ?? "";
    $title = trim($_POST["title"] ?? "");
    $cost = (float)($_POST["cost"] ?? 0);

    if ($day_date !== "" && $title !== "") {
        $trip["items"][] = [
            "id" => bin2hex(random_bytes(8)),
            "day_date" => $day_date,
            "title" => $title,
            "cost" => $cost
        ];
    }
}

/* Add expense */
if (isset($_POST["add_expense"])) {
    $category = trim($_POST["category"] ?? "");
    $amount = (float)($_POST["amount"] ?? 0);

    if ($category !== "" && $amount > 0) {
        $trip["expenses"][] = [
            "id" => bin2hex(random_bytes(8)),
            "category" => $category,
            "amount" => $amount
        ];
    }
}

/* Save */
$trips[$ti] = $trip;
write_json("trips.json", $trips);

/* Totals */
$spent = 0.0;
foreach ($trip["items"] as $it) $spent += (float)($it["cost"] ?? 0);
foreach ($trip["expenses"] as $ex) $spent += (float)($ex["amount"] ?? 0);
$remaining = (float)($trip["budget"] ?? 0) - $spent;
?>
<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>Trip</title>
</head>
<body class="bg-light">
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="/index.php">← Dashboard</a>
        <div class="ms-auto">
            <a class="btn btn-sm btn-outline-light" href="/logout.php">Logout</a>
        </div>
    </div>
</nav>

<div class="container py-4">

    <div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-3">
        <div>
            <h1 class="h4 mb-1"><?= htmlspecialchars($trip["title"]) ?> — <?= htmlspecialchars($trip["destination"]) ?></h1>
            <div class="text-muted small"><?= htmlspecialchars($trip["start_date"]) ?> → <?= htmlspecialchars($trip["end_date"]) ?></div>
        </div>
        <div class="text-end">
            <div class="small text-muted">Budget</div>
            <div class="fw-semibold"><?= htmlspecialchars((string)$trip["budget"]) ?> ¥</div>
        </div>
    </div>

    <div class="row g-3 mb-3">
        <div class="col-6 col-md-3">
            <div class="card shadow-sm"><div class="card-body">
                    <div class="text-muted small">Spent</div>
                    <div class="fw-semibold"><?= htmlspecialchars((string)$spent) ?> ¥</div>
                </div></div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card shadow-sm"><div class="card-body">
                    <div class="text-muted small">Remaining</div>
                    <div class="fw-semibold <?= $remaining >= 0 ? "text-success" : "text-danger" ?>">
                        <?= htmlspecialchars((string)$remaining) ?> ¥
                    </div>
                </div></div>
        </div>
    </div>

    <!-- ✅ Itinerary form with COLUMNS: Date | Plan | Cost | Button -->
    <div class="card shadow-sm mb-3">
        <div class="card-body">
            <h2 class="h6 mb-3">Add Itinerary (Date / Plan / Cost)</h2>

            <form method="POST">
                <input type="hidden" name="add_item" value="1">

                <div class="row g-3">
                    <div class="col-12 col-md-3">
                        <label class="form-label">Date</label>
                        <input type="date" name="day_date" class="form-control" required>
                    </div>

                    <div class="col-12 col-md-6">
                        <label class="form-label">Plan</label>
                        <input type="text" name="title" class="form-control" placeholder="Temple visit" required>
                    </div>

                    <div class="col-12 col-md-2">
                        <label class="form-label">Cost (¥)</label>
                        <input type="number" name="cost" class="form-control" min="0" value="0">
                    </div>

                    <div class="col-12 col-md-1 d-flex align-items-end">
                        <button class="btn btn-dark w-100">+</button>
                    </div>
                </div>
            </form>

            <hr>

            <?php if (!$trip["items"]): ?>
                <div class="text-muted small">No itinerary yet.</div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-sm align-middle mb-0">
                        <thead><tr><th>Date</th><th>Plan</th><th class="text-end">Cost</th></tr></thead>
                        <tbody>
                        <?php foreach ($trip["items"] as $it): ?>
                            <tr>
                                <td class="text-muted small"><?= htmlspecialchars($it["day_date"]) ?></td>
                                <td><?= htmlspecialchars($it["title"]) ?></td>
                                <td class="text-end"><?= htmlspecialchars((string)($it["cost"] ?? 0)) ?> ¥</td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- ✅ Expenses form with columns -->
    <div class="card shadow-sm">
        <div class="card-body">
            <h2 class="h6 mb-3">Add Expense (Category / Amount)</h2>

            <form method="POST">
                <input type="hidden" name="add_expense" value="1">

                <div class="row g-3">
                    <div class="col-12 col-md-7">
                        <label class="form-label">Category</label>
                        <input name="category" class="form-control" placeholder="Food / Train / Hotel" required>
                    </div>
                    <div class="col-12 col-md-4">
                        <label class="form-label">Amount (¥)</label>
                        <input type="number" name="amount" class="form-control" min="1" required>
                    </div>
                    <div class="col-12 col-md-1 d-flex align-items-end">
                        <button class="btn btn-dark w-100">+</button>
                    </div>
                </div>
            </form>

            <hr>

            <?php if (!$trip["expenses"]): ?>
                <div class="text-muted small">No expenses yet.</div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-sm align-middle mb-0">
                        <thead><tr><th>Category</th><th class="text-end">Amount</th></tr></thead>
                        <tbody>
                        <?php foreach ($trip["expenses"] as $ex): ?>
                            <tr>
                                <td><?= htmlspecialchars($ex["category"]) ?></td>
                                <td class="text-end"><?= htmlspecialchars((string)$ex["amount"]) ?> ¥</td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>

</div>
</body>
</html>