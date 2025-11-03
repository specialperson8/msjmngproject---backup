@extends('layouts.app', ['class' => 'g-sidenav-show bg-gray-100'])

@section('content')
    @include('layouts.navbars.auth.topnav', ['title' => ''])
    @include('components.search')
    @include('components.kanban-alert')
    <div class="container-fluid py-4">

        {{-- FIXME: Implementasi masih salah. Kayake perlu ganti database --}}
        {{-- Recently Viewed Section --}}
        @if (isset($recently_viewed) && $recently_viewed->count() > 0)
            <div class="row mb-4">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header pb-0">
                            <h6>Recently Viewed</h6>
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
                                            $backgroundStyle = 'background-color: #1e8c94;'; // fallback to primary color
                                        }
                                    @endphp
                                    <div class="col-xl-3 col-md-6 mb-4">
                                        <div class="card board-card h-100" data-project-id="{{ $board->id }}"
                                            onclick="openBoard({{ $board->id }})">
                                            <div class="card-header board-header position-relative"
                                                style="{{ $backgroundStyle }}">
                                                <div class="board-pattern"></div>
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

        {{-- My Boards Section --}}
        <div class="row mb-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-header pb-0">
                        <div class="d-flex justify-content-between align-items-center">
                            <h6>My Boards</h6>
                            <span
                                class="badge badge-sm bg-gradient-secondary">{{ isset($my_boards) ? $my_boards->count() : 0 }}
                                boards</span>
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
                                            $backgroundStyle = 'background-color: #1e8c94;'; // fallback to primary color
                                        }
                                    @endphp
                                    <div class="col-xl-3 col-md-6 mb-4">
                                        <div class="card board-card h-100" data-project-id="{{ $board->id }}"
                                            onclick="openBoard({{ $board->id }})">
                                            <div class="card-header board-header position-relative"
                                                style="{{ $backgroundStyle }}">
                                                <div class="board-pattern"></div>
                                                <div class="board-dropdown position-absolute"
                                                    style="top: 10px; right: 10px;">
                                                    <button type="button" class="btn board-options-btn"
                                                        id="boardOptions{{ $board->id }}" data-bs-toggle="dropdown"
                                                        aria-expanded="false" onclick="event.stopPropagation()"
                                                        title="Board Options">
                                                        <i class="fas fa-ellipsis-h"></i>
                                                    </button>
                                                    <ul class="dropdown-menu dropdown-menu-end"
                                                        aria-labelledby="boardOptions{{ $board->id }}">
                                                        <li>
                                                            <a class="dropdown-item"
                                                                onclick="event.stopPropagation(); archiveBoard({{ $board->id }}, '{{ $board->title }}')">
                                                                <i class="fas fa-archive me-2"></i>
                                                                Archive this board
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

                            {{-- Create New Board Card --}}
                            <div class="col-xl-3 col-md-6 mb-4">
                                <div class="card create-board-card h-100" onclick="openCreateBoardModal()">
                                    <div
                                        class="card-body d-flex flex-column justify-content-center align-items-center text-center">
                                        <div
                                            class="icon icon-shape bg-gradient-primary shadow text-center border-radius-md mb-3">
                                            <i class="fas fa-plus text-lg opacity-10" aria-hidden="true"></i>
                                        </div>
                                        <h6 class="text-primary mb-2">Create New Board</h6>
                                        <p class="text-sm text-muted mb-0">Start organizing your project</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Shared Boards Section --}}
        @if (isset($shared_boards) && $shared_boards->count() > 0)
            <div class="row mb-4">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header pb-0">
                            <div class="d-flex justify-content-between align-items-center">
                                <h6>Shared with You</h6>
                                <span class="badge badge-sm bg-gradient-secondary">{{ $shared_boards->count() }}
                                    boards</span>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="row" id="shared-boards">
                                @php
                                    // Ambil user_id dari session (bukan auth()->id())
                                    $currentUsername = session('username');
                                    $currentUserId = null;
                                    if ($currentUsername) {
                                        $u = \App\Models\User::find($currentUsername);
                                        $currentUserId = $u ? $u->id : null;
                                    }

                                    $boardIds = isset($shared_boards) ? $shared_boards->pluck('id') : collect();

                                    // Map pivot: [board_id => role_in_board]
                                    $boardRoles = \DB::table('board_user')
                                        ->where('user_id', $currentUserId)
                                        ->whereIn('board_id', $boardIds)
                                        ->pluck('role_in_board', 'board_id');
                                @endphp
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
                                            $backgroundStyle = 'background-color: #1e8c94;'; // fallback to primary color
                                        }

                                        // Tentukan role user pada board ini
                                        $roleInBoard = null;
                                        if (isset($board->pivot) && isset($board->pivot->role_in_board)) {
                                            $roleInBoard = $board->pivot->role_in_board;
                                        } else {
                                            $roleInBoard = $boardRoles->get($board->id);
                                        }
                                        $isAdminMember = is_string($roleInBoard) && strtolower(trim($roleInBoard)) === 'admin';
                                    @endphp
                                    <div class="col-xl-3 col-md-6 mb-4">
                                        <div class="card board-card h-100" data-project-id="{{ $board->id }}"
                                            onclick="openBoard({{ $board->id }})">
                                            <div class="card-header board-header position-relative"
                                                style="{{ $backgroundStyle }}">
                                                <div class="board-pattern"></div>
                                                <div class="position-absolute" style="top: 10px; right: 10px;">
                                                    <div class="d-flex">
                                                        <div class="shared-board-label backdrop-blur">
                                                            <i class="fas fa-share-alt"></i>
                                                            <span>Shared</span>
                                                        </div>
                                                        @if ($isAdminMember)
                                                            <div class="shared-board-label backdrop-blur ms-1 admin-board-label" title="Role: {{ $roleInBoard }}">
                                                                <i class="fas fa-user-shield"></i>
                                                                <span>Admin</span>
                                                            </div>
                                                        @endif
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

    {{-- Create Board Modal --}}
    <div class="modal fade" id="createBoardModal" tabindex="-1" aria-labelledby="createBoardModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bg-primary justify-content-center position-relative">
                    <h5 class="modal-title fw-bold text-white" id="createBoardModalLabel">
                        Create Board
                    </h5>
                    <button type="button" class="btn-close text-white position-absolute" style="right: 1rem;"
                        data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="createBoardForm">
                        <div class="mb-4">
                            <label class="fw-bold mb-2">Board Title <span class="text-danger">*</span></label>
                            <input type="text" id="boardTitle" name="title" class="form-control"
                                placeholder="Enter board title here..." required>
                        </div>
                        <div class="mb-4">
                            <label class="fw-bold mb-2">Background</label>

                            {{-- Pick a Color Section --}}
                            <div class="mb-3">
                                <h6 class="text-sm fw-semibold text-muted ms-1 mb-2">Pick a color</h6>
                                <div class="row g-2" id="backgroundSelector">
                                    @php
                                        $customColors = [
                                            ['color' => '#1e8c94', 'name' => 'Primary'],
                                            ['color' => '#758A93', 'name' => 'Secondary'],
                                            ['color' => '#44444E', 'name' => 'Dark'],
                                            ['color' => '#FFE8A3', 'name' => 'Light Yellow'],
                                            ['color' => '#A3E0FF', 'name' => 'Light Blue'],
                                            ['color' => '#FFB6B9', 'name' => 'Light Pink'],
                                        ];
                                    @endphp
                                    @foreach ($customColors as $bgColor)
                                        <div class="col-4">
                                            <button type="button"
                                                class="btn shadow-none border-0 p-2 background-option w-100 {{ $loop->first ? 'selected' : '' }}"
                                                style="height: 56px; position: relative; border-radius: 8px; background-color: {{ $bgColor['color'] }};"
                                                data-bg="{{ $bgColor['color'] }}" data-type="color"
                                                title="{{ $bgColor['name'] }}">
                                                <i class="fas fa-check background-check"
                                                    style="display: {{ $loop->first ? 'block' : 'none' }};"></i>
                                            </button>
                                        </div>
                                    @endforeach
                                </div>
                            </div>

                            {{-- Choose Your Own Image Section --}}
                            <div>
                                <h6 class="text-sm fw-semibold text-muted ms-1 mb-2">Or choose your own image</h6>
                                <div class="custom-image-upload-container">
                                    <input type="file" id="customImageInput" name="custom_image" accept="image/*"
                                        class="d-none">
                                    <button type="button" class="btn btn-outline-secondary w-100 custom-image-upload-btn"
                                        id="customImageUploadBtn"
                                        onclick="document.getElementById('customImageInput').click()">
                                        <div class="upload-content">
                                            <i class="fas fa-cloud-upload-alt mb-2" style="font-size: 28px;"></i>
                                            <div class="fw-semibold">Upload Image</div>
                                            <small class="text-muted">Click to browse or drag and drop</small>
                                        </div>
                                    </button>
                                    <div id="imagePreviewContainer" class="mt-2" style="display: none;">
                                        <div class="position-relative d-inline-block">
                                            <img id="imagePreview" src="" alt="Preview" class="img-thumbnail"
                                                style="max-height: 120px; border-radius: 8px;">
                                            <button type="button" class="btn btn-sm btn-danger position-absolute"
                                                id="removeImageBtn"
                                                style="top: -8px; right: -8px; width: 24px; height: 24px; padding: 0; border-radius: 50%;"
                                                title="Remove image">
                                                <i class="fas fa-times" style="font-size: 12px;"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <input type="hidden" id="selectedBackground" name="background" value="#1e8c94">
                            <input type="hidden" id="backgroundType" name="background_type" value="color">
                        </div>
                        <div class="mb-4">
                            <div class="d-flex justify-content-between align-items-center">
                                <label class="fw-bold mb-0">Team Members</label>
                                <div class="member-dropdown">
                                    <button type="button" class="btn btn-outline-primary btn-sm mt-3 dropdown-toggle"
                                        id="membersDropdownBtn" data-bs-toggle="dropdown" aria-expanded="false">
                                        <i class="fas fa-user-plus me-1"></i> Add
                                    </button>
                                    <div class="dropdown-menu py-0" aria-labelledby="membersDropdownBtn"
                                        style="width: 350px;" data-bs-auto-close="outside">
                                        <div class="dropdown-header text-center">
                                            <h5 class="dropdown-title fw-bold mt-2">
                                                Member
                                            </h5>
                                        </div>
                                        <div class="dropdown-content p-3">
                                            <div class="mb-3">
                                                <input type="text" class="form-control form-control" id="memberSearch"
                                                    placeholder="Search members">
                                            </div>
                                            <div class="mb-3">
                                                <h6 class="dropdown-label text-dark mb-2">Selected Members</h6>
                                                <div id="boardMembers">
                                                    <p class="dropdown-label text-muted mb-0 text-center py-2">No members
                                                    </p>
                                                </div>
                                            </div>
                                            <div>
                                                <h6 class="dropdown-label text-dark mb-2">Available Users</h6>
                                                <div id="availableUsers" style="max-height: 200px; overflow-y: auto;">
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
                                                        <p class="dropdown-label text-muted text-center py-2">No more users
                                                            available</p>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="content-container">
                                <div id="selectedMembersDisplay">
                                    <div class="text-center text-muted py-3">
                                        <p class="mb-0">No members selected</p>
                                        <small>Click "Add" to invite team members</small>
                                    </div>
                                </div>
                            </div>
                            <input type="hidden" id="selectedMemberIds" name="member_ids" value="">
                        </div>
                    </form>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn bg-primary text-white w-100 fw-bold" id="createBoardSubmit">
                        <i class="fas fa-check me-1"></i> Create Board
                    </button>
                </div>
            </div>
        </div>
    </div>

    {{-- Archive Board Confirmation Modal --}}
    <div class="modal fade" id="archiveModal" tabindex="-1" aria-labelledby="archiveModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bg-danger">
                    <h5 class="modal-title fw-bold text-white" id="archiveModalLabel">Archive Board</h5>
                    <button type="button" class="btn-close text-white" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p class="mb-3">Are you sure you want to archive <strong id="archiveBoardTitle">this board</strong>?
                    </p>
                    <div class="info-box d-flex align-items-start p-3 rounded"
                        style="background-color: #e3f2fd; border-left: 4px solid #11cdef;">
                        <i class="fas fa-info-circle me-2 mt-1 text-info"></i>
                        <small>Board ini akan dipindahkan ke Menu Archive dan tidak lagi muncul di Board aktif Anda. Cek
                            kembali apakah ada kartu yang masih aktif. </small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-danger" id="confirmArchive">
                        <i class="fas fa-archive me-1"></i> Archive Board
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
        }

        .board-card .board-header {
            min-height: 120px;
            position: relative;
            border-radius: 8px 8px 0 0;
            padding: 16px 20px;
            margin: 0;
            /* border: none; */
            /* border-bottom: none; */
        }

        /* Override Bootstrap card-header defaults for board headers */
        .board-card .card-header.board-header {
            padding: 16px 20px;
            margin-bottom: 0;
            background-color: transparent;
            /* border-bottom: none; */
            border-radius: 8px 8px 0 0;
        }

        /* Ensure card container has proper border radius */
        .board-card.card {
            border-radius: 8px;
            /* border: none; */
            overflow: hidden;
        }

        .board-card .card-body,
        .create-board-card .card-body {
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

        /* Create Board Card */
        .create-board-card {
            cursor: pointer;
            transition: all 0.2s ease;
            border: 2px dashed #dee2e6;
            background-color: #ffffff;
            border-radius: 8px;
        }

        .create-board-card:hover {
            background-color: #f8f9fa;
            border-color: #6c757d;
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
            background: rgba(0, 0, 0, 0.2);
            color: #ffffff;
            box-shadow: none;
        }

        .board-options-btn i {
            font-size: 14px;
            font-weight: 600;
        }

        /* Shared Board Label */
        .shared-board-label {
            border: none;
            background: rgba(0, 0, 0, 0.3);
            color: rgba(255, 255, 255, 0.9);
            padding: 6px 12px;
            border-radius: 20px;
            backdrop-filter: blur(5px);
            display: flex;
            align-items: center;
            font-size: 11px;
            font-weight: bold;
        }

        .shared-board-label i {
            font-size: 12px;
            margin-right: 4px;
        }

        .admin-board-label {
            background: rgba(0, 0, 0, 0.3);
            /* hijau transparan */
        }

        /* Shared Badge */
        .backdrop-blur {
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
        }

        /* Dropdown Menu */
        #createBoardModal .dropdown-toggle {
            width: 112px;
        }

        #createBoardModal .dropdown-toggle::after {
            display: none !important;
        }

        .dropdown-menu {
            border: 1px solid rgba(0, 0, 0, 0.1);
            border-radius: 8px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            padding: 8px 0;
            min-width: 180px;
            z-index: 1050;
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

        /* Modal Styles */
        .background-option {
            min-height: 80px;
            min-width: 120px;
            position: relative;
            cursor: pointer;
        }

        .background-check {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            color: white;
            font-size: 14px;
            text-shadow: 0 1px 2px rgba(0, 0, 0, 0.5);
            font-weight: bold;
        }

        /* Custom Image Upload */
        .custom-image-upload-container {
            width: 100%;
        }

        .custom-image-upload-btn {
            min-height: 140px;
            border: 2px dashed #dee2e6;
            border-radius: 8px;
            background-color: #ffffff;
            transition: all 0.2s ease;
            cursor: pointer;
            padding: 20px;
        }

        .custom-image-upload-btn:hover {
            background-color: #f8f9fa;
            border-color: #6c757d;
        }

        .custom-image-upload-btn.has-image {
            border-style: solid;
            border-color: #5e72e4;
            background-color: #f0f2ff;
        }

        .custom-image-upload-btn .upload-content {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            color: #6c757d;
        }

        .custom-image-upload-btn:hover .upload-content {
            color: #495057;
        }

        .custom-image-upload-btn .upload-content i {
            color: #5e72e4;
            opacity: 0.7;
        }

        .custom-image-upload-btn:hover .upload-content i {
            opacity: 1;
        }

        #imagePreviewContainer .img-thumbnail {
            border: 2px solid #e9ecef;
            padding: 4px;
            background-color: #fff;
        }

        /* User Selection */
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
            width: 32px;
            height: 32px;
            border-radius: 6px;
            font-size: 30px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* Archive Modal */
        #archiveModal .modal-header {
            border-bottom: 1px solid rgba(255, 255, 255, 0.2);
        }

        #archiveModal .modal-body {
            padding: 32px 24px;
        }

        #archiveModal .modal-footer {
            border-top: 1px solid #dee2e6;
            padding: 16px 24px;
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
    </style>
