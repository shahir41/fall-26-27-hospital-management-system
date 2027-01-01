<?php require __DIR__ . "/../layouts/header.php"; ?>

  <nav class="topnav">
    <button type="button" id="nav-appointmentsSection" onclick="showSection('appointmentsSection')">Appointments</button>
    <button type="button" id="nav-queueSection" onclick="showSection('queueSection')">Patient Queue</button>
    <button type="button" id="nav-billingSection" onclick="showSection('billingSection')">Billing</button>
    <button type="button" id="nav-notificationsSection" onclick="showSection('notificationsSection')">Patient Notifications</button>
  </nav>

  <main class="container" data-initial-section="<?= htmlspecialchars($activeSection) ?>">

    
    <section id="appointmentsSection" class="page-section">
      <h1 class="page-title">Appointments</h1>
      <p class="page-subtitle">View and update patient appointment details.</p>

      <div id="appointmentMessage" class="message <?= htmlspecialchars($flashType) ?><?= ($activeSection === "appointmentsSection" && $flashMessage !== "") ? " show" : "" ?>">
        <?= htmlspecialchars($activeSection === "appointmentsSection" ? $flashMessage : "") ?>
      </div>

      <div class="row">
        <div class="col">
          <div class="card">
            <h3 id="appointmentFormTitle"><?= (int) $appointmentForm["id"] > 0 ? "Update Appointment" : "Add / Edit Appointment" ?></h3>
            <form id="appointmentForm" action="index.php?action=receptionist_save_appointment" method="post" onsubmit="return validateReceptionistAppointmentForm()" novalidate>
              <input type="hidden" name="csrf" value="<?= htmlspecialchars(csrfToken()) ?>">
              <input type="hidden" id="appointmentEditId" name="appointmentEditId" value="<?= (int) $appointmentForm["id"] ?>">
              <fieldset>
                <legend>Appointment Details</legend>
                <table class="form-table">
                  <tr>
                    <td><label for="appointmentPatient">Patient name: *</label></td>
                    <td>
                      <input type="text" id="appointmentPatient" name="appointmentPatient" placeholder="Enter patient name" value="<?= htmlspecialchars($appointmentForm["patient_name"]) ?>">
                      <span class="error" id="appointmentPatientError"><?= htmlspecialchars($appointmentErrors["patient_name"] ?? "") ?></span>
                    </td>
                  </tr>
                  <tr>
                    <td><label for="appointmentDoctor">Doctor: *</label></td>
                    <td>
                      <select id="appointmentDoctor" name="appointmentDoctor">
                        <option value="">Select a doctor</option>
                        <?php foreach ($doctors as $doc): ?>
                          <option value="<?= htmlspecialchars($doc["name"]) ?>" <?= $appointmentForm["doctor_name"] === $doc["name"] ? "selected" : "" ?>>
                            <?= htmlspecialchars($doc["name"]) ?>
                          </option>
                        <?php endforeach; ?>
                      </select>
                      <span class="error" id="appointmentDoctorError"><?= htmlspecialchars($appointmentErrors["doctor_name"] ?? "") ?></span>
                    </td>
                  </tr>
                  <tr>
                    <td><label for="appointmentDate">Date: *</label></td>
                    <td>
                      <input type="date" id="appointmentDate" name="appointmentDate" value="<?= htmlspecialchars($appointmentForm["appointment_date"]) ?>">
                      <span class="error" id="appointmentDateError"><?= htmlspecialchars($appointmentErrors["appointment_date"] ?? "") ?></span>
                    </td>
                  </tr>
                  <tr>
                    <td><label for="appointmentTime">Time: *</label></td>
                    <td>
                      <input type="time" id="appointmentTime" name="appointmentTime" value="<?= htmlspecialchars($appointmentForm["appointment_time"]) ?>">
                      <span class="error" id="appointmentTimeError"><?= htmlspecialchars($appointmentErrors["appointment_time"] ?? "") ?></span>
                    </td>
                  </tr>
                </table>
              </fieldset>
              <input type="submit" id="appointmentSaveButton" class="btn" value="<?= (int) $appointmentForm["id"] > 0 ? "Update Appointment" : "Save Appointment" ?>">
              <button type="button" class="btn btn-secondary" onclick="resetAppointmentForm()">Cancel</button>
            </form>
          </div>
        </div>

        <div class="col-wide">
          <div class="card">
            <h3>Appointment Records</h3>
            <div class="search-bar">
              <input type="text" id="appointmentSearch" placeholder="Search by patient or doctor...">
              <select id="appointmentStatusFilter">
                <option value="All">Any status</option>
                <option value="Waiting">Waiting</option>
                <option value="Completed">Completed</option>
                <option value="Cancelled">Cancelled</option>
              </select>
            </div>
            <p class="result-count" id="appointmentCount">Showing <?= plural(count($appointments), "appointment") ?></p>
            <div class="table-wrapper">
              <table class="data-table">
                <thead>
                  <tr>
                    <th>Appointment ID</th>
                    <th>Patient</th>
                    <th>Doctor</th>
                    <th>Date</th>
                    <th>Time</th>
                    <th>Notify ID</th>
                    <th>Status</th>
                    <th>Actions</th>
                  </tr>
                </thead>
                <tbody id="appointmentTableBody">
                  <?php if (count($appointments) === 0): ?>
                    <tr><td colspan="8" class="empty-row">No appointment records found.</td></tr>
                  <?php else: ?>
                    <?php foreach ($appointments as $a): ?>
                      <?php
                      $recStatus = ($a["status"] === "Completed" || $a["status"] === "Cancelled") ? $a["status"] : "Waiting";
                      $badgeColor = $recStatus === "Completed" ? "green" : ($recStatus === "Cancelled" ? "red" : "orange");
                      ?>
                      <tr data-id="<?= (int) $a["id"] ?>">
                        <td><?= htmlspecialchars($a["appointment_code"]) ?></td>
                        <td><?= htmlspecialchars($a["patient_name"]) ?></td>
                        <td><?= htmlspecialchars($a["doctor_name"]) ?></td>
                        <td><?= htmlspecialchars($a["appointment_date"]) ?></td>
                        <td><?= htmlspecialchars($a["appointment_time"]) ?></td>
                        <td><?= htmlspecialchars($a["notify_code"]) ?></td>
                        <td><span class="badge <?= $badgeColor ?>"><?= htmlspecialchars($recStatus) ?></span></td>
                        <td>
                          <button type="button" class="btn btn-small edit-appointment"
                            data-id="<?= (int) $a["id"] ?>"
                            data-code="<?= htmlspecialchars($a["appointment_code"]) ?>"
                            data-patient="<?= htmlspecialchars($a["patient_name"]) ?>"
                            data-doctor="<?= htmlspecialchars($a["doctor_name"]) ?>"
                            data-date="<?= htmlspecialchars($a["appointment_date"]) ?>"
                            data-time="<?= htmlspecialchars($a["appointment_time"]) ?>">Edit</button>
                          <button type="button" class="btn btn-small btn-danger delete-appointment"
                            data-id="<?= (int) $a["id"] ?>"
                            data-label="<?= htmlspecialchars($a["appointment_code"] . " (" . $a["patient_name"] . ")") ?>">Delete</button>
                        </td>
                      </tr>
                    <?php endforeach; ?>
                  <?php endif; ?>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>
    </section>

    <section id="queueSection" class="page-section">
      <h2 class="page-title">Patient Queue</h2>
      <p class="page-subtitle">Manage patient check-ins, admission queue, and consultation status.</p>

      <div id="queueMessage" class="message <?= htmlspecialchars($flashType) ?><?= ($activeSection === "queueSection" && $flashMessage !== "") ? " show" : "" ?>">
        <?= htmlspecialchars($activeSection === "queueSection" ? $flashMessage : "") ?>
      </div>

      <div class="row">
        <div class="col">
          <div class="card">
            <h3 id="queueFormTitle">Edit Queue Status</h3>
            <form id="queueForm" action="index.php?action=receptionist_save_queue" method="post" onsubmit="return validateQueueForm()" novalidate>
              <input type="hidden" name="csrf" value="<?= htmlspecialchars(csrfToken()) ?>">
              <input type="hidden" id="queueEditId" name="queueEditId" value="<?= (int) $queueForm["id"] ?>">
              <fieldset>
                <legend>Queue Details</legend>
                <table class="form-table">
                  <tr>
                    <td><label for="queuePatient">Patient name:</label></td>
                    <td>
                      <input type="text" id="queuePatient" name="queuePatient" placeholder="Select entry via Edit" value="<?= htmlspecialchars($queueForm["patient_name"]) ?>" readonly>
                      <span class="error" id="queuePatientError"><?= htmlspecialchars($queueErrors["patient_name"] ?? "") ?></span>
                    </td>
                  </tr>
                  <tr>
                    <td><label for="queuePatientId">Patient ID:</label></td>
                    <td><input type="text" id="queuePatientId" name="queuePatientId" value="<?= htmlspecialchars($queueForm["patient_code"]) ?>" readonly></td>
                  </tr>
                  <tr>
                    <td><label for="queuePhone">Phone:</label></td>
                    <td><input type="tel" id="queuePhone" name="queuePhone" value="<?= htmlspecialchars($queueForm["phone"]) ?>" readonly></td>
                  </tr>
                  <tr>
                    <td><label for="queueDoctor">Assigned doctor:</label></td>
                    <td>
                      <select id="queueDoctor" name="queueDoctor" disabled>
                        <option value="">Select a doctor</option>
                        <?php foreach ($doctors as $doc): ?>
                          <option value="<?= htmlspecialchars($doc["name"]) ?>"><?= htmlspecialchars($doc["name"]) ?></option>
                        <?php endforeach; ?>
                      </select>
                    </td>
                  </tr>
                  <tr>
                    <td><label for="queueType">Visit type:</label></td>
                    <td>
                      <select id="queueType" name="queueType" disabled>
                        <option value="Appointment">Appointment</option>
                        <option value="Walk-in">Walk-in</option>
                        <option value="Admission">Admission</option>
                        <option value="Emergency">Emergency</option>
                      </select>
                    </td>
                  </tr>
                  <tr>
                    <td><label for="queueDate">Date:</label></td>
                    <td><input type="date" id="queueDate" name="queueDate" value="<?= htmlspecialchars($queueForm["queue_date"]) ?>" readonly></td>
                  </tr>
                  <tr>
                    <td><label for="queueTime">Arrival time:</label></td>
                    <td><input type="time" id="queueTime" name="queueTime" value="<?= htmlspecialchars($queueForm["queue_time"]) ?>" readonly></td>
                  </tr>
                  <tr>
                    <td><label for="queueStatus">Queue status: *</label></td>
                    <td>
                      <select id="queueStatus" name="queueStatus">
                        <?php foreach (QUEUE_STATUSES as $qs): ?>
                          <option value="<?= htmlspecialchars($qs) ?>" <?= $queueForm["status"] === $qs ? "selected" : "" ?>><?= htmlspecialchars($qs) ?></option>
                        <?php endforeach; ?>
                      </select>
                      <span class="error" id="queueStatusError"><?= htmlspecialchars($queueErrors["status"] ?? "") ?></span>
                    </td>
                  </tr>
                </table>
              </fieldset>
              <input type="submit" id="queueSaveButton" class="btn" value="Update Queue Status">
              <button type="button" class="btn btn-secondary" onclick="resetQueueForm()">Cancel</button>
            </form>
          </div>
        </div>

        <div class="col-wide">
          <div class="card">
            <h3>Today's Patient Queue</h3>
            <div class="search-bar">
              <input type="text" id="queueSearch" placeholder="Search by patient, patient id or doctor...">
              <select id="queueStatusFilter">
                <option value="All">Any status</option>
                <?php foreach (QUEUE_STATUSES as $qs): ?>
                  <option value="<?= htmlspecialchars($qs) ?>"><?= htmlspecialchars($qs) ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <p class="result-count" id="queueCount">Showing <?= plural(count($queue), "queue entry") ?></p>
            <div class="table-wrapper">
              <table class="data-table">
                <thead>
                  <tr>
                    <th>Queue ID</th>
                    <th>Patient</th>
                    <th>Patient ID</th>
                    <th>Doctor</th>
                    <th>Visit Type</th>
                    <th>Arrival</th>
                    <th>Status</th>
                    <th>Actions</th>
                  </tr>
                </thead>
                <tbody id="queueTableBody">
                  <?php if (count($queue) === 0): ?>
                    <tr><td colspan="8" class="empty-row">Queue is empty.</td></tr>
                  <?php else: ?>
                    <?php foreach ($queue as $q): ?>
                      <?php
                      $qColor = $q["status"] === "Completed" ? "green" : ($q["status"] === "In Consultation" ? "blue" : ($q["status"] === "Waiting" ? "orange" : "red"));
                      ?>
                      <tr data-id="<?= (int) $q["id"] ?>">
                        <td><?= htmlspecialchars($q["queue_code"]) ?></td>
                        <td><?= htmlspecialchars($q["patient_name"]) ?></td>
                        <td><?= htmlspecialchars($q["patient_code"]) ?></td>
                        <td><?= htmlspecialchars($q["doctor_name"]) ?></td>
                        <td><?= htmlspecialchars($q["visit_type"]) ?></td>
                        <td><?= htmlspecialchars($q["queue_date"] . " " . $q["queue_time"]) ?></td>
                        <td><span class="badge <?= $qColor ?>"><?= htmlspecialchars($q["status"]) ?></span></td>
                        <td>
                          <button type="button" class="btn btn-small edit-queue"
                            data-id="<?= (int) $q["id"] ?>"
                            data-code="<?= htmlspecialchars($q["queue_code"]) ?>"
                            data-patient="<?= htmlspecialchars($q["patient_name"]) ?>"
                            data-patient-code="<?= htmlspecialchars($q["patient_code"]) ?>"
                            data-phone="<?= htmlspecialchars($q["phone"]) ?>"
                            data-doctor="<?= htmlspecialchars($q["doctor_name"]) ?>"
                            data-type="<?= htmlspecialchars($q["visit_type"]) ?>"
                            data-date="<?= htmlspecialchars($q["queue_date"]) ?>"
                            data-time="<?= htmlspecialchars($q["queue_time"]) ?>"
                            data-status="<?= htmlspecialchars($q["status"]) ?>">Edit</button>
                        </td>
                      </tr>
                    <?php endforeach; ?>
                  <?php endif; ?>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>
    </section>

    <section id="billingSection" class="page-section">
      <h2 class="page-title">Patient Billing</h2>
      <p class="page-subtitle">Prepare patient bills, print invoices, record payments, and track outstanding balances.</p>

      <div id="billingMessage" class="message <?= htmlspecialchars($flashType) ?><?= ($activeSection === "billingSection" && $flashMessage !== "") ? " show" : "" ?>">
        <?= htmlspecialchars($activeSection === "billingSection" ? $flashMessage : "") ?>
      </div>

      <div class="row">
        <div class="col">
          <div class="card">
            <h3 id="billingFormTitle"><?= (int) $billingForm["id"] > 0 ? "Edit Patient Bill" : "Create Patient Bill" ?></h3>
            <form id="billingForm" action="index.php?action=receptionist_save_bill" method="post" onsubmit="return validateBillingForm()" novalidate>
              <input type="hidden" name="csrf" value="<?= htmlspecialchars(csrfToken()) ?>">
              <input type="hidden" id="billEditId" name="billEditId" value="<?= (int) $billingForm["id"] ?>">
              <fieldset>
                <legend>Billing Details</legend>
                <table class="form-table">
                  <tr>
                    <td><label for="billingPatient">Patient name: *</label></td>
                    <td>
                      <input type="text" id="billingPatient" name="billingPatient" placeholder="Enter patient name" value="<?= htmlspecialchars($billingForm["patient_name"]) ?>">
                      <span class="error" id="billingPatientError"><?= htmlspecialchars($billingErrors["patient_name"] ?? "") ?></span>
                    </td>
                  </tr>
                  <tr>
                    <td><label for="billingPatientId">Patient ID: *</label></td>
                    <td>
                      <input type="text" id="billingPatientId" name="billingPatientId" placeholder="e.g. PAT-001" value="<?= htmlspecialchars($billingForm["patient_code"]) ?>">
                      <span class="error" id="billingPatientIdError"><?= htmlspecialchars($billingErrors["patient_code"] ?? "") ?></span>
                    </td>
                  </tr>
                  <tr>
                    <td><label for="billingType">Bill type:</label></td>
                    <td>
                      <select id="billingType" name="billingType">
                        <?php foreach (BILL_TYPES as $bt): ?>
                          <option value="<?= htmlspecialchars($bt) ?>" <?= $billingForm["bill_type"] === $bt ? "selected" : "" ?>><?= htmlspecialchars($bt) ?></option>
                        <?php endforeach; ?>
                      </select>
                    </td>
                  </tr>
                  <tr>
                    <td><label for="billingDescription">Description: *</label></td>
                    <td>
                      <input type="text" id="billingDescription" name="billingDescription" placeholder="Service or treatment details" value="<?= htmlspecialchars($billingForm["description"]) ?>">
                      <span class="error" id="billingDescriptionError"><?= htmlspecialchars($billingErrors["description"] ?? "") ?></span>
                    </td>
                  </tr>
                  <tr>
                    <td><label for="billingAmount">Total amount (Tk): *</label></td>
                    <td>
                      <input type="number" id="billingAmount" name="billingAmount" min="0" step="0.01" placeholder="0.00" value="<?= htmlspecialchars((string) $billingForm["total_amount"]) ?>">
                      <span class="error" id="billingAmountError"><?= htmlspecialchars($billingErrors["total_amount"] ?? "") ?></span>
                    </td>
                  </tr>
                  <tr>
                    <td><label for="billingPaid">Amount paid (Tk):</label></td>
                    <td>
                      <input type="number" id="billingPaid" name="billingPaid" min="0" step="0.01" value="<?= htmlspecialchars((string) $billingForm["paid_amount"]) ?>">
                      <span class="error" id="billingPaidError"><?= htmlspecialchars($billingErrors["paid_amount"] ?? "") ?></span>
                    </td>
                  </tr>
                  <tr>
                    <td><label for="billingDate">Bill date: *</label></td>
                    <td>
                      <input type="date" id="billingDate" name="billingDate" value="<?= htmlspecialchars($billingForm["bill_date"]) ?>">
                      <span class="error" id="billingDateError"><?= htmlspecialchars($billingErrors["bill_date"] ?? "") ?></span>
                    </td>
                  </tr>
                  <tr>
                    <td><label for="billingStatus">Payment status:</label></td>
                    <td>
                      <select id="billingStatus" name="billingStatus">
                        <option value="Unpaid" <?= $billingForm["status"] === "Unpaid" ? "selected" : "" ?>>Unpaid</option>
                        <option value="Partial" <?= $billingForm["status"] === "Partial" ? "selected" : "" ?>>Partially Paid</option>
                        <option value="Paid" <?= $billingForm["status"] === "Paid" ? "selected" : "" ?>>Paid</option>
                      </select>
                    </td>
                  </tr>
                </table>
              </fieldset>
              <input type="submit" id="billingSaveButton" class="btn" value="<?= (int) $billingForm["id"] > 0 ? "Update Bill" : "Save Bill" ?>">
              <button type="button" class="btn btn-secondary" onclick="resetBillingForm()">Cancel</button>
            </form>
          </div>
        </div>

        <div class="col-wide">
          <div class="card">
            <h3>Billing Records</h3>
            <div class="search-bar">
              <input type="text" id="billingSearch" placeholder="Search by bill id, patient or description...">
              <select id="billingStatusFilter">
                <option value="All">Any payment status</option>
                <option value="Unpaid">Unpaid</option>
                <option value="Partial">Partially Paid</option>
                <option value="Paid">Paid</option>
              </select>
            </div>
            <p class="result-count" id="billingCount">Showing <?= plural(count($bills), "billing record") ?></p>
            <div class="table-wrapper">
              <table class="data-table">
                <thead>
                  <tr>
                    <th>Bill ID</th>
                    <th>Patient</th>
                    <th>Patient ID</th>
                    <th>Bill Type</th>
                    <th>Total (Tk)</th>
                    <th>Paid (Tk)</th>
                    <th>Due (Tk)</th>
                    <th>Status</th>
                    <th>Actions</th>
                  </tr>
                </thead>
                <tbody id="billingTableBody">
                  <?php if (count($bills) === 0): ?>
                    <tr><td colspan="9" class="empty-row">No billing records found.</td></tr>
                  <?php else: ?>
                    <?php foreach ($bills as $b): ?>
                      <?php $bColor = $b["status"] === "Paid" ? "green" : ($b["status"] === "Partial" ? "orange" : "red"); ?>
                      <tr data-id="<?= (int) $b["id"] ?>">
                        <td><?= htmlspecialchars($b["bill_code"]) ?></td>
                        <td><?= htmlspecialchars($b["patient_name"]) ?></td>
                        <td><?= htmlspecialchars($b["patient_code"]) ?></td>
                        <td>
                          <?= htmlspecialchars($b["bill_type"]) ?><br>
                          <span class="hint"><?= htmlspecialchars($b["description"]) ?></span>
                        </td>
                        <td><?= number_format((float) $b["total_amount"], 2) ?></td>
                        <td><?= number_format((float) $b["paid_amount"], 2) ?></td>
                        <td><?= number_format((float) $b["due_amount"], 2) ?></td>
                        <td><span class="badge <?= $bColor ?>"><?= htmlspecialchars($b["status"]) ?></span></td>
                        <td>
                          <button type="button" class="btn btn-small btn-success print-bill"
                            data-code="<?= htmlspecialchars($b["bill_code"]) ?>"
                            data-patient="<?= htmlspecialchars($b["patient_name"]) ?>"
                            data-patient-code="<?= htmlspecialchars($b["patient_code"]) ?>"
                            data-type="<?= htmlspecialchars($b["bill_type"]) ?>"
                            data-description="<?= htmlspecialchars($b["description"]) ?>"
                            data-total="<?= number_format((float) $b["total_amount"], 2, ".", "") ?>"
                            data-paid="<?= number_format((float) $b["paid_amount"], 2, ".", "") ?>"
                            data-due="<?= number_format((float) $b["due_amount"], 2, ".", "") ?>"
                            data-date="<?= htmlspecialchars($b["bill_date"]) ?>"
                            data-status="<?= htmlspecialchars($b["status"]) ?>">Print Bill</button>
                          <button type="button" class="btn btn-small edit-bill"
                            data-id="<?= (int) $b["id"] ?>"
                            data-code="<?= htmlspecialchars($b["bill_code"]) ?>"
                            data-patient="<?= htmlspecialchars($b["patient_name"]) ?>"
                            data-patient-code="<?= htmlspecialchars($b["patient_code"]) ?>"
                            data-type="<?= htmlspecialchars($b["bill_type"]) ?>"
                            data-description="<?= htmlspecialchars($b["description"]) ?>"
                            data-total="<?= htmlspecialchars((string) $b["total_amount"]) ?>"
                            data-paid="<?= htmlspecialchars((string) $b["paid_amount"]) ?>"
                            data-date="<?= htmlspecialchars($b["bill_date"]) ?>"
                            data-status="<?= htmlspecialchars($b["status"]) ?>">Edit</button>
                          <button type="button" class="btn btn-small btn-danger delete-bill"
                            data-id="<?= (int) $b["id"] ?>"
                            data-label="<?= htmlspecialchars($b["bill_code"] . " (" . $b["patient_name"] . ")") ?>">Delete</button>
                        </td>
                      </tr>
                    <?php endforeach; ?>
                  <?php endif; ?>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>
    </section>

    
    <section id="notificationsSection" class="page-section">
      <h2 class="page-title">Patient Notifications</h2>
      <p class="page-subtitle">Send patients updates about appointment changes, queue status, billing, and admission.</p>

      <div id="notificationMessage" class="message <?= htmlspecialchars($flashType) ?><?= ($activeSection === "notificationsSection" && $flashMessage !== "") ? " show" : "" ?>">
        <?= htmlspecialchars($activeSection === "notificationsSection" ? $flashMessage : "") ?>
      </div>

      <div class="row">
        <div class="col">
          <div class="card">
            <h3 id="notificationFormTitle"><?= (int) $notificationForm["id"] > 0 ? "Edit Notification" : "Create Notification" ?></h3>
            <form id="notificationForm" action="index.php?action=receptionist_save_notification" method="post" onsubmit="return validateNotificationForm()" novalidate>
              <input type="hidden" name="csrf" value="<?= htmlspecialchars(csrfToken()) ?>">
              <input type="hidden" id="notificationEditId" name="notificationEditId" value="<?= (int) $notificationForm["id"] ?>">
              <fieldset>
                <legend>Notification Details</legend>
                <table class="form-table">
                  <tr>
                    <td><label for="notificationPatient">Patient name: *</label></td>
                    <td>
                      <input type="text" id="notificationPatient" name="notificationPatient" placeholder="Enter patient name" value="<?= htmlspecialchars($notificationForm["patient_name"]) ?>">
                      <span class="error" id="notificationPatientError"><?= htmlspecialchars($notificationErrors["patient_name"] ?? "") ?></span>
                    </td>
                  </tr>
                  <tr>
                    <td><label for="notificationPatientId">Patient ID: *</label></td>
                    <td>
                      <input type="text" id="notificationPatientId" name="notificationPatientId" placeholder="e.g. PAT-001" value="<?= htmlspecialchars($notificationForm["patient_code"]) ?>">
                      <span class="error" id="notificationPatientIdError"><?= htmlspecialchars($notificationErrors["patient_code"] ?? "") ?></span>
                    </td>
                  </tr>
                  <tr>
                    <td><label for="notificationType">Notification type:</label></td>
                    <td>
                      <select id="notificationType" name="notificationType">
                        <?php foreach (["Appointment" => "Appointment Update", "Reschedule" => "Rescheduled Appointment", "Queue" => "Queue Update", "Billing" => "Billing Reminder", "Admission" => "Admission Update", "General" => "General Notice"] as $k => $v): ?>
                          <option value="<?= htmlspecialchars($k) ?>" <?= $notificationForm["notification_type"] === $k ? "selected" : "" ?>><?= htmlspecialchars($v) ?></option>
                        <?php endforeach; ?>
                      </select>
                    </td>
                  </tr>
                  <tr>
                    <td><label for="notificationChannel">Send through:</label></td>
                    <td>
                      <select id="notificationChannel" name="notificationChannel">
                        <?php foreach (["SMS" => "SMS", "Email" => "Email", "In-app" => "In-app notification"] as $k => $v): ?>
                          <option value="<?= htmlspecialchars($k) ?>" <?= $notificationForm["channel"] === $k ? "selected" : "" ?>><?= htmlspecialchars($v) ?></option>
                        <?php endforeach; ?>
                      </select>
                    </td>
                  </tr>
                  <tr>
                    <td><label for="notificationSubject">Subject: *</label></td>
                    <td>
                      <input type="text" id="notificationSubject" name="notificationSubject" placeholder="Notification subject" value="<?= htmlspecialchars($notificationForm["subject"]) ?>">
                      <span class="error" id="notificationSubjectError"><?= htmlspecialchars($notificationErrors["subject"] ?? "") ?></span>
                    </td>
                  </tr>
                  <tr>
                    <td><label for="notificationText">Message: *</label></td>
                    <td>
                      <textarea id="notificationText" name="notificationText" rows="4" placeholder="Write the message for the patient"><?= htmlspecialchars($notificationForm["message"]) ?></textarea>
                      <span class="error" id="notificationTextError"><?= htmlspecialchars($notificationErrors["message"] ?? "") ?></span>
                    </td>
                  </tr>
                  <tr>
                    <td><label for="notificationStatus">Status:</label></td>
                    <td>
                      <select id="notificationStatus" name="notificationStatus">
                        <option value="Draft" <?= $notificationForm["status"] === "Draft" ? "selected" : "" ?>>Draft</option>
                        <option value="Ready" <?= $notificationForm["status"] === "Ready" ? "selected" : "" ?>>Ready to Send</option>
                        <option value="Sent" <?= $notificationForm["status"] === "Sent" ? "selected" : "" ?>>Sent</option>
                      </select>
                    </td>
                  </tr>
                </table>
              </fieldset>
              <input type="submit" id="notificationSaveButton" class="btn" value="<?= (int) $notificationForm["id"] > 0 ? "Update Notification" : "Save Notification" ?>">
              <button type="button" class="btn btn-secondary" onclick="resetNotificationForm()">Cancel</button>
            </form>
          </div>
        </div>

        <div class="col-wide">
          <div class="card">
            <h3>Notification Records</h3>
            <div class="search-bar">
              <input type="text" id="notificationSearch" placeholder="Search by patient, notification id or subject...">
              <select id="notificationStatusFilter">
                <option value="All">Any status</option>
                <option value="Draft">Draft</option>
                <option value="Ready">Ready to Send</option>
                <option value="Sent">Sent</option>
              </select>
            </div>
            <p class="result-count" id="notificationCount">Showing <?= plural(count($notifications), "notification") ?></p>
            <div class="table-wrapper">
              <table class="data-table">
                <thead>
                  <tr>
                    <th>Notification ID</th>
                    <th>Patient</th>
                    <th>Type</th>
                    <th>Channel</th>
                    <th>Subject</th>
                    <th>Date</th>
                    <th>Status</th>
                    <th>Actions</th>
                  </tr>
                </thead>
                <tbody id="notificationTableBody">
                  <?php if (count($notifications) === 0): ?>
                    <tr><td colspan="8" class="empty-row">No notifications found.</td></tr>
                  <?php else: ?>
                    <?php foreach ($notifications as $n): ?>
                      <?php $nColor = $n["status"] === "Sent" ? "green" : ($n["status"] === "Ready" ? "blue" : "orange"); ?>
                      <tr data-id="<?= (int) $n["id"] ?>">
                        <td><?= htmlspecialchars($n["notification_code"]) ?></td>
                        <td>
                          <?= htmlspecialchars($n["patient_name"]) ?><br>
                          <span class="hint"><?= htmlspecialchars($n["patient_code"]) ?></span>
                        </td>
                        <td><?= htmlspecialchars($n["notification_type"]) ?></td>
                        <td><?= htmlspecialchars($n["channel"]) ?></td>
                        <td>
                          <strong><?= htmlspecialchars($n["subject"]) ?></strong><br>
                          <span class="hint"><?= htmlspecialchars($n["message"]) ?></span>
                        </td>
                        <td><?= htmlspecialchars($n["notification_date"]) ?></td>
                        <td><span class="badge <?= $nColor ?>"><?= htmlspecialchars($n["status"]) ?></span></td>
                        <td>
                          <?php if ($n["status"] !== "Sent"): ?>
                            <button type="button" class="btn btn-small btn-success send-notification" data-id="<?= (int) $n["id"] ?>">Send</button>
                          <?php endif; ?>
                          <button type="button" class="btn btn-small edit-notification"
                            data-id="<?= (int) $n["id"] ?>"
                            data-code="<?= htmlspecialchars($n["notification_code"]) ?>"
                            data-patient="<?= htmlspecialchars($n["patient_name"]) ?>"
                            data-patient-code="<?= htmlspecialchars($n["patient_code"]) ?>"
                            data-type="<?= htmlspecialchars($n["notification_type"]) ?>"
                            data-channel="<?= htmlspecialchars($n["channel"]) ?>"
                            data-subject="<?= htmlspecialchars($n["subject"]) ?>"
                            data-message="<?= htmlspecialchars($n["message"]) ?>"
                            data-status="<?= htmlspecialchars($n["status"]) ?>">Edit</button>
                          <button type="button" class="btn btn-small btn-danger delete-notification"
                            data-id="<?= (int) $n["id"] ?>"
                            data-label="<?= htmlspecialchars($n["notification_code"] . " (" . $n["patient_name"] . ")") ?>">Delete</button>
                        </td>
                      </tr>
                    <?php endforeach; ?>
                  <?php endif; ?>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>
    </section>

  </main>

<?php require __DIR__ . "/../layouts/footer.php"; ?>
