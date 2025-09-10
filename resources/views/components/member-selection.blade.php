@props([
    'id' => 'memberSelection',
    'label' => 'Team Members',
    'buttonText' => 'Add',
    'searchPlaceholder' => 'Search members',
    'noMembersText' => 'No members added yet',
    'noMembersSubtext' => 'Click "Add" to invite team members',
    'loadingText' => 'Loading members...',
    'availableUsers' => [],
    'selectedMembers' => [],
    'hiddenInputName' => 'member_ids',
    'autoSave' => false,
    'autoSaveCallback' => null,
    'containerClass' => 'mb-4',
])

<div class="{{ $containerClass }}" data-member-selection="{{ $id }}">
  <div class="d-flex justify-content-between align-items-center">
    <label class="fw-bold mb-0">{{ $label }}</label>
    <div class="dropdown">
      <button type="button" class="btn btn-outline-primary btn-sm dropdown-toggle mt-3"
              id="{{ $id }}DropdownBtn" data-bs-toggle="dropdown" aria-expanded="false">
        <i class="fas fa-user-plus me-1"></i> {{ $buttonText }}
      </button>
      <div class="dropdown-menu p-3" aria-labelledby="{{ $id }}DropdownBtn"
           style="width: 300px;" data-bs-auto-close="outside">
        <div class="mb-3">
          <input type="text" class="form-control" id="{{ $id }}Search"
                 placeholder="{{ $searchPlaceholder }}">
        </div>
        <div class="mb-3">
          <span class="text-dark mb-2">Selected Members</span>
          <div id="{{ $id }}SelectedMembers">
            <small class="text-muted mb-0 text-center py-2">No member</small>
          </div>
        </div>
        <div>
          <span class="text-dark mb-2">Available Board Members</span>
          <div id="{{ $id }}AvailableUsers" style="max-height: 200px; overflow-y: auto;">
            <div class="text-center py-2">
              <small class="text-muted">{{ $loadingText }}</small>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <div class="border p-3 bg-light member-selection-container">
    <div id="{{ $id }}Container">
      <div class="text-center text-muted py-3">
        <p class="mb-0">{{ $noMembersText }}</p>
        <small>{{ $noMembersSubtext }}</small>
      </div>
    </div>
  </div>
  <input type="hidden" id="{{ $id }}HiddenInput" name="{{ $hiddenInputName }}" value="">
</div>

<style>
  .member-selection-container {
    border-radius: 8px;
  }

  .member-selection-container .form-control {
    border-radius: 6px;
  }

  .member-selection-container .btn {
    border-radius: 6px;
  }

  .member-selection-container .dropdown-menu {
    border-radius: 8px;
    border: 1px solid rgba(0, 0, 0, 0.1);
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
  }

  .user-item {
    display: flex;
    align-items: center;
    padding: 8px 12px;
    cursor: pointer;
    border-radius: 6px;
    margin-bottom: 4px;
  }

  .user-item:hover {
    background-color: #f8f9fa;
    transition: background-color 0.2s ease;
  }

  .user-avatar {
    width: 32px;
    height: 32px;
    border-radius: 50%;
    object-fit: cover;
    margin-right: 8px;
    flex-shrink: 0;
  }

  .user-info h6 {
    margin: 0;
    font-size: 14px;
    font-weight: 600;
    color: #333;
    line-height: 1.2;
  }

  .user-info small {
    color: #666;
    font-size: 12px;
    line-height: 1;
  }

  .selected-member-item {
    display: flex;
    align-items: center;
    background: white;
    border: 1px solid #dee2e6;
    border-radius: 8px;
    padding: 8px 12px;
    margin-bottom: 8px;
    position: relative;
    transition: all 0.2s ease;
  }

  .selected-member-item:hover {
    background-color: #f8f9fa;
  }

  .selected-member-item:hover .remove-member-btn {
    opacity: 1;
    visibility: visible;
  }

  .selected-member-dropdown-item {
    display: flex;
    align-items: center;
    padding: 8px 12px;
    border-radius: 6px;
    margin-bottom: 4px;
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
    width: 28px;
    height: 28px;
    border-radius: 50%;
    object-fit: cover;
    margin-right: 8px;
    flex-shrink: 0;
  }

  .remove-member-btn {
    background: #f8f9fa;
    border: none;
    width: 20px;
    height: 20px;
    border-radius: 50%;
    font-size: 12px;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    opacity: 0.7;
    visibility: visible;
    margin-left: auto;
    flex-shrink: 0;
    line-height: 1;
  }

  .remove-member-btn:hover {
    background: #e9ecef;
    transition: background-color 0.2s ease;
  }
</style>

