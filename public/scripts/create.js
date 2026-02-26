const childrenContainer = document.getElementById("children-container");
const addChildren = document.getElementById("add-children");
const scholarshipHonorsContainer = document.getElementById(
  "elementary-scholarships-honors"
);
const addScholarshipHonors = document.getElementById(
  "add-elementary-scholarship-honors"
);
const secondaryScholarshipHonorsContainer = document.getElementById(
  "secondary-scholarships-honors"
);
const addSecondaryScholarshipHonors = document.getElementById(
  "add-secondary-scholarship-honors"
);
const voctradeScholarshipHonorsContainer = document.getElementById(
  "voctrade-scholarships-honors"
);
const addVoctradeScholarshipHonors = document.getElementById(
  "add-voctrade-scholarship-honors"
);
const collegeScholarshipHonorsContainer = document.getElementById(
  "college-scholarships-honors"
);
const addCollegeScholarshipHonors = document.getElementById(
  "add-college-scholarship-honors"
);
const graduateScholarshipHonorsContainer = document.getElementById(
  "graduate-scholarships-honors"
);
const addGraduateScholarshipHonors = document.getElementById(
  "add-graduate-scholarship-honors"
);
const eligibilityContainer = document.getElementById("eligibilities");
const addEligibility = document.getElementById("add-eligibility");
const workExperienceContainer = document.getElementById(
  "work-experience-container"
);
const addWorkExperience = document.getElementById("add-work-experience");
const learningTrainingContainer = document.getElementById(
  "learning-training-container"
);
const addLearningTraining = document.getElementById("learning-training");
const otherStudiesContainer = document.getElementById(
  "other-studies-container"
);
const addOtherStudies = document.getElementById("add-other-studies");

const profileImage = document.getElementById("profile-image");

addChildren.addEventListener("click", function () {
  addDynamicField(childrenTemplate, "disown", childrenContainer);
});

addScholarshipHonors.addEventListener("click", function () {
  addDynamicField(
    scholarshipHonorsTemplate,
    "remove-scholarship",
    scholarshipHonorsContainer,
    "elementary-scholarship-honors"
  );
});

addSecondaryScholarshipHonors.addEventListener("click", function () {
  addDynamicField(
    scholarshipHonorsTemplate,
    "remove-scholarship",
    secondaryScholarshipHonorsContainer,
    "secondary-scholarship-honors"
  );
});

addVoctradeScholarshipHonors.addEventListener("click", function () {
  addDynamicField(
    scholarshipHonorsTemplate,
    "remove-scholarship",
    voctradeScholarshipHonorsContainer,
    "voctrade-scholarship-honors"
  );
});

addCollegeScholarshipHonors.addEventListener("click", function () {
  addDynamicField(
    scholarshipHonorsTemplate,
    "remove-scholarship",
    collegeScholarshipHonorsContainer,
    "college-scholarship-honors"
  );
});

addGraduateScholarshipHonors.addEventListener("click", function () {
  addDynamicField(
    scholarshipHonorsTemplate,
    "remove-scholarship",
    graduateScholarshipHonorsContainer,
    "graduate-scholarship-honors"
  );
});

addEligibility.addEventListener("click", function () {
  addEligibilityWorkExpFields(
    eligibilityTemplate,
    "remove-eligibility",
    eligibilityContainer
  );
});

addWorkExperience.addEventListener("click", function () {
  addEligibilityWorkExpFields(
    workExperienceTemplate,
    "remove-work-experience",
    workExperienceContainer
  );
});

addLearningTraining.addEventListener("click", function () {
  addEligibilityWorkExpFields(
    learningTrainingTemplate,
    "remove-learning-training",
    learningTrainingContainer
  );
});

addOtherStudies.addEventListener("click", function () {
  addEligibilityWorkExpFields(
    otherStudiesTemplate,
    "remove-other-studies",
    otherStudiesContainer
  );
});

