@extends('layouts.app', ['class' => 'g-sidenav-show bg-gray-100'])

@section('content')
  @include('layouts.navbars.auth.topnav', ['title' => ''])
  @include('components.search')
  <div class="container-fluid py-4">
    {{-- Alert --}}
    @include('components.alert')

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
                      <div class="card-header board-header bg-gradient-primary p-4">
                        <div class="board-pattern"></div>
                      </div>
                      <div class="card-body d-flex flex-column">
                        <h6 class="mb-2">{{ $board->title }}</h6>
                        <div class="mt-auto d-flex justify-content-end align-items-center">
                          <i class="fas fa-folder-minus"></i>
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
                      <div class="card-header board-header bg-gradient-primary p-4">
                        <div class="board-pattern"></div>
                      </div>
                      <div class="card-body d-flex flex-column">
                        <h6 class="mb-2">{{ $board->title }}</h6>
                        <div class="mt-auto d-flex justify-content-end align-items-center">
                          <i class="fas fa-folder-minus"></i>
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
                      <div class="card-header board-header bg-gradient-primary p-4">
                        <div class="board-pattern"></div>
                      </div>
                      <div class="card-body d-flex flex-column">
                        <h6 class="mb-2">{{ $board->title }}</h6>
                        <div class="mt-auto d-flex justify-content-between align-items-center">
                          <div class="d-flex align-items-center">
                            <i class="fas fa-share-alt text-info me-2"></i>
                            <small class="text-muted">Shared</small>
                          </div>
                          <i class="fas fa-folder-minus"></i>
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
          <div class="mb-4">
            <label class="fw-bold mb-2">Board Title</label>
            <input type="text" class="form-control" placeholder="Enter board title here...">
          </div>
          <div class="mb-4">
            <label class="fw-bold mb-2">Background</label>
            <div class="d-flex flex-wrap gap-2">
              @foreach (['bg-info', 'bg-secondary', 'bg-warning', 'bg-dark', 'bg-danger', 'bg-success', 'bg-primary', 'bg-gradient-info', 'bg-gradient-success', 'bg-gradient-primary'] as $bg)
                <button type="button" class="btn {{ $bg }} shadow-none border-0 p-2 rounded-circle" style="width: 36px; height: 36px;" data-bg="{{ $bg }}" title="{{ $bg }}"></button>
              @endforeach
            </div>
          </div>
          <div class="mb-4">
            <div class="d-flex justify-content-between align-items-center">
              <label class="fw-bold mb-0">Team Members</label>
              <button type="button" class="btn btn-outline-primary btn-sm mt-3" id="addMemberBtn">
                <i class="fas fa-user-plus me-1"></i> Add
              </button>
            </div>
            <div class="border rounded p-3 bg-light min-height-100">
              <div id="membersContainer">
                <div class="text-center text-muted py-3">
                  <p class="mb-0">No members added yet</p>
                  <small>Click "Add" to invite team members</small>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="modal-footer border-0">
          <button type="button" class="btn bg-primary text-white w-100 fw-bold">
            <i class="fas fa-check me-1"></i> Create Board
          </button>
        </div>
      </div>
    </div>
  </div>
@endsection

@push('css')
  <style>
    /* Board Card Styles */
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

    /* Create New Board Card Hover Effects */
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
  </style>
@endpush

