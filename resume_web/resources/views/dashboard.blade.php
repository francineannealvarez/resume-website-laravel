@php
use Illuminate\Support\Str;
@endphp

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Resume - {{ $resume->fullname ?? 'No Name Yet' }}</title>
<link rel="stylesheet" href="{{ asset('css/styles_dashboard.css') }}">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>

    <div class="top-bar">
        <div class="dark-mode-toggle" onclick="toggleDarkMode()">
            <span class="toggle-icon">☀️</span>
            <div class="toggle-switch"></div>
            <span class="toggle-icon">🌙</span>
        </div>
        
        <div class="button-group">
            <a href="{{ route('resume.public', ['id' => auth()->id()]) }}" target="_blank" class="btn share-btn">
                <i class="fas fa-link"></i> Share Resume
            </a>
            <a href="{{ route('resume.edit') }}" class="btn edit-btn">
                <i class="fas fa-pencil-alt"></i> Edit Resume
            </a>
            <a href="{{ route('resume.download') }}" class="btn download-btn">
                <i class="fas fa-download"></i> Download PDF
            </a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn logout-btn">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </button>
            </form>
        </div>
    </div>

    <div class="resume-wrapper">
        <!-- Left Panel -->
        <div class="left-panel">
            <div class="profile-pic">
                @php
                    $picPath = $resume->profile_pic ?? 'default.png';
                    $imgUrl = Str::startsWith($picPath, 'resumes/') ? asset('storage/'.$picPath) : asset('images/'.$picPath);
                @endphp
                <img src="{{ $imgUrl }}" alt="Profile Photo">
            </div>

            <h1 id="fullname">{{ $resume->fullname ?? '' }}</h1>
            <p class="job-title" id="job_title">{{ $resume->job_title ?? '' }}</p>

            <div class="section summary">
                <h3>Professional Summary</h3>
                <p id="summary">{!! nl2br(e($resume->summary ?? '')) !!}</p>
            </div>
            <div class="section contact-info">
                <h3>Contact</h3>
                <p id="address"><strong>Address:</strong> {{ $resume->address ?? '' }}</p>
                <p id="phone"><strong>Phone:</strong> {{ $resume->phone ?? '' }}</p>
                <p id="email"><strong>Email:</strong> {{ $resume->email ?? '' }}</p>
                <p id="linkedin"><strong>LinkedIn:</strong> {{ $resume->linkedin ?? '' }}</p>
                <p id="github"><strong>GitHub:</strong> {{ $resume->github ?? '' }}</p>
            </div>
        </div>

        <!-- Right Panel -->
        <div class="right-panel">

            <!-- Skills -->
            @if($skills->isNotEmpty())
            <div class="section-box">
                <h2>Skills</h2>
                <ul id="skillsList">
                    @foreach($skills as $s)
                        <li data-id="{{ $s->skill_id }}">{{ $s->skill_name }}</li>
                    @endforeach
                </ul>
            </div>
            @endif

            <!-- Experience -->
            @if($experience->isNotEmpty())
            <div class="section-box">
                <h2>Experience</h2>
                @foreach($experience as $e)
                    <div class="exp-item" data-id="{{ $e->exp_id }}">
                    <div class="exp-top">
                        <span class="company">{{ $e->company }}</span>
                        <span class="date">{{ $e->date }}</span>
                    </div>
                    <div class="exp-bottom">
                        <b class="role">{{ $e->role }}</b>
                        <p class="details">{!! nl2br(e($e->details)) !!}</p>
                    </div>
                </div>
                @endforeach
            </div>
            @endif

            <!-- Education -->
            @if($education->isNotEmpty())
            <div class="section-box">
                <h2>Education</h2>
                @foreach($education as $ed)
                <div class="edu-item" data-id="{{ $ed->educ_id }}">
                    <div class="edu-top">
                        <span class="school">{{ $ed->school }}</span>
                        <span class="date">{{ $ed->year_range }}</span>
                    </div>
                    @if($ed->degree)
                    <div class="edu-bottom">
                        <span class="degree">{{ $ed->degree }}</span>
                    </div>
                    @endif
                </div>
                @endforeach
            </div>
            @endif

            <!-- Activities -->
            @if($activities->isNotEmpty())
            <div class="section-box">
                <h2>Leadership & Activities</h2>
                @foreach($activities as $a)
                <div class="act-item" data-id="{{ $a->act_id }}">
                    <div class="act-top">
                        <span class="organization">{{ $a->organization }}</span>
                        <span class="year_range">{{ $a->year_range }}</span>
                    </div>
                    <div class="act-bottom">
                        <span class="title">{{ $a->title }}</span><br>
                        <span class="details">{{ $a->details }}</span>
                    </div>
                </div>
                @endforeach
            </div>
            @endif
        </div>
    </div>

    <!-- Login success popup -->
    @if(session('login_success'))
    <div id="successPopup" class="popup">✅ Login Successful</div>
    <script>
        const popup = document.getElementById("successPopup");
        popup.classList.add("show");
        setTimeout(() => popup.classList.remove("show"), 2500);
    </script>
    @endif

    <script>
    const currentTheme = localStorage.getItem('theme') || 'light';
    if (currentTheme === 'dark') {
        document.body.classList.add('dark-mode');
    }

    function toggleDarkMode() {
        document.body.classList.toggle('dark-mode');
        
        // Save preference
        const theme = document.body.classList.contains('dark-mode') ? 'dark' : 'light';
        localStorage.setItem('theme', theme);
    }
</script>
</body>
</html>
