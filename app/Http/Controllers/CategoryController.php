<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class CategoryController extends Controller
{
    /**
    * @OA\Get(
    *   path="/api/category/lists",
    *   tags={"Category"},
    *   summary="Fetch all Categories",
    *   @OA\Response(
    *       response=200,
    *       description="Successful operation"
    *   )
    * )
    */
    public function lists(Request $request) {
        $category_data = Category::all();
        return response()->json($category_data);
    }

    /**
     * @OA\Post(
     *     path="/api/category/create",
     *     summary="Create new Category",
     *     tags={"Category"},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"name"},
     *             @OA\Property(property="name", type="string", maxLength=255, example="Electronics"),
     *             @OA\Property(property="description", type="string", example="Electronic devices")
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Category created successfully",
     *         @OA\JsonContent(
     *             @OA\Property(property="status", type="string", example="Category created successfully"),
     *             @OA\Property(
     *                 property="new_category",
     *                 type="object",
     *                 @OA\Property(property="name", type="string"),
     *                 @OA\Property(property="description", type="string")
     *             ),
     *             @OA\Property(property="status_code", type="integer", example=200)
     *         )
     *     ),
     *     @OA\Response(
     *         response=422,
     *         description="Validation error",
     *         @OA\JsonContent(
     *             @OA\Property(property="status", type="string", example="error"),
     *             @OA\Property(
     *                 property="errors",
     *                 type="object",
     *                 @OA\Property(
     *                     property="name",
     *                     type="array",
     *                     @OA\Items(type="string", example="The name field is required.")
     *                 )
     *             ),
     *             @OA\Property(property="status_code", type="integer", example=422)
     *         )
     *     )
     * )
     */
    public function create(Request $request) {
        $validator = Validator::make($request->all(), [
            'name' => 'required|unique:category|max:255',
            'description' => 'nullable'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'errors' => $validator->messages(),
                'status_code' => 422
            ], 422);
        }

        $category = new Category();
        $category->name = $request->name;
        $category->description = $request->description;
        $category->save();

        return response()->json([
            'status' => 'Category created successfully',
            'new_category' => $category,
            'status_code' => 200
        ]);
    }

    /**
    * @OA\Post(
    *     path="/api/category/update",
    *     summary="Update Category",
    *     tags={"Category"},
    *     @OA\RequestBody(
    *         required=true,
    *         @OA\JsonContent(
    *             required={"id", "name"},
    *             @OA\Property(property="id", type="integer", example=1),
    *             @OA\Property(property="name", type="string", maxLength=255, example="Updated Category"),
    *             @OA\Property(property="description", type="string", example="Updated description")
    *         )
    *     ),
    *     @OA\Response(
    *         response=200,
    *         description="Category updated successfully",
    *         @OA\JsonContent(
    *             @OA\Property(property="status", type="string", example="Update Complete"),
    *             @OA\Property(property="updated_category", type="object"),
    *             @OA\Property(property="status_code", type="integer", example=200)
    *         )
    *     ),
    *     @OA\Response(
    *         response=500,
    *         description="Category not found",
    *         @OA\JsonContent(
    *             @OA\Property(property="status", type="string", example="Category not found"),
    *             @OA\Property(property="status_code", type="integer", example=500),
    *             @OA\Property(property="all_current_category", type="array", @OA\Items(type="object"))
    *         )
    *     )
    * )
    */
    public function update(Request $request) {
        $all_category_data = Category::select('id','name','description')->get();
        $category = Category::find($request->id);

        if ($category != null) {
            $category->name = $request->name;
            $category->description = $request->description;
            $category->save();
            return response()->json([
                'status' => 'Update Complete',
                'updated_category' => $category,
                'status_code' => 200
            ]);
        } else {
            return response()->json([
                'status' => 'Category not found',
                'status_code' => 500,
                'all_current_category' => $all_category_data
            ]);
        }
    }

    /**
    * @OA\Post(
    *     path="/api/category/delete",
    *     summary="Delete a category",
    *     tags={"Category"},
    *     @OA\RequestBody(
    *         required=true,
    *         @OA\JsonContent(
    *             required={"id"},
    *             @OA\Property(property="id", type="integer", example=1)
    *         )
    *     ),
    *     @OA\Response(
    *         response=200,
    *         description="Category deleted successfully",
    *         @OA\JsonContent(
    *             @OA\Property(property="status", type="string", example="Delete Complete"),
    *             @OA\Property(property="status_code", type="integer", example=200),
    *             @OA\Property(
    *                 property="deleted_category",
    *                 type="object",
    *                 @OA\Property(property="id", type="integer"),
    *                 @OA\Property(property="name", type="string"),
    *                 @OA\Property(property="description", type="string")
    *             )
    *         )
    *     ),
    *     @OA\Response(
    *         response=500,
    *         description="Category not found",
    *         @OA\JsonContent(
    *             @OA\Property(property="status", type="string", example="Category not found"),
    *             @OA\Property(property="status_code", type="integer", example=500),
    *             @OA\Property(
    *                 property="all_current_category",
    *                 type="array",
    *                 @OA\Items(
    *                     type="object",
    *                     @OA\Property(property="id", type="integer"),
    *                     @OA\Property(property="name", type="string"),
    *                     @OA\Property(property="description", type="string")
    *                 )
    *             )
    *         )
    *     )
    * )
    */
    public function delete(Request $request) {
        $category = Category::find($request->id);
        $all_category = Category::select('id', 'name', 'description');
        if ($category != null) {
            $deleted_category = $category->only(['id','name','description']);
            $category->delete();
            return response()->json([
                'status' => 'Delete Complete',
                'status_code' => 200,
                'deleted_category' => $deleted_category
            ]);
        } else {
            return response()->json([
                'status' => 'Category not found',
                'status_code' => 500,
                'all_current_category' => $all_category
            ]);
        }
    }
}
