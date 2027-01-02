function resetUserForm() {
  document.getElementById("userForm").reset();
  document.getElementById("userEditId").value = "0";
  document.getElementById("statusBlocked").disabled = false;
  document.getElementById("userRole").disabled = false;
  setText("userFormTitle", "Add New Staff Account");
  document.getElementById("userSaveButton").value = "Add Staff Account";
  clearErrors(["userName", "userUsername", "userEmail", "userPassword", "userRole"]);
}


function renderBarChart(containerId, rows) {
  const container = document.getElementById(containerId);
  clearNode(container);

  let total = 0;
  for (const r of rows) {
    total += Number(r.total || 0);
  }
  if (total === 0) {
    const p = document.createElement("p");
    p.className = "hint";
    p.textContent = "No data available.";
    container.appendChild(p);
    return;
  }

  for (const r of rows) {
    const pct = Math.round((Number(r.total) / total) * 100);
    const row = document.createElement("div");
    row.className = "bar-row";

    const label = document.createElement("div");
    label.className = "bar-label";
    label.textContent = r.name;

    const track = document.createElement("div");
    track.className = "bar-track";

    const fill = document.createElement("div");
    fill.className = "bar-fill";
    fill.dataset.width = String(pct);
    fill.style.width = pct + "%";
    track.appendChild(fill);

    const val = document.createElement("div");
    val.className = "bar-value";
    val.textContent = String(r.total);

    row.appendChild(label);
    row.appendChild(track);
    row.appendChild(val);
    container.appendChild(row);
  }
}

async function refreshStatistics() {
  hideMessage("statsMessage");
  try {
    const data = await getJson("api/statistics.php");
    setText("statPatients", String(data.patients));
    setText("statDoctors", String(data.doctors));
    setText("statReceptionists", String(data.receptionists));
    setText("statActiveUsers", String(data.active_users));
    setText("statAppointments", String(data.appointments));
    setText("statPendingAppts", String(data.pending_appts));
    setText("statAmbulances", String(data.ambulances));
    setText("statRevenuePaid", Math.round(Number(data.revenue_paid || 0)).toLocaleString() + " Tk");
    setText("statsGeneratedAt", "Updated: " + data.generated_at);

    renderBarChart("roleChartBody", data.by_role || []);
    renderBarChart("appointmentChartBody", data.by_appointment || []);
    loadActivityLog();
    showMessage("statsMessage", "Statistics refreshed from MySQL.", "success");
  } catch (err) {
    showMessage("statsMessage", "Could not refresh statistics: " + err.message, "error");
  }
}

function loadActivityLog() {
  const type = fieldValue("logTypeFilter");
  const username = fieldValue("logUserFilter");
  const url = "api/activity_log.php?type=" + encodeURIComponent(type) + "&username=" + encodeURIComponent(username);
  loadList("adminActivityLog", url, renderActivityLog, "logCount");
}

function renderActivityLog(payload) {
  const entries = payload.entries || [];
  const board = document.getElementById("activityLogBoard");
  if (!board) return;
  clearNode(board);
  setText("logCount", "Showing " + plural(entries.length, "entry"));

  if (entries.length === 0) {
    const empty = document.createElement("p");
    empty.className = "empty-row";
    empty.textContent = "No activity log entries match your filter.";
    board.appendChild(empty);
    return;
  }

  for (const entry of entries) {
    const item = document.createElement("div");
    item.className = "log-item";

    const head = document.createElement("div");
    head.className = "log-item-head";

    const left = document.createElement("div");
    addBadge(left, entry.activity_type, "blue");
    left.appendChild(document.createTextNode(" "));
    addStrongLine(left, entry.username);

    const time = document.createElement("span");
    time.className = "log-time";
    time.textContent = entry.created_at;

    head.appendChild(left);
    head.appendChild(time);

    const msg = document.createElement("p");
    msg.textContent = entry.message;

    item.appendChild(head);
    item.appendChild(msg);
    board.appendChild(item);
  }
}

function confirmClearActivityLog() {
  openConfirmModal("All activity log records in MySQL", "Clear the entire activity log?", async function () {
    try {
      const res = await postJson("api/activity_log.php", { op: "clear" });
      showMessage("statsMessage", res.message || "The activity log was cleared.", "info");
      document.getElementById("logTypeFilter").value = "";
      document.getElementById("logUserFilter").value = "";
      loadActivityLog();
    } catch (err) {
      showMessage("statsMessage", err.message, "error");
    }
  });
}


