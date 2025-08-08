<style> 
    /* gaya untuk tabel */
    table {
        width: 80%;
        border-collapse: collapse;
        margin: 20px auto;
    }

    /* gaya untuk judul tabel */
    th {
        background-color: blue;   /* warna latar belakang biru untuk judul */
        color: white;
        padding: 10px;
        text-align: left;
    }

    /* gaya untuk data tabel */
    td {
        padding: 8px;
        text-align: left;
        border-bottom: 1px solid #ddd;     /*garis bawah pada setiap baris */
    }

    /* warna selang-seling pada baris data */
    tr:nth-child(odd) {
        background-color: aliceblue;   /*warna abu-abu terang untuk baris ganjil */
    }

    tr:nth-child(even) {
        background-color: white;  /* warna putih untuk baris genap */
    }

    /* gaya untuk tabel ketika disorot */
    tr:hover {
        background-color: #ddd;   /* warna latar belakang saat baris disorot */
    }
</style>

<?php
define('FILE_JSON', 'login.json');

function cekFileJson() {
    if (!file_exists(FILE_JSON)) {
        file_put_contents(FILE_JSON, json_encode([]));
    }
    $json = file_get_contents(FILE_JSON);
    return json_decode($json, true);
}

$data_login = cekFileJson();
$total_data = count($data_login);

if ($total_data == 0) {
    echo "<p>Belum ada data login yang disimpan.</p>";
} else {
    echo "<table border='1'>
             <tr>
                 <th>No</th>
                 <th>nama</th>
                 <th>email</th>
                 <th>hp</th>
                 <th>alamat</th>
             </tr>";

    for ($i = 0; $i < $total_data; $i++) {
        $login = $data_login[$i];

        // menampilkan no
        echo "<tr><td>" . ($i + 1) . "</td>";

        // menampilkan Username
        echo "<td>" . htmlspecialchars($login['nama']) . "</td>";

        // menampilkan Password
        echo "<td>" . htmlspecialchars($login['email']) . "</td>";

         // menampilkan Username
        echo "<td>" . htmlspecialchars($login['hp']) . "</td>";

        // menampilkan Password
        echo "<td>" . htmlspecialchars($login['alamat']) . "</td>";

        echo "</tr>";
    }
    echo "</table>";

    echo "<center><button onclick='window.location.href=\"indexlogin.html\";'>Kembali</button></center>";
}
?>
