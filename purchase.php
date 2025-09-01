<?php
include "header.php";
include "connection.php";

if (isset($_POST['submit'])) {
    $name = $_POST['name'];
    $des = $_POST['des'];
    $unit = $_POST['unit'];
    $unitprice = $_POST['unitprice'];

    $insertsql_product = "INSERT INTO product(name, des, unit, unitprice) VALUES ('$name', '$des', '$unit', '$unitprice')";
    $insertsql_purchase = "INSERT INTO purchase(name, des, unit, unitprice) VALUES ('$name', '$des', '$unit', '$unitprice')";

    if ($conn->query($insertsql_purchase) === TRUE) {
        // Purchase record inserted
    } else {
        echo "Error: " . $insertsql_purchase . "<br>" . $conn->error;
    }

    if ($conn->query($insertsql_product) === TRUE) {
        echo "<div class='alert alert-success'>✅ New record created successfully</div>";
    } else {
        echo "Error: " . $insertsql_product . "<br>" . $conn->error;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pembelian</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: #f8f9fa;
        }
        .form-card {
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.08);
            padding: 20px;
            max-width: 600px;
            margin: auto;
        }
        h5 {
            font-weight: 600;
            color: #333;
            margin-bottom: 20px;
        }
        .btn-primary {
            background: linear-gradient(135deg, #74ABE2, #5563DE);
            border: none;
        }
        .btn-primary:hover {
            opacity: 0.9;
        }
    </style>
</head>
<body>

<div class="container py-4">
    <div class="form-card">
        <h5><i class="bi bi-cart-plus"></i>Tambah Pembelian</h5>
        <form action="<?php echo $_SERVER['PHP_SELF']; ?>" method="post">
            <div class="mb-3">
                <label for="exampleInputName" class="form-label">Nama Produk</label>
                <input type="text" name="name" class="form-control" id="exampleInputName" required>
            </div>
            <div class="mb-3">
                <label for="exampleInputDes" class="form-label">Jenis Produk</label>
                <input type="text" name="des" class="form-control" id="exampleInputDes" required>
            </div>
            <div class="mb-3">
                <label for="exampleInputUnit" class="form-label">Pcs</label>
                <input type="number" name="unit" class="form-control" id="exampleInputUnit" required>
            </div>
            <div class="mb-3">
                <label for="exampleInputUnitprice" class="form-label">Harga (Pcs)</label>
                <input type="number" name="unitprice" class="form-control" id="exampleInputUnitprice" required>
            </div>
            <button type="submit" class="btn btn-primary w-100" name="submit">Simpan</button>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0/dist/js/bootstrap.bundle.min.js"></script>
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.9.1/font/bootstrap-icons.css" rel="stylesheet">
</body>
</html>