function loadUsers() {
  const url = "api/users.php?q=" + encodeURIComponent(fieldValue("userSearch")) +
    "&role=" + encodeURIComponent(fieldValue("userRoleFilter")) +
    "&status=" + encodeURIComponent(fieldValue("userStatusFilter"));
  loadList("adminUsers", url, renderUsers, "userCount");
}

function renderUsers(users) {
  const body = document.getElementById("userTableBody");
  clearNode(body);
  setText("userCount", "Showing " + plural(users.length, "user"));

  if (users.length === 0) {
    showEmptyRow(body, 6, "No users match your search.");
    return;
  }

  for (const u of users) {
    const isPrimary = (Number(u.id) === 1 || u.user_code === "U-001" || (u.role === "Admin" && String(u.username || "").toLowerCase() === "admin"));
    const statusColor = u.status === "Active" ? "green" : (u.status === "Pending" ? "orange" : "red");
    const tr = document.createElement("tr");
    tr.dataset.id = String(u.id);

    addCell(tr, u.user_code);

    const nameTd = addCell(tr, "");
    addStrongLine(nameTd, u.name);
    addHintLine(nameTd, u.email);

    addCell(tr, u.username);

    const roleTd = addCell(tr, "");
    addBadge(roleTd, u.role, String(u.role || "").toLowerCase());

    const statusTd = addCell(tr, "");
    statusTd.className = "status-cell";
    addBadge(statusTd, u.status, statusColor);

    const actionsTd = addCell(tr, "");
    if (!isPrimary && u.status !== "Active") {
      addButton(actionsTd, "Approve", "btn-success", function () {
        approveUserById(u.id);
      });
    }
    addButton(actionsTd, "Edit", "", function () {
      fillUserForm({
        id: u.id, code: u.user_code, name: u.name, username: u.username,
        email: u.email, role: u.role, status: u.status, primary: isPrimary
      });
    });

    if (isPrimary) {
      const hint = document.createElement("span");
      hint.className = "hint";
      hint.textContent = " Primary Admin";
      actionsTd.appendChild(hint);
    } else {
      addButton(actionsTd, "Delete", "btn-danger", function () {
        confirmDeleteUser(u.id, u.name + " (" + u.user_code + ")");
      });
    }
    body.appendChild(tr);
  }
}

function fillUserForm(info) {
  document.getElementById("userEditId").value = String(info.id);
  document.getElementById("userName").value = info.name;
  document.getElementById("userUsername").value = info.username;
  document.getElementById("userEmail").value = info.email;
  document.getElementById("userPassword").value = "";
  document.getElementById("userRole").value = info.role;

  const statusActive = document.getElementById("statusActive");
  const statusBlocked = document.getElementById("statusBlocked");
  const roleSelect = document.getElementById("userRole");

  if (info.primary) {
    statusActive.checked = true;
    statusBlocked.checked = false;
    statusBlocked.disabled = true;
    roleSelect.disabled = true;
  } else {
    statusBlocked.disabled = false;
    roleSelect.disabled = false;
    if (info.status === "Blocked") {
      statusBlocked.checked = true;
    } else {
      statusActive.checked = true;
    }
  }

  setText("userFormTitle", "Edit User " + info.code);
  document.getElementById("userSaveButton").value = "Update User";
  clearErrors(["userName", "userUsername", "userEmail", "userPassword", "userRole"]);
  hideMessage("userMessage");
}

async function approveUserById(id) {
  try {
    const res = await postJson("api/users.php", { op: "approve", id: id });
    showMessage("userMessage", res.message || "User account is now Active.", "success");
    loadUsers();
  } catch (err) {
    showMessage("userMessage", err.message, "error");
  }
}

function confirmDeleteUser(id, label) {
  openConfirmModal(label, "Delete this user account?", async function () {
    try {
      const res = await postJson("api/users.php", { op: "delete", id: id });
      showMessage("userMessage", res.message || "User account was deleted.", "info");
      loadUsers();
    } catch (err) {
      showMessage("userMessage", err.message, "error");
    }
  });
}


function ambulanceBadgeColor(status) {
  if (status === "Approved" || status === "Completed") return "green";
  if (status === "Dispatched") return "blue";
  if (status === "Pending") return "orange";
  return "red";
}

