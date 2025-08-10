<?php
include 'koneksi.php';

// Ambil keyword pencarian
$keyword = isset($_GET['keyword']) ? $_GET['keyword'] : '';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Jadwal Pertandingan Sepak Bola</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="apple-touch-icon" sizes="180x180" href="/apple-touch-icon.png">
    <link rel="icon" type="image/png" sizes="32x32" href="uploads/img/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="uploads/img/favicon-16x16.png">
    <link rel="manifest" href="/site.webmanifest">
</head>
<body class="bg-gray-100 font-sans">

<nav class="bg-white shadow p-4 flex flex-wrap justify-between items-center gap-4 fixed top-0 left-0 w-full z-50">
    <div class="flex items-center space-x-3">
        <img src="uploads/img/favicon-32x32.png" alt="Logo" class="w-10 h-10">
        <span class="text-2xl font-bold text-red-600">Balbalan</span>
    </div>

    <form method="GET" action="index.php" class="flex w-full sm:w-auto">
        <input type="text" name="keyword" placeholder="Cari pertandingan..."
               value="<?php echo htmlspecialchars($keyword); ?>"
               class="border rounded-l px-4 py-2 w-full sm:w-64 focus:outline-none focus:ring-2 focus:ring-blue-400">
        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-r hover:bg-blue-700">
            Cari
        </button>
    </form>

    <a href="login.php" class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">Login Admin</a>
</nav>

<div class="max-w-4xl mx-auto mt-28 p-4">

    <h2 class="text-2xl font-semibold mb-4 text-center">Jadwal Pertandingan Mendatang</h2>
    <div class="overflow-x-auto">
        <table class="w-full table-auto border border-gray-300 text-center bg-white">
            <thead class="bg-gray-200">
                <tr>
                    <th class="border px-4 py-2">No</th>
                    <th class="border px-4 py-2">Tanggal</th>
                    <th class="border px-4 py-2">Waktu</th>
                    <th class="border px-4 py-2">Tim 1</th>
                    <th class="border px-4 py-2">Tim 2</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $no = 1;
                // Query untuk jadwal mendatang (sudah benar, tidak diubah)
                $queryMendatang = "SELECT * FROM pertandingan WHERE status='Akan'";
                if ($keyword) {
                    $queryMendatang .= " AND (tim_a LIKE '%$keyword%' OR tim_b LIKE '%$keyword%' OR tanggal LIKE '%$keyword%')";
                }
                $queryMendatang .= " ORDER BY tanggal, waktu";
                $jadwal = mysqli_query($koneksi, $queryMendatang);
                while ($row = mysqli_fetch_assoc($jadwal)) {
                    echo "<tr>
                            <td class='border px-4 py-2'>{$no}</td>
                            <td class='border px-4 py-2'>{$row['tanggal']}</td>
                            <td class='border px-4 py-2'>{$row['waktu']}</td>
                            <td class='border px-4 py-2'><div class='flex items-center justify-center space-x-2'><img src='uploads/{$row['logo_tim_a']}' alt='{$row['tim_a']}' class='w-6 h-6'> <span>{$row['tim_a']}</span></div></td>
                            <td class='border px-4 py-2'><div class='flex items-center justify-center space-x-2'><img src='uploads/{$row['logo_tim_b']}' alt='{$row['tim_b']}' class='w-6 h-6'> <span>{$row['tim_b']}</span></div></td>
                          </tr>";
                    $no++;
                }
                if (mysqli_num_rows($jadwal) === 0) {
                    echo "<tr><td colspan='5' class='border px-4 py-2 text-gray-500'>Tidak ada data</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>

    <h2 class="text-2xl font-semibold my-6 text-center">Hasil Pertandingan</h2>
    <div class="overflow-x-auto">
        <table class="w-full table-auto border border-gray-300 text-center bg-white">
            <thead class="bg-gray-200">
                <tr>
                    <th class="border px-4 py-2">No</th>
                    <th class="border px-4 py-2">Tanggal</th>
                    <th class="border px-4 py-2">Waktu</th>
                    <th class="border px-4 py-2">Tim 1</th>
                    <th class="border px-4 py-2">Tim 2</th>
                    <th class="border px-4 py-2">Skor</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $no = 1;
                $querySelesai = "SELECT * FROM pertandingan WHERE status='Selesai'";
                if ($keyword) {
                    $querySelesai .= " AND (tim_a LIKE '%$keyword%' OR tim_b LIKE '%$keyword%' OR tanggal LIKE '%$keyword%')";
                }
                $querySelesai .= " ORDER BY tanggal DESC, waktu DESC";
                $hasil = mysqli_query($koneksi, $querySelesai);
                while ($row = mysqli_fetch_assoc($hasil)) {
                    $skor = $row['skor_a'] . " - " . $row['skor_b'];
                    echo "<tr>
                            <td class='border px-4 py-2'>{$no}</td>
                            <td class='border px-4 py-2'>{$row['tanggal']}</td>
                            <td class='border px-4 py-2'>{$row['waktu']}</td>

                            <td class='border px-4 py-2'>
                                <div class='flex items-center justify-center space-x-2'>
                                    <img src='uploads/{$row['logo_tim_a']}' alt='{$row['tim_a']}' class='w-6 h-6'>
                                    <span>{$row['tim_a']}</span>
                                </div>
                            </td>

                            <td class='border px-4 py-2'>
                                <div class='flex items-center justify-center space-x-2'>
                                    <img src='uploads/{$row['logo_tim_b']}' alt='{$row['tim_b']}' class='w-6 h-6'>
                                    <span>{$row['tim_b']}</span>
                                </div>
                            </td>

                            <td class='border px-4 py-2'>{$skor}</td>
                          </tr>";
                    $no++;
                }
                if (mysqli_num_rows($hasil) === 0) {
                    echo "<tr><td colspan='6' class='border px-4 py-2 text-gray-500'>Tidak ada data</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</div>
</body>
</html>