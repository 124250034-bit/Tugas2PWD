<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Halaman Pertama</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">

</head>

<body style="background-color: pink;" class="text-white">
<h2 class="mt-5 mb-6 text-center">🎶Rating Your Music Artis Favorit🎶</h2>

<?php
$artis = [
    [
        "Nama" => "PERUNGGU",
        "Debut" => 2014,
        "Foto" => "perunggu.jpg"
    ],
    [
        "Nama" => "HIVI",
        "Debut" => 2012,
        "Foto" => "Band-HIVI.jpg" 
    ],
    [
        "Nama" => "LANY",
        "Debut" => 2012,
        "Foto" => "LANY.jpg" 
    ]
];
echo "<div class='mt-4'>";

echo "<div class='d-flex justify-content-center flex-wrap gap-4'>";
    foreach($artis as $i => $a) {
    if($i == 0) {
        $link = "haldetail.php";
    } else if($i == 1) {
        $link = "haldetail2.php";
    } else {
        $link = "haldetail3.php";
    }

    echo "<div class='card shadow text-center' style='width: 22rem;'>
                <img src=' {$a['Foto']}'class='card-img-top'  style= 'width: 100%; height: 160px;object-fit: top;'alt='gambar' >
                <div class='card-body'>
                <h5 class='card-title'>       {$a['Nama']}  </h5>
                <p class='card-text text-muted'>Debut : {$a['Debut']} </p>
                <form action='$link' method='POST'>
                <button type='submit' class='btn btn-info w-100'> Pilih & Isi Form  </button>
                </form>
                </div>
            </div>";
    }
  
 
echo "</div>";
    ?>
</body>
</html>