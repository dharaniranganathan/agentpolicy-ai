<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use App\Services\EncryptedPrivateFile;
class CustomerPortalController extends Controller {
 public function loginForm(){return view('portal.login');}
 public function login(Request $r){$d=$r->validate(['email'=>'required|email','password'=>'required|string']);$a=DB::table('customer_portal_accounts')->where('email',$d['email'])->where('is_active',true)->first();if(!$a||!Hash::check($d['password'],$a->password))return back()->withErrors(['email'=>'Invalid customer portal credentials.']);$r->session()->regenerate();$r->session()->put('customer_portal_account_id',$a->id);DB::table('customer_portal_accounts')->where('id',$a->id)->update(['last_login_at'=>now()]);return redirect()->route('portal.home');}
 public function home(Request $r){$c=$r->attributes->get('portalCustomer');$policies=DB::table('policies')->where('agency_id',$c->agency_id)->where('customer_id',$c->id)->get();$documents=DB::table('customer_documents')->where('agency_id',$c->agency_id)->where('customer_id',$c->id)->get();$requests=DB::table('customer_service_requests')->where('customer_id',$c->id)->latest()->get();return view('portal.dashboard',compact('c','policies','documents','requests'));}
 public function requestService(Request $r){$c=$r->attributes->get('portalCustomer');$d=$r->validate(['policy_id'=>['nullable','integer',Rule::exists('policies','id')->where('agency_id',$c->agency_id)->where('customer_id',$c->id)],'request_type'=>['required',Rule::in(['policy_copy','renewal','claim','personal_details','other'])],'subject'=>'required|string|max:150','description'=>'required|string|max:3000']);DB::table('customer_service_requests')->insert($d+['agency_id'=>$c->agency_id,'customer_id'=>$c->id,'created_at'=>now(),'updated_at'=>now()]);return back()->with('success','Service request submitted.');}
 public function document(Request $r,int $document,EncryptedPrivateFile $files){$c=$r->attributes->get('portalCustomer');$d=DB::table('customer_documents')->where('id',$document)->where('agency_id',$c->agency_id)->where('customer_id',$c->id)->first();abort_unless($d&&$files->exists($d->file_path),404);$payload=$files->read($d->file_path);return response($payload['contents'],200,['Content-Type'=>$payload['mime_type'],'Content-Disposition'=>'attachment; filename="'.str_replace('"','',$d->original_name).'"','Cache-Control'=>'private, no-store','X-Content-Type-Options'=>'nosniff']);}
 public function logout(Request $r){$r->session()->forget('customer_portal_account_id');$r->session()->regenerateToken();return redirect()->route('portal.login');}
}