@extends('layouts.app', ['class' => 'g-sidenav-show bg-gray-100'])

@section('content')
  @include('layouts.navbars.auth.topnav', ['title' => ''])
  @include('components.search')
  <div class="container-fluid py-4">
    {{-- Alert --}}
    @include('components.alert')

    <!-- Kanban Board -->
    <div class="row">
      <div class="col-12">
        <div class="card rounded-lg">
          <div class="card-header px-4 py-3">
            <div class="d-flex justify-content-between align-items-center">
              <h6 class="font-weight-bolder mb-0">{{ $board->title }}</h6>
              <a href="{{ url('boards') }}" class="btn btn-outline-primary btn-sm mb-0">
                <i class="fas fa-arrow-left me-2"></i> Back to Boards
              </a>
            </div>
          </div>
          <div class="card-body p-4 bg-gradient-success rounded-bottom-lg">
            <!-- Kanban Columns -->
            <div class="kanban-columns">
              <!-- TO DO Column -->
              <div class="kanban-column">
                <div class="column-container">
                  <div class="column-header">
                    <h2 class="column-title">TO DO</h2>
                    <i class="fas fa-bars"></i>
                  </div>
                  <div id="todo-cards" class="cards-container">
                    {{-- @if (isset($tasks_by_status) && $tasks_by_status->has('todo'))
                    @foreach ($tasks_by_status->get('todo') as $task)
                      <div class="card" data-task-id="{{ $task->id }}">
                        <div class="card-label {{ $task->priority == 'high' || $task->priority == 'urgent' ? 'red' : 'blue' }}"></div>
                        <div class="card-department">{{ strtoupper($task->department ?? ($current_project->department ?? 'GEMBONG')) }}</div>
                        <div class="card-description">{{ $task->title }}</div>
                        @if ($task->due_date)
                          <div class="card-date">{{ \Carbon\Carbon::parse($task->due_date)->format('d M y') }}</div>
                        @endif
                        <div class="card-footer">
                          <div class="card-stat">
                            <svg class="card-stat-icon" fill="none" viewBox="0 0 20 20">
                              <path fill="#6a6a6a"
                                    d="M9.16667 7.5H12.5C12.721 7.5 12.933 7.5878 13.0893 7.74408C13.2455 7.90036 13.3333 8.11232 13.3333 8.33333C13.3333 8.55435 13.2455 8.76631 13.0893 8.92259C12.933 9.07887 12.721 9.16667 12.5 9.16667H8.33333C8.11232 9.16667 7.90036 9.07887 7.74408 8.92259C7.5878 8.76631 7.5 8.55435 7.5 8.33333V3.33333C7.5 3.11232 7.5878 2.90036 7.74408 2.74408C7.90036 2.5878 8.11232 2.5 8.33333 2.5C8.55435 2.5 8.76631 2.5878 8.92259 2.74408C9.07887 2.90036 9.16667 3.11232 9.16667 3.33333V7.5ZM8.33333 16.6667C3.73083 16.6667 0 12.9358 0 8.33333C0 3.73083 3.73083 0 8.33333 0C12.9358 0 16.6667 3.73083 16.6667 8.33333C16.6667 12.9358 12.9358 16.6667 8.33333 16.6667ZM8.33333 15C10.1014 15 11.7971 14.2976 13.0474 13.0474C14.2976 11.7971 15 10.1014 15 8.33333C15 6.56522 14.2976 4.86953 13.0474 3.61929C11.7971 2.36905 10.1014 1.66667 8.33333 1.66667C6.56522 1.66667 4.86953 2.36905 3.61929 3.61929C2.36905 4.86953 1.66667 6.56522 1.66667 8.33333C1.66667 10.1014 2.36905 11.7971 3.61929 13.0474C4.86953 14.2976 6.56522 15 8.33333 15V15Z" />
                            </svg>
                            <span class="card-stat-text">{{ $task->progress ?? 0 }}%</span>
                          </div>
                          <div class="card-stat">
                            <svg class="card-stat-icon" fill="none" viewBox="0 0 20 20">
                              <path fill="#6a6a6a" d="M2 2h16v2H2V2zm0 4h16v2H2V6zm0 4h11v2H2v-2z" />
                            </svg>
                            <span class="card-stat-text">{{ $task->comments_count ?? 0 }}</span>
                          </div>
                        </div>
                      </div>
                    @endforeach
                  @endif --}}
                    {{-- TODO: uncomment kalau udh bener --}}
                    <div class="add-card" onclick="openTaskModal('todo')">
                      <span class="add-card-text">+ Add new card</span>
                    </div>
                  </div>
                </div>
              </div>

              <!-- IN PROGRESS Column -->
              <div class="kanban-column">
                <div class="column-container">
                  <div class="column-header">
                    <h2 class="column-title">IN PROGRESS</h2>
                    <i class="fas fa-bars"></i>
                  </div>
                  <div id="progress-cards" class="cards-container">
                    {{-- @if (isset($tasks_by_status) && $tasks_by_status->has('in_progress'))
                    @foreach ($tasks_by_status->get('in_progress') as $task)
                      <div class="card" data-task-id="{{ $task->id }}">
                        <div class="card-label {{ $task->priority == 'high' || $task->priority == 'urgent' ? 'red' : 'blue' }}"></div>
                        <div class="card-department">{{ strtoupper($task->department ?? ($current_project->department ?? 'GEMBONG')) }}</div>
                        <div class="card-description">{{ $task->title }}</div>
                        @if ($task->due_date)
                          <div class="card-date">{{ \Carbon\Carbon::parse($task->due_date)->format('d M y') }}</div>
                        @endif
                        <div class="card-footer">
                          <div class="card-stat">
                            <svg class="card-stat-icon" fill="none" viewBox="0 0 20 20">
                              <path fill="#6a6a6a"
                                    d="M9.16667 7.5H12.5C12.721 7.5 12.933 7.5878 13.0893 7.74408C13.2455 7.90036 13.3333 8.11232 13.3333 8.33333C13.3333 8.55435 13.2455 8.76631 13.0893 8.92259C12.933 9.07887 12.721 9.16667 12.5 9.16667H8.33333C8.11232 9.16667 7.90036 9.07887 7.74408 8.92259C7.5878 8.76631 7.5 8.55435 7.5 8.33333V3.33333C7.5 3.11232 7.5878 2.90036 7.74408 2.74408C7.90036 2.5878 8.11232 2.5 8.33333 2.5C8.55435 2.5 8.76631 2.5878 8.92259 2.74408C9.07887 2.90036 9.16667 3.11232 9.16667 3.33333V7.5ZM8.33333 16.6667C3.73083 16.6667 0 12.9358 0 8.33333C0 3.73083 3.73083 0 8.33333 0C12.9358 0 16.6667 3.73083 16.6667 8.33333C16.6667 12.9358 12.9358 16.6667 8.33333 16.6667ZM8.33333 15C10.1014 15 11.7971 14.2976 13.0474 13.0474C14.2976 11.7971 15 10.1014 15 8.33333C15 6.56522 14.2976 4.86953 13.0474 3.61929C11.7971 2.36905 10.1014 1.66667 8.33333 1.66667C6.56522 1.66667 4.86953 2.36905 3.61929 3.61929C2.36905 4.86953 1.66667 6.56522 1.66667 8.33333C1.66667 10.1014 2.36905 11.7971 3.61929 13.0474C4.86953 14.2976 6.56522 15 8.33333 15V15Z" />
                            </svg>
                            <span class="card-stat-text">{{ $task->progress ?? 0 }}%</span>
                          </div>
                          <div class="card-stat">
                            <svg class="card-stat-icon" fill="none" viewBox="0 0 20 20">
                              <path fill="#6a6a6a" d="M2 2h16v2H2V2zm0 4h16v2H2V6zm0 4h11v2H2v-2z" />
                            </svg>
                            <span class="card-stat-text">{{ $task->comments_count ?? 0 }}</span>
                          </div>
                        </div>
                      </div>
                    @endforeach
                  @endif --}}
                    {{-- TODO: uncomment kalo udh bener --}}
                    <div class="add-card" onclick="openTaskModal('in_progress')">
                      <span class="add-card-text">+ Add new card</span>
                    </div>
                  </div>
                </div>
              </div>

              <!-- DONE Column -->
              <div class="kanban-column">
                <div class="column-container">
                  <div class="column-header">
                    <h2 class="column-title">DONE</h2>
                    <i class="fas fa-bars"></i>
                  </div>
                  <div id="done-cards" class="cards-container">
                    {{-- @if (isset($tasks_by_status) && $tasks_by_status->has('done'))
                    @foreach ($tasks_by_status->get('done') as $task)
                      <div class="card" data-task-id="{{ $task->id }}">
                        <div class="card-label green"></div>
                        <div class="card-department">{{ strtoupper($task->department ?? ($current_project->department ?? 'GEMBONG')) }}</div>
                        <div class="card-description">{{ $task->title }}</div>
                        @if ($task->due_date)
                          <div class="card-date">{{ \Carbon\Carbon::parse($task->due_date)->format('d M y') }}</div>
                        @endif
                        <div class="card-footer">
                          <div class="card-stat">
                            <svg class="card-stat-icon" fill="none" viewBox="0 0 20 20">
                              <path fill="#6a6a6a"
                                    d="M9.16667 7.5H12.5C12.721 7.5 12.933 7.5878 13.0893 7.74408C13.2455 7.90036 13.3333 8.11232 13.3333 8.33333C13.3333 8.55435 13.2455 8.76631 13.0893 8.92259C12.933 9.07887 12.721 9.16667 12.5 9.16667H8.33333C8.11232 9.16667 7.90036 9.07887 7.74408 8.92259C7.5878 8.76631 7.5 8.55435 7.5 8.33333V3.33333C7.5 3.11232 7.5878 2.90036 7.74408 2.74408C7.90036 2.5878 8.11232 2.5 8.33333 2.5C8.55435 2.5 8.76631 2.5878 8.92259 2.74408C9.07887 2.90036 9.16667 3.11232 9.16667 3.33333V7.5ZM8.33333 16.6667C3.73083 16.6667 0 12.9358 0 8.33333C0 3.73083 3.73083 0 8.33333 0C12.9358 0 16.6667 3.73083 16.6667 8.33333C16.6667 12.9358 12.9358 16.6667 8.33333 16.6667ZM8.33333 15C10.1014 15 11.7971 14.2976 13.0474 13.0474C14.2976 11.7971 15 10.1014 15 8.33333C15 6.56522 14.2976 4.86953 13.0474 3.61929C11.7971 2.36905 10.1014 1.66667 8.33333 1.66667C6.56522 1.66667 4.86953 2.36905 3.61929 3.61929C2.36905 4.86953 1.66667 6.56522 1.66667 8.33333C1.66667 10.1014 2.36905 11.7971 3.61929 13.0474C4.86953 14.2976 6.56522 15 8.33333 15V15Z" />
                            </svg>
                            <span class="card-stat-text">100%</span>
                          </div>
                          <div class="card-stat">
                            <svg class="card-stat-icon" fill="none" viewBox="0 0 20 20">
                              <path fill="#6a6a6a" d="M2 2h16v2H2V2zm0 4h16v2H2V6zm0 4h11v2H2v-2z" />
                            </svg>
                            <span class="card-stat-text">{{ $task->comments_count ?? 0 }}</span>
                          </div>
                        </div>
                      </div>
                    @endforeach
                  @endif --}}
                    {{-- TODO: uncomment kalo udh bener --}}
                    <div class="add-card" onclick="openTaskModal('done')">
                      <span class="add-card-text">+ Add new card</span>
                    </div>
                  </div>
                </div>
              </div>

              <!-- Add Another List -->
              <div class="kanban-column">
                <div class="add-list" onclick="addNewList()">
                  <div class="add-list-content">
                    <span class="add-list-plus">+</span>
                    <span class="add-list-text">Add another list</span>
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
@endsection

