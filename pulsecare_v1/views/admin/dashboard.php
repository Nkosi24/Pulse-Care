<?php require __DIR__ . '/../layouts/header.php'; ?>

<div class="stats-row">
    <div class="card stat-card">
        <span class="muted">Total Appointments</span>
        <strong><?= count($appointments) ?></strong>
    </div>
    <div class="card stat-card">
        <span class="muted">Registered Patients</span>
        <strong><?= count($patients) ?></strong>
    </div>
    <div class="card stat-card">
        <span class="muted">Active Services</span>
        <strong><?= count($services) ?></strong>
    </div>
    <div class="card stat-card">
        <span class="muted">Doctors</span>
        <strong><?= count($doctors) ?></strong>
    </div>
</div>

<section class="card section-gap">
    <h2>All Clinic Appointments</h2>
    <div class="filter-bar">
        <input type="search" id="apptSearch" placeholder="Search patient, service, or doctor...">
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
                    <th>Update</th>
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
                            <form method="POST" action="index.php?page=admin_update_status" class="inline-form">
                                <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
                                <input type="hidden" name="appointment_id" value="<?= (int)$appt['id'] ?>">
                                <select name="status">
                                    <?php foreach (['pending', 'approved', 'completed', 'cancelled'] as $st): ?>
                                        <option value="<?= $st ?>" <?= $appt['status'] === $st ? 'selected' : '' ?>>
                                            <?= ucfirst($st) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                                <button type="submit" class="btn btn-primary btn-sm">Save</button>
                            </form>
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
                <label>Service Name</label>
                <input type="text" name="service_name" placeholder="e.g., Pediatric Wellness Exam" required>
            </div>
            <div class="form-group">
                <label>Category</label>
                <input type="text" name="category" placeholder="e.g., Pediatrics" required>
            </div>
            <div class="grid-two-tight">
                <div class="form-group">
                    <label>Base Fee ($)</label>
                    <input type="number" step="0.01" min="1" name="base_fee" required>
                </div>
                <div class="form-group">
                    <label>Duration (mins)</label>
                    <input type="number" min="5" step="5" value="30" name="duration_minutes" required>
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
                <label>Doctor Full Name</label>
                <input type="text" name="full_name" placeholder="e.g., Dr. Amina Hassan" required>
            </div>
            <div class="form-group">
                <label>Specialty</label>
                <input type="text" name="specialty" placeholder="e.g., Pediatrics" required>
            </div>
            <div class="form-group">
                <label>Consultation Fee Tier ($)</label>
                <input type="number" step="0.01" min="0" name="fee_tier" required>
            </div>
            <button type="submit" class="btn btn-primary">Add Doctor</button>
        </form>
    </section>
</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
