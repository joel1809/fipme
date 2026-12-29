@if (session('status'))
    <div class="toast-container position-fixed bottom-0 end-0 p-3">
        <div class="toast toast-success show" role="status" data-bs-delay="6000">
            <div class="d-flex">
                <div class="toast-body">{{ session('status') }}</div>
                <button type="button" class="btn-close me-2 m-auto" data-bs-dismiss="toast" aria-label="Fermer"></button>
            </div>
        </div>
    </div>
@endif
