<?php
include 'header.php';
include 'connection.php';
$t = 0;
$result = null;

if (isset($_POST['submit'])) {
    $starttime = mysqli_real_escape_string($conn, $_POST['starttime']);
    $endtime   = mysqli_real_escape_string($conn, $_POST['endtime']);

    $sql = "SELECT * FROM sales 
            WHERE created_at >= '$starttime' 
            AND created_at <= '$endtime'";
    $result = $conn->query($sql);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Penjualan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.9.1/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body { background: #f8f9fa; }
        .card-container {
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.08);
            padding: 20px;
            margin-top: 20px;
        }
        h5 { font-weight: 600; }
        .btn-primary {
            background: linear-gradient(135deg, #74ABE2, #5563DE);
            border: none;
        }
        .btn-primary:hover { opacity: 0.9; }
    </style>
</head>
<body>

<div class="container py-4">
    <div class="card-container">
        <h5><i class="bi bi-bar-chart"></i> Sales Report</h5>

        <form action="<?php echo $_SERVER['PHP_SELF']; ?>" method="post" class="row g-3 mb-4">
            <div class="col-md-4">
                <label for="starttime" class="form-label">Start</label>
                <input type="datetime-local" id="starttime" name="starttime" class="form-control" required>
            </div>
            <div class="col-md-4">
                <label for="endtime" class="form-label">End</label>
                <input type="datetime-local" id="endtime" name="endtime" class="form-control" required>
            </div>
            <div class="col-md-4 d-flex align-items-end">
                <button type="submit" name="submit" class="btn btn-primary me-2">
                    <i class="bi bi-search"></i> Search
                </button>
                <button type="button" onclick="window.print();" class="btn btn-outline-secondary">
                    <i class="bi bi-file-earmark-pdf"></i> PDF
                </button>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Name</th>
                        <th>Unit</th>
                        <th>Total</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if ($result && mysqli_num_rows($result) > 0) {
                        while ($row = mysqli_fetch_assoc($result)) {
                            $t += $row["totalprice"];
                            echo "<tr>
                                    <td>{$row['name']}</td>
                                    <td>{$row['sellunit']}</td>
                                    <td>Rp " . number_format($row['totalprice'], 0, ',', '.') . "</td>
                                  </tr>";
                        }
                    } elseif (isset($_POST['submit'])) {
                        echo "<tr><td colspan='3' class='text-center'>0 results</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>

        <?php if ($t > 0) { ?>
            <div class="mt-3 fw-bold">
                Total = Rp <?php echo number_format($t, 0, ',', '.'); ?>
            </div>
        <?php } ?>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>