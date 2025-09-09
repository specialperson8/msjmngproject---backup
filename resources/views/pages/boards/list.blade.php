@extends('layouts.app', ['class' => 'g-sidenav-show bg-gray-100'])

@section('content')
  @include('layouts.navbars.auth.topnav', ['title' => ''])
  @include('components.search')
  <div class="container-fluid py-4">
    {{-- Alert --}}
    @include('components.alert')

    {{-- FIXME: Implementasi masih salah. Kayake perlu ganti database --}}
    {{-- Recently Viewed Section --}}
    @if (isset($recently_viewed) && $recently_viewed->count() > 0)
      <div class="row mb-4">
        <div class="col-12">
          <div class="card">
            <div class="card-header pb-0">
              <h6>Recently Viewed</h6>
            </div>
            <div class="card-body">
              <div class="row" id="recently-viewed">
                @foreach ($recently_viewed as $board)
                  <div class="col-xl-3 col-md-6 mb-4">
                    <div class="card board-card h-100" data-project-id="{{ $board->id }}" onclick="openBoard({{ $board->id }})">
                      <div class="card-header board-header {{ $board->image_path ?? 'bg-gradient-primary' }} p-4">
                        <div class="board-pattern"></div>
                      </div>
                      <div class="card-body d-flex flex-column">
                        <h6 class="mb-2">{{ $board->title }}</h6>
                      </div>
                    </div>
                  </div>
                @endforeach
              </div>
            </div>
          </div>
        </div>
      </div>
    @endif

    {{-- My Boards Section --}}
    <div class="row mb-4">
      <div class="col-12">
        <div class="card">
          <div class="card-header pb-0">
            <div class="d-flex justify-content-between align-items-center">
              <h6>My Boards</h6>
              <span class="badge badge-sm bg-gradient-secondary">{{ isset($my_boards) ? $my_boards->count() : 0 }} boards</span>
            </div>
          </div>
          <div class="card-body">
            <div class="row" id="my-boards">
              @if (isset($my_boards))
                @foreach ($my_boards as $board)
                  <div class="col-xl-3 col-md-6 mb-4">
                    <div class="card board-card h-100" data-project-id="{{ $board->id }}" onclick="openBoard({{ $board->id }})">
                      <div class="card-header board-header {{ $board->image_path ?? 'bg-gradient-primary' }} p-4">
                        <div class="board-pattern"></div>
                      </div>
                      <div class="card-body d-flex flex-column">
                        <h6 class="mb-2">{{ $board->title }}</h6>
                        <div class="mt-auto d-flex justify-content-end align-items-center">
                          <button type="button" class="btn btn-sm btn-outline-secondary archive-btn" 
                                  data-board-id="{{ $board->id }}" 
                                  data-board-title="{{ $board->title }}"
                                  onclick="event.stopPropagation(); archiveBoard({{ $board->id }}, '{{ $board->title }}')"
                                  title="Archive Board">
                            <i class="fas fa-archive"></i>
                          </button>
                        </div>
                      </div>
                    </div>
                  </div>
                @endforeach
              @endif

              {{-- Create New Board Card --}}
              <div class="col-xl-3 col-md-6 mb-4">
                <div class="card create-board-card h-100" onclick="openCreateBoardModal()">
                  <div class="card-body d-flex flex-column justify-content-center align-items-center text-center">
                    <div class="icon icon-shape bg-gradient-primary shadow text-center border-radius-md mb-3">
                      <i class="fas fa-plus text-lg opacity-10" aria-hidden="true"></i>
                    </div>
                    <h6 class="text-primary mb-2">Create New Board</h6>
                    <p class="text-sm text-muted mb-0">Start organizing your project</p>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    {{-- Shared Boards Section --}}
    @if (isset($shared_boards) && $shared_boards->count() > 0)
      <div class="row mb-4">
        <div class="col-12">
          <div class="card">
            <div class="card-header pb-0">
              <div class="d-flex justify-content-between align-items-center">
                <h6>Shared with You</h6>
                <span class="badge badge-sm bg-gradient-secondary">{{ $shared_boards->count() }} boards</span>
              </div>
            </div>
            <div class="card-body">
              <div class="row" id="shared-boards">
                @foreach ($shared_boards as $board)
                  <div class="col-xl-3 col-md-6 mb-4">
                    <div class="card board-card h-100" data-project-id="{{ $board->id }}" onclick="openBoard({{ $board->id }})">
                      <div class="card-header board-header {{ $board->image_path ?? 'bg-gradient-primary' }} p-4">
                        <div class="board-pattern"></div>
                      </div>
                      <div class="card-body d-flex flex-column">
                        <h6 class="mb-2">{{ $board->title }}</h6>
                        <div class="mt-auto d-flex justify-content-between align-items-center">
                          <div class="d-flex align-items-center">
                            <i class="fas fa-share-alt text-info me-2"></i>
                            <small class="text-muted">Shared</small>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                @endforeach
              </div>
            </div>
          </div>
        </div>
      </div>
    @endif

  </div>

  {{-- Create Board Modal --}}
  <div class="modal fade" id="createBoardModal" tabindex="-1" aria-labelledby="createBoardModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header bg-primary justify-content-center position-relative">
          <h5 class="modal-title fw-bold text-white" id="createBoardModalLabel">
            Create Board
          </h5>
          <button type="button" class="btn-close text-white position-absolute" style="right: 1rem;" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <form id="createBoardForm">
            <div class="mb-4">
              <label class="fw-bold mb-2">Board Title</label>
              <input type="text" id="boardTitle" name="title" class="form-control" placeholder="Enter board title here..." required>
            </div>
            <div class="mb-4">
              <label class="fw-bold mb-2">Background</label>
              <div class="d-flex flex-wrap gap-2" id="backgroundSelector">
                @foreach (['bg-gradient-primary', 'bg-gradient-secondary', 'bg-gradient-warning', 'bg-gradient-danger', 'bg-gradient-success', 'bg-gradient-info'] as $bg)
                  <button type="button" class="btn {{ $bg }} shadow-none border-0 p-2 background-option {{ $loop->first ? 'selected' : '' }}" style="width: 48px; height: 32px; position: relative;" data-bg="{{ $bg }}" title="{{ $bg }}">
                    <i class="fas fa-check background-check" style="display: {{ $loop->first ? 'block' : 'none' }};"></i>
                  </button>
                @endforeach
              </div>
              <input type="hidden" id="selectedBackground" name="background" value="bg-gradient-primary">
            </div>
            <div class="mb-4">
              <div class="d-flex justify-content-between align-items-center">
                <label class="fw-bold mb-0">Team Members</label>
                <div class="dropdown">
                  <button type="button" class="btn btn-outline-primary btn-sm mt-3 dropdown-toggle" id="membersDropdownBtn" data-bs-toggle="dropdown" aria-expanded="false">
                    <i class="fas fa-user-plus me-1"></i> Add
                  </button>
                  <div class="dropdown-menu p-3" aria-labelledby="membersDropdownBtn" style="width: 300px;" data-bs-auto-close="outside">
                    <div class="mb-3">
                      <input type="text" class="form-control form-control" id="memberSearch" placeholder="Search members">
                    </div>
                    <div class="mb-3">
                      <h6 class="text-dark mb-2">Selected Members</h6>
                      <div id="boardMembers">
                        <p class="text-muted mb-0 text-center py-2">No member</p>
                      </div>
                    </div>
                    <div>
                      <h6 class="text-dark mb-2">Available Users</h6>
                      <div id="availableUsers" style="max-height: 200px; overflow-y: auto;">
                        @if (isset($available_users) && count($available_users) > 0)
                          @foreach ($available_users as $user)
                            <div class="user-item" data-user-id="{{ $user['id'] }}">
                              <img src="{{ $user['image'] }}" alt="{{ $user['name'] }}" class="user-avatar">
                              <div class="user-info flex-grow-1">
                                <h6>{{ $user['name'] }}</h6>
                              </div>
                            </div>
                          @endforeach
                        @else
                          <div class="text-center py-2">
                            <small class="text-muted">No users available</small>
                          </div>
                        @endif
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <div class="border rounded p-3 bg-light min-height-100">
                <div id="selectedMembersDisplay">
                  <div class="text-center text-muted py-3">
                    <p class="mb-0">No members selected</p>
                    <small>Click "Add" to invite team members</small>
                  </div>
                </div>
              </div>
              <input type="hidden" id="selectedMemberIds" name="member_ids" value="">
            </div>
          </form>
        </div>
        <div class="modal-footer border-0">
          <button type="button" class="btn bg-primary text-white w-100 fw-bold" id="createBoardSubmit">
            <i class="fas fa-check me-1"></i> Create Board
          </button>
        </div>
      </div>
    </div>
  </div>

  {{-- Archive Board Confirmation Modal --}}
  <div class="modal fade" id="archiveModal" tabindex="-1" aria-labelledby="archiveModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header bg-danger text-white">
          <h5 class="modal-title fw-bold" id="archiveModalLabel">
            <i class="fas fa-archive me-2"></i>Archive Board
          </h5>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <p class="mb-3">Are you sure you want to archive <strong id="archiveBoardTitle">this board</strong>?</p>
          <div class="alert alert-info">
            <i class="fas fa-info-circle me-2"></i>
            This board will be moved to Archives and will no longer appear in your active boards. You can restore it later from the Archives section.
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
          <button type="button" class="btn btn-danger" id="confirmArchive">
            <i class="fas fa-archive me-1"></i> Archive Board
          </button>
        </div>
      </div>
    </div>
  </div>

