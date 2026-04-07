<?php
session_start();
include 'koneksi.php';
include_once 'functions.php';

redirectIfNotLoggedIn();
$result = getAllUsers($koneksi);
?>

<html>
    <head>
        <title>Homepage</title>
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
                max-width: 1200px;
                margin: 0 auto;
                background: white;
                border-radius: 15px;
                box-shadow: 0 20px 40px rgba(0,0,0,0.1);
                overflow: hidden;
                padding: 30px;
            }

            h2 {
                text-align: center;
                color: #2c3e50;
                margin-bottom: 30px;
                font-size: 2.5em;
                font-weight: 300;
                text-transform: uppercase;
                letter-spacing: 2px;
            }

            table {
                width: 100%;
                border-collapse: collapse;
                margin-bottom: 30px;
                background: white;
                border-radius: 10px;
                overflow: hidden;
                box-shadow: 0 5px 15px rgba(0,0,0,0.08);
            }

            th, td {
                padding: 15px 20px;
                text-align: left;
                border-bottom: 1px solid #eee;
            }

            th {
                background: linear-gradient(135deg, #3498db, #2980b9);
                color: white;
                font-weight: 600;
                text-transform: uppercase;
                font-size: 0.9em;
                letter-spacing: 1px;
            }

            tr:nth-child(even) {
                background-color: #f8f9fa;
            }

            tr:hover {
                background-color: #e8f4fd;
                transition: background-color 0.3s ease;
            }

            td {
                color: #555;
                font-size: 1em;
            }

            .action-links a {
                color: #3498db;
                text-decoration: none;
                padding: 5px 10px;
                border-radius: 5px;
                margin-right: 10px;
                transition: all 0.3s ease;
                font-weight: 500;
            }

            .action-links a:hover {
                background-color: #3498db;
                color: white;
            }

            .action-links a:first-child:hover {
                background-color: #f39c12;
            }

            .action-links a:last-child:hover {
                background-color: #e74c3c;
            }

            .add-button {
                display: inline-block;
                background: linear-gradient(135deg, #27ae60, #2ecc71);
                color: white;
                padding: 12px 30px;
                text-decoration: none;
                border-radius: 25px;
                font-weight: 600;
                text-transform: uppercase;
                letter-spacing: 1px;
                transition: all 0.3s ease;
                box-shadow: 0 4px 15px rgba(39, 174, 96, 0.3);
            }

            .add-button:hover {
                transform: translateY(-2px);
                box-shadow: 0 6px 20px rgba(39, 174, 96, 0.4);
            }

            .no-data {
                text-align: center;
                color: #7f8c8d;
                font-style: italic;
                padding: 40px;
            }
            
            a {
                text-decoration: none;
                /* color: white; */
            }

            .logout {
                display: block;
                margin: 20px;
                background: linear-gradient(135deg, #e74c3c, #c0392b);
                color: white;
                padding: 12px 30px;
                border: none;
                border-radius: 25px;
                font-weight: 700;
                text-transform: uppercase;
                cursor: pointer;
                transition: all 0.3s ease;
                box-shadow: 0 4px 15px rgba(231, 76, 60, 0.3);
            }
        </style>
    </head>
    <body>
        <div class="container">
            <h2>DAFTAR ANGGOTA ORGANISASI</h2>
            <table>
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>NIM</th>
                        <th>Program Studi</th>
                        <th>Kota Asal</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $hasData = false;
                    while($user_data = mysqli_fetch_array($result)) {
                        $hasData = true;
                        echo "<tr>";
                        echo "<td>".$user_data['name']."</td>";
                        echo "<td>".$user_data['nim']."</td>";
                        echo "<td>".$user_data['prodi']."</td>";
                        echo "<td>".$user_data['kota']."</td>";
                        echo "<td class='action-links'><a href='edit.php?id=".$user_data['id']."'>Edit</a><a href='delete.php?id=".$user_data['id']."' onclick=\"return confirm('Yakin ingin menghapus data ini?')\">Delete</a></td>";
                        echo "</tr>";
                    }
                    if (!$hasData) {
                        echo "<tr><td colspan='4' class='no-data'>No members found. <a href='add.php'>Add the first member</a>.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
            <div style="text-align: center;">
                <a href="add.php" class="add-button">Add New Member</a>
            </div>
            <form method="post" action="logout.php">
                <button class="logout" type="submit">Log Out</button>
            </form>
        </div>
    </body>
</html>