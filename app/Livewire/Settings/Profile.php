<?php

namespace App\Livewire\Settings;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Livewire\Component;
use Livewire\WithFileUploads;

class Profile extends Component
{
    use WithFileUploads;

    // Basic Info
    public string $name = '';
    public string $email = '';

    // Profile Info
    public string $first_name = '';
    public string $middle_name = '';
    public string $last_name = '';
    public string $contact_number = '';
    public string $address = '';

    // Image
    public $image;
    public $existing_image = null;
    public bool $uploading = false;

    // Role Info
    public string $userRole = '';
    public string $storageFolder = '';

    /**
     * Mount the component.
     */
    public function mount(): void
    {
        $user = Auth::user();
        $this->name = $user->name;
        $this->email = $user->email;

        // Determine user role and get profile data
        if ($user->hasRole('Super Admin') || $user->hasRole('Admin') || $user->hasRole('Employee')) {
            $this->userRole = 'employee';
            $this->storageFolder = 'employee';

            if ($user->employee) {
                $this->first_name = $user->employee->first_name ?? '';
                $this->middle_name = $user->employee->middle_name ?? '';
                $this->last_name = $user->employee->last_name ?? '';
                $this->contact_number = $user->employee->contact_number ?? '';
                $this->address = $user->employee->address ?? '';
                $this->existing_image = $user->employee->image ?? null;
            }
        } elseif ($user->hasRole('Customer')) {
            $this->userRole = 'customer';
            $this->storageFolder = 'customer';

            if ($user->customer) {
                $this->first_name = $user->customer->first_name ?? '';
                $this->middle_name = $user->customer->middle_name ?? '';
                $this->last_name = $user->customer->last_name ?? '';
                $this->contact_number = $user->customer->contact_number ?? '';
                $this->address = $user->customer->address ?? '';
                $this->existing_image = $user->customer->image ?? null;
            }
        } elseif ($user->hasRole('Delivery Personnel')) {
            $this->userRole = 'delivery';
            $this->storageFolder = 'delivery-personnel';

            if ($user->deliveryPersonnel) {
                $this->first_name = $user->deliveryPersonnel->first_name ?? '';
                $this->middle_name = $user->deliveryPersonnel->middle_name ?? '';
                $this->last_name = $user->deliveryPersonnel->last_name ?? '';
                $this->contact_number = $user->deliveryPersonnel->contact_number ?? '';
                $this->address = $user->deliveryPersonnel->address ?? '';
                $this->existing_image = $user->deliveryPersonnel->image ?? null;
            }
        }
    }

    /**
     * Update the profile information for the currently authenticated user.
     */
    public function updateProfileInformation(): void
    {
        $user = Auth::user();

        // Validate basic info
        $validated = $this->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'string',
                'lowercase',
                'email',
                'max:255',
                Rule::unique(User::class)->ignore($user->id),
            ],
            'first_name' => ['required', 'string', 'max:255'],
            'middle_name' => ['nullable', 'string', 'max:255'],
            'last_name' => ['required', 'string', 'max:255'],
            'contact_number' => ['required', 'string', 'max:11'],
            'address' => ['required', 'string', 'max:255'],
            'image' => ['nullable', 'image', 'max:2048'], // 2MB Max
        ]);

        // Update user table
        $user->fill([
            'name' => $validated['name'],
            'email' => $validated['email'],
        ]);

        if ($user->isDirty('email')) {
            $user->email_verified_at = null;
        }

        $user->save();

        // Handle image upload - KEEP existing image if no new upload
        $imagePath = $this->existing_image;
        if ($this->image) {
            // Delete old image if exists
            if ($this->existing_image && Storage::disk('public')->exists($this->existing_image)) {
                Storage::disk('public')->delete($this->existing_image);
            }

            // Store new image
            $imagePath = $this->image->store($this->storageFolder, 'public');
        }

        // Prepare profile data - only include image if there's a path
        $profileData = [
            'first_name' => $validated['first_name'],
            'middle_name' => $validated['middle_name'],
            'last_name' => $validated['last_name'],
            'contact_number' => $validated['contact_number'],
            'address' => $validated['address'],
        ];

        // Only add image to profileData if we have a path
        if ($imagePath) {
            $profileData['image'] = $imagePath;
        }

        // Update profile based on role using hasRole
        if ($user->hasRole('Super Admin') || $user->hasRole('Admin') || $user->hasRole('Employee')) {
            if ($user->employee) {
                $user->employee->update($profileData);
            } else {
                $user->employee()->create(array_merge($profileData, ['user_id' => $user->id]));
            }
        } elseif ($user->hasRole('Customer')) {
            if ($user->customer) {
                $user->customer->update($profileData);
            } else {
                $user->customer()->create(array_merge($profileData, ['user_id' => $user->id]));
            }
        } elseif ($user->hasRole('Delivery Personnel')) {
            if ($user->deliveryPersonnel) {
                $user->deliveryPersonnel->update($profileData);
            } else {
                // If creating new delivery personnel, you need vehicle_id
                $user->deliveryPersonnel()->create(array_merge($profileData, [
                    'user_id' => $user->id,
                    'availability_status' => 'active',
                    'vehicle_id' => 1 // You might want to handle this differently
                ]));
            }
        }

        // Refresh the user relationships to get updated data
        $user->refresh();

        // Update the existing_image property with the saved path
        if ($user->hasRole('Super Admin') || $user->hasRole('Admin') || $user->hasRole('Employee')) {
            $this->existing_image = $user->employee->image ?? null;
        } elseif ($user->hasRole('Customer')) {
            $this->existing_image = $user->customer->image ?? null;
        } elseif ($user->hasRole('Delivery Personnel')) {
            $this->existing_image = $user->deliveryPersonnel->image ?? null;
        }

        $this->image = null;

        $this->dispatch('profile-updated', name: $user->name);
        $this->dispatch('swal:success', message: 'Profile updated successfully.');
    }

    /**
     * Remove the uploaded image
     */
    public function removeImage(): void
    {
        $this->image = null;
    }

    /**
     * Send an email verification notification to the current user.
     */
    public function resendVerificationNotification(): void
    {
        $user = Auth::user();

        if ($user->hasVerifiedEmail()) {
            $this->redirectIntended(default: route('dashboard', absolute: false));
            return;
        }

        $user->sendEmailVerificationNotification();
        Session::flash('status', 'verification-link-sent');
    }

    public function render()
    {
        return view('livewire.settings.profile');
    }
}
