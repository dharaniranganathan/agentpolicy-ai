<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class TeamController extends Controller
{
    private const ASSIGNABLE_ROLES = ['admin', 'agent', 'accountant', 'viewer'];

    public function index(Request $request)
    {
        abort_unless(in_array($request->user()->role, ['owner', 'admin'], true), 403);
        return view('team.index', [
            'members' => User::where('agency_id', $request->user()->agency_id)->orderBy('name')->paginate(20),
            'roles' => $request->user()->role === 'owner' ? self::ASSIGNABLE_ROLES : ['agent', 'accountant', 'viewer'],
        ]);
    }

    public function store(Request $request)
    {
        $actor = $request->user();
        abort_unless(in_array($actor->role, ['owner', 'admin'], true), 403);
        $roles = $actor->role === 'owner' ? self::ASSIGNABLE_ROLES : ['agent', 'accountant', 'viewer'];
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:190', 'unique:users,email'],
            'password' => ['required', 'string', 'min:10', 'confirmed'],
            'role' => ['required', Rule::in($roles)],
        ]);
        User::create([
            'agency_id' => $actor->agency_id, 'name' => $data['name'], 'email' => $data['email'],
            'password' => Hash::make($data['password']), 'role' => $data['role'],
            'locale' => $actor->locale ?? 'en', 'is_active' => true,
        ]);
        return back()->with('success', 'Team member created.');
    }

    public function update(Request $request, User $member)
    {
        $actor = $request->user();
        abort_unless(in_array($actor->role, ['owner', 'admin'], true), 403);
        abort_unless($member->agency_id === $actor->agency_id, 404);
        abort_if($member->id === $actor->id, 422, 'You cannot change your own role here.');
        abort_if($member->role === 'owner' || ($actor->role === 'admin' && $member->role === 'admin'), 403, 'This team member role cannot be changed by your account.');
        $roles = $actor->role === 'owner' ? self::ASSIGNABLE_ROLES : ['agent', 'accountant', 'viewer'];
        $data = $request->validate([
            'role' => ['required', Rule::in($roles)],
            'is_active' => ['required', 'boolean'],
        ]);
        $member->update($data);
        return back()->with('success', 'Team member permissions updated.');
    }
}
