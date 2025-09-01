<?php

namespace App\Http\Controllers;

use App\Helpers\Validation;
use App\Models\Role;
use App\Models\User;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class RegisterController extends Controller
{
    public function showRegistrationForm()
    {
        $title = 'Register';
        return view('frontend.register', compact('title'));
    }


    public function store(Request $request)
    {

        $rules = $this->rules();
        $name = $request->name;
        $email = $request->email;
        $phone = $request->phone;
        $password = $request->password;

        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            $messageErrors = (new Validation)->modify($validator, $rules , "");

            return response()->json([
                'status' => false,
                'alert' => 'danger',
                'message' => 'Required Form',
                'validation_errors' => $messageErrors,
            ], 200);
        }

        DB::beginTransaction();

        try {
            $insert = new User();
            $insert->name = $name;
            $insert->email = $email;
            $insert->phone = $phone;
            $insert->role_id = Role::where('name','peserta')->first()->id;
            $insert->password = bcrypt($password);
            $insert->save();

            DB::commit();

            return response()->json([
                'status' => true,
                'alert' => 'success',
                'message' => 'Login successfully',
                'redirect_to' => url('/'),
                'validation_errors' => []
            ], 200);
        } catch (Exception $e) {
            DB::rollBack();

            return response()->json([
                'status' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }


    private function rules($id = null)
    {
        $rules = [
            'name' => 'required|string',
            'email' => 'required|email|unique:users,email',
            'phone' => 'required|string',
            'password' => 'min:6|required_with:password_confirmation|same:password_confirmation',
            'password_confirmation' => 'min:6'
        ];

        if ($id != null) {
            unset($rules['password']);
        }

        return $rules;
    }

    
    
}
