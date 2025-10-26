const editBtn = document.getElementById('editBtn');
const saveBtn = document.getElementById('saveBtn');
let isEditing = false;

// ================================
// TOGGLE EDIT MODE
// ================================
editBtn.addEventListener('click', () => {
    isEditing = !isEditing;
    document.querySelectorAll('[contenteditable]').forEach(el => {
        el.contentEditable = isEditing;
        if (isEditing) el.classList.add('editable');
        else el.classList.remove('editable');
    });

    // Enable file upload only when editing
    const fileInput = document.querySelector('input[name="profile_pic"]');
    if (fileInput) fileInput.disabled = !isEditing;

    saveBtn.disabled = !isEditing;
    saveBtn.classList.toggle('active', isEditing);
    editBtn.textContent = isEditing ? '🔒 Done Editing' : '✏️ Edit Resume';
});

// ================================
// SAVE CHANGES
// ================================
saveBtn.addEventListener('click', async () => {
    const formData = new FormData();

    // PERSONAL INFO
    formData.append('fullname', document.getElementById('fullname').textContent.trim());
    formData.append('job_title', document.getElementById('job_title').textContent.trim());
    formData.append('summary', document.getElementById('summary').textContent.trim());
    formData.append('address', document.getElementById('address').textContent.trim());
    formData.append('phone', document.getElementById('phone').textContent.trim());
    formData.append('email', document.getElementById('email').textContent.trim());
    formData.append('linkedin', document.getElementById('linkedin').textContent.trim());
    formData.append('github', document.getElementById('github').textContent.trim());

    // PROFILE PICTURE (if uploaded)
    const fileInput = document.getElementById('profileInput');
    if (fileInput.files[0]) {
        formData.append('profile_pic', fileInput.files[0]);
    }
    
    // EDUCATION
    const educations = [];
    document.querySelectorAll('.education-item').forEach(div => {
        const school = div.querySelector('.school')?.textContent.trim() || '';
        const degree = div.querySelector('.degree')?.textContent.trim() || '';
        const year_range = div.querySelector('.year_range')?.textContent.trim() || '';
        if (school !== '') educations.push({ school, degree, year_range });
    });
    formData.append('education', JSON.stringify(educations));

    // SKILLS
    const skills = [];
    document.querySelectorAll('.skill-item').forEach(el => {
        const val = el.textContent.trim();
        if (val !== '') skills.push(val);
    });
    formData.append('skills', JSON.stringify(skills));

    // EXPERIENCE
    const experiences = [];
    document.querySelectorAll('.experience-item').forEach(div => {
        const company = div.querySelector('.company')?.textContent.trim() || '';
        const role = div.querySelector('.role')?.textContent.trim() || '';
        const date = div.querySelector('.date')?.textContent.trim() || '';
        const details = div.querySelector('.details')?.textContent.trim() || '';
        if (company !== '') experiences.push({ company, role, date, details });
    });
    formData.append('experience', JSON.stringify(experiences));

    // ACTIVITIES
    const activities = [];
    document.querySelectorAll('.activity-item').forEach(div => {
        const organization = div.querySelector('.organization')?.textContent.trim() || '';
        const title = div.querySelector('.title')?.textContent.trim() || '';
        const year_range = div.querySelector('.year_range')?.textContent.trim() || '';
        const details = div.querySelector('.details')?.textContent.trim() || '';
        if (organization !== '') activities.push({ organization, title, year_range, details });
    });
    formData.append('activities', JSON.stringify(activities));

    // ================================
    // SEND TO PHP (update_resume.php)
    // ================================
    try {
        const response = await fetch('update_resume.php', {
            method: 'POST',
            body: formData
        });

        const result = await response.json();
        if (result.success) {
            alert('✅ Resume saved successfully!');
            if (result.newPic) {
            document.getElementById('profileImg').src = `assets/images/${result.newPic}`;
            }
            saveBtn.disabled = true;
            saveBtn.classList.remove('active');
            isEditing = false;
            editBtn.textContent = '✏️ Edit Resume';
        } else {
            alert('❌ Error saving resume: ' + (result.error || 'Unknown error'));
        }
    } catch (err) {
        alert('❌ Failed to save: ' + err.message);
    }
});
