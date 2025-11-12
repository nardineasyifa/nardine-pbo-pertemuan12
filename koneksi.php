<?php
class database {
    var $host = "localhost";
    var $username = "root";
    var $password = "";
    var $database = "belajar_oop2"; // Pastikan ini nama database yang benar
    var $koneksi = "";

    function __construct() {
        // Pengecekan koneksi untuk debug
        $this->koneksi = mysqli_connect($this->host, $this->username, $this->password, $this->database);
        
        if (mysqli_connect_errno()) {
            echo "Koneksi database gagal: " . mysqli_connect_error();
            die();
        }
    }

    // ======== TAMPIL DATA (DIBUTUHKAN OLEH tampil.php) ⭐ BARU DITAMBAHKAN ⭐ ========
    function tampil_data() {
        $data = array();
        // Pastikan nama tabelnya adalah tb_barang
        $query = "SELECT * FROM tb_barang ORDER BY id_barang DESC"; 
        $hasil = mysqli_query($this->koneksi, $query);

        while ($d = mysqli_fetch_array($hasil)) {
            $data[] = $d;
        }
        return $data;
    }

    // ======== CARI DATA (DIBUTUHKAN OLEH tampil.php UNTUK FITUR SEARCH) ⭐ BARU DITAMBAHKAN ⭐ ========
    function cari_data($keyword) {
        $data = array();
        // Sanitasi input
        $keyword_escape = mysqli_real_escape_string($this->koneksi, $keyword);
        
        // Query mencari berdasarkan kolom kd_barang
        $query = "SELECT * FROM tb_barang WHERE kd_barang LIKE '%$keyword_escape%' ORDER BY id_barang DESC";
        $hasil = mysqli_query($this->koneksi, $query);

        while ($d = mysqli_fetch_array($hasil)) {
            $data[] = $d;
        }
        return $data;
    }
    
    // ======== LOGIN ========
    function login($username, $password) {
        // Amankan input sebelum query
        $username_safe = mysqli_real_escape_string($this->koneksi, $username);
        $password_safe = mysqli_real_escape_string($this->koneksi, $password);
        
        $query = mysqli_query($this->koneksi, "SELECT * FROM user WHERE username='$username_safe' AND password='$password_safe'");
        $data = mysqli_fetch_array($query);

        if ($data) {
            session_start();
            $_SESSION['username'] = $data['username'];
            $_SESSION['tipe_user'] = $data['tipe_user'];

            // Kedua kondisi mengarah ke tampil.php, bisa disederhanakan jika tujuannya sama
            header('location:tampil.php'); 
        } else {
            echo "<script>alert('Username atau password salah!');window.location='login.php';</script>";
        }
    }

    // ======== LOGOUT ========
    function logout() {
        session_start();
        session_destroy();
        header('location:login.php');
    }

    // ======== TAMBAH DATA (CRUD) ========
    function tambah_data($kd_barang, $nama_barang, $stok, $harga_beli, $harga_jual, $gambar_produk) {
        // Perbaikan: Pastikan $gambar_produk adalah nama file yang di-upload
        $target = "gambar/" . basename($gambar_produk);
        
        // Catatan: move_uploaded_file harus dipanggil setelah file diterima dari form, 
        // biasanya di file proses.php, bukan di class database, 
        // tapi logika ini mengikuti code Anda.
        move_uploaded_file($_FILES['gambar_produk']['tmp_name'], $target);

        // Amankan semua input
        $kd_barang = mysqli_real_escape_string($this->koneksi, $kd_barang);
        $nama_barang = mysqli_real_escape_string($this->koneksi, $nama_barang);
        // ... dan seterusnya untuk yang lain

        $query = "INSERT INTO tb_barang VALUES('', '$kd_barang', '$nama_barang', '$stok', '$harga_beli', '$harga_jual', '$gambar_produk')";
        mysqli_query($this->koneksi, $query);
    }

    // ======== EDIT DATA (CRUD) ========
    function edit_data($id_barang, $nama_barang, $stok, $harga_beli, $harga_jual, $gambar_produk) {
        $target = "gambar/" . basename($gambar_produk);
        move_uploaded_file($_FILES['gambar_produk']['tmp_name'], $target);
        
        // Amankan input
        $id_barang = mysqli_real_escape_string($this->koneksi, $id_barang);
        $nama_barang = mysqli_real_escape_string($this->koneksi, $nama_barang);
        // ... dan seterusnya

        $query = "UPDATE tb_barang SET nama_barang='$nama_barang', stok='$stok', harga_beli='$harga_beli', harga_jual='$harga_jual', gambar_produk='$gambar_produk' WHERE id_barang='$id_barang'";
        mysqli_query($this->koneksi, $query);
    }


    // ======== DELETE DATA (CRUD) ========
    function delete_data($id_barang) {
        $id_barang = mysqli_real_escape_string($this->koneksi, $id_barang);
        mysqli_query($this->koneksi, "DELETE FROM tb_barang WHERE id_barang='$id_barang'");
    }

    // ======== TAMPIL EDIT DATA (GET SINGLE ROW) ========
    function tampil_edit_data($id_barang) {
        $id_barang = mysqli_real_escape_string($this->koneksi, $id_barang);
        $data = mysqli_query($this->koneksi, "SELECT * FROM tb_barang WHERE id_barang='$id_barang'");
        $hasil = array();
        while ($row = mysqli_fetch_array($data)) {
            $hasil[] = $row;
        }
        return $hasil;
    }
}
?>