@props([
    'formID',
    'buttonID',
    'subject',
    'isDelete'
])

<div class="modal fade" id="{{ $buttonID }}" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                @if ($isDelete)
                    <h1 class="modal-title fs-5" id="exampleModalLabel">Delete {{ $subject }} permanently?</h1>
                @else
                    <h1 class="modal-title fs-5" id="exampleModalLabel">Restore {{ $subject }}?</h1>
                @endif
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                @if ($isDelete)
                    You will not be able to recover this item afterwards.
                @else
                    Recover this item from trash.
                @endif
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    @if ($isDelete)
                    <button type="submit" class="btn btn-danger" form="{{ $formID }}">
                        Delete
                    @else
                    <button type="submit" class="btn btn-info" form="{{ $formID }}">
                        Restore
                    @endif
                </button>
            </div>
        </div>
    </div>
</div>