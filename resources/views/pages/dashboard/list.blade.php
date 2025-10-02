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
                <div class="icon icon-shape bg-gradient-primary shadow-primary text-center rounded-circle">
                  <i class="fas fa-columns text-lg opacity-10 text-white" aria-hidden="true"></i>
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
                <div class="icon icon-shape bg-gradient-success shadow-success text-center rounded-circle">
                  <i class="fas fa-sticky-note text-lg opacity-10 text-white" aria-hidden="true"></i>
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
                <div class="icon icon-shape text-center rounded-circle" style="background: linear-gradient(87deg, #ffc107 0, #ffab00 100%); box-shadow: 0 4px 25px 0 rgba(255, 193, 7, 0.4);">
                  <i class="fas fa-exclamation-triangle text-lg opacity-10 text-white" aria-hidden="true"></i>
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
              <h6 class="text-capitalize mb-0">
                <i class="fas fa-chart-bar text-primary me-2"></i>
                Total Cards by List
              </h6>
              <div class="dropdown">
                <button class="btn btn-sm btn-outline-primary dropdown-toggle mb-0" type="button" id="chartFilterDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                  <i class="fas fa-filter me-1"></i>
                  @if(isset($all_boards) && $all_boards->count() > 0)
                    {{ $all_boards->first()->title }}
                  @else
                    All Boards
                  @endif
                </button>
                <ul class="dropdown-menu" aria-labelledby="chartFilterDropdown">
                  @if(isset($all_boards))
                    @foreach($all_boards as $board)
                      <li><a class="dropdown-item" href="javascript:void(0)" onclick="filterChart('{{ $board->id }}')">
                        <i class="fas fa-columns me-2"></i>{{ $board->title }}
                      </a></li>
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
            <div class="d-flex justify-content-between align-items-center">
              <h6 class="mx-2 mb-0">
                <i class="fas fa-history text-primary me-2"></i>
                Recent Activity
              </h6>
            </div>
          </div>
          <div class="card-body p-3">
            <div class="list-group list-group-flush">
              @if(isset($recent_activities) && $recent_activities->count() > 0)
                @foreach($recent_activities as $activity)
                  <div class="list-group-item border-0 px-0 py-3 activity-item" 
                       data-bs-toggle="tooltip" 
                       data-bs-placement="left" 
                       title="Click to view details">
                    <div class="d-flex align-items-center mx-2">
                      <div class="me-3">
                        @switch($activity->action)
                          @case('card_created')
                            <div class="icon-wrapper bg-gradient-success">
                              <i class="fas fa-plus text-white"></i>
                            </div>
                            @break
                          @case('comment_added')
                            <div class="icon-wrapper bg-gradient-info">
                              <i class="fas fa-comment text-white"></i>
                            </div>
                            @break
                          @case('card_moved')
                            <div class="icon-wrapper bg-gradient-warning">
                              <i class="fas fa-arrows-alt text-white"></i>
                            </div>
                            @break
                          @case('card_updated')
                            <div class="icon-wrapper bg-gradient-primary">
                              <i class="fas fa-edit text-white"></i>
                            </div>
                            @break
                          @case('list_created')
                            <div class="icon-wrapper bg-gradient-success">
                              <i class="fas fa-list text-white"></i>
                            </div>
                            @break
                          @case('list_updated')
                            <div class="icon-wrapper bg-gradient-info">
                              <i class="fas fa-list-ul text-white"></i>
                            </div>
                            @break
                          @case('list_deleted')
                            <div class="icon-wrapper bg-gradient-danger">
                              <i class="fas fa-trash text-white"></i>
                            </div>
                            @break
                          @case('board_created')
                            <div class="icon-wrapper bg-gradient-success">
                              <i class="fas fa-columns text-white"></i>
                            </div>
                            @break
                          @case('board_updated')
                            <div class="icon-wrapper bg-gradient-info">
                              <i class="fas fa-tasks text-white"></i>
                            </div>
                            @break
                          @case('attachment_added')
                            <div class="icon-wrapper bg-gradient-warning">
                              <i class="fas fa-paperclip text-white"></i>
                            </div>
                            @break
                          @default
                            <div class="icon-wrapper bg-gradient-secondary">
                              <i class="fas fa-bell text-white"></i>
                            </div>
                        @endswitch
                      </div>
                      <div class="flex-grow-1">
                        <div class="d-flex justify-content-between align-items-start">
                          <div>
                            <h6 class="text-dark text-sm font-weight-bold mb-1">
                              {{ $activity->user ? $activity->user->name : 'Unknown User' }}
                            </h6>
                            <p class="text-secondary text-xs mt-0 mb-1">
                              {{ $activity->description ?? ucfirst(str_replace('_', ' ', $activity->action)) }}
                            </p>
                          </div>
                          <small class="text-muted text-xs">{{ $activity->created_at->diffForHumans() }}</small>
                        </div>
                      </div>
                    </div>
                  </div>
                @endforeach
              @else
                <div class="list-group-item border-0 px-0 py-4 text-center">
                  <div class="d-flex flex-column align-items-center mx-2">
                    <div class="icon-wrapper bg-gradient-light mb-3">
                      <i class="fas fa-clipboard-list text-muted"></i>
                    </div>
                    <div>
                      <h6 class="text-muted text-sm font-weight-bold mb-1">No recent activity</h6>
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
              <h6 class="mx-2 mb-0">
                <i class="fas fa-user-circle text-primary me-2"></i>
                My Cards
              </h6>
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
                        onclick="openCardModal({{ $card->id }})">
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
                    <td colspan="4" class="text-center py-5">
                      <div class="text-muted">
                        <div class="icon-wrapper bg-gradient-light mb-3 mx-auto" style="width: 60px; height: 60px; font-size: 24px;">
                          <i class="fas fa-clipboard-list"></i>
                        </div>
                        <h6 class="mt-3 mb-2 text-muted">No cards found</h6>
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

