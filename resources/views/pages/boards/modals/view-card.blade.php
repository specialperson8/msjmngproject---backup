{{-- View Card Modal --}}
<div class="modal fade" id="viewCardModal" tabindex="-1" aria-labelledby="viewCardModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-xl" id="viewCardModalDialog">
    <div class="modal-content position-relative view-card-modal-content" id="viewCardModalContent">
      {{-- Loading Overlay - Covers entire modal --}}
      <div id="cardModalLoading" class="loading-overlay d-none">
        <div class="loading-content">
          <div class="spinner-border text-primary" role="status">
            <span class="visually-hidden">Loading...</span>
          </div>
        </div>
      </div>

      <div class="modal-header bg-primary justify-content-center position-relative">
        <h5 class="modal-title fw-bold text-white" id="viewCardModalLabel">
          View Card
        </h5>
        <button type="button" class="btn-close text-white position-absolute" style="right: 1rem;" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body p-0">

        {{-- Main Content --}}
        <div id="cardModalContent" class="row g-0">
          {{-- Left Column - Card Details --}}
          <div class="col-md-7 p-4">
            <div class="mb-4">
              <h6 class="text-center view-card-priority" id="cardPriority" style="background: #1890FF; color: #ffffff;">NORMAL</h6>
            </div>
            <div class="mb-4">
              <h5 class="w-bold ms-1 mb-2 text-uppercase" id="cardUser">User</h5>
              <textarea class="view-card-title-input mb-2" rows="2" id="cardTitle">Description</textarea>
            </div>
            <div class="mb-4">
              <div class="row">
                <div class="col-md-4">
                  <label class="fw-bold mb-2">Created At</label>
                  <div class="input-group">
                    <input type="date" class="form-control view-card-form-input" id="cardCreatedAt" disabled>
                  </div>
                </div>
                <div class="col-md-4">
                  <label class="fw-bold mb-2">Due Date</label>
                  <div class="input-group">
                    <input type="date" class="form-control view-card-form-input" id="cardDueDate">
                  </div>
                </div>
                <div class="col-md-4">
                  <label class="fw-bold mb-2">Set Reminder</label>
                  <div class="dropdown">
                    <button class="btn btn-outline-primary btn-sm dropdown-toggle w-100 view-card-action-btn" type="button" id="reminderDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                      None
                    </button>
                    <ul class="dropdown-menu w-100 view-card-dropdown-menu" aria-labelledby="reminderDropdown">
                      <li><a class="dropdown-item view-card-dropdown-item" href="#" onclick="setReminder('None')">None</a></li>
                      <li><a class="dropdown-item view-card-dropdown-item" href="#" onclick="setReminder('15 minutes before')">15 minutes before</a></li>
                      <li><a class="dropdown-item view-card-dropdown-item" href="#" onclick="setReminder('30 minutes before')">30 minutes before</a></li>
                      <li><a class="dropdown-item view-card-dropdown-item" href="#" onclick="setReminder('1 hour before')">1 hour before</a></li>
                      <li><a class="dropdown-item view-card-dropdown-item" href="#" onclick="setReminder('1 day before')">1 day before</a></li>
                      <li><a class="dropdown-item view-card-dropdown-item" href="#" onclick="setReminder('1 week before')">1 week before</a></li>
                    </ul>
                  </div>
                </div>
              </div>
            </div>
            <div class="mb-4">
              {{-- TODO: ganti pake summernote text editor  --}}
              <label class="fw-bold mb-2">Description</label>
              <textarea class="form-control view-card-form-input" rows="3" id="cardDescription" placeholder="Enter card description here..."></textarea>
            </div>
            <div class="mb-4">
              <div class="d-flex justify-content-between align-items-center">
                <label class="fw-bold mb-0">Attachments</label>
                <div class="attachment-dropdown">
                  <button type="button" class="btn btn-outline-primary btn-sm mt-3 dropdown-toggle" id="cardAttachmentsDropdownBtn" data-bs-toggle="dropdown" aria-expanded="false">
                    <i class="fas fa-paperclip me-1"></i> Add
                  </button>
                  <div class="dropdown-menu p-3 pb-0" aria-labelledby="cardAttachmentsDropdownBtn" style="width: 350px;" data-bs-auto-close="outside">
                    <div class="mb-3">
                      <h6 class="text-dark mb-2">Attach a file from your computer</h6>
                      <input type="file" class="form-control" id="cardAttachmentInput">
                    </div>
                    <div class="mb-3">
                      <h6 class="text-dark mb-2">Paste a link</h6>
                      <input type="text" class="form-control" id="cardLinkInput" placeholder="Paste a new link">
                    </div>
                    <div class="mb-3">
                      <h6 class="text-dark mb-2">Display text</h6>
                      <input type="text" class="form-control" id="displayInput" placeholder="Text to display">
                    </div>
                    <div class="d-flex justify-content-end mt-3">
                      <button type="button" class="btn btn-primary btn-sm">Insert</button>
                    </div>
                  </div>
                </div>
              </div>
              <div id="viewCardAttachmentsContainer">
                <div class="text-center text-muted py-3">
                  <p class="mb-0">No attachments added yet</p>
                  <small>Click "Add" to attach files</small>
                </div>
              </div>
            </div>
            <div class="mb-4">
              <div class="d-flex justify-content-between align-items-center">
                <label class="fw-bold mb-0">Team Members</label>
                <div class="member-dropdown">
                  <button type="button" class="btn btn-outline-primary btn-sm mt-3 dropdown-toggle" id="viewCardMembersDropdownBtn" data-bs-toggle="dropdown" aria-expanded="false">
                    <i class="fas fa-user-plus me-1"></i> Add
                  </button>
                  <div class="dropdown-menu p-3" aria-labelledby="viewCardMembersDropdownBtn" style="width: 350px;" data-bs-auto-close="outside">
                    <div class="mb-3">
                      <input type="text" class="form-control form-control" id="viewCardMemberSearch" placeholder="Search members">
                    </div>
                    <div class="mb-3">
                      <h6 class="text-dark mb-2">Selected members</h6>
                      <div id="viewCardBoardMembers">
                        <p class="text-muted mb-0 text-center py-2">No members</p>
                      </div>
                    </div>
                    <div>
                      <h6 class="text-dark mb-2">Available board members</h6>
                      <div id="viewCardAvailableUsers">
                        <div class="text-center py-2">
                          <small class="text-muted">Loading members...</small>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <div id="viewCardMembersContainer">
                <div class="text-center text-muted py-3">
                  <p class="mb-0">No members added yet</p>
                  <small>Click "Add" to invite team members</small>
                </div>
              </div>
              <input type="hidden" id="viewCardSelectedMemberIds" name="view_card_member_ids" value="">
            </div>
          </div>

          {{-- Right Column - Comments and Activities --}}
          <div class="col-md-5">
            <div class="bg-light h-100 p-4 d-flex flex-column view-card-comments-section">
              {{-- Comments Section --}}
              <div class="mb-4 flex-grow-1">
                <h6 class="fw-bold mb-2 view-card-section-title">Comments and Activities</h6>
                <div class="mb-3">
                  <input type="text" class="form-control view-card-form-input" placeholder="Write a comment...">
                </div>

                {{-- Comments and Activities Feed --}}
                <div class="comments-feed" style="max-height: 400px; overflow-y: auto;">
                  <div class="comment-item mb-3">
                    <div class="d-flex align-items-start">
                      <img src="https://placehold.co/200x200/png" class="view-card-avatar me-2" style="width: 32px; height: 32px;" alt="Juan Kody Leondro">
                      <div class="flex-grow-1">
                        <div class="d-flex align-items-center mb-1">
                          <small class="fw-bold me-2">Juan Kody Leondro</small>
                          <small class="text-muted">05 July 2025, 19:00</small>
                        </div>
                        <div class="comment-bubble bg-white p-2 view-card-comment-bubble">
                          <small>Oke sudah di kerjakan semuanya</small>
                        </div>
                      </div>
                    </div>
                  </div>

                  {{-- Activity Item --}}
                  <div class="activity-item mb-3">
                    <div class="d-flex align-items-start">
                      <img src="https://placehold.co/200x200/png" class="view-card-avatar me-2" style="width: 32px; height: 32px;" alt="Juan Kody Leondro">
                      <div class="flex-grow-1">
                        <div class="activity-text">
                          <small class="fw-bold">Juan Kody Leondro</small>
                          <small>added this card to</small>
                          <small class="fw-bold">To Do</small>
                        </div>
                        <small class="text-muted">05 July 2025, 16:00</small>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
