<?php

namespace App\Http\Controllers;

use App\Models\Investor;
use Illuminate\Http\Request;

class PublicInvestorController extends Controller
{
    /**
     * Display a listing of all registered investors.
     */
    public function index()
    {
        $investors = Investor::with('user')
            ->where('is_active', true)
            ->orderBy('first_name')
            ->paginate(12)
            ->withQueryString();
            
        return view('investor.index', compact('investors'));
    }

    /**
     * Display a single investor profile.
     */
    public function show(Investor $investor)
    {
        $investor->load('user');
        return view('investor.profile', compact('investor'));
    }
}
