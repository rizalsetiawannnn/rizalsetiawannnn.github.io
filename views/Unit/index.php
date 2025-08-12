<div class="container">

    <?php if($this->session->flashdata('flash')) : ?>
    <div class="row mt-3">
       <div class="col-md-6">
        <div class="alert alert-success alert-dismissible fade show" role="alert">
          Data unit <strong>berhasil</strong> <?= $this->session->flashdata('flash'); ?>.
          <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
       </div>
       </div>
    </div>
    <?php endif; ?>

    <!-- Form tambah unit baru -->
    <div class="row mt-3">
      <div class="col-md-6">
        <h4>Tambah Unit Baru (AJAX Submit)</h4>
        <form id="unitForm">
          <div class="form-group">
            <label for="unit_number">Nomor Unit</label>
            <input type="text" class="form-control" id="unit_number" name="unit_number" required>
          </div>
          <div class="form-group">
            <label for="status">Status</label>
            <select class="form-control" id="status" name="status" required>
              <option value="available">Available</option>
              <option value="maintenance">Maintenance</option>
              <option value="occupied">Occupied</option>
            </select>
          </div>
          <button type="submit" class="btn btn-primary">Simpan Unit</button>
        </form>

        <div id="message"></div>
      </div>
    </div>

    <div class="row mt-3">
      <div class="col-md-6">
        <a href="<?= base_url(); ?>unit/tambah" class="btn btn-primary">Tambah Unit (Halaman Baru)</a>
      </div>
    </div>

    <!-- Form pencarian -->
    <div class="row mt-3">
      <div class="col-md-6">
        <form action="" method="post">
          <div class="input-group">
            <input type="text" class="form-control" placeholder="Cari data unit.." name="keyword">
            <div class="input-group-append">
              <button class="btn btn-primary" type="submit">Cari</button>
            </div>
          </div>
        </form>
      </div>
    </div>

    <?php if(empty($unit)) : ?>
      <div class="alert alert-danger" role="alert">
          Data unit tidak ditemukan.
      </div>
    <?php endif; ?>

    <!-- Daftar Unit Berdasarkan Status -->

    <div class="row mt-3">
      <div class="col-md-6">
        <h3>Daftar Unit Tersedia</h3>
        <ul class="list-group">
          <?php foreach($unit as $u) : ?>
            <?php if(strtolower($u['status']) === 'available') : ?>
              <li class="list-group-item">
                <?= $u['unit_number']; ?> - <?= $u['status']; ?>
                <a href="<?= base_url() ?>unit/hapus/<?= $u['unit_id']; ?>" class="badge badge-danger float-right" onclick="return confirm('Yakin?');">hapus</a>
                <a href="<?= base_url() ?>unit/ubah/<?= $u['unit_id']; ?>" class="badge badge-success float-right">ubah</a>
                <a href="<?= base_url() ?>unit/detail/<?= $u['unit_id']; ?>" class="badge badge-primary float-right">detail</a>
              </li>
            <?php endif; ?>
          <?php endforeach; ?>
        </ul>
      </div>
    </div>

    <div class="row mt-3">
      <div class="col-md-6">
        <h3>Daftar Unit Pemeliharaan</h3>
        <ul class="list-group">
          <?php foreach($unit as $u) : ?>
            <?php if(strtolower($u['status']) === 'maintenance') : ?>
              <li class="list-group-item">
                <?= $u['unit_number']; ?> - <?= $u['status']; ?>
                <a href="<?= base_url() ?>unit/hapus/<?= $u['unit_id']; ?>" class="badge badge-danger float-right" onclick="return confirm('Yakin?');">hapus</a>
                <a href="<?= base_url() ?>unit/ubah/<?= $u['unit_id']; ?>" class="badge badge-success float-right">ubah</a>
                <a href="<?= base_url() ?>unit/detail/<?= $u['unit_id']; ?>" class="badge badge-primary float-right">detail</a>
              </li>
            <?php endif; ?>
          <?php endforeach; ?>
        </ul>
      </div>
    </div>

    <div class="row mt-3">
      <div class="col-md-6">
        <h3>Daftar Unit Sibuk</h3>
        <ul class="list-group">
          <?php foreach($unit as $u) : ?>
            <?php if(strtolower($u['status']) === 'occupied') : ?>
              <li class="list-group-item">
                <?= $u['unit_number']; ?> - <?= $u['status']; ?>
                <a href="<?= base_url() ?>unit/hapus/<?= $u['unit_id']; ?>" class="badge badge-danger float-right" onclick="return confirm('Yakin?');">hapus</a>
                <a href="<?= base_url() ?>unit/ubah/<?= $u['unit_id']; ?>" class="badge badge-success float-right">ubah</a>
                <a href="<?= base_url() ?>unit/detail/<?= $u['unit_id']; ?>" class="badge badge-primary float-right">detail</a>
              </li>
            <?php endif; ?>
          <?php endforeach; ?>
        </ul>
      </div>
    </div>

</div>

<!-- jQuery CDN -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
  $('#unitForm').submit(function(e) {
    e.preventDefault();

    $.ajax({
      url: '<?= base_url("unit/save") ?>',
      type: 'POST',
      data: $(this).serialize(),
      dataType: 'json',
      success: function(response) {
        if(response.status === 'success') {
          $('#message').html('<div class="alert alert-success">' + response.message + '</div>');
          $('#unitForm')[0].reset();
          // Reload halaman supaya daftar unit update
          location.reload();
        } else {
          $('#message').html('<div class="alert alert-danger">' + response.message + '</div>');
        }
      },
      error: function() {
        $('#message').html('<div class="alert alert-danger">Terjadi kesalahan server.</div>');
      }
    });
  });
</script>
