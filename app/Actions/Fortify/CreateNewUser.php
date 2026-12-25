<?php

namespace App\Actions\Fortify;

use App\Concerns\PasswordValidationRules;
use App\Concerns\ProfileValidationRules;
use App\Models\User;
use Illuminate\Support\Facades\Validator;
use Laravel\Fortify\Contracts\CreatesNewUsers;

class CreateNewUser implements CreatesNewUsers
{
    use PasswordValidationRules, ProfileValidationRules;

    /**
     * Validate and create a newly registered customer user.
     *
     * @param  array<string, mixed>  $input
     */
    public function create(array $input): User
    {
        Validator::make($input, [
            ...$this->profileRules(),
            'phone' => ['nullable', 'string', 'max:30'],
            'password' => $this->passwordRules(),
        ])->validate();

        return User::query()->create([
            'name' => (string) $input['name'],
            'email' => (string) $input['email'],
            'phone' => isset($input['phone']) && $input['phone'] !== '' ? (string) $input['phone'] : null,
            'password' => (string) $input['password'],
            'role' => User::ROLE_CUSTOMER,
            'is_active' => true,
        ]);
    }
}
