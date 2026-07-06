<!DOCTYPE html>
<html>

<head>

<meta charset="utf-8">

<title>Laporan Booking Dokter</title>

<style>

body{

    font-family: DejaVu Sans;

    font-size:12px;

    color:#333;

}

.header{

    text-align:center;

    margin-bottom:20px;

}

.header h1{

    margin:0;

    font-size:24px;

    color:#1565C0;

}

.header h3{

    margin:4px 0;

    font-weight:normal;

}

.info{

    margin-bottom:15px;

}

.info table{

    width:100%;

    border:none;

}

.info td{

    border:none;

    padding:2px;

}

table{

    width:100%;

    border-collapse:collapse;

    margin-top:10px;

}

th{

    background:#1565C0;

    color:white;

    border:1px solid #999;

    padding:8px;

    font-size:12px;

}

td{

    border:1px solid #999;

    padding:7px;

    font-size:11px;

}

.summary{

    margin-top:20px;

}

.summary table{

    width:45%;

    border-collapse:collapse;

}

.summary td{

    border:1px solid #999;

    padding:6px;

}

.footer{

    margin-top:25px;

    font-size:11px;

}

.text-center{

    text-align:center;

}

</style>

</head>

<body>

<div class="header">

<h1>BIO RX CLINIC</h1>

<h3>LAPORAN BOOKING DOKTER</h3>

@if($bookings->count())

<p>

<b>Dokter :</b>

{{ $bookings->first()->doctor->name }}

</p>

@endif

</div>

<div class="info">

<table>

<tr>

<td width="130"><b>Periode</b></td>

<td>: {{ $month }}/{{ $year }}</td>

</tr>

<tr>

<td><b>Tanggal Cetak</b></td>

<td>: {{ now()->format('d-m-Y H:i') }}</td>

</tr>

</table>

</div>

<table>

<thead>

<tr>

<th width="40">No</th>

<th>Pasien</th>

<th width="100">Tanggal</th>

<th width="70">Jam</th>

<th>Status</th>

</tr>

</thead>

<tbody>

@forelse($bookings as $booking)

<tr>

<td class="text-center">

{{ $loop->iteration }}

</td>

<td>

{{ $booking->patient_name }}

</td>

<td class="text-center">

{{ $booking->booking_date->format('d/m/Y') }}

</td>

<td class="text-center">

{{ substr($booking->booking_time,0,5) }}

</td>

<td class="text-center">

{{ ucfirst($booking->status) }}

</td>

</tr>

@empty

<tr>

<td colspan="5" class="text-center">

Tidak ada data booking pada periode ini.

</td>

</tr>

@endforelse

</tbody>

</table>

<div class="summary">

<table>

<tr>

<td><b>Total Booking</b></td>

<td>{{ $bookings->count() }}</td>

</tr>

<tr>

<td><b>Pending</b></td>

<td>{{ $bookings->where('status','pending')->count() }}</td>

</tr>

<tr>

<td><b>Confirmed</b></td>

<td>{{ $bookings->where('status','confirmed')->count() }}</td>

</tr>

<tr>

<td><b>Completed</b></td>

<td>{{ $bookings->where('status','completed')->count() }}</td>

</tr>

<tr>

<td><b>Cancelled</b></td>

<td>{{ $bookings->where('status','cancelled')->count() }}</td>

</tr>

</table>

</div>

<div class="footer">

<br><br>

Dicetak otomatis oleh Sistem Informasi Bio RX Clinic

</div>

</body>

</html>