</div>

<style>
  /* Modal Content Customizations */
  .view-card-modal-content {
    border: none;
  }

  .view-card-form-input {
    border-radius: 6px !important;
  }

  .view-card-action-btn {
    border-radius: 6px !important;
  }

  .view-card-content-container {
    border-radius: 8px !important;
  }

  .view-card-dropdown-menu {
    border-radius: 8px !important;
    border: 1px solid rgba(0, 0, 0, 0.1);
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
    font-size: 0.875rem;
  }

  .view-card-dropdown-item {
    border-radius: 6px !important;
    font-size: 0.875rem;
  }

  .view-card-priority {
    border-radius: 8px !important;
    padding: 6px 12px;
    display: inline-block;
    width: 100%;
    font-size: 11px;
    font-weight: bold;
  }

  .view-card-title-input {
    border: 1px solid transparent;
    background: transparent;
    font-size: 24px;
    font-weight: bold !important;
    outline: none;
    width: 100%;
    border-radius: 6px !important;
    box-sizing: border-box;
    resize: none;
    min-height: 40px;
    max-height: 400px;
    overflow-y: hidden !important;
    overflow-x: hidden !important;
    padding: 6px 2px;
    line-height: 1.2;
    word-wrap: break-word;
    overflow-wrap: break-word;
    white-space: pre-wrap;
  }

  .view-card-title-input:focus {
    border: 1px solid #1e8c94;
    background: #fff;
  }

  .view-card-section-title {
    border-radius: 8px !important;
    padding: 8px 12px;
    background: rgba(255, 255, 255, 0.1);
    display: inline-block;
    margin-bottom: 12px;
  }

  .view-card-comments-section {
    border-bottom-right-radius: 8px !important;
  }

  .view-card-comment-bubble {
    border-radius: 8px !important;
    display: inline-block;
  }

  .view-card-avatar {
    border-radius: 50% !important;
  }

  .user-avatar {
    border-radius: 50% !important;
  }

  .selected-member-avatar {
    border-radius: 50% !important;
  }

  .selected-member-item,
  .selected-member-dropdown-item {
    border-radius: 8px !important;
  }

  .remove-member-btn {
    border-radius: 6px !important;
  }

  .user-item {
    border-radius: 6px !important;
  }

  .modal-loading {
    transition: all 0.3s ease-in-out;
    overflow: hidden;
  }

  .modal-loaded {
    transition: all 0.3s ease-in-out;
  }

  .loading-overlay {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(255, 255, 255, 1);
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    z-index: 1060;
    border-radius: 8px;
  }

  .loading-content {
    text-align: center;
    padding: 2rem;
  }

  .loading-content .spinner-border {
    width: 3rem;
    height: 3rem;
  }

  .loading-content p {
    margin-top: 1rem;
    font-size: 0.9rem;
    color: #6c757d;
  }

  /* Content transitions */
  #cardModalContent {
    transition: opacity 0.3s ease;
  }

  #cardModalContent .content-loading {
    opacity: 01;
    pointer-events: none;
  }

  /* Ensure modal content is positioned for overlay */
  #viewCardModalContent {
    position: relative;
  }

  #viewCardModal .dropdown-toggle {
    width: 112px;
  }

  #viewCardModal .dropdown-toggle::after {
    display: none !important;
  }
