
<?php
require_once "../config/database.php";

$id = $_GET['id'];

$data = mysqli_query($koneksi, "SELECT * FROM makanan WHERE id='$id'");
$row = mysqli_fetch_assoc($data);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Menu</title>
    <link rel="stylesheet" href=" ../css/style.css">
</head>
<body>

<div class="container">

<div class="detail-card">

    <img src="../uploads/<?php echo $row['gambar']; ?>"
         class="detail-image">

    <div class="detail-content">

        <h1 class="detail-title">
            🍔 <?php echo $row['nama_makanan']; ?>
        </h1>

        <div class="detail-price">
            Rp <?php echo number_format($row['harga'],0,',','.'); ?>
        </div>

        <div class="detail-description">
            <?php echo $row['deskripsi']; ?>
        </div>

        <a href="dashboard.php" class="btn-kembali">
            ← Kembali ke Dashboard
        </a>

    </div>




</div>

</body>
</html>

