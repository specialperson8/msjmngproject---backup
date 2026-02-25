{{-- MIS Intern Card Modal with Intern Tasks --}}
<div class="modal fade" id="misCardModal" tabindex="-1" aria-labelledby="misCardModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable" style="max-width: 85vw;">
        <div class="modal-content">
            {{-- Modal Header --}}
            <div class="modal-header bg-success py-2">
                <h5 class="modal-title text-white fw-bold" id="misCardModalLabel">
                    <i class="fas fa-user-graduate me-2"></i>Detail Intern
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>

            {{-- Loading State --}}
            <div id="misCardLoading" class="modal-body text-center py-4">
                <div class="spinner-border text-success" role="status">
                    <span class="visually-hidden">Loading...</span>
                </div>
                <p class="mt-2 text-muted mb-0">Memuat data...</p>
            </div>

            {{-- Modal Content --}}
            <div id="misCardContent" class="modal-body d-none p-3">
                <div class="row g-3">
                    {{-- Left Side: Intern Info + Description + Tasks --}}
                    <div class="col-lg-8">
                        {{-- Intern Info --}}
                        <div class="card mb-3 border-0 bg-light">
                            <div class="card-body py-2 px-3">
                                <div class="row g-2 align-items-start">
                                    <div class="col-6 col-md-3">
                                        <small class="text-muted d-block">Nama Intern</small>
                                        <span id="misCardTitle" class="fw-bold text-primary">-</span>
                                    </div>
                                    <div class="col-6 col-md-2">
                                        <small class="text-muted d-block">Mentor (List)</small>
                                        <span id="misCardList" class="badge bg-info">-</span>
                                    </div>
                                    <div class="col-7 col-md-4">
                                        <small class="text-muted d-block">Board</small>
                                        <span id="misCardBoard" class="badge bg-success text-wrap text-start"
                                            style="max-width: 100%; word-break: break-word; white-space: normal; line-height: 1.3;">-</span>
                                    </div>
                                    <div class="col-5 col-md-3">
                                        <small class="text-muted d-block">Dibuat oleh</small>
                                        <span id="misCardUser">-</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Deadline & Dates Row --}}
                        <div class="card mb-3 border-0 bg-light">
                            <div class="card-body py-2 px-3">
                                <div class="row g-2 align-items-center">
                                    <div class="col-sm-4">
                                        <small class="text-muted d-block">Dibuat pada</small>
                                        <span id="misCardCreatedAt" class="fw-semibold">-</span>
                                    </div>
                                    <div class="col-sm-4">
                                        <small class="text-muted d-block">Selesai Magang</small>
                                        <span id="misCardDueDate" class="fw-semibold">-</span>
                                    </div>
                                    <div class="col-sm-4">
                                        <small class="text-muted d-block">Sisa Waktu</small>
                                        <span id="misCardTimeRemaining" class="badge">-</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Description --}}
                        <div class="mb-3">
                            <label class="fw-bold mb-1"><i class="fas fa-align-left me-1"></i> Deskripsi</label>
                            <div id="misCardDescription" class="border rounded p-2 bg-white"
                                style="min-height: 60px; font-size: 0.9rem;">
                                <span class="text-muted fst-italic">Tidak ada deskripsi</span>
                            </div>
                        </div>

                        {{-- Intern Tasks Section --}}
                        <div class="card border-0">
                            <div class="card-header bg-light py-2">
                                <div class="d-flex justify-content-between align-items-center gap-2">
                                    <h6 class="mb-0 text-nowrap" style="font-size: 0.95rem;"><i
                                            class="fas fa-tasks me-1"></i>Daftar
                                        Tugas Intern</h6>
                                    <div class="d-flex gap-1 align-items-center flex-nowrap">
                                        {{-- Filter Status --}}
                                        <select class="form-select form-select-sm" id="misTaskFilterStatus"
                                            style="width: 120px; font-size: 0.78rem;">
                                            <option value="">Semua Status</option>
                                            <option value="Belum Mulai">Belum Mulai</option>
                                            <option value="Sedang Dikerjakan">Dikerjakan</option>
                                            <option value="Selesai">Selesai</option>
                                            <option value="Tertunda">Tertunda</option>
                                        </select>
                                        {{-- Sort --}}
                                        <select class="form-select form-select-sm" id="misTaskSortBy"
                                            style="width: 130px; font-size: 0.78rem;">
                                            <option value="">Urutan Default</option>
                                            <option value="deadline_asc">Selesai Magang ↑</option>
                                            <option value="deadline_desc">Selesai Magang ↓</option>
                                            <option value="status">Status</option>
                                        </select>
                                        <button class="btn-mis btn-sm btn-success py-1 px-2 text-nowrap"
                                            data-bs-toggle="modal" data-bs-target="#addTaskModal"
                                            style="font-size: 0.78rem;">
                                            <i class="fas fa-plus me-1"></i>Tambah Tugas
                                        </button>
                                    </div>
                                </div>
                            </div>
                            <div class="card-body p-0" id="internTasksContainer">
                                <div class="text-center py-3">
                                    <i class="fas fa-spinner fa-spin"></i> Memuat tugas...
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Right Side: Custom Fields + Members + Activity --}}
                    <div class="col-lg-4">
                        {{-- Members --}}
                        <div class="mb-3">
                            <label class="fw-bold mb-1"><i class="fas fa-users me-1"></i> Anggota</label>
                            <div id="misCardMembers" class="d-flex flex-wrap gap-1">
                                <span class="text-muted fst-italic" style="font-size: 0.85rem;">Tidak ada
                                    anggota</span>
                            </div>
                        </div>

                        {{-- Custom Fields --}}
                        <div class="mb-3">
                            <label class="fw-bold mb-1"><i class="fas fa-list-alt me-1"></i> Field Kustom</label>
                            <div id="misCardCustomFields">
                                <span class="text-muted fst-italic" style="font-size: 0.85rem;">Tidak ada field
                                    kustom</span>
                            </div>
                        </div>

                        {{-- Attachments --}}
                        <div class="mb-3">
                            <label class="fw-bold mb-1"><i class="fas fa-paperclip me-1"></i> Lampiran</label>
                            <div id="misCardAttachments">
                                <span class="text-muted fst-italic" style="font-size: 0.85rem;">Tidak ada
                                    lampiran</span>
                            </div>
                        </div>

                        {{-- Activity / Comments --}}
                        <div>
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <label class="fw-bold mb-0"><i class="fas fa-history me-1"></i> Aktivitas</label>
                                <button type="button" class="btn btn-sm btn-outline-secondary py-0 px-2"
                                    id="misToggleActivity" style="font-size: 0.75rem;">
                                    <i class="fas fa-eye-slash me-1"></i>Sembunyikan
                                </button>
                            </div>
                            <div id="misCardActivity"
                                style="max-height: 300px; overflow-y: auto; font-size: 0.85rem;">
                                <span class="text-muted fst-italic">Tidak ada aktivitas</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Modal Footer --}}
            <div class="modal-footer py-2">
                <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

