<?php

use Illuminate\Support\Facades\Route;
use \App\Models\Task;
use App\Http\Requests\TaskRequest;



//Main page

Route::get('/', function () {
    return view('mainpg', ['tasks'=> Task::latest()->paginate(5)]);
})->name('tasks.mainpg');


//edit page
Route::get('/{task}/edit', function (Task $task){
    return view('edit',['task'=>$task]);
})->name('tasks.edit');


//create page
Route::view('/create','create')->name('tasks.create');

//show page
Route::get('/{task}', function (Task $task){
    return view('show',['task'=> $task]);
})->name('tasks.show');

// Add details
Route::post('/',function(TaskRequest $request){

$task= Task::create($request->validated());

return redirect()-> route('tasks.show',['task'=>$task->id])->with('success','Task Created Successfully.');

})->name('tasks.store');

// Edit details
Route::put('/{task}',function(Task $task,TaskRequest $request){

$task->update($request->validated());

return redirect()-> route('tasks.show',['task'=>$task->id])->with('success','Task Updated Successfully.');

})->name('tasks.update');


//delete task
Route::delete('/{task}',function(Task $task){
$task->delete();
return redirect()->route('tasks.mainpg')->with('success','Task Deleted Successfully.');
})->name('tasks.destroy');


Route::put('{task}/toggle-complete',function(Task $task){
    $task->toggleComplete();
    return redirect()->back()->with('success','Task Updated Successfully.');
})->name('tasks.toggle-complete');