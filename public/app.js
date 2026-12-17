
const modal = document.querySelector('#modal');
const content = document.querySelector('#modalContent');
const toast = document.querySelector('#toast');

function notify(message) {
    toast.textContent = message;
    toast.classList.add('show');

    setTimeout(() => toast.classList.remove('show'), 3000);
}

function show(html) {
    content.innerHTML = html;
    modal.classList.remove('hidden');
}

function hide() {
    modal.classList.add('hidden');
}

document.querySelector('#closeModal').onclick = hide;

modal.addEventListener('click', e => {
    if (e.target === modal) hide();
});

async function api(url, options = {}) {
    const response = await fetch('api/' + url, {
        credentials: 'same-origin',
        ...options,
        headers: {
            'Content-Type': 'application/json',
            ...(options.headers || {})
        }
    });

    const data = await response.json();

    if (!response.ok) {
        throw new Error(data.error || 'Request failed');
    }

    return data;
}

// LOGIN AND REGISTRATION
function authForm(register) {
    show(`
        <h2>${register ? 'Create Account' : 'Login'}</h2>

        <form id="authForm">
            ${register ? `
                <label>Full Name
                    <input name="name" required>
                </label>
            ` : ''}

            <label>Email
                <input type="email" name="email" required>
            </label>

            <label>Password
                <input type="password" name="password"
                       minlength="8" required>
            </label>

            <button class="primary">
                ${register ? 'Register' : 'Login'}
            </button>
        </form>

        <p>
            <a href="#" id="switch">
                ${register ? 'Already registered? Login' : 'Create account'}
            </a>
        </p>
    `);

    document.querySelector('#switch').onclick = e => {
        e.preventDefault();
        authForm(!register);
    };

    document.querySelector('#authForm').onsubmit = async e => {
        e.preventDefault();

        try {
            await api(register ? 'register.php' : 'login.php', {
                method: 'POST',
                body: JSON.stringify(
                    Object.fromEntries(new FormData(e.target))
                )
            });

            location.reload();

        } catch (error) {
            notify(error.message);
        }
    };
}

document.querySelector('#openLogin')?.addEventListener(
    'click', () => authForm(false)
);

document.querySelector('#openRegister')?.addEventListener(
    'click', () => authForm(true)
);

document.querySelector('#heroRegister')?.addEventListener(
    'click', () => authForm(true)
);

// LOGOUT
document.querySelector('#logout')?.addEventListener('click', async () => {
    try {
        await api('logout.php', { method: 'POST' });
        location.reload();
    } catch (error) {
        notify(error.message);
    }
});

// COMPLAINT FORM
function complaintForm() {
    show(`
        <h2>Submit Complaint</h2>

        <form id="complaintForm">
            <label>Category
                <select name="category" required>
                    <option>Civic</option>
                    <option>Utilities</option>
                    <option>Education</option>
                    <option>Healthcare</option>
                    <option>Transport</option>
                    <option>Other</option>
                </select>
            </label>

            <label>Subject
                <input name="subject" required>
            </label>

            <label>Description
                <textarea name="description"
                          minlength="15" required></textarea>
            </label>

            <button class="primary">Submit Complaint</button>
        </form>
    `);

    document.querySelector('#complaintForm').onsubmit = async e => {
        e.preventDefault();

        try {
            const result = await api('complaints.php', {
                method: 'POST',
                body: JSON.stringify(
                    Object.fromEntries(new FormData(e.target))
                )
            });

            hide();
            notify('Complaint submitted: ' + result.complaint_code);
            loadComplaints();

        } catch (error) {
            notify(error.message);
        }
    };
}

document.querySelector('#newComplaint')?.addEventListener(
    'click', complaintForm
);

// USER COMPLAINTS
async function loadComplaints() {
    try {
        const result = await api('complaints.php');
        const rows = result.complaints;

        document.querySelector('#total').textContent = rows.length;

        document.querySelector('#inprogress').textContent =
            rows.filter(x => x.status === 'In Progress').length;

        document.querySelector('#resolved').textContent =
            rows.filter(x => x.status === 'Resolved').length;

        renderComplaints(rows);

    } catch (error) {
        notify(error.message);
    }
}

function escapeHTML(value) {
    return String(value ?? '').replace(/[&<>"']/g, char => ({
        '&': '&amp;',
        '<': '&lt;',
        '>': '&gt;',
        '"': '&quot;',
        "'": '&#39;'
    })[char]);
}

function renderComplaints(rows) {
    const filter = document.querySelector('#statusFilter').value;

    const filtered = rows.filter(
        x => !filter || x.status === filter
    );

    const target = document.querySelector('#complaints');

    target.innerHTML = filtered.length
        ? filtered.map(x => `
            <div class="complaint-row">
                <div>
                    <h4>${escapeHTML(x.subject)}</h4>
                    <p>${escapeHTML(x.complaint_code)}
                    · ${escapeHTML(x.category)}</p>
                </div>
                <span class="pill">${escapeHTML(x.status)}</span>
            </div>
        `).join('')
        : '<p>No complaints found.</p>';
}

document.querySelector('#statusFilter')?.addEventListener(
    'change', loadComplaints
);

// ADMIN PANEL
async function loadAdmin() {
    const target = document.querySelector('#adminComplaints');

    if (!target) return;

    try {
        const result = await api('admin.php');

        target.innerHTML = result.complaints.length
            ? result.complaints.map(x => `
                <div class="admin-item">
                    <div>
                        <b>${escapeHTML(x.complaint_code)}
                        - ${escapeHTML(x.subject)}</b>

                        <p>${escapeHTML(x.name)}
                        (${escapeHTML(x.email)})</p>

                        <p>${escapeHTML(x.description)}</p>
                    </div>

                    <select data-status="${x.id}">
                        ${['Submitted','In Review','In Progress',
                           'Resolved','Rejected'].map(s => `
                            <option ${s === x.status ? 'selected' : ''}>
                                ${s}
                            </option>
                        `).join('')}
                    </select>

                    <input data-note="${x.id}"
                           placeholder="Admin note"
                           value="${escapeHTML(x.admin_note || '')}">

                    <button class="primary update"
                            data-id="${x.id}">
                        Update
                    </button>
                </div>
            `).join('')
            : '<p>No complaints available.</p>';

        target.querySelectorAll('.update').forEach(button => {
            button.onclick = async () => {
                const id = button.dataset.id;

                const status = target.querySelector(
                    `[data-status="${id}"]`
                ).value;

                const note = target.querySelector(
                    `[data-note="${id}"]`
                ).value;

                try {
                    await api('admin.php', {
                        method: 'PATCH',
                        body: JSON.stringify({
                            id: id,
                            status: status,
                            admin_note: note
                        })
                    });

                    notify('Complaint updated');
                    loadAdmin();
                    loadComplaints();

                } catch (error) {
                    notify(error.message);
                }
            };
        });

    } catch (error) {
        target.textContent = error.message;
    }
}

// START
if (window.APP_USER) {
    loadComplaints();
    loadAdmin();
}
