<?php require __DIR__ . "/../layouts/header.php"; ?>

<nav class="topnav">
    <a href="index.php">Home</a>
    <a href="index.php#about">About Us</a>
    <a href="index.php#doctors">Doctors</a>
    <a href="index.php#services">Services</a>
    <a href="index.php#hours">Opening Hours</a>
    <a href="index.php#contact">Contact Us</a>
</nav>

<main class="container">
    <section class="home-section">
        <div class="section-heading">
            <h1 id="registerHeading">Account Registration</h1>
            <p id="registerSubtitle">Select your role to create your CareNest Hospital account. Fields with * are
                required.</p>
        </div>

        <div class="card register-box">
            <?php if (count($errors) > 0): ?>
            <div class="message error show">Please correct the marked fields and re-enter your password.</div>
            <?php endif; ?>

            <form id="registerForm" action="index.php?action=register" method="post"
                onsubmit="return validateRegisterForm()" novalidate>
                <input type="hidden" name="csrf" value="<?= htmlspecialchars(csrfToken()) ?>">

                <fieldset>
                    <legend>Step 1 &middot; Select Account Role *</legend>
                    <div class="form-group">
                        <label for="role">Register As: *</label>
                        <select id="role" name="role" onchange="handleRoleChange()">
                            <option value="">-- Select Role --</option>
                            <?php foreach (SELF_REGISTER_ROLES as $r): ?>
                            <option value="<?= htmlspecialchars($r) ?>" <?= $data["role"] === $r ? "selected" : "" ?>>
                                <?= htmlspecialchars($r) ?></option>
                            <?php endforeach; ?>
                        </select>
                        <span class="error" id="roleError"><?= htmlspecialchars($errors["role"] ?? "") ?></span>
                        <p class="hint">Hospital admins are created inside Manage Users by an existing admin.</p>
                    </div>
                </fieldset>

                <div id="formBody" class="form-body<?= $data["role"] !== "" ? " show-block" : "" ?>">

                    <fieldset>
                        <legend>Step 2 &middot; Personal Information</legend>
                        <div class="form-group">
                            <label for="fullname">Full Name: *</label>
                            <input type="text" id="fullname" name="fullname" placeholder="Enter your full name"
                                value="<?= htmlspecialchars($data["fullname"]) ?>" autocomplete="name">
                            <span class="error"
                                id="fullnameError"><?= htmlspecialchars($errors["fullname"] ?? "") ?></span>
                        </div>

                        <div class="form-group">
                            <label for="dob">Date of Birth: *</label>
                            <input type="date" id="dob" name="dob" max="<?= htmlspecialchars(today()) ?>"
                                value="<?= htmlspecialchars($data["dob"]) ?>">
                            <span class="error" id="dobError"><?= htmlspecialchars($errors["dob"] ?? "") ?></span>
                        </div>

                        <div class="form-group">
                            <label for="gender">Gender: *</label>
                            <select id="gender" name="gender">
                                <option value="">Select Gender</option>
                                <?php foreach (USER_GENDERS as $g): ?>
                                <option value="<?= htmlspecialchars($g) ?>"
                                    <?= $data["gender"] === $g ? "selected" : "" ?>><?= htmlspecialchars($g) ?></option>
                                <?php endforeach; ?>
                            </select>
                            <span class="error" id="genderError"><?= htmlspecialchars($errors["gender"] ?? "") ?></span>
                        </div>
                    </fieldset>

                    <fieldset id="patientFields"
                        class="type-fields<?= $data["role"] === "Patient" ? " show-block" : "" ?>">
                        <legend>Step 3 &middot; Patient Medical &amp; Emergency Details</legend>

                        <div class="form-group">
                            <label for="bloodgroup">Blood Group (Optional):</label>
                            <select id="bloodgroup" name="bloodgroup">
                                <option value="">Select Blood Group</option>
                                <?php foreach (BLOOD_GROUPS as $bg): ?>
                                <option value="<?= htmlspecialchars($bg) ?>"
                                    <?= $data["bloodgroup"] === $bg ? "selected" : "" ?>><?= htmlspecialchars($bg) ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="emergencyName">Emergency Contact Name: *</label>
                            <input type="text" id="emergencyName" name="emergencyName"
                                placeholder="Full name of emergency contact"
                                value="<?= htmlspecialchars($data["emergencyName"]) ?>">
                            <span class="error"
                                id="emergencyNameError"><?= htmlspecialchars($errors["emergencyName"] ?? "") ?></span>
                        </div>

                        <div class="form-group">
                            <label for="emergencyPhone">Emergency Contact Phone: *</label>
                            <input type="tel" id="emergencyPhone" name="emergencyPhone" placeholder="01XXXXXXXXX"
                                value="<?= htmlspecialchars($data["emergencyPhone"]) ?>">
                            <span class="error"
                                id="emergencyPhoneError"><?= htmlspecialchars($errors["emergencyPhone"] ?? "") ?></span>
                        </div>

                        <div class="form-group">
                            <label for="allergies">Known Allergies / Medical Notes (Optional):</label>
                            <textarea id="allergies" name="allergies" placeholder="e.g., Penicillin, Asthma, None"
                                rows="2"><?= htmlspecialchars($data["allergies"]) ?></textarea>
                        </div>
                    </fieldset>

                    <fieldset id="doctorFields"
                        class="type-fields<?= $data["role"] === "Doctor" ? " show-block" : "" ?>">
                        <legend>Step 3 &middot; Doctor Professional Information</legend>

                        <div class="form-group">
                            <label for="specialization">Department / Specialization: *</label>
                            <select id="specialization" name="specialization">
                                <option value="">Select Specialization</option>
                                <?php foreach (SPECIALIZATIONS as $sp): ?>
                                <option value="<?= htmlspecialchars($sp) ?>"
                                    <?= $data["specialization"] === $sp ? "selected" : "" ?>>
                                    <?= htmlspecialchars($sp) ?></option>
                                <?php endforeach; ?>
                            </select>
                            <span class="error"
                                id="specializationError"><?= htmlspecialchars($errors["specialization"] ?? "") ?></span>
                        </div>

                        <div class="form-group">
                            <label for="licenseNo">BMDC Registration / License Number: *</label>
                            <input type="text" id="licenseNo" name="licenseNo" placeholder="e.g., BMDC-A12345"
                                value="<?= htmlspecialchars($data["licenseNo"]) ?>">
                            <span class="error"
                                id="licenseNoError"><?= htmlspecialchars($errors["licenseNo"] ?? "") ?></span>
                        </div>

                        <div class="form-group">
                            <label for="qualification">Qualification / Degrees: *</label>
                            <input type="text" id="qualification" name="qualification"
                                placeholder="e.g., MBBS, FCPS (Medicine)"
                                value="<?= htmlspecialchars($data["qualification"]) ?>">
                            <span class="error"
                                id="qualificationError"><?= htmlspecialchars($errors["qualification"] ?? "") ?></span>
                        </div>

                        <div class="form-group">
                            <label for="experience">Years of Experience: *</label>
                            <input type="number" id="experience" name="experience" min="0" max="60"
                                placeholder="e.g., 5" value="<?= htmlspecialchars($data["experience"]) ?>">
                            <span class="error"
                                id="experienceError"><?= htmlspecialchars($errors["experience"] ?? "") ?></span>
                        </div>

                        <div class="form-group">
                            <label for="consultationFee">Consultation Fee (BDT): *</label>
                            <input type="number" id="consultationFee" name="consultationFee" min="100"
                                placeholder="e.g., 1000" value="<?= htmlspecialchars($data["consultationFee"]) ?>">
                            <span class="error"
                                id="consultationFeeError"><?= htmlspecialchars($errors["consultationFee"] ?? "") ?></span>
                        </div>
                    </fieldset>

                    <fieldset id="receptionistFields"
                        class="type-fields<?= $data["role"] === "Receptionist" ? " show-block" : "" ?>">
                        <legend>Step 3 &middot; Receptionist Work Details</legend>

                        <div class="form-group">
                            <label for="shift">Assigned Shift: *</label>
                            <select id="shift" name="shift">
                                <option value="">Select Shift</option>
                                <?php foreach (RECEPTIONIST_SHIFTS as $sh): ?>
                                <option value="<?= htmlspecialchars($sh) ?>"
                                    <?= $data["shift"] === $sh ? "selected" : "" ?>><?= htmlspecialchars($sh) ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                            <span class="error" id="shiftError"><?= htmlspecialchars($errors["shift"] ?? "") ?></span>
                        </div>

                        <div class="form-group">
                            <label for="desk">Assigned Desk / Counter: *</label>
                            <select id="desk" name="desk">
                                <option value="">Select Desk</option>
                                <?php foreach (RECEPTIONIST_DESKS as $dk): ?>
                                <option value="<?= htmlspecialchars($dk) ?>"
                                    <?= $data["desk"] === $dk ? "selected" : "" ?>><?= htmlspecialchars($dk) ?></option>
                                <?php endforeach; ?>
                            </select>
                            <span class="error" id="deskError"><?= htmlspecialchars($errors["desk"] ?? "") ?></span>
                        </div>

                        <div class="form-group">
                            <label for="staffId">Employee / Staff ID: *</label>
                            <input type="text" id="staffId" name="staffId" placeholder="e.g., EMP-204"
                                value="<?= htmlspecialchars($data["staffId"]) ?>">
                            <span class="error"
                                id="staffIdError"><?= htmlspecialchars($errors["staffId"] ?? "") ?></span>
                        </div>

                        <div class="form-group">
                            <label for="nid">NID Number: *</label>
                            <input type="text" id="nid" name="nid" placeholder="Enter 10 or 17 digit NID number"
                                value="<?= htmlspecialchars($data["nid"]) ?>">
                            <span class="error" id="nidError"><?= htmlspecialchars($errors["nid"] ?? "") ?></span>
                        </div>
                    </fieldset>

                    <fieldset>
                        <legend>Step 4 &middot; Contact &amp; Login Credentials</legend>
                        <p class="hint">Your email address will also be used as your login username.</p>

                        <div class="form-group">
                            <label for="email">Email Address (Login Username): *</label>
                            <input type="email" id="email" name="email" placeholder="example@email.com"
                                value="<?= htmlspecialchars($data["email"]) ?>" autocomplete="email"
                                onkeyup="checkEmailAvailability()" onchange="checkEmailAvailability()">
                            <span class="status-ok" id="emailHint"></span>
                            <span class="error" id="emailError"><?= htmlspecialchars($errors["email"] ?? "") ?></span>
                        </div>

                        <div class="form-group">
                            <label for="phone">Phone Number: *</label>
                            <input type="tel" id="phone" name="phone" placeholder="01XXXXXXXXX"
                                value="<?= htmlspecialchars($data["phone"]) ?>" autocomplete="tel">
                            <span class="error" id="phoneError"><?= htmlspecialchars($errors["phone"] ?? "") ?></span>
                        </div>

                        <div class="form-group">
                            <label for="address">Present Address: *</label>
                            <textarea id="address" name="address" placeholder="Enter your present address"
                                rows="3"><?= htmlspecialchars($data["address"]) ?></textarea>
                            <span class="error"
                                id="addressError"><?= htmlspecialchars($errors["address"] ?? "") ?></span>
                        </div>

                        <div class="form-group">
                            <label for="password">Password: *</label>
                            <input type="password" id="password" name="password"
                                placeholder="At least 8 characters with a digit" autocomplete="new-password"
                                onkeyup="showPasswordStrength('password', 'passwordHint')">
                            <span class="hint" id="passwordHint"></span>
                            <span class="error"
                                id="passwordError"><?= htmlspecialchars($errors["password"] ?? "") ?></span>
                        </div>

                        <div class="form-group">
                            <label for="confirmPassword">Confirm Password: *</label>
                            <input type="password" id="confirmPassword" name="confirmPassword"
                                placeholder="Confirm your password" autocomplete="new-password">
                            <span class="error"
                                id="confirmPasswordError"><?= htmlspecialchars($errors["confirmPassword"] ?? "") ?></span>
                        </div>

                        <div class="form-group">
                            <label class="terms-label">
                                <input type="checkbox" id="terms" name="terms" value="1"
                                    onchange="toggleRegisterButton()" <?= !empty($data["terms"]) ? "checked" : "" ?>>
                                I agree to the Terms and Conditions and Privacy Policy. *
                            </label>
                            <span class="error" id="termsError"><?= htmlspecialchars($errors["terms"] ?? "") ?></span>
                        </div>
                    </fieldset>

                    <button type="submit" id="submitBtn" class="btn">Create Account</button>

                </div>

                <p class="hint auth-switch">
                    Already have an account? <a href="index.php?action=login">Login here</a>.
                </p>

            </form>
        </div>
    </section>
</main>

<?php require __DIR__ . "/../layouts/footer.php"; ?>