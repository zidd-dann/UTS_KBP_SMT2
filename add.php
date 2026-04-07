<?php
session_start();
include_once("functions.php");
include_once("koneksi.php");
redirectIfNotLoggedIn();
?>

<html>
    <head>
        <title>Add Users</title>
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

            form {
                margin-bottom: 30px;
            }

            .form-group {
                margin-bottom: 20px;
            }

            .input {
                width: 100%;
                padding: 12px 15px;
                border: 2px solid #e1e8ed;
                border-radius: 8px;
                font-size: 1em;
                transition: border-color 0.3s ease;
                box-sizing: border-box;
            }

            label {
                display: block;
                margin-bottom: 8px;
                color: #555;
                font-weight: 600;
                font-size: 1em;
            }

            input[type="text"] {
                width: 100%;
                padding: 12px 15px;
                border: 2px solid #e1e8ed;
                border-radius: 8px;
                font-size: 1em;
                transition: border-color 0.3s ease;
                box-sizing: border-box;
            }

            input[type="text"]:focus {
                outline: none;
                border-color: #3498db;
                box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.1);
            }

            .submit-btn {
                background: linear-gradient(135deg, #27ae60, #2ecc71);
                color: white;
                padding: 12px 30px;
                border: none;
                border-radius: 25px;
                font-weight: 600;
                text-transform: uppercase;
                letter-spacing: 1px;
                cursor: pointer;
                transition: all 0.3s ease;
                box-shadow: 0 4px 15px rgba(39, 174, 96, 0.3);
                font-size: 1em;
            }

            .submit-btn:hover {
                transform: translateY(-2px);
                box-shadow: 0 6px 20px rgba(39, 174, 96, 0.4);
            }

            .success-message {
                background-color: #d4edda;
                color: #155724;
                padding: 15px;
                border-radius: 8px;
                border: 1px solid #c3e6cb;
                margin-top: 20px;
                text-align: center;
            }

            .success-message a {
                color: #155724;
                font-weight: 600;
                text-decoration: underline;
            }

            .success-message a:hover {
                color: #0b2e13;
            }
        </style>
    </head>
    <body>
        <div class="container">
            <h2>Add New Member</h2>
            <a href="index.php" class="home-link">← Back to Home</a>

            <form action="add.php" method="post" name="form1">
                <div class="form-group">
                    <label for="name">Nama</label>
                    <input type="text" name="name" id="name" required/>
                </div>
                <div class="form-group">
                    <label for="nim">NIM</label>
                    <input type="text" name="nim" id="nim" required class="input"/>
                </div>
                <div class="form-group">
                    <label for="prodi">Program Studi</label>
                    <input type="text" name="prodi" id="prodi" required class="input"/>
                </div>
                <div class="form-group">
                    <label for="kota">Kota Asal</label>
                    <input type="text" name="kota" id="kota" required class="input"/>
                </div>
                <div class="form-group">
                    <input type="submit" name="Submit" value="Add Member" class="submit-btn"/>
                </div>
            </form>

            <?php
            if (isset($_POST['Submit'])) {
                if (validateForm($_POST, ['name', 'nim', 'prodi', 'kota'])) {
                    if (addUser($koneksi, $_POST['name'], $_POST['nim'], $_POST['prodi'], $_POST['kota'])) {
                        echo "<div class='success-message'>Member berhasil ditambahkan. <a href='index.php'>Lihat Semua Member</a></div>";
                    } else {
                        echo "<div style='background-color: #ffe8e6; color: #c0392b; padding: 15px; border-radius: 8px; border: 1px solid #ccc;'>Gagal menambahkan member!</div>";
                    }
                } else {
                    echo "<div style='background-color: #fff3cd; color: #856404; padding: 15px; border-radius: 8px; border: 1px solid #ccc;'>Semua field harus diisi!</div>";
                }
            }
            ?>
            
        </div>
    </body>
</html>