document.getElementById("educ-bg").addEventListener("click", function (e) {
  if (e.target.classList.contains("add-others-scholarship-honors")) {
    addDynamicField(
      scholarshipHonorsTemplateOthers,
      "remove-scholarship",
      document.querySelector(
        `.others-scholarships-honors-${e.target.dataset.random}`
      ),
      "others",
      e.target.dataset.random
    );
  }
});

profileImage.addEventListener("change", function () {
  document.querySelector("label[for='profile-image'] > span").textContent =
    this.files[0].name;
});

function addEligibilityWorkExpFields(template, className, container) {
  const div = document.createElement("div");
  const random = Math.floor(Math.random() * 1000000 + 1);

  div.innerHTML = template(random);
  container.appendChild(div);

  document.querySelectorAll(`.${className}`).forEach((btn) => {
    btn.addEventListener("click", (e) => {
      e.target.parentElement.remove();
    });
  });
}

function addDynamicField(template, button, container, level = "", rand = "") {
  const div = document.createElement("div");
  const random = Math.floor(Math.random() * 1000000 + 1);

  div.classList.add("input-flex");
  div.innerHTML = template(random, level, rand !== "" ? rand : null);
  container.appendChild(div);

  document.querySelectorAll(`.${button}`).forEach((btn) => {
    btn.addEventListener("click", (e) => {
      e.target.parentElement.remove();
    });
  });
}

function addDynamicFieldOthers(
  template,
  button,
  container,
  random,
  level = ""
) {
  const div = document.createElement("div");

  div.classList.add("input-flex");
  div.innerHTML = template(random, level);
  container.appendChild(div);

  document.querySelectorAll(`.${button}`).forEach((btn) => {
    btn.addEventListener("click", (e) => {
      e.target.parentElement.remove();
    });
  });
}

document.querySelectorAll(`.edit-disown`).forEach((btn) => {
  btn.addEventListener("click", (e) => {
    e.target.parentElement.remove();
  });
});

document.querySelectorAll(".other-remove-scholarship").forEach((btn) => {
  btn.addEventListener("click", (e) => {
    e.target.parentElement.remove();
  });
});

document.querySelectorAll(".remove-scholarship").forEach((btn) => {
  btn.addEventListener("click", (e) => {
    e.target.parentElement.remove();
  });
});

document.querySelectorAll(".remove-eligibility").forEach((btn) => {
  btn.addEventListener("click", (e) => {
    e.target.parentElement.remove();
  });
});

document.querySelectorAll(".remove-work-experience").forEach((btn) => {
  btn.addEventListener("click", (e) => {
    e.target.parentElement.remove();
  });
});

document.querySelectorAll(".remove-learning-training").forEach((btn) => {
  btn.addEventListener("click", (e) => {
    e.target.parentElement.remove();
  });
});

function childrenTemplate(randomNumber) {
  return `
        <input type="text" name="children[${randomNumber}][name]" placeholder="Full Name">
        <div>
            <label for="children-bdate-${randomNumber}">Birthdate</label>
            <input type="date" name="children[${randomNumber}][bdate]" id="children-bdate-${randomNumber}">
        </div>
        <button class="disown" type="button">
        <svg clip-rule="evenodd" fill-rule="evenodd" stroke-linejoin="round" stroke-miterlimit="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="m12.002 2.005c5.518 0 9.998 4.48 9.998 9.997 0 5.518-4.48 9.998-9.998 9.998-5.517 0-9.997-4.48-9.997-9.998 0-5.517 4.48-9.997 9.997-9.997zm0 8.933-2.721-2.722c-.146-.146-.339-.219-.531-.219-.404 0-.75.324-.75.749 0 .193.073.384.219.531l2.722 2.722-2.728 2.728c-.147.147-.22.34-.22.531 0 .427.35.75.751.75.192 0 .384-.073.53-.219l2.728-2.728 2.729 2.728c.146.146.338.219.53.219.401 0 .75-.323.75-.75 0-.191-.073-.384-.22-.531l-2.727-2.728 2.717-2.717c.146-.147.219-.338.219-.531 0-.425-.346-.75-.75-.75-.192 0-.385.073-.531.22z" fill-rule="nonzero"></path></svg></button>
    `;
}

