@extends('layouts.app', ['class' => 'g-sidenav-show bg-gray-100'])

@section('content')
  @include('layouts.navbars.auth.topnav', ['title' => ''])
  @include('components.search')
  <div class="container-fluid py-4">
    {{-- Alert --}}
    @include('components.alert')

    {{-- Notifications Section --}}
    <div class="row">
      <div class="col-12">
        <div class="card">
          <div class="card-header pb-0">
            <div class="d-flex justify-content-between align-items-center">
              <h6>Notifications</h6>
              <div class="d-flex gap-2">
                <button type="button" class="btn btn-sm btn-outline-secondary" id="markAllReadBtn">
                  <i class="fas fa-check-double me-1"></i> Mark All Read
                </button>
                <button type="button" class="btn btn-sm btn-outline-primary" onclick="window.location.reload()">
                  <i class="fas fa-sync-alt me-1"></i> Refresh
                </button>
                <div class="dropdown">
                  <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button" id="filterDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                    <i class="fas fa-filter me-1"></i> Filter
                  </button>
                  <ul class="dropdown-menu" aria-labelledby="filterDropdown">
                    <li><a class="dropdown-item filter-option" href="#" data-filter="all">All Notifications</a></li>
                    <li><a class="dropdown-item filter-option" href="#" data-filter="unread">Unread Only</a></li>
                    <li><a class="dropdown-item filter-option" href="#" data-filter="read">Read Only</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li><a class="dropdown-item filter-option" href="#" data-filter="card">Card Activities</a></li>
                    <li><a class="dropdown-item filter-option" href="#" data-filter="board">Board Activities</a></li>
                  </ul>
                </div>
              </div>
            </div>
          </div>
          <div class="card-body px-0 pt-0 pb-2">
            <div class="notifications-container">
              @if($notifications->count() > 0)
                @foreach($notifications as $notification)
                  <div class="notification-item {{ $notification->is_read ? 'read' : 'unread' }}" 
                       data-id="{{ $notification->id }}" 
                       data-type="{{ $notification->action }}"
                       data-read="{{ $notification->is_read ? 'true' : 'false' }}"
                       style="cursor: pointer;">
                    <div class="d-flex align-items-center px-4 py-3">
                      {{-- User Avatar --}}
                      <div class="avatar avatar-sm me-3">
                        @if($notification->user && $notification->user->image)
                          <img src="{{ asset('/storage/' . $notification->user->image) }}" alt="{{ $notification->user->firstname ?? 'User' }}" class="border-radius-lg">
                        @else
                          <div class="avatar-initial rounded-circle bg-gradient-{{ \App\Helpers\NotificationHelper::getAvatarColor($notification->action) }}">
                            {{ $notification->user ? strtoupper(substr($notification->user->firstname ?? 'U', 0, 1)) : 'S' }}
                          </div>
                        @endif
                      </div>

                      {{-- Notification Content --}}
                      <div class="flex-grow-1">
                        <div class="d-flex justify-content-between align-items-start">
                          <div class="notification-content">
                            <h6 class="mb-1 notification-title">
                              {{ $notification->user->firstname ?? 'System' }} {{ $notification->user->lastname ?? '' }}
                              <span class="text-muted fw-normal">{{ \App\Helpers\NotificationHelper::getActionText($notification->action) }}</span>
                            </h6>
                            <p class="text-sm mb-1 notification-description">
                              {{ $notification->description ?? \App\Helpers\NotificationHelper::getDefaultDescription($notification) }}
                            </p>
                            @if($notification->board)
                              <small class="text-info">
                                <i class="fas fa-clipboard me-1"></i>{{ $notification->board->title }}
                              </small>
                            @endif
                            @if($notification->card)
                              <small class="text-warning ms-2">
                                <i class="fas fa-credit-card me-1"></i>{{ $notification->card->title }}
                              </small>
                            @endif
                          </div>
                          <div class="text-end">
                            <small class="text-muted notification-time">
                              {{ $notification->created_at->diffForHumans() }}
                            </small>
                            @if(!$notification->is_read)
                              <div class="unread-indicator mt-1"></div>
                            @endif
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                @endforeach

                {{-- Pagination --}}
                @if($notifications->hasPages())
                  <div class="d-flex justify-content-center mt-4">
                    {{ $notifications->links() }}
                  </div>
                @endif
              @else
                <div class="text-center py-5">
                  <div class="mb-3">
                    <i class="fas fa-bell-slash text-muted" style="font-size: 3rem;"></i>
                  </div>
                  <h6 class="text-muted">No Notifications</h6>
                  <p class="text-sm text-muted mb-0">You're all caught up! New notifications will appear here.</p>
                </div>
              @endif
            </div>
          </div>
        </div>
      </div>
    </div>

  </div>
