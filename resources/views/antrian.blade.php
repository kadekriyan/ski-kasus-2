<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Form Pesanan Foto & Lukis</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/css/bootstrap-datepicker.min.css">
    <style>
        body {
            background-color: #f5f5f5;
            padding-top: 50px;
        }

        .panel-heading {
            font-weight: bold;
            background-color: #e0e0e0 !important;
            color: #333 !important;
        }

        .btn-success-custom {
            background-color: #4CAF50;
            color: white;
            font-weight: bold;
            padding: 10px 30px;
            border-radius: 20px;
        }
    </style>
</head>

<body>

    <div class="container">
        <div class="row">
            <div class="col-md-6 col-md-offset-3">
                <div class="panel panel-default">
                    <div class="panel-heading">Form Pesanan Foto & Lukis</div>
                    <div class="panel-body">
                        <form id="formAntrian">
                            @csrf
                            <div class="form-group">
                                <select name="kd_stand" class="form-control" required>
                                    <option value="">Pilih Stand</option>
                                    <option value="FT">Foto (FT)</option>
                                    <option value="LK">Lukis (LK)</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <input type="text" name="nama" class="form-control" placeholder="Nama Pemesan" required>
                            </div>
                            <div class="form-group">
                                <input type="email" name="email" class="form-control" placeholder="Email" required>
                            </div>
                            <div class="form-group">
                                <input type="text" name="tanggal_pesan" class="form-control datepicker"
                                    placeholder="-- Pilih Tanggal --" readonly required>
                            </div>
                            <div class="text-center">
                                <button type="submit" class="btn btn-success-custom">Buat Pesanan</button>
                            </div>
                        </form>
                    </div>
                </div>
                <div id="resultArea" style="display:none;" class="alert alert-success text-center">
                    <h4>Pesanan Berhasil!</h4>
                    <p>Nomor Antrian Anda: <strong id="noAntri"></strong></p>
                    <a href="#" id="btnDownload" class="btn btn-primary" target="_blank">Download PDF</a>
                </div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>
    <script
        src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/js/bootstrap-datepicker.min.js"></script>

    <script>
        $(document).ready(function () {
            $('.datepicker').datepicker({
                format: 'yyyy-mm-dd',
                autoclose: true,
                todayHighlight: true
            });

            $('#formAntrian').on('submit', function (e) {
                e.preventDefault();

                $.ajax({
                    url: '/api/pesan-antrian',
                    type: 'POST',
                    data: $(this).serialize(),
                    success: function (response) {
                        $('#noAntri').text(response.nomor_antri);
                        $('#btnDownload').attr('href', '/download-antrian/' + response.id_pesanan);
                        $('#resultArea').fadeIn();
                        $('#formAntrian')[0].reset();
                        alert(response.message);
                    },
                    error: function (xhr) {
                        alert(xhr.responseJSON.error || 'Terjadi kesalahan sistem.');
                    }
                });
            });
        });
    </script>

</body>

</html>