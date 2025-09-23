{{-- Create Card Modal --}}
<div class="modal fade" id="createCardModal" tabindex="-1" aria-labelledby="createCardModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header bg-primary justify-content-center position-relative">
        <h5 class="modal-title fw-bold text-white" id="createCardModalLabel">
          Create Card
        </h5>
        <button type="button" class="btn-close text-white position-absolute" style="right: 16px;" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="mb-4">
          <label class="fw-bold mb-2">Card Title</label>
          <input type="text" class="form-control" id="cardTitleInput" placeholder="Enter card title here...">
        </div>
        <div class="mb-4">
          <label class="fw-bold mb-2">Due Date</label>
          <input type="date" class="form-control" id="cardDueDateInput">
        </div>
        <div class="mb-4">
          <label class="fw-bold mb-2">Description</label>
          <textarea class="form-control" rows="3" id="cardDescriptionInput" placeholder="Enter card description here..."></textarea>
        </div>
        <div class="mb-4">
          <div class="d-flex justify-content-between align-items-center">
            <label class="fw-bold mb-0">Attachments</label>
            <div class="attachment-dropdown">
              <button type="button" class="btn btn-outline-primary btn-sm mt-3 dropdown-toggle" id="cardAttachmentsDropdownBtn" data-bs-toggle="dropdown" aria-expanded="false">
                <i class="fas fa-paperclip me-1"></i> Add
              </button>
              <div class="dropdown-menu py-0" aria-labelledby="cardAttachmentsDropdownBtn" style="width: 350px;" data-bs-auto-close="outside">
                <div class="dropdown-header text-center">
                  <h5 class="dropdown-title fw-bold mt-2">
                    Attachment
                  </h5>
                </div>
                <div class="dropdown-content pb-0 p-3">
                  <div class="attach-file-section mb-3">
                    <h6 class="dropdown-label text-dark mb-2">Attach a file from your computer</h6>
                    <input type="file" class="form-control d-none" id="customCardAttachmentInput">
                    <button type="button" class="btn btn-outline-primary btn-sm w-100 mb-0" id="customChooseFileBtn">Choose a file</button>
                  </div>
                  <div class="mb-3">
                    <h6 class="dropdown-label text-dark mb-2">Paste a link</h6>
                    <input type="text" class="form-control" id="cardLinkInput" placeholder="Paste a new link">
                  </div>
                  <div class="mb-3">
                    <h6 class="dropdown-label text-dark mb-2">Display text <small>(optional)</small></h6>
                    <input type="text" class="form-control" id="displayInput" placeholder="Text to display">
                  </div>
                  <div class="d-flex justify-content-end mt-3">
                    <button type="button" class="btn btn-primary btn-sm">Insert</button>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div id="attachmentsContainer">
            <div class="text-center text-muted py-3">
              <p class="mb-0">No attachments added yet</p>
              <small>Click "Add" to attach files or links</small>
            </div>
          </div>
        </div>
        <div class="mb-4">
          <div class="d-flex justify-content-between align-items-center">
            <label class="fw-bold mb-0">Team Members</label>
            <div class="member-dropdown">
              <button type="button" class="btn btn-outline-primary btn-sm mt-3 dropdown-toggle" id="cardMembersDropdownBtn" data-bs-toggle="dropdown" aria-expanded="false">
                <i class="fas fa-user-plus me-1"></i> Add
              </button>
              <div class="dropdown-menu py-0" aria-labelledby="cardMembersDropdownBtn" style="width: 350px;" data-bs-auto-close="outside">
                <div class="dropdown-header text-center">
                  <h5 class="dropdown-title fw-bold mt-2">
                    Member
                  </h5>
                </div>
                <div class="dropdown-content p-3">
                  <div class="mb-3">
                    <input type="text" class="form-control form-control" id="cardMemberSearch" placeholder="Search members">
                  </div>
                  <div class="mb-3">
                    <h6 class="dropdown-label text-dark mb-2">Selected members</h6>
                    <div id="cardBoardMembers">
                      <p class="dropdown-label text-muted mb-0 text-center py-2">No members</p>
                    </div>
                  </div>
                  <div>
                    <h6 class="dropdown-label text-dark mb-2">Available board members</h6>
                    <div id="cardAvailableUsers">
                      <p class="dropdown-label text-muted mb-0 text-center py-2">Loading members...</p>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div>
            <div id="cardMembersContainer">
              <div class="text-center text-muted py-3">
                <p class="mb-0">No members added yet</p>
                <small>Click "Add" to invite team members</small>
              </div>
            </div>
          </div>
          <input type="hidden" id="cardSelectedMemberIds" name="view_card_member_ids" value="">
        </div>
      </div>
      <div class="modal-footer border-0">
        <button type="button" class="btn bg-primary text-white w-100 fw-bold" id="createCardBtn">
          <i class="fas fa-check me-1"></i> Create Card
        </button>
      </div>
    </div>
  </div>
