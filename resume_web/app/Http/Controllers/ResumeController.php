<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\Resume;
use App\Models\User;;

class ResumeController extends Controller
{

    public function index()
    {
        $user = Auth::user();

        // Fetch latest resume version
        $resume = $user->resumes()->latest()->first();

        if (!$resume) {
            return view('dashboard', [
                'resume' => null,
                'skills' => [],
                'experience' => [],
                'education' => [],
                'activities' => []
            ]);
        }

        // Eager load child relationships
        $resume->load(['skills', 'experiences', 'education', 'activities']);

        return view('dashboard', [
            'resume' => $resume,
            'skills' => $resume->skills,
            'experience' => $resume->experiences,
            'education' => $resume->education,
            'activities' => $resume->activities,
        ]);
    }

    public function edit()
    {
        $user = Auth::user();

        // Fetch latest resume version
        $resume = $user->resumes()->latest()->first();

        if (!$resume) {
            $resume = $user->resumes()->create([
                'fullname' => $user->username ?? 'New User',
                'profile_pic' => 'default.png'
            ]);
        }

        // Eager load child relationships for edit view as well
        $resume->load(['skills', 'experiences', 'education', 'activities']);

        return view('edit_resume', [
            'resume' => $resume,
            'skills' => $resume->skills,
            'experience' => $resume->experiences,
            'education' => $resume->education,
            'activities' => $resume->activities,
        ]);
    }


    public function update(Request $request)
    {
        $user = Auth::user();

        // Validate input
        $validated = $request->validate([
            'fullname' => 'required|string|max:255',
            'job_title' => 'nullable|string|max:255',
            'summary' => 'nullable|string',
            'address' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:50',
            'email' => 'nullable|email|max:255',
            'linkedin' => 'nullable|string|max:255',
            'github' => 'nullable|string|max:255',
            'profile_pic' => 'nullable|image|mimes:jpg,jpeg,png,gif|max:10240',

            'education_school.*' => 'nullable|string|max:255',
            'education_degree.*' => 'nullable|string|max:255',
            'education_year.*' => 'nullable|string|max:100',
            'skills.*' => 'nullable|string|max:255',
            'exp_role.*' => 'nullable|string|max:255',
            'exp_company.*' => 'nullable|string|max:255',
            'exp_date.*' => 'nullable|string|max:100',
            'exp_details.*' => 'nullable|string',
            'act_org.*' => 'nullable|string|max:255',
            'act_title.*' => 'nullable|string|max:255',
            'act_year.*' => 'nullable|string|max:100',
            'act_details.*' => 'nullable|string',
        ]);

        // Handle profile picture
        $profilePicPath = 'default.png';
        if ($request->hasFile('profile_pic')) {
            $file = $request->file('profile_pic');
            if ($file->isValid()) {
                $profilePicPath = $file->store('resumes', 'public');
            } else {
                // Optional: log error
                \Log::error('Profile pic upload invalid');
            }
        } 

        // --- Create a new resume version ---
        $resume = $user->resumes()->create([
            'fullname' => $validated['fullname'],
            'job_title' => $validated['job_title'] ?? null,
            'summary' => $validated['summary'] ?? null,
            'address' => $validated['address'] ?? null,
            'phone' => $validated['phone'] ?? null,
            'email' => $validated['email'] ?? null,
            'linkedin' => $validated['linkedin'] ?? null,
            'github' => $validated['github'] ?? null,
            'profile_pic' => $profilePicPath,
        ]);

        $resumeId = $resume->resume_id;

        // --- Insert child rows for this resume only ---

        // Skills
        if ($request->filled('skills')) {
            foreach ($request->input('skills') as $skillName) {
                $skillName = trim($skillName);
                if ($skillName === '') continue;
                $user->skills()->create([
                    'skill_name' => $skillName,
                    'resume_id' => $resumeId
                ]);
            }
        }

        // Education
        if ($request->filled('education_school')) {
            $schools = $request->input('education_school');
            $degrees = $request->input('education_degree');
            $years = $request->input('education_year');

            foreach ($schools as $i => $school) {
                $school = trim($school);
                if ($school === '') continue;
                $user->education()->create([
                    'school' => $school,
                    'degree' => $degrees[$i] ?? '',
                    'year_range' => $years[$i] ?? '',
                    'resume_id' => $resumeId
                ]);
            }
        }

        // Experience
        if ($request->filled('exp_company')) {
            $roles = $request->input('exp_role');
            $companies = $request->input('exp_company');
            $dates = $request->input('exp_date');
            $details = $request->input('exp_details');

            foreach ($companies as $i => $company) {
                $company = trim($company);
                if ($company === '') continue;
                $user->experiences()->create([
                    'role' => $roles[$i] ?? '',
                    'company' => $company,
                    'date' => $dates[$i] ?? '',
                    'details' => $details[$i] ?? '',
                    'resume_id' => $resumeId
                ]);
            }
        }

        // Activities
        if ($request->filled('act_org')) {
            $orgs = $request->input('act_org');
            $titles = $request->input('act_title');
            $years = $request->input('act_year');
            $detailsArr = $request->input('act_details');

            foreach ($orgs as $i => $org) {
                $org = trim($org);
                if ($org === '') continue;
                $user->activities()->create([
                    'organization' => $org,
                    'title' => $titles[$i] ?? '',
                    'year_range' => $years[$i] ?? '',
                    'details' => $detailsArr[$i] ?? '',
                    'resume_id' => $resumeId
                ]);
            }
        }


        return redirect()->route('resume.edit')->with('status', 'Resume saved successfully!');
    }

    public function download()
    {
        $user = Auth::user();

        $resume = $user->resumes()->latest()->first();

        if (!$resume) abort(404, 'No resume found.');

        $skills = $resume->skills ?? [];
        $experience = $resume->experiences ?? [];
        $education = $resume->education ?? [];
        $activities = $resume->activities ?? [];

        $pdf = Pdf::loadView('resume_pdf', compact('resume', 'skills', 'experience', 'education', 'activities'))
            ->setPaper('a4');

        return $pdf->download('resume_' . $user->username . '.pdf');
    }

    // Public view - no login needed
    public function publicView($id)
    {
        // Find user by ID (no auth needed)
        $user = User::findOrFail($id);
        
        // Fetch latest resume for that user
        $resume = $user->resumes()->latest()->first();

        if (!$resume) {
            abort(404, 'Resume not found');
        }

        // Eager load child relationships
        $resume->load(['skills', 'experiences', 'education', 'activities']);

        return view('public_resume', [  // Different view!
            'resume' => $resume,
            'skills' => $resume->skills,
            'experience' => $resume->experiences,
            'education' => $resume->education,
            'activities' => $resume->activities,
        ]);
    }
}
