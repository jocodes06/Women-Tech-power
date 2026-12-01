// Register form validation

document.addEventListener("DOMContentLoaded", function () {
  const form = document.querySelector("#register-form");
  const error = document.querySelector("#form-error");
  if (form) {
    form.addEventListener("submit", function (e) {
      const email = form.querySelector('[name="email"]');
      const first_name = form.querySelector('[name="firstname"]');
      const last_name = form.querySelector('[name="lastname"]');
      const password = form.querySelector('[name="password"]');
      const repeat_password = form.querySelector('[name="repeat_password"]');

      error.textContent = "";

      if (email && !validateEmail(email.value)) {
        e.preventDefault();
        error.textContent = "Email not valid!";
      }
      if (first_name && !validateName(first_name.value)) {
        e.preventDefault();
        error.textContent = "First name not valid!";
      }
      if (last_name && !validateName(last_name.value)) {
        e.preventDefault();
        error.textContent = "Last name not valid!";
      }
      if (password && !validatePassword(password.value)) {
        e.preventDefault();
        error.textContent = "Password not valid!";
      }
      if (repeat_password && !validatePassword(repeat_password.value)) {
        e.preventDefault();
        error.textContent = "Repeat password not valid!";
      }
      if (
        password &&
        repeat_password &&
        !validatePasswordMatch(password.value, repeat_password.value)
      ) {
        e.preventDefault();
        error.textContent = "Passwords don't match!";
      }
    });
  }
});

// Log in Validation

document.addEventListener("DOMContentLoaded", function () {
  const form = document.querySelector("#log-in-form");
  const error = document.querySelector("#form-error");
  if (form) {
    form.addEventListener("submit", function (e) {
      const email = form.querySelector('[name="email"]');
      const password = form.querySelector('[name="password"]');

      error.textContent = "";

      if (email && !validateEmail(email.value)) {
        e.preventDefault();
        error.textContent = "Email not valid!";
      }

      if (password && !validatePassword(password.value)) {
        e.preventDefault();
        error.textContent = "Password not valid!";
      }
    });
  }
});

// validate complete_profile

document.addEventListener("DOMContentLoaded", function () {
  const form = document.querySelector("#profile-form");
  const error = document.querySelector("#form-error");

  if (form) {
    form.addEventListener("submit", function (e) {
      const prof_title = form.querySelector("#professional-title");

      if (prof_title && !validateName(prof_title.value)) {
        e.preventDefault();
        error.textContent = "Professional Title not valid!";
      }
    });
  }
});

// Functions

function validateEmail(email) {
  return /^[^\s@]+@[^\s@]+\.[^\s@]+$/u.test(email);
}

function validateName(name) {
  return /^[\p{L}\s'-]{2,}$/u.test(name.trim());
}

function validatePassword(password) {
  return password.length >= 8;
}

function validatePasswordMatch(password, repeat_password) {
  return password === repeat_password;
}

// admin-events

const typeSelect = document.querySelector("#type");

if (typeSelect) {
  const contentGroup = document.querySelector("#content-group");
  const urlGroup = document.querySelector("#url-group");
  const fileGroup = document.querySelector("#file-group");

  function updateFields() {
    const t = typeSelect.value;
    contentGroup.style.display =
      t === "article" || t === "tutorial" ? "flex" : "none";
    urlGroup.style.display = t === "video" || t === "podcast" ? "flex" : "none";
    fileGroup.style.display =
      t === "pdf" || t === "presentation" ? "flex" : "none";
  }

  typeSelect.addEventListener("change", updateFields);
  updateFields();
}

// job filterin

const searchInput = document.getElementById("search");
const jobs = document.querySelectorAll(".job");

if (searchInput) {
  searchInput.addEventListener("input", function () {
    const searchValue = this.value.toLowerCase();

    jobs.forEach(function (job) {
      const jobText = job.textContent.toLowerCase();

      if (jobText.includes(searchValue)) {
        job.style.display = "";
      } else {
        job.style.display = "none";
      }
    });
  });
}



// Resource filtering


const searchResource = document.querySelector("#resource-search");
const filterBtn = document.querySelectorAll(".resource-filter-button");
const resources = document.querySelectorAll(".resource-card");
const noResources = document.querySelector("#no-resources");

if (searchResource) {

    let selectedCategory = "All";

    filterBtn.forEach(function(button) {

        button.addEventListener("click", function() {

            filterBtn.forEach(function(btn) {
                btn.classList.remove("active-resource-filter");
            });

            this.classList.add("active-resource-filter");

            selectedCategory = this.value;

            filterResources();

        });

    });

    searchResource.addEventListener("input", function() {
        filterResources();
    });

    function filterResources() {

        const searchValue = searchResource.value.toLowerCase();
        let visibleCount = 0;

        resources.forEach(function(resource) {

            const resourceType = resource.dataset.type.toLowerCase();
            const resourceText = resource.textContent.toLowerCase();

            const matchesCategory =
                selectedCategory.toLowerCase() === "all" ||
                resourceType === selectedCategory.toLowerCase();

            const matchesSearch = resourceText.includes(searchValue);

            if (matchesCategory && matchesSearch) {
                resource.style.display = "";
                visibleCount++;
            } else {
                resource.style.display = "none";
            }

        });

        noResources.style.display = visibleCount === 0 ? "block" : "none";

    }

}

// star rating system

document.addEventListener("DOMContentLoaded", function () {

    const stars = document.querySelectorAll("#stars span");
    const ratingInput = document.querySelector("#rating");

    stars.forEach(function (star) {

        star.addEventListener("click", function () {

            const rating = Number(this.dataset.value);

            ratingInput.value = rating;

            stars.forEach(function (s) {

                s.classList.toggle(
                    "active",
                    Number(s.dataset.value) <= rating
                );

            });

        });

    });

});

// MEMBER VALIDATIONS

document.addEventListener("DOMContentLoaded", function () {
    const form = document.querySelector("#mentorship-form");

    if (form) {
        form.addEventListener("submit", function (e) {
            const date = form.querySelector('[name="session_date"]');
            const today = new Date();
            today.setHours(0, 0, 0, 0);
            const selectedDate = new Date(date.value + "T00:00:00");
            if (selectedDate < today) {
                e.preventDefault();
                alert("Preferred date cannot be in the past!");
            }
        });
    }
});



