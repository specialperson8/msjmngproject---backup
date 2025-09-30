@extends('layouts.app', ['class' => 'g-sidenav-show bg-gray-100'])

@section('content')
  @include('layouts.navbars.auth.topnav', ['title' => ''])
  @include('components.search')
  <div class="container-fluid py-4">
    <div class="row">
      <div class="col-xl-4 col-sm-6 mb-xl-0 mb-4">
        <div class="card cursor-pointer" onclick="window.location.href='{{ url('/boards') }}'">
          <div class="card-body p-3">
            <div class="row">
              <div class="col-8">
                <div class="numbers">
                  <p class="text-sm mb-0 text-uppercase font-weight-bold">Total Boards</p>
                  <h5 class="text-lg font-weight-bolder">{{ $total_boards ?? 0 }}</h5>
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
        <div class="card cursor-pointer" onclick="window.location.href='{{ url('/boards') }}'">
          <div class="card-body p-3">
            <div class="row">
              <div class="col-8">
                <div class="numbers">
                  <p class="text-sm mb-0 text-uppercase font-weight-bold">Total Cards</p>
                  <h5 class="text-lg font-weight-bolder">{{ $total_cards ?? 0 }}</h5>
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
        @if($overdue_cards > 0 && isset($most_urgent_card))
        <div class="card cursor-pointer" onclick="window.location.href='{{ url('/boards/show/' . $most_urgent_card->board->id) }}'">
        @else
        <div class="card">
        @endif
          <div class="card-body p-3">
            <div class="row">
              <div class="col-8">
                <div class="numbers">
                  <p class="text-sm mb-0 text-uppercase font-weight-bold">Overdue</p>
                  <h5 class="text-lg font-weight-bolder">{{ $overdue_cards ?? 0 }}</h5>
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
                  @if(isset($all_boards) && $all_boards->count() > 0)
                    {{ $all_boards->first()->title }}
                  @else
                    All Boards
                  @endif
                </button>
                <ul class="dropdown-menu" aria-labelledby="chartFilterDropdown">
                  @if(isset($all_boards))
                    @foreach($all_boards as $board)
                      <li><a class="dropdown-item" href="javascript:void(0)" onclick="filterChart('{{ $board->id }}')">{{ $board->title }}</a></li>
                    @endforeach
                  @endif
                </ul>
              </div>
            </div>
          </div>
          <div class="card-body p-3">
            <div class="chart">
              <canvas id="chart-bars" class="chart-canvas" height="300"></canvas>
            </div>
            <div class="text-center mt-2">
              <small class="text-muted">
                <i class="ni ni-curved-next text-xs"></i> Click chart to view board
              </small>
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
              @if(isset($recent_activities) && $recent_activities->count() > 0)
                @foreach($recent_activities as $activity)
                  <div class="list-group-item border-0 px-0 py-2">
                    <div class="d-flex align-items-center mx-2">
                      <div class="me-3">
                        @switch($activity->action)
                          @case('card_created')
                            <i class="ni ni-single-02 text-success"></i>
                            @break
                          @case('comment_added')
                            <i class="ni ni-chat-round text-info"></i>
                            @break
                          @case('card_moved')
                            <i class="ni ni-delivery-fast text-warning"></i>
                            @break
                          @case('card_updated')
                            <i class="ni ni-single-copy-04 text-primary"></i>
                            @break
                          @default
                            <i class="ni ni-notification-70 text-secondary"></i>
                        @endswitch
                      </div>
                      <div>
                        <h6 class="text-dark text-sm font-weight-bold mb-0">
                          {{ $activity->user ? $activity->user->name : 'Unknown User' }}
                        </h6>
                        <p class="text-secondary text-xs mt-1 mb-0">
                          {{ $activity->description ?? ucfirst(str_replace('_', ' ', $activity->action)) }}
                        </p>
                        <small class="text-muted">{{ $activity->created_at->diffForHumans() }}</small>
                      </div>
                    </div>
                  </div>
                @endforeach
              @else
                <div class="list-group-item border-0 px-0 py-2">
                  <div class="d-flex align-items-center mx-2">
                    <div class="me-3">
                      <i class="ni ni-notification-70 text-muted"></i>
                    </div>
                    <div>
                      <h6 class="text-muted text-sm font-weight-bold mb-0">No recent activity</h6>
                      <p class="text-secondary text-xs mt-1 mb-0">Start using the kanban board to see activities here</p>
                    </div>
                  </div>
                </div>
              @endif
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
                  @if(isset($all_boards))
                    @foreach($all_boards as $board)
                      <li><a class="dropdown-item" href="javascript:void(0)" onclick="filterCards('{{ $board->id }}')">{{ $board->title }}</a></li>
                    @endforeach
                  @endif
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
                @if(isset($user_cards) && $user_cards->count() > 0)
                  @foreach($user_cards as $card)
                    <tr data-board-id="{{ $card->board ? $card->board->id : '' }}" 
                        class="clickable-row cursor-pointer" 
                        onclick="window.location.href='{{ url('/boards/show/' . ($card->board ? $card->board->id : '')) }}{{ $card->board ? '?card=' . $card->id : '' }}'">
                      <td>
                        <div class="d-flex px-2 py-1">
                          <div class="d-flex flex-column justify-content-center">
                            <h6 class="mx-2 mb-0 text-sm">{{ $card->title }}</h6>
                          </div>
                        </div>
                      </td>
                      <td>
                        <p class="text-xs font-weight-bold mb-0">{{ $card->board ? $card->board->title : 'No Board' }}</p>
                      </td>
                      <td class="align-middle text-center text-sm">
                        @if($card->list)
                          @php
                            $listTitleLower = strtolower($card->list->title);
                            $badgeClass = 'bg-gradient-secondary'; // default
                            if(str_contains($listTitleLower, 'progress') || str_contains($listTitleLower, 'doing')) {
                              $badgeClass = 'bg-gradient-warning';
                            } elseif(str_contains($listTitleLower, 'done') || str_contains($listTitleLower, 'complete')) {
                              $badgeClass = 'bg-gradient-success';
                            } elseif(str_contains($listTitleLower, 'todo') || str_contains($listTitleLower, 'to do')) {
                              $badgeClass = 'bg-gradient-info';
                            }
                          @endphp
                          <span class="badge badge-sm {{ $badgeClass }}">{{ $card->list->title }}</span>
                        @else
                          <span class="badge badge-sm bg-gradient-secondary">No List</span>
                        @endif
                      </td>
                      <td class="align-middle text-center">
                        @if($card->due_date)
                          @php
                            $dueDate = \Carbon\Carbon::parse($card->due_date);
                            $isOverdue = $dueDate->isPast();
                            $textClass = $isOverdue ? 'text-danger' : 'text-secondary';
                          @endphp
                          <span class="{{ $textClass }} text-xs font-weight-bold">
                            {{ $dueDate->format('d M Y') }}
                            @if($isOverdue)
                              <i class="fas fa-exclamation-triangle ms-1"></i>
                            @endif
                          </span>
                        @else
                          <span class="text-muted text-xs">No due date</span>
                        @endif
                      </td>
                    </tr>
                  @endforeach
                @else
                  <tr>
                    <td colspan="4" class="text-center py-4">
                      <div class="text-muted">
                        <i class="ni ni-single-copy-04 text-lg"></i>
                        <p class="mt-2">No cards found</p>
                        <small>Start creating cards to see them here</small>
                      </div>
                    </td>
                  </tr>
                @endif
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
    var currentBoardId = null; // Track current board ID

    // Chart data from backend
    const chartData = @json($chart_data ?? []);
    const allBoards = @json($all_boards ?? []);

    // Function to get current board ID
    function getCurrentBoardId() {
      return currentBoardId;
    }

    function createChart(boardId = null) {
      let data, labels, chartValues;

      if (!boardId && allBoards.length > 0) {
        boardId = allBoards[0].id;
      }

      // Set current board ID
      currentBoardId = boardId;

      if (chartData[boardId]) {
        const boardData = chartData[boardId].data;
        labels = Object.keys(boardData);
        chartValues = Object.values(boardData);
      } else {
        labels = ["No Data"];
        chartValues = [0];
      }

      if (myChart) {
        myChart.destroy();
      }

      // Generate colors for each list
      const colors = [
        "#17a2b8", "#ffc107", "#28a745", "#dc3545", "#6f42c1", 
        "#fd7e14", "#20c997", "#6610f2", "#e83e8c", "#6c757d"
      ];

      myChart = new Chart(ctx2, {
        type: "bar",
        data: {
          labels: labels,
          datasets: [{
            label: "Cards",
            tension: 0.4,
            borderWidth: 0,
            borderRadius: 4,
            borderSkipped: false,
            backgroundColor: colors.slice(0, labels.length),
            data: chartValues,
            maxBarThickness: 60
          }],
        },
        options: {
          responsive: true,
          maintainAspectRatio: false,
          plugins: {
            legend: {
              display: false,
            },
            tooltip: {
              callbacks: {
                afterLabel: function(context) {
                  return 'Click to view board';
                }
              }
            }
          },
          interaction: {
            intersect: false,
            mode: 'index',
          },
          onClick: (event, elements) => {
            if (elements.length > 0) {
              // Get the current board ID from the active chart
              const currentBoardId = getCurrentBoardId();
              if (currentBoardId) {
                // Navigate to the board using MSJ Framework routing pattern
                window.location.href = `{{ url('/boards/show') }}/${currentBoardId}`;
              }
            }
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
                suggestedMax: Math.max(...chartValues) + 2,
                stepSize: 1,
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
    function filterChart(boardId) {
      const board = allBoards.find(b => b.id == boardId);
      const boardTitle = board ? board.title : 'Unknown Board';

      document.getElementById('chartFilterDropdown').textContent = boardTitle;
      createChart(boardId);
    }

    // Filter cards function
    function filterCards(boardId) {
      const board = allBoards.find(b => b.id == boardId);
      const boardTitle = board ? board.title : 'All Boards';

      document.getElementById('cardsFilterDropdown').textContent = boardTitle;

      // Show/hide table rows based on board filter
      const tableRows = document.querySelectorAll('tbody tr[data-board-id]');
      
      tableRows.forEach(row => {
        const rowBoardId = row.getAttribute('data-board-id');
        
        if (boardId === 'all' || rowBoardId === boardId.toString()) {
          row.style.display = '';
        } else {
          row.style.display = 'none';
        }
      });

      console.log('Filtering cards by board:', boardId);
    }

    // Initialize chart on page load
    document.addEventListener('DOMContentLoaded', function() {
      createChart();
    });
  </script>

  <style>
    .cursor-pointer {
      cursor: pointer;
      transition: all 0.3s ease;
    }
    
    .cursor-pointer:hover {
      transform: translateY(-2px);
      box-shadow: 0 4px 25px 0 rgba(0, 0, 0, 0.1);
    }

    #chart-bars {
      cursor: pointer;
    }

    #chart-bars:hover {
      opacity: 0.8;
      transition: opacity 0.3s ease;
    }

    .card-link {
      transition: all 0.3s ease;
    }

    .card-link:hover {
      color: #17a2b8 !important;
      text-decoration: underline !important;
      transform: translateX(2px);
    }

    .clickable-row {
      transition: all 0.3s ease;
    }

    .clickable-row:hover {
      background-color: rgba(23, 162, 184, 0.1) !important;
      transform: translateX(2px);
    }

    .clickable-row:hover td {
      color: #17a2b8;
    }
  </style>
@endpush
