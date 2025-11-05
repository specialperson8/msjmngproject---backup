{{-- View Card Modal --}}
<div class="modal fade" id="viewCardModal" tabindex="-1" aria-labelledby="viewCardModalLabel" aria-hidden="true"
     data-modal-version="3.0">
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
        <button type="button" class="btn-close text-white position-absolute" style="right: 1rem;"
                data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body p-0">

        {{-- Main Content --}}
        <div id="cardModalContent" class="row g-0">
          {{-- Left Column - Card Details --}}
          <div class="col-md-7 p-4">
            <div class="mb-4">
              <h6 class="text-center view-card-priority" id="cardPriority"
                  style="background: #1890FF; color: #ffffff;">NORMAL</h6>
            </div>
            <div class="mb-4">
              <h5 class="w-bold ms-1 mb-2 text-uppercase" id="cardUser">User</h5>
              <textarea class="view-card-title-input mb-2" rows="2" id="cardTitle">Card title</textarea>
            </div>
            <div class="mb-4">
              <div class="row">
                <div class="col-md-4">
                  <label class="fw-bold mb-2">Created at</label>
                  <div class="input-group">
                    <input type="date" class="form-control view-card-form-input"
                           id="cardCreatedAt" disabled>
                  </div>
                </div>
                <div class="col-md-4">
                  <label class="fw-bold mb-2">Due date</label>
                  <div class="input-group">
                    <input type="date" class="form-control view-card-form-input"
                           id="cardDueDate">
                  </div>
                </div>
                <div class="col-md-4">
                  <label class="fw-bold mb-2">Set reminder</label>
                  <div class="reminder-dropdown">
                    <button
                            class="btn btn-outline-primary btn-sm dropdown-toggle w-100 view-card-action-btn"
                            type="button" id="reminderDropdown" data-bs-toggle="dropdown"
                            aria-expanded="false">
                      None
                    </button>
                    <ul class="dropdown-menu view-card-dropdown-menu"
                        aria-labelledby="reminderDropdown">
                      <li><a class="dropdown-item view-card-dropdown-item" href="#"
                           onclick="setReminder('None')">None</a></li>
                      <li><a class="dropdown-item view-card-dropdown-item" href="#"
                           onclick="setReminder('1 day before')">1 day before</a></li>
                      <li><a class="dropdown-item view-card-dropdown-item" href="#"
                           onclick="setReminder('2 days before')">2 days before</a></li>
                      <li><a class="dropdown-item view-card-dropdown-item" href="#"
                           onclick="setReminder('3 days before')">3 days before</a></li>
                      <li><a class="dropdown-item view-card-dropdown-item" href="#"
                           onclick="setReminder('1 week before')">1 week before</a></li>
                    </ul>
                  </div>
                </div>
              </div>
            </div>
            <div class="mb-4">
              <label class="fw-bold mb-2">Description</label>
              <textarea id="cardDescriptionEditor" class="form-control view-card-form-input" style="min-height:120px;"></textarea>
            </div>
            <div class="mb-4">
              <div class="d-flex justify-content-between align-items-center">
                <label class="fw-bold mb-0">Custom fields</label>
                <div class="custom-field-dropdown">
                  <button type="button" class="btn btn-outline-primary btn-sm dropdown-toggle"
                          id="viewCustomFieldDropdownBtn" data-bs-toggle="dropdown" aria-expanded="false">
                    <i class="fas fa-plus me-1"></i> Add
                  </button>
                  <div class="dropdown-menu py-0" aria-labelledby="viewCustomFieldDropdownBtn"
                       style="width: 350px;" data-bs-auto-close="outside">
                    <div class="dropdown-header text-center">
                      <h5 class="dropdown-title fw-bold mt-2">
                        Custom Field
                      </h5>
                    </div>
                    <div class="dropdown-content pb-0 p-3">
                      <div class="mb-3">
                        <h6 class="dropdown-label text-dark mb-2">Field name</h6>
                        <input type="text" class="form-control" id="viewCustomFieldName"
                               placeholder="Add a field name..">
                      </div>
                      <div class="mb-3">
                        <h6 class="dropdown-label text-dark mb-2">Field type</h6>
                        <select class="form-select" id="viewCustomFieldType">
                          <option value="">Select type..</option>
                          <option value="text">Text</option>
                          <option value="number">Number</option>
                          <option value="date">Date</option>
                        </select>
                      </div>
                      <div class="d-flex justify-content-end gap-2 mt-3">
                        <button type="button" class="btn btn-primary btn-sm"
                                id="viewCreateCustomField">
                          <span class="btn-text">Create</span>
                          <span class="btn-loading d-none text-white">
                            <i class="fas fa-spinner fa-spin me-1"></i>Creating...
                          </span>
                        </button>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <div id="viewCustomFieldsContainer"></div>

              {{-- Edit Custom Field Dropdown --}}
              <div id="viewEditCustomFieldDropdown" class="dropdown-menu py-0"
                   style="width: 350px; display: none;">
                <div class="dropdown-header text-center">
                  <h5 class="dropdown-title fw-bold mt-2">Edit Custom Field</h5>
                </div>
                <div class="dropdown-content pb-0 p-3">
                  <div class="mb-3">
                    <h6 class="dropdown-label text-dark mb-2">Field name</h6>
                    <input type="text" class="form-control" id="viewEditCustomFieldName"
                           placeholder="Enter field name">
                  </div>
                  <div class="mb-3">
                    <h6 class="dropdown-label text-dark mb-2">Field type</h6>
                    <select class="form-select" id="viewEditCustomFieldType">
                      <option value="">Select type..</option>
                      <option value="text">Text</option>
                      <option value="number">Number</option>
                      <option value="date">Date</option>
                    </select>
                  </div>
                  <div class="d-flex justify-content-end gap-2 mt-3">
                    <button type="button" class="btn btn-secondary btn-sm"
                            id="viewCancelEditCustomFieldBtn">Cancel</button>
                    <button type="button" class="btn btn-primary btn-sm"
                            id="viewSaveEditCustomFieldBtn">
                      <span class="btn-text">Save</span>
                      <span class="btn-loading d-none text-white">
                        <i class="fas fa-spinner fa-spin me-1"></i>Saving...
                      </span>
                    </button>
                  </div>
                </div>
              </div>

              {{-- Confirm Remove Custom Field Dropdown --}}
              <div id="viewConfirmRemoveCustomFieldDropdown" class="dropdown-menu py-0"
                   style="width: 320px; display: none;">
                <div class="dropdown-header text-center bg-danger">
                  <h5 class="dropdown-title fw-bold mt-2 text-white">
                    <i class="fas fa-exclamation-triangle me-2"></i>Remove Custom Field
                  </h5>
                </div>
                <div class="dropdown-content pb-0 p-3">
                  <p class="mb-2">Are you sure you want to remove this custom field?</p>
                  <div class="d-flex justify-content-end gap-2">
                    <button type="button" class="btn btn-secondary btn-sm"
                            id="viewCancelRemoveCustomFieldBtn">Cancel</button>
                    <button type="button" class="btn btn-danger btn-sm"
                            id="viewConfirmRemoveCustomFieldBtn">
                      <span class="btn-text">Remove</span>
                      <span class="btn-loading d-none text-white">
                        <i class="fas fa-spinner fa-spin me-1"></i>Removing...
                      </span>
                    </button>
                  </div>
                </div>
              </div>
            </div>
            <div class="mb-4">
              <div class="d-flex justify-content-between align-items-center">
                <label class="fw-bold mb-0">Attachments</label>
                <div class="attachment-dropdown">
                  <button type="button" class="btn btn-outline-primary btn-sm mt-3 dropdown-toggle"
                          id="viewCardAttachmentsDropdownBtn" data-bs-toggle="dropdown"
                          aria-expanded="false">
                    <i class="fas fa-paperclip me-1"></i> Add
                  </button>
                  <div class="dropdown-menu py-0" aria-labelledby="viewCardAttachmentsDropdownBtn"
                       style="width: 350px;" data-bs-auto-close="outside">
                    <div class="dropdown-header text-center">
                      <h5 class="dropdown-title fw-bold mt-2">
                        Attachment
                      </h5>
                    </div>
                    <div class="dropdown-content pb-0 p-3">
                      <div class="attach-file-section mb-3">
                        <h6 class="dropdown-label text-dark mb-2">Attach files from your
                          computer</h6>
                        <input type="file" class="form-control d-none"
                               id="viewCustomCardAttachmentInput" multiple>
                        <button type="button"
                                class="btn btn-outline-primary btn-sm w-100 mb-0"
                                id="viewCustomChooseFileBtn">
                          <span class="btn-text">Choose file(s)</span>
                          <span class="btn-loading d-none">
                            <i class="fas fa-spinner fa-spin me-1"></i>Uploading...
                          </span>
                        </button>
                        <small class="text-muted d-block mt-1">Max 5 files, 10MB each</small>
                      </div>
                      <div class="mb-3">
                        <h6 class="dropdown-label text-dark mb-2">Paste a link</h6>
                        <input type="text" class="form-control" id="viewCardLinkInput"
                               placeholder="Paste a new link">
                      </div>
                      <div class="mb-3">
                        <h6 class="dropdown-label text-dark mb-2">Display text
                          <small>(optional)</small>
                        </h6>
                        <input type="text" class="form-control" id="viewDisplayInput"
                               placeholder="Text to display">
                      </div>
                      <div class="d-flex justify-content-end mt-3">
                        <button type="button" class="btn btn-primary btn-sm" id="viewInsertAttachmentBtn">
                          <span class="btn-text">Insert</span>
                          <span class="btn-loading d-none text-white">
                            <i class="fas fa-spinner fa-spin me-1"></i>Inserting...
                          </span>
                        </button>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <div id="viewAttachmentsContainer"></div>
              {{-- Edit links dropdown --}}
              <div id="viewEditLinkDropdown" class="dropdown-menu" style="display:none; width:350px;">
                <div class="dropdown-header text-center">
                  <h5 class="dropdown-title fw-bold">Edit Link</h5>
                </div>
                <div class="dropdown-content pb-0 p-3">
                  <div class="mb-3">
                    <h6 class="dropdown-label text-dark mb-2">Paste a link</h6>
                    <input type="text" class="form-control" id="viewEditCardLinkInput"
                           placeholder="Paste a new link">
                  </div>
                  <div class="mb-3">
                    <h6 class="dropdown-label text-dark mb-2">Display text
                      <small>(optional)</small>
                    </h6>
                    <input type="text" class="form-control" id="viewEditDisplayInput"
                           placeholder="Text to display">
                  </div>
                  <div class="d-flex justify-content-end mt-3">
                    <button type="button" class="btn btn-primary btn-sm"
                            id="viewSaveEditLinkBtn">
                      <span class="btn-text">Save</span>
                      <span class="btn-loading d-none text-white">
                        <i class="fas fa-spinner fa-spin me-1"></i>Saving...
                      </span>
                    </button>
                    <button type="button" class="btn btn-secondary btn-sm ms-2"
                            id="viewCancelEditLinkBtn">Cancel</button>
                  </div>
                </div>
              </div>

              {{-- Confirm Remove Attachment Dropdown --}}
              <div id="viewConfirmRemoveAttachmentDropdown" class="dropdown-menu py-0"
                   style="width: 320px; display: none;">
                <div class="dropdown-header text-center bg-danger">
                  <h5 class="dropdown-title fw-bold mt-2 text-white">
                    <i class="fas fa-exclamation-triangle me-2"></i>Remove Attachment
                  </h5>
                </div>
                <div class="dropdown-content pb-0 p-3">
                  <p class="mb-2">Are you sure you want to remove this attachment?</p>
                  <p class="text-muted mb-3"><small>This action cannot be undone.</small></p>
                  <div class="d-flex justify-content-end gap-2">
                    <button type="button" class="btn btn-secondary btn-sm"
                            id="viewCancelRemoveAttachmentBtn">Cancel</button>
                    <button type="button" class="btn btn-danger btn-sm"
                            id="viewConfirmRemoveAttachmentBtn">
                      <span class="btn-text">Remove</span>
                      <span class="btn-loading d-none text-white">
                        <i class="fas fa-spinner fa-spin me-1"></i>Removing...
                      </span>
                    </button>
                  </div>
                </div>
              </div>
            </div>
            <div class="mb-4">
              <div class="d-flex justify-content-between align-items-center">
                <label class="fw-bold mb-0">Team members</label>
                <div class="member-dropdown">
                  <button type="button" class="btn btn-outline-primary btn-sm mt-3 dropdown-toggle"
                          id="viewCardMembersDropdownBtn" data-bs-toggle="dropdown"
                          aria-expanded="false">
                    <i class="fas fa-user-plus me-1"></i> Add
                  </button>
                  <div class="dropdown-menu py-0" aria-labelledby="viewCardMembersDropdownBtn"
                       style="width: 350px;" data-bs-auto-close="outside">
                    <div class="dropdown-header text-center">
                      <h5 class="dropdown-title fw-bold mt-2">
                        Member
                      </h5>
                    </div>
                    <div class="dropdown-content p-3">
                      <div class="mb-3">
                        <input type="text" class="form-control form-control"
                               id="viewCardMemberSearch" placeholder="Search members">
                      </div>
                      <div class="mb-3">
                        <h6 class="dropdown-label text-dark mb-2">Selected members</h6>
                        <div id="viewCardBoardMembers">
                          <p class="dropdown-label text-muted mb-0 text-center py-2">No
                            members</p>
                        </div>
                      </div>
                      <div>
                        <h6 class="dropdown-label  text-dark mb-2">Available board members</h6>
                        <div id="viewCardAvailableUsers"
                             style="max-height: 200px; overflow-y: auto;">
                          <p class="dropdown-label text-center py-2 text-muted">Loading
                            members...</p>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <div id="viewCardMembersContainer"></div>
              <input type="hidden" id="viewCardSelectedMemberIds" name="view_card_member_ids"
                     value="">
            </div>
          </div>

          {{-- Right Column - Comments and Activities --}}
          <div class="col-md-5">
            <div class="bg-light h-100 p-4 d-flex flex-column view-card-comments-section">
              {{-- Header Section --}}
              <div class="comments-section-header mb-0">
                <div class="d-flex justify-content-between align-items-center">
                  <label class="fw-bold mb-0 comments-section-label">
                    Comments & Activities
                  </label>
                  <div class="filter-dropdown">
                    <button class="btn btn-outline-primary btn-sm dropdown-toggle mt-3" type="button"
                            id="filterDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                      <i class="fas fa-filter me-1"></i>
                      <span id="filterText">Comments</span>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end view-card-dropdown-menu"
                        aria-labelledby="filterDropdown">
                      <li><a class="dropdown-item view-card-dropdown-item" href="#"
                           onclick="filterComments('all')">
                          <i class="fas fa-list me-2"></i>All
                        </a></li>
                      <li><a class="dropdown-item view-card-dropdown-item" href="#"
                           onclick="filterComments('comments')">
                          <i class="fas fa-comment me-2"></i>Comments
                        </a></li>
                      <li><a class="dropdown-item view-card-dropdown-item" href="#"
                           onclick="filterComments('activities')">
                          <i class="fas fa-clock me-2"></i>Activities
                        </a></li>
                    </ul>
                  </div>
                </div>
              </div>

              {{-- Comment Input Section --}}
              <div class="comment-input-wrapper mb-2">
                {{-- Reply Preview (WhatsApp-style) --}}
                <div id="reply-preview" class="reply-preview d-none mb-2">
                  <div class="reply-preview-content">
                    <div class="reply-preview-header">
                      <i class="fas fa-reply me-2"></i>
                      <span>Replying to&nbsp;<strong id="reply-to-user"></strong></span>
                      <button type="button" class="btn-close-reply"
                              onclick="closeReplyPreview()">
                        <i class="fas fa-times"></i>
                      </button>
                    </div>
                    <div class="reply-preview-text" id="reply-preview-text"></div>
                  </div>
                </div>

                <div class="comment-input-group">
                  <textarea id="comment-input"
                            class="form-control view-card-form-input comment-textarea"
                            placeholder="Write a comment..."
                            rows="1"></textarea>
                </div>

                {{-- Action Buttons (Hidden by default, shown on focus) --}}
                <div id="comment-action-buttons" class="comment-action-buttons d-none">
                  <button type="button" id="cancelCommentBtn" class="btn btn-sm btn-outline-secondary">
                    Cancel
                  </button>
                  <button type="button" id="addCommentBtn" class="btn btn-sm btn-primary">
                    <i class="fas fa-paper-plane me-1"></i>
                    Comment
                  </button>
                </div>

                {{-- Mention Dropdown - positioned absolutely within this container --}}
                <div id="mention-dropdown" class="mention-dropdown d-none">
                  <div class="mention-header">
                    <small class="text-muted">Mention someone</small>
                  </div>
                  <div id="mention-list" class="mention-list">
                    {{-- Dynamic mention suggestions will be populated here --}}
                  </div>
                </div>
              </div>

              {{-- Comments and Activities Feed --}}
              <div class="comments-feed-wrapper flex-grow-1">
                <div class="comments-feed">
                  {{-- Dynamic content will be populated here by JavaScript --}}
                  <div class="text-center text-muted py-4" id="commentsLoadingPlaceholder">
                    <div class="spinner-border spinner-border-sm text-primary mb-2" role="status">
                      <span class="visually-hidden">Loading...</span>
                    </div>
                    <p class="mb-0 small">Loading comments...</p>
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
        <button type="button" class="btn-close text-white position-absolute top-0 end-0 m-4"
                data-bs-dismiss="modal" aria-label="Close" style="z-index:1052;"></button>
        <div class="modal-body d-flex flex-column align-items-center justify-content-center p-0"
             style="height:100vh;">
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

  /* Enhanced Comments and Activities Section Styles */
  .view-card-comments-section {
    background: #f8f9fa;
    border-radius: 0 0 8px 0;
  }

  /* Comments Section Header */
  .comments-section-header {
    border-bottom: 1px solid #e9ecef;
    padding-bottom: 12px;
  }

  .comments-section-label {
    font-size: 16px;
    color: #495057;
    display: flex;
    align-items: center;
  }

  /* Filter Dropdown */
  .filter-dropdown .dropdown-toggle {
    font-size: 0.875rem;
    padding: 6px 12px;
    border-radius: 6px;
    font-weight: 500;
    min-width: auto;
  }

  .filter-dropdown .dropdown-toggle::after {
    margin-left: 6px;
  }

  /* Comment Input Wrapper */
  .comment-input-wrapper {
    position: relative;
  }

  /* Comment Input Group - Consistent with other inputs */
  .comment-input-group {
    display: flex;
    gap: 8px;
    align-items: flex-end;
  }

  .comment-textarea {
    flex: 1;
    resize: none;
    min-height: 38px;
    max-height: 150px;
    padding: 10px 14px;
    font-size: 0.875rem;
    border-radius: 6px;
    border: 1px solid #dee2e6;
    transition: all 0.2s ease;
    overflow-y: hidden;
    line-height: 1.5;
  }

  .comment-textarea:focus {
    border-color: #007bff;
    box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.1);
    outline: none;
  }

  .comment-textarea::placeholder {
    color: #adb5bd;
  }

  /* Comment Action Buttons */
  .comment-action-buttons {
    display: flex;
    justify-content: flex-end;
    gap: 8px;
    margin-top: 8px;
  }

  .comment-action-buttons.d-none {
    display: none !important;
  }

  @keyframes slideDown {
    from {
      opacity: 0;
      transform: translateY(-10px);
    }

    to {
      opacity: 1;
      transform: translateY(0);
    }
  }

  /* Remove old send button styles */
  .btn-send-comment {
    background: linear-gradient(135deg, #007bff, #0056b3);
    border: none;
    color: white;
    border-radius: 6px;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: all 0.2s ease;
    flex-shrink: 0;
  }

  .btn-send-comment:hover {
    background: linear-gradient(135deg, #0056b3, #004085);
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(0, 123, 255, 0.3);
  }

  .btn-send-comment:active {
    transform: translateY(0);
  }

  .btn-send-comment i {
    font-size: 0.875rem;
  }

  /* Comments Feed Wrapper */
  .comments-feed-wrapper {
    overflow: hidden;
    display: flex;
    flex-direction: column;
  }

  /* Comments Feed Styling */
  .comments-feed {
    max-height: 100vh;
    overflow-y: auto;
    padding-right: 4px;
    scrollbar-width: thin;
    scrollbar-color: #dee2e6 transparent;
  }

  .comments-feed::-webkit-scrollbar {
    width: 5px;
  }

  .comments-feed::-webkit-scrollbar-track {
    background: transparent;
  }

  .comments-feed::-webkit-scrollbar-thumb {
    background: #dee2e6;
    border-radius: 3px;
  }

  .comments-feed::-webkit-scrollbar-thumb:hover {
    background: #adb5bd;
  }

  /* Activity Item Styling - Consistent with other cards */
  .activity-item {
    padding: 12px 14px;
    margin-bottom: 12px;
    background: white;
    border: 1px solid #e9ecef;
    border-left: 3px solid #28a745;
    border-radius: 6px;
    transition: all 0.2s ease;
  }

  .activity-item:hover {
    border-left-color: #218838;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
    transform: translateX(2px);
  }

  .activity-icon {
    background: #28a745;
    color: white;
    width: 32px;
    height: 32px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 0.875rem;
    flex-shrink: 0;
  }

  .activity-description {
    color: #495057;
    font-size: 0.875rem;
    line-height: 1.5;
  }

  .activity-description strong {
    color: #212529;
    font-weight: 600;
  }

  .activity-time {
    font-size: 0.75rem;
    color: #6c757d;
  }

  /* Comment Item Styling - Consistent with Activities */
  .comment-item {
    padding: 12px 14px;
    margin-bottom: 12px;
    background: white;
    border-radius: 6px;
    border: 1px solid #e9ecef;
    border-left: 3px solid #007bff;
    transition: all 0.2s ease;
    overflow: hidden;
    word-wrap: break-word;
  }

  .comment-item:hover {
    border-left-color: #0056b3;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
    transform: translateX(2px);
  }

  .comment-header {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-bottom: 8px;
  }

  .comment-author {
    font-weight: 600;
    color: #212529;
    font-size: 0.875rem;
  }

  .comment-time {
    font-size: 0.75rem;
    color: #6c757d;
  }

  .view-card-comment-bubble {
    background: transparent;
    border: none;
    border-radius: 0;
    padding: 0;
    margin-top: 0;
    font-size: 0.875rem;
    line-height: 1.5;
    color: #495057;
  }

  /* Avatar Styling - Consistent with Activities */
  .view-card-avatar {
    width: 32px;
    height: 32px;
    border-radius: 50%;
    object-fit: cover;
    border: 2px solid #fff;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    flex-shrink: 0;
  }

  .task-member-icon {
    width: 32px;
    height: 32px;
    border-radius: 50%;
    border: 2px solid #fff;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    background: #007bff;
    color: white;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 600;
    font-size: 0.875rem;
    flex-shrink: 0;
  }

  /* Empty State Styling */
  .comments-feed .text-center {
    padding: 32px 20px;
    color: #adb5bd;
  }

  .comments-feed .text-center .spinner-border {
    margin-bottom: 8px;
  }

  /* New Comment Highlight */
  .comment-item.new-comment {
    background: #e7f5ff;
    border-left-color: #007bff;
    animation: highlightFade 2s ease-out;
  }

  @keyframes highlightFade {
    0% {
      background: #cce5ff;
    }

    100% {
      background: white;
    }
  }

  /* Mention Dropdown Styling */
  .mention-dropdown {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    z-index: 1060;
    background: white;
    border: 1px solid #e9ecef;
    border-radius: 8px;
    box-shadow: 0 8px 24px rgba(0, 0, 0, 0.15);
    margin-top: 50px;
    max-height: 300px;
    overflow-y: auto;
    min-width: 300px;
    font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
  }

  .mention-header {
    padding: 8px 16px;
    border-bottom: 1px solid #e9ecef;
    background: #f8f9fa;
    border-radius: 8px 8px 0 0;
  }

  .mention-list {
    padding: 4px;
    max-height: 250px;
    overflow-y: auto;
    overflow-x: hidden;
  }

  /* Animations */
  @keyframes fadeInUp {
    from {
      opacity: 0;
      transform: translateY(10px);
    }

    to {
      opacity: 1;
      transform: translateY(0);
    }
  }

  .comment-item,
  .activity-item {
    animation: fadeInUp 0.3s ease-out;
  }

  /* Responsive Design */
  @media (max-width: 768px) {
    .view-card-comments-section {
      padding: 16px;
    }

    .comments-feed {
      max-height: 45vh;
    }

    .comment-textarea {
      font-size: 0.8125rem;
      padding: 8px 12px;
    }

    .btn-send-comment {
      width: 38px;
      height: 38px;
    }

    .view-card-avatar,
    .task-member-icon {
      width: 32px;
      height: 32px;
      font-size: 0.8125rem;
    }

    .comment-author {
      font-size: 0.8125rem;
    }

    .comment-time,
    .activity-time {
      font-size: 0.6875rem;
    }

    .view-card-comment-bubble {
      font-size: 0.8125rem;
      padding: 8px 10px;
    }

    .activity-description {
      font-size: 0.8125rem;
    }

    .filter-dropdown .dropdown-toggle {
      font-size: 0.8125rem;
      padding: 5px 10px;
    }

    .comments-section-label {
      font-size: 0.875rem;
    }
  }

  /* Reply Preview Styling */
  .reply-preview {
    background: #fff;
    border: 1px solid #e9ecef;
    border-left: 3px solid #007bff;
    border-radius: 6px;
    padding: 8px 12px;
    margin-bottom: 8px;
  }

  .reply-preview-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    font-size: 0.75rem;
    color: #007bff;
    margin-bottom: 4px;
  }

  .reply-preview-text {
    font-size: 0.8125rem;
    color: #6c757d;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
  }

  .comment-bubble {
    background: transparent;
    border: none;
    border-radius: 0;
    padding: 0;
    box-shadow: none;
    position: relative;
    margin-top: 0;
    overflow: hidden;
    word-wrap: break-word;
    min-width: 0;
  }

  .comment-bubble::before {
    display: none;
  }

  .comment-author-info {
    display: flex;
    align-items: center;
    margin-bottom: 8px;
    gap: 10px;
  }

  .comment-author-name {
    font-weight: 600;
    color: #212529;
    font-size: 0.875rem;
    margin: 0;
  }

  .comment-timestamp {
    color: #6c757d;
    font-size: 0.75rem;
    background: transparent;
    padding: 0;
    border-radius: 0;
    font-weight: 400;
  }

  .comment-content {
    color: #495057;
    font-size: 0.875rem;
    line-height: 1.5;
    margin: 0;
    word-wrap: break-word;
    overflow-wrap: break-word;
    word-break: break-word; /* Break long words like URLs */
    white-space: pre-wrap;
    max-width: 100%;
    overflow: hidden; /* Prevent horizontal overflow */
  }
  
  /* Ensure links inside comments also break properly */
  .comment-content a {
    word-wrap: break-word;
    overflow-wrap: break-word;
    word-break: break-all; /* Force break for very long URLs */
    display: inline-block;
    max-width: 100%;
  }

  /* Profile Image - Consistent with Activity Icons */
  .comment-avatar {
    width: 32px !important;
    height: 32px !important;
    border-radius: 50%;
    border: 2px solid #ffffff;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    object-fit: cover;
    transition: none;
  }

  .comment-avatar:hover {
    transform: none;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
  }

  .comment-avatar-placeholder {
    width: 32px !important;
    height: 32px !important;
    border-radius: 50%;
    background: #007bff;
    color: white;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 0.875rem;
    font-weight: 600;
    border: 2px solid #ffffff;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    transition: none;
  }

  .comment-avatar-placeholder:hover {
    transform: none;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    background: #007bff;
  }

  /* Comment Actions (Reply, Reactions) */
  .comment-actions {
    display: flex;
    align-items: center;
    justify-content: flex-end;
    gap: 8px;
    margin-top: 8px;
    padding: 0;
  }

  .comment-action-btn {
    background: none;
    border: none;
    padding: 4px 8px;
    border-radius: 4px;
    font-size: 0.75rem;
    color: #6c757d;
    cursor: pointer;
    transition: all 0.2s ease;
    display: flex;
    align-items: center;
    gap: 4px;
  }

  .comment-action-btn:hover {
    background: #f8f9fa;
    color: #007bff;
  }

  .comment-action-btn.active {
    background: #e7f1ff;
    color: #007bff;
    font-weight: 600;
  }

  /* Reactions */
  .comment-reactions {
    display: flex;
    align-items: center;
    gap: 4px;
    margin-top: 6px;
    flex-wrap: wrap;
    margin-bottom: 4px;
  }

  .reaction-item {
    background: #f0f2f5;
    border: 1px solid #e4e6ea;
    border-radius: 12px;
    padding: 2px 6px;
    font-size: 0.75rem;
    display: flex;
    align-items: center;
    gap: 3px;
    cursor: pointer;
    transition: all 0.2s ease;
    user-select: none;
    min-height: 18px;
    box-shadow: 0 1px 2px rgba(0, 0, 0, 0.1);
  }

  .reaction-item:hover {
    background: #e4e6ea;
    border-color: #d0d7de;
    transform: scale(1.05);
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.15);
  }

  .reaction-item.user-reacted {
    background: #e3f2fd;
    border-color: #2196f3;
    color: #1976d2;
    font-weight: 600;
  }

  .reaction-item.user-reacted:hover {
    background: #bbdefb;
    border-color: #1976d2;
  }

  .reaction-emoji {
    font-size: 0.85rem;
    line-height: 1;
  }

  .reaction-count {
    font-size: 0.7rem;
    color: #65676b;
    font-weight: 500;
    min-width: 8px;
    text-align: center;
  }

  .reaction-item.user-reacted .reaction-count {
    color: #1976d2;
  }

  /* Emoji Picker */
  .emoji-picker {
    position: absolute;
    top: 100%;
    left: 0;
    background: white;
    border: 1px solid #e9ecef;
    border-radius: 12px;
    box-shadow: 0 4px 16px rgba(0, 0, 0, 0.1);
    padding: 12px;
    z-index: 1060;
    display: grid;
    grid-template-columns: repeat(6, 1fr);
    gap: 8px;
    min-width: 200px;
  }

  .emoji-option {
    background: none;
    border: none;
    font-size: 1.2rem;
    padding: 8px;
    border-radius: 8px;
    cursor: pointer;
    transition: all 0.2s ease;
    display: flex;
    align-items: center;
    justify-content: center;
  }

  .emoji-option:hover {
    background: rgba(32, 201, 151, 0.1);
    transform: scale(1.1);
  }

  /* Reply Thread */
  .reply-thread {
    margin-left: 8px;
    margin-top: 12px;
    border-left: 2px solid #17a2b8;
    padding-left: 12px;
    background: rgba(23, 162, 184, 0.03);
    border-radius: 0 4px 4px 0;
  }

  .reply-thread-header {
    margin-bottom: 8px;
  }

  .reply-thread-header .badge {
    background: #17a2b8;
    font-size: 0.7rem;
    padding: 4px 8px;
    border-radius: 4px;
  }

  .reply-item {
    padding: 8px 10px;
    margin-bottom: 8px;
    background: white;
    border-radius: 4px;
    border-left: 2px solid #17a2b8;
    box-shadow: 0 1px 2px rgba(0, 0, 0, 0.05);
    transition: all 0.2s ease;
    overflow: hidden;
    word-wrap: break-word;
  }

  .reply-item:hover {
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.08);
    transform: translateX(2px);
  }

  .reply-item:last-child {
    margin-bottom: 0;
  }

  .reply-icon {
    color: #17a2b8;
    margin-right: 6px;
    margin-top: 2px;
    font-size: 0.7rem;
    flex-shrink: 0;
  }

  .reply-avatar {
    width: 24px;
    height: 24px;
    border-radius: 50%;
    object-fit: cover;
    border: 2px solid #17a2b8;
    flex-shrink: 0;
  }

  .reply-avatar.nested {
    width: 22px;
    height: 22px;
    border: 1.5px solid #6c757d;
  }

  .reply-bubble {
    flex: 1;
    overflow: hidden;
    word-wrap: break-word;
    min-width: 0;
  }

  .reply-author {
    font-size: 0.8rem;
    color: #212529;
    margin: 0;
    font-weight: 600;
  }

  .reply-time {
    font-size: 0.7rem;
    color: #6c757d;
  }

  .reply-content {
    margin: 4px 0;
    font-size: 0.8rem;
    color: #495057;
    line-height: 1.4;
    word-wrap: break-word;
    overflow-wrap: break-word;
    word-break: break-word; /* Break long words like URLs */
    white-space: pre-wrap;
    max-width: 100%;
    overflow: hidden; /* Prevent horizontal overflow */
  }
  
  /* Ensure links inside replies also break properly */
  .reply-content a {
    word-wrap: break-word;
    overflow-wrap: break-word;
    word-break: break-all; /* Force break for very long URLs */
    display: inline-block;
    max-width: 100%;
  }

  .reply-actions {
    display: flex;
    justify-content: flex-end;
    margin-top: 4px;
  }

  .reply-to-reply-btn {
    font-size: 0.7rem;
    color: #17a2b8;
    text-decoration: none;
    padding: 0;
    background: none;
    border: none;
  }

  .reply-to-reply-btn:hover {
    color: #138496;
    text-decoration: underline;
  }

  /* Nested replies styling */
  .nested-replies {
    border-left: 1.5px dashed #17a2b8;
    margin-top: 8px;
    padding-left: 8px;
    margin-left: 8px;
  }

  .nested-replies-header {
    margin-bottom: 6px;
  }

  .nested-replies-header .badge {
    font-size: 0.65rem;
    padding: 2px 6px;
  }

  .reply-item.nested {
    background: #f8f9fa;
    border-left: 1.5px solid #6c757d;
    padding: 6px 8px;
    margin-bottom: 6px;
  }

  .reply-item.nested:hover {
    background: #e9ecef;
  }

  .nested-reply-icon {
    color: #6c757d;
    margin-right: 4px;
    margin-top: 2px;
    font-size: 0.65rem;
    flex-shrink: 0;
  }

  .reply-bubble.nested {
    font-size: 0.75rem;
  }

  .reply-bubble.nested .reply-author {
    font-size: 0.75rem;
  }

  .reply-bubble.nested .reply-time {
    font-size: 0.65rem;
  }

  .reply-bubble.nested .reply-content {
    font-size: 0.75rem;
    margin: 3px 0;
    word-wrap: break-word;
    overflow-wrap: break-word;
    white-space: pre-wrap;
    max-width: 100%;
  }

  .reply-bubble.nested .reply-to-reply-btn {
    font-size: 0.65rem;
  }

  /* Modern Simplified Reply Preview */
  .reply-preview {
    background: white;
    border: 1px solid #e9ecef;
    border-left: 3px solid #17a2b8;
    border-radius: 6px;
    margin-bottom: 10px;
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.08);
    transition: all 0.2s ease;
    overflow: hidden;
  }

  .reply-preview:hover {
    box-shadow: 0 2px 6px rgba(0, 0, 0, 0.12);
  }

  .reply-preview-content {
    padding: 0;
  }

  .reply-preview-header {
    display: flex;
    align-items: center;
    font-size: 0.75rem;
    color: #6c757d;
    background: rgba(23, 162, 184, 0.08);
    padding: 8px 12px;
    margin-bottom: 0;
  }

  .reply-preview-header i {
    color: #17a2b8;
    font-size: 0.75rem;
    margin-right: 6px;
  }

  .reply-preview-text {
    font-size: 0.8125rem;
    color: #495057;
    background: white;
    padding: 8px 12px;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
    line-height: 1.4;
  }

  padding: 12px 16px;
  border-radius: 0;
  border-left: 4px solid #17a2b8;
  margin-top: 0;
  max-height: 60px;
  overflow: hidden;
  text-overflow: ellipsis;
  line-height: 1.5;
  }

  /* Reply actions */
  .reply-actions {
    display: flex;
    justify-content: flex-end;
    gap: 8px;
  }

  .reply-to-reply-btn {
    background: none;
    border: none;
    color: #6c757d;
    font-size: 0.75rem;
    padding: 2px 6px;
    border-radius: 4px;
    cursor: pointer;
    transition: all 0.2s;
  }

  .reply-to-reply-btn:hover {
    background: #e9ecef;
    color: #495057;
  }

  .reply-form {
    margin-top: 12px;
    padding: 12px;
    background: rgba(248, 249, 250, 0.8);
    border-radius: 12px;
    border: 1px solid #e9ecef;
  }

  .reply-form.nested {
    margin-top: 8px;
    padding: 8px;
    background: rgba(233, 236, 239, 0.5);
    border-radius: 8px;
  }

  /* Global reply form styling */
  .reply-form.global-reply-form {
    position: sticky;
    bottom: 0;
    background: white;
    border: 2px solid #20c997;
    box-shadow: 0 -4px 12px rgba(0, 0, 0, 0.1);
    z-index: 10;
  }

  /* Reply target indicator */
  .reply-target-indicator {
    background: #e3f2fd;
    border: 1px solid #2196f3;
    border-radius: 8px;
    margin-bottom: 8px;
    animation: fadeIn 0.3s ease;
  }

  .reply-target-info {
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 8px 12px;
    font-size: 0.9rem;
    color: #1976d2;
  }

  .reply-target-info i {
    color: #2196f3;
  }

  .reply-target-close {
    background: none;
    border: none;
    color: #757575;
    cursor: pointer;
    margin-left: auto;
    padding: 4px;
    border-radius: 50%;
    transition: all 0.2s;
  }

  .reply-target-close:hover {
    background: #e0e0e0;
    color: #424242;
  }

  @keyframes fadeIn {
    from {
      opacity: 0;
      transform: translateY(-10px);
    }

    to {
      opacity: 1;
      transform: translateY(0);
    }
  }

  .reply-input {
    width: 100%;
    border: none;
    background: white;
    border-radius: 20px;
    padding: 8px 16px;
    font-size: 0.9rem;
    outline: none;
    resize: none;
    min-height: 36px;
    border: 1px solid #e9ecef;
    transition: all 0.3s ease;
  }

  .reply-input:focus {
    border-color: #20c997;
    box-shadow: 0 0 0 3px rgba(32, 201, 151, 0.1);
  }

  .reply-actions {
    display: flex;
    justify-content: flex-end;
    gap: 8px;
    margin-top: 8px;
  }

  .reply-btn {
    padding: 6px 12px;
    border: none;
    border-radius: 16px;
    font-size: 0.8rem;
    cursor: pointer;
    transition: all 0.2s ease;
  }

  .reply-btn-cancel {
    background: #f8f9fa;
    color: #6c757d;
  }

  .reply-btn-cancel:hover {
    background: #e9ecef;
  }

  .reply-btn-submit {
    display: none;
    /* Hide REPLY button completely */
  }

  .reply-btn-submit:hover {
    background: #17a085;
    transform: translateY(-1px);
  }

  .reply-btn-submit:disabled {
    background: #ced4da;
    cursor: not-allowed;
    transform: none;
  }

  /* Toggle Reply Form Animation */
  .reply-form {
    animation: slideDown 0.3s ease-out;
    transform-origin: top;
  }

  @keyframes slideDown {
    from {
      opacity: 0;
      transform: scaleY(0);
    }

    to {
      opacity: 1;
      transform: scaleY(1);
    }
  }

  /* Hide/Show animations */
  .hidden {
    display: none !important;
  }

  .fade-in {
    animation: fadeIn 0.3s ease-out;
  }

  @keyframes fadeIn {
    from {
      opacity: 0;
      transform: translateY(10px);
    }

    to {
      opacity: 1;
      transform: translateY(0);
    }
  }

  /* Mention styling */
  .mention {
    background-color: #e3f2fd;
    color: #1976d2;
    padding: 2px 4px;
    border-radius: 3px;
    font-weight: 500;
    text-decoration: none;
  }

  .mention:hover {
    background-color: #bbdefb;
    cursor: pointer;
  }

  /* Mention dropdown styling - Removed duplicate, see line ~1053 for main definition */

  .mention-item {
    cursor: pointer;
    border-bottom: 1px solid #f1f3f4;
    transition: background-color 0.2s ease;
    position: relative;
    z-index: 1061;
  }

  .mention-item:last-child {
    border-bottom: none;
    border-radius: 0 0 8px 8px;
  }

  .mention-item:hover,
  .mention-item.selected {
    background-color: #f8f9fa;
  }

  .mention-avatar {
    width: 32px;
    height: 32px;
    border-radius: 50%;
    object-fit: cover;
  }

  .mention-name {
    font-weight: 500;
    font-size: 14px;
    color: #1a1a1a;
    margin-bottom: 2px;
  }

  .mention-username {
    font-size: 12px;
    color: #65676b;
  }

  .mention-info {
    min-width: 0;
  }

  /* Ensure modal doesn't clip dropdown */
  .modal-body {
    overflow: visible !important;
  }

  .modal-dialog {
    overflow: visible !important;
  }

  .mention-username {
    font-size: 12px;
    color: #65676b;
  }

  /* Comment content styling */
  .comment-content {
    line-height: 1.5;
  }

  .comment-content .mention {
    display: inline;
  }

  .custom-field-item {
    padding: 12px;
    border-radius: 6px;
    margin-bottom: 10px;
  }

  .custom-field-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 8px;
  }

  .custom-field-value {
    width: 100%;
  }

  .custom-field-header {
    font-size: 14px;
  }

  .custom-field-action-btn {
    background: var(--gray-100);
    width: 40px !important;
    height: 32px !important;
    border: none;
    border-radius: 6px;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-top: 35px;
  }

  .custom-field-action-btn:hover {
    background: var(--gray-200);
  }

  /* Original message preview in replied messages - Simplified */
  .original-message-preview {
    background: #f8f9fa;
    border: none;
    border-left: 3px solid #1976d2;
    padding: 8px 12px;
    margin: 0 0 8px 0;
    border-radius: 4px;
    font-size: 0.8125rem;
    position: relative;
    box-shadow: none;
    transition: none;
  }

  .original-message-preview:hover {
    box-shadow: none;
    transform: none;
  }

  .original-message-header {
    display: flex;
    align-items: center;
    margin-bottom: 4px;
    padding-bottom: 0;
    border-bottom: none;
  }

  .original-message-header i {
    font-size: 0.75rem;
    background: transparent;
    padding: 0;
    border-radius: 0;
    width: auto;
    height: auto;
    display: inline;
    align-items: center;
    justify-content: center;
    margin-right: 4px;
  }

  .original-message-author {
    color: #6c757d;
    font-weight: 400;
    font-size: 0.75rem;
    letter-spacing: 0;
  }

  .original-message-text {
    color: #212529;
    font-size: 0.8125rem;
    line-height: 1.4;
    word-wrap: break-word;
    overflow-wrap: break-word;
    word-break: break-word; /* Break long words like URLs */
    font-style: italic;
    background: transparent;
    padding: 0;
    border-radius: 0;
    margin-top: 0;
    border: none;
    position: relative;
    max-width: 100%;
    overflow: hidden; /* Prevent horizontal overflow */
  }
  
  /* Ensure links in original message preview also break properly */
  .original-message-text a {
    word-wrap: break-word;
    overflow-wrap: break-word;
    word-break: break-all; /* Force break for very long URLs */
    display: inline-block;
    max-width: 100%;
  }

  .original-message-text::before {
    display: none;
  }

  .original-message-text::after {
    display: none;
  }

  /* Global reply preview container */
  .reply-preview-container {
    margin-bottom: 10px;
    border-radius: 8px;
    overflow: hidden;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
  }

  .reply-preview-container .reply-preview {
    background-color: #e3f2fd;
    border-left: 4px solid #2196f3;
    margin: 0;
    border-radius: 0;
  }

  .reply-preview-container .reply-preview-header {
    background-color: #2196f3;
    color: white;
    padding: 6px 10px;
    font-size: 12px;
    display: flex;
    align-items: center;
    justify-content: space-between;
  }

  .reply-preview-container .reply-preview-author {
    font-weight: 600;
    margin-left: 5px;
  }

  .reply-preview-container .reply-preview-close {
    background: none;
    border: none;
    color: white;
    cursor: pointer;
    padding: 2px 4px;
    border-radius: 3px;
    font-size: 12px;
  }

  .reply-preview-container .reply-preview-close:hover {
    background-color: rgba(255, 255, 255, 0.2);
  }

  .reply-preview-container .reply-preview-content {
    padding: 8px 10px;
    font-size: 13px;
    color: #444;
    line-height: 1.3;
    word-wrap: break-word;
  }

  /* WhatsApp-style reply preview for comment input */
  #reply-preview {
    background: white;
    border: 1px solid rgba(23, 162, 184, 0.2);
    border-radius: 12px;
    padding: 0;
    margin-bottom: 12px;
    box-shadow: 0 2px 8px rgba(23, 162, 184, 0.15);
    overflow: hidden;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
  }

  #reply-preview:hover {
    box-shadow: 0 4px 12px rgba(23, 162, 184, 0.2);
    transform: translateY(-2px);
  }

  #reply-preview .reply-preview-content {
    padding: 0;
  }

  #reply-preview .reply-preview-header {
    background: linear-gradient(135deg, #17a2b8 0%, #138496 100%);
    padding: 12px 16px;
    border: none;
    display: flex;
    align-items: center;
    justify-content: space-between;
    font-size: 0.875rem;
    color: white;
    font-weight: 600;
    letter-spacing: 0.3px;
  }

  #reply-preview .reply-preview-header i {
    color: white;
    margin-right: 8px;
    font-size: 0.9rem;
  }

  #reply-preview .reply-preview-header span {
    flex-grow: 1;
    display: flex;
    align-items: center;
    color: white;
  }

  #reply-preview .reply-preview-text {
    padding: 12px 16px;
    font-size: 0.813rem;
    color: #2d3748;
    line-height: 1.5;
    background: rgba(23, 162, 184, 0.08);
    font-style: normal;
    border-left: 4px solid #17a2b8;
    word-break: break-word;
  }

  .btn-close-reply {
    background: transparent;
    border: none;
    color: white;
    cursor: pointer;
    padding: 4px;
    border-radius: 50%;
    width: 24px;
    height: 24px;
    display: flex;
    align-items: center;
    justify-content: center;
  }

  .btn-close-reply i {
    font-size: 11px;
    font-weight: bold;
  }

  /* Edit form styles */
  .comment-edit-form,
  .reply-edit-form {
    background: rgba(255, 255, 255, 0.05);
    padding: 12px;
    border-radius: 8px;
    border: 1px solid rgba(0, 0, 0, 0.1);
  }

  .comment-edit-form textarea,
  .reply-edit-form textarea {
    border-radius: 6px;
    border: 1px solid #dee2e6;
    font-size: 0.875rem;
    resize: vertical;
  }

  .comment-edit-form textarea:focus,
  .reply-edit-form textarea:focus {
    border-color: #17a2b8;
    box-shadow: 0 0 0 0.2rem rgba(23, 162, 184, 0.25);
  }

  /* Action button hover effects */
  .edit-comment-btn:hover,
  .edit-reply-btn:hover {
    background-color: rgba(23, 162, 184, 0.1) !important;
    color: #17a2b8 !important;
  }

  .delete-comment-btn:hover,
  .delete-reply-btn:hover {
    background-color: rgba(220, 53, 69, 0.1) !important;
    color: #dc3545 !important;
  }

  /* Linkified URL styles */
  .comment-content a,
  .reply-content a,
  .original-message-text a,
  .note-editable a {
    color: #0066cc;
    text-decoration: underline;
    word-wrap: break-word;
    overflow-wrap: break-word;
    cursor: pointer;
    transition: color 0.2s ease;
    display: inline-block;
    max-width: 100%;
  }

  .comment-content a:hover,
  .reply-content a:hover,
  .original-message-text a:hover,
  .note-editable a:hover {
    color: #004080;
    text-decoration: underline;
  }

  /* Make links more visible in description editor */
  .note-editable a {
    font-weight: 500;
  }
