<?php
include "../db.php";
$db = new db;

switch ($_GET['action'])
{

    case 'save':
        $id_buku = $_POST['id_buku'];
        $judul = $_POST['judul'];
        $pengarang = $_POST['pengarang'];
        $penerbit = $_POST['penerbit'];
        $tahun = $_POST['tahun'];
        $isbn = $_POST['isbn'];
        $tgl_input = $_POST['tgl_input'];
        $jml_halaman = $_POST['jml_halaman'];
        $id_kategori = $_POST['id_kategori'];

        $query = $db->add_buku($id_buku, $judul, $pengarang, $penerbit, $tahun, $isbn, $tgl_input, $jml_halaman, $id_kategori);
        if ($query)
        {
            echo "Simpan Data Berhasil";
        }
        else
        {
            echo "Simpan Data Gagal :";
        }
    break;

    case 'edit':
        $id_buku = $_POST['id_buku'];
        $judul = $_POST['judul'];
        $pengarang = $_POST['pengarang'];
        $penerbit = $_POST['penerbit'];
        $tahun = $_POST['tahun'];
        $isbn = $_POST['isbn'];
        $tgl_input = $_POST['tgl_input'];
        $jml_halaman = $_POST['jml_halaman'];
        $id_kategori = $_POST['id_kategori'];
      
        $query = $db->update_buku($id_buku, $judul, $pengarang, $penerbit, $tahun, $isbn, $tgl_input, $jml_halaman, $id_kategori);
       
        if ($query)
        {
            echo "Edit Data Berhasil";
        }
        else
        {
            echo "Edit Data Gagal :";
        }
    break;

    case 'delete':
        $id_buku = $_POST['id_buku'];
        $query = $db->del_buku($id_buku);
        if ($query)
        {
            echo "Hapus Data Berhasil";
        }
        else
        {
            echo "Hapus Data Gagal :";
        }
    break;
}
?>