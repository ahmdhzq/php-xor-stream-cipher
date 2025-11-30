<?php
// Database Connection
$host = 'localhost';
$user = 'root';
$pass = '';
$db   = 'tugas_kripto';

$conn = mysqli_connect($host, $user, $pass, $db);
if (!$conn) {
    die("Koneksi Gagal: " . mysqli_connect_error());
}

// Stream Function Cipher XOR
function xor_cipher($string, $key)
{
    $hasil = '';
    $panjang_key = strlen($key);
    for ($i = 0; $i < strlen($string); $i++) {
        $hasil .= $string[$i] ^ $key[$i % $panjang_key];
    }
    return $hasil;
}

$kunci = "rahasia123";


// --- CRUD Logic ---
$v_id = '';
$v_nama = '';
$v_data = '';
$status_edit = false;

// Edit
if (isset($_GET['edit'])) {
    $id = $_GET['edit'];
    $q = mysqli_query($conn, "SELECT * FROM data_kripto WHERE id = '$id'");
    $data = mysqli_fetch_assoc($q);

    if ($data) {
        $status_edit = true;
        $v_id = $data['id'];
        $v_nama = $data['nama'];

        $cipher_raw = base64_decode($data['data_terenkripsi']);
        $v_data = xor_cipher($cipher_raw, $kunci);
    }
}

// Saving process
if (isset($_POST['simpan'])) {
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $data_rahasia = $_POST['data_rahasia'];
    $id_user = $_POST['id_user'];

    // encryption new data
    $encrypted_raw = xor_cipher($data_rahasia, $kunci);
    $encrypted_base64 = base64_encode($encrypted_raw);

    if ($id_user) {
        $query = "UPDATE data_kripto SET nama='$nama', data_terenkripsi='$encrypted_base64' WHERE id='$id_user'";
    } else {
        $query = "INSERT INTO data_kripto (nama, data_terenkripsi) VALUES ('$nama', '$encrypted_base64')";
    }

    mysqli_query($conn, $query);
    header("Location: index.php");
    exit;
}

// Delete
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    mysqli_query($conn, "DELETE FROM data_kripto WHERE id = $id");
    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tugas Kriptografi - Ahmad Haziq</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
    </style>
</head>

