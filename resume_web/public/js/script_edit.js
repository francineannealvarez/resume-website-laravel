const form = document.getElementById('resumeForm');
const saveBtn = document.getElementById('saveBtn');

// Make button gray and disabled initially
saveBtn.disabled = true;
saveBtn.style.background = '#cccccc';
saveBtn.style.cursor = 'not-allowed';

// Enable when user makes changes
form.addEventListener('input', () => {
    saveBtn.disabled = false;
    saveBtn.style.background = 'linear-gradient(135deg, #8e44ad, #9b59b6)';
    saveBtn.style.cursor = 'pointer';
});

form.addEventListener('input', () => {
    saveBtn.disabled = false;
    saveBtn.style.background = '#8e44ad';
});

// 🟣 Reusable remove function
function removeField(btn) {
    btn.closest('.field-group').remove();
}

// 🟣 Add Education
function addEducation() {
    const div = document.createElement('div');
    div.classList.add('field-group');
    div.innerHTML = `
        <input type="text" name="education_school[]" placeholder="School">
        <input type="text" name="education_degree[]" placeholder="Degree">
        <input type="text" name="education_year[]" placeholder="Year Range">
        <button type="button" class="remove-btn" onclick="removeField(this)">Remove</button>
    `;
    document.getElementById('educationFields').appendChild(div);
}

// 🟣 Add Skill
function addSkill() {
    const div = document.createElement('div');
    div.classList.add('field-group');
    div.innerHTML = `
        <input type="text" name="skills[]" placeholder="Skill">
        <button type="button" class="remove-btn" onclick="removeField(this)">Remove</button>
    `;
    document.getElementById('skillsFields').appendChild(div);
}

// 🟣 Add Experience
function addExperience() {
    const div = document.createElement('div');
    div.classList.add('field-group');
    div.innerHTML = `
        <input type="text" name="exp_role[]" placeholder="Role">
        <input type="text" name="exp_company[]" placeholder="Company">
        <input type="text" name="exp_date[]" placeholder="Date">
        <textarea name="exp_details[]" placeholder="Details"></textarea>
        <button type="button" class="remove-btn" onclick="removeField(this)">Remove</button>
    `;
    document.getElementById('experienceFields').appendChild(div);
}

// 🟣 Add Activity
function addActivity() {
    const div = document.createElement('div');
    div.classList.add('field-group');
    div.innerHTML = `
        <input type="text" name="act_org[]" placeholder="Organization">
        <input type="text" name="act_title[]" placeholder="Title">
        <input type="text" name="act_year[]" placeholder="Year Range">
        <textarea name="act_details[]" placeholder="Details"></textarea>
        <button type="button" class="remove-btn" onclick="removeField(this)">Remove</button>
    `;
    document.getElementById('activitiesFields').appendChild(div);
}

form.addEventListener('input', () => {
    saveBtn.disabled = false;
    saveBtn.style.background = '#8e44ad';
});