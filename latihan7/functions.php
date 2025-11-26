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

function getById($id)
{
    global $conn;
    $result = mysqli_query($conn, "SELECT * FROM mahasiswa_ukim WHERE id = $id");
    return mysqli_fetch_assoc($result);
}


//====================function TAMBAH====================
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

//====================function HAPUS====================
function hapus($id)
{
    global $conn;
    $query = "DELETE FROM  mahasiswa_ukim WHERE id=$id";
    mysqli_query($conn, $query);
}



//====================function UPDATE====================
function update($data)
{
    global $conn;
    $id = $data["id"];
    $nama = htmlspecialchars($data["nama"]);
    $NPM = htmlspecialchars($data["NPM"]);
    $Prodi = htmlspecialchars($data["Prodi"]);
    $Gambar = htmlspecialchars($data["Gambar"]);
    $query = "UPDATE  mahasiswa_ukim SET nama = '$nama', NPM = '$NPM', Prodi = '$Prodi', Gambar = '$Gambar' WHERE id = $id";
    mysqli_query($conn, $query);
    return mysqli_affected_rows($conn);
}

//====================function CARI====================
function cari($keyword)
{
    $query = "SELECT * FROM mahasiswa_ukim WHERE nama LIKE '%$keyword%' OR NPM LIKE '%$keyword%' OR Prodi LIKE '%$keyword%'";
    return query($query);
}
