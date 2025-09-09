{{-- View Card Modal --}}
<div class="modal fade" id="viewCardModal" tabindex="-1" aria-labelledby="viewCardModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-xl" id="viewCardModalDialog">
    <div class="modal-content position-relative" id="viewCardModalContent">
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
              <h6 class="text-center rounded" id="cardPriority" style="background: #1890FF; color: #ffffff;">NORMAL</h6>
            </div>
            <div class="mb-4">
              <h5 class="w-bold ms-1 mb-2 text-uppercase" id="cardUser">User</h5>
              <textarea class="card-title-input mb-2" rows="2" id="cardTitle">Description</textarea>
            </div>
            <div class="mb-4">
              <div class="row">
                <div class="col-md-4">
                  <label class="fw-bold mb-2">Created At</label>
                  <div class="input-group">
                    <input type="date" class="form-control" id="cardCreatedAt" disabled>
                  </div>
                </div>
                <div class="col-md-4">
                  <label class="fw-bold mb-2">Due Date</label>
                  <div class="input-group">
                    <input type="date" class="form-control" id="cardDueDate">
                  </div>
                </div>
                <div class="col-md-4">
                  <label class="fw-bold mb-2">Set Reminder</label>
                  <div class="dropdown">
                    <button class="btn btn-outline-primary btn-sm dropdown-toggle w-100" type="button" id="reminderDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                      None
                    </button>
                    <ul class="dropdown-menu w-100" aria-labelledby="reminderDropdown">
                      <li><a class="dropdown-item" href="#" onclick="setReminder('None')">None</a></li>
                      <li><a class="dropdown-item" href="#" onclick="setReminder('15 minutes before')">15 minutes before</a></li>
                      <li><a class="dropdown-item" href="#" onclick="setReminder('30 minutes before')">30 minutes before</a></li>
                      <li><a class="dropdown-item" href="#" onclick="setReminder('1 hour before')">1 hour before</a></li>
                      <li><a class="dropdown-item" href="#" onclick="setReminder('1 day before')">1 day before</a></li>
                      <li><a class="dropdown-item" href="#" onclick="setReminder('1 week before')">1 week before</a></li>
                    </ul>
                  </div>
                </div>
              </div>
            </div>
            <div class="mb-4">
              {{-- TODO: ganti pake summernote text editor  --}}
              <label class="fw-bold mb-2">Description</label>
              <textarea class="form-control" rows="3" id="cardDescription" placeholder="Enter card description here..."></textarea>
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
                      <h6 class="text-dark mb-2">Selected Members</h6>
                      <div id="viewCardBoardMembers">
                        <p class="text-muted mb-0 text-center py-2">No member</p>
                      </div>
                    </div>
                    <div>
                      <h6 class="text-dark mb-2">Available Board Members</h6>
                      <div id="viewCardAvailableUsers" style="max-height: 200px; overflow-y: auto;">
                        <div class="text-center py-2">
                          <small class="text-muted">Loading members...</small>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <div class="border rounded p-3 bg-light min-height-100">
                <div id="viewCardMembersContainer">
                  <div class="text-center text-muted py-3">
                    <p class="mb-0">No members added yet</p>
                    <small>Click "Add" to invite team members</small>
                  </div>
                </div>
              </div>
              <input type="hidden" id="viewCardSelectedMemberIds" name="view_card_member_ids" value="">
            </div>
            <div class="mb-4">
              <div class="d-flex justify-content-between align-items-center">
                <label class="fw-bold mb-0">Attachments</label>
                <button type="button" class="btn btn-outline-primary btn-sm mt-3" id="addAttachmentBtn">
                  <i class="fas fa-paperclip me-1"></i> Add
                </button>
              </div>
              <div class="border rounded p-3 bg-light min-height-100">
                <div id="attachmentsContainer">
                  <div class="text-center text-muted py-3">
                    <p class="mb-0">No attachments added yet</p>
                    <small>Click "Add" to attach files</small>
                  </div>
                </div>
              </div>
            </div>
          </div>

          {{-- Right Column - Comments and Activities --}}
          <div class="col-md-5">
            <div class="bg-light h-100 p-4 d-flex flex-column" style="border-bottom-right-radius: 15px;">
              {{-- Comments Section --}}
              <div class="mb-4 flex-grow-1">
                <h6 class="fw-bold mb-2 rounded">Comments and Activities</h6>
                <div class="mb-3">
                  <input type="text" class="form-control" placeholder="Write a comment...">
                </div>

                {{-- Comments and Activities Feed --}}
                <div class="comments-feed" style="max-height: 400px; overflow-y: auto;">
                  <div class="comment-item mb-3">
                    <div class="d-flex align-items-start">
                      <img src="https://placehold.co/200x200/png" class="rounded-circle me-2" style="width: 32px; height: 32px;" alt="Juan Kody Leondro">
                      <div class="flex-grow-1">
                        <div class="d-flex align-items-center mb-1">
                          <small class="fw-bold me-2">Juan Kody Leondro</small>
                          <small class="text-muted">05 July 2025, 19:00</small>
                        </div>
                        <div class="comment-bubble bg-white p-2" style="border-radius: 12px; display: inline-block;">
                          <small>Oke sudah di kerjakan semuanya</small>
                        </div>
                      </div>
                    </div>
                  </div>

                  {{-- Activity Item --}}
                  <div class="activity-item mb-3">
                    <div class="d-flex align-items-start">
                      <img src="https://placehold.co/200x200/png" class="rounded-circle me-2" style="width: 32px; height: 32px;" alt="Juan Kody Leondro">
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
  /* Modal Loading States */
  .modal-loading {
    transition: all 0.3s ease-in-out;
    overflow: hidden;
  }

  .modal-loaded {
    transition: all 0.3s ease-in-out;
  }

  /* Modal dialog responsive height */
  #viewCardModalDialog .modal-content {
    max-height: 90vh;
    overflow-y: auto;
  }

  #viewCardModalDialog .modal-body {
    overflow-y: auto;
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
    border-radius: 0.375rem;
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
    overflow: hidden;
  }

  .card-title-input {
    border: 1px solid transparent;
    background: transparent;
    font-size: 24px;
    font-weight: bold !important;
    outline: none;
    width: 100%;
    border-radius: 4px;
    box-sizing: border-box;
    resize: none;
    min-height: 60px;
    word-wrap: break-word;
    overflow-wrap: break-word;
    white-space: pre-wrap;
  }

  .card-title-input:focus {
    border: 1px solid #1e8c94;
    background: #fff;
  }
</style>

<script>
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
</script>
