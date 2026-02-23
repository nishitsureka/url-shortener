<?php

namespace App\Services;

use App\Models\Invitation;
use App\Models\Company;
use Illuminate\Support\Str;

class InvitationService
{
    public function createInvitation(Company $company, string $email, string $role): Invitation
    {
        return Invitation::create([
            'company_id' => $company->id,
            'email' => $email,
            'role' => $role,
            'token' => Str::uuid(),
        ]);
    }
}