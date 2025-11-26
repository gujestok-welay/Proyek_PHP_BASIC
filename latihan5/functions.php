<?php
$conn = mysqli_connect("localhost", "root", "", "Jess_phpBasic");


function query($query)
{
    global $conn;
    $result = mysqli_query($conn, $query);
    $rows = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $rows[] = $row;
    }
    return $rows;
}

function tambah($post)
{
    global $conn;
    // ambil data tiap elemen
    $nama = htmlspecialchars($_POST["nama"]);
    $nim = htmlspecialchars($_POST["nim"]);
    $jurusan = htmlspecialchars($_POST["jurusan"]);
    $gambar = htmlspecialchars($_POST["gambar"]);
    $query = "INSERT INTO mahasiswa_ukim VALUES ('', '$nama', '$nim', '$jurusan
', '$gambar')";
    mysqli_query($conn, $query);
    return mysqli_affected_rows($conn);
}


function hapus($id)
{
    global $conn;
    $query = "DELETE FROM  mahasiswa_ukim WHERE id=$id";
    mysqli_query($conn, $query);
}