@endsection

@push('css')
  <style>
    .board-card {
      cursor: pointer;
      transition: all 0.2s ease;
      border: 2px solid transparent;
    }

    .board-card:hover {
      box-shadow: 0 8px 20px rgba(0, 0, 0, 0.12);
    }

    .board-card .board-header {
      min-height: 120px;
      position: relative;
      border-radius: 0.5rem 0.5rem 0 0;
    }

    .board-card .card-body {
      padding: 1.5rem;
      min-height: 100px;
    }

    .board-card .card-body h6 {
      font-weight: 600;
      margin-bottom: 1rem;
      line-height: 1.4;
    }

    .archive-btn {
      border: none !important;
      background: transparent !important;
      color: #6c757d !important;
      padding: 0.25rem 0.5rem;
      border-radius: 0.375rem;
      transition: all 0.2s ease;
    }

    .archive-btn:hover {
      background: rgba(108, 117, 125, 0.1) !important;
      color: #495057 !important;
      transform: scale(1.1);
    }

    .archive-btn:active {
      transform: scale(0.95);
    }

    .archive-btn i {
      font-size: 0.875rem;
    }

    .create-board-card {
      cursor: pointer;
      transition: all 0.2s ease;
      border: 2px dashed #dee2e6;
      background-color: #ffffff;
      border-radius: 0.5rem;
    }

    .create-board-card:hover {
      background-color: #f8f9fa;
      border-color: #6c757d;
    }

    /* Add Members Modal Styles */
    .background-option {
      min-height: 80px;
      min-width: 120px;
      position: relative;
      cursor: pointer;
    }

    .background-check {
      position: absolute;
      top: 50%;
      left: 50%;
      transform: translate(-50%, -50%);
      color: white;
      font-size: 14px;
      text-shadow: 0 1px 2px rgba(0, 0, 0, 0.5);
      font-weight: bold;
    }

    /* Remove Selected Member Button Styles */
    .remove-selected-member,
    .remove-main-member {
      cursor: pointer;
      font-size: 26px;
      width: 32px;
      height: 32px;
      display: flex;
      align-items: center;
      justify-content: center;
      border-radius: 50%;
      border: none;
      background: #fff;
    }

    /* Member Dropdown Styles */
    .dropdown-menu {
      border: 1px solid #dee2e6;
      box-shadow: 0 4px 16px rgba(0, 0, 0, 0.15);
      z-index: 1050;
    }

    /* Ensure dropdown works within modal */
    .modal .dropdown-menu {
      z-index: 1060;
    }

    .dropdown-toggle::after {
      margin-left: 0.5em;
    }

    .user-item {
      display: flex;
      align-items: center;
      padding: 8px 12px;
      cursor: pointer;
      border-radius: 6px;
    }

    .user-item:hover {
      background-color: #f8f9fa;
      transition: background-color 0.2s ease;
    }

    .user-avatar {
      width: 36px;
      height: 36px;
      border-radius: 50%;
      object-fit: cover;
      margin-right: 12px;
    }

    .user-info h6 {
      margin: 0;
      font-size: 14px;
      font-weight: 600;
      color: #333;
    }

    .user-info small {
      color: #666;
      font-size: 12px;
    }

    .selected-member-item {
      display: flex;
      align-items: center;
      background: white;
      border: 1px solid #dee2e6;
      border-radius: 8px;
      padding: 8px 12px;
      position: relative;
      transition: all 0.2s ease;
    }

    .selected-member-item:hover {
      background-color: #f8f9fa;
    }

    .selected-member-item:hover .remove-member-btn {
      opacity: 1;
      visibility: visible;
    }

    .selected-member-dropdown-item {
      display: flex;
      align-items: center;
      padding: 8px 12px;
      border-radius: 6px;
      transition: background-color 0.2s ease;
      position: relative;
    }

    .selected-member-dropdown-item:hover {
      background-color: #f8f9fa;
    }

    .selected-member-dropdown-item:hover .remove-member-btn {
      opacity: 1;
      visibility: visible;
    }

    .selected-member-avatar {
      width: 30px;
      height: 30px;
      border-radius: 50%;
      object-fit: cover;
      margin-right: 10px;
    }

    .remove-member-btn {
      background: none;
      border: none;
      width: 32px;
      height: 32px;
      border-radius: 6px;
      font-size: 30px;
      cursor: pointer;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    /* Archive Modal Styling */
    #archiveModal .modal-header {
      border-bottom: 1px solid rgba(255, 255, 255, 0.2);
    }

    #archiveModal .modal-body {
      padding: 2rem 1.5rem;
    }

    #archiveModal .modal-footer {
      border-top: 1px solid #dee2e6;
      padding: 1rem 1.5rem;
    }

    #archiveModal .btn-warning {
      background-color: #dc3545;
      border-color: #dc3545;
      color: white;
    }

    #archiveModal .btn-warning:hover {
      background-color: #c82333;
      border-color: #bd2130;
    }

    #archiveModal .alert-info {
      background-color: #e3f2fd;
      border-color: #bbdefb;
      color: #1976d2;
    }
  </style>
