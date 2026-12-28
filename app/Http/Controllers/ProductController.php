<?php

namespace App\\Http\\Controllers;

use App\\Models\\Insurer;
use App\\Models\\Product;
use Illuminate\\Http\\Request;
use Illuminate\\Validation\\Rule;

class ProductController extends Controller
{
    public function index(Request $r) { return view('products.index',['products'=>Product::where('agency_id',$r->user()->agency_id)->with('insurer')->orderBy('name')->paginate(15)]); }
    public function create(Request $r) { return view('products.form',['product'=>new Product,'insurers'=>Insurer::where('agency_id',$r->user()->agency_id)->orderBy('name')->get()]); }
    public function store(Request $r) { $d=$this->validated($r); $d['agency_id']=$r->user()->agency_id; Product::create($d); return redirect()->route('products.index')->with('success','Product created.'); }
    public function edit(Request $r, Product $product) { $this->own($r,$product); return view('products.form',['product'=>$product,'insurers'=>Insurer::where('agency_id',$r->user()->agency_id)->orderBy('name')->get()]); }
    public function update(Request $r, Product $product) { $this->own($r,$product); $product->update($this->validated($r)); return redirect()->route('products.index')->with('success','Product updated.'); }
    public function destroy(Request $r, Product $product) { $this->own($r,$product); $product->delete(); return back()->with('success','Product deleted.'); }
    private function own(Request $r, Product $p): void { abort_unless($p->agency_id===$r->user()->agency_id,404); }
    private function validated(Request $r): array { return $r->validate(['insurer_id'=>['required','integer',Rule::exists('insurers','id')->where('agency_id',$r->user()->agency_id)],'name'=>'required|string|max:150','category'=>'nullable|string|max:60','description'=>'nullable|string|max:3000']); }
}