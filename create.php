<?php
$password = "223611089"; //password diisi disini

//password enkripsi password
$password_hash = password_hash($password, PASSWORD_DEFAULT);
//menampilkan pasword_hash
echo $password_hash;