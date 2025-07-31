<?php

namespace App\Http\Controllers;

use App\Models\Staff; 
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use OpenApi\Annotations as OA;

/**
 * 
 * @OA\Tag(
 * name="Staff", 
 * description="Staff operations" 
 * )
*/
class StaffController extends Controller 
{
    /**
     * @OA\Get(
     * path="/api/staff", 
     * tags={"Staff"}, 
     * summary="Get all staff members", 
     * @OA\Response(
     * response=200,
     * description="List of staff members" 
     * )
     * )
     */
    public function lists(Request $request)
    {
        $data = Staff::all(); 
        return response()->json([
            'status' => 'success',
            'data' => $data,
            'status_code' => 200
        ]);
    }

    /**
     * @OA\Post(
     * path="/api/staff", 
     * tags={"Staff"}, 
     * summary="Create a new staff member", 
     * @OA\RequestBody(
     * required=true,
     * @OA\JsonContent(
     * required={"position_id","name","gender","dob","pob","address","phone","nation_id_card"}, 
     * @OA\Property(property="position_id", type="integer", example=1), 
     * @OA\Property(property="name", type="string", example="John Doe"), 
     * @OA\Property(property="gender", type="string", example="male"), 
     * @OA\Property(property="dob", type="string", format="date", example="1990-01-15"), 
     * @OA\Property(property="pob", type="string", example="Phnom Penh"), 
     * @OA\Property(property="address", type="string", example="123 Main St, Phnom Penh"), 
     * @OA\Property(property="phone", type="string", example="012345678"), 
     * @OA\Property(property="nation_id_card", type="string", example="123456789012") 
     * )
     * ),
     * @OA\Response(
     * response=200,
     * description="Staff member created successfully" 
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
            'position_id'    => 'required|integer|exists:position,id', 
            'name'           => 'required|string|max:255',
            'gender'         => 'required|string|in:male,female,other', 
            'dob'            => 'required|date',
            'pob'            => 'required|string',
            'address'        => 'required|string',
            'phone'          => 'required|string|max:20',
            'nation_id_card' => 'required|string|max:255|unique:staff,nation_id_card', 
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

        $staff = new Staff(); 
        $staff->position_id = $request->position_id;
        $staff->name = $request->name;
        $staff->gender = $request->gender;
        $staff->dob = $request->dob;
        $staff->pob = $request->pob;
        $staff->address = $request->address;
        $staff->phone = $request->phone;
        $staff->nation_id_card = $request->nation_id_card;
        $staff->save();

        return response()->json([
            'status'      => 'success',
            'new_data'    => $staff,
            'status_code' => 200
        ]);
    }

    /**
     * @OA\Put(
     * path="/api/staff", 
     * tags={"Staff"}, 
     * summary="Update a staff member", 
     * @OA\RequestBody(
     * required=true,
     * @OA\JsonContent(
     * required={"id", "position_id", "name", "gender", "dob", "pob", "address", "phone", "nation_id_card"}, 
     * @OA\Property(property="id", type="integer", example=1), 
     * @OA\Property(property="position_id", type="integer", example=1), 
     * @OA\Property(property="name", type="string", example="Jane Doe"), 
     * @OA\Property(property="gender", type="string", example="female"), 
     * @OA\Property(property="dob", type="string", format="date", example="1992-05-20"), 
     * @OA\Property(property="pob", type="string", example="Battambang"), 
     * @OA\Property(property="address", type="string", example="456 Oak Ave, Battambang"), 
     * @OA\Property(property="phone", type="string", example="098765432"), 
     * @OA\Property(property="nation_id_card", type="string", example="098765432109") 
     * )
     * ),
     * @OA\Response(
     * response=200,
     * description="Staff member updated successfully" 
     * ),
     * @OA\Response(
     * response=404,
     * description="Staff member not found"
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
            'id'             => 'required|integer|exists:staff,id', 
            'position_id'    => 'required|integer|exists:position,id',
            'name'           => 'required|string|max:255',
            'gender'         => 'required|string|in:male,female,other',
            'dob'            => 'required|date',
            'pob'            => 'required|string',
            'address'        => 'required|string',
            'phone'          => 'required|string|max:20',
            'nation_id_card' => 'required|string|max:255|unique:staff,nation_id_card,' . $request->id, 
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

        $staff = Staff::find($request->id); 

        if ($staff) {
            $staff->position_id = $request->position_id;
            $staff->name = $request->name;
            $staff->gender = $request->gender;
            $staff->dob = $request->dob;
            $staff->pob = $request->pob;
            $staff->address = $request->address;
            $staff->phone = $request->phone;
            $staff->nation_id_card = $request->nation_id_card;
            $staff->save();

            return response()->json([
                'status'       => 'success',
                'updated_data' => $staff,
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
     * path="/api/staff", 
     * tags={"Staff"}, 
     * summary="Delete a staff member", 
     * @OA\RequestBody(
     * required=true,
     * @OA\JsonContent(
     * required={"id"},
     * @OA\Property(property="id", type="integer", example=1)
     * )
     * ),
     * @OA\Response(
     * response=200,
     * description="Staff member deleted successfully" 
     * ),
     * @OA\Response(
     * response=404,
     * description="Staff member not found" 
     * )
     * )
     */
    public function delete(Request $request)
    {
        $staff = Staff::find($request->id); 
        if ($staff) { 
            $staff->delete();
            return response()->json([
                'status'       => 'success',
                'deleted_data' => $staff,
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
