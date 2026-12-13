<?php
namespace App\Http\Controllers;
use App\Models\Complaint; use App\Models\Property;
class DashboardController extends Controller { public function index(){ $role=auth()->user()->role;if($role==='admin')return redirect()->route('admin.dashboard');return view($role==='seller'?'dashboard.seller':'dashboard.buyer',['properties'=>auth()->user()->properties()->latest()->get(),'complaints'=>auth()->user()->complaints()->latest()->get()]); } }
