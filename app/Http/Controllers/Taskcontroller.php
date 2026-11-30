<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
class Taskcontroller extends Controller
{
public function index () {
 // $tasks=DB::table('tasks')->get();
    $tasks= Task::all();
    return view('tasks',compact('tasks'));
}

public  function create(Request $request) {
       // $tasks_name= $_POST['name'];//  عملية استقبال البيانات
   //dd($request->name);
   // DB::table('tasks')->insert(['name' => $tasks_name]);
$validate=$request->validate([
    'name'=>'required|max:10'
]);
   $task_name=$request->name;
   $task =new Task;
    $task-> name=$task_name;
    $task->save(); // عملية الاضافة
    return redirect()->back();
}

public function delete( $id){
     // DB::table('tasks')->where('id' ,'=',$id)->delete();
       Task::destroy($id);
return redirect()->back();
}

public function edit($id){
   //   $task=  DB::table('tasks')-> where('id',$id)->first();
  // $tasks= DB::table('tasks')->get();

  $task= Task::find($id);
  $tasks=Task::all();
      return view('tasks', compact('task','tasks'));

}

public  function update (Request $request){
     //$id=$_POST['id'];
  //  DB::table('tasks')->where('id',$id)->update(['name'=> $_POST['name']])

$validate = $request->validate([
    'name' => 'required|max:10'
    
]);

  $id =$request ->id;
  $task=Task::find($id);
  $task->name =$request->name;
   if (!$task->isDirty('name')) {
        return redirect()->back()
            ->with('error', 'You did not change anything!');
    }

  $task->save();
  return redirect('tasks');
    }


}
