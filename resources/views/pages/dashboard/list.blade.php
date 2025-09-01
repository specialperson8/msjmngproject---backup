@extends('layouts.app', ['class' => 'g-sidenav-show bg-gray-100'])

@section('content')
  @include('layouts.navbars.auth.topnav', ['title' => ''])
  @include('components.search')
  <div class="container-fluid py-4">
    <div class="row">
      <div class="col-xl-4 col-sm-6 mb-xl-0 mb-4">
        <div class="card">
          <div class="card-body p-3">
            <div class="row">
              <div class="col-8">
                <div class="numbers">
                  <p class="text-sm mb-0 text-uppercase font-weight-bold">Total Boards</p>
                  <h5 class="text-lg font-weight-bolder">5</h5>
                </div>
              </div>
              <div class="col-4 text-end">
                <div class="icon icon-shape bg-primary shadow-primary text-center rounded-circle">
                  <i class="ni ni-tv-2 text-lg opacity-10 text-white" aria-hidden="true"></i>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="col-xl-4 col-sm-6 mb-xl-0 mb-4">
        <div class="card">
          <div class="card-body p-3">
            <div class="row">
              <div class="col-8">
                <div class="numbers">
                  <p class="text-sm mb-0 text-uppercase font-weight-bold">Total Cards</p>
                  <h5 class="text-lg font-weight-bolder">20</h5>
                </div>
              </div>
              <div class="col-4 text-end">
                <div class="icon icon-shape bg-success shadow-success text-center rounded-circle">
                  <i class="ni ni-single-copy-04 text-lg opacity-10 text-white" aria-hidden="true"></i>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="col-xl-4 col-sm-6 mb-xl-0 mb-4">
        <div class="card">
          <div class="card-body p-3">
            <div class="row">
              <div class="col-8">
                <div class="numbers">
                  <p class="text-sm mb-0 text-uppercase font-weight-bold">Overdue</p>
                  <h5 class="text-lg font-weight-bolder">2</h5>
                </div>
              </div>
              <div class="col-4 text-end">
                <div class="icon icon-shape text-center rounded-circle" style="background-color: #ffc107">
                  <i class="ni ni-time-alarm text-lg opacity-10 text-white" aria-hidden="true"></i>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="row mt-4">
      <div class="col-lg-7 mb-lg-0 mb-4">
        <div class="card z-index-2 h-100">
          <div class="card-header pb-0 pt-3 bg-transparent">
            <div class="d-flex justify-content-between align-items-center">
              <h6 class="text-capitalize mb-0">Total Cards by List</h6>
              <div class="dropdown">
                <button class="btn btn-sm btn-outline-primary dropdown-toggle mb-0" type="button" id="chartFilterDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                  2025 - Purchasing
                </button>
                <ul class="dropdown-menu" aria-labelledby="chartFilterDropdown">
                  <li><a class="dropdown-item" href="javascript:void(0)" onclick="filterChart('2025-purchasing')">2025 - Purchasing</a></li>
                  <li><a class="dropdown-item" href="javascript:void(0)" onclick="filterChart('2025-production')">2025 - Production</a></li>
                  <li><a class="dropdown-item" href="javascript:void(0)" onclick="filterChart('2024-operations')">2024 - Operations</a></li>
                </ul>
              </div>
            </div>
          </div>
          <div class="card-body p-3">
            <div class="chart">
              <canvas id="chart-bars" class="chart-canvas" height="300"></canvas>
            </div>
          </div>
        </div>
      </div>
      <div class="col-lg-5">
        <div class="card h-100">
          <div class="card-header pb-0 p-3 mt-1">
            <div class="d-flex justify-content-between">
              <h6 class="mx-2">Recent Activity</h6>
            </div>
          </div>
          <div class="card-body p-3">
            <div class="list-group list-group-flush">
              <div class="list-group-item border-0 px-0 py-2">
                <div class="d-flex align-items-center mx-2">
                  <div class="me-3">
                    <i class="ni ni-single-02 text-success"></i>
                  </div>
                  <div>
                    <h6 class="text-dark text-sm font-weight-bold mb-0">Juan Kody Leondro</h6>
                    <p class="text-secondary text-xs mt-1 mb-0">Added card to TO DO</p>
                  </div>
                </div>
              </div>
              <div class="list-group-item border-0 px-0 py-2">
                <div class="d-flex align-items-center mx-2">
                  <div class="me-3">
                    <i class="ni ni-chat-round text-info"></i>
                  </div>
                  <div>
                    <h6 class="text-dark text-sm font-weight-bold mb-0">Juan Kody Leondro</h6>
                    <p class="text-secondary text-xs mt-1 mb-0">Add new comment on "produksi bahan bahan sebanyak 20.000 pcs perhari"</p>
                  </div>
                </div>
              </div>
              <div class="list-group-item border-0 px-0 py-2">
                <div class="d-flex align-items-center mx-2">
                  <div class="me-3">
                    <i class="ni ni-single-02 text-success"></i>
                  </div>
                  <div>
                    <h6 class="text-dark text-sm font-weight-bold mb-0">Karvin Michael Ciputra</h6>
                    <p class="text-secondary text-xs mt-1 mb-0">Added card to TO DO</p>
                  </div>
                </div>
              </div>
              <div class="list-group-item border-0 px-0 py-2">
                <div class="d-flex align-items-center mx-2">
                  <div class="me-3">
                    <i class="ni ni-chat-round text-info"></i>
                  </div>
                  <div>
                    <h6 class="text-dark text-sm font-weight-bold mb-0">Karvin Michael Ciputra</h6>
                    <p class="text-secondary text-xs mt-1 mb-0">Add new comment on "produksi bahan bahan sebanyak 20.000 pcs perhari"</p>
                  </div>
                </div>
              </div>
              <div class="list-group-item border-0 px-0 py-2">
                <div class="d-flex align-items-center mx-2">
                  <div class="me-3">
                    <i class="ni ni-single-02 text-success"></i>
                  </div>
                  <div>
                    <h6 class="text-dark text-sm font-weight-bold mb-0">Chris Fernando</h6>
                    <p class="text-secondary text-xs mt-1 mb-0">Added card to TO DO</p>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="row mt-4">
      <div class="col-12">
        <div class="card">
          <div class="card-header pb-0 p-3 mt-1 mb-3">
            <div class="d-flex justify-content-between align-items-center">
              <h6 class="mx-2">My Cards</h6>
              <div class="dropdown">
                <button class="btn btn-sm btn-outline-primary dropdown-toggle mb-0" type="button" id="cardsFilterDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                  All Boards
                </button>
                <ul class="dropdown-menu" aria-labelledby="cardsFilterDropdown">
                  <li><a class="dropdown-item" href="javascript:void(0)" onclick="filterCards('all')">All Boards</a></li>
                  <li><a class="dropdown-item" href="javascript:void(0)" onclick="filterCards('2025-purchasing')">2025 - Purchasing</a></li>
                  <li><a class="dropdown-item" href="javascript:void(0)" onclick="filterCards('2025-production')">2025 - Production</a></li>
                  <li><a class="dropdown-item" href="javascript:void(0)" onclick="filterCards('2024-operations')">2024 - Operations</a></li>
                </ul>
              </div>
            </div>
          </div>
          <div class="table-responsive">
            <table class="table align-items-center mb-2">
              <thead>
                <tr>
                  <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Name</th>
                  <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Board</th>
                  <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">List</th>
                  <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Due Date</th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <td>
                    <div class="d-flex px-2 py-1">
                      <div class="d-flex flex-column justify-content-center">
                        <h6 class="mx-2 mb-0 text-sm">Produksi bahan bahan sebanyak 20.000 pcs perhari</h6>
                      </div>
                    </div>
                  </td>
                  <td>
                    <p class="text-xs font-weight-bold mb-0">2025 - Purchasing</p>
                  </td>
                  <td class="align-middle text-center text-sm">
                    <span class="badge badge-sm bg-gradient-secondary">To-do</span>
                  </td>
                  <td class="align-middle text-center">
                    <span class="text-secondary text-xs font-weight-bold">06 July 2025</span>
                  </td>
                </tr>
                <tr>
                  <td>
                    <div class="d-flex px-2 py-1">
                      <div class="d-flex flex-column justify-content-center">
                        <h6 class="mx-2 mb-0 text-sm">Produksi bahan bahan sebanyak 20.000 pcs perhari</h6>
                      </div>
                    </div>
                  </td>
                  <td>
                    <p class="text-xs font-weight-bold mb-0">2025 - Purchasing</p>
                  </td>
                  <td class="align-middle text-center text-sm">
                    <span class="badge badge-sm bg-gradient-secondary">Progress</span>
                  </td>
                  <td class="align-middle text-center">
                    <span class="text-secondary text-xs font-weight-bold">06 July 2025</span>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>
