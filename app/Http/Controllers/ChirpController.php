<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Testing\Fakes\Fake;
use Illuminate\View\View;

use function Illuminate\Support\now;

class ChirpController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        $chirps = [
            [
                'author' => 'Jane Doe',
                'userName' => '@JaneDoe',
                'memberSince' => 'Nov 14, 2021',
                'message' => 'Hello world',
                'likes' => 50,
                'time' => '5 minutes ago',
            ],
            [
                'author' => 'Jhon Smith',
                'userName' => '@JhonSmith',
                'memberSince' => 'Agu 20, 2020',
                'message' => 'Laravel',
                'likes' => 100,
                'time' => '10 minutes ago',
            ],
            [
                'author' => 'Alice Johnson',
                'userName' => '@AliceJohnson',
                'memberSince' => now()->toDateString(),
                'message' => 'Alpinejs',
                'likes' => 500,
                'time' => '3 hours ago',
            ]
        ];
        return view('home', ['chirps' => $chirps]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
