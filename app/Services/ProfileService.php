<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class ProfileService
{
    /**
     * @param  array<string, mixed>  $data
     */
    public function updateProfile(User $user, array $data, ?UploadedFile $avatarFile = null): User
    {
        $avatarPath = $user->avatar;

        if ($avatarFile) {
            $this->deleteAvatar($user->avatar);
            $avatarPath = $avatarFile->store('avatars', 'public');
        } elseif (! empty($data['remove_avatar'])) {
            $this->deleteAvatar($user->avatar);
            $avatarPath = null;
        }

        $user->update([
            'name' => $data['name'],
            'email' => strtolower((string) $data['email']),
            'bio' => $data['bio'] ?? null,
            'website' => $data['website'] ?? null,
            'avatar' => $avatarPath,
        ]);

        return $user->fresh();
    }

    public function changePassword(User $user, string $newPassword): void
    {
        $user->update([
            'password' => $newPassword,
        ]);
    }

    private function deleteAvatar(?string $path): void
    {
        if (! $path || str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return;
        }

        if (Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
    }
}
