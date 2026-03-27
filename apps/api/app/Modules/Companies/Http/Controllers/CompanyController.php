<?php

namespace App\Modules\Companies\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Companies\Models\Company;
use App\Modules\Companies\Http\Requests\CompanyRequest;
use App\Modules\Companies\Http\Resources\CompanyResource;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;
use Illuminate\Http\JsonResponse;

class CompanyController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): AnonymousResourceCollection
    {
        $query = Company::query();

        // If you need to search by specific fields
        if ($name = request('name')) {
            $query->where('name', 'like', "%{$name}%");
        }
        // if the get parameter raw is present, return all locations without pagination
        if (request()->has('raw')) {
            $Companies = $query->get();
            return CompanyResource::collection($Companies);
        }

        $Companies = $query->paginate();
        return CompanyResource::collection($Companies);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(CompanyRequest $request): CompanyResource
    {
        $Company = Company::create($request->validated());
        return new CompanyResource($Company);
    }

    /**
     * Display the specified resource.
     */
    public function show(Company $Company): CompanyResource
    {
        return new CompanyResource($Company);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(CompanyRequest $request, Company $Company): CompanyResource
    {
        $Company->update($request->validated());
        return new CompanyResource($Company);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Company $Company): Response
    {
        $Company->delete();
        return response()->noContent();
    }

    /**
     * Get all users belonging to a company.
     */
    public function users(Company $company): JsonResponse
    {
        $users = $company->users()->get(['id', 'name', 'first_name', 'last_name', 'email', 'role', 'created_at']);

        return response()->json([
            'success' => true,
            'data' => $users
        ]);
    }

    /**
     * Add a user to a company.
     */
    public function addUser(Request $request, Company $company): JsonResponse
    {
        $request->validate([
            'user_id' => 'required|exists:users,id'
        ]);

        $user = User::findOrFail($request->user_id);

        // Check if user is already assigned to this company
        if ($user->company_id === $company->id) {
            return response()->json([
                'success' => false,
                'message' => 'A felhasználó már ehhez a céghez tartozik'
            ], 422);
        }

        // Update user's company
        $user->company_id = $company->id;
        $user->role = 'company-user';
        $user->save();

        return response()->json([
            'success' => true,
            'message' => 'Felhasználó hozzáadva a céghez',
            'data' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email
            ]
        ]);
    }

    /**
     * Remove a user from a company.
     */
    public function removeUser(Company $company, User $user): JsonResponse
    {
        // Check if user belongs to this company
        if ($user->company_id !== $company->id) {
            return response()->json([
                'success' => false,
                'message' => 'A felhasználó nem ehhez a céghez tartozik'
            ], 422);
        }

        // Remove user from company
        $user->company_id = null;
        $user->role = 'user';
        $user->save();

        return response()->json([
            'success' => true,
            'message' => 'Felhasználó eltávolítva a cégtől'
        ]);
    }
}