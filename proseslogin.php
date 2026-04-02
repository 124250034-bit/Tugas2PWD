<?php
session_start();
$nangkepUsn= $_POST['usn'];
$nangkepPwd= $_POST['pwd']; 
echo $nangkepUsn;
 $_SESSION['usn'] = $nangkepUsn;
 $_SESSION['status'] = login;


  echo $_SESSION['status'];

  //cek sesi
  echo("<pre>");
  var_dump($_SESSION);

//hapus sesi
 // session_destroy();

//nampilin sesi
  echo $_SESSION['status']; 

//pindah halaman // location kasih tau halaman
header("location: home.php");
?>