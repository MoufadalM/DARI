<?php
namespace App\Http\Controllers;
use App\Http\Requests\StoreComplaintRequest; use App\Models\City; use App\Models\Complaint; use App\Models\Region; use Illuminate\Support\Facades\Storage;
class ComplaintController extends Controller
{
 public function index(){return view('complaints.index',['complaints'=>auth()->user()->complaints()->with('images')->latest()->get()]);}
 public function create(){return view('complaints.create',['regions'=>Region::with('cities')->orderBy('name')->get()]);}
 public function store(StoreComplaintRequest $request){$data=$request->validated();$regionId=(int)$data['region_id'];$city=City::with('region')->findOrFail((int)$data['city_id']);abort_unless((int)$city->region_id===$regionId,422,'La ville ne correspond pas à cette région.');$data['region_id']=$regionId;$data['city_id']=$city->id;$data['city']=$city->name;$data['region']=$city->region->name;$files=$data['images']??[];unset($data['images']);$data['status']='pending';$complaint=$request->user()->complaints()->create($data);foreach($files as $file)$complaint->images()->create(['path'=>$file->store('complaints','local')]);return redirect()->route('complaints.index')->with('success','Réclamation transmise.');}
 public function show(Complaint $complaint){$this->authorize('view',$complaint);$complaint->load('images','regionRecord','cityRecord');return view('complaints.show',compact('complaint'));}
}
