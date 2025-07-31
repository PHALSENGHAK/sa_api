<?php

namespace App\Http\Controllers;

use App\Models\Product; 
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use OpenApi\Annotations as OA;

/**
 * @OA\Tag(
 * name="Product",
 * description="Product operations" 
 * )
 */
class ProductController extends Controller 
{
    /**
     * @OA\Get(
     * path="/api/product", 
     * tags={"Product"}, 
     * summary="Get all products", 
     * @OA\Response(
     * response=200,
     * description="List of products",
     * )
     * )
     * )
     */
    public function lists(Request $request)
    {
        $data = Product::all(); 
        return response()->json([
            'status' => 'success',
            'data' => $data,
            'status_code' => 200
        ]);
    }

    /**
     * @OA\Post(
     * path="/api/product", 
     * tags={"Product"}, 
     * summary="Create a new product", 
     * @OA\RequestBody(
     * required=true,
     * @OA\JsonContent(
     * required={"name","cost","price","category_id"}, 
     * @OA\Property(property="name", type="string", example="Smartphone"), 
     * @OA\Property(property="cost", type="number", format="float", example=500.00), 
     * @OA\Property(property="price", type="number", format="float", example=750.00), 
     * @OA\Property(property="image", type="string", nullable=true, example="http://example.com/image.jpg"), 
     * @OA\Property(property="description", type="string", nullable=true, example="A high-end smartphone with advanced features."), 
     * @OA\Property(property="category_id", type="integer", example=1) 
     * )
     * ),
     * @OA\Response(
     * response=200,
     * description="Product created successfully", 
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
            'cost'        => 'required|numeric|min:0',
            'price'       => 'required|numeric|min:0',
            'image'       => 'nullable|string|max:255', 
            'description' => 'nullable|string', 
            'category_id' => 'required|integer|exists:category,id',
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

        $product = new Product(); 
        $product->name = $request->name;
        $product->cost = $request->cost;
        $product->price = $request->price;
        $product->image = $request->image;
        $product->description = $request->description;
        $product->category_id = $request->category_id;
        $product->save();

        return response()->json([
            'status'      => 'success',
            'new_data'    => $product,
            'status_code' => 200
        ]);
    }

    /**
     * @OA\Put(
     * path="/api/product", 
     * tags={"Product"}, 
     * summary="Update a product", 
     * @OA\RequestBody(
     * required=true,
     * @OA\JsonContent(
     * required={"id", "name", "cost", "price", "category_id"}, 
     * @OA\Property(property="id", type="integer", example=1), 
     * @OA\Property(property="name", type="string", example="Updated Smartphone"), 
     * @OA\Property(property="cost", type="number", format="float", example=550.00), 
     * @OA\Property(property="price", type="number", format="float", example=800.00), 
     * @OA\Property(property="image", type="string", nullable=true, example="http://example.com/updated_image.jpg"), 
     * @OA\Property(property="description", type="string", nullable=true, example="An updated description for the high-end smartphone."), 
     * @OA\Property(property="category_id", type="integer", example=2) 
     * )
     * ),
     * @OA\Response(
     * response=200,
     * description="Product updated successfully", 
     * @OA\JsonContent(
     * @OA\Property(property="status", type="string", example="success"),
     * @OA\Property(property="status_code", type="integer", example=200)
     * )
     * ),
     * @OA\Response(
     * response=404,
     * description="Product not found", 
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
            'id'          => 'required|integer|exists:product,id', 
            'name'        => 'required|string|max:255',
            'cost'        => 'required|numeric|min:0',
            'price'       => 'required|numeric|min:0',
            'image'       => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'category_id' => 'required|integer|exists:category,id',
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

        $product = Product::find($request->id); 

        if ($product) {
            $product->name = $request->name;
            $product->cost = $request->cost;
            $product->price = $request->price;
            $product->image = $request->image;
            $product->description = $request->description;
            $product->category_id = $request->category_id;
            $product->save();

            return response()->json([
                'status'       => 'success',
                'updated_data' => $product,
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
     * path="/api/product", 
     * tags={"Product"}, 
     * summary="Delete a product", 
     * @OA\RequestBody(
     * required=true,
     * @OA\JsonContent(
     * required={"id"},
     * @OA\Property(property="id", type="integer", example=1, description="ID of the product to delete")
     * )
     * ),
     * @OA\Response(
     * response=200,
     * description="Product deleted successfully", 
     * @OA\JsonContent(
     * @OA\Property(property="status", type="string", example="success"),
     * @OA\Property(property="status_code", type="integer", example=200)
     * )
     * )
     * )
     */
    public function delete(Request $request)
    {
        $product = Product::find($request->id); 
        if ($product) {
            $product->delete();
            return response()->json([
                'status'       => 'success',
                'deleted_data' => $product,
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
