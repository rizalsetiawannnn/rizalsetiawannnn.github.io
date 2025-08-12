<div class="container">
    <div class="row mt-3">
        <div class="col-md-6">
            <div class="card">
  <div class="card-header">
    Detail Data Unit
  </div>
  <div class="card-body">
    <h5 class="card-title">No ID: <?= $unit['unit_id']; ?> </h5>
    <h6 class="card-subtitle mb-2 text-muted">No Unit: <?= $unit['unit_number']; ?></h6>
    <p class="card-text">Lantai:<?= $unit['floor_number']; ?></p>
    <p class="card-text">Tempat Tidur: <?= $unit['bedrooms']; ?></p>
    <p class="card-text">Kamar mandi: <?= $unit['bathrooms']; ?></p>
    <p class="card-text">Ukuran: <?= $unit['size_sq_m']; ?></p>
    <p class="card-text">Status : <?= $unit['status']; ?></p>
    <p class="card-text">Harga : <?= $unit['monthly_rent']; ?></p>
    <a href="<?= base_url(); ?>unit" class="btn btn-primary">Kembali</a>
  </div>
</div>
        </div>
    </div>
</div>