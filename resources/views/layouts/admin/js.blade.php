<!-- General JS Scripts -->
<script src="{{ asset('assets/bundles/lib.vendor.bundle.js') }}"></script>
<script src="{{ asset('assets/js/CodiePie.js') }}"></script>

<!-- JS Libraies -->
<script src="{{ asset('assets/modules/dropzonejs/min/dropzone.min.js') }}"></script>

<script src="{{ asset('assets/modules/jquery-ui/jquery-ui.min.js') }}"></script>
<script src="{{ asset('assets/modules/select2/dist/js/select2.full.min.js') }}"></script>
<script src="{{ asset('assets/modules/jquery-selectric/jquery.selectric.min.js') }}"></script>
<script src="{{ asset('assets/modules/cleave-js/dist/cleave.min.js') }}"></script>
<script src="{{ asset('assets/modules/cleave-js/dist/addons/cleave-phone.us.js') }}"></script>
<script src="{{ asset('assets/modules/jquery-pwstrength/jquery.pwstrength.min.js') }}"></script>
<script src="{{ asset('assets/modules/bootstrap-daterangepicker/daterangepicker.js') }}"></script>
<script src="{{ asset('assets/modules/bootstrap-colorpicker/dist/js/bootstrap-colorpicker.min.js') }}"></script>
<script src="{{ asset('assets/modules/bootstrap-timepicker/js/bootstrap-timepicker.min.js') }}"></script>
<script src="{{ asset('assets/modules/izitoast/js/iziToast.min.js') }}"></script>



<!-- Page Specific JS File -->
<script src="{{ asset('assets/js/page/auth-register.js') }}"></script>
<script src="{{ asset('assets/js/page/bootstrap-modal.js') }}"></script>
<script src="{{ asset('assets/js/page/components-chat-box.js') }}"></script>
<script src="{{ asset('assets/js/page/components-table.js') }}"></script>
<script src="{{ asset('assets/js/page/modules-toastr.js') }}"></script>

<!-- Template JS File -->
<script src="{{ asset('assets/js/scripts.js') }}"></script>
<script src="{{ asset('assets/js/custom.js') }}"></script>



<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js"></script>

<!-- other script -->
<script>
    function confirmation(ev, id) {
        ev.preventDefault();
        var urlToRedirect = document.getElementById('delete-form-' + id).getAttribute('action');
        console.log(urlToRedirect);
        swal({
                title: "Etes-vous sûr de supprimer ceci",
                text: "Vous ne pourrez pas annuler cette suppression",
                icon: "warning",
                buttons: true,
                dangerMode: true
            })
            .then((willCancel) => {
                if (willCancel) {
                    document.getElementById('delete-form-' + id).submit();
                }
            });
    }
</script>

<!-- succes message timeout -->
<script>
    // Set a timer to remove the message after 10 seconds
    setTimeout(function() {
        var toastMessage = document.getElementById('toast-message');
        if (toastMessage) {
            toastMessage.remove();
        }
    }, 4000); // 10000 milliseconds = 10 seconds
</script>

<script>
    $(document).ready(function() {
        $("#togglePassword").click(function() {
            var passwordField = $("#new_password");
            var passwordFieldType = passwordField.attr('type');
            if (passwordFieldType == 'password') {
                passwordField.attr('type', 'text');
                $(this).removeClass('fa-eye').addClass('fa-eye-slash');
            } else {
                passwordField.attr('type', 'password');
                $(this).removeClass('fa-eye-slash').addClass('fa-eye');
            }
        });
    });
</script>





