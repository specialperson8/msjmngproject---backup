@extends('layouts.app', ['class' => 'g-sidenav-show bg-gray-100'])

@section('content')
  @include('layouts.navbars.auth.topnav', ['title' => ''])
  @include('components.search')
  <div class="container-fluid py-4">
    {{-- Alert --}}
    @include('components.alert')

    {{-- Board Header --}}
    <div class="row mb-3">
      <div class="col-12">
        <div class="card">
          <div class="card-body p-3">
            <div class="d-flex justify-content-between align-items-center">
              <div class="d-flex align-items-center">
                <a href="{{ url('archives') }}" class="btn btn-outline-secondary btn-sm me-3">
                  <i class="fas fa-arrow-left me-1"></i> Back to Archives
                </a>
                <div>
                  <h5 class="mb-0 text-muted">
                    <i class="fas fa-archive me-2"></i>{{ $board->title }} (Archived)
                  </h5>
                  <small class="text-muted">Archived {{ $board->updated_at->diffForHumans() }}</small>
                </div>
              </div>
              <div class="d-flex gap-2">
                <button type="button" class="btn btn-success btn-sm" onclick="restoreBoard({{ $board->id }})">
                  <i class="fas fa-undo me-1"></i> Restore Board
                </button>
                <button type="button" class="btn btn-danger btn-sm" onclick="deleteBoard({{ $board->id }})">
                  <i class="fas fa-trash me-1"></i> Delete Permanently
                </button>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    {{-- Read-only Board Content --}}
    <div class="row">
      <div class="col-12">
        <div class="card">
          <div class="card-body p-4">
            @if(isset($lists) && $lists->count() > 0)
              <div class="d-flex gap-4 overflow-auto" style="min-height: 600px;">
                @foreach($lists as $list)
                  <div class="kanban-list bg-light rounded p-3" style="min-width: 280px; max-width: 280px;">
                    <!-- List Header -->
                    <div class="d-flex justify-content-between align-items-center mb-3">
                      <h6 class="mb-0 text-muted">{{ $list->title }}</h6>
                      <span class="badge bg-secondary">{{ $list->cards->count() }}</span>
                    </div>

                    <!-- Cards -->
                    <div class="cards-container">
                      @if(isset($cards_by_list[$list->id]))
                        @foreach($cards_by_list[$list->id] as $card)
                          <div class="card card-item mb-2 shadow-sm" style="cursor: pointer;" onclick="viewCard({{ $card->id }})">
                            <div class="card-body p-3">
                              <div class="d-flex justify-content-between align-items-start mb-2">
                                <h6 class="card-title mb-0 text-sm">{{ $card->title }}</h6>
                                @if($card->due_date)
                                  @php
                                    $dueDate = \Carbon\Carbon::parse($card->due_date);
                                    $now = \Carbon\Carbon::now();
                                    $daysUntilDue = $now->diffInDays($dueDate, false);
                                    $isOverdue = $daysUntilDue < 0;
                                    $isUrgent = $daysUntilDue <= 7 && $daysUntilDue >= 0;
                                  @endphp
                                  <span class="badge badge-sm {{ $isOverdue ? 'bg-danger' : ($isUrgent ? 'bg-warning' : 'bg-info') }}">
                                    @if($isOverdue)
                                      <i class="fas fa-exclamation-triangle me-1"></i>Overdue
                                    @elseif($isUrgent)
                                      <i class="fas fa-clock me-1"></i>{{ abs($daysUntilDue) }}d
                                    @else
                                      <i class="fas fa-calendar me-1"></i>{{ $daysUntilDue }}d
                                    @endif
                                  </span>
                                @endif
                              </div>
                              
                              @if($card->description)
                                <p class="text-xs text-muted mb-2">{{ Str::limit($card->description, 60) }}</p>
                              @endif
                              
                              <div class="d-flex justify-content-between align-items-center">
                                <small class="text-muted">
                                  <i class="fas fa-user me-1"></i>{{ $card->user_create }}
                                </small>
                                @if($card->due_date)
                                  <small class="text-muted">
                                    {{ \Carbon\Carbon::parse($card->due_date)->format('M d') }}
                                  </small>
                                @endif
                              </div>
                            </div>
                          </div>
                        @endforeach
                      @endif
                    </div>
                  </div>
                @endforeach
              </div>
            @else
              {{-- Empty Board State --}}
              <div class="text-center py-5">
                <div class="mb-4">
                  <i class="fas fa-columns fa-4x text-muted opacity-6"></i>
                </div>
                <h5 class="text-muted mb-2">Empty Board</h5>
                <p class="text-muted mb-4">This archived board doesn't have any lists or cards.</p>
              </div>
            @endif
          </div>
        </div>
      </div>
    </div>

  </div>

  {{-- Card View Modal (Read-only) --}}
  <div class="modal fade" id="cardModal" tabindex="-1" aria-labelledby="cardModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="cardModalLabel">Card Details (Archived)</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body" id="cardModalBody">
          <!-- Card details will be loaded here -->
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        </div>
      </div>
    </div>
  </div>

  {{-- Restore Confirmation Modal --}}
  <div class="modal fade" id="restoreModal" tabindex="-1" aria-labelledby="restoreModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header bg-success text-white">
          <h5 class="modal-title fw-bold" id="restoreModalLabel">
            <i class="fas fa-undo me-2"></i>Restore Board
          </h5>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <p class="mb-3">Are you sure you want to restore this board?</p>
          <div class="alert alert-info">
            <i class="fas fa-info-circle me-2"></i>
            This board will be moved back to your active boards and will be accessible again.
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
          <button type="button" class="btn btn-success" id="confirmRestore">
            <i class="fas fa-undo me-1"></i> Restore Board
          </button>
        </div>
      </div>
    </div>
  </div>

  {{-- Delete Confirmation Modal --}}
  <div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header bg-danger text-white">
          <h5 class="modal-title fw-bold" id="deleteModalLabel">
            <i class="fas fa-exclamation-triangle me-2"></i>Permanently Delete Board
          </h5>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <p class="mb-3">Are you sure you want to permanently delete this board?</p>
          <div class="alert alert-danger">
            <i class="fas fa-exclamation-triangle me-2"></i>
            <strong>Warning:</strong> This action cannot be undone. All lists, cards, and comments will be permanently deleted.
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
          <button type="button" class="btn btn-danger" id="confirmDelete">
            <i class="fas fa-trash me-1"></i> Delete Permanently
          </button>
        </div>
      </div>
    </div>
  </div>

