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
                  <div class="reminder-dropdown">
                    <button class="btn btn-outline-primary btn-sm dropdown-toggle w-100 view-card-action-btn" type="button" id="reminderDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                      None
                    </button>
                    <ul class="dropdown-menu view-card-dropdown-menu" aria-labelledby="reminderDropdown">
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
                  <button type="button" class="btn btn-outline-primary btn-sm mt-3 dropdown-toggle" id="viewCardAttachmentsDropdownBtn" data-bs-toggle="dropdown" aria-expanded="false">
                    <i class="fas fa-paperclip me-1"></i> Add
                  </button>
                  <div class="dropdown-menu py-0" aria-labelledby="viewCardAttachmentsDropdownBtn" style="width: 350px;" data-bs-auto-close="outside">
                    <div class="dropdown-header text-center">
                      <h5 class="dropdown-title fw-bold mt-2">
                        Attachment
                      </h5>
                    </div>
                    <div class="dropdown-content pb-0 p-3">
                      <div class="attach-file-section mb-3">
                        <h6 class="dropdown-label text-dark mb-2">Attach a file from your computer</h6>
                        <input type="file" class="form-control d-none" id="viewCustomCardAttachmentInput">
                        <button type="button" class="btn btn-outline-primary btn-sm w-100 mb-0" id="viewCustomChooseFileBtn">Choose a file</button>
                      </div>
                      <div class="mb-3">
                        <h6 class="dropdown-label text-dark mb-2">Paste a link</h6>
                        <input type="text" class="form-control" id="viewCardLinkInput" placeholder="Paste a new link">
                      </div>
                      <div class="mb-3">
                        <h6 class="dropdown-label text-dark mb-2">Display text <small>(optional)</small></h6>
                        <input type="text" class="form-control" id="viewDisplayInput" placeholder="Text to display">
                      </div>
                      <div class="d-flex justify-content-end mt-3">
                        <button type="button" class="btn btn-primary btn-sm">Insert</button>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <div id="viewAttachmentsContainer">
                <div class="text-center text-muted py-3">
                  <p class="mb-0">No attachments added yet</p>
                  <small>Click "Add" to attach files or links</small>
                </div>
              </div>
              {{-- Edit links dropdown --}}
              <div id="viewEditLinkDropdown" class="dropdown-menu" style="display:none; width:350px;">
                <div class="dropdown-header text-center">
                  <h5 class="dropdown-title fw-bold">Edit Link</h5>
                </div>
                <div class="dropdown-content pb-0 p-3">
                  <div class="mb-3">
                    <h6 class="dropdown-label text-dark mb-2">Paste a link</h6>
                    <input type="text" class="form-control" id="viewEditCardLinkInput" placeholder="Paste a new link">
                  </div>
                  <div class="mb-3">
                    <h6 class="dropdown-label text-dark mb-2">Display text <small>(optional)</small></h6>
                    <input type="text" class="form-control" id="viewEditDisplayInput" placeholder="Text to display">
                  </div>
                  <div class="d-flex justify-content-end mt-3">
                    <button type="button" class="btn btn-primary btn-sm" id="viewSaveEditLinkBtn">Save</button>
                    <button type="button" class="btn btn-secondary btn-sm ms-2" id="viewCancelEditLinkBtn">Cancel</button>
                  </div>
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
                  <div class="dropdown-menu py-0" aria-labelledby="viewCardMembersDropdownBtn" style="width: 350px;" data-bs-auto-close="outside">
                    <div class="dropdown-header text-center">
                      <h5 class="dropdown-title fw-bold mt-2">
                        Member
                      </h5>
                    </div>
                    <div class="dropdown-content p-3">
                      <div class="mb-3">
                        <input type="text" class="form-control form-control" id="viewCardMemberSearch" placeholder="Search members">
                      </div>
                      <div class="mb-3">
                        <h6 class="dropdown-label text-dark mb-2">Selected members</h6>
                        <div id="viewCardBoardMembers">
                          <p class="dropdown-label text-muted mb-0 text-center py-2">No members</p>
                        </div>
                      </div>
                      <div>
                        <h6 class="dropdown-label  text-dark mb-2">Available board members</h6>
                        <div id="viewCardAvailableUsers">
                          <p class="dropdown-label text-center py-2 text-muted">Loading members...</p>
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
                  <div class="input-group">
                    <input type="text" class="form-control view-card-form-input" placeholder="Write a comment...">
                    <button type="button" class="btn btn-primary btn-sm" id="addCommentBtn">
                      <i class="fas fa-paper-plane"></i>
                    </button>
                  </div>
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

  {{-- Preview Modal --}}
  <div class="modal fade" id="previewModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-fullscreen m-0">
      <div class="modal-content preview-modal-content bg-transparent border-0 shadow-none p-0">
        <button type="button" class="btn-close text-white position-absolute top-0 end-0 m-4" data-bs-dismiss="modal" aria-label="Close" style="z-index:1052;"></button>
        <div class="modal-body d-flex flex-column align-items-center justify-content-center p-0" style="height:100vh;">
          <div class="file-container" id="fileContainer">
            <img id="previewModalImg" src="" alt="Preview" class="preview-img" />
            <iframe id="previewModalPdf" class="d-none preview-pdf"></iframe>
            <pre id="previewModalText" class="d-none text-white bg-dark p-3 rounded preview-text"></pre>
            <div id="previewModalGeneric" class="d-none text-white text-center">
            </div>
            <div id="previewModalDescription" class="text-white text-center fs-5"></div>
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

  .dropdown-header {
    border-bottom: 1px solid #dee2e6;
    border-top-left-radius: 8px;
    border-top-right-radius: 8px;
  }

  .dropdown-header .dropdown-title {
    font-size: 16px;
  }

  .dropdown-label {
    font-size: 14px;
  }

  .dropdown-label small {
    font-weight: normal;
    color: #6c757d;
    font-size: 12px;
  }

  .attachment-action-btn {
    background: var(--gray-100);
    width: 40px !important;
    height: 32px !important;
    border: none;
    border-radius: 6px;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
  }

  .attachment-action-btn:hover {
    background-color: var(--gray-200);
  }

  .attachment-header {
    font-size: 14px;
  }

  .attachment-text {
    font-size: 14px;
    display: flex;
    align-items: center;
    gap: 8px;
  }

  .attachment-text a {
    max-width: 350px;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
    display: inline-block;
    vertical-align: middle;
  }

  .attachment-text small {
    max-width: 350px;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
    display: inline-block;
    vertical-align: middle;
  }

  .attachment-link {
    color: #0065d1;
  }

  .attachment-link:hover {
    text-decoration: underline;
  }

  .attach-file-section {
    border-bottom: 1px solid #dee2e6;
    padding-bottom: 25px;
  }

  .attachment-img-thumb {
    width: 60px;
    height: auto;
    object-fit: cover;
    cursor: pointer;
    border-radius: 6px;
  }

  .attachment-file-thumb {
    width: 60px;
    height: 45px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: var(--gray-100);
    border-radius: 6px;
    font-weight: bold;
    font-size: 18px;
    color: var(--gray-600);
    cursor: pointer;
  }

  #previewModalImg {
    max-width: auto;
    max-height: 70vh;
    border-radius: 8px;
    box-shadow: 0 2px 16px rgba(0, 0, 0, 0.25);
  }

  .preview-modal-content {
    overflow-y: auto;
    background: rgba(0, 0, 0, 0.65) !important;
    height: 100vh;
    width: 100vw;
    border-radius: 0;
    box-shadow: none;
    position: relative;
  }

  /* File container that handles scrolling */
  .file-container {
    display: flex;
    align-items: center;
    justify-content: center;
    min-height: calc(100vh - 120px);
    padding: 20px;
    margin-bottom: 60px;
    overflow: auto;
    position: relative;
  }

  .preview-img {
    max-width: 90vw;
    max-height: 70vh;
    box-shadow: 0 2px 16px rgba(0, 0, 0, 0.25);
    /* cursor: zoom-in; */
    display: block;
  }

  /* FIXME: Implementasi zoom masih belum sempurna, sementara dinonaktifkan dulu */
  /* .preview-img.zoomed {
    transform: scale(2);
    cursor: zoom-out;
    box-shadow: 0 8px 32px rgba(0, 0, 0, 0.5);
    max-width: 90vw;
    max-height: 70vh;
  } */

  .preview-pdf {
    width: 80vw;
    height: 70vh;
    border: none;
  }

  .preview-text {
    max-width: 90vw;
    max-height: 70vh;
    overflow: auto;
  }

  .preview-modal-content .btn-close {
    font-size: 20px;
    z-index: 1200;
  }

  #previewModal {
    z-index: 1080 !important;
  }

  #previewModal .modal-dialog {
    z-index: 1081 !important;
  }

  #previewModalDescription {
    position: fixed;
    left: 0;
    right: 0;
    bottom: 0;
    width: 100vw;
    color: #fff;
    text-shadow: 0 2px 8px rgba(0, 0, 0, 0.5);
    padding: 24px 8px;
    z-index: 1200;
    text-align: center;
    font-size: 18px;
    pointer-events: none;
  }

  #previewModalDescription .small {
    display: block;
    color: #ccc;
    margin-top: 4px;
    font-size: 15px;
  }
