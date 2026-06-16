<?php

namespace App\Services;

use App\Models\User;
use App\Repositories\Interfaces\AuthRepositoryInterface;
use App\Support\AuditLogger;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class AuthService
{
    public function __construct(
        protected AuthRepositoryInterface $authRepository
    ) {}

    public function login(array $credentials): array
    {
        $user = $this->authRepository->findByEmail($credentials['email']);

        if (! $user || ! Hash::check($credentials['password'], $user->password)) {
            AuditLogger::log('auth.login.failed', null, ['email' => $credentials['email']]);

            throw ValidationException::withMessages([
                'email' => ['Email atau password salah.'],
            ]);
        }

        return [
            'user' => $user,
            'token' => $user->createToken('auth-token')->plainTextToken,
        ];
    }

    public function logout(User $user): void
    {
        $user->currentAccessToken()->delete();
    }

    public function getProfile(int $userId): ?User
    {
        return $this->authRepository->findById($userId);
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function updateProfile(User $user, array $data, ?UploadedFile $foto = null): User
    {
        if (! empty($data['password'])) {
            if (empty($data['current_password']) || ! Hash::check($data['current_password'], $user->password)) {
                throw ValidationException::withMessages([
                    'current_password' => ['Password saat ini tidak sesuai.'],
                ]);
            }
            $user->password = Hash::make($data['password']);
        }

        if (! empty($data['remove_foto'])) {
            $this->deleteProfilePhoto($user);
            $user->foto_profil = null;
        }

        if ($foto) {
            $this->deleteProfilePhoto($user);
            $user->foto_profil = $foto->store('foto-profil', 'public');
        }

        $user->fill(Arr::only($data, ['nama', 'email']));
        $user->save();

        return $user->fresh();
    }

    protected function deleteProfilePhoto(User $user): void
    {
        if ($user->foto_profil) {
            Storage::disk('public')->delete($user->foto_profil);
        }
    }
}
