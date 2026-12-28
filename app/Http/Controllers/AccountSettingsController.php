<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
class AccountSettingsController extends Controller {
 public function updateEmail(Request $request) {
  $user=$request->user();
  $emailRules=['required','email','max:255',Rule::unique('users','email')->ignore($user->id)];
  $employee=$user->karyawan;
  if($employee) $emailRules[]=Rule::unique('karyawans','email')->ignore($employee->id);
  $data=$request->validate([
   'email'=>$emailRules,
   'current_password'=>['required','current_password'],
  ]);
  DB::transaction(function() use($user,$data) {
   $user->email=$data['email']; $user->save();
   if($user->karyawan) $user->karyawan()->update(['email'=>$data['email']]);
  });
  return back()->with('success','Email login berhasil diperbarui.');
 }
 public function updatePassword(Request $request) {
  $data=$request->validate([
   'current_password'=>['required','current_password'],
   'password'=>['required','string','min:8','confirmed'],
  ]);
  $user=$request->user(); $user->password=Hash::make($data['password']);
  $user->must_change_password=false; $user->save();
  $request->session()->regenerate();
  return back()->with('success','Kata sandi berhasil diperbarui.');
 }
}