<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-5">
            <div class="card o-hidden border-0 shadow-lg my-5">
                <div class="card-body p-4">
                    <div class="text-center">
                        <h1 class="h4 text-gray-900 mb-4"><?= $title; ?></h1>
                    </div>

                    <form method="post" action="<?= base_url('auth/register'); ?>">
                        <div class="form-group">
                            <input type="text" class="form-control" name="full_name" placeholder="Nama Lengkap"
                                   value="<?= set_value('full_name'); ?>">
                            <?= form_error('Nama Lengkap', '<small class="text-danger pl-3">', '</small>'); ?>
                        </div>

                        <div class="form-group">
                            <input type="email" class="form-control" name="email" placeholder="Email"
                                   value="<?= set_value('email'); ?>">
                            <?= form_error('email', '<small class="text-danger pl-3">', '</small>'); ?>
                        </div>
                        <div class="form-group">
                            <input type="no telepon" class="form-control" name="phone_number" placeholder="no telepon"
                                   value="<?= set_value('phone_number'); ?>">
                            <?= form_error('no telepon', '<small class="text-danger pl-3">', '</small>'); ?>
                        </div>

                        <div class="form-group">
                            <input type="password" class="form-control" name="password" placeholder="Password">
                            <?= form_error('password', '<small class="text-danger pl-3">', '</small>'); ?>
                        </div>

                        <div class="form-group">
                            <input type="password" class="form-control" name="password2" placeholder="Ulangi Password">
                            <?= form_error('password2', '<small class="text-danger pl-3">', '</small>'); ?>
                        </div>

                        <button type="submit" class="btn btn-primary btn-block">
                            Daftar
                        </button>
                    </form>

                    <hr>
                    <div class="text-center">
                        <a class="small" href="<?= base_url('auth'); ?>">Sudah punya akun? Login!</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
