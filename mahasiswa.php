<?php
$db_host = 'localhost';
$db_user = 'root';
$db_pass = 'jery1';
$db_name = 'kampus'; 

$conn = mysqli_connect($db_host, $db_user, $db_pass, $db_name);

if (!$conn) {
    die("Gagal Terhubung: " . mysqli_connect_error());
}
$sql = "SELECT * FROM tb_mahasiswa";
$query = mysqli_query($conn, $sql);
if (!$query) {
    die("Query Error: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Mahasiswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
</head>
<body>

<div class="container mt-5">
    <h2 class="mb-4">Data Dosen</h2>
    <a href="index.php" class="btn btn-secondary mb-3">Kembali ke Menu Utama</a>
    
    <table class="table table-bordered table-striped table-hover">
        <thead class="table-primary">
            <tr>
                <th>NIDN</th>
                <th>Nama Mahasiswa</th>
                <th>Prodi</th>
                <th>Angkatan</th>
                <th>Email</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            if (mysqli_num_rows($query) > 0) {
                while ($row = mysqli_fetch_assoc($query)) : 
            ?>
                <tr>
                    <td><?php echo $row['nim']; ?></td>
                    <td><?php echo $row['nama']; ?></td>
                    <td><?php echo $row['prodi']; ?></td>
                    <td><?php echo $row['angkatan']; ?></td>
                    <td><?php echo $row['email']; ?></td>
                </tr>
            <?php 
                endwhile; 
            } else {
                echo '<tr><td colspan="4" class="text-center">Data Mahasiswa Kosong.</td></tr>';
            }
            ?>
        </tbody>
    </table>

</div>

<?php
mysqli_free_result($query);
mysqli_close($conn);
?>
</body>
</html>