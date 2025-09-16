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
              <div class="dropdown">
                <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button" id="filterDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                  <i class="fas fa-filter"></i>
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
          <div class="card-body px-0 pt-0 pb-2">
            <div class="notifications-container">
              @if($notifications->count() > 0)
                @foreach($notifications as $notification)
                  <div class="notification-item {{ $notification->is_read ? 'read' : 'unread' }}" 
                       data-id="{{ $notification->id }}" 
                       data-type="{{ $notification->action }}"
                       data-read="{{ $notification->is_read ? 'true' : 'false' }}">
                    <div class="d-flex align-items-start px-4 py-3 position-relative">
                      {{-- User Avatar --}}
                      <div class="notification-avatar me-3">
                        @if($notification->user && $notification->user->image)
                          <img src="{{ asset('/storage/' . $notification->user->image) }}" alt="{{ $notification->user->firstname ?? 'User' }}" class="rounded-circle" width="40" height="40">
                        @else
                          <div class="avatar-circle bg-{{ \App\Helpers\NotificationHelper::getAvatarColor($notification->action) }}">
                            {{ $notification->user ? strtoupper(substr($notification->user->firstname ?? 'U', 0, 1)) : 'S' }}
                          </div>
                        @endif
                      </div>

                      {{-- Notification Content --}}
                      <div class="flex-grow-1 notification-content">
                        <div class="notification-header">
                          <span class="fw-bold text-dark">{{ $notification->user->firstname ?? 'System' }} {{ $notification->user->lastname ?? '' }}</span>
                        </div>
                        <div class="notification-text text-muted mt-1">
                          {{ \App\Helpers\NotificationHelper::getActionText($notification->action) }}
                          @if($notification->card)
                            <strong>{{ $notification->card->title }}</strong>
                          @elseif($notification->board)
                            <strong>{{ $notification->board->title }}</strong>
                          @endif
                        </div>
                      </div>

                      {{-- Close Button --}}
                      <button type="button" class="btn-close-notification" data-id="{{ $notification->id }}" aria-label="Close">
                        <i class="fas fa-times text-muted"></i>
                      </button>

                      {{-- Unread Indicator --}}
                      @if(!$notification->is_read)
                        <div class="unread-dot"></div>
                      @endif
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
                <div class="empty-notifications">
                  <i class="fas fa-bell-slash"></i>
                  <h6>No Notifications</h6>
                  <p>You're all caught up! New notifications will appear here.</p>
                </div>
              @endif
            </div>
          </div>
        </div>
      </div>
    </div>

  </div>

  {{-- Delete Confirmation Modal --}}
  <div class="modal fade" id="deleteNotificationModal" tabindex="-1" aria-labelledby="deleteNotificationModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header border-0 pb-0">
          <h5 class="modal-title" id="deleteNotificationModalLabel">
            <i class="fas fa-exclamation-triangle text-warning me-2"></i>
            Delete Notification
          </h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body pt-2">
          <p class="text-muted mb-4">Are you sure you want to delete this notification? This action cannot be undone.</p>
          <div class="notification-preview p-3 bg-light rounded">
            <div class="d-flex align-items-start">
              <div class="notification-avatar me-3">
                <div class="avatar-circle bg-secondary" id="previewAvatar">
                  <i class="fas fa-bell"></i>
                </div>
              </div>
              <div class="flex-grow-1">
                <div class="fw-bold text-dark" id="previewUser">User Name</div>
                <div class="text-muted mt-1" id="previewText">Notification text will appear here</div>
              </div>
            </div>
          </div>
        </div>
        <div class="modal-footer border-0 pt-2">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
            <i class="fas fa-times me-1"></i>
            Cancel
          </button>
          <button type="button" class="btn btn-danger" id="confirmDeleteBtn">
            <i class="fas fa-trash me-1"></i>
            Delete
          </button>
        </div>
      </div>
    </div>
  </div>
@endsection

