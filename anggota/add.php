<div class="container-fluid">

                    <!-- Page Heading -->
                    <h1 class="h3 mb-2 text-gray-800">Tambah Anggota</h1>
                    <p class="mb-4">DataTables is a third party plugin that is used to generate the demo table below.
                        For more information about DataTables, please visit the <a target="_blank"
                            href="https://datatables.net">official DataTables documentation</a>.</p>

                    <!-- DataTales Example -->
                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-success">Form Anggota</h6>
                        </div>
                        
                        <div class="card-body">
                       
                            <div class="table-responsive">
                            <form method="POST" id="formAng">
                            <div class="form-group">
                                    <label for="exampleInputEmail1">ID Anggota</label>
                                    <input type="number" class="form-control" name="id_anggota">
                                   
                                </div>
                                <div class="form-group">
                                    <label for="exampleInputEmail1">Nama</label>
                                    <input type="text" class="form-control" name="nama">
                                   
                                </div>
                                <div class="form-group">
                                    <label for="exampleInputEmail1">Alamat</label>
                                    <input type="text" class="form-control" name="alamat">
                                   
                                </div>
                                <div class="form-group">
                                    <label for="exampleInputEmail1">No. Handphone</label>
                                    <input type="number" class="form-control" name="no_hp">
                                   
                                </div>
                                <div class="form-group">
                                    <label for="exampleInputEmail1">Email</label>
                                    <input type="text" class="form-control" name="email">
                                   
                                </div>
                                <div class="form-group">
                                    <label for="exampleInputEmail1">Tanggal Lahir</label>
                                    <input type="text" class="form-control" name="tgl_lahir">
                                   
                                </div>
                                <div class="form-group">
                                    <label for="exampleInputEmail1">Tanggal Daftar</label>
                                    <input type="text" class="form-control" name="tgl_daftar">
                                   
                                </div>
                               
                                <button type="submit" class="btn btn-success" id="simpanAng">Simpan</button>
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
    

   