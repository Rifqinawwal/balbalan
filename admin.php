<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}
include 'db.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="apple-touch-icon" sizes="180x180" href="/apple-touch-icon.png">
    <link rel="icon" type="image/png" sizes="32x32" href="uploads/img/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="uploads/img/favicon-16x16.png">
    <link rel="manifest" href="/site.webmanifest">
</head>
<body class="bg-gray-100 min-h-screen">

<div class="container mx-auto py-8 px-4">

    <div class="text-center mb-8">
        <h2 class="text-3xl font-bold text-blue-700">Dashboard Admin</h2>
        <a href="logout.php" class="text-red-500 hover:underline mt-2 inline-block">Logout</a>
    </div>

    <div class="bg-white p-6 rounded-lg shadow-md max-w-3xl mx-auto mb-10">
        <h3 class="text-xl font-semibold text-gray-700 mb-4 text-center">Tambah Pertandingan</h3>
        <form method="post" action="proses_tambah.php" enctype="multipart/form-data" class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm text-gray-600 mb-1">Tanggal</label>
                <input type="date" name="tanggal" required class="w-full border border-gray-300 rounded px-3 py-2">
            </div>
            <div>
                <label class="block text-sm text-gray-600 mb-1">Waktu</label>
                <input type="time" name="waktu" required class="w-full border border-gray-300 rounded px-3 py-2">
            </div>
            <div>
                <label class="block text-sm text-gray-600 mb-1">Tim 1</label>
                <input type="text" name="tim_a" required class="w-full border border-gray-300 rounded px-3 py-2">
            </div>
            <div>
                <label class="block text-sm text-gray-600 mb-1">Logo Tim 1</label>
                <input type="file" name="logo_tim_a" accept="image/*" required class="w-full border border-gray-300 rounded px-3 py-2">
            </div>
            <div>
                <label class="block text-sm text-gray-600 mb-1">Tim 2</label>
                <input type="text" name="tim_b" required class="w-full border border-gray-300 rounded px-3 py-2">
            </div>
            <div>
                <label class="block text-sm text-gray-600 mb-1">Logo Tim 2</label>
                <input type="file" name="logo_tim_b" accept="image/*" required class="w-full border border-gray-300 rounded px-3 py-2">
            </div>
            <div>
                <label class="block text-sm text-gray-600 mb-1">Lokasi</label>
                <input type="text" name="lokasi" required class="w-full border border-gray-300 rounded px-3 py-2">
            </div>
            <div>
                <label class="block text-sm text-gray-600 mb-1">Status</label>
                <select name="status" id="status" onchange="toggleSkor()" class="w-full border border-gray-300 rounded px-3 py-2">
                    <option value="akan">Akan Datang</option>
                    <option value="selesai">Selesai</option>
                </select>
            </div>
            <div id="skor-wrapper" class="md:col-span-2 hidden">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm text-gray-600 mb-1">Skor Tim 1</label>
                        <input type="number" name="skor_a" min="0" class="w-full border border-gray-300 rounded px-3 py-2">
                    </div>
                    <div>
                        <label class="block text-sm text-gray-600 mb-1">Skor Tim 2</label>
                        <input type="number" name="skor_b" min="0" class="w-full border border-gray-300 rounded px-3 py-2">
                    </div>
                </div>
            </div>
            <div class="md:col-span-2">
                <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 rounded">Tambah</button>
            </div>
        </form>
    </div>

    <div class="bg-white p-6 rounded-lg shadow-md">
        <h3 class="text-xl font-semibold text-gray-700 mb-4 text-center">Data Pertandingan</h3>
        <div class="overflow-x-auto">
            <table class="min-w-full border border-gray-300 text-sm">
                <thead class="bg-blue-600 text-white">
                    <tr>
                        <th class="py-2 px-3 border">No</th>
                        <th class="py-2 px-3 border">Tanggal</th>
                        <th class="py-2 px-3 border">Waktu</th>
                        <th class="py-2 px-3 border">Tim 1</th>
                        <th class="py-2 px-3 border">Tim 2</th>
                        <th class="py-2 px-3 border">Lokasi</th>
                        <th class="py-2 px-3 border">Skor</th>
                        <th class="py-2 px-3 border">Status</th>
                        <th class="py-2 px-3 border">Aksi</th>
                    </tr>
                </thead>
                <tbody class="text-center">
                    <?php
                    $result = mysqli_query($koneksi, "SELECT * FROM pertandingan ORDER BY tanggal DESC, waktu DESC");
                    if (mysqli_num_rows($result) > 0) {
                        $no = 1;
                        while ($row = mysqli_fetch_assoc($result)) {
                            $skor = ($row['status'] === 'selesai') ? "{$row['skor_a']} - {$row['skor_b']}" : "-";
                            echo "<tr class='hover:bg-gray-100'>";
                            echo "<td class='py-2 px-3 border'>{$no}</td>";
                            echo "<td class='py-2 px-3 border'>{$row['tanggal']}</td>";
                            echo "<td class='py-2 px-3 border'>{$row['waktu']}</td>";

                            // ==== BAGIAN YANG DIPERBAIKI (TIM 1) ====
                            echo "<td class='py-2 px-3 border'>
                                    <div class='flex items-center justify-center gap-2'>
                                        <img src='uploads/{$row['logo_tim_a']}' alt='Logo' class='w-6 h-6 object-contain'>
                                        <span>" . htmlspecialchars($row['tim_a']) . "</span>
                                    </div>
                                  </td>";

                            // ==== BAGIAN YANG DIPERBAIKI (TIM 2) ====
                            echo "<td class='py-2 px-3 border'>
                                    <div class='flex items-center justify-center gap-2'>
                                        <img src='uploads/{$row['logo_tim_b']}' alt='Logo' class='w-6 h-6 object-contain'>
                                        <span>" . htmlspecialchars($row['tim_b']) . "</span>
                                    </div>
                                  </td>";

                            echo "<td class='py-2 px-3 border'>{$row['lokasi']}</td>";
                            echo "<td class='py-2 px-3 border'>{$skor}</td>";
                            echo "<td class='py-2 px-3 border capitalize'>" . ucfirst($row['status']) . "</td>";
                            echo "<td class='py-2 px-3 border'>
                                    <a href='edit.php?id={$row['id']}' class='text-blue-600 hover:underline mr-2'>Edit</a>
                                    <a href='proses_hapus.php?id={$row['id']}' onclick=\"return confirm('Hapus data ini?');\" class='text-red-600 hover:underline'>Hapus</a>
                                  </td>";
                            echo "</tr>";
                            $no++;
                        }
                    } else {
                        echo "<tr><td colspan='9' class='py-4 text-gray-500'>Belum ada data.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>

</div>

<script>
function toggleSkor() {
    const status = document.getElementById('status').value;
    const skorWrapper = document.getElementById('skor-wrapper');
    // Jika status 'selesai', hapus class 'hidden'. Jika tidak, tambahkan.
    if (status === 'selesai') {
        skorWrapper.classList.remove('hidden');
    } else {
        skorWrapper.classList.add('hidden');
    }
}
// Panggil fungsi saat halaman pertama kali dimuat
window.addEventListener('DOMContentLoaded', toggleSkor);
</script>

</body>
</html>