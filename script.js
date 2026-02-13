const form = document.getElementById("jobForm");
const steps = document.querySelectorAll(".step");
const navLabels = document.querySelectorAll("#stepNav label");

let currentStep = 1;

function showStep(stepNumber) {
  steps.forEach((step) => step.classList.remove("active-step"));
  document.querySelector(`.step[data-step="${stepNumber}"]`).classList.add("active-step");

  document.getElementById(`step${stepNumber}`).checked = true;

  navLabels.forEach((l) => l.classList.remove("active"));
  navLabels[stepNumber - 1].classList.add("active");

  currentStep = stepNumber;

  // review generate
  if (currentStep === 5) generateReview();
}

function clearErrors(stepSection) {
  stepSection.querySelectorAll(".error").forEach((e) => (e.textContent = ""));
  stepSection.querySelectorAll(".invalid").forEach((f) => f.classList.remove("invalid"));
}

function setError(field, msg) {
  field.classList.add("invalid");

  const wrapper = field.closest("label") || field.closest(".group") || field.parentElement;
  const errorBox = wrapper.querySelector(".error");
  if (errorBox) errorBox.textContent = msg;
}

function validateStep(stepNumber) {
  const stepSection = document.querySelector(`.step[data-step="${stepNumber}"]`);
  clearErrors(stepSection);

  let ok = true;

  const requiredFields = stepSection.querySelectorAll("input[required], select[required], textarea[required]");

  requiredFields.forEach((field) => {
    // radio group
    if (field.type === "radio") {
      const groupName = field.name;
      const checked = stepSection.querySelector(`input[name="${groupName}"]:checked`);
      if (!checked) {
        ok = false;
        setError(field, "This selection is required.");
      }
      return;
    }

    // checkbox
    if (field.type === "checkbox") {
      if (!field.checked) {
        ok = false;
        setError(field, "You must agree to continue.");
      }
      return;
    }

    // select
    if (field.tagName.toLowerCase() === "select") {
      if (!field.value) {
        ok = false;
        setError(field, "Please select an option.");
      }
      return;
    }

    // normal input
    if (!field.value.trim()) {
      ok = false;
      setError(field, "This field is required.");
    }
  });

  return ok;
}

// Next buttons
document.querySelectorAll(".nextBtn").forEach((btn) => {
  btn.addEventListener("click", () => {
    if (!validateStep(currentStep)) return;
    if (currentStep < 5) showStep(currentStep + 1);
  });
});

// Prev buttons
document.querySelectorAll(".prevBtn").forEach((btn) => {
  btn.addEventListener("click", () => {
    if (currentStep > 1) showStep(currentStep - 1);
  });
});

// Review table
function generateReview() {
  const reviewBox = document.getElementById("reviewData");
  reviewBox.innerHTML = "";

  const formData = new FormData(form);
  let html = `<table class="review-table">`;

  for (let [key, value] of formData.entries()) {
    if (key === "step") continue;
    if (value instanceof File) continue;

    html += `
      <tr>
        <td class="k">${key.replaceAll("_", " ")}</td>
        <td class="v">${value ? value : "-"}</td>
      </tr>
    `;
  }

  html += `</table>`;
  reviewBox.innerHTML = html;
}

showStep(1);


document.addEventListener("DOMContentLoaded", () => {

  // সব form input ধরছি
  const form = document.getElementById("jobForm");

  form.addEventListener("keydown", function (e) {
    if (e.key === "Enter") {
      e.preventDefault(); // form submit বন্ধ ❌

      const activeStep = document.querySelector(".step.active-step");
      if (!activeStep) return;

      // এই step এর সব usable input
      const fields = activeStep.querySelectorAll(
        "input:not([type=radio]):not([type=checkbox]):not([type=file]), select, textarea"
      );

      const currentIndex = Array.from(fields).indexOf(document.activeElement);

      // যদি next input থাকে → সেখানে focus
      if (currentIndex > -1 && currentIndex < fields.length - 1) {
        fields[currentIndex + 1].focus();
      }
      else {
        // না থাকলে Next button click
        const nextBtn = activeStep.querySelector(".nextBtn");
        if (nextBtn) nextBtn.click();
      }
    }
  });

});