@endpush

@push('js')
  <script>
    // Search functionality
    const searchInput = document.getElementById('searchInput');
    if (searchInput) {
      searchInput.addEventListener('input', function(e) {
        const searchTerm = e.target.value.toLowerCase();
        const allCards = document.querySelectorAll('.board-card');

        allCards.forEach(card => {
          const title = card.querySelector('h6');
          if (title) {
            const titleText = title.textContent.toLowerCase();
            card.classList.toggle('hidden', !titleText.includes(searchTerm) && searchTerm !== '');
          }
        });
      });
    }

    // Open board function
    function openBoard(projectId) {
      window.location.href = `{{ url('boards/show') }}/${projectId}`;
    }

    // Archive board function
    function archiveBoard(boardId, boardTitle) {
      // Set data for modal
      document.getElementById('archiveBoardTitle').textContent = boardTitle;
      document.getElementById('confirmArchive').setAttribute('data-board-id', boardId);
      document.getElementById('confirmArchive').setAttribute('data-board-title', boardTitle);
      
      // Show modal
      const modal = new bootstrap.Modal(document.getElementById('archiveModal'));
      modal.show();
    }

    // Helper function to show alerts
    function showAlert(type, message) {
      const alertContainer = document.querySelector('.container-fluid');
      const alertHtml = `
        <div class="alert alert-${type === 'success' ? 'success' : 'danger'} alert-dismissible fade show" role="alert">
          <span class="alert-text">${message}</span>
          <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
      `;
      alertContainer.insertAdjacentHTML('afterbegin', alertHtml);
      
      // Auto dismiss after 5 seconds
      setTimeout(() => {
        const alert = alertContainer.querySelector('.alert');
        if (alert) {
          const bsAlert = new bootstrap.Alert(alert);
          bsAlert.close();
        }
      }, 5000);
    }

    // Open create board modal
    function openCreateBoardModal() {
      const modal = new bootstrap.Modal(document.getElementById('createBoardModal'));
      modal.show();
    }

    // Create board functionality
    document.addEventListener('DOMContentLoaded', function() {
      const createBoardSubmit = document.getElementById('createBoardSubmit');

      // Handle confirm archive button click
      document.getElementById('confirmArchive').addEventListener('click', function() {
        const boardId = this.getAttribute('data-board-id');
        const boardTitle = this.getAttribute('data-board-title');
        
        if (!boardId) return;

        // Show loading state
        this.disabled = true;
        this.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i> Archiving...';

        // Send AJAX request to archive board
        fetch(`{{ url('boards') }}/${boardId}/archive`, {
          method: 'POST',
          headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'X-Requested-With': 'XMLHttpRequest',
            'Content-Type': 'application/json'
          },
          body: JSON.stringify({
            action: 'archive'
          })
        })
        .then(response => response.json())
        .then(data => {
          if (data.success) {
            // Close modal
            const modal = bootstrap.Modal.getInstance(document.getElementById('archiveModal'));
            modal.hide();

            // Get the archive button and board card
            const archiveBtn = document.querySelector(`[data-board-id="${boardId}"]`);
            const boardCard = archiveBtn.closest('.col-xl-3');
            
            // Remove the board card from view with animation
            boardCard.style.transition = 'all 0.3s ease';
            boardCard.style.opacity = '0';
            boardCard.style.transform = 'scale(0.8)';
            
            setTimeout(() => {
              boardCard.remove();
              
              // Update board count
              const myBoardsCount = document.querySelector('.card-header .badge');
              if (myBoardsCount) {
                const currentCount = parseInt(myBoardsCount.textContent.split(' ')[0]);
                myBoardsCount.textContent = `${currentCount - 1} boards`;
              }
              
              // Show success message
              showAlert('success', `Board "${boardTitle}" has been archived successfully!`);
            }, 300);
          } else {
            // Close modal on error
            const modal = bootstrap.Modal.getInstance(document.getElementById('archiveModal'));
            modal.hide();
            showAlert('error', data.message || 'Failed to archive board');
          }
        })
        .catch(error => {
          console.error('Error:', error);
          // Close modal on error
          const modal = bootstrap.Modal.getInstance(document.getElementById('archiveModal'));
          modal.hide();
          showAlert('error', 'An error occurred while archiving the board');
        })
        .finally(() => {
          // Reset button state
          this.disabled = false;
          this.innerHTML = '<i class="fas fa-archive me-1"></i> Archive Board';
        });
      });

      // Get users data from controller (instead of API call)
      let availableUsers = @json($available_users ?? []);
      let selectedMembers = [];

      // Load users when dropdown is shown (Bootstrap event)
      const membersDropdown = document.getElementById('membersDropdownBtn');
      if (membersDropdown) {
        membersDropdown.addEventListener('shown.bs.dropdown', function() {
          renderAvailableUsers();
        });

        // Also render on click as fallback
        membersDropdown.addEventListener('click', function() {
          setTimeout(() => {
            renderAvailableUsers();
          }, 100);
        });

        // Prevent dropdown from closing when clicking inside it
        const dropdownMenu = document.querySelector('#membersDropdownBtn + .dropdown-menu');
        if (dropdownMenu) {
          dropdownMenu.addEventListener('click', function(e) {
            e.stopPropagation();
          });
        }

        // Add click handlers to HTML-rendered users (fallback for any remaining HTML users)
        document.addEventListener('click', function(e) {
          if (e.target.closest('#availableUsers .user-item')) {
            const userItem = e.target.closest('.user-item');
            const userId = parseInt(userItem.dataset.userId);
            const user = availableUsers.find(u => u.id === userId);

            if (user && !selectedMembers.some(member => member.id === userId)) {
              // Add to selected
              selectedMembers.push(user);
              renderAvailableUsers();
              renderSelectedMembers();
              updateHiddenInput();
            }
          }
        });
      }

      // Render available users list (only show non-selected users)
      function renderAvailableUsers() {
        const container = document.getElementById('availableUsers');

        // Filter out already selected users
        const unselectedUsers = availableUsers.filter(user =>
          !selectedMembers.some(member => member.id === user.id)
        );

        if (unselectedUsers.length === 0) {
          container.innerHTML = '<p class="text-muted text-center py-2">No more users available</p>';
          return;
        }

        const userItems = unselectedUsers.map(user => {
          return `
            <div class="user-item" data-user-id="${user.id}">
              <img src="${user.image}" alt="${user.name}" class="user-avatar">
              <div class="user-info flex-grow-1">
                <h6>${user.name}</h6>
              </div>
            </div>
          `;
        }).join('');

        container.innerHTML = userItems;

        // Add click handlers
        container.querySelectorAll('.user-item').forEach(item => {
          item.addEventListener('click', function() {
            const userId = parseInt(this.dataset.userId);
            const user = availableUsers.find(u => u.id === userId);

            // Add to selected
            selectedMembers.push(user);

            renderAvailableUsers();
            renderSelectedMembers();
            updateHiddenInput();
          });
        });
      }

      // Render selected members display
      function renderSelectedMembers() {
        const container = document.getElementById('selectedMembersDisplay');
        const boardMembersContainer = document.getElementById('boardMembers');

        if (selectedMembers.length === 0) {
          container.innerHTML = `
            <div class="text-center text-muted py-3">
              <p class="mb-0">No members selected</p>
              <small>Click "Add" to invite team members</small>
            </div>
          `;
          boardMembersContainer.innerHTML = '<p class="text-muted mb-0 text-center py-2">No member</p>';
          return;
        }

        // Update selected members display with hover functionality
        const selectedItems = selectedMembers.map(member => `
          <div class="selected-member-item" data-user-id="${member.id}" style="cursor: pointer;">
            <img src="${member.image}" alt="${member.name}" class="selected-member-avatar">
            <div class="flex-grow-1">
              <h6 class="mb-0" style="font-size: 13px;">${member.name}</h6>
            </div>
            <button type="button" class="remove-member-btn" data-user-id="${member.id}">
              ×
            </button>
          </div>
        `).join('');

        container.innerHTML = selectedItems;

        // Update board members section in dropdown
        const boardMemberItems = selectedMembers.map(member => `
          <div class="selected-member-dropdown-item" data-user-id="${member.id}" style="cursor: pointer;">
            <img src="${member.image}" alt="${member.name}" class="user-avatar">
            <div class="user-info flex-grow-1">
              <h6>${member.name}</h6>
            </div>
            <button type="button" class="remove-member-btn" data-user-id="${member.id}">×</button>
          </div>
        `).join('');

        boardMembersContainer.innerHTML = boardMemberItems;

        // Add click handlers for entire member item in main display
        container.querySelectorAll('.selected-member-item').forEach(item => {
          item.addEventListener('click', function(e) {
            const userId = parseInt(this.dataset.userId);
            selectedMembers = selectedMembers.filter(member => member.id !== userId);
            renderAvailableUsers();
            renderSelectedMembers();
            updateHiddenInput();
          });
        });

        // Add click handlers for entire member item in dropdown
        boardMembersContainer.querySelectorAll('.selected-member-dropdown-item').forEach(item => {
          item.addEventListener('click', function(e) {
            const userId = parseInt(this.dataset.userId);
            selectedMembers = selectedMembers.filter(member => member.id !== userId);
            renderAvailableUsers();
            renderSelectedMembers();
            updateHiddenInput();
          });
        });

        // Keep the remove button handlers for backwards compatibility (but they're now redundant)
        container.querySelectorAll('.remove-member-btn').forEach(btn => {
          btn.addEventListener('click', function(e) {
            e.stopPropagation();
            const userId = parseInt(this.dataset.userId);
            selectedMembers = selectedMembers.filter(member => member.id !== userId);
            renderAvailableUsers();
            renderSelectedMembers();
            updateHiddenInput();
          });
        });

        boardMembersContainer.querySelectorAll('.remove-member-btn').forEach(btn => {
          btn.addEventListener('click', function(e) {
            e.stopPropagation();
            const userId = parseInt(this.dataset.userId);
            selectedMembers = selectedMembers.filter(member => member.id !== userId);
            renderAvailableUsers();
            renderSelectedMembers();
            updateHiddenInput();
          });
        });
      }

      // Update hidden input with selected member IDs
      function updateHiddenInput() {
        const memberIds = selectedMembers.map(member => member.id).join(',');
        document.getElementById('selectedMemberIds').value = memberIds;
      }

      // Search functionality (only search through available users)
      document.getElementById('memberSearch').addEventListener('input', function(e) {
        const searchTerm = e.target.value.toLowerCase();
        const userItems = document.querySelectorAll('#availableUsers .user-item');

        userItems.forEach(item => {
          const userName = item.querySelector('.user-info h6').textContent.toLowerCase();
          const userEmail = item.querySelector('.user-info small');
          const userEmailText = userEmail ? userEmail.textContent.toLowerCase() : '';
          const matches = userName.includes(searchTerm) || userEmailText.includes(searchTerm);
          item.style.display = matches ? 'flex' : 'none';
        });
      });

      // Background selection functionality
      document.addEventListener('click', function(e) {
        if (e.target.closest('.background-option')) {
          const backgroundBtn = e.target.closest('.background-option');
          const selectedBg = backgroundBtn.dataset.bg;

          // Remove selected class from all options and hide checkmarks
          document.querySelectorAll('.background-option').forEach(btn => {
            btn.classList.remove('selected');
            const checkmark = btn.querySelector('.background-check');
            if (checkmark) {
              checkmark.style.display = 'none';
            }
          });

          // Add selected class to clicked option and show checkmark
          backgroundBtn.classList.add('selected');
          const checkmark = backgroundBtn.querySelector('.background-check');
          if (checkmark) {
            checkmark.style.display = 'block';
          }

          // Update hidden input
          document.getElementById('selectedBackground').value = selectedBg;
        }
      });

      // Create board form submission
      if (createBoardSubmit) {
        createBoardSubmit.addEventListener('click', function(e) {
          e.preventDefault();

          const form = document.getElementById('createBoardForm');
          const formData = new FormData(form);

          // Show loading state
          createBoardSubmit.disabled = true;
          createBoardSubmit.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i> Creating...';

          // Submit via AJAX
          fetch('{{ url('boards') }}', {
              method: 'POST',
              body: formData,
              headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'X-Requested-With': 'XMLHttpRequest'
              }
            })
            .then(response => response.json())
            .then(data => {
              if (data.success) {

                // Close modal
                const modal = bootstrap.Modal.getInstance(document.getElementById('createBoardModal'));
                modal.hide();

                // Reset form and state
                resetForm();

                // Reload page to show new board
                window.location.reload();
              } else {
                alert('Error creating board: ' + data.message);
              }
            })
            .catch(error => {
              console.error('Error:', error);
              alert('An error occurred while creating the board');
            })
            .finally(() => {
              // Reset button state
              createBoardSubmit.disabled = false;
              createBoardSubmit.innerHTML = '<i class="fas fa-check me-1"></i> Create Board';
            });
        });
      }

      // Reset form function
      function resetForm() {
        const form = document.getElementById('createBoardForm');
        form.reset();

        // Reset background selection
        document.querySelectorAll('.background-option').forEach((btn, index) => {
          btn.classList.toggle('selected', index === 0);
          const checkmark = btn.querySelector('.background-check');
          if (checkmark) {
            checkmark.style.display = index === 0 ? 'block' : 'none';
          }
        });
        document.getElementById('selectedBackground').value = 'bg-gradient-primary';

        // Reset members
        selectedMembers = [];
        renderSelectedMembers();
        renderAvailableUsers();
        updateHiddenInput();

        // Clear search
        document.getElementById('memberSearch').value = '';
      }
    });
  </script>
@endpush