@push('css')
  <style>
    /* Main Card Styling */
    .card.rounded-lg {
      border-radius: 1rem !important;
      box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
    }

    .rounded-bottom-lg {
      border-bottom-left-radius: 1rem !important;
      border-bottom-right-radius: 1rem !important;
    }

    /* Card Header Equal Margins */
    .card-header {
      border-bottom: 1px solid rgba(0, 0, 0, 0.05);
    }

    .card-header .d-flex > div {
      height: 32px;
      display: flex;
      align-items: center;
    }

    .card-header h6 {
      line-height: 1.2;
      margin: 0;
    }

    /* Semi-transparent Scrollbar */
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

    /* Kanban Board Styles - Minimal Argon Dashboard Approach */
    .kanban-column {
      min-width: 280px;
      flex-shrink: 0;
    }

    .column-container {
      background: #f8f9fa;
      border-radius: 1rem;
      padding: 1rem;
      min-height: 500px;
      border: 1px solid #e9ecef;
      box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
    }

    .column-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 1rem;
      padding-bottom: 0.75rem;
    }

    .column-title {
      font-size: 0.875rem;
      font-weight: 600;
      color: #344767;
      margin: 0;
      text-transform: uppercase;
      letter-spacing: 0.025em;
    }

    .kanban-columns {
      display: flex;
      gap: 1.5rem;
      overflow-x: auto;
      padding-bottom: 1rem;
    }

    /* Task Cards */
    .card[data-task-id] {
      background: #ffffff;
      border-radius: 0.75rem;
      padding: 1rem;
      border: 1px solid #e9ecef;
      cursor: pointer;
      transition: all 0.2s ease;
      box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
      margin-bottom: 0.75rem;
      position: relative;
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

    /* Add Card Button */
    .add-card {
      background: #ffffff;
      border: 2px dashed #dee2e6;
      border-radius: 0.75rem;
      padding: 1rem;
      text-align: center;
      cursor: pointer;
      transition: all 0.2s ease;
      color: #6c757d;
    }

    .add-card:hover {
      background: #f8f9fa;
      border-color: #ced4da;
    }

    /* Add List */
    .add-list {
      background: #f8f9fa;
      border: 2px dashed #dee2e6;
      border-radius: 1rem;
      padding: 2rem 1rem;
      text-align: center;
      cursor: pointer;
      transition: all 0.2s ease;
      min-height: 120px;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .add-list:hover {
      background: #e9ecef;
      border-color: #ced4da;
    }
  </style>
@endpush

{{-- @push('js')
  <script src="https://cdn.jsdelivr.net/npm/sortablejs@latest/Sortable.min.js"></script>
  <script>
    let currentProjectId = {{ isset($current_project) ? $current_project->id : 1 }};

    // Initialize enhanced drag and drop functionality
    document.addEventListener('DOMContentLoaded', function() {
      // Initialize SortableJS for all columns with proper configuration
      const columns = ['todo', 'progress', 'review', 'done'];

      columns.forEach(columnName => {
        const columnElement = document.getElementById(columnName + '-cards');
        if (columnElement && window.Sortable) {
          Sortable.create(columnElement, {
            group: 'kanban',
            animation: 150,
            filter: '.add-card', // Exclude add-card elements from dragging
            preventOnFilter: false,
            ghostClass: 'sortable-ghost',
            chosenClass: 'sortable-chosen',
            dragClass: 'sortable-drag',
            onEnd: function(evt) {
              const taskId = evt.item.dataset.taskId;
              const newColumn = evt.to.id.replace('-cards', '');
              const newPosition = evt.newIndex;

              // Only process if it's a task card (has taskId)
              if (taskId) {
                moveTask(taskId, newColumn, newPosition);
              }
            }
          });
        }
      });

      // Make add-card elements non-draggable
      document.querySelectorAll('.add-card').forEach(function(element) {
        element.setAttribute('draggable', 'false');
        element.style.cursor = 'pointer';
      });

      // Ensure all task cards remain draggable
      document.querySelectorAll('.card[data-task-id]').forEach(function(element) {
        element.setAttribute('draggable', 'true');
        element.style.cursor = 'move';
      });

      console.log('Enhanced Kanban board initialized successfully!');
    });

    // Toggle search functionality
    function toggleSearch() {
      const searchInput = document.querySelector('.search-input');
      const searchText = document.querySelector('.search-text');

      if (searchText.textContent === 'Search tasks...') {
        searchText.innerHTML = '<input type="text" style="background: transparent; border: none; outline: none; color: #344767; font-size: 14px; width: 100%;" placeholder="Type to search..." onkeyup="searchTasks(this.value)" autofocus>';
      } else {
        searchText.textContent = 'Search tasks...';
        // Clear search
        searchTasks('');
      }
    }

    // Search tasks
    function searchTasks(searchTerm = '') {
      const taskCards = document.querySelectorAll('.card[data-task-id]');

      taskCards.forEach(card => {
        const description = card.querySelector('.card-description').textContent.toLowerCase();
        const department = card.querySelector('.card-department').textContent.toLowerCase();

        if (searchTerm === '' || description.includes(searchTerm.toLowerCase()) || department.includes(searchTerm.toLowerCase())) {
          card.style.display = 'block';
        } else {
          card.style.display = 'none';
        }
      });
    }

    // Open task modal - Fixed to work with both header button and add-card buttons
    function openTaskModal(status = null, taskId = null) {
      const modal = new bootstrap.Modal(document.getElementById('taskModal'));
      const form = document.getElementById('taskForm');
      const modalTitle = document.getElementById('taskModalLabel');
      const deleteBtn = document.getElementById('deleteTaskBtn');

      // Reset form
      form.reset();
      document.getElementById('projectId').value = currentProjectId;

      if (taskId) {
        // Edit mode
        modalTitle.textContent = 'Edit Task';
        deleteBtn.style.display = 'inline-block';
        loadTaskData(taskId);
      } else {
        // Add mode
        modalTitle.textContent = 'Add New Task';
        deleteBtn.style.display = 'none';
        document.getElementById('taskId').value = '';
        if (status) {
          document.getElementById('taskStatus').value = status;
        } else {
          // Default to 'todo' if no status specified (for header button)
          document.getElementById('taskStatus').value = 'todo';
        }
      }

      modal.show();
    }

    // Load task data for editing
    function loadTaskData(taskId) {
      fetch(`{{ url('msbrd/api/get-task') }}?task_id=${taskId}`)
        .then(response => response.json())
        .then(data => {
          if (data.success) {
            const task = data.task;
            document.getElementById('taskId').value = task.id;
            document.getElementById('taskTitle').value = task.title;
            document.getElementById('taskDescription').value = task.description || '';
            document.getElementById('taskStatus').value = task.status;
            document.getElementById('taskPriority').value = task.priority;
            document.getElementById('taskDueDate').value = task.due_date || '';
            if (document.getElementById('taskCategory')) {
              document.getElementById('taskCategory').value = task.category_id || '';
            }
            if (document.getElementById('taskAssignee')) {
              document.getElementById('taskAssignee').value = task.assigned_to || '';
            }
            document.getElementById('taskProgress').value = task.progress || 0;
          }
        })
        .catch(error => {
          console.error('Error loading task:', error);
          alert('Error loading task data');
        });
    }

    // Save task - Enhanced with better error handling
    document.getElementById('taskForm').addEventListener('submit', function(e) {
      e.preventDefault();

      const formData = new FormData(this);
      const taskId = document.getElementById('taskId').value;
      const isEdit = taskId !== '';

      const url = isEdit ? '{{ url('msbrd/api/update-task') }}' : '{{ url('msbrd/api/create-task') }}';

      // Show loading state
      const saveBtn = document.getElementById('saveTaskBtn');
      const originalText = saveBtn.textContent;
      saveBtn.textContent = 'Saving...';
      saveBtn.disabled = true;

      fetch(url, {
          method: 'POST',
          body: formData,
          headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
          }
        })
        .then(response => response.json())
        .then(data => {
          if (data.success) {
            alert(data.message || 'Task saved successfully!');
            bootstrap.Modal.getInstance(document.getElementById('taskModal')).hide();
            setTimeout(() => {
              window.location.reload();
            }, 1000);
          } else {
            alert(data.error || 'Error saving task');
          }
        })
        .catch(error => {
          console.error('Error saving task:', error);
          alert('Error saving task. Please try again.');
        })
        .finally(() => {
          // Reset button state
          saveBtn.textContent = originalText;
          saveBtn.disabled = false;
        });
    });

    // Move task
    function moveTask(taskId, newColumn, newPosition) {
      const formData = new FormData();
      formData.append('task_id', taskId);
      formData.append('new_column', newColumn);
      formData.append('new_position', newPosition);

      fetch('{{ url('msbrd/api/move-task') }}', {
          method: 'POST',
          body: formData,
          headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
          }
        })
        .then(response => response.json())
        .then(data => {
          if (data.success) {
            console.log('Task moved successfully');
          } else {
            alert(data.error || 'Error moving task');
            setTimeout(() => {
              window.location.reload();
            }, 1000);
          }
        })
        .catch(error => {
          console.error('Error moving task:', error);
          alert('Error moving task');
          setTimeout(() => {
            window.location.reload();
          }, 1000);
        });
    }

    // Delete task
    function deleteTask() {
      const taskId = document.getElementById('taskId').value;

      if (!taskId) return;

      if (confirm('Are you sure you want to delete this task?')) {
        fetch(`{{ url('msbrd/api/delete-task') }}?task_id=${taskId}`, {
            method: 'DELETE',
            headers: {
              'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
          })
          .then(response => response.json())
          .then(data => {
            if (data.success) {
              alert(data.message);
              bootstrap.Modal.getInstance(document.getElementById('taskModal')).hide();
              setTimeout(() => {
                window.location.reload();
              }, 1000);
            } else {
              alert(data.error || 'Error deleting task');
            }
          })
          .catch(error => {
            console.error('Error deleting task:', error);
            alert('Error deleting task');
          });
      }
    }

    // Refresh board
    function refreshBoard() {
      window.location.reload();
    }

    // Show board settings
    function showBoardSettings() {
      alert('Board settings feature coming soon!');
    }

    // Add new list
    function addNewList() {
      alert('Add another list functionality would go here!');
    }

    // Task card click handler - Enhanced to work properly
    document.addEventListener('click', function(e) {
      const taskCard = e.target.closest('.card[data-task-id]');
      if (taskCard && !e.target.closest('.add-card')) {
        const taskId = taskCard.dataset.taskId;
        if (taskId) {
          console.log('Task card clicked, opening detail modal for task ID:', taskId);
          openTaskDetailModal(taskId);
        }
      }
    });
  </script>
@endpush --}}
{{-- TODO: uncomment kalo udh beres --}}
