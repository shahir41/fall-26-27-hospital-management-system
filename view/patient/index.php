<?php require __DIR__ . "/../layouts/header.php"; ?>

  <nav class="topnav">
    <button type="button" id="nav-dashboardSection" onclick="showSection('dashboardSection')">My Profile</button>
    <button type="button" id="nav-appointmentsSection" onclick="showSection('appointmentsSection')">My Appointments</button>
    <button type="button" id="nav-paymentsSection" onclick="showSection('paymentsSection')">Online Payment</button>
    <button type="button" id="nav-reviewsSection" onclick="showSection('reviewsSection')">Doctor Reviews</button>
    <button type="button" id="nav-ambulanceSection" onclick="showSection('ambulanceSection')">Request Ambulance</button>
    <button type="button" id="nav-doctorsSection" onclick="showSection('doctorsSection')">Search Doctors</button>
    <button type="button" id="nav-notificationsSection" onclick="showSection('notificationsSection')">Notifications</button>
  </nav>

  <main class="container" data-initial-section="<?= htmlspecialchars($activeSection) ?>">

    <section id="dashboardSection" class="page-section">
      <h1 class="page-title">My Profile</h1>
      <p class="page-subtitle">View and update your personal information and medical history.</p>

      <div id="profileMessage" class="message <?= htmlspecialchars($flashType) ?><?= ($activeSection === "dashboardSection" && $flashMessage !== "" && $flashBox !== "history") ? " show" : "" ?>">
        <?= htmlspecialchars(($activeSection === "dashboardSection" && $flashBox !== "history") ? $flashMessage : "") ?>
      </div>

      <div class="row">
        <div class="col">
          <div class="card">
            <h3>Personal Information</h3>
            <form id="profileForm" action="index.php?action=patient_save_profile" method="post" onsubmit="return validatePatientProfileForm()" novalidate>
              <input type="hidden" name="csrf" value="<?= htmlspecialchars(csrfToken()) ?>">
              <fieldset>
                <legend>Profile Details</legend>
                <table class="form-table">
                  <tr>
                    <td><label for="patientName">Full name: *</label></td>
                    <td>
                      <input type="text" id="patientName" name="patientName" value="<?= htmlspecialchars($profileForm["name"]) ?>">
                      <span class="error" id="patientNameError"><?= htmlspecialchars($profileErrors["name"] ?? "") ?></span>
                    </td>
                  </tr>
                  <tr>
                    <td><label for="patientEmail">Email: *</label></td>
                    <td>
                      <input type="email" id="patientEmail" name="patientEmail" value="<?= htmlspecialchars($profileForm["email"]) ?>">
                      <span class="error" id="patientEmailError"><?= htmlspecialchars($profileErrors["email"] ?? "") ?></span>
                    </td>
                  </tr>
                  <tr>
                    <td><label for="patientPhone">Phone: *</label></td>
                    <td>
                      <input type="tel" id="patientPhone" name="patientPhone" value="<?= htmlspecialchars($profileForm["phone"]) ?>">
                      <span class="error" id="patientPhoneError"><?= htmlspecialchars($profileErrors["phone"] ?? "") ?></span>
                    </td>
                  </tr>
                  <tr>
                    <td><label for="patientAddress">Address: *</label></td>
                    <td>
                      <textarea id="patientAddress" name="patientAddress" rows="3"><?= htmlspecialchars($profileForm["address"]) ?></textarea>
                      <span class="error" id="patientAddressError"><?= htmlspecialchars($profileErrors["address"] ?? "") ?></span>
                    </td>
                  </tr>
                </table>
              </fieldset>
              <input type="submit" class="btn" value="Update Profile">
            </form>
          </div>
        </div>

        <div class="col">
          <div class="card">
            <h3>Add Medical History</h3>
            <div id="medicalHistoryMessage" class="message <?= htmlspecialchars($flashType) ?><?= ($activeSection === "dashboardSection" && $flashMessage !== "" && $flashBox === "history") ? " show" : "" ?>">
              <?= htmlspecialchars(($activeSection === "dashboardSection" && $flashBox === "history") ? $flashMessage : "") ?>
            </div>
            <form id="medicalHistoryForm" action="index.php?action=patient_save_history" method="post" onsubmit="return validateMedicalHistoryForm()" novalidate>
              <input type="hidden" name="csrf" value="<?= htmlspecialchars(csrfToken()) ?>">
              <fieldset>
                <legend>Medical History Details</legend>
                <table class="form-table">
                  <tr>
                    <td><label for="historyVisitDate">Visit / Diagnosis Date: *</label></td>
                    <td>
                      <input type="date" id="historyVisitDate" name="historyVisitDate" max="<?= htmlspecialchars(today()) ?>" value="<?= htmlspecialchars($historyForm["visit_date"]) ?>">
                      <span class="error" id="historyVisitDateError"><?= htmlspecialchars($historyErrors["visit_date"] ?? "") ?></span>
                    </td>
                  </tr>
                  <tr>
                    <td><label for="historyDiagnosis">Condition / Diagnosis: *</label></td>
                    <td>
                      <input type="text" id="historyDiagnosis" name="historyDiagnosis" placeholder="e.g. Asthma, Diabetes" value="<?= htmlspecialchars($historyForm["diagnosis"]) ?>">
                      <span class="error" id="historyDiagnosisError"><?= htmlspecialchars($historyErrors["diagnosis"] ?? "") ?></span>
                    </td>
                  </tr>
                  <tr>
                    <td><label for="historyTreatment">Treatment / Medication: *</label></td>
                    <td>
                      <textarea id="historyTreatment" name="historyTreatment" rows="3" placeholder="Describe prescribed medications or treatments"><?= htmlspecialchars($historyForm["treatment"]) ?></textarea>
                      <span class="error" id="historyTreatmentError"><?= htmlspecialchars($historyErrors["treatment"] ?? "") ?></span>
                    </td>
                  </tr>
                  <tr>
                    <td><label for="historyDoctor">Doctor / Hospital (Optional):</label></td>
                    <td><input type="text" id="historyDoctor" name="historyDoctor" placeholder="e.g. Dr. Ahmed" value="<?= htmlspecialchars($historyForm["doctor_name"]) ?>"></td>
                  </tr>
                  <tr>
                    <td><label for="historyNotes">Allergies / Notes (Optional):</label></td>
                    <td><textarea id="historyNotes" name="historyNotes" rows="2" placeholder="Additional medical notes"><?= htmlspecialchars($historyForm["notes"]) ?></textarea></td>
                  </tr>
                </table>
              </fieldset>
              <input type="submit" class="btn btn-success" value="Add Medical History">
              <button type="button" class="btn btn-secondary" onclick="document.getElementById('medicalHistoryForm').reset()">Clear</button>
            </form>
          </div>
        </div>
      </div>

      <div class="card">
        <h3>My Medical History</h3>
        <div class="search-bar">
          <input type="text" id="patientHistorySearch" placeholder="Search by diagnosis, treatment, doctor or date...">
        </div>
        <p class="result-count" id="patientHistoryCount">Showing <?= plural(count($medicalHistory), "medical history record") ?></p>
        <div class="table-wrapper">
          <table class="data-table">
            <thead>
              <tr>
                <th>Record ID</th>
                <th>Visit Date</th>
                <th>Condition / Diagnosis</th>
                <th>Treatment / Medication</th>
                <th>Doctor</th>
              </tr>
            </thead>
            <tbody id="patientMedicalHistoryTableBody">
              <?php if (count($medicalHistory) === 0): ?>
                <tr><td colspan="5" class="empty-row">No medical history records found.</td></tr>
              <?php else: ?>
                <?php foreach ($medicalHistory as $h): ?>
                  <tr>
                    <td><?= htmlspecialchars($h["record_code"]) ?></td>
                    <td><?= htmlspecialchars($h["visit_date"]) ?></td>
                    <td><?= htmlspecialchars($h["diagnosis"]) ?></td>
                    <td><?= htmlspecialchars($h["treatment"]) ?></td>
                    <td><?= htmlspecialchars($h["doctor_name"] ?? "Self-reported") ?></td>
                  </tr>
                <?php endforeach; ?>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>
    </section>

    <section id="appointmentsSection" class="page-section">
      <h2 class="page-title">My Appointments</h2>
      <p class="page-subtitle">Book an appointment with a doctor, print prescriptions, or manage existing appointments.</p>

      <div id="appointmentMessage" class="message <?= htmlspecialchars($flashType) ?><?= ($activeSection === "appointmentsSection" && $flashMessage !== "") ? " show" : "" ?>">
        <?= htmlspecialchars($activeSection === "appointmentsSection" ? $flashMessage : "") ?>
      </div>

      <div class="row">
        <div class="col">
          <div class="card">
            <h3 id="appointmentFormTitle"><?= (int) $appointmentForm["id"] > 0 ? "Update Appointment" : "Book an Appointment" ?></h3>
            <form id="appointmentForm" action="index.php?action=patient_save_appointment" method="post" onsubmit="return validatePatientAppointmentForm()" novalidate>
              <input type="hidden" name="csrf" value="<?= htmlspecialchars(csrfToken()) ?>">
              <input type="hidden" id="appointmentEditId" name="appointmentEditId" value="<?= (int) $appointmentForm["id"] ?>">
              <fieldset>
                <legend>Appointment Details</legend>
                <table class="form-table">
                  <tr>
                    <td><label for="appointmentDoctor">Doctor: *</label></td>
                    <td>
                      <select id="appointmentDoctor" name="appointmentDoctor">
                        <option value="">Select a doctor</option>
                        <?php foreach ($doctors as $doc): ?>
                          <option value="<?= htmlspecialchars($doc["name"]) ?>" <?= $appointmentForm["doctor_name"] === $doc["name"] ? "selected" : "" ?>>
                            <?= htmlspecialchars($doc["name"] . " - " . ($doc["specialization"] ?? "General Medicine")) ?>
                          </option>
                        <?php endforeach; ?>
                      </select>
                      <span class="error" id="appointmentDoctorError"><?= htmlspecialchars($appointmentErrors["doctor_name"] ?? "") ?></span>
                    </td>
                  </tr>
                  <tr>
                    <td><label for="appointmentDate">Date: *</label></td>
                    <td>
                      <input type="date" id="appointmentDate" name="appointmentDate" min="<?= htmlspecialchars(today()) ?>" value="<?= htmlspecialchars($appointmentForm["appointment_date"]) ?>">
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
                  <tr>
                    <td><label for="appointmentReason">Reason: *</label></td>
                    <td>
                      <textarea id="appointmentReason" name="appointmentReason" rows="4" placeholder="Describe your reason for the appointment"><?= htmlspecialchars($appointmentForm["reason"]) ?></textarea>
                      <span class="error" id="appointmentReasonError"><?= htmlspecialchars($appointmentErrors["reason"] ?? "") ?></span>
                    </td>
                  </tr>
                </table>
              </fieldset>
              <input type="submit" id="appointmentSaveButton" class="btn" value="<?= (int) $appointmentForm["id"] > 0 ? "Update Appointment" : "Book Appointment" ?>">
              <button type="button" class="btn btn-secondary" onclick="resetPatientAppointmentForm()">Cancel</button>
            </form>
          </div>
        </div>

        <div class="col-wide">
          <div class="card">
            <h3>My Appointments</h3>
            <div class="search-bar">
              <input type="text" id="appointmentSearch" placeholder="Search by doctor, date or appointment id...">
              <select id="appointmentStatusFilter">
                <option value="All">Any status</option>
                <option value="Pending">Pending</option>
                <option value="Approved">Approved</option>
                <option value="Completed">Completed</option>
                <option value="Cancelled">Cancelled</option>
              </select>
            </div>
            <p class="result-count" id="appointmentCount">Showing <?= plural(count($appointments), "appointment") ?></p>
            <div class="table-wrapper">
              <table class="data-table">
                <thead>
                  <tr>
                    <th>ID</th>
                    <th>Doctor</th>
                    <th>Date</th>
                    <th>Time</th>
                    <th>Reason</th>
                    <th>Status</th>
                    <th>Prescription</th>
                    <th>Actions</th>
                  </tr>
                </thead>
                <tbody id="appointmentTableBody">
                  <?php if (count($appointments) === 0): ?>
                    <tr><td colspan="8" class="empty-row">No appointments found.</td></tr>
                  <?php else: ?>
                    <?php foreach ($appointments as $a): ?>
                      <?php
                      $st = $a["status"];
                      $badgeColor = ($st === "Confirmed" || $st === "Completed") ? "green" : ($st === "Scheduled" ? "blue" : (($st === "Pending" || $st === "Rescheduled") ? "orange" : ($st === "Cancelled" ? "red" : "grey")));
                      ?>
                      <tr data-id="<?= (int) $a["id"] ?>">
                        <td><?= htmlspecialchars($a["appointment_code"]) ?></td>
                        <td><?= htmlspecialchars($a["doctor_name"]) ?></td>
                        <td><?= htmlspecialchars($a["appointment_date"]) ?></td>
                        <td><?= htmlspecialchars($a["appointment_time"]) ?></td>
                        <td><?= htmlspecialchars($a["reason"]) ?></td>
                        <td><span class="badge <?= $badgeColor ?>"><?= htmlspecialchars($st) ?></span></td>
                        <td>
                          <?php if ($st === "Completed"): ?>
                            <button type="button" class="btn btn-small btn-success print-prescription"
                              data-patient="<?= htmlspecialchars($a["patient_name"]) ?>"
                              data-doctor="<?= htmlspecialchars($a["doctor_name"]) ?>"
                              data-date="<?= htmlspecialchars($a["appointment_date"]) ?>">Print / PDF</button>
                          <?php else: ?>
                            <span class="hint">Not available</span>
                          <?php endif; ?>
                        </td>
                        <td>
                          <?php if ($st !== "Completed" && $st !== "Cancelled"): ?>
                            <button type="button" class="btn btn-small edit-patient-appointment"
                              data-id="<?= (int) $a["id"] ?>"
                              data-code="<?= htmlspecialchars($a["appointment_code"]) ?>"
                              data-doctor="<?= htmlspecialchars($a["doctor_name"]) ?>"
                              data-date="<?= htmlspecialchars($a["appointment_date"]) ?>"
                              data-time="<?= htmlspecialchars($a["appointment_time"]) ?>"
                              data-reason="<?= htmlspecialchars($a["reason"]) ?>">Edit</button>
                            <button type="button" class="btn btn-small btn-danger cancel-patient-appointment"
                              data-id="<?= (int) $a["id"] ?>"
                              data-label="<?= htmlspecialchars($a["appointment_code"] . " (" . $a["doctor_name"] . ")") ?>">Cancel</button>
                          <?php else: ?>
                            <span class="hint">No actions</span>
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

    <section id="paymentsSection" class="page-section">
      <h2 class="page-title">Online Payment</h2>
      <p class="page-subtitle">View your bills and make secure online payments for doctor visits and report showing.</p>

      <div id="paymentMessage" class="message <?= htmlspecialchars($flashType) ?><?= ($activeSection === "paymentsSection" && $flashMessage !== "") ? " show" : "" ?>">
        <?= htmlspecialchars($activeSection === "paymentsSection" ? $flashMessage : "") ?>
      </div>

      <div class="row">
        <div class="col">
          <div class="card">
            <h3>Make a Payment</h3>
            <form id="paymentForm" action="index.php?action=patient_pay_bill" method="post" onsubmit="return validatePaymentForm()" novalidate>
              <input type="hidden" name="csrf" value="<?= htmlspecialchars(csrfToken()) ?>">
              <fieldset>
                <legend>Payment Details</legend>
                <table class="form-table">
                  <tr>
                    <td><label for="paymentBill">Select bill: *</label></td>
                    <td>
                      <select id="paymentBill" name="paymentBill" onchange="syncBillAmount()">
                        <option value="">Select an unpaid bill</option>
                        <?php foreach ($bills as $b): ?>
                          <?php if ($b["status"] !== "Paid"): ?>
                            <?php $dueVal = (float) ($b["due_amount"] > 0 ? $b["due_amount"] : $b["total_amount"]); ?>
                            <option value="<?= htmlspecialchars($b["bill_code"]) ?>"
                              data-total="<?= htmlspecialchars((string) $dueVal) ?>"
                              <?= $paymentForm["bill_code"] === $b["bill_code"] ? "selected" : "" ?>>
                              <?= htmlspecialchars($b["bill_code"] . " - " . $b["description"] . " (" . number_format($dueVal, 2) . " Tk)") ?>
                            </option>
                          <?php endif; ?>
                        <?php endforeach; ?>
                      </select>
                      <span class="error" id="paymentBillError"><?= htmlspecialchars($paymentErrors["bill_code"] ?? "") ?></span>
                    </td>
                  </tr>
                  <tr>
                    <td><label for="paymentAmount">Amount (Tk): *</label></td>
                    <td>
                      <input type="number" id="paymentAmount" name="paymentAmount" min="1" step="0.01" placeholder="Enter full due amount" value="<?= htmlspecialchars((string) $paymentForm["amount"]) ?>">
                      <span class="error" id="paymentAmountError"><?= htmlspecialchars($paymentErrors["amount"] ?? "") ?></span>
                    </td>
                  </tr>
                  <tr>
                    <td><label for="paymentMethod">Payment method: *</label></td>
                    <td>
                      <select id="paymentMethod" name="paymentMethod">
                        <option value="">Select method</option>
                        <?php foreach (["bKash" => "bKash", "Nagad" => "Nagad", "Card" => "Debit/Credit Card", "Cash" => "Cash at Hospital"] as $k => $v): ?>
                          <option value="<?= htmlspecialchars($k) ?>" <?= $paymentForm["method"] === $k ? "selected" : "" ?>><?= htmlspecialchars($v) ?></option>
                        <?php endforeach; ?>
                      </select>
                      <span class="error" id="paymentMethodError"><?= htmlspecialchars($paymentErrors["method"] ?? "") ?></span>
                    </td>
                  </tr>
                  <tr>
                    <td><label for="paymentReference">Transaction reference: *</label></td>
                    <td>
                      <input type="text" id="paymentReference" name="paymentReference" placeholder="Enter transaction reference" value="<?= htmlspecialchars($paymentForm["reference"]) ?>">
                      <span class="error" id="paymentReferenceError"><?= htmlspecialchars($paymentErrors["reference"] ?? "") ?></span>
                    </td>
                  </tr>
                </table>
              </fieldset>
              <input type="submit" class="btn btn-success" value="Pay Now">
            </form>
          </div>
        </div>

        <div class="col">
          <div class="card">
            <h3>My Bills</h3>
            <div class="search-bar">
              <input type="text" id="billSearch" placeholder="Search by bill id or service...">
            </div>
            <p class="result-count" id="billCount">Showing <?= plural(count($bills), "bill") ?></p>
            <div class="table-wrapper">
              <table class="data-table">
                <thead>
                  <tr>
                    <th>Bill ID</th>
                    <th>Service</th>
                    <th>Date</th>
                    <th>Amount</th>
                    <th>Status</th>
                  </tr>
                </thead>
                <tbody id="billTableBody">
                  <?php if (count($bills) === 0): ?>
                    <tr><td colspan="5" class="empty-row">No bills to show.</td></tr>
                  <?php else: ?>
                    <?php foreach ($bills as $b): ?>
                      <?php $isPaid = ($b["status"] === "Paid"); ?>
                      <tr>
                        <td><?= htmlspecialchars($b["bill_code"]) ?></td>
                        <td><?= htmlspecialchars($b["description"] !== "" ? $b["description"] : $b["bill_type"]) ?></td>
                        <td><?= htmlspecialchars($b["bill_date"]) ?></td>
                        <td><?= htmlspecialchars(number_format((float) $b["total_amount"], 2) . " Tk") ?></td>
                        <td><span class="badge <?= $isPaid ? "green" : ($b["status"] === "Partial" ? "orange" : "red") ?>"><?= htmlspecialchars($b["status"]) ?></span></td>
                      </tr>
                    <?php endforeach; ?>
                  <?php endif; ?>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>

      <div class="card">
        <h3>Payment History</h3>
        <div class="table-wrapper">
          <table class="data-table">
            <thead>
              <tr>
                <th>Transaction ID</th>
                <th>Bill ID</th>
                <th>Payment Date</th>
                <th>Method</th>
                <th>Amount</th>
                <th>Status</th>
              </tr>
            </thead>
            <tbody id="paymentHistoryBody">
              <?php
              $paidBills = [];
              foreach ($bills as $b) {
                  if ($b["status"] === "Paid") {
                      $paidBills[] = $b;
                  }
              }
              ?>
              <?php if (count($paidBills) === 0): ?>
                <tr><td colspan="6" class="empty-row">No payment history.</td></tr>
              <?php else: ?>
                <?php foreach ($paidBills as $b): ?>
                  <tr>
                    <td><?= htmlspecialchars($b["transaction_id"] !== "" ? $b["transaction_id"] : ("TXN-" . str_replace("BIL-", "", $b["bill_code"]))) ?></td>
                    <td><?= htmlspecialchars($b["bill_code"]) ?></td>
                    <td><?= htmlspecialchars($b["payment_date"] !== "" ? $b["payment_date"] : $b["bill_date"]) ?></td>
                    <td><?= htmlspecialchars($b["payment_method"] !== "" ? $b["payment_method"] : "Online") ?></td>
                    <td><?= htmlspecialchars(number_format((float) $b["total_amount"], 2) . " Tk") ?></td>
                    <td><span class="badge green">Paid</span></td>
                  </tr>
                <?php endforeach; ?>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>
    </section>

    <section id="reviewsSection" class="page-section">
      <h2 class="page-title">Doctor Reviews</h2>
      <p class="page-subtitle">Share your experience and manage the reviews you have submitted.</p>

      <div id="reviewMessage" class="message <?= htmlspecialchars($flashType) ?><?= ($activeSection === "reviewsSection" && $flashMessage !== "") ? " show" : "" ?>">
        <?= htmlspecialchars($activeSection === "reviewsSection" ? $flashMessage : "") ?>
      </div>

      <div class="row">
        <div class="col">
          <div class="card">
            <h3 id="reviewFormTitle"><?= (int) $reviewForm["id"] > 0 ? "Edit Review" : "Write a Review" ?></h3>
            <form id="reviewForm" action="index.php?action=patient_save_review" method="post" onsubmit="return validateReviewForm()" novalidate>
              <input type="hidden" name="csrf" value="<?= htmlspecialchars(csrfToken()) ?>">
              <input type="hidden" id="reviewEditId" name="reviewEditId" value="<?= (int) $reviewForm["id"] ?>">
              <fieldset>
                <legend>Review Details</legend>
                <table class="form-table">
                  <tr>
                    <td><label for="reviewDoctor">Doctor: *</label></td>
                    <td>
                      <select id="reviewDoctor" name="reviewDoctor">
                        <option value="">Select a doctor</option>
                        <?php foreach ($doctors as $doc): ?>
                          <option value="<?= htmlspecialchars($doc["name"]) ?>" <?= $reviewForm["doctor_name"] === $doc["name"] ? "selected" : "" ?>>
                            <?= htmlspecialchars($doc["name"]) ?>
                          </option>
                        <?php endforeach; ?>
                      </select>
                      <span class="error" id="reviewDoctorError"><?= htmlspecialchars($reviewErrors["doctor_name"] ?? "") ?></span>
                    </td>
                  </tr>
                  <tr>
                    <td><label for="reviewRating">Rating: *</label></td>
                    <td>
                      <select id="reviewRating" name="reviewRating">
                        <option value="">Select rating</option>
                        <?php foreach (["5" => "5 - Excellent", "4" => "4 - Very Good", "3" => "3 - Good", "2" => "2 - Fair", "1" => "1 - Poor"] as $val => $label): ?>
                          <option value="<?= htmlspecialchars($val) ?>" <?= (string) $reviewForm["rating"] === $val ? "selected" : "" ?>><?= htmlspecialchars($label) ?></option>
                        <?php endforeach; ?>
                      </select>
                      <span class="error" id="reviewRatingError"><?= htmlspecialchars($reviewErrors["rating"] ?? "") ?></span>
                    </td>
                  </tr>
                  <tr>
                    <td><label for="reviewComment">Comment: *</label></td>
                    <td>
                      <textarea id="reviewComment" name="reviewComment" rows="4" placeholder="Write your experience"><?= htmlspecialchars($reviewForm["comment"]) ?></textarea>
                      <span class="error" id="reviewCommentError"><?= htmlspecialchars($reviewErrors["comment"] ?? "") ?></span>
                    </td>
                  </tr>
                </table>
              </fieldset>
              <input type="submit" id="reviewSaveButton" class="btn" value="<?= (int) $reviewForm["id"] > 0 ? "Update Review" : "Submit Review" ?>">
              <button type="button" class="btn btn-secondary" onclick="resetReviewForm()">Cancel</button>
            </form>
          </div>
        </div>

        <div class="col-wide">
          <div class="card">
            <h3>My Reviews</h3>
            <div class="search-bar">
              <input type="text" id="reviewSearch" placeholder="Search by doctor or comment...">
              <select id="reviewRatingFilter">
                <option value="All">All ratings</option>
                <option value="5">5 stars</option>
                <option value="4">4 stars</option>
                <option value="3">3 stars</option>
                <option value="2">2 stars</option>
                <option value="1">1 star</option>
              </select>
            </div>
            <p class="result-count" id="reviewCount">Showing <?= plural(count($reviews), "review") ?></p>
            <div class="table-wrapper">
              <table class="data-table">
                <thead>
                  <tr>
                    <th>ID</th>
                    <th>Doctor</th>
                    <th>Rating</th>
                    <th>Comment</th>
                    <th>Date</th>
                    <th>Actions</th>
                  </tr>
                </thead>
                <tbody id="reviewTableBody">
                  <?php if (count($reviews) === 0): ?>
                    <tr><td colspan="6" class="empty-row">No reviews found.</td></tr>
                  <?php else: ?>
                    <?php foreach ($reviews as $r): ?>
                      <tr data-id="<?= (int) $r["id"] ?>">
                        <td><?= htmlspecialchars($r["review_code"]) ?></td>
                        <td><?= htmlspecialchars($r["doctor_name"]) ?></td>
                        <td><?= (int) $r["rating"] ?> / 5</td>
                        <td><?= htmlspecialchars($r["comment"]) ?></td>
                        <td><?= htmlspecialchars($r["review_date"]) ?></td>
                        <td>
                          <button type="button" class="btn btn-small edit-review"
                            data-id="<?= (int) $r["id"] ?>"
                            data-code="<?= htmlspecialchars($r["review_code"]) ?>"
                            data-doctor="<?= htmlspecialchars($r["doctor_name"]) ?>"
                            data-rating="<?= (int) $r["rating"] ?>"
                            data-comment="<?= htmlspecialchars($r["comment"]) ?>">Edit</button>
                          <button type="button" class="btn btn-small btn-danger delete-review"
                            data-id="<?= (int) $r["id"] ?>"
                            data-label="<?= htmlspecialchars($r["review_code"] . " (" . $r["doctor_name"] . ")") ?>">Delete</button>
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

    <section id="ambulanceSection" class="page-section">
      <h2 class="page-title">Request Ambulance</h2>
      <p class="page-subtitle">Submit an ambulance request. Hospital administration will review it and assign an ambulance.</p>

      <div id="ambulanceRequestMessage" class="message <?= htmlspecialchars($flashType) ?><?= ($activeSection === "ambulanceSection" && $flashMessage !== "") ? " show" : "" ?>">
        <?= htmlspecialchars($activeSection === "ambulanceSection" ? $flashMessage : "") ?>
      </div>

      <div class="row">
        <div class="col">
          <div class="card">
            <h3>Ambulance Request Details</h3>
            <form id="ambulanceRequestForm" action="index.php?action=patient_save_ambulance" method="post" onsubmit="return validatePatientAmbulanceForm()" novalidate>
              <input type="hidden" name="csrf" value="<?= htmlspecialchars(csrfToken()) ?>">
              <fieldset>
                <legend>Patient and Emergency Details</legend>
                <table class="form-table">
                  <tr>
                    <td><label for="ambulanceRequestPatient">Patient name: *</label></td>
                    <td>
                      <input type="text" id="ambulanceRequestPatient" name="ambulanceRequestPatient" placeholder="Enter patient name" value="<?= htmlspecialchars($ambulanceForm["patient_name"]) ?>">
                      <span class="error" id="ambulanceRequestPatientError"><?= htmlspecialchars($ambulanceErrors["patient_name"] ?? "") ?></span>
                    </td>
                  </tr>
                  <tr>
                    <td><label for="ambulanceRequestPhone">Contact number: *</label></td>
                    <td>
                      <input type="tel" id="ambulanceRequestPhone" name="ambulanceRequestPhone" placeholder="01XXXXXXXXX" value="<?= htmlspecialchars($ambulanceForm["phone"]) ?>">
                      <span class="error" id="ambulanceRequestPhoneError"><?= htmlspecialchars($ambulanceErrors["phone"] ?? "") ?></span>
                    </td>
                  </tr>
                  <tr>
                    <td><label for="ambulanceRequestLocation">Pickup location: *</label></td>
                    <td>
                      <textarea id="ambulanceRequestLocation" name="ambulanceRequestLocation" rows="3" placeholder="Enter the complete pickup address"><?= htmlspecialchars($ambulanceForm["pickup_location"]) ?></textarea>
                      <span class="error" id="ambulanceRequestLocationError"><?= htmlspecialchars($ambulanceErrors["pickup_location"] ?? "") ?></span>
                    </td>
                  </tr>
                  <tr>
                    <td><label for="ambulanceRequestDestination">Destination: *</label></td>
                    <td>
                      <input type="text" id="ambulanceRequestDestination" name="ambulanceRequestDestination" placeholder="Enter destination" value="<?= htmlspecialchars($ambulanceForm["destination"]) ?>">
                      <span class="error" id="ambulanceRequestDestinationError"><?= htmlspecialchars($ambulanceErrors["destination"] ?? "") ?></span>
                    </td>
                  </tr>
                  <tr>
                    <td><label for="ambulanceRequestType">Ambulance type: *</label></td>
                    <td>
                      <select id="ambulanceRequestType" name="ambulanceRequestType">
                        <option value="">Select ambulance type</option>
                        <?php foreach (PATIENT_AMBULANCE_TYPES as $at): ?>
                          <option value="<?= htmlspecialchars($at) ?>" <?= $ambulanceForm["ambulance_type"] === $at ? "selected" : "" ?>><?= htmlspecialchars($at) ?></option>
                        <?php endforeach; ?>
                      </select>
                      <span class="error" id="ambulanceRequestTypeError"><?= htmlspecialchars($ambulanceErrors["ambulance_type"] ?? "") ?></span>
                    </td>
                  </tr>
                  <tr>
                    <td><label for="ambulanceRequestDate">Required date: *</label></td>
                    <td>
                      <input type="date" id="ambulanceRequestDate" name="ambulanceRequestDate" value="<?= htmlspecialchars($ambulanceForm["request_date"]) ?>">
                      <span class="error" id="ambulanceRequestDateError"><?= htmlspecialchars($ambulanceErrors["request_date"] ?? "") ?></span>
                    </td>
                  </tr>
                  <tr>
                    <td><label for="ambulanceRequestTime">Required time: *</label></td>
                    <td>
                      <input type="time" id="ambulanceRequestTime" name="ambulanceRequestTime" value="<?= htmlspecialchars($ambulanceForm["request_time"]) ?>">
                      <span class="error" id="ambulanceRequestTimeError"><?= htmlspecialchars($ambulanceErrors["request_time"] ?? "") ?></span>
                    </td>
                  </tr>
                </table>
              </fieldset>
              <input type="submit" class="btn btn-success" value="Submit Ambulance Request">
              <button type="button" class="btn btn-secondary" onclick="document.getElementById('ambulanceRequestForm').reset()">Clear</button>
            </form>
          </div>
        </div>

        <div class="col-wide">
          <div class="card">
            <h3>My Ambulance Requests</h3>
            <div class="search-bar">
              <input type="text" id="ambulanceRequestSearch" placeholder="Search by request id, location or date...">
              <select id="ambulanceRequestStatusFilter">
                <option value="All">Any status</option>
                <option value="Pending">Pending</option>
                <option value="Approved">Approved</option>
                <option value="Dispatched">Dispatched</option>
                <option value="Completed">Completed</option>
                <option value="Cancelled">Cancelled</option>
              </select>
            </div>
            <p class="result-count" id="ambulanceRequestCount">Showing <?= plural(count($ambulances), "ambulance request") ?></p>
            <div class="table-wrapper">
              <table class="data-table">
                <thead>
                  <tr>
                    <th>Request ID</th>
                    <th>Pickup Location</th>
                    <th>Destination</th>
                    <th>Type</th>
                    <th>Date</th>
                    <th>Time</th>
                    <th>Assigned Ambulance</th>
                    <th>Status</th>
                  </tr>
                </thead>
                <tbody id="patientAmbulanceRequestTableBody">
                  <?php if (count($ambulances) === 0): ?>
                    <tr><td colspan="8" class="empty-row">No ambulance requests found.</td></tr>
                  <?php else: ?>
                    <?php foreach ($ambulances as $a): ?>
                      <?php
                      $st = $a["status"];
                      $ambColor = ($st === "Approved" || $st === "Completed") ? "green" : ($st === "Dispatched" ? "blue" : ($st === "Pending" ? "orange" : "red"));
                      ?>
                      <tr>
                        <td><?= htmlspecialchars($a["ambulance_code"]) ?></td>
                        <td><?= htmlspecialchars($a["pickup_location"]) ?></td>
                        <td><?= htmlspecialchars($a["destination"]) ?></td>
                        <td><?= htmlspecialchars($a["ambulance_type"]) ?></td>
                        <td><?= htmlspecialchars($a["request_date"]) ?></td>
                        <td><?= htmlspecialchars($a["request_time"]) ?></td>
                        <td><?= htmlspecialchars($a["assigned_ambulance"]) ?></td>
                        <td><span class="badge <?= $ambColor ?>"><?= htmlspecialchars($st) ?></span></td>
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

    <section id="doctorsSection" class="page-section">
      <h2 class="page-title">Search Doctors</h2>
      <p class="page-subtitle">Find doctors by name or specialization.</p>

      <div class="card">
        <div class="search-bar">
          <input type="text" id="doctorSearch" placeholder="Search by doctor name or specialization...">
          <select id="doctorSpecialtyFilter">
            <option value="All">All specializations</option>
            <?php foreach (SPECIALIZATIONS as $sp): ?>
              <option value="<?= htmlspecialchars($sp) ?>"><?= htmlspecialchars($sp) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <p class="result-count" id="doctorCount">Showing <?= plural(count($doctors), "doctor") ?></p>
        <div class="table-wrapper">
          <table class="data-table">
            <thead>
              <tr>
                <th>Doctor ID</th>
                <th>Name</th>
                <th>Specialization</th>
                <th>Available Days</th>
                <th>Consultation Fee</th>
              </tr>
            </thead>
            <tbody id="doctorTableBody">
              <?php if (count($doctors) === 0): ?>
                <tr><td colspan="5" class="empty-row">No doctors match your search.</td></tr>
              <?php else: ?>
                <?php foreach ($doctors as $d): ?>
                  <tr>
                    <td><?= htmlspecialchars($d["user_code"]) ?></td>
                    <td><?= htmlspecialchars($d["name"]) ?></td>
                    <td><?= htmlspecialchars($d["specialization"] ?? "General Medicine") ?></td>
                    <td><?= htmlspecialchars($d["available_days"] ?? "Sun, Tue, Thu") ?></td>
                    <td><?= htmlspecialchars(number_format((float) ($d["consultation_fee"] ?? 1000), 0) . " Tk") ?></td>
                  </tr>
                <?php endforeach; ?>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>
    </section>

    <section id="notificationsSection" class="page-section">
      <h2 class="page-title">My Notifications</h2>
      <p class="page-subtitle">Appointment and reschedule updates from the hospital.</p>
      <div class="card">
        <h3>Notifications</h3>
        <div class="table-wrapper">
          <table class="data-table">
            <thead>
              <tr>
                <th>Notify ID</th>
                <th>Type</th>
                <th>Subject</th>
                <th>Message</th>
                <th>Date</th>
              </tr>
            </thead>
            <tbody>
              <?php if (count($notifications) === 0): ?>
                <tr><td colspan="5" class="empty-row">No notifications for you yet.</td></tr>
              <?php else: ?>
                <?php foreach ($notifications as $n): ?>
                  <tr>
                    <td><?= htmlspecialchars($n["notification_code"]) ?></td>
                    <td><span class="badge orange"><?= htmlspecialchars($n["notification_type"]) ?></span></td>
                    <td><strong><?= htmlspecialchars($n["subject"]) ?></strong></td>
                    <td><?= htmlspecialchars($n["message"]) ?></td>
                    <td><?= htmlspecialchars($n["notification_date"]) ?></td>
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
