<?php
include "header.php";
include "connection.php";

$sql = "SELECT * FROM product";
$result = $conn->query($sql);

if(isset($_POST['update_btn'])){
  $update_id = $_POST['update_id'];
  $name = $_POST['update_name'];
  $des = $_POST['update_des'];
  $unit = $_POST['update_unit'];
  $unitprice = $_POST['update_unitprice'];
  
  $update_query = mysqli_query($conn, "UPDATE `product` SET unitprice = '$unitprice', name='$name', des='$des', unit='$unit' WHERE id = '$update_id'");
  if($update_query){
     header('location:index.php');
  };
}

if(isset($_GET['remove'])){
  $remove_id = $_GET['remove'];
  mysqli_query($conn, "DELETE FROM `product` WHERE id = '$remove_id'");
  header('location:index.php');
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Stok Produk</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.9.1/font/bootstrap-icons.css" rel="stylesheet">
    <style>
      body {
  background: linear-gradient(135deg, #74ABE2, #5563DE);
  min-height: 100vh;
}

.table-container {
  background: white;
  border-radius: 15px;
  padding: 20px;
  margin-top: 50px;
  box-shadow: 0 4px 20px rgba(0,0,0,0.2);
}

input.form-control {
  min-width: 120px;
}
        
.btn-action {            
  border-radius: 8px;
}
    </style>
</head>
<body>
<div class="container">
    <div class="table-container">
        <h3 class="mb-4 text-center">📦 Status Stok</h3>
        <div class="table-responsive">
            <table class="table table-hover align-middle text-center">
                <thead class="table-primary">
                    <tr>
                        <th>Nama Produk</th>
                        <th>Deskripsi</th>
                        <th>Unit</th>
                        <th>Harga Satuan</th>
                        <th colspan="2">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                if (mysqli_num_rows($result) > 0) {
                    while($row = mysqli_fetch_assoc($result)) {
                ?>
                    <form action="<?php echo $_SERVER['PHP_SELF']; ?>" method="post">
                        <tr>
                            <input type="hidden" name="update_id" value="<?php echo $row['id']; ?>">
                            <td><input type="text" name="update_name" value="<?php echo $row['name']; ?>" class="form-control"></td>
                            <td><input type="text" name="update_des" value="<?php echo $row['des']; ?>" class="form-control"></td>
                            <td><input type="number" name="update_unit" value="<?php echo $row['unit']; ?>" class="form-control"></td>
                            <td><input type="number" name="update_unitprice" value="<?php echo $row['unitprice']; ?>" class="form-control"></td>
                            <td>
                                <button type="submit" class="btn btn-success btn-action" name="update_btn">
                                    <i class="bi bi-save"></i> Simpan
                                </button>
                            </td>
                            <td>
                                <a class="btn btn-danger btn-action" href="index.php?remove=<?php echo $row['id']; ?>" onclick="return confirm('Yakin mau hapus produk ini?')">
                                    <i class="bi bi-trash"></i> Hapus
                                </a>
                            </td>
                        </tr>
                    </form>
                <?php 
                    }
                } else {
                    echo '<tr><td colspan="6" class="text-muted">Tidak ada data produk</td></tr>';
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