function scholarshipHonorsTemplate(randomNumber, level) {
  return `
        <input type="text" name="${level}[${randomNumber}][sch-hon]" placeholder="Type Here">
        <button class="remove-scholarship" type="button">
        <svg clip-rule="evenodd" fill-rule="evenodd" stroke-linejoin="round" stroke-miterlimit="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="m12.002 2.005c5.518 0 9.998 4.48 9.998 9.997 0 5.518-4.48 9.998-9.998 9.998-5.517 0-9.997-4.48-9.997-9.998 0-5.517 4.48-9.997 9.997-9.997zm0 8.933-2.721-2.722c-.146-.146-.339-.219-.531-.219-.404 0-.75.324-.75.749 0 .193.073.384.219.531l2.722 2.722-2.728 2.728c-.147.147-.22.34-.22.531 0 .427.35.75.751.75.192 0 .384-.073.53-.219l2.728-2.728 2.729 2.728c.146.146.338.219.53.219.401 0 .75-.323.75-.75 0-.191-.073-.384-.22-.531l-2.727-2.728 2.717-2.717c.146-.147.219-.338.219-.531 0-.425-.346-.75-.75-.75-.192 0-.385.073-.531.22z" fill-rule="nonzero"></path></svg></button>
    `;
}

function scholarshipHonorsTemplateOthers(randomNumber, level, random) {
  return `
        <input type="text" name="${level}[${random}][scholarships][${randomNumber}][sch-hon]" placeholder="Type Here">
        <button class="remove-scholarship" type="button">
        <svg clip-rule="evenodd" fill-rule="evenodd" stroke-linejoin="round" stroke-miterlimit="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="m12.002 2.005c5.518 0 9.998 4.48 9.998 9.997 0 5.518-4.48 9.998-9.998 9.998-5.517 0-9.997-4.48-9.997-9.998 0-5.517 4.48-9.997 9.997-9.997zm0 8.933-2.721-2.722c-.146-.146-.339-.219-.531-.219-.404 0-.75.324-.75.749 0 .193.073.384.219.531l2.722 2.722-2.728 2.728c-.147.147-.22.34-.22.531 0 .427.35.75.751.75.192 0 .384-.073.53-.219l2.728-2.728 2.729 2.728c.146.146.338.219.53.219.401 0 .75-.323.75-.75 0-.191-.073-.384-.22-.531l-2.727-2.728 2.717-2.717c.146-.147.219-.338.219-.531 0-.425-.346-.75-.75-.75-.192 0-.385.073-.531.22z" fill-rule="nonzero"></path></svg></button>
    `;
}

function eligibilityTemplate(random) {
  return `
  <button class="remove-eligibility" type="button">
        <svg clip-rule="evenodd" fill-rule="evenodd" stroke-linejoin="round" stroke-miterlimit="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="m12.002 2.005c5.518 0 9.998 4.48 9.998 9.997 0 5.518-4.48 9.998-9.998 9.998-5.517 0-9.997-4.48-9.997-9.998 0-5.517 4.48-9.997 9.997-9.997zm0 8.933-2.721-2.722c-.146-.146-.339-.219-.531-.219-.404 0-.75.324-.75.749 0 .193.073.384.219.531l2.722 2.722-2.728 2.728c-.147.147-.22.34-.22.531 0 .427.35.75.751.75.192 0 .384-.073.53-.219l2.728-2.728 2.729 2.728c.146.146.338.219.53.219.401 0 .75-.323.75-.75 0-.191-.073-.384-.22-.531l-2.727-2.728 2.717-2.717c.146-.147.219-.338.219-.531 0-.425-.346-.75-.75-.75-.192 0-.385.073-.531.22z" fill-rule="nonzero"></path></svg></button>
    <div class="input-flex">
        <input type="text" name="eligibility[${random}][eligibility-name]" placeholder="Eligibility">
        <input type="text" name="eligibility[${random}][place-exam]" placeholder="Place of Exam/Conferment">
        <input type="text" name="eligibility[${random}][rating]" placeholder="Rating">
    </div>
    <div class="input-flex">
        <div>
            <label for="date-exam[${random}]">Date of Exam/Conferment</label>
            <input type="date" name="eligibility[${random}][date-exam-conferment]" id="date-exam[${random}]">
        </div>
        <input type="text" name="eligibility[${random}][license]" placeholder="License Number">
        <div>
            <label for="date-valid[${random}]">Date of Validity</label>
            <input type="date" name="eligibility[${random}][date-of-validity]" id="date-valid[${random}]">
        </div>
    </div>
  `;
}

