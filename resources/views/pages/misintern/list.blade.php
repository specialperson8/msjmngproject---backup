@extends('layouts.app', ['class' => 'g-sidenav-show bg-gray-100'])

@section('content')
    @include('layouts.navbars.auth.topnav', ['title' => ''])
    @include('components.search')
    @include('components.kanban-alert')
    <div class="container-fluid py-4">

        {{-- MIS Intern Header --}}
        <div class="row mb-4">
            <div class="col-12">
                <div class="alert alert-info d-flex align-items-center" role="alert">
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

            document.querySelectorAll('.mis-background-option').forEach((btn, index) => {
                btn.classList.toggle('selected', index === 0);
                btn.querySelector('.mis-background-check').style.display = index === 0 ? 'block' : 'none';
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
                            image_path: imagePath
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