<body class="bg-slate-100 min-h-screen py-8 px-4">

    <div class="max-w-5xl mx-auto space-y-6">

        <div class="bg-slate-800 text-white p-6 rounded-xl shadow-lg text-center">
            <h1 class="text-2xl font-bold">Aplikasi CRUD dengan Kriptografi XOR</h1>
            <p class="text-slate-400 text-sm mt-1">Simulasi Enkripsi & Dekripsi Database MySQL</p>
        </div>

        <div class="bg-white rounded-xl shadow-md border border-slate-200 overflow-hidden flex flex-col md:flex-row">
            <div class="p-6 flex-1">
                <div class="flex flex-col h-full justify-center">
                    <h2 class="text-2xl font-bold text-slate-800">Ahmad Haziq Mu'izzaddin Wafiq</h2>
                    <p class="text-lg text-indigo-600 font-mono font-semibold mb-4">NIM: 230401010151</p>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 border-t border-slate-100 pt-4">
                        <div>
                            <span class="text-xs text-slate-400 uppercase font-bold block">Kelas</span>
                            <span class="text-slate-700 font-medium">IF502</span>
                        </div>
                        <div>
                            <span class="text-xs text-slate-400 uppercase font-bold block">Prodi</span>
                            <span class="text-slate-700 font-medium">PJJ Informatika</span>
                        </div>
                        <div>
                            <span class="text-xs text-slate-400 uppercase font-bold block">Mata Kuliah</span>
                            <span class="text-slate-700 font-medium">Kriptografi & Steganografi</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="bg-white shadow-xl rounded-xl overflow-hidden border border-slate-200">

            <div class="p-8">
                <div class="bg-slate-50 border border-slate-200 rounded-lg p-6 mb-10">
                    <h3 class="text-lg font-bold text-slate-700 mb-4 border-b border-slate-200 pb-2 flex items-center gap-2">
                        <?= $status_edit ? '✏️ Edit Data' : '➕ Tambah Data Baru'; ?>
                    </h3>

                    <form method="POST" class="space-y-4">
                        <input type="hidden" name="id_user" value="<?= $v_id; ?>">

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-medium text-slate-600 mb-1">Nama User</label>
                                <input type="text" name="nama" value="<?= $v_nama; ?>" required
                                    class="w-full px-4 py-2 border border-slate-300 rounded-md focus:outline-none focus:ring-2 focus:ring-emerald-500 transition"
                                    placeholder="Masukkan nama...">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-slate-600 mb-1">Data Rahasia <span class="text-xs text-slate-400">(Akan dienkripsi)</span></label>
                                <input type="text" name="data_rahasia" value="<?= $v_data; ?>" required
                                    class="w-full px-4 py-2 border border-slate-300 rounded-md focus:outline-none focus:ring-2 focus:ring-emerald-500 transition bg-yellow-50"
                                    placeholder="Masukkan pesan rahasia...">
                            </div>
                        </div>

                        <div class="flex items-center gap-3 pt-4">
                            <button type="submit" name="simpan"
                                class="px-6 py-2 bg-emerald-600 text-white font-medium rounded-md hover:bg-emerald-700 shadow-sm transition">
                                <?= $status_edit ? 'Simpan Perubahan' : ' Enkripsi & Simpan'; ?>
                            </button>

                            <?php if ($status_edit): ?>
                                <a href="index.php" class="px-6 py-2 bg-slate-200 text-slate-700 font-medium rounded-md hover:bg-slate-300 transition">Batal</a>
                            <?php endif; ?>
                        </div>
                    </form>
                </div>

                <div>
                    <h3 class="text-lg font-bold text-slate-800 mb-4 flex items-center gap-2">
                        📂 Database Data Live
                    </h3>

                    <div class="overflow-x-auto rounded-lg border border-slate-200 shadow-sm">
                        <table class="w-full text-sm text-left text-slate-600">
                            <thead class="text-xs text-slate-700 uppercase bg-slate-100 border-b border-slate-200">
                                <tr>
                                    <th class="px-6 py-3 font-bold text-center w-12">No</th>
                                    <th class="px-6 py-3 font-bold">Nama</th>
                                    <th class="px-6 py-3 font-bold text-pink-600">Ciphertext (Terenkripsi)</th>
                                    <th class="px-6 py-3 font-bold text-emerald-600">Plaintext (Terbaca)</th>
                                    <th class="px-6 py-3 font-bold text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-200 bg-white">
                                <?php
                                $no = 1;
                                $q = mysqli_query($conn, "SELECT * FROM data_kripto ORDER BY id DESC");
                                while ($row = mysqli_fetch_assoc($q)) {
                                    $cipher = base64_decode($row['data_terenkripsi']);
                                    $plain = xor_cipher($cipher, $kunci);
                                ?>
                                    <tr class="hover:bg-slate-50 transition">
                                        <td class="px-6 py-4 text-center font-medium"><?= $no++; ?></td>
                                        <td class="px-6 py-4 font-semibold text-slate-800"><?= htmlspecialchars($row['nama']); ?></td>
                                        <td class="px-6 py-4">
                                            <div class="bg-pink-50 text-pink-600 px-2 py-1 rounded border border-pink-100 font-mono text-xs break-all">
                                                <?= $row['data_terenkripsi']; ?>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4">
                                            <div class="bg-emerald-50 text-emerald-700 px-2 py-1 rounded border border-emerald-100 font-bold text-sm">
                                                <?= htmlspecialchars($plain); ?>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 text-center">
                                            <div class="flex items-center justify-center gap-3">
                                                <a href="index.php?edit=<?= $row['id']; ?>" class="text-blue-600 hover:text-blue-800 font-medium hover:underline">Edit</a>
                                                <a href="index.php?hapus=<?= $row['id']; ?>" onclick="return confirm('Yakin hapus?')" class="text-red-500 hover:text-red-700 font-medium hover:underline">Hapus</a>
                                            </div>
                                        </td>
                                    </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>

            <div class="bg-slate-50 p-4 border-t border-slate-200 text-center text-xs text-slate-400">
                &copy; 2025 Ahmad Haziq - PJJ Informatika
            </div>
        </div>

    </div>

</body>

</html>