function workExperienceTemplate(random) {
  return `
      <button class="remove-work-experience" type="button">
        <svg clip-rule="evenodd" fill-rule="evenodd" stroke-linejoin="round" stroke-miterlimit="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="m12.002 2.005c5.518 0 9.998 4.48 9.998 9.997 0 5.518-4.48 9.998-9.998 9.998-5.517 0-9.997-4.48-9.997-9.998 0-5.517 4.48-9.997 9.997-9.997zm0 8.933-2.721-2.722c-.146-.146-.339-.219-.531-.219-.404 0-.75.324-.75.749 0 .193.073.384.219.531l2.722 2.722-2.728 2.728c-.147.147-.22.34-.22.531 0 .427.35.75.751.75.192 0 .384-.073.53-.219l2.728-2.728 2.729 2.728c.146.146.338.219.53.219.401 0 .75-.323.75-.75 0-.191-.073-.384-.22-.531l-2.727-2.728 2.717-2.717c.146-.147.219-.338.219-.531 0-.425-.346-.75-.75-.75-.192 0-.385.073-.531.22z" fill-rule="nonzero"></path></svg></button>
      <div class="input-flex">
          <input type="text" name="workExp[${random}][position]" placeholder="Position Title">
          <input type="text" name="workExp[${random}][company]" placeholder="Department/Agency/Office/Company">
          <input type="number" name="workExp[${random}][monthly-salary]" placeholder="Monthly Salary" step="0.01">
      </div>
      <div class="input-flex">
          <div>
              <label for="work-from[${random}]">From</label>
              <input type="date" name="workExp[${random}][from]" id="work-from[${random}]">
          </div>
          <div>
              <label for="work-to[${random}]">To</label>
              <input type="date" name="workExp[${random}][to]" id="work-to[${random}]">
          </div>
          <input type="text" name="workExp[${random}][salary-grade]" placeholder="Salary/Job/Pay Grade & Step/Increment">
          <input type="text" name="workExp[${random}][appointment-status]" placeholder="Status of Appointment">
          <div>
              <p class="gov-serv-label">Government Service</p>
              <input type="radio" name="workExp[${random}][gov-service]" value="Yes" id="gov-service-yes[${random}]">
              <label for="gov-service-yes[${random}]">Yes</label>
              <input type="radio" name="workExp[${random}][gov-service]" value="No" id="gov-service-no[${random}]">
              <label for="gov-service-no[${random}]">No</label>
          </div>
      </div>
  `;
}