@push('css')
  <style>
    .notifications-container {
      max-height: 70vh;
      overflow-y: auto;
    }

    .notification-item {
      border-bottom: 1px solid #e9ecef;
      transition: all 0.2s ease;
      position: relative;
    }

    .notification-item:hover {
      background-color: #f8f9fa;
    }

    /* Unread notifications - White background */
    .notification-item.unread {
      background-color: #ffffff;
    }

    /* Read notifications - Light gray background */
    .notification-item.read {
      background-color: #f1f3f4;
    }

    .notification-avatar {
      position: relative;
    }

    .avatar-circle {
      width: 40px;
      height: 40px;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      font-weight: 600;
      color: white;
      font-size: 16px;
    }

    .bg-success { background-color: #10b981 !important; }
    .bg-info { background-color: #0ea5e9 !important; }
    .bg-primary { background-color: #3b82f6 !important; }
    .bg-warning { background-color: #f59e0b !important; }
    .bg-danger { background-color: #ef4444 !important; }
    .bg-secondary { background-color: #6b7280 !important; }

    .notification-content {
      min-width: 0;
    }

    .notification-header {
      font-size: 14px;
      line-height: 1.4;
    }

    .notification-text {
      font-size: 14px;
      line-height: 1.4;
    }

    .btn-close-notification {
      background: none;
      border: none;
      padding: 8px;
      border-radius: 50%;
      width: 32px;
      height: 32px;
      display: flex;
      align-items: center;
      justify-content: center;
      transition: background-color 0.2s ease;
      opacity: 0.7;
    }

    .btn-close-notification:hover {
      background-color: rgba(0,0,0,0.1);
      opacity: 1;
    }

    .unread-dot {
      position: absolute;
      top: 50%;
      right: 16px;
      transform: translateY(-50%);
      width: 8px;
      height: 8px;
      background-color: #3b82f6;
      border-radius: 50%;
      margin-right: 45px;
    }

    /* Filter dropdown styling */
    .filter-option.active {
      background-color: #3b82f6;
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

    /* Empty state styling */
    .empty-notifications {
      text-align: center;
      padding: 4rem 2rem;
    }

    .empty-notifications i {
      font-size: 3rem;
      color: #9ca3af;
      margin-bottom: 1rem;
    }

    .empty-notifications h6 {
      color: #6b7280;
      margin-bottom: 0.5rem;
    }

    .empty-notifications p {
      color: #9ca3af;
      font-size: 14px;
    }

    /* Delete Modal Styling */
    .notification-preview {
      border: 1px solid #e9ecef;
    }

    .notification-preview .avatar-circle {
      width: 35px;
      height: 35px;
      font-size: 14px;
    }

    .notification-preview .fw-bold {
      font-size: 13px;
    }

    .notification-preview .text-muted {
      font-size: 12px;
    }

    .modal-content {
      border: none;
      box-shadow: 0 10px 40px rgba(0,0,0,0.1);
    }

    .modal-header .modal-title {
      font-weight: 600;
      color: #344767;
    }
  </style>
@endpush

@push('js')
  <script>
    document.addEventListener('DOMContentLoaded', function() {
      let currentFilter = 'all';
      let notificationToDelete = null;
      let itemToDelete = null;

      // Click handlers
      document.addEventListener('click', function(e) {
        // Handle filter clicks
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
        
        // Handle close notification button
        if (e.target.closest('.btn-close-notification')) {
          e.preventDefault();
          e.stopPropagation();
          const button = e.target.closest('.btn-close-notification');
          const notificationId = button.dataset.id;
          const item = button.closest('.notification-item');
          
          // Store the notification data for deletion
          notificationToDelete = notificationId;
          itemToDelete = item;
          
          // Fill modal with notification preview
          fillDeleteModal(item);
          
          // Show the modal
          const modal = new bootstrap.Modal(document.getElementById('deleteNotificationModal'));
          modal.show();
        }
      });

      // Handle confirm delete button in modal
      document.getElementById('confirmDeleteBtn').addEventListener('click', function() {
        if (notificationToDelete && itemToDelete) {
          deleteNotification(notificationToDelete, itemToDelete);
          
          // Hide the modal
          const modal = bootstrap.Modal.getInstance(document.getElementById('deleteNotificationModal'));
          modal.hide();
          
          // Reset variables
          notificationToDelete = null;
          itemToDelete = null;
        }
      });

      function fillDeleteModal(item) {
        // Get notification data
        const userElement = item.querySelector('.notification-header .fw-bold');
        const textElement = item.querySelector('.notification-text');
        const avatarElement = item.querySelector('.avatar-circle');
        const imgElement = item.querySelector('.notification-avatar img');
        
        // Fill preview data
        document.getElementById('previewUser').textContent = userElement ? userElement.textContent : 'System';
        document.getElementById('previewText').textContent = textElement ? textElement.textContent : 'Notification';
        
        // Handle avatar
        const previewAvatar = document.getElementById('previewAvatar');
        if (imgElement) {
          previewAvatar.innerHTML = `<img src="${imgElement.src}" alt="User" class="rounded-circle" width="35" height="35">`;
        } else if (avatarElement) {
          previewAvatar.className = avatarElement.className.replace(/width|height/g, '');
          previewAvatar.textContent = avatarElement.textContent;
        } else {
          previewAvatar.className = 'avatar-circle bg-secondary';
          previewAvatar.innerHTML = '<i class="fas fa-bell"></i>';
        }
      }

      function deleteNotification(notificationId, item) {
        // Remove from UI immediately for better UX
        item.style.transition = 'all 0.3s ease';
        item.style.opacity = '0.5';
        
        fetch(`{{ url('notifications') }}/${notificationId}`, {
          method: 'DELETE',
          headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Content-Type': 'application/json',
            'X-Requested-With': 'XMLHttpRequest'
          }
        })
        .then(response => {
          if (!response.ok) {
            throw new Error('Network response was not ok');
          }
          return response.json();
        })
        .then(data => {
          if (data.success) {
            // Animate removal
            item.style.height = item.offsetHeight + 'px';
            item.offsetHeight; // Force reflow
            item.style.height = '0';
            item.style.padding = '0';
            item.style.margin = '0';
            item.style.borderWidth = '0';
            
            setTimeout(() => {
              item.remove();
              showAlert('Notification deleted successfully', 'success');
              
              // Check if no notifications left
              const remainingNotifications = document.querySelectorAll('.notification-item');
              if (remainingNotifications.length === 0) {
                document.querySelector('.notifications-container').innerHTML = `
                  <div class="empty-notifications">
                    <i class="fas fa-bell-slash"></i>
                    <h6>No Notifications</h6>
                    <p>You're all caught up! New notifications will appear here.</p>
                  </div>
                `;
              }
            }, 300);
          } else {
            // Revert UI changes if server request failed
            item.style.opacity = '1';
            showAlert('Error: ' + (data.message || 'Failed to delete notification'), 'danger');
          }
        })
        .catch(error => {
          console.error('Error deleting notification:', error);
          // Revert UI changes on error
          item.style.opacity = '1';
          showAlert('Error deleting notification', 'danger');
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
