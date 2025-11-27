<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    // ! implement The required functions here:
    // TODO: index() function: do the following
    // * return view home.blade.php
    // * should pass a title variable (a welcome message).
    public function index()
    {
        return view('home', ['title' => 'Welcome to Our Website']);
    }

    // TODO: about() function: do the following
    // * return view about.blade.php
    // * should pass an info variable (a short descriptive text about the page).
    public function about()
    {
        return view('about', ['info' => 'This is a simple Laravel application demonstrating MVC pattern with multiple controller methods.']);
    }

    // TODO: features() function: do the following
    // * return view features.blade.php
    // * should pass an indexed array of strings (for example: a list of Laravel features).
    public function features()
    {
        $features = [
            'Eloquent ORM',
            'Blade Templating',
            'Routing System',
            'Middleware',
            'Authentication'
        ];
        return view('features', ['features' => $features]);
    }

    // TODO: team() function: do the following
    // * return view team.blade.php
    // * should pass an associative array (array of members, each with a name and role).
    public function team()
    {
        $team = [
            ['name' => 'Hasan Sammour', 'role' => 'Developer'],
            ['name' => 'Sarah Kolab', 'role' => 'Designer'],
            ['name' => 'Ahmed Salah', 'role' => 'Project Manager'],
            ['name' => 'Layla Hassan', 'role' => 'QA Engineer']
        ];
        return view('team', ['team' => $team]);
    }
}
