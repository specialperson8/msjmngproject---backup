{{-- Add/Edit Intern Task Modal (MIS Intern) --}}
<div class="modal fade" id="internTaskModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-primary">
                <h5 class="modal-title text-white" id="internTaskModalTitle">Tambah Tugas
                    Intern</h5>
                <button type="button" class="btn-close text-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="internTaskForm">
                    <input type="hidden" id="internTaskId">
                    <input type="hidden" id="internTaskCardId">
                    <div class="mb-3">
                        <label for="internTaskWebsite" class="form-label">Website</label>
                        <input type="text" class="form-control" id="internTaskWebsite"
                            placeholder="Masukkan nama website">
                    </div>
                    <div class="mb-3">
                        <label for="internTaskUraian" class="form-label">Uraian</label>
                        <textarea class="form-control" id="internTaskUraian" rows="3" placeholder="Deskripsi tugas"></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="internTaskDeadline" class="form-label">Deadline</label>
                        <input type="date" class="form-control" id="internTaskDeadline">
                    </div>
                    <div class="mb-3">
                        <label for="internTaskStatus" class="form-label">Status</label>
                        <select class="form-select" id="internTaskStatus">
                            <option value="Belum Mulai">Belum Mulai</option>
                            <option value="Sedang Dikerjakan">Sedang Dikerjakan</option>
                            <option value="Selesai">Selesai</option>
                            <option value="Tertunda">Tertunda</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="internTaskCatatan" class="form-label">Catatan</label>
                        <textarea class="form-control" id="internTaskCatatan" rows="2" placeholder="Catatan tambahan"></textarea>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-primary" id="saveInternTaskBtn">
                    <span class="btn-text">Simpan</span>
                    <span class="btn-loading d-none">
                        <i class="fas fa-spinner fa-spin me-1"></i>Menyimpan..
                    </span>
                </button>
            </div>
        </div>
    </div>
</div>