@extends('layouts.app', ['class' => 'g-sidenav-show bg-gray-100'])

@section('content')
    @include('layouts.navbars.auth.topnav', ['title' => ''])
    @include('components.search')
    @include('components.kanban-alert')
    <div class="container-fluid py-4">

        {{-- MIS Intern Header --}}
        <div class="row mb-4">
            <div class="col-12">
                <div class="alert alert-info d-flex align-items-center text-white" role="alert"
                    style="background-color: #11cdef;">
                    <i class="fas fa-info-circle me-2"></i>
                    <div>
                        <strong>MIS Intern</strong> - Management Information System untuk pengelolaan tugas anak magang.
                        Board yang dibuat di sini otomatis terintegrasi dengan fitur MIS.
                    </div>
                </div>
            </div>
        </div>

        {{-- Recently Viewed Section --}}
        @if (isset($recently_viewed) && $recently_viewed->count() > 0)
            <div class="row mb-4">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header pb-0">
                            <h6><i class="fas fa-history me-2"></i>Baru Dilihat</h6>
                        </div>
                        <div class="card-body">
                            <div class="row" id="recently-viewed">
                                @foreach ($recently_viewed as $board)
                                    @php
                                        $isCustomImage =
                                            $board->image_path &&
                                            (str_contains($board->image_path, '/') ||
                                                str_contains($board->image_path, '\\'));
                                        $isHexColor = $board->image_path && str_starts_with($board->image_path, '#');

                                        if ($isCustomImage) {
                                            $backgroundStyle =
                                                'background-image: url(' .
                                                asset('storage/' . $board->image_path) .
                                                '); background-size: cover; background-position: center;';
                                        } elseif ($isHexColor) {
                                            $backgroundStyle = 'background-color: ' . $board->image_path . ';';
                                        } else {
                                            $backgroundStyle = 'background-color: #1e8c94;';
                                        }
                                    @endphp
                                    <div class="col-xl-3 col-md-6 mb-4">
                                        <div class="card board-card h-100" data-project-id="{{ $board->id }}"
                                            onclick="openMISBoard({{ $board->id }})">
                                            <div class="card-header board-header position-relative"
                                                style="{{ $backgroundStyle }}">
                                                <div class="board-pattern"></div>
                                                <div class="position-absolute" style="top: 10px; right: 10px;">
                                                    <span class="badge bg-success"><i
                                                            class="fas fa-user-graduate me-1"></i>MIS Intern</span>
                                                </div>
                                            </div>
                                            <div class="card-body d-flex flex-column">
                                                <h6 class="mb-0 board-title">{{ $board->title }}</h6>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        {{-- My MIS Boards Section --}}
        <div class="row mb-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-header pb-0">
                        <div class="d-flex justify-content-between align-items-center">
                            <h6><i class="fas fa-clipboard-list me-2"></i>Board MIS Intern Saya</h6>
                            <span class="badge badge-sm bg-gradient-secondary">
                                {{ isset($my_boards) ? $my_boards->count() : 0 }} boards
                            </span>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row" id="my-boards">
                            @if (isset($my_boards))
                                @foreach ($my_boards as $board)
                                    @php
                                        $isCustomImage =
                                            $board->image_path &&
                                            (str_contains($board->image_path, '/') ||
                                                str_contains($board->image_path, '\\'));
                                        $isHexColor = $board->image_path && str_starts_with($board->image_path, '#');

                                        if ($isCustomImage) {
                                            $backgroundStyle =
                                                'background-image: url(' .
                                                asset('storage/' . $board->image_path) .
                                                '); background-size: cover; background-position: center;';
                                        } elseif ($isHexColor) {
                                            $backgroundStyle = 'background-color: ' . $board->image_path . ';';
                                        } else {
                                            $backgroundStyle = 'background-color: #1e8c94;';
                                        }
                                    @endphp
                                    <div class="col-xl-3 col-md-6 mb-4">
                                        <div class="card board-card h-100" data-project-id="{{ $board->id }}"
                                            onclick="openMISBoard({{ $board->id }})">
                                            <div class="card-header board-header position-relative"
                                                style="{{ $backgroundStyle }}">
                                                <div class="board-pattern"></div>
                                                <div class="position-absolute" style="top: 10px; right: 10px;">
                                                    <span class="badge bg-success"><i
                                                            class="fas fa-user-graduate me-1"></i>MIS</span>
                                                </div>
                                                <div class="board-dropdown position-absolute"
                                                    style="top: 10px; left: 10px;">
                                                    <button type="button" class="btn board-options-btn"
                                                        id="boardOptions{{ $board->id }}" data-bs-toggle="dropdown"
                                                        aria-expanded="false" onclick="event.stopPropagation()"
                                                        title="Board Options">
                                                        <i class="fas fa-ellipsis-h"></i>
                                                    </button>
                                                    <ul class="dropdown-menu"
                                                        aria-labelledby="boardOptions{{ $board->id }}">
                                                        <li>
                                                            <a class="dropdown-item"
                                                                onclick="event.stopPropagation(); editMISBoard({{ $board->id }}, '{{ addslashes($board->title) }}', '{{ $board->image_path }}')">
                                                                <i class="fas fa-edit me-2"></i>Ubah board ini
                                                            </a>
                                                        </li>
                                                    </ul>
                                                </div>
                                            </div>
                                            <div class="card-body d-flex flex-column">
                                                <h6 class="mb-0 board-title">{{ $board->title }}</h6>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            @endif

                            {{-- Create New MIS Board Card --}}
                            <div class="col-xl-3 col-md-6 mb-4">
                                <div class="card create-board-card h-100" onclick="openCreateMISBoardModal()">
                                    <div
                                        class="card-body d-flex flex-column justify-content-center align-items-center text-center">
                                        <div
                                            class="icon icon-shape bg-gradient-success shadow text-center border-radius-md mb-3">
                                            <i class="fas fa-plus text-lg opacity-10" aria-hidden="true"></i>
                                        </div>
                                        <h6 class="text-success mb-2">Buat Board MIS Baru</h6>
                                        <p class="text-sm text-muted mb-0">Kelola tugas anak magang</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Shared MIS Boards Section --}}
        @if (isset($shared_boards) && $shared_boards->count() > 0)
            <div class="row mb-4">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header pb-0">
                            <div class="d-flex justify-content-between align-items-center">
                                <h6><i class="fas fa-share-alt me-2"></i>Board MIS Dibagikan</h6>
                                <span class="badge badge-sm bg-gradient-secondary">{{ $shared_boards->count() }}
                                    boards</span>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="row" id="shared-boards">
                                @foreach ($shared_boards as $board)
                                    @php
                                        $isCustomImage =
                                            $board->image_path &&
                                            (str_contains($board->image_path, '/') ||
                                                str_contains($board->image_path, '\\'));
                                        $isHexColor = $board->image_path && str_starts_with($board->image_path, '#');

                                        if ($isCustomImage) {
                                            $backgroundStyle =
                                                'background-image: url(' .
                                                asset('storage/' . $board->image_path) .
                                                '); background-size: cover; background-position: center;';
                                        } elseif ($isHexColor) {
                                            $backgroundStyle = 'background-color: ' . $board->image_path . ';';
                                        } else {
                                            $backgroundStyle = 'background-color: #1e8c94;';
                                        }
                                    @endphp
                                    <div class="col-xl-3 col-md-6 mb-4">
                                        <div class="card board-card h-100" data-project-id="{{ $board->id }}"
                                            onclick="openMISBoard({{ $board->id }})">
                                            <div class="card-header board-header position-relative"
                                                style="{{ $backgroundStyle }}">
                                                <div class="board-pattern"></div>
                                                <div class="position-absolute" style="top: 10px; right: 10px;">
                                                    <div class="d-flex gap-1">
                                                        <span class="badge bg-info"><i
                                                                class="fas fa-share-alt me-1"></i>Dibagikan</span>
                                                        <span class="badge bg-success">MIS</span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="card-body d-flex flex-column">
                                                <h6 class="mb-0 board-title">{{ $board->title }}</h6>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endif

    </div>

    {{-- Create MIS Board Modal --}}
    <div class="modal fade" id="createMISBoardModal" tabindex="-1" aria-labelledby="createMISBoardModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bg-success justify-content-center position-relative">
                    <h5 class="modal-title fw-bold text-white" id="createMISBoardModalLabel">
                        <i class="fas fa-user-graduate me-2"></i>Buat Board MIS Intern
                    </h5>
                    <button type="button" class="btn-close text-white position-absolute" style="right: 1rem;"
                        data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="createMISBoardForm">
                        <input type="hidden" id="misBoardId" name="board_id" value="">
                        <div class="mb-4">
                            <label class="fw-bold mb-2">Judul Board MIS <span class="text-danger">*</span></label>
                            <input type="text" id="misBoardTitle" name="title" class="form-control"
                                placeholder="Contoh: Intern Batch 2024..." required>
                            <small class="text-muted">Board ini akan digunakan untuk mengelola tugas anak magang</small>
                        </div>
                        <div class="mb-4">
                            <label class="fw-bold mb-2">Warna Background</label>
                            <div class="row g-2" id="misBackgroundSelector">
                                @php
                                    $misColors = [
                                        ['color' => '#28a745', 'name' => 'Green'],
                                        ['color' => '#1e8c94', 'name' => 'Teal'],
                                        ['color' => '#17a2b8', 'name' => 'Cyan'],
                                        ['color' => '#6f42c1', 'name' => 'Purple'],
                                        ['color' => '#fd7e14', 'name' => 'Orange'],
                                        ['color' => '#e83e8c', 'name' => 'Pink'],
                                    ];
                                @endphp
                                @foreach ($misColors as $bgColor)
                                    <div class="col-4">
                                        <button type="button"
                                            class="btn shadow-none border-0 p-2 mis-background-option w-100 {{ $loop->first ? 'selected' : '' }}"
                                            style="height: 56px; position: relative; border-radius: 8px; background-color: {{ $bgColor['color'] }};"
                                            data-bg="{{ $bgColor['color'] }}" title="{{ $bgColor['name'] }}">
                                            <i class="fas fa-check mis-background-check text-white"
                                                style="display: {{ $loop->first ? 'block' : 'none' }}; font-size: 18px;"></i>
                                        </button>
                                    </div>
                                @endforeach
                            </div>
                            <input type="hidden" id="misSelectedBackground" name="image_path" value="#28a745">
                        </div>
                        {{-- Member Selection --}}
                        <div class="mb-4">
                            <div class="d-flex justify-content-between align-items-center">
                                <label class="fw-bold mb-0">Anggota Board</label>
                                <div class="member-dropdown">
                                    <button type="button" class="btn btn-outline-success btn-sm mt-3 dropdown-toggle"
                                        id="misMembersDropdownBtn" data-bs-toggle="dropdown" aria-expanded="false">
                                        <i class="fas fa-user-plus me-1"></i> Tambah
                                    </button>
                                    <div class="dropdown-menu py-0" aria-labelledby="misMembersDropdownBtn"
                                        style="width: 350px;" data-bs-auto-close="outside">
                                        <div class="dropdown-header text-center">
                                            <h5 class="dropdown-title fw-bold mt-2">Anggota</h5>
                                        </div>
                                        <div class="dropdown-content p-3">
                                            <div class="mb-3">
                                                <input type="text" class="form-control" id="misMemberSearch"
                                                    placeholder="Cari anggota...">
                                            </div>
                                            <div class="mb-3">
                                                <h6 class="dropdown-label text-dark mb-2">Anggota yang dipilih</h6>
                                                <div id="misBoardMembers">
                                                    <p class="dropdown-label text-muted mb-0 text-center py-2">Tidak ada
                                                        anggota</p>
                                                </div>
                                            </div>
                                            <div>
                                                <h6 class="dropdown-label text-dark mb-2">Pengguna yang tersedia</h6>
                                                <div id="misAvailableUsers" style="max-height: 200px; overflow-y: auto;">
                                                    @if (isset($available_users) && count($available_users) > 0)
                                                        @foreach ($available_users as $user)
                                                            <div class="user-item" data-user-id="{{ $user['id'] }}">
                                                                <img src="{{ $user['image'] }}"
                                                                    alt="{{ $user['name'] }}" class="user-avatar">
                                                                <div class="user-info flex-grow-1">
                                                                    <h6>{{ $user['name'] }}</h6>
                                                                </div>
                                                            </div>
                                                        @endforeach
                                                    @else
                                                        <p class="dropdown-label text-muted text-center py-2">Tidak ada
                                                            pengguna yang tersedia</p>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="content-container">
                                <div id="misSelectedMembersDisplay">
                                    <div class="text-center text-muted py-3">
                                        <p class="mb-0">Tidak ada anggota yang dipilih</p>
                                        <small>Klik "Tambah" untuk menambahkan anggota tim</small>
                                    </div>
                                </div>
                            </div>
                            <input type="hidden" id="misSelectedMemberIds" name="member_ids" value="">
                        </div>
                    </form>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="button" class="btn bg-success text-white fw-bold" id="createMISBoardSubmit">
                        <i class="fas fa-check me-1"></i> <span id="misSubmitBtnText">Buat Board</span>
                    </button>
                </div>
            </div>
        </div>
    </div>

