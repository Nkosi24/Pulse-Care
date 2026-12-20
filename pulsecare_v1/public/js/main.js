// public/js/main.js - Modular Client-Side Validation, Live Summary & Table Filtering

const ValidationRules = {
    isRequired: (val) => val.trim().length > 0,
    isEmail: (val) => /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(val.trim()),
    minLength: (val, len) => val.trim().length >= len,
    isFutureOrToday: (dateStr) => {
        if (!dateStr) return false;
        const today = new Date().toISOString().split('T')[0];
        return dateStr >= today;
    }
};

const Validator = {
    setError(inputEl, message) {
        if (!inputEl) return;
        inputEl.classList.add('input-error');
        inputEl.setAttribute('aria-invalid', 'true');
        const errEl = inputEl.parentElement.querySelector('.error-msg');
        if (errEl) errEl.textContent = message;
    },
    clearError(inputEl) {
        if (!inputEl) return;
        inputEl.classList.remove('input-error');
        inputEl.removeAttribute('aria-invalid');
        const errEl = inputEl.parentElement.querySelector('.error-msg');
        if (errEl) errEl.textContent = '';
    },
    attachFormValidation() {
        const bookingForm = document.getElementById('bookingForm');
        if (bookingForm) {
            bookingForm.addEventListener('submit', (e) => {
                let valid = true;
                const service = document.getElementById('service_id');
                const doctor = document.getElementById('doctor_id');
                const date = document.getElementById('appointment_date');
                const time = document.getElementById('appointment_time');

                [service, doctor, date, time].forEach((el) => this.clearError(el));

                if (!ValidationRules.isRequired(service.value)) {
                    this.setError(service, 'Please select a clinical service.');
                    valid = false;
                }
                if (!ValidationRules.isRequired(doctor.value)) {
                    this.setError(doctor, 'Please select a physician.');
                    valid = false;
                }
                if (!ValidationRules.isFutureOrToday(date.value)) {
                    this.setError(date, 'Please choose today or a future date.');
                    valid = false;
                }
                if (!ValidationRules.isRequired(time.value)) {
                    this.setError(time, 'Please choose an appointment time.');
                    valid = false;
                }
                if (!valid) e.preventDefault();
            });
        }

        const authForm = document.getElementById('authForm');
        if (authForm) {
            authForm.addEventListener('submit', (e) => {
                let valid = true;
                const fullName = document.getElementById('full_name');
                const email = document.getElementById('email');
                const password = document.getElementById('password');
                const confirm = document.getElementById('password_confirm');

                [fullName, email, password, confirm].forEach((el) => this.clearError(el));

                if (fullName && !ValidationRules.isRequired(fullName.value)) {
                    this.setError(fullName, 'Full name is required.');
                    valid = false;
                }
                if (email && !ValidationRules.isEmail(email.value)) {
                    this.setError(email, 'Enter a valid email address.');
                    valid = false;
                }
                if (password && !ValidationRules.minLength(password.value, 6)) {
                    this.setError(password, 'Password must be at least 6 characters.');
                    valid = false;
                }
                if (confirm && password && confirm.value !== password.value) {
                    this.setError(confirm, 'Passwords do not match.');
                    valid = false;
                }
                if (!valid) e.preventDefault();
            });
        }
    }
};

const SummaryCalculator = {
    init() {
        const serviceSelect = document.getElementById('service_id');
        const doctorSelect = document.getElementById('doctor_id');
        if (!serviceSelect || !doctorSelect) return;

        const updateSummary = () => {
            const sOpt = serviceSelect.options[serviceSelect.selectedIndex];
            const dOpt = doctorSelect.options[doctorSelect.selectedIndex];

            const baseFee = parseFloat(sOpt?.dataset.fee || '0');
            const duration = parseInt(sOpt?.dataset.duration || '0', 10);
            const selectedCategory = sOpt?.dataset.category || '';
            const docFee = parseFloat(dOpt?.dataset.fee || '0');

            // Dependent physician filtering matching selected service specialty
            Array.from(doctorSelect.options).forEach((opt) => {
                if (!opt.value) return;
                const matches = !selectedCategory || opt.dataset.specialty === selectedCategory;
                opt.hidden = !matches;
                opt.disabled = !matches;
            });
            if (dOpt && dOpt.disabled) {
                doctorSelect.value = '';
            }

            const activeDocFee = doctorSelect.value ? docFee : 0;
            const total = baseFee + activeDocFee;

            const elBase = document.getElementById('summaryBaseFee');
            const elDoc = document.getElementById('summaryDocFee');
            const elDur = document.getElementById('summaryDuration');
            const elTot = document.getElementById('summaryTotal');

            if (elBase) elBase.textContent = `$${baseFee.toFixed(2)}`;
            if (elDoc) elDoc.textContent = `$${activeDocFee.toFixed(2)}`;
            if (elDur) elDur.textContent = `${duration} mins`;
            if (elTot) elTot.textContent = `$${total.toFixed(2)}`;
        };

        serviceSelect.addEventListener('change', updateSummary);
        doctorSelect.addEventListener('change', updateSummary);
        updateSummary();
    }
};

const AppointmentFilter = {
    init() {
        const searchInput = document.getElementById('apptSearch');
        const statusSelect = document.getElementById('apptStatusFilter');
        const rows = document.querySelectorAll('#appointmentsTable tbody tr');
        if (!rows.length || (!searchInput && !statusSelect)) return;

        const applyFilter = () => {
            const term = (searchInput?.value || '').toLowerCase().trim();
            const status = (statusSelect?.value || '').toLowerCase().trim();

            rows.forEach((row) => {
                const rowText = row.textContent.toLowerCase();
                const rowStatus = (row.dataset.status || '').toLowerCase();
                const matchesText = !term || rowText.includes(term);
                const matchesStatus = !status || rowStatus === status;
                row.style.display = (matchesText && matchesStatus) ? '' : 'none';
            });
        };

        if (searchInput) searchInput.addEventListener('input', applyFilter);
        if (statusSelect) statusSelect.addEventListener('change', applyFilter);
    }
};

document.addEventListener('DOMContentLoaded', () => {
    Validator.attachFormValidation();
    SummaryCalculator.init();
    AppointmentFilter.init();
});
