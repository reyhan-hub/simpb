<!DOCTYPE html>
<html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta http-equive="X-UA-Compatible" content="ie=edge">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <style>
            table.static {
                position: relative;
                border: 1px solid #543535;
            }
        </style>
        <title> CETAK LAPORAN </title>
    </head>
    <body>
        <div class="form-grup">
            <p align="center"><b>LAPORAN PENGADAAN BARANG</b></p>
            <table class="static" align="center" rules="all" border="1px" style="widht:95%;">
            <tr>
                <th>Tanggal Pengadaan</th>
                <th>Nama Vendor</th>
                <th>Nama Barang</th>
                <th>Deskripsi</th>
                <th>Harga</th>
            </tr>
            @foreach ($procurements as $procurement)
                <tr>
                    <td>{{ $procurement->procurement_date }}</td>
                    <td>{{ $procurement->vendor->name }}</td>
                    <td>{{ $procurement->item->name }}</td>
                    <td>{{ $procurement->item->description }}</td>
                    <td>Rp {{ number_format($procurement->item->price, 0, ',', '.') }}</td>
                </tr>
            @endforeach
            </table>
        </div>
        <script type="text/javascript">
            window.print();
        </script>
    </body>
</html>