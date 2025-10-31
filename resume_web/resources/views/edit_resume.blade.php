@php
use Illuminate\Support\Str;
@endphp


<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Edit Resume</title>
<link rel="stylesheet" href="{{ asset('css/styles_edit.css') }}">
<script defer src="{{ asset('js/script_edit.js') }}"></script>
</head>
<body>

    <div class="container">
    <div class="header-section">
        <a href="{{ route('resume') }}" class="btn back-btn">⬅ Back to View Resume</a>
        <h2>Edit Resume</h2>
    </div>
    
    <!-- rest of your form -->
    <!-- Success/Error messages -->
    @if(session('status'))
        <p class="success">✅ {{ session('status') }}</p>
    @endif

    <form id="resumeForm" method="POST" action="{{ route('resume.update') }}" enctype="multipart/form-data">
        @csrf
        
        <h3>Profile Picture</h3>
        <div class="profile-pic-container">
            @php
                $picPath = $resume->profile_pic ?? 'default.png';
                $imgUrl = Str::startsWith($picPath, 'resumes/') ? asset('storage/'.$picPath) : asset('images/'.$picPath);
            @endphp
            <img src="{{ $imgUrl }}" 
                 alt="Profile Picture" class="profile-pic-preview"
                 style="width:120px; height:120px; border-radius:50%; object-fit:cover;">
            <input type="file" name="profile_pic" accept="image/*">
        </div>

        <h3>Personal Info</h3>
        <input type="text" name="fullname" placeholder="Full Name" value="{{ old('fullname', $resume->fullname ?? '') }}">
        <input type="text" name="job_title" placeholder="Job Title" value="{{ old('job_title', $resume->job_title ?? '') }}">
        <textarea name="summary" placeholder="Professional Summary">{{ old('summary', $resume->summary ?? '') }}</textarea>
        <input type="text" name="address" placeholder="Address" value="{{ old('address', $resume->address ?? '') }}">
        <input type="text" name="phone" placeholder="Phone" value="{{ old('phone', $resume->phone ?? '') }}">
        <input type="email" name="email" placeholder="Email" value="{{ old('email', $resume->email ?? '') }}">
        <input type="text" name="linkedin" placeholder="LinkedIn" value="{{ old('linkedin', $resume->linkedin ?? '') }}">
        <input type="text" name="github" placeholder="GitHub" value="{{ old('github', $resume->github ?? '') }}">

        <h3>Education</h3>
        <div id="educationFields">
            @forelse($education as $e)
                <div class="field-group">
                    <input type="text" name="education_school[]" placeholder="School" value="{{ $e->school }}">
                    <input type="text" name="education_degree[]" placeholder="Degree" value="{{ $e->degree }}">
                    <input type="text" name="education_year[]" placeholder="Year Range" value="{{ $e->year_range }}">
                    <button type="button" class="remove-btn" onclick="removeField(this)">Remove</button>
                </div>
            @empty
                <div class="field-group">
                    <input type="text" name="education_school[]" placeholder="School">
                    <input type="text" name="education_degree[]" placeholder="Degree">
                    <input type="text" name="education_year[]" placeholder="Year Range">
                </div>
            @endforelse
        </div>
        <button type="button" onclick="addEducation()">Add Education</button>

        <h3>Skills</h3>
        <div id="skillsFields">
            @forelse($skills as $s)
                <div class="field-group">
                    <input type="text" name="skills[]" placeholder="Skill" value="{{ $s->skill_name }}">
                    <button type="button" class="remove-btn" onclick="removeField(this)">Remove</button>
                </div>
            @empty
                <div class="field-group">
                    <input type="text" name="skills[]" placeholder="Skill">
                </div>
            @endforelse
        </div>
        <button type="button" onclick="addSkill()">Add Skill</button>

        <h3>Experience</h3>
        <div id="experienceFields">
            @forelse($experience as $exp)
                <div class="field-group">
                    <input type="text" name="exp_role[]" placeholder="Role" value="{{ $exp->role }}">
                    <input type="text" name="exp_company[]" placeholder="Company" value="{{ $exp->company }}">
                    <input type="text" name="exp_date[]" placeholder="Date" value="{{ $exp->date }}">
                    <textarea name="exp_details[]" placeholder="Details">{{ $exp->details }}</textarea>
                    <button type="button" class="remove-btn" onclick="removeField(this)">Remove</button>
                </div>
            @empty
                <div class="field-group">
                    <input type="text" name="exp_role[]" placeholder="Role">
                    <input type="text" name="exp_company[]" placeholder="Company">
                    <input type="text" name="exp_date[]" placeholder="Date">
                    <textarea name="exp_details[]" placeholder="Details"></textarea>
                </div>
            @endforelse
        </div>
        <button type="button" onclick="addExperience()">Add Experience</button>

        <h3>Activities</h3>
        <div id="activitiesFields">
            @forelse($activities as $a)
                <div class="field-group">
                    <input type="text" name="act_org[]" placeholder="Organization" value="{{ $a->organization }}">
                    <input type="text" name="act_title[]" placeholder="Title" value="{{ $a->title }}">
                    <input type="text" name="act_year[]" placeholder="Year Range" value="{{ $a->year_range }}">
                    <textarea name="act_details[]" placeholder="Details">{{ $a->details }}</textarea>
                    <button type="button" class="remove-btn" onclick="removeField(this)">Remove</button>
                </div>
            @empty
                <div class="field-group">
                    <input type="text" name="act_org[]" placeholder="Organization">
                    <input type="text" name="act_title[]" placeholder="Title">
                    <input type="text" name="act_year[]" placeholder="Year Range">
                    <textarea name="act_details[]" placeholder="Details"></textarea>
                </div>
            @endforelse
        </div>
        <button type="button" onclick="addActivity()">Add Activity</button>

        <button type="submit" id="saveBtn">💾 Save Resume</button>
    </form>
</div>

<script>
// Check saved theme and apply it
const currentTheme = localStorage.getItem('theme') || 'light';
if (currentTheme === 'dark') {
    document.body.classList.add('dark-mode');
}
</script>

</body>
</html>
