<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HALAMAN HASIL</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">

</head>
<body style="background-color: pink;">    
    <div class="container mt-5">
    <div class="card p-3 shadow">
    <?php
    $nama_fans =$_POST['nama_fans'];
    $nama_artis=$_POST['nama_artis'];
    $tahundebut=$_POST['tahun_debut'];
    $rate=$_POST['rating'];
    echo "<h3 class='text-center' >Halo, $nama_fans 👋😊</h3>";
   
    echo "<p class='card-text text-center'>
    <span class='text-muted'>Hasil Rating untuk</span>
    <span> $nama_artis</span>
    </p>";    

    $karir= 2026-$tahundebut;
    if($karir >= 10){
        $hasil= "ARTIS SENIOR";
    }
    else {
        $hasil= "PENDATANG BARU";
    }
    echo "<input class='form-control text-center fw-bold' type='text' placeholder='$hasil ($karir Tahun)'
    aria-label=''disabled><br>";
    
    
    switch ($rate){
        case 5:
            $status= "(❁´◡`❁) FANS GACOR SEKALI (❁´◡`❁)";
            break;
        case 4:
            $status= "`(*>﹏<*)′ KAMU FANS BERAT `(*>﹏<*)′";
            break;
        case 3:
            $status= "O.O WAHH LUMAYAN SUKA O.O";
            break;
        case 2:
            $status= "♪(^∇^*)♪ BIASA SAJA (^∇^*)";
            break;
        case 1:
            $status= "(￣﹃￣) BUKAN TIPE LAGUMU YA ~~~(￣﹃￣)";
            break;
    }
        
        echo "<h5 class='text-center'>$status</h5><br>";

        echo "<div class='text-center'>";
        $i = 1;
        while ($i <= $rate) {
        echo "<span class='text-center fs-1'>💕</span>";
        
        $i++;
        
}
echo "<hr>";

   echo "<form action='indek.php' method='POST'>
   <button type='submit' class='btn btn-danger'>Coba Artis Lain</button>";



    ?>
</body>
</html>