{{-- script for search functionnality that includes(etudiants, groups, admins, cours, professeurs) --}}
<script>
    const search_form = document.getElementById("search-form");
    let initialTbodyContent = '';

    function getCurrentRoute(uri) {
        return uri.split('/').shift();
    }

    function createSpinner() {
        const spinner = document.createElement('span');
        spinner.className = 'searchSpinner';
        spinner.style.display = 'none';
        return spinner;
    }

    document.addEventListener("DOMContentLoaded", () => {
        const category = getCurrentRoute("{{ request()->route()->uri }}");

        const tbody = document.getElementById(category + '_tbody');
        if (!tbody) return;
        initialTbodyContent = tbody.innerHTML;

        const spinner = createSpinner();
        tbody.parentElement.appendChild(spinner);
        tbody.spinner = spinner;
    });

    search_form.addEventListener("submit", async (e) => {
        e.preventDefault();
        const search = e.target["search"].value;
        const category = getCurrentRoute("{{ request()->route()->uri }}");
        const tbody = document.getElementById(category + '_tbody');
        const spinner = tbody.spinner;
        let isSubmitting = false;

        if (search !== '') {
            try {
                isSubmitting = true;
                if (isSubmitting) {
                    spinner.style.display = 'block';
                    tbody.innerHTML = ''

                }
                const response = await fetch('/search', {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json",
                        "X-CSRF-TOKEN": "{{ csrf_token() }}"
                    },
                    body: JSON.stringify({
                        category,
                        search
                    })
                });

                if (response.ok) {
                    const data = await response.json();
                    tbody.innerHTML = '';
                    if (data.data.length < 1) {
                        tbody.innerHTML = '<tr><td colspan="6">No results found</td></tr>';
                    } else {
                        for (let currentRow of data.data) {
                            let rowHTML = '<tr>';

                            if (category === 'professeurs' && currentRow['image']) {
                                const imageUrl = `http://localhost:8000/storage/${currentRow['image']}`;
                                rowHTML +=
                                    `<td><img src="${imageUrl}" 
                                    width="50" alt="${currentRow['name']}"></td>`;
                            } else if (category === 'cours' && currentRow['image']) {
                                const imageUrl = `http://localhost:8000/storage/${currentRow['image']}`;
                                rowHTML +=
                                    `<td><img src="${imageUrl}"
                                    width="50" alt="${currentRow['name']}"></td>`;
                            }

                            for (let key in currentRow) {
                                if (['id', 'created_at', 'updated_at', 'professeur_id', 'groupe_id',
                                        'last_login_at'
                                    ]
                                    .includes(
                                        key)) {
                                    continue;
                                }

                                if (category === 'groups' && key === 'professeur') {
                                    rowHTML += `<td>${currentRow['professeur'].name}</td>`;
                                } else if (category === 'etudiants' && key === 'groupe') {
                                    rowHTML += `<td>${currentRow['groupe'].name}</td>`;
                                } else if (category === 'cours' && key === 'professeur') {
                                    rowHTML += `<td>${currentRow['professeur'].name}</td>`;
                                } else if (key !== 'image') {
                                    rowHTML += `<td>${currentRow[key]}</td>`;
                                }
                            }

                            const editUrl = `/${category}/${currentRow['id']}/edit`;
                            const deleteUrl = `/${category}/${currentRow['id']}`;

                            rowHTML += `
                                <td>
                                    <a href="${editUrl}" class="btn btn-warning btn-sm">Edit</a>
                                    <form action="${deleteUrl}" method="POST" onsubmit="return confirm('Are you sure you want to delete this item?');" style="display:inline;">
                                        <input type="hidden" name="_token" value="{{ csrf_token() }}">
                                        <input type="hidden" name="_method" value="DELETE">
                                        <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                    </form>
                                </td>
                            `;

                            rowHTML += '</tr>';
                            tbody.innerHTML += rowHTML;
                        }
                    }
                } else {
                    console.error("Error fetching data:", response.statusText);
                }
            } catch (error) {
                console.log(error.message);
            } finally {
                isSubmitting = false;
                spinner.style.display = 'none';
            }
        } else {
            tbody.innerHTML = initialTbodyContent;
        }
    });
</script>

{{-- script for getting list of etudiants for a given group  --}}
<script>
    const getEtudiantsBtns = document.querySelectorAll('#btn-getEtudiants');
    const etudinatsDiv = document.getElementById('etudinats');
    getEtudiantsBtns.forEach((getEtudiantsBtn) => {
        getEtudiantsBtn.addEventListener('click', async function() {
            const groupId = this.getAttribute('data-groupId');
            try {
                etudinatsDiv.innerHTML = ''
                this.setAttribute('disabled', true)
                const response = await fetch(`/professeurs/groups/${groupId}/etudiants`);
                if (response.ok) {
                    this.removeAttribute('disabled')
                    etudinatsDiv.parentNode.style.display = 'block'

                    const etudiants = await response.json();

                    if (etudiants.length < 1) etudinatsDiv.innerHTML =
                        '<h1 class="text-center text-info">Aucun Etudiant dans ce groupe</h1>'
                    else {

                        for (let etudiant of etudiants) {
                            etudinatsDiv.innerHTML += `
                            <div class="d-flex align-items-center justify-content-between">
                                <h4>${etudiant.name}</h4>
                                <a href="/etudiants/${etudiant.id}/edit" class="btn btn-sm btn-info">Details</a>
                            </div>
                            <hr>
                        `
                        }

                        //export pdf button
                        const exportPdfBtn = document.createElement('button');
                        exportPdfBtn.innerText = 'Export as PDF'
                        exportPdfBtn.className = 'btn btn-info mt-4'
                        exportPdfBtn.onclick = function() {
                            window.location.href =
                                `/professeurs/groups/${groupId}/etudiants/pdf`
                        }

                        //send mail button
                        const sendMailBtn = document.createElement('button');
                        sendMailBtn.className = 'btn btn-success mt-4 ml-2';
                        sendMailBtn.innerText = 'Send Mail to this group of students'
                        sendMailBtn.setAttribute('data-bs-toggle', 'modal');
                        sendMailBtn.setAttribute('data-bs-target', '#sendMailModal');
                        sendMailBtn.onclick = function() {
                            const sendMailForm = document.getElementById('sendMailForm');
                            sendMailForm.setAttribute('data-groupId', groupId)
                        }



                        //appends
                        etudinatsDiv.appendChild(exportPdfBtn)
                        etudinatsDiv.appendChild(sendMailBtn)
                    }

                }
            } catch (e) {
                console.log('Error while getting list of etudiants | ' + e)
            }
        })
    })