@endsection

@push('js')
  <script src="./assets/js/plugins/chartjs.min.js"></script>
  <script>
    var ctx2 = document.getElementById("chart-bars").getContext("2d");
    var myChart;

    // Chart data for different boards
    const chartData = {
      '2025-purchasing': {
        labels: ["To-do", "Progress", "Done"],
        data: [2, 6, 1]
      },
      '2025-production': {
        labels: ["To-do", "Progress", "Done"],
        data: [1, 3, 3]
      },
      '2024-operations': {
        labels: ["To-do", "Progress", "Done"],
        data: [0, 0, 4]
      }
    };

    function createChart(dataKey = '2025-purchasing') {
      const data = chartData[dataKey];
      
      if (myChart) {
        myChart.destroy();
      }

      myChart = new Chart(ctx2, {
        type: "bar",
        data: {
          labels: data.labels,
          datasets: [{
            label: "Cards",
            tension: 0.4,
            borderWidth: 0,
            borderRadius: 4,
            borderSkipped: false,
            backgroundColor: ["#17a2b8", "#ffc107", "#28a745"],
            data: data.data,
            maxBarThickness: 60
          }],
        },
        options: {
          responsive: true,
          maintainAspectRatio: false,
          plugins: {
            legend: {
              display: false,
            }
          },
          interaction: {
            intersect: false,
            mode: 'index',
          },
          scales: {
            y: {
              grid: {
                drawBorder: false,
                display: true,
                drawOnChartArea: true,
                drawTicks: false,
                borderDash: [5, 5]
              },
              ticks: {
                suggestedMin: 0,
                suggestedMax: 20,
                stepSize: 5,
                beginAtZero: true,
                padding: 15,
                font: {
                  size: 14,
                  family: "Open Sans",
                  style: 'normal',
                  lineHeight: 2
                },
                color: "#7b809a"
              },
            },
            x: {
              grid: {
                drawBorder: false,
                display: false,
                drawOnChartArea: false,
                drawTicks: false,
              },
              ticks: {
                display: true,
                color: '#7b809a',
                padding: 20,
                font: {
                  size: 14,
                  family: "Open Sans",
                  style: 'normal',
                  lineHeight: 2
                },
              }
            },
          },
        },
      });
    }

    // Filter chart function
    function filterChart(boardKey) {
      const boardNames = {
        'all': 'All Boards',
        '2025-purchasing': '2025 - Purchasing',
        '2025-production': '2025 - Production',
        '2024-operations': '2024 - Operations'
      };
      
      document.getElementById('chartFilterDropdown').textContent = boardNames[boardKey];
      createChart(boardKey);
    }

    // Filter cards function
    function filterCards(boardKey) {
      const boardNames = {
        'all': 'All Boards',
        '2025-purchasing': '2025 - Purchasing',
        '2025-production': '2025 - Production',
        '2024-operations': '2024 - Operations'
      };
      
      document.getElementById('cardsFilterDropdown').textContent = boardNames[boardKey];
      
      // Here you can add logic to filter the table rows
      // For now, we'll just update the dropdown text
      console.log('Filtering cards by:', boardKey);
    }

    // Initialize chart
    createChart('2025-purchasing');
  </script>
@endpush
