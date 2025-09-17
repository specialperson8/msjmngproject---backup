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
            <div class="dropdown">
              <button type="button" class="btn btn-outline-primary btn-sm mt-3 dropdown-toggle" id="cardMembersDropdownBtn" data-bs-toggle="dropdown" aria-expanded="false">
                <i class="fas fa-user-plus me-1"></i> Add
              </button>
              <div class="dropdown-menu p-3" aria-labelledby="cardMembersDropdownBtn" style="width: 300px;" data-bs-auto-close="outside">
                <div class="mb-3">
                  <input type="text" class="form-control form-control" id="cardMemberSearch" placeholder="Search members">
                </div>
                <div class="mb-3">
                  <h6 class="text-dark mb-2">Selected members</h6>
                  <div id="cardBoardMembers">
                    <p class="text-muted mb-0 text-center py-2">No members</p>
                  </div>
                </div>
                <div>
                  <h6 class="text-dark mb-2">Available board members</h6>
                  <div id="cardAvailableUsers">
                    <div class="text-center py-2">
                      <small class="text-muted">Loading members...</small>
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
</style>
