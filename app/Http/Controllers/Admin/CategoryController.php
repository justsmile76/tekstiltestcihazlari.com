<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
class CategoryController extends Controller
{
 public function index(): View { return view('admin.categories.index', ['categories'=>Category::orderBy('sort_order')->orderBy('name_tr')->get()]); }
 public function create(): View { return view('admin.categories.create'); }
 public function store(Request $request): RedirectResponse {
  $data=$request->validate(['name_tr'=>['required','string','max:255'],'slug'=>['required','string','max:255','regex:/^[a-z0-9-]+$/','unique:categories,slug'],'description_tr'=>['nullable','string'],'is_active'=>['nullable','boolean'],'sort_order'=>['nullable','integer','min:0']]);
  $data['is_active']=$request->boolean('is_active'); $data['sort_order']=$data['sort_order']??0; Category::create($data);
  return redirect()->route('admin.categories.index')->with('status','Kategori eklendi.'); }
}
