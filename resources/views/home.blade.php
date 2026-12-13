@extends('layouts.app')

@section('content')
    @include('default')

    <div class="container mt-4">
        <div class="row g-4">
            <div class="col-md-7">
                <div class="card">
                    <div class="card-header">Jumlah Karyawan per Posisi</div>
                    <div class="card-body">
                        <canvas id="employeeChart" height="140"></canvas>
                    </div>
                </div>
            </div>

            <div class="col-md-5">
                <div class="card">
                    <div class="card-header">Kelompok Umur Karyawan</div>
                    <div class="card-body">
                        <canvas id="ageChart" height="140"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            if (!window.Chart) return;

            const barCtx = document.getElementById('employeeChart');
            if (barCtx) {
                new window.Chart(barCtx, {
                    type: 'bar',
                    data: {
                        labels: @json($labels),
                        datasets: [{
                            label: 'Jumlah Karyawan per Posisi',
                            data: @json($counts),
                            borderWidth: 1
                        }]
                    },
                    options: {
                        responsive: true,
                        scales: {
                            y: {
                                beginAtZero: true
                            }
                        }
                    }
                });
            }

            const ageCtx = document.getElementById('ageChart');
            if (ageCtx) {
                new window.Chart(ageCtx, {
                    type: 'doughnut',
                    data: {
                        labels: @json($ageLabels),
                        datasets: [{
                            label: 'Jumlah Karyawan',
                            data: @json($ageCounts),
                            borderWidth: 1
                        }]
                    },
                    options: {
                        responsive: true
                    }
                });
            }
        });
    </script>
@endpush
