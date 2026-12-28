@extends('layouts.app')
@section('title',$product->exists ? 'Edit product' : 'Add product')
@section('content')
<div class="head"><h1>{{ $product->exists ? 'Edit product' : 'Add product' }}</h1><a href="{{ route('products.index') }}">Back to products</a></div>
<div class="card"><form method="post" action="{{ $product->exists ? route('products.update',$product) : route('products.store') }}">@csrf @if($product->exists) @method('PUT') @endif
<div class="field"><label>Insurer *</label><select name="insurer_id" required><option value="">Select insurer</option>@foreach($insurers as $i)<option value="{{ $i->id }}" @selected(old('insurer_id',$product->insurer_id)==$i->id)>{{ $i->name }}</option>@endforeach</select></div><div class="field"><label>Product name *</label><input name="name" value="{{ old('name',$product->name) }}" required></div><div class="field"><label>Category</label><select name="category"><option value="">Select</option>@foreach(['life','health','motor','travel','property','other'] as $v)<option value="{{ $v }}" @selected(old('category',$product->category)==$v)>{{ ucfirst($v) }}</option>@endforeach</select></div><div class="field"><label>Description</label><textarea name="description">{{ old('description',$product->description) }}</textarea></div><button class="btn">Save product</button>
</form></div>
@endsection