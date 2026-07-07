<div class="bg-white p-6 rounded-xl shadow border">
    <h3 class="font-bold mb-4">Notifikasi / Info Dari Admin</h3>
    <table class="w-full text-left">
        <thead><tr class="bg-gray-100"><th class="p-2">Jenis</th><th class="p-2">Keterangan</th></tr></thead>
        <tbody>
            <?php
            include 'koneksi.php';
            $data = mysqli_query($conn, "SELECT * FROM aktivitas_operator ORDER BY id DESC");
            while($row = mysqli_fetch_assoc($data)): ?>
            <tr>
                <td class="p-2 font-bold text-blue-600"><?= $row['jenis_input'] ?></td>
                <td class="p-2"><?= $row['keterangan'] ?></td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>