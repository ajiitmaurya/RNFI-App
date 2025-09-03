<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class TaskController extends Controller
{
protected $token;
    public function __construct()
    {
        $this->token = session('data')['token'] ?? null;
    }

       function taskDashboard(){
        if(empty($this->token)){
            return redirect('/login');
        }
        $allTaskList = $this->RNFIApi('GET','/tasks');
       return view('Tasks.taskList',['tasks' => $allTaskList['tasks'] ?? []]);
    }

     function create(){
         if(empty($this->token)){
            return redirect('/login');
        }
       return view('Tasks.create');
    }

    function edit(Request $request){
         if(empty($this->token)){
            return redirect('/login');
        }
       return view('Tasks.edit',[$request->all()]);
    }

    function submitNewTask(Request $request){
         if(empty($this->token)){
            return redirect('/login');
        }
         $response = $this->RNFIApi('POST','/tasks', $request->all());
         return redirect('/dashboard');
    }

    function editTask(Request $request,$id){
         if(empty($this->token)){
            return redirect('/login');
        }
         $response = $this->RNFIApi('PUT','/tasks/'.$id, $request->all());
    }

    function deleteTask(Request $request,$id){
         if(empty($this->token)){
            return redirect('/login');
        }
         $response = $this->RNFIApi('DELETE','/tasks/'.$id, $request->all());
    }
}
