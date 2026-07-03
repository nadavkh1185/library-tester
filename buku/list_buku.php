<div class="container-fluid">

    <!-- Page Heading -->
    <h1 class="h3 mb-2 text-gray-800">Buku</h1>
    

    <!-- DataTales Example -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Data Buku</h6>
        </div>
        
        <div class="card-body">
            <button class="btn btn-info btn-user" id="addBuku" style="margin-bottom: 30px;">Tambah</button>
            <div class="table-responsive">
                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>ID Buku</th>
                            <th>Judul</th>
                            <th>Pengarang</th>
                            <th>Penerbit</th>
                            <th>Tahun</th>
                            <th>ISBN</th>
                            <th>Tanggal Input</th>
                            <th>Jumlah Halaman</th>
                            <th>Kategori</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>

                    <?php
                    include "../db.php";
                    $db = new db;
                    $buku = $db->get_allBuku();
                    $no = 1;
                    
                    while ($result = $buku->fetch_array()) {
                    ?>
                        <tr>
                            <td><?php echo $no++; ?></td>
                            <td><?php echo $result['id_buku']; ?></td>
                            <td><?php echo $result['judul']; ?></td>
                            <td><?php echo $result['pengarang']; ?></td>
                            <td><?php echo $result['penerbit']; ?></td>
                            <td><?php echo $result['tahun']; ?></td>
                            <td><?php echo $result['isbn']; ?></td>
                            <td><?php echo $result['tgl_input']; ?></td>
                            <td><?php echo $result['jml_halaman']; ?></td>
                            <td><?php echo $result['id_kategori']; ?></td>
                            <td>
                                <button class="btn btn-success btn-user" id="editBuku" value="<?php echo $result['id_buku']; ?>">Edit</button>
                                <button class="btn btn-danger btn-user" id="deleteBuku" value="<?php echo $result['id_buku']; ?>">Delete</button>
                            </td>
                        </tr>
                    <?php
                    }
                    ?>
                                        
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>

<!-- Page level plugins -->
<script src="asset/vendor/datatables/jquery.dataTables.min.js"></script>
<script src="asset/vendor/datatables/dataTables.bootstrap4.min.js"></script>

<!-- Page level custom scripts -->
<script src="asset/js/demo/datatables-demo.js"></script>
<script>
    $(document).ready(function(){  

        $("#addBuku").click(function(){
            $.ajax({
                url: 'buku/add_buku.php',
                type: 'get',
                success: function(data) {
                    $('#contentData').html(data);
                }
            });
        });  

    });
</script>