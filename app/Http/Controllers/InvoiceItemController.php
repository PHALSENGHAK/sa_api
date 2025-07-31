<?php

namespace App\Http\Controllers;

use App\Models\InvoiceItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use OpenApi\Annotations as OA;

/**
 * * @OA\Tag(
 * name="Invoice Item",
 * description="Invoice item operations"
 * )
 */
class InvoiceItemController extends Controller
{
    /**
     * @OA\Get(
     * path="/api/invoice-items",
     * tags={"Invoice Item"},
     * summary="Get all invoice items",
     * @OA\Response(
     * response=200,
     * description="List of invoice items"
     * )
     * )
     */
    public function lists(Request $request)
    {
        $data = InvoiceItem::all();
        return response()->json([
            'status' => 'success',
            'data' => $data,
            'status_code' => 200
        ]);
    }

    /**
     * @OA\Post(
     * path="/api/invoice-items",
     * tags={"Invoice Item"},
     * summary="Create a new invoice item",
     * @OA\RequestBody(
     * required=true,
     * @OA\JsonContent(
     * required={"invoice_id", "product_id", "qty", "price"},
     * @OA\Property(property="invoice_id", type="integer", example=1),
     * @OA\Property(property="product_id", type="integer", example=1),
     * @OA\Property(property="qty", type="integer", example=5),
     * @OA\Property(property="price", type="number", format="float", example=19.99)
     * )
     * ),
     * @OA\Response(
     * response=200,
     * description="Invoice item created successfully"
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
            'invoice_id' => 'required|integer|exists:invoice,id',
            'product_id' => 'required|integer|exists:product,id',
            'qty' => 'required|integer|min:1',
            'price' => 'required|numeric|min:0.01',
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

        $invoiceItem = new InvoiceItem();
        $invoiceItem->invoice_id = $request->invoice_id;
        $invoiceItem->product_id = $request->product_id;
        $invoiceItem->qty = $request->qty;
        $invoiceItem->price = $request->price;
        $invoiceItem->save();

        return response()->json([
            'status' => 'success',
            'new_data' => $invoiceItem,
            'status_code' => 200
        ]);
    }

    /**
     * @OA\Put(
     * path="/api/invoice-items",
     * tags={"Invoice Item"},
     * summary="Update an invoice item",
     * @OA\RequestBody(
     * required=true,
     * @OA\JsonContent(
     * required={"id", "invoice_id", "product_id", "qty", "price"},
     * @OA\Property(property="id", type="integer", example=1),
     * @OA\Property(property="invoice_id", type="integer", example=1),
     * @OA\Property(property="product_id", type="integer", example=1),
     * @OA\Property(property="qty", type="integer", example=10),
     * @OA\Property(property="price", type="number", format="float", example=25.50)
     * )
     * ),
     * @OA\Response(
     * response=200,
     * description="Invoice item updated successfully"
     * ),
     * @OA\Response(
     * response=404,
     * description="Invoice item not found"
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
            'id' => 'required|integer|exists:invoice_items,id',
            'invoice_id' => 'required|integer|exists:invoice,id',
            'product_id' => 'required|integer|exists:product,id',
            'qty' => 'required|integer|min:1',
            'price' => 'required|numeric|min:0.01',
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

        $invoiceItem = InvoiceItem::find($request->id);

        if ($invoiceItem) {
            $invoiceItem->invoice_id = $request->invoice_id;
            $invoiceItem->product_id = $request->product_id;
            $invoiceItem->qty = $request->qty;
            $invoiceItem->price = $request->price;
            $invoiceItem->save();

            return response()->json([
                'status' => 'success',
                'updated_data' => $invoiceItem,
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
     * path="/api/invoice-items",
     * tags={"Invoice Item"},
     * summary="Delete an invoice item",
     * @OA\RequestBody(
     * required=true,
     * @OA\JsonContent(
     * required={"id"},
     * @OA\Property(property="id", type="integer", example=1)
     * )
     * ),
     * @OA\Response(
     * response=200,
     * description="Invoice item deleted successfully"
     * ),
     * @OA\Response(
     * response=404,
     * description="Invoice item not found"
     * )
     * )
     */
    public function delete(Request $request)
    {
        $invoiceItem = InvoiceItem::find($request->id);
        if ($invoiceItem) {
            $invoiceItem->delete();
            return response()->json([
                'status' => 'success',
                'deleted_data' => $invoiceItem,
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