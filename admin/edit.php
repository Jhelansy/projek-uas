```php
<?php
require_once "../config/database.php";

$id = $_GET['id'];

$data = mysqli_query($koneksi,
"SELECT * FROM makanan WHERE id='$id'");

$row = mysqli_fetch_assoc($data);

if(isset($_POST['update'])){

    $nama = $_POST['nama'];
    $harga = $_POST['harga'];
    $deskripsi = $_POST['deskripsi'];

    $gambar = $row['gambar'];

    if($_FILES['gambar']['name']){

        $gambar = time()."_".$_FILES['gambar']['name'];

        move_uploaded_file(
            $_FILES['gambar']['tmp_name'],
            "../uploads/".$gambar
        );
    }

    mysqli_query($koneksi,"UPDATE makanan SET
        nama_makanan='$nama',
        harga='$harga',
        deskripsi='$deskripsi',
        gambar='$gambar'
        WHERE id='$id'
    ");

    header("Location: ../index.php");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Menu</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<div class="container">

    <div class="form-card">

        <h2 class="form-title">
            ✏️ Edit Menu Makanan
        </h2>

        <form method="POST"
              enctype="multipart/form-data"
              class="food-form">

            <div class="form-group">
                <label>Nama Makanan</label>
                <input type="text"
                       name="nama"
                       value="<?php echo $row['nama_makanan']; ?>"
                       required>
            </div>

            <div class="form-group">
                <label>Harga</label>
                <input type="number"
                       name="harga"
                       value="<?php echo $row['harga']; ?>"
                       required>
            </div>

            <div class="form-group">
                <label>Deskripsi</label>
                <textarea name="deskripsi"><?php echo $row['deskripsi']; ?></textarea>
            </div>

            <div class="form-group">
                <label>Gambar Saat Ini</label><br>

                <?php if($row['gambar']) : ?>
                    <img src="../uploads/<?php echo $row['gambar']; ?>"
                         class="preview-image">
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label>Gambar Baru</label>
                <input type="file" name="gambar">
            </div>

            <div class="form-action">

                <button type="submit"
                        name="update"
                        class="btn-simpan">
                    Update Menu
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

