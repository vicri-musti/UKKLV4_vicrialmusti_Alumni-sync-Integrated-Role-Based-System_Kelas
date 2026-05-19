<?php
session_start();
include 'koneksi.php'; // Berada di folder utama, jadi path ini sudah benar

if (!isset($_SESSION['role']) || $_SESSION['role'] != "user") {
    header('location: ./auth/login.php');
    exit();
}

// Ambil jumlah total alumni untuk ditampilkan sebagai statistik kecil
$hitung_total = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM alumni");
$row_total = mysqli_fetch_assoc($hitung_total);
$total_alumni = $row_total['total'];
?>

<!DOCTYPE html>
<html lang="en" class="h-full">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard User - Manajemen Data Alumni</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <style>
        /* Gaya CSS untuk Fitur Hitam-Putih */
        .dark-mode-monochrome {
            filter: grayscale(100%) contrast(105%);
            background: #121212 !important;
        }
        .dark-mode-monochrome .bg-white {
            background-color: #1e1e1e !important;
            color: #ffffff !important;
            border-color: #333333 !important;
        }
        .dark-mode-monochrome text, .dark-mode-monochrome p, .dark-mode-monochrome h1, .dark-mode-monochrome h2, .dark-mode-monochrome th {
            color: #e0e0e0 !important;
        }
        .dark-mode-monochrome td {
            color: #cccccc !important;
            border-color: #2a2a2a !important;
        }
        .dark-mode-monochrome .bg-slate-50 {
            background-color: #252525 !important;
        }
    </style>
</head>