{{-- Include card modal for viewing cards --}}
@include('pages.boards.modals.view-card')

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
                // Navigate to the board using same pattern as boards list
                window.location.href = `{{ url('boards/show') }}/${currentBoardId}`;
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

    // Function to open card modal - Navigate to board first, then open modal
    function openCardModal(cardId) {
      // Try to navigate to boards page first, then find the specific board
      window.location.href = `{{ url('boards') }}?auto_open_card=${cardId}`;
    }

    // Function to open card modal from dashboard using API
    function openCardModalFromDashboard(cardId) {
      // Check if modal exists
      const modalElement = document.getElementById('viewCardModal');
      if (!modalElement) {
        console.error('Card modal not found');
        navigateToBoard(cardId);
        return;
      }

      const modal = new bootstrap.Modal(modalElement);

      // Store current card ID globally
      window.currentCardId = cardId;

      // Show the modal first
      modalElement.setAttribute('data-card-id', cardId);
      modalElement.setAttribute('data-load-success', 'false');
      modal.show();

      // Show loading state
      const loadingEl = document.getElementById('cardModalLoading');
      const contentEl = document.getElementById('cardModalContent');
      
      if (loadingEl) loadingEl.classList.remove('d-none');
      if (contentEl) contentEl.classList.add('loading');

      // Reset form fields safely
      const userEl = document.getElementById('cardUser');
      const titleEl = document.getElementById('cardTitle');
      const createdEl = document.getElementById('cardCreatedAt');
      const dueEl = document.getElementById('cardDueDate');
      
      if (userEl) userEl.textContent = '';
      if (titleEl) titleEl.value = '';
      if (createdEl) createdEl.value = '';
      if (dueEl) dueEl.value = '';

      // Fetch card data from our new API endpoint
      fetch(`{{ url('/api/cards') }}/${cardId}`, {
        method: 'GET',
        headers: {
          'X-Requested-With': 'XMLHttpRequest',
          'Content-Type': 'application/json',
        }
      })
      .then(response => {
        if (!response.ok) {
          throw new Error(`HTTP error! status: ${response.status}`);
        }
        return response.json();
      })
      .then(data => {
        if (data.success) {
          const card = data.card;
          
          // Store card data globally
          window.currentCardData = card;
          window.currentCardCanEdit = card.can_edit;
          window.currentUserId = data.current_user_id;

          // Update modal with card data
          populateCardModal(card);

          // Hide loading state
          if (loadingEl) loadingEl.classList.add('d-none');
          if (contentEl) contentEl.classList.remove('loading');
          modalElement.setAttribute('data-load-success', 'true');

        } else {
          throw new Error(data.message || 'Failed to load card data');
        }
      })
      .catch(error => {
        console.error('Error loading card:', error);
        // Hide loading and close modal
        if (loadingEl) loadingEl.classList.add('d-none');
        modal.hide();
        
        // Show error message or fallback to navigation
        alert('Unable to load card details. Redirecting to board...');
        navigateToBoard(cardId);
      });
    }

    // Function to populate modal with card data
    function populateCardModal(card) {
      // Update basic card info
      document.getElementById('cardUser').textContent = card.list.board.title;
      document.getElementById('cardTitle').value = card.title;
      document.getElementById('cardCreatedAt').value = card.created_at ? new Date(card.created_at).toISOString().split('T')[0] : '';
      document.getElementById('cardDueDate').value = card.due_date || '';

      // Update priority
      const priorityElement = document.getElementById('cardPriority');
      if (priorityElement) {
        priorityElement.textContent = card.priority_text;
        priorityElement.style.background = card.priority_color;
      }

      // Update modal title
      document.getElementById('viewCardModalLabel').textContent = `${card.title} - ${card.list.title}`;

      // Set description if function exists
      if (typeof window.showViewCardDescription === 'function') {
        window.showViewCardDescription(card.description || '', card.can_edit);
      } else {
        // Simple fallback for description
        const descElement = document.getElementById('cardDescription');
        if (descElement) {
          descElement.value = card.description || '';
        }
      }

      // Safely handle member rendering
      try {
        if (typeof window.viewCardSelectedMembers !== 'undefined') {
          window.viewCardSelectedMembers.length = 0;
          if (card.users && Array.isArray(card.users)) {
            card.users.forEach(user => {
              window.viewCardSelectedMembers.push({
                id: user.id,
                name: user.name,
                username: user.username,
                email: user.email,
                image: user.image
              });
            });
          }
          
          if (typeof window.renderViewCardSelectedMembers === 'function') {
            window.renderViewCardSelectedMembers();
          }
          if (typeof window.updateViewCardMemberHiddenInput === 'function') {
            window.updateViewCardMemberHiddenInput();
          }
        }
      } catch (e) {
        console.log('Member rendering functions not available:', e);
      }

      // Safely handle attachments
      try {
        if (typeof window.viewCardAttachments !== 'undefined') {
          window.viewCardAttachments = Array.isArray(card.attachments) ? card.attachments : [];
        }
        if (typeof window.renderViewCardAttachments === 'function') {
          window.renderViewCardAttachments();
        }
      } catch (e) {
        console.log('Attachment rendering functions not available:', e);
      }
    }

    // Helper function to navigate to board with card
    function navigateToBoard(cardId) {
      const cardRow = document.querySelector(`tr[onclick*="${cardId}"]`);
      const boardId = cardRow ? cardRow.getAttribute('data-board-id') : null;
      
      console.log('Card ID:', cardId);
      console.log('Board ID:', boardId);
      console.log('Card Row:', cardRow);
      
      if (boardId) {
        const targetUrl = `{{ url('boards/show') }}/${boardId}?card=${cardId}`;
        console.log('Navigating to:', targetUrl);
        window.location.href = targetUrl;
      } else {
        console.error('Board ID not found for card:', cardId);
      }
    }

    // Initialize chart on page load
    document.addEventListener('DOMContentLoaded', function() {
      createChart();
      
      // Initialize tooltips
      var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
      var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
      });
      
      // Add click animation to activity items
      const activityItems = document.querySelectorAll('.activity-item');
      activityItems.forEach(item => {
        item.addEventListener('click', function() {
          this.style.transform = 'scale(0.98)';
          setTimeout(() => {
            this.style.transform = '';
          }, 150);
        });
      });

      // Add hover effect to icon wrappers
      const iconWrappers = document.querySelectorAll('.icon-wrapper');
      iconWrappers.forEach(wrapper => {
        wrapper.addEventListener('mouseenter', function() {
          this.style.transform = 'scale(1.1) rotate(5deg)';
        });
        
        wrapper.addEventListener('mouseleave', function() {
          this.style.transform = 'scale(1) rotate(0deg)';
        });
      });

      // Ensure modal is properly initialized
      const viewCardModal = document.getElementById('viewCardModal');
      if (viewCardModal) {
        // Reset modal state on hide
        viewCardModal.addEventListener('hidden.bs.modal', function () {
          // Reset loading state
          document.getElementById('cardModalLoading').classList.add('d-none');
          document.getElementById('cardModalContent').classList.remove('loading');
          
          // Clear global variables
          window.currentCardId = null;
          window.currentCardData = null;
        });
      }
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

    /* Recent Activity Styles */
    .icon-wrapper {
      width: 40px;
      height: 40px;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 16px;
      box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
      transition: all 0.3s ease;
    }

    .activity-item {
      transition: all 0.3s ease;
      border-radius: 8px;
    }

    .activity-item:hover {
      background-color: rgba(0, 0, 0, 0.02);
      transform: translateX(5px);
    }

    .activity-item:hover .icon-wrapper {
      transform: scale(1.1);
      box-shadow: 0 4px 15px rgba(0, 0, 0, 0.15);
    }

    .bg-gradient-light {
      background: linear-gradient(87deg, #f8f9fa 0, #dee2e6 100%);
    }

    .list-group-item:not(:last-child) {
      border-bottom: 1px solid rgba(0, 0, 0, 0.05) !important;
    }

    /* Animation for activity items */
    @keyframes fadeInUp {
      from {
        opacity: 0;
        transform: translateY(20px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    .activity-item {
      animation: fadeInUp 0.5s ease-out;
    }

    .activity-item:nth-child(1) { animation-delay: 0.1s; }
    .activity-item:nth-child(2) { animation-delay: 0.2s; }
    .activity-item:nth-child(3) { animation-delay: 0.3s; }
    .activity-item:nth-child(4) { animation-delay: 0.4s; }
    .activity-item:nth-child(5) { animation-delay: 0.5s; }

    /* Dropdown improvements */
    .dropdown-item {
      transition: all 0.3s ease;
    }

    .dropdown-item:hover {
      background-color: rgba(23, 162, 184, 0.1) !important;
      transform: translateX(5px);
    }

    .dropdown-item i {
      transition: color 0.3s ease;
    }

    .dropdown-item:hover i {
      color: #17a2b8;
    }

    /* Card header improvements */
    .card-header h6 i {
      font-size: 1rem;
    }

    /* Button improvements */
    .btn-outline-primary:hover {
      transform: translateY(-1px);
      box-shadow: 0 4px 15px rgba(23, 162, 184, 0.3);
    }

    /* Modal z-index fix for dashboard */
    #viewCardModal {
      z-index: 1055 !important;
    }

    #viewCardModal .modal-backdrop {
      z-index: 1050 !important;
    }

    /* Loading state improvements */
    #cardModalContent.loading {
      opacity: 0.6;
      pointer-events: none;
    }
  </style>
@endpush
