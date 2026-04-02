<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PERUNGGU</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">

</head>
<body style="background-color: pink;">    
    <div>
    
    <div class="container mt-5">
    <div class="card p-3 shadow">
            <h3 class="text-start" >Profil Artis: HIVI </h3>
            <hr>
            <?php
            $nama = "HIVI";
            $debut = 2012;
            $lagu = ["Bumi dan Bulan", "Pelangi", "Satu-Satunya", "Siapkah tuk Jatuh Cinta", "Semenjak Ada Dirimu"];
            ?>
            <h4>Daftar Lagu : </h4>
            <ul class="list-group mb-3">
                <?php
                for($i=0; $i < count($lagu); $i++) {
                    echo "<li class='list-group-item'>{$lagu[$i]}</li>";
                }
                ?>
            </ul>
            <hr>
        <form action="hasil.php" method="POST">

        <input type="hidden" name="nama_artis" value="<?= $nama ?>" >
        <input type="hidden" name="tahun_debut" value="<?= $debut ?>" >

        <label>Nama kamu (fans) : </label><br>
        <input type="text" name="nama_fans" class="form-control">

        <label>Lagu Favorit : </label><br>
        <select name="lagu_fav" class="form-control" aria-label="">
        <option selected disabled >HIVI</option>
        <option value="1">Bumi dan Bulan</option>
        <option value="2">Pelangi</option>
        <option value="3">Satu-Satunya</option>
        <option value="4">Siapkah tuk Jatuh Cinta</option>
        <option value="5">Semenjak Ada Dirimu</option>
        </select>
   
        <label>Kasih rating (1-5) : </label><br>
        <input type="number" name="rating" min="1" max="5" class="form-control">
        <br>
        <button type="submit" class="btn btn-success w-100">Kirim & Cek Status</button>
    </form>


</div>
</div>

</body>
</html>