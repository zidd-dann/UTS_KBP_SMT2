<?php
session_start();
include_once("koneksi.php");
include_once("functions.php");

redirectIfNotLoggedIn();

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    
    if (deleteUser($koneksi, $id)) {
        showAlert('Member berhasil dihapus!');
        redirect("index.php");
    } else {
        showAlert("Gagal menghapus member!");
        redirect("index.php");
    }
} else {
    redirect("index.php");
}
?>