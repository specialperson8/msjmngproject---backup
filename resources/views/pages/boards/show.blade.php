@extends('layouts.app', ['class' => 'g-sidenav-show bg-gray-100'])

@section('content')
  @include('layouts.navbars.auth.topnav', ['title' => ''])
  @include('components.search')
  <div class="container-fluid py-4">
    {{-- Alert --}}
    @include('components.alert')

    <div class="row">
      <div class="col-12">
        <div class="card rounded-lg border-0">
          <div class="card-header px-4 py-3 border-0">
            <div class="d-flex justify-content-between align-items-center">
              <h6 class="font-weight-bolder mb-0">{{ $board->title }}</h6>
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
          <div class="card-body p-0 bg-gradient-success">
            <div class="kanban-columns">
              <div class="kanban-column">
                <div class="column-container">
                  <div class="column-header">
                    <h2 class="column-title">TO DO</h2>
                    <i class="fas fa-bars"></i>
                  </div>
                  <div id="todo-cards" class="cards-container">
                    {{-- Sample Task Card - Red Priority --}}
                    <div class="task-card" data-task-id="1">
                      <div class="task-card-border task-card-border-red"></div>
                      <div class="task-card-content">
                        <div class="task-user">GEMBONG</div>
                        <div class="task-title">Produksi bahan bahan sebanyak 20.000 pcs perhari</div>
                        <div class="task-bottom">
                          <div class="task-date">
                            <i class="far fa-clock"></i>
                            <span>05 July 25 - 06 July 25</span>
                          </div>
                          <div class="task-stats">
                            <div class="task-stat-item">
                              <i class="far fa-comments"></i>
                              <span>34</span>
                            </div>
                            <div class="task-stat-item">
                              <i class="fas fa-paperclip"></i>
                              <span>34</span>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>

                    {{-- Sample Task Card - Blue Priority --}}
                    <div class="task-card" data-task-id="2">
                      <div class="task-card-border task-card-border-blue"></div>
                      <div class="task-card-content">
                        <div class="task-user">GEMBONG</div>
                        <div class="task-title">Produksi bahan bahan sebanyak 20.000 pcs perhari</div>
                        <div class="task-bottom">
                          <div class="task-date">
                            <i class="far fa-clock"></i>
                            <span>05 July 25 - 20 July 25</span>
                          </div>
                          <div class="task-stats">
                            <div class="task-stat-item">
                              <i class="far fa-comments"></i>
                              <span>34</span>
                            </div>
                            <div class="task-stat-item">
                              <i class="fas fa-paperclip"></i>
                              <span>34</span>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                    <div class="add-card" onclick="openCreateCardModal()">
                      <small class="add-card-text"><i class="fas fa-plus me-2"></i>Add new card</small>
                    </div>
                  </div>
                </div>
              </div>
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

  @include('pages.boards.modals.add-card')
  @include('pages.boards.modals.view-card')
@endsection

