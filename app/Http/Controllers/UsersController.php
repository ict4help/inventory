<?php

namespace App\Http\Controllers;

//use Illuminate\Http\Request;
use Illuminate\Support\Facades\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use App\Models\User;
use DB;
use Auth;

class UsersController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $iconview = DB::table('icons')->value('icon_view');
        $iconedit = DB::table('icons')->value('icon_edit');
        $icondelete = DB::table('icons')->value('icon_delete');

        if (User::isAdmin()) {
            $users = User::orderBy('id', 'desc')->get();
        }else{
            $users = User::where('id', Auth::user()->id)->orderBy('id', 'desc')->get();
        }

        return view('user.index', compact('users', 'iconview', 'iconedit', 'icondelete'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //

        return view('user.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        Request::validate([
            'name' => ['required', 'string', 'min:4', 'max:45'],
            'username' => ['required', 'string', 'min:4', 'max:10', 'unique:'.User::class],
            'email' => ['required', 'string', 'lowercase', 'email', 'min:4', 'max:45', 'unique:'.User::class],
            'password' => ['required', Rules\Password::defaults()],
        ]);

        /*$request = new User;

        $request->role_id = Request::get('role_id'); 
        $request->name = Request::get('name'); 
        $request->username = Request::get('username');
        $request->email = Request::get('name'); 
        $request->password = Request::get('username');
        $request->status = Request::get('status');
        $request->created_by = Auth::user()->id;

        $request->save();*/

        $user = User::create([
            'role_id' => Request::get('role_id'),
            'name' => Request::get('name'),
            'username' => Request::get('username'),
            'email' => Request::get('email'),
            'password' => Hash::make(Request::get('password')),
            'status' => Request::get('status'),
            'created_by' => Auth::user()->id,
        ]);

        return redirect()->route('user.index')->with('success', __('general.Record_Saved'));
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
        if (User::isAdmin()) {
            $users = User::findOrFail($id);
        }else{
            $users = User::findOrFail(Auth::user()->id); //We push user to edit only his/her account
        }
        

        return view('user.show', compact('users'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
        if (User::isAdmin()) {
            $users = User::findOrFail($id);
        }else{
            $users = User::findOrFail(Auth::user()->id); //We push user to edit only his/her account
        }

        return view('user.edit', compact('users'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //

        $user = User::where('id', $id)->update([
            'role_id' => Request::get('role_id'),
            'name' => Request::get('name'),
            'username' => Request::get('username'),
            'email' => Request::get('email'),
            'status' => Request::get('status'),
            'password' => Hash::make(Request::get('password')),
            'updated_by' => Auth::user()->id,
        ]);

        /*if ($user->username !== $usernamecheck AND $user->email !== $emailcheck AND $passwordcheck) {
                Request::validate([
                'name' => ['required', 'string', 'min:4', 'max:45'],
                'username' => ['required', 'string', 'min:4', 'max:10', 'unique:'.User::class],
                'email' => ['required', 'string', 'lowercase', 'email', 'min:4', 'max:45', 'unique:'.User::class],
                'password' => [Rules\Password::defaults()],
            ]);

            $user = User::where('id', $id)->update([
                'role_id' => Request::get('role_id'),
                'name' => Request::get('name'),
                'username' => Request::get('username'),
                'email' => Request::get('email'),
                'password' => Hash::make(Request::get('password')),
                'status' => Request::get('status'),
                'updated_by' => Auth::user()->id,
            ]);

        }elseif ($user->username !== $usernamecheck AND $user->email !== $emailcheck) {
                Request::validate([
                'name' => ['required', 'string', 'min:4', 'max:45'],
                'username' => ['required', 'string', 'min:4', 'max:10', 'unique:'.User::class],
                'email' => ['required', 'string', 'lowercase', 'email', 'min:4', 'max:45', 'unique:'.User::class],
                // 'password' => [Rules\Password::defaults()],
            ]);

            $user = User::where('id', $id)->update([
                'role_id' => Request::get('role_id'),
                'name' => Request::get('name'),
                'username' => Request::get('username'),
                'email' => Request::get('email'),
                // 'password' => Hash::make(Request::get('password')),
                'status' => Request::get('status'),
                'updated_by' => Auth::user()->id,
            ]);

        }elseif ($passwordcheck AND $user->username !== $usernamecheck) {
                Request::validate([
                'name' => ['required', 'string', 'min:4', 'max:45'],
                'username' => ['required', 'string', 'min:4', 'max:10', 'unique:'.User::class],
                // 'email' => ['required', 'string', 'lowercase', 'email', 'min:4', 'max:45', 'unique:'.User::class],
                'password' => [Rules\Password::defaults()],
            ]);

            $user = User::where('id', $id)->update([
                'role_id' => Request::get('role_id'),
                'name' => Request::get('name'),
                'username' => Request::get('username'),
                // 'email' => Request::get('email'),
                'password' => Hash::make(Request::get('password')),
                'status' => Request::get('status'),
                'updated_by' => Auth::user()->id,
            ]);

        }elseif ($passwordcheck AND $user->email !== $emailcheck) {
                Request::validate([
                'name' => ['required', 'string', 'min:4', 'max:45'],
                // 'username' => ['required', 'string', 'min:4', 'max:10', 'unique:'.User::class],
                'email' => ['required', 'string', 'lowercase', 'email', 'min:4', 'max:45', 'unique:'.User::class],
                'password' => [Rules\Password::defaults()],
            ]);

            $user = User::where('id', $id)->update([
                'role_id' => Request::get('role_id'),
                'name' => Request::get('name'),
                // 'username' => Request::get('username'),
                'email' => Request::get('email'),
                'password' => Hash::make(Request::get('password')),
                'status' => Request::get('status'),
                'updated_by' => Auth::user()->id,
            ]);

        }elseif ($passwordcheck) {
                Request::validate([
                'name' => ['required', 'string', 'min:4', 'max:45'],
                // 'username' => ['required', 'string', 'min:4', 'max:10', 'unique:'.User::class],
                // 'email' => ['required', 'string', 'lowercase', 'email', 'min:4', 'max:45', 'unique:'.User::class],
                'password' => [Rules\Password::defaults()],
            ]);

            $user = User::where('id', $id)->update([
                'role_id' => Request::get('role_id'),
                'name' => Request::get('name'),
                // 'username' => Request::get('username'),
                // 'email' => Request::get('email'),
                'password' => Hash::make(Request::get('password')),
                'status' => Request::get('status'),
                'updated_by' => Auth::user()->id,
            ]);

        }elseif ($user->username !== $usernamecheck) {
                Request::validate([
                'name' => ['required', 'string', 'min:4', 'max:45'],
                'username' => ['required', 'string', 'min:4', 'max:10', 'unique:'.User::class],
                // 'email' => ['required', 'string', 'lowercase', 'email', 'min:4', 'max:45', 'unique:'.User::class],
            ]);

            $user = User::where('id', $id)->update([
                'role_id' => Request::get('role_id'),
                'name' => Request::get('name'),
                'username' => Request::get('username'),
                // 'email' => Request::get('email'),
                'status' => Request::get('status'),
                'updated_by' => Auth::user()->id,
            ]);

        }elseif ($user->email !== $emailcheck) {
                Request::validate([
                'name' => ['required', 'string', 'min:4', 'max:45'],
                // 'username' => ['required', 'string', 'min:4', 'max:10', 'unique:'.User::class],
                'email' => ['required', 'string', 'lowercase', 'email', 'min:4', 'max:45', 'unique:'.User::class],
            ]);

            $user = User::where('id', $id)->update([
                'role_id' => Request::get('role_id'),
                'name' => Request::get('name'),
                // 'username' => Request::get('username'),
                'email' => Request::get('email'),
                'status' => Request::get('status'),
                'updated_by' => Auth::user()->id,
            ]);

        }else{
            Request::validate([
                'name' => ['required', 'string', 'min:4', 'max:45'],
                // 'username' => ['required', 'string', 'min:4', 'max:10', 'unique:'.User::class],
                // 'email' => ['required', 'string', 'lowercase', 'email', 'min:4', 'max:45', 'unique:'.User::class],
            ]);

            $user = User::where('id', $id)->update([
                'role_id' => Request::get('role_id'),
                'name' => Request::get('name'),
                // 'username' => Request::get('username'),
                // 'email' => Request::get('email'),
                'status' => Request::get('status'),
                'updated_by' => Auth::user()->id,
            ]);
        } */

        return redirect()->route('user.index')->with('success', __('general.Record_Saved'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
        $user = User::findOrFail($id);

        if (($user->name == 'Admin' AND $user->role_id == '1') OR ($user->username == 'admin' AND $user->role_id == '1') OR ($user->username == 'user' AND $user->role_id == '1') OR ($user->name == 'User' AND $user->role_id == '2')) {
            return redirect()->back()->with('error', __('general.Delete_Admin_User_Not_Allowed'));

        }else{
            if (Auth::user()->role_id == '1') {
                
                $user->delete();

            }else{
            
                return redirect()->back()->with('error', __('general.Delete_Admin_User_Not_Allowed_If_No_Admin'));

            }
        }

        return redirect()->route('user.index')->with('success', __('general.Record_Deleted'));
    }
}