function loadAmbulances() {
  const url = "api/ambulances.php?q=" + encodeURIComponent(fieldValue("ambulanceSearch")) +
    "&status=" + encodeURIComponent(fieldValue("ambulanceStatusFilter"));
  loadList("adminAmbulances", url, renderAmbulances, "ambulanceCount");
}

function renderAmbulances(ambulances) {
  const body = document.getElementById("ambulanceTableBody");
  clearNode(body);
  setText("ambulanceCount", "Showing " + plural(ambulances.length, "ambulance request"));

  if (ambulances.length === 0) {
    showEmptyRow(body, 8, "No ambulance requests found.");
    return;
  }

  for (const a of ambulances) {
    const st = a.status || "Pending";
    const tr = document.createElement("tr");
    tr.dataset.id = String(a.id);

    addCell(tr, a.ambulance_code);
    addCell(tr, a.patient_name);
    addCell(tr, a.phone);
    addCell(tr, a.pickup_location);
    addCell(tr, a.ambulance_type);
    addCell(tr, a.request_date + " " + a.request_time);

    const statusTd = addCell(tr, "");
    addBadge(statusTd, st, ambulanceBadgeColor(st));

    const actionsTd = addCell(tr, "");
    if (st === "Pending") {
      addButton(actionsTd, "Approve", "btn-success", function () { advanceAmbulanceById(a.id); });
      addButton(actionsTd, "Cancel", "btn-danger", function () { confirmCancelAmbulance(a.id, a.ambulance_code); });
    } else if (st === "Approved") {
      addButton(actionsTd, "Dispatch", "", function () { advanceAmbulanceById(a.id); });
      addButton(actionsTd, "Cancel", "btn-danger", function () { confirmCancelAmbulance(a.id, a.ambulance_code); });
    } else if (st === "Dispatched") {
      addButton(actionsTd, "Complete", "btn-success", function () { advanceAmbulanceById(a.id); });
    } else {
      const hint = document.createElement("span");
      hint.className = "hint";
      hint.textContent = "No actions";
      actionsTd.appendChild(hint);
    }

    body.appendChild(tr);
  }
}

async function advanceAmbulanceById(id) {
  try {
    const res = await postJson("api/ambulances.php", { op: "advance", id: id });
    showMessage("ambulanceMessage", "Ambulance request updated to " + res.status + ".", "success");
    loadAmbulances();
  } catch (err) {
    showMessage("ambulanceMessage", err.message, "error");
  }
}

function confirmCancelAmbulance(id, label) {
  openConfirmModal(label, "Cancel this ambulance request?", async function () {
    try {
      await postJson("api/ambulances.php", { op: "cancel", id: id });
      showMessage("ambulanceMessage", "Ambulance request cancelled.", "info");
      loadAmbulances();
    } catch (err) {
      showMessage("ambulanceMessage", err.message, "error");
    }
  });
}


function loadReviews() {
  const url = "api/reviews.php?q=" + encodeURIComponent(fieldValue("reviewSearch")) +
    "&rating=" + encodeURIComponent(fieldValue("reviewRatingFilter"));
  loadList("adminReviews", url, renderReviews, "reviewCount");
}

function renderReviews(reviews) {
  const body = document.getElementById("reviewTableBody");
  clearNode(body);
  setText("reviewCount", "Showing " + plural(reviews.length, "review"));

  if (reviews.length === 0) {
    showEmptyRow(body, 8, "No reviews found.");
    return;
  }

  for (const rev of reviews) {
    const st = rev.status || "Pending";
    const tr = document.createElement("tr");
    tr.dataset.id = String(rev.id);

    addCell(tr, rev.review_code);
    addCell(tr, rev.patient_name);
    addCell(tr, rev.doctor_name);
    addCell(tr, rev.rating + " / 5");
    addCell(tr, rev.comment);
    addCell(tr, rev.review_date);

    const statusTd = addCell(tr, "");
    addBadge(statusTd, st, st === "Reviewed" ? "green" : "orange");

    const actionsTd = addCell(tr, "");
    if (st === "Pending") {
      addButton(actionsTd, "Mark Reviewed", "btn-success", function () { markReviewById(rev.id); });
    } else {
      addButton(actionsTd, "Discuss", "btn-secondary", function () {
        prefillMeetingFromReview(rev.doctor_name, rev.review_code, rev.patient_name, rev.comment);
      });
    }
    body.appendChild(tr);
  }
}

