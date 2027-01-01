<?php require __DIR__ . "/../layouts/header.php"; ?>

<nav class="topnav">
    <button type="button" id="nav-statsSection" onclick="showSection('statsSection')">Statistics</button>
    <button type="button" id="nav-usersSection" onclick="showSection('usersSection')">Manage Users</button>
    <button type="button" id="nav-ambulanceSection" onclick="showSection('ambulanceSection')">Ambulance Service</button>
    <button type="button" id="nav-reviewsSection" onclick="showSection('reviewsSection')">Doctor Reviews</button>
</nav>

<main class="container" data-initial-section="<?= htmlspecialchars($activeSection) ?>">

    <section id="statsSection" class="page-section">
        <h1 class="page-title">Hospital Statistics Report</h1>
        <p class="page-subtitle">Live MySQL summary of hospital users, appointments, revenue and services.</p>

        <div id="statsMessage" class="message"></div>

        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-number" id="statPatients"><?= (int) $stats["patients"] ?></div>
                <div class="stat-label">Total Patients</div>
            </div>
            <div class="stat-card">
                <div class="stat-number" id="statDoctors"><?= (int) $stats["doctors"] ?></div>
                <div class="stat-label">Total Doctors</div>
            </div>
            <div class="stat-card">
                <div class="stat-number" id="statReceptionists"><?= (int) $stats["receptionists"] ?></div>
                <div class="stat-label">Receptionists</div>
            </div>
            <div class="stat-card">
                <div class="stat-number" id="statActiveUsers"><?= (int) $stats["active_users"] ?></div>
                <div class="stat-label">Active Accounts</div>
            </div>
            <div class="stat-card">
                <div class="stat-number" id="statAppointments"><?= (int) $stats["appointments"] ?></div>
                <div class="stat-label">Total Appointments</div>
            </div>
            <div class="stat-card">
                <div class="stat-number" id="statPendingAppts"><?= (int) $stats["pending_appts"] ?></div>
                <div class="stat-label">Pending / Scheduled</div>
            </div>
            <div class="stat-card">
                <div class="stat-number" id="statAmbulances"><?= (int) $stats["ambulances"] ?></div>
                <div class="stat-label">Ambulance Requests</div>
            </div>
            <div class="stat-card">
                <div class="stat-number" id="statRevenuePaid"><?= number_format((float) $stats["revenue_paid"], 0) ?> Tk
                </div>
                <div class="stat-label">Collected Revenue</div>
            </div>
        </div>

        <div class="row">
            <div class="col">
                <div class="card">
                    <h3>Users by Role</h3>
                    <div id="roleChartBody">
                        <?php
              $totalUsers = 0;
              foreach ($stats["by_role"] as $item) {
                  $totalUsers += (int) $item["total"];
              }
              ?>
                        <?php if ($totalUsers === 0): ?>
                        <p class="hint">No data available.</p>
                        <?php else: ?>
                        <?php foreach ($stats["by_role"] as $item): ?>
                        <?php $pct = (int) round(($item["total"] / $totalUsers) * 100); ?>
                        <div class="bar-row">
                            <div class="bar-label"><?= htmlspecialchars($item["name"]) ?></div>
                            <div class="bar-track">
                                <div class="bar-fill" data-width="<?= $pct ?>"></div>
                            </div>
                            <div class="bar-value"><?= (int) $item["total"] ?></div>
                        </div>
                        <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <div class="col">
                <div class="card">
                    <h3>Appointment Overview</h3>
                    <div id="appointmentChartBody">
                        <?php
              $totalAppts = 0;
              foreach ($stats["by_appointment"] as $item) {
                  $totalAppts += (int) $item["total"];
              }
              ?>
                        <?php if ($totalAppts === 0): ?>
                        <p class="hint">No data available.</p>
                        <?php else: ?>
                        <?php foreach ($stats["by_appointment"] as $item): ?>
                        <?php $pct = (int) round(($item["total"] / $totalAppts) * 100); ?>
                        <div class="bar-row">
                            <div class="bar-label"><?= htmlspecialchars($item["name"]) ?></div>
                            <div class="bar-track">
                                <div class="bar-fill" data-width="<?= $pct ?>"></div>
                            </div>
                            <div class="bar-value"><?= (int) $item["total"] ?></div>
                        </div>
                        <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <h3>Recent Activity</h3>
            <div class="search-bar">
                <select id="logTypeFilter" aria-label="Filter by activity type">
                    <option value="">All Activity Types</option>
                    <?php foreach (LOG_TYPES as $t): ?>
                    <option value="<?= htmlspecialchars($t) ?>"><?= htmlspecialchars($t) ?></option>
                    <?php endforeach; ?>
                </select>
                <select id="logUserFilter" aria-label="Filter by user">
                    <option value="">All Users</option>
                    <?php foreach ($logUsernames as $uName): ?>
                    <option value="<?= htmlspecialchars($uName) ?>"><?= htmlspecialchars($uName) ?></option>
                    <?php endforeach; ?>
                </select>
                <button type="button" id="clearLogBtn" class="btn btn-danger">Clear Log</button>
            </div>
            <p class="result-count" id="logCount">Showing <?= plural(count($logEntries), "entry") ?></p>
            <div class="notice-board" id="activityLogBoard">
                <?php if (count($logEntries) === 0): ?>
                <p class="empty-row">No activity logged yet.</p>
                <?php else: ?>
                <?php foreach ($logEntries as $entry): ?>
                <div class="log-item">
                    <div class="log-item-head">
                        <div>
                            <span class="badge blue"><?= htmlspecialchars($entry["activity_type"]) ?></span>
                            <strong><?= htmlspecialchars($entry["username"]) ?></strong>
                        </div>
                        <span class="log-time"><?= htmlspecialchars(showDateTime($entry["created_at"])) ?></span>
                    </div>
                    <p><?= htmlspecialchars($entry["message"]) ?></p>
                </div>
                <?php endforeach; ?>
                <?php endif; ?>
            </div>
            <div class="toolbar-inline">
                <button type="button" id="refreshStatsBtn" class="btn">Refresh Report (AJAX)</button>
                <span class="hint" id="statsGeneratedAt">Updated: <?= htmlspecialchars($stats["generated_at"]) ?></span>
            </div>
        </div>
    </section>

    <section id="usersSection" class="page-section">
        <h2 class="page-title">Manage Users</h2>
        <p class="page-subtitle">Create, update, approve, block, delete and search accounts of all roles.</p>

        <?php
      $userMsgText = $userErrorBanner !== "" ? $userErrorBanner : ($activeSection === "usersSection" ? $flashMessage : "");
      $userMsgType = $userErrorBanner !== "" ? "error" : $flashType;
      ?>
        <div id="userMessage"
            class="message <?= htmlspecialchars($userMsgType) ?><?= $userMsgText !== "" ? " show" : "" ?>">
            <?= htmlspecialchars($userMsgText) ?>
        </div>

        <div class="row">
            <div class="col">
                <div class="card">
                    <h3 id="userFormTitle"><?= (int) $userForm["id"] > 0 ? "Edit User" : "Add New Staff Account" ?></h3>
                    <form id="userForm" action="index.php?action=admin_save_user" method="post"
                        onsubmit="return validateAdminUserForm()" novalidate>
                        <input type="hidden" name="csrf" value="<?= htmlspecialchars(csrfToken()) ?>">
                        <input type="hidden" id="userEditId" name="userEditId" value="<?= (int) $userForm["id"] ?>">
                        <fieldset>
                            <legend>User Details</legend>
                            <table class="form-table">
                                <tr>
                                    <td><label for="userName">Full Name: *</label></td>
                                    <td>
                                        <input type="text" id="userName" name="userName" placeholder="e.g. Nadia Islam"
                                            value="<?= htmlspecialchars($userForm["name"]) ?>">
                                        <span class="error"
                                            id="userNameError"><?= htmlspecialchars($userErrors["name"] ?? "") ?></span>
                                    </td>
                                </tr>
                                <tr>
                                    <td><label for="userUsername">Username: *</label></td>
                                    <td>
                                        <input type="text" id="userUsername" name="userUsername"
                                            placeholder="At least 4 characters"
                                            value="<?= htmlspecialchars($userForm["username"]) ?>">
                                        <span class="error"
                                            id="userUsernameError"><?= htmlspecialchars($userErrors["username"] ?? "") ?></span>
                                    </td>
                                </tr>
                                <tr>
                                    <td><label for="userEmail">Email: *</label></td>
                                    <td>
                                        <input type="email" id="userEmail" name="userEmail"
                                            placeholder="name@example.com"
                                            value="<?= htmlspecialchars($userForm["email"]) ?>">
                                        <span class="error"
                                            id="userEmailError"><?= htmlspecialchars($userErrors["email"] ?? "") ?></span>
                                    </td>
                                </tr>
                                <tr>
                                    <td><label for="userPassword">Password:</label></td>
                                    <td>
                                        <input type="password" id="userPassword" name="userPassword"
                                            placeholder="At least 8 characters with a digit">
                                        <span class="error"
                                            id="userPasswordError"><?= htmlspecialchars($userErrors["password"] ?? "") ?></span>
                                    </td>
                                </tr>
                                <tr>
                                    <td><label for="userRole">Role: *</label></td>
                                    <td>
                                        <select id="userRole" name="userRole">
                                            <option value="">-- Select Role --</option>
                                            <?php foreach (USER_ROLES as $r): ?>
                                            <option value="<?= htmlspecialchars($r) ?>"
                                                <?= $userForm["role"] === $r ? "selected" : "" ?>>
                                                <?= htmlspecialchars($r) ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                        <span class="error"
                                            id="userRoleError"><?= htmlspecialchars($userErrors["role"] ?? "") ?></span>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Status:</td>
                                    <td>
                                        <label class="option-label">
                                            <input type="radio" id="statusActive" name="userStatus" value="Active"
                                                <?= $userForm["status"] !== "Blocked" ? "checked" : "" ?>> Active
                                        </label>
                                        <label class="option-label">
                                            <input type="radio" id="statusBlocked" name="userStatus" value="Blocked"
                                                <?= $userForm["status"] === "Blocked" ? "checked" : "" ?>> Blocked
                                        </label>
                                    </td>
                                </tr>
                            </table>
                        </fieldset>
                        <input type="submit" id="userSaveButton" class="btn"
                            value="<?= (int) $userForm["id"] > 0 ? "Update User" : "Add Staff Account" ?>">
                        <button type="button" class="btn btn-secondary" onclick="resetUserForm()">Cancel</button>
                    </form>
                </div>
            </div>

            <div class="col-wide">
                <div class="card">
                    <h3>All Hospital Users</h3>
                    <div class="search-bar">
                        <input type="text" id="userSearch" placeholder="Search by name, username or email...">
                        <select id="userRoleFilter">
                            <option value="All">All Roles</option>
                            <?php foreach (USER_ROLES as $r): ?>
                            <option value="<?= htmlspecialchars($r) ?>"><?= htmlspecialchars($r) ?></option>
                            <?php endforeach; ?>
                        </select>
                        <select id="userStatusFilter">
                            <option value="All">Any Status</option>
                            <?php foreach (USER_STATUSES as $st): ?>
                            <option value="<?= htmlspecialchars($st) ?>"><?= htmlspecialchars($st) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <p class="result-count" id="userCount">Showing <?= plural(count($users), "user") ?></p>
                    <div class="table-wrapper">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Name</th>
                                    <th>Username</th>
                                    <th>Role</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody id="userTableBody">
                                <?php foreach ($users as $u): ?>
                                <?php
                    $isPrimary = isPrimaryAdmin($u);
                    $statusColor = $u["status"] === "Active" ? "green" : ($u["status"] === "Pending" ? "orange" : "red");
                    ?>
                                <tr data-id="<?= (int) $u["id"] ?>">
                                    <td><?= htmlspecialchars($u["user_code"]) ?></td>
                                    <td>
                                        <strong><?= htmlspecialchars($u["name"]) ?></strong><br>
                                        <span class="hint"><?= htmlspecialchars($u["email"]) ?></span>
                                    </td>
                                    <td><?= htmlspecialchars($u["username"]) ?></td>
                                    <td><span
                                            class="badge <?= htmlspecialchars(strtolower($u["role"])) ?>"><?= htmlspecialchars($u["role"]) ?></span>
                                    </td>
                                    <td class="status-cell"><span
                                            class="badge <?= $statusColor ?>"><?= htmlspecialchars($u["status"]) ?></span>
                                    </td>
                                    <td>
                                        <?php if (!$isPrimary && $u["status"] !== "Active"): ?>
                                        <button type="button" class="btn btn-small btn-success approve-user"
                                            data-id="<?= (int) $u["id"] ?>">Approve</button>
                                        <?php endif; ?>
                                        <button type="button" class="btn btn-small edit-user"
                                            data-id="<?= (int) $u["id"] ?>"
                                            data-code="<?= htmlspecialchars($u["user_code"]) ?>"
                                            data-name="<?= htmlspecialchars($u["name"]) ?>"
                                            data-username="<?= htmlspecialchars($u["username"]) ?>"
                                            data-email="<?= htmlspecialchars($u["email"]) ?>"
                                            data-role="<?= htmlspecialchars($u["role"]) ?>"
                                            data-status="<?= htmlspecialchars($u["status"]) ?>"
                                            data-primary="<?= $isPrimary ? "1" : "0" ?>">Edit</button>
                                        <?php if ($isPrimary): ?>
                                        <span class="hint">Primary Admin</span>
                                        <?php else: ?>
                                        <button type="button" class="btn btn-small btn-danger delete-user"
                                            data-id="<?= (int) $u["id"] ?>"
                                            data-label="<?= htmlspecialchars($u["name"] . " (" . $u["user_code"] . ")") ?>">Delete</button>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="ambulanceSection" class="page-section">
        <h2 class="page-title">Ambulance Service Management</h2>
        <p class="page-subtitle">Manage ambulance requests and arrange emergency transportation for patients.</p>

        <div id="ambulanceMessage"
            class="message <?= htmlspecialchars($flashType) ?><?= ($activeSection === "ambulanceSection" && $flashMessage !== "") ? " show" : "" ?>">
            <?= htmlspecialchars($activeSection === "ambulanceSection" ? $flashMessage : "") ?>
        </div>

        <div class="card">
            <h3>Ambulance Requests</h3>
            <div class="search-bar">
                <input type="text" id="ambulanceSearch" placeholder="Search patient or location...">
                <select id="ambulanceStatusFilter">
                    <option value="All">All Statuses</option>
                    <option value="Pending">Pending</option>
                    <option value="Approved">Approved</option>
                    <option value="Dispatched">Dispatched</option>
                    <option value="Completed">Completed</option>
                    <option value="Cancelled">Cancelled</option>
                </select>
            </div>
            <p class="result-count" id="ambulanceCount">Showing <?= plural(count($ambulances), "ambulance request") ?>
            </p>
            <div class="table-wrapper">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Patient</th>
                            <th>Phone</th>
                            <th>Pickup Location</th>
                            <th>Type</th>
                            <th>Date &amp; Time</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody id="ambulanceTableBody">
                        <?php if (count($ambulances) === 0): ?>
                        <tr>
                            <td colspan="8" class="empty-row">No ambulance requests found.</td>
                        </tr>
                        <?php else: ?>
                        <?php foreach ($ambulances as $a): ?>
                        <?php
                  $st = $a["status"];
                  $ambColor = ($st === "Approved" || $st === "Completed") ? "green" : ($st === "Dispatched" ? "blue" : ($st === "Pending" ? "orange" : "red"));
                  ?>
                        <tr data-id="<?= (int) $a["id"] ?>">
                            <td><?= htmlspecialchars($a["ambulance_code"]) ?></td>
                            <td><?= htmlspecialchars($a["patient_name"]) ?></td>
                            <td><?= htmlspecialchars($a["phone"]) ?></td>
                            <td><?= htmlspecialchars($a["pickup_location"]) ?></td>
                            <td><?= htmlspecialchars($a["ambulance_type"]) ?></td>
                            <td><?= htmlspecialchars($a["request_date"] . " " . $a["request_time"]) ?></td>
                            <td><span class="badge <?= $ambColor ?>"><?= htmlspecialchars($st) ?></span></td>
                            <td>
                                <?php if ($st === "Pending"): ?>
                                <button type="button" class="btn btn-small btn-success advance-ambulance"
                                    data-id="<?= (int) $a["id"] ?>">Approve</button>
                                <button type="button" class="btn btn-small btn-danger cancel-ambulance"
                                    data-id="<?= (int) $a["id"] ?>"
                                    data-label="<?= htmlspecialchars($a["ambulance_code"]) ?>">Cancel</button>
                                <?php elseif ($st === "Approved"): ?>
                                <button type="button" class="btn btn-small advance-ambulance"
                                    data-id="<?= (int) $a["id"] ?>">Dispatch</button>
                                <button type="button" class="btn btn-small btn-danger cancel-ambulance"
                                    data-id="<?= (int) $a["id"] ?>"
                                    data-label="<?= htmlspecialchars($a["ambulance_code"]) ?>">Cancel</button>
                                <?php elseif ($st === "Dispatched"): ?>
                                <button type="button" class="btn btn-small btn-success advance-ambulance"
                                    data-id="<?= (int) $a["id"] ?>">Complete</button>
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

        <div class="row">
            <div class="col">
                <div class="card">
                    <h3>Book an Ambulance</h3>
                    <form id="ambulanceForm" action="index.php?action=admin_save_ambulance" method="post"
                        onsubmit="return validateAdminAmbulanceForm()" novalidate>
                        <input type="hidden" name="csrf" value="<?= htmlspecialchars(csrfToken()) ?>">
                        <fieldset>
                            <legend>Patient and Emergency Details</legend>
                            <table class="form-table">
                                <tr>
                                    <td><label for="ambulancePatient">Patient Name: *</label></td>
                                    <td>
                                        <input type="text" id="ambulancePatient" name="ambulancePatient"
                                            placeholder="Enter patient name"
                                            value="<?= htmlspecialchars($ambulanceForm["patient_name"]) ?>">
                                        <span class="error"
                                            id="ambulancePatientError"><?= htmlspecialchars($ambulanceErrors["patient_name"] ?? "") ?></span>
                                    </td>
                                </tr>
                                <tr>
                                    <td><label for="ambulancePhone">Phone Number: *</label></td>
                                    <td>
                                        <input type="tel" id="ambulancePhone" name="ambulancePhone"
                                            placeholder="01XXXXXXXXX"
                                            value="<?= htmlspecialchars($ambulanceForm["phone"]) ?>">
                                        <span class="error"
                                            id="ambulancePhoneError"><?= htmlspecialchars($ambulanceErrors["phone"] ?? "") ?></span>
                                    </td>
                                </tr>
                                <tr>
                                    <td><label for="ambulanceLocation">Pickup Location: *</label></td>
                                    <td>
                                        <textarea id="ambulanceLocation" name="ambulanceLocation"
                                            placeholder="Enter pickup address"
                                            rows="3"><?= htmlspecialchars($ambulanceForm["pickup_location"]) ?></textarea>
                                        <span class="error"
                                            id="ambulanceLocationError"><?= htmlspecialchars($ambulanceErrors["pickup_location"] ?? "") ?></span>
                                    </td>
                                </tr>
                                <tr>
                                    <td><label for="ambulanceDestination">Destination: *</label></td>
                                    <td>
                                        <input type="text" id="ambulanceDestination" name="ambulanceDestination"
                                            placeholder="Hospital / destination"
                                            value="<?= htmlspecialchars($ambulanceForm["destination"]) ?>">
                                        <span class="error"
                                            id="ambulanceDestinationError"><?= htmlspecialchars($ambulanceErrors["destination"] ?? "") ?></span>
                                    </td>
                                </tr>
                                <tr>
                                    <td><label for="ambulanceType">Ambulance Type: *</label></td>
                                    <td>
                                        <select id="ambulanceType" name="ambulanceType">
                                            <option value="">Select Type</option>
                                            <?php foreach (["General" => "General Ambulance", "AC" => "AC Ambulance", "ICU" => "ICU Ambulance"] as $val => $label): ?>
                                            <option value="<?= htmlspecialchars($val) ?>"
                                                <?= $ambulanceForm["ambulance_type"] === $val ? "selected" : "" ?>>
                                                <?= htmlspecialchars($label) ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                        <span class="error"
                                            id="ambulanceTypeError"><?= htmlspecialchars($ambulanceErrors["ambulance_type"] ?? "") ?></span>
                                    </td>
                                </tr>
                                <tr>
                                    <td><label for="ambulanceDate">Date: *</label></td>
                                    <td>
                                        <input type="date" id="ambulanceDate" name="ambulanceDate"
                                            value="<?= htmlspecialchars($ambulanceForm["request_date"]) ?>">
                                        <span class="error"
                                            id="ambulanceDateError"><?= htmlspecialchars($ambulanceErrors["request_date"] ?? "") ?></span>
                                    </td>
                                </tr>
                                <tr>
                                    <td><label for="ambulanceTime">Time: *</label></td>
                                    <td>
                                        <input type="time" id="ambulanceTime" name="ambulanceTime"
                                            value="<?= htmlspecialchars($ambulanceForm["request_time"]) ?>">
                                        <span class="error"
                                            id="ambulanceTimeError"><?= htmlspecialchars($ambulanceErrors["request_time"] ?? "") ?></span>
                                    </td>
                                </tr>
                            </table>
                        </fieldset>
                        <input type="submit" class="btn" value="Book Ambulance">
                        <button type="button" class="btn btn-secondary"
                            onclick="document.getElementById('ambulanceForm').reset()">Cancel</button>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <section id="reviewsSection" class="page-section">
        <h2 class="page-title">Doctor Ratings and Reviews</h2>
        <p class="page-subtitle">Monitor patient feedback and arrange meetings with doctors.</p>

        <div id="reviewMessage"
            class="message <?= htmlspecialchars($flashType) ?><?= ($activeSection === "reviewsSection" && $flashMessage !== "") ? " show" : "" ?>">
            <?= htmlspecialchars($activeSection === "reviewsSection" ? $flashMessage : "") ?>
        </div>

        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-number"><?= (int) $stats["reviews"] ?></div>
                <div class="stat-label">Total Reviews</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?= htmlspecialchars($stats["avg_rating"]) ?></div>
                <div class="stat-label">Average Rating</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?= (int) $stats["reviews_discuss"] ?></div>
                <div class="stat-label">Reviews to Discuss</div>
            </div>
        </div>

        <div class="card">
            <h3>Patient Feedback</h3>
            <div class="search-bar">
                <input type="text" id="reviewSearch" placeholder="Search doctor or patient...">
                <select id="reviewRatingFilter">
                    <option value="All">All Ratings</option>
                    <option value="5">5 Stars</option>
                    <option value="4">4 Stars</option>
                    <option value="3">3 Stars</option>
                    <option value="2">2 Stars</option>
                    <option value="1">1 Star</option>
                </select>
            </div>
            <p class="result-count" id="reviewCount">Showing <?= plural(count($reviews), "review") ?></p>
            <div class="table-wrapper">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Patient</th>
                            <th>Doctor</th>
                            <th>Rating</th>
                            <th>Review</th>
                            <th>Date</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody id="reviewTableBody">
                        <?php if (count($reviews) === 0): ?>
                        <tr>
                            <td colspan="8" class="empty-row">No reviews found.</td>
                        </tr>
                        <?php else: ?>
                        <?php foreach ($reviews as $rev): ?>
                        <?php $revColor = $rev["status"] === "Reviewed" ? "green" : "orange"; ?>
                        <tr data-id="<?= (int) $rev["id"] ?>">
                            <td><?= htmlspecialchars($rev["review_code"]) ?></td>
                            <td><?= htmlspecialchars($rev["patient_name"]) ?></td>
                            <td><?= htmlspecialchars($rev["doctor_name"]) ?></td>
                            <td><?= (int) $rev["rating"] ?> / 5</td>
                            <td><?= htmlspecialchars($rev["comment"]) ?></td>
                            <td><?= htmlspecialchars($rev["review_date"]) ?></td>
                            <td><span class="badge <?= $revColor ?>"><?= htmlspecialchars($rev["status"]) ?></span></td>
                            <td>
                                <?php if ($rev["status"] === "Pending"): ?>
                                <button type="button" class="btn btn-small btn-success mark-review"
                                    data-id="<?= (int) $rev["id"] ?>">Mark Reviewed</button>
                                <?php else: ?>
                                <button type="button" class="btn btn-small btn-secondary discuss-review"
                                    data-code="<?= htmlspecialchars($rev["review_code"]) ?>"
                                    data-patient="<?= htmlspecialchars($rev["patient_name"]) ?>"
                                    data-doctor="<?= htmlspecialchars($rev["doctor_name"]) ?>"
                                    data-comment="<?= htmlspecialchars($rev["comment"]) ?>">Discuss</button>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="row">
            <div class="col">
                <div class="card">
                    <h3>Arrange Meeting with Doctor</h3>
                    <form id="meetingForm" action="index.php?action=admin_save_meeting" method="post"
                        onsubmit="return validateMeetingForm()" novalidate>
                        <input type="hidden" name="csrf" value="<?= htmlspecialchars(csrfToken()) ?>">
                        <fieldset>
                            <legend>Meeting Details</legend>
                            <table class="form-table">
                                <tr>
                                    <td><label for="meetingDoctor">Select Doctor: *</label></td>
                                    <td>
                                        <select id="meetingDoctor" name="meetingDoctor">
                                            <option value="">Select Doctor</option>
                                            <?php foreach ($doctors as $doc): ?>
                                            <option value="<?= htmlspecialchars($doc["name"]) ?>"
                                                <?= $meetingForm["doctor_name"] === $doc["name"] ? "selected" : "" ?>>
                                                <?= htmlspecialchars($doc["name"] . " - " . ($doc["specialization"] ?? "General Medicine")) ?>
                                            </option>
                                            <?php endforeach; ?>
                                        </select>
                                        <span class="error"
                                            id="meetingDoctorError"><?= htmlspecialchars($meetingErrors["doctor_name"] ?? "") ?></span>
                                    </td>
                                </tr>
                                <tr>
                                    <td><label for="meetingSubject">Meeting Subject: *</label></td>
                                    <td>
                                        <input type="text" id="meetingSubject" name="meetingSubject"
                                            placeholder="e.g. Patient feedback discussion"
                                            value="<?= htmlspecialchars($meetingForm["subject"]) ?>">
                                        <span class="error"
                                            id="meetingSubjectError"><?= htmlspecialchars($meetingErrors["subject"] ?? "") ?></span>
                                    </td>
                                </tr>
                                <tr>
                                    <td><label for="meetingDate">Meeting Date: *</label></td>
                                    <td>
                                        <input type="date" id="meetingDate" name="meetingDate"
                                            value="<?= htmlspecialchars($meetingForm["meeting_date"]) ?>">
                                        <span class="error"
                                            id="meetingDateError"><?= htmlspecialchars($meetingErrors["meeting_date"] ?? "") ?></span>
                                    </td>
                                </tr>
                                <tr>
                                    <td><label for="meetingTime">Meeting Time: *</label></td>
                                    <td>
                                        <input type="time" id="meetingTime" name="meetingTime"
                                            value="<?= htmlspecialchars($meetingForm["meeting_time"]) ?>">
                                        <span class="error"
                                            id="meetingTimeError"><?= htmlspecialchars($meetingErrors["meeting_time"] ?? "") ?></span>
                                    </td>
                                </tr>
                                <tr>
                                    <td><label for="meetingMessage">Message: *</label></td>
                                    <td>
                                        <textarea id="meetingMessage" name="meetingMessage" rows="3"
                                            placeholder="Meeting details..."><?= htmlspecialchars($meetingForm["message"]) ?></textarea>
                                        <span class="error"
                                            id="meetingMessageError"><?= htmlspecialchars($meetingErrors["message"] ?? "") ?></span>
                                    </td>
                                </tr>
                            </table>
                        </fieldset>
                        <input type="submit" class="btn" value="Schedule Meeting">
                    </form>
                </div>
            </div>

            <div class="col">
                <div class="card">
                    <h3>Scheduled Doctor Meetings</h3>
                    <div class="table-wrapper">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>Doctor</th>
                                    <th>Subject</th>
                                    <th>Date</th>
                                    <th>Time</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody id="meetingTableBody">
                                <?php if (count($meetings) === 0): ?>
                                <tr>
                                    <td colspan="5" class="empty-row">No scheduled meetings.</td>
                                </tr>
                                <?php else: ?>
                                <?php foreach ($meetings as $m): ?>
                                <tr data-id="<?= (int) $m["id"] ?>">
                                    <td><?= htmlspecialchars($m["doctor_name"]) ?></td>
                                    <td>
                                        <strong><?= htmlspecialchars($m["subject"]) ?></strong><br>
                                        <span class="hint"><?= htmlspecialchars($m["message"]) ?></span>
                                    </td>
                                    <td><?= htmlspecialchars($m["meeting_date"]) ?></td>
                                    <td><?= htmlspecialchars($m["meeting_time"]) ?></td>
                                    <td>
                                        <button type="button" class="btn btn-small btn-danger delete-meeting"
                                            data-id="<?= (int) $m["id"] ?>"
                                            data-label="<?= htmlspecialchars($m["subject"] . " (" . $m["doctor_name"] . ")") ?>">Cancel</button>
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