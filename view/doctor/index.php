<?php require __DIR__ . "/../layouts/header.php"; ?>

  <nav class="topnav">
    <button type="button" id="nav-prescriptionsSection" onclick="showSection('prescriptionsSection')">Prescriptions</button>
    <button type="button" id="nav-scheduleSection" onclick="showSection('scheduleSection')">Schedule &amp; Reschedule</button>
    <button type="button" id="nav-historySection" onclick="showSection('historySection')">Patient Medical History</button>
    <button type="button" id="nav-messagesSection" onclick="showSection('messagesSection')">Admin Messages</button>
  </nav>

  <main class="container" data-initial-section="<?= htmlspecialchars($activeSection) ?>">

    <section id="prescriptionsSection" class="page-section">
      <h1 class="page-title">Patient Prescriptions</h1>
      <p class="page-subtitle">Create and manage prescriptions for registered patients.</p>

      <div id="prescriptionMessage" class="message <?= htmlspecialchars($flashType) ?><?= ($activeSection === "prescriptionsSection" && $flashMessage !== "") ? " show" : "" ?>">
        <?= htmlspecialchars($activeSection === "prescriptionsSection" ? $flashMessage : "") ?>
      </div>

      <div class="row">
        <div class="col">
          <div class="card">
            <h3 id="prescriptionFormTitle"><?= (int) $prescriptionForm["id"] > 0 ? "Edit Prescription" : "Create Prescription" ?></h3>
            <form id="prescriptionForm" action="index.php?action=doctor_save_prescription" method="post" onsubmit="return validatePrescriptionForm()" novalidate>
              <input type="hidden" name="csrf" value="<?= htmlspecialchars(csrfToken()) ?>">
              <input type="hidden" id="prescriptionEditId" name="prescriptionEditId" value="<?= (int) $prescriptionForm["id"] ?>">
              <fieldset>
                <legend>Prescription Details</legend>
                <table class="form-table">
                  <tr>
                    <td><label for="prescriptionPatient">Patient: *</label></td>
                    <td>
                      <select id="prescriptionPatient" name="prescriptionPatient">
                        <option value=""><?= count($patients) === 0 ? "No patients assigned yet" : "Select a patient" ?></option>
                        <?php foreach ($patients as $pat): ?>
                          <option value="<?= htmlspecialchars($pat["name"]) ?>" <?= $prescriptionForm["patient_name"] === $pat["name"] ? "selected" : "" ?>>
                            <?= htmlspecialchars($pat["name"] . " - " . $pat["user_code"]) ?>
                          </option>
                        <?php endforeach; ?>
                      </select>
                      <span class="error" id="prescriptionPatientError"><?= htmlspecialchars($prescriptionErrors["patient_name"] ?? "") ?></span>
                    </td>
                  </tr>
                  <tr>
                    <td><label for="prescriptionDiagnosis">Diagnosis: *</label></td>
                    <td>
                      <input type="text" id="prescriptionDiagnosis" name="prescriptionDiagnosis" placeholder="Enter diagnosis" value="<?= htmlspecialchars($prescriptionForm["diagnosis"]) ?>">
                      <span class="error" id="prescriptionDiagnosisError"><?= htmlspecialchars($prescriptionErrors["diagnosis"] ?? "") ?></span>
                    </td>
                  </tr>
                  <tr>
                    <td><label for="prescriptionMedicine">Medicine: *</label></td>
                    <td>
                      <input type="text" id="prescriptionMedicine" name="prescriptionMedicine" placeholder="Medicine name" value="<?= htmlspecialchars($prescriptionForm["medicine"]) ?>">
                      <span class="error" id="prescriptionMedicineError"><?= htmlspecialchars($prescriptionErrors["medicine"] ?? "") ?></span>
                    </td>
                  </tr>
                  <tr>
                    <td><label for="prescriptionDosage">Dosage: *</label></td>
                    <td>
                      <input type="text" id="prescriptionDosage" name="prescriptionDosage" placeholder="e.g. 500 mg" value="<?= htmlspecialchars($prescriptionForm["dosage"]) ?>">
                      <span class="error" id="prescriptionDosageError"><?= htmlspecialchars($prescriptionErrors["dosage"] ?? "") ?></span>
                    </td>
                  </tr>
                  <tr>
                    <td><label for="prescriptionFrequency">Frequency: *</label></td>
                    <td>
                      <input type="text" id="prescriptionFrequency" name="prescriptionFrequency" placeholder="e.g. Twice daily" value="<?= htmlspecialchars($prescriptionForm["frequency"]) ?>">
                      <span class="error" id="prescriptionFrequencyError"><?= htmlspecialchars($prescriptionErrors["frequency"] ?? "") ?></span>
                    </td>
                  </tr>
                  <tr>
                    <td><label for="prescriptionDuration">Duration: *</label></td>
                    <td>
                      <input type="text" id="prescriptionDuration" name="prescriptionDuration" placeholder="e.g. 5 days" value="<?= htmlspecialchars($prescriptionForm["duration"]) ?>">
                      <span class="error" id="prescriptionDurationError"><?= htmlspecialchars($prescriptionErrors["duration"] ?? "") ?></span>
                    </td>
                  </tr>
                  <tr>
                    <td><label for="prescriptionInstructions">Instructions:</label></td>
                    <td>
                      <textarea id="prescriptionInstructions" name="prescriptionInstructions" rows="3" placeholder="Additional instructions"><?= htmlspecialchars($prescriptionForm["instructions"]) ?></textarea>
                    </td>
                  </tr>
                </table>
              </fieldset>
              <input type="submit" id="prescriptionSaveButton" class="btn" value="<?= (int) $prescriptionForm["id"] > 0 ? "Update Prescription" : "Save Prescription" ?>">
              <button type="button" class="btn btn-secondary" onclick="resetPrescriptionForm()">Cancel</button>
            </form>
          </div>
        </div>

        <div class="col-wide">
          <div class="card">
            <h3>Prescription Records</h3>
            <div class="search-bar">
              <input type="text" id="prescriptionSearch" placeholder="Search by patient, diagnosis, medicine or ID...">
              <select id="prescriptionPatientFilter">
                <option value="All">All patients</option>
                <?php foreach ($patients as $pat): ?>
                  <option value="<?= htmlspecialchars($pat["name"]) ?>"><?= htmlspecialchars($pat["name"]) ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <p class="result-count" id="prescriptionCount">Showing <?= plural(count($prescriptions), "prescription") ?></p>
            <div class="table-wrapper">
              <table class="data-table">
                <thead>
                  <tr>
                    <th>ID</th>
                    <th>Patient</th>
                    <th>Diagnosis</th>
                    <th>Medicine</th>
                    <th>Dosage</th>
                    <th>Frequency</th>
                    <th>Duration</th>
                    <th>Actions</th>
                  </tr>
                </thead>
                <tbody id="prescriptionTableBody">
                  <?php if (count($prescriptions) === 0): ?>
                    <tr><td colspan="8" class="empty-row">No prescriptions found.</td></tr>
                  <?php else: ?>
                    <?php foreach ($prescriptions as $p): ?>
                      <tr data-id="<?= (int) $p["id"] ?>">
                        <td><?= htmlspecialchars($p["prescription_code"]) ?></td>
                        <td><?= htmlspecialchars($p["patient_name"]) ?></td>
                        <td><?= htmlspecialchars($p["diagnosis"]) ?></td>
                        <td><?= htmlspecialchars($p["medicine"]) ?></td>
                        <td><?= htmlspecialchars($p["dosage"]) ?></td>
                        <td><?= htmlspecialchars($p["frequency"]) ?></td>
                        <td><?= htmlspecialchars($p["duration"]) ?></td>
                        <td>
                          <button type="button" class="btn btn-small edit-prescription"
                            data-id="<?= (int) $p["id"] ?>"
                            data-code="<?= htmlspecialchars($p["prescription_code"]) ?>"
                            data-patient="<?= htmlspecialchars($p["patient_name"]) ?>"
                            data-diagnosis="<?= htmlspecialchars($p["diagnosis"]) ?>"
                            data-medicine="<?= htmlspecialchars($p["medicine"]) ?>"
                            data-dosage="<?= htmlspecialchars($p["dosage"]) ?>"
                            data-frequency="<?= htmlspecialchars($p["frequency"]) ?>"
                            data-duration="<?= htmlspecialchars($p["duration"]) ?>"
                            data-instructions="<?= htmlspecialchars($p["instructions"] ?? "") ?>">Edit</button>
                          <button type="button" class="btn btn-small btn-danger delete-prescription"
                            data-id="<?= (int) $p["id"] ?>"
                            data-label="<?= htmlspecialchars($p["prescription_code"] . " (" . $p["patient_name"] . ")") ?>">Delete</button>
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

    <section id="scheduleSection" class="page-section">
      <h2 class="page-title">Schedule &amp; Reschedule Appointments</h2>
      <p class="page-subtitle">Manage your appointment schedule. Rescheduling generates a Notify ID for the Receptionist atomically.</p>

      <div id="scheduleMessage" class="message <?= htmlspecialchars($flashType) ?><?= ($activeSection === "scheduleSection" && $flashMessage !== "") ? " show" : "" ?>">
        <?= htmlspecialchars($activeSection === "scheduleSection" ? $flashMessage : "") ?>
      </div>

      <div class="row">
        <div class="col">
          <div class="card">
            <h3 id="scheduleFormTitle"><?= (int) $scheduleForm["id"] > 0 ? "Update / Reschedule Appointment" : "Manage / Reschedule Appointment" ?></h3>
            <form id="scheduleForm" action="index.php?action=doctor_save_schedule" method="post" onsubmit="return validateScheduleForm()" novalidate>
              <input type="hidden" name="csrf" value="<?= htmlspecialchars(csrfToken()) ?>">
              <input type="hidden" id="scheduleEditId" name="scheduleEditId" value="<?= (int) $scheduleForm["id"] ?>">
              <fieldset>
                <legend>Appointment &amp; Reschedule Details</legend>
                <table class="form-table">
                  <tr>
                    <td><label for="schedulePatient">Patient: *</label></td>
                    <td>
                      <select id="schedulePatient" name="schedulePatient">
                        <option value=""><?= count($patients) === 0 ? "No patients assigned yet" : "Select a patient" ?></option>
                        <?php foreach ($patients as $pat): ?>
                          <option value="<?= htmlspecialchars($pat["name"]) ?>" <?= $scheduleForm["patient_name"] === $pat["name"] ? "selected" : "" ?>>
                            <?= htmlspecialchars($pat["name"] . " - " . $pat["user_code"]) ?>
                          </option>
                        <?php endforeach; ?>
                      </select>
                      <span class="error" id="schedulePatientError"><?= htmlspecialchars($scheduleErrors["patient_name"] ?? "") ?></span>
                    </td>
                  </tr>
                  <tr>
                    <td><label for="scheduleDate">Appointment date: *</label></td>
                    <td>
                      <input type="date" id="scheduleDate" name="scheduleDate" value="<?= htmlspecialchars($scheduleForm["appointment_date"]) ?>">
                      <span class="error" id="scheduleDateError"><?= htmlspecialchars($scheduleErrors["appointment_date"] ?? "") ?></span>
                    </td>
                  </tr>
                  <tr>
                    <td><label for="scheduleTime">Appointment time: *</label></td>
                    <td>
                      <input type="time" id="scheduleTime" name="scheduleTime" value="<?= htmlspecialchars($scheduleForm["appointment_time"]) ?>">
                      <span class="error" id="scheduleTimeError"><?= htmlspecialchars($scheduleErrors["appointment_time"] ?? "") ?></span>
                    </td>
                  </tr>
                  <tr>
                    <td><label for="scheduleReason">Reason / notes:</label></td>
                    <td>
                      <textarea id="scheduleReason" name="scheduleReason" rows="3" placeholder="Add appointment notes or reason for rescheduling"><?= htmlspecialchars($scheduleForm["reason"]) ?></textarea>
                    </td>
                  </tr>
                </table>
              </fieldset>
              <input type="submit" id="scheduleSaveButton" class="btn" value="<?= (int) $scheduleForm["id"] > 0 ? "Update Schedule" : "Save Schedule" ?>">
              <button type="button" class="btn btn-secondary" onclick="resetScheduleForm()">Cancel</button>
            </form>
          </div>
        </div>

        <div class="col-wide">
          <div class="card">
            <h3>Appointment &amp; Reschedule List</h3>
            <div class="search-bar">
              <input type="text" id="scheduleSearch" placeholder="Search by patient, appointment id, notify id or date...">
              <select id="scheduleStatusFilter">
                <option value="All">Any status</option>
                <option value="Scheduled">Scheduled</option>
                <option value="Rescheduled">Rescheduled</option>
                <option value="Completed">Completed</option>
                <option value="Cancelled">Cancelled</option>
              </select>
            </div>
            <p class="result-count" id="scheduleCount">Showing <?= plural(count($appointments), "appointment") ?></p>
            <div class="table-wrapper">
              <table class="data-table">
                <thead>
                  <tr>
                    <th>Appointment ID</th>
                    <th>Patient</th>
                    <th>Original Date</th>
                    <th>Time</th>
                    <th>Availability</th>
                    <th>New Date</th>
                    <th>Notify ID</th>
                    <th>Status</th>
                    <th>Actions</th>
                  </tr>
                </thead>
                <tbody id="scheduleTableBody">
                  <?php if (count($appointments) === 0): ?>
                    <tr><td colspan="9" class="empty-row">No appointments match your filter.</td></tr>
                  <?php else: ?>
                    <?php foreach ($appointments as $a): ?>
                      <?php
                      $st = $a["status"];
                      $avail = $a["availability"];
                      $stColor = ($st === "Completed" || $st === "Confirmed") ? "green" : ($st === "Scheduled" ? "blue" : (($st === "Rescheduled" || $st === "Pending") ? "orange" : ($st === "Cancelled" ? "red" : "grey")));
                      $availColor = $avail === "Unavailable" ? "red" : "green";
                      $notifyCode = $a["notify_code"];
                      $notifyStatus = $notifMap[$notifyCode] ?? "";
                      $editDate = ($st === "Rescheduled" && $a["new_date"] !== "" && $a["new_date"] !== "-") ? $a["new_date"] : $a["appointment_date"];
                      ?>
                      <tr data-id="<?= (int) $a["id"] ?>">
                        <td><?= htmlspecialchars($a["appointment_code"]) ?></td>
                        <td><?= htmlspecialchars($a["patient_name"]) ?></td>
                        <td><?= htmlspecialchars($a["appointment_date"]) ?></td>
                        <td><?= htmlspecialchars($a["appointment_time"]) ?></td>
                        <td><span class="badge <?= $availColor ?>"><?= htmlspecialchars($avail) ?></span></td>
                        <td><?= htmlspecialchars($a["new_date"]) ?></td>
                        <td>
                          <?php if ($notifyCode !== "" && $notifyCode !== "-"): ?>
                            <span class="badge <?= $notifyStatus === "Sent" ? "green" : "orange" ?>">
                              <?= htmlspecialchars($notifyCode . ($notifyStatus !== "" ? " (" . $notifyStatus . ")" : "")) ?>
                            </span>
                          <?php else: ?>
                            -
                          <?php endif; ?>
                        </td>
                        <td><span class="badge <?= $stColor ?>"><?= htmlspecialchars($st) ?></span></td>
                        <td>
                          <button type="button" class="btn btn-small edit-schedule"
                            data-id="<?= (int) $a["id"] ?>"
                            data-code="<?= htmlspecialchars($a["appointment_code"]) ?>"
                            data-patient="<?= htmlspecialchars($a["patient_name"]) ?>"
                            data-date="<?= htmlspecialchars($editDate) ?>"
                            data-time="<?= htmlspecialchars($a["appointment_time"]) ?>"
                            data-reason="<?= htmlspecialchars($a["reason"]) ?>">Edit / Reschedule</button>
                          <?php if ($st !== "Completed" && $st !== "Cancelled"): ?>
                            <button type="button" class="btn btn-small btn-success complete-appointment" data-id="<?= (int) $a["id"] ?>">Complete</button>
                            <button type="button" class="btn btn-small btn-danger cancel-appointment"
                              data-id="<?= (int) $a["id"] ?>"
                              data-label="<?= htmlspecialchars($a["appointment_code"] . " (" . $a["patient_name"] . ")") ?>">Cancel</button>
                          <?php endif; ?>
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

    <section id="historySection" class="page-section">
      <h2 class="page-title">Patient Medical History</h2>
      <p class="page-subtitle">Search a patient's previous medical records and print or save them as PDF.</p>

      <div id="historyMessage" class="message"></div>

      <div class="card">
        <div class="search-bar">
          <input type="text" id="historySearch" placeholder="Search by patient name, patient id or diagnosis...">
          <select id="historyPatientFilter">
            <option value="All">All patients</option>
            <?php foreach ($patients as $pat): ?>
              <option value="<?= htmlspecialchars($pat["name"]) ?>"><?= htmlspecialchars($pat["name"]) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <p class="result-count" id="historyCount">Showing <?= plural(count($medicalHistory), "medical history record") ?></p>
        <div class="table-wrapper">
          <table class="data-table">
            <thead>
              <tr>
                <th>Record ID</th>
                <th>Patient ID</th>
                <th>Patient Name</th>
                <th>Visit Date</th>
                <th>Diagnosis</th>
                <th>Treatment</th>
                <th>Doctor</th>
                <th>Action</th>
              </tr>
            </thead>
            <tbody id="medicalHistoryTableBody">
              <?php if (count($medicalHistory) === 0): ?>
                <tr><td colspan="8" class="empty-row">No medical history found.</td></tr>
              <?php else: ?>
                <?php foreach ($medicalHistory as $h): ?>
                  <tr>
                    <td><?= htmlspecialchars($h["record_code"]) ?></td>
                    <td><?= htmlspecialchars($h["patient_code"]) ?></td>
                    <td><?= htmlspecialchars($h["patient_name"]) ?></td>
                    <td><?= htmlspecialchars($h["visit_date"]) ?></td>
                    <td><?= htmlspecialchars($h["diagnosis"]) ?></td>
                    <td><?= htmlspecialchars($h["treatment"]) ?></td>
                    <td><?= htmlspecialchars($h["doctor_name"] ?? "Self-reported") ?></td>
                    <td>
                      <button type="button" class="btn btn-small print-history"
                        data-patient-code="<?= htmlspecialchars($h["patient_code"]) ?>">Print / PDF</button>
                    </td>
                  </tr>
                <?php endforeach; ?>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>
    </section>

    <section id="messagesSection" class="page-section">
      <h2 class="page-title">Admin Messages</h2>
      <p class="page-subtitle">Messages and meeting notices from Hospital Administration.</p>
      <div class="card">
        <h3>Messages from Admin</h3>
        <div class="table-wrapper">
          <table class="data-table">
            <thead>
              <tr>
                <th>ID</th>
                <th>Doctor</th>
                <th>Subject</th>
                <th>Date</th>
                <th>Time</th>
                <th>Message</th>
              </tr>
            </thead>
            <tbody>
              <?php if (count($meetings) === 0): ?>
                <tr><td colspan="6" class="empty-row">No messages from Admin.</td></tr>
              <?php else: ?>
                <?php foreach ($meetings as $m): ?>
                  <tr>
                    <td><?= htmlspecialchars($m["meeting_code"]) ?></td>
                    <td><?= htmlspecialchars($m["doctor_name"]) ?></td>
                    <td><strong><?= htmlspecialchars($m["subject"]) ?></strong></td>
                    <td><?= htmlspecialchars($m["meeting_date"]) ?></td>
                    <td><?= htmlspecialchars($m["meeting_time"]) ?></td>
                    <td><?= htmlspecialchars($m["message"]) ?></td>
                  </tr>
                <?php endforeach; ?>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>
    </section>

  </main>

<?php require __DIR__ . "/../layouts/footer.php"; ?>
