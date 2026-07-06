<!DOCTYPE html>
<html>

<head>

<meta charset="utf-8">

<style>

body{

font-family: DejaVu Sans;

font-size:13px;

}

table{

width:100%;

border-collapse:collapse;

margin-top:20px;

}

td{

padding:8px;

border:1px solid #ddd;

}

h2{

text-align:center;

}

</style>

</head>

<body>

<h2>

BIO RX CLINIC

</h2>

<p align="center">

Bukti Booking Pasien

</p>

<table>

<tr>

<td width="35%">Nama Pasien</td>

<td>{{ $booking->patient_name }}</td>

</tr>

<tr>

<td>Dokter</td>

<td>{{ $booking->doctor->name }}</td>

</tr>

<tr>

<td>Spesialis</td>

<td>{{ $booking->doctor->specialization }}</td>

</tr>

<tr>

<td>Tanggal</td>

<td>

{{ $booking->booking_date->format('d M Y') }}

</td>

</tr>

<tr>

<td>Jam</td>

<td>{{ $booking->booking_time }}</td>

</tr>

<tr>

<td>No HP</td>

<td>{{ $booking->phone }}</td>

</tr>

<tr>

<td>Email</td>

<td>{{ $booking->email }}</td>

</tr>

<tr>

<td>Keluhan</td>

<td>{{ $booking->complaint }}</td>

</tr>

<tr>

<td>Status</td>

<td>{{ ucfirst($booking->status) }}</td>

</tr>

</table>

<br>

<p>

Harap datang 15 menit sebelum jadwal pemeriksaan.

</p>

</body>

</html>