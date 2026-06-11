<?php
    define('DBHOST', 'localhost');
    define('DBUSER', 'root');
    define('DBPASS', 'root');
    define('DBNAME', 'web_artikel');

    define('URL_SITUS', 'https://localhost/Artikel%20Blog');

    $connect = mysqli_connect(DBHOST, DBUSER, DBPASS, DBNAME);

    if(mysqli_connect_errno()){
        echo "Gagal koneksi: " . mysqli_connect_error();
    } else {
        echo "Sukses";
    }
?>
