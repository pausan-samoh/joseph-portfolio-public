<?php

namespace App\Http\Controllers;

use App\Models\Zone;

class SeatController extends Controller
{
    public function index()
    {
        return view('home');
    }

    public function zone()
    {
        return view('zone');
    }

    public function history()
    {
        return view('history');
    }

    public function charecter()
    {
        return view('charecter');
    }

    public function seatVip1()
    {
        $seatData = Zone::all();
        return view('zones.seat-vip1', compact('seatData'));
    }

    public function seatVip2()
    {
        $seatData = Zone::all();
        return view('zones.seat-vip2', compact('seatData'));
    }

    public function seatStandard1()
    {
        $seatData = Zone::all();
        return view('zones.seat-standard1', compact('seatData'));
    }

    public function seatStandard2()
    {
        $seatData = Zone::all();
        return view('zones.seat-standard2', compact('seatData'));
    }
}
