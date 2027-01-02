let takenEmail = "";

function handleRoleChange() {
  const roleSelect = document.getElementById("role");
  if (!roleSelect) {
    return;
  }

  const role = roleSelect.value;
  const formBody = document.getElementById("formBody");
  const patientFields = document.getElementById("patientFields");
  const doctorFields = document.getElementById("doctorFields");
  const receptionistFields = document.getElementById("receptionistFields");
  const heading = document.getElementById("registerHeading");
  const subtitle = document.getElementById("registerSubtitle");
  const submitBtn = document.getElementById("submitBtn");

  patientFields.classList.remove("show-block");
  doctorFields.classList.remove("show-block");
  receptionistFields.classList.remove("show-block");

  if (role === "") {
    formBody.classList.remove("show-block");
    heading.textContent = "Account Registration";
    subtitle.textContent = "Select your role to create your CareNest Hospital account. Fields with * are required.";
    return;
  }

  formBody.classList.add("show-block");
  heading.textContent = role + " Registration";
  submitBtn.textContent = "Create " + role + " Account";

  if (role === "Patient") {
    patientFields.classList.add("show-block");
    subtitle.textContent = "Create your patient account to book appointments and manage your healthcare.";
  } else if (role === "Doctor") {
    doctorFields.classList.add("show-block");
    subtitle.textContent = "Register as a doctor to manage consultations, schedules, and patient prescriptions.";
  } else if (role === "Receptionist") {
    receptionistFields.classList.add("show-block");
    subtitle.textContent = "Register as a receptionist to coordinate front-desk bookings, billing and notifications.";
  }
}

function toggleRegisterButton() {
  const terms = document.getElementById("terms");
  const submitBtn = document.getElementById("submitBtn");
  if (terms && submitBtn) {
    submitBtn.disabled = !terms.checked;
  }
}

function checkEmailAvailability() {
  const email = fieldValue("email");
  clearErrors(["email"]);
  setText("emailHint", "");

  if (!isValidEmail(email)) {
    return;
  }

  const xhr = new XMLHttpRequest();
  xhr.onload = function () {
    if (xhr.status !== 200 || email !== fieldValue("email")) {
      return;
    }
    const answer = JSON.parse(xhr.responseText);
    if (answer.available) {
      if (takenEmail === email) {
        takenEmail = "";
      }
      setText("emailHint", "This email is available.");
    } else {
      takenEmail = email;
      showError("email", "An account with this email already exists.");
    }
  };
  xhr.open("GET", "api/emails.php?email=" + encodeURIComponent(email), true);
  xhr.send();
}

function validateRegisterForm() {
  const allFields = [
    "role", "fullname", "dob", "gender", "email", "phone", "address",
    "password", "confirmPassword", "terms",
    "emergencyName", "emergencyPhone",
    "specialization", "licenseNo", "qualification", "experience", "consultationFee",
    "shift", "desk", "staffId", "nid"
  ];
  clearErrors(allFields);

  let isValid = true;
  const role = fieldValue("role");
  if (role === "") {
    showError("role", "Please select a valid role to continue.");
    return false;
  }

  const fullname = fieldValue("fullname");
  if (!isLengthBetween(fullname, 3, 100) || !isValidName(fullname)) {
    showError("fullname", "Full name must be 3 to 100 letters.");
    isValid = false;
  }

  if (fieldValue("dob") === "") {
    showError("dob", "Please select your date of birth.");
    isValid = false;
  }

  if (fieldValue("gender") === "") {
    showError("gender", "Please select a valid gender.");
    isValid = false;
  }

  const email = fieldValue("email");
  if (!isValidEmail(email)) {
    showError("email", "Please enter a valid email address.");
    isValid = false;
  } else if (email === takenEmail) {
    showError("email", "An account with this email already exists.");
    isValid = false;
  }

  if (!isValidPhone(fieldValue("phone"))) {
    showError("phone", "Enter a valid 11-digit Bangladeshi mobile number (01XXXXXXXXX).");
    isValid = false;
  }

  if (!isLengthBetween(fieldValue("address"), 4, 250)) {
    showError("address", "Please enter your present address (4 to 250 characters).");
    isValid = false;
  }

  const password = rawValue("password");
  if (password.length < 8 || password.length > 72) {
    showError("password", "Password must be 8 to 72 characters.");
    isValid = false;
  } else if (!/\d/.test(password)) {
    showError("password", "Password must contain at least one digit.");
    isValid = false;
  }

  if (rawValue("confirmPassword") !== password || rawValue("confirmPassword") === "") {
    showError("confirmPassword", "Passwords do not match.");
    isValid = false;
  }

  if (!document.getElementById("terms").checked) {
    showError("terms", "You must agree to the Terms and Conditions.");
    isValid = false;
  }

  if (role === "Patient") {
    const eName = fieldValue("emergencyName");
    if (!isLengthBetween(eName, 3, 100) || !isValidName(eName)) {
      showError("emergencyName", "Emergency contact name must be 3 to 100 letters.");
      isValid = false;
    }
    if (!isValidPhone(fieldValue("emergencyPhone"))) {
      showError("emergencyPhone", "Enter a valid 11-digit Bangladeshi mobile number (01XXXXXXXXX).");
      isValid = false;
    }
  } else if (role === "Doctor") {
    if (fieldValue("specialization") === "") {
      showError("specialization", "Please select your specialization.");
      isValid = false;
    }
    if (!isLengthBetween(fieldValue("licenseNo"), 4, 50)) {
      showError("licenseNo", "BMDC license number must be 4 to 50 characters.");
      isValid = false;
    }
    if (!isLengthBetween(fieldValue("qualification"), 2, 150)) {
      showError("qualification", "Please enter a valid qualification.");
      isValid = false;
    }
    if (!isWholeNumber(fieldValue("experience"), 0, 60)) {
      showError("experience", "Enter valid years of experience (0 to 60).");
      isValid = false;
    }
    if (!isValidFloat(fieldValue("consultationFee"), 100, 50000)) {
      showError("consultationFee", "Enter a valid consultation fee (100 to 50,000 BDT).");
      isValid = false;
    }
  } else if (role === "Receptionist") {
    if (fieldValue("shift") === "") {
      showError("shift", "Please select an assigned shift.");
      isValid = false;
    }
    if (fieldValue("desk") === "") {
      showError("desk", "Please select an assigned desk or counter.");
      isValid = false;
    }
    if (!isLengthBetween(fieldValue("staffId"), 3, 50)) {
      showError("staffId", "Staff ID must be 3 to 50 characters.");
      isValid = false;
    }
    if (!/^(\d{10}|\d{17})$/.test(fieldValue("nid"))) {
      showError("nid", "NID must be either 10 or 17 digits.");
      isValid = false;
    }
  }

  return isValid;
}

document.addEventListener("DOMContentLoaded", function () {
  handleRoleChange();
  toggleRegisterButton();
});
