<?php

namespace App\Http\Controllers;

use App\Models\Category; 
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use OpenApi\Annotations as OA;

/**
 * @OA\Tag(
 * name="Category", 
 * description="Category operations" 
 * )
 */
class CategoryController extends Controller 
{
    /**
     * @OA\Get(
     * path="/api/category", 
     * tags={"Category"}, 
     * summary="Get all categories", 
     * @OA\Response(
     * response=200,
     * description="List of categories"
     * )
     * )
     * )
     */
    public function lists(Request $request)
    {
        $data = Category::all(); 
        return response()->json([
            'status' => 'success',
            'data' => $data,
            'status_code' => 200
        ]);
    }

    /**
     * @OA\Post(
     * path="/api/category", 
     * tags={"Category"}, 
     * summary="Create a new category", 
     * @OA\RequestBody(
     * required=true,
     * @OA\JsonContent(
     * required={"name","description"}, 
     * @OA\Property(property="name", type="string", example="Electronics"), 
     * @OA\Property(property="description", type="string", example="Electronic gadgets and devices") 
     * )
     * ),
     * @OA\Response(
     * response=200,
     * description="Category created successfully", 
     * @OA\JsonContent(
     * @OA\Property(property="status", type="string", example="success"),
     * @OA\Property(property="status_code", type="integer", example=200)
     * )
     * ),
     * @OA\Response(
     * response=422,
     * description="Validation failed",
     * @OA\JsonContent(
     * @OA\Property(property="status", type="string", example="error"),
     * @OA\Property(property="errors", type="object", example={"name": {"The name field is required."}}),
     * @OA\Property(property="status_code", type="integer", example=422)
     * )
     * )
     * )
     */
    public function create(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name'        => 'required|string|max:255',
            'description' => 'required|string', 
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

        $category = new Category(); 
        $category->name = $request->name;
        $category->description = $request->description;
        $category->save();

        return response()->json([
            'status'      => 'success',
            'new_data'    => $category,
            'status_code' => 200
        ]);
    }

    /**
     * @OA\Put(
     * path="/api/category", 
     * tags={"Category"}, 
     * summary="Update a category", 
     * @OA\RequestBody(
     * required=true,
     * @OA\JsonContent(
     * required={"id", "name", "description"}, 
     * @OA\Property(property="id", type="integer", example=1), 
     * @OA\Property(property="name", type="string", example="Updated Electronics"), 
     * @OA\Property(property="description", type="string", example="Updated description for electronic gadgets") 
     * )
     * ),
     * @OA\Response(
     * response=200,
     * description="Category updated successfully", 
     * @OA\JsonContent(
     * @OA\Property(property="status", type="string", example="success"),
     * @OA\Property(property="status_code", type="integer", example=200)
     * )
     * ),
     * @OA\Response(
     * response=404,
     * description="Category not found", 
     * @OA\JsonContent(
     * @OA\Property(property="status", type="string", example="resource not found"),
     * @OA\Property(property="status_code", type="integer", example=404)
     * )
     * ),
     * @OA\Response(
     * response=422,
     * description="Validation failed",
     * @OA\JsonContent(
     * @OA\Property(property="status", type="string", example="error"),
     * @OA\Property(property="errors", type="object", example={"id": {"The selected id is invalid."}}),
     * @OA\Property(property="status_code", type="integer", example=422)
     * )
     * )
     * )
     */
    public function update(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'id'          => 'required|integer|exists:category,id', 
            'name'        => 'required|string|max:255',
            'description' => 'required|string',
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

        $category = Category::find($request->id); 

        if ($category) {
            $category->name = $request->name;
            $category->description = $request->description;
            $category->save();

            return response()->json([
                'status'       => 'success',
                'updated_data' => $category,
                'status_code'  => 200
            ]);
        } else {
            return response()->json([
                'status'      => 'resource not found',
                'status_code' => 404
            ], 404);
        }
    }


    /**
     * @OA\Delete(
     * path="/api/category", 
     * tags={"Category"}, 
     * summary="Delete a category", 
     * @OA\RequestBody(
     * required=true,
     * @OA\JsonContent(
     * required={"id"},
     * @OA\Property(property="id", type="integer", example=1, description="ID of the category to delete")
     * )
     * ),
     * @OA\Response(
     * response=200,
     * description="Category deleted successfully", 
     * @OA\JsonContent(
     * @OA\Property(property="status", type="string", example="success"),
     * @OA\Property(property="status_code", type="integer", example=200)
     * )
     * ),
     * @OA\Response(
     * response=404,
     * description="Category not found", 
     * @OA\JsonContent(
     * @OA\Property(property="status", type="string", example="resource not found 🥹"),
     * @OA\Property(property="status_code", type="integer", example=404)
     * )
     * )
     * )
     */
    public function delete(Request $request)
    {
        $category = Category::find($request->id); 
        if ($category) {
            $category->delete();
            return response()->json([
                'status'       => 'success',
                'deleted_data' => $category,
                'status_code'  => 200
            ]);
        } else {
            return response()->json([
                'status'      => 'resource not found 🥹',
                'status_code' => 404
            ], 404);
        }
    }
}
