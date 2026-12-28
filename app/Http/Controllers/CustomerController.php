<?php

namespace App\\Http\\Controllers;

use App\\Models\\Customer;
use App\\Services\\EncryptedPrivateFile;
use Illuminate\\Http\\Request;
use Illuminate\\Support\\Facades\\Storage;

class CustomerController extends Controller
{
    public function index(Request $r) {
        $q = Customer::where('agency_id',$r->user()->agency_id)->withCount('policies');
        if ($term = $r->string('q')->toString()) $q->where(fn($x) => $x->where('name','like',"%$term%")->orWhere('phone','like',"%$term%"));
        return view('customers.index',['customers'=>$q->latest()->paginate(15)->withQueryString()]);
    }

    public function show(Request $r, Customer $customer) {
        $this->own($r,$customer);
        $customer->load(['policies.insurer','documents.policy']);
        return view('customers.show',compact('customer'));
    }

    public function avatar(Request $r, Customer $customer, EncryptedPrivateFile $files) {
        $this->own($r,$customer);
        abort_unless($customer->profile_image_path && $files->exists($customer->profile_image_path),404);
        $payload = $files->read($customer->profile_image_path);

        return response($payload['contents'], 200, [
            'Content-Type' => $payload['mime_type'],
            'Cache-Control' => 'private, no-store',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    public function create() { return view('customers.form',['customer'=>new Customer]); }

    public function store(Request $r, EncryptedPrivateFile $files) {
        $data=$this->validated($r);
        $image=$data['profile_image'] ?? null;
        unset($data['profile_image']);
        $data['agency_id']=$r->user()->agency_id;
        $customer=Customer::create($data);
        if ($image) $customer->update(['profile_image_path'=>$files->store($image,'customer-profiles/'.$r->user()->agency_id)]);
        return redirect()->route('customers.show',$customer)->with('success','Customer created.');
    }

    public function edit(Request $r, Customer $customer) { $this->own($r,$customer); return view('customers.form',compact('customer')); }

    public function update(Request $r, Customer $customer, EncryptedPrivateFile $files) {
        $this->own($r,$customer);
        $data=$this->validated($r);
        $image=$data['profile_image'] ?? null;
        unset($data['profile_image']);
        $customer->update($data);
        if ($image) {
            $newPath=$files->store($image,'customer-profiles/'.$r->user()->agency_id);
            if ($customer->profile_image_path) $files->delete($customer->profile_image_path);
            $customer->update(['profile_image_path'=>$newPath]);
        }
        return redirect()->route('customers.show',$customer)->with('success','Customer updated.');
    }

    public function destroy(Request $r, Customer $customer, EncryptedPrivateFile $files) {
        $this->own($r,$customer);
        abort_if($customer->policies()->exists(),422,'Move or remove this customer’s policies before deleting the customer.');
        foreach ($customer->documents as $document) $files->delete($document->file_path);
        if ($customer->profile_image_path) $files->delete($customer->profile_image_path);
        $customer->delete();
        return redirect()->route('customers.index')->with('success','Customer deleted.');
    }

    private function own(Request $r, Customer $c): void { abort_unless($c->agency_id === $r->user()->agency_id,404); }

    private function validated(Request $r): array {
        return $r->validate([
            'name'=>'required|string|max:150',
            'phone'=>'nullable|string|max:30',
            'email'=>'nullable|email|max:190',
            'date_of_birth'=>'nullable|date',
            'address'=>'nullable|string|max:2000',
            'notes'=>'nullable|string|max:5000',
            'profile_image'=>'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);
    }
}
