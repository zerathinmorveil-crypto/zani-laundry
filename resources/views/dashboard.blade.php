@extends('adminlte::page')

@section('title', 'Dashboard')

@section('content_header')
    <h1>SELAMAT DATANG DI ZANILAUNDRY</h1>
    <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Laravel</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-primary mb-4">
    <div class="container-fluid">
        <a class="navbar-brand" href="#">Selamat mencuci</a>
    </div>
</nav>

<div class="container">
    <div class="row mb-4">
        <!-- Card Info -->
        <div class="col-md-4">
            <div class="card text-white bg-success mb-3">
                <div class="card-body">
                    <h5 class="card-title">Total Penjualan</h5>
                    <p class="card-text">{{ array_sum($sales) }}</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-white bg-warning mb-3">
                <div class="card-body">
                    <h5 class="card-title">Bulan Tertinggi</h5>
                    <p class="card-text">{{ $labels[array_search(max($sales), $sales)] }}</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-white bg-danger mb-3">
                <div class="card-body">
                    <h5 class="card-title">Bulan Terendah</h5>
                    <p class="card-text">{{ $labels[array_search(min($sales), $sales)] }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Grafik Curva -->
    <div class="card mb-4">
        <div class="card-body">
            <h5 class="card-title">Grafik Penjualan Bulanan</h5>
            <canvas id="curvaChart"></canvas>
        </div>
    </div>
</div>

<script>
    const ctx = document.getElementById('curvaChart').getContext('2d');
    const curvaChart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: @json($labels),
            datasets: [{
                label: 'Penjualan',
                data: @json($sales),
                borderColor: 'rgba(54, 162, 235, 1)',
                backgroundColor: 'rgba(54, 162, 235, 0.2)',
                tension: 0.4, // membuat garis melengkung
                fill: true,
                pointBackgroundColor: 'white',
                pointBorderColor: 'rgba(54, 162, 235, 1)',
                pointHoverRadius: 7
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { position: 'top' },
                title: { display: true, text: 'Grafik Curva Penjualan Bulanan' }
            },
            scales: {
                y: { beginAtZero: true }
            }
        }
    });
</script>

</body>
</html>
@stop