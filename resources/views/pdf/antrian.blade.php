<div style="text-align: center; border: 2px dashed #000; padding: 20px; width: 300px; margin: auto;">
    <h3>Nomor Antrian</h3>
    <h1 style="font-size: 40px;">{{ $data->nomor_antri }}</h1>
    <hr>
    <p>Nama: {{ $data->nama }}</p>
    <p>Stand: {{ $data->kd_stand == 'FT' ? 'Foto' : 'Lukis' }}</p>
    <p>Tanggal: {{ $data->tanggal_pesan }}</p>
</div>