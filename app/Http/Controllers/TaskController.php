<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Task;

class TaskController extends Controller
{
    public function index(){
        $tasks = DB::table('tasks')->get();
        return view('tasks',compact('tasks'));
    }

    public function create( Request $request){
        $validated = $request -> validate([
            'name' => 'required|max:10'
        ]);

        $task_name = $request -> name;

       // DB::table('tasks')->insert(['name' => $task_name ]);
        $task =Task::all();
        return redirect()->back();
        }
        public function destory($id){
        $task_name = $_POST['name'];
       // DB::table('tasks')->where('id', $id)->delete();
        $task = new Task;
        $task->name = $task_name;
        $task->save();
        return redirect('/tasks');

    }
    public function edit($id){

        $task = DB::table('tasks')
                    ->where('id',$id)
                    ->first();

        $tasks = DB::table('tasks')->get();

        return view('tasks', compact('task','tasks'));

    }
    public function update(){

        $id = $_POST['id'];

        DB::table('tasks')->where('id','=',$id)->update(['name'=>$_POST['name'] ]);

        return redirect('tasks');

    }
    public function app(){
        return view('Layout.app');
    }
}