<body id="body-layout" class="bg-gradient-to-br from-slate-50 via-slate-100 to-indigo-50/50 text-slate-800 min-h-full font-sans transition-all duration-500 flex flex-col m-0 p-0">

    <header>
        <nav class="fixed top-0 left-0 w-full bg-slate-900/90 text-white py-4 px-4 shadow-xl z-50 backdrop-blur-xl border-b border-white/5">
            <div class="container mx-auto max-w-7xl flex flex-col md:flex-row justify-between items-center gap-4">
                <div class="flex items-center gap-3">
                    <h1 class="text-lg font-black tracking-wider uppercase">Alumni Hub</h1>
                    <span class="bg-white/10 px-2.5 py-0.5 rounded-md text-[9px] font-bold tracking-widest uppercase border border-white/10">Siswa / User</span>
                </div>
                <div class="flex items-center gap-4">
                    <button id="theme-toggle" class="bg-white/10 hover:bg-white/20 text-xs font-bold py-2 px-3 rounded-xl border border-white/10 cursor-pointer transition-all">
                        <span id="theme-text">Hitam-Putih</span>
                    </button>
                    <span class="hidden sm:inline-block bg-white text-slate-900 text-xs font-black py-2 px-4 rounded-xl shadow-inner">👤 <?= htmlspecialchars($_SESSION['username']) ?></span>
                    <a href="logout.php" class="bg-red-600 hover:bg-red-700 text-white text-xs font-bold py-2 px-4 rounded-xl transition-all shadow-md">Keluar</a>
                </div>
            </div>
        </nav>
    </header>

    <main class="container mx-auto max-w-7xl pt-28 pb-12 px-4 flex-1">
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
            <div class="md:col-span-2 bg-white p-6 rounded-2xl shadow-xl border border-slate-200/60 transition-all flex flex-col justify-center">
                <h2 class="text-xl font-bold text-slate-900 mb-1">Selamat Datang di Direktori Alumni</h2>
                <p class="text-sm text-slate-500 leading-relaxed">Gunakan fitur pencarian di bawah untuk menemukan teman seangkatan atau memantau persebaran program studi alumni sekolah.</p>
            </div>
            <div class="bg-gradient-to-br from-slate-900 to-indigo-950 text-white p-6 rounded-2xl shadow-xl border border-white/5 flex flex-col justify-between relative overflow-hidden group">
                <div class="absolute -right-8 -bottom-8 w-32 h-32 bg-white/5 rounded-full blur-xl group-hover:scale-125 transition-all duration-500"></div>
                <span class="text-xs font-bold tracking-widest uppercase text-slate-400">Total Rekam Data</span>
                <div class="flex items-baseline gap-2 mt-4">
                    <span class="text-4xl font-black tracking-tight"><?= $total_alumni ?></span>
                    <span class="text-sm font-medium text-slate-400">Alumni Terdaftar</span>
                </div>
            </div>
        </div>

        <div class="bg-white p-5 rounded-2xl shadow-xl border border-slate-200/60 mb-6 flex flex-col md:flex-row justify-between items-center gap-4 transition-all">
            <form method="GET" class="flex items-center gap-2 flex-1 w-full md:max-w-xl">
                <input type="text" name="cari" placeholder="Cari nama, kelas, atau jurusan alumni..." value="<?= isset($_GET['cari']) ? htmlspecialchars($_GET['cari']) : '' ?>" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:border-slate-900 focus:bg-white transition-all">
                <button type="submit" class="bg-slate-900 text-white font-bold text-sm px-6 py-2.5 rounded-xl cursor-pointer hover:bg-slate-800 transition-colors">Cari</button>
                <?php if (isset($_GET['cari']) && $_GET['cari'] != ''): ?>
                    <a href="user.php" class="bg-slate-100 p-2.5 rounded-xl border border-slate-200 text-xs font-bold flex items-center justify-center">Reset</a>
                <?php endif; ?>
            </form>
        </div>

        <div class="bg-white rounded-2xl shadow-xl border border-slate-200/60 overflow-hidden transition-all">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-200 text-xs font-bold text-slate-400 uppercase tracking-widest">
                            <th class="px-6 py-4 text-center w-20">No</th>
                            <th class="px-6 py-4">Nama Lengkap</th>
                            <th class="px-6 py-4">Angkatan</th>
                            <th class="px-6 py-4">Program Studi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        <?php
                        $no = 1;
                        if (isset($_GET['cari']) && $_GET['cari'] != '') {
                            $cari = mysqli_real_escape_string($koneksi, $_GET['cari']);
                            $query = "SELECT * FROM alumni WHERE nama_lengkap LIKE '%$cari%' OR angkatan LIKE '%$cari%' OR jurusan LIKE '%$cari%'";
                        } else {
                            $query = "SELECT * FROM alumni";
                        }
                        
                        $result = mysqli_query($koneksi, $query);

                        if (mysqli_num_rows($result) > 0) {
                            while ($data = mysqli_fetch_assoc($result)) {
                                echo "<tr class='text-sm text-slate-700 hover:bg-slate-50/50 transition-all'>
                                    <td class='px-6 py-4 text-center font-bold text-slate-400'>$no</td>
                                    <td class='px-6 py-4 font-bold text-slate-900'>{$data['nama_lengkap']}</td>
                                    <td class='px-6 py-4'><span class='bg-slate-100 text-slate-800 text-xs px-2.5 py-1 rounded-md font-bold border border-slate-200/40'>Kelas {$data['angkatan']}</span></td>
                                    <td class='px-6 py-4 font-medium text-slate-500'>{$data['jurusan']}</td>
                                </tr>";
                                $no++;
                            }
                        } else {
                            echo "<tr><td colspan='4' class='p-12 text-center text-slate-400 text-sm font-medium'>Belum ada rekam data alumni atau data tidak ditemukan.</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>

    <script>
        const themeToggle = document.getElementById('theme-toggle');
        const themeText = document.getElementById('theme-text');
        const bodyLayout = document.getElementById('body-layout');

        // Cek pengaturan sebelumnya dari local storage browser
        if (localStorage.getItem('theme') === 'monochrome') { enableMonochrome(); }
        
        themeToggle.addEventListener('click', () => {
            if (localStorage.getItem('theme') !== 'monochrome') { 
                enableMonochrome(); 
            } else { 
                disableMonochrome(); 
            }
        });

        function enableMonochrome() {
            bodyLayout.classList.add('dark-mode-monochrome');
            themeText.innerText = "Mode Berwarna";
            localStorage.setItem('theme', 'monochrome');
        }

        function disableMonochrome() {
            bodyLayout.classList.remove('dark-mode-monochrome');
            themeText.innerText = "Hitam-Putih";
            localStorage.setItem('theme', 'colored');
        }
    </script>
</body>
</html>