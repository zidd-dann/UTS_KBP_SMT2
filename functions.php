<?php

function validateInput($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

function isLoggedIn() {
    return isset($_SESSION['login']);
}

function redirectIfNotLoggedIn() {
    if (!isLoggedIn()) {
        header("Location: login.php");
        exit();
    }
}

function redirect($page) {
    header("Location: " . $page);
    exit();
}

function getAllUsers($koneksi) {
    $query = "SELECT * FROM users ORDER BY id DESC";
    $result = mysqli_query($koneksi, $query);
    return $result ? $result : false;
}

function getUserById($koneksi, $id) {
    $id = validateInput($id);
    $query = "SELECT * FROM users WHERE id = '$id'";
    $result = mysqli_query($koneksi, $query);
    return (mysqli_num_rows($result) > 0) ? mysqli_fetch_assoc($result) : false;
}

function addUser($koneksi, $name, $nim, $prodi, $kota) {
    $name = validateInput($name);
    $nim = validateInput($nim);
    $prodi = validateInput($prodi);
    $kota = validateInput($kota);
    
    if (empty($name) || empty($nim) || empty($prodi) || empty($kota)) {
        return false;
    }
    
    $query = "INSERT INTO users (name, nim, prodi, kota) VALUES ('$name', '$nim', '$prodi', '$kota')";
    return mysqli_query($koneksi, $query);
}

function updateUser($koneksi, $id, $name, $nim, $prodi, $kota) {
    $id = validateInput($id);
    $name = validateInput($name);
    $nim = validateInput($nim);
    $prodi = validateInput($prodi);
    $kota = validateInput($kota);
    
    if (empty($id) || empty($name) || empty($nim) || empty($prodi) || empty($kota)) {
        return false;
    }
    
    $query = "UPDATE users SET name='$name', nim='$nim', prodi='$prodi', kota='$kota' WHERE id='$id'";
    return mysqli_query($koneksi, $query);
}

function deleteUser($koneksi, $id) {
    $id = validateInput($id);
    
    if (empty($id)) {
        return false;
    }
    
    $query = "DELETE FROM users WHERE id='$id'";
    return mysqli_query($koneksi, $query);
}

function authenticateUser($koneksi, $username, $password) {
    $username = validateInput($username);
    $password = md5($password);
    
    $query = "SELECT * FROM login WHERE username='$username' AND password='$password'";
    $result = mysqli_query($koneksi, $query);
    
    if (mysqli_num_rows($result) > 0) {
        return mysqli_fetch_assoc($result);
    }
    return false;
}

function registerUser($koneksi, $username, $password, $email = '') {
    $username = validateInput($username);
    $password = md5($password);
    
    if (empty($username) || empty($password)) {
        return false;
    }
    
    $check_query = "SELECT * FROM login WHERE username='$username'";
    $check_result = mysqli_query($koneksi, $check_query);
    
    if (mysqli_num_rows($check_result) > 0) {
        return 'exists';
    }
    
    $query = "INSERT INTO login (username, password) VALUES ('$username', '$password')";
    return mysqli_query($koneksi, $query);
}

function logoutUser() {
    session_destroy();
    redirect("login.php");
}

function validateForm($data, $required_fields) {
    foreach ($required_fields as $field) {
        if (!isset($data[$field]) || empty(trim($data[$field]))) {
            return false;
        }
    }
    return true;
}

function showAlert($message) {
    echo "<script>alert('$message');</script>";
}

?>
