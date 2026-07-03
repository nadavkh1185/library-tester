<?php

class db{
    private $koneksi;
    function __construct()
    {
        $this->koneksi= $koneksi=new mysqli("localhost","root","","perpustakaan");
        
    }
    function get_user($nama_user,$password){
        $data=$this->koneksi->query("select * from user where nama_user='$nama_user' and password ='$password'");
        return $data;
    }

    // anggota
    function get_allAng(){
        $data=$this->koneksi->query("select * from anggota");
        return $data;
    }

    function add_ang($id_anggota,$nama,$alamat,$no_hp,$email,$tgl_lahir,$tgl_daftar){
        $this->koneksi->query("insert into anggota(id_anggota,nama,alamat,no_hp,email,tgl_lahir,tgl_daftar) values('$id_anggota','$nama','$alamat','$no_hp','$email','$tgl_lahir','$tgl_daftar')");
        return true;

    }

    function update_ang($id_anggota,$nama,$alamat,$no_hp,$email,$tgl_lahir,$tgl_daftar){
            $this->koneksi->query("UPDATE anggota SET nama = '$nama', alamat = '$alamat' , no_hp = '$no_hp' , email = '$email', tgl_lahir = '$tgl_lahir', tgl_daftar = '$tgl_daftar' WHERE id_anggota='$id_anggota'");
            return true;
    }

    function get_AngbyId($id_anggota){
        $data=$this->koneksi->query("select * from anggota where id_anggota='$id_anggota'");
        return $data;
    }

    function del_ang($id_anggota){
        $this->koneksi->query("delete from anggota where id_anggota='$id_anggota'");
        return true;

    }

    // peminjaman
    function get_allPeminjam(){
        $data=$this->koneksi->query("select * from peminjaman");
        return $data;
    }

    function add_peminjam($id_pinjam,$tgl_pinjam,$lama_pinjam,$nominal_denda,$id_anggota,$id_denda,$id_user){
        $this->koneksi->query("insert into peminjaman(id_pinjam,tgl_pinjam,lama_pinjam,nominal_denda,id_anggota,id_denda,id_user) values('$id_pinjam','$tgl_pinjam','$lama_pinjam','$nominal_denda','$id_anggota','$id_denda','$id_user')");
        return true;

    }

    function update_peminjam($id_pinjam,$tgl_pinjam,$lama_pinjam,$nominal_denda,$id_anggota,$id_denda,$id_user){
            $this->koneksi->query("UPDATE peminjaman SET tgl_pinjam = '$tgl_pinjam', lama_pinjam = '$lama_pinjam' , nominal_denda = '$nominal_denda' , id_anggota = '$id_anggota' , id_denda = '$id_denda' , id_user = '$id_user' WHERE id_pinjam ='$id_pinjam'");
            return true;
    }

    function get_PeminjamById($id_pinjam){
        $data=$this->koneksi->query("select * from peminjaman where id_pinjam='$id_pinjam'");
        return $data;
    }

    function del_peminjam($id_pinjam){
        $this->koneksi->query("delete from peminjaman where id_pinjam='$id_pinjam'");
        return true;

    }

     // Buku
     
     function get_allBuku(){
    $data = $this->koneksi->query("SELECT * FROM buku");
    return $data;
}

function add_buku($id_buku, $judul, $pengarang, $penerbit, $tahun, $isbn, $tgl_input, $jml_halaman, $id_kategori){
    $this->koneksi->query("INSERT INTO buku (id_buku, judul, pengarang, penerbit, tahun, isbn, tgl_input, jml_halaman, id_kategori) VALUES ('$id_buku', '$judul', '$pengarang', '$penerbit', '$tahun', '$isbn', '$tgl_input', '$jml_halaman', '$id_kategori')");
    return true;
}

function update_buku($id_buku, $judul, $pengarang, $penerbit, $tahun, $isbn, $tgl_input, $jml_halaman, $id_kategori){
    $this->koneksi->query("UPDATE buku SET judul = '$judul', pengarang = '$pengarang', penerbit = '$penerbit', tahun = '$tahun', isbn = '$isbn', tgl_input = '$tgl_input', jml_halaman = '$jml_halaman', id_kategori = '$id_kategori' WHERE id_buku = '$id_buku'");
    return true;
}

function get_BukuById($id_buku){
    $data = $this->koneksi->query("SELECT * FROM buku WHERE id_buku='$id_buku'");
    return $data;
}

function del_buku($id_buku){
    $this->koneksi->query("DELETE FROM buku WHERE id_buku='$id_buku'");
    return true;
}

    // user
    function get_allUser(){
        $data=$this->koneksi->query("select * from user");
        return $data;
    }

    function add_user($id_user,$nama_user,$password){
        $this->koneksi->query("INSERT INTO user(id_user, nama_user, password) values('$id_user','$nama_user','$password')");
        return true;

    }

    function update_user($id_user,$nama_user,$password){
            $this->koneksi->query("UPDATE user SET nama_user = '$nama_user', password = '$password' WHERE id_user ='$id_user'");
            return true;
    }

    function get_UserById($id_user){
        $data=$this->koneksi->query("select * from user where id_user='$id_user'");
        return $data;
    }

    function del_user($id_user){
        $this->koneksi->query("delete from user where id_user='$id_user'");
        return true;

    }

    //Denda
    
    
} 

?>


