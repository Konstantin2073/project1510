<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\UserImage;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index()
    {
        return User::withCount('images')->orderByDesc('images_count')->get();
    }

    public function store(Request $request)
    {
      $request->validate([
          'name' => 'required|string',
          'city' => 'required|string',
          'image' => 'required|string',
      ]);

      $user = User::create([
          'name' => $request->name,
          'city' => $request->city,
          'email' => fake()->unique()->safeEmail(),
          'password' => bcrypt('password'),
      ]);

      UserImage::create([
          'user_id' => $user->id,
          'image' => $request->image,
      ]);

      return response()->json($user->load('images'));
    }
}