function learningTrainingTemplate(random) {
  return `
  <button class="remove-learning-training" type="button">
      <svg clip-rule="evenodd" fill-rule="evenodd" stroke-linejoin="round" stroke-miterlimit="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
          <path d="m12.002 2.005c5.518 0 9.998 4.48 9.998 9.997 0 5.518-4.48 9.998-9.998 9.998-5.517 0-9.997-4.48-9.997-9.998 0-5.517 4.48-9.997 9.997-9.997zm0 8.933-2.721-2.722c-.146-.146-.339-.219-.531-.219-.404 0-.75.324-.75.749 0 .193.073.384.219.531l2.722 2.722-2.728 2.728c-.147.147-.22.34-.22.531 0 .427.35.75.751.75.192 0 .384-.073.53-.219l2.728-2.728 2.729 2.728c.146.146.338.219.53.219.401 0 .75-.323.75-.75 0-.191-.073-.384-.22-.531l-2.727-2.728 2.717-2.717c.146-.147.219-.338.219-.531 0-.425-.346-.75-.75-.75-.192 0-.385.073-.531.22z" fill-rule="nonzero"></path>
      </svg></button>
  <div class="input-flex">
      <input type="text" name="learningTraining[${random}][training-title]" placeholder="Title">
      <input type="text" name="learningTraining[${random}][type-ld]" placeholder="Type of LD">
      <input type="number" name="learningTraining[${random}][hours]" placeholder="Number of Hours">
  </div>
  <div class="input-flex">
      <input type="text" name="learningTraining[${random}][conducted-by]" placeholder="Conducted/Sponsored By">
      <div>
          <label for="from[${random}]">From</label>
          <input type="date" id="from[${random}]" name="learningTraining[${random}][from]">
      </div>
      <div>
          <label for="to[${random}]">To</label>
          <input type="date" id="to[${random}]" name="learningTraining[${random}][to]">
      </div>
  </div>
  `;
}

function otherStudiesTemplate(random) {
  return `
  <button class="remove-other-studies" type="button">
      <svg clip-rule="evenodd" fill-rule="evenodd" stroke-linejoin="round" stroke-miterlimit="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
          <path d="m12.002 2.005c5.518 0 9.998 4.48 9.998 9.997 0 5.518-4.48 9.998-9.998 9.998-5.517 0-9.997-4.48-9.997-9.998 0-5.517 4.48-9.997 9.997-9.997zm0 8.933-2.721-2.722c-.146-.146-.339-.219-.531-.219-.404 0-.75.324-.75.749 0 .193.073.384.219.531l2.722 2.722-2.728 2.728c-.147.147-.22.34-.22.531 0 .427.35.75.751.75.192 0 .384-.073.53-.219l2.728-2.728 2.729 2.728c.146.146.338.219.53.219.401 0 .75-.323.75-.75 0-.191-.073-.384-.22-.531l-2.727-2.728 2.717-2.717c.146-.147.219-.338.219-.531 0-.425-.346-.75-.75-.75-.192 0-.385.073-.531.22z" fill-rule="nonzero"></path>
      </svg></button>
  <div class="input-flex">
      <input type="text" name="others[${random}][level]" placeholder="Level">
      <input type="text" name="others[${random}][school-name]" placeholder="Name of School">
      <input type="text" name="others[${random}][basic-education]" placeholder="Basic Education/Degree/Course">
      <input type="text" name="others[${random}][highest-level]" placeholder="Highest Level/Units Earned (If not Graduated)">
  </div>
  <div class="input-flex">
      <div>
          <label for="others-from[${random}]">From</label>
          <input type="date" name="others[${random}][from]" id="others-from[${random}]">
      </div>
      <div>
          <label for="others-to[${random}]">To</label>
          <input type="date" name="others[${random}][to]" id="others-to[${random}]">
      </div>
      <div>
          <input list="years" name="others[${random}][year-graduated]" placeholder="Year Graduated">
      </div>
  </div>
  <div id="other-scholarship-honors-container">
      <h3 class="subsection">
          Other Studies Scholarships/Academic Honors Received</h3>
      <div class="others-scholarships-honors-${random}"></div>
      <button type="button" class="add-others-scholarship-honors add-btn" data-random="${random}">Add</button>
  </div>
  `;
}

document.getElementById("main-form").addEventListener("submit", function (e) {
  e.preventDefault();

  if (window.confirm("Are you sure you want to submit this form?")) {
    this.submit();
  }
});
