<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use OpenApi\Annotations as OA;

/**
 * * @OA\Tag(
 * name="Invoice",
 * description="Invoice operations"
 * )
 */
class InvoiceController extends Controller
{
    /**
     * @OA\Get(
     * path="/api/invoice",
     * tags={"Invoice"},
     * summary="Get all invoices",
     * @OA\Response(
     * response=200,
     * description="List of invoices"
     * )
     * )
     */
    public function lists(Request $request)
    {
        $data = Invoice::all();
        return response()->json([
            'status' => 'success',
            'data' => $data,
            'status_code' => 200
        ]);
    }

    /**
     * @OA\Post(
     * path="/api/invoice",
     * tags={"Invoice"},
     * summary="Create a new invoice",
     * @OA\RequestBody(
     * required=true,
     * @OA\JsonContent(
     * required={"user_id", "total"},
     * @OA\Property(property="user_id", type="integer", example=1),
     * @OA\Property(property="total", type="number", format="float", example=99.99)
     * )
     * ),
     * @OA\Response(
     * response=200,
     * description="Invoice created successfully"
     * ),
     * @OA\Response(
     * response=422,
     * description="Validation failed"
     * )
     * )
     */
    public function create(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'user_id' => 'required|integer|exists:users,id',
            'total' => 'required|numeric|min:0',
        ]);

        $flatErrors = collect($validator->errors()->messages())->mapWithKeys(function ($messages, $field) {
            return [$field => $messages[0]];
        })->toArray();

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'errors' => $flatErrors,
                'status_code' => 422
            ], 422);
        }

        $invoice = new Invoice();
        $invoice->user_id = $request->user_id;
        $invoice->total = $request->total;
        $invoice->save();

        return response()->json([
            'status' => 'success',
            'new_data' => $invoice,
            'status_code' => 200
        ]);
    }

    /**
     * @OA\Put(
     * path="/api/invoice",
     * tags={"Invoice"},
     * summary="Update an invoice",
     * @OA\RequestBody(
     * required=true,
     * @OA\JsonContent(
     * required={"id", "user_id", "total"},
     * @OA\Property(property="id", type="integer", example=1),
     * @OA\Property(property="user_id", type="integer", example=1),
     * @OA\Property(property="total", type="number", format="float", example=150.50)
     * )
     * ),
     * @OA\Response(
     * response=200,
     * description="Invoice updated successfully"
     * ),
     * @OA\Response(
     * response=404,
     * description="Invoice not found"
     * ),
     * @OA\Response(
     * response=422,
     * description="Validation failed"
     * )
     * )
     */
    public function update(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'id' => 'required|integer|exists:invoices,id',
            'user_id' => 'required|integer|exists:users,id',
            'total' => 'required|numeric|min:0',
        ]);

        $flatErrors = collect($validator->errors()->messages())->mapWithKeys(function ($messages, $field) {
            return [$field => $messages[0]];
        })->toArray();

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'errors' => $flatErrors,
                'status_code' => 422
            ], 422);
        }

        $invoice = Invoice::find($request->id);

        if ($invoice) {
            $invoice->user_id = $request->user_id;
            $invoice->total = $request->total;
            $invoice->save();

            return response()->json([
                'status' => 'success',
                'updated_data' => $invoice,
                'status_code' => 200
            ]);
        } else {
            return response()->json([
                'status' => 'resource not found',
                'status_code' => 404
            ], 404);
        }
    }

    /**
     * @OA\Delete(
     * path="/api/invoice",
     * tags={"Invoice"},
     * summary="Delete an invoice",
     * @OA\RequestBody(
     * required=true,
     * @OA\JsonContent(
     * required={"id"},
     * @OA\Property(property="id", type="integer", example=1)
     * )
     * ),
     * @OA\Response(
     * response=200,
     * description="Invoice deleted successfully"
     * ),
     * @OA\Response(
     * response=404,
     * description="Invoice not found"
     * )
     * )
     */
    public function delete(Request $request)
    {
        $invoice = Invoice::find($request->id);
        if ($invoice) {
            $invoice->delete();
            return response()->json([
                'status' => 'success',
                'deleted_data' => $invoice,
                'status_code' => 200
            ]);
        } else {
            return response()->json([
                'status' => 'resource not found 🥹',
                'status_code' => 404
            ], 404);
        }
    }
}