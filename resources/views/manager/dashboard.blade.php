@extends('layouts.adminlte')

@section('title', 'Manager Dashboard')

@section('content')
<div class="row">
    <div class="col-lg-3 col-6">
        <!-- small box -->
        <div class="small-box bg-info">
            <div class="inner">
                <h3>45</h3>
                <p>Team Members</p>
            </div>
            <div class="icon">
                <i class="fas fa-users"></i>
            </div>
            <a href="#" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
        </div>
    </div>
    <!-- ./col -->
    <div class="col-lg-3 col-6">
        <!-- small box -->
        <div class="small-box bg-success">
            <div class="inner">
                <h3>12</h3>
                <p>Payroll Processed</p>
            </div>
            <div class="icon">
                <i class="fas fa-chart-line"></i>
            </div>
            <a href="#" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
        </div>
    </div>
    <!-- ./col -->
    <div class="col-lg-3 col-6">
        <!-- small box -->
        <div class="small-box bg-warning">
            <div class="inner">
                <h3>8</h3>
                <p>Pending Approvals</p>
            </div>
            <div class="icon">
                <i class="fas fa-clock"></i>
            </div>
            <a href="#" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
        </div>
    </div>
    <!-- ./col -->
    <div class="col-lg-3 col-6">
        <!-- small box -->
        <div class="small-box bg-danger">
            <div class="inner">
                <h3>24</h3>
                <p>Reports Generated</p>
            </div>
            <div class="icon">
                <i class="fas fa-file-alt"></i>
            </div>
            <a href="#" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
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
                    <i class="fas fa-chart-pie mr-1"></i>
                    Team Performance
                </h3>
            </div><!-- /.card-header -->
            <div class="card-body">
                <div class="tab-content p-0">
                    <!-- Morris chart - Sales -->
                    <div class="chart tab-pane active" id="performance-chart" style="position: relative; height: 300px;">
                        <canvas id="performance-chart-canvas" height="300" style="height: 300px;"></canvas>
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
                        <span class="text">Monthly report submitted</span>
                        <small class="badge badge-success"><i class="far fa-clock"></i> 1 day ago</small>
                    </li>
                    <li>
                        <span class="text">Team member Jane Smith approved</span>
                        <small class="badge badge-warning"><i class="far fa-clock"></i> 3 days ago</small>
                    </li>
                    <li>
                        <span class="text">Budget allocation updated</span>
                        <small class="badge badge-info"><i class="far fa-clock"></i> 1 week ago</small>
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
        var performanceChartCanvas = $('#performance-chart-canvas').get(0).getContext('2d');
        var performanceChartData = {
            labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
            datasets: [{
                label: 'Team Performance',
                backgroundColor: 'rgba(40,167,69,0.9)',
                borderColor: 'rgba(40,167,69,0.8)',
                pointRadius: false,
                pointColor: '#28a745',
                pointStrokeColor: 'rgba(40,167,69,1)',
                pointHighlightFill: '#fff',
                pointHighlightStroke: 'rgba(40,167,69,1)',
                data: [65, 59, 80, 81, 56, 55, 40, 60, 70, 75, 80, 85]
            }]
        };
        
        var performanceChartOptions = {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                yAxes: [{
                    ticks: {
                        beginAtZero: true
                    }
                }]
            }
        };
        
        new Chart(performanceChartCanvas, {
            type: 'line',
            data: performanceChartData,
            options: performanceChartOptions
        });
    });
</script>
@endsection