<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Spatie\Permission\Models\Permission;

class PermissionController extends Controller implements HasMiddleware
{
    public static function middleware():array
    {
        return [
            new Middleware('permission:view permission', only: ['index']),
            new Middleware('permission:edit permission', only: ['edit']),
            new Middleware('permission:create permission', only: ['create']),
            new Middleware('permission:delete permission', only: ['destroy']),
        ];
    }

    public function index()
    {
        $permissions = Permission::orderBy('created_at', 'DESC')->paginate(10);

        return view('managemenuser.permission.index', compact('permissions'));
    }

    public function create(){
        return view('managemenuser.permission.create');
    }

    public function store(Request $request){
        $request->validate([
            'name' => 'required|unique:permissions|min:3'
        ], [
            'name.required' => 'Nama permission wajib diisi',
            'name.unique' => 'Nama permission sudah ada, gunakan nama lain',
            'name.min' => 'Nama permission minimal 3 karakter'
        ]);

        Permission::create(['name'=> $request->name]);
        
        return redirect()->route('permissions.index')->with('success','Permission added successfully');
    }
    
    public function edit($id){
        $permission = Permission::findOrFail($id);
        return view('managemenuser.permission.edit',[
            'permission' => $permission
        ]);

    }

    public function update($id, Request $request){
    $permission = Permission::findOrFail($id);

    $request->validate([
        'name' => 'required|min:3|unique:permissions,name,'.$id.',id'
    ], [
        'name.required' => 'Nama permission wajib diisi',
        'name.unique' => 'Nama permission sudah ada, gunakan nama lain',
        'name.min' => 'Nama permission minimal 3 karakter'
    ]);

    $permission->name = $request->name;
    $permission->save();

    if ($request->expectsJson()) {
        return response()->json(['message' => 'Permission berhasil diupdate.']);
    }

    return redirect()->route('permissions.index')->with('success', 'Permission update successfully');
}

    public function destroy(string $id)
    {
        $permission = Permission::findOrFail($id);
        $permission->delete();

        return redirect()->route('permissions.index')
            ->with('success', 'Permission deleted successfully');
    }
}