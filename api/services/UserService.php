<?php
class UserService {
    private UserRepository $userRepo;

    public function __construct(UserRepository $userRepo) {
        $this->userRepo = $userRepo;
    }

    public function registerUser(User $user): bool {
        // Aquí podrías validar si el username ya existe antes de crear
        return $this->userRepo->create($user);
    }

    public function authenticate(string $username, string $password): ?User {
        return $this->userRepo->login($username, $password);
    }

    public function updateProfile(User $user): bool {
        return $this->userRepo->update($user);
    }
}