@endpush

@push('js')
    <script>
        // Search functionality
        const searchInput = document.getElementById('searchInput');
        if (searchInput) {
            searchInput.addEventListener('input', function(e) {
                const searchTerm = e.target.value.toLowerCase();
                const allCards = document.querySelectorAll('.board-card');

                allCards.forEach(card => {
                    const title = card.querySelector('h6');
                    if (title) {
                        const titleText = title.textContent.toLowerCase();
                        card.style.display = titleText.includes(searchTerm) ? '' : 'none';
                    }
                });
            });
        }

        // Open board function
        function openBoard(projectId) {
            window.location.href = `{{ url('boards/show') }}/${projectId}`;
        }

        // Archive board function
        function archiveBoard(boardId, boardTitle) {

            // Close any open dropdown menu
            const dropdownBtn = document.getElementById('boardOptions' + boardId);
            if (dropdownBtn) {
                const dropdownInstance = bootstrap.Dropdown.getOrCreateInstance(dropdownBtn);
                dropdownInstance.hide();
            }

            const allBoardCards = document.querySelectorAll(`[data-project-id="${boardId}"]`);

            document.getElementById('archiveBoardTitle').textContent = boardTitle;
            const confirmBtn = document.getElementById('confirmArchive');
            confirmBtn.setAttribute('data-board-id', boardId);
            confirmBtn.setAttribute('data-board-title', boardTitle);
            confirmBtn.allBoardCardElements = Array.from(allBoardCards).map(card => card.closest('.col-xl-3'));

            const modal = new bootstrap.Modal(document.getElementById('archiveModal'));
            modal.show();
        }

        // Open create board modal
        function openCreateBoardModal() {
            const modal = new bootstrap.Modal(document.getElementById('createBoardModal'));
            modal.show();
        }

        // Create board functionality
        document.addEventListener('DOMContentLoaded', function() {
            const createBoardSubmit = document.getElementById('createBoardSubmit');

            // Handle confirm archive button click
            document.getElementById('confirmArchive').addEventListener('click', function() {
                const boardId = this.getAttribute('data-board-id');
                const boardTitle = this.getAttribute('data-board-title');

                if (!boardId) return;

                this.disabled = true;
                this.innerHTML =
                    '<span class="text-white"><i class="fas fa-spinner fa-spin me-1"></i> Archiving...</span>';

                fetch(`{{ url('boards') }}/${boardId}/archive`, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'X-Requested-With': 'XMLHttpRequest',
                            'Content-Type': 'application/json'
                        },
                        body: JSON.stringify({
                            action: 'archive'
                        })
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            const modal = bootstrap.Modal.getInstance(document.getElementById(
                                'archiveModal'));
                            modal.hide();

                            let boardColumnsToRemove = this.allBoardCardElements || [];

                            if (boardColumnsToRemove.length === 0) {
                                const allBoardCards = document.querySelectorAll(
                                    `[data-project-id="${boardId}"]`);
                                boardColumnsToRemove = Array.from(allBoardCards).map(card => card
                                    .closest('.col-xl-3')).filter(col => col !== null);
                            }

                            if (boardColumnsToRemove.length > 0) {
                                const sectionsToUpdate = new Set();

                                boardColumnsToRemove.forEach((boardColumn, index) => {
                                    if (boardColumn) {
                                        if (boardColumn.closest('#recently-viewed')) {
                                            sectionsToUpdate.add('recently-viewed');
                                        }
                                        if (boardColumn.closest('#my-boards')) {
                                            sectionsToUpdate.add('my-boards');
                                        }

                                        setTimeout(() => {
                                            boardColumn.style.transition =
                                                'all 0.3s ease';
                                            boardColumn.style.opacity = '0';
                                            boardColumn.style.transform = 'scale(0.8)';

                                            setTimeout(() => {
                                                boardColumn.remove();

                                                if (index ===
                                                    boardColumnsToRemove
                                                    .length - 1) {
                                                    updateSectionCounts(
                                                        sectionsToUpdate);
                                                    showAlert('success',
                                                        `Board "${boardTitle}" has been archived successfully!`
                                                    );
                                                }
                                            }, 300);
                                        }, index * 100);
                                    }
                                });
                            } else {
                                showAlert('error', 'Board archived but could not update the display');
                            }

                            function updateSectionCounts(sectionsToUpdate) {
                                sectionsToUpdate.forEach(sectionName => {
                                    if (sectionName === 'my-boards') {
                                        const myBoardsSection = document.querySelector(
                                            '#my-boards').closest('.card');
                                        const myBoardsCount = myBoardsSection.querySelector(
                                            '.card-header .badge');
                                        if (myBoardsCount) {
                                            const currentCount = parseInt(myBoardsCount
                                                .textContent.split(' ')[0]);
                                            myBoardsCount.textContent =
                                                `${currentCount - 1} boards`;
                                        }
                                    }
                                });
                            }
                        } else {
                            const modal = bootstrap.Modal.getInstance(document.getElementById(
                                'archiveModal'));
                            modal.hide();
                            showAlert('error', data.message || 'Failed to archive board');
                        }
                    })
                    .catch(error => {
                        const modal = bootstrap.Modal.getInstance(document.getElementById(
                            'archiveModal'));
                        modal.hide();
                        showAlert('error', 'An error occurred while archiving the board');
                    })
                    .finally(() => {
                        this.disabled = false;
                        this.innerHTML = '<i class="fas fa-archive me-1"></i> Archive Board';
                    });
            });

            // User selection with pagination and search
            let availableUsers = @json($available_users ?? []); // Initial load (for backward compatibility)
            let selectedMembers = [];
            let currentPage = 1;
            let hasMoreUsers = true;
            let isLoadingUsers = false;
            let currentSearchTerm = '';

            // Load users when dropdown is shown (Bootstrap event)
            const membersDropdown = document.getElementById('membersDropdownBtn');
            if (membersDropdown) {
                membersDropdown.addEventListener('shown.bs.dropdown', function() {
                    // Reset and load users with pagination
                    currentPage = 1;
                    hasMoreUsers = true;
                    availableUsers = [];
                    loadAvailableUsers(true);
                });

                // Prevent dropdown from closing when clicking inside it
                const dropdownMenu = document.querySelector('#membersDropdownBtn + .dropdown-menu');
                if (dropdownMenu) {
                    dropdownMenu.addEventListener('click', function(e) {
                        e.stopPropagation();
                    });
                }
            }

            // Load available users with AJAX (paginated)
            function loadAvailableUsers(reset = false) {
                if (isLoadingUsers || (!hasMoreUsers && !reset)) return;

                isLoadingUsers = true;
                const container = document.getElementById('availableUsers');

                if (reset) {
                    currentPage = 1;
                    hasMoreUsers = true;
                    container.innerHTML =
                        '<p class="text-center py-2"><i class="fas fa-spinner fa-spin"></i> Loading users...</p>';
                } else {
                    // Show loading indicator at bottom
                    const loadingDiv = document.createElement('div');
                    loadingDiv.className = 'text-center py-2';
                    loadingDiv.id = 'loadingMoreUsers';
                    loadingDiv.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Loading more...';
                    container.appendChild(loadingDiv);
                }

                // Make AJAX request to fetch users
                fetch(`{{ url('/api/users') }}?page=${currentPage}&per_page=20&search=${encodeURIComponent(currentSearchTerm)}`, {
                        method: 'GET',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Accept': 'application/json',
                        },
                        credentials: 'same-origin' // Include cookies for session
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
                            const loadingIndicator = document.getElementById('loadingMoreUsers');
                            if (loadingIndicator) loadingIndicator.remove();

                            if (reset) {
                                availableUsers = data.users;
                            } else {
                                availableUsers = [...availableUsers, ...data.users];
                            }

                            hasMoreUsers = data.pagination.has_more;
                            renderAvailableUsers();
                        } else {
                            const errorMsg = data.message || 'Failed to load users';
                            console.error('API Error:', errorMsg);
                            container.innerHTML = `<p class="text-danger text-center py-2">${errorMsg}</p>`;
                        }
                    })
                    .catch(error => {
                        console.error('Error loading users:', error);
                        container.innerHTML =
                            '<p class="text-danger text-center py-2">Error loading users. Please refresh the page.</p>';
                    })
                    .finally(() => {
                        isLoadingUsers = false;
                    });
            }

            // Render available users list (only show non-selected users)
            function renderAvailableUsers() {
                const container = document.getElementById('availableUsers');

                // Filter out already selected users
                const unselectedUsers = availableUsers.filter(user =>
                    !selectedMembers.some(member => member.id === user.id)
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
                    loadMoreBtn.innerHTML =
                        '<button type="button" class="btn btn-sm btn-outline-primary" id="loadMoreUsersBtn">Load more users</button>';
                    container.appendChild(loadMoreBtn);

                    document.getElementById('loadMoreUsersBtn').addEventListener('click', function(e) {
                        e.stopPropagation();
                        currentPage++;
                        loadAvailableUsers(false);
                    });
                }

                // Add click handlers for user selection
                container.querySelectorAll('.user-item').forEach(item => {
                    item.addEventListener('click', function() {
                        const userId = parseInt(this.dataset.userId);
                        const user = availableUsers.find(u => u.id === userId);

                        if (user && !selectedMembers.some(member => member.id === userId)) {
                            // Add to selected
                            selectedMembers.push(user);
                            renderAvailableUsers();
                            renderSelectedMembers();
                            updateHiddenInput();
                        }
                    });
                });

                // Setup infinite scroll
                setupInfiniteScroll();
            }

            // Setup infinite scroll for the users container
            function setupInfiniteScroll() {
                const container = document.getElementById('availableUsers');

                container.removeEventListener('scroll', handleUserScroll); // Remove old listener
                container.addEventListener('scroll', handleUserScroll);
            }

            function handleUserScroll(e) {
                const container = e.target;
                const scrollTop = container.scrollTop;
                const scrollHeight = container.scrollHeight;
                const clientHeight = container.clientHeight;

                // Check if scrolled near bottom (within 50px)
                if (scrollHeight - scrollTop - clientHeight < 50 && hasMoreUsers && !isLoadingUsers) {
                    currentPage++;
                    loadAvailableUsers(false);
                }
            }

            // Search functionality for members with debounce
            let searchTimeout;
            document.getElementById('memberSearch').addEventListener('input', function(e) {
                const searchTerm = e.target.value.toLowerCase();
                currentSearchTerm = searchTerm;

                // Clear previous timeout
                clearTimeout(searchTimeout);

                // Debounce search (wait 300ms after user stops typing)
                searchTimeout = setTimeout(() => {
                    // Reset and load users with search term
                    currentPage = 1;
                    hasMoreUsers = true;
                    availableUsers = [];
                    loadAvailableUsers(true);
                }, 300);
            });

            // Render selected members display
            function renderSelectedMembers() {
                const container = document.getElementById('selectedMembersDisplay');
                const boardMembersContainer = document.getElementById('boardMembers');

                if (selectedMembers.length === 0) {
                    container.innerHTML = `
            <div class="text-center text-muted py-3">
              <p class="mb-0">No members selected</p>
              <small>Click "Add" to invite team members</small>
            </div>
          `;
                    boardMembersContainer.innerHTML =
                        '<p class="dropdown-label text-muted mb-0 text-center py-2">No members</p>';
                    return;
                }

                // Update selected members display
                const selectedItems = selectedMembers.map(member => `
          <div class="selected-member-item" data-user-id="${member.id}">
            <img src="${member.image}" alt="${member.name}" class="selected-member-avatar">
          </div>
        `).join('');

                container.innerHTML = selectedItems;

                // Update board members section in dropdown
                const boardMemberItems = selectedMembers.map(member => `
          <div class="selected-member-dropdown-item" data-user-id="${member.id}">
            <img src="${member.image}" alt="${member.name}" class="user-avatar">
            <div class="user-info flex-grow-1">
              <h6>${member.name}</h6>
            </div>
            <button type="button" class="remove-member-btn" data-user-id="${member.id}">×</button>
          </div>
        `).join('');

                boardMembersContainer.innerHTML = boardMemberItems;

                // Add click handlers for member removal
                boardMembersContainer.querySelectorAll('.remove-member-btn').forEach(btn => {
                    btn.addEventListener('click', function(e) {
                        e.stopPropagation();
                        const userId = parseInt(this.dataset.userId);
                        selectedMembers = selectedMembers.filter(member => member.id !== userId);
                        renderAvailableUsers();
                        renderSelectedMembers();
                        updateHiddenInput();
                    });
                });
            }

            // Update hidden input with selected member IDs
            function updateHiddenInput() {
                const memberIds = selectedMembers.map(member => member.id).join(',');
                document.getElementById('selectedMemberIds').value = memberIds;
            }

            // Search functionality for members
            document.getElementById('memberSearch').addEventListener('input', function(e) {
                const searchTerm = e.target.value.toLowerCase();
                const userItems = document.querySelectorAll('#availableUsers .user-item');

                userItems.forEach(item => {
                    const userName = item.querySelector('.user-info h6').textContent.toLowerCase();
                    item.style.display = userName.includes(searchTerm) ? 'flex' : 'none';
                });
            });

            // Background selection functionality
            document.addEventListener('click', function(e) {
                if (e.target.closest('.background-option')) {
                    const backgroundBtn = e.target.closest('.background-option');
                    const selectedBg = backgroundBtn.dataset.bg;

                    // Remove selected class from all options and hide checkmarks
                    document.querySelectorAll('.background-option').forEach(btn => {
                        btn.classList.remove('selected');
                        const checkmark = btn.querySelector('.background-check');
                        if (checkmark) {
                            checkmark.style.display = 'none';
                        }
                    });

                    // Add selected class to clicked option and show checkmark
                    backgroundBtn.classList.add('selected');
                    const checkmark = backgroundBtn.querySelector('.background-check');
                    if (checkmark) {
                        checkmark.style.display = 'block';
                    }

                    // Update hidden inputs
                    document.getElementById('selectedBackground').value = selectedBg;
                    document.getElementById('backgroundType').value = 'color';

                    // Reset custom image if color is selected
                    resetCustomImage();
                }
            });

            // Custom image upload functionality
            const customImageInput = document.getElementById('customImageInput');
            const imagePreview = document.getElementById('imagePreview');
            const imagePreviewContainer = document.getElementById('imagePreviewContainer');
            const customImageUploadBtn = document.getElementById('customImageUploadBtn');
            const removeImageBtn = document.getElementById('removeImageBtn');

            // Handle file selection
            if (customImageInput) {
                customImageInput.addEventListener('change', function(e) {
                    const file = e.target.files[0];
                    if (file && file.type.startsWith('image/')) {
                        const reader = new FileReader();

                        reader.onload = function(event) {
                            imagePreview.src = event.target.result;
                            imagePreviewContainer.style.display = 'block';
                            customImageUploadBtn.classList.add('has-image');

                            // Deselect all color options
                            document.querySelectorAll('.background-option').forEach(btn => {
                                btn.classList.remove('selected');
                                const checkmark = btn.querySelector('.background-check');
                                if (checkmark) {
                                    checkmark.style.display = 'none';
                                }
                            });

                            // Update background type to image
                            document.getElementById('backgroundType').value = 'image';
                            document.getElementById('selectedBackground').value = '';
                        };

                        reader.readAsDataURL(file);
                    }
                });

                // Handle drag and drop
                customImageUploadBtn.addEventListener('dragover', function(e) {
                    e.preventDefault();
                    e.stopPropagation();
                    this.style.borderColor = '#5e72e4';
                    this.style.backgroundColor = '#f0f2ff';
                });

                customImageUploadBtn.addEventListener('dragleave', function(e) {
                    e.preventDefault();
                    e.stopPropagation();
                    if (!this.classList.contains('has-image')) {
                        this.style.borderColor = '';
                        this.style.backgroundColor = '';
                    }
                });

                customImageUploadBtn.addEventListener('drop', function(e) {
                    e.preventDefault();
                    e.stopPropagation();
                    this.style.borderColor = '';
                    this.style.backgroundColor = '';

                    const files = e.dataTransfer.files;
                    if (files.length > 0 && files[0].type.startsWith('image/')) {
                        customImageInput.files = files;
                        // Trigger change event
                        const event = new Event('change', {
                            bubbles: true
                        });
                        customImageInput.dispatchEvent(event);
                    }
                });

                // Remove image button
                if (removeImageBtn) {
                    removeImageBtn.addEventListener('click', function(e) {
                        e.preventDefault();
                        e.stopPropagation();
                        resetCustomImage();

                        // Select first color option by default
                        const firstColorOption = document.querySelector(
                            '.background-option[data-type="color"]');
                        if (firstColorOption) {
                            firstColorOption.classList.add('selected');
                            const checkmark = firstColorOption.querySelector('.background-check');
                            if (checkmark) {
                                checkmark.style.display = 'block';
                            }
                            document.getElementById('selectedBackground').value = firstColorOption.dataset
                                .bg;
                            document.getElementById('backgroundType').value = 'color';
                        }
                    });
                }
            }

            // Reset custom image function
            function resetCustomImage() {
                if (customImageInput) {
                    customImageInput.value = '';
                }
                if (imagePreviewContainer) {
                    imagePreviewContainer.style.display = 'none';
                }
                if (imagePreview) {
                    imagePreview.src = '';
                }
                if (customImageUploadBtn) {
                    customImageUploadBtn.classList.remove('has-image');
                }
            }

            // Create board form submission
            if (createBoardSubmit) {
                createBoardSubmit.addEventListener('click', function(e) {
                    e.preventDefault();

                    const form = document.getElementById('createBoardForm');
                    const formData = new FormData(form);

                    // Show loading state
                    createBoardSubmit.disabled = true;
                    createBoardSubmit.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i> Creating...';

                    clearBoardValidationErrors();

                    // Submit via AJAX
                    fetch('{{ url('boards') }}', {
                            method: 'POST',
                            body: formData,
                            headers: {
                                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                'X-Requested-With': 'XMLHttpRequest'
                            }
                        })
                        .then(response => response.json())
                        .then(data => {
                            if (data.success) {

                                // Close modal
                                const modal = bootstrap.Modal.getInstance(document.getElementById(
                                    'createBoardModal'));
                                modal.hide();

                                // Reset form and state
                                resetForm();

                                // Add the new board to the page dynamically
                                addNewBoardToPage(data.board);

                                // Show success message
                                showAlert('success',
                                    `Board "${data.board.title}" has been created successfully!`);
                            } else {
                                // Handle validation errors
                                if (data.errors) {
                                    displayBoardValidationErrors(data.errors);
                                } else {
                                    showAlert('danger', data.message || 'Failed to create board');
                                }
                            }
                        })
                        .catch(error => {
                            console.error('Error:', error);
                            alert('An error occurred while creating the board');
                        })
                        .finally(() => {
                            // Reset button state
                            createBoardSubmit.disabled = false;
                            createBoardSubmit.innerHTML =
                                '<i class="fas fa-check me-1"></i> Create Board';
                        });
                });
            }

            // Display validation errors
            function displayBoardValidationErrors(errors) {
                let errorMessages = [];

                if (errors.title) {
                    showBoardFieldError('boardTitle', errors.title[0]);
                    errorMessages.push(errors.title[0]);
                }
                if (errors.background) {
                    errorMessages.push(errors.background[0]);
                }
                if (errors.custom_image) {
                    errorMessages.push(errors.custom_image[0]);
                }

                // Show alert with all validation errors
                if (errorMessages.length > 0) {
                    showAlert('danger', errorMessages.join(' '));
                }
            }

            // Show error for specific field
            function showBoardFieldError(inputId, message) {
                const input = document.getElementById(inputId);
                if (!input) return;

                input.classList.add('is-invalid');

                // Remove existing error
                const existingError = input.parentElement.querySelector('.invalid-feedback');
                if (existingError) existingError.remove();

                // Add error message
                const errorDiv = document.createElement('div');
                errorDiv.className = 'invalid-feedback d-block';
                errorDiv.textContent = message;
                input.parentElement.appendChild(errorDiv);
            }

            // Clear validation errors
            function clearBoardValidationErrors() {
                document.querySelectorAll('.is-invalid').forEach(el => {
                    el.classList.remove('is-invalid');
                });
                document.querySelectorAll('.invalid-feedback').forEach(el => {
                    el.remove();
                });
            }

            // Clear error when user types
            document.getElementById('boardTitle')?.addEventListener('input', function() {
                this.classList.remove('is-invalid');
                const errorMsg = this.parentElement.querySelector('.invalid-feedback');
                if (errorMsg) errorMsg.remove();
            });

            // Add new board to page function
            function addNewBoardToPage(board) {
                const myBoardsContainer = document.getElementById('my-boards');
                const createBoardCard = myBoardsContainer.querySelector('.create-board-card').parentElement;

                // Determine background style
                let backgroundStyle = '';

                if (board.background_type === 'image') {
                    // Custom image background
                    backgroundStyle =
                        `background-image: url('{{ asset('storage') }}/${board.background}'); background-size: cover; background-position: center;`;
                } else if (board.background && board.background.startsWith('#')) {
                    // Hex color background
                    backgroundStyle = `background-color: ${board.background};`;
                } else {
                    // Default fallback
                    backgroundStyle = 'background-color: #1e8c94;';
                }

                // Create new board HTML
                const newBoardHtml = `
          <div class="col-xl-3 col-md-6 mb-4" style="opacity: 0; transform: scale(0.8);">
            <div class="card board-card h-100" data-project-id="${board.id}" onclick="openBoard(${board.id})">
              <div class="card-header board-header position-relative" style="${backgroundStyle}">
                <div class="board-pattern"></div>
                <div class="board-dropdown position-absolute" style="top: 10px; right: 10px;">
                  <button type="button" class="btn board-options-btn"
                          id="boardOptions${board.id}"
                          data-bs-toggle="dropdown"
                          aria-expanded="false"
                          onclick="event.stopPropagation()"
                          title="Board Options">
                    <i class="fas fa-ellipsis-h"></i>
                  </button>
                  <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="boardOptions${board.id}">
                    <li>
                      <a class="dropdown-item"
                         onclick="event.stopPropagation(); archiveBoard(${board.id}, '${board.title}')">
                        <i class="fas fa-archive me-2"></i>
                        Archive this board
                      </a>
                    </li>
                  </ul>
                </div>
              </div>
              <div class="card-body d-flex flex-column">
                <h6 class="mb-0 board-title">${board.title}</h6>
              </div>
            </div>
          </div>
        `;

                // Insert before the create board card
                createBoardCard.insertAdjacentHTML('beforebegin', newBoardHtml);

                // Get the newly added card and animate it in
                const newBoardCard = createBoardCard.previousElementSibling;
                setTimeout(() => {
                    newBoardCard.style.transition = 'all 0.3s ease';
                    newBoardCard.style.opacity = '1';
                    newBoardCard.style.transform = 'scale(1)';
                }, 50);

                // Update board count
                const myBoardsSection = myBoardsContainer.closest('.card');
                const myBoardsCount = myBoardsSection.querySelector('.card-header .badge');
                if (myBoardsCount) {
                    const currentCount = parseInt(myBoardsCount.textContent.split(' ')[0]);
                    myBoardsCount.textContent = `${currentCount + 1} boards`;
                }
            }

            // Reset form function
            function resetForm() {
                const form = document.getElementById('createBoardForm');
                form.reset();

                // Reset background selection
                document.querySelectorAll('.background-option').forEach((btn, index) => {
                    btn.classList.toggle('selected', index === 0);
                    const checkmark = btn.querySelector('.background-check');
                    if (checkmark) {
                        checkmark.style.display = index === 0 ? 'block' : 'none';
                    }
                });
                document.getElementById('selectedBackground').value = '#1e8c94';
                document.getElementById('backgroundType').value = 'color';

                // Reset custom image
                resetCustomImage();

                // Reset members
                selectedMembers = [];
                renderSelectedMembers();
                renderAvailableUsers();
                updateHiddenInput();

                // Clear search
                document.getElementById('memberSearch').value = '';
            }
        });

        // Check for auto-open card parameter
        document.addEventListener('DOMContentLoaded', function() {
            const urlParams = new URLSearchParams(window.location.search);
            const autoOpenCardId = urlParams.get('auto_open_card');

            if (autoOpenCardId) {
                // Find the board that contains this card
                findBoardForCard(autoOpenCardId);
            }
        });

        // Function to find board for a specific card
        function findBoardForCard(cardId) {
            // Make API call to get card info
            fetch(`{{ url('/api/cards') }}/${cardId}`, {
                    method: 'GET',
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Content-Type': 'application/json',
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success && data.card && data.card.list && data.card.list.board) {
                        const boardId = data.card.list.board.id;
                        // Navigate to the board with card parameter
                        window.location.href = `{{ url('boards/show') }}/${boardId}?card=${cardId}`;
                    } else {
                        console.error('Could not find board for card:', cardId);
                        // Remove the parameter from URL
                        const newUrl = new URL(window.location);
                        newUrl.searchParams.delete('auto_open_card');
                        window.history.replaceState({}, '', newUrl);
                    }
                })
                .catch(error => {
                    console.error('Error finding board for card:', error);
                    // Remove the parameter from URL
                    const newUrl = new URL(window.location);
                    newUrl.searchParams.delete('auto_open_card');
                    window.history.replaceState({}, '', newUrl);
                });
        }
    </script>
@endpush