</style>

<script>
  // VERSION 3.0 - Updated Reply System with Visual Indicators
  console.log('🚀 VIEW-CARD MODAL SCRIPT LOADED - VERSION 3.0');
  console.log('⏰ Loaded at:', new Date().toLocaleString());

  let currentCardId = null;
  let currentCardData = null;

  // Function to open the view card modal
  function openViewCardModal(taskId = null) {
    const modal = new bootstrap.Modal(document.getElementById('viewCardModal'));
    const modalElement = document.getElementById('viewCardModal');

    // Store current card ID globally
    currentCardId = taskId;
    window.currentCardId = taskId;

    // Reset reply state when opening modal
    if (typeof hideGlobalReplyPreview === 'function') {
      hideGlobalReplyPreview();
    }

    // Clear comment input
    const commentInput = document.getElementById('comment-input');
    if (commentInput) {
      commentInput.value = '';
      commentInput.placeholder = 'Write a comment...';
    }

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
            if (typeof window.setViewCardDescription === 'function') {
              window.setViewCardDescription(card.description, card.can_edit);
            }

            // Store card data globally
            currentCardData = card;
            window.currentCardData = card;
            window.currentCardCanEdit = card.can_edit;

            // DEBUG: Log card data received from backend
            console.log('🔍 Card data received:', {
              cardId: card.id,
              title: card.title,
              hasActivities: !!(card.activities),
              activitiesCount: card.activities?.length || 0,
              hasComments: !!(card.comments),
              commentsCount: card.comments?.length || 0,
              activities: card.activities?.map(a => ({
                id: a.id,
                action: a.action,
                description: a.description,
                user_create: a.user_create,
                created_at: a.created_at
              }))
            });

            // Show/hide edit controls based on permissions
            const addMemberBtn = document.getElementById('viewCardMembersDropdownBtn');
            if (addMemberBtn) {
              addMemberBtn.style.display = card.can_edit ? 'inline-block' : 'none';
            }

            const addAttachmentBtn = document.getElementById('viewCardAttachmentsDropdownBtn');
            if (addAttachmentBtn) {
              addAttachmentBtn.style.display = card.can_edit ? 'inline-block' : 'none';
            }

            const titleInput = document.getElementById('cardTitle');
            if (titleInput) {
              titleInput.readOnly = !card.can_edit;
              if (!card.can_edit) {
                titleInput.style.cursor = 'default';
              } else {
                titleInput.style.cursor = 'text';
              }
            }

            const dueDateInput = document.getElementById('cardDueDate');
            if (dueDateInput) {
              dueDateInput.readOnly = !card.can_edit;
              if (!card.can_edit) {
                dueDateInput.style.cursor = 'default';
                dueDateInput.style.backgroundColor = '#f8f9fa';
              } else {
                dueDateInput.style.cursor = 'text';
                dueDateInput.style.backgroundColor = '';
              }
            }

            const reminderDropdown = document.getElementById('reminderDropdown');
            if (reminderDropdown) {
              if (!card.can_edit) {
                reminderDropdown.disabled = true;
                reminderDropdown.style.cursor = 'not-allowed';
              } else {
                reminderDropdown.disabled = false;
                reminderDropdown.style.cursor = 'pointer';
              }
              
              // Set reminder dropdown text from card data
              const reminderText = card.reminder || 'None';
              reminderDropdown.textContent = reminderText;
            }

            // Populate modal with card data
            document.getElementById('cardUser').textContent = card.user_create;
            document.getElementById('cardTitle').value = card.title;
            document.getElementById('cardTitle').setAttribute('data-original-title', card.title);
            document.getElementById('cardTitle').setAttribute('data-card-id', taskId);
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

            if (typeof window.setCardCreatorUserId === 'function') {
              window.setCardCreatorUserId(card.user_create_id);
            }

            // Load existing card members
            if (typeof window.viewCardSelectedMembers !== 'undefined') {
              window.viewCardSelectedMembers.length = 0;

              if (card.members && Array.isArray(card.members)) {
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

            // Set attachments from backend - map database fields to expected format
            const attachmentsFromBackend = Array.isArray(card.attachments) ? card.attachments.map(att => {
              // Map database fields (filename, file_path) to code fields (name, path)
              return {
                id: att.id,
                name: att.filename || att.name,
                path: att.file_path || att.path,
                type: att.type,
                displayText: att.filename || att.name,
                link: att.type === 'link' ? (att.file_path || att.path) : null,
                createdAt: att.created_at
              };
            }) : [];
            
            if (typeof viewCardAttachments !== 'undefined') {
              viewCardAttachments = attachmentsFromBackend;
            } else {
              window.viewCardAttachments = attachmentsFromBackend;
            }

            // Render attachments in modal
            if (typeof window.renderViewCardAttachments === 'function') {
              window.renderViewCardAttachments();
            }

            // Load custom fields from backend
            if (typeof viewCardCustomFields !== 'undefined') {
              viewCardCustomFields.length = 0; // Clear existing array

              if (card.custom_fields && Array.isArray(card.custom_fields)) {
                card.custom_fields.forEach(field => {
                  viewCardCustomFields.push({
                    id: field.id,
                    name: field.name,
                    type: field.type,
                    value: field.value,
                    createdAt: field.created_at
                  });
                });
              }
            } else {
              // Initialize if doesn't exist
              window.viewCardCustomFields = Array.isArray(card.custom_fields) ?
                card.custom_fields.map(field => ({
                  id: field.id,
                  name: field.name,
                  type: field.type,
                  value: field.value,
                  createdAt: field.created_at
                })) : [];
            }

            // Render custom fields using existing function
            if (typeof window.renderViewCardCustomFields === 'function') {
              window.renderViewCardCustomFields();
            }

            // Show/hide add custom field button based on permissions
            const addCustomFieldBtn = document.getElementById('viewCustomFieldDropdownBtn');
            if (addCustomFieldBtn) {
              addCustomFieldBtn.style.display = card.can_edit ? 'inline-block' : 'none';
            }

            // Disable/enable custom field inputs based on permissions
            const customFieldInputs = document.querySelectorAll('.custom-field-input');
            customFieldInputs.forEach(input => {
              if (!card.can_edit) {
                input.readOnly = true;
                input.style.cursor = 'default';
                input.style.backgroundColor = '#f8f9fa';
              } else {
                input.readOnly = false;
                input.style.cursor = 'text';
                input.style.backgroundColor = '';
              }
            });

            // Hide action buttons (edit/remove) if user cannot edit
            if (!card.can_edit) {
              const customFieldActions = document.querySelectorAll('.custom-field-action-btn');
              customFieldActions.forEach(btn => {
                btn.style.display = 'none';
              });
            }

            // Load comments and activities for this card
            loadCardCommentsAndActivities(taskId);

            // Mark as successfully loaded
            modalElement.setAttribute('data-load-success', 'true');
            console.log('✅ Card data loaded successfully, set data-load-success=true', {
              cardId: taskId,
              modalElement: !!modalElement
            });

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
          const editor = document.getElementById('cardDescriptionEditor');
          if (editor) {
            if ($(editor).data('summernote')) {
              $(editor).summernote('disable');
            } else {
              editor.disabled = true;
              editor.style.cursor = 'not-allowed';
            }
          }
          document.getElementById('cardDueDate').disabled = true;
        });
    } else {
      modal.show();
    }
  }

  function initializeViewCardDescription() {
    const editorTextarea = document.getElementById('cardDescriptionEditor');
    let summernoteInitialized = false;
    let originalDescription = ''; // Track original description
    let isInitialLoad = false; // Prevent save on initial load

    function initSummernote() {
      if (summernoteInitialized) return;
      
      let saveTimeout = null;
      
      $(editorTextarea).summernote({
        height: 160,
        toolbar: [
          ['style', ['bold', 'italic', 'underline', 'clear']],
          ['color', ['color']],
          ['para', ['ul', 'ol']],
          ['view', ['fullscreen', 'codeview']]
        ],
        callbacks: {
          onChange: function(contents, $editable) {
            // Skip onChange during initial load
            if (isInitialLoad) {
              return;
            }
            
            // Clear previous timeout
            if (saveTimeout) {
              clearTimeout(saveTimeout);
            }
            
            // Auto-save after 1 second of inactivity (debounce)
            saveTimeout = setTimeout(function() {
              saveDescription();
            }, 1000);
          },
          onBlur: function() {
            // Skip onBlur during initial load
            if (isInitialLoad) {
              return;
            }
            
            // Also save immediately when leaving the editor
            if (saveTimeout) {
              clearTimeout(saveTimeout);
            }
            saveDescription();
          }
        }
      });
      summernoteInitialized = true;
    }

    // Set content and enable/disable editor based on permissions
    window.setViewCardDescription = function(description, canEdit) {
      initSummernote();
      
      // Set flag to prevent save during initial load
      isInitialLoad = true;
      
      // Only linkify if description doesn't already contain anchor tags
      // This prevents double-linkifying already saved content
      let contentToSet = description || '';
      if (contentToSet && !contentToSet.includes('<a href=')) {
        contentToSet = linkifyText(contentToSet);
      }
      
      // Store original description for comparison
      originalDescription = contentToSet;
      
      $(editorTextarea).summernote('code', contentToSet);
      
      // Reset flag after initialization complete
      setTimeout(function() {
        isInitialLoad = false;
      }, 500);
      
      if (canEdit) {
        $(editorTextarea).summernote('enable');
      } else {
        $(editorTextarea).summernote('disable');
      }
    };


    // Track description changes (will save on modal close)
    function saveDescription() {
      const newDesc = $(editorTextarea).summernote('code');
      const currentCardId = window.currentCardId;
      if (!currentCardId) return;
      
      console.log('📝 saveDescription called', {
        original: originalDescription.substring(0, 50),
        new: newDesc.substring(0, 50),
        isChanged: newDesc !== originalDescription
      });
      
      // Compare with original - only save if changed
      if (newDesc === originalDescription) {
        console.log('⏭️ Description unchanged, skipping auto-save');
        return;
      }
      
      // Show saving indicator
      const descSection = document.querySelector('.description-section');
      let savingIndicator = descSection?.querySelector('.saving-indicator');
      
      if (!savingIndicator && descSection) {
        savingIndicator = document.createElement('small');
        savingIndicator.className = 'saving-indicator text-muted ms-2';
        const descLabel = descSection.querySelector('label');
        if (descLabel) {
          descLabel.appendChild(savingIndicator);
        }
      }
      
      if (savingIndicator) {
        savingIndicator.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i>Saving...';
      }
      
      autoSaveCardChanges(currentCardId, 'description', newDesc, function(success) {
        if (savingIndicator) {
          if (success) {
            // Update original description after successful save
            originalDescription = newDesc;
            
            savingIndicator.innerHTML = '<i class="fas fa-check text-success me-1"></i>Saved';
            setTimeout(() => {
              savingIndicator.innerHTML = '';
            }, 2000);
          } else {
            savingIndicator.innerHTML = '<i class="fas fa-times text-danger me-1"></i>Failed to save';
            setTimeout(() => {
              savingIndicator.innerHTML = '';
            }, 3000);
          }
        }
      });
    }
  }

  // Initialize view card member selection functionality
  function initializeViewMemberSelection() {
    // Initialize with AJAX pagination instead of static data
    let viewCardAvailableUsers = [];
    let viewCardSelectedMembers = [];
    let currentPage = 1;
    let hasMoreUsers = true;
    let isLoadingUsers = false;
    let currentSearchTerm = '';

    // Use current user ID from multiple possible sources:
    // 1. From global variable (set by API response)
    // 2. From Blade variable (set by controller)
    // 3. Default to null if neither is available
    const currentUserId = window.currentUserId ||
      (@json($current_user_id ?? null) ? parseInt(@json($current_user_id ?? null)) : null);

    // NEW: Get card creator user ID (passed from backend)
    let cardCreatorUserId = null;

    // Load users when dropdown is shown (Bootstrap event)
    const viewCardMembersDropdown = document.getElementById('viewCardMembersDropdownBtn');
    if (viewCardMembersDropdown) {
      viewCardMembersDropdown.addEventListener('shown.bs.dropdown', function() {
        // Load users with pagination when dropdown opens
        currentPage = 1;
        hasMoreUsers = true;
        viewCardAvailableUsers = [];
        loadViewCardAvailableUsers(true);
      });

      // Prevent dropdown from closing when clicking inside it
      const dropdownMenu = document.querySelector('#viewCardMembersDropdownBtn + .dropdown-menu');
      if (dropdownMenu) {
        dropdownMenu.addEventListener('click', function(e) {
          e.stopPropagation();
        });
      }
    }

    // Load available users (board members only) with AJAX pagination
    function loadViewCardAvailableUsers(reset = false) {
      if (isLoadingUsers || (!hasMoreUsers && !reset)) return;

      isLoadingUsers = true;
      const container = document.getElementById('viewCardAvailableUsers');

      if (reset) {
        currentPage = 1;
        hasMoreUsers = true;
        viewCardAvailableUsers = [];
        container.innerHTML = '<p class="text-center py-2"><i class="fas fa-spinner fa-spin"></i> Loading...</p>';
      } else {
        // Show loading indicator at bottom
        const loadingDiv = document.createElement('div');
        loadingDiv.className = 'text-center py-2';
        loadingDiv.id = 'loadingMoreViewCardUsers';
        loadingDiv.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Loading more...';
        container.appendChild(loadingDiv);
      }

      // Fetch board members via API
      fetch(`{{ url('/boards/board-members') }}?board_id=${BOARD_ID}&page=${currentPage}&per_page=20&search=${encodeURIComponent(currentSearchTerm)}`, {
          method: 'GET',
          headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'Accept': 'application/json',
          },
          credentials: 'same-origin'
        })
        .then(response => {
          if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
          }
          return response.json();
        })
        .then(data => {
          if (data.success) {
            // Remove loading indicator
            const loadingIndicator = document.getElementById('loadingMoreViewCardUsers');
            if (loadingIndicator) loadingIndicator.remove();

            if (reset) {
              viewCardAvailableUsers = data.users;
            } else {
              viewCardAvailableUsers = [...viewCardAvailableUsers, ...data.users];
            }

            hasMoreUsers = data.pagination.has_more;
            renderViewCardAvailableUsers();
          } else {
            const errorMsg = data.message || 'Failed to load board members';
            console.error('API Error:', errorMsg);
            container.innerHTML = `<p class="text-danger text-center py-2">${errorMsg}</p>`;
          }
        })
        .catch(error => {
          console.error('Error loading board members:', error);
          container.innerHTML = '<p class="text-danger text-center py-2">Error loading members. Please refresh.</p>';
        })
        .finally(() => {
          isLoadingUsers = false;
        });
    }

    // Render available users list (only show non-selected users)
    function renderViewCardAvailableUsers() {
      const container = document.getElementById('viewCardAvailableUsers');

      // Filter out already selected users
      const unselectedUsers = viewCardAvailableUsers.filter(user =>
        !viewCardSelectedMembers.some(member => member.id === user.id)
      );

      if (unselectedUsers.length === 0 && !hasMoreUsers) {
        container.innerHTML =
          '<p class="dropdown-label text-muted text-center py-2">No more users available</p>';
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

      // Add "Load More" button if there are more users
      if (hasMoreUsers) {
        const loadMoreBtn = document.createElement('div');
        loadMoreBtn.className = 'text-center py-2';
        loadMoreBtn.innerHTML = '<button type="button" class="btn btn-sm btn-outline-primary" id="loadMoreViewCardUsersBtn">Load more users</button>';
        container.appendChild(loadMoreBtn);

        document.getElementById('loadMoreViewCardUsersBtn').addEventListener('click', function(e) {
          e.stopPropagation();
          currentPage++;
          loadViewCardAvailableUsers(false);
        });
      }

      // Add click handlers
      container.querySelectorAll('.user-item').forEach(item => {
        item.addEventListener('click', function() {
          const userId = parseInt(this.dataset.userId);
          const user = viewCardAvailableUsers.find(u => u.id === userId);

          if (user && !viewCardSelectedMembers.some(member => member.id === userId)) {
            // Add to selected
            viewCardSelectedMembers.push(user);
            renderViewCardAvailableUsers();
            renderViewCardSelectedMembers();
            updateViewCardMemberHiddenInput();
          }
        });
      });

      // Setup infinite scroll
      setupViewCardInfiniteScroll();
    }

    // Setup infinite scroll for the users container
    function setupViewCardInfiniteScroll() {
      const container = document.getElementById('viewCardAvailableUsers');

      container.removeEventListener('scroll', handleViewCardUserScroll);
      container.addEventListener('scroll', handleViewCardUserScroll);
    }

    function handleViewCardUserScroll(e) {
      const container = e.target;
      const scrollTop = container.scrollTop;
      const scrollHeight = container.scrollHeight;
      const clientHeight = container.clientHeight;

      // Check if scrolled near bottom (within 50px)
      if (scrollHeight - scrollTop - clientHeight < 50 && hasMoreUsers && !isLoadingUsers) {
        currentPage++;
        loadViewCardAvailableUsers(false);
      }
    }

    // Render selected members display
    function renderViewCardSelectedMembers() {
      const container = document.getElementById('viewCardMembersContainer');
      const boardMembersContainer = document.getElementById('viewCardBoardMembers');

      if (viewCardSelectedMembers.length === 0) {
        boardMembersContainer.innerHTML =
          '<p class="dropdown-label text-center py-2 text-muted mb-0">No members</p>';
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
      const boardMemberItems = viewCardSelectedMembers.map(member => {
        // NEW: Check if user can be removed (not current user AND not card creator)
        const canRemove = parseInt(member.id) !== currentUserId &&
          (cardCreatorUserId === null || parseInt(member.id) !== cardCreatorUserId);

        return `
        <div class="selected-member-dropdown-item" data-user-id="${member.id}">
          <img src="${member.image}" alt="${member.name}" class="user-avatar">
          <div class="user-info flex-grow-1">
            <h6>${member.name}</h6>
            ${parseInt(member.id) === cardCreatorUserId ? '<small class="text-muted">Card Creator</small>' : ''}
          </div>
          ${canRemove ? `<button type="button" class="remove-member-btn" data-user-id="${member.id}">×</button>` : ''}
        </div>
      `;
      }).join('');

      boardMembersContainer.innerHTML = boardMemberItems;

      boardMembersContainer.querySelectorAll('.remove-member-btn').forEach(btn => {
        btn.addEventListener('click', function(e) {
          e.stopPropagation();
          const userId = parseInt(this.dataset.userId);
          viewCardSelectedMembers = viewCardSelectedMembers.filter(member => member.id !==
            userId);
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

    // NEW: Function to set card creator when loading card data
    window.setCardCreatorUserId = function(creatorId) {
      cardCreatorUserId = creatorId ? parseInt(creatorId) : null;
      // Re-render to update remove buttons
      if (viewCardSelectedMembers.length > 0) {
        renderViewCardSelectedMembers();
      }
    };

    // Make the function globally accessible for auto-save
    window.updateViewCardMemberHiddenInput = updateViewCardMemberHiddenInput;
    window.viewCardSelectedMembers = viewCardSelectedMembers;
    window.renderViewCardSelectedMembers = renderViewCardSelectedMembers;

    // Search functionality with debounce (server-side search)
    let viewCardSearchTimeout;
    document.getElementById('viewCardMemberSearch').addEventListener('input', function(e) {
      const searchTerm = e.target.value.trim();

      // Clear previous timeout
      if (viewCardSearchTimeout) {
        clearTimeout(viewCardSearchTimeout);
      }

      // Debounce search by 300ms
      viewCardSearchTimeout = setTimeout(() => {
        currentSearchTerm = searchTerm;
        loadViewCardAvailableUsers(true);
      }, 300);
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
          const displayText = att.displayText && att.displayText.trim() !== '' ? att.displayText : (
            att.name || linkUrl);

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

      // Add remove event listeners - show confirmation dropdown
      attachmentsContainer.querySelectorAll('.remove-attachment').forEach(link => {
        link.addEventListener('click', function(e) {
          e.preventDefault();
          const idx = parseInt(this.getAttribute('data-idx'));
          
          // Store index for confirmation
          const confirmDropdown = document.getElementById('viewConfirmRemoveAttachmentDropdown');
          confirmDropdown.setAttribute('data-remove-idx', idx);

          // Position dropdown under the ellipsis button
          const ellipsisBtn = this.closest('.attachment-dropdown').querySelector(
            '.attachment-action-btn');
          const rect = ellipsisBtn.getBoundingClientRect();

          // Get modal scroll offset
          const modalBody = document.querySelector('#viewCardModal .modal-body');
          const modalRect = modalBody.getBoundingClientRect();

          // Calculate position relative to modal
          confirmDropdown.style.position = 'absolute';
          confirmDropdown.style.zIndex = '1070';
          confirmDropdown.style.top = `${rect.bottom - modalRect.top + modalBody.scrollTop}px`;
          confirmDropdown.style.left = `${rect.left - modalRect.left}px`;
          confirmDropdown.style.display = 'block';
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
          const ellipsisBtn = this.closest('.attachment-dropdown').querySelector(
            '.attachment-action-btn');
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
        const btnText = this.querySelector('.btn-text');
        const btnLoading = this.querySelector('.btn-loading');

        if (!link) {
          showAlert('danger', `Please enter a link.`);
          return;
        }

        const currentCardId = document.getElementById('viewCardModal').getAttribute('data-card-id');

        // Store old values for rollback if needed
        const oldLink = viewCardAttachments[idx].link;
        const oldDisplayText = viewCardAttachments[idx].displayText;

        // Update attachment
        viewCardAttachments[idx].link = link;
        viewCardAttachments[idx].displayText = displayText;
        viewCardAttachments[idx].path = link;
        viewCardAttachments[idx].name = displayText || link;

        // Show loading state
        btnText.classList.add('d-none');
        btnLoading.classList.remove('d-none');
        this.disabled = true;

        // Save to backend
        fetch('{{ url('/boards/update') }}', {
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
            // Hide loading state
            btnText.classList.remove('d-none');
            btnLoading.classList.add('d-none');
            this.disabled = false;

            if (data.success) {
              // Re-render and hide dropdown
              renderViewCardAttachments();
              dropdown.style.display = 'none';

              showAlert('success', 'Link updated successfully');
            } else {
              // Rollback changes
              viewCardAttachments[idx].link = oldLink;
              viewCardAttachments[idx].displayText = oldDisplayText;
              viewCardAttachments[idx].path = oldLink;
              viewCardAttachments[idx].name = oldDisplayText || oldLink;

              showAlert('danger', 'Failed to update link: ' + (data.message || 'Unknown error'));
            }
          })
          .catch(error => {
            // Hide loading state
            btnText.classList.remove('d-none');
            btnLoading.classList.add('d-none');
            this.disabled = false;

            // Rollback changes
            viewCardAttachments[idx].link = oldLink;
            viewCardAttachments[idx].displayText = oldDisplayText;
            viewCardAttachments[idx].path = oldLink;
            viewCardAttachments[idx].name = oldDisplayText || oldLink;

            showAlert('danger', 'Error updating link: ' + error.message);
          });
      });

      // Cancel edit
      document.getElementById('viewCancelEditLinkBtn').addEventListener('click', function() {
        document.getElementById('viewEditLinkDropdown').style.display = 'none';
      });

      // Confirm remove attachment
      document.getElementById('viewConfirmRemoveAttachmentBtn').addEventListener('click', function() {
        const confirmDropdown = document.getElementById('viewConfirmRemoveAttachmentDropdown');
        const idx = parseInt(confirmDropdown.getAttribute('data-remove-idx'));
        const btnText = this.querySelector('.btn-text');
        const btnLoading = this.querySelector('.btn-loading');
        const currentCardId = document.getElementById('viewCardModal').getAttribute('data-card-id');
        
        const attachment = viewCardAttachments[idx];

        // Show loading state
        btnText.classList.add('d-none');
        btnLoading.classList.remove('d-none');
        this.disabled = true;

        // Create a copy without the item to remove
        const updatedAttachments = viewCardAttachments.filter((_, i) => i !== idx);

        // Save to backend
        fetch('{{ url('/boards/update') }}', {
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
              value: updatedAttachments
            })
          })
          .then(response => response.json())
          .then(data => {
            // Hide loading state
            btnText.classList.remove('d-none');
            btnLoading.classList.add('d-none');
            this.disabled = false;

            if (data.success) {
              // Remove from local array
              viewCardAttachments.splice(idx, 1);
              
              // Re-render
              renderViewCardAttachments();
              confirmDropdown.style.display = 'none';

              // Update count
              if (window.updateCardAttachmentCount && currentCardId) {
                window.updateCardAttachmentCount(currentCardId, viewCardAttachments.length);
              }

              showAlert('success', 'Attachment removed successfully');
            } else {
              showAlert('danger', 'Failed to remove attachment: ' + (data.message || 'Unknown error'));
            }
          })
          .catch(error => {
            // Hide loading state
            btnText.classList.remove('d-none');
            btnLoading.classList.add('d-none');
            this.disabled = false;

            showAlert('danger', 'Error removing attachment: ' + error.message);
          });
      });

      // Cancel remove attachment
      document.getElementById('viewCancelRemoveAttachmentBtn').addEventListener('click', function() {
        document.getElementById('viewConfirmRemoveAttachmentDropdown').style.display = 'none';
      });

      // Close edit dropdown when clicking outside
      document.addEventListener('click', function(e) {
        const dropdown = document.getElementById('viewEditLinkDropdown');
        const confirmDropdown = document.getElementById('viewConfirmRemoveAttachmentDropdown');
        
        if (dropdown.style.display === 'block' && !dropdown.contains(e.target) && !e.target.classList
          .contains('edit-attachment')) {
          dropdown.style.display = 'none';
        }
        
        if (confirmDropdown.style.display === 'block' && !confirmDropdown.contains(e.target) && !e.target.classList
          .contains('remove-attachment')) {
          confirmDropdown.style.display = 'none';
        }
      });

      // Preview modal for any file type
      attachmentsContainer.querySelectorAll('.attachment-img-thumb, .attachment-file-thumb').forEach(el => {
        el.addEventListener('click', function(e) {
          const idx = this.getAttribute('data-idx');
          const att = viewCardAttachments[idx];
          const file = att.file;
          const fileName = att.displayText || att.name || (file ? file.name : '');
          const createdAtValue = att.createdAt || att.created_at;
          const createdAt = createdAtValue ? new Date(createdAtValue).toLocaleDateString(
            undefined, {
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
                document.getElementById('previewModalText').classList.remove(
                  'd-none');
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
    const dropdownInstance = bootstrap.Dropdown.getOrCreateInstance(document.getElementById(
      'viewCardAttachmentsDropdownBtn'));

    customChooseFileBtn.addEventListener('click', function() {
      customCardAttachmentInput.click();
    });

    // Update the file upload handler - now supports multiple files
    customCardAttachmentInput.addEventListener('change', function(e) {
      const files = Array.from(e.target.files);
      if (!files || files.length === 0) return;

      const currentCardId = document.getElementById('viewCardModal').getAttribute('data-card-id');
      const btnText = customChooseFileBtn.querySelector('.btn-text');
      const btnLoading = customChooseFileBtn.querySelector('.btn-loading');

      // Validate card ID exists
      if (!currentCardId) {
        showAlert('danger', `Error: Card ID not found. Please close and reopen the card.`);
        e.target.value = '';
        return;
      }

      // Validate file count (max 5 files at once)
      const MAX_FILES = 5;
      if (files.length > MAX_FILES) {
        showAlert('danger', `You can only upload up to ${MAX_FILES} files at once.`);
        e.target.value = '';
        return;
      }

      // Validate individual file sizes (10MB each)
      const MAX_SIZE = 10 * 1024 * 1024; // 10MB in bytes
      const oversizedFiles = files.filter(file => file.size > MAX_SIZE);
      if (oversizedFiles.length > 0) {
        showAlert('danger', `Some files exceed 10MB limit: ${oversizedFiles.map(f => f.name).join(', ')}`);
        e.target.value = '';
        return;
      }

      // Show loading state
      btnText.classList.add('d-none');
      btnLoading.classList.remove('d-none');
      customChooseFileBtn.disabled = true;

      // Upload files one by one and track results
      let uploadedCount = 0;
      let failedCount = 0;
      let duplicateCount = 0;
      const failedFiles = [];

      // Function to upload a single file
      const uploadFile = (file, index) => {
        return new Promise((resolve, reject) => {
          const formData = new FormData();
          formData.append('attachment', file);
          formData.append('card_id', currentCardId);

          fetch('{{ url('/boards/upload-attachment') }}', {
              method: 'POST',
              headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute(
                  'content')
              },
              body: formData
            })
            .then(response => {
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
                const newAttachment = {
                  id: result.data.attachment.id,
                  path: result.data.attachment.path,
                  name: result.data.attachment.name,
                  type: result.data.attachment.type || 'application/octet-stream',
                  displayText: result.data.attachment.name,
                  createdAt: result.data.attachment.created_at || new Date()
                };
                
                viewCardAttachments.push(newAttachment);
                uploadedCount++;
                resolve({success: true, file: file.name});
              } else {
                const message = result.data.message || 'Unknown error';
                if (result.data.duplicate || message.toLowerCase().includes(
                    'file with this name has already been attached')) {
                  duplicateCount++;
                  resolve({success: false, file: file.name, reason: 'duplicate'});
                } else {
                  failedCount++;
                  failedFiles.push(file.name);
                  resolve({success: false, file: file.name, reason: message});
                }
              }
            })
            .catch(error => {
              failedCount++;
              failedFiles.push(file.name);
              resolve({success: false, file: file.name, reason: error.message});
            });
        });
      };

      // Upload all files sequentially
      Promise.all(files.map((file, index) => uploadFile(file, index)))
        .then(results => {
          // Hide loading state
          btnText.classList.remove('d-none');
          btnLoading.classList.add('d-none');
          customChooseFileBtn.disabled = false;

          // Re-render attachments to show newly uploaded files
          if (uploadedCount > 0) {
            renderViewCardAttachments();
            
            if (window.updateCardAttachmentCount) {
              window.updateCardAttachmentCount(currentCardId, viewCardAttachments.length);
            }
          }

          // Show summary message
          let messages = [];
          if (uploadedCount > 0) {
            messages.push(`${uploadedCount} file${uploadedCount > 1 ? 's' : ''} uploaded successfully`);
          }
          if (duplicateCount > 0) {
            messages.push(`${duplicateCount} duplicate${duplicateCount > 1 ? 's' : ''} skipped`);
          }
          if (failedCount > 0) {
            messages.push(`${failedCount} file${failedCount > 1 ? 's' : ''} failed: ${failedFiles.join(', ')}`);
          }

          if (uploadedCount > 0 && failedCount === 0 && duplicateCount === 0) {
            showAlert('success', messages[0]);
            // Close the dropdown after successful upload
            dropdownInstance.hide();
          } else if (uploadedCount > 0) {
            showAlert('warning', messages.join('. '));
          } else {
            showAlert('danger', messages.join('. '));
          }
        });
      
      e.target.value = '';
    });

    // Handle Insert button click
    const insertBtn = document.getElementById('viewInsertAttachmentBtn');
    insertBtn.addEventListener('click', function() {
      const linkInput = document.getElementById('viewCardLinkInput');
      const displayInput = document.getElementById('viewDisplayInput');
      const dropdownInstance = bootstrap.Dropdown.getOrCreateInstance(document.getElementById(
        'viewCardAttachmentsDropdownBtn'));
      const btnText = this.querySelector('.btn-text');
      const btnLoading = this.querySelector('.btn-loading');

      const link = linkInput.value.trim();
      const displayText = displayInput.value.trim();
      const currentCardId = document.getElementById('viewCardModal').getAttribute('data-card-id');

      if (!link) {
        showAlert('danger', `Please enter a link.`);
        return;
      }

      // Show loading state
      btnText.classList.add('d-none');
      btnLoading.classList.remove('d-none');
      this.disabled = true;

      // Prepare the new link object
      const newLink = {
        type: 'link',
        link: link,
        path: link,
        displayText: displayText || link,
        name: displayText || link
      };

      // Temporarily add to array for sending to backend
      viewCardAttachments.push(newLink);

      // Send the full array to backend
      fetch('{{ url('/boards/update') }}', {
          method: 'PUT',
          headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute(
              'content')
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
          // Hide loading state
          btnText.classList.remove('d-none');
          btnLoading.classList.add('d-none');
          this.disabled = false;

          if (data.success) {
            // Update the link with ID from backend if returned
            if (data.attachment && data.attachment.id) {
              const lastLink = viewCardAttachments[viewCardAttachments.length - 1];
              lastLink.id = data.attachment.id;
            }
            
            renderViewCardAttachments();
            dropdownInstance.hide();
            // Don't call autoSaveViewCardAttachments() - link is already saved above

            if (window.updateCardAttachmentCount && currentCardId) {
              window.updateCardAttachmentCount(currentCardId, viewCardAttachments.length);
            }

            // Reset fields
            linkInput.value = '';
            displayInput.value = '';

            showAlert('success', 'Link added successfully');
          } else if (data.duplicate || (data.message && data.message.toLowerCase().includes(
              'already been attached'))) {
            showAlert('danger', 'This link has already been attached to this card.');
            // Remove the duplicate from local array
            viewCardAttachments.pop();
          } else {
            showAlert('danger', 'Failed to add link: ' + (data.message || 'Unknown error'));
            viewCardAttachments.pop();
          }
        })
        .catch(error => {
          // Hide loading state
          btnText.classList.remove('d-none');
          btnLoading.classList.add('d-none');
          this.disabled = false;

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

  let viewCardCustomFields = [];

  // Handles custom fields logic for view card
  function initializeViewCustomField() {
    // Prevent dropdown from closing when clicking inside it
    const dropdownMenu = document.querySelector('#viewCustomFieldDropdownBtn + .dropdown-menu');
    if (dropdownMenu) {
      dropdownMenu.addEventListener('click', function(e) {
        e.stopPropagation();
      });
    }

    // Render custom fields in the container
    function renderViewCardCustomFields() {
      const fieldsContainer = document.getElementById('viewCustomFieldsContainer');

      if (!viewCardCustomFields || viewCardCustomFields.length === 0) {
        fieldsContainer.innerHTML = '';
        return;
      }

      let html = viewCardCustomFields.map((field, idx) => {
        const typeLabels = {
          text: 'Text',
          number: 'Number',
          date: 'Date'
        };

        return `
          <div class="custom-field-item d-flex align-items-center mb-2 p-2 rounded">
            <div class="flex-grow-1">
              <div class="d-flex align-items-center mb-1">
                <h6 class="custom-field-header fw-bold me-2">${field.name}</h6>
              </div>
              <div class="custom-field-value">
                ${renderFieldInput(field, idx)}
              </div>
            </div>
            <div class="custom-field-dropdown ms-2">
              <button class="custom-field-action-btn dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                <i class="fas fa-ellipsis-h"></i>
              </button>
              <ul class="dropdown-menu dropdown-menu-end">
                <li><a class="dropdown-item edit-custom-field" href="#" data-idx="${idx}">Edit</a></li>
                <li><a class="dropdown-item text-danger remove-custom-field" href="#" data-idx="${idx}">Remove</a></li>
              </ul>
            </div>
          </div>
        `;
      }).join('');

      fieldsContainer.innerHTML = html;

      // Add event listeners for field inputs
      attachFieldInputListeners();

      // Add remove event listeners
      fieldsContainer.querySelectorAll('.remove-custom-field').forEach(link => {
        link.addEventListener('click', function(e) {
          e.preventDefault();
          const idx = parseInt(this.getAttribute('data-idx'));
          const field = viewCardCustomFields[idx];

          // Position confirmation dropdown under the ellipsis button
          const dropdown = document.getElementById('viewConfirmRemoveCustomFieldDropdown');
          const ellipsisBtn = this.closest('.custom-field-dropdown').querySelector(
            '.custom-field-action-btn');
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

          // Reset button state
          const confirmBtn = document.getElementById('viewConfirmRemoveCustomFieldBtn');
          const btnText = confirmBtn.querySelector('.btn-text');
          const btnLoading = confirmBtn.querySelector('.btn-loading');
          btnText.classList.remove('d-none');
          btnLoading.classList.add('d-none');
          confirmBtn.disabled = false;

          // Remove any existing click listeners by cloning
          const newConfirmBtn = confirmBtn.cloneNode(true);
          confirmBtn.parentNode.replaceChild(newConfirmBtn, confirmBtn);

          // Add click listener to confirm button
          document.getElementById('viewConfirmRemoveCustomFieldBtn').addEventListener('click', function() {
            const btnText = this.querySelector('.btn-text');
            const btnLoading = this.querySelector('.btn-loading');

            // Show loading state
            btnText.classList.add('d-none');
            btnLoading.classList.remove('d-none');
            this.disabled = true;

            // Delete from backend if it has an ID
            if (field.id) {
              fetch(`{{ url('/cards/custom-fields') }}/${field.id}`, {
                  method: 'DELETE',
                  headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector(
                      'meta[name="csrf-token"]').getAttribute('content')
                  }
                })
                .then(response => response.json())
                .then(data => {
                  // Hide loading state
                  btnText.classList.remove('d-none');
                  btnLoading.classList.add('d-none');
                  this.disabled = false;

                  // Hide dropdown
                  dropdown.style.display = 'none';

                  if (data.success) {
                    // Only remove from local array after successful deletion
                    viewCardCustomFields.splice(idx, 1);
                    renderViewCardCustomFields();
                    showAlert('success', 'Custom field removed successfully');
                  } else {
                    showAlert('danger', 'Failed to remove custom field: ' + (
                      data.message || 'Unknown error'));
                  }
                })
                .catch(error => {
                  // Hide loading state
                  btnText.classList.remove('d-none');
                  btnLoading.classList.add('d-none');
                  this.disabled = false;

                  // Hide dropdown
                  dropdown.style.display = 'none';

                  showAlert('danger', 'Error removing custom field: ' + error.message);
                });
            } else {
              // No backend deletion needed, remove from local array immediately
              viewCardCustomFields.splice(idx, 1);
              renderViewCardCustomFields();

              btnText.classList.remove('d-none');
              btnLoading.classList.add('d-none');
              this.disabled = false;
              dropdown.style.display = 'none';
            }
          });
        });
      });

      // Add edit event listeners
      fieldsContainer.querySelectorAll('.edit-custom-field').forEach(link => {
        link.addEventListener('click', function(e) {
          e.preventDefault();
          const idx = parseInt(this.getAttribute('data-idx'));
          const field = viewCardCustomFields[idx];

          // Pre-fill fields
          document.getElementById('viewEditCustomFieldName').value = field.name || '';
          document.getElementById('viewEditCustomFieldType').value = field.type || '';

          // Store index for saving
          document.getElementById('viewEditCustomFieldDropdown').setAttribute('data-edit-idx',
            idx);

          // Position dropdown under the ellipsis button
          const dropdown = document.getElementById('viewEditCustomFieldDropdown');
          const ellipsisBtn = this.closest('.custom-field-dropdown').querySelector(
            '.custom-field-action-btn');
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
    }

    // Render field input based on type
    function renderFieldInput(field, idx) {
      const value = field.value || '';

      switch (field.type) {
        case 'text':
          return `<input type="text" class="form-control custom-field-input" 
                       data-idx="${idx}" 
                       value="${escapeHtml(value)}" 
                       placeholder="Enter ${field.name.toLowerCase()}..">`;

        case 'number':
          return `<input type="number" class="form-control custom-field-input" 
                       data-idx="${idx}" 
                       value="${value}" 
                       placeholder="Enter ${field.name.toLowerCase()}..">`;

        case 'date':
          return `<input type="date" class="form-control custom-field-input" 
                       data-idx="${idx}" 
                       value="${value}">`;

        default:
          return '';
      }
    }

    // Attach listeners to field inputs for REAL-TIME auto-save
    function attachFieldInputListeners() {
      document.querySelectorAll('.custom-field-input').forEach(input => {
        input.addEventListener('change', function(e) {
          const idx = parseInt(this.getAttribute('data-idx'));
          if (viewCardCustomFields[idx]) {
            const newValue = this.value;
            viewCardCustomFields[idx].value = newValue;

            // SAVE IMMEDIATELY to backend (real-time)
            if (viewCardCustomFields[idx].id) {
              autoSaveViewCardCustomFields(viewCardCustomFields[idx].id, { value: newValue }, (success) => {
                if (success) {
                  console.log('✓ Custom field saved:', viewCardCustomFields[idx].name, '=', newValue);
                } else {
                  console.error('✗ Failed to save custom field');
                }
              });
            }
          }
        });
      });
    }

    // Helper function to escape HTML
    function escapeHtml(text) {
      const div = document.createElement('div');
      div.textContent = text;
      return div.innerHTML;
    }

    // Make render function globally accessible
    window.renderViewCardCustomFields = renderViewCardCustomFields;

    // Get dropdown instance
    const dropdownInstance = bootstrap.Dropdown.getOrCreateInstance(
      document.getElementById('viewCustomFieldDropdownBtn')
    );

    // Handle Create button click
    const createBtn = document.getElementById('viewCreateCustomField');
    createBtn.addEventListener('click', function() {
      const nameInput = document.getElementById('viewCustomFieldName');
      const typeSelect = document.getElementById('viewCustomFieldType');
      const btnText = this.querySelector('.btn-text');
      const btnLoading = this.querySelector('.btn-loading');

      const name = nameInput.value.trim();
      const type = typeSelect.value;

      // Validation
      if (!name) {
        showAlert('danger', 'Please enter a field name.');
        return;
      }

      if (!type) {
        showAlert('danger', 'Please select a field type.');
        return;
      }

      // Check for duplicate field names
      if (viewCardCustomFields.some(field => field.name.toLowerCase() === name.toLowerCase())) {
        showAlert('danger', 'A field with this name already exists.');
        return;
      }

      const currentCardId = document.getElementById('viewCardModal').getAttribute('data-card-id');

      // Show loading state
      btnText.classList.add('d-none');
      btnLoading.classList.remove('d-none');
      this.disabled = true;

      fetch('{{ url('/cards/custom-fields') }}', {
          method: 'POST',
          headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute(
              'content')
          },
          body: JSON.stringify({
            card_id: currentCardId,
            name: name,
            type: type,
            value: getDefaultValue(type)
          })
        })
        .then(response => response.json())
        .then(data => {
          // Hide loading state
          btnText.classList.remove('d-none');
          btnLoading.classList.add('d-none');
          this.disabled = false;

          if (data.success) {
            // Add to local array with the ID from backend
            const newField = {
              id: data.custom_field.id,
              name: name,
              type: type,
              value: getDefaultValue(type),
              createdAt: new Date()
            };
            viewCardCustomFields.push(newField);

            renderViewCardCustomFields();
            dropdownInstance.hide();

            // Reset fields
            nameInput.value = '';
            typeSelect.value = '';

            showAlert('success', 'Custom field added successfully');
          } else {
            showAlert('danger', 'Failed to add custom field: ' + (data.message ||
              'Unknown error'));
          }
        })
        .catch(error => {
          // Hide loading state
          btnText.classList.remove('d-none');
          btnLoading.classList.add('d-none');
          this.disabled = false;

          showAlert('danger', 'Error adding custom field: ' + error.message);
        });
    });

    // Get default value based on field type
    function getDefaultValue(type) {
      switch (type) {
        case 'text':
          return '';
        case 'number':
          return '';
        case 'date':
          return '';
        default:
          return '';
      }
    }

    // Auto-save function (globally accessible for batch save)
    window.autoSaveViewCardCustomFields = function(fieldId = null, updateData = null, callback = null) {
      const currentCardId = document.getElementById('viewCardModal').getAttribute('data-card-id');

      if (fieldId && updateData) {
        // Update specific field
        fetch(`{{ url('/cards/custom-fields') }}/${fieldId}`, {
            method: 'PUT',
            headers: {
              'X-Requested-With': 'XMLHttpRequest',
              'Content-Type': 'application/json',
              'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute(
                'content')
            },
            body: JSON.stringify(updateData)
          })
          .then(response => response.json())
          .then(data => {
            if (!data.success) {
              showAlert('danger', 'Failed to update custom field: ' + (data.message ||
                'Unknown error'));
            }
            if (callback) callback(data.success);
          })
          .catch(error => {
            showAlert('danger', 'Error updating custom field: ' + error.message);
            if (callback) callback(false);
          });
      }
    };

    // Save edited field
    document.getElementById('viewSaveEditCustomFieldBtn')?.addEventListener('click', function() {
      const dropdown = document.getElementById('viewEditCustomFieldDropdown');
      const idx = parseInt(dropdown.getAttribute('data-edit-idx'));
      const name = document.getElementById('viewEditCustomFieldName').value.trim();
      const type = document.getElementById('viewEditCustomFieldType').value;
      const btnText = this.querySelector('.btn-text');
      const btnLoading = this.querySelector('.btn-loading');

      if (!name) {
        showAlert('danger', 'Please enter a field name.');
        return;
      }

      if (!type) {
        showAlert('danger', 'Please select a field type.');
        return;
      }

      // Check for duplicate names (excluding current field)
      const duplicateExists = viewCardCustomFields.some((field, i) =>
        i !== idx && field.name.toLowerCase() === name.toLowerCase()
      );

      if (duplicateExists) {
        showAlert('danger', 'A field with this name already exists.');
        return;
      }

      const field = viewCardCustomFields[idx];
      const typeChanged = field.type !== type;

      // Store old values for rollback if needed
      const oldName = field.name;
      const oldType = field.type;
      const oldValue = field.value;

      // Prepare update data
      const updateData = {
        name: name
      };

      // If type changed, reset value
      if (typeChanged) {
        updateData.type = type;
      }

      // Show loading state
      btnText.classList.add('d-none');
      btnLoading.classList.remove('d-none');
      this.disabled = true;

      // Auto-save to backend
      if (field.id) {
        fetch(`{{ url('/cards/custom-fields') }}/${field.id}`, {
            method: 'PUT',
            headers: {
              'X-Requested-With': 'XMLHttpRequest',
              'Content-Type': 'application/json',
              'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify(updateData)
          })
          .then(response => response.json())
          .then(data => {
            // Hide loading state
            btnText.classList.remove('d-none');
            btnLoading.classList.add('d-none');
            this.disabled = false;

            if (data.success) {
              // Update local field
              field.name = name;
              if (typeChanged) {
                field.type = type;
                field.value = getDefaultValue(type);
              }

              // Re-render
              renderViewCardCustomFields();
              dropdown.style.display = 'none';

              showAlert('success', 'Custom field updated successfully');
            } else {
              showAlert('danger', 'Failed to update custom field: ' + (data.message || 'Unknown error'));
            }
          })
          .catch(error => {
            // Hide loading state
            btnText.classList.remove('d-none');
            btnLoading.classList.add('d-none');
            this.disabled = false;

            showAlert('danger', 'Error updating custom field: ' + error.message);
          });
      }
    });

    // Cancel edit
    document.getElementById('viewCancelEditCustomFieldBtn')?.addEventListener('click', function() {
      document.getElementById('viewEditCustomFieldDropdown').style.display = 'none';
    });

    // Cancel remove confirmation
    document.getElementById('viewCancelRemoveCustomFieldBtn')?.addEventListener('click', function() {
      document.getElementById('viewConfirmRemoveCustomFieldDropdown').style.display = 'none';
    });

    // Close edit dropdown when clicking outside
    document.addEventListener('click', function(e) {
      const editDropdown = document.getElementById('viewEditCustomFieldDropdown');
      const confirmDropdown = document.getElementById('viewConfirmRemoveCustomFieldDropdown');

      // Close edit dropdown
      if (editDropdown && editDropdown.style.display === 'block' &&
        !editDropdown.contains(e.target) &&
        !e.target.classList.contains('edit-custom-field')) {
        editDropdown.style.display = 'none';
      }

      // Close confirm dropdown
      if (confirmDropdown && confirmDropdown.style.display === 'block' &&
        !confirmDropdown.contains(e.target) &&
        !e.target.classList.contains('remove-custom-field')) {
        confirmDropdown.style.display = 'none';
      }
    });

    // Reset custom fields when modal closes
    document.getElementById('viewCardModal').addEventListener('hidden.bs.modal', function() {
      viewCardCustomFields = [];
      renderViewCardCustomFields();
    });

    // Initial render
    renderViewCardCustomFields();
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

  // Set reminder for card
  function setReminder(reminderText) {
    const dropdownButton = document.getElementById('reminderDropdown');
    const cardId = document.getElementById('viewCardModal').getAttribute('data-card-id');
    
    if (!cardId) {
      console.error('Card ID not found');
      return;
    }

    // Update button text immediately for better UX
    const oldText = dropdownButton.textContent;
    dropdownButton.textContent = reminderText;

    // Send AJAX request to save reminder
    fetch(`/cards/${cardId}/reminder`, {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
      },
      body: JSON.stringify({
        reminder: reminderText
      })
    })
    .then(response => response.json())
    .then(data => {
      if (data.success) {
        // Show success message
        const Toast = Swal.mixin({
          toast: true,
          position: 'top-end',
          showConfirmButton: false,
          timer: 3000,
          timerProgressBar: true,
        });
        
        Toast.fire({
          icon: 'success',
          title: reminderText === 'None' ? 'Reminder removed' : 'Reminder set successfully'
        });

        // Update current card data
        if (currentCardData) {
          currentCardData.reminder = reminderText;
          currentCardData.reminder_sent = false;
        }
      } else {
        throw new Error(data.message || 'Failed to set reminder');
      }
    })
    .catch(error => {
      console.error('Error setting reminder:', error);
      // Revert button text on error
      dropdownButton.textContent = oldText;
      
      Swal.fire({
        icon: 'error',
        title: 'Error',
        text: 'Failed to set reminder. Please try again.',
        confirmButtonColor: '#d33',
      });
    });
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

  // Reset modal state when closed
  document.getElementById('viewCardModal').addEventListener('hidden.bs.modal', function() {
    hideCardModalLoading();
    const modalDialog = document.getElementById('viewCardModalDialog');
    modalDialog.classList.remove('modal-loading', 'modal-loaded');

    // Reset reply state
    hideGlobalReplyPreview();

    // Clear comment input and draft
    const commentInput = document.getElementById('comment-input');
    const cardId = this.getAttribute('data-card-id');
    if (commentInput) {
      commentInput.value = '';
      commentInput.placeholder = 'Write a comment...';
    }

    // Clear comment draft from sessionStorage when modal closes
    if (cardId) {
      sessionStorage.removeItem(`commentDraft_${cardId}`);
    }
  });

  // Reset reply state when modal is shown
  document.getElementById('viewCardModal').addEventListener('show.bs.modal', function() {
    // Reset reply state when opening modal
    if (typeof hideGlobalReplyPreview === 'function') {
      hideGlobalReplyPreview();
    }

    // Clear comment input
    const commentInput = document.getElementById('comment-input');
    if (commentInput) {
      commentInput.value = '';
      commentInput.placeholder = 'Write a comment...';
    }
  });

  // Restore reply state when modal content is loaded
  document.getElementById('viewCardModal').addEventListener('shown.bs.modal', function() {
    // Apply saved filter (default to 'comments')
    if (typeof applySavedFilter === 'function') {
      // Use setTimeout to ensure comments/activities are loaded first
      setTimeout(() => {
        applySavedFilter();
      }, 100);
    }

    // Try to restore reply state from sessionStorage
    const cardId = this.getAttribute('data-card-id');
    if (cardId) {
      const savedReplyData = sessionStorage.getItem(`replyData_${cardId}`);
      if (savedReplyData) {
        try {
          const replyData = JSON.parse(savedReplyData);
          // Restore the reply preview
          if (typeof showGlobalReplyPreview === 'function') {
            showGlobalReplyPreview(replyData);
          }
        } catch (e) {
          // If parsing fails, remove the corrupted data
          sessionStorage.removeItem(`replyData_${cardId}`);
        }
      }

      // Restore comment draft
      const savedDraft = sessionStorage.getItem(`commentDraft_${cardId}`);
      const commentInput = document.getElementById('comment-input');
      if (savedDraft && commentInput && commentInput.value === '') {
        commentInput.value = savedDraft;
      }
    }
  });

  // Auto-save function for view card members
  function autoSaveViewCardMembers(memberIds) {
    const currentCardId = document.getElementById('viewCardModal').getAttribute('data-card-id');
    if (currentCardId && memberIds) {
      // Auto-save member changes
      const updateUrl = "{{ url($url_menu) . '/update' }}";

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
          if (!data.success) {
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

    autoSaveCardChanges(currentCardId, 'attachments', attachmentsToSave, (success, response) => {
      if (!success) {
        console.error('Failed to update attachments');
      }
    });
  }

  // Make globally accessible for use in renderViewCardAttachments
  window.autoSaveViewCardAttachments = autoSaveViewCardAttachments;

  // Function to auto-save card changes
  function autoSaveCardChanges(cardId, field, value, callback = null) {
    const updateUrl = "{{ url($url_menu) . '/update' }}";
    
    console.log(`🔄 Auto-saving card field: ${field}`, {cardId, field, value});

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
          console.log(`✅ Card ${field} updated successfully`);
          
          // Update activities immediately from response (if provided)
          if (data.activities && (field === 'title' || field === 'description')) {
            console.log('📥 Received fresh activities from backend', {
              count: data.activities.length,
              field: field
            });
            
            // Update currentCardData with new activities
            if (currentCardData) {
              currentCardData.activities = data.activities;
              window.currentCardData = currentCardData;
              
              // Reload activities display immediately
              loadCardCommentsAndActivities(cardId);
              
              console.log('🔄 Activities display updated');
            }
          }
          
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
    console.log('🚀 initializeCardAutoSave() called');
    
    let currentCardId = null;
    let isDataLoadedSuccessfully = false;

    // Track card title changes (REAL-TIME SAVE with debounce)
    const cardTitleElement = document.getElementById('cardTitle');
    let titleSaveTimeout = null;
    
    console.log('📝 Card title element found:', !!cardTitleElement);
    
    if (cardTitleElement) {
      const saveTitleChange = () => {
        console.log('💾 saveTitleChange called - checking conditions', {
          isDataLoadedSuccessfully,
          currentCardId,
          canSave: isDataLoadedSuccessfully && currentCardId
        });
        
        // Check if data was loaded successfully before saving
        if (!isDataLoadedSuccessfully || !currentCardId) {
          console.warn('⚠️ Cannot save: data not loaded or no card ID', {
            isDataLoadedSuccessfully,
            currentCardId
          });
          return;
        }

        const newTitle = cardTitleElement.value.trim();
        const originalTitle = cardTitleElement.getAttribute('data-original-title') || '';

        console.log('💾 saveTitleChange - proceeding with save', {
          newTitle,
          originalTitle,
          hasChanged: newTitle !== originalTitle
        });

        if (newTitle !== originalTitle && newTitle !== '') {
          // Update UI immediately for responsiveness
          updateCardInBoard(currentCardId, 'title', newTitle);
          
          // SAVE IMMEDIATELY to backend (real-time)
          autoSaveCardChanges(currentCardId, 'title', newTitle, (success) => {
            if (success) {
              // Update original title so we don't save again
              cardTitleElement.setAttribute('data-original-title', newTitle);
              console.log('✓ Title saved and original updated:', newTitle);
            }
          });
        } else {
          console.log('⏭️ Title unchanged, skipping save');
        }
      };

      // Save on blur
      cardTitleElement.addEventListener('blur', function() {
        console.log('🔵 Blur event triggered');
        // Clear any pending debounced save
        clearTimeout(titleSaveTimeout);
        saveTitleChange();
      });
      
      // Save on Enter key
      cardTitleElement.addEventListener('keydown', function(e) {
        if (e.key === 'Enter') {
          e.preventDefault();
          console.log('⏎ Enter pressed, triggering blur');
          this.blur();
        }
      });
      
      // Auto-save while typing (debounced - 2 seconds after stop typing)
      cardTitleElement.addEventListener('input', function() {
        if (!isDataLoadedSuccessfully || !currentCardId) return;
        
        console.log('⌨️ Input event - setting debounce timer');
        
        // Clear previous timeout
        clearTimeout(titleSaveTimeout);
        
        // Set new timeout to save after 2 seconds of inactivity
        titleSaveTimeout = setTimeout(() => {
          console.log('⏱️ Debounce timer fired');
          saveTitleChange();
        }, 2000);
      });
    }

    // Track due date changes AND update label in real-time (IMMEDIATE SAVE)
    const cardDueDateElement = document.getElementById('cardDueDate');
    if (cardDueDateElement) {
      cardDueDateElement.addEventListener('change', function() {
        // Check if data was loaded successfully before saving
        if (!isDataLoadedSuccessfully || !currentCardId) return;

        const newDueDate = this.value;

        // Update priority label IMMEDIATELY (real-time requirement)
        updateCardPriority(newDueDate);

        // Update UI immediately for responsiveness
        updateCardInBoard(currentCardId, 'due_date', newDueDate);
        
        // SAVE IMMEDIATELY to backend (real-time)
        autoSaveCardChanges(currentCardId, 'due_date', newDueDate, (success) => {
          if (success) {
            console.log('✓ Due date saved:', newDueDate);
            
            // Reset reminder_sent flag when due date changes
            if (currentCardData) {
              currentCardData.reminder_sent = false;
            }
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
            if (iconElement && iconElement.className.includes(isAttachment ? 'fa-paperclip' :
                'fa-comments')) {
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

      // Reset pending changes for new card
      pendingChanges = {
        title: null,
        description: null,
        due_date: null,
        custom_fields: [],
        hasChanges: false
      };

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
          const newValue = modalElement.getAttribute('data-load-success');
          isDataLoadedSuccessfully = newValue === 'true';
          console.log('🔔 MutationObserver: data-load-success changed', {
            newValue,
            isDataLoadedSuccessfully,
            currentCardId
          });
        }
      });
    });

    observer.observe(modalElement, {
      attributes: true
    });
    
    console.log('👁️ MutationObserver initialized for modal', {
      modalElement: !!modalElement
    });

    // FALLBACK: Check data-load-success manually every 500ms for 5 seconds
    // In case MutationObserver doesn't trigger
    let checkCount = 0;
    const maxChecks = 10; // 5 seconds total
    const checkInterval = setInterval(() => {
      checkCount++;
      const loadSuccess = modalElement.getAttribute('data-load-success');
      
      if (loadSuccess === 'true' && !isDataLoadedSuccessfully) {
        isDataLoadedSuccessfully = true;
        console.log('🔄 FALLBACK: Manually detected data-load-success=true', {
          checkCount,
          currentCardId,
          isDataLoadedSuccessfully
        });
        clearInterval(checkInterval);
      } else if (checkCount >= maxChecks) {
        console.warn('⚠️ FALLBACK: Stopped checking after 5 seconds', {
          loadSuccess,
          isDataLoadedSuccessfully
        });
        clearInterval(checkInterval);
      }
    }, 500);

    // Reset when modal closes
    modalElement.addEventListener('hidden.bs.modal', function() {
      clearInterval(checkInterval); // Clear the fallback check
      currentCardId = null;
      isDataLoadedSuccessfully = false;

      // Reset pending changes after modal is fully closed
      pendingChanges = {
        title: null,
        description: null,
        due_date: null,
        custom_fields: [],
        hasChanges: false
      };

      // Re-enable fields in case they were disabled due to error
      document.getElementById('cardTitle').disabled = false;
      const editor = document.getElementById('cardDescriptionEditor');
      if (editor) {
        if ($(editor).data('summernote')) {
          $(editor).summernote('enable');
        } else {
          editor.disabled = false;
          editor.style.cursor = 'text';
        }
      }
      document.getElementById('cardDueDate').disabled = false;

      // Reset loading state
      document.getElementById('cardModalLoading').classList.add('d-none');
      document.getElementById('cardModalContent').classList.remove('loading');

      // Reset reply state
      if (typeof hideGlobalReplyPreview === 'function') {
        hideGlobalReplyPreview();
      }

      // Clear comment input
      const commentInput = document.getElementById('comment-input');
      if (commentInput) {
        commentInput.value = '';
        commentInput.placeholder = 'Write a comment...';
      }
    });

    // Save remaining pending changes when modal is closing (only description and custom fields)
    // Title and due date are already auto-saved in real-time
    modalElement.addEventListener('hide.bs.modal', function() {
      // Only attempt to save if data was loaded successfully
      if (!isDataLoadedSuccessfully || !currentCardId) return;

      // Check if there are any pending changes to save
      if (!pendingChanges.hasChanges) {
        return;
      }

      // Save each field that has changes
      let savedCount = 0;
      let totalChanges = 0;

      // Count total changes (only description and custom fields, title and due_date already saved)
      if (pendingChanges.description !== null) totalChanges++;
      if (pendingChanges.custom_fields.length > 0) totalChanges += pendingChanges.custom_fields.length;

      // Note: Title and due date are already saved in real-time, skip them here

      // Save description if changed (only field that needs save on close now)
      if (pendingChanges.description !== null) {
        autoSaveCardChanges(currentCardId, 'description', pendingChanges.description, (success) => {
          savedCount++;
          checkAllSaved();
        });
      }

      // Note: Custom fields are now auto-saved in real-time, no need to save on close

      // Check if all saves completed
      function checkAllSaved() {
        if (savedCount === totalChanges) {
          // Reset pending changes
          pendingChanges = {
            title: null,
            description: null,
            due_date: null,
            custom_fields: [],
            hasChanges: false
          };
        }
      }
    });
  }

  // Function to load existing comments and activities for a card
  function loadCardCommentsAndActivities(cardId) {
    const commentsFeed = document.querySelector('.comments-feed');
    if (!commentsFeed || !cardId) {
      console.error('❌ Cannot load comments: commentsFeed or cardId missing', {commentsFeed: !!commentsFeed, cardId});
      return;
    }

    console.log('📥 Loading comments and activities for card:', cardId);

    // Show loading state
    commentsFeed.innerHTML =
      '<div class="text-center py-3"><small class="text-muted">Loading comments and activities...</small></div>';

    // Use activities from current card data if available
    if (currentCardData && currentCardData.activities) {
      console.log('✅ Using currentCardData', {
        hasComments: !!(currentCardData.comments),
        commentsCount: currentCardData.comments?.length || 0,
        hasActivities: !!(currentCardData.activities),
        activitiesCount: currentCardData.activities?.length || 0
      });
      // Combine comments and activities
      const comments = currentCardData.comments || [];
      const activities = currentCardData.activities || [];

      // DEBUG: Log all activities before filtering
      console.log('🔍 ALL Activities before filter:', activities.map(a => ({
        id: a.id,
        action: a.action,
        description: a.description,
        user_create: a.user_create,
        created_at: a.created_at,
        data: a.data
      })));

      // Filter out comment_added activities (we show actual comments instead)
      const filteredActivities = activities.filter(activity =>
        activity.action !== 'comment_added'
      );

      // DEBUG: Log filtered activities
      console.log('🔍 Activities after filtering comment_added:', filteredActivities.map(a => ({
        id: a.id,
        action: a.action,
        description: a.description
      })));

      // Format activities for display
      const formattedActivities = filteredActivities.map(activity => ({
        ...activity,
        type: 'activity',
        content: formatActivityDescription(activity)
      }));

      // DEBUG: Log formatted activities
      console.log('✨ Formatted activities:', formattedActivities.map(a => ({
        id: a.id,
        action: a.action,
        content: a.content,
        type: a.type
      })));

      // Format comments for display - PRESERVE replies structure
      const formattedComments = comments.map(comment => {
        return {
          ...comment,
          type: 'comment',
          replies: comment.replies || [] // Ensure replies array exists
        };
      });

      // Combine and sort by created_at
      const combinedItems = [...formattedComments, ...formattedActivities]
        .sort((a, b) => new Date(b.created_at) - new Date(a.created_at));

      displayCommentsAndActivities(combinedItems);
    } else {
      // Fallback to separate API call for comments only
      console.warn('⚠️ currentCardData not available, falling back to API call', {
        hasCurrentCardData: !!currentCardData,
        hasActivities: !!(currentCardData && currentCardData.activities)
      });
      loadCardComments(cardId);
    }
  }

  // Function to format activity description
  function formatActivityDescription(activity) {
    // Use the description from the database if available (already formatted by NotificationHelper)
    if (activity.description) {
      // Get the username to prepend
      const username = activity.user ? activity.user.name : activity.user_create;
      // The description doesn't include username anymore (for consistency)
      // Prepend it here
      return `${username} ${activity.description}`;
    }

    // Fallback for activities without description (legacy support)
    const username = activity.user ? activity.user.name : activity.user_create;
    const action = activity.action;
    let details = {};

    try {
      details = typeof activity.data === 'string' ? JSON.parse(activity.data) : activity.data || {};
    } catch (e) {
      details = {};
    }

    switch (action) {
      case 'card_created':
        const listName = details.list_name || 'list';
        return `${username} added this card to ${listName}`;

      case 'card_updated':
        if (details.field) {
          switch (details.field) {
            case 'title':
              return `${username} changed the title`;
            case 'description':
              return `${username} updated the description`;
            case 'priority':
              const newPriority = details.new_value || '';
              return `${username} set priority to ${newPriority}`;
            case 'due_date':
              return `${username} changed the due date`;
            default:
              return `${username} updated the card`;
          }
        }
        return `${username} updated the card`;

      case 'card_moved':
        const fromList = details.from_list || 'list';
        const toList = details.to_list || 'list';
        return `${username} moved this card from ${fromList} to ${toList}`;

      case 'attachment_added':
        const fileName = details.file_name || 'file';
        return `${username} added attachment ${fileName}`;

      case 'attachment_removed':
        const removedFileName = details.file_name || 'file';
        return `${username} removed attachment ${removedFileName}`;

      case 'member_added':
        const memberName = details.member_name || 'member';
        return `${memberName} has been added as a member on this card`;

      case 'member_removed':
        const removedMemberName = details.member_name || 'member';
        const removedBy = details.removed_by || username;
        return `${username} removed ${removedMemberName} from this card`;

      case 'user_mentioned':
        const mentionedUser = details.mentioned_user || 'you';
        const cardTitle = details.card_title || 'this card';
        return `${username} mentioned ${mentionedUser} in a comment on "${cardTitle}"`;

      default:
        return `${username} ${action}`;
    }
  }

  // Function to load existing comments for a card (fallback)
  function loadCardComments(cardId) {
    const commentsFeed = document.querySelector('.comments-feed');
    if (!commentsFeed || !cardId) return;

    // Show loading state
    commentsFeed.innerHTML =
      '<div class="text-center py-3"><small class="text-muted">Loading comments...</small></div>';

    // Fetch comments from server
    fetch(`{{ url('/boards/comments') }}?card_id=${cardId}`, {
        headers: {
          'X-Requested-With': 'XMLHttpRequest'
        }
      })
      .then(response => response.json())
      .then(data => {
        if (data.success && data.comments) {
          displayComments(data.comments);
        } else {
          commentsFeed.innerHTML =
            '<div class="text-center py-3"><small class="text-muted">No comments yet</small></div>';
        }
      })
      .catch(error => {
        console.error('Error loading comments:', error);
        commentsFeed.innerHTML =
          '<div class="text-center py-3"><small class="text-muted text-danger">Failed to load comments</small></div>';
      });
  }

  // Function to display comments and activities in the UI
  function displayCommentsAndActivities(items) {
    const commentsFeed = document.querySelector('.comments-feed');
    if (!commentsFeed) return;

    if (!items || items.length === 0) {
      commentsFeed.innerHTML =
        '<div class="text-center py-3"><small class="text-muted">No comments or activities yet</small></div>';
      return;
    }

    // Get current active filter from localStorage (default to 'comments')
    const activeFilter = localStorage.getItem('kanban_comments_filter') || 'comments';
    
    console.log('📊 Displaying feed with filter:', activeFilter, {
      totalItems: items.length,
      comments: items.filter(i => i.type === 'comment').length,
      activities: items.filter(i => i.type === 'activity').length
    });
    
    // Filter items based on active filter
    let filteredItems = items;
    if (activeFilter === 'comments') {
      filteredItems = items.filter(item => item.type === 'comment');
    } else if (activeFilter === 'activities') {
      filteredItems = items.filter(item => item.type === 'activity');
    }
    // If 'all', show everything (no filtering needed)

    console.log('✅ Filtered items count:', filteredItems.length);

    // Check if filtered items is empty
    if (filteredItems.length === 0) {
      const emptyMessage = activeFilter === 'comments' ? 'No comments yet' : 
                          activeFilter === 'activities' ? 'No activities yet' : 
                          'No comments or activities yet';
      commentsFeed.innerHTML =
        `<div class="text-center py-3"><small class="text-muted">${emptyMessage}</small></div>`;
      console.log('ℹ️ No items to display:', emptyMessage);
      return;
    }

    commentsFeed.innerHTML = '';

    filteredItems.forEach(item => {
          const itemElement = document.createElement('div');
          const isActivity = item.type === 'activity';

          // Format date
          const createdAt = new Date(item.created_at);
          const timeStr = createdAt.toLocaleDateString('en-GB', {
            day: '2-digit',
            month: 'short',
            year: 'numeric'
          }) + ', ' + createdAt.toLocaleTimeString('en-US', {
            hour: '2-digit',
            minute: '2-digit',
            hour12: false
          });

          if (isActivity) {
            // Activity display with icon and formatted description
            itemElement.className = 'activity-item';

            // Get user image for activities - prioritize user.image, fall back to activity icon
            let activityIcon = '';
            let userName = item.user?.name || item.user_create || 'Unknown User';

            if (item.user?.image) {
              activityIcon = `<img src="${item.user.image}" alt="${userName}" class="activity-icon view-card-avatar">`;
            } else {
              // Default activity icon
              activityIcon = `<div class="activity-icon"><i class="fas fa-history"></i></div>`;
            }

            itemElement.innerHTML = `
          <div class="d-flex align-items-start">
            ${activityIcon}
            <div class="flex-grow-1 ms-2">
              <div class="activity-description">
                ${item.content}
                <div class="activity-time mt-1">${timeStr}</div>
              </div>
            </div>
          </div>
        `;
          } else {
            // Regular comment display
            itemElement.className = 'comment-item';
            itemElement.dataset.commentId = item.id;

            // Get user image - prioritize user.image, fall back to generated avatar
            let userImage = '';
            let userName = item.user?.name || item.user_create || 'Unknown User';

            if (item.user?.image) {
              userImage = `<img src="${item.user.image}" alt="${userName}" class="comment-avatar">`;
            } else {
              // Generate colored avatar with initials
              const initials = userName.split(' ').map(n => n.charAt(0).toUpperCase()).join('').substring(0, 2);
              userImage = `<div class="comment-avatar-placeholder">${initials}</div>`;
            }

            // Create original message preview for WhatsApp-style reply
            let originalMessageHTML = '';
            if (item.original_message) {
              // Parse original_message if it's a string
              let originalMsg = item.original_message;
              if (typeof originalMsg === 'string') {
                try {
                  originalMsg = JSON.parse(originalMsg);
                } catch (e) {
                  console.error('Error parsing original_message:', e);
                  originalMsg = null;
                }
              }
              
              if (originalMsg && originalMsg.content) {
                const truncatedContent = originalMsg.content.length > 80 ?
                  originalMsg.content.substring(0, 80) + '...' :
                  originalMsg.content;

                originalMessageHTML = `
            <div class="original-message-preview">
              <div class="original-message-header">
                <i class="fas fa-reply me-1"></i>
                <small class="original-message-author">Replying to <strong>${originalMsg.author}</strong></small>
              </div>
              <div class="original-message-text">${truncatedContent}</div>
            </div>
          `;
              }
            }

            // Check if current user is the comment owner
            const currentUserId = {{ auth()->user()->id ?? 'null' }};
            const isCommentOwner = item.user?.id === currentUserId;
            const canEditDelete = isCommentOwner; // Later can add admin check

            itemElement.innerHTML = `
          <div class="d-flex align-items-start">
            ${userImage}
            <div class="flex-grow-1 ms-3">
              <div class="comment-author-info">
                <h6 class="comment-author-name">${userName}</h6>
                <span class="comment-timestamp">${timeStr}</span>
              </div>
              <div class="comment-bubble">
                ${originalMessageHTML}
                <p class="comment-content">${linkifyText(item.content)}</p>
              </div>
              <div class="comment-actions">
                <button class="comment-action-btn reply-btn">
                  <i class="fas fa-reply"></i> Reply
                </button>
                ${canEditDelete ? `
                  <button class="comment-action-btn edit-comment-btn" data-comment-id="${item.id}">
                    <i class="fas fa-edit"></i> Edit
                  </button>
                  <button class="comment-action-btn delete-comment-btn" data-comment-id="${item.id}">
                    <i class="fas fa-trash"></i> Delete
                  </button>
                ` : ''}
              </div>
              ${item.replies && item.replies.length > 0 ? `
                <div class="reply-thread">
                  <div class="reply-thread-header">
                    <span class="badge bg-info">
                      <i class="fas fa-comments me-1"></i>${item.replies.length} ${item.replies.length === 1 ? 'Reply' : 'Replies'}
                    </span>
                  </div>
                  ${item.replies.map(reply => {
                    const replyDate = new Date(reply.created_at);
                    const replyTimeStr = replyDate.toLocaleDateString('en-GB', {
                      day: '2-digit',
                      month: 'short',
                      year: 'numeric'
                    }) + ', ' + replyDate.toLocaleTimeString('en-US', {
                      hour: '2-digit',
                      minute: '2-digit',
                      hour12: false
                    });
                    
                    // Get reply user avatar
                    let replyAvatar = reply.user?.image || '/assets/img/team-2.jpg';
                    
                    // Check if current user is the reply owner
                    const isReplyOwner = reply.user?.id === currentUserId;
                    
                    return `
                      <div class="reply-item" data-reply-id="${reply.id}">
                        <div class="d-flex align-items-start">
                          <i class="fas fa-corner-down-right reply-icon"></i>
                          <img src="${replyAvatar}" alt="${reply.user?.name || 'User'}" class="reply-avatar">
                          <div class="flex-grow-1 ms-2">
                            <div class="reply-bubble">
                              <div class="d-flex justify-content-between align-items-start mb-1">
                                <strong class="reply-author">${reply.user?.name || 'User'}</strong>
                                <small class="reply-time">${replyTimeStr}</small>
                              </div>
                              <p class="reply-content">${linkifyText(reply.content)}</p>
                              <div class="reply-actions">
                                <button class="reply-to-reply-btn btn btn-sm btn-link p-0" data-reply-id="${reply.id}" data-comment-id="${item.id}">
                                  <i class="fas fa-reply me-1"></i> Reply
                                </button>
                                ${isReplyOwner ? `
                                  <button class="edit-reply-btn btn btn-sm btn-link p-0 text-warning" data-reply-id="${reply.id}">
                                    <i class="fas fa-edit me-1"></i> Edit
                                  </button>
                                  <button class="delete-reply-btn btn btn-sm btn-link p-0 text-danger" data-reply-id="${reply.id}">
                                    <i class="fas fa-trash me-1"></i> Delete
                                  </button>
                                ` : ''}
                              </div>
                            </div>
                            ${reply.child_replies && reply.child_replies.length > 0 ? `
                              <div class="nested-replies">
                                <div class="nested-replies-header">
                                  <span class="badge bg-secondary">
                                    <i class="fas fa-level-down-alt me-1"></i>${reply.child_replies.length} Nested ${reply.child_replies.length === 1 ? 'Reply' : 'Replies'}
                                  </span>
                                </div>
                                ${reply.child_replies.map(childReply => {
                                  const childDate = new Date(childReply.created_at);
                                  const childTimeStr = childDate.toLocaleDateString('en-GB', {
                                    day: '2-digit',
                                    month: 'short',
                                    year: 'numeric'
                                  }) + ', ' + childDate.toLocaleTimeString('en-US', {
                                    hour: '2-digit',
                                    minute: '2-digit',
                                    hour12: false
                                  });
                                  
                                  let childAvatar = childReply.user?.image || '/assets/img/team-2.jpg';
                                  
                                  // Check if current user is the child reply owner
                                  const isChildReplyOwner = childReply.user?.id === currentUserId;
                                  
                                  return `
                                    <div class="reply-item nested" data-reply-id="${childReply.id}">
                                      <div class="d-flex align-items-start">
                                        <i class="fas fa-level-down-alt nested-reply-icon"></i>
                                        <img src="${childAvatar}" alt="${childReply.user?.name || 'User'}" class="reply-avatar nested">
                                        <div class="flex-grow-1 ms-2">
                                          <div class="reply-bubble nested">
                                            <div class="d-flex justify-content-between align-items-start mb-1">
                                              <strong class="reply-author">${childReply.user?.name || 'User'}</strong>
                                              <small class="reply-time">${childTimeStr}</small>
                                            </div>
                                            <p class="reply-content">${linkifyText(childReply.content)}</p>
                                            <div class="reply-actions">
                                              <button class="reply-to-reply-btn btn btn-sm btn-link p-0" data-reply-id="${childReply.id}" data-comment-id="${item.id}">
                                                <i class="fas fa-reply me-1"></i> Reply
                                              </button>
                                              ${isChildReplyOwner ? `
                                                <button class="edit-reply-btn btn btn-sm btn-link p-0 text-warning" data-reply-id="${childReply.id}">
                                                  <i class="fas fa-edit me-1"></i> Edit
                                                </button>
                                                <button class="delete-reply-btn btn btn-sm btn-link p-0 text-danger" data-reply-id="${childReply.id}">
                                                  <i class="fas fa-trash me-1"></i> Delete
                                                </button>
                                              ` : ''}
                                            </div>
                                          </div>
                                        </div>
                                      </div>
                                    </div>
                                  `;
          }).join('')
      } <
      /div>
    ` : ''}
                          </div>
                        </div>
                      </div>
                    `;
  }).join('')
  } <
  /div>
  ` : ''}
            </div>
          </div>
        `;
  }

  commentsFeed.appendChild(itemElement);
  });
  }

  // Function to add comment
  function initializeCommentSystem() {
    const commentInput = document.getElementById('comment-input');
    const commentsFeed = document.querySelector('.comments-feed');
    const addCommentBtn = document.getElementById('addCommentBtn');

    if (!commentInput || !commentsFeed) return;

    // Auto-save comment input to sessionStorage
    commentInput.addEventListener('input', function() {
      const cardId = document.getElementById('viewCardModal').getAttribute('data-card-id');
      if (cardId) {
        sessionStorage.setItem(`commentDraft_${cardId}`, this.value);
      }
    });

    // Restore comment draft when modal loads
    const cardId = document.getElementById('viewCardModal').getAttribute('data-card-id');
    if (cardId) {
      const savedDraft = sessionStorage.getItem(`commentDraft_${cardId}`);
      if (savedDraft && commentInput.value === '') {
        commentInput.value = savedDraft;
      }
    }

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
        showAlert('danger', `Please enter a comment`);
        return;
      }

      // Prevent multiple submissions
      if (commentInput.disabled) {
        return;
      }

      // Get current card ID from modal
      const currentCardId = window.currentCardId || document.getElementById('cardTitle')?.getAttribute(
        'data-card-id');
      if (!currentCardId) {
        showAlert('danger', 'Card ID not found');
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

      // Check if this is a reply
      const replyData = window.currentReplyData;
      const requestData = {
        card_id: currentCardId,
        comment_content: content
      };

      // Add original message data if this is a reply
      if (replyData) {
        requestData.original_message = {
          author: replyData.authorName,
          content: replyData.content,
          type: replyData.type || 'comment'
        };
      }

      // Send comment to server
      fetch('{{ url('/boards/comments') }}', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
          },
          body: JSON.stringify(requestData)
        })
        .then(response => response.json())
        .then(data => {
          if (data.success) {
            showAlert('success', 'Comment added successfully');

            // Add comment to UI (now with original message preview if it's a reply)
            addCommentToTop(data.comment);

            // Update comment count in the board view
            if (data.comments_count !== undefined) {
              window.updateCardCommentCount(currentCardId, data.comments_count);
            } else {
              // If count not returned, reload card activities to get updated count
              reloadCardActivities(currentCardId);
            }

            // Clear input
            commentInput.value = '';

            // Clear comment draft from sessionStorage
            const cardId = document.getElementById('viewCardModal').getAttribute('data-card-id');
            if (cardId) {
              sessionStorage.removeItem(`commentDraft_${cardId}`);
            }

            // Hide reply preview if this was a reply
            if (replyData) {
              hideGlobalReplyPreview();
            }
          } else {
            showAlert('danger', 'Error adding comment: ' + (data.message || 'Unknown error'));
          }
        })
        .catch(error => {
          console.error('Error adding comment:', error);
          
        })
        .finally(() => {
          // Reset input state
          const addCommentBtn = document.getElementById('addCommentBtn');
          commentInput.disabled = false;
          commentInput.placeholder = 'Write a comment...';
          commentInput.style.opacity = '1';
          if (addCommentBtn) {
            addCommentBtn.disabled = false;
            addCommentBtn.innerHTML = '<i class="fas fa-paper-plane me-1"></i>Comment';
          }
        });
    }

    // Make addComment function globally accessible
    window.addComment = addComment;
  }

  // Filter functions for comments and activities
  function filterComments(type) {
    const filterText = document.getElementById('filterText');

    // Update filter text
    switch (type) {
      case 'all':
        filterText.textContent = 'All';
        break;
      case 'comments':
        filterText.textContent = 'Comments';
        break;
      case 'activities':
        filterText.textContent = 'Activities';
        break;
    }

    // Save filter preference to localStorage (persistent across all cards/boards)
    try {
      localStorage.setItem('kanban_comments_filter', type);
      console.log('🔄 Filter changed to:', type);
    } catch (error) {
      console.error('Failed to save filter preference:', error);
    }

    // Re-render the feed with new filter by reloading comments and activities
    const currentCardId = window.currentCardId;
    if (currentCardId) {
      console.log('♻️ Re-rendering feed with filter:', type);
      loadCardCommentsAndActivities(currentCardId);
    }

    // Close dropdown after selection
    const dropdown = bootstrap.Dropdown.getInstance(document.getElementById('filterDropdown'));
    if (dropdown) {
      dropdown.hide();
    }
  }

  // Apply saved filter or default to 'comments'
  function applySavedFilter() {
    try {
      // Get saved filter from localStorage, default to 'comments'
      const savedFilter = localStorage.getItem('kanban_comments_filter') || 'comments';
      console.log('📂 Applying saved filter on modal open:', savedFilter);
      
      // Just update the filter text, don't reload data
      // Data is already loaded by loadCardCommentsAndActivities()
      const filterText = document.getElementById('filterText');
      if (filterText) {
        switch (savedFilter) {
          case 'all':
            filterText.textContent = 'All';
            break;
          case 'comments':
            filterText.textContent = 'Comments';
            break;
          case 'activities':
            filterText.textContent = 'Activities';
            break;
        }
      }
      
      // The filter is already applied by displayCommentsAndActivities()
      // which reads from localStorage, so we don't need to do anything else
      console.log('✅ Filter text updated, data already filtered');
    } catch (error) {
      console.error('Failed to load filter preference:', error);
    }
  }

  // Functions for Reply System

  // Initialize reply system
  function initializeReplyAndReactionSystem() {
    // Add event delegation for comment actions
    const commentsFeed = document.querySelector('.comments-feed');
    if (!commentsFeed) return;

    commentsFeed.addEventListener('click', function(e) {
      // Handle reply button clicks
      if (e.target.closest('.reply-btn')) {
        handleReplyClick(e.target.closest('.reply-btn'));
      }
      // Handle reply-to-reply button clicks
      else if (e.target.closest('.reply-to-reply-btn')) {
        handleReplyToReplyClick(e.target.closest('.reply-to-reply-btn'));
      }
      // Handle edit comment button clicks
      else if (e.target.closest('.edit-comment-btn')) {
        handleEditCommentClick(e.target.closest('.edit-comment-btn'));
      }
      // Handle delete comment button clicks
      else if (e.target.closest('.delete-comment-btn')) {
        handleDeleteCommentClick(e.target.closest('.delete-comment-btn'));
      }
      // Handle edit reply button clicks
      else if (e.target.closest('.edit-reply-btn')) {
        handleEditReplyClick(e.target.closest('.edit-reply-btn'));
      }
      // Handle delete reply button clicks
      else if (e.target.closest('.delete-reply-btn')) {
        handleDeleteReplyClick(e.target.closest('.delete-reply-btn'));
      }
    });
  }

  // Handle reply button click
  function handleReplyClick(replyBtn) {
    const commentItem = replyBtn.closest('.comment-item');
    const commentId = commentItem.dataset.commentId;

    // Get original comment data for preview
    const authorName = commentItem.querySelector('.comment-author-name')?.textContent || 'Unknown';
    const commentContent = commentItem.querySelector('.comment-content')?.textContent || '';
    const commentTime = commentItem.querySelector('.comment-time')?.textContent || '';

    // Show reply preview in global comment form
    showGlobalReplyPreview({
      authorName: authorName,
      content: commentContent,
      time: commentTime,
      type: 'comment',
      targetCommentId: commentId
    });

    // Show action buttons
    const actionButtons = document.getElementById('comment-action-buttons');
    if (actionButtons) {
      actionButtons.classList.remove('d-none');
    }

    // Focus on the global comment input
    const commentInput = document.getElementById('comment-input');
    if (commentInput) {
      commentInput.focus();
      commentInput.placeholder = 'Write a reply...';
    }
  }

  // Handle reply to reply button click
  function handleReplyToReplyClick(replyToReplyBtn) {
    const replyItem = replyToReplyBtn.closest('.reply-item');
    const commentItem = replyToReplyBtn.closest('.comment-item');
    const replyId = replyToReplyBtn.dataset.replyId;
    const commentId = replyToReplyBtn.dataset.commentId;

    // Get original reply data for preview - using correct selectors
    const authorName = replyItem.querySelector('.reply-author')?.textContent || 'Unknown';
    const replyContent = replyItem.querySelector('.reply-content')?.textContent || '';
    const replyTime = replyItem.querySelector('.reply-time')?.textContent || '';

    // Show reply preview in global comment form
    showGlobalReplyPreview({
      authorName: authorName,
      content: replyContent,
      time: replyTime,
      type: 'reply',
      targetCommentId: commentId,
      targetReplyId: replyId
    });

    // Show action buttons
    const actionButtons = document.getElementById('comment-action-buttons');
    if (actionButtons) {
      actionButtons.classList.remove('d-none');
    }

    // Focus on the global comment input
    const commentInput = document.getElementById('comment-input');
    if (commentInput) {
      commentInput.focus();
      commentInput.placeholder = `Reply to ${authorName}...`;
    }
  }

  // Show global reply preview in main comment form
  function showGlobalReplyPreview(originalData) {
    const replyPreview = document.getElementById('reply-preview');
    const replyToUser = document.getElementById('reply-to-user');
    const replyPreviewText = document.getElementById('reply-preview-text');

    if (!replyPreview) return;

    // Update preview content
    if (replyToUser) {
      replyToUser.textContent = originalData.authorName;
    }

    if (replyPreviewText) {
      const truncatedContent = originalData.content.length > 100 ?
        originalData.content.substring(0, 100) + '...' :
        originalData.content;
      replyPreviewText.textContent = truncatedContent;
    }

    // Store reply data for later use
    window.currentReplyData = originalData;

    // Save to sessionStorage for persistence across page refreshes
    const cardId = document.getElementById('viewCardModal').getAttribute('data-card-id');
    if (cardId) {
      sessionStorage.setItem(`replyData_${cardId}`, JSON.stringify(originalData));
    }

    // Show the preview
    replyPreview.classList.remove('d-none');

    // Update comment input placeholder
    const commentInput = document.getElementById('comment-input');
    if (commentInput) {
      commentInput.placeholder = `Reply to ${originalData.authorName}...`;
      commentInput.focus();
    }
  }

  // Hide global reply preview
  function hideGlobalReplyPreview() {
    const replyPreview = document.getElementById('reply-preview');
    if (replyPreview) {
      replyPreview.classList.add('d-none');
    }

    // Clear reply data
    window.currentReplyData = null;

    // Clear sessionStorage
    const cardId = document.getElementById('viewCardModal').getAttribute('data-card-id');
    if (cardId) {
      sessionStorage.removeItem(`replyData_${cardId}`);
    }

    // Reset comment input placeholder
    const commentInput = document.getElementById('comment-input');
    if (commentInput) {
      commentInput.placeholder = 'Write a comment...';
    }
  }

  // Function to close reply preview (called by onclick in HTML)
  function closeReplyPreview() {
    hideGlobalReplyPreview();
  }

  // Make functions globally accessible
  window.hideGlobalReplyPreview = hideGlobalReplyPreview;
  window.closeReplyPreview = closeReplyPreview;

  // Handle reaction button click (emoji picker)
  function handleReactionClick(reactionBtn) {
    // Remove any existing emoji picker
    document.querySelectorAll('.emoji-picker').forEach(picker => picker.remove());

    // Create emoji picker
    const emojiPicker = document.createElement('div');
    emojiPicker.className = 'emoji-picker';

    const emojis = ['👍', '❤️', '🤪', '🤬', '�', '🤮', '👏', '🎉', '😵‍💫', '👀', '🔥', '💯'];

    emojis.forEach(emoji => {
      const emojiOption = document.createElement('button');
      emojiOption.className = 'emoji-option';
      emojiOption.textContent = emoji;
      emojiOption.dataset.emoji = emoji;
      emojiPicker.appendChild(emojiOption);
    });

    // Position relative to reaction button
    reactionBtn.style.position = 'relative';
    reactionBtn.appendChild(emojiPicker);

    // Close picker when clicking outside
    setTimeout(() => {
      document.addEventListener('click', function closeEmojiPicker(e) {
        if (!e.target.closest('.emoji-picker')) {
          emojiPicker.remove();
          document.removeEventListener('click', closeEmojiPicker);
        }
      });
    }, 100);
  }

  // Handle emoji selection
  function handleEmojiSelection(emojiOption) {
    const emoji = emojiOption.dataset.emoji;
    const commentItem = emojiOption.closest('.comment-item');
    const commentId = commentItem.dataset.commentId;

    // Add reaction to backend
    addReaction(commentId, emoji);

    // Remove emoji picker
    emojiOption.closest('.emoji-picker').remove();
  }

  // Handle clicking on existing reaction
  function handleReactionItemClick(reactionItem) {
    const emoji = reactionItem.dataset.emoji;
    const commentId = reactionItem.closest('.comment-item').dataset.commentId;

    if (reactionItem.classList.contains('user-reacted')) {
      // Remove reaction
      removeReaction(commentId, emoji);
    } else {
      // Add reaction
      addReaction(commentId, emoji);
    }
  }

  // Handle reply form submission
  function handleReplySubmit(submitBtn) {
    const replyForm = submitBtn.closest('.reply-form');
    const replyInput = replyForm.querySelector('.reply-input');
    const content = replyInput.value.trim();

    if (!content) return;

    // Get target information from the form
    const targetCommentId = replyForm.dataset.targetCommentId;
    const targetReplyId = replyForm.dataset.targetReplyId || null;

    // Get reply preview data for WhatsApp-style reply
    const replyPreview = replyForm.querySelector('.reply-preview');
    let originalMessageData = null;

    if (replyPreview) {
      const authorName = replyPreview.querySelector('.reply-preview-author')?.textContent || '';
      const originalContent = replyPreview.querySelector('.reply-preview-content')?.textContent || '';

      originalMessageData = {
        author: authorName,
        content: originalContent,
        type: targetReplyId ? 'reply' : 'comment'
      };
    }

    // Disable form during submission
    replyInput.disabled = true;
    submitBtn.disabled = true;
    submitBtn.textContent = 'Sending...';

    // Submit reply to backend as new comment
    submitReplyAsComment(content, originalMessageData)
      .then(newComment => {
        // Add new comment to top of comments list (WhatsApp style)
        addCommentToTop(newComment);

        // Hide reply form
        hideReplyForm();

        // Show success message
        showAlert('success', 'Reply added successfully');
      })
      .catch(error => {
        console.error('Error submitting reply:', error);

        // Re-enable form
        replyInput.disabled = false;
        submitBtn.disabled = false;
        submitBtn.textContent = 'Reply';

        // Show error message
        showAlert('danger', 'Failed to add reply');
      });
  }

  // Handle reply form cancellation
  function handleReplyCancel(cancelBtn) {
    hideReplyForm();
  }

  // Add reaction to backend
  function addReaction(commentId, emoji) {
    const currentCardId = window.currentCardId;

    if (!currentCardId || !commentId) {
      console.error('Missing currentCardId or commentId');
      showAlert('danger', 'Missing card or comment information');
      return;
    }

    fetch('{{ url('/boards/comments/reactions') }}', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({
          comment_id: commentId,
          emoji: emoji
        })
      })
      .then(response => {
        if (!response.ok) {
          throw new Error(`HTTP error! status: ${response.status}`);
        }
        return response.json();
      })
      .then(data => {
        if (data.success) {
          updateReactionUI(commentId, emoji, data.reaction_data);
          showAlert('success', 'Reaction added successfully');
        } else {
          console.error('Error adding reaction:', data.message);
          showAlert('danger', data.message || 'Failed to add reaction');
        }
      })
      .catch(error => {
        console.error('Error adding reaction:', error);
        showAlert('danger', 'Failed to add reaction');
      });
  }

  // Remove reaction from backend
  function removeReaction(commentId, emoji) {
    const currentCardId = window.currentCardId;
    if (!currentCardId || !commentId) return;

    fetch('{{ url('/boards/comments/reactions') }}', {
        method: 'DELETE',
        headers: {
          'Content-Type': 'application/json',
          'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({
          comment_id: commentId,
          emoji: emoji
        })
      })
      .then(response => response.json())
      .then(data => {
        if (data.success) {
          updateReactionUI(commentId, emoji, data.reaction_data);
        } else {
          console.error('Error removing reaction:', data.message);
        }
      })
      .catch(error => console.error('Error removing reaction:', error));
  }

  // Submit reply as new comment (WhatsApp style)
  function submitReplyAsComment(content, originalMessageData = null) {
    const currentCardId = window.currentCardId;

    const requestData = {
      card_id: currentCardId,
      content: content
    };

    // Add original message data for WhatsApp-style reply
    if (originalMessageData) {
      requestData.original_message = originalMessageData;
    }

    return fetch('{{ url('/boards/comments') }}', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify(requestData)
      })
      .then(response => response.json())
      .then(data => {
        if (data.success) {
          // Update comment count in the board view
          if (data.comments_count !== undefined) {
            window.updateCardCommentCount(currentCardId, data.comments_count);
          }
          return data.comment;
        } else {
          throw new Error(data.message || 'Failed to submit reply as comment');
        }
      });
  }

  // Submit reply to backend
  function submitReply(parentCommentId, content, replyToReplyId = null, originalMessageData = null) {
    const currentCardId = window.currentCardId;

    const requestData = {
      parent_comment_id: parentCommentId,
      content: content
    };

    if (replyToReplyId) {
      requestData.reply_to_reply_id = replyToReplyId;
    }

    // Add original message data for WhatsApp-style reply
    if (originalMessageData) {
      requestData.original_message = originalMessageData;
    }

    return fetch('{{ url('/boards/comments/replies') }}', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify(requestData)
      })
      .then(response => response.json())
      .then(data => {
        if (data.success) {
          return data.reply;
        } else {
          throw new Error(data.message || 'Failed to submit reply');
        }
      });
  }

  // Update reaction UI - simplified to use refreshComment
  function updateReactionUI(commentId, emoji, reactionData) {
    // Use the new refreshComment function instead
    refreshComment(commentId);
  }

  // Add new comment to top of comments feed (WhatsApp style)
  function addCommentToTop(comment) {
    const commentsFeed = document.querySelector('.comments-feed');
    if (!commentsFeed) return;

    const commentElement = document.createElement('div');
    commentElement.className = 'comment-item fade-in';
    commentElement.dataset.commentId = comment.id;

    // Format time to match server-side format (DD MMM YYYY, HH:MM)
    const now = new Date();
    const timeStr = now.toLocaleDateString('en-GB', {
      day: '2-digit',
      month: 'short',
      year: 'numeric'
    }) + ', ' + now.toLocaleTimeString('en-US', {
      hour: '2-digit',
      minute: '2-digit',
      hour12: false
    });

    const userName = comment.user?.name || 'Unknown User';

    // Get user image - prioritize user.image, fall back to generated avatar
    let userImage = '';
    if (comment.user?.image) {
      userImage = `<img src="${comment.user.image}" alt="${userName}" class="comment-avatar">`;
    } else {
      // Generate colored avatar with initials
      const initials = userName.split(' ').map(n => n.charAt(0).toUpperCase()).join('').substring(0, 2);
      userImage = `<div class="comment-avatar-placeholder">${initials}</div>`;
    }

    // Create original message preview for WhatsApp-style reply
    let originalMessageHTML = '';
    if (comment.original_message) {
      // Parse original_message if it's a string
      let originalMsg = comment.original_message;
      if (typeof originalMsg === 'string') {
        try {
          originalMsg = JSON.parse(originalMsg);
        } catch (e) {
          console.error('Error parsing original_message:', e);
          originalMsg = null;
        }
      }
      
      if (originalMsg && originalMsg.content) {
        const truncatedContent = originalMsg.content.length > 80 ?
          originalMsg.content.substring(0, 80) + '...' :
          originalMsg.content;

        originalMessageHTML = `
          <div class="original-message-preview">
            <div class="original-message-header">
              <i class="fas fa-reply me-1"></i>
              <small class="original-message-author">Replying to <strong>${originalMsg.author}</strong></small>
            </div>
            <div class="original-message-text">${truncatedContent}</div>
          </div>
        `;
      }
    }

    // Check if current user is the comment owner (newly added comment is always owned by current user)
    const currentUserId = {{ auth()->user()->id ?? 'null' }};
    const canEditDelete = true; // New comment is always owned by current user

    commentElement.innerHTML = `
      <div class="d-flex align-items-start">
        ${userImage}
        <div class="flex-grow-1 ms-3">
          <div class="comment-author-info">
            <h6 class="comment-author-name">${userName}</h6>
            <span class="comment-timestamp">${timeStr}</span>
          </div>
          <div class="comment-bubble">
            ${originalMessageHTML}
            <p class="comment-content">${linkifyText(comment.content)}</p>
          </div>
          <div class="comment-actions">
            <button class="comment-action-btn reply-btn">
              <i class="fas fa-reply"></i> Reply
            </button>
            ${canEditDelete ? `
              <button class="comment-action-btn edit-comment-btn" data-comment-id="${comment.id}">
                <i class="fas fa-edit"></i> Edit
              </button>
              <button class="comment-action-btn delete-comment-btn" data-comment-id="${comment.id}">
                <i class="fas fa-trash"></i> Delete
              </button>
            ` : ''}
          </div>
        </div>
      </div>
    `;

    // Insert at the top of comments feed
    commentsFeed.insertBefore(commentElement, commentsFeed.firstChild);

    // Scroll to new comment
    commentElement.scrollIntoView({
      behavior: 'smooth',
      block: 'nearest'
    });
  }

  // Add smooth scroll animation to comments feed
  function initializeScrollAnimations() {
    const commentsFeed = document.querySelector('.comments-feed');
    if (commentsFeed) {
      commentsFeed.style.scrollBehavior = 'smooth';
    }
  }

  // Add hover effects to interactive elements
  function initializeHoverEffects() {
    const commentItems = document.querySelectorAll('.comment-item, .activity-item');
    commentItems.forEach(item => {
      item.addEventListener('mouseenter', function() {
        this.style.transform = 'translateY(-2px)';
      });

      item.addEventListener('mouseleave', function() {
        this.style.transform = 'translateY(0)';
      });
    });
  }

  // Make filter function globally accessible
  window.filterComments = filterComments;

  // Initialize mention system
  function initializeMentionSystem() {
    const commentInput = document.getElementById('comment-input');
    const mentionDropdown = document.getElementById('mention-dropdown');
    const mentionList = document.getElementById('mention-list');

    if (!commentInput || !mentionDropdown || !mentionList) {
      console.error('Mention system elements not found');
      return;
    }

    let currentMentionQuery = '';
    let mentionStartPos = 0;
    let selectedIndex = -1;
    let availableUsers = [];

    // Handle input for mention detection
    commentInput.addEventListener('input', function(e) {
      const text = this.value;
      const cursorPos = this.selectionStart;

      // Find @ symbol before cursor
      let mentionStart = text.lastIndexOf('@', cursorPos - 1);

      if (mentionStart !== -1 && (mentionStart === 0 || /\s/.test(text[mentionStart - 1]))) {
        const mentionText = text.substring(mentionStart + 1, cursorPos);

        // Check if we're still in mention mode (no space after @)
        if (!mentionText.includes(' ') && !mentionText.includes('\n')) {
          currentMentionQuery = mentionText;
          mentionStartPos = mentionStart;
          fetchAndShowMentionSuggestions(mentionText);
        } else {
          hideMentionDropdown();
        }
      } else {
        console.log('❌ No valid @ mention found');
        if (mentionStart !== -1) {
          console.log('   Reason: Character before @ is not whitespace');
        }
        hideMentionDropdown();
      }
    });

    // Also trigger on keyup for immediate @ detection
    commentInput.addEventListener('keyup', function(e) {
      console.log('Keyup event:', e.key);
      if (e.key === '@') {
        const text = this.value;
        const cursorPos = this.selectionStart;
        let mentionStart = text.lastIndexOf('@', cursorPos - 1);

        if (mentionStart !== -1) {
          currentMentionQuery = '';
          mentionStartPos = mentionStart;
          console.log('@ detected directly, showing all users');
          fetchAndShowMentionSuggestions('');
        }
      }
    });

    // Handle keyboard navigation
    commentInput.addEventListener('keydown', function(e) {
      if (!mentionDropdown.classList.contains('d-none')) {
        if (e.key === 'ArrowDown') {
          e.preventDefault();
          selectedIndex = Math.min(selectedIndex + 1, availableUsers.length - 1);
          updateSelection();
        } else if (e.key === 'ArrowUp') {
          e.preventDefault();
          selectedIndex = Math.max(selectedIndex - 1, -1);
          updateSelection();
        } else if (e.key === 'Enter' && selectedIndex >= 0) {
          e.preventDefault();
          selectUser(availableUsers[selectedIndex]);
        } else if (e.key === 'Escape') {
          hideMentionDropdown();
        }
      }
    });

    function fetchAndShowMentionSuggestions(query) {
      const currentCardId = getCurrentCardId();
      const currentBoardId = getCurrentBoardId();

      // Build URL with proper parameters
      const url = new URL("{{ url($url_menu) . '/members' }}", window.location.origin);
      if (query) url.searchParams.append('query', query);
      if (currentBoardId) url.searchParams.append('board_id', currentBoardId);

      fetch(url)
        .then(response => {
          if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
          }
          return response.json();
        })
        .then(data => {
          availableUsers = data.users || data || [];

          if (availableUsers.length > 0) {
            showMentionDropdown(availableUsers);
          } else {
            showNoUsersMessage();
          }
        })
        .catch(error => {
          console.error('Error fetching mention suggestions:', error);
          hideMentionDropdown();
        });
    }

    function showMentionDropdown(users) {

      mentionList.innerHTML = '';
      selectedIndex = -1;

      users.forEach((user, index) => {
        const userItem = document.createElement('div');
        userItem.className = 'mention-item';

        // Create user image with fallback
        const userName = user.name || `${user.firstname || ''} ${user.lastname || ''}`.trim();
        const userImage = user.image || user.avatar || '/img/default-avatar.png';
        const username = user.username || user.email?.split('@')[0] || 'user';

        userItem.innerHTML = `
          <div class="d-flex align-items-center p-2">
            <img src="${userImage}" class="mention-avatar me-2" alt="${userName}" onerror="this.src='/img/default-avatar.png'">
            <div class="mention-info flex-grow-1">
              <div class="mention-name">${userName}</div>
              <div class="mention-username">@${username}</div>
            </div>
          </div>
        `;

        userItem.addEventListener('click', () => selectUser(user));
        userItem.addEventListener('mouseenter', () => {
          selectedIndex = index;
          updateSelection();
        });

        mentionList.appendChild(userItem);
      });

      // Better positioning logic
      positionMentionDropdown();

      mentionDropdown.classList.remove('d-none');
    }

    function positionMentionDropdown() {
      // Dropdown is already positioned with CSS (top: 100%, left: 0, right: 0)
      // Just ensure it has the right width to match the input
      const inputGroup = commentInput.parentElement;
      mentionDropdown.style.width = inputGroup.offsetWidth + 'px';
    }

    function showNoUsersMessage() {
      mentionList.innerHTML = `
        <div class="mention-item">
          <div class="d-flex align-items-center justify-content-center p-3 text-muted">
            <i class="fas fa-users me-2"></i>
            <span>No users found</span>
          </div>
        </div>
      `;

      // Use same positioning function
      positionMentionDropdown();

      mentionDropdown.classList.remove('d-none');
    }

    function updateSelection() {
      const items = mentionList.querySelectorAll('.mention-item');
      items.forEach((item, index) => {
        if (index === selectedIndex) {
          item.classList.add('selected');
        } else {
          item.classList.remove('selected');
        }
      });
    }

    function selectUser(user) {
      const username = user.username || user.email?.split('@')[0] || 'user';
      const currentText = commentInput.value;
      const cursorPos = commentInput.selectionStart;

      // Find the end of current mention text
      let endPos = cursorPos;
      while (endPos < currentText.length && !/[\s\n]/.test(currentText[endPos])) {
        endPos++;
      }

      // Replace the @mention text
      const beforeMention = currentText.substring(0, mentionStartPos);
      const afterMention = currentText.substring(endPos);
      const newText = beforeMention + '@' + username + ' ' + afterMention;

      commentInput.value = newText;

      // Set cursor position after the mention
      const newCursorPos = mentionStartPos + username.length + 2;
      commentInput.setSelectionRange(newCursorPos, newCursorPos);
      commentInput.focus();

      // Trigger resize
      commentInput.style.height = 'auto';
      commentInput.style.height = Math.min(commentInput.scrollHeight, 120) + 'px';

      hideMentionDropdown();
      console.log('User selected:', username);
    }

    function hideMentionDropdown() {
      mentionDropdown.classList.add('d-none');
      selectedIndex = -1;
      availableUsers = [];
    }

    // Close dropdown when clicking outside
    document.addEventListener('click', function(e) {
      if (!commentInput.contains(e.target) && !mentionDropdown.contains(e.target)) {
        hideMentionDropdown();
      }
    });

    // Reposition dropdown on scroll or resize
    window.addEventListener('resize', function() {
      if (!mentionDropdown.classList.contains('d-none')) {
        positionMentionDropdown();
      }
    });

    const modalBody = commentInput.closest('.modal-body');
    if (modalBody) {
      modalBody.addEventListener('scroll', function() {
        if (!mentionDropdown.classList.contains('d-none')) {
          positionMentionDropdown();
        }
      });
    }

    // Helper functions
    function getCurrentCardId() {
      return currentCardData?.id || null;
    }

    function getCurrentBoardId() {
      return currentCardData?.board_id || null;
    }
  }


  // Function to refresh a single comment
  function refreshComment(commentId) {
    console.log('Refreshing comment:', commentId);

    const currentCardId = window.currentCardId || document.getElementById('cardTitle')?.getAttribute(
      'data-card-id');
    if (!currentCardId) return;

    // Get comment element
    const commentElement = document.querySelector(`.comment-item[data-comment-id="${commentId}"]`);
    if (!commentElement) return;

    // Fetch latest comment data
    fetch(`{{ url('/boards/card-data') }}/${currentCardId}`, {
      method: 'GET',
      headers: {
        'Content-Type': 'application/json',
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
      }

    }).then(response => response.json()).then(data => {
      if (data.success && data.data.comments) {
        const updatedComment = data.data.comments.find(c => c.id == commentId);

        if (updatedComment) {
          // Update reactions in the existing comment element
          updateCommentReactions(commentElement, updatedComment.reactions || []);
        }
      }

    }).catch(error => {
      console.error('Error refreshing comment:', error);
    });
  }

  // Function to update reactions display for a specific comment
  function updateCommentReactions(commentElement, reactions) {
    const commentBubble = commentElement.querySelector('.comment-bubble');
    if (!commentBubble) return;

    // Remove existing reactions container
    const existingReactions = commentBubble.querySelector('.comment-reactions');

    if (existingReactions) {
      existingReactions.remove();
    }

    // Add new reactions if any
    if (reactions && reactions.length > 0) {
      const reactionsContainer = document.createElement('div');
      reactionsContainer.className = 'comment-reactions';

      reactions.forEach(reaction => {
        const reactionItem = document.createElement('div');

        reactionItem.className = `reaction-item $ {
            reaction.user_reacted ? 'user-reacted' : ''
          }

          `;
        reactionItem.dataset.emoji = reaction.emoji;

        reactionItem.innerHTML = ` <span class="reaction-emoji">$ {
            reaction.emoji
          }

          </span> <span class="reaction-count">$ {
            reaction.count
          }

          </span> `;

        reactionsContainer.appendChild(reactionItem);
      });

      // Insert before comment actions
      const commentContent = commentBubble.querySelector('.comment-content');

      if (commentContent) {
        commentContent.appendChild(reactionsContainer);
      }
    }
  }

  // Initialize the complete comment system when modal opens
  document.addEventListener('DOMContentLoaded', function() {

    // Initialize all comment-related functionality
    if (typeof initializeCommentSystem === 'function') {
      initializeCommentSystem();
    }

    if (typeof initializeReplyAndReactionSystem === 'function') {
      initializeReplyAndReactionSystem();
    }

    if (typeof initializeMentionSystem === 'function') {
      initializeMentionSystem();
    }

    // Reset reply state on page load
    if (typeof hideGlobalReplyPreview === 'function') {
      hideGlobalReplyPreview();
    }
  });

  // Reset reply state before page unload (refresh/close)
  window.addEventListener('beforeunload', function() {
    if (typeof hideGlobalReplyPreview === 'function') {
      hideGlobalReplyPreview();
    }

    // Clear comment input
    const commentInput = document.getElementById('comment-input');
    if (commentInput) {
      commentInput.value = '';
      commentInput.placeholder = 'Write a comment...';
    }
  });

  // Function to convert URLs in text to clickable links
  function linkifyText(text) {
    if (!text) return text;
    
    // URL regex pattern - detects http://, https://, and www. URLs
    const urlPattern = /(https?:\/\/[^\s]+)|(www\.[^\s]+)/gi;
    
    return text.replace(urlPattern, function(url) {
      let href = url;
      
      // Add https:// to www. links
      if (url.startsWith('www.')) {
        href = 'https://' + url;
      }
      
      // Create clickable link with target="_blank" to open in new tab
      return `<a href="${href}" target="_blank" rel="noopener noreferrer" class="text-primary text-decoration-underline">${url}</a>`;
    });
  }

  // Function to linkify content in an element while preserving existing HTML
  function linkifyElement(element) {
    if (!element) return;
    
    // Get the HTML content
    let content = element.innerHTML;
    
    // Skip if already has links or is being edited
    if (content.includes('<a href=') || element.querySelector('a')) {
      return;
    }
    
    // Apply linkify to text content
    element.innerHTML = linkifyText(content);
  }

  // Handle edit comment
  function handleEditCommentClick(editBtn) {
    const commentItem = editBtn.closest('.comment-item');
    const commentId = editBtn.dataset.commentId;
    const commentBubble = commentItem.querySelector('.comment-bubble');
    const commentContent = commentItem.querySelector('.comment-content');
    
    if (!commentContent) return;

    // Check if edit form already exists
    if (commentItem.querySelector('.comment-edit-form')) {
      return; // Already in edit mode
    }

    const currentContent = commentContent.textContent.trim();

    // Create edit form
    const editForm = document.createElement('div');
    editForm.className = 'comment-edit-form mt-2';
    editForm.innerHTML = `
      <textarea class="form-control mb-2" rows="3" id="edit-comment-${commentId}">${currentContent}</textarea>
      <div class="d-flex gap-2 justify-content-end">
        <button class="btn btn-sm btn-secondary cancel-comment-edit-btn">
          <i class="fas fa-times me-1"></i>Cancel
        </button>
        <button class="btn btn-sm btn-primary save-comment-edit-btn" data-comment-id="${commentId}">
          <i class="fas fa-paper-plane"></i>
        </button>
      </div>
    `;

    // Hide original content and show edit form
    commentContent.style.display = 'none';
    commentItem.querySelector('.comment-actions').style.display = 'none';
    commentBubble.appendChild(editForm);

    // Focus on textarea
    const textarea = editForm.querySelector('textarea');
    textarea.focus();
    textarea.setSelectionRange(textarea.value.length, textarea.value.length);

    // Handle save button
    editForm.querySelector('.save-comment-edit-btn').addEventListener('click', function() {
      const newContent = textarea.value.trim();
      if (!newContent) {
        alert('Comment cannot be empty');
        return;
      }

      // Show loading
      this.disabled = true;
      this.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';

      // Send update request
      fetch(`{{ url('/boards/comments') }}/${commentId}`, {
        method: 'PUT',
        headers: {
          'Content-Type': 'application/json',
          'X-CSRF-TOKEN': '{{ csrf_token() }}',
          'X-Requested-With': 'XMLHttpRequest'
        },
        body: JSON.stringify({
          content: newContent
        })
      })
      .then(response => response.json())
      .then(data => {
        if (data.success) {
          // Update comment content with linkified URLs
          commentContent.innerHTML = linkifyText(data.comment.content);
          commentContent.style.display = 'block';
          commentItem.querySelector('.comment-actions').style.display = 'flex';
          editForm.remove();
          
          // Show success message
          showGlobalAlert('Comment updated successfully', 'success');
        } else {
          alert(data.message || 'Failed to update comment');
          this.disabled = false;
          this.innerHTML = '<i class="fas fa-paper-plane"></i>';
        }
      })
      .catch(error => {
        console.error('Error:', error);
        alert('An error occurred while updating comment');
        this.disabled = false;
        this.innerHTML = '<i class="fas fa-paper-plane"></i>';
      });
    });

    // Handle cancel button
    editForm.querySelector('.cancel-comment-edit-btn').addEventListener('click', function() {
      commentContent.style.display = 'block';
      commentItem.querySelector('.comment-actions').style.display = 'flex';
      editForm.remove();
    });
  }

  // Handle delete comment
  function handleDeleteCommentClick(deleteBtn) {
    const commentItem = deleteBtn.closest('.comment-item');
    const commentId = deleteBtn.dataset.commentId;

    // Show confirmation dialog with SweetAlert2
    Swal.fire({
      title: 'Delete Comment?',
      text: 'This comment and all replies will be deleted. This action cannot be undone.',
      icon: 'warning',
      showCancelButton: true,
      confirmButtonColor: '#dc3545',
      cancelButtonColor: '#6c757d',
      confirmButtonText: '<i class="fas fa-trash me-1"></i> Yes, Delete',
      cancelButtonText: '<i class="fas fa-times me-1"></i> Cancel',
      reverseButtons: true,
      focusCancel: true
    }).then((result) => {
      if (result.isConfirmed) {
        // User confirmed, proceed with deletion
        deleteBtn.disabled = true;
        deleteBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';

        // Send delete request
        fetch(`{{ url('/boards/comments') }}/${commentId}`, {
      method: 'DELETE',
      headers: {
        'Content-Type': 'application/json',
        'X-CSRF-TOKEN': '{{ csrf_token() }}',
        'X-Requested-With': 'XMLHttpRequest'
      }
    })
    .then(response => response.json())
    .then(data => {
      if (data.success) {
        // Remove comment with animation
        commentItem.style.transition = 'opacity 0.3s, transform 0.3s';
        commentItem.style.opacity = '0';
        commentItem.style.transform = 'translateX(-20px)';
        
        setTimeout(() => {
          commentItem.remove();
          
          // Update comments count if available
          if (data.comments_count !== undefined) {
            updateCardInBoard(window.currentCardId, 'comments_count', data.comments_count);
          }
        }, 300);
        
        // Show success message
        showGlobalAlert('Comment deleted successfully', 'success');
      } else {
        alert(data.message || 'Failed to delete comment');
        deleteBtn.disabled = false;
        deleteBtn.innerHTML = '<i class="fas fa-trash"></i> Delete';
      }
    })
    .catch(error => {
      console.error('Error:', error);
      alert('An error occurred while deleting comment');
      deleteBtn.disabled = false;
      deleteBtn.innerHTML = '<i class="fas fa-trash"></i> Delete';
    });
      }
    });
  }

  // Handle edit reply
  function handleEditReplyClick(editBtn) {
    const replyItem = editBtn.closest('.reply-item');
    const replyId = editBtn.dataset.replyId;
    const replyBubble = replyItem.querySelector('.reply-bubble');
    const replyContent = replyItem.querySelector('.reply-content');
    
    if (!replyContent) return;

    // Check if edit form already exists
    if (replyItem.querySelector('.reply-edit-form')) {
      return; // Already in edit mode
    }

    const currentContent = replyContent.textContent.trim();

    // Create edit form
    const editForm = document.createElement('div');
    editForm.className = 'reply-edit-form mt-2';
    editForm.innerHTML = `
      <textarea class="form-control mb-2" rows="2" id="edit-reply-${replyId}">${currentContent}</textarea>
      <div class="d-flex gap-2 justify-content-end">
        <button class="btn btn-sm btn-secondary cancel-reply-edit-btn">
          <i class="fas fa-times me-1"></i>Cancel
        </button>
        <button class="btn btn-sm btn-primary save-reply-edit-btn" data-reply-id="${replyId}">
          <i class="fas fa-paper-plane"></i>
        </button>
      </div>
    `;

    // Hide original content and show edit form
    replyContent.style.display = 'none';
    replyItem.querySelector('.reply-actions').style.display = 'none';
    replyBubble.appendChild(editForm);

    // Focus on textarea
    const textarea = editForm.querySelector('textarea');
    textarea.focus();
    textarea.setSelectionRange(textarea.value.length, textarea.value.length);

    // Handle save button
    editForm.querySelector('.save-reply-edit-btn').addEventListener('click', function() {
      const newContent = textarea.value.trim();
      if (!newContent) {
        alert('Reply cannot be empty');
        return;
      }

      // Show loading
      this.disabled = true;
      this.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';

      // Send update request
      fetch(`{{ url('/boards/comments/replies') }}/${replyId}`, {
        method: 'PUT',
        headers: {
          'Content-Type': 'application/json',
          'X-CSRF-TOKEN': '{{ csrf_token() }}',
          'X-Requested-With': 'XMLHttpRequest'
        },
        body: JSON.stringify({
          content: newContent
        })
      })
      .then(response => response.json())
      .then(data => {
        if (data.success) {
          // Update reply content
          replyContent.textContent = data.reply.content;
          replyContent.style.display = 'block';
          replyItem.querySelector('.reply-actions').style.display = 'flex';
          editForm.remove();
          
          // Show success message
          showGlobalAlert('Reply updated successfully', 'success');
        } else {
          alert(data.message || 'Failed to update reply');
          this.disabled = false;
          this.innerHTML = '<i class="fas fa-paper-plane"></i>';
        }
      })
      .catch(error => {
        console.error('Error:', error);
        alert('An error occurred while updating reply');
        this.disabled = false;
        this.innerHTML = '<i class="fas fa-paper-plane"></i>';
      });
    });

    // Handle cancel button
    editForm.querySelector('.cancel-reply-edit-btn').addEventListener('click', function() {
      replyContent.style.display = 'block';
      replyItem.querySelector('.reply-actions').style.display = 'flex';
      editForm.remove();
    });
  }

  // Handle delete reply
  function handleDeleteReplyClick(deleteBtn) {
    const replyItem = deleteBtn.closest('.reply-item');
    const replyId = deleteBtn.dataset.replyId;

    // Show confirmation dialog with SweetAlert2
    Swal.fire({
      title: 'Delete Reply?',
      text: 'This reply will be permanently deleted.',
      icon: 'warning',
      showCancelButton: true,
      confirmButtonColor: '#dc3545',
      cancelButtonColor: '#6c757d',
      confirmButtonText: '<i class="fas fa-trash me-1"></i> Yes, Delete',
      cancelButtonText: '<i class="fas fa-times me-1"></i> Cancel',
      reverseButtons: true,
      focusCancel: true
    }).then((result) => {
      if (result.isConfirmed) {
        // User confirmed, proceed with deletion
        deleteBtn.disabled = true;
        deleteBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';

        // Send delete request
        fetch(`{{ url('/boards/comments/replies') }}/${replyId}`, {
      method: 'DELETE',
      headers: {
        'Content-Type': 'application/json',
        'X-CSRF-TOKEN': '{{ csrf_token() }}',
        'X-Requested-With': 'XMLHttpRequest'
      }
    })
    .then(response => response.json())
    .then(data => {
      if (data.success) {
        // Remove reply with animation
        replyItem.style.transition = 'opacity 0.3s, transform 0.3s';
        replyItem.style.opacity = '0';
        replyItem.style.transform = 'translateX(-20px)';
        
        setTimeout(() => {
          replyItem.remove();
        }, 300);
        
        // Show success message
        showGlobalAlert('Reply deleted successfully', 'success');
      } else {
        alert(data.message || 'Failed to delete reply');
        deleteBtn.disabled = false;
        deleteBtn.innerHTML = '<i class="fas fa-trash"></i> Delete';
      }
    })
    .catch(error => {
      console.error('Error:', error);
      alert('An error occurred while deleting reply');
      deleteBtn.disabled = false;
      deleteBtn.innerHTML = '<i class="fas fa-trash"></i> Delete';
    });
      }
    });
  }

  // Global alert function
  function showGlobalAlert(message, type = 'success') {
    const alertDiv = document.createElement('div');
    alertDiv.className = `alert alert-${type} alert-dismissible fade show position-fixed`;
    alertDiv.style.cssText = 'top: 20px; right: 20px; z-index: 9999; min-width: 300px; box-shadow: 0 4px 6px rgba(0,0,0,0.1);';
    alertDiv.innerHTML = `
      ${message}
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    `;
    
    document.body.appendChild(alertDiv);
    
    // Auto remove after 3 seconds
    setTimeout(() => {
      alertDiv.classList.remove('show');
      setTimeout(() => alertDiv.remove(), 150);
    }, 3000);
  }

  document.addEventListener("DOMContentLoaded", () => {
    initializeViewMemberSelection();
    initializeViewCardDescription();
    initializeViewAttachment();
    initializeCardAutoSave();
    initializeCommentSystem();
    initializeReplyAndReactionSystem(); // Add reply and reaction system
    initializeScrollAnimations();
    initializeHoverEffects();
    initializeMentionSystem();
    initializeViewCustomField();
    initializeCommentInputBehavior(); // Initialize comment input behavior
  });

  // Initialize comment input auto-expand and button visibility
  function initializeCommentInputBehavior() {
    const commentInput = document.getElementById('comment-input');
    const actionButtons = document.getElementById('comment-action-buttons');
    const cancelBtn = document.getElementById('cancelCommentBtn');

    if (!commentInput || !actionButtons || !cancelBtn) return;

    // Auto-expand textarea based on content
    function autoExpandTextarea() {
      commentInput.style.height = 'auto';
      commentInput.style.height = Math.min(commentInput.scrollHeight, 150) + 'px';
    }

    // Show buttons when textarea is focused or has content
    commentInput.addEventListener('focus', function() {
      actionButtons.classList.remove('d-none');
    });

    // Auto-expand on input
    commentInput.addEventListener('input', function() {
      autoExpandTextarea();
    });

    // Cancel button - hide buttons and reset textarea
    cancelBtn.addEventListener('click', function() {
      commentInput.value = '';
      commentInput.style.height = 'auto';
      actionButtons.classList.add('d-none');

      // Also hide reply preview if active
      if (typeof hideGlobalReplyPreview === 'function') {
        hideGlobalReplyPreview();
      }
    });

    // Also hide buttons when clicking outside (optional - comment out if not needed)
    document.addEventListener('click', function(e) {
      // Don't hide if clicking on reply buttons
      if (e.target.closest('.reply-btn') || e.target.closest('.reply-to-reply-btn')) {
        return;
      }

      const wrapper = document.querySelector('.comment-input-wrapper');
      if (wrapper && !wrapper.contains(e.target) && !commentInput.value.trim()) {
        actionButtons.classList.add('d-none');
        commentInput.style.height = 'auto';
      }
    });
  }

</script>