{{-- Add Task Modal --}}
<div class="modal fade" id="addTaskModal" tabindex="-1" aria-labelledby="addTaskModalLabel" aria-hidden="true"
    data-bs-backdrop="static">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-success">
                <h5 class="modal-title text-white fw-bold" id="addTaskModalLabel">
                    <i class="fas fa-plus-circle me-2"></i>Tambah Tugas Baru
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="addInternTaskForm">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Website/Sistem</label>
                            <input type="text" class="form-control" name="website"
                                placeholder="Contoh: Web Payroll, HRD System...">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Selesai Magang</label>
                            <input type="date" class="form-control" name="deadline">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Uraian Tugas</label>
                        <textarea class="form-control" name="uraian" rows="3" placeholder="Jelaskan detail tugas yang diberikan..."></textarea>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Status <span class="text-danger">*</span></label>
                            <select class="form-select" name="status" required>
                                <option value="belum">Belum Mulai</option>
                                <option value="dikerjakan">Sedang Dikerjakan</option>
                                <option value="selesai">Selesai</option>
                                <option value="tertunda">Tertunda</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Catatan</label>
                            <input type="text" class="form-control" name="catatan"
                                placeholder="Catatan tambahan...">
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-success" onclick="addInternTask()">
                    <i class="fas fa-save me-1"></i> Simpan Tugas
                </button>
            </div>
        </div>
    </div>
