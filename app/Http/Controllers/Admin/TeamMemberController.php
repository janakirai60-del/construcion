<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\TeamMemberRequest;
use App\Http\Traits\HandlesImageUploads;
use App\Models\TeamMember;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class TeamMemberController extends Controller
{
    use HandlesImageUploads;

    public function index(): View
    {
        return view('admin.team.index', [
            'members' => TeamMember::orderBy('sort_order')->paginate(15),
        ]);
    }

    public function create(): View
    {
        return view('admin.team.form', ['member' => new TeamMember]);
    }

    public function store(TeamMemberRequest $request): RedirectResponse
    {
        $data = $this->resolveUploadedImage($request, $request->validated(), 'image_upload', 'team');
        $data['is_active'] = $request->boolean('is_active');
        $data['sort_order'] = $data['sort_order'] ?? 0;

        TeamMember::create($data);

        return redirect()->route('admin.team.index')->with('success', 'Team member added successfully.');
    }

    public function edit(TeamMember $team): View
    {
        return view('admin.team.form', ['member' => $team]);
    }

    public function update(TeamMemberRequest $request, TeamMember $team): RedirectResponse
    {
        $data = $this->resolveUploadedImage($request, $request->validated(), 'image_upload', 'team', $team->image);
        $data['is_active'] = $request->boolean('is_active');

        $team->update($data);

        return redirect()->route('admin.team.index')->with('success', 'Team member updated successfully.');
    }

    public function destroy(TeamMember $team): RedirectResponse
    {
        $team->delete();

        return redirect()->route('admin.team.index')->with('success', 'Team member deleted.');
    }
}
