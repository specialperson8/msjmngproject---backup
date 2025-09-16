@extends('layouts.app', ['class' => 'g-sidenav-show bg-gray-100'])

@section('content')
  @include('layouts.navbars.auth.topnav', ['title' => ''])
  @include('components.search')
  <div class="container-fluid py-4">
    <div class="row">
      <div class="col-12">
        <div class="board rounded-lg border-0">
          <div class="board-header px-4 py-3 border-0">
            <div class="d-flex justify-content-between align-items-center">
              <h6 class="board-title-display">{{ $board->title }}</h6>
              <input type="text" class="d-none board-title-input" value="{{ $board->title }}" data-board-id="{{ $board->id }}" onblur="updateBoardTitle(this)" onkeydown="handleBoardTitleKeydown(event, this)">
              <div class="action-buttons">
                <button class="action-btn" title="Archive">
                  <i class="fas fa-archive"></i>
                </button>
                <button class="action-btn" title="Filter">
                  <i class="fas fa-filter"></i>
                </button>
                <button class="action-btn" title="Members">
                  <i class="fas fa-users"></i>
                </button>
              </div>
            </div>
          </div>
          <div class="board-body p-0 {{ $board->image_path ?? 'bg-gradient-primary' }}">
            <div class="kanban-columns">

              {{-- Dynamic Lists from Database --}}
              @forelse($lists as $list)
                <div class="kanban-column" data-list-id="{{ $list->id }}" data-board-id="{{ $board->id }}">
                  <div class="column-container">
                    <div class="column-header">
                      <p class="column-title-display">{{ $list->title }}</p>
                      <input type="text" class="d-none column-title-input column-title-edit" value="{{ $list->title }}" data-list-id="{{ $list->id }}" onblur="updateListTitle(this)" onkeydown="handleListTitleKeydown(event, this)">
                      <i class="fas fa-ellipsis-h"></i>
                    </div>
                    <div id="list-{{ $list->id }}-cards" class="cards-container" data-list-id="{{ $list->id }}">

                      {{-- Dynamic Cards for this List --}}
                      @foreach ($cards_by_list[$list->id] ?? [] as $card)
                        @php
                          // Determine card border color based on due date
                          $borderColor = 'blue';
                          if ($card->due_date) {
                              $dueDate = \Carbon\Carbon::parse($card->due_date);
                              $now = \Carbon\Carbon::now();
                              $daysUntilDue = $now->diffInDays($dueDate, false);

                              // If due date is within 7 days from now (or overdue), make it red
                              if ($daysUntilDue <= 7) {
                                  $borderColor = 'red';
                              }
                          }
                        @endphp

                        <div class="task-card" data-task-id="{{ $card->id }}" data-list-id="{{ $list->id }}">
                          <div class="task-card-border task-card-border-{{ $borderColor }}"></div>
                          <div class="task-card-content">
                            <div class="task-user">{{ $card->user_create }}</div>
                            <div class="task-title">{{ $card->title }}</div>
                            <div class="task-bottom">
                              @if ($card->due_date)
                                <div class="task-date">
                                  <i class="far fa-clock"></i>
                                  <span>{{ \Carbon\Carbon::parse($card->due_date)->format('d M y') }}</span>
                                </div>
                              @endif
                              <div class="task-stats">
                                @if (isset($card->comments_count) && $card->comments_count > 0)
                                  <div class="task-stat-item">
                                    <i class="far fa-comments"></i>
                                    <span>{{ $card->comments_count }}</span>
                                  </div>
                                @endif
                                @if (isset($card->attachments_count) && $card->attachments_count > 0)
                                  <div class="task-stat-item">
                                    <i class="fas fa-paperclip"></i>
                                    <span>{{ $card->attachments_count }}</span>
                                  </div>
                                @endif
                              </div>
                            </div>
                          </div>
                        </div>
                      @endforeach

                      {{-- Add Card Button --}}
                      <div class="add-card" onclick="openCreateCardModal({{ $list->id }})">
                        <small class="add-card-text"><i class="fas fa-plus me-2"></i>Add new card</small>
                      </div>
                    </div>
                  </div>
                </div>
              @empty
              @endforelse

              {{-- Add New List Column (Always visible) --}}
              <div class="kanban-column">
                <div class="add-list" id="add-list-btn" onclick="addNewList()">
                  <div class="add-list-content">
                    <small class="add-list-text"><i class="fas fa-plus me-2"></i>Add another list</small>
                  </div>
                </div>
                <div class="add-list-form" id="add-list-form" style="display: none;">
                  <div class="form-container">
                    <input type="text" id="list-title-input" class="list-title-input" placeholder="Enter list title..." autocomplete="off">
                    <div class="form-actions">
                      <button type="button" class="btn-add-list" onclick="createNewList()">Add List</button>
                      <button type="button" class="btn-cancel-list" onclick="cancelAddList()">×</button>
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

  @include('pages.boards.modals.add-card')
  @include('pages.boards.modals.view-card')
