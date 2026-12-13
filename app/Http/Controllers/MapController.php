<?php
namespace App\Http\Controllers;
use App\Models\Property; use App\Models\Region; use Illuminate\Http\Request;
class MapController extends Controller { public function index(){return view('map',['regions'=>Region::orderBy('name')->get()]);} public function markers(Request $request){$filters=$request->validate(['region_id'=>'nullable|integer|exists:regions,id','city_id'=>'nullable|integer|exists:cities,id']);$query=Property::with(['images','regionRecord','cityRecord'])->whereNotNull('latitude')->whereNotNull('longitude')->whereIn('status',['available','rented','sold']);if(!empty($filters['region_id']))$query->where('region_id',$filters['region_id']);if(!empty($filters['city_id']))$query->where('city_id',$filters['city_id']);return $query->get();} }
