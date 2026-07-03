<div class="container-fluid">

    <!-- Page Heading -->
    <h1 class="h3 mb-2 text-gray-800">Edit Buku</h1>
    <p class="mb-4">DataTables is a third party plugin that is used to generate the demo table below.
        For more information about DataTables, please visit the <a target="_blank"
            href="https://datatables.net">official DataTables documentation</a>.</p>

    <!-- DataTales Example -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Form Buku</h6>
        </div>
        
        <div class="card-body">
        
            <div class="table-responsive">

            <?php
            include "../db.php";
            $id_buku = $_GET['id_buku'];
            $db = new db;

            $buku = $db->get_BukuById($id_buku);
            $result = $buku->fetch_array();
            ?>
            <form method="POST" id="formEditBuku">
                <div class="form-group">
                    <label for="exampleInputEmail1">ID Buku</label>
                    <input type="number" class="form-control" name="id_buku" value="<?php echo $result['id_buku']; ?>" readonly>   
                </div>
                <div class="form-group">
                    <label for="exampleInputEmail1">Judul</label>
                    <input type="text" class="form-control" name="judul" value="<?php echo $result['judul']; ?>">
                </div>
                <div class="form-group">
                    <label for="exampleInputEmail1">Pengarang</label>
                    <input type="text" class="form-control" name="pengarang" value="<?php echo $result['pengarang']; ?>">
                </div>
                <div class="form-group">
                    <label for="exampleInputEmail1">Penerbit</label>
                    <input type="text" class="form-control" name="penerbit" value="<?php echo $result['penerbit']; ?>">
                </div>
                <div class="form-group">
                    <label for="exampleInputEmail1">Tahun</label>
                    <input type="text" class="form-control" name="tahun" value="<?php echo $result['tahun']; ?>">
                </div>
                <div class="form-group">
                    <label for="exampleInputEmail1">ISBN</label>
                    <input type="text" class="form-control" name="isbn" value="<?php echo $result['isbn']; ?>">
                </div>
                <div class="form-group">
                    <label for="exampleInputEmail1">Tanggal Input</label>
                    <input type="text" class="form-control" name="tgl_input" value="<?php echo $result['tgl_input']; ?>">
                </div>
                <div class="form-group">
                    <label for="exampleInputEmail1">Jumlah Halaman</label>
                    <input type="number" class="form-control" name="jml_halaman" value="<?php echo $result['jml_halaman']; ?>">
                </div>
                <div class="form-group">
                    <label for="exampleInputEmail1">Kategori</label>
                    <input type="text" class="form-control" name="id_kategori" value="<?php echo $result['id_kategori']; ?>">
                </div>
               
                <button type="submit" class="btn btn-primary">Simpan</button>
            </form>
                
            </div>
        </div>
    </div>

</div>

<!-- Page level plugins -->
<script src="asset/vendor/datatables/jquery.dataTables.min.js"></script>
<script src="asset/vendor/datatables/dataTables.bootstrap4.min.js"></script>

<!-- Page level custom scripts -->
<script src="asset/js/demo/datatables-demo.js"></script>