
<?php
require_once "../config/database.php";

if(isset($_POST['simpan'])){

    $nama = $_POST['nama'];
    $harga = $_POST['harga'];
    $deskripsi = $_POST['deskripsi'];

    $gambar = "";

    if($_FILES['gambar']['name']){

        $gambar = time()."_".$_FILES['gambar']['name'];

        move_uploaded_file(
            $_FILES['gambar']['tmp_name'],
            "../uploads/".$gambar
        );
    }

    mysqli_query($koneksi,"INSERT INTO makanan
        (nama_makanan,harga,deskripsi,gambar)
        VALUES
        ('$nama','$harga','$deskripsi','$gambar')
    ");

    header("Location: ../index.php");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Menu</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<div class="container">

    <div class="form-card">

        <h2 class="form-title">
            🍔 Tambah Menu Makanan
        </h2>

        <form method="POST"
              enctype="multipart/form-data"
              class="food-form">

            <div class="form-group">
                <label>Nama Makanan</label>
                <input type="text"
                       name="nama"
                       required>
            </div>

            <div class="form-group">
                <label>Harga</label>
                <input type="number"
                       name="harga"
                       required>
            </div>

            <div class="form-group">
                <label>Deskripsi</label>
                <textarea name="deskripsi"></textarea>
            </div>

            <div class="form-group">
                <label>Gambar</label>
                <input type="file"
                       name="gambar">
            </div>

            <div class="form-action">
                <button type="submit"
                        name="simpan"
                        class="btn-simpan">
                    Simpan Menu
                </button>

                <a href="../index.php"
                   class="btn-batal">
                    Batal
                </a>
            </div>

        </form>

    </div>

</div>

</body>
</html>

