{{--
    NOTE: This instruction assumes that the values provided is from @foreach, thus the [NAME]_{{ $[SOURCE] -> [ID] }}
          to uniquely identify each instances for modal.
    formID:
        formID is the 'id' from  <form ... id=" [ID] ">.
        formID should be placed inside  <button type="submit" ... form=" [formID] ">.
    buttonID:
        buttonId is the 'data-bs-target' from  <button ... data-bs-target=" #[ID]_{{ [] }} ">.
        buttonID should be placed inside the first div  <div class="modal fade" id=" [buttonID] " ...>.
    subject:
        subject is the thing that will be deleted.
        Its mainly used to say what thing will be deleted.
    $isSpecificSubject:
        Indicates if the thing that will be deleted is a generic, such as 'Delete a comment?' or specfic
        'Delete 'This is a comment'? '.
        Basically modifies the message a bit.
--}}

<div class="modal fade" id="{{ $buttonID }}" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="exampleModalLabel">Delete {{ $subject }}?</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                You can still recover this item from trash.
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="submit" class="btn btn-danger" form="{{ $formID }}">Delete</button>
            </div>
        </div>
    </div>
</div>