@push('js')
  <script>
    // Search functionality
    document.getElementById('searchInput').addEventListener('input', function(e) {
      const searchTerm = e.target.value.toLowerCase();
      const allCards = document.querySelectorAll('.board-card');

      allCards.forEach(card => {
        const title = card.querySelector('h6');
        if (title) {
          const titleText = title.textContent.toLowerCase();
          if (titleText.includes(searchTerm) || searchTerm === '') {
            card.classList.remove('hidden');
          } else {
            card.classList.add('hidden');
          }
        }
      });
    });

    // Open board function
    function openBoard(projectId) {
      window.location.href = `{{ url('boards/show') }}/${projectId}`;
    }

    // Open create board modal
    function openCreateBoardModal() {
      const modal = new bootstrap.Modal(document.getElementById('createBoardModal'));
      modal.show();
    }

    // Initialize modal features when DOM is ready and on modal show
    document.addEventListener('DOMContentLoaded', function() {
      console.log('DOM Content Loaded - Initializing modal features');

      // Also reinitialize when modal is shown
      const createBoardModal = document.getElementById('createBoardModal');
      if (createBoardModal) {
        createBoardModal.addEventListener('shown.bs.modal', function() {
          console.log('Modal shown - Reinitializing features');
          setTimeout(initializeModalFeatures, 200);
        });

        createBoardModal.addEventListener('show.bs.modal', function() {
          console.log('Modal about to show - Preparing features');
          setTimeout(initializeModalFeatures, 100);
        });
      }

      // Initial setup
      setTimeout(initializeModalFeatures, 500);
    });

    // Initialize modal features
    function initializeModalFeatures() {
      console.log('=== Initializing modal features ===');

      // Background color selection functionality
      const colorOptions = document.querySelectorAll('.bg-color-option');
      const selectedColorInput = document.getElementById('selectedColor');

      console.log('Found color options:', colorOptions.length);
      console.log('Selected color input:', selectedColorInput);

      if (colorOptions.length > 0) {
        colorOptions.forEach((option, index) => {
          // Remove existing event listeners by cloning
          const newOption = option.cloneNode(true);
          option.parentNode.replaceChild(newOption, option);

          // Add fresh event listener
          newOption.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();

            console.log('Color clicked:', this.dataset.color);

            // Remove selected class from all options
            document.querySelectorAll('.bg-color-option').forEach(opt => {
              opt.classList.remove('selected');
            });

            // Add selected class to clicked option
            this.classList.add('selected');

            // Update hidden input
            if (selectedColorInput) {
              selectedColorInput.value = this.dataset.color;
              console.log('Color value updated to:', selectedColorInput.value);
            }
          });

          // Visual feedback
          newOption.addEventListener('mouseenter', function() {
            if (!this.classList.contains('selected')) {
              this.style.transform = 'scale(1.05)';
              this.style.boxShadow = '0 4px 8px rgba(0, 0, 0, 0.25)';
            }
          });

          newOption.addEventListener('mouseleave', function() {
            if (!this.classList.contains('selected')) {
              this.style.transform = 'scale(1)';
              this.style.boxShadow = 'none';
            }
          });

          console.log(`Color option ${index + 1} initialized:`, newOption.dataset.color);
        });

        console.log('All color options initialized successfully');
      } else {
        console.error('No color options found!');
      }

      // Member management functionality
      const addMemberBtn = document.getElementById('addMemberBtn');
      const membersList = document.getElementById('membersList');
      let memberCount = 0;

      if (addMemberBtn) {
        // Remove existing event listener
        const newAddMemberBtn = addMemberBtn.cloneNode(true);
        addMemberBtn.parentNode.replaceChild(newAddMemberBtn, addMemberBtn);

        newAddMemberBtn.addEventListener('click', function(e) {
          e.preventDefault();
          const memberEmail = prompt('Enter member email:');
          if (memberEmail && memberEmail.trim()) {
            addMember(memberEmail.trim());
          }
        });

        console.log('Add member button initialized');
      }

      function addMember(email) {
        memberCount++;
        const memberItem = document.createElement('div');
        memberItem.className = 'member-item';
        memberItem.innerHTML = `
            ${email}
            <span class="remove-member" onclick="removeMember(this)">&times;</span>
            <input type="hidden" name="members[]" value="${email}">
        `;
        if (membersList) {
          membersList.appendChild(memberItem);
        }
      }

      window.removeMember = function(element) {
        element.parentElement.remove();
        memberCount--;
      };

      console.log('=== Modal features initialization complete ===');
    }

    // Create board form submission
    document.addEventListener('DOMContentLoaded', function() {
      const createBoardForm = document.getElementById('createBoardForm');

      if (createBoardForm) {
        createBoardForm.addEventListener('submit', function(e) {
          e.preventDefault();

          console.log('Form submitted');

          // Get form data
          const formData = new FormData(this);

          // Add selected background color to form data
          const selectedColorInput = document.getElementById('selectedColor');
          const selectedColor = selectedColorInput ? selectedColorInput.value : 'emerald';
          formData.set('background_color', selectedColor);

          // Get board name
          const boardName = document.getElementById('boardName').value;
          if (!boardName || boardName.trim() === '') {
            showAlert('Please enter a board title', 'danger');
            return;
          }

          // Set default values for required fields
          formData.set('name', boardName.trim());
          formData.set('description', formData.get('description') || '');
          formData.set('year', formData.get('year') || '{{ date('Y') }}');
          formData.set('department', formData.get('department') || 'general');

          // Add members if any
          const memberInputs = document.querySelectorAll('#membersList input[name="members[]"]');
          memberInputs.forEach((input, index) => {
            formData.append(`members[${index}]`, input.value);
          });

          console.log('Submitting form with data:');
          console.log('- Board name:', boardName);
          console.log('- Selected color:', selectedColor);
          console.log('- Description:', formData.get('description'));
          console.log('- Year:', formData.get('year'));
          console.log('- Department:', formData.get('department'));

          // Show loading state
          const submitBtn = this.querySelector('button[type="submit"]');
          const originalText = submitBtn.innerHTML;
          submitBtn.innerHTML = 'Creating...';
          submitBtn.disabled = true;

          // Get CSRF token
          const csrfToken = document.querySelector('meta[name="csrf-token"]');
          if (!csrfToken) {
            console.error('CSRF token not found');
            showAlert('Security token missing. Please refresh the page.', 'danger');
            submitBtn.innerHTML = originalText;
            submitBtn.disabled = false;
            return;
          }

          // Debug: Log all form data
          console.log('=== Form Data Debug ===');
          for (let pair of formData.entries()) {
            console.log(pair[0] + ': ' + pair[1]);
          }
          console.log('======================');

          fetch('{{ url('msbrd') }}', {
              method: 'POST',
              body: formData,
              headers: {
                'X-CSRF-TOKEN': csrfToken.getAttribute('content'),
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
              }
            })
            .then(response => {
              console.log('Response status:', response.status);
              console.log('Response headers:', response.headers);
              console.log('Response ok:', response.ok);

              if (!response.ok) {
                // Try to get error details from response
                return response.text().then(text => {
                  console.error('Response text:', text);
                  throw new Error(`HTTP error! status: ${response.status} - ${text.substring(0, 200)}`);
                });
              }

              const contentType = response.headers.get('content-type');
              if (contentType && contentType.includes('application/json')) {
                return response.json();
              } else {
                return response.text().then(text => {
                  console.error('Non-JSON response:', text);
                  throw new Error('Server returned non-JSON response');
                });
              }
            })
            .then(data => {
              console.log('Response data:', data);

              if (data.success) {
                showAlert('Board created successfully!', 'success');

                // Close modal
                const modalInstance = bootstrap.Modal.getInstance(document.getElementById('createBoardModal'));
                if (modalInstance) {
                  modalInstance.hide();
                }

                // Add new board to the grid
                if (data.board) {
                  addNewBoardToGrid(data.board);
                }

                // Reset form
                createBoardForm.reset();
                resetModalForm();

                // Reload page to show new board
                setTimeout(() => {
                  window.location.reload();
                }, 1000);

              } else {
                showAlert(data.message || 'Error creating board', 'danger');
                console.error('Server error:', data);
              }
            })
            .catch(error => {
              console.error('Fetch error:', error);
              showAlert('Error creating board: ' + error.message, 'danger');
            })
            .finally(() => {
              // Reset button state
              submitBtn.innerHTML = originalText;
              submitBtn.disabled = false;
            });
        });
      }
    });

    // Reset modal form
    function resetModalForm() {
      // Reset color selection to default (emerald)
      document.querySelectorAll('.bg-color-option').forEach(opt => opt.classList.remove('selected'));
      const emeraldOption = document.querySelector('.bg-color-option[data-color="emerald"]');
      if (emeraldOption) {
        emeraldOption.classList.add('selected');
      }
      document.getElementById('selectedColor').value = 'emerald';

      // Clear members list
      document.getElementById('membersList').innerHTML = '';

      // Reinitialize modal features for fresh event listeners
      setTimeout(initializeModalFeatures, 100);
    }

    // Add new board to grid
    function addNewBoardToGrid(board) {
      console.log('Adding new board to grid:', board);

      const myBoardsGrid = document.getElementById('my-boards');
      if (!myBoardsGrid) {
        console.error('My boards grid not found');
        return;
      }

      const createCard = myBoardsGrid.querySelector('.create-board-card');
      if (!createCard) {
        console.error('Create board card not found');
        return;
      }

      const createCardContainer = createCard.closest('.col-xl-3');
      if (!createCardContainer) {
        console.error('Create card container not found');
        return;
      }

      // Color mapping for gradient classes
      const colorMapping = {
        'emerald': 'success',
        'cyan': 'info',
        'yellow': 'warning',
        'gray': 'secondary',
        'rose': 'danger',
        'red': 'danger',
        'purple': 'primary',
        'sky': 'info',
        'lime': 'success',
        'blue': 'primary'
      };

      const gradientClass = colorMapping[board.background_color] || 'primary';

      const newBoardHtml = `
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card board-card h-100 new-board" data-project-id="${board.id}" onclick="openBoard(${board.id})">
                <div class="card-header board-header bg-gradient-${gradientClass} p-3">
                    <div class="board-pattern"></div>
                </div>
                <div class="card-body d-flex flex-column">
                    <h6 class="mb-2">${board.name}</h6>
                    <p class="text-sm text-muted mb-3 flex-grow-1">${board.description || 'No description'}</p>
                    <div class="d-flex justify-content-between align-items-center">
                        <div class="d-flex align-items-center">
                            <span class="badge badge-sm bg-gradient-success me-2">Active</span>
                            <small class="text-muted">0 tasks</small>
                        </div>
                        <i class="fas fa-arrow-right text-primary"></i>
                    </div>
                </div>
            </div>
        </div>
    `;

      createCardContainer.insertAdjacentHTML('beforebegin', newBoardHtml);

      // Update board count
      const boardCountBadge = document.querySelector('#my-boards').closest('.card').querySelector('.badge');
      if (boardCountBadge) {
        const currentCount = parseInt(boardCountBadge.textContent) || 0;
        boardCountBadge.textContent = `${currentCount + 1} boards`;
      }

      console.log('New board added to grid successfully');
    }

    // Show alert function
    function showAlert(message, type) {
      console.log('Showing alert:', type, message);

      // Remove existing alerts
      const existingAlerts = document.querySelectorAll('.alert');
      existingAlerts.forEach(alert => alert.remove());

      const alertDiv = document.createElement('div');
      alertDiv.className = `alert alert-${type} alert-dismissible fade show`;
      alertDiv.style.position = 'fixed';
      alertDiv.style.top = '20px';
      alertDiv.style.right = '20px';
      alertDiv.style.zIndex = '9999';
      alertDiv.style.minWidth = '300px';
      alertDiv.innerHTML = `
        <strong>${type === 'success' ? 'Success!' : 'Error!'}</strong> ${message}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    `;

      document.body.appendChild(alertDiv);

      // Auto remove after 5 seconds
      setTimeout(() => {
        if (alertDiv.parentNode) {
          alertDiv.remove();
        }
      }, 5000);
    }
  </script>
@endpush
