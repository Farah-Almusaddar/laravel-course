<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Database\Eloquent\Attributes\UseResource;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\View\View;

class Usercontroller extends Controller
{
public function index(){
 //$users=DB::table('users')->get();
 $users= User::all() ;
return View ('users',compact('users'));
}
public function create(Request $request)
{/*
    $name= $_POST['name'];
    $email=$_POST['email'];
    $password=$_POST['password'];
    DB::table('users')->insert ([
        'name'=>$name,
        'email'=> $email,
        'password'=>$password
   ] );
    */
   $validate=$request->validate([
'name'=>'required|min:3|max:15',
'email'=>'required|email|unique:users,email',
'password' =>'required|min:8'

   ]);
   $name=$request->name;
   $email=$request->email;
   $password=$request->password;
   $user= New User;
   $user->name=$name;
   $user->email=$email;
   $user->password=$password;
   $user->save();

      return redirect()->back();
}
public function delete($id){

//DB::table('users')->where('id','=',$id)->delete();
$user= User::destroy($id);

return redirect()->back();

}
public  function edit($id) {
//  $user=  DB::table('users')->where('id','=',$id)->first();//نجيب بيانات المستخدم للتعديل
//$users = DB::table('users')->get();//2. نجيب كل المستخدمين حتى يضل الجدول ظاهر
$user=User::find($id);
$users=User::all();
return view('users', compact('user', 'users'));
/*
$user: المستخدم اللي ضغطنا على زر Edit تبعه، عشان تظهر بياناته في نموذج التعديل.

$users: جميع المستخدمين، عشان يضل الجدول ظاه
*/

}
public function update(Request$request ){
    /*
$id = $_POST['id'];
DB::table('users')->where('id' ,'=',$id)->update([
'name'=>$_POST['name'],
'email'=>$_POST['email'],
'password' =>$_POST['password']
])
*/
$id=$request->id;
$validate=$request ->validate([
    'name'=> 'required|min:3|max:15',
    'email'=>'required|email|unique:users,email,'.$id ,
    'password'=>'required|min:8'
    

]);

$user=User::find($id);
$user->name=$request->name;
$user->email=$request->email;
$user->password=$request->password;

$user->save();


return redirect('users');

}


}