<script>
  document.addEventListener('DOMContentLoaded', function() {
    initializeMemberSelection('{{ $id }}', @json($availableUsers), @json($selectedMembers), {{ $autoSave ? 'true' : 'false' }}, '{{ $autoSaveCallback }}');
  });

  function initializeMemberSelection(componentId, initialAvailableUsers, initialSelectedMembers = [], autoSave = false, autoSaveCallback = null) {
    let availableUsers = [...initialAvailableUsers];
    let selectedMembers = [...initialSelectedMembers];

    // Get component elements
    const dropdownBtn = document.getElementById(componentId + 'DropdownBtn');
    const searchInput = document.getElementById(componentId + 'Search');
    const selectedContainer = document.getElementById(componentId + 'SelectedMembers');
    const availableContainer = document.getElementById(componentId + 'AvailableUsers');
    const mainContainer = document.getElementById(componentId + 'Container');
    const hiddenInput = document.getElementById(componentId + 'HiddenInput');

    if (!dropdownBtn) return; // Component not found

    // Prevent dropdown from closing when clicking inside it
    const dropdownMenu = dropdownBtn.nextElementSibling;
    if (dropdownMenu && dropdownMenu.classList.contains('dropdown-menu')) {
      dropdownMenu.addEventListener('click', function(e) {
        e.stopPropagation();
      });
    } // Initialize display
    renderSelectedMembers();
    renderAvailableUsers();
    updateHiddenInput();

    // Load users when dropdown is shown
    dropdownBtn.addEventListener('shown.bs.dropdown', function() {
      renderAvailableUsers();
      searchInput.value = '';
      searchInput.focus();
    });

    // Search functionality
    searchInput.addEventListener('input', function(e) {
      const searchTerm = e.target.value.toLowerCase().trim();
      renderAvailableUsers(searchTerm);
    });

    // Add member function
    function addMember(user) {
      if (!selectedMembers.find(m => m.id === user.id)) {
        selectedMembers.push(user);
        renderSelectedMembers();
        renderAvailableUsers(searchInput.value.toLowerCase().trim());
        updateHiddenInput();
      }
    }

    // Remove member function
    function removeMember(userId) {
      selectedMembers = selectedMembers.filter(m => m.id !== userId);
      renderSelectedMembers();
      renderAvailableUsers(searchInput.value.toLowerCase().trim());
      updateHiddenInput();
    }

    // Render available users list
    function renderAvailableUsers(searchTerm = '') {
      const unselectedUsers = availableUsers.filter(user =>
        !selectedMembers.find(selected => selected.id === user.id)
      );

      const filteredUsers = unselectedUsers.filter(user =>
        user.name.toLowerCase().includes(searchTerm) ||
        user.email.toLowerCase().includes(searchTerm)
      );

      if (filteredUsers.length === 0) {
        availableContainer.innerHTML = `
        <div class="text-center py-2">
          <small class="text-muted">${searchTerm ? 'No members found' : 'All members selected'}</small>
        </div>
      `;
        return;
      }

      availableContainer.innerHTML = filteredUsers.map(user => `
      <div class="user-item" data-user-id="${user.id}" data-component-id="${componentId}">
        <img src="${user.avatar || '/img/default-avatar.png'}" class="user-avatar" alt="${user.name}">
        <div class="user-info">
          <h6>${user.name}</h6>
          <small>${user.email}</small>
        </div>
      </div>
    `).join('');

      // Add click event listeners to user items
      availableContainer.querySelectorAll('.user-item').forEach((item, index) => {
        item.addEventListener('click', function() {
          addMember(filteredUsers[index]);
        });
      });
    }

    // Render selected members display
    function renderSelectedMembers() {
      // Update main container
      if (selectedMembers.length === 0) {
        mainContainer.innerHTML = `
        <div class="text-center text-muted py-3">
          <h6 class="mb-0">{{ $noMembersText }}</h6>
          <small>{{ $noMembersSubtext }}</small>
        </div>
      `;
      } else {
        mainContainer.innerHTML = selectedMembers.map(member => `
        <div class="selected-member-item">
          <img src="${member.avatar || '/img/default-avatar.png'}" class="selected-member-avatar" alt="${member.name}">
          <div class="user-info">
            <h6>${member.name}</h6>
            <small>${member.email}</small>
          </div>
          <button type="button" class="remove-member-btn" data-member-id="${member.id}">
            ×
          </button>
        </div>
      `).join('');

        // Add click event listeners to remove buttons in main container
        mainContainer.querySelectorAll('.remove-member-btn').forEach(btn => {
          btn.addEventListener('click', function() {
            const memberId = parseInt(this.getAttribute('data-member-id'));
            removeMember(memberId);
          });
        });
      }

      // Update dropdown container
      if (selectedMembers.length === 0) {
        selectedContainer.innerHTML = `
        <div class="text-center py-2">
          <small class="text-muted">No member</small>
        </div>
      `;
      } else {
        selectedContainer.innerHTML = selectedMembers.map(member => `
        <div class="selected-member-dropdown-item">
          <img src="${member.avatar || '/img/default-avatar.png'}" class="selected-member-avatar" alt="${member.name}">
          <div class="user-info">
            <h6>${member.name}</h6>
            <small>${member.email}</small>
          </div>
          <button type="button" class="remove-member-btn" data-member-id="${member.id}">
            ×
          </button>
        </div>
      `).join('');

        // Add click event listeners to remove buttons in dropdown
        selectedContainer.querySelectorAll('.remove-member-btn').forEach(btn => {
          btn.addEventListener('click', function() {
            const memberId = parseInt(this.getAttribute('data-member-id'));
            removeMember(memberId);
          });
        });
      }
    }

    // Update hidden input with selected member IDs
    function updateHiddenInput() {
      const memberIds = selectedMembers.map(member => member.id).join(',');
      hiddenInput.value = memberIds;
      // Always call autoSaveCallback with a string if enabled
      if (autoSave && autoSaveCallback && window[autoSaveCallback]) {
        window[autoSaveCallback](memberIds);
      }
    }

    // Make functions globally accessible
    document.getElementById(componentId) = {
      addMember: addMember,
      removeMember: removeMember,
      getSelectedMembers: () => selectedMembers,
      setSelectedMembers: (members) => {
        selectedMembers = members;
        renderSelectedMembers();
        renderAvailableUsers();
        updateHiddenInput();
      },
      reset: () => {
        selectedMembers = [];
        renderSelectedMembers();
        renderAvailableUsers();
        updateHiddenInput();
      }
    };
  }
</script>
