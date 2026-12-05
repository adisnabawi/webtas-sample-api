<style>
    table,
    th,
    td {
        border: 1px solid black;
        border-collapse: collapse;
    }
</style>
<div>
    <img src="{{ public_path('logo.png') }}" style="height:50px; float:right;">
    <h4 style="margin:0px">WEBTAS - Rekod Kehadiran</h4>
</div>
<div style="clear:both; margin-top:-30px;">
    <p style="font-size: 12px">
        <b> Nama: </b>{{ $name }} <br>
        <b>Tarikh Cetak:</b> {{ date('Y-m-d H:i:s') }}
    </p>
</div>
<div style="padding-top: 20px ">
    <table>
        <thead>
            <tr>
                <td style="font-weight: bold;">Masa Masuk</td>
                <td style="font-weight: bold;">Masa Keluar</td>
                <td style="font-weight: bold;">Lokasi Masuk</td>
                <td style="font-weight: bold;">Lokasi Keluar</td>
            </tr>
        </thead>
        <tbody>
            @foreach ($history as $record)
                <tr>
                    <td>{{ $record->time_in }}</td>
                    <td>{{ $record->time_out }}</td>
                    <td>
                        {{ 'Latitude: ' . $record->latitude_in . ', ' . 'Longitude: ' . $record->longitude_in }}
                    </td>
                    <td>
                        {{ 'Latitude: ' . $record->latitude_out . ', ' . 'Longitude: ' . $record->longitude_out }}
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
