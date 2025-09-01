<?php
include "header.php";
include "connection.php";

$sql = "SELECT * FROM product";
$result = mysqli_query($conn, $sql);

if (isset($_POST['submit'])) {
    $id         = $_POST['id'];
    $name       = $_POST['name'];
    $des        = $_POST['des'];
    $unit       = $_POST['unit'];
    $unitprice  = $_POST['unitprice'];
    $unitsale   = $_POST['unitsale'];
    $totalprice = $unitprice * $unitsale;
    $u_unit     = $unit - $unitsale;

    if ($unit >= $unitsale) {
        $insertsql = "INSERT INTO sales(name, sellunit, totalprice, productid) VALUES ('$name', '$unitsale', '$totalprice','$id')";
        if ($conn->query($insertsql) === TRUE) {
            $update_quantity_query = "UPDATE `product` SET unit = '$u_unit' WHERE id = '$id'";
            $conn->query($update_quantity_query);
            echo "<div class='alert alert-success'>✅ Penjualan berhasil!</div>";
        } else {
            echo "<div class='alert alert-danger'>❌ Error: " . $conn->error . "</div>";
        }
        header("refresh:1;url=sales.php");
    } else {
        echo "<div class='alert alert-warning'>⚠️ Stok tidak cukup!</div>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Penjualan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.9.1/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            background: #f8f9fa;
        }
        .card-container {
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.08);
            padding: 20px;
            margin-top: 20px;
        }
        h5 {
            font-weight: 600;
            margin-bottom: 20px;
            color: #333;
        }
        .btn-primary {
            background: linear-gradient(135deg, #74ABE2, #5563DE);
            border: none;
        }
        .btn-primary:hover {
            opacity: 0.9;
        }
        table th, table td {
            vertical-align: middle;
        }
        input[type=number] {
            max-width: 100px;
        }
    </style>
</head>
<body>

<div class="container py-4">
    <div class="card-container">
        <h5><i class="bi bi-bag-check"></i> Penjualan Produk</h5>
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Nama Produk</th>
                        <th>Jenis</th>
                        <th>Stok</th>
                        <th>Harga</th>
                        <th>Jumlah Jual</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                if (mysqli_num_rows($result) > 0) {
                    while($row = mysqli_fetch_assoc($result)) { ?>
                        <form action="<?php echo $_SERVER['PHP_SELF'];?>" method="post">
                            <tr>
                                <input type="hidden" name="id" value="<?php echo $row['id'];?>">
                                <input type="hidden" name="name" value="<?php echo $row['name'];?>">
                                <input type="hidden" name="des" value="<?php echo $row['des'];?>">
                                <input type="hidden" name="unit" value="<?php echo $row['unit'];?>">
                                <input type="hidden" name="unitprice" value="<?php echo $row['unitprice'];?>">
                                <td><?php echo $row['name'];?></td>
                                <td><?php echo $row['des'];?></td>
                                <td><?php echo $row['unit'];?></td>
                                <td>Rp <?php echo number_format($row['unitprice'], 0, ',', '.');?></td>
                                <td>
                                    <input type="number" name="unitsale" class="form-control" min="1" required>
                                </td>
                                <td>
                                    <button type="submit" class="btn btn-primary btn-sm" name="submit">
                                        <i class="bi bi-cart-check"></i> Jual
                                    </button>
                                </td>
                            </tr>
                        </form>
                    <?php }
                } else {
                    echo "<tr><td colspan='6' class='text-center'>Tidak ada produk tersedia</td></tr>";
                }
                ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>