</style>

<script>
  // Global variable to store current card ID
  let currentCardId = null;

  // Function to open the view card modal
  function openViewCardModal(taskId = null) {
    const modal = new bootstrap.Modal(document.getElementById('viewCardModal'));
    const modalElement = document.getElementById('viewCardModal');

    // Store current card ID globally
    currentCardId = taskId;
    window.currentCardId = taskId;

    if (taskId) {
      // Show the modal first
      modalElement.setAttribute('data-card-id', taskId);
      // Add flag to track if data loaded successfully
      modalElement.setAttribute('data-load-success', 'false');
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
        .then(response => {
          if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
          }
          return response.json();
        })
        .then(data => {
          if (data.success) {
            const card = data.card;

            // Populate modal with card data
            document.getElementById('cardUser').textContent = card.user_create;
            document.getElementById('cardTitle').value = card.title;
            document.getElementById('cardTitle').setAttribute('data-original-title', card.title);
            document.getElementById('cardTitle').setAttribute('data-card-id', taskId);
            document.getElementById('cardDescription').value = card.description || '';
            document.getElementById('cardDescription').setAttribute('data-original-description', card.description || '');
            document.getElementById('cardCreatedAt').value = card.created_at;
            document.getElementById('cardDueDate').value = card.due_date || '';

            // Update priority badge
            const priorityElement = document.getElementById('cardPriority');
            priorityElement.textContent = card.priority_text;

            // Set priority colors
            if (card.priority_color === 'red') {
              priorityElement.style.background = '#FF4D4F';
              priorityElement.style.color = '#ffffff';
            } else {
              priorityElement.style.background = '#1890FF';
              priorityElement.style.color = '#ffffff';
            }

            // Update modal title
            document.getElementById('viewCardModalLabel').textContent = card.list_title;

            // Load existing card members
            if (typeof window.viewCardSelectedMembers !== 'undefined') {
              window.viewCardSelectedMembers.length = 0;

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
              }

              if (typeof window.renderViewCardSelectedMembers === 'function') {
                window.renderViewCardSelectedMembers();
              }
              if (typeof window.updateViewCardMemberHiddenInput === 'function') {
                window.updateViewCardMemberHiddenInput();
              }
            }

            // Set attachments from backend
            if (typeof viewCardAttachments !== 'undefined') {
              viewCardAttachments = Array.isArray(card.attachments) ? card.attachments : [];
            } else {
              window.viewCardAttachments = Array.isArray(card.attachments) ? card.attachments : [];
            }

            // Render attachments in modal
            if (typeof window.renderViewCardAttachments === 'function') {
              window.renderViewCardAttachments();
            }

            console.log('Card data loaded successfully:', card);

            // Load comments for this card
            loadCardComments(taskId);

            // Mark as successfully loaded
            modalElement.setAttribute('data-load-success', 'true');

            // Hide loading and show content
            setTimeout(() => {
              document.getElementById('cardModalLoading').classList.add('d-none');
              document.getElementById('cardModalContent').classList.remove('loading');
            }, 300);

          } else {
            throw new Error(data.message || 'Failed to load card data');
          }
        })
        .catch(error => {
          console.error('Error loading card data:', error);

          // Mark as failed to load
          modalElement.setAttribute('data-load-success', 'false');

          // Hide loading and show error state
          document.getElementById('cardModalLoading').classList.add('d-none');
          document.getElementById('cardModalContent').classList.remove('loading');

          // Show error message
          document.getElementById('cardUser').textContent = 'Error loading data';
          document.getElementById('cardTitle').value = 'Error loading card details';
          document.getElementById('cardTitle').disabled = true;
          document.getElementById('cardDescription').disabled = true;
          document.getElementById('cardDueDate').disabled = true;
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
        container.innerHTML = '<p class="dropdown-label text-muted text-center py-2">No more users available</p>';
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
        boardMembersContainer.innerHTML = '<p class="dropdown-label text-center py-2 text-muted mb-0">No members</p>';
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

  // Store attachments in an array
  let viewCardAttachments = [];

  // Handles attachment logic for view card
  function initializeViewAttachment() {
    // Prevent dropdown from closing on inner click
    const dropdownMenu = document.querySelector('#viewCardAttachmentsDropdownBtn + .dropdown-menu');

    if (dropdownMenu) {
      dropdownMenu.addEventListener('click', function(e) {
        e.stopPropagation();
      });
    }

    // Render attachments in the container
    function renderViewCardAttachments() {
      const attachmentsContainer = document.getElementById('viewAttachmentsContainer');

      if (!viewCardAttachments.length) {
        attachmentsContainer.innerHTML = `
          <div class="text-center text-muted py-3">
            <p class="mb-0">No attachments added yet</p>
            <small>Click \"Add\" to attach files or links</small>
          </div>
        `;
        return;
      }

      // Split attachments into files and links
      const fileAttachments = viewCardAttachments.filter(att =>
        (att.file) ||
        (att.type && att.type !== 'link' && att.path) // server file
      );
      const linkAttachments = viewCardAttachments.filter(att =>
        (att.link) ||
        (att.type === 'link' && att.path) // server link
      );

      let html = '';

      if (fileAttachments.length) {
        html += `<div class="mx-1"><h6 class="attachment-header">Files</h6></div>`;
        html += fileAttachments.map((att, idx) => {
          const mainIdx = viewCardAttachments.indexOf(att);
          let previewHtml = '';
          let fileName = att.displayText || att.name || (att.file ? att.file.name : '');
          let createdAt = att.createdAt ? new Date(att.createdAt) : new Date();
          let dateStr = createdAt.toLocaleDateString(undefined, {
            year: 'numeric',
            month: 'short',
            day: 'numeric'
          });

          // Server-side image
          if (att.type && att.type.startsWith('image/') && att.path) {
            previewHtml = `
              <img src="${att.path}" alt="preview" class="attachment-img-thumb me-2"
                data-img-url="${att.path}"
                data-filename="${fileName}"
                data-created-at="${dateStr}"
                data-idx="${mainIdx}" />
            `;
          }
          // Server-side non-image file
          else if (att.path) {
            const ext = att.name ? att.name.split('.').pop().toUpperCase() : '';
            previewHtml = `
              <div class="attachment-file-thumb me-2" data-idx="${mainIdx}">
                ${ext}
              </div>
            `;
          }

          return `
            <div class="attachment-text d-flex align-items-center mb-1 p-2 rounded">
              <span class="me-2">${previewHtml}</span> <small>${fileName}</small>
              <div class="attachment-dropdown ms-auto">
                <button class="attachment-action-btn dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                  <i class="fas fa-ellipsis-h"></i>
                </button>
                <ul class="dropdown-menu dropdown-menu-end">
                  <li><a class="dropdown-item text-danger remove-attachment" href="#" data-idx="${mainIdx}">Remove</a></li>
                </ul>
              </div>
            </div>
          `;
        }).join('');
      }

      if (linkAttachments.length) {
        html += `<div class="mb-2 mt-3"><h6 class="attachment-header">Links</h6></div>`;
        html += linkAttachments.map((att, idx) => {
          const mainIdx = viewCardAttachments.indexOf(att);
          const linkUrl = att.path;
          const displayText = att.displayText && att.displayText.trim() !== '' ? att.displayText : (att.name || linkUrl);

          return `
            <div class="attachment-text d-flex align-items-center mb-1 p-2 rounded">
              <span class="me-2"><i class="fas fa-link"></i></span>
              <a class="attachment-link" href="${linkUrl}" target="_blank">${displayText}</a>
              <div class="attachment-dropdown ms-auto">
                <button class="attachment-action-btn dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                  <i class="fas fa-ellipsis-h"></i>
                </button>
                <ul class="dropdown-menu dropdown-menu-end">
                  <li><a class="dropdown-item edit-attachment" href="#" data-idx="${mainIdx}">Edit</a></li>
                  <li><a class="dropdown-item text-danger remove-attachment" href="#" data-idx="${mainIdx}">Remove</a></li>
                </ul>
              </div>
            </div>
          `;
        }).join('');
      }
      attachmentsContainer.innerHTML = html;

      // Add remove event listeners
      attachmentsContainer.querySelectorAll('.remove-attachment').forEach(link => {
        link.addEventListener('click', function(e) {
          e.preventDefault();
          const idx = parseInt(this.getAttribute('data-idx'));
          viewCardAttachments.splice(idx, 1);
          renderViewCardAttachments();
          autoSaveViewCardAttachments();

          const currentCardId = document.getElementById('viewCardModal').getAttribute('data-card-id');
          if (window.updateCardAttachmentCount && currentCardId) {
            window.updateCardAttachmentCount(currentCardId, viewCardAttachments.length);
          }
        });
      });

      // Add edit event listeners
      document.querySelectorAll('.edit-attachment').forEach(link => {
        link.addEventListener('click', function(e) {
          e.preventDefault();
          const idx = parseInt(this.getAttribute('data-idx'));
          const att = viewCardAttachments[idx];

          // Pre-fill fields
          document.getElementById('viewEditCardLinkInput').value = att.link || att.path || '';
          document.getElementById('viewEditDisplayInput').value = att.displayText || '';

          // Store index for saving
          document.getElementById('viewEditLinkDropdown').setAttribute('data-edit-idx', idx);

          // Position dropdown under the ellipsis button
          const dropdown = document.getElementById('viewEditLinkDropdown');
          const ellipsisBtn = this.closest('.attachment-dropdown').querySelector('.attachment-action-btn');
          const rect = ellipsisBtn.getBoundingClientRect();

          // Get modal scroll offset
          const modalBody = document.querySelector('#viewCardModal .modal-body');
          const modalRect = modalBody.getBoundingClientRect();

          // Calculate position relative to modal
          dropdown.style.position = 'absolute';
          dropdown.style.zIndex = '1070';
          dropdown.style.top = `${rect.bottom - modalRect.top + modalBody.scrollTop}px`;
          dropdown.style.left = `${rect.left - modalRect.left}px`;
          dropdown.style.display = 'block';
        });
      });

      // Save edited link
      document.getElementById('viewSaveEditLinkBtn').addEventListener('click', function() {
        const dropdown = document.getElementById('viewEditLinkDropdown');
        const idx = parseInt(dropdown.getAttribute('data-edit-idx'));
        const link = document.getElementById('viewEditCardLinkInput').value.trim();
        const displayText = document.getElementById('viewEditDisplayInput').value.trim();

        if (!link) {
          showAlert('danger', `Please enter a link.`);
          return;
        }

        // Update attachment
        viewCardAttachments[idx].link = link;
        viewCardAttachments[idx].displayText = displayText;

        // Re-render and hide dropdown
        renderViewCardAttachments();
        dropdown.style.display = 'none';
        autoSaveViewCardAttachments();
      });

      // Cancel edit
      document.getElementById('viewCancelEditLinkBtn').addEventListener('click', function() {
        document.getElementById('viewEditLinkDropdown').style.display = 'none';
      });

      // Close edit dropdown when clicking outside
      document.addEventListener('click', function(e) {
        const dropdown = document.getElementById('viewEditLinkDropdown');
        if (dropdown.style.display === 'block' && !dropdown.contains(e.target) && !e.target.classList.contains('edit-attachment')) {
          dropdown.style.display = 'none';
        }
      });

      // Preview modal for any file type
      attachmentsContainer.querySelectorAll('.attachment-img-thumb, .attachment-file-thumb').forEach(el => {
        el.addEventListener('click', function(e) {
          const idx = this.getAttribute('data-idx');
          const att = viewCardAttachments[idx];
          const file = att.file;
          const fileName = att.displayText || (file ? file.name : '');
          const createdAt = att.createdAt ? new Date(att.createdAt).toLocaleDateString(undefined, {
            year: 'numeric',
            month: 'short',
            day: 'numeric'
          }) : '';

          // Hide all preview elements
          document.getElementById('previewModalImg').classList.add('d-none');
          document.getElementById('previewModalPdf').classList.add('d-none');
          document.getElementById('previewModalText').classList.add('d-none');
          document.getElementById('previewModalGeneric').classList.add('d-none');

          // Set description
          const modalDesc = document.getElementById('previewModalDescription');
          modalDesc.innerHTML = `
            <div>${fileName}</div>
            <div class="small text-white-50 mt-1">${createdAt}</div>
          `;

          // Server-side image
          if (att.type && att.type.startsWith('image/') && att.path) {
            document.getElementById('previewModalImg').src = att.path;
            document.getElementById('previewModalImg').classList.remove('d-none');
          }
          // Server-side PDF
          else if (att.type === 'application/pdf' && att.path) {
            document.getElementById('previewModalPdf').src = att.path;
            document.getElementById('previewModalPdf').classList.remove('d-none');
          }
          // Server-side text file
          else if (att.type && att.type.startsWith('text/') && att.path) {
            fetch(att.path)
              .then(response => response.text())
              .then(text => {
                document.getElementById('previewModalText').textContent = text;
                document.getElementById('previewModalText').classList.remove('d-none');
              });
          }
          // Generic file: show icon and filename
          else {
            document.getElementById('previewModalGeneric').innerHTML = `
              <i class="fas fa-file fa-4x mb-3"></i>
              <div>Preview is not available for this file type!</div>
            `;
            document.getElementById('previewModalGeneric').classList.remove('d-none');
          }

          const modal = new bootstrap.Modal(document.getElementById('previewModal'));
          modal.show();
        });
      });
    }

    // Make render function globally accessible
    window.renderViewCardAttachments = renderViewCardAttachments;

    // Custom file button logic
    const customChooseFileBtn = document.getElementById('viewCustomChooseFileBtn');
    const customCardAttachmentInput = document.getElementById('viewCustomCardAttachmentInput');
    const dropdownInstance = bootstrap.Dropdown.getOrCreateInstance(document.getElementById('viewCardAttachmentsDropdownBtn'));

    customChooseFileBtn.addEventListener('click', function() {
      customCardAttachmentInput.click();
    });

    // Update the file upload handler
    customCardAttachmentInput.addEventListener('change', function(e) {
      const file = e.target.files[0];
      if (!file) return;

      const currentCardId = document.getElementById('viewCardModal').getAttribute('data-card-id');

      // Validate card ID exists
      if (!currentCardId) {
        showAlert('danger', `Error: Card ID not found. Please close and reopen the card.`);
        return;
      }

      console.log('Uploading file:', file.name, 'to card:', currentCardId);

      const formData = new FormData();
      formData.append('attachment', file);
      formData.append('card_id', currentCardId);

      // Debug: Log FormData contents
      for (let pair of formData.entries()) {
        console.log(pair[0] + ': ' + pair[1]);
      }

      fetch('/boards/upload-attachment', {
          method: 'POST',
          headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
          },
          body: formData
        })
        .then(response => {
          // Always parse JSON first, regardless of status
          return response.json().then(data => {
            return {
              ok: response.ok,
              status: response.status,
              data: data
            };
          });
        })
        .then(result => {
          if (result.ok && result.data.success && result.data.attachment) {
            // Add to local array with the ID from database
            viewCardAttachments.push({
              id: result.data.attachment.id,
              path: result.data.attachment.path,
              name: result.data.attachment.name,
              type: result.data.attachment.type,
              displayText: result.data.attachment.name,
              createdAt: new Date()
            });
            renderViewCardAttachments();
            autoSaveViewCardAttachments();

            if (window.updateCardAttachmentCount) {
              window.updateCardAttachmentCount(currentCardId, viewCardAttachments.length);
            }
          } else {
            // Handle all error cases here
            const message = result.data.message || 'Unknown error';

            if (result.data.duplicate || message.toLowerCase().includes('file with this name has already been attached')) {
              showAlert('danger', 'A file with this name has already been added.');
            } else {
              showAlert('danger', 'Failed to upload file: ' + message);
            }
          }
        })
        .catch(error => {
          console.error('Upload error:', error);
          showAlert('danger', 'Error uploading file: ' + error.message);
        });
      e.target.value = '';
    });

    // Handle Insert button click
    const insertBtn = dropdownMenu.querySelector('.btn-primary');
    insertBtn.addEventListener('click', function() {
      const linkInput = document.getElementById('viewCardLinkInput');
      const displayInput = document.getElementById('viewDisplayInput');
      const dropdownInstance = bootstrap.Dropdown.getOrCreateInstance(document.getElementById('viewCardAttachmentsDropdownBtn'));

      const link = linkInput.value.trim();
      const displayText = displayInput.value.trim();
      const currentCardId = document.getElementById('viewCardModal').getAttribute('data-card-id');

      if (!link) {
        showAlert('danger', `Please enter a link.`);
        return;
      }

      // Prepare the new link object
      const newLink = {
        type: 'link',
        link: link,
        path: link,
        displayText: displayText || link,
        name: displayText || link
      };

      // Add to local array first
      viewCardAttachments.push(newLink);

      // Send the full array to backend
      fetch('/boards/update', {
          method: 'PUT',
          headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
          },
          body: JSON.stringify({
            action: 'update_card',
            card_id: currentCardId,
            field: 'attachments',
            value: viewCardAttachments
          })
        })
        .then(response => response.json())
        .then(data => {
          if (data.success) {
            renderViewCardAttachments();
            dropdownInstance.hide();
            autoSaveViewCardAttachments();

            if (window.updateCardAttachmentCount && currentCardId) {
              window.updateCardAttachmentCount(currentCardId, viewCardAttachments.length);
            }

            // Reset fields
            linkInput.value = '';
            displayInput.value = '';
          } else if (data.duplicate || (data.message && data.message.toLowerCase().includes('already been attached'))) {
            showAlert('danger', 'This link has already been attached to this card.');
            // Remove the duplicate from local array
            viewCardAttachments.pop();
          } else {
            showAlert('danger', 'Failed to add link: ' + (data.message || 'Unknown error'));
            viewCardAttachments.pop();
          }
        })
        .catch(error => {
          showAlert('danger', 'Error adding link: ' + error.message);
          viewCardAttachments.pop();
        });
    });

    // Reset attachments when modal closes
    document.getElementById('viewCardModal').addEventListener('hidden.bs.modal', function() {
      viewCardAttachments = [];
      renderViewCardAttachments();
    });

    // Initial render
    renderViewCardAttachments();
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

  function autoSaveViewCardAttachments() {
    const currentCardId = document.getElementById('viewCardModal').getAttribute('data-card-id');
    if (!currentCardId) return;

    // Map attachments to the format expected by the server
    const attachmentsToSave = viewCardAttachments.map(att => {
      const attachment = {};

      // Always include ID if it exists
      if (att.id) {
        attachment.id = att.id;
      }

      // For link attachments
      if (att.link || att.type === 'link') {
        attachment.type = 'link';
        attachment.link = att.link || att.path;
        attachment.path = att.link || att.path;
        attachment.displayText = att.displayText || att.name || null;
        attachment.name = att.displayText || att.name || att.link || att.path;
      }
      // For file attachments (already uploaded)
      else if (att.path) {
        attachment.type = att.type;
        attachment.path = att.path;
        attachment.name = att.name || att.displayText;
        attachment.displayText = att.displayText || att.name;
      }

      return attachment;
    });

    console.log('Saving attachments:', attachmentsToSave);

    autoSaveCardChanges(currentCardId, 'attachments', attachmentsToSave, (success, response) => {
      if (success) {
        console.log('Attachments updated successfully');
      } else {
        console.error('Failed to update attachments');
      }
    });
  }

  // Make globally accessible for use in renderViewCardAttachments
  window.autoSaveViewCardAttachments = autoSaveViewCardAttachments;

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
    let isDataLoadedSuccessfully = false;

    // Auto-save card title on blur and Enter key
    const cardTitleElement = document.getElementById('cardTitle');
    if (cardTitleElement) {
      const saveTitle = () => {
        // Check if data was loaded successfully before saving
        if (!isDataLoadedSuccessfully || !currentCardId) return;

        const newTitle = cardTitleElement.value.trim();
        const originalTitle = cardTitleElement.getAttribute('data-original-title') || '';

        if (newTitle !== originalTitle && newTitle !== '') {
          autoSaveCardChanges(currentCardId, 'title', newTitle, (success) => {
            if (success) {
              cardTitleElement.setAttribute('data-original-title', newTitle);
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
        // Check if data was loaded successfully before saving
        if (!isDataLoadedSuccessfully || !currentCardId) return;

        const newDescription = this.value.trim();
        const originalDescription = this.getAttribute('data-original-description') || '';

        if (newDescription !== originalDescription) {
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
        // Check if data was loaded successfully before saving
        if (!isDataLoadedSuccessfully || !currentCardId) return;

        const newDueDate = this.value;
        autoSaveCardChanges(currentCardId, 'due_date', newDueDate, (success) => {
          if (success) {
            updateCardPriority(newDueDate);
            updateCardInBoard(currentCardId, 'due_date', newDueDate);
          }
        });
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
          if (value) {
            let taskDateContainer = taskCard.querySelector('.task-date');

            // Get created date if it exists
            const createdDateSpan = taskCard.querySelector('.task-date .created-date');
            const createdDateText = createdDateSpan ? createdDateSpan.textContent : '';

            if (!taskDateContainer) {
              // Create new date container with both created and due dates
              taskDateContainer = document.createElement('div');
              taskDateContainer.className = 'task-date';
              taskDateContainer.innerHTML = `
              <i class="far fa-clock"></i>
              ${createdDateText ? `<span class="created-date" title="Created at">${createdDateText}</span><span class="date-separator">·</span>` : ''}
              <span class="due-date" title="Due date"></span>
            `;
              const taskBottom = taskCard.querySelector('.task-bottom');
              if (taskBottom) {
                taskBottom.insertBefore(taskDateContainer, taskBottom.querySelector('.task-stats'));
              }
            }

            // Update due date
            const dueDateSpan = taskDateContainer.querySelector('.due-date');
            if (dueDateSpan) {
              const date = new Date(value);
              const options = {
                day: '2-digit',
                month: 'short',
                year: '2-digit'
              };
              const formattedDate = date.toLocaleDateString('en-GB', options).replace(/,/g, '');
              dueDateSpan.textContent = formattedDate;
            }
          } else {
            // Remove the entire date container if no due date
            const taskDateContainer = taskCard.querySelector('.task-date');
            if (taskDateContainer) {
              taskDateContainer.remove();
            }
          }

          // Update border color based on due date
          const borderElement = taskCard.querySelector('.task-card-border');
          if (borderElement) {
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

        case 'attachments_count':
        case 'comments_count':
          const taskStats = taskCard.querySelector('.task-stats');
          if (!taskStats) break;

          const isAttachment = field === 'attachments_count';
          const icon = isAttachment ? 'fas fa-paperclip' : 'far fa-comments';

          // Find the stat item by checking each one
          let statItem = null;
          const statItems = taskStats.querySelectorAll('.task-stat-item');
          for (let item of statItems) {
            const iconElement = item.querySelector('i');
            if (iconElement && iconElement.className.includes(isAttachment ? 'fa-paperclip' : 'fa-comments')) {
              statItem = item;
              break;
            }
          }

          if (value > 0) {
            if (!statItem) {
              // Create new stat item
              statItem = document.createElement('div');
              statItem.className = 'task-stat-item';
              statItem.innerHTML = `<i class="${icon}"></i><span>${value}</span>`;
              taskStats.appendChild(statItem);
            } else {
              // Update existing stat item
              const countSpan = statItem.querySelector('span');
              if (countSpan) {
                countSpan.textContent = value;
              }
            }
          } else {
            // Remove stat item if count is 0
            if (statItem) {
              statItem.remove();
            }
          }
          break;
      }
    }

    // Set current card ID and load status when modal opens
    const originalOpenViewCardModal = window.openViewCardModal;
    window.openViewCardModal = function(taskId = null) {
      currentCardId = taskId;
      isDataLoadedSuccessfully = false; // Reset on each open
      originalOpenViewCardModal(taskId);
    };

    // Auto-save member changes
    window.autoSaveViewCardMembers = function(memberIds) {
      // Check if data was loaded successfully before saving
      if (isDataLoadedSuccessfully && currentCardId) {
        autoSaveCardChanges(currentCardId, 'members', memberIds, (success) => {});
      }
    };

    // Function to update attachment count in the board
    window.updateCardAttachmentCount = function(cardId, count) {
      updateCardInBoard(cardId, 'attachments_count', count);
    };

    // Function to update comment count in the board
    window.updateCardCommentCount = function(cardId, count) {
      updateCardInBoard(cardId, 'comments_count', count);
    };

    // Update load status when modal content changes
    const modalElement = document.getElementById('viewCardModal');
    const observer = new MutationObserver((mutations) => {
      mutations.forEach((mutation) => {
        if (mutation.type === 'attributes' && mutation.attributeName === 'data-load-success') {
          isDataLoadedSuccessfully = modalElement.getAttribute('data-load-success') === 'true';
        }
      });
    });

    observer.observe(modalElement, {
      attributes: true
    });

    // Reset when modal closes
    modalElement.addEventListener('hidden.bs.modal', function() {
      currentCardId = null;
      isDataLoadedSuccessfully = false;

      // Re-enable fields in case they were disabled due to error
      document.getElementById('cardTitle').disabled = false;
      document.getElementById('cardDescription').disabled = false;
      document.getElementById('cardDueDate').disabled = false;

      // Reset loading state
      document.getElementById('cardModalLoading').classList.add('d-none');
      document.getElementById('cardModalContent').classList.remove('loading');
    });

    // Save pending changes when modal is closing (only if data loaded successfully)
    modalElement.addEventListener('hide.bs.modal', function() {
      // Only attempt to save if data was loaded successfully
      if (!isDataLoadedSuccessfully || !currentCardId) return;

      // Force save title if changed
      const cardTitleElement = document.getElementById('cardTitle');
      if (cardTitleElement) {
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

      // Force save description if changed
      const cardDescriptionElement = document.getElementById('cardDescription');
      if (cardDescriptionElement) {
        const currentDescription = cardDescriptionElement.value.trim();
        const originalDescription = cardDescriptionElement.getAttribute('data-original-description') || '';

        if (currentDescription !== originalDescription) {
          autoSaveCardChanges(currentCardId, 'description', currentDescription);
        }
      }
    });
  }

  // NotificationManager class for handling notifications
  class NotificationManager {
    constructor() {
      this.notifications = [];
      this.container = null;
      this.init();
    }

    init() {
      this.createContainer();
      this.bindEvents();
    }

    createContainer() {
      if (this.container) return;
      
      this.container = document.createElement('div');
      this.container.id = 'notification-container';
      this.container.style.cssText = `
        position: fixed;
        top: 20px;
        right: 20px;
        z-index: 9999;
        max-width: 400px;
        pointer-events: none;
      `;
      document.body.appendChild(this.container);
    }

    show(message, type = 'info', duration = 4000) {
      const notification = this.createNotification(message, type);
      this.container.appendChild(notification);
      this.notifications.push(notification);

      // Animate in
      setTimeout(() => {
        notification.style.transform = 'translateX(0)';
        notification.style.opacity = '1';
      }, 10);

      // Auto remove
      if (duration > 0) {
        setTimeout(() => {
          this.remove(notification);
        }, duration);
      }

      return notification;
    }

    createNotification(message, type) {
      const notification = document.createElement('div');
      notification.className = `notification notification-${type}`;
      
      const colors = {
        success: '#d4edda',
        error: '#f8d7da',
        warning: '#fff3cd',
        info: '#d1ecf1'
      };

      const borderColors = {
        success: '#c3e6cb',
        error: '#f5c6cb',
        warning: '#ffeaa7',
        info: '#bee5eb'
      };

      const textColors = {
        success: '#155724',
        error: '#721c24',
        warning: '#856404',
        info: '#0c5460'
      };

      notification.style.cssText = `
        background-color: ${colors[type] || colors.info};
        border: 1px solid ${borderColors[type] || borderColors.info};
        color: ${textColors[type] || textColors.info};
        padding: 12px 16px;
        margin-bottom: 10px;
        border-radius: 4px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        transform: translateX(100%);
        opacity: 0;
        transition: all 0.3s ease;
        pointer-events: auto;
        font-size: 14px;
        line-height: 1.4;
        position: relative;
      `;

      const content = document.createElement('div');
      content.textContent = message;
      notification.appendChild(content);

      const closeBtn = document.createElement('button');
      closeBtn.innerHTML = '&times;';
      closeBtn.style.cssText = `
        position: absolute;
        top: 5px;
        right: 10px;
        background: none;
        border: none;
        font-size: 18px;
        color: inherit;
        cursor: pointer;
        padding: 0;
        width: 20px;
        height: 20px;
        display: flex;
        align-items: center;
        justify-content: center;
      `;
      
      closeBtn.onclick = () => this.remove(notification);
      notification.appendChild(closeBtn);

      return notification;
    }

    remove(notification) {
      if (!notification || !notification.parentNode) return;
      
      notification.style.transform = 'translateX(100%)';
      notification.style.opacity = '0';
      
      setTimeout(() => {
        if (notification.parentNode) {
          notification.parentNode.removeChild(notification);
        }
        const index = this.notifications.indexOf(notification);
        if (index > -1) {
          this.notifications.splice(index, 1);
        }
      }, 300);
    }

    success(message, duration = 4000) {
      return this.show(message, 'success', duration);
    }

    error(message, duration = 6000) {
      return this.show(message, 'error', duration);
    }

    warning(message, duration = 5000) {
      return this.show(message, 'warning', duration);
    }

    info(message, duration = 4000) {
      return this.show(message, 'info', duration);
    }

    bindEvents() {
      // Close notifications on Escape key
      document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
          this.notifications.forEach(notification => {
            this.remove(notification);
          });
        }
      });
    }

    clear() {
      this.notifications.forEach(notification => {
        this.remove(notification);
      });
    }
  }

  // Initialize notification manager
  const notificationManager = new NotificationManager();

  // Function to load existing comments for a card
  function loadCardComments(cardId) {
    const commentsFeed = document.querySelector('.comments-feed');
    if (!commentsFeed || !cardId) return;

    // Show loading state
    commentsFeed.innerHTML = '<div class="text-center py-3"><small class="text-muted">Loading comments...</small></div>';

    // Fetch comments from server
    fetch(`/boards/comments?card_id=${cardId}`, {
      headers: {
        'X-Requested-With': 'XMLHttpRequest'
      }
    })
    .then(response => response.json())
    .then(data => {
      if (data.success && data.comments) {
        displayComments(data.comments);
      } else {
        commentsFeed.innerHTML = '<div class="text-center py-3"><small class="text-muted">No comments yet</small></div>';
      }
    })
    .catch(error => {
      console.error('Error loading comments:', error);
      commentsFeed.innerHTML = '<div class="text-center py-3"><small class="text-muted text-danger">Failed to load comments</small></div>';
    });
  }

  // Function to display comments in the UI
  function displayComments(comments) {
    const commentsFeed = document.querySelector('.comments-feed');
    if (!commentsFeed) return;

    if (!comments || comments.length === 0) {
      commentsFeed.innerHTML = '<div class="text-center py-3"><small class="text-muted">No comments yet</small></div>';
      return;
    }

    commentsFeed.innerHTML = '';
    
    comments.forEach(comment => {
      const commentElement = document.createElement('div');
      commentElement.className = 'comment-item mb-3';
      
      // Format date
      const createdAt = new Date(comment.created_at);
      const timeStr = createdAt.toLocaleDateString('en-GB', {
        day: '2-digit',
        month: 'short',
        year: 'numeric'
      }) + ', ' + createdAt.toLocaleTimeString('en-US', {
        hour: '2-digit',
        minute: '2-digit',
        hour12: true
      });

      commentElement.innerHTML = `
        <div class="d-flex align-items-start">
          <div class="task-member-icon bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-2" 
               style="width: 32px; height: 32px; font-size: 12px;">
            ${comment.user?.name ? comment.user.name.charAt(0).toUpperCase() : (comment.user_create ? comment.user_create.charAt(0).toUpperCase() : 'U')}
          </div>
          <div class="flex-grow-1">
            <div class="d-flex align-items-center mb-1">
              <small class="fw-bold me-2">${comment.user?.name || comment.user_create || 'Unknown User'}</small>
              <small class="text-muted">${timeStr}</small>
            </div>
            <div class="comment-bubble bg-white p-2 view-card-comment-bubble">
              <small>${comment.content}</small>
            </div>
          </div>
        </div>
      `;

      commentsFeed.appendChild(commentElement);
    });
  }

  // Function to add comment with NotificationManager integration
  function initializeCommentSystem() {
    const commentInput = document.querySelector('.view-card-comments-section input[placeholder="Write a comment..."]');
    const commentsFeed = document.querySelector('.comments-feed');
    const addCommentBtn = document.getElementById('addCommentBtn');
    
    if (!commentInput || !commentsFeed) return;

    // Add event listener for Enter key and button click
    commentInput.addEventListener('keydown', function(e) {
      if (e.key === 'Enter' && !e.shiftKey) {
        e.preventDefault();
        addComment();
      }
    });

    // Add event listener for button click
    if (addCommentBtn) {
      addCommentBtn.addEventListener('click', function() {
        addComment();
      });
    }

    function addComment() {
      const content = commentInput.value.trim();
      if (!content) {
        notificationManager.warning('Please enter a comment');
        return;
      }

      // Prevent multiple submissions
      if (commentInput.disabled) {
        return;
      }

      // Get current card ID from modal
      const currentCardId = window.currentCardId || document.getElementById('cardTitle')?.getAttribute('data-card-id');
      if (!currentCardId) {
        notificationManager.error('Card ID not found');
        return;
      }

      // Show loading state
      const addCommentBtn = document.getElementById('addCommentBtn');
      commentInput.disabled = true;
      commentInput.placeholder = 'Adding comment...';
      if (addCommentBtn) {
        addCommentBtn.disabled = true;
        addCommentBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
      }
      
      // Add visual feedback
      commentInput.style.opacity = '0.6';

      // Send comment to server
      fetch('/boards/comments', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({
          card_id: currentCardId,
          comment_content: content
        })
      })
      .then(response => response.json())
      .then(data => {
        if (data.success) {
          notificationManager.success('Comment added successfully');
          
          // Add comment to UI
          addCommentToUI(data.comment);
          
          // Clear input
          commentInput.value = '';
        } else {
          notificationManager.error('Error adding comment: ' + (data.message || 'Unknown error'));
        }
      })
      .catch(error => {
        console.error('Error adding comment:', error);
        notificationManager.error('Failed to add comment. Please try again.');
      })
      .finally(() => {
        // Reset input state
        const addCommentBtn = document.getElementById('addCommentBtn');
        commentInput.disabled = false;
        commentInput.placeholder = 'Write a comment...';
        commentInput.style.opacity = '1';
        if (addCommentBtn) {
          addCommentBtn.disabled = false;
          addCommentBtn.innerHTML = '<i class="fas fa-paper-plane"></i>';
        }
      });
    }

    function addCommentToUI(comment) {
      if (!comment || !commentsFeed) return;

      const commentElement = document.createElement('div');
      commentElement.className = 'comment-item mb-3';
      
      // Format date
      const now = new Date();
      const timeStr = now.toLocaleString('en-US', {
        hour: '2-digit',
        minute: '2-digit',
        hour12: true
      });

      commentElement.innerHTML = `
        <div class="d-flex align-items-start">
          <div class="task-member-icon bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-2" 
               style="width: 32px; height: 32px; font-size: 12px;">
            ${comment.user?.name ? comment.user.name.charAt(0).toUpperCase() : 'U'}
          </div>
          <div class="flex-grow-1">
            <div class="comment-bubble bg-white p-2 view-card-comment-bubble">
              <div class="d-flex justify-content-between align-items-center mb-1">
                <small class="fw-bold text-muted">${comment.user?.name || 'Unknown User'}</small>
                <small class="text-muted">${timeStr}</small>
              </div>
              <p class="mb-0 text-dark">${comment.content}</p>
            </div>
          </div>
        </div>
      `;

      // Insert at the top of comments feed (after the first placeholder comment if exists)
      const firstComment = commentsFeed.querySelector('.comment-item');
      if (firstComment) {
        commentsFeed.insertBefore(commentElement, firstComment.nextSibling);
      } else {
        commentsFeed.appendChild(commentElement);
      }

      // Scroll to new comment
      commentElement.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
    }

    // Make addComment function globally accessible
    window.addComment = addComment;
  }

  document.addEventListener("DOMContentLoaded", () => {
    initializeViewMemberSelection();
    initializeViewAttachment();
    initializeCardAutoSave();
    initializeCommentSystem();
  });
</script>
