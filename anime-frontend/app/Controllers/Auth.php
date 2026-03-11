<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\UserModel;

class Auth extends BaseController
{
    // Display the login page
    public function login()
    {
        return view('auth/login');
    }

    // Attempt to log the user in
    public function attempt()
    {
        // Get user inputs
        $email = $this->request->getPost('email');
        $password = $this->request->getPost('password');

        // Fetch the user from the database
        $user = (new UserModel())
            ->where('email', $email)
            ->where('role', 'user') // Ensure the user is of the 'user' role
            ->first();

        // Failed login attempt
        if (!$user || !password_verify($password, $user['password'])) {
            // Log the failed login attempt
            $this->sendLog($email, 'User Login', 'Failed');
            return redirect()->back()->with('error', 'Invalid login credentials');
        }

        // Successful login
        session()->set([
            'user_id'  => $user['id'],
            'username' => $user['username'],
            'role'     => 'user'
        ]);

        // Log the successful login
        $this->sendLog($user['username'], 'User Login', 'Successful');

        // Redirect to the previously requested page or default to '/anime'
        return redirect()->to(session()->get('redirect') ?? '/anime');
    }

    // Show the registration page
    public function register()
    {
        return view('auth/register');
    }

    // Store the new user in the database
    public function store()
    {
        // Get the data from the registration form
        $username = $this->request->getPost('username');
        $email = $this->request->getPost('email');
        $password = password_hash($this->request->getPost('password'), PASSWORD_DEFAULT);

        // Insert the new user into the database
        (new UserModel())->insert([
            'username' => $username,
            'email'    => $email,
            'password' => $password,
            'role'     => 'user'
        ]);

        // Log the registration
        $this->sendLog($username, 'User Register', 'Successful');

        // Redirect to the login page
        return redirect()->to('/login');
    }

    // Log the user out
    public function logout()
    {
        // Get the username of the logged-in user
        $username = session()->get('username');

        // Log the logout action
        $this->sendLog($username, 'User Logout', 'Successful');

        // Destroy the session
        session()->destroy();

        // Redirect to the login page
        return redirect()->to('/login');
    }

    /**
     * Send a log message to the logging system.
     * 
     * @param string $user The username
     * @param string $action The action being logged
     * @param string $status The status of the action
     */
    private function sendLog($user, $action, $status)
    {
        try {
            // Initialize the cURL request
            $client = \Config\Services::curlrequest();

            // Send the log data to the logging server
            $client->post('http://localhost:8083/api/logs', [
                'json' => [
                    'user'      => $user,
                    'action'    => $action,
                    'subsystem' => 'Anime Streaming',
                    'status'    => $status
                ]
            ]);
        } catch (\Exception $e) {
            // Log error if the logging service is down
            log_message('error', 'Log service error: ' . $e->getMessage());
        }
    }
}