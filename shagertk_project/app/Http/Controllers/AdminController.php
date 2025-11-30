<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AdminController extends Controller
{
    /**
     * Display the admin dashboard
     */
    public function dashboard()
    {
        return view('admin.dashboard');
    }

    /**
     * Display the users management page
     */
    public function users()
    {
        return view('admin.users');
    }

    /**
     * Display the messages page
     */
    public function messages()
    {
        return view('admin.messages');
    }

    /**
     * Display the content/trees management page
     */
    public function content()
    {
        return view('admin.content');
    }

    /**
     * Display the invitations page
     */
    public function invitations()
    {
        return view('admin.invitations');
    }

    /**
     * Display the reports page
     */
    public function reports()
    {
        return view('admin.reports');
    }

    /**
     * Display the subscriptions page
     */
    public function subscriptions()
    {
        return view('admin.subscriptions');
    }

    /**
     * Display the payments page
     */
    public function payments()
    {
        return view('admin.payments');
    }

    /**
     * Display the settings page
     */
    public function settings()
    {
        return view('admin.settings');
    }
}

