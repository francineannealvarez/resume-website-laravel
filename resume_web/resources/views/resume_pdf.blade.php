<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>{{ $resume->fullname }} - Resume</title>
<style>
    @page {
        margin: 0.5in;
    }

    body {
        font-family: "Times New Roman", serif;
        font-size: 11pt;
        color: #000;
        line-height: 1.3;
    }

    h1 {
        text-align: center;
        font-size: 16pt;
        font-weight: bold;
        margin-bottom: 2px;
        text-transform: uppercase;
    }

    .contact {
        text-align: center;
        font-size: 10pt;
        margin-bottom: 15px;
    }

    hr {
        border: none;
        border-top: 1px solid #000;
        margin: 10px 0 15px 0;
    }

    .section {
        width: 100%;
        padding-right: 0;   /* make sure nothing’s cutting off space */
        margin-right: 0;
    }


    h2 {
        font-size: 11pt;
        font-weight: bold;
        text-transform: uppercase;
        border-bottom: 1px solid #000;
        margin-bottom: 5px;
        padding-bottom: 3px;
    }

    ul {
        margin: 5px 0 0 20px;
        padding: 0;
    }

    li {
        margin-bottom: 3px;
    }

    .experience p, .education p, .activities p {
        margin: 2px 0;
    }

    .title-line {
        display: flex;
        justify-content: space-between;
        align-items: baseline;
        width: 100%;
        box-sizing: border-box;
    }

    .title-line span:first-child {
        font-weight: bold;
        flex-grow: 1;
        margin-right: 20px;
        white-space: nowrap;
        padding-bottom: 2px;
    }

    .title-line span:last-child {
        margin-left: auto;
        text-align: right;
        min-width: 120px; /* ensures it's pushed far right */
        font-style: italic;
        float: right;
        clear: both;
        margin: 3px 0;
    }

    .degree, .details {
        margin-left: 15px;
    }

    /* Tighten for PDF look */
    .experience b, .education b, .activities b {
        font-size: 11pt;
    }

</style>
</head>
<body>
    <h1>{{ strtoupper($resume->fullname) }}</h1>
    <p class="contact">
        {{ $resume->address }} | {{ $resume->phone }} | {{ $resume->email }} <br>
        {{ $resume->linkedin }} | {{ $resume->github }}
    </p>

    @if($skills->isNotEmpty())
    <div class="section skills">
        <h2>Skills</h2>
        <ul>
            @foreach($skills as $s)
                <li>{{ $s->skill_name }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    @if($experience->isNotEmpty())
    <div class="section experience">
        <h2>Experience</h2>
        @foreach($experience as $e)
            <div class="title-line">
                <span><b>{{ $e->role }}</b>, {{ $e->company }}</span>
                <span>{{ $e->date }}</span>
            </div>
            <div class="details">{!! nl2br(e($e->details)) !!}</div>
        @endforeach
    </div>
    @endif

    @if($education->isNotEmpty())
    <div class="section education">
        <h2>Education</h2>
        @foreach($education as $ed)
            <div class="title-line">
                <span><b>{{ $ed->school }}</b></span>
                <span>{{ $ed->year_range }}</span>
            </div>
            <div class="degree">{{ $ed->degree }}</div>
        @endforeach
    </div>
    @endif

    @if($activities->isNotEmpty())
    <div class="section activities">
        <h2>Leadership & Activities</h2>
        @foreach($activities as $a)
            <div class="title-line">
                <span><b>{{ $a->organization }}</b></span>
                <span>{{ $a->year_range }}</span>
            </div>
            <div class="degree"><b>{{ $a->title }}</b> — {{ $a->details }}</div>
        @endforeach
    </div>
    @endif

</body>
</html>
