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
    //Upload gambar
    $gambar = upload();
    if (!$gambar) {
        return false;
    }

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
    $gambarlama = htmlspecialchars($data["gambar"]);
    $error = $_FILES['gambar']['error'];
    //Cek apakah user pilih gambar baru atau tidak
    if ($error === 4) {
        $gambar = $gambarlama;
    } else {
        unlink('../gambar' . $gambarlama);
        $gambar = upload();
    }

    $query = "UPDATE  mahasiswa_ukim SET nama = '$nama', NPM = '$NPM', Prodi = '$Prodi', Gambar = '$gambar' WHERE id = $id";
    mysqli_query($conn, $query);
    return mysqli_affected_rows($conn);
}

//====================function CARI====================
function cari($keyword)
{

    $query = "SELECT * FROM mahasiswa_ukim WHERE nama LIKE '%$keyword%' OR NPM LIKE '%$keyword%' OR Prodi LIKE '%$keyword%'";
    return query($query);
}

//====================function UPLOAD====================
function upload()
{
    $namaFile = $_FILES['gambar']['name'];
    $ukuranFile = $_FILES['gambar']['size'];
    $error = $_FILES['gambar']['error'];
    $ext = strtolower(pathinfo($namaFile, PATHINFO_EXTENSION));
    $tmpName = $_FILES['gambar']['tmp_name'];

    //Cek apakah tidak ada gambar yang diupload
    if ($error === 4) {
        echo "<script>
                alert('Pilih gambar terlebih dahulu!');
            </script>";
        return false;
    }

    //Cek apakah yang diupload adalah gambar
    $extValid = ['jpg', 'jpeg', 'png'];
    if (!in_array($ext, $extValid)) {
        echo "<script>
                alert('Yang anda upload bukan gambar!');
            </script>";
        return false;
    }

    //Cek jika ukurannya terlalu besar
    if ($ukuranFile > 1000000) {
        echo "<script>
                alert('Ukuran gambar terlalu besar!');
            </script>";
        return false;
    }

    //Lolos pengecekan, gambar siap diupload
    //Generate nama gambar baru
    $namaFileBaru = uniqid();
    $namaFileBaru .= '.';
    $namaFileBaru .= $ext;

    move_uploaded_file($tmpName, 'gambar/' . $namaFileBaru);

    return $namaFileBaru;
}


function register($data)
{
    global $conn;
    $un = strtolower(stripslashes($data["username"]));
    $pwd = mysqli_real_escape_string($conn, $data["password"]);
    $pwd2 = mysqli_real_escape_string($conn, $data["password2"]);
    // cek un sudah ada atau belum
    $result = mysqli_query($conn, "SELECT username FROM users WHERE username = '$un'");
    if (mysqli_fetch_assoc($result)) {
        echo "<script> alert('username sudah ada'); </script>";
        return false;
    }
    // cek konfirmasi pwd
    if ($pwd !== $pwd2) {
        echo "<script>alert('konfirmasi password salah');</script>";
        return false;
    }
    // enkripsi pwd
    $pwd = password_hash($pwd, PASSWORD_DEFAULT);
    // tambahkan user ke DB
    mysqli_query($conn, "INSERT INTO users VALUES('', '$un', '$pwd')");
    return mysqli_affected_rows($conn);
}
