@extends('layouts.app', ['class' => 'g-sidenav-show bg-gray-100'])

@section('content')
  @include('layouts.navbars.auth.topnav', ['title' => ''])
  <div class="container-fluid py-4">
    {{-- Alert --}}
    @include('components.alert')

    {{-- Notification Detail --}}
    <div class="row">
      <div class="col-12">
        <div class="card">
          <div class="card-header pb-0">
            <div class="d-flex justify-content-between align-items-center">
              <div class="d-flex align-items-center">
                <a href="{{ url('notifications') }}" class="btn btn-sm btn-outline-secondary me-3">
                  <i class="fas fa-arrow-left me-1"></i> Back
                </a>
                <h6 class="mb-0">Notification Detail</h6>
              </div>
              <div class="d-flex gap-2">
                @if(!$notification->is_read)
                  <button type="button" class="btn btn-sm btn-success" id="markReadBtn" data-id="{{ $notification->id }}">
                    <i class="fas fa-check me-1"></i> Mark as Read
                  </button>
                @endif
                <button type="button" class="btn btn-sm btn-danger" id="deleteBtn" data-id="{{ $notification->id }}">
                  <i class="fas fa-trash me-1"></i> Delete
                </button>
              </div>
            </div>
          </div>
          <div class="card-body">
            <div class="notification-detail">
              {{-- User Info --}}
              <div class="d-flex align-items-center mb-4">
                <div class="avatar avatar-lg me-3">
                  @if($notification->user && $notification->user->image)
                    <img src="{{ $notification->user->image }}" alt="{{ $notification->user->name }}" class="border-radius-lg">
                  @else
                    <div class="avatar-initial rounded-circle bg-gradient-primary d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                      <span class="text-white fw-bold">{{ $notification->user ? strtoupper(substr($notification->user->name, 0, 1)) : 'S' }}</span>
                    </div>
                  @endif
                </div>
                <div>
                  <h6 class="mb-1">{{ $notification->user->name ?? 'System' }}</h6>
                  <p class="text-sm text-muted mb-0">{{ $notification->created_at->format('M d, Y \a\t g:i A') }}</p>
                </div>
              </div>

              {{-- Action & Description --}}
              <div class="mb-4">
                <div class="d-flex align-items-center mb-2">
                  <i class="fas fa-{{ \App\Helpers\NotificationHelper::getActionIcon($notification->action) }} text-{{ \App\Helpers\NotificationHelper::getActionColor($notification->action) }} me-2"></i>
                  <h6 class="mb-0">{{ ucfirst(str_replace('_', ' ', $notification->action)) }}</h6>
                </div>
                @if($notification->description)
                  <p class="text-muted mb-0">{{ $notification->description }}</p>
                @endif
              </div>

              {{-- Related Board --}}
              @if($notification->board)
                <div class="card bg-light mb-3">
                  <div class="card-body">
                    <div class="d-flex align-items-center">
                      <i class="fas fa-clipboard text-info me-2"></i>
                      <div>
                        <h6 class="mb-1">Board: {{ $notification->board->title }}</h6>
                        <p class="text-sm text-muted mb-0">{{ $notification->board->description ?? 'No description' }}</p>
                        <a href="{{ url('boards/show/' . $notification->board->id) }}" class="btn btn-sm btn-info mt-2">
                          <i class="fas fa-external-link-alt me-1"></i> View Board
                        </a>
                      </div>
                    </div>
                  </div>
                </div>
              @endif

              {{-- Related Card --}}
              @if($notification->card)
                <div class="card bg-light mb-3">
                  <div class="card-body">
                    <div class="d-flex align-items-center">
                      <i class="fas fa-credit-card text-warning me-2"></i>
                      <div>
                        <h6 class="mb-1">Card: {{ $notification->card->title }}</h6>
                        <p class="text-sm text-muted mb-0">{{ $notification->card->description ?? 'No description' }}</p>
                        @if($notification->board)
                          <a href="{{ url('boards/show/' . $notification->board->id) }}" class="btn btn-sm btn-warning mt-2">
                            <i class="fas fa-external-link-alt me-1"></i> View Card
                          </a>
                        @endif
                      </div>
                    </div>
                  </div>
                </div>
              @endif

              {{-- Additional Data --}}
              @if($notification->data)
                <div class="card bg-light">
                  <div class="card-body">
                    <h6 class="mb-2">Additional Information</h6>
                    <pre class="text-sm text-muted mb-0">{{ json_encode($notification->data, JSON_PRETTY_PRINT) }}</pre>
                  </div>
                </div>
              @endif
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
@endsection

@push('js')
  <script>
    document.addEventListener('DOMContentLoaded', function() {
      // Mark as read
      const markReadBtn = document.getElementById('markReadBtn');
      if (markReadBtn) {
        markReadBtn.addEventListener('click', function() {
          const notificationId = this.dataset.id;
          
          fetch(`{{ url('notifications') }}/${notificationId}/mark-read`, {
            method: 'POST',
            headers: {
              'X-CSRF-TOKEN': '{{ csrf_token() }}',
              'Content-Type': 'application/json',
              'X-Requested-With': 'XMLHttpRequest'
            }
          })
          .then(response => response.json())
          .then(data => {
            if (data.success) {
              this.remove();
              showAlert('Notification marked as read', 'success');
            }
          })
          .catch(error => {
            console.error('Error:', error);
            showAlert('Error marking notification as read', 'danger');
          });
        });
      }

      // Delete notification
      const deleteBtn = document.getElementById('deleteBtn');
      if (deleteBtn) {
        deleteBtn.addEventListener('click', function() {
          if (confirm('Are you sure you want to delete this notification?')) {
            const notificationId = this.dataset.id;
            
            fetch(`{{ url('notifications') }}/${notificationId}`, {
              method: 'DELETE',
              headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Content-Type': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
              }
            })
            .then(response => response.json())
            .then(data => {
              if (data.success) {
                showAlert('Notification deleted', 'success');
                setTimeout(() => {
                  window.location.href = '{{ url('notifications') }}';
                }, 1000);
              }
            })
            .catch(error => {
              console.error('Error:', error);
              showAlert('Error deleting notification', 'danger');
            });
          }
        });
      }

      function showAlert(message, type = 'info') {
        const alertContainer = document.querySelector('.container-fluid');
        const alertHtml = `
          <div class="alert alert-${type} alert-dismissible fade show" role="alert">
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
          </div>
        `;
        alertContainer.insertAdjacentHTML('afterbegin', alertHtml);
        
        setTimeout(() => {
          const alert = alertContainer.querySelector('.alert');
          if (alert) alert.remove();
        }, 3000);
      }
    });
  </script>
@endpush
