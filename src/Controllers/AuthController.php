<?php

namespace App\Controllers;

use App\Models\User;
use App\Utils\Auth;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\RedirectResponse;

class AuthController extends BaseController
{
    public function login(Request $request)
    {
        // Redirect if already logged in
        if (Auth::check()) {
            return $this->redirect('/dashboard');
        }

        if ($this->isPost()) {
            return $this->handleLogin($request);
        }

        $flash = $this->getFlash();
        return $this->render('auth/login', ['flash' => $flash]);
    }

    public function register(Request $request)
    {
        // Redirect if already logged in
        if (Auth::check()) {
            return $this->redirect('/dashboard');
        }

        if ($this->isPost()) {
            return $this->handleRegister($request);
        }

        $flash = $this->getFlash();
        return $this->render('auth/register', ['flash' => $flash]);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        return $this->redirect('/');
    }

    private function handleLogin(Request $request): RedirectResponse
    {
        $email = trim($request->request->get('email'));
        $password = $request->request->get('password');

        // Validation
        if (empty($email) || empty($password)) {
            $this->flash('error', 'Please fill in all fields');
            return $this->redirectBack();
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->flash('error', 'Please enter a valid email address');
            return $this->redirectBack();
        }

        $userModel = new User();
        $user = $userModel->findByEmail($email);

        if (!$user || !$userModel->verifyPassword($password, $user['password_hash'])) {
            $this->flash('error', 'Invalid email or password');
            return $this->redirectBack();
        }

        Auth::login($user);
        $this->flash('success', 'Welcome back, ' . $user['first_name'] . '!');

        $redirectUrl = $request->request->get('redirect') ?: '/dashboard';
        return $this->redirect($redirectUrl);
    }

    private function handleRegister(Request $request): RedirectResponse
    {
        $firstName = trim($request->request->get('first_name'));
        $lastName = trim($request->request->get('last_name'));
        $email = trim($request->request->get('email'));
        $password = $request->request->get('password');
        $confirmPassword = $request->request->get('confirm_password');

        // Validation
        if (empty($firstName) || empty($lastName) || empty($email) || empty($password)) {
            $this->flash('error', 'Please fill in all fields');
            return $this->redirectBack();
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->flash('error', 'Please enter a valid email address');
            return $this->redirectBack();
        }

        if (strlen($password) < PASSWORD_MIN_LENGTH) {
            $this->flash('error', 'Password must be at least ' . PASSWORD_MIN_LENGTH . ' characters long');
            return $this->redirectBack();
        }

        if ($password !== $confirmPassword) {
            $this->flash('error', 'Passwords do not match');
            return $this->redirectBack();
        }

        $userModel = new User();

        // Check if user already exists
        if ($userModel->findByEmail($email)) {
            $this->flash('error', 'An account with this email already exists');
            return $this->redirectBack();
        }

        // Create user
        $userId = $userModel->create([
            'email' => $email,
            'password' => $password,
            'first_name' => $firstName,
            'last_name' => $lastName,
            'role' => ROLE_FREE,
            'email_verified' => false
        ]);

        $user = $userModel->find($userId);
        Auth::login($user);

        $this->flash('success', 'Account created successfully! Welcome to ' . APP_NAME);
        return $this->redirect('/dashboard');
    }

    public function googleLogin(Request $request)
    {
        // This will be implemented when we add Google OAuth
        $this->flash('info', 'Google login will be available soon');
        return $this->redirect('/login');
    }

    public function googleCallback(Request $request)
    {
        // This will be implemented when we add Google OAuth
        return $this->redirect('/login');
    }
}
