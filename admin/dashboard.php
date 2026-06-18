<?php
require_once "../config/database.php";

$total_menu = mysqli_num_rows(
    mysqli_query($koneksi, "SELECT * FROM makanan")
);

$data = mysqli_query($koneksi, "SELECT * FROM makanan ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard Admin</title>
<link rel="stylesheet" href=" ../css/style.css">

</head>
<body>

<div class="header">
    <h1>🍔 Dashboard Admin</h1>
</div>

<div class="container">

    <div class="card">
        <h2>Total Menu</h2>
        <h1><?php echo $total_menu; ?></h1>
    </div>

    <div class="card">
        <a href="tambah.php" class="btn">
            + Tambah Menu
        </a>
        <a href="../index.php" class="btn">
            Home
        </a>
    </div>

    <div class="card">
        <h2>Daftar Menu Makanan</h2>

        <table>
            <tr>
                <th>No</th>
                <th>Gambar</th>
                <th>Nama Makanan</th>
                <th>Harga</th>
                <th>Aksi</th>
            </tr>

            <?php
            $no = 1;
            while($row = mysqli_fetch_assoc($data)) :
            ?>
            <tr>
                <td><?= $no++; ?></td>

                <td>
                    <?php if($row['gambar']) : ?>
                        <img src="../uploads/<?= $row['gambar']; ?>"
                        width="80">
                    <?php endif; ?>
                </td>

                <td><?= $row['nama_makanan']; ?></td>

                <td>
                    Rp <?= number_format($row['harga'],0,',','.'); ?>
                </td>

                <td>
                    <a href="detail.php?id=<?= $row['id']; ?>">
                        Detail
                    </a> |

                    <a href="edit.php?id=<?= $row['id']; ?>">
                        Edit
                    </a> |

                    <a href="hapus.php?id=<?= $row['id']; ?>"
                    onclick="return confirm('Yakin hapus data?')">
                        Hapus
                    </a>
                </td>
            </tr>
            <?php endwhile; ?>

        </table>
    </div>

</div>

</body>
</html>