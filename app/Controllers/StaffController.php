<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Validator;
use App\Models\User;
use PDO;

final class StaffController
{
    private readonly User $users;

    public function __construct(PDO $db)
    {
        $this->users = new User($db);
    }

    public function index(): void
    {
        render('staff/index', [
            'title' => 'Staff',
            'styles' => ['pages/staff.css'],
            'staff' => $this->users->all(),
            'currentId' => Auth::id(),
        ]);
    }

    public function create(): void
    {
        render('staff/create', [
            'title' => 'Add Staff',
            'styles' => ['pages/staff.css'],
            'errors' => [],
            'values' => ['role' => 'staff'],
        ]);
    }

    public function store(): void
    {
        verify_csrf();

        $data = $this->input($_POST);
        $errors = Validator::validateStaff($data, true);

        if (!isset($errors['username']) && $this->users->usernameExists($data['username'])) {
            $errors['username'] = 'Username is already taken.';
        }

        if ($errors !== []) {
            http_response_code(422);
            render('staff/create', [
                'title' => 'Add Staff',
                'styles' => ['pages/staff.css'],
                'errors' => $errors,
                'values' => $data,
            ]);

            return;
        }

        $this->users->create(
            $data['name'],
            $data['username'],
            password_hash($data['password'], PASSWORD_DEFAULT),
            $data['role'],
        );

        flash('success', 'Staff account created.');
        redirect('staff');
    }

    public function edit(string $id): void
    {
        $user = $this->users->find((int) $id);

        if ($user === null) {
            abort(404, 'Staff account not found.');
        }

        render('staff/edit', [
            'title' => 'Edit Staff',
            'styles' => ['pages/staff.css'],
            'user' => $user,
            'errors' => [],
            'values' => $user,
            'isSelf' => (int) $user['id'] === Auth::id(),
        ]);
    }

    public function update(string $id): void
    {
        verify_csrf();

        $userId = (int) $id;
        $user = $this->users->find($userId);

        if ($user === null) {
            abort(404, 'Staff account not found.');
        }

        $data = $this->input($_POST);
        $errors = Validator::validateStaff($data, false);

        if (!isset($errors['username']) && $this->users->usernameExists($data['username'], $userId)) {
            $errors['username'] = 'Username is already taken.';
        }

        if ($userId === Auth::id() && $data['role'] !== 'admin') {
            $errors['role'] = 'You cannot change your own role.';
        }

        if ($errors !== []) {
            http_response_code(422);
            render('staff/edit', [
                'title' => 'Edit Staff',
                'styles' => ['pages/staff.css'],
                'user' => $user,
                'errors' => $errors,
                'values' => array_merge($user, $data),
                'isSelf' => $userId === Auth::id(),
            ]);

            return;
        }

        $this->users->updateDetails($userId, $data['name'], $data['username'], $data['role']);
        flash('success', 'Staff account updated.');
        redirect('staff/' . $userId . '/edit');
    }

    public function toggleStatus(string $id): void
    {
        verify_csrf();

        $userId = (int) $id;
        $user = $this->users->find($userId);

        if ($user === null) {
            abort(404, 'Staff account not found.');
        }

        if ($userId === Auth::id()) {
            flash('error', 'You cannot deactivate your own account.');
            redirect('staff');
        }

        $activate = (int) $user['is_active'] !== 1;
        $this->users->setActive($userId, $activate);

        flash('success', $activate ? 'Staff account activated.' : 'Staff account deactivated.');
        redirect('staff');
    }

    public function resetPassword(string $id): void
    {
        verify_csrf();

        $userId = (int) $id;
        $user = $this->users->find($userId);

        if ($user === null) {
            abort(404, 'Staff account not found.');
        }

        $password = (string) ($_POST['password'] ?? '');
        $errors = Validator::validatePassword($password);

        if ($errors !== []) {
            http_response_code(422);
            render('staff/edit', [
                'title' => 'Edit Staff',
                'styles' => ['pages/staff.css'],
                'user' => $user,
                'errors' => [],
                'passwordErrors' => $errors,
                'values' => $user,
                'isSelf' => $userId === Auth::id(),
            ]);

            return;
        }

        $this->users->setPassword($userId, password_hash($password, PASSWORD_DEFAULT));
        flash('success', 'Password reset.');
        redirect('staff/' . $userId . '/edit');
    }

    /**
     * @param array<string, mixed> $input
     * @return array<string, mixed>
     */
    private function input(array $input): array
    {
        return [
            'name' => trim((string) ($input['name'] ?? '')),
            'username' => trim((string) ($input['username'] ?? '')),
            'role' => (string) ($input['role'] ?? 'staff'),
            'password' => (string) ($input['password'] ?? ''),
        ];
    }
}
