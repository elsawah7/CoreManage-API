<?php

namespace App\Http\Controllers;

use App\Http\Traits\ApiHandler;
use Illuminate\Http\Request;
use App\Models\category;

class CategoryController extends Controller

{
    use ApiHandler;
    public function create(Request $request)
    {


        $create = category::create([
            'name_ar' => $request->name_ar,
            'name_en' => $request->name_en,
        ]);

        if (!$create) {
            return $this->errorMessage('Category not created');
        }
        return $this->successMessage('Category created successfully');
    }

    public function update(Request $request)
    {
        $categories = category::where('id', $request->id)->update([
            'name_ar' => $request->name_ar,
            'name_en' => $request->name_en,
        ]);
        if (!$categories) {

            return $this->errorMessage('Category not found or not updated');
        }
        return $this->successMessage('Category updated successfully');
    }

    public function delete(Request $request)
    {
        $categories = category::find($request->id);
        if (!$categories) {
            return $this->errorMessage('Category not found');
        }
        $categories->delete();
        return $this->successMessage('Category deleted successfully');
    }


    public function getAll(Request $request)
    {
        $categories = category::select('id', 'name_' . app()->getLocale())->get();
        return $this->dataMessage('Categories fetched successfully', $categories);
    }

    public function getcategoryById(Request $request)
    {
        $categories = category::find($request->id);
        if (!$categories) {
            return $this->errorMessage('Category not found');
        }
        return $this->dataMessage('Category fetched successfully', $categories);
    }
}
