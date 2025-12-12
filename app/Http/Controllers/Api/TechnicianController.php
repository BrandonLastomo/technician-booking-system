<?php
namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class TechnicianController extends Controller {
    public function index(Request $r){
        $q = User::where('role','technician')->with('category');
        if($r->has('category_id')) $q->where('category_id',$r->category_id);
        return $q->get();
    }
    public function show($id){ return User::where('role','technician')->with('category')->findOrFail($id); }
}
