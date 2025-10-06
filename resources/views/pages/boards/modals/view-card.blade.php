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
              <textarea class="view-card-title-input mb-2" rows="2" id="cardTitle">Card Title</textarea>
            </div>
            <div class="mb-4">
              <div class="row">
                <div class="col-md-4">
                  <label class="fw-bold mb-2">Created At</label>
                  <div class="input-group">
                    <input type="date" class="form-control view-card-form-input"
                           id="cardCreatedAt" disabled>
                  </div>
                </div>
                <div class="col-md-4">
                  <label class="fw-bold mb-2">Due Date</label>
                  <div class="input-group">
                    <input type="date" class="form-control view-card-form-input"
                           id="cardDueDate">
                  </div>
                </div>
                <div class="col-md-4">
                  <label class="fw-bold mb-2">Set Reminder</label>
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
              <div id="cardDescriptionDisplay" class="form-control view-card-form-input"
                   style="min-height:80px; cursor:pointer; background:#fff;"></div>
              <textarea id="cardDescriptionEditor" class="d-none"></textarea>
            </div>
            <div class="mb-4">
              <div class="d-flex justify-content-between align-items-center">
                <label class="fw-bold mb-0">Custom Fields</label>
                <div class="custom-field-dropdown">
                  <button type="button" class="btn btn-outline-primary btn-sm dropdown-toggle"
                          id="viewCustomFieldDropdownBtn" data-bs-toggle="dropdown"
                          aria-expanded="false">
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
                        <h6 class="dropdown-label text-dark mb-2">Field Name</h6>
                        <input type="text" class="form-control" id="viewCustomFieldName"
                               placeholder="Add a field name..">
                      </div>
                      <div class="mb-3">
                        <h6 class="dropdown-label text-dark mb-2">Field Type</h6>
                        <select class="form-select" id="viewCustomFieldType">
                          <option value="">Select type..</option>
                          <option value="text">Text</option>
                          <option value="number">Number</option>
                          <option value="date">Date</option>
                        </select>
                      </div>
                      <div class="d-flex justify-content-end gap-2 mt-3">
                        <button type="button" class="btn btn-primary btn-sm" id="viewCreateCustomField">Create</button>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <div id="viewCustomFieldsContainer"></div>

              {{-- Edit Custom Field Dropdown --}}
              <div id="viewEditCustomFieldDropdown" class="dropdown-menu py-0" style="width: 350px; display: none;">
                <div class="dropdown-header text-center">
                  <h5 class="dropdown-title fw-bold mt-2">Edit Custom Field</h5>
                </div>
                <div class="dropdown-content pb-0 p-3">
                  <div class="mb-3">
                    <h6 class="dropdown-label text-dark mb-2">Field Name</h6>
                    <input type="text" class="form-control" id="viewEditCustomFieldName" placeholder="Enter field name">
                  </div>
                  <div class="mb-3">
                    <h6 class="dropdown-label text-dark mb-2">Field Type</h6>
                    <select class="form-select" id="viewEditCustomFieldType">
                      <option value="">Select type..</option>
                      <option value="text">Text</option>
                      <option value="number">Number</option>
                      <option value="date">Date</option>
                    </select>
                  </div>
                  <div class="d-flex justify-content-end gap-2 mt-3">
                    <button type="button" class="btn btn-secondary btn-sm" id="viewCancelEditCustomFieldBtn">Cancel</button>
                    <button type="button" class="btn btn-primary btn-sm" id="viewSaveEditCustomFieldBtn">Save</button>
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
                        <h6 class="dropdown-label text-dark mb-2">Attach a file from your
                          computer</h6>
                        <input type="file" class="form-control d-none"
                               id="viewCustomCardAttachmentInput">
                        <button type="button"
                                class="btn btn-outline-primary btn-sm w-100 mb-0"
                                id="viewCustomChooseFileBtn">Choose a file</button>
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
                        <button type="button" class="btn btn-primary btn-sm">Insert</button>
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
                            id="viewSaveEditLinkBtn">Save</button>
                    <button type="button" class="btn btn-secondary btn-sm ms-2"
                            id="viewCancelEditLinkBtn">Cancel</button>
                  </div>
                </div>
              </div>
            </div>
            <div class="mb-4">
              <div class="d-flex justify-content-between align-items-center">
                <label class="fw-bold mb-0">Team Members</label>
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
                        <div id="viewCardAvailableUsers">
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
              {{-- Comments Section --}}
              <div class="mb-4 flex-grow-1">
                <div class="comments-activities-section">
                  {{-- Header Section --}}
                  <div class="section-header">
                    <h6>
                      <i class="bi bi-chat-left-text"></i>
                      Comments and Activities
                    </h6>
                    <div class="filter-controls">
                      <div class="dropdown">
                        <button class="btn dropdown-toggle" type="button"
                                id="filterDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                          <i class="fas fa-filter"></i>
                          <span id="filterText">All</span>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end"
                            aria-labelledby="filterDropdown">
                          <li><a class="dropdown-item" href="#"
                               onclick="filterComments('all')">
                              <i class="fas fa-list"></i>All
                            </a></li>
                          <li><a class="dropdown-item" href="#"
                               onclick="filterComments('comments')">
                              <i class="fas fa-comment"></i>Comments
                            </a></li>
                          <li><a class="dropdown-item" href="#"
                               onclick="filterComments('activities')">
                              <i class="fas fa-clock"></i>Activities
                            </a></li>
                        </ul>
                      </div>
                    </div>
                  </div>

                  {{-- Comment Input Section --}}
                  <div class="comment-input-section">
                    {{-- Reply Indicator --}}
                    <div id="reply-indicator" class="reply-indicator d-none">
                      <div class="reply-indicator-content">
                        <i class="fas fa-reply"></i>
                        <span id="reply-indicator-text">Replying to...</span>
                        <button type="button" class="reply-indicator-close" onclick="clearReplyMode()">
                          <i class="fas fa-times"></i>
                        </button>
                      </div>
                    </div>

                    <div class="position-relative" style="z-index: 1;">
                      <div class="input-group">
                        <textarea id="comment-input" class="form-control" placeholder="Write a comment..." rows="2"></textarea>
                        <div id="addCommentBtn" class="send-btn">
                          <i class="fas fa-paper-plane"></i>
                        </div>
                      </div>
                      {{-- Mention Dropdown - positioned absolutely within this container --}}
                      <div id="mention-dropdown" class="mention-dropdown d-none"
                           style="position: absolute; top: 100%; left: 0; right: 0; z-index: 1060;">
                        <div class="mention-header">
                          <small class="text-muted">Mention someone</small>
                        </div>
                        <div id="mention-list" class="mention-list">
                          {{-- Dynamic mention suggestions will be populated here --}}
                        </div>
                      </div>
                    </div>

                                    {{-- Comments and Activities Feed --}}
                                    <div class="comments-feed">
                                        {{-- Dynamic content will be populated here by JavaScript --}}
                                        <div class="text-center text-muted py-3" id="commentsLoadingPlaceholder">
                                            <p class="mb-0">Loading comments...</p>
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
      .comments-activities-section {
        border-radius: 12px;
        border: 1px solid #e3f2fd;
        background: linear-gradient(135deg, #ffffff 0%, #f8fdff 100%);
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04);
        overflow: hidden;
        height: 100%;
        display: flex;
        flex-direction: column;
        min-height: 600px;
      }

      .comments-activities-section .section-header {
        background: linear-gradient(135deg, #f8f9fa 0%, #ffffff 100%);
        border-bottom: 1px solid #e9ecef;
        padding: 16px 20px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        min-height: 60px;
      }

      .comments-activities-section .section-header h6 {
        margin: 0;
        font-size: 16px;
        font-weight: 600;
        color: #2c3e50;
        display: flex;
        align-items: center;
      }

      .comments-activities-section .section-header h6 i {
        margin-right: 8px;
        font-size: 18px;
        color: #20c997 !important;
      }

      .comments-activities-section .section-header .filter-controls {
        display: flex;
        align-items: center;
        gap: 8px;
      }

      .comments-activities-section .section-header .dropdown-toggle {
        border: 1px solid #20c997;
        background: transparent;
        color: #20c997;
        font-size: 13px;
        font-weight: 500;
        padding: 6px 12px;
        border-radius: 6px;
        transition: all 0.2s ease;
        display: flex;
        align-items: center;
        gap: 4px;
      }

      .comments-activities-section .section-header .dropdown-toggle:hover,
      .comments-activities-section .section-header .dropdown-toggle:focus {
        background: #20c997;
        color: white;
        border-color: #20c997;
        box-shadow: 0 2px 6px rgba(32, 201, 151, 0.2);
      }

      .comments-activities-section .section-header .dropdown-toggle i {
        font-size: 12px;
      }

      .comments-activities-section .section-header .dropdown-menu {
        border: 1px solid #e9ecef;
        border-radius: 8px;
        padding: 4px 0;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        min-width: 140px;
      }

      .comments-activities-section .section-header .dropdown-item {
        padding: 8px 16px;
        font-size: 13px;
        color: #495057;
        transition: all 0.2s ease;
        display: flex;
        align-items: center;
        gap: 8px;
      }

      .comments-activities-section .section-header .dropdown-item:hover {
        background: #f8f9fa;
        color: #20c997;
      }

      .comments-activities-section .section-header .dropdown-item i {
        font-size: 12px;
        width: 16px;
        text-align: center;
      }

      /* Comment Input Section */
      .comments-activities-section .comment-input-section {
        padding: 16px 20px;
        background: #fff;
        border-bottom: 1px solid #e9ecef;
      }

      .comments-activities-section .comment-input-section .input-group {
        border-radius: 25px;
        overflow: hidden;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
        border: 1px solid #e9ecef;
      }

      .comments-activities-section .comment-input-section textarea {
        border: none !important;
        border-radius: 25px 0 0 25px !important;
        padding: 12px 16px !important;
        font-size: 14px;
        resize: none;
        background: #fff;
        transition: all 0.2s ease;
      }

      .comments-activities-section .comment-input-section textarea:focus {
        box-shadow: none !important;
        border-color: transparent !important;
        outline: none;
      }

      .comments-activities-section .comment-input-section .send-btn {
        background: linear-gradient(135deg, #20c997, #17a085) !important;
        border: none !important;
        color: white !important;
        border-radius: 0 25px 25px 0 !important;
        min-width: 50px;
        cursor: pointer;
        transition: all 0.2s ease;
        display: flex;
        align-items: center;
        justify-content: center;
      }

      .comments-activities-section .comment-input-section .send-btn:hover {
        background: linear-gradient(135deg, #17a085, #138969) !important;
        transform: translateY(-1px);
      }

      /* Mention Styling in Input */
      .comments-activities-section .comment-input-section textarea.has-mention {
        background: linear-gradient(135deg, #f8fffe 0%, #f0f9ff 100%);
        border-color: #20c997;
      }

      /* Style for mention text in input */
      .comments-activities-section .comment-input-section textarea {
        font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
      }

      /* Reply Highlight Animation */
      .comments-activities-section .comment-input-section textarea.reply-highlight {
        background: linear-gradient(135deg, #e8f5e8 0%, #f0f9ff 100%);
        border-color: #20c997;
        box-shadow: 0 0 0 3px rgba(32, 201, 151, 0.1);
      }

      /* Reply Indicator */
      .reply-indicator {
        background: linear-gradient(135deg, #f8f9fa, #e9ecef);
        border: 1px solid #dee2e6;
        border-radius: 8px;
        padding: 8px 12px;
        margin-bottom: 8px;
        font-size: 0.85rem;
        color: #495057;
      }

      .reply-indicator-content {
        display: flex;
        align-items: center;
        gap: 8px;
      }

      .reply-indicator-content i.fa-reply {
        color: #20c997;
        font-size: 0.8rem;
      }

      .reply-indicator-close {
        background: none;
        border: none;
        color: #6c757d;
        cursor: pointer;
        padding: 2px 6px;
        border-radius: 4px;
        transition: all 0.2s ease;
        margin-left: auto;
      }

      .reply-indicator-close:hover {
        background: rgba(0, 0, 0, 0.1);
        color: #495057;
      }

      /* Reply Indicator in Comments - WhatsApp Style */
      .reply-indicator-comment {
        background: rgba(32, 201, 151, 0.1);
        border-left: 4px solid #20c997;
        border-radius: 6px;
        padding: 8px 12px;
        margin: 4px 0 8px 0;
        font-size: 0.8rem;
        color: #495057;
        cursor: pointer;
        transition: all 0.2s ease;
        position: relative;
      }

      .reply-indicator-comment:hover {
        background: rgba(32, 201, 151, 0.15);
      }

      .reply-indicator-comment .reply-author {
        color: #20c997;
        font-weight: 600;
        font-size: 0.75rem;
        margin-bottom: 2px;
        display: block;
      }

      .reply-indicator-comment .reply-content {
        color: #6c757d;
        font-size: 0.75rem;
        line-height: 1.3;
        max-height: 40px;
        overflow: hidden;
        text-overflow: ellipsis;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
      }

      /* Highlight animation for referenced comment */
      .comment-item.highlighted {
        background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
        border-radius: 8px;
        transition: all 0.3s ease;
        animation: highlightPulse 1.5s ease-out;
      }

      @keyframes highlightPulse {
        0% {
          background: rgba(108, 117, 125, 0.3);
          transform: scale(1.01);
        }

        50% {
          background: rgba(108, 117, 125, 0.2);
        }

        100% {
          background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
          transform: scale(1);
        }
      }

      /* Comments Feed */
      .comments-activities-section .comments-feed {
        padding: 20px;
        flex: 1;
        overflow-y: auto;
        background: #fff;
        min-height: 0;
      }

      .view-card-comments-section {
        background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
        border-radius: 12px;
        box-shadow: inset 0 2px 4px rgba(0, 0, 0, 0.05);
        height: 100% !important;
        display: flex !important;
        flex-direction: column !important;
      }

      .view-card-comments-section .mb-4.flex-grow-1 {
        flex: 1 !important;
        display: flex !important;
        flex-direction: column !important;
        min-height: 0 !important;
      }

      /* Comments Feed Header */
      .comments-feed-header {
        border-bottom: 2px solid rgba(32, 201, 151, 0.1);
        padding-bottom: 16px;
        margin-bottom: 20px !important;
        align-items: flex-start;
      }

      .view-card-section-title {
        color: #495057;
        font-size: 1.1rem;
        line-height: 1.2;
        margin: 0;
      }

      /* Filter Dropdown Styling */
      .comments-feed-header .dropdown-toggle {
        font-size: 0.8rem;
        padding: 8px 14px;
        border-radius: 20px;
        font-weight: 500;
        transition: all 0.3s ease;
        border: 1px solid #20c997;
        color: #20c997;
        background: white;
        height: 36px;
        display: flex;
        align-items: center;
        min-width: 80px;
      }

      .comments-feed-header .dropdown-toggle:hover,
      .comments-feed-header .dropdown-toggle:focus {
        background: #20c997;
        color: white;
        border-color: #20c997;
        transform: translateY(-1px);
        box-shadow: 0 4px 8px rgba(32, 201, 151, 0.2);
      }

      .comments-feed-header .dropdown-toggle::after {
        margin-left: 8px;
      }

      .comments-feed-header .dropdown-menu {
        border: 1px solid #20c997;
        border-radius: 12px;
        box-shadow: 0 4px 12px rgba(32, 201, 151, 0.15);
        padding: 8px 0;
        min-width: 140px;
        animation: fadeInUp 0.3s ease-out;
      }

      .comments-feed-header .dropdown-item {
        padding: 8px 16px;
        font-size: 0.85rem;
        color: #20c997;
        transition: all 0.2s ease;
        border-radius: 0;
      }

      .comments-feed-header .dropdown-item:hover {
        background: #20c997;
        color: white;
        border-radius: 8px;
        margin: 0 4px;
      }

      .comments-feed-header .dropdown-item:active {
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

        @keyframes fadeInUp {
          from {
            opacity: 0;
            transform: translateY(20px);
          }

          to {
            opacity: 1;
            transform: translateY(0);
          }
        }

        .fade-in {
          animation: fadeIn 0.3s ease-out;
        }

        color: white;
      }

      .comments-feed-header .dropdown-item i {
        width: 16px;
        text-align: center;
      }

      .view-card-section-title {
        color: #495057;
        font-size: 1.1rem;
        position: relative;
        padding-bottom: 8px;
        margin-bottom: 16px;
      }

      .view-card-section-title::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 0;
        width: 40px;
        height: 3px;
        background: linear-gradient(90deg, #007bff, #17a2b8);
        border-radius: 2px;
      }

      /* Comment Input Styling - Enhanced */
      .view-card-comments-section .input-group {
        box-shadow: 0 4px 16px rgba(32, 201, 151, 0.12);
        border-radius: 30px;
        overflow: hidden;
        background: white;
        border: 2px solid transparent;
        transition: all 0.3s ease;
        position: relative;
      }

      .view-card-comments-section .input-group:hover {
        box-shadow: 0 6px 20px rgba(32, 201, 151, 0.18);
        border-color: rgba(32, 201, 151, 0.3);
        transform: translateY(-2px);
      }

      .view-card-comments-section .input-group:focus-within {
        box-shadow: 0 8px 24px rgba(32, 201, 151, 0.25);
        border-color: #20c997;
        transform: translateY(-3px);
      }

      .view-card-comments-section input {
        border: none;
        padding: 16px 20px;
        font-size: 0.95rem;
        background: transparent;
        transition: all 0.3s ease;
      }

      .view-card-comments-section input:focus {
        box-shadow: none;
        outline: none;
        background: rgba(32, 201, 151, 0.02);
      }

      .view-card-comments-section input::placeholder {
        color: #6c757d;
        transition: all 0.3s ease;
      }

      .view-card-comments-section input:focus::placeholder {
        color: #20c997;
        transform: translateX(5px);
      }

      .view-card-comments-section #addCommentBtn {
        border: none;
        background: linear-gradient(135deg, #20c997, #17a085);
        padding: 16px 20px;
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
      }

      .view-card-comments-section #addCommentBtn::before {
        content: '';
        position: absolute;
        top: 50%;
        left: 50%;
        width: 0;
        height: 0;
        background: rgba(255, 255, 255, 0.2);
        border-radius: 50%;
        transition: all 0.3s ease;
        transform: translate(-50%, -50%);
      }

      .view-card-comments-section #addCommentBtn:hover::before {
        width: 100px;
        height: 100px;
      }

      .view-card-comments-section #addCommentBtn:hover {
        background: linear-gradient(135deg, #17a085, #138d75);
        transform: translateY(-2px) scale(1.05);
        box-shadow: 0 6px 16px rgba(32, 201, 151, 0.4);
      }

      .view-card-comments-section #addCommentBtn:active {
        transform: translateY(0) scale(0.98);
      }

      .view-card-comments-section #addCommentBtn i {
        position: relative;
        z-index: 1;
        transition: all 0.3s ease;
      }

      /* Comments Feed Styling */
      .comments-feed {
        max-height: 60vh;
        overflow-y: auto;
        padding-right: 8px;
        scrollbar-width: thin;
        scrollbar-color: #cbd3da #f1f3f4;
        min-height: 200px;
      }

      .comments-feed::-webkit-scrollbar {
        width: 6px;
      }

      .comments-feed::-webkit-scrollbar-track {
        background: #f1f3f4;
        border-radius: 3px;
      }

      .comments-feed::-webkit-scrollbar-thumb {
        background: #cbd3da;
        border-radius: 3px;
      }

      .comments-feed::-webkit-scrollbar-thumb:hover {
        background: #adb5bd;
      }

      /* Activity Item Styling */
      .activity-item {
        padding: 12px 16px;
        margin-bottom: 16px;
        background: linear-gradient(135deg, #d1f2eb 0%, #a3e4d7 100%);
        border: none;
        border-left: 4px solid #20c997;
        border-radius: 12px;
        box-shadow: 0 2px 6px rgba(32, 201, 151, 0.1);
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
      }

      .activity-item::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 2px;
        background: linear-gradient(90deg, #20c997, #17a085);
      }

      .activity-item:hover {
        transform: translateX(4px);
        box-shadow: 0 4px 12px rgba(32, 201, 151, 0.2);
      }

      .activity-icon {
        background: linear-gradient(135deg, #20c997, #17a085) !important;
        color: white !important;
        box-shadow: 0 2px 6px rgba(32, 201, 151, 0.3);
        border: 2px solid white;
      }

      .activity-description {
        color: #0d5144;
        font-weight: 500;
      }

      .activity-description strong {
        color: #000000;
        font-weight: 700;
      }

      /* Comment Item Styling */
      .comment-item {
        padding: 14px 16px;
        margin-bottom: 16px;
        background: white;
        border-radius: 16px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06);
        transition: all 0.3s ease;
        border: 1px solid #e9ecef;
      }

      .comment-item:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 16px rgba(0, 0, 0, 0.1);
        border-color: #007bff;
      }

      .comment-bubble {
        background: #f0f2f5;
        border-radius: 16px;
        padding: 12px 16px;
        margin-top: 4px;
        position: relative;
        max-width: calc(100% - 50px);
        word-wrap: break-word;
      }

      .comment-content {
        margin: 0;
        color: #050505;
        line-height: 1.4;
        font-size: 0.95rem;
      }

      /* Comment author info styling */
      .comment-author-info {
        margin-bottom: 2px;
      }

      .comment-author-name {
        color: #050505;
        font-size: 0.85rem;
        font-weight: 600;
        margin: 0;
        text-decoration: none;
      }

      .comment-author-name:hover {
        text-decoration: underline;
      }

      .comment-timestamp {
        color: #65676b;
        font-size: 0.75rem;
        margin-left: 8px;
        font-weight: 400;
      }

      /* Avatar Styling */
      .comment-avatar {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        object-fit: cover;
        border: 1px solid #e4e6ea;
        background: #f0f2f5;
      }

    .comment-avatar-placeholder {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        background: linear-gradient(135deg, #1877f2, #166fe5);
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 600;
        font-size: 0.9rem;
        cursor: pointer;
        transition: all 0.3s ease;
        border: 1px solid #e4e6ea;
        text-transform: uppercase;
    }

    .comment-avatar-placeholder:hover {
        transform: scale(1.05);
        box-shadow: 0 2px 8px rgba(24, 119, 242, 0.3);
    }

      /* Timestamp Styling */
      .text-muted {
        font-size: 0.8rem;
        color: #6c757d !important;
      }

      /* Username Styling */
      .fw-bold {
        color: #495057;
        font-weight: 600;
      }

      /* Empty State Styling */
      .comments-feed .text-center {
        padding: 40px 20px;
        color: #6c757d;
        font-style: italic;
      }

      /* Animation Classes */
      @keyframes fadeInUp {
        from {
          opacity: 0;
          transform: translateY(20px);
        }

        to {
          opacity: 1;
          transform: translateY(0);
        }
      }

      @keyframes pulse {
        0% {
          box-shadow: 0 0 0 0 rgba(40, 167, 69, 0.4);
        }

        70% {
          box-shadow: 0 0 0 10px rgba(40, 167, 69, 0);
        }

        100% {
          box-shadow: 0 0 0 0 rgba(40, 167, 69, 0);
        }
      }

      .comment-item,
      .activity-item {
        animation: fadeInUp 0.4s ease-out;
        animation-fill-mode: both;
      }

      .comment-item:nth-child(1) {
        animation-delay: 0.1s;
      }

      .comment-item:nth-child(2) {
        animation-delay: 0.2s;
      }

      .comment-item:nth-child(3) {
        animation-delay: 0.3s;
      }

      .comment-item:nth-child(4) {
        animation-delay: 0.4s;
      }

      .comment-item:nth-child(5) {
        animation-delay: 0.5s;
      }

      .activity-item:nth-child(1) {
        animation-delay: 0.1s;
      }

      .activity-item:nth-child(2) {
        animation-delay: 0.2s;
      }

      .activity-item:nth-child(3) {
        animation-delay: 0.3s;
      }

      .activity-item:nth-child(4) {
        animation-delay: 0.4s;
      }

      .activity-item:nth-child(5) {
        animation-delay: 0.5s;
      }

      /* New Comment Highlight */
      .comment-item.new-comment {
        background: linear-gradient(135deg, #e8f5e8 0%, #f0f9ff 100%);
        border-color: #20c997;
        box-shadow: 0 6px 20px rgba(32, 201, 151, 0.2);
        animation: newCommentPulse 2s ease-out;
      }

      .comment-item.new-comment::before {
        background: linear-gradient(135deg, #20c997, #17a085);
        animation: newCommentGlow 2s ease-out;
      }

      @keyframes newCommentPulse {
        0% {
          background: linear-gradient(135deg, #20c997, #17a085);
          transform: scale(0.95);
        }

        50% {
          transform: scale(1.02);
        }

        100% {
          background: linear-gradient(135deg, #e8f5e8 0%, #f0f9ff 100%);
          transform: scale(1);
        }
      }

      @keyframes newCommentGlow {
        0% {
          width: 8px;
          box-shadow: 0 0 20px rgba(32, 201, 151, 0.8);
        }

        100% {
          width: 4px;
          box-shadow: none;
        }
      }

      /* Focus and Active States */
      .view-card-comments-section input:focus {
        background: #fff;
        box-shadow: 0 0 0 3px rgba(32, 201, 151, 0.1);
        border-color: #20c997;
      }

      .view-card-comments-section #addCommentBtn:active {
        transform: translateY(1px);
      }

      /* Loading Animation */
      .comments-feed .loading {
        text-align: center;
        padding: 20px;
      }

      .comments-feed .loading::after {
        content: '';
        display: inline-block;
        width: 20px;
        height: 20px;
        border: 2px solid #f3f3f3;
        border-top: 2px solid #20c997;
        border-radius: 50%;
        animation: spin 1s linear infinite;
      }

      @keyframes spin {
        0% {
          transform: rotate(0deg);
        }

        100% {
          transform: rotate(360deg);
        }
      }

      /* Responsive Design */
      @media (max-width: 768px) {
        .view-card-comments-section {
          padding: 12px;
        }

        .comments-feed {
          max-height: 50vh;
          min-height: 150px;
        }

        .comment-item {
          padding: 12px;
          border-radius: 12px;
        }

        .comment-bubble {
          padding: 10px 14px;
          border-radius: 14px;
          max-width: calc(100% - 45px);
        }

        .comment-bubble::before {
          left: 14px;
          width: 10px;
          height: 10px;
          top: -5px;
        }

        .comment-avatar,
        .comment-avatar-placeholder {
          width: 32px !important;
          height: 32px !important;
          font-size: 0.8rem !important;
        }

        .comment-author-name {
          font-size: 0.8rem;
        }

        .comment-timestamp {
          font-size: 0.7rem;
        }

        .comment-content {
          font-size: 0.85rem;
        }

        .view-card-comments-section input {
          padding: 12px 16px;
          font-size: 0.9rem;
        }

        .view-card-comments-section #addCommentBtn {
          padding: 12px 16px;
        }

        .comments-feed-header .dropdown-toggle {
          font-size: 0.75rem;
          padding: 6px 12px;
          height: 32px;
          min-width: 70px;
        }

        .comments-feed-header .dropdown-menu {
          font-size: 0.8rem;
        }

        .reply-thread {
          margin-left: 36px;
          padding-left: 10px;
        }

        .reply-avatar {
          width: 24px;
          height: 24px;
        }

        .reply-avatar.nested {
          width: 20px;
          height: 20px;
        }

        .reply-bubble {
          padding: 6px 10px;
          font-size: 0.85rem;
        }

        .reply-bubble.nested {
          padding: 5px 8px;
          font-size: 0.8rem;
        }

        .comment-actions {
          gap: 6px;
        }

        .comment-action-btn {
          padding: 4px 8px;
          font-size: 0.75rem;
        }

        .reaction-item {
          padding: 3px 6px;
          font-size: 0.75rem;
        }

        .emoji-picker {
          min-width: 160px;
          grid-template-columns: repeat(5, 1fr);
        }

        .emoji-option {
          width: 24px;
          height: 24px;
          font-size: 1rem;
        }
      }

      /* Dark mode support */
      @media (prefers-color-scheme: dark) {
        .comment-bubble {
          background: #3a3b3c;
          color: #e4e6ea;
        }

        .reply-bubble {
          background: #4e4f50;
          color: #e4e6ea;
        }

        .reply-bubble.nested {
          background: #5a5b5c;
        }

        .comment-author-name {
          color: #e4e6ea;
        }

        .comment-timestamp {
          color: #b0b3b8;
        }

        .comment-content {
          color: #e4e6ea;
        }

        .reply-input {
          background: #3a3b3c;
          color: #e4e6ea;
        }

        .reply-input:focus {
          background: #4e4f50;
        }

        .emoji-picker {
          background: #242526;
          border-color: #3a3b3c;
        }

        .emoji-option:hover {
          background: #3a3b3c;
        }

        min-width: 120px;
      }

      .comments-feed-header .dropdown-item {
        padding: 6px 12px;
        font-size: 0.75rem;
      }

      .comments-feed-header {
        flex-direction: column;
        align-items: flex-start !important;
        gap: 12px;
      }

      .view-card-section-title {
        font-size: 1rem;
      }
      }

      @media (min-width: 769px) {
        .comments-feed-header {
          align-items: center !important;
        }
      }

      /* Comment Item Styling - Enhanced */
      .comment-item {
        padding: 16px 20px;
        margin-bottom: 16px;
        background: linear-gradient(135deg, #ffffff 0%, #f8f9fa 100%);
        border: 1px solid #e3f2fd;
        border-radius: 16px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
      }

      .comment-item::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 4px;
        height: 100%;
        background: linear-gradient(135deg, #20c997, #17a085);
        border-radius: 0 2px 2px 0;
      }

      .comment-item:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 20px rgba(32, 201, 151, 0.15);
        border-color: #20c997;
      }

      .comment-item:hover::before {
        width: 6px;
        background: linear-gradient(135deg, #17a085, #138d75);
      }

      .comment-bubble {
        background: linear-gradient(135deg, #ffffff 0%, #f1f8ff 100%);
        border: 1px solid #e1f5fe;
        border-radius: 16px;
        padding: 16px 20px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
        position: relative;
        margin-top: 12px;
      }

      .comment-bubble::before {
        content: '';
        position: absolute;
        top: -8px;
        left: 20px;
        width: 16px;
        height: 16px;
        background: linear-gradient(135deg, #ffffff 0%, #f1f8ff 100%);
        border: 1px solid #e1f5fe;
        border-bottom: none;
        border-right: none;
        transform: rotate(45deg);
      }

      .comment-author-info {
        display: flex;
        align-items: center;
        margin-bottom: 12px;
        gap: 12px;
      }

      .comment-author-name {
        font-weight: 600;
        color: #2c3e50;
        font-size: 0.9rem;
        margin: 0;
      }

      .comment-timestamp {
        color: #6c757d;
        font-size: 0.8rem;
        background: rgba(108, 117, 125, 0.1);
        padding: 4px 8px;
        border-radius: 12px;
        font-weight: 500;
      }

      .comment-content {
        color: #495057;
        font-size: 0.9rem;
        line-height: 1.6;
        margin: 0;
        word-wrap: break-word;
      }

      /* Profile Image Enhancement */
      .comment-avatar {
        width: 44px !important;
        height: 44px !important;
        border-radius: 50%;
        border: 3px solid #ffffff;
        box-shadow: 0 4px 12px rgba(32, 201, 151, 0.2);
        object-fit: cover;
        transition: all 0.3s ease;
      }

      .comment-avatar:hover {
        transform: scale(1.1);
        box-shadow: 0 6px 16px rgba(32, 201, 151, 0.3);
      }

      .comment-avatar-placeholder {
        width: 44px !important;
        height: 44px !important;
        border-radius: 50%;
        background: linear-gradient(135deg, #20c997, #17a085);
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 16px;
        font-weight: 700;
        border: 3px solid #ffffff;
        box-shadow: 0 4px 12px rgba(32, 201, 151, 0.2);
        transition: all 0.3s ease;
      }

      .comment-avatar-placeholder:hover {
        transform: scale(1.1);
        box-shadow: 0 6px 16px rgba(32, 201, 151, 0.3);
        background: linear-gradient(135deg, #17a085, #138d75);
      }

      /* Comment Actions (Reply, Reactions) */
      .comment-actions {
        display: flex;
        align-items: center;
        gap: 8px;
        margin-top: 8px;
        padding: 4px 0;
        border-top: 1px solid rgba(0, 0, 0, 0.06);
        padding-top: 8px;
      }

      .comment-action-btn {
        background: none;
        border: none;
        padding: 6px 12px;
        border-radius: 16px;
        font-size: 0.8rem;
        color: #65676b;
        cursor: pointer;
        transition: all 0.2s ease;
        display: flex;
        align-items: center;
        gap: 6px;
        font-weight: 500;
        min-height: 28px;
      }

      .comment-action-btn:hover {
        background: rgba(0, 0, 0, 0.05);
        color: #1c1e21;
        transform: none;
      }

      .comment-action-btn.reply-btn:hover {
        background: rgba(32, 201, 151, 0.1);
        color: #20c997;
      }

      .comment-action-btn.reply-btn:hover i {
        transform: scale(1.1);
        transition: transform 0.2s ease;
      }

      .comment-action-btn.active {
        background: rgba(24, 119, 242, 0.1);
        color: #1877f2;
        font-weight: 600;
      }

      .comment-action-btn i {
        font-size: 0.9rem;
      }

      /* Reactions */
      .comment-reactions {
        display: flex;
        align-items: center;
        gap: 6px;
        margin-top: 8px;
        flex-wrap: wrap;
        margin-bottom: 4px;
      }

      .reaction-item {
        background: rgba(0, 0, 0, 0.05);
        border: 1px solid rgba(0, 0, 0, 0.1);
        border-radius: 14px;
        padding: 4px 8px;
        font-size: 0.8rem;
        display: flex;
        align-items: center;
        gap: 4px;
        cursor: pointer;
        transition: all 0.2s ease;
        user-select: none;
        min-height: 24px;
        box-shadow: none;
      }

      .reaction-item:hover {
        background: rgba(0, 0, 0, 0.1);
        border-color: rgba(0, 0, 0, 0.15);
        transform: none;
        box-shadow: none;
      }

      .reaction-item.user-reacted {
        background: rgba(24, 119, 242, 0.15);
        border-color: #1877f2;
        color: #1877f2;
        font-weight: 600;
      }

      .reaction-item.user-reacted:hover {
        background: rgba(24, 119, 242, 0.2);
        border-color: #1877f2;
      }

      .reaction-emoji {
        font-size: 1rem;
        line-height: 1;
      }

      .reaction-count {
        font-size: 0.8rem;
        color: #65676b;
        font-weight: 600;
        min-width: 12px;
        text-align: center;
      }

      .reaction-item.user-reacted .reaction-count {
        color: #1877f2;
      }

      /* Emoji Picker */
      .emoji-picker {
        position: absolute;
        top: 100%;
        left: 0;
        background: white;
        border: 1px solid #dadde1;
        border-radius: 8px;
        box-shadow: 0 8px 16px rgba(0, 0, 0, 0.15);
        padding: 8px;
        z-index: 1060;
        display: grid;
        grid-template-columns: repeat(6, 1fr);
        gap: 4px;
        min-width: 180px;
        animation: fadeInUp 0.2s ease-out;
      }

      .emoji-option {
        background: none;
        border: none;
        font-size: 1.1rem;
        padding: 6px;
        border-radius: 6px;
        cursor: pointer;
        transition: all 0.15s ease;
        display: flex;
        align-items: center;
        justify-content: center;
        width: 28px;
        height: 28px;
      }

      .emoji-option:hover {
        background: #f2f3f5;
        transform: scale(1.15);
      }

      /* Reply Thread */
      .reply-thread {
        margin-left: 42px;
        margin-top: 12px;
        border-left: 2px solid #f0f2f5;
        padding-left: 12px;
        position: relative;
      }

      .reply-thread::before {
        content: '';
        position: absolute;
        left: -2px;
        top: 0;
        width: 2px;
        height: 20px;
        background: #1877f2;
        border-radius: 1px;
      }

      .reply-item {
        padding: 8px 0;
        margin-bottom: 8px;
      }

      .reply-item:last-child {
        margin-bottom: 0;
      }

      .reply-avatar {
        width: 28px;
        height: 28px;
        border-radius: 50%;
        object-fit: cover;
        border: 1px solid #e4e6ea;
      }

      .reply-avatar.nested {
        width: 24px;
        height: 24px;
      }

      .reply-bubble {
        background: #f0f2f5;
        padding: 8px 12px;
        border-radius: 16px;
        font-size: 0.9rem;
        margin-left: 8px;
        position: relative;
        max-width: calc(100% - 40px);
      }

      .reply-bubble.nested {
        background: #e4e6ea;
        padding: 6px 10px;
        font-size: 0.85rem;
        border-radius: 12px;
      }

      .reply-bubble strong {
        color: #050505;
        font-size: 0.85rem;
        font-weight: 600;
        display: block;
        margin-bottom: 2px;
      }

      .reply-bubble p {
        margin: 0;
        color: #050505;
        line-height: 1.4;
        word-wrap: break-word;
      }

      /* Reply timestamp styling */
      .reply-bubble small {
        color: #65676b;
        font-size: 0.75rem;
        margin-top: 4px;
        display: block;
      }

      /* Nested replies styling */
      .nested-replies {
        border-left: 2px solid #e4e6ea;
        margin-top: 8px;
        padding-left: 12px;
        margin-left: 8px;
      }

      .reply-item.nested {
        margin-top: 6px;
        margin-bottom: 6px;
      }

      /* Reply actions */
      .reply-actions {
        display: flex;
        gap: 12px;
        margin-top: 4px;
        padding: 2px 0;
      }

      .reply-to-reply-btn {
        background: none;
        border: none;
        color: #65676b;
        font-size: 0.75rem;
        padding: 4px 8px;
        border-radius: 12px;
        cursor: pointer;
        transition: all 0.2s;
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 4px;
      }

      .reply-to-reply-btn:hover {
        background: rgba(0, 0, 0, 0.05);
        color: #1c1e21;
      }

      .reply-to-reply-btn i {
        font-size: 0.7rem;
      }

      .reply-form {
        margin-top: 8px;
        padding: 0;
        background: transparent;
        border: none;
        border-radius: 0;
      }

      .reply-form.nested {
        margin-top: 8px;
        padding: 0;
        background: transparent;
        border: none;
        border-radius: 0;
      }

      /* Global reply form styling */
      .reply-form.global-reply-form {
        position: sticky;
        bottom: 0;
        background: white;
        border: 2px solid #1877f2;
        box-shadow: 0 -4px 12px rgba(0, 0, 0, 0.1);
        z-index: 10;
        padding: 12px;
        border-radius: 12px;
        margin: 8px 0;
      }

      /* Reply target indicator */
      .reply-target-indicator {
        background: #e3f2fd;
        border: 1px solid #1877f2;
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
        color: #1877f2;
      }

      .reply-target-info i {
        color: #1877f2;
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

      .reply-input {
        width: 100%;
        border: none;
        background: #f0f2f5;
        border-radius: 20px;
        padding: 8px 16px;
        font-size: 0.9rem;
        outline: none;
        resize: none;
        min-height: 36px;
        transition: all 0.3s ease;
      }

      .reply-input:focus {
        background: white;
        border: 1px solid #1877f2;
        box-shadow: 0 0 0 2px rgba(24, 119, 242, 0.2);
      }

      .reply-actions {
        display: flex;
        justify-content: flex-end;
        gap: 8px;
        margin-top: 8px;
      }

      .reply-btn {
        padding: 6px 16px;
        border: none;
        border-radius: 20px;
        font-size: 0.8rem;
        cursor: pointer;
        transition: all 0.2s ease;
        font-weight: 600;
      }

      .reply-btn-cancel {
        background: #f0f2f5;
        color: #65676b;
      }

      .reply-btn-cancel:hover {
        background: #e4e6ea;
      }

      .reply-btn-submit {
        background: #1877f2;
        color: white;
      }

      .reply-btn-submit:hover {
        background: #166fe5;
      }

      .reply-btn-submit:disabled {
        background: #e4e6ea;
        color: #bcc0c4;
        cursor: not-allowed;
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

      /* Mention dropdown styling */
      .mention-dropdown {
        background: white;
        border: 1px solid #e9ecef;
        border-radius: 8px;
        box-shadow: 0 8px 24px rgba(0, 0, 0, 0.15);
        max-height: 300px;
        overflow: visible;
        min-width: 300px;
        font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
        margin-top: 5px;
      }

      .mention-header {
        padding: 8px 16px;
        border-bottom: 1px solid #e9ecef;
        background-color: #f8f9fa;
        border-radius: 8px 8px 0 0;
      }

      .mention-list {
        max-height: 250px;
        overflow-y: auto;
        overflow-x: hidden;
      }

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
    </style>

    <script>
      let currentCardId = null;
      let currentCardData = null;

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
                window.showViewCardDescription(card.description, card.can_edit);

                // Store card data globally
                currentCardData = card;
                window.currentCardData = card;

                window.currentCardCanEdit = card.can_edit;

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

                // FIXME: fix supaya compatible dengan summernote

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
                }

                // Populate modal with card data
                document.getElementById('cardUser').textContent = card.user_create;
                document.getElementById('cardTitle').value = card.title;
                document.getElementById('cardTitle').setAttribute('data-original-title', card.title);
                document.getElementById('cardTitle').setAttribute('data-card-id', taskId);
                document.getElementById('cardDescriptionDisplay').innerHTML = card.description || '';
                document.getElementById('cardDescriptionDisplay').setAttribute('data-original-description',
                  card
                  .description || '');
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

                // Load comments and activities for this card
                loadCardCommentsAndActivities(taskId);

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
              document.getElementById('cardDescriptionDisplay').style.pointerEvents = 'none';
              document.getElementById('cardDescriptionDisplay').style.cursor = 'not-allowed';
              document.getElementById('cardDueDate').disabled = true;
            });
        } else {
          modal.show();
        }
      }

      function initializeViewCardDescription() {
        const displayDiv = document.getElementById('cardDescriptionDisplay');
        const editorTextarea = document.getElementById('cardDescriptionEditor');
        let summernoteInitialized = false;

        // Saat modal dibuka, isi display dengan deskripsi
        window.showViewCardDescription = function(description, canEdit) {
          displayDiv.innerHTML = description && description.trim() !== '' ? description :
            '<span class="text-muted">No description yet. Click to add.</span>';
          displayDiv.style.display = 'block';
          editorTextarea.classList.add('d-none');
          displayDiv.style.cursor = canEdit ? 'pointer' : 'not-allowed';
          displayDiv.setAttribute('data-can-edit', canEdit ? '1' : '0');
        };

        // Klik untuk edit (jika boleh edit)
        displayDiv.addEventListener('click', function() {
          if (displayDiv.getAttribute('data-can-edit') !== '1') return;
          displayDiv.style.display = 'none';
          editorTextarea.classList.remove('d-none');

          // Inisialisasi Summernote jika belum
          if (!summernoteInitialized) {
            $(editorTextarea).summernote({
              height: 120,
              focus: true,
              toolbar: [
                ['style', ['bold', 'italic', 'underline', 'clear']],
                ['color', ['color']],
                ['para', ['ul', 'ol']],
                ['view', ['fullscreen', 'codeview']],
              ],
              callbacks: {
                onBlur: function() {
                  saveDescription();
                }
              }
            });
            summernoteInitialized = true;
          }

          // Isi editor dengan deskripsi sekarang
          $(editorTextarea).summernote('code', displayDiv.innerHTML);
          $(editorTextarea).summernote('focus');
        });

        // Auto-save saat blur/focus out
        function saveDescription() {
          const newDesc = $(editorTextarea).summernote('code');
          const currentCardId = window.currentCardId;
          if (!currentCardId) return;

          // Kirim ke backend
          autoSaveCardChanges(currentCardId, 'description', newDesc, (success) => {
            if (success) {
              displayDiv.innerHTML = newDesc && newDesc.trim() !== '' ? newDesc :
                '<span class="text-muted">No description yet. Click to add.</span>';
            }
            displayDiv.style.display = 'block';
            editorTextarea.classList.add('d-none');
            $(editorTextarea).summernote('destroy');
            summernoteInitialized = false;
          });
        }
      }

      // Initialize view card member selection functionality
      function initializeViewMemberSelection() {
        // Get users data from board (same as card creation)
        let viewCardAvailableUsers = @json($available_users ?? []);
        let viewCardSelectedMembers = [];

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

          // Add remove event listeners
          attachmentsContainer.querySelectorAll('.remove-attachment').forEach(link => {
            link.addEventListener('click', function(e) {
              e.preventDefault();
              const idx = parseInt(this.getAttribute('data-idx'));
              viewCardAttachments.splice(idx, 1);
              renderViewCardAttachments();
              autoSaveViewCardAttachments();

              const currentCardId = document.getElementById('viewCardModal').getAttribute(
                'data-card-id');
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
            if (dropdown.style.display === 'block' && !dropdown.contains(e.target) && !e.target.classList
              .contains('edit-attachment')) {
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
              const createdAt = att.createdAt ? new Date(att.createdAt).toLocaleDateString(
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
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute(
                  'content')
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

                if (result.data.duplicate || message.toLowerCase().includes(
                    'file with this name has already been attached')) {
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
          const dropdownInstance = bootstrap.Dropdown.getOrCreateInstance(document.getElementById(
            'viewCardAttachmentsDropdownBtn'));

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

              if (confirm('Are you sure you want to remove this custom field?')) {
                viewCardCustomFields.splice(idx, 1);
                renderViewCardCustomFields();
                autoSaveViewCardCustomFields();
              }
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
              document.getElementById('viewEditCustomFieldDropdown').setAttribute('data-edit-idx', idx);

              // Position dropdown under the ellipsis button
              const dropdown = document.getElementById('viewEditCustomFieldDropdown');
              const ellipsisBtn = this.closest('.custom-field-dropdown').querySelector('.custom-field-action-btn');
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

        // Attach listeners to field inputs for auto-save
        function attachFieldInputListeners() {
          document.querySelectorAll('.custom-field-input').forEach(input => {
            input.addEventListener('change', function(e) {
              const idx = parseInt(this.getAttribute('data-idx'));
              if (viewCardCustomFields[idx]) {
                viewCardCustomFields[idx].value = this.value;
                autoSaveViewCardCustomFields();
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

          // Prepare the new field object
          const newField = {
            name: name,
            type: type,
            value: getDefaultValue(type),
            createdAt: new Date()
          };

          // Add to local array first
          viewCardCustomFields.push(newField);

          // TODO: Send to backend
          // fetch('/boards/update', {
          //   method: 'PUT',
          //   headers: {
          //     'X-Requested-With': 'XMLHttpRequest',
          //     'Content-Type': 'application/json',
          //     'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
          //   },
          //   body: JSON.stringify({
          //     action: 'update_card',
          //     card_id: currentCardId,
          //     field: 'custom_fields',
          //     value: viewCardCustomFields
          //   })
          // })
          // .then(response => response.json())
          // .then(data => {
          //   if (data.success) {
          //     renderViewCardCustomFields();
          //     dropdownInstance.hide();
          //     
          //     // Reset fields
          //     nameInput.value = '';
          //     typeSelect.value = '';
          //   } else {
          //     showAlert('danger', 'Failed to add custom field: ' + (data.message || 'Unknown error'));
          //     viewCardCustomFields.pop();
          //   }
          // })
          // .catch(error => {
          //   showAlert('danger', 'Error adding custom field: ' + error.message);
          //   viewCardCustomFields.pop();
          // });

          // For now, just render locally
          renderViewCardCustomFields();
          dropdownInstance.hide();

          // Reset fields
          nameInput.value = '';
          typeSelect.value = '';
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

        // Auto-save function (placeholder for backend integration)
        function autoSaveViewCardCustomFields() {
          const currentCardId = document.getElementById('viewCardModal').getAttribute('data-card-id');

          // TODO: Implement debounced save to backend
          // fetch('/boards/update', {
          //   method: 'PUT',
          //   headers: {
          //     'X-Requested-With': 'XMLHttpRequest',
          //     'Content-Type': 'application/json',
          //     'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
          //   },
          //   body: JSON.stringify({
          //     action: 'update_card',
          //     card_id: currentCardId,
          //     field: 'custom_fields',
          //     value: viewCardCustomFields
          //   })
          // })
          // .then(response => response.json())
          // .then(data => {
          //   if (!data.success) {
          //     console.error('Failed to auto-save custom fields');
          //   }
          // })
          // .catch(error => {
          //   console.error('Error auto-saving custom fields:', error);
          // });

          console.log('Auto-saving custom fields:', viewCardCustomFields);
        }

        // Save edited field
        document.getElementById('viewSaveEditCustomFieldBtn')?.addEventListener('click', function() {
          const dropdown = document.getElementById('viewEditCustomFieldDropdown');
          const idx = parseInt(dropdown.getAttribute('data-edit-idx'));
          const name = document.getElementById('viewEditCustomFieldName').value.trim();
          const type = document.getElementById('viewEditCustomFieldType').value;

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

          // Update field
          viewCardCustomFields[idx].name = name;

          // If type changed, reset value
          if (viewCardCustomFields[idx].type !== type) {
            viewCardCustomFields[idx].type = type;
            viewCardCustomFields[idx].value = getDefaultValue(type);
          }

          // Re-render and hide dropdown
          renderViewCardCustomFields();
          dropdown.style.display = 'none';
          autoSaveViewCardCustomFields();
        });

        // Cancel edit
        document.getElementById('viewCancelEditCustomFieldBtn')?.addEventListener('click', function() {
          document.getElementById('viewEditCustomFieldDropdown').style.display = 'none';
        });

        // Close edit dropdown when clicking outside
        document.addEventListener('click', function(e) {
          const dropdown = document.getElementById('viewEditCustomFieldDropdown');
          if (dropdown && dropdown.style.display === 'block' &&
            !dropdown.contains(e.target) &&
            !e.target.classList.contains('edit-custom-field')) {
            dropdown.style.display = 'none';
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

      // TODO: implementasi reminder
      function setReminder(reminderText) {
        // Update the dropdown button text
        const dropdownButton = document.getElementById('reminderDropdown');
        dropdownButton.textContent = reminderText;

        // You can add additional logic here to save the reminder preference
        console.log('Reminder set to:', reminderText);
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
              isDataLoadedSuccessfully = modalElement.getAttribute('data-load-success') ===
                'true';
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
          document.getElementById('cardDescriptionDisplay').style.pointerEvents = '';
          document.getElementById('cardDescriptionDisplay').style.cursor = 'pointer';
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

      // Function to load existing comments and activities for a card
      function loadCardCommentsAndActivities(cardId) {
        const commentsFeed = document.querySelector('.comments-feed');
        if (!commentsFeed || !cardId) return;

        // Show loading state
        commentsFeed.innerHTML =
          '<div class="text-center py-3"><small class="text-muted">Loading comments and activities...</small></div>';

        // Use activities from current card data if available
        if (currentCardData && currentCardData.activities) {
          // Combine comments and activities
          const comments = currentCardData.comments || [];
          const activities = currentCardData.activities || [];

          // Filter out comment_added activities (we show actual comments instead)
          const filteredActivities = activities.filter(activity =>
            activity.action !== 'comment_added'
          );

          // Format activities for display
          const formattedActivities = filteredActivities.map(activity => ({
            ...activity,
            type: 'activity',
            content: formatActivityDescription(activity)
          }));

          // Format comments for display  
          const formattedComments = comments.map(comment => ({
            ...comment,
            type: 'comment'
          }));

          // Combine and sort by created_at
          const combinedItems = [...formattedComments, ...formattedActivities]
            .sort((a, b) => new Date(b.created_at) - new Date(a.created_at));

          displayCommentsAndActivities(combinedItems);
        } else {
          // Fallback to separate API call for comments only
          loadCardComments(cardId);
        }
      }

      // Function to format activity description
      function formatActivityDescription(activity) {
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

      // Function to display comments in the UI
      function displayComments(comments) {
        const commentsFeed = document.querySelector('.comments-feed');
        if (!commentsFeed) return;

        if (!comments || comments.length === 0) {
          commentsFeed.innerHTML =
            '<div class="text-center py-3"><small class="text-muted">No comments yet</small></div>';
          return;
        }

        commentsFeed.innerHTML = '';

        comments.forEach(comment => {
          const commentElement = document.createElement('div');
          commentElement.className = 'comment-item mb-3';

          // Format date - standard readable format
            const createdAt = new Date(comment.created_at);
            const timeStr = createdAt.toLocaleString('en-US', {
                year: 'numeric',
                month: 'short',
                day: 'numeric',
                hour: '2-digit',
                minute: '2-digit',
                hour12: true
            });

          // Get user image - prioritize user.image, fall back to generated avatar
          let userImage = '';
          let userName = comment.user?.name || comment.user_create || 'Unknown User';

          if (comment.user?.image) {
            userImage = `<img src="${comment.user.image}" alt="${userName}" class="comment-avatar">`;
          } else {
            // Generate colored avatar with initials
            const initials = userName.split(' ').map(n => n.charAt(0).toUpperCase()).join('').substring(0,
              2);
            userImage = `<div class="comment-avatar-placeholder">
          ${initials}
        </div>`;
          }

          commentElement.innerHTML = `
        <div class="d-flex align-items-start">
          ${userImage}
          <div class="flex-grow-1 ms-3">
            <div class="comment-author-info">
              <span class="comment-author-name">${userName}</span>
              <span class="comment-timestamp">${timeStr}</span>
            </div>
            <div class="comment-bubble">
              <p class="comment-content">${comment.content}</p>
            </div>
          </div>
        </div>
      `;

          commentsFeed.appendChild(commentElement);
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

        commentsFeed.innerHTML = '';

        items.forEach(item => {
          const itemElement = document.createElement('div');
          const isActivity = item.type === 'activity';

            // Format date - standard readable format
            const createdAt = new Date(item.created_at);
            const timeStr = createdAt.toLocaleString('en-US', {
                year: 'numeric',
                month: 'short',
                day: 'numeric',
                hour: '2-digit',
                minute: '2-digit',
                hour12: true
            });

          if (isActivity) {
            // Activity display with icon and formatted description
            itemElement.className = 'activity-item mb-3';

            // Get user image for activities - prioritize user.image, fall back to activity icon
            let activityIcon = '';
            let userName = item.user?.name || item.user_create || 'Unknown User';

            if (item.user?.image) {
              activityIcon =
                `<img src="${item.user.image}" alt="${userName}" class="activity-icon view-card-avatar" style="width: 32px; height: 32px; object-fit: cover; border-radius: 50%;">`;
            } else {
              // Default activity icon
              activityIcon = `<div class="activity-icon bg-info text-white rounded-circle d-flex align-items-center justify-content-center me-2" 
               style="width: 32px; height: 32px; font-size: 12px;">
            <i class="fas fa-history"></i>
          </div>`;
            }

            itemElement.innerHTML = `
          <div class="d-flex align-items-start">
            ${activityIcon}
            <div class="flex-grow-1">
              <div class="activity-description">
                <small><strong>${item.content}</strong></small>
                <br>
                <small class="text-muted">${timeStr}</small>
              </div>
            </div>
          </div>
        `;
          } else {
            // Regular comment display
            itemElement.className = 'comment-item mb-3';
            itemElement.dataset.commentId = item.id; // Add comment ID for reply/reaction functionality

            // Get user image - prioritize user.image, fall back to generated avatar
            let userImage = '';
            let userName = item.user?.name || item.user_create || 'Unknown User';

            if (item.user?.image) {
              userImage = `<img src="${item.user.image}" alt="${userName}" class="comment-avatar">`;
            } else {
              // Generate colored avatar with initials
              const initials = userName.split(' ').map(n => n.charAt(0).toUpperCase()).join('').substring(
                0, 2);
              userImage = `<div class="comment-avatar-placeholder">
            ${initials}
          </div>`;
                }

                // Check if this is a reply to another comment
                let replyIndicatorHtml = '';
                if (item.reply_to_comment_id && item.reply_to_author) {
                    // Find the original comment in the items array to get its content
                    const originalComment = items.find(i => i.id == item.reply_to_comment_id && i.type !== 'activity');
                    let originalContent = 'Original comment';
                    
                    if (originalComment) {
                        originalContent = originalComment.content || 'Original comment';
                        // Limit content length for preview
                        if (originalContent.length > 100) {
                            originalContent = originalContent.substring(0, 100) + '...';
                        }
                    }
                    
                    replyIndicatorHtml = `
                        <div class="reply-indicator-comment" onclick="highlightOriginalComment('${item.reply_to_comment_id}')">
                            <div class="reply-author">${item.reply_to_author}</div>
                            <div class="reply-content">${originalContent}</div>
                        </div>
                    `;
                }

            itemElement.innerHTML = `
          <div class="d-flex align-items-start">
            ${userImage}
            <div class="flex-grow-1 ms-3">
              <div class="comment-author-info">
                <span class="comment-author-name">${userName}</span>
                <span class="comment-timestamp">${timeStr}</span>
              </div>
              ${replyIndicatorHtml}
              <div class="comment-bubble">
                <p class="comment-content">${item.content}</p>
                ${item.reactions && item.reactions.length > 0 ? `
                      <div class="comment-reactions">
                        ${item.reactions.map(reaction => `
                      <div class="reaction-item ${reaction.user_reacted ? 'user-reacted' : ''}" data-emoji="${reaction.emoji}">
                        <span class="reaction-emoji">${reaction.emoji}</span>
                        <span class="reaction-count">${reaction.count}</span>
                      </div>
                    `).join('')}
                      </div>
                    ` : ''}
              </div>
              <div class="comment-actions">
                <button class="comment-action-btn reaction-btn">
                  <i class="far fa-smile"></i> React
                </button>
                <button class="comment-action-btn reply-btn">
                  <i class="fas fa-reply"></i> Reply
                </button>
              </div>
              ${item.replies && item.replies.length > 0 ? `
                    <div class="reply-thread">
                      ${item.replies.map(reply => `
                    <div class="reply-item" data-reply-id="${reply.id}">
                      <div class="d-flex align-items-start">
                        <img src="${reply.user?.image || '/assets/img/team-2.jpg'}" alt="${reply.user?.name || 'User'}" class="reply-avatar">
                        <div class="flex-grow-1 ms-2">
                          <div class="reply-bubble">
                            <strong>${reply.user?.name || 'User'}</strong>
                            <p>${reply.content}</p>
                            <small class="text-muted">${new Date(reply.created_at).toLocaleString()}</small>
                            <div class="reply-actions mt-1">
                              <button class="reply-to-reply-btn" data-reply-id="${reply.id}" data-comment-id="${item.id}">
                                <i class="fas fa-reply"></i> Reply
                              </button>
                            </div>
                          </div>
                          ${reply.child_replies && reply.child_replies.length > 0 ? `
                                <div class="nested-replies ms-3">
                                  ${reply.child_replies.map(childReply => `
                                <div class="reply-item nested" data-reply-id="${childReply.id}">
                                  <div class="d-flex align-items-start">
                                    <img src="${childReply.user?.image || '/assets/img/team-2.jpg'}" alt="${childReply.user?.name || 'User'}" class="reply-avatar nested">
                                    <div class="flex-grow-1 ms-2">
                                      <div class="reply-bubble nested">
                                        <strong>${childReply.user?.name || 'User'}</strong>
                                        <p>${childReply.content}</p>
                                        <small class="text-muted">${new Date(childReply.created_at).toLocaleString()}</small>
                                        <div class="reply-actions mt-1">
                                          <button class="reply-to-reply-btn" data-reply-id="${childReply.id}" data-comment-id="${item.id}">
                                            <i class="fas fa-reply"></i> Reply
                                          </button>
                                        </div>
                                      </div>
                                    </div>
                                  </div>
                                </div>
                              `).join('')}
                                </div>
                              ` : ''}
                        </div>
                      </div>
                    </div>
                  `).join('')}
                    </div>
                  ` : ''}
            </div>
          </div>
        `;
          }

          commentsFeed.appendChild(itemElement);
        });
      }

      // Function to add comment with NotificationManager integration
      function initializeCommentSystem() {
        const commentInput = document.getElementById('comment-input');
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

        // Add event listener for mention detection
        commentInput.addEventListener('input', function(e) {
            const value = e.target.value;
            const hasMention = value.includes('@');
            const replyIndicator = document.getElementById('reply-indicator');
            
            if (hasMention) {
                e.target.classList.add('has-mention');
                // Update placeholder to indicate reply mode
                if (value.startsWith('@')) {
                    e.target.placeholder = 'Write your reply...';
                }
            } else {
                e.target.classList.remove('has-mention');
                e.target.placeholder = 'Write a comment...';
                
                // Hide reply indicator if no mention exists
                if (replyIndicator) {
                    replyIndicator.classList.add('d-none');
                }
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
          const currentCardId = window.currentCardId || document.getElementById('cardTitle')?.getAttribute(
            'data-card-id');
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
            const requestBody = {
                card_id: currentCardId,
                comment_content: content
            };

            // Add reply information if in reply mode
            if (window.replyContext && window.replyContext.isReplyMode) {
                requestBody.reply_to_comment_id = window.replyContext.commentId;
                requestBody.reply_to_author = window.replyContext.authorName;
            }

            fetch('/boards/comments', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify(requestBody)
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        notificationManager.success('Comment added successfully');

                // Add comment to UI
                addCommentToUI(data.comment);

                        // Clear input
                        commentInput.value = '';
                        
                        // Clear reply mode if it was active
                        clearReplyMode();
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
                    commentInput.classList.remove('has-mention', 'reply-highlight');
                    
                    // Hide reply indicator
                    const replyIndicator = document.getElementById('reply-indicator');
                    if (replyIndicator) {
                        replyIndicator.classList.add('d-none');
                    }
                    
                    if (addCommentBtn) {
                        addCommentBtn.disabled = false;
                        addCommentBtn.innerHTML = '<i class="fas fa-paper-plane"></i>';
                    }
                });
        }

        function addCommentToUI(comment) {
          if (!comment || !commentsFeed) return;

          const commentElement = document.createElement('div');
          commentElement.className = 'comment-item new-comment mb-3';
          commentElement.dataset.commentId = comment.id; // Add comment ID

            // Format date - with full date and time
            const now = new Date();
            const timeStr = now.toLocaleString('en-US', {
                year: 'numeric',
                month: 'short',
                day: 'numeric',
                hour: '2-digit',
                minute: '2-digit',
                hour12: true
            });

          // Get user image - prioritize user.image, fall back to generated avatar
          let userImage = '';
          let userName = comment.user?.name || 'Unknown User';

          if (comment.user?.image) {
            userImage = `<img src="${comment.user.image}" alt="${userName}" class="comment-avatar">`;
          } else {
            // Generate colored avatar with initials
            const initials = userName.split(' ').map(n => n.charAt(0).toUpperCase()).join('').substring(0, 2);
            userImage = `<div class="comment-avatar-placeholder">
          ${initials}
        </div>`;
            }

            // Check if this is a reply to another comment
            let replyIndicatorHtml = '';
            if (comment.reply_to_comment_id && comment.reply_to_author) {
                // Find the original comment to get its content
                const originalComment = document.querySelector(`[data-comment-id="${comment.reply_to_comment_id}"]`);
                let originalContent = 'Original comment';
                
                if (originalComment) {
                    const contentElement = originalComment.querySelector('.comment-content');
                    if (contentElement) {
                        originalContent = contentElement.textContent.trim();
                        // Limit content length for preview
                        if (originalContent.length > 100) {
                            originalContent = originalContent.substring(0, 100) + '...';
                        }
                    }
                }
                
                replyIndicatorHtml = `
                    <div class="reply-indicator-comment" onclick="highlightOriginalComment('${comment.reply_to_comment_id}')">
                        <div class="reply-author">${comment.reply_to_author}</div>
                        <div class="reply-content">${originalContent}</div>
                    </div>
                `;
            }

          commentElement.innerHTML = `
        <div class="d-flex align-items-start">
          ${userImage}
          <div class="flex-grow-1 ms-3">
            <div class="comment-author-info">
              <span class="comment-author-name">${userName}</span>
              <span class="comment-timestamp">${timeStr}</span>
            </div>
            ${replyIndicatorHtml}
            <div class="comment-bubble">
              <p class="comment-content">${comment.content}</p>
            </div>
            <div class="comment-actions">
              <button class="comment-action-btn reply-btn">
                <i class="fas fa-reply"></i> Reply
              </button>
              <button class="comment-action-btn reaction-btn">
                <i class="far fa-smile"></i> React
              </button>
            </div>
          </div>
        </div>
      `;

            // Insert at the very top of comments feed, before any existing content
            const firstChild = commentsFeed.firstChild;
            if (firstChild) {
                commentsFeed.insertBefore(commentElement, firstChild);
            } else {
                commentsFeed.appendChild(commentElement);
            }

          // Remove highlight after animation completes
          setTimeout(() => {
            commentElement.classList.remove('new-comment');
          }, 2000);

            // Scroll to new comment (scroll to top to show the new comment)
            commentsFeed.scrollTop = 0;
        }

        // Make addComment function globally accessible
        window.addComment = addComment;
      }

      // Filter functions for comments and activities
      function filterComments(type) {
        const commentsFeed = document.querySelector('.comments-feed');
        if (!commentsFeed) return;

        const commentItems = commentsFeed.querySelectorAll('.comment-item');
        const activityItems = commentsFeed.querySelectorAll('.activity-item');
        const filterText = document.getElementById('filterText');

        // Update filter text and show/hide items
        switch (type) {
          case 'all':
            commentItems.forEach(item => item.style.display = 'block');
            activityItems.forEach(item => item.style.display = 'block');
            filterText.textContent = 'All';
            break;
          case 'comments':
            commentItems.forEach(item => item.style.display = 'block');
            activityItems.forEach(item => item.style.display = 'none');
            filterText.textContent = 'Comments';
            break;
          case 'activities':
            commentItems.forEach(item => item.style.display = 'none');
            activityItems.forEach(item => item.style.display = 'block');
            filterText.textContent = 'Activities';
            break;
        }

        // Close dropdown after selection
        const dropdown = bootstrap.Dropdown.getInstance(document.getElementById('filterDropdown'));
        if (dropdown) {
          dropdown.hide();
        }
      }

      // Functions for Reply and Reactions System

      // Initialize reply and reaction system
      function initializeReplyAndReactionSystem() {
        // Add event delegation for comment actions
        const commentsFeed = document.querySelector('.comments-feed');
        if (!commentsFeed) return;

        commentsFeed.addEventListener('click', function(e) {
          console.log('Click detected on:', e.target);
          if (e.target.closest('.reply-btn')) {
            console.log('Reply button clicked');
            handleReplyClick(e.target.closest('.reply-btn'));
          } else if (e.target.closest('.reply-to-reply-btn')) {
            console.log('Reply to reply button clicked');
            handleReplyToReplyClick(e.target.closest('.reply-to-reply-btn'));
          } else if (e.target.closest('.reaction-btn')) {
            console.log('Reaction button clicked');
            handleReactionClick(e.target.closest('.reaction-btn'));
          } else if (e.target.closest('.emoji-option')) {
            console.log('Emoji option clicked');
            handleEmojiSelection(e.target.closest('.emoji-option'));
          } else if (e.target.closest('.reaction-item')) {
            console.log('Reaction item clicked');
            handleReactionItemClick(e.target.closest('.reaction-item'));
          }
        });

        // Handle reply form submission (including global form)
        document.addEventListener('click', function(e) {
          if (e.target.classList.contains('reply-btn-submit')) {
            handleReplySubmit(e.target);
          } else if (e.target.classList.contains('reply-btn-cancel')) {
            handleReplyCancel(e.target);
          }
        });

        // Handle Enter key in reply input (including global form)
        document.addEventListener('keydown', function(e) {
          if (e.target.classList.contains('reply-input') && e.key === 'Enter' && !e.shiftKey) {
            e.preventDefault();
            const submitBtn = e.target.closest('.reply-form').querySelector('.reply-btn-submit');
            if (submitBtn && !submitBtn.disabled) {
              handleReplySubmit(submitBtn);
            }
          }
        });
      }

    // Handle reply button click
    function handleReplyClick(replyBtn) {
        const commentItem = replyBtn.closest('.comment-item');
        const commentId = commentItem.dataset.commentId;
        
        // Get the author name from the comment
        const authorNameElement = commentItem.querySelector('.comment-author-name');
        const authorName = authorNameElement ? authorNameElement.textContent.trim() : 'Unknown';
        
        console.log('Reply to author:', authorName); // Debug log
        
        // Store reply context globally
        window.replyContext = {
            commentId: commentId,
            authorName: authorName,
            isReplyMode: true
        };
        
        // Get the main comment input
        const commentInput = document.getElementById('comment-input');
        if (!commentInput) return;
        
        // Create mention text - simple format without quotes
        const mentionText = `@${authorName} `;
        
        // Insert mention at the beginning of the input or current cursor position
        const currentValue = commentInput.value;
        const cursorPosition = commentInput.selectionStart || 0;
        
        // If input is empty or cursor is at start, add mention at beginning
        if (currentValue.trim() === '' || cursorPosition === 0) {
            commentInput.value = mentionText + currentValue;
            commentInput.setSelectionRange(mentionText.length, mentionText.length);
        } else {
            // Insert mention at cursor position
            const beforeCursor = currentValue.substring(0, cursorPosition);
            const afterCursor = currentValue.substring(cursorPosition);
            commentInput.value = beforeCursor + mentionText + afterCursor;
            commentInput.setSelectionRange(cursorPosition + mentionText.length, cursorPosition + mentionText.length);
        }
        
        // Focus on the comment input and scroll to it
        commentInput.focus();
        commentInput.scrollIntoView({ behavior: 'smooth', block: 'center' });
        
        // Show reply indicator
        const replyIndicator = document.getElementById('reply-indicator');
        const replyIndicatorText = document.getElementById('reply-indicator-text');
        if (replyIndicator && replyIndicatorText) {
            replyIndicatorText.textContent = `Replying to ${authorName}`;
            replyIndicator.classList.remove('d-none');
        }
        
        // Update placeholder to indicate reply mode
        commentInput.placeholder = `Write your reply...`;
        
        // Add visual feedback - highlight the input briefly
        commentInput.classList.add('reply-highlight', 'has-mention');
        
        // Add brief animation to indicate reply action
        const replyBtnIcon = replyBtn.querySelector('i');
        if (replyBtnIcon) {
            replyBtnIcon.style.transform = 'scale(1.2)';
            replyBtnIcon.style.color = '#20c997';
            setTimeout(() => {
                replyBtnIcon.style.transform = '';
                replyBtnIcon.style.color = '';
            }, 200);
        }
        
        setTimeout(() => {
            commentInput.classList.remove('reply-highlight');
            // Reset placeholder if input becomes empty
            if (!commentInput.value.trim()) {
                commentInput.placeholder = 'Write a comment...';
            }
        }, 1000);
    }

    // Function to clear reply mode
    function clearReplyMode() {
        const commentInput = document.getElementById('comment-input');
        const replyIndicator = document.getElementById('reply-indicator');
        
        // Clear reply context
        window.replyContext = null;
        
        if (commentInput) {
            // Clear mention text - handle @username format (including names with spaces)
            const currentValue = commentInput.value;
            // Match @name followed by space (supports names with spaces)
            const mentionMatch = currentValue.match(/^@[^@\n]+?\s+/);
            if (mentionMatch) {
                commentInput.value = currentValue.replace(mentionMatch[0], '');
            }
            
            // Reset styling and placeholder
            commentInput.classList.remove('has-mention', 'reply-highlight');
            commentInput.placeholder = 'Write a comment...';
            commentInput.focus();
        }
        
        if (replyIndicator) {
            replyIndicator.classList.add('d-none');
        }
    }

    // Make clearReplyMode globally accessible
    window.clearReplyMode = clearReplyMode;

    // Function to highlight original comment when reply reference is clicked
    function highlightOriginalComment(commentId) {
        const originalComment = document.querySelector(`[data-comment-id="${commentId}"]`);
        
        if (originalComment) {
            // Remove any existing highlights
            document.querySelectorAll('.comment-item.highlighted').forEach(el => {
                el.classList.remove('highlighted');
            });
            
            // Add highlight to the original comment
            originalComment.classList.add('highlighted');
            
            // Scroll to the original comment
            originalComment.scrollIntoView({ 
                behavior: 'smooth', 
                block: 'center',
                inline: 'nearest'
            });
            
            // Remove highlight after animation
            setTimeout(() => {
                originalComment.classList.remove('highlighted');
            }, 2000);
        }
    }

    // Make highlightOriginalComment globally accessible
    window.highlightOriginalComment = highlightOriginalComment;

      // Handle reply to reply button click
      function handleReplyToReplyClick(replyToReplyBtn) {
        const replyItem = replyToReplyBtn.closest('.reply-item');
        const commentItem = replyToReplyBtn.closest('.comment-item');
        const replyId = replyToReplyBtn.dataset.replyId;
        const commentId = replyToReplyBtn.dataset.commentId;

        // Show single reply form and set target
        showReplyForm(commentId, replyId, 'reply');
      }

      // Show single reply form with target information
      function showReplyForm(commentId, replyId = null, type = 'comment') {
        // Remove any existing reply forms
        document.querySelectorAll('.reply-form').forEach(form => form.remove());

        // Remove any existing reply indicators
        document.querySelectorAll('.reply-target-indicator').forEach(indicator => indicator.remove());

        // Get the comments feed container
        const commentsFeed = document.querySelector('.comments-feed');
        if (!commentsFeed) return;

        // Create reply target indicator
        const targetIndicator = document.createElement('div');
        targetIndicator.className = 'reply-target-indicator';

        let targetText = '';
        if (type === 'comment') {
          const commentItem = document.querySelector(`[data-comment-id="${commentId}"]`);
          const authorName = commentItem.querySelector('.comment-author-name')?.textContent || 'Unknown';
          targetText = `Replying to ${authorName}'s comment`;
        } else {
          const replyItem = document.querySelector(`[data-reply-id="${replyId}"]`);
          const authorName = replyItem.querySelector('strong')?.textContent || 'Unknown';
          targetText = `Replying to ${authorName}'s reply`;
        }

        targetIndicator.innerHTML = `
            <div class="reply-target-info">
                <i class="fas fa-reply"></i>
                <span>${targetText}</span>
                <button class="reply-target-close" onclick="hideReplyForm()">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        `;

        // Create single reply form
        const replyForm = document.createElement('div');
        replyForm.className = 'reply-form global-reply-form';
        replyForm.dataset.targetCommentId = commentId;
        if (replyId) {
          replyForm.dataset.targetReplyId = replyId;
        }

        replyForm.innerHTML = `
            <textarea class="reply-input" placeholder="Write a reply..." rows="2" autofocus></textarea>
            <div class="reply-actions">
                <button class="reply-btn reply-btn-cancel" onclick="hideReplyForm()">Cancel</button>
                <button class="reply-btn reply-btn-submit" disabled>Reply</button>
            </div>
        `;

        // Add to the bottom of comments feed
        commentsFeed.appendChild(targetIndicator);
        commentsFeed.appendChild(replyForm);

        // Focus on input
        const replyInput = replyForm.querySelector('.reply-input');
        replyInput.focus();

        // Enable/disable submit button based on input
        replyInput.addEventListener('input', function() {
          const submitBtn = replyForm.querySelector('.reply-btn-submit');
          submitBtn.disabled = !this.value.trim();
        });

        // Scroll to reply form
        replyForm.scrollIntoView({
          behavior: 'smooth',
          block: 'nearest'
        });
      }

      // Hide reply form
      function hideReplyForm() {
        document.querySelectorAll('.reply-form').forEach(form => form.remove());
        document.querySelectorAll('.reply-target-indicator').forEach(indicator => indicator.remove());
      }

      // Make hideReplyForm globally accessible
      window.hideReplyForm = hideReplyForm;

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
            if (!e.target.closest('.emoji-picker') && !e.target.closest('.reaction-btn')) {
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

        console.log('handleEmojiSelection called:', {
          emoji,
          commentId,
          commentItem
        });
        console.log('Comment item dataset:', commentItem.dataset);
        console.log('Window currentCardId:', window.currentCardId);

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

        // Disable form during submission
        replyInput.disabled = true;
        submitBtn.disabled = true;
        submitBtn.textContent = 'Sending...';

        // Submit reply to backend
        submitReply(targetCommentId, content, targetReplyId)
          .then(reply => {
            // Find the target comment item
            const commentItem = document.querySelector(`[data-comment-id="${targetCommentId}"]`);

            if (targetReplyId) {
              // Handle nested reply
              addNestedReplyToUI(commentItem, reply, targetReplyId);
            } else {
              // Handle regular reply
              addReplyToUI(commentItem, reply);
            }

            // Hide reply form
            hideReplyForm();

            // Show success message
            if (window.notificationManager) {
              notificationManager.success('Reply added successfully');
            }
          })
          .catch(error => {
            console.error('Error submitting reply:', error);

            // Re-enable form
            replyInput.disabled = false;
            submitBtn.disabled = false;
            submitBtn.textContent = 'Reply';

            // Show error message
            if (window.notificationManager) {
              notificationManager.error('Failed to add reply');
            }
          });
      }

      // Handle reply form cancellation
      function handleReplyCancel(cancelBtn) {
        hideReplyForm();
      }

      // Add reaction to backend
      function addReaction(commentId, emoji) {
        const currentCardId = window.currentCardId;
        console.log('addReaction called:', {
          commentId,
          emoji,
          currentCardId
        });

        if (!currentCardId || !commentId) {
          console.error('Missing currentCardId or commentId:', {
            currentCardId,
            commentId
          });
          if (window.notificationManager) {
            notificationManager.error('Missing card or comment information');
          }
          return;
        }

        console.log('Sending reaction request...');

        // Check CSRF token
        const csrfToken = document.querySelector('meta[name="csrf-token"]');
        console.log('CSRF token element:', csrfToken);
        console.log('CSRF token value:', csrfToken ? csrfToken.getAttribute('content') : 'NOT FOUND');

        // Show loading indicator
        if (window.notificationManager) {
          notificationManager.info('Adding reaction...');
        }

        const requestBody = {
          comment_id: commentId,
          emoji: emoji
        };
        console.log('Request body:', requestBody);

        console.log('About to send fetch request to:', '/boards/comments/reactions');
        console.log('Method: POST');
        console.log('Headers:', {
          'Content-Type': 'application/json',
          'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        });

        const fetchPromise = fetch('/boards/comments/reactions', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
          },
          body: JSON.stringify(requestBody)
        });

        console.log('Fetch promise created:', fetchPromise);

        fetchPromise
          .then(response => {
            console.log('Reaction response status:', response.status);
            console.log('Reaction response headers:', response.headers);
            console.log('Full response object:', response);

            if (!response.ok) {
              return response.text().then(text => {
                console.log('Error response body:', text);
                throw new Error(`HTTP error! status: ${response.status}, body: ${text}`);
              });
            }
            return response.json();
          })
          .then(data => {
            console.log('Reaction response data:', data);
            if (data.success) {
              updateReactionUI(commentId, emoji, data.reaction_data);
              if (window.notificationManager) {
                notificationManager.success('Reaction added successfully');
              }
            } else {
              console.error('Error adding reaction:', data.message);
              if (window.notificationManager) {
                notificationManager.error(data.message || 'Failed to add reaction');
              }
            }
          })
          .catch(error => {
            console.error('DETAILED ERROR in addReaction:', error);
            console.error('Error stack:', error.stack);
            console.error('Error name:', error.name);
            console.error('Error message:', error.message);

            // Check if network error
            if (!navigator.onLine) {
              console.error('Network is offline');
            }

            // Show user-friendly error
            if (window.notificationManager) {
              notificationManager.error('Network error: Failed to add reaction - ' + error.message);
            }
          });
      }

      // Remove reaction from backend
      function removeReaction(commentId, emoji) {
        const currentCardId = window.currentCardId;
        if (!currentCardId || !commentId) return;

        fetch('/boards/comments/reactions', {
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

      // Submit reply to backend
      function submitReply(parentCommentId, content, replyToReplyId = null) {
        const currentCardId = window.currentCardId;

        const requestData = {
          parent_comment_id: parentCommentId,
          content: content
        };

        if (replyToReplyId) {
          requestData.reply_to_reply_id = replyToReplyId;
        }

        return fetch('/boards/comments/replies', {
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

    // Update reaction UI - enhanced to properly display reactions
    function updateReactionUI(commentId, emoji, reactionData) {
        console.log('updateReactionUI called with:', commentId, emoji, reactionData);
        
        const commentItem = document.querySelector(`.comment-item[data-comment-id="${commentId}"]`);
        if (!commentItem) {
            console.error('Comment item not found for ID:', commentId);
            return;
        }
        
        const commentBubble = commentItem.querySelector('.comment-bubble');
        if (!commentBubble) {
            console.error('Comment bubble not found');
            return;
        }
        
        // Remove existing reactions container
        let reactionsContainer = commentBubble.querySelector('.comment-reactions');
        if (reactionsContainer) {
            reactionsContainer.remove();
        }
        
        // Create new reactions container if there's data
        if (reactionData && Object.keys(reactionData).length > 0) {
            reactionsContainer = document.createElement('div');
            reactionsContainer.className = 'comment-reactions';
            
            // Build reactions from data
            Object.keys(reactionData).forEach(emojiKey => {
                const reaction = reactionData[emojiKey];
                if (reaction.count > 0) {
                    const reactionItem = document.createElement('div');
                    reactionItem.className = `reaction-item ${reaction.user_reacted ? 'user-reacted' : ''}`;
                    reactionItem.dataset.emoji = emojiKey;
                    
                    reactionItem.innerHTML = `
                        <span class="reaction-emoji">${emojiKey}</span>
                        <span class="reaction-count">${reaction.count}</span>
                    `;
                    
                    reactionsContainer.appendChild(reactionItem);
                }
            });
            
            // Insert reactions container before comment actions
            const commentActions = commentItem.querySelector('.comment-actions');
            if (commentActions && reactionsContainer.children.length > 0) {
                commentBubble.appendChild(reactionsContainer);
            }
        }
        
        console.log('Reaction UI updated successfully');
    }

      // Add reply to UI
      function addReplyToUI(commentItem, reply) {
        let replyThread = commentItem.querySelector('.reply-thread');
        if (!replyThread) {
          replyThread = document.createElement('div');
          replyThread.className = 'reply-thread';
          commentItem.appendChild(replyThread);
        }

        const replyElement = document.createElement('div');
        replyElement.className = 'reply-item fade-in';
        replyElement.dataset.replyId = reply.id;

        // Format time - with full date and time
        const now = new Date();
        const timeStr = now.toLocaleString('en-US', {
            year: 'numeric',
            month: 'short',
            day: 'numeric',
            hour: '2-digit',
            minute: '2-digit',
            hour12: true
        });

        // Get user image
        let userImage = '';
        let userName = reply.user?.name || 'Unknown User';

        if (reply.user?.image) {
          userImage = `<img src="${reply.user.image}" alt="${userName}" class="comment-avatar" style="width: 32px; height: 32px;">`;
        } else {
          const initials = userName.split(' ').map(n => n.charAt(0).toUpperCase()).join('').substring(0, 2);
          userImage = `<div class="comment-avatar-placeholder" style="width: 32px; height: 32px; font-size: 12px;">
                ${initials}
            </div>`;
        }

        replyElement.innerHTML = `
            <div class="d-flex align-items-start">
                <img src="${reply.user?.image || '/assets/img/team-2.jpg'}" alt="${userName}" class="reply-avatar">
                <div class="flex-grow-1 ms-2">
                    <div class="reply-bubble">
                        <strong>${userName}</strong>
                        <p>${reply.content}</p>
                        <small class="text-muted">${timeStr}</small>
                        <div class="reply-actions mt-1">
                            <button class="reply-to-reply-btn" data-reply-id="${reply.id}" data-comment-id="${commentItem.dataset.commentId}">
                                <i class="fas fa-reply"></i> Reply
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        `;

        replyThread.appendChild(replyElement);

        // Scroll to new reply
        replyElement.scrollIntoView({
          behavior: 'smooth',
          block: 'nearest'
        });
      }

      // Add nested reply to UI
      function addNestedReplyToUI(commentItem, reply, replyToReplyId) {
        // Find the parent reply item
        const parentReplyItem = commentItem.querySelector(`[data-reply-id="${replyToReplyId}"]`);
        if (!parentReplyItem) return;

        // Get or create nested replies container
        let nestedReplies = parentReplyItem.querySelector('.nested-replies');
        if (!nestedReplies) {
          nestedReplies = document.createElement('div');
          nestedReplies.className = 'nested-replies ms-3';
          parentReplyItem.querySelector('.flex-grow-1').appendChild(nestedReplies);
        }

        // Create nested reply element
        const nestedReplyElement = document.createElement('div');
        nestedReplyElement.className = 'reply-item nested fade-in';
        nestedReplyElement.dataset.replyId = reply.id;

        // Format time - with full date and time
        const now = new Date();
        const timeStr = now.toLocaleString('en-US', {
            year: 'numeric',
            month: 'short',
            day: 'numeric',
            hour: '2-digit',
            minute: '2-digit',
            hour12: true
        });

        const userName = reply.user?.name || 'Unknown User';

        nestedReplyElement.innerHTML = `
            <div class="d-flex align-items-start">
                <img src="${reply.user?.image || '/assets/img/team-2.jpg'}" alt="${userName}" class="reply-avatar nested">
                <div class="flex-grow-1 ms-2">
                    <div class="reply-bubble nested">
                        <strong>${userName}</strong>
                        <p>${reply.content}</p>
                        <small class="text-muted">${timeStr}</small>
                        <div class="reply-actions mt-1">
                            <button class="reply-to-reply-btn" data-reply-id="${reply.id}" data-comment-id="${commentItem.dataset.commentId}">
                                <i class="fas fa-reply"></i> Reply
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        `;

        nestedReplies.appendChild(nestedReplyElement);

        // Scroll to new nested reply
        nestedReplyElement.scrollIntoView({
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
        console.log('Starting mention system initialization...');

        const commentInput = document.getElementById('comment-input');
        const mentionDropdown = document.getElementById('mention-dropdown');
        const mentionList = document.getElementById('mention-list');

        console.log('Elements found:', {
          commentInput: !!commentInput,
          mentionDropdown: !!mentionDropdown,
          mentionList: !!mentionList
        });

        if (!commentInput || !mentionDropdown || !mentionList) {
          console.error('Mention system elements not found:', {
            commentInput: !!commentInput,
            mentionDropdown: !!mentionDropdown,
            mentionList: !!mentionList
          });
          return;
        }

        console.log('Mention system initialized successfully');

        let currentMentionQuery = '';
        let mentionStartPos = 0;
        let selectedIndex = -1;
        let availableUsers = [];

        // Auto-resize textarea
        commentInput.addEventListener('input', function() {
          this.style.height = 'auto';
          this.style.height = Math.min(this.scrollHeight, 120) + 'px';
        });

        // Handle input for mention detection
        commentInput.addEventListener('input', function(e) {
          console.log('Input event triggered, value:', this.value);
          const text = this.value;
          const cursorPos = this.selectionStart;

          // Find @ symbol before cursor
          let mentionStart = text.lastIndexOf('@', cursorPos - 1);
          console.log('Mention start position:', mentionStart, 'cursor pos:', cursorPos);

          if (mentionStart !== -1 && (mentionStart === 0 || /\s/.test(text[mentionStart - 1]))) {
            const mentionText = text.substring(mentionStart + 1, cursorPos);
            console.log('Mention text found:', mentionText);

            // Check if we're still in mention mode (no space after @)
            if (!mentionText.includes(' ') && !mentionText.includes('\n')) {
              currentMentionQuery = mentionText;
              mentionStartPos = mentionStart;
              console.log('Triggering mention with query:', mentionText);
              fetchAndShowMentionSuggestions(mentionText);
            } else {
              console.log('Mention text contains space, hiding dropdown');
              hideMentionDropdown();
            }
          } else {
            console.log('No valid mention found, hiding dropdown');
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
          console.log('fetchAndShowMentionSuggestions called with query:', query);

          const currentCardId = getCurrentCardId();
          const currentBoardId = getCurrentBoardId();

          console.log('Current card ID:', currentCardId, 'Board ID:', currentBoardId);

          // Build URL with proper parameters
          const url = new URL('/boards/members', window.location.origin);
          if (query) url.searchParams.append('query', query);
          if (currentBoardId) url.searchParams.append('board_id', currentBoardId);

          console.log('Fetching users from:', url.toString());

          fetch(url)
            .then(response => {
              console.log('Response status:', response.status);
              if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
              }
              return response.json();
            })
            .then(data => {
              console.log('Received data:', data);
              availableUsers = data.users || data || [];
              console.log('Available users:', availableUsers);

              if (availableUsers.length > 0) {
                showMentionDropdown(availableUsers);
              } else {
                // If no users found, show message
                console.log('No users found, showing no users message');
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
          console.log('Mention dropdown shown with', users.length, 'users');
        }

        function positionMentionDropdown() {
          // Dropdown is already positioned with CSS (top: 100%, left: 0, right: 0)
          // Just ensure it has the right width to match the input
          const inputGroup = commentInput.parentElement;
          mentionDropdown.style.width = inputGroup.offsetWidth + 'px';

          console.log('Dropdown width set to match input group:', inputGroup.offsetWidth);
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
    });
</script>

<style>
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

    /* Mention dropdown styling */
    .mention-dropdown {
        background: white;
        border: 1px solid #e9ecef;
        border-radius: 8px;
        box-shadow: 0 8px 24px rgba(0, 0, 0, 0.15);
        max-height: 300px;
        overflow: visible;
        min-width: 300px;
        font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
        margin-top: 5px;
    }

    .mention-header {
        padding: 8px 16px;
        border-bottom: 1px solid #e9ecef;
        background-color: #f8f9fa;
        border-radius: 8px 8px 0 0;
    }

    .mention-list {
        max-height: 250px;
        overflow-y: auto;
        overflow-x: hidden;
    }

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
        height: 95vh !important;
        max-height: 95vh !important;
    }

    .modal-content {
        height: 100% !important;
        display: flex !important;
        flex-direction: column !important;
    }

    .modal-body {
        flex: 1 !important;
        overflow: hidden !important;
        display: flex !important;
        flex-direction: column !important;
    }

    .modal-body .row {
        flex: 1 !important;
        margin: 0 !important;
    }

    .modal-body .row .col-md-7,
    .modal-body .row .col-md-5 {
        height: 100% !important;
        display: flex !important;
        flex-direction: column !important;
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

      // Function to refresh a single comment
      function refreshComment(commentId) {
        console.log('Refreshing comment:', commentId);

        const currentCardId=window.currentCardId || document.getElementById('cardTitle')?.getAttribute('data-card-id');
        if ( !currentCardId) return;

        // Get comment element
        const commentElement=document.querySelector(`.comment-item[data-comment-id="${commentId}"]`);
        if ( !commentElement) return;

        // Fetch latest comment data
        fetch(`/boards/card-data/$ {
            currentCardId
          }

          `, {

          method: 'GET',
          headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
          }

        }).then(response=> response.json()).then(data=> {
          if (data.success && data.data.comments) {
            const updatedComment=data.data.comments.find(c=> c.id==commentId);

            if (updatedComment) {
              // Update reactions in the existing comment element
              updateCommentReactions(commentElement, updatedComment.reactions || []);
            }
          }

        }).catch(error=> {
          console.error('Error refreshing comment:', error);
        });
      }

      // Function to update reactions display for a specific comment
      function updateCommentReactions(commentElement, reactions) {
        const commentBubble=commentElement.querySelector('.comment-bubble');
        if ( !commentBubble) return;

        // Remove existing reactions container
        const existingReactions=commentBubble.querySelector('.comment-reactions');

        if (existingReactions) {
          existingReactions.remove();
        }

        // Add new reactions if any
        if (reactions && reactions.length > 0) {
          const reactionsContainer=document.createElement('div');
          reactionsContainer.className = 'comment-reactions';

          reactions.forEach(reaction=> {
              const reactionItem=document.createElement('div');

              reactionItem.className=`reaction-item $ {
                reaction.user_reacted ? 'user-reacted' : ''
              }

              `;
              reactionItem.dataset.emoji=reaction.emoji;

              reactionItem.innerHTML=` <span class="reaction-emoji">$ {
                reaction.emoji
              }

              </span> <span class="reaction-count">$ {
                reaction.count
              }

              </span> `;

              reactionsContainer.appendChild(reactionItem);
            });

          // Insert before comment actions
          const commentContent=commentBubble.querySelector('.comment-content');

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
        if (typeof initializeScrollAnimations === 'function') {
            initializeScrollAnimations();
        }
        if (typeof initializeHoverEffects === 'function') {
            initializeHoverEffects();
        }
    });

    // Re-initialize when new card is opened
    function initializeCardCommentSystem(cardId) {
        // Load comments and activities for the card
        if (typeof loadCardCommentsAndActivities === 'function') {
            loadCardCommentsAndActivities(cardId);
        }
        
        // Reinitialize all systems
        setTimeout(() => {
            if (typeof initializeReplyAndReactionSystem === 'function') {
                initializeReplyAndReactionSystem();
            }
        }, 100);
    }

    // Enhanced notification function for better user feedback
    function showCommentNotification(type, message, duration = 3000) {
        if (window.notificationManager) {
            switch(type) {
                case 'success':
                    notificationManager.success(message);
                    break;
                case 'error':
                    notificationManager.error(message);
                    break;
                case 'warning':
                    notificationManager.warning(message);
                    break;
                case 'info':
                    notificationManager.info(message);
                    break;
                default:
                    notificationManager.info(message);
            }
        } else {
            // Fallback notification system
            const notification = document.createElement('div');
            notification.className = `alert alert-${type} position-fixed`;
            notification.style.cssText = `
                top: 20px; 
                right: 20px; 
                z-index: 9999; 
                max-width: 300px;
                animation: slideInRight 0.3s ease-out;
            `;
            notification.textContent = message;
            document.body.appendChild(notification);
            
            setTimeout(() => {
                notification.style.animation = 'slideOutRight 0.3s ease-in';
                setTimeout(() => notification.remove(), 300);
            }, duration);
        }
    }

    // Make notification function globally accessible
    window.showCommentNotification = showCommentNotification;

    // Add slide animations for fallback notifications
    const styleSheet = document.createElement('style');
    styleSheet.textContent = `
        @keyframes slideInRight {
            from { transform: translateX(100%); opacity: 0; }
            to { transform: translateX(0); opacity: 1; }
        }
        @keyframes slideOutRight {
            from { transform: translateX(0); opacity: 1; }
            to { transform: translateX(100%); opacity: 0; }
        }
    `;
    document.head.appendChild(styleSheet);
</style>
