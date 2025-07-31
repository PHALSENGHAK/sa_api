<?php

namespace App\Http\Controllers;

use App\Models\Position;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use OpenApi\Annotations as OA;

/**
 *
 * @OA\Tag(
 *     name="Position",
 *     description="Position operations"
 * )
 */
class PositionController extends Controller
{
    /**
     * @OA\Get(
     *     path="/api/position",
     *     tags={"Position"},
     *     summary="Get all Positiones",
     *     @OA\Response(
     *         response=200,
     *         description="List of Positiones"
     *     )
     * )
     */
    public function lists(Request $request)
    {
        $data = Position::all();
        return response()->json([
            'status' => 'success',
            'data' => $data,
            'status_code' => 200
        ]);
    }

    /**
     * @OA\Post(
     *     path="/api/position",
     *     tags={"Position"},
     *     summary="Create a new Position",
     *     @OA\RequestBody(
     *         required=true,
     *        @OA\JsonContent(
*             required={"name","description","branch_id"},
*             @OA\Property(property="name", type="string", example="Main Position"),
*             @OA\Property(property="description", type="type", example="Main Position"),
*             @OA\Property(property="branch_id", type="integer", example="1"),
*         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Position created successfully"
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
        'name'        => 'required|string|max:255',
        'description' => 'required|string', 
        'branch_id' =>'required|integer'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status'      => 'error',
                'errors'      => $validator->errors(), 
                'status_code' => 422
            ], 422);
        }
        $Position = new Position();
        $Position->branch_id = $request->branch_id;
        $Position->name = $request->name;
        $Position->description = $request->description;
        $Position->save();

        return response()->json([
            'status'    => 'success',
            'new_data'  => $Position,
            'status_code' => 200
        ]);
    }

    /**
     * @OA\Put(
     *     path="/api/position",
     *     tags={"Position"},
     *     summary="Update a Position",
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"id", "name", "location", "contact_number"},
     *             @OA\Property(property="id", type="integer", example=1),
     *             @OA\Property(property="name", type="string", example="Main Position"),
     *             @OA\Property(property="description", type="strzing", example="Main Position")
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Position updated successfully"
     *     )
     * )
     */
    public function update(Request $request)
    {
        $Position = Position::find($request->id);
        if ($Position != null) {
            $Position->name = $request->name;
            $Position->description   = $request->description;
            $Position->save();
        }

        return response()->json([
            'status' => 'success',
            'updated_data' => $Position,
            'status_code' => 200
        ]);
    }


    /**
     * @OA\Delete(
     *     path="/api/position",
     *     tags={"Position"},
     *     summary="Delete a Position",
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"id"},
     *             @OA\Property(property="id", type="integer", example=1)
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Position deleted successfully"
     *     )
     * )
     */
    public function delete(Request $request)
    {
        $Position = Position::find($request->id);
        if ($Position != null) {
            $Position->delete();
            return response()->json([
                'status' => 'success',
                'deleted_data' => $Position,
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
