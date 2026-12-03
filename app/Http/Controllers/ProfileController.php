<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | HALAMAN PROFIL
    |--------------------------------------------------------------------------
    */

    public function index()
    {
        $user = Auth::user();

        return view(
            'admin.profile',
            compact('user')
        );
    }


    /*
    |--------------------------------------------------------------------------
    | UPDATE PROFIL
    |--------------------------------------------------------------------------
    */

    public function update(Request $request)
    {
        $user = Auth::user();

        $data = $request->validate([

            'name' => [
                'required',
                'string',
                'max:255',
            ],

            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')
                    ->ignore($user->id),
            ],

            'profile_photo' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],

        ]);


        /*
        |--------------------------------------------------------------------------
        | NAMA
        |--------------------------------------------------------------------------
        */

        $user->name = $data['name'];


        /*
        |--------------------------------------------------------------------------
        | EMAIL
        |--------------------------------------------------------------------------
        */

        $user->email = $data['email'];


        /*
        |--------------------------------------------------------------------------
        | FOTO PROFIL
        |--------------------------------------------------------------------------
        */

        if ($request->hasFile('profile_photo')) {

            /*
            | Hapus foto lama
            */

            if ($user->profile_photo) {

                Storage::disk('public')->delete(
                    'profile/' . $user->profile_photo
                );

            }


            /*
            | Upload foto baru
            */

            $file = $request->file('profile_photo');

            $filename =
                time() .
                '_' .
                $file->getClientOriginalName();


            $file->storeAs(
                'profile',
                $filename,
                'public'
            );


            $user->profile_photo = $filename;
        }


        $user->save();


        return back()->with(
            'success',
            'Profil berhasil diperbarui.'
        );
    }


    /*
    |--------------------------------------------------------------------------
    | GANTI PASSWORD
    |--------------------------------------------------------------------------
    */

    public function updatePassword(Request $request)
    {
        $request->validate([

            'current_password' => [
                'required',
            ],

            'password' => [
                'required',
                'string',
                'min:6',
                'confirmed',
            ],

        ]);


        $user = Auth::user();


        /*
        | Cek password lama
        */

        if (
            !Hash::check(
                $request->current_password,
                $user->password
            )
        ) {

            return back()->withErrors([

                'current_password' =>
                    'Password lama tidak sesuai.',

            ]);

        }


        /*
        | Simpan password baru
        */

        $user->password = Hash::make(
            $request->password
        );

        $user->save();


        return back()->with(
            'success_password',
            'Kata sandi berhasil diganti.'
        );
    }
}