</style>

<script>
  // Function to open the view card modal
  function openViewCardModal(taskId = null) {
    const modal = new bootstrap.Modal(document.getElementById('viewCardModal'));

    if (taskId) {
      // Show the modal first
      modal.show();

      // Show loading state and hide content
      document.getElementById('cardModalLoading').classList.remove('d-none');
      document.getElementById('cardModalContent').classList.add('loading');

      // Reset form fields to empty state to prevent showing old data
      document.getElementById('cardUser').textContent = '';
      document.getElementById('cardTitle').value = '';
      document.getElementById('cardDescription').value = '';
      document.getElementById('cardCreatedAt').value = '';
      document.getElementById('cardDueDate').value = '';

      // Create URL with card_id parameter
      const url = new URL(window.location.href);
      url.searchParams.set('card_id', taskId);

      // Fetch card data via AJAX
      fetch(url.toString(), {
          method: 'GET',
          headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'Content-Type': 'application/json',
          }
        })
        .then(response => response.json())
        .then(data => {
          if (data.success) {
            const card = data.card;

            // Populate modal with card data
            document.getElementById('cardUser').textContent = card.user_create;
            document.getElementById('cardTitle').value = card.title;
            document.getElementById('cardTitle').setAttribute('data-original-title', card.title);
            document.getElementById('cardDescription').value = card.description || '';
            document.getElementById('cardDescription').setAttribute('data-original-description', card.description || '');
            document.getElementById('cardCreatedAt').value = card.created_at;
            document.getElementById('cardDueDate').value = card.due_date || '';

            // Update priority badge
            const priorityElement = document.getElementById('cardPriority');
            priorityElement.textContent = card.priority_text;

            // Set priority colors based on the same logic as in show.blade.php
            if (card.priority_color === 'red') {
              priorityElement.style.background = '#FF4D4F';
              priorityElement.style.color = '#ffffff';
            } else {
              priorityElement.style.background = '#1890FF';
              priorityElement.style.color = '#ffffff';
            }

            // Update modal title to show list title
            document.getElementById('viewCardModalLabel').textContent = card.list_title;

            // Load existing card members (always initialize, even if empty)
            if (typeof window.viewCardSelectedMembers !== 'undefined') {
              // Clear current selection
              window.viewCardSelectedMembers.length = 0;

              // Add existing members if available
              if (card.members && Array.isArray(card.members)) {
                console.log('Loading card members from database:', card.members);
                card.members.forEach(member => {
                  window.viewCardSelectedMembers.push({
                    id: member.id,
                    name: member.name,
                    email: member.email,
                    image: member.image
                  });
                });
              } else {
                console.log('No members found in card data or members is not an array:', card.members);
              }

              // Update displays
              if (typeof window.renderViewCardSelectedMembers === 'function') {
                window.renderViewCardSelectedMembers();
              }
              if (typeof window.updateViewCardMemberHiddenInput === 'function') {
                window.updateViewCardMemberHiddenInput();
              }
            }

            console.log('Card data loaded successfully:', card);

            // Hide loading and show content with smooth transition
            setTimeout(() => {
              document.getElementById('cardModalLoading').classList.add('d-none');
              document.getElementById('cardModalContent').classList.remove('loading');
            }, 300); // Small delay to ensure smooth transition

          } else {
            console.error('Failed to load card data');
            // Hide loading and show error state
            document.getElementById('cardModalLoading').classList.add('d-none');
            document.getElementById('cardModalContent').classList.remove('loading');
            // Show error in modal
            document.getElementById('cardUser').textContent = 'Error loading data';
            document.getElementById('cardTitle').value = 'Error loading card details';
          }
        })
        .catch(error => {
          console.error('Error loading card data:', error);
          // Hide loading and show error state
          document.getElementById('cardModalLoading').classList.add('d-none');
          document.getElementById('cardModalContent').classList.remove('loading');
          // Show error in modal
          document.getElementById('cardUser').textContent = 'Error loading data';
          document.getElementById('cardTitle').value = 'Error loading card details';
        });
    } else {
      modal.show();
    }
  }

  // Initialize view card member selection functionality
  function initializeViewMemberSelection() {
    // Get users data from board (same as card creation)
    let viewCardAvailableUsers = @json($available_users ?? []);
    let viewCardSelectedMembers = [];

    // Load users when dropdown is shown (Bootstrap event)
    const viewCardMembersDropdown = document.getElementById('viewCardMembersDropdownBtn');
    if (viewCardMembersDropdown) {
      viewCardMembersDropdown.addEventListener('shown.bs.dropdown', function() {
        renderViewCardAvailableUsers();
      });

      // Also render on click as fallback
      viewCardMembersDropdown.addEventListener('click', function() {
        setTimeout(() => {
          renderViewCardAvailableUsers();
        }, 100);
      });

      // Prevent dropdown from closing when clicking inside it
      const dropdownMenu = document.querySelector('#viewCardMembersDropdownBtn + .dropdown-menu');
      if (dropdownMenu) {
        dropdownMenu.addEventListener('click', function(e) {
          e.stopPropagation();
        });
      }

      // Add click handlers to HTML-rendered users (fallback for any remaining HTML users)
      document.addEventListener('click', function(e) {
        if (e.target.closest('#viewCardAvailableUsers .user-item')) {
          const userItem = e.target.closest('.user-item');
          const userId = parseInt(userItem.dataset.userId);
          const user = viewCardAvailableUsers.find(u => u.id === userId);

          if (user && !viewCardSelectedMembers.some(member => member.id === userId)) {
            // Add to selected
            viewCardSelectedMembers.push(user);
            renderViewCardAvailableUsers();
            renderViewCardSelectedMembers();
            updateViewCardMemberHiddenInput();
          }
        }
      });
    }

    // Render available users list (only show non-selected users)
    function renderViewCardAvailableUsers() {
      const container = document.getElementById('viewCardAvailableUsers');

      // Filter out already selected users
      const unselectedUsers = viewCardAvailableUsers.filter(user =>
        !viewCardSelectedMembers.some(member => member.id === user.id)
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
                <small>${user.email}</small>
              </div>
            </div>
          `;
      }).join('');

      container.innerHTML = userItems;

      // Add click handlers
      container.querySelectorAll('.user-item').forEach(item => {
        item.addEventListener('click', function() {
          const userId = parseInt(this.dataset.userId);
          const user = viewCardAvailableUsers.find(u => u.id === userId);

          // Add to selected
          viewCardSelectedMembers.push(user);

          renderViewCardAvailableUsers();
          renderViewCardSelectedMembers();
          updateViewCardMemberHiddenInput();
        });
      });
    }

    // Render selected members display
    function renderViewCardSelectedMembers() {
      const container = document.getElementById('viewCardMembersContainer');
      const boardMembersContainer = document.getElementById('viewCardBoardMembers');

      if (viewCardSelectedMembers.length === 0) {
        container.innerHTML = `
            <div class="text-center text-muted py-3">
              <p class="mb-0">No members added yet</p>
              <small>Click "Add" to invite team members</small>
            </div>
          `;
        boardMembersContainer.innerHTML = '<p class="text-muted mb-0 text-center py-2">No members</p>';
        return;
      }

      // Update selected members display with hover functionality
      const selectedItems = viewCardSelectedMembers.map(member => `
          <div class="selected-member-item" data-user-id="${member.id}">
            <img src="${member.image}" alt="${member.name}" class="selected-member-avatar">
          </div>
        `).join('');

      container.innerHTML = selectedItems;

      // Update board members section in dropdown
      const boardMemberItems = viewCardSelectedMembers.map(member => `
          <div class="selected-member-dropdown-item" data-user-id="${member.id}">
            <img src="${member.image}" alt="${member.name}" class="user-avatar">
            <div class="user-info flex-grow-1">
              <h6>${member.name}</h6>
            </div>
            <button type="button" class="remove-member-btn" data-user-id="${member.id}">×</button>
          </div>
        `).join('');

      boardMembersContainer.innerHTML = boardMemberItems;

      // Add click handlers for entire member item in dropdown
      boardMembersContainer.querySelectorAll('.selected-member-dropdown-item').forEach(item => {
        item.addEventListener('click', function(e) {
          const userId = parseInt(this.dataset.userId);
          viewCardSelectedMembers = viewCardSelectedMembers.filter(member => member.id !== userId);
          renderViewCardAvailableUsers();
          renderViewCardSelectedMembers();
          updateViewCardMemberHiddenInput();
        });
      });

      // Keep the remove button handlers for backwards compatibility
      container.querySelectorAll('.remove-member-btn').forEach(btn => {
        btn.addEventListener('click', function(e) {
          e.stopPropagation();
          const userId = parseInt(this.dataset.userId);
          viewCardSelectedMembers = viewCardSelectedMembers.filter(member => member.id !== userId);
          renderViewCardAvailableUsers();
          renderViewCardSelectedMembers();
          updateViewCardMemberHiddenInput();
        });
      });

      boardMembersContainer.querySelectorAll('.remove-member-btn').forEach(btn => {
        btn.addEventListener('click', function(e) {
          e.stopPropagation();
          const userId = parseInt(this.dataset.userId);
          viewCardSelectedMembers = viewCardSelectedMembers.filter(member => member.id !== userId);
          renderViewCardAvailableUsers();
          renderViewCardSelectedMembers();
          updateViewCardMemberHiddenInput();
        });
      });
    }

    // Update hidden input with selected member IDs
    function updateViewCardMemberHiddenInput() {
      const memberIds = viewCardSelectedMembers.map(member => member.id).join(',');
      document.getElementById('viewCardSelectedMemberIds').value = memberIds;

      // Trigger auto-save if we have a global auto-save function
      if (typeof window.autoSaveViewCardMembers === 'function') {
        window.autoSaveViewCardMembers(memberIds);
      }
    }

    // Make the function globally accessible for auto-save
    window.updateViewCardMemberHiddenInput = updateViewCardMemberHiddenInput;
    window.viewCardSelectedMembers = viewCardSelectedMembers;
    window.renderViewCardSelectedMembers = renderViewCardSelectedMembers;

    // Search functionality (only search through available users)
    document.getElementById('viewCardMemberSearch').addEventListener('input', function(e) {
      const searchTerm = e.target.value.toLowerCase();
      const userItems = document.querySelectorAll('#viewCardAvailableUsers .user-item');

      userItems.forEach(item => {
        const userName = item.querySelector('.user-info h6').textContent.toLowerCase();
        const userEmail = item.querySelector('.user-info small');
        const userEmailText = userEmail ? userEmail.textContent.toLowerCase() : '';
        const matches = userName.includes(searchTerm) || userEmailText.includes(searchTerm);
        item.style.display = matches ? 'flex' : 'none';
      });
    });

    // Clear search when modal is closed
    document.getElementById('viewCardModal').addEventListener('hidden.bs.modal', function() {
      document.getElementById('viewCardMemberSearch').value = '';
    });
  }

  // Auto-resize card title textarea (ensures no scrollbars, always fits content)
  function autoResizeCardTitle() {
    const cardTitle = document.getElementById('cardTitle');
    if (!cardTitle) return;
    cardTitle.style.height = 'auto';
    // Only grow if text wraps to a new line
    const minHeight = 40;
    // Calculate required height based on scrollHeight
    let newHeight = Math.max(cardTitle.scrollHeight, minHeight);
    cardTitle.style.height = newHeight + 'px';
  }

  document.addEventListener('DOMContentLoaded', function() {
    const cardTitle = document.getElementById('cardTitle');
    if (cardTitle) {
      cardTitle.setAttribute('rows', '1');
      cardTitle.style.overflow = 'hidden';
      // Set initial height to match content so there is no jump
      cardTitle.style.height = 'auto';
      cardTitle.style.height = Math.max(cardTitle.scrollHeight, 40) + 'px';
      cardTitle.addEventListener('input', autoResizeCardTitle);
    }
  });

  document.addEventListener('DOMContentLoaded', function() {
    const cardTitle = document.getElementById('cardTitle');
    if (cardTitle) {
      cardTitle.addEventListener('input', autoResizeCardTitle);
      // Initial resize in case of pre-filled value
      autoResizeCardTitle();
    }
  });

  function setReminder(reminderText) {
    // Update the dropdown button text
    const dropdownButton = document.getElementById('reminderDropdown');
    dropdownButton.textContent = reminderText;

    // You can add additional logic here to save the reminder preference
    console.log('Reminder set to:', reminderText);
  }

  // Loading state management functions
  function showCardModalLoading() {
    const modalDialog = document.getElementById('viewCardModalDialog');
    const loadingOverlay = document.getElementById('cardModalLoading');
    const modalContent = document.getElementById('cardModalContent');

    // Add loading class to make modal smaller
    modalDialog.classList.add('modal-loading');
    modalDialog.classList.remove('modal-loaded');

    // Show loading overlay
    loadingOverlay.classList.remove('d-none');

    // Dim the content
    if (modalContent) {
      modalContent.classList.add('content-loading');
    }
  }

  function hideCardModalLoading() {
    const modalDialog = document.getElementById('viewCardModalDialog');
    const loadingOverlay = document.getElementById('cardModalLoading');
    const modalContent = document.getElementById('cardModalContent');

    // Hide loading overlay
    loadingOverlay.classList.add('d-none');

    // Remove loading class and add loaded class for smooth transition
    modalDialog.classList.remove('modal-loading');
    modalDialog.classList.add('modal-loaded');

    // Restore content visibility
    if (modalContent) {
      modalContent.classList.remove('content-loading');
    }
  }

  // Example usage - you can call these functions when loading card data
  function loadCardData(cardId) {
    showCardModalLoading();

    // Simulate API call or actual data loading
    setTimeout(() => {
      // Your actual data loading logic here
      console.log('Loading card data for ID:', cardId);

      // Hide loading when done
      hideCardModalLoading();
    }, 2000); // Remove this setTimeout in actual implementation
  }

  // Reset modal state when closed
  document.getElementById('viewCardModal').addEventListener('hidden.bs.modal', function() {
    hideCardModalLoading();
    const modalDialog = document.getElementById('viewCardModalDialog');
    modalDialog.classList.remove('modal-loading', 'modal-loaded');
  });

  // Auto-save function for view card members
  function autoSaveViewCardMembers(memberIds) {
    const currentCardId = document.getElementById('viewCardModal').getAttribute('data-card-id');
    if (currentCardId && memberIds) {
      // Auto-save member changes
      const updateUrl = '/boards/update';

      fetch(updateUrl, {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
          },
          body: JSON.stringify({
            card_id: currentCardId,
            field: 'members',
            value: Array.isArray(memberIds) ? memberIds.join(',') : memberIds
          })
        })
        .then(response => response.json())
        .then(data => {
          if (data.success) {
            console.log('Card members updated successfully');
          } else {
            console.error('Failed to update card members:', data.message);
          }
        })
        .catch(error => {
          console.error('Error updating card members:', error);
        });
    }
  }

  // Function to auto-save card changes
  function autoSaveCardChanges(cardId, field, value, callback = null) {
    const updateUrl = '/boards/update';

    fetch(updateUrl, {
        method: 'PUT',
        headers: {
          'X-Requested-With': 'XMLHttpRequest',
          'Content-Type': 'application/json',
          'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({
          action: 'update_card',
          card_id: cardId,
          field: field,
          value: value
        })
      })
      .then(response => response.json())
      .then(data => {
        if (data.success) {
          console.log(`Card ${field} updated successfully`);
          if (callback) callback(true);
        } else {
          console.error(`Failed to update card ${field}:`, data.message);
          if (callback) callback(false);
        }
      })
      .catch(error => {
        console.error(`Error updating card ${field}:`, error);
        if (callback) callback(false);
      });
  }

  // Function to initialize auto-save for view card modal
  function initializeCardAutoSave() {
    let currentCardId = null;

    // Auto-save card title on blur and Enter key
    const cardTitleElement = document.getElementById('cardTitle');
    if (cardTitleElement) {
      const saveTitle = () => {
        const newTitle = cardTitleElement.value.trim();
        const originalTitle = cardTitleElement.getAttribute('data-original-title') || '';

        if (newTitle !== originalTitle && newTitle !== '' && currentCardId) {
          autoSaveCardChanges(currentCardId, 'title', newTitle, (success) => {
            if (success) {
              cardTitleElement.setAttribute('data-original-title', newTitle);
              // Update the card title in the kanban board
              updateCardInBoard(currentCardId, 'title', newTitle);
            }
          });
        }
      };

      cardTitleElement.addEventListener('blur', saveTitle);
      cardTitleElement.addEventListener('keydown', function(e) {
        if (e.key === 'Enter') {
          e.preventDefault();
          this.blur();
        }
      });
    }

    // Auto-save card description on blur
    const cardDescriptionElement = document.getElementById('cardDescription');
    if (cardDescriptionElement) {
      cardDescriptionElement.addEventListener('blur', function() {
        const newDescription = this.value.trim();
        const originalDescription = this.getAttribute('data-original-description') || '';

        if (newDescription !== originalDescription && currentCardId) {
          autoSaveCardChanges(currentCardId, 'description', newDescription, (success) => {
            if (success) {
              this.setAttribute('data-original-description', newDescription);
              console.log('Card description updated successfully');
            }
          });
        }
      });
    }

    // Auto-save due date on change
    const cardDueDateElement = document.getElementById('cardDueDate');
    if (cardDueDateElement) {
      cardDueDateElement.addEventListener('change', function() {
        const newDueDate = this.value;
        if (currentCardId) {
          autoSaveCardChanges(currentCardId, 'due_date', newDueDate, (success) => {
            if (success) {
              // Update priority color based on new due date
              updateCardPriority(newDueDate);
              // Update the card in the kanban board
              updateCardInBoard(currentCardId, 'due_date', newDueDate);
            }
          });
        }
      });
    }

    // Function to update priority display based on due date
    function updateCardPriority(dueDate) {
      const priorityElement = document.getElementById('cardPriority');
      if (!priorityElement) return;

      let priority = 'NORMAL';
      let backgroundColor = '#1890FF';

      if (dueDate) {
        const due = new Date(dueDate);
        const now = new Date();
        const daysUntilDue = Math.ceil((due - now) / (1000 * 60 * 60 * 24));

        if (daysUntilDue <= 7) {
          priority = 'URGENT';
          backgroundColor = '#FF4D4F';
        }
      }

      priorityElement.textContent = priority;
      priorityElement.style.background = backgroundColor;
      priorityElement.style.color = '#ffffff';
    }

    // Function to update the card display in the kanban board
    function updateCardInBoard(cardId, field, value) {
      const taskCard = document.querySelector(`[data-task-id="${cardId}"]`);
      if (!taskCard) return;

      switch (field) {
        case 'title':
          const taskTitleElement = taskCard.querySelector('.task-title');
          if (taskTitleElement) {
            taskTitleElement.textContent = value;
          }
          break;

        case 'due_date':
          // Update the due date display
          const taskDateElement = taskCard.querySelector('.task-date span');
          if (value) {
            // Create date element if it doesn't exist
            let taskDateContainer = taskCard.querySelector('.task-date');
            if (!taskDateContainer) {
              taskDateContainer = document.createElement('div');
              taskDateContainer.className = 'task-date';
              taskDateContainer.innerHTML = '<i class="far fa-clock"></i><span></span>';
              const taskBottom = taskCard.querySelector('.task-bottom');
              if (taskBottom) {
                taskBottom.insertBefore(taskDateContainer, taskBottom.querySelector('.task-stats'));
              }
            }

            const dateSpan = taskDateContainer.querySelector('span');
            if (dateSpan) {
              // Format the date like the server does: 'd M y'
              const date = new Date(value);
              const options = {
                day: '2-digit',
                month: 'short',
                year: '2-digit'
              };
              const formattedDate = date.toLocaleDateString('en-GB', options).replace(/,/g, '');
              dateSpan.textContent = formattedDate;
            }
          } else {
            // Remove date element if no due date
            const taskDateContainer = taskCard.querySelector('.task-date');
            if (taskDateContainer) {
              taskDateContainer.remove();
            }
          }

          // Update border color based on due date
          const borderElement = taskCard.querySelector('.task-card-border');
          if (borderElement) {
            // Remove existing border classes
            borderElement.classList.remove('task-card-border-red', 'task-card-border-blue');

            let borderColor = 'blue';
            if (value) {
              const dueDate = new Date(value);
              const now = new Date();
              const daysUntilDue = Math.ceil((dueDate - now) / (1000 * 60 * 60 * 24));

              if (daysUntilDue <= 7) {
                borderColor = 'red';
              }
            }

            borderElement.classList.add(`task-card-border-${borderColor}`);
          }
          break;
      }
    }

    // Set current card ID when modal opens
    const originalOpenViewCardModal = window.openViewCardModal;
    window.openViewCardModal = function(taskId = null) {
      currentCardId = taskId;
      originalOpenViewCardModal(taskId);
    };

    // Auto-save member changes - make it globally accessible
    window.autoSaveViewCardMembers = function(memberIds) {
      if (currentCardId) {
        autoSaveCardChanges(currentCardId, 'members', memberIds, (success) => {
          if (success) {
            // Members updated successfully - could add visual indicator here if needed
            console.log('Card members updated successfully');
          }
        });
      }
    };

    // Reset current card ID when modal closes
    document.getElementById('viewCardModal').addEventListener('hidden.bs.modal', function() {
      currentCardId = null;

      // Reset loading state for next time
      document.getElementById('cardModalLoading').classList.add('d-none');
      document.getElementById('cardModalContent').classList.remove('loading');
    });

    // Save any pending changes when modal is closing
    document.getElementById('viewCardModal').addEventListener('hide.bs.modal', function() {
      // Force save title if it was changed but not yet saved
      const cardTitleElement = document.getElementById('cardTitle');
      if (cardTitleElement && currentCardId) {
        const currentTitle = cardTitleElement.value.trim();
        const originalTitle = cardTitleElement.getAttribute('data-original-title') || '';

        if (currentTitle !== originalTitle && currentTitle !== '') {
          autoSaveCardChanges(currentCardId, 'title', currentTitle, (success) => {
            if (success) {
              updateCardInBoard(currentCardId, 'title', currentTitle);
            }
          });
        }
      }

      // Force save description if it was changed but not yet saved
      const cardDescriptionElement = document.getElementById('cardDescription');
      if (cardDescriptionElement && currentCardId) {
        const currentDescription = cardDescriptionElement.value.trim();
        const originalDescription = cardDescriptionElement.getAttribute('data-original-description') || '';

        if (currentDescription !== originalDescription) {
          autoSaveCardChanges(currentCardId, 'description', currentDescription);
        }
      }
    });
  }

  document.addEventListener("DOMContentLoaded", () => {
    initializeViewMemberSelection();
    // TODO: uncomment when attachment functionality is implemented
    // initializeViewAttachment();
    initializeCardAutoSave();
  });
</script>
