@extends('layouts.admin.app')

@section('title', 'NewsLetters')

@section('content')
    <!-- Modal -->
    <div class="modal fade" id="sendMailModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">

        <div class="modal-dialog">
            <div class="modal-content">

                <form id="sendMailForm">
                    @csrf
                    <div id="responseMessage" class="mt-3"
                        style="color:green; text-align:center; font-size:25px; font-weight:bold;"></div>

                    <input type="hidden" name="_token" value="{{ csrf_token() }}">
                    <div class="modal-header">
                        <h3 class="modal-title fs-5" id="exampleModalLabel">Send Email to NewsLetters</h3>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
                            <i class="fas fa-times fs-4 text-dark"></i>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="emailSubject" class="form-label">Subject</label>
                            <input type="text" class="form-control" id="subject" placeholder="Email subject" required>
                        </div>
                        <div class="mb-3">
                            <label for="emailMessage" class="form-label">Message</label>
                            <textarea class="form-control" id="message" rows="4" placeholder="Your message" required></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary" id="modalsendMailBtn">Send Email</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <div class="container mt-4">
        <div class="row">
            <div class="col-12">
                <div class="mb-4">
                    <h2>News Letters</h2>
                </div>


                <div class="table-responsive">
                    <table class="table table-striped table-bordered">
                        <thead class="thead-dark">
                            <tr>
                                <th scope="col">
                                    <input type="checkbox" name="" id="selectAllCheckbox" /> Select
                                </th>
                                <th scope="col">Email</th>
                            </tr>
                        </thead>
                        <tbody id="professeurs_tbody">
                            @forelse ($newsLetters as $newsLetter)
                                <tr>
                                    <td><input type="checkbox" class="singleCheckbox"
                                            data-newsLetterId="{{ $newsLetter->id }}" /></td>
                                    <td>{{ $newsLetter->email }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="2">

                                        <h3 class="text-center">There is no NewsLetter for now.</h3>
                                    </td>

                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="d-flex align-items-center gap-3" id="btns">

                </div>


                <div class="mt-4">
                    {{ $newsLetters->links() }}
                </div>
            </div>

        </div>
    </div>
@endsection

@section('scripts')
    <script>
        const selectAllCheckbox = document.getElementById('selectAllCheckbox');
        const singleCheckboxes = document.querySelectorAll('.singleCheckbox')


        function createDeleteBtn(value = 'Delete All') {
            const deleteBtn = document.createElement('button');
            deleteBtn.textContent = value;
            deleteBtn.className = 'btn btn-danger';
            deleteBtn.id = 'deleteBtn'
            deleteBtn.onclick = handleDelete;
            document.getElementById('btns').appendChild(deleteBtn)
        }

        function createSendEmailBtn(value = "Send Emails") {
            const sendEmailBtn = document.createElement('button');
            sendEmailBtn.textContent = value;
            sendEmailBtn.className = 'btn btn-info ml-2';
            sendEmailBtn.id = 'sendEmail'
            sendEmailBtn.setAttribute('data-bs-toggle', 'modal');
            sendEmailBtn.setAttribute('data-bs-target', '#sendMailModal');
            document.getElementById('btns').appendChild(sendEmailBtn)
        }

        function getIds(checkedOnes) {
            const ids = [];
            for (let i = 0; i < checkedOnes.length; i++) {
                ids.push(checkedOnes[i].getAttribute('data-newsLetterId'))
            }
            return ids
        }

        const sendMailForm = document.getElementById('sendMailForm');
        sendMailForm.addEventListener('submit', async function(e) {
            e.preventDefault()
            const responseMessageElement = document.getElementById('responseMessage');
            const checkedOnes = document.querySelectorAll('.singleCheckbox:checked');
            try {
                document.getElementById('modalsendMailBtn').setAttribute('disabled', true);
                const response = await fetch('/newsLetters', {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json",
                        "X-CSRF-TOKEN": "{{ csrf_token() }}"
                    },
                    body: JSON.stringify({
                        ids: getIds(checkedOnes),
                        message: document.getElementById('message').value,
                        subject: document.getElementById('subject').value
                    })
                })

                if (response.ok) {
                    document.getElementById('modalsendMailBtn').setAttribute('disabled', false);
                    const {
                        message
                    } = await response.json()

                    closeModal(responseMessageElement, message, 'sendMailModal')

                    checkedOnes.forEach(checkbox => {
                        if (checkbox.checked) {
                            checkbox.checked = false
                        }
                    })

                }
            } catch (error) {
                console.log("Error : " + error)
            }

        })


        async function handleDelete() {
            if (!confirm('Voulez-vous vraiment supprimez ces emails')) {
                return;
            }
            const checkedOnes = document.querySelectorAll('.singleCheckbox:checked')
            if (checkedOnes.length === 0) {
                alert("Select which news letter email to delete")
                return
            }

            try {
                this.disabled = true;
                const response = await fetch('newsLetters', {
                    method: "DELETE",
                    headers: {
                        "Content-Type": "application/json",
                        "X-CSRF-TOKEN": "{{ csrf_token() }}"
                    },
                    body: JSON.stringify({
                        ids: getIds(checkedOnes)
                    })
                });
                if (response.ok) {
                    this.disabled = false;

                    const {
                        message
                    } = await response.json()
                    const alertDiv = document.createElement('div')
                    alertDiv.className = 'alert alert-success'
                    alertDiv.textContent = message;
                    document.querySelector('.container').insertAdjacentElement('afterbegin', alertDiv);
                    setTimeout(() => {
                        location.reload()
                        alertDiv.remove()
                    }, 3000);


                }
            } catch (e) {
                console.log("Error : " + e);
            }

        }


        selectAllCheckbox.addEventListener('change', function() {
            const deleteBtn = document.getElementById('deleteBtn');
            const sendEmailBtn = document.getElementById('sendEmail');

            if (singleCheckboxes.length === 0) {
                this.disabled = true;
                return
            };

            if (this.checked) {
                singleCheckboxes.forEach(checkbox => {
                    if (!checkbox.checked) {
                        checkbox.checked = true;
                    }
                });
                if (!deleteBtn || !sendEmailBtn) {
                    createDeleteBtn()
                    createSendEmailBtn()
                }

            } else {
                singleCheckboxes.forEach(checkbox => {
                    if (checkbox.checked) {
                        checkbox.checked = false;
                    }
                });
                document.getElementById('deleteBtn').remove()
                document.getElementById('sendEmail').remove()
            }

        })


        singleCheckboxes.forEach(checkbox => {
            checkbox.addEventListener('change', function() {
                const singleChecked = document.querySelectorAll('.singleCheckbox:checked');
                const deleteBtn = document.getElementById('deleteBtn');
                const sendEmailBtn = document.getElementById('sendEmail');

                if (this.checked) {
                    if (!deleteBtn || !sendEmailBtn) {
                        createDeleteBtn("Delete");
                        createSendEmailBtn("Send Email")
                    } else {
                        if (singleChecked.length > 1) {
                            deleteBtn.innerText = 'Delete All';
                            sendEmailBtn.innerText = 'Send Emails';
                        } else {
                            deleteBtn.innerText = 'Delete';
                            sendEmailBtn.innerText = 'Send Email';
                        }
                    }

                } else {
                    if (singleChecked.length === 0) {
                        if (selectAllCheckbox.checked) {
                            selectAllCheckbox.checked = false;
                        }
                        document.getElementById('deleteBtn').remove();
                        document.getElementById('sendEmail').remove();
                    } else {
                        if (singleChecked.length > 1) {
                            deleteBtn.innerText = 'Delete All';
                            sendEmailBtn.innerText = 'Send Emails';
                        } else {
                            deleteBtn.innerText = 'Delete';
                            sendEmailBtn.innerText = 'Send Email';
                        }
                    }
                }
            });
        });
    </script>
@endsection
