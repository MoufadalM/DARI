<?php
namespace Database\Seeders;
use App\Models\City; use App\Models\Complaint; use App\Models\Property; use App\Models\Region; use Illuminate\Database\Seeder; use Illuminate\Support\Str;
class RegionSeeder extends Seeder
{
 public function run(): void { $data=[
 'Tanger-Tétouan-Al Hoceïma'=>['Tanger','Tétouan','Al Hoceïma','Larache','Chefchaouen','Ouazzane','Fnideq','M’diq','Martil','Asilah','Ksar El Kébir','Targuist'],
 'L’Oriental'=>['Oujda','Nador','Berkane','Taourirt','Driouch','Jerada','Guercif','Figuig','Bouarfa','Saïdia'],
 'Fès-Meknès'=>['Fès','Meknès','Taza','Sefrou','Ifrane','Boulemane','Taounate','Moulay Yacoub','El Hajeb','Missour'],
 'Rabat-Salé-Kénitra'=>['Rabat','Salé','Kénitra','Témara','Skhirat','Khémisset','Sidi Kacem','Sidi Slimane','Sidi Yahya El Gharb','Tiflet'],
 'Béni Mellal-Khénifra'=>['Béni Mellal','Khouribga','Khénifra','Fquih Ben Salah','Azilal','Kasba Tadla','Oued Zem','Bejaad','Demnate'],
 'Casablanca-Settat'=>['Casablanca','Mohammédia','El Jadida','Settat','Berrechid','Benslimane','Sidi Bennour','Nouaceur','Médiouna','Azemmour','Bouznika'],
 'Marrakech-Safi'=>['Marrakech','Safi','Essaouira','El Kelaâ des Sraghna','Chichaoua','Youssoufia','Rehamna','Ben Guerir','Souira Kedima'],
 'Drâa-Tafilalet'=>['Errachidia','Ouarzazate','Midelt','Tinghir','Zagora','Rissani','Arfoud','Taznakht','Boumalne Dadès'],
 'Souss-Massa'=>['Agadir','Inezgane','Aït Melloul','Taroudant','Tiznit','Chtouka Aït Baha','Tata','Biougra','Dcheira El Jihadia'],
 'Guelmim-Oued Noun'=>['Guelmim','Tan-Tan','Sidi Ifni','Assa','Bouizakarne','El Ouatia'],
 'Laâyoune-Sakia El Hamra'=>['Laâyoune','Boujdour','Es-Semara','Tarfaya'],
 'Dakhla-Oued Ed-Dahab'=>['Dakhla','Aousserd'],
 ]; foreach($data as $name=>$cities){$region=Region::updateOrCreate(['name'=>$name],['slug'=>Str::slug($name)]);foreach($cities as $city)$region->cities()->updateOrCreate(['name'=>$city],['slug'=>Str::slug($city)]);} foreach(Property::whereNull('city_id')->get() as $property){$city=City::with('region')->where('name',$property->city)->whereHas('region',fn($q)=>$q->where('name',$property->region))->first();if($city)$property->update(['city_id'=>$city->id,'region_id'=>$city->region_id]);} foreach(Complaint::whereNull('city_id')->get() as $complaint){$city=City::with('region')->where('name',$complaint->city)->first();if($city)$complaint->update(['city_id'=>$city->id,'region_id'=>$city->region_id,'region'=>$city->region->name]);} }
}
