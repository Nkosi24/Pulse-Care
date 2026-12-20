<?php require __DIR__ . '/../layouts/header.php'; ?>

<?php
$pendingCount = count(array_filter($appointments, fn($a) => $a['status'] === 'pending'));
$totalRevenue = array_sum(array_map(fn($a) => $a['status'] !== 'cancelled' ? (float)$a['total_fee'] : 0.0, $appointments));
?>

<div class="stats-row">
    <div class="card stat-card">
        <span class="muted">Total Appointments</span>
        <strong><?= count($appointments) ?></strong>
    </div>
    <div class="card stat-card">
        <span class="muted">Pending Approvals</span>
        <strong><?= $pendingCount ?></strong>
    </div>
    <div class="card stat-card">
        <span class="muted">Registered Patients</span>
        <strong><?= count($patients) ?></strong>
    </div>
    <div class="card stat-card">
        <span class="muted">Active Bookings Value</span>
        <strong>$<?= number_format($totalRevenue, 2) ?></strong>
    </div>
</div>

<section class="card section-gap">
    <h2>All Clinic Appointments</h2>
    <div class="filter-bar">
        <label for="apptSearch" class="sr-only">Search Appointments</label>
        <input type="search" id="apptSearch" placeholder="Search patient, service, or doctor...">
        <label for="apptStatusFilter" class="sr-only">Filter by Status</label>
        <select id="apptStatusFilter">
            <option value="">All Statuses</option>
            <option value="pending">Pending</option>
            <option value="approved">Approved</option>
            <option value="completed">Completed</option>
            <option value="cancelled">Cancelled</option>
        </select>
    </div>
    <div class="table-responsive">
        <table id="appointmentsTable">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Patient</th>
                    <th>Service</th>
                    <th>Doctor</th>
                    <th>Schedule</th>
                    <th>Total Fee</th>
                    <th>Status</th>
                    <th>Manage</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($appointments as $appt): ?>
                    <tr data-status="<?= e($appt['status']) ?>">
                        <td>#<?= (int)$appt['id'] ?></td>
                        <td>
                            <strong><?= e($appt['patient_name']) ?></strong><br>
                            <span class="muted"><?= e($appt['patient_email']) ?></span>
                        </td>
                        <td><?= e($appt['service_name']) ?></td>
                        <td><?= e($appt['doctor_name']) ?></td>
                        <td><?= e($appt['appointment_date']) ?> @ <?= e(substr($appt['appointment_time'], 0, 5)) ?></td>
                        <td>$<?= number_format((float)$appt['total_fee'], 2) ?></td>
                        <td><span class="badge badge-<?= e($appt['status']) ?>"><?= e($appt['status']) ?></span></td>
                        <td>
                            <div class="inline-form">
                                <form method="POST" action="index.php?page=admin_update_status" class="inline-form">
                                    <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
                                    <input type="hidden" name="appointment_id" value="<?= (int)$appt['id'] ?>">
                                    <select name="status" aria-label="Status for appointment <?= (int)$appt['id'] ?>">
                                        <?php foreach (['pending', 'approved', 'completed', 'cancelled'] as $st): ?>
                                            <option value="<?= $st ?>" <?= $appt['status'] === $st ? 'selected' : '' ?>>
                                                <?= ucfirst($st) ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                    <button type="submit" class="btn btn-primary btn-sm">Save</button>
                                </form>
                                <form method="POST" action="index.php?page=admin_delete_appointment" onsubmit="return confirm('Permanently delete appointment #<?= (int)$appt['id'] ?>?');">
                                    <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
                                    <input type="hidden" name="appointment_id" value="<?= (int)$appt['id'] ?>">
                                    <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>

<div class="grid-two section-gap">
    <section class="card">
        <h3>Add New Service</h3>
        <form method="POST" action="index.php?page=admin_add_service" class="stack">
            <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
            <div class="form-group">
                <label for="service_name">Service Name</label>
                <input type="text" id="service_name" name="service_name" placeholder="e.g., Pediatric Wellness Exam" required>
            </div>
            <div class="form-group">
                <label for="category">Category</label>
                <input type="text" id="category" name="category" placeholder="e.g., Pediatrics" required>
            </div>
            <div class="grid-two-tight">
                <div class="form-group">
                    <label for="base_fee">Base Fee ($)</label>
                    <input type="number" id="base_fee" step="0.01" min="1" name="base_fee" required>
                </div>
                <div class="form-group">
                    <label for="duration_minutes">Duration (mins)</label>
                    <input type="number" id="duration_minutes" min="5" step="5" value="30" name="duration_minutes" required>
                </div>
            </div>
            <button type="submit" class="btn btn-primary">Add Service</button>
        </form>
    </section>

    <section class="card">
        <h3>Add New Doctor</h3>
        <form method="POST" action="index.php?page=admin_add_doctor" class="stack">
            <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
            <div class="form-group">
                <label for="doc_full_name">Doctor Full Name</label>
                <input type="text" id="doc_full_name" name="full_name" placeholder="e.g., Dr. Amina Hassan" required>
            </div>
            <div class="form-group">
                <label for="doc_specialty">Specialty</label>
                <input type="text" id="doc_specialty" name="specialty" placeholder="e.g., Pediatrics" required>
            </div>
            <div class="form-group">
                <label for="doc_fee_tier">Consultation Fee Tier ($)</label>
                <input type="number" id="doc_fee_tier" step="0.01" min="0" name="fee_tier" required>
            </div>
            <button type="submit" class="btn btn-primary">Add Doctor</button>
        </form>
    </section>
</div>

<section class="card section-gap">
    <h3>Create User Account (Patient or Admin)</h3>
    <form method="POST" action="index.php?page=admin_add_user" class="stack">
        <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
        <div class="grid-two-tight">
            <div class="form-group">
                <label for="user_full_name">Full Name</label>
                <input type="text" id="user_full_name" name="full_name" placeholder="e.g., Dr. Grace Mwangi" required>
            </div>
            <div class="form-group">
                <label for="user_email">Email Address</label>
                <input type="email" id="user_email" name="email" placeholder="grace@pulsecare.com" required>
            </div>
        </div>
        <div class="grid-two-tight">
            <div class="form-group">
                <label for="user_password">Temporary Password (min 6 chars)</label>
                <input type="password" id="user_password" name="password" minlength="6" required>
            </div>
            <div class="form-group">
                <label for="user_role">Account Role</label>
                <select id="user_role" name="role" required>
                    <option value="patient">Patient</option>
                    <option value="admin">Administrator</option>
                </select>
            </div>
        </div>
        <button type="submit" class="btn btn-primary">Create User Account</button>
    </form>
</section>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
