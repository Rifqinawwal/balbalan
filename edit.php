<?php
include 'koneksi.php';

// Pastikan id didapat dari URL
if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Ambil data berdasarkan ID
    $query = mysqli_query($koneksi, "SELECT * FROM pertandingan WHERE id = '$id'");

    if (!$query) {
        die("Query Error: " . mysqli_error($koneksi));
    }

    $data = mysqli_fetch_assoc($query);

    if (!$data) {
        echo "Data tidak ditemukan!";
        exit;
    }
} else {
    echo "ID tidak ditemukan di URL!";
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Edit Pertandingan</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-10">
  <div class="max-w-xl mx-auto bg-white p-8 rounded shadow">
    <h1 class="text-2xl font-bold mb-4">Edit Pertandingan</h1>
    <form action="proses_edit.php" method="POST" class="space-y-4">
      <input type="hidden" name="id" value="<?= $data['id']; ?>">

      <div>
        <label class="block mb-1">Tanggal</label>
        <input type="date" name="tanggal" value="<?= $data['tanggal']; ?>" class="w-full border rounded px-3 py-2" required>
      </div>

      <div>
        <label class="block mb-1">Waktu</label>
        <input type="time" name="waktu" value="<?= $data['waktu']; ?>" class="w-full border rounded px-3 py-2" required>
      </div>

      <div>
        <label class="block mb-1">Tim A</label>
        <input type="text" name="tim_a" value="<?= $data['tim_a']; ?>" class="w-full border rounded px-3 py-2" required>
      </div>

      <div>
        <label class="block mb-1">Tim B</label>
        <input type="text" name="tim_b" value="<?= $data['tim_b']; ?>" class="w-full border rounded px-3 py-2" required>
      </div>

      <div>
        <label class="block mb-1">Skor A</label>
        <input type="number" name="skor_a" value="<?= $data['skor_a']; ?>" class="w-full border rounded px-3 py-2">
      </div>

      <div>
        <label class="block mb-1">Skor B</label>
        <input type="number" name="skor_b" value="<?= $data['skor_b']; ?>" class="w-full border rounded px-3 py-2">
      </div>

      <div>
        <label class="block mb-1">Status</label>
        <select name="status" class="w-full border rounded px-3 py-2">
          <option value="Selesai" <?= ($data['status'] == 'Selesai') ? 'selected' : ''; ?>>Selesai</option>
          <option value="Akan Datang" <?= ($data['status'] == 'Akan Datang') ? 'selected' : ''; ?>>Akan Datang</option>
        </select>
      </div>

      <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Update</button>
    </form>
  </div>
</body>
</html>