</div>

<style>
  /* Standardized styling for Create Card Modal */
  #createCardModal .form-control {
    border-radius: 6px;
  }

  #createCardModal .btn {
    border-radius: 6px;
  }

  /* Dropdown Styles */
  #createCardModal .dropdown-toggle {
    width: 112px;
  }

  #createCardModal .dropdown-toggle::after {
    display: none !important;
  }

  .dropdown-menu {
    border: 1px solid #dee2e6;
    box-shadow: 0 4px 16px rgba(0, 0, 0, 0.15);
    z-index: 1050;
  }

  /* Ensure dropdown works within modal */
  .modal .dropdown-menu {
    z-index: 1060;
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
    display: inline-flex;
    align-items: center;
    background: white;
    border-radius: 8px;
    transition: all 0.2s ease;
    position: relative;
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
    width: 40px;
    height: 40px;
    border-radius: 50%;
    object-fit: cover;
    margin-right: 5px;
  }

  .remove-member-btn {
    background: none;
    width: 32px;
    height: 32px;
    border: none;
    border-radius: 6px;
    font-size: 30px;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
  }

  .attachment-action-btn {
    background: #f8f9fa;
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
    background-color: #e2e6ea;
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
</style>

<script>
  // Opens the Create Card modal and resets its state
  function openCreateCardModal(listId) {
    const modal = new bootstrap.Modal(document.getElementById('createCardModal'));
    document.getElementById('createCardModal').setAttribute('data-list-id', listId);

    // Clear the form
    document.getElementById('cardTitleInput').value = '';
    document.getElementById('cardDueDateInput').value = '';
    document.getElementById('cardDescriptionInput').value = '';

    // Reset members and attachments containers
    document.getElementById('cardMembersContainer').innerHTML = `
      <div class="text-center text-muted py-3">
        <p class="mb-0">No members added yet</p>
        <small>Click "Add" to invite team members</small>
      </div>
    `;

    document.getElementById('attachmentsContainer').innerHTML = `
      <div class="text-center text-muted py-3">
        <p class="mb-0">No attachments added yet</p>
        <small>Click "Add" to attach files</small>
      </div>
    `;

    modal.show();
  }

  // Handles card member selection logic
  function initializeMemberSelection() {
    let cardAvailableUsers = @json($available_users ?? []);
    let cardSelectedMembers = [];

    // Render users when dropdown is shown
    const cardMembersDropdown = document.getElementById('cardMembersDropdownBtn');
    if (cardMembersDropdown) {
      cardMembersDropdown.addEventListener('shown.bs.dropdown', function() {
        renderCardAvailableUsers();
      });

      // Fallback: render on click
      cardMembersDropdown.addEventListener('click', function() {
        setTimeout(() => {
          renderCardAvailableUsers();
        }, 100);
      });

      // Prevent dropdown from closing on inner click
      const dropdownMenu = document.querySelector('#cardMembersDropdownBtn + .dropdown-menu');
      if (dropdownMenu) {
        dropdownMenu.addEventListener('click', function(e) {
          e.stopPropagation();
        });
      }

      // Handle user selection from available users
      document.addEventListener('click', function(e) {
        if (e.target.closest('#cardAvailableUsers .user-item')) {
          const userItem = e.target.closest('.user-item');
          const userId = parseInt(userItem.dataset.userId);
          const user = cardAvailableUsers.find(u => u.id === userId);

          if (user && !cardSelectedMembers.some(member => member.id === userId)) {
            cardSelectedMembers.push(user);
            renderCardAvailableUsers();
            renderCardSelectedMembers();
            updateCardMemberHiddenInput();
          }
        }
      });
    }

    // Render available users
    function renderCardAvailableUsers() {
      const container = document.getElementById('cardAvailableUsers');

      // Exclude already selected users
      const unselectedUsers = cardAvailableUsers.filter(user =>
        !cardSelectedMembers.some(member => member.id === user.id)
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

      // Handle click to select user
      container.querySelectorAll('.user-item').forEach(item => {
        item.addEventListener('click', function() {
          const userId = parseInt(this.dataset.userId);
          const user = cardAvailableUsers.find(u => u.id === userId);

          cardSelectedMembers.push(user);

          renderCardAvailableUsers();
          renderCardSelectedMembers();
          updateCardMemberHiddenInput();
        });
      });
    }

    // Render selected members
    function renderCardSelectedMembers() {
      const container = document.getElementById('cardMembersContainer');
      const boardMembersContainer = document.getElementById('cardBoardMembers');

      if (cardSelectedMembers.length === 0) {
        container.innerHTML = `
          <div class="text-center text-muted py-3">
            <p class="mb-0">No members added yet</p>
            <small>Click "Add" to invite team members</small>
          </div>
        `;
        boardMembersContainer.innerHTML = '<p class="dropdown-label text-muted mb-0 text-center py-2">No members</p>';
        return;
      }

      // Show selected members
      const selectedItems = cardSelectedMembers.map(member => `
        <div class="selected-member-item" data-user-id="${member.id}">
          <img src="${member.image}" alt="${member.name}" class="selected-member-avatar">
        </div>
      `).join('');

      container.innerHTML = selectedItems;

      // Show selected members in dropdown
      const boardMemberItems = cardSelectedMembers.map(member => `
        <div class="selected-member-dropdown-item" data-user-id="${member.id}">
          <img src="${member.image}" alt="${member.name}" class="user-avatar">
          <div class="user-info flex-grow-1">
            <h6>${member.name}</h6>
          </div>
          <button type="button" class="remove-member-btn" data-user-id="${member.id}">×</button>
        </div>
      `).join('');

      boardMembersContainer.innerHTML = boardMemberItems;

      // Remove member from dropdown
      boardMembersContainer.querySelectorAll('.remove-member-btn').forEach(btn => {
        btn.addEventListener('click', function(e) {
          e.stopPropagation();
          const userId = parseInt(this.dataset.userId);
          cardSelectedMembers = cardSelectedMembers.filter(member => member.id !== userId);
          renderCardAvailableUsers();
          renderCardSelectedMembers();
          updateCardMemberHiddenInput();
        });
      });
    }

    // Update hidden input with selected member IDs
    function updateCardMemberHiddenInput() {
      const memberIds = cardSelectedMembers.map(member => member.id).join(',');
      document.getElementById('cardSelectedMemberIds').value = memberIds;
    }

    // Search available users
    document.getElementById('cardMemberSearch').addEventListener('input', function(e) {
      const searchTerm = e.target.value.toLowerCase();
      const userItems = document.querySelectorAll('#cardAvailableUsers .user-item');

      userItems.forEach(item => {
        const userName = item.querySelector('.user-info h6').textContent.toLowerCase();
        const userEmail = item.querySelector('.user-info small');
        const userEmailText = userEmail ? userEmail.textContent.toLowerCase() : '';
        const matches = userName.includes(searchTerm) || userEmailText.includes(searchTerm);
        item.style.display = matches ? 'flex' : 'none';
      });
    });

    // Reset members when modal closes
    document.getElementById('createCardModal').addEventListener('hidden.bs.modal', function() {
      cardSelectedMembers = [];
      renderCardSelectedMembers();
      updateCardMemberHiddenInput();
      document.getElementById('cardMemberSearch').value = '';
    });
  }

  // Store attachments in an array
  let cardAttachments = [];

  // Handles attachment logic
  function initializeAttachment() {
    // Prevent dropdown from closing on inner click
    const dropdownMenu = document.querySelector('#cardAttachmentsDropdownBtn + .dropdown-menu');
    if (dropdownMenu) {
      dropdownMenu.addEventListener('click', function(e) {
        e.stopPropagation();
      });
    }

    // Render attachments in the container
    function renderCardAttachments() {
      const attachmentsContainer = document.getElementById('attachmentsContainer');
      if (!cardAttachments.length) {
        attachmentsContainer.innerHTML = `
          <div class="text-center text-muted py-3">
            <p class="mb-0">No attachments added yet</p>
            <small>Click \"Add\" to attach files or links</small>
          </div>
        `;
        return;
      }

      // Split attachments into files and links
      const fileAttachments = cardAttachments.filter(att => att.file);
      const linkAttachments = cardAttachments.filter(att => att.link && !att.file);

      let html = '';
      if (fileAttachments.length) {
        html += `<div class="mx-1"><h6 class="attachment-header">Files</h6></div>`;
        html += fileAttachments.map((att, idx) => {
          // Find the index in the main array for removal
          const mainIdx = cardAttachments.indexOf(att);
          return `
            <div class="attachment-text d-flex align-items-center mb-1 p-2 rounded">
              <span class="me-2"><i class="fas fa-file"></i></span> ${att.displayText || att.file.name}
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
      if (linkAttachments.length) {
        html += `<div class="mb-2 mt-3"><h6 class="attachment-header">Links</h6></div>`;
        html += linkAttachments.map((att, idx) => {
          const mainIdx = cardAttachments.indexOf(att);
          return `
            <div class="attachment-text d-flex align-items-center mb-1 p-2 bg-light rounded">
              <span class="me-2"><i class="fas fa-link"></i></span> <a class="attachment-link" href="${att.link}" target="_blank">${att.displayText || att.link}</a>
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
          cardAttachments.splice(idx, 1);
          renderCardAttachments();
        });
      });
    }

    // Custom file button logic
    const customChooseFileBtn = document.getElementById('customChooseFileBtn');
    const customCardAttachmentInput = document.getElementById('customCardAttachmentInput');
    const dropdownInstance = bootstrap.Dropdown.getOrCreateInstance(document.getElementById('cardAttachmentsDropdownBtn'));

    customChooseFileBtn.addEventListener('click', function() {
      customCardAttachmentInput.click();
    });

    customCardAttachmentInput.addEventListener('change', function(e) {
      const file = e.target.files[0];

      if (!file) return;
      cardAttachments.push({
        file: file,
        link: null,
        displayText: file.name
      });
      renderCardAttachments();
      dropdownInstance.hide();

      e.target.value = '';
    });

    // Handle Insert button click
    const insertBtn = dropdownMenu.querySelector('.btn-primary');
    insertBtn.addEventListener('click', function() {
      const linkInput = document.getElementById('cardLinkInput');
      const displayInput = document.getElementById('displayInput');
      const dropdownInstance = bootstrap.Dropdown.getOrCreateInstance(document.getElementById('cardAttachmentsDropdownBtn'));

      const link = linkInput.value.trim();
      const displayText = displayInput.value.trim();

      if (!link) {
        alert('Please enter a link.');
        return;
      }

      cardAttachments.push({
        file: null,
        link: link || null,
        displayText: displayText || null
      });
      renderCardAttachments();
      dropdownInstance.hide();

      // Reset fields
      linkInput.value = '';
      displayInput.value = '';
    });

    // Reset attachments when modal closes
    document.getElementById('createCardModal').addEventListener('hidden.bs.modal', function() {
      cardAttachments = [];
      renderCardAttachments();
    });

    // Initial render
    renderCardAttachments();
  }

  function addCardToList(card) {
    // Find the list container by list_id
    const listContainer = document.querySelector(`[data-list-id="${card.list_id}"] .cards-container`);
    if (!listContainer) return;

    // Build the card HTML (customize as needed)
    const cardHtml = `
      <div class="task-card" data-task-id="${card.id}" data-list-id="${card.list_id}" style="opacity: 0; transform: scale(0.8);">
        <div class="task-card-border task-card-border-${card.border_color || 'default'}"></div>
        <div class="task-card-content">
          <div class="task-user">${card.user_create || ''}</div>
          <div class="task-title">${card.title}</div>
          <div class="task-bottom">
            ${card.due_date ? `
              <div class="task-date">
                <i class="far fa-clock"></i>
                <span>${card.due_date_formatted || card.due_date}</span>
              </div>
            ` : ''}
            <div class="task-stats">
              ${card.comments_count > 0 ? `
                <div class="task-stat-item">
                  <i class="far fa-comments"></i>
                  <span>${card.comments_count}</span>
                </div>
              ` : ''}
              ${card.attachments_count > 0 ? `
                <div class="task-stat-item">
                  <i class="fas fa-paperclip"></i>
                  <span>${card.attachments_count}</span>
                </div>
              ` : ''}
            </div>
          </div>
        </div>
      </div>
    `;

    // Insert the new card at the correct position
    listContainer.insertAdjacentHTML('beforeend', cardHtml);

    // Animate the new card in
    const newCard = listContainer.lastElementChild;
    setTimeout(() => {
      newCard.style.transition = 'all 0.3s ease';
      newCard.style.opacity = '1';
      newCard.style.transform = 'scale(1)';
    }, 50);
  }

  // Function to create a new card
  function createCard() {
    const modal = document.getElementById('createCardModal');
    const listId = modal.getAttribute('data-list-id');
    const title = document.getElementById('cardTitleInput').value.trim();
    const dueDate = document.getElementById('cardDueDateInput').value;
    const description = document.getElementById('cardDescriptionInput').value.trim();
    const memberIds = document.getElementById('cardSelectedMemberIds').value;

    // FIXME: Validation
    if (!title) {
      alert('Card title is required!');
      return;
    }

    // Disable the create button to prevent double submission
    const createBtn = document.getElementById('createCardBtn');
    const originalText = createBtn.innerHTML;
    createBtn.disabled = true;
    createBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i> Creating...';

    // Build FormData
    const formData = new FormData();
    formData.append('card_title', title);
    formData.append('list_id', listId);
    formData.append('title', title);
    formData.append('due_date', dueDate || '');
    formData.append('description', description || '');
    formData.append('member_ids', memberIds || '');

    cardAttachments.forEach(att => {
      if (att.file) {
        formData.append('attachments[]', att.file);
      } else if (att.link) {
        // Send as an object with link and displayText
        formData.append('attachment_links[]', JSON.stringify({
          link: att.link,
          displayText: att.displayText || ''
        }));
      }
    });

    fetch('/boards', {
        method: 'POST',
        headers: {
          'X-Requested-With': 'XMLHttpRequest',
          'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: formData
      })
      .then(response => response.json())
      .then(data => {
        if (data.success) {
          // Close modal
          const modalInstance = bootstrap.Modal.getInstance(modal);
          modalInstance.hide();

          addCardToList(data.card);
        } else {
          alert('Failed to create card: ' + (data.message || 'Unknown error'));
        }
      })
      .catch(error => {
        console.error('Error creating card:', error);
        alert('Error creating card. Please try again.');
      })
      .finally(() => {
        // Re-enable the create button
        createBtn.disabled = false;
        createBtn.innerHTML = originalText;
      });
  }

  document.addEventListener("DOMContentLoaded", () => {
    initializeMemberSelection();
    initializeAttachment();
  });
</script>
