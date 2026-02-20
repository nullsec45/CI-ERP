<?php $this->load->view("partials/head.php") ?>

<body id="page-top">
    <div id="wrapper">
        <?php $this->load->view("partials/sidebar.php") ?>

        <div id="content-wrapper" class="d-flex flex-column">
            <div id="content">
                <?php $this->load->view("partials/navbar.php") ?>

                <div class="container-fluid">
                    <div class="d-sm-flex align-items-center justify-content-between mb-4">
                        <h1 class="h3 mb-0 text-gray-800">Edit Barang</h1>
                    </div>

                    <div class="row justify-content-center">
                        <div class="col-lg-12">
                            <div class="card shadow mb-4">
                                <div class="card-header py-3">
                                    <h6 class="m-0 font-weight-bold text-primary">Form Edit Barang</h6>
                                </div>
                                <div class="card-body">
                                    <form action="<?= base_url('Product/update/') . $product->product_id; ?>"
                                        method="POST">
                                        <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>"
                                            value="<?= $this->security->get_csrf_hash(); ?>">

                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="name">Nama Barang</label>
                                                    <input type="text" name="name" id="name"
                                                        class="form-control <?= form_error('name') ? 'is-invalid' : ''; ?>"
                                                        placeholder="Masukkan nama barang..."
                                                        value="<?= set_value('name', $product->name); ?>">
                                                    <?= form_error('name', '<small class="text-danger ml-2">', '</small>'); ?>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="categories_id">Kategori</label>
                                                    <select name="categories_id" id="categories_id"
                                                        class="form-control <?= form_error('categories_id') ? 'is-invalid' : ''; ?>">
                                                        <option value="">-- Pilih Kategori --</option>
                                                        <?php foreach ($categories as $cat): ?>
                                                            <option value="<?= $cat->id; ?>"
                                                                <?= set_select('categories_id', $cat->id, ($product->categories_id == $cat->id)); ?>>
                                                                <?= $cat->name; ?>
                                                            </option>
                                                        <?php endforeach; ?>
                                                    </select>
                                                    <?= form_error('categories_id', '<small class="text-danger ml-2">', '</small>'); ?>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="price">Harga (Rp)</label>
                                                    <input type="number" name="price" id="price"
                                                        class="form-control <?= form_error('price') ? 'is-invalid' : ''; ?>"
                                                        placeholder="Contoh: 150000"
                                                        value="<?= set_value('price', $product->price); ?>">
                                                    <?= form_error('price', '<small class="text-danger ml-2">', '</small>'); ?>
                                                </div>
                                            </div>

                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="buying_date">Tanggal Pembelian</label>
                                                    <div class="input-group">
                                                        <div class="input-group-prepend">
                                                            <span class="input-group-text"><i
                                                                    class="fas fa-calendar"></i></span>
                                                        </div>
                                                        <input type="date" name="buying_date" id="buying_date"
                                                            class="form-control datepicker <?= form_error('buying_date') ? 'is-invalid' : ''; ?>"
                                                            placeholder="YYYY-MM-DD"
                                                            value="<?= set_value('buying_date', date('Y-m-d', strtotime($product->buying_date))); ?>"
                                                            autocomplete="off">
                                                    </div>
                                                    <?= form_error('buying_date', '<small class="text-danger ml-2">', '</small>'); ?>
                                                </div>
                                            </div>
                                        </div>

                                        <hr>
                                        <div class="d-flex justify-content-end">
                                            <a href="<?= base_url('Product'); ?>" class="btn btn-secondary mr-2">
                                                <i class="fas fa-times"></i> Batal
                                            </a>
                                            <button type="submit" class="btn btn-primary px-4">
                                                <i class="fas fa-save"></i> Simpan
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <?php $this->load->view("partials/footer.php") ?>
        </div>
    </div>
</body>
<?php $this->load->view("partials/footer_js.php") ?>

<script>
    $(document).ready(function() {

        <?php if ($this->session->flashdata('error')): ?>
            Swal.fire('Oops!', '<?= $this->session->flashdata('error'); ?>', 'error');
        <?php endif; ?>
    });
</script>