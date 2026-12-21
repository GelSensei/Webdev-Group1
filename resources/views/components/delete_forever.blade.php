@props([
    'formID',
    'buttonID',
    'subject'
])

<div class="modal fade" id="{{ $buttonID }}" tabindex="-1" aria-labelledby="{{ $buttonID }}-label" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="{{ $buttonID }}-label">Delete {{ $subject }} permanently?</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                This {{ $subject }} will be permanently removed. This cannot be undone.
                @if ($subject === 'user')
                    Their blogs and comments will also be removed.
                @endif
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-danger" form="{{ $formID }}">Delete forever</button>
            </div>
        </div>
    </div>
</div>