@endsection

@push('css')
    <style>
        /* Board Cards */
        .board-card {
            cursor: pointer;
            transition: all 0.2s ease;
            border: 1.5px solid #e0e0e0;
            border-radius: 8px;
            display: flex;
            flex-direction: column;
            height: 100%;
            overflow: hidden;
        }

        .board-card:hover {
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.12);
            transform: translateY(-2px);
        }

        .board-card .board-header {
            min-height: 120px;
            position: relative;
            border-radius: 8px 8px 0 0;
            padding: 16px 20px;
            margin: 0;
        }

        .board-card .card-header.board-header {
            padding: 16px 20px;
            margin-bottom: 0;
            background-color: transparent;
            border-radius: 8px 8px 0 0;
        }

        .board-card.card {
            border-radius: 8px;
            overflow: hidden;
        }

        .board-card .card-body {
            padding: 16px 20px;
            flex-grow: 1;
            display: flex;
            flex-direction: column;
            margin: 0;
            border-radius: 0 0 8px 8px;
        }

        .board-card .card-body h6 {
            font-weight: 600;
            margin-bottom: 16px;
            line-height: 1.4;
            word-wrap: break-word;
        }

        .board-title {
            flex-grow: 1;
            display: flex;
            align-items: center;
        }

        /* Create New Board Card */
        .create-board-card {
            cursor: pointer;
            transition: all 0.2s ease;
            border: 2px dashed #28a745;
            background-color: #ffffff;
            border-radius: 8px;
        }

        .create-board-card:hover {
            background-color: #f0fff4;
            border-color: #1e7e34;
        }

        /* Board Options Button */
        .board-options-btn {
            border: none;
            background: rgba(0, 0, 0, 0.3);
            color: rgba(255, 255, 255, 0.9);
            padding: 5px 9px;
            border-radius: 8px;
            backdrop-filter: blur(5px);
            box-shadow: none;
        }

        .board-options-btn:hover,
        .board-options-btn:focus {
            background: rgba(0, 0, 0, 0.5);
            color: #ffffff;
            box-shadow: none;
        }

        /* Background Selection */
        .mis-background-option {
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .mis-background-option:hover {
            transform: scale(1.05);
        }

        .mis-background-option.selected {
            border: 3px solid #fff !important;
            box-shadow: 0 0 0 2px #28a745;
        }

        .mis-background-check {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            text-shadow: 0 1px 3px rgba(0, 0, 0, 0.3);
        }

        /* Dropdown */
        .dropdown-menu {
            border: 1px solid rgba(0, 0, 0, 0.1);
            border-radius: 8px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            padding: 8px 0;
        }

        .modal .dropdown-menu {
            z-index: 1060;
        }

        .dropdown-item {
            padding: 8px 16px;
            font-size: 14px;
            color: #495057;
            display: flex;
            align-items: center;
        }

        .dropdown-item:hover {
            background-color: #f8f9fa;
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

        #createMISBoardModal .dropdown-toggle {
            width: 112px;
        }

        #createMISBoardModal .dropdown-toggle::after {
            display: none !important;
        }

        #misMembersDropdownBtn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        /* Member Selection */
        .user-item {
            display: flex;
            align-items: center;
            padding: 8px 12px;
            cursor: pointer;
            border-radius: 6px;
            transition: background-color 0.2s ease;
        }

        .user-item:hover {
            background-color: #f8f9fa;
        }

        .user-avatar {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            object-fit: cover;
            margin-right: 12px;
        }

        .selected-member-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            object-fit: cover;
            margin-right: 10px;
        }

        .user-info h6 {
            margin: 0;
            font-size: 14px;
            font-weight: 600;
            color: #333;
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

        .remove-member-btn {
            background: none;
            border: none;
            color: #dc3545;
            cursor: pointer;
            padding: 4px 8px;
            font-size: 14px;
            border-radius: 4px;
            opacity: 0.7;
            transition: opacity 0.2s;
        }

        .remove-member-btn:hover {
            opacity: 1;
            background-color: #fff5f5;
        }
    </style>
@endpush

@push('js')
    <script>
        // Navigate to MIS Board show page
        function openMISBoard(boardId) {
            window.location.href = `{{ url('misintern/show') }}/${boardId}`;
        }

        // Open create board modal
        function openCreateMISBoardModal() {
            resetMISForm();
            document.getElementById('createMISBoardModalLabel').innerHTML =
                '<i class="fas fa-user-graduate me-2"></i>Buat Board MIS Intern';
            document.getElementById('misSubmitBtnText').textContent = 'Buat Board';
            document.getElementById('misBoardId').value = '';
            new bootstrap.Modal(document.getElementById('createMISBoardModal')).show();
        }

        // Edit board
        function editMISBoard(boardId, boardTitle, imagePath) {
            const dropdownBtn = document.getElementById(`boardOptions${boardId}`);
            if (dropdownBtn) {
                bootstrap.Dropdown.getOrCreateInstance(dropdownBtn).hide();
            }

            resetMISForm();
            document.getElementById('createMISBoardModalLabel').innerHTML =
                '<i class="fas fa-edit me-2"></i>Ubah Board MIS';
            document.getElementById('misSubmitBtnText').textContent = 'Simpan Perubahan';
            document.getElementById('misBoardId').value = boardId;
            document.getElementById('misBoardTitle').value = boardTitle;

            // Set background color
            if (imagePath && imagePath.startsWith('#')) {
                document.getElementById('misSelectedBackground').value = imagePath;
                document.querySelectorAll('.mis-background-option').forEach(btn => {
                    btn.classList.remove('selected');
                    btn.querySelector('.mis-background-check').style.display = 'none';
                    if (btn.dataset.bg === imagePath) {
                        btn.classList.add('selected');
                        btn.querySelector('.mis-background-check').style.display = 'block';
                    }
                });
            }

            new bootstrap.Modal(document.getElementById('createMISBoardModal')).show();
        }

        // Reset form
        function resetMISForm() {
            document.getElementById('createMISBoardForm').reset();
            document.getElementById('misBoardId').value = '';
            document.getElementById('misSelectedBackground').value = '#28a745';
            document.getElementById('misSelectedMemberIds').value = '';
            misSelectedMembers = [];
            renderMisSelectedMembers();
            renderMisAvailableUsers();

            document.querySelectorAll('.mis-background-option').forEach((btn, index) => {
                btn.classList.toggle('selected', index === 0);
                btn.querySelector('.mis-background-check').style.display = index === 0 ? 'block' : 'none';
            });
        }

        // Member selection
        let misAvailableUsers = @json($available_users ?? []);
        let misSelectedMembers = [];
        let misCurrentPage = 1;
        let misHasMoreUsers = true;
        let misIsLoadingUsers = false;
        let misCurrentSearchTerm = '';
        let misCurrentUserRequest = null;

        const misMembersDropdown = document.getElementById('misMembersDropdownBtn');
        if (misMembersDropdown) {
            misMembersDropdown.addEventListener('shown.bs.dropdown', () => {
                misCurrentPage = 1;
                misHasMoreUsers = true;
                misAvailableUsers = [];
                loadMisAvailableUsers(true);
            });

            const dropdownMenu = document.querySelector('#misMembersDropdownBtn + .dropdown-menu');
            if (dropdownMenu) {
                dropdownMenu.addEventListener('click', (e) => e.stopPropagation());
            }
        }

        function loadMisAvailableUsers(reset = false) {
            if (misIsLoadingUsers || (!misHasMoreUsers && !reset)) return;

            if (misCurrentUserRequest) {
                misCurrentUserRequest.abort();
            }

            misIsLoadingUsers = true;
            const container = document.getElementById('misAvailableUsers');
            const controller = new AbortController();
            misCurrentUserRequest = controller;

            if (reset) {
                misCurrentPage = 1;
                misHasMoreUsers = true;
                container.innerHTML =
                    '<p class="dropdown-label text-center py-2"><i class="fas fa-spinner fa-spin" style="font-size: 14px;"></i> Memuat anggota...</p>';
            }

            fetch(`{{ url('/api/users') }}?page=${misCurrentPage}&per_page=20&search=${encodeURIComponent(misCurrentSearchTerm)}`, {
                    method: 'GET',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json',
                    },
                    credentials: 'same-origin',
                    signal: controller.signal
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        const existingIds = new Set(misAvailableUsers.map(u => u.id));
                        const newUsers = data.users.filter(u => !existingIds.has(u.id));
                        misAvailableUsers = reset ? data.users : [...misAvailableUsers, ...newUsers];
                        misHasMoreUsers = data.pagination.has_more;
                        renderMisAvailableUsers();
                    } else {
                        container.innerHTML =
                            '<p class="dropdown-label text-danger text-center py-2">Gagal memuat anggota</p>';
                    }
                })
                .catch(error => {
                    if (error.name === 'AbortError') return;
                    container.innerHTML =
                        '<p class="dropdown-label text-danger text-center py-2">Gagal memuat anggota</p>';
                })
                .finally(() => {
                    misIsLoadingUsers = false;
                    misCurrentUserRequest = null;
                });
        }

        function renderMisAvailableUsers() {
            const container = document.getElementById('misAvailableUsers');
            const unselectedUsers = misAvailableUsers.filter(user =>
                !misSelectedMembers.some(member => member.id === user.id)
            );

            if (unselectedUsers.length === 0 && !misHasMoreUsers) {
                container.innerHTML =
                    '<p class="dropdown-label text-muted text-center py-2">Tidak ada anggota yang tersedia</p>';
                return;
            }

            container.innerHTML = unselectedUsers.map(user => `
                <div class="user-item" data-user-id="${user.id}">
                    <img src="${user.image}" alt="${user.name}" class="user-avatar">
                    <div class="user-info flex-grow-1">
                        <h6>${user.name}</h6>
                        <small>${user.email || ''}</small>
                    </div>
                </div>
            `).join('');

            if (misHasMoreUsers) {
                const loadMoreBtn = document.createElement('div');
                loadMoreBtn.className = 'text-center py-2';
                loadMoreBtn.innerHTML =
                    '<button type="button" class="btn btn-sm btn-outline-success" id="misLoadMoreUsersBtn">Muat lebih banyak</button>';
                container.appendChild(loadMoreBtn);
                document.getElementById('misLoadMoreUsersBtn').addEventListener('click', (e) => {
                    e.stopPropagation();
                    misCurrentPage++;
                    loadMisAvailableUsers(false);
                });
            }

            container.querySelectorAll('.user-item').forEach(item => {
                item.addEventListener('click', function() {
                    const userId = parseInt(this.dataset.userId);
                    const user = misAvailableUsers.find(u => u.id === userId);
                    if (user && !misSelectedMembers.some(m => m.id === userId)) {
                        misSelectedMembers.push(user);
                        renderMisAvailableUsers();
                        renderMisSelectedMembers();
                        updateMisHiddenInput();
                    }
                });
            });

            // Infinite scroll
            container.removeEventListener('scroll', handleMisUserScroll);
            container.addEventListener('scroll', handleMisUserScroll);
        }

        function handleMisUserScroll(e) {
            const {
                scrollTop,
                scrollHeight,
                clientHeight
            } = e.target;
            if (scrollHeight - scrollTop - clientHeight < 50 && misHasMoreUsers && !misIsLoadingUsers) {
                misCurrentPage++;
                loadMisAvailableUsers(false);
            }
        }

        function renderMisSelectedMembers() {
            const container = document.getElementById('misSelectedMembersDisplay');
            const dropdownContainer = document.getElementById('misBoardMembers');

            if (misSelectedMembers.length === 0) {
                container.innerHTML = `
                    <div class="text-center text-muted py-3">
                        <p class="mb-0">Tidak ada anggota yang dipilih</p>
                        <small>Klik "Tambah" untuk menambahkan anggota tim</small>
                    </div>`;
                dropdownContainer.innerHTML =
                    '<p class="dropdown-label text-muted mb-0 text-center py-2">Tidak ada anggota</p>';
                return;
            }

            container.innerHTML = misSelectedMembers.map(user => `
                <div class="selected-member-item d-flex align-items-center p-2 mb-1 border rounded">
                    <img src="${user.image}" alt="${user.name}" class="user-avatar" style="width:32px;height:32px;">
                    <span class="flex-grow-1 fw-semibold" style="font-size:14px;">${user.name}</span>
                    <button type="button" class="remove-member-btn" onclick="removeMisMember(${user.id})">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            `).join('');

            dropdownContainer.innerHTML = misSelectedMembers.map(user => `
                <div class="selected-member-dropdown-item">
                    <img src="${user.image}" alt="${user.name}" class="user-avatar">
                    <div class="user-info flex-grow-1"><h6>${user.name}</h6></div>
                    <button type="button" class="remove-member-btn" onclick="removeMisMember(${user.id})">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            `).join('');
        }

        function removeMisMember(userId) {
            misSelectedMembers = misSelectedMembers.filter(m => m.id !== userId);
            renderMisSelectedMembers();
            renderMisAvailableUsers();
            updateMisHiddenInput();
        }

        function updateMisHiddenInput() {
            document.getElementById('misSelectedMemberIds').value = misSelectedMembers.map(m => m.id).join(',');
        }

        // Search member
        const misMemberSearchEl = document.getElementById('misMemberSearch');
        if (misMemberSearchEl) {
            let misSearchTimeout;
            misMemberSearchEl.addEventListener('input', (e) => {
                misCurrentSearchTerm = e.target.value.toLowerCase();
                clearTimeout(misSearchTimeout);
                misSearchTimeout = setTimeout(() => {
                    misCurrentPage = 1;
                    misHasMoreUsers = true;
                    misAvailableUsers = [];
                    loadMisAvailableUsers(true);
                }, 300);
            });
        }

        // Initialize
        document.addEventListener('DOMContentLoaded', function() {
            // Background selection
            document.querySelectorAll('.mis-background-option').forEach(btn => {
                btn.addEventListener('click', function(e) {
                    e.preventDefault();

                    document.querySelectorAll('.mis-background-option').forEach(b => {
                        b.classList.remove('selected');
                        b.querySelector('.mis-background-check').style.display = 'none';
                    });

                    this.classList.add('selected');
                    this.querySelector('.mis-background-check').style.display = 'block';
                    document.getElementById('misSelectedBackground').value = this.dataset.bg;
                });
            });

            // Form submission
            document.getElementById('createMISBoardSubmit').addEventListener('click', function(e) {
                e.preventDefault();

                const form = document.getElementById('createMISBoardForm');
                const title = document.getElementById('misBoardTitle').value.trim();
                const boardId = document.getElementById('misBoardId').value;
                const imagePath = document.getElementById('misSelectedBackground').value;
                const memberIds = document.getElementById('misSelectedMemberIds').value;
                const isEditMode = boardId !== '';

                if (!title) {
                    showAlert('danger', 'Judul board tidak boleh kosong');
                    return;
                }

                const submitBtn = this;
                const originalText = submitBtn.innerHTML;
                submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i> Menyimpan...';
                submitBtn.disabled = true;

                fetch('{{ url('misintern') }}', {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'X-Requested-With': 'XMLHttpRequest',
                            'Content-Type': 'application/json',
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify({
                            title: title,
                            image_path: imagePath,
                            member_ids: memberIds
                        })
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            bootstrap.Modal.getInstance(document.getElementById('createMISBoardModal'))
                                .hide();
                            showAlert('success', data.message || 'Board MIS berhasil dibuat!');

                            // Reload page to show new board
                            setTimeout(() => {
                                window.location.reload();
                            }, 1000);
                        } else {
                            showAlert('danger', data.message || 'Gagal membuat board');
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        showAlert('danger', 'Terjadi kesalahan saat menyimpan board');
                    })
                    .finally(() => {
                        submitBtn.innerHTML = originalText;
                        submitBtn.disabled = false;
                    });
            });
        });
    </script>
@endpush
