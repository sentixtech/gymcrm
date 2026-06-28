<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Member;
use App\Models\Trainer;
use App\Models\Attendance;
use App\Models\WorkoutPlan;
use App\Models\DietPlan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class ApiController extends Controller
{
    /**
     * Unified Login for Members and Trainers via REST API.
     */
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
            'device_name' => 'required|string',
        ]);

        $user = User::with('roles')->where('email', $request->email)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid authentication credentials.'
            ], 401);
        }

        // Generate Sanctum access token
        $token = $user->createToken($request->device_name)->plainTextToken;

        return response()->json([
            'success' => true,
            'message' => 'Authenticated successfully.',
            'token' => $token,
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->roles->first()->name ?? 'Member',
            ]
        ]);
    }

    /**
     * Retrieve Member Profile details.
     */
    public function memberProfile(Request $request)
    {
        $user = $request->user();
        $member = Member::with('branch', 'activeSubscription.membership')->where('user_id', $user->id)->first();

        if (!$member) {
            return response()->json([
                'success' => false,
                'message' => 'Member profile not found for this account.'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'member' => $member
        ]);
    }

    /**
     * Retrieve Member Attendance logs.
     */
    public function memberAttendance(Request $request)
    {
        $user = $request->user();
        $attendances = Attendance::where('user_id', $user->id)->orderBy('date', 'desc')->get();

        return response()->json([
            'success' => true,
            'logs' => $attendances
        ]);
    }

    /**
     * Retrieve Member assigned Workouts.
     */
    public function memberWorkouts(Request $request)
    {
        $user = $request->user();
        $member = $user->member;

        if (!$member) {
            return response()->json(['success' => false, 'message' => 'Profile not found.'], 404);
        }

        $workouts = WorkoutPlan::where('member_id', $member->id)->where('status', 'active')->get();

        return response()->json([
            'success' => true,
            'plans' => $workouts
        ]);
    }

    /**
     * Retrieve Member assigned Diets.
     */
    public function memberDiets(Request $request)
    {
        $user = $request->user();
        $member = $user->member;

        if (!$member) {
            return response()->json(['success' => false, 'message' => 'Profile not found.'], 404);
        }

        $diets = DietPlan::where('member_id', $member->id)->where('status', 'active')->get();

        return response()->json([
            'success' => true,
            'plans' => $diets
        ]);
    }

    /**
     * Retrieve Trainer Dashboard statistics.
     */
    public function trainerDashboard(Request $request)
    {
        $user = $request->user();
        $trainer = $user->trainer;

        if (!$trainer) {
            return response()->json(['success' => false, 'message' => 'Trainer profile not found.'], 404);
        }

        $assignedMembersCount = Member::whereHas('subscriptions', function($q) use ($trainer) {
            $q->where('trainer_id', $trainer->id)->where('status', 'active');
        })->count();

        return response()->json([
            'success' => true,
            'stats' => [
                'specialization' => $trainer->specialization,
                'rating' => $trainer->rating,
                'assigned_clients' => $assignedMembersCount,
                'workout_templates' => WorkoutPlan::where('trainer_id', $trainer->id)->count(),
                'diet_templates' => DietPlan::where('trainer_id', $trainer->id)->count(),
            ]
        ]);
    }

    /**
     * Retrieve list of assigned members for Trainer.
     */
    public function trainerMembers(Request $request)
    {
        $user = $request->user();
        $trainer = $user->trainer;

        if (!$trainer) {
            return response()->json(['success' => false, 'message' => 'Trainer profile not found.'], 404);
        }

        $members = Member::with('user')
            ->whereHas('subscriptions', function($q) use ($trainer) {
                $q->where('trainer_id', $trainer->id)->where('status', 'active');
            })->get();

        return response()->json([
            'success' => true,
            'clients' => $members
        ]);
    }
}
