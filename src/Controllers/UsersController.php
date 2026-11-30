<?php
namespace App\Controllers;

use App\Models\User;

class UsersController {
    private function requireLogin(): bool {
        if (!auth()) {
            redirect('/login');
            return false;
        }
        return true;
    }

    private function findUser(): User|false {
        $id = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT);
        $user = $id && $id > 0 ? User::find($id) : false;
        if (!$user) {
            http_response_code(404);
            echo 'User not found.';
        }
        return $user;
    }

    public function index(): void {
        if (!$this->requireLogin()) return;
        $users = User::all();
        view('users/index', ['title' => 'Users', 'users' => $users]);
    }

    public function view(): void {
        if ($this->requireLogin() && ($user = $this->findUser())) {
            view('users/view', ['title' => 'View User', 'user' => $user]);
        }
    }

    public function create(): void {
        if ($this->requireLogin()) view('users/create', ['title' => 'New User']);
    }

    public function store(): void {
        if (!$this->requireLogin() || !verify_csrf()) return;
        $this->save(new User(), true);
    }

    public function edit(): void {
        if ($this->requireLogin() && ($user = $this->findUser())) {
            view('users/edit', ['title' => 'Edit User', 'user' => $user]);
        }
    }

    public function update(): void {
        if (!$this->requireLogin() || !verify_csrf()) return;
        if ($user = $this->findUser()) $this->save($user, false);
    }

    private function save(User $user, bool $creating): void {
        $old = [
            'name' => trim((string) ($_POST['name'] ?? '')),
            'email' => strtolower(trim((string) ($_POST['email'] ?? ''))),
        ];
        $password = (string) ($_POST['password'] ?? '');
        $errors = [];
        if ($old['name'] === '' || strlen($old['name']) > 255) {
            $errors['name'] = 'Enter a name of up to 255 characters.';
        }
        if (!filter_var($old['email'], FILTER_VALIDATE_EMAIL) || strlen($old['email']) > 255) {
            $errors['email'] = 'Enter a valid email address.';
        } else {
            foreach (User::where('email', $old['email']) as $existing) {
                if ($existing->id != $user->id) $errors['email'] = 'This email address is already in use.';
            }
        }
        if ($creating || $password !== '') {
            if (strlen($password) < 8) $errors['password'] = 'Use at least 8 characters.';
            elseif ($password !== ($_POST['password_confirmation'] ?? '')) $errors['password'] = 'The password confirmation does not match.';
        }
        if ($errors) {
            http_response_code(422);
            view($creating ? 'users/create' : 'users/edit', [
                'title' => $creating ? 'New User' : 'Edit User',
                'user' => $user, 'errors' => $errors, 'old' => $old,
            ]);
            return;
        }
        $user->name = $old['name'];
        $user->email = $old['email'];
        if ($creating || $password !== '') $user->password = password_hash($password, PASSWORD_DEFAULT);
        $user->save();
        $_SESSION['status'] = $creating ? 'User created.' : 'User updated.';
        redirect('/admin/users');
    }

    public function delete(): void {
        if (!$this->requireLogin() || !verify_csrf() || !($user = $this->findUser())) return;
        $deletingSelf = (int) $_SESSION['userID'] === (int) $user->id;
        $user->delete();
        if ($deletingSelf) {
            unset($_SESSION['userID']);
            session_regenerate_id(true);
            redirect('/login');
            return;
        }
        $_SESSION['status'] = 'User deleted.';
        redirect('/admin/users');
    }
}