@endsection

@push('css')
  <style>
    .kanban-list {
      border: 1px solid #e9ecef;
    }

    .card-item {
      transition: all 0.2s ease;
      border: 1px solid #e9ecef;
    }

    .card-item:hover {
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
      transform: translateY(-1px);
    }

    .cards-container {
      max-height: 500px;
      overflow-y: auto;
    }

    /* Archived board styling */
    .kanban-list {
      opacity: 0.8;
      background: #f8f9fa !important;
    }

    .card-item {
      opacity: 0.9;
    }

    .badge {
      font-size: 0.7rem;
    }

    /* Custom scrollbar for horizontal scroll */
    .overflow-auto::-webkit-scrollbar {
      height: 8px;
    }

    .overflow-auto::-webkit-scrollbar-track {
      background: #f1f1f1;
      border-radius: 4px;
    }

    .overflow-auto::-webkit-scrollbar-thumb {
      background: #888;
      border-radius: 4px;
    }

    .overflow-auto::-webkit-scrollbar-thumb:hover {
      background: #555;
    }
  </style>
@endpush

@push('js')
  <script>
    let currentBoardId = {{ $board->id }};

    // View card function (read-only)
    function viewCard(cardId) {
      // You can implement card details modal here if needed
      console.log('Viewing card:', cardId);
      // For now, just show a simple modal or redirect
      // This would be similar to the board view but read-only
    }

    // Restore board function
    function restoreBoard(boardId) {
      const modal = new bootstrap.Modal(document.getElementById('restoreModal'));
      modal.show();
    }

    // Delete board function
    function deleteBoard(boardId) {
      const modal = new bootstrap.Modal(document.getElementById('deleteModal'));
      modal.show();
    }

    // Confirm restore
    document.getElementById('confirmRestore').addEventListener('click', function() {
      // Show loading state
      this.disabled = true;
      this.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i> Restoring...';

      // Submit via AJAX
      fetch('{{ url('archives') }}', {
          method: 'POST',
          headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'X-Requested-With': 'XMLHttpRequest',
            'Content-Type': 'application/json'
          },
          body: JSON.stringify({
            action: 'restore',
            board_id: currentBoardId
          })
        })
        .then(response => response.json())
        .then(data => {
          if (data.success) {
            // Redirect to boards page
            window.location.href = '{{ url('boards') }}';
          } else {
            showAlert('Error restoring board: ' + data.message, 'danger');
          }
        })
        .catch(error => {
          console.error('Error:', error);
          showAlert('An error occurred while restoring the board', 'danger');
        })
        .finally(() => {
          // Reset button state
          this.disabled = false;
          this.innerHTML = '<i class="fas fa-undo me-1"></i> Restore Board';
        });
    });

    // Confirm delete
    document.getElementById('confirmDelete').addEventListener('click', function() {
      // Show loading state
      this.disabled = true;
      this.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i> Deleting...';

      // Submit via AJAX
      fetch('{{ url('archives') }}', {
          method: 'POST',
          headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'X-Requested-With': 'XMLHttpRequest',
            'Content-Type': 'application/json'
          },
          body: JSON.stringify({
            action: 'delete_permanent',
            board_id: currentBoardId
          })
        })
        .then(response => response.json())
        .then(data => {
          if (data.success) {
            // Redirect to archives page
            window.location.href = '{{ url('archives') }}';
          } else {
            showAlert('Error deleting board: ' + data.message, 'danger');
          }
        })
        .catch(error => {
          console.error('Error:', error);
          showAlert('An error occurred while deleting the board', 'danger');
        })
        .finally(() => {
          // Reset button state
          this.disabled = false;
          this.innerHTML = '<i class="fas fa-trash me-1"></i> Delete Permanently';
        });
    });

    // Helper function to show alerts
    function showAlert(message, type) {
      // Create alert element
      const alertHTML = `
        <div class="alert alert-${type} alert-dismissible fade show" role="alert">
          ${message}
          <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
      `;

      // Insert at the top of the container
      const container = document.querySelector('.container-fluid');
      const alertContainer = document.createElement('div');
      alertContainer.innerHTML = alertHTML;
      container.insertBefore(alertContainer.firstElementChild, container.firstElementChild);

      // Auto close after 3 seconds
      setTimeout(() => {
        const alert = document.querySelector('.alert');
        if (alert) {
          alert.remove();
        }
      }, 3000);
    }
  </script>
@endpush