</div>

<style>
    #misCardModal .modal-content {
        max-height: 90vh;
    }

    #misCardModal .table th {
        font-size: 0.75rem;
        font-weight: 600;
        text-transform: uppercase;
        color: #6c757d;
        padding: 6px 8px;
        white-space: nowrap;
    }

    #misCardModal .table td {
        font-size: 0.82rem;
        vertical-align: middle;
        padding: 5px 8px;
    }

    #misCardModal .table {
        margin-bottom: 0;
    }

    #misCardModal .badge {
        font-weight: 500;
        font-size: 0.75rem;
    }

    #misCardModal .card {
        box-shadow: none;
    }

    #misCardModal .card-body {
        padding: 0.5rem 0.75rem;
    }

    #misCardModal .card-header {
        padding: 0.4rem 0.75rem;
    }

    /* Status badge colors */
    .badge.bg-success {
        background-color: #28a745 !important;
    }

    .badge.bg-primary {
        background-color: #007bff !important;
    }

    .badge.bg-warning {
        background-color: #ffc107 !important;
    }

    .badge.bg-secondary {
        background-color: #6c757d !important;
    }

    /* Custom field items */
    .mis-custom-field-item {
        padding: 4px 0;
        border-bottom: 1px solid #f0f0f0;
        font-size: 0.85rem;
    }

    .mis-custom-field-item:last-child {
        border-bottom: none;
    }

    /* Activity items */
    .mis-activity-item {
        padding: 6px 0;
        border-bottom: 1px solid #f0f0f0;
    }

    .mis-activity-item:last-child {
        border-bottom: none;
    }

    /* Member avatars */
    .mis-member-avatar {
        width: 32px;
        height: 32px;
        border-radius: 50%;
        object-fit: cover;
        border: 2px solid #fff;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.15);
    }

    /* Attachment items */
    .mis-attachment-item {
        display: flex;
        align-items: center;
        padding: 4px 0;
        font-size: 0.85rem;
    }

    .mis-attachment-item a {
        color: #007bff;
        text-decoration: none;
    }

    .mis-attachment-item a:hover {
        text-decoration: underline;
    }

    /* Ensure misCardModal appears above its own backdrop */
    #misCardModal {
        z-index: 1055 !important;
    }

    /* Edit Task Modal z-index to appear above misCardModal */
    #editTaskModal {
        z-index: 1070 !important;
    }

    #editTaskModal.show~.modal-backdrop.show:last-of-type {
        z-index: 1065 !important;
    }
</style>

{{-- Edit Task Modal --}}
<div class="modal fade" id="editTaskModal" tabindex="-1" aria-labelledby="editTaskModalLabel" aria-hidden="true"
    data-bs-backdrop="static">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-primary">
                <h5 class="modal-title text-white fw-bold" id="editTaskModalLabel">
                    <i class="fas fa-edit me-2"></i>Edit Tugas Intern
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="editInternTaskForm">
                    <input type="hidden" id="editTaskId">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Website/Sistem</label>
                            <input type="text" class="form-control" id="editTaskWebsite"
                                placeholder="Contoh: Web Payroll, HRD System...">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Selesai Magang</label>
                            <input type="date" class="form-control" id="editTaskDeadline">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Uraian Tugas</label>
                        <textarea class="form-control" id="editTaskUraian" rows="3" placeholder="Jelaskan detail tugas..."></textarea>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Status <span class="text-danger">*</span></label>
                            <select class="form-select" id="editTaskStatus" required>
                                <option value="belum">Belum Mulai</option>
                                <option value="dikerjakan">Sedang Dikerjakan</option>
                                <option value="selesai">Selesai</option>
                                <option value="tertunda">Tertunda</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Catatan</label>
                            <textarea class="form-control" id="editTaskCatatan" rows="2" placeholder="Catatan tambahan..."></textarea>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-primary" id="saveEditTaskBtn">
                    <i class="fas fa-save me-1"></i> Simpan
                </button>
            </div>
        </div>
    </div>
</div>
