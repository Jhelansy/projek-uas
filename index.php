
<?php
require_once "config/database.php";

$data = mysqli_query($koneksi, "SELECT * FROM makanan");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Menu Makanan</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

    <div class="container">

        <h1 class="title">🍔 Daftar Menu Makanan</h1>

        <a href="admin/tambah.php" class="btn-tambah">
            + Tambah Menu
        </a>
        <a href="admin/dashboard.php" class="btn-tambah">
            Dashboard
        </a>

        <hr>

        <div class="menu-list">

            <?php while ($row = mysqli_fetch_assoc($data)) : ?>

                <div class="menu-card">

                    <?php if (!empty($row['gambar'])) : ?>
                        <img
                            src="uploads/<?php echo $row['gambar']; ?>"
                            alt="<?php echo $row['nama_makanan']; ?>"
                            class="menu-image">
                    <?php endif; ?>

                    <h3 class="menu-name">
                        <?php echo $row['nama_makanan']; ?>
                    </h3>

                    <p class="menu-price">
                        Rp <?php echo number_format($row['harga'], 0, ',', '.'); ?>
                    </p>

                    <div class="menu-action">

                        <a
                            href="admin/detail.php?id=<?php echo $row['id']; ?>"
                            class="btn-detail">
                            Detail
                        </a>

                        <a
                            href="admin/edit.php?id=<?php echo $row['id']; ?>"
                            class="btn-edit">
                            Edit
                        </a>

                        <a
                            href="admin/hapus.php?id=<?php echo $row['id']; ?>"
                            class="btn-delete"
                            onclick="return confirm('Yakin ingin menghapus data ini?')">
                            Hapus
                        </a>

                    </div>

                </div>

            <?php endwhile; ?>

        </div>

    </div>

</body>
</html>

