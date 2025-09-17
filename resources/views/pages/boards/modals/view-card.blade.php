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
                <div class="dropdown">
                  <button type="button" class="btn btn-outline-primary btn-sm mt-3 dropdown-toggle" id="cardAttachmentsDropdownBtn" data-bs-toggle="dropdown" aria-expanded="false">
                    <i class="fas fa-paperclip me-1"></i> Add
                  </button>
                  <div class="dropdown-menu p-3 pb-0" aria-labelledby="cardAttachmentsDropdownBtn" style="width: 300px;" data-bs-auto-close="outside">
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
                <div class="dropdown">
                  <button type="button" class="btn btn-outline-primary btn-sm mt-3 dropdown-toggle" id="viewCardMembersDropdownBtn" data-bs-toggle="dropdown" aria-expanded="false">
                    <i class="fas fa-user-plus me-1"></i> Add
                  </button>
                  <div class="dropdown-menu p-3" aria-labelledby="viewCardMembersDropdownBtn" style="width: 300px;" data-bs-auto-close="outside">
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
        {{-- End of cardModalContent --}}
      </div>
    </div>
  </div>
</div>
</div>

<style>
  /* Consistent Border Radius for View Card Modal */
  /* Following the same pattern as list.blade.php and add-card modal */

  /* Modal content container - 8px radius */
  .view-card-modal-content {
    border: none;
  }

  /* Form inputs and interactive elements - 6px radius */
  .view-card-form-input {
    border-radius: 6px !important;
  }

  /* Action buttons - 6px radius */
  .view-card-action-btn {
    border-radius: 6px !important;
  }

  /* Content containers - 8px radius */
  .view-card-content-container {
    border-radius: 8px !important;
  }

  /* Dropdown menus - 8px radius */
  .view-card-dropdown-menu {
    border-radius: 8px !important;
    border: 1px solid rgba(0, 0, 0, 0.1);
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
    font-size: 0.875rem;
    /* Match small text size */
  }

  /* Dropdown items - 6px radius for interactive elements */
  .view-card-dropdown-item {
    border-radius: 6px !important;
    font-size: 0.875rem;
    /* Match small text size */
  }

  /* Priority badge - 20px radius for special elements */
  .view-card-priority {
    border-radius: 8px !important;
    padding: 6px 12px;
    display: inline-block;
    width: 100%;
    font-size: 11px;
    font-weight: bold;
  }

  /* Card title input - 6px radius */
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

  /* Section titles - 8px radius for containers */
  .view-card-section-title {
    border-radius: 8px !important;
    padding: 8px 12px;
    background: rgba(255, 255, 255, 0.1);
    display: inline-block;
    margin-bottom: 12px;
  }

  /* Comments section - 8px radius */
  .view-card-comments-section {
    border-bottom-right-radius: 8px !important;
  }

  /* Comment bubbles - 8px radius for consistency */
  .view-card-comment-bubble {
    border-radius: 8px !important;
    display: inline-block;
  }

  /* Avatars - maintain circular shape */
  .view-card-avatar {
    border-radius: 50% !important;
  }

  /* User avatars in dropdowns - circular */
  .user-avatar {
    border-radius: 50% !important;
  }

  .selected-member-avatar {
    border-radius: 50% !important;
  }

  /* Selected member items - 8px radius */
  .selected-member-item,
  .selected-member-dropdown-item {
    border-radius: 8px !important;
  }

  /* Remove member buttons - 6px radius */
  .remove-member-btn {
    border-radius: 6px !important;
  }

  /* User selection items - 6px radius for interactive elements */
  .user-item {
    border-radius: 6px !important;
  }

  /* Modal Loading States */
  .modal-loading {
    transition: all 0.3s ease-in-out;
    overflow: hidden;
  }

  .modal-loaded {
    transition: all 0.3s ease-in-out;
  }

  /* Loading Overlay Styles - Covers entire modal */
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
    /* Match modal border radius */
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

  #cardModalContent.content-loading {
    opacity: 01;
    pointer-events: none;
  }

  /* Ensure modal content is positioned for overlay */
  #viewCardModalContent {
    position: relative;
  }
</style>

<script>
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

  // Make function globally accessible
  window.autoSaveViewCardMembers = autoSaveViewCardMembers;
</script>
