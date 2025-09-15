<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProjectController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $user = Auth::user();
        
        // Check if user has a student profile
        if (!$user->student) {
            // Redirect to create student profile or show error
            return redirect()->route('dashboard')->with('error', 'You need to create a student profile before accessing projects.');
        }
        
        $student = $user->student;
        $projects = $student->projects;

        return view('projects.index', compact('projects'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $user = Auth::user();
        
        // Temporarily bypass student profile check for debugging
        // if (!$user->student) {
        //     return redirect()->route('dashboard')->with('error', 'You need to create a student profile before creating projects.');
        // }
        
        return view('projects.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $user = Auth::user();
        
        // Check if user has a student profile
        if (!$user->student) {
            return redirect()->route('dashboard')->with('error', 'You need to create a student profile before creating projects.');
        }
        
        $request->validate([
            'title' => 'required|string|max:255',
            'short_description' => 'nullable|string|max:200',
            'description' => 'required|string',
            'category' => 'nullable|string|max:100',
            'problem_statement' => 'required|string',
            'solution_overview' => 'required|string',
            'technology_stack' => 'nullable|string',
            'development_stage' => 'nullable|string|max:100',
            'team_size' => 'nullable|string|max:50',
            'target_market' => 'nullable|string|max:200',
            'business_model' => 'nullable|string|max:200',
            'competitive_advantage' => 'nullable|string',
            'funding_amount_needed' => 'nullable|numeric|min:0',
            'funding_stage' => 'nullable|string|max:100',
            'equity_offered' => 'nullable|string|max:50',
            'timeline' => 'nullable|string|max:100',
            'milestones' => 'nullable|string',
            'live_url' => 'nullable|url',
            'source_code_url' => 'nullable|url',
            'demo_video_url' => 'nullable|url',
            'tags' => 'nullable|string',
            'project_images.*' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'presentation_file' => 'nullable|file|mimes:pdf,ppt,pptx|max:10240',
            'business_plan' => 'nullable|file|mimes:pdf,doc,docx|max:10240',
        ]);

        $student = $user->student;

        // Prepare project data
        $projectData = [
            'title' => $request->title,
            'short_description' => $request->short_description,
            'description' => $request->description,
            'category' => $request->category,
            'problem_statement' => $request->problem_statement,
            'solution_overview' => $request->solution_overview,
            'technology_stack' => $request->technology_stack ? json_encode(explode(',', $request->technology_stack)) : null,
            'development_stage' => $request->development_stage,
            'team_size' => $request->team_size,
            'target_market' => $request->target_market,
            'business_model' => $request->business_model,
            'competitive_advantage' => $request->competitive_advantage,
            'funding_amount_needed' => $request->funding_amount_needed,
            'funding_stage' => $request->funding_stage,
            'equity_offered' => $request->equity_offered,
            'timeline' => $request->timeline,
            'milestones' => $request->milestones ? json_encode(explode(',', $request->milestones)) : null,
            'live_url' => $request->live_url,
            'source_code_url' => $request->source_code_url,
            'demo_video_url' => $request->demo_video_url,
            'tags' => $request->tags ? json_encode(explode(',', $request->tags)) : null,
            'status' => 'draft',
            'approved' => false,
            'student_id' => $student->id,
        ];

        // Handle file uploads
        if ($request->hasFile('project_images')) {
            $imagePaths = [];
            foreach ($request->file('project_images') as $image) {
                $path = $image->store('project-images', 'public');
                $imagePaths[] = $path;
            }
            $projectData['project_images'] = json_encode($imagePaths);
        }

        if ($request->hasFile('presentation_file')) {
            $projectData['presentation_file'] = $request->file('presentation_file')->store('presentations', 'public');
        }

        if ($request->hasFile('business_plan')) {
            $projectData['business_plan'] = $request->file('business_plan')->store('business-plans', 'public');
        }

        $project = $student->projects()->create($projectData);

        return redirect()->route('projects.show', $project)->with('success', 'Project created successfully! It will be reviewed by our team.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Project $project)
    {
        return view('projects.show', compact('project'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Project $project)
    {
        return view('projects.edit', compact('project'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Project $project)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'short_description' => 'nullable|string|max:200',
            'description' => 'required|string',
            'category' => 'nullable|string|max:100',
            'problem_statement' => 'required|string',
            'solution_overview' => 'required|string',
            'technology_stack' => 'nullable|string',
            'development_stage' => 'nullable|string|max:100',
            'team_size' => 'nullable|string|max:50',
            'target_market' => 'nullable|string|max:200',
            'business_model' => 'nullable|string|max:200',
            'competitive_advantage' => 'nullable|string',
            'funding_amount_needed' => 'nullable|numeric|min:0',
            'funding_stage' => 'nullable|string|max:100',
            'equity_offered' => 'nullable|string|max:50',
            'timeline' => 'nullable|string|max:100',
            'milestones' => 'nullable|string',
            'live_url' => 'nullable|url',
            'source_code_url' => 'nullable|url',
            'demo_video_url' => 'nullable|url',
            'tags' => 'nullable|string',
            'project_images.*' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'presentation_file' => 'nullable|file|mimes:pdf,ppt,pptx|max:10240',
            'business_plan' => 'nullable|file|mimes:pdf,doc,docx|max:10240',
        ]);

        // Prepare update data
        $updateData = [
            'title' => $request->title,
            'short_description' => $request->short_description,
            'description' => $request->description,
            'category' => $request->category,
            'problem_statement' => $request->problem_statement,
            'solution_overview' => $request->solution_overview,
            'technology_stack' => $request->technology_stack ? json_encode(explode(',', $request->technology_stack)) : null,
            'development_stage' => $request->development_stage,
            'team_size' => $request->team_size,
            'target_market' => $request->target_market,
            'business_model' => $request->business_model,
            'competitive_advantage' => $request->competitive_advantage,
            'funding_amount_needed' => $request->funding_amount_needed,
            'funding_stage' => $request->funding_stage,
            'equity_offered' => $request->equity_offered,
            'timeline' => $request->timeline,
            'milestones' => $request->milestones ? json_encode(explode(',', $request->milestones)) : null,
            'live_url' => $request->live_url,
            'source_code_url' => $request->source_code_url,
            'demo_video_url' => $request->demo_video_url,
            'tags' => $request->tags ? json_encode(explode(',', $request->tags)) : null,
        ];

        // Handle file uploads
        if ($request->hasFile('project_images')) {
            $imagePaths = [];
            foreach ($request->file('project_images') as $image) {
                $path = $image->store('project-images', 'public');
                $imagePaths[] = $path;
            }
            $updateData['project_images'] = json_encode($imagePaths);
        }

        if ($request->hasFile('presentation_file')) {
            $updateData['presentation_file'] = $request->file('presentation_file')->store('presentations', 'public');
        }

        if ($request->hasFile('business_plan')) {
            $updateData['business_plan'] = $request->file('business_plan')->store('business-plans', 'public');
        }

        $project->update($updateData);

        return redirect()->route('projects.show', $project)->with('success', 'Project updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Project $project)
    {
        $project->delete();

        return redirect()->route('projects.index');
    }
}
