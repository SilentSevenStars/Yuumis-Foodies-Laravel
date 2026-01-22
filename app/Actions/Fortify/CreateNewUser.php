<?php

namespace App\Actions\Fortify;

use App\Models\Customer;
use App\Models\User;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Laravel\Fortify\Contracts\CreatesNewUsers;

class CreateNewUser implements CreatesNewUsers
{
    use PasswordValidationRules;

    /**
     * Validate and create a newly registered user.
     *
     * @param  array<string, string>  $input
     */
    public function create(array $input): User
    {
        Validator::make($input, [
            'first_name' => ['required', 'string', 'max:255'],
            'middle_name' => ['nullable', 'string', 'max:255'],
            'last_name' => ['required', 'string', 'max:255'],
            'address' => ['required', 'string', 'max:255'],
            'contact_number' => ['required', 'string', 'max:11'],
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                Rule::unique(User::class),
            ],
            'password' => $this->passwordRules(),
        ])->validate();

        $middleInitial = $input['middle_name'] ? strtoupper(substr($input['middle_name'], 0, 1)) . '.' : '';
        $formattedName = trim(
            "{$input['first_name']} {$input['middle_name']} {$input['last_name']}"
        );

        if ($input['middle_name']) {
            $formattedName = "{$input['first_name']} {$middleInitial} {$input['last_name']}";
        }

        $user = User::create([
            'name' => $formattedName,
            'email' => $input['email'],
            'password' => $input['password'],
        ]);

        $user->assignRole('Customer');

        Customer::create([
            'user_id' => $user->id,
            'first_name' => $input['first_name'],
            'middle_name' => $input['middle_name'],
            'last_name' => $input['last_name'],
            'address' => $input['address'],
            'contact_number' => $input['contact_number'],
        ]);

        return $user;
    }
}