async function markReviewById(id) {
  try {
    await postJson("api/reviews.php", { op: "mark_reviewed", id: id });
    showMessage("reviewMessage", "Review marked as Reviewed.", "success");
    loadReviews();
  } catch (err) {
    showMessage("reviewMessage", err.message, "error");
  }
}

function prefillMeetingFromReview(doctor, code, patient, comment) {
  document.getElementById("meetingDoctor").value = doctor;
  document.getElementById("meetingSubject").value = "Discuss Review " + code + " (" + patient + ")";
  document.getElementById("meetingMessage").value = "Patient feedback to discuss: " + comment;
  document.getElementById("meetingSubject").focus();
}

function confirmDeleteMeeting(id, label, rowEl) {
  openConfirmModal(label, "Cancel this scheduled meeting?", async function () {
    try {
      await postJson("api/meetings.php", { id: id });
      if (rowEl) {
        rowEl.remove();
      }
      const tbody = document.getElementById("meetingTableBody");
      if (tbody && tbody.children.length === 0) {
        showEmptyRow(tbody, 5, "No scheduled meetings.");
      }
      showMessage("reviewMessage", "Meeting cancelled.", "info");
    } catch (err) {
      showMessage("reviewMessage", err.message, "error");
    }
  });
}


function validateAdminUserForm() {
  clearErrors(["userName", "userUsername", "userEmail", "userPassword", "userRole"]);
  let isValid = true;
  const editId = Number(fieldValue("userEditId"));

  const name = fieldValue("userName");
  if (!isLengthBetween(name, 3, 100) || !isValidName(name)) {
    showError("userName", "Full name must be 3 to 100 letters.");
    isValid = false;
  }

  if (!/^[a-zA-Z0-9_.@-]{4,100}$/.test(fieldValue("userUsername"))) {
    showError("userUsername", "Username must be 4 to 100 valid characters without spaces.");
    isValid = false;
  }

  if (!isValidEmail(fieldValue("userEmail"))) {
    showError("userEmail", "Please enter a valid email address.");
    isValid = false;
  }

  const pw = rawValue("userPassword");
  if ((editId === 0 || pw !== "") && (pw.length < 8 || !/\d/.test(pw))) {
    showError("userPassword", "Password must be at least 8 characters with a digit.");
    isValid = false;
  }

  if (fieldValue("userRole") === "") {
    showError("userRole", "Please choose a valid role.");
    isValid = false;
  }

  return isValid;
}

function validateAdminAmbulanceForm() {
  clearErrors(["ambulancePatient", "ambulancePhone", "ambulanceLocation", "ambulanceDestination", "ambulanceType", "ambulanceDate", "ambulanceTime"]);
  let isValid = true;

  const pat = fieldValue("ambulancePatient");
  if (!isLengthBetween(pat, 3, 100) || !isValidName(pat)) {
    showError("ambulancePatient", "Patient name must be 3 to 100 letters.");
    isValid = false;
  }
  if (!isValidPhone(fieldValue("ambulancePhone"))) {
    showError("ambulancePhone", "Enter a valid 11-digit Bangladeshi mobile number (01XXXXXXXXX).");
    isValid = false;
  }
  if (!isLengthBetween(fieldValue("ambulanceLocation"), 4, 250)) {
    showError("ambulanceLocation", "Pickup location is required (4 to 250 characters).");
    isValid = false;
  }
  if (!isLengthBetween(fieldValue("ambulanceDestination"), 3, 200)) {
    showError("ambulanceDestination", "Destination is required.");
    isValid = false;
  }
  if (fieldValue("ambulanceType") === "") {
    showError("ambulanceType", "Please select a valid ambulance type.");
    isValid = false;
  }
  if (fieldValue("ambulanceDate") === "") {
    showError("ambulanceDate", "Please select a date.");
    isValid = false;
  }
  if (fieldValue("ambulanceTime") === "") {
    showError("ambulanceTime", "Please select a time.");
    isValid = false;
  }
  return isValid;
}

function validateMeetingForm() {
  clearErrors(["meetingDoctor", "meetingSubject", "meetingDate", "meetingTime", "meetingMessage"]);
  let isValid = true;

  if (fieldValue("meetingDoctor") === "") {
    showError("meetingDoctor", "Please select a doctor.");
    isValid = false;
  }
  if (!isLengthBetween(fieldValue("meetingSubject"), 3, 200)) {
    showError("meetingSubject", "Meeting subject must be 3 to 200 characters.");
    isValid = false;
  }
  if (fieldValue("meetingDate") === "") {
    showError("meetingDate", "Please select a meeting date.");
    isValid = false;
  }
  if (fieldValue("meetingTime") === "") {
    showError("meetingTime", "Please select a meeting time.");
    isValid = false;
  }
  if (!isLengthBetween(fieldValue("meetingMessage"), 5, 500)) {
    showError("meetingMessage", "Please enter meeting details (5 to 500 characters).");
    isValid = false;
  }
  return isValid;
}


