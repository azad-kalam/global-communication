<?php

namespace App\Http\Controllers\Admin;

use App\ProductCategory;
use App\Http\Controllers\Controller;
use App\Language;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;



class ProductCategoryController extends Controller
{
    private $base_path = 'backend.category-setting.';

    public function __construct()
    {
        $this->middleware('auth:admin');
    }

    public function productCategory()
    {

        $all_category = ProductCategory::all();
        //dd("www");
        return view($this->base_path . 'product')->with([
            'all_category' => $all_category
        ]);
    }
    public function productCategoryStore(Request $request)
    {
        $this->validate($request, [
            'name' => 'required|unique:product_categories,name',
            'status' => 'required|string|max:191'
        ]);

        ProductCategory::create($request->all());

        return redirect()->back()->with([
            'msg' => __('New Product Category Added...'),
            'type' => 'success'
        ]);
    }

    public function productCategoryUpdate(Request $request)
    {
        $this->validate($request, [
            'name' => 'required',
            'status' => 'required|string|max:191'
        ]);

        ProductCategory::findOrFail($request->id)->update([
            'name' => $request->name,
            'status' => $request->status,
        ]);

        return redirect()->back()->with([
            'msg' => __('Product Category Update Success...'),
            'type' => 'success'
        ]);
    }

    public function productCategoryDelete(Request $request, $id)
    {
        ProductCategory::findOrFail($id)->delete();

        return redirect()->back()->with([
            'msg' => __('Product Category Delete Success...'),
            'type' => 'danger'
        ]);
    }

    public function productCategoryBulkAction(Request $request)
    {
        $all = ProductCategory::findOrFail($request->ids);
        dd($all);
        foreach ($all as $item) {
            $item->delete();
        }
        return response()->json(['status' => 'ok']);
    }

}
