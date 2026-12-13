<?php
namespace App\Http\Controllers;
use App\Models\ComplaintImage; use Illuminate\Support\Facades\Storage;
class ComplaintImageController extends Controller { public function show(ComplaintImage $image){$image->load('complaint');$this->authorize('view',$image->complaint);abort_unless(Storage::disk('local')->exists($image->path),404);return Storage::disk('local')->response($image->path,null,['Cache-Control'=>'private, no-store']);} }