@push('css')
  <style>
    /* Main Card Styling - Rounded Container */
    .card.rounded-lg {
      border-radius: 12px !important;
      box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
      border: none;
      overflow: hidden;
    }

    /* Card Header Equal Margins */
    .card-header {
      border-bottom: 1px solid rgba(0, 0, 0, 0.05);
      background: #fff;
    }

    .card-header .d-flex {
      height: 32px;
      display: flex;
      align-items: center;
    }

    .card-header h6 {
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
      transition: all 0.2s ease;
    }

    .action-btn:hover {
      background: #e9ecef;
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
      transition: background 0.2s ease;
    }

    .kanban-columns::-webkit-scrollbar-thumb:hover {
      background: rgba(52, 71, 103, 0.5);
    }

    /* Firefox scrollbar */
    .kanban-columns {
      scrollbar-width: thin;
      scrollbar-color: rgba(52, 71, 103, 0.3) rgba(241, 243, 244, 0.4);
    }

    /* Ensure body and html don't have unwanted margins */
    body,
    html {
      overflow-x: hidden;
    }

    /* Remove any container margins that might interfere */
    .container-fluid.p-0 {
      margin: 0 !important;
      padding: 0 !important;
      max-width: 100% !important;
      width: 100% !important;
    }

    /* Kanban Board Styles - Full Width Scrolling */
    .kanban-column {
      min-width: 320px;
      flex-shrink: 0;
      width: 320px;
    }

    .column-container {
      background: #f8f9fa;
      border-radius: 8px;
      padding: 16px;
      min-height: 120px;
      border: 1px solid #e9ecef;
      box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
      height: fit-content;
      display: flex;
      flex-direction: column;
    }

    .column-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 16px;
      padding-bottom: 12px;
      flex-shrink: 0;
    }

    .column-title {
      font-size: 14px;
      font-weight: 600;
      color: #344767;
      margin: 0;
      text-transform: uppercase;
      letter-spacing: 0.025em;
    }

    /* Cards container grows with content */
    .cards-container {
      display: flex;
      flex-direction: column;
      gap: 12px;
    }

    .kanban-columns {
      display: flex;
      gap: 16px;
      overflow-x: auto;
      padding: 16px;
      min-height: calc(100vh - 180px);
      width: 100%;
    }

    /* Task Cards */
    .card[data-task-id] {
      background: #ffffff;
      border-radius: 12px;
      padding: 16px;
      border: 1px solid #e9ecef;
      cursor: pointer;
      transition: all 0.2s ease;
      box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
      margin-bottom: 0;
      position: relative;
      flex-shrink: 0;
    }

    .card[data-task-id]:hover {
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
      transform: translateY(-2px);
    }

    .card-label.red {
      background: #dc3545;
    }

    .card-label.blue {
      background: #007bff;
    }

    .card-label.green {
      background: #28a745;
    }

    /* Add Card & Add List Button */
    .add-card,
    .add-list {
      cursor: pointer;
      transition: all 0.2s ease;
      border: 2px dashed #dee2e6;
      background-color: #ffffff;
      border-radius: 8px;
      text-align: center;
      padding: 5px
    }

    .add-card:hover,
    .add-list:hover {
      background-color: #f8f9fa;
      border-color: #6c757d;
    }

    /* New Task Card Design - Figma Style */
    .task-card {
      background: #ffffff;
      border-radius: 12px;
      overflow: hidden;
      margin-bottom: 12px;
      cursor: pointer;
      transition: all 0.2s ease;
      box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
      position: relative;
    }

    .task-card:hover {
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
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
      padding: 14px;
      border: 1px solid #e9ecef;
      box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
    }

    .list-title-input {
      width: 100%;
      padding: 8px 10px;
      border: 2px solid #dee2e6;
      border-radius: 6px;
      font-size: 14px;
      font-weight: 500;
      background: #ffffff;
      margin-bottom: 12px;
      transition: border-color 0.2s ease;
      outline: none;
    }

    .list-title-input:focus {
      border-color: #007bff;
      box-shadow: 0 0 0 3px rgba(0, 123, 255, 0.1);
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
      transition: background-color 0.2s ease;
    }

    .btn-add-list:hover {
      background: #1c747a;
    }

    .btn-cancel-list {
      background: #f8f9fa;
      border: none;
      width: 32px;
      height: 32px;
      border-radius: 6px;
      font-size: 30px;
      cursor: pointer;
      transition: background-color 0.2s ease;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .btn-cancel-list:hover {
      background: #e9ecef;
    }
  </style>
@endpush

@push('js')
  <script src="https://cdn.jsdelivr.net/npm/sortablejs@latest/Sortable.min.js"></script>
  <script>
    // Simple function to handle task modal
    function openTaskModal(status = null, taskId = null) {
      // Open the view card modal
      const modal = new bootstrap.Modal(document.getElementById('viewCardModal'));
      modal.show();
    }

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

      // Here you would typically send an AJAX request to create the list
      // For now, let's just show an alert and reset the form
      alert('Creating list: ' + title);

      // Reset the form and show the add button again
      cancelAddList();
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
    });

    // Function to open the create card modal
    function openCreateCardModal() {
      const modal = new bootstrap.Modal(document.getElementById('createCardModal'));
      modal.show();
    }

    // Function to open the view card modal
    function openViewCardModal(taskId = null) {
      const modal = new bootstrap.Modal(document.getElementById('viewCardModal'));
      modal.show();

      // You can add logic here to populate the modal with task data based on taskId
      if (taskId) {
        console.log('Opening view card modal for task ID: ' + taskId);
        // TODO: Load task data and populate modal fields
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
  </script>
@endpush
