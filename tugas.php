<?php
include 'koneksi.php';

// Tambah atau update
if (isset($_POST['submit'])) {
    $nama     = htmlspecialchars($_POST['nama_tugas']);
    $desk     = htmlspecialchars($_POST['deskripsi']);
    $prio     = $_POST['prioritas'];
    $deadline = $_POST['deadline'];
    $status   = $_POST['status'];

    if (!empty($_POST['id'])) {
        $id = intval($_POST['id']);
        $stmt = $conn->prepare("UPDATE tasks SET nama_tugas=?, deskripsi=?, prioritas=?, deadline=?, status=? WHERE id=?");
        $stmt->bind_param("sssssi", $nama, $desk, $prio, $deadline, $status, $id);
        $stmt->execute();
    } else {
        $stmt = $conn->prepare("INSERT INTO tasks (nama_tugas, deskripsi, prioritas, deadline, status) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssss", $nama, $desk, $prio, $deadline, $status);
        $stmt->execute();
    }
    header("Location: tugas.php"); // Kembali ke halaman tugas
    exit;
}

// Hapus
if (isset($_GET['hapus'])) {
    $id = intval($_GET['hapus']);
    $conn->query("DELETE FROM tasks WHERE id=$id");
    header("Location: tugas.php");
    exit;
}

// Edit data
$editData = null;
if (isset($_GET['edit'])) {
    $id = intval($_GET['edit']);
    $res = $conn->query("SELECT * FROM tasks WHERE id=$id");
    if ($res->num_rows > 0) {
        $editData = $res->fetch_assoc();
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>To-Do List</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #eef9ff;
            padding: 30px;
        }
        h2 {
            text-align: center;
            margin-bottom: 20px;
        }
        .form {
            width: 60%;
            margin: auto;
            background: #fff;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 3px 8px rgba(0,0,0,0.1);
        }
        input, select, textarea {
            width: 100%;
            padding: 8px;
            margin: 5px 0 15px;
            box-sizing: border-box;
        }
        button {
            padding: 10px 25px;
            background-color: #2196F3;
            color: white;
            border: none;
            cursor: pointer;
        }
        .table-container {
            width: 90%;
            margin: 30px auto;
            overflow-x: auto;
        }
        table {
            width: 100%;
            min-width: 700px;
            border-collapse: collapse;
            background: #fff;
        }
        th, td {
            padding: 8px 12px;
            border: 1px solid #ddd;
            text-align: center;
        }
        th {
            background: #4c7faf;
            color: white;
        }
        .action-btn {
            padding: 6px 12px;
            border-radius: 4px;
            color: white;
            text-decoration: none;
            margin: 2px;
            display: inline-block;
        }
        .edit-btn {
            background-color: #2196F3;
        }
        .delete-btn {
            background-color: #f44336;
        }
        .back-home {
            text-align: center;
            margin-bottom: 25px;
        }
        .back-home a {
            color: #2196F3;
            text-decoration: none;
            font-weight: bold;
        }
    </style>
</head>
<body>

<h2>To-Do List</h2>

<div class="back-home">
    <a href="index.php">&larr; Kembali ke Halaman Awal</a>
</div>

<div class="form">
    <form action="" method="post">
        <input type="hidden" name="id" value="<?= $editData ? $editData['id'] : '' ?>">

        <label>Nama Tugas:</label>
        <input type="text" name="nama_tugas" value="<?= $editData ? $editData['nama_tugas'] : '' ?>" required>

        <label>Deskripsi:</label>
        <textarea name="deskripsi" rows="2"><?= $editData ? $editData['deskripsi'] : '' ?></textarea>

        <label>Prioritas:</label>
        <select name="prioritas" required>
            <option value="Mendesak"<?= ($editData && $editData['prioritas'] == 'Mendesak') ? 'selected' : '' ?>>Mendesak</option>
            <option value="Penting"<?= ($editData && $editData['prioritas'] == 'Penting') ? 'selected' : '' ?>>Penting</option>
            <option value="Tidak Penting"<?= ($editData && $editData['prioritas'] == 'Tidak Penting') ? 'selected' : '' ?>>Tidak Penting</option>
        </select>

        <label>Deadline:</label>
        <input type="date" name="deadline" value="<?= $editData ? $editData['deadline'] : '' ?>" required>

        <label>Status:</label>
        <select name="status" required>
            <option value="Belum Selesai" <?= ($editData && $editData['status'] == 'Belum Selesai') ? 'selected' : '' ?>>Belum Selesai</option>
            <option value="Selesai" <?= ($editData && $editData['status'] == 'Selesai') ? 'selected' : '' ?>>Selesai</option>
        </select>

        <button type="submit" name="submit"><?= $editData ? 'Update' : 'Tambah Tugas' ?></button>
    </form>
</div>

<div class="table-container">
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Tugas</th>
                <th>Deskripsi</th>
                <th>Prioritas</th>
                <th>Deadline</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $result = $conn->query("SELECT * FROM tasks ORDER BY id DESC");
            $no = 1;
            while ($row = $result->fetch_assoc()) {
                echo "<tr>
                        <td>{$no}</td>
                        <td>{$row['nama_tugas']}</td>
                        <td>{$row['deskripsi']}</td>
                        <td>{$row['prioritas']}</td>
                        <td>{$row['deadline']}</td>
                        <td>{$row['status']}</td>
                        <td>
                            <a href='?edit={$row['id']}' class='action-btn edit-btn'>Edit</a>
                            <a href='?hapus={$row['id']}' class='action-btn delete-btn' onclick='return confirm(\"Yakin hapus?\")'>Hapus</a>
                        </td>
                      </tr>";
                $no++;
            }
            ?>
        </tbody>
    </table>
</div>

</body>
</html>
