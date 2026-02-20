<?php $this->load->view("partials/head.php") ?>

<body id="page-top">

    <div id="wrapper">

        <!-- Sidebar -->
        <?php $this->load->view("partials/sidebar.php") ?>
        <!-- End of Sidebar -->

        <!-- Content Wrapper -->
        <div id="content-wrapper" class="d-flex flex-column">

            <!-- Main Content -->
            <div id="content">

                <!-- Topbar -->
                <?php $this->load->view("partials/navbar.php") ?>
                <!-- End of Topbar -->

                <!-- Begin Page Content -->
                <div class="container-fluid">

                    <!-- Page Heading -->
                    <h1 class="h3 mb-2 text-gray-800">Daftar Barang</h1>


                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary">DataTables Example</h6>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                                    <thead>
                                        <tr>
                                            <th>Name</th>
                                            <th>Category</th>
                                            <th>Price</th>
                                            <th class="text-center">Action</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        <?php foreach ($products as $p) : ?>
                                        <tr>
                                            <td><?= $p->name; ?> </td>
                                            <td><?= $p->category_name; ?></td>
                                            <td><?= $p->price; ?></td>
                                            <td class="text-center">
                                                <a href="<?= base_url('Product/edit/' . $p->product_id); ?>"
                                                    class="btn btn-sm btn-warning">
                                                    <i class="fas fa-edit"></i> Edit
                                                </a>
                                                <a href="#" class="btn btn-sm btn-danger btn-delete"
                                                    data-id="<?= $p->product_id;  ?>">
                                                    <i class=" fas fa-trash"></i> Delete
                                                </a>
                                            </td>
                                        </tr>
                                        <?php endforeach; ?>


                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                </div>
                <!-- /.container-fluid -->

            </div>
            <!-- End of Main Content -->

            <!-- Footer -->
            <?php $this->load->view("partials/footer.php") ?>
            <!-- End of Footer -->

        </div>
        <!-- End of Content Wrapper -->

    </div>

</body>

<?php $this->load->view("partials/footer_js.php") ?>

<!-- Page level plugins -->
<script src="<?= base_url("public/assets/vendor/datatables/jquery.dataTables.min.js");  ?>"></script>
<script src="<?= base_url("public/assets/vendor/datatables/dataTables.bootstrap4.min.js"); ?>"></script>

<!-- Page level custom scripts -->
<script src="<?= base_url("public/assets/js/demo/datatables-demo.js"); ?>"></script>

<script>
$(document).ready(function() {
    let table = $('#dataTable').DataTable();

    $('#dataTable').on('click', '.btn-delete', function(e) {
        e.preventDefault();

        const href = " <?= base_url("Product/delete/") ?>";
        const url = href + $(this).data("id");
        const row = $(this).closest('tr');

        Swal.fire({
            title: 'Apakah anda yakin?',
            text: "Data akan dihapus secara permanen tanpa reload halaman!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#e74a3b',
            cancelButtonColor: '#858796',
            confirmButtonText: 'Ya, Hapus!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url,
                    type: 'POST',
                    dataType: 'json',
                    success: function(response) {
                        if (response.status === 'success') {
                            Swal.fire({
                                icon: 'success',
                                title: 'Terhapus!',
                                text: response.message,
                                timer: 1500,
                                showConfirmButton: false
                            });

                            table.row(row).remove().draw();
                        } else {
                            Swal.fire('Gagal!', response.message, 'error');
                        }
                    },
                    error: function() {
                        Swal.fire('Error!', 'Terjadi kesalahan pada server.',
                            'error');
                    }
                });
            }
        });
    });
});
</script>