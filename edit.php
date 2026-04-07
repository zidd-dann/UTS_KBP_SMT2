<?php
session_start();
include_once("koneksi.php");
include_once("functions.php");

redirectIfNotLoggedIn();

if(isset($_POST['update'])) {
    $id = $_POST['id'];
    $name = $_POST['name'];
    $nim = $_POST['nim'];
    $prodi = $_POST['prodi'];
    $kota = $_POST['kota'];
    
    if (updateUser($koneksi, $id, $name, $nim, $prodi, $kota)) {
        showAlert("Data berhasil diupdate!");
        redirect("index.php");
    } else {
        showAlert("Gagal mengupdate data!");
    }
}

if(isset($_GET['id'])) {
    $id = $_GET['id'];
    $user = getUserById($koneksi, $id);
    
    if ($user) {
        $name = $user['name'];
        $nim = $user['nim'];
        $prodi = $user['prodi'];
        $kota = $user['kota'];
    } else {
        showAlert("User tidak ditemukan!");
        redirect("index.php");
    }
} else {
    redirect("index.php");
}
?>

<html>
    <head>
        <title>Edit User Data</title>
        <style>
            body {
                font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                margin: 0;
                padding: 20px;
                min-height: 100vh;
                color: #333;
            }

            .container {
                max-width: 600px;
                margin: 0 auto;
                background: white;
                border-radius: 15px;
                box-shadow: 0 20px 40px rgba(0,0,0,0.1);
                overflow: hidden;
                padding: 40px;
            }

            h2 {
                text-align: center;
                color: #2c3e50;
                margin-bottom: 30px;
                font-size: 2.2em;
                font-weight: 300;
                text-transform: uppercase;
                letter-spacing: 2px;
            }

            .home-link {
                display: inline-block;
                color: #3498db;
                text-decoration: none;
                padding: 10px 20px;
                border-radius: 25px;
                border: 2px solid #3498db;
                margin-bottom: 30px;
                transition: all 0.3s ease;
                font-weight: 500;
            }

            .home-link:hover {
                background-color: #3498db;
                color: white;
                transform: translateY(-2px);
            }

            .form-group {
                margin-bottom: 20px;
            }

            label {
                display: block;
                margin-bottom: 8px;
                color: #555;
                font-weight: 600;
                font-size: 1em;
            }

            input[type="text"], input[type="email"], input[type="tel"] {
                width: 100%;
                padding: 12px 15px;
                border: 2px solid #e1e8ed;
                border-radius: 8px;
                font-size: 1em;
                transition: border-color 0.3s ease;
                box-sizing: border-box;
            }

            input[type="text"]:focus, input[type="email"]:focus, input[type="tel"]:focus {
                outline: none;
                border-color: #3498db;
                box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.1);
            }

            .submit-btn {
                background: linear-gradient(135deg, #f39c12, #d35400);
                color: white;
                padding: 12px 30px;
                border: none;
                border-radius: 25px;
                font-weight: 600;
                text-transform: uppercase;
                letter-spacing: 1px;
                cursor: pointer;
                transition: all 0.3s ease;
                box-shadow: 0 4px 15px rgba(243, 156, 18, 0.3);
                font-size: 1em;
            }

            .submit-btn:hover {
                transform: translateY(-2px);
                box-shadow: 0 6px 20px rgba(243, 156, 18, 0.4);
            }
        </style>
    </head>
    <body>
        <div class="container">
            <h2>Edit Member</h2>
            <a href="index.php" class="home-link">← Back to Home</a>

            <form name="update_user" method="post" action="edit.php">
                <div class="form-group">
                    <label for="name">Name</label>
                    <input type="text" name="name" id="name" value="<?php echo htmlspecialchars($name); ?>" required>
                </div>

                <div class="form-group">
                    <label for="nim">NIM</label>
                    <input type="text" name="nim" id="nim" value="<?php echo htmlspecialchars($nim); ?>" required>
                </div>

                <div class="form-group">
                    <label for="prodi">Program Studi</label>
                    <input type="text" name="prodi" id="prodi" value="<?php echo htmlspecialchars($prodi); ?>" required>
                </div>

                <div class="form-group">
                    <label for="kota">Kota Asal</label>
                    <input type="text" name="kota" id="kota" value="<?php echo htmlspecialchars($kota); ?>" required>
                </div>

                <input type="hidden" name="id" value="<?php echo htmlspecialchars($_GET['id']); ?>">
                <input type="submit" name="update" value="Update Member" class="submit-btn">
            </form>
        </div>
    </body>
</html>