<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;



class AuthController extends Controller
{
    public function login(Request $request)
    {
        // ✅ Validation
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'password' => 'required|min:8',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => 'Validation error',
                'errors' => $validator->errors(),
            ], 422);
        }

        // ✅ Find user
        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return response()->json([
                'status' => false,
                'message' => 'Email not found',
            ], 404);
        }

        // ✅ Verify password
        if (!Hash::check($request->password, $user->password)) {
            return response()->json([
                'status' => false,
                'message' => 'Incorrect password',
            ], 401);
        }

        // ✅ Check role
        // if ($user->role_id !== 'admin') {
        //     return response()->json([
        //         'status' => false,
        //         'message' => 'Unauthorized access',
        //     ], 403);
        // }


        $token = $user->createToken('API Token')->plainTextToken;
        $user->api_token = $token;           // DB me save
        $user->save();


        // ✅ Return success response
        return response()->json([
            'status' => true,
            'message' => 'Login successful',
            'token' => $token,
            'user' => [
                'id' => $user->id,
                'fname' => $user->fname,
                'lname' => $user->lname,
                'email' => $user->email,
                'phone' => $user->phone
            ],
        ], 200);
    }
    public function getProfile(Request $request)
    {
        // Debug: Check if user is authenticated
        \Log::info('Auth check: ' . auth()->check());
        \Log::info('User: ' . ($request->user() ? $request->user()->email : 'No user'));

        $user = $request->user();

        if (!$user) {
            return response()->json([
                'status' => false,
                'message' => 'Unauthorized - No user found'
            ], 401);
        }

        // Load role + permissions
        $user->load('role.permissions');

        return response()->json([
            'status' => true,
            'data' => [
                'user' => $user,


            ]
        ]);
    }




    public function updateProfile(Request $request){
        $validator = Validator::make($request->all(), [
            'fname'=>'required|string',
            'lname'=>'required|string',
            'email'=>'required|email',
            'phone'=>'required',
            'password'=>'nullable|min:8',
            'image'=>'nullable|image'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => 'Validation Failed',
                'errors' => $validator->errors()
            ], 422);
        }
        $admin=$request->user();
        $admin->fname=$request->fname;
        $admin->lname=$request->lname;
        $admin->email=$request->email;
        $admin->phone=$request->phone;
        if($request->password){
            $admin->password=Hash::make($request->password);
        }
        if ($request->hasFile('image')) {
            if ($admin->image) {
                $path = public_path($admin->image);
                if (file_exists($path)) {
                    unlink($path);
                }
        }
            $image = $request->file('image');
            $imageName = uniqid().'.'.$image->getClientOriginalExtension();
            $image->move(public_path('upload'), $imageName);

            $admin->image = 'upload/'.$imageName;
        }

        $admin->save();
        return response()->json([
            'status'=>true,
            'message'=>'Profile Updated Successfully!',
            'data'=>$admin
        ]);
    }
    public function logout(Request $request){
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'status' => true,
            'message' => 'Logout successful'
        ]);
    }
}
