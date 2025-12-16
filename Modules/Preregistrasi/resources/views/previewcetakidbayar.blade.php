<!DOCTYPE html>
<html>
<head>
    <title>Formulir Pembelian ID Bayar dan PIN </title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css" integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous">
</head>
<body>

    <?php
       $path_logo = "assets/logo/logo-header-pendaftaran.png";
       $type = pathinfo($path_logo, PATHINFO_EXTENSION);
       $data_logo = file_get_contents($path_logo);
    ?>
    
<table border="0" cellspacing="0" style="width: 100%;font-size: 12px">
        <tr>
            <td>
                <img style="width:auto;height:120px"
                        src="data:image/<?= $type ?>;base64,<?= base64_encode($data_logo) ?>">
            </td>                               
        </tr>
 </table>
    
 <table border="0" cellspacing="2" ellpadding="2" style="width: 100%;font-size: 11px;padding:4px;">
    <tr>
        <td style="width: 35%;text-align:left;vertical-align:top;font-size: 18px;padding: 4px">Nama Jalur Penerimaan</td>
        <td style="width: 1%;text-align:left;vertical-align:top;font-size: 18px;padding: 4px">:</td>
        <td style="width: 38%;text-align:left;vertical-align:top;font-size: 18px;padding: 4px">	{{$data['nama_jalur_penerimaan']}}</td>
    </tr>
    <tr>
        <td style="width: 35%;text-align:left;vertical-align:top;font-size: 18px;padding: 4px">Periode Pendaftaran</td>
        <td style="width: 1%;text-align:left;vertical-align:top;font-size: 18px;padding: 4px">:</td>
        <td style="width: 38%;text-align:left;vertical-align:top;font-size: 18px;padding: 4px">{{$data['periode']}}</td>
    </tr>
    <tr>
        <td style="width: 35%;text-align:left;vertical-align:top;font-size: 18px;padding: 4px">Pilihan Prodi Pertama</td>
        <td style="width: 1%;text-align:left;vertical-align:top;font-size: 18px;padding: 4px">:</td>
        <td style="width: 38%;text-align:left;vertical-align:top;font-size: 18px;padding: 4px">{{$data['nama_pil1']}}</td>
    </tr>
    <tr>
        <td style="width: 35%;text-align:left;vertical-align:top;font-size: 18px;padding: 4px">Pilihan Prodi Kedua</td>
        <td style="width: 1%;text-align:left;vertical-align:top;font-size: 18px;padding: 4px">:</td>
        <td style="width: 38%;text-align:left;vertical-align:top;font-size: 18px;padding: 4px">
        @if(!empty($data['nama_pil2']))
            {{$data['nama_pil2']}}
        @else
            -
        @endif
        </td>
    </tr>
    <tr>
        <td style="width: 35%;text-align:left;vertical-align:top;font-size: 18px;padding: 4px">Nomor Induk Kependudukan(NIK)</td>
        <td style="width: 1%;text-align:left;vertical-align:top;font-size: 18px;padding: 4px">:</td>
        <td style="width: 38%;text-align:left;vertical-align:top;font-size: 18px;padding: 4px">{{$data['nik']}}</td>
    </tr>
    <tr>
        <td style="width: 35%;text-align:left;vertical-align:top;font-size: 18px;padding: 4px">Nama Peserta</td>
        <td style="width: 1%;text-align:left;vertical-align:top;font-size: 18px;padding: 4px">:</td>
        <td style="width: 38%;text-align:left;vertical-align:top;font-size: 18px;padding: 4px">{{$data['nama_siswa']}}</td>
    </tr>
    @if($data['periode_daftar']->id_jalur_penerimaan=="9")
     <tr>
        <td style="width: 35%;text-align:left;vertical-align:top;font-size: 18px;padding: 4px">Nomor Induk Siswa Nasional (NISN)</td>
        <td style="width: 1%;text-align:left;vertical-align:top;font-size: 18px;padding: 4px">:</td>
        <td style="width: 38%;text-align:left;vertical-align:top;font-size: 18px;padding: 4px">{{$data['nisn']}}</td>
    </tr>
    @endif
    <tr>
        <td style="width: 35%;text-align:left;vertical-align:top;font-size: 18px;padding: 4px">Alamat Siswa</td>
        <td style="width: 1%;text-align:left;vertical-align:top;font-size: 18px;padding: 4px">:</td>
        <td style="width: 38%;text-align:left;vertical-align:top;font-size: 18px;padding: 4px">{{$data['alamat_siswa']}}</td>
    </tr>
     <tr>
        <td style="width: 35%;text-align:left;vertical-align:top;font-size: 18px;padding: 4px">Tanggal Lahir</td>
        <td style="width: 1%;text-align:left;vertical-align:top;font-size: 18px;padding: 4px">:</td>
        <td style="width: 38%;text-align:left;vertical-align:top;font-size: 18px;padding: 4px">{{$data['tanggal_lahir']}}</td>
    </tr>
     <tr>
        <td style="width: 35%;text-align:left;vertical-align:top;font-size: 18px;padding: 4px">Jenis Kelamin</td>
        <td style="width: 1%;text-align:left;vertical-align:top;font-size: 18px;padding: 4px">:</td>
        <td style="width: 38%;text-align:left;vertical-align:top;font-size: 18px;padding: 4px">{{$data['jenis_kelamin']}}</td>
    </tr>
     <tr>
        <td style="width: 35%;text-align:left;vertical-align:top;font-size: 18px;padding: 4px">Jumlah Pembayaran</td>
        <td style="width: 1%;text-align:left;vertical-align:top;font-size: 18px;padding: 4px">:</td>
        <td style="width: 38%;text-align:left;vertical-align:top;font-size: 18px;padding: 4px">{{$data['jumlah_bayar']}}</td>
    </tr>
    <tr>
        <td style="width: 35%;text-align:left;vertical-align:top;font-size: 18px;padding: 4px">ID Bayar</td>
        <td style="width: 1%;text-align:left;vertical-align:top;font-size: 18px;padding: 4px">:</td>
        <td style="width: 38%;text-align:left;vertical-align:top;font-size: 18px;padding: 4px">{{$data['id_bayar']}}</td>
    </tr>
    <tr>
        <td style="width: 35%;text-align:left;vertical-align:top;font-size: 18px;padding: 4px">PIN</td>
        <td style="width: 1%;text-align:left;vertical-align:top;font-size: 18px;padding: 4px">:</td>
        <td style="width: 38%;text-align:left;vertical-align:top;font-size: 18px;padding: 4px">{{$data['pin']}}</td>
    </tr>
     <tr>
        <td style="width: 100%;text-align:left;vertical-align:top;font-size: 12px" colspan="3">
            <img src="data:image/png;base64,{{ $data['qr'] }}">
        </td>
    </tr>
    <tr>
        <td style="width: 100%;text-align:left;vertical-align:top;font-size: 12px" colspan="3">
          <i>Mohon ID Bayar dan PIN disimpan dengan baik. ID Bayar dan PIN digunakan untuk 
              proses pembayaran di bank</i>
        </td>
    </tr>
    <tr>
        <td style="width: 100%;text-align:left;vertical-align:top;font-size: 12px" colspan="3">
          <i>Tanggal Pengisian: {{$data['tanggal_pengisian']}}</i>
        </td>
    </tr>
 </table>
  
</body>
</html