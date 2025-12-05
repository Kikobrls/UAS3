@extends('layouts.adminlte')

@section('title', 'Employee Dashboard')

@section('content')
<div class="row">
    <div class="col-lg-3 col-6">
        <!-- small box -->
        <div class="small-box bg-info">
            <div class="inner">
                <h3>Rp {{ number_format(7000000, 0, ',', '.') }}</h3>
                <p>Current Salary</p>
            </div>
            <div class="icon">
                <i class="fas fa-money-bill-wave"></i>
            </div>
            <a href="#" class="small-box-footer">View Details <i class="fas fa-arrow-circle-right"></i></a>
        </div>
    </div>
    <!-- ./col -->
    <div class="col-lg-3 col-6">
        <!-- small box -->
        <div class="small-box bg-success">
            <div class="inner">
                <h3>Dec</h3>
                <p>Last Payroll</p>
            </div>
            <div class="icon">
                <i class="fas fa-calendar-check"></i>
            </div>
            <a href="#" class="small-box-footer">View Payslip <i class="fas fa-arrow-circle-right"></i></a>
        </div>
    </div>
    <!-- ./col -->
    <div class="col-lg-3 col-6">
        <!-- small box -->
        <div class="small-box bg-warning">
            <div class="inner">
                <h3>5</h3>
                <p>Leave Days</p>
            </div>
            <div class="icon">
                <i class="fas fa-calendar-minus"></i>
            </div>
            <a href="#" class="small-box-footer">Apply Leave <i class="fas fa-arrow-circle-right"></i></a>
        </div>
    </div>
    <!-- ./col -->
    <div class="col-lg-3 col-6">
        <!-- small box -->
        <div class="small-box bg-danger">
            <div class="inner">
                <h3>3</h3>
                <p>Pending Requests</p>
            </div>
            <div class="icon">
                <i class="fas fa-clock"></i>
            </div>
            <a href="#" class="small-box-footer">View Requests <i class="fas fa-arrow-circle-right"></i></a>
        </div>
    </div>
    <!-- ./col -->
</div>
<!-- /.row -->

<!-- Main row -->
<div class="row">
    <!-- Left col -->
    <section class="col-lg-7 connectedSortable">
        <!-- Custom tabs (Charts with tabs)-->
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-chart-line mr-1"></i>
                    Salary History
                </h3>
            </div><!-- /.card-header -->
            <div class="card-body">
                <div class="tab-content p-0">
                    <!-- Morris chart - Sales -->
                    <div class="chart tab-pane active" id="salary-chart" style="position: relative; height: 300px;">
                        <canvas id="salary-chart-canvas" height="300" style="height: 300px;"></canvas>
                    </div>
                </div>
            </div><!-- /.card-body -->
        </div>
        <!-- /.card -->
    </section>
    <!-- /.Left col -->
    
    <!-- Right col -->
    <section class="col-lg-5 connectedSortable">
        <!-- Recent Activity -->
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-history mr-1"></i>
                    Recent Activity
                </h3>
            </div>
            <!-- /.card-header -->
            <div class="card-body">
                <ul class="todo-list" data-widget="todo-list">
                    <li>
                        <span class="text">December payroll processed</span>
                        <small class="badge badge-success"><i class="far fa-clock"></i> 2 days ago</small>
                    </li>
                    <li>
                        <span class="text">Leave request submitted</span>
                        <small class="badge badge-warning"><i class="far fa-clock"></i> 1 week ago</small>
                    </li>
                    <li>
                        <span class="text">Profile updated</span>
                        <small class="badge badge-info"><i class="far fa-clock"></i> 2 weeks ago</small>
                    </li>
                </ul>
            </div>
            <!-- /.card-body -->
        </div>
        <!-- /.card -->
    </section>
    <!-- right col -->
</div>
<!-- /.row -->
@endsection

@section('scripts')
<script>
    // Sample chart data
    $(function () {
        var salaryChartCanvas = $('#salary-chart-canvas').get(0).getContext('2d');
        var salaryChartData = {
            labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
            datasets: [{
                label: 'Monthly Salary',
                backgroundColor: 'rgba(0,123,255,0.9)',
                borderColor: 'rgba(0,123,255,0.8)',
                pointRadius: false,
                pointColor: '#007bff',
                pointStrokeColor: 'rgba(0,123,255,1)',
                pointHighlightFill: '#fff',
                pointHighlightStroke: 'rgba(0,123,255,1)',
                data: [7000000, 7000000, 7000000, 7000000, 7000000, 7000000, 7000000, 7000000, 7000000, 7000000, 7000000, 7000000]
            }]
        };
        
        var salaryChartOptions = {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                yAxes: [{
                    ticks: {
                        beginAtZero: true,
                        callback: function(value, index, values) {
                            return 'Rp ' + value.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
                        }
                    }
                }]
            },
            tooltips: {
                callbacks: {
                    label: function(tooltipItem, data) {
                        var value = tooltipItem.yLabel;
                        return 'Rp ' + value.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
                    }
                }
            }
        };
        
        new Chart(salaryChartCanvas, {
            type: 'line',
            data: salaryChartData,
            options: salaryChartOptions
        });
    });
</script>
@endsection