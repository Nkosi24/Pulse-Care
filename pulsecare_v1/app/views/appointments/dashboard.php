<?php require __DIR__ . '/../layouts/header.php'; ?>

<div class="grid-two">
    <section class="card">
        <h2>Book an Appointment</h2>
        <p class="muted">Total fee = Service base fee + Physician consultation tier.</p>

        <form id="bookingForm" method="POST" action="index.php?page=book_appointment" class="stack" novalidate>
            <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">

            <div class="form-group">
                <label for="service_id">Medical Service</label>
                <select id="service_id" name="service_id" required>
                    <option value="">-- Select Service --</option>
                    <?php foreach ($services as $s): ?>
                        <option value="<?= (int)$s['id'] ?>"
                                data-fee="<?= e($s['base_fee']) ?>"
                                data-duration="<?= (int)$s['duration_minutes'] ?>"
                                data-category="<?= e($s['category']) ?>">
                            <?= e($s['service_name']) ?> (<?= e($s['category']) ?> &mdash; $<?= number_format((float)$s['base_fee'], 2) ?>, <?= (int)$s['duration_minutes'] ?> mins)
                        </option>
                    <?php endforeach; ?>
                </select>
                <small class="error-msg"></small>
            </div>

            <div class="form-group">
                <label for="doctor_id">Doctor</label>
                <select id="doctor_id" name="doctor_id" required>
                    <option value="">-- Select Doctor --</option>
                    <?php foreach ($doctors as $d): ?>
                        <option value="<?= (int)$d['id'] ?>"
                                data-fee="<?= e($d['fee_tier']) ?>"
                                data-specialty="<?= e($d['specialty']) ?>">
                            <?= e($d['full_name']) ?> &mdash; <?= e($d['specialty']) ?> (+$<?= number_format((float)$d['fee_tier'], 2) ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
                <small class="error-msg"></small>
            </div>

            <div class="grid-two-tight">
                <div class="form-group">
                    <label for="appointment_date">Preferred Date</label>
                    <input type="date" id="appointment_date" name="appointment_date" min="<?= date('Y-m-d') ?>" required>
                    <small class="error-msg"></small>
                </div>

                <div class="form-group">
                    <label for="appointment_time">Preferred Time</label>
                    <input type="time" id="appointment_time" name="appointment_time" required>
                    <small class="error-msg"></small>
                </div>
            </div>

            <div class="summary-box" aria-live="polite">
                <div class="summary-row"><span>Base Service Fee:</span><span id="summaryBaseFee">$0.00</span></div>
                <div class="summary-row"><span>Physician Specialist Fee:</span><span id="summaryDocFee">$0.00</span></div>
                <div class="summary-row"><span>Estimated Duration:</span><span id="summaryDuration">0 mins</span></div>
                <div class="summary-row summary-total"><span>Total Estimated Fee:</span><span id="summaryTotal">$0.00</span></div>
            </div>

            <div class="form-group">
                <label for="notes">Symptoms / Visit Notes (Optional)</label>
                <textarea id="notes" name="notes" rows="3" placeholder="Briefly describe the reason for your visit..."></textarea>
            </div>

            <button type="submit" class="btn btn-primary">Confirm Booking Request</button>
        </form>
    </section>

    <section class="card">
        <h2>My Appointments (<?= count($appointments) ?>)</h2>
        <div class="filter-bar">
            <label for="apptSearch" class="sr-only">Search Appointments</label>
            <input type="search" id="apptSearch" placeholder="Search service or doctor...">
            <label for="apptStatusFilter" class="sr-only">Filter by Status</label>
            <select id="apptStatusFilter">
                <option value="">All Statuses</option>
                <option value="pending">Pending</option>
                <option value="approved">Approved</option>
                <option value="completed">Completed</option>
                <option value="cancelled">Cancelled</option>
            </select>
        </div>

        <?php if (empty($appointments)): ?>
            <p class="muted" style="margin-top:1rem;">You have no scheduled appointments yet.</p>
        <?php else: ?>
            <div class="table-responsive">
                <table id="appointmentsTable">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Service &amp; Doctor</th>
                            <th>Date &amp; Time</th>
                            <th>Fee</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($appointments as $appt): ?>
                            <tr data-status="<?= e($appt['status']) ?>">
                                <td>#<?= (int)$appt['id'] ?></td>
                                <td>
                                    <strong><?= e($appt['service_name']) ?></strong><br>
                                    <span class="muted"><?= e($appt['doctor_name']) ?> (<?= e($appt['doctor_specialty']) ?>)</span>
                                </td>
                                <td>
                                    <?= e($appt['appointment_date']) ?><br>
                                    <span class="muted"><?= e(substr($appt['appointment_time'], 0, 5)) ?></span>
                                </td>
                                <td>$<?= number_format((float)$appt['total_fee'], 2) ?></td>
                                <td><span class="badge badge-<?= e($appt['status']) ?>"><?= e($appt['status']) ?></span></td>
                                <td>
                                    <?php if (in_array($appt['status'], ['pending', 'approved'], true)): ?>
                                        <form method="POST" action="index.php?page=cancel_appointment" onsubmit="return confirm('Cancel this appointment?');">
                                            <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
                                            <input type="hidden" name="appointment_id" value="<?= (int)$appt['id'] ?>">
                                            <button type="submit" class="btn btn-danger btn-sm">Cancel</button>
                                        </form>
                                    <?php else: ?>
                                        <span class="muted">&mdash;</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </section>
</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
