<div class="modal fade" id="rejectModal" tabindex="-1">
    <div class="modal-dialog"><div class="modal-content">
        <form method="POST" action="{{ route($routePrefix . 'leaves.reject', $leave) }}">
            @csrf
            <div class="modal-header"><h5 class="modal-title">Tolak Cuti</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body"><textarea name="rejection_reason" class="form-control" placeholder="Alasan penolakan..." rows="3" required></textarea></div>
            <div class="modal-footer"><button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button><button type="submit" class="btn btn-danger">Tolak</button></div>
        </form>
    </div></div>
</div>