@endsection

@push('css')
  <style>
    /* Main Board Styling - Rounded Container */
    .board.rounded-lg {
      border-radius: 12px !important;
      box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
      border: none;
      overflow: visible;
      position: relative;
      z-index: 1;
    }

    /* Board Header Equal Margins */
    .board-header {
      border-bottom: 1px solid rgba(0, 0, 0, 0.05);
      background: #fff;
      border-top-left-radius: 15px;
      border-top-right-radius: 15px;
      position: relative;
      z-index: 2;
    }

    /* Board Body - Handle overflow properly */
    .board-body {
      overflow: visible;
      border-bottom-left-radius: 15px;
      border-bottom-right-radius: 15px;
      position: relative;
      z-index: 1;
    }

    .board-header .d-flex {
      height: 32px;
      display: flex;
      align-items: center;
    }

    .board-header h6 {
      line-height: 1.2;
      margin: 0;
    }

    /* Action Buttons Styling */
    .action-buttons {
      display: flex;
      gap: 5px;
      align-items: center;
    }

    .action-btn {
      display: flex;
      align-items: center;
      justify-content: center;
      width: 36px;
      height: 36px;
      border: 0px solid #e9ecef;
      background: #ffffff;
      border-radius: 8px;
      font-size: 14px;
      cursor: pointer;
    }

    .action-btn:hover {
      background: #e9ecef;
      transition: all 0.2s ease;
    }

    /* Semi-transparent Scrollbar - Enhanced for Full Width */
    .kanban-columns::-webkit-scrollbar {
      height: 8px;
    }

    .kanban-columns::-webkit-scrollbar-track {
      background: rgba(241, 243, 244, 0.4);
      border-radius: 4px;
    }

    .kanban-columns::-webkit-scrollbar-thumb {
      background: rgba(52, 71, 103, 0.3);
      border-radius: 4px;
    }

    .kanban-columns::-webkit-scrollbar-thumb:hover {
      background: rgba(52, 71, 103, 0.5);
      transition: background 0.2s ease;
    }

    /* Firefox scrollbar */
    .kanban-columns {
      scrollbar-width: thin;
      scrollbar-color: rgba(52, 71, 103, 0.3) rgba(241, 243, 244, 0.4);
    }

    /* Ensure body and html don't have unwanted margins */
    body,
    html {
      /* Allow horizontal overflow for board content */
    }

    /* Kanban Board Styles */
    .kanban-column {
      min-width: 320px;
      flex-shrink: 0;
      width: 320px;
    }

    .column-container {
      background: #f8f9fa;
      border-radius: 8px;
      padding: 12px;
      border: 1px solid #e9ecef;
      box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
      height: fit-content;
      display: flex;
      flex-direction: column;
      position: relative;
      z-index: 1;
    }

    .column-header {
      cursor: pointer;
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 8px;
      padding-bottom: 6px;
      flex-shrink: 0;
    }

    .column-title-display {
      border: 1px solid transparent;
      background: transparent;
      font-size: 14px;
      font-weight: 600;
      color: #344767;
      letter-spacing: 0.025em;
      outline: none;
      width: 100%;
      border-radius: 6px;
      margin: 1px 7px;
    }

    .column-title-input {
      border: 1px solid transparent;
      background: transparent;
      font-size: 14px;
      font-weight: 600;
      color: #344767;
      letter-spacing: 0.025em;
      outline: none;
      width: 100%;
      border-radius: 6px;
      box-sizing: border-box;
      resize: none;
      margin: 0 5px;
    }

    .column-title-input:focus {
      border: 1px solid #1e8c94;
      background: #fff;
    }

    /* Cards container grows with content */
    .cards-container {
      display: flex;
      flex-direction: column;
    }

    .board-title-display {
      cursor: pointer;
      border: 1px solid transparent;
      background: transparent;
      font-size: 16px;
      font-weight: bolder;
      color: #344767;
      letter-spacing: 0.025em;
      outline: none;
      width: auto;
      border-radius: 6px;
    }

    .board-title-input {
      border: 1px solid transparent;
      background: transparent;
      font-size: 16px;
      font-weight: bolder;
      color: #344767;
      letter-spacing: 0.025em;
      outline: none;
      width: auto;
      border-radius: 6px;
      box-sizing: border-box;
      resize: none;
    }

    .board-title-input:focus {
      border: 1px solid #1e8c94;
      background: #fff;
    }

    .kanban-columns {
      display: flex;
      gap: 16px;
      overflow-x: auto;
      overflow-y: visible;
      padding: 16px;
      min-height: calc(100vh - 180px);
      width: 100%;
      border-bottom-left-radius: 12px;
      border-bottom-right-radius: 12px;
      position: relative;
      z-index: 1;
    }

    .add-card,
    .add-list {
      cursor: pointer;
      border: 2px dashed #dee2e6;
      background-color: #ffffff;
      border-radius: 8px;
      text-align: center;
      padding: 5px;
      order: 999;
    }

    .add-card:hover,
    .add-list:hover {
      background-color: #f8f9fa;
      border-color: #6c757d;
      transition: all 0.2s ease;
    }

    /* Task Card Design */
    .task-card {
      background: #ffffff;
      border-radius: 8px;
      overflow: hidden;
      margin-bottom: 12px;
      cursor: pointer;
      box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
      position: relative;
      order: 1;
    }

    .task-card:hover {
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
      transition: all 0.2s ease;
    }

    .task-card-border {
      height: 15px;
      width: 100%;
    }

    .task-card-border-red {
      background: #FF4D4F;
    }

    .task-card-border-blue {
      background: #1890FF;
    }

    .task-card-border-green {
      background: #52C41A;
    }

    .task-card-border-orange {
      background: #FA8C16;
    }

    .task-card-content {
      padding: 16px;
    }

    .task-user {
      font-size: 11px;
      font-weight: 600;
      color: #8C8C8C;
      text-transform: uppercase;
      letter-spacing: 0.5px;
      margin-bottom: 8px;
    }

    .task-title {
      font-size: 14px;
      font-weight: 500;
      color: #262626;
      line-height: 1.4;
      margin-bottom: 16px;
    }

    .task-bottom {
      display: flex;
      justify-content: space-between;
      align-items: center;
    }

    .task-date {
      display: flex;
      align-items: center;
      font-size: 12px;
      color: #8C8C8C;
    }

    .task-date i {
      margin-right: 6px;
      font-size: 11px;
    }

    .task-stats {
      display: flex;
      gap: 16px;
    }

    .task-stat-item {
      display: flex;
      align-items: center;
      gap: 4px;
      font-size: 12px;
      color: #8C8C8C;
    }

    .task-stat-item i {
      font-size: 11px;
    }

    /* Add List Form Styles */
    .add-list-form {
      min-width: 320px;
      flex-shrink: 0;
      width: 320px;
    }

    .form-container {
      background: #f8f9fa;
      border-radius: 8px;
      padding: 10px;
      border: 1px solid #e9ecef;
      box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
    }

    .list-title-input {
      width: 100%;
      padding: 4px 7px;
      border: 2px solid #dee2e6;
      border-radius: 6px;
      font-size: 14px;
      font-weight: 500;
      background: #ffffff;
      margin-bottom: 12px;
      outline: none;
    }

    .list-title-input:focus {
      border-color: #1e8c94;
      box-shadow: 0 0 0 3px rgba(0, 123, 255, 0.1);
      transition: border-color 0.2s ease;
    }

    .form-actions {
      display: flex;
      align-items: center;
      gap: 8px;
    }

    .btn-add-list {
      background: #1e8c94;
      color: white;
      border: none;
      padding: 8px 16px;
      border-radius: 6px;
      font-size: 14px;
      font-weight: 500;
      cursor: pointer;
    }

    .btn-add-list:hover {
      background: #1c747a;
      transition: background-color 0.2s ease;
    }

    .btn-cancel-list {
      background: #f8f9fa;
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

    .btn-cancel-list:hover {
      background: #e9ecef;
      transition: background-color 0.2s ease;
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

    /* SortableJS Styles */
    .sortable-ghost {
      opacity: 0.4;
      background: #f8f9fa;
      border-radius: 8px;
    }

    .sortable-chosen {
      z-index: 999;
    }

    .sortable-drag {
      /*  */
    }

    .kanban-column.sortable-ghost {
      height: fit-content;
      min-height: unset;
    }

    .kanban-column.sortable-chosen {
      height: fit-content;
      min-height: unset;
    }
  </style>
@endpush

@push('js')
  <script src="https://cdn.jsdelivr.net/npm/sortablejs@latest/Sortable.min.js"></script>
  <script>
    // Make board ID available to JavaScript
    const BOARD_ID = {{ $board->id }};

    // Add new list function
    function addNewList() {
      const addListBtn = document.getElementById('add-list-btn');
      const addListForm = document.getElementById('add-list-form');
      const listTitleInput = document.getElementById('list-title-input');

      // Hide the add list button and show the form
      addListBtn.style.display = 'none';
      addListForm.style.display = 'block';

      // Focus on the input field
      setTimeout(() => {
        listTitleInput.focus();
      }, 100);
    }

    // Function to create a new list
    function createNewList() {
      const listTitleInput = document.getElementById('list-title-input');
      const title = listTitleInput.value.trim();

      if (title === '') {
        alert('Please enter a list title');
        listTitleInput.focus();
        return;
      }

      // Disable the button to prevent double submission
      const addButton = document.querySelector('.btn-add-list');
      addButton.disabled = true;
      addButton.textContent = 'Creating...';

      // Send AJAX request to create the list  
      // Based on the routing pattern: /{page}/{action}/{id} becomes boards/store/{board_id}
      const pathParts = window.location.pathname.split('/');
      const boardId = pathParts[pathParts.length - 1]; // Get the board ID from URL
      const createListUrl = '/boards'; // POST to /boards (which goes to store action)

      fetch(createListUrl, {
          method: 'POST',
          headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
          },
          body: JSON.stringify({
            list_title: title,
            board_id: boardId
          })
        })
        .then(response => response.json())
        .then(data => {
          if (data.success) {
            // Create new column HTML
            const newColumnHTML = `
            <div class="kanban-column" data-list-id="${data.list.id}" data-board-id="${data.list.board_id}">
              <div class="column-container">
                <div class="column-header">
                  <p class="column-title-display">${data.list.title}</p>
                  <input type="text" class="d-none column-title-input column-title-edit" value="${data.list.title}" data-list-id="${data.list.id}" onblur="updateListTitle(this)" onkeydown="handleListTitleKeydown(event, this)">
                  <i class="fas fa-ellipsis-h"></i>
                </div>
                <div id="list-${data.list.id}-cards" class="cards-container" data-list-id="${data.list.id}">
                  <div class="add-card" onclick="openCreateCardModal(${data.list.id})">
                    <small class="add-card-text"><i class="fas fa-plus me-2"></i>Add new card</small>
                  </div>
                </div>
              </div>
            </div>
          `;

            // Insert the new column before the "Add List" column
            const addListColumn = document.querySelector('.kanban-column:last-child');
            addListColumn.insertAdjacentHTML('beforebegin', newColumnHTML);

            // Reset the form and show success
            cancelAddList();
            console.log('List created successfully:', data.list);

            // Update the add list button text
            updateAddListButtonText();

            // Re-initialize sortable for the new list
            reinitializeSortableAfterListAdd();
          } else {
            alert('Failed to create list: ' + (data.message || 'Unknown error'));
          }
        })
        .catch(error => {
          console.error('Error creating list:', error);
          alert('Error creating list. Please try again.');
        })
        .finally(() => {
          // Re-enable the button
          addButton.disabled = false;
          addButton.textContent = 'Add List';
        });
    }

    // Function to cancel adding a new list
    function cancelAddList() {
      const addListBtn = document.getElementById('add-list-btn');
      const addListForm = document.getElementById('add-list-form');
      const listTitleInput = document.getElementById('list-title-input');

      // Clear the input
      listTitleInput.value = '';

      // Hide the form and show the add button
      addListForm.style.display = 'none';
      addListBtn.style.display = 'block';
    }

    // Handle click vs drag on column title input
    document.addEventListener('DOMContentLoaded', function() {
      document.querySelectorAll('.column-title-input').forEach(function(input) {
        let isDragging = false;
        let dragThreshold = 5; // px
        let startX, startY, timer;

        input.addEventListener('mousedown', function(e) {
          isDragging = false;
          startX = e.clientX;
          startY = e.clientY;

          // Only focus after mouseup if not dragging
          timer = setTimeout(() => {}, 200); // Optional: can use for long-press if needed
        });

        input.addEventListener('mousemove', function(e) {
          if (typeof startX === 'number' && typeof startY === 'number') {
            if (Math.abs(e.clientX - startX) > dragThreshold || Math.abs(e.clientY - startY) > dragThreshold) {
              isDragging = true;
            }
          }
        });

        input.addEventListener('mouseup', function(e) {
          clearTimeout(timer);
          if (!isDragging) {
            // Only focus if it was a click, not a drag
            input.focus();
          }
          isDragging = false;
          startX = startY = undefined;
        });

        // Prevent focusing on click if it was a drag
        input.addEventListener('click', function(e) {
          if (isDragging) {
            e.preventDefault();
          }
        });
      });
    });

    // Handle Enter key in the input field
    document.addEventListener('DOMContentLoaded', function() {
      const listTitleInput = document.getElementById('list-title-input');

      listTitleInput.addEventListener('keypress', function(e) {
        if (e.key === 'Enter') {
          createNewList();
        } else if (e.key === 'Escape') {
          cancelAddList();
        }
      });

      // Update add list button text based on existing lists
      updateAddListButtonText();

      // Add event listener for create card button
      const createCardBtn = document.getElementById('createCardBtn');
      if (createCardBtn) {
        createCardBtn.addEventListener('click', createCard);
      }

      // Initialize card member selection functionality
      initializeCardMemberSelection();

      // Initialize view card member selection functionality
      initializeViewCardMemberSelection();

      // Initialize auto-save for view card modal
      initializeViewCardAutoSave();
    });

    // Function to update the add list button text
    function updateAddListButtonText() {
      const addListText = document.querySelector('.add-list-text');
      const existingLists = document.querySelectorAll('.kanban-column .column-container:not(.empty-board-message)');

      if (addListText) {
        if (existingLists.length === 0) {
          addListText.innerHTML = '<i class="fas fa-plus me-2"></i>Add your first list';
        } else {
          addListText.innerHTML = '<i class="fas fa-plus me-2"></i>Add another list';
        }
      }
    }

    // Function to open the create card modal
    function openCreateCardModal(listId) {
      const modal = new bootstrap.Modal(document.getElementById('createCardModal'));

      // Store the list ID for later use when creating the card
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

    // Function to create a new card
    function createCard() {
      const modal = document.getElementById('createCardModal');
      const listId = modal.getAttribute('data-list-id');
      const title = document.getElementById('cardTitleInput').value.trim();
      const dueDate = document.getElementById('cardDueDateInput').value;
      const description = document.getElementById('cardDescriptionInput').value.trim();
      const memberIds = document.getElementById('cardSelectedMemberIds').value;

      // Validation
      if (!title) {
        alert('Card title is required!');
        return;
      }

      // Disable the create button to prevent double submission
      const createBtn = document.getElementById('createCardBtn');
      const originalText = createBtn.innerHTML;
      createBtn.disabled = true;
      createBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i> Creating...';

      // Send AJAX request to create card
      const createUrl = '/boards';

      fetch(createUrl, {
          method: 'POST',
          headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
          },
          body: JSON.stringify({
            card_title: title, // Changed to match controller validation
            list_id: listId,
            title: title,
            due_date: dueDate || null,
            description: description || null,
            member_ids: memberIds || null
          })
        })
        .then(response => response.json())
        .then(data => {
          if (data.success) {
            // Close modal
            const modalInstance = bootstrap.Modal.getInstance(modal);
            modalInstance.hide();

            // Reload the page to show the new card
            window.location.reload();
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

    // Initialize card member selection functionality
    function initializeCardMemberSelection() {
      // Get users data from board (you'll need to pass this from controller)
      let cardAvailableUsers = @json($available_users ?? []);
      let cardSelectedMembers = [];

      // Load users when dropdown is shown (Bootstrap event)
      const cardMembersDropdown = document.getElementById('cardMembersDropdownBtn');
      if (cardMembersDropdown) {
        cardMembersDropdown.addEventListener('shown.bs.dropdown', function() {
          renderCardAvailableUsers();
        });

        // Also render on click as fallback
        cardMembersDropdown.addEventListener('click', function() {
          setTimeout(() => {
            renderCardAvailableUsers();
          }, 100);
        });

        // Prevent dropdown from closing when clicking inside it
        const dropdownMenu = document.querySelector('#cardMembersDropdownBtn + .dropdown-menu');
        if (dropdownMenu) {
          dropdownMenu.addEventListener('click', function(e) {
            e.stopPropagation();
          });
        }

        // Add click handlers to HTML-rendered users (fallback for any remaining HTML users)
        document.addEventListener('click', function(e) {
          if (e.target.closest('#cardAvailableUsers .user-item')) {
            const userItem = e.target.closest('.user-item');
            const userId = parseInt(userItem.dataset.userId);
            const user = cardAvailableUsers.find(u => u.id === userId);

            if (user && !cardSelectedMembers.some(member => member.id === userId)) {
              // Add to selected
              cardSelectedMembers.push(user);
              renderCardAvailableUsers();
              renderCardSelectedMembers();
              updateCardMemberHiddenInput();
            }
          }
        });
      }

      // Render available users list (only show non-selected users)
      function renderCardAvailableUsers() {
        const container = document.getElementById('cardAvailableUsers');

        // Filter out already selected users
        const unselectedUsers = cardAvailableUsers.filter(user =>
          !cardSelectedMembers.some(member => member.id === user.id)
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
            const user = cardAvailableUsers.find(u => u.id === userId);

            // Add to selected
            cardSelectedMembers.push(user);

            renderCardAvailableUsers();
            renderCardSelectedMembers();
            updateCardMemberHiddenInput();
          });
        });
      }

      // Render selected members display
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
          boardMembersContainer.innerHTML = '<p class="text-muted mb-0 text-center py-2">No members</p>';
          return;
        }

        // Update selected members display with hover functionality
        const selectedItems = cardSelectedMembers.map(member => `
          <div class="selected-member-item" data-user-id="${member.id}">
            <img src="${member.image}" alt="${member.name}" class="selected-member-avatar">
          </div>
        `).join('');

        container.innerHTML = selectedItems;

        // Update board members section in dropdown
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

        // Add click handlers for entire member item in dropdown
        boardMembersContainer.querySelectorAll('.selected-member-dropdown-item').forEach(item => {
          item.addEventListener('click', function(e) {
            const userId = parseInt(this.dataset.userId);
            cardSelectedMembers = cardSelectedMembers.filter(member => member.id !== userId);
            renderCardAvailableUsers();
            renderCardSelectedMembers();
            updateCardMemberHiddenInput();
          });
        });

        // Keep the remove button handlers for backwards compatibility
        container.querySelectorAll('.remove-member-btn').forEach(btn => {
          btn.addEventListener('click', function(e) {
            e.stopPropagation();
            const userId = parseInt(this.dataset.userId);
            cardSelectedMembers = cardSelectedMembers.filter(member => member.id !== userId);
            renderCardAvailableUsers();
            renderCardSelectedMembers();
            updateCardMemberHiddenInput();
          });
        });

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

      // Search functionality (only search through available users)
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

      // Reset members when modal is closed
      document.getElementById('createCardModal').addEventListener('hidden.bs.modal', function() {
        cardSelectedMembers = [];
        renderCardSelectedMembers();
        updateCardMemberHiddenInput();
        document.getElementById('cardMemberSearch').value = '';
      });
    }

    // Initialize view card member selection functionality
    function initializeViewCardMemberSelection() {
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
    function initializeViewCardAutoSave() {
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
    // Task card click handler
    document.addEventListener('click', function(e) {
      const taskCard = e.target.closest('.task-card');
      if (taskCard) {
        const taskId = taskCard.dataset.taskId;
        if (taskId) {
          openViewCardModal(taskId);
        }
      }
    });

    // Initialize SortableJS for drag and drop
    // Store Sortable instance for kanban columns globally
    let kanbanColumnsSortable = null;

    function initializeSortable() {
      const cardContainers = document.querySelectorAll('.cards-container');

      cardContainers.forEach(container => {
        new Sortable(container, {
          group: 'cards',
          draggable: '.task-card',
          ghostClass: 'sortable-ghost',
          chosenClass: 'sortable-chosen',
          dragClass: 'sortable-drag',
          filter: '.add-card',
          preventOnFilter: false,

          // Keep add-card button at bottom during drag operations
          onMove: function(evt, originalEvent) {
            const addCard = evt.to.querySelector('.add-card');
            if (addCard && evt.related !== addCard) {
              evt.to.appendChild(addCard);
            }
            return true;
          },

          onEnd: function(evt) {
            const addCard = evt.to.querySelector('.add-card');
            if (addCard) {
              evt.to.appendChild(addCard);
            }

            const cardId = evt.item.dataset.taskId;
            const oldListId = evt.from.dataset.listId;
            const newListId = evt.to.dataset.listId;
            const newPosition = evt.newIndex;

            console.log('Card moved:', {
              cardId: cardId,
              fromList: oldListId,
              toList: newListId,
              newPosition: newPosition
            });

            updateCardPosition(cardId, newListId, newPosition);
          }
        });
      });

      const columnsContainer = document.querySelector('.kanban-columns');
      if (columnsContainer) {
        kanbanColumnsSortable = new Sortable(columnsContainer, {
          group: 'lists',
          draggable: '.kanban-column',
          handle: '.column-header',
          ghostClass: 'sortable-ghost',
          chosenClass: 'sortable-chosen',
          dragClass: 'sortable-drag',
          filter: '.add-list-form, .add-list',
          preventOnFilter: false,

          onMove: function(evt, originalEvent) {
            const addListBtn = evt.to.querySelector('.add-list');

            if (addListBtn) {
              const addListColumn = addListBtn.closest('.kanban-column');
              if (evt.related === addListColumn && evt.willInsertAfter) {
                return false;
              }
              if (!evt.related) {
                return false;
              }
            }

            return true;
          },

          onEnd: function(evt) {
            const movedColumn = evt.item;
            const listId = movedColumn.getAttribute('data-list-id');
            const newBoardId = movedColumn.closest('.kanban-columns').getAttribute('data-board-id') || movedColumn.getAttribute('data-board-id');

            const allColumns = Array.from(evt.to.querySelectorAll('.kanban-column'));
            const addListColumn = allColumns.find(col => col.querySelector('.add-list'));
            const columnsWithoutAdd = allColumns.filter(col => col !== addListColumn);
            const newPosition = columnsWithoutAdd.indexOf(movedColumn);

            if (addListColumn && addListColumn.parentNode) {
              addListColumn.parentNode.appendChild(addListColumn);
            }

            console.log('List moved:', {
              listId: listId,
              toBoard: newBoardId,
              newPosition: newPosition
            });

            updateListPosition(listId, newBoardId, newPosition);
          }
        });
      }
    }

    // Function to update card position via AJAX
    function updateCardPosition(cardId, newListId, newPosition) {
      console.log('Updating card position:', {
        cardId: cardId,
        newListId: newListId,
        newPosition: newPosition
      });

      // Use the correct route pattern: /{page}/{action}
      const updateUrl = '/boards/update';

      fetch(updateUrl, {
          method: 'PUT',
          headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
          },
          body: JSON.stringify({
            card_id: cardId,
            list_id: newListId,
            position: newPosition,
            action: 'move_card'
          })
        })
        .then(response => {
          console.log('Response status:', response.status);
          return response.json();
        })
        .then(data => {
          console.log('Server response:', data);
          if (data.success) {
            console.log('Card position updated successfully');
          } else {
            console.error('Failed to update card position:', data.message);
            // Optionally reload the page or revert the change
          }
        })
        .catch(error => {
          console.error('Error updating card position:', error);
          // Optionally reload the page or show error message
        });
    }

    function updateListPosition(listId, boardId, newPosition) {
      const updateUrl = '/boards/update';

      fetch(updateUrl, {
          method: 'PUT',
          headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
          },
          body: JSON.stringify({
            action: 'move_list',
            list_id: listId,
            board_id: boardId,
            position: newPosition
          })
        })
        .then(response => response.json())
        .then(data => {
          if (data.success) {
            console.log('List position updated successfully');
          } else {
            console.error('Failed to update list position:', data.message);
            // Optionally revert UI or show error
          }
        })
        .catch(error => {
          console.error('Error updating list position:', error);
          // Optionally revert UI or show error
        });
    }

    // Initialize sortable when page loads and after DOM changes
    document.addEventListener('DOMContentLoaded', function() {
      initializeSortable();
    });

    // Inline edit for list title: toggle between <p> and <input>
    document.addEventListener('DOMContentLoaded', function() {
      document.querySelectorAll('.kanban-column').forEach(function(column) {
        const p = column.querySelector('.column-title-display');
        const input = column.querySelector('.column-title-edit');
        if (!p || !input) return;

        // Show input, hide p, and disable drag
        function activateEdit() {
          p.classList.add('d-none');
          input.classList.remove('d-none');
          input.value = p.textContent;
          input.focus();
          input.select();
          if (kanbanColumnsSortable) kanbanColumnsSortable.option('disabled', true);
        }

        // Show p, hide input, and re-enable drag
        function deactivateEdit(save) {
          input.classList.add('d-none');
          p.classList.remove('d-none');
          if (kanbanColumnsSortable) kanbanColumnsSortable.option('disabled', false);
          if (save) {
            const newTitle = input.value.trim();
            if (newTitle && newTitle !== p.textContent) {
              p.textContent = newTitle;
              updateListTitle(input); // Save via AJAX
            } else {
              input.value = p.textContent;
            }
          } else {
            input.value = p.textContent;
          }
        }

        p.addEventListener('click', function(e) {
          activateEdit();
        });

        input.addEventListener('blur', function(e) {
          deactivateEdit(true);
        });

        input.addEventListener('click', function(e) {
          e.stopPropagation();
        });
      });
    });

    // Handle Enter/Escape for list title input
    function handleListTitleKeydown(event, inputElement) {
      if (event.key === 'Enter') {
        event.preventDefault();
        inputElement.blur(); // triggers save
      } else if (event.key === 'Escape') {
        // Cancel edit, revert value
        const column = inputElement.closest('.kanban-column');
        const p = column.querySelector('.column-title-display');
        inputElement.value = p.textContent;
        inputElement.blur();
      }
    }

    // Function to update list title
    function updateListTitle(inputElement) {
      const listId = inputElement.dataset.listId;
      const newTitle = inputElement.value.trim();
      const originalTitle = inputElement.defaultValue;

      // If title hasn't changed or is empty, revert to original
      if (newTitle === '' || newTitle === originalTitle) {
        inputElement.value = originalTitle;
        return;
      }

      // Disable input while updating
      inputElement.disabled = true;

      // Send AJAX request to update list title
      // Use the correct route pattern: /{page}/{action}
      const updateUrl = '/boards/update';

      fetch(updateUrl, {
          method: 'PUT',
          headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
          },
          body: JSON.stringify({
            list_id: listId,
            title: newTitle,
            action: 'update_list_title'
          })
        })
        .then(response => response.json())
        .then(data => {
          if (data.success) {
            console.log('List title updated successfully');
            inputElement.defaultValue = newTitle; // Update the default value
          } else {
            console.error('Failed to update list title:', data.message);
            inputElement.value = originalTitle; // Revert on error
            alert('Failed to update list title: ' + (data.message || 'Unknown error'));
          }
        })
        .catch(error => {
          console.error('Error updating list title:', error);
          inputElement.value = originalTitle; // Revert on error
          alert('Error updating list title. Please try again.');
        })
        .finally(() => {
          inputElement.disabled = false;
        });
    }

    // Inline edit for board title: toggle between <h6> and <input>
    document.addEventListener('DOMContentLoaded', function() {
      const boardTitleDisplay = document.querySelector('.board-title-display');
      const boardTitleInput = document.querySelector('.board-title-input');
      if (!boardTitleDisplay || !boardTitleInput) return;

      function activateBoardEdit() {
        boardTitleDisplay.classList.add('d-none');
        boardTitleInput.classList.remove('d-none');
        boardTitleInput.value = boardTitleDisplay.textContent;
        boardTitleInput.focus();
        boardTitleInput.select();
      }

      function deactivateBoardEdit(save) {
        boardTitleInput.classList.add('d-none');
        boardTitleDisplay.classList.remove('d-none');
        if (save) {
          const newTitle = boardTitleInput.value.trim();
          if (newTitle && newTitle !== boardTitleDisplay.textContent) {
            boardTitleDisplay.textContent = newTitle;
            updateBoardTitle(boardTitleInput); // Save via AJAX
          } else {
            boardTitleInput.value = boardTitleDisplay.textContent;
          }
        } else {
          boardTitleInput.value = boardTitleDisplay.textContent;
        }
      }

      boardTitleDisplay.addEventListener('click', function() {
        activateBoardEdit();
      });

      boardTitleInput.addEventListener('blur', function() {
        deactivateBoardEdit(true);
      });

      boardTitleInput.addEventListener('click', function(e) {
        e.stopPropagation();
      });
    });

    // Handle Enter/Escape for board title input
    function handleBoardTitleKeydown(event, inputElement) {
      if (event.key === 'Enter') {
        event.preventDefault();
        inputElement.blur(); // triggers save
      } else if (event.key === 'Escape') {
        // Cancel edit, revert value
        const display = document.querySelector('.board-title-display');
        inputElement.value = display.textContent;
        inputElement.blur();
      }
    }

    // Function to update board title
    function updateBoardTitle(inputElement) {
      const boardId = inputElement.dataset.boardId;
      const newTitle = inputElement.value.trim();
      const originalTitle = inputElement.defaultValue;

      if (newTitle === '' || newTitle === originalTitle) {
        inputElement.value = originalTitle;
        return;
      }

      inputElement.disabled = true;

      fetch('/boards/update', {
          method: 'PUT',
          headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
          },
          body: JSON.stringify({
            board_id: boardId,
            title: newTitle,
            action: 'update_board_title'
          })
        })
        .then(response => response.json())
        .then(data => {
          if (data.success) {
            console.log('Board title updated successfully');
            inputElement.defaultValue = newTitle;
          } else {
            console.error('Failed to update board title:', data.message);
            inputElement.value = originalTitle;
            alert('Failed to update board title: ' + (data.message || 'Unknown error'));
          }
        })
        .catch(error => {
          console.error('Error updating board title:', error);
          inputElement.value = originalTitle;
          alert('Error updating board title. Please try again.');
        })
        .finally(() => {
          inputElement.disabled = false;
        });
    }

    // Re-initialize sortable after adding new lists
    function reinitializeSortableAfterListAdd() {
      setTimeout(() => {
        initializeSortable();
      }, 100);
    }
  </script>
@endpush