document.addEventListener("DOMContentLoaded", function () {
  const refreshBtn = document.getElementById("refreshStatsBtn");
  if (refreshBtn) refreshBtn.addEventListener("click", refreshStatistics);

  const logTypeFilter = document.getElementById("logTypeFilter");
  const logUserFilter = document.getElementById("logUserFilter");
  const clearLogBtn = document.getElementById("clearLogBtn");
  if (logTypeFilter) logTypeFilter.addEventListener("change", loadActivityLog);
  if (logUserFilter) logUserFilter.addEventListener("change", loadActivityLog);
  if (clearLogBtn) clearLogBtn.addEventListener("click", confirmClearActivityLog);

  const userSearch = document.getElementById("userSearch");
  const userRoleFilter = document.getElementById("userRoleFilter");
  const userStatusFilter = document.getElementById("userStatusFilter");
  if (userSearch) userSearch.addEventListener("keyup", loadUsers);
  if (userRoleFilter) userRoleFilter.addEventListener("change", loadUsers);
  if (userStatusFilter) userStatusFilter.addEventListener("change", loadUsers);

  const userTbody = document.getElementById("userTableBody");
  if (userTbody) {
    userTbody.addEventListener("click", function (e) {
      const btn = e.target.closest("button");
      if (!btn) return;
      if (btn.classList.contains("edit-user")) {
        fillUserForm({
          id: btn.dataset.id, code: btn.dataset.code, name: btn.dataset.name,
          username: btn.dataset.username, email: btn.dataset.email, role: btn.dataset.role,
          status: btn.dataset.status, primary: btn.dataset.primary === "1"
        });
      } else if (btn.classList.contains("approve-user")) {
        approveUserById(Number(btn.dataset.id));
      } else if (btn.classList.contains("delete-user")) {
        confirmDeleteUser(Number(btn.dataset.id), btn.dataset.label || "User #" + btn.dataset.id);
      }
    });
  }

  const ambSearch = document.getElementById("ambulanceSearch");
  const ambFilter = document.getElementById("ambulanceStatusFilter");
  if (ambSearch) ambSearch.addEventListener("keyup", loadAmbulances);
  if (ambFilter) ambFilter.addEventListener("change", loadAmbulances);

  const ambTbody = document.getElementById("ambulanceTableBody");
  if (ambTbody) {
    ambTbody.addEventListener("click", function (e) {
      const btn = e.target.closest("button");
      if (!btn) return;
      if (btn.classList.contains("advance-ambulance")) {
        advanceAmbulanceById(Number(btn.dataset.id));
      } else if (btn.classList.contains("cancel-ambulance")) {
        confirmCancelAmbulance(Number(btn.dataset.id), btn.dataset.label || "Ambulance #" + btn.dataset.id);
      }
    });
  }

  const revSearch = document.getElementById("reviewSearch");
  const revFilter = document.getElementById("reviewRatingFilter");
  if (revSearch) revSearch.addEventListener("keyup", loadReviews);
  if (revFilter) revFilter.addEventListener("change", loadReviews);

  const revTbody = document.getElementById("reviewTableBody");
  if (revTbody) {
    revTbody.addEventListener("click", function (e) {
      const btn = e.target.closest("button");
      if (!btn) return;
      if (btn.classList.contains("mark-review")) {
        markReviewById(Number(btn.dataset.id));
      } else if (btn.classList.contains("discuss-review")) {
        prefillMeetingFromReview(btn.dataset.doctor, btn.dataset.code, btn.dataset.patient, btn.dataset.comment);
      }
    });
  }

  const mtgTbody = document.getElementById("meetingTableBody");
  if (mtgTbody) {
    mtgTbody.addEventListener("click", function (e) {
      const btn = e.target.closest("button.delete-meeting");
      if (!btn) return;
      confirmDeleteMeeting(Number(btn.dataset.id), btn.dataset.label || "Meeting #" + btn.dataset.id, btn.closest("tr"));
    });
  }
});
