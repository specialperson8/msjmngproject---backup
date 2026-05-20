<!-- Navbar -->
<nav class="navbar navbar-main navbar-expand-lg px-0 mx-4 shadow-none border-radius-xl" id="navbarBlur"
    data-scroll="false">
    <div class="container-fluid py-1 px-3">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 me-sm-6 me-5">
                @if ($title_group && $title_group != '-')
                    <li class="breadcrumb-item text-sm"><a class="text-white" href="javascript:;">{{ $title_group }}</a>
                    </li>
                @endif
                <li class="breadcrumb-item text-sm text-white active" aria-current="page">{{ $title_menu }}</li>
            </ol>
            <h6 class="font-weight-bolder text-white mb-0">{{ $title }} {{ $title_menu }}</h6>
        </nav>
        <div class="collapse navbar-collapse mt-sm-0 mt-2 me-md-0 me-sm-4" id="navbar">
            <li class="nav-item d-xl-none ps-3 d-flex align-items-center">
                <a href="javascript:;" class="nav-link text-white p-0" id="iconNavbarSidenav">
                    <div class="sidenav-toggler-inner">
                        <i class="sidenav-toggler-line bg-white"></i>
                        <i class="sidenav-toggler-line bg-white"></i>
                        <i class="sidenav-toggler-line bg-white"></i>
                    </div>
                </a>
            </li>
            <div class="ms-md-auto pe-md-3 d-flex align-items-center"> </div>
            <ul class="navbar-nav  justify-content-end">
                <li class="nav-item dropdown d-flex align-items-center me-2">
                    <button class="btn btn-notification-topbar dropdown-toggle" type="button"
                        id="topbarNotificationDropdown" data-bs-toggle="dropdown" aria-expanded="false"
                        title="Notifikasi">
                        <i class="fas fa-bell"></i>
                        <span id="top-notification-badge" class="top-notification-badge" style="display: none;">0</span>
                    </button>
                    <div class="dropdown-menu dropdown-menu-end top-notification-dropdown"
                        aria-labelledby="topbarNotificationDropdown">
                        <div class="top-notification-header d-flex justify-content-between align-items-center">
                            <h6 class="mb-0 fw-bold">Notifikasi</h6>
                            <a href="{{ url('notifications') }}" class="small text-primary fw-semibold">Lihat semua</a>
                        </div>
                        <div id="topNotificationList" class="top-notification-list">
                            <div class="top-notification-empty py-4">
                                <small class="text-muted">Memuat notifikasi...</small>
                            </div>
                        </div>
                    </div>
                </li>
                <li class="nav-item dropdown d-flex align-items-center">
                    <div class="dropdown">
                        <a href="#" class="btn bg-gradient-primary dropdown-toggle " data-bs-toggle="dropdown"
                            id="myprofile">
                            <img src="{{ asset('/storage' . '/' . $user_login->image) }}"
                                class="avatar avatar-sm me-1 ">
                            {{ $user_login->firstname }}
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="myprofile">
                            <li class="mb-2">
                                <a class="dropdown-item border-radius-md text-primary" href="{{ URL::to('profile') }}"
                                    class="nav-link text-white font-weight-bold px-0">
                                    <i class="fa fa-user pe-2"></i>
                                    <span class="font-weight-bold">Akun Saya</span>
                                </a>
                            </li>
                            <li class="mb-2">
                                <a class="dropdown-item border-radius-md text-primary"
                                    href="{{ URL::to('changepass') }}"
                                    class="nav-link text-white font-weight-bold px-0">
                                    <i class="fa fa-key pe-2"></i>
                                    <span class="font-weight-bold">Ganti Password</span>
                                </a>
                            </li>
                            <li class="mb-2">
                                <form role="form" method="post" action="{{ route('logout') }}" id="logout-form">
                                    @csrf
                                    <a class="dropdown-item border-radius-md text-primary" href="{{ route('logout') }}"
                                        onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
                                        class="nav-link text-white font-weight-bold px-0">
                                        <i class="fa fa-right-from-bracket pe-2"></i>
                                        <span class="font-weight-bold">Log out</span>
                                    </a>
                                </form>
                            </li>
                        </ul>
                    </div>
                </li>
            </ul>
        </div>
    </div>
</nav>
<!-- End Navbar -->

