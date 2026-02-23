<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\Invitation;
use App\Models\User;
use App\Services\InvitationService;
use App\Http\Requests\StoreInvitationRequest;
use Illuminate\Support\Facades\Hash;

class InvitationController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        if ($user->isSuperAdmin()) {
            $invitations = Invitation::latest()->get();
        } else {
            $invitations = Invitation::where('company_id', $user->company_id)
                ->latest()
                ->get();
        }

        return view('invitations.index', compact('invitations'));
    }

    public function store(StoreInvitationRequest $request, InvitationService $service)
    {
        $user = auth()->user();

        if ($user->isSuperAdmin()) {
            $company = Company::create([
                'name' => $request->company_name
            ]);
        } else {
            $company = $user->company;
        }

        $service->createInvitation(
            $company,
            $request->email,
            $request->role
        );

        return redirect()
            ->route('invitations.index')
            ->with('success', 'Invitation created successfully.');
    }

    public function accept($token)
    {
        $invitation = Invitation::where('token', $token)->firstOrFail();

        return view('invitations.accept', compact('invitation'));
    }

    public function completeRegistration($token)
    {
        $invitation = Invitation::where('token', $token)->firstOrFail();

        $user = User::create([
            'name' => request('name'),
            'email' => $invitation->email,
            'password' => Hash::make(request('password')),
            'role' => $invitation->role,
            'company_id' => $invitation->company_id,
        ]);

        $invitation->delete();

        auth()->login($user);

        return redirect()->route('dashboard');
    }
}