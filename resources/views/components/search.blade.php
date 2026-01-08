<div class="px-4 pt-2">
    <div class="d-flex align-items-center gap-2">
        <div class="search-container position-relative flex-grow-1">
            <div class="input-group input-group-outline">
                <span class="input-group-text bg-white ">
                    <i class="fas fa-search text-muted"></i>
                </span>
                <input type="text" id="global-search" class="form-control ps-0"
                    placeholder="Cari boards, cards, lists, field kustom..." autocomplete="off">
                <span class="input-group-text bg-white search-loading d-none">
                    <i class="fas fa-spinner fa-spin text-muted"></i>
                </span>
            </div>

            <!-- Search Results Dropdown -->
            <div id="search-results"
                class="search-dropdown position-absolute w-100 bg-white shadow-lg rounded-3 mt-1 d-none"
                style="z-index: 1050; max-height: 400px; overflow: auto;">
                <div class="search-results-content">
                    <!-- Results will be populated here -->
                </div>
            </div>
        </div>

        <!-- Notification Settings Dropdown -->
        <div class="notification-settings-dropdown">
            <button type="button" class="action-btn dropdown-toggle no-arrow" title="Notification Settings"
                id="notificationSettingsBtn" data-bs-toggle="dropdown" aria-expanded="false">
                <i class="fas fa-cog"></i>
            </button>
            <div class="dropdown-menu py-0" aria-labelledby="notificationSettingsBtn" style="width: 400px;"
                data-bs-auto-close="outside">
                <div class="dropdown-header text-center">
                    <h5 class="dropdown-title fw-bold mt-2">
                        Pengaturan Notifikasi
                    </h5>
                </div>
                <div class="dropdown-content p-3">
                    <div class="mb-3">
                        <h6 class="dropdown-label text-dark mb-2">Notifikasi Email</h6>
                        <p class="small text-muted mb-3">Pilih jenis aktivitas yang akan mengirim notifikasi email
                            kepada Anda.</p>

                        <div class="custom-control custom-checkbox mb-2">
                            <input class="custom-control-input notification-pref" id="notif_card_created"
                                type="checkbox" data-pref="card_created">
                            <label class="custom-control-label" for="notif_card_created">
                                <i class="fas fa-plus-circle me-2 text-success"></i>Kartu dibuat
                            </label>
                        </div>

                        <div class="custom-control custom-checkbox mb-2">
                            <input class="custom-control-input notification-pref" id="notif_card_updated"
                                type="checkbox" data-pref="card_updated">
                            <label class="custom-control-label" for="notif_card_updated">
                                <i class="fas fa-edit me-2 text-primary"></i>Kartu diperbarui
                            </label>
                        </div>

                        <div class="custom-control custom-checkbox mb-2">
                            <input class="custom-control-input notification-pref" id="notif_card_moved" type="checkbox"
                                data-pref="card_moved">
                            <label class="custom-control-label" for="notif_card_moved">
                                <i class="fas fa-arrows-alt me-2 text-info"></i>Kartu dipindahkan
                            </label>
                        </div>

                        <div class="custom-control custom-checkbox mb-2">
                            <input class="custom-control-input notification-pref" id="notif_card_deleted"
                                type="checkbox" data-pref="card_deleted">
                            <label class="custom-control-label" for="notif_card_deleted">
                                <i class="fas fa-trash me-2 text-danger"></i>Kartu dihapus
                            </label>
                        </div>

                        <div class="custom-control custom-checkbox mb-2">
                            <input class="custom-control-input notification-pref" id="notif_comment_added"
                                type="checkbox" data-pref="comment_added">
                            <label class="custom-control-label" for="notif_comment_added">
                                <i class="fas fa-comment me-2 text-warning"></i>Komentar ditambahkan
                            </label>
                        </div>

                        <div class="custom-control custom-checkbox mb-2">
                            <input class="custom-control-input notification-pref" id="notif_card_assigned"
                                type="checkbox" data-pref="card_assigned">
                            <label class="custom-control-label" for="notif_card_assigned">
                                <i class="fas fa-user-tag me-2 text-purple"></i>Ditugaskan ke kartu
                            </label>
                        </div>

                        <div class="custom-control custom-checkbox mb-2">
                            <input class="custom-control-input notification-pref" id="notif_due_date" type="checkbox"
                                data-pref="due_date">
                            <label class="custom-control-label" for="notif_due_date">
                                <i class="fas fa-clock me-2 text-secondary"></i>Pengingat deadline
                            </label>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between align-items-center pt-2 border-top">
                        <button type="button" class="btn btn-sm btn-outline-secondary"
                            onclick="selectAllNotifications()">
                            <i class="fas fa-check-double me-1"></i>Pilih Semua
                        </button>
                        <button type="button" class="btn btn-sm btn-primary" onclick="saveNotificationPreferences()">
                            <i class="fas fa-save me-1"></i>Simpan
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .search-container .input-group {
        border-radius: 12px;
        overflow: hidden;
        border: 2px solid #fff;
        background: #fff;
        transition: border-color 0.2s;
    }

    .search-container .input-group:focus-within {
        border-color: #009688;
    }

    .search-container .input-group-text:first-child {
        border-top-left-radius: 12px !important;
        border-bottom-left-radius: 12px !important;
    }

    .search-container .input-group-text:last-child,
    .search-container .input-group>.form-control:last-child {
        border-top-right-radius: 12px !important;
        border-bottom-right-radius: 12px !important;
    }

    .search-container .input-group-text,
    .search-container .form-control {
        border: none !important;
        box-shadow: none !important;
        background: #fff !important;
    }

    .search-container .form-control {
        border-radius: 0 !important;
    }

    .search-container .form-control:focus {
        box-shadow: none !important;
    }

    .search-container {
        max-width: 100%;
    }

    .search-dropdown {
        border: 1px solid #e9ecef;
        box-shadow: 0 4px 25px 0 rgba(0, 0, 0, 0.1) !important;
    }

    .search-result-item {
        padding: 12px 16px;
        border-bottom: 1px solid #f8f9fa;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .search-result-item:hover {
        background-color: #f8f9fa;
    }

    .search-result-item:last-child {
        border-bottom: none;
    }

    .search-result-icon {
        width: 32px;
        height: 32px;
        border-radius: 6px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 14px;
        margin-right: 12px;
    }

    .search-result-title {
        font-weight: 600;
        font-size: 14px;
        margin-bottom: 2px;
        color: #344767;
    }

    .search-result-subtitle {
        font-size: 12px;
        color: #7b809a;
    }

    .search-no-results {
        padding: 40px 20px;
        text-align: center;
        color: #7b809a;
        background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
        border-radius: 12px;
        margin: 10px;
        transition: all 0.3s ease;
    }

    .search-category-header {
        padding: 8px 16px;
        background-color: #f8f9fa;
        border-bottom: 1px solid #e9ecef;
        font-weight: 600;
        font-size: 12px;
        color: #7b809a;
        text-transform: uppercase;
    }

    .highlight {
        background-color: #ffeaa7;
        font-weight: 600;
    }

    @keyframes fadeInDown {
        from {
            opacity: 0;
            transform: translateY(-10px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .search-dropdown.show {
        animation: fadeInDown 0.3s ease-out;
    }

    /* Notification Settings Dropdown Styles */
    .notification-settings-dropdown {
        position: relative;
    }

    .notification-settings-dropdown .action-btn {
        width: 40px;
        height: 40px;
        border-radius: 12px;
        border: 2px solid #fff;
        background: #fff;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.3s ease;
        padding: 0;
    }

    .notification-settings-dropdown .action-btn:hover {
        background: #f8f9fa;
        border-color: #009688;
    }

    .notification-settings-dropdown .dropdown-menu {
        margin-top: 8px;
        border: 1px solid #e9ecef;
        box-shadow: 0 4px 25px 0 rgba(0, 0, 0, 0.1) !important;
    }

    .notification-settings-dropdown .dropdown-header {
        border-bottom: 1px solid #e9ecef;
    }

    .notification-settings-dropdown .dropdown-title {
        font-size: 16px;
        margin: 0;
        padding: 8px 0;
    }

    .notification-settings-dropdown .dropdown-label {
        font-weight: 600;
        font-size: 14px;
    }

    .notification-settings-dropdown .custom-control-label {
        font-size: 14px;
        font-weight: normal;
        cursor: pointer;
    }

    .notification-settings-dropdown .custom-control-input:checked~.custom-control-label::before {
        background-color: #009688;
        border-color: #009688;
    }

    /* Hide dropdown arrow for notification settings button */
    .notification-settings-dropdown .dropdown-toggle.no-arrow::after {
        display: none !important;
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const API_SEARCH_URL = @json(url('api/search'));
        const BOARD_SHOW_BASE = @json(url('boards/show'));
        const API_NOTIFICATION_PREFS_URL = @json(url('api/user/notification-preferences'));

        const searchInput = document.getElementById('global-search');
        const searchResults = document.getElementById('search-results');
        const searchLoading = document.querySelector('.search-loading');
        let searchTimeout;
        let isSearching = false;

        // Load notification preferences on page load
        loadNotificationPreferences();

        // Prevent dropdown from closing when clicking inside
        const notificationDropdown = document.querySelector('.notification-settings-dropdown .dropdown-menu');
        if (notificationDropdown) {
            notificationDropdown.addEventListener('click', function(e) {
                e.stopPropagation();
            });
        }

        searchInput.addEventListener('input', function() {
            const query = this.value.trim();

            if (query.length < 2) {
                hideSearchResults();
                return;
            }

            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(() => {
                performSearch(query);
            }, 300); // Debounce 300ms
        });

        searchInput.addEventListener('focus', function() {
            const query = this.value.trim();
            if (query.length >= 2) {
                showSearchResults();
            }
        });

        // Hide results when clicking outside
        document.addEventListener('click', function(e) {
            if (!e.target.closest('.search-container')) {
                hideSearchResults();
            }
        });

        // Handle keyboard navigation
        searchInput.addEventListener('keydown', function(e) {
            const items = searchResults.querySelectorAll('.search-result-item');
            const activeItem = searchResults.querySelector('.search-result-item.active');

            if (e.key === 'ArrowDown') {
                e.preventDefault();
                if (activeItem) {
                    activeItem.classList.remove('active');
                    const next = activeItem.nextElementSibling;
                    if (next && next.classList.contains('search-result-item')) {
                        next.classList.add('active');
                    } else if (items.length > 0) {
                        items[0].classList.add('active');
                    }
                } else if (items.length > 0) {
                    items[0].classList.add('active');
                }
            } else if (e.key === 'ArrowUp') {
                e.preventDefault();
                if (activeItem) {
                    activeItem.classList.remove('active');
                    const prev = activeItem.previousElementSibling;
                    if (prev && prev.classList.contains('search-result-item')) {
                        prev.classList.add('active');
                    } else if (items.length > 0) {
                        items[items.length - 1].classList.add('active');
                    }
                } else if (items.length > 0) {
                    items[items.length - 1].classList.add('active');
                }
            } else if (e.key === 'Enter') {
                e.preventDefault();
                if (activeItem) {
                    activeItem.click();
                }
            } else if (e.key === 'Escape') {
                hideSearchResults();
                this.blur();
            }
        });

        function performSearch(query) {
            if (isSearching) return;

            isSearching = true;
            showLoading();

            // Use relative path for API call with CSRF token
            fetch(`${API_SEARCH_URL}?q=${encodeURIComponent(query)}`, {
                    method: 'GET',
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute(
                            'content') || ''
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
                    displaySearchResults(data, query);
                })
                .catch(error => {
                    console.error('Search error:', error);
                    displaySearchResults({
                        boards: [],
                        cards: [],
                        lists: [],
                        error: 'Search failed. Please try again.'
                    }, query);
                })
                .finally(() => {
                    hideLoading();
                    isSearching = false;
                });
        }

        function displaySearchResults(data, query) {
            const resultsContent = searchResults.querySelector('.search-results-content');
            let html = '';

            // Check for error
            if (data.error) {
                html = `
        <div class="search-no-results">
          <i class="fas fa-exclamation-triangle text-warning mb-3" style="font-size: 32px;"></i>
          <div class="fw-bold text-warning mb-2">Search Error</div>
          <div class="text-muted">${escapeHtml(data.error)}</div>
          <small class="text-muted mt-2">Please try again or contact support</small>
        </div>
      `;
            } else {
                const totalResults = (data.boards?.length || 0) + (data.cards?.length || 0) + (data.lists
                    ?.length || 0);

                if (totalResults === 0 || data.not_found) {
                    html = `
          <div class="search-no-results">
            <div class="mb-3">
              <i class="fas fa-search-minus" style="font-size: 48px; color: #6c757d; opacity: 0.6;"></i>
            </div>
            <div class="fw-bold text-dark mb-2" style="font-size: 18px; color: #495057;">Not Found</div>
            <div class="text-muted small" style="color: #6c757d;">No results match your search</div>
          </div>
        `;
                } else {
                    // Boards
                    if (data.boards && data.boards.length > 0) {
                        html +=
                            '<div class="search-category-header"><i class="fas fa-columns me-2"></i>Boards</div>';
                        data.boards.forEach(board => {
                            const description = board.description || 'Board';
                            html += `
              <div class="search-result-item d-flex align-items-center" onclick="navigateToBoard('${board.id}')">
                <div class="search-result-icon bg-gradient-primary text-white">
                  <i class="fas fa-columns"></i>
                </div>
                <div class="flex-grow-1">
                  <div class="search-result-title">${highlightMatch(board.title, query)}</div>
                  <div class="search-result-subtitle">${escapeHtml(description)}</div>
                </div>
              </div>
            `;
                        });
                    }

                    // Cards
                    if (data.cards && data.cards.length > 0) {
                        html +=
                            '<div class="search-category-header"><i class="fas fa-sticky-note me-2"></i>Cards</div>';
                        data.cards.forEach(card => {
                            const descriptionText = card.description ? truncateText(card.description,
                                80) : '';
                            const description = descriptionText ?
                                `<div style="font-weight: 600; font-size: 14px; margin-bottom: 2px; color: #6c757d;">${highlightMatch(descriptionText, query)}</div>` :
                                '';

                            // Display matched custom fields if any
                            let customFieldsHtml = '';
                            if (card.custom_fields && card.custom_fields.length > 0) {
                                const fieldBadges = card.custom_fields.map(field => {
                                    return `<span class="badge bg-light text-dark me-1 mb-1" style="font-size: 11px; font-weight: 500;">
                    <i class="fas fa-tag me-1"></i>${highlightMatch(escapeHtml(field), query)}
                  </span>`;
                                }).join('');
                                customFieldsHtml =
                                    `<div class="mt-1" style="line-height: 1.8;">${fieldBadges}</div>`;
                            }

                            html += `
                <div class="search-result-item d-flex align-items-center" onclick="navigateToCard('${card.board_id}', '${card.id}')">
                  <div class="search-result-icon bg-gradient-success text-white">
                    <i class="fas fa-sticky-note"></i>
                  </div>
                  <div class="flex-grow-1">
                    <div class="search-result-title">${highlightMatch(card.title, query)}</div>
                    ${description}
                    ${customFieldsHtml}
                    <div class="search-result-subtitle text-muted" style="font-size: 12px !important;">Created by: ${highlightMatch(card.user_create, query)} • ${escapeHtml(card.board_title)} → ${escapeHtml(card.list_title)}</div>
                  </div>
                </div>
              `;
                        });
                    }

                    // Lists
                    if (data.lists && data.lists.length > 0) {
                        html +=
                            '<div class="search-category-header"><i class="fas fa-list me-2"></i>Lists</div>';
                        data.lists.forEach(list => {
                            html += `
              <div class="search-result-item d-flex align-items-center" onclick="navigateToBoard('${list.board_id}')">
                <div class="search-result-icon bg-gradient-warning text-white">
                  <i class="fas fa-list"></i>
                </div>
                <div class="flex-grow-1">
                  <div class="search-result-title">${highlightMatch(list.title, query)}</div>
                  <div class="search-result-subtitle">List in ${escapeHtml(list.board_title)}</div>
                </div>
              </div>
            `;
                        });
                    }
                }
            }

            resultsContent.innerHTML = html;
            showSearchResults();
        }

        function highlightMatch(text, query) {
            if (!text || !query) return text;
            // Strip HTML tags first for summernote content
            const plainText = stripHtml(text);
            const regex = new RegExp(`(${escapeRegex(query)})`, 'gi');
            return plainText.replace(regex, '<span class="highlight">$1</span>');
        }

        function escapeHtml(text) {
            const div = document.createElement('div');
            div.textContent = text;
            return div.innerHTML;
        }

        function stripHtml(html) {
            if (!html) return '';
            const div = document.createElement('div');
            div.innerHTML = html;
            return div.textContent || div.innerText || '';
        }

        function truncateText(text, maxLength = 100) {
            if (!text) return '';
            const stripped = stripHtml(text);
            if (stripped.length <= maxLength) return stripped;
            return stripped.substring(0, maxLength) + '...';
        }

        function escapeRegex(text) {
            return text.replace(/[.*+?^${}()|[\]\\]/g, '\\$&');
        }

        function showSearchResults() {
            searchResults.classList.remove('d-none');
            searchResults.classList.add('show');
        }

        function hideSearchResults() {
            searchResults.classList.add('d-none');
            searchResults.classList.remove('show');
        }

        function showLoading() {
            searchLoading.classList.remove('d-none');
        }

        function hideLoading() {
            searchLoading.classList.add('d-none');
        }

        // Navigation functions
        window.navigateToBoard = function(boardId) {
            window.location.href = `${BOARD_SHOW_BASE}/${boardId}`;
            hideSearchResults();
        };

        window.navigateToCard = function(boardId, cardId) {
            window.location.href = `${BOARD_SHOW_BASE}/${boardId}?card=${cardId}`;
            hideSearchResults();
        };

        // Notification preferences functions
        function loadNotificationPreferences() {
            fetch(API_NOTIFICATION_PREFS_URL, {
                    method: 'GET',
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute(
                            'content') || ''
                    },
                    credentials: 'same-origin'
                })
                .then(response => response.json())
                .then(data => {
                    if (data.preferences) {
                        const prefs = data.preferences;
                        document.querySelectorAll('.notification-pref').forEach(checkbox => {
                            const prefType = checkbox.getAttribute('data-pref');
                            // Use false as default if preference doesn't exist (for new users with NULL preferences)
                            checkbox.checked = prefs[prefType] !== undefined ? (prefs[prefType] ===
                                true || prefs[prefType] === 1) : false;
                        });
                    } else {
                        // If no preferences at all (NULL), default all to unchecked (OFF)
                        document.querySelectorAll('.notification-pref').forEach(checkbox => {
                            checkbox.checked = false;
                        });
                    }
                })
                .catch(error => {
                    console.error('Error loading notification preferences:', error);
                    // On error, default all to unchecked (OFF)
                    document.querySelectorAll('.notification-pref').forEach(checkbox => {
                        checkbox.checked = false;
                    });
                });
        }

        window.loadNotificationPreferences = loadNotificationPreferences;

        window.saveNotificationPreferences = function() {
            const preferences = {};
            document.querySelectorAll('.notification-pref').forEach(checkbox => {
                const prefType = checkbox.getAttribute('data-pref');
                preferences[prefType] = checkbox.checked;
            });

            fetch(API_NOTIFICATION_PREFS_URL, {
                    method: 'POST',
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute(
                            'content') || ''
                    },
                    credentials: 'same-origin',
                    body: JSON.stringify({
                        preferences: preferences
                    })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        showAlert('success', 'Pengaturan notifikasi berhasil disimpan!');
                    } else {
                        showAlert('danger', 'Gagal menyimpan pengaturan.');
                    }
                })
                .catch(error => {
                    console.error('Error saving notification preferences:', error);
                    showAlert('danger', 'Gagal menyimpan pengaturan. Silakan coba lagi.');
                });
        };

        window.selectAllNotifications = function() {
            const allChecked = Array.from(document.querySelectorAll('.notification-pref')).every(cb => cb
                .checked);
            document.querySelectorAll('.notification-pref').forEach(checkbox => {
                checkbox.checked = !allChecked;
            });
        };
    });
</script>