@once
    <style>
        .btn-notification-topbar {
            position: relative;
            width: 40px;
            height: 40px;
            border-radius: 10px;
            border: 1px solid rgba(255, 255, 255, 0.4);
            background: rgba(255, 255, 255, 0.9);
            color: #344767;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 0;
        }

        .btn-notification-topbar:hover,
        .btn-notification-topbar:focus {
            color: #1e8c94;
            border-color: rgba(30, 140, 148, 0.4);
            background: #ffffff;
        }

        .btn-notification-topbar::after {
            display: none !important;
        }

        .top-notification-badge {
            position: absolute;
            top: -4px;
            right: -4px;
            min-width: 18px;
            height: 18px;
            border-radius: 999px;
            background: #dc3545;
            color: #fff;
            font-size: 10px;
            line-height: 1;
            font-weight: 700;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 0 4px;
        }

        .top-notification-dropdown {
            width: min(380px, calc(100vw - 24px));
            border: 1px solid #e9ecef;
            border-radius: 12px;
            box-shadow: 0 10px 24px rgba(17, 24, 39, 0.12);
            padding: 0;
            overflow: hidden;
        }

        .top-notification-header {
            padding: 12px 14px;
            border-bottom: 1px solid #eef2f7;
            background: #ffffff;
        }

        .top-notification-list {
            max-height: 420px;
            overflow-y: auto;
            background: #fff;
        }

        .top-notification-item {
            display: block;
            text-decoration: none;
            color: inherit;
            border-bottom: 1px solid #f1f3f5;
            padding: 12px 14px;
            transition: background-color 0.2s ease;
        }

        .top-notification-item:hover {
            background: #f8fafc;
            color: inherit;
        }

        .top-notification-item.unread {
            background: #ffffff;
        }

        .top-notification-item.read {
            background: #f3f6f9;
        }

        .top-notification-avatar {
            width: 34px;
            height: 34px;
            border-radius: 999px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #1e8c94;
            color: #fff;
            font-weight: 700;
            font-size: 12px;
            flex-shrink: 0;
            overflow: hidden;
        }

        .top-notification-avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .top-notification-text {
            font-size: 12px;
            line-height: 1.45;
            color: #4b5563;
            margin-top: 2px;
        }

        .top-notification-meta {
            font-size: 11px;
            color: #9aa4b2;
            margin-top: 4px;
        }

        .top-notification-board {
            font-size: 11px;
            color: #1e8c94;
            margin-top: 4px;
            display: inline-flex;
            align-items: center;
            gap: 4px;
            font-weight: 600;
        }

        .top-notification-empty {
            text-align: center;
        }
    </style>

    <script>
        (function() {
            const listEl = document.getElementById('topNotificationList');
            const dropdownBtn = document.getElementById('topbarNotificationDropdown');
            const badgeEl = document.getElementById('top-notification-badge');
            const recentUrl = @json(route('notifications.recent'));
            const markReadBaseUrl = @json(url('api/notifications'));
            const csrfToken = @json(csrf_token());
            const POLL_INTERVAL_MS = 3000;
            let latestItems = [];
            let unreadCount = 0;
            let isDropdownOpen = false;
            let isFetching = false;
            let lastFetchAt = 0;
            let pollerId = null;

            function escapeHtml(value) {
                const div = document.createElement('div');
                div.textContent = value ?? '';
                return div.innerHTML;
            }

            function setTopbarBadge(count) {
                if (!badgeEl) return;
                if (count > 0) {
                    badgeEl.textContent = count > 99 ? '99+' : String(count);
                    badgeEl.style.display = 'flex';
                } else {
                    badgeEl.style.display = 'none';
                }
            }

            function syncAllNotificationBadges(count) {
                setTopbarBadge(count);
                const sideBadges = document.querySelectorAll('#notification-badge, #notification-badge-sub');
                sideBadges.forEach(badge => {
                    if (count > 0) {
                        badge.textContent = count > 99 ? '99+' : String(count);
                        badge.style.display = 'flex';
                    } else {
                        badge.style.display = 'none';
                    }
                });
            }

            function renderNotifications(items) {
                if (!listEl) return;

                if (!items || items.length === 0) {
                    listEl.innerHTML = `
                        <div class="top-notification-empty py-4">
                            <small class="text-muted">Tidak ada notifikasi baru.</small>
                        </div>
                    `;
                    return;
                }

                listEl.innerHTML = items.map(item => {
                    const actor = escapeHtml(item.actor_name || 'Sistem');
                    const description = escapeHtml(item.description || '');
                    const target = escapeHtml(item.target || '');
                    const timeText = escapeHtml(item.created_at_human || '');
                    const boardName = escapeHtml(item.board_name || '');
                    const avatar = item.actor_image ?
                        `<img src="${item.actor_image}" alt="${actor}">` :
                        `<span>${escapeHtml(item.actor_initial || 'S')}</span>`;
                    const boardHtml = boardName ?
                        `<div class="top-notification-board"><i class="fas fa-folder-open"></i>Board: ${boardName}</div>` :
                        '';

                    return `
                        <a href="${item.target_url || '#'}"
                           class="top-notification-item ${item.is_read ? 'read' : 'unread'} d-flex align-items-start gap-2"
                           data-notification-id="${item.id}">
                            <div class="top-notification-avatar">${avatar}</div>
                            <div class="flex-grow-1 min-w-0">
                                <div class="fw-semibold text-dark" style="font-size:12px;">${actor}</div>
                                <div class="top-notification-text">${description || target}</div>
                                ${boardHtml}
                                <div class="top-notification-meta">${timeText}</div>
                            </div>
                        </a>
                    `;
                }).join('');
            }

            function requestRecentNotifications() {
                return fetch(`${recentUrl}?limit=8&unread_only=1`, {
                        method: 'GET',
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest',
                            'Accept': 'application/json'
                        }
                    })
                    .then(res => res.json())
                    .then(data => {
                        if (!data.success) return;
                        latestItems = data.items || [];
                        unreadCount = data.unread_count || 0;
                        syncAllNotificationBadges(unreadCount);
                        if (isDropdownOpen) {
                            renderNotifications(latestItems);
                        }
                    })
                    .catch(error => {
                        console.error('Error loading top notifications:', error);
                    })
                    .finally(() => {
                        isFetching = false;
                        lastFetchAt = Date.now();
                    });
            }

            function fetchRecentNotifications(force = false) {
                const now = Date.now();
                if (!force && now - lastFetchAt < 1500) return Promise.resolve();
                if (isFetching) return Promise.resolve();
                isFetching = true;
                return requestRecentNotifications();
            }

            function markAsRead(notificationId) {
                return fetch(`${markReadBaseUrl}/${notificationId}/read`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                        'X-Requested-With': 'XMLHttpRequest',
                        'Content-Type': 'application/json'
                    }
                }).catch(error => {
                    console.error('Error marking notification as read:', error);
                });
            }

            function navigateToNotificationTarget(targetUrl) {
                const fallbackUrl = @json(url('notifications'));
                fetch(targetUrl, {
                        method: 'GET',
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    })
                    .then(response => {
                        if (response.ok) {
                            window.location.href = targetUrl;
                        } else {
                            window.location.href = fallbackUrl;
                        }
                    })
                    .catch(() => {
                        window.location.href = targetUrl;
                    });
            }

            if (dropdownBtn) {
                dropdownBtn.addEventListener('show.bs.dropdown', function() {
                    isDropdownOpen = true;
                    renderNotifications(latestItems);
                    fetchRecentNotifications(true);
                });
                dropdownBtn.addEventListener('hide.bs.dropdown', function() {
                    isDropdownOpen = false;
                });
            }

            if (listEl) {
                listEl.addEventListener('click', function(event) {
                    const notifItem = event.target.closest('.top-notification-item');
                    if (!notifItem) return;
                    event.preventDefault();

                    const notificationId = notifItem.getAttribute('data-notification-id');
                    const targetUrl = notifItem.getAttribute('href') || @json(url('notifications'));
                    if (notificationId) {
                        // Optimistic remove from unread list instantly
                        latestItems = latestItems.filter(item => String(item.id) !== String(notificationId));
                        unreadCount = Math.max(0, unreadCount - 1);
                        renderNotifications(latestItems);
                        syncAllNotificationBadges(unreadCount);

                        markAsRead(notificationId).finally(() => {
                            if (typeof updateNotificationCounterGlobal === 'function') {
                                updateNotificationCounterGlobal();
                            }
                            navigateToNotificationTarget(targetUrl);
                        });
                    } else {
                        navigateToNotificationTarget(targetUrl);
                    }
                });
            }

            window.refreshTopNotificationsDropdown = function() {
                fetchRecentNotifications(true);
            };

            function startPolling() {
                if (pollerId) return;
                pollerId = setInterval(() => {
                    fetchRecentNotifications();
                }, POLL_INTERVAL_MS);
            }

            function initRealtimeNotifications() {
                fetchRecentNotifications(true);
                startPolling();

                document.addEventListener('visibilitychange', function() {
                    if (document.visibilityState === 'visible') {
                        fetchRecentNotifications(true);
                    }
                });
            }

            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', initRealtimeNotifications);
            } else {
                initRealtimeNotifications();
            }
        })();
    </script>
@endonce