@endsection

@push('css')
  <style>
    .notification-item {
      border-bottom: 1px solid #f1f3f4;
      transition: all 0.3s ease;
      cursor: pointer;
    }

    .notification-item:hover {
      background-color: #e8f4fd;
      transform: translateX(2px);
    }

    /* Unread notifications - Light background */
    .notification-item.unread {
      background-color: #ffffff;
      border-left: 4px solid #5e72e4;
      box-shadow: 0 2px 4px rgba(94, 114, 228, 0.1);
      transition: all 0.3s ease;
    }

    /* Read notifications - Dark background */
    .notification-item.read {
      background-color: #f8f9fa;
      border-left: 4px solid #dee2e6;
      opacity: 0.8;
      transition: all 0.3s ease;
    }

    .notification-item.read:hover {
      background-color: #e9ecef;
    }

    .unread-indicator {
      width: 8px;
      height: 8px;
      background-color: #5e72e4;
      border-radius: 50%;
      margin-left: auto;
      animation: pulse 2s infinite;
    }

    @keyframes pulse {
      0% {
        transform: scale(1);
        opacity: 1;
      }
      50% {
        transform: scale(1.1);
        opacity: 0.7;
      }
      100% {
        transform: scale(1);
        opacity: 1;
      }
    }

    .avatar-initial {
      display: flex;
      align-items: center;
      justify-content: center;
      font-weight: 600;
      color: white;
      font-size: 14px;
    }

    .notification-title {
      font-size: 14px;
      line-height: 1.4;
    }

    .notification-description {
      font-size: 13px;
      color: #67748e;
      line-height: 1.4;
    }

    .notification-time {
      font-size: 11px;
      color: #8392ab;
    }

    .notifications-container {
      max-height: 70vh;
      overflow-y: auto;
    }

    /* Filter active state */
    .filter-option.active {
      background-color: #5e72e4;
      color: white;
    }

    /* Custom scrollbar */
    .notifications-container::-webkit-scrollbar {
      width: 6px;
    }

    .notifications-container::-webkit-scrollbar-track {
      background: #f1f1f1;
    }

    .notifications-container::-webkit-scrollbar-thumb {
      background: #c1c1c1;
      border-radius: 3px;
    }

    .notifications-container::-webkit-scrollbar-thumb:hover {
      background: #a8a8a8;
    }

    /* Additional styling for better visual feedback */
    .notification-item.read .notification-title {
      color: #6c757d;
    }

    .notification-item.unread .notification-title {
      color: #495057;
      font-weight: 600;
    }

    /* Modal styling */
    .modal-content {
      border: none;
      border-radius: 15px;
      box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
    }

    .modal-header {
      background: linear-gradient(135deg, #2dce89 0%, #2dce89 100%);
      color: white;
      border-top-left-radius: 15px;
      border-top-right-radius: 15px;
      border-bottom: none;
    }

    .modal-header .btn-close {
      filter: invert(1);
    }

    .notification-detail h6 {
      color: #2d3748;
      font-weight: 600;
    }

    .notification-detail p {
      color: #4a5568;
      line-height: 1.6;
    }

    .modal-footer {
      border-top: 1px solid #e2e8f0;
      border-bottom-left-radius: 15px;
      border-bottom-right-radius: 15px;
    }
  </style>
@endpush

@push('js')
  <script>
    document.addEventListener('DOMContentLoaded', function() {
      let currentFilter = 'all';

      // Mark all notifications as read
      document.getElementById('markAllReadBtn').addEventListener('click', function() {
        if (confirm('Mark all notifications as read?')) {
          markAllAsRead();
        }
      });

      // Filter functionality
      document.addEventListener('click', function(e) {
        if (e.target.classList.contains('filter-option')) {
          e.preventDefault();
          const filter = e.target.dataset.filter;
          
          // Update active filter
          document.querySelectorAll('.filter-option').forEach(option => {
            option.classList.remove('active');
          });
          e.target.classList.add('active');
          
          applyFilter(filter);
          currentFilter = filter;
        }
      });

      // Click on notification item to mark as read and show popup
      document.addEventListener('click', function(e) {
        if (e.target.closest('.notification-item')) {
          const item = e.target.closest('.notification-item');
          const notificationId = item.dataset.id;
          const isRead = item.dataset.read === 'true';
          
          // Always mark as read when clicked and update UI immediately
          if (!isRead) {
            // Update UI immediately for better UX
            item.classList.remove('unread');
            item.classList.add('read');
            item.dataset.read = 'true';
            
            // Remove unread indicator
            const indicator = item.querySelector('.unread-indicator');
            if (indicator) indicator.remove();
            
            // Send request to server
            markAsReadInBackground(notificationId);
          }
          
          // Show notification details popup
          showNotificationPopup(item);
        }
      });

      function markAsReadInBackground(notificationId) {
        fetch(`{{ url('notifications') }}/${notificationId}`, {
          method: 'POST',
          headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Content-Type': 'application/json',
            'X-Requested-With': 'XMLHttpRequest'
          },
          body: JSON.stringify({
            action: 'mark_read'
          })
        })
        .then(response => {
          if (!response.ok) {
            throw new Error('Network response was not ok');
          }
          return response.json();
        })
        .then(data => {
          if (!data.success) {
            console.error('Failed to mark notification as read:', data.message);
            // Revert UI changes if server request failed
            const item = document.querySelector(`[data-id="${notificationId}"]`);
            if (item) {
              item.classList.remove('read');
              item.classList.add('unread');
              item.dataset.read = 'false';
              
              // Re-add unread indicator
              const timeElement = item.querySelector('.notification-time');
              if (timeElement && !item.querySelector('.unread-indicator')) {
                const indicator = document.createElement('div');
                indicator.className = 'unread-indicator mt-1';
                timeElement.parentElement.appendChild(indicator);
              }
            }
          }
        })
        .catch(error => {
          console.error('Error marking notification as read:', error);
          // Revert UI changes on error
          const item = document.querySelector(`[data-id="${notificationId}"]`);
          if (item) {
            item.classList.remove('read');
            item.classList.add('unread');
            item.dataset.read = 'false';
            
            // Re-add unread indicator
            const timeElement = item.querySelector('.notification-time');
            if (timeElement && !item.querySelector('.unread-indicator')) {
              const indicator = document.createElement('div');
              indicator.className = 'unread-indicator mt-1';
              timeElement.parentElement.appendChild(indicator);
            }
          }
        });
      }

      function markAsRead(notificationId, item = null) {
        fetch(`{{ url('notifications') }}/${notificationId}`, {
          method: 'POST',
          headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Content-Type': 'application/json',
            'X-Requested-With': 'XMLHttpRequest'
          },
          body: JSON.stringify({
            action: 'mark_read'
          })
        })
        .then(response => response.json())
        .then(data => {
          if (data.success && item) {
            item.classList.remove('unread');
            item.classList.add('read');
            item.dataset.read = 'true';
            
            // Remove unread indicator
            const indicator = item.querySelector('.unread-indicator');
            if (indicator) indicator.remove();
          }
        })
        .catch(error => {
          console.error('Error:', error);
        });
      }

      function showNotificationPopup(item) {
        // Extract notification data from the item
        const titleElement = item.querySelector('.notification-title');
        const descriptionElement = item.querySelector('.notification-description');
        const timeElement = item.querySelector('.notification-time');
        const boardElement = item.querySelector('.text-info');
        const cardElement = item.querySelector('.text-warning');
        
        const title = titleElement ? titleElement.textContent.trim() : 'Notification';
        const description = descriptionElement ? descriptionElement.textContent.trim() : 'No description available';
        const time = timeElement ? timeElement.textContent.trim() : 'Unknown time';
        const boardInfo = boardElement ? boardElement.textContent.trim() : '';
        const cardInfo = cardElement ? cardElement.textContent.trim() : '';
        
        // Create popup HTML
        const popupHtml = `
          <div class="modal fade" id="notificationModal" tabindex="-1" aria-labelledby="notificationModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-lg">
              <div class="modal-content">
                <div class="modal-header">
                  <h5 class="modal-title" id="notificationModalLabel">
                    <i class="fas fa-bell me-2"></i>Notification Details
                  </h5>
                  <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                  <div class="notification-detail">
                    <div class="d-flex align-items-center mb-3">
                      <div class="me-3">
                        <i class="fas fa-info-circle text-success" style="font-size: 2rem;"></i>
                      </div>
                      <div>
                        <h6 class="mb-1">${title}</h6>
                        <small class="text-muted">
                          <i class="fas fa-clock me-1"></i>${time}
                        </small>
                      </div>
                    </div>
                    <div class="border-start border-success border-3 ps-3 mb-3">
                      <p class="mb-0">${description}</p>
                    </div>
                    ${boardInfo ? `
                      <div class="mb-2">
                        <span class="badge bg-info me-2">
                          <i class="fas fa-clipboard me-1"></i>Board
                        </span>
                        ${boardInfo}
                      </div>
                    ` : ''}
                    ${cardInfo ? `
                      <div class="mb-2">
                        <span class="badge bg-warning me-2">
                          <i class="fas fa-credit-card me-1"></i>Card
                        </span>
                        ${cardInfo}
                      </div>
                    ` : ''}
                  </div>
                </div>
                <div class="modal-footer">
                  <button type="button" class="btn btn-success" data-bs-dismiss="modal">
                    <i class="fas fa-check me-1"></i>Got it
                  </button>
                </div>
              </div>
            </div>
          </div>
        `;
        
        // Remove existing modal if any
        const existingModal = document.getElementById('notificationModal');
        if (existingModal) {
          existingModal.remove();
        }
        
        // Add modal to body
        document.body.insertAdjacentHTML('beforeend', popupHtml);
        
        // Show modal
        const modal = new bootstrap.Modal(document.getElementById('notificationModal'));
        modal.show();
        
        // Clean up modal after it's hidden
        document.getElementById('notificationModal').addEventListener('hidden.bs.modal', function () {
          this.remove();
        });
      }

      function markAllAsRead() {
        fetch('{{ url('notifications') }}', {
          method: 'POST',
          headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Content-Type': 'application/json',
            'X-Requested-With': 'XMLHttpRequest'
          },
          body: JSON.stringify({
            action: 'mark_all_read'
          })
        })
        .then(response => response.json())
        .then(data => {
          if (data.success) {
            // Update all notification items immediately
            document.querySelectorAll('.notification-item.unread').forEach(item => {
              item.classList.remove('unread');
              item.classList.add('read');
              item.dataset.read = 'true';
              
              const indicator = item.querySelector('.unread-indicator');
              if (indicator) indicator.remove();
            });
            
            showAlert('All notifications marked as read', 'success');
          } else {
            showAlert('Error: ' + (data.message || 'Failed to mark all as read'), 'danger');
          }
        })
        .catch(error => {
          console.error('Error:', error);
          showAlert('Error marking all notifications as read', 'danger');
        });
      }

      function applyFilter(filter) {
        const notifications = document.querySelectorAll('.notification-item');
        
        notifications.forEach(item => {
          const isRead = item.dataset.read === 'true';
          const type = item.dataset.type;
          let show = true;
          
          switch (filter) {
            case 'unread':
              show = !isRead;
              break;
            case 'read':
              show = isRead;
              break;
            case 'card':
              show = type.includes('card') || type.includes('comment');
              break;
            case 'board':
              show = type.includes('board') || type.includes('list');
              break;
            case 'all':
            default:
              show = true;
              break;
          }
          
          item.style.display = show ? 'block' : 'none';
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
        
        // Auto dismiss after 3 seconds
        setTimeout(() => {
          const alert = alertContainer.querySelector('.alert');
          if (alert) {
            alert.remove();
          }
        }, 3000);
      }
    });
  </script>
@endpush
