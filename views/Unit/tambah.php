<div class="container">

<div class="row mt-3">
   <div class="col-md-6">

   <div class="card">
  <div class="card-header">
    Form Tambah Unit
  </div>
  <div class="card-body">
          <form action="" method="post">
    <div class="form-group">
        <label for="unit_number">No Unit</label>
        <input type="text" name="unit_number" class="form-control" id="unit_number">
        <small class="form-text text-danger"><?= form_error('unit_number'); ?></small>
    </div>
    <div class="form-group">
        <label for="floor_number">Lantai</label>
        <input type="text" name="floor_number" class="form-control" id="floor_number">
        <small class="form-text text-danger"><?= form_error('floor_number'); ?></small>
    </div>
    <div class="form-group">
        <label for="bedrooms">Tempat Tidur</label>
        <input type="number" name="bedrooms" class="form-control" id="bedrooms">
        <small class="form-text text-danger"><?= form_error('bedrooms'); ?></small>
    </div>
    <div class="form-group">
        <label for="bathrooms">Kamar Mandi</label>
        <input type="number" name="bathrooms" class="form-control" id="bathrooms">
        <small class="form-text text-danger"><?= form_error('bathrooms'); ?></small>
    </div>
    <div class="form-group">
        <label for="size_sq_m">Ukuran</label>
        <input type="text" name="size_sq_m" class="form-control" id="size_sq_m">
        <small class="form-text text-danger"><?= form_error('size_sq_m'); ?></small>
    </div>
    <div class="form-group">
    <label for="status">Status</label>
    <select class="form-control" id="status" name="status">
        <option value="">-- Pilih Status --</option>
        <option value="Available">Available</option>
        <option value="Occupied">Occupied</option>
        <option value="Maintenance">Maintenance</option>
    </select>
</div>
    <div class="form-group">
    <label for="monthly_rent">Harga Perbulan</label>
    <input type="text" name="monthly_rent" class="form-control" id="monthly_rent">
    <small class="form-text text-danger"><?= form_error('monthly_rent'); ?></small>
</div>
           <button type="submit" class="btn btn-primary float-right">Tambah Unit</button>
    </form>
</div> 
</div>
</div>