<!DOCTYPE html>
<html>
<head>
    <title>Borang Permohonan Kerja</title>

    <link rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>

<body>

<div class="container mt-5">

    <!-- BUTANG SESSION, COOKIES DAN MYSQL -->

    <div class="text-end mb-3">

        <a href="index.php?jenis=session"
           class="btn btn-success">
            Session
        </a>

        <a href="index.php?jenis=cookies"
           class="btn btn-success">
            Cookies
        </a>

        <a href="index.php?jenis=mysql"
           class="btn btn-success">
            MySQL
        </a>

    </div>

    <h2 class="mb-4">Borang Permohonan Kerja</h2>

    <!-- SUCCESS MESSAGE -->

    <?php if ($success != '') { ?>

        <div class="alert alert-success">
            <?php echo papar($success); ?>
        </div>

    <?php } ?>

    <!-- BORANG PERMOHONAN KERJA -->

    <form action="proses.php" method="POST" novalidate>

        <!-- NAMA -->

        <div class="mb-3">

            <label class="form-label">
                Nama <span class="text-danger">*</span>
            </label>

            <input type="text"
                   name="nama"
                   class="form-control"
                   value="<?php echo papar($nama); ?>">

            <small class="text-danger">
                <?php echo papar($error['nama'] ?? ''); ?>
            </small>

        </div>

        <!-- NO TELEFON -->

        <div class="mb-3">

            <label class="form-label">
                No Telefon <span class="text-danger">*</span>
            </label>

            <input type="text"
                   name="telefon"
                   class="form-control"
                   value="<?php echo papar($telefon); ?>">

            <small class="text-danger">
                <?php echo papar($error['telefon'] ?? ''); ?>
            </small>

        </div>

        <!-- EMAIL -->

        <div class="mb-3">

            <label class="form-label">
                Email <span class="text-danger">*</span>
            </label>

            <input type="email"
                   name="email"
                   class="form-control"
                   value="<?php echo papar($email); ?>">

            <small class="text-danger">
                <?php echo papar($error['email'] ?? ''); ?>
            </small>

        </div>

        <!-- JAWATAN -->

        <div class="mb-3">

            <label class="form-label">
                Jawatan Yang Dimohon
                <span class="text-danger">*</span>
            </label>

            <input type="text"
                   name="jawatan"
                   class="form-control"
                   value="<?php echo papar($jawatan); ?>">

            <small class="text-danger">
                <?php echo papar($error['jawatan'] ?? ''); ?>
            </small>

        </div>

        <!-- KELAYAKAN AKADEMIK -->

        <div class="mb-3">

            <label class="form-label">
                Kelayakan Akademik
                <span class="text-danger">*</span>
            </label>

            <select name="kelayakan"
                    class="form-select">

                <option value="">Pilih</option>

                <option value="SPM"
                <?php if ($kelayakan == "SPM") echo "selected"; ?>>
                    SPM
                </option>

                <option value="Diploma"
                <?php if ($kelayakan == "Diploma") echo "selected"; ?>>
                    Diploma
                </option>

                <option value="Ijazah"
                <?php if ($kelayakan == "Ijazah") echo "selected"; ?>>
                    Ijazah
                </option>

            </select>

            <small class="text-danger">
                <?php echo papar($error['kelayakan'] ?? ''); ?>
            </small>

        </div>

        <!-- BUTTON HANTAR PERMOHONAN -->

        <button type="submit"
                class="btn btn-primary w-100">
            Hantar Permohonan
        </button>

    </form>

</div>

</body>
</html>