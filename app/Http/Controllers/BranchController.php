<?php

namespace App\Http\Controllers;
use App\Models\Branch;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use OpenApi\Annotations as OA;

/**
 * @OA\Info(
 *     title="FakeStore API",
 *     version="1.0.0"
 * )
 *
 * @OA\Tag(
 *     name="Branch",
 *     description="Branch operations"
 * )
 */
class BranchController extends Controller
{
    /**
     * @OA\Get(
     *     path="/api/branch",
     *     tags={"Branch"},
     *     summary="Get all branches",
     *     @OA\Response(
     *         response=200,
     *         description="List of branches"
     *     )
     * )
     */
    public function lists(Request $request)
    {
        $data = Branch::all();
        return response()->json([
            'status' => 'success',
            'data' => $data,
            'status_code' => 200
        ]);
    }

    /**
     * @OA\Post(
     *     path="/api/branch",
     *     tags={"Branch"},
     *     summary="Create a new branch",
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"name","location","contact_number"},
     *             @OA\Property(property="name", type="string", example="Main Branch"),
     *             @OA\Property(property="location", type="string", example="Phnom Penh"),
     *             @OA\Property(property="contact_number", type="string", example="012345678")
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Branch created successfully"
     *     ),
     *     @OA\Response(
     *         response=422,
     *         description="Validation failed"
     *     )
     * )
     */
    public function create(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name'           => 'required|string|max:255',
            'location'       => 'required|string|max:255',
            'contact_number' => 'required|string|max:20',
        ]);

        $flatErrors = collect($validator->errors()->messages())->mapWithKeys(function ($messages, $field) {
            return [$field => $messages[0]];
        })->toArray();

        if ($validator->fails()) {
            return response()->json([
                'status'      => 'error',
                'errors'      => $flatErrors,
                'status_code' => 422
            ], 422);
        }

        $branch = new Branch();
        $branch->name = $request->name;
        $branch->location = $request->location;
        $branch->contact_number = $request->contact_number;
        $branch->save();

        return response()->json([
            'status' => 'success',
            'new_data' => $branch,
            'status_code' => 200
        ]);
    }

    /**
     * @OA\Put(
     *     path="/api/branch",
     *     tags={"Branch"},
     *     summary="Update a branch",
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"id", "name", "location", "contact_number"},
     *             @OA\Property(property="id", type="integer", example=1),
     *             @OA\Property(property="name", type="string", example="Updated Branch"),
     *             @OA\Property(property="location", type="string", example="Siem Reap"),
     *             @OA\Property(property="contact_number", type="string", example="012345678")
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Branch updated successfully"
     *     )
     * )
     */
    public function update(Request $request)
    {
        $branch = Branch::find($request->id);
        if ($branch != null) {
            $branch->name = $request->name;
            $branch->location = $request->location;
            $branch->contact_number = $request->contact_number;
            $branch->save();
        }

        return response()->json([
            'status' => 'success',
            'updated_data' => $branch,
            'status_code' => 200
        ]);
    }


    /**
     * @OA\Delete(
     *     path="/api/branch",
     *     tags={"Branch"},
     *     summary="Delete a branch",
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"id"},
     *             @OA\Property(property="id", type="integer", example=1)
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Branch deleted successfully"
     *     )
     * )
     */
    public function delete(Request $request)
    {
        $branch = Branch::find($request->id);
        if ($branch != null) {
            $branch->delete();
            return response()->json([
                'status' => 'success',
                'deleted_data' => $branch,
                'status_code' => 200
            ]);
        } else {
            return response()->json([
                'status' => 'resource not found 🥹',
                'status_code' => 200
            ]);
        }
    }
}