</script>




{{-- script for closing modal --}}
<script>
    function closeModal(responseMessageElement, message, modalId) {
        responseMessageElement.textContent = message || 'An unexpected error occurred.';

        const modal = document.getElementById(modalId);
        setTimeout(() => {
            modal.classList.remove('show');
            modal.style.display = 'none';
            document.body.classList.remove('modal-open');
            document.querySelector('.modal-backdrop').remove();
        }, 2000)

        document.body.style.overflow = 'auto';

        window.scrollTo(0, 0);
    }
</script>

{{-- script for prof can send email to multiple etudiants on specific group --}}
<script>
    const sendMailForm = document.getElementById('sendMailForm');
    sendMailForm.addEventListener('submit', async function(e) {
        e.preventDefault();
        const groupId = this.getAttribute('data-groupId')
        const subject = document.getElementById("emailSubject").value;
        const message = document.getElementById('emailMessage').value
        const responseMessageElement = document.getElementById('responseMessage');

        try {
            this.querySelector("button[type='submit']").setAttribute('disabled', true)
            const response = await fetch('/professeurs/groups/etudiants/mail', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value
                },
                body: JSON.stringify({
                    subject,
                    message,
                    groupId
                })
            })

            if (response.ok) {
                this.querySelector("button[type='submit']").removeAttribute('disabled')
                const {
                    message
                } = await response.json();

                closeModal(responseMessageElement, message, 'sendMailModal')

            }


        } catch (e) {
            console.log("Error : " + e)
            responseMessageElement.textContent = 'An error occurred while sending the email.';
        }

    })
</script>


{{-- script for send replay to all new users that cames from contact section in landing page --}}
<script>
    const sendReplayMailForm = document.getElementById('sendReplayMailForm');
    sendReplayMailForm.addEventListener('submit', async function(e) {
        e.preventDefault()
        const responseMessageElement = document.getElementById('responseMessage');
        const replaySubject = document.getElementById('emailSubject').value;
        const replayMessage = document.getElementById('emailMessage').value;
        try {
            this.querySelector("button[type='submit']").setAttribute('disabled', true)
            const response = await fetch('/admin/messages/replay', {
                method: "POST",
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value
                },
                body: JSON.stringify({
                    replaySubject,
                    replayMessage
                })
            });

            if (response.ok) {
                this.querySelector("button[type='submit']").removeAttribute('disabled')
                const {
                    message
                } = await response.json();

                closeModal(responseMessageElement, message, 'sendSingleReplayMailModal')
            }
        } catch (error) {
            console.log("Error: " + error)
            responseMessageElement.textContent = 'An error occurred while sending the email.';
        }

    })
</script>

{{-- script for send replay to a specific message --}}

<script>
    const sendSingleReplayMailForm = document.getElementById('sendSingleReplayMailForm');
    sendSingleReplayMailForm.addEventListener('submit', async function(e) {
        e.preventDefault();
        const responseMessageElement = document.getElementById('responseMessage');
        const messageId = this.getAttribute('data-messageId');
        const replaySubject = document.getElementById('emailSubject').value;
        const replayMessage = document.getElementById('emailMessage').value;

        try {
            this.querySelector('button[type="submit"]').setAttribute('disabled', true)
            const response = await fetch('/admin/messages/message/replay', {
                method: "POST",
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value
                },
                body: JSON.stringify({
                    replaySubject,
                    replayMessage,
                    messageId
                })
            })


            if (response.ok) {
                this.querySelector('button[type="submit"]').removeAttribute('disabled')
                const {
                    message
                } = await response.json()
                closeModal(responseMessageElement, message, 'sendSingleReplayMailModal')
            }

        } catch (error) {
            console.log("Error : " + error)
            responseMessageElement.textContent = 'An error occurred while sending the email.';
        }

    })
</script>
