<?php
namespace App\Http\Controllers;
use App\Models\City; use App\Models\Property; use App\Models\Region; use Illuminate\Http\Request;
class SearchController extends Controller
{
 public function purchase(Request $request){return $this->results($request,'sale','properties.purchase');}
 public function rent(Request $request){return $this->results($request,'rent','properties.rent');}
 public function land(Request $request){$request->merge(['type'=>'land']);return $this->results($request,'sale','properties.land');}
 public function cities(Region $region){return response()->json($region->cities()->orderBy('name')->get(['id','name']));}
 private function results(Request $request,string $transaction,string $view){$filters=$request->validate(['region_id'=>'nullable|integer|exists:regions,id','city_id'=>'nullable|integer|exists:cities,id','max_price'=>'nullable|numeric|min:0','min_area'=>'nullable|integer|min:1','type'=>'nullable|in:apartment,house,villa,studio,land','bedrooms'=>'nullable|integer|min:0|max:30']);$query=Property::with(['images','regionRecord','cityRecord'])->where('status','available')->where('transaction',$transaction);if(!empty($filters['region_id']))$query->where('region_id',$filters['region_id']);if(!empty($filters['city_id']))$query->where('city_id',$filters['city_id']);if(isset($filters['max_price']))$query->where('price','<=',$filters['max_price']);if(isset($filters['min_area']))$query->where('area','>=',$filters['min_area']);if(!empty($filters['type']))$query->where('type',$filters['type']);if(isset($filters['bedrooms']))$query->where('bedrooms','>=',$filters['bedrooms']);$selectedRegion=!empty($filters['region_id'])?Region::with('cities')->find($filters['region_id']):null;return view($view,['properties'=>$query->latest()->paginate(12)->withQueryString(),'regions'=>Region::orderBy('name')->get(),'selectedRegion'=>$selectedRegion,'filters'=>$filters]);}
}
