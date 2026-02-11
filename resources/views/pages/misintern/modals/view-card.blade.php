{{-- MIS Intern Card Modal with Intern Tasks --}}
<div class="modal fade" id="misCardModal" tabindex="-1" aria-labelledby="misCardModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            {{-- Modal Header --}}
            <div class="modal-header bg-success">
                <h5 class="modal-title text-white fw-bold" id="misCardModalLabel">
                    <i class="fas fa-user-graduate me-2"></i>Detail Intern
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>

            {{-- Loading State --}}
            <div id="misCardLoading" class="modal-body text-center py-5">
                <div class="spinner-border text-success" role="status">
                    <span class="visually-hidden">Loading...</span>
                </div>
                <p class="mt-2 text-muted">Memuat data...</p>
            </div>

            {{-- Modal Content --}}
            <div id="misCardContent" class="modal-body d-none">
                {{-- Intern Info --}}
                <div class="card mb-4">
                    <div class="card-header bg-light">
                        <h6 class="mb-0"><i class="fas fa-info-circle me-2"></i>Informasi Intern</h6>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <p class="mb-2">
                                    <strong>Nama Intern:</strong>
                                    <span id="misCardTitle" class="text-primary">-</span>
                                </p>
                                <p class="mb-2">
                                    <strong>Dibuat oleh:</strong>
                                    <span id="misCardUser">-</span>
                                </p>
                            </div>
                            <div class="col-md-6">
                                <p class="mb-2">
                                    <strong>Mentor (List):</strong>
                                    <span id="misCardList" class="badge bg-info">-</span>
                                </p>
                                <p class="mb-2">
                                    <strong>Board:</strong>
                                    <span id="misCardBoard" class="badge bg-success">-</span>
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Intern Tasks Section --}}
                <div class="card">
                    <div class="card-header bg-light d-flex justify-content-between align-items-center">
                        <h6 class="mb-0"><i class="fas fa-tasks me-2"></i>Daftar Tugas Intern</h6>
                        <button class="btn btn-sm btn-success" data-bs-toggle="modal" data-bs-target="#addTaskModal">
                            <i class="fas fa-plus me-1"></i> Tambah Tugas
                        </button>
                    </div>
                    <div class="card-body" id="internTasksContainer">
                        {{-- Tasks will be loaded here --}}
                        <div class="text-center py-3">
                            <i class="fas fa-spinner fa-spin"></i> Memuat tugas...
                        </div>
                    </div>
                </div>
            </div>

            {{-- Modal Footer --}}
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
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
                            <label class="form-label fw-bold">Deadline</label>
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
        font-size: 0.8rem;
        font-weight: 600;
        text-transform: uppercase;
        color: #6c757d;
    }

    #misCardModal .table td {
        font-size: 0.85rem;
        vertical-align: middle;
    }

    #misCardModal .badge {
        font-weight: 500;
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
</style>
