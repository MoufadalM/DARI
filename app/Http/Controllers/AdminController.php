<?php
namespace App\Http\Controllers;
use App\Models\Complaint; use App\Models\Property; use App\Models\User; use Illuminate\Http\Request; use Illuminate\Support\Facades\Storage;
class AdminController extends Controller
{
 public function dashboard(){return view('admin.dashboard',['stats'=>['users'=>User::count(),'properties'=>Property::count(),'available'=>Property::where('status','available')->count(),'complaints'=>Complaint::count(),'pending'=>Complaint::where('status','pending')->count()]]);}
 public function users(){return view('admin.users',['users'=>User::latest()->paginate(25)]);}
 public function properties(){return view('admin.properties',['properties'=>Property::with('user')->latest()->paginate(25)]);}
 public function destroyProperty(Property $property){$property->images()->each(fn($image)=>Storage::disk('public')->delete($image->path));if($property->image)Storage::disk('public')->delete($property->image);$property->delete();return back()->with('success','Annonce supprimée.');}
 public function complaints(){return view('admin.complaints',['complaints'=>Complaint::with('user')->latest()->paginate(25)]);}
 public function updateComplaint(Request $request,Complaint $complaint){$data=$request->validate(['status'=>'required|in:pending,in_progress,resolved,rejected']);$complaint->update($data);return back()->with('success','Statut mis à jour.');}
}
