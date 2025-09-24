<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Brand as BrandModel;
use Illuminate\Support\Str;

class BrandManagerController extends Controller
{
    public function listBrands()
    {
        $brandsList = BrandModel::orderBy('id', 'DESC')->paginate();
        return view('backend.brand.index')->with('brands', $brandsList);
    }

    public function createBrandForm()
    {
        return view('backend.brand.create');
    }

    public function storeBrand(Request $request)
    {
        $this->validate($request, [
            'title' => 'required|string|required',
        ]);

        $brandData = $request->all();
        $slug = Str::slug($request->title);
        $slugCount = BrandModel::where('slug', $slug)->count();

        if ($slugCount > 0) {
            $slug = $slug . '-' . date('ymdis') . '-' . rand(0, 999);
        }

        $brandData['slug'] = $slug;
        $createStatus = BrandModel::create($brandData);

        if ($createStatus) {
            request()->session()->flash('success', 'Brand added successfully');
        } else {
            request()->session()->flash('error', 'Error, Please try again');
        }

        return redirect()->route('brand.index');
    }

    public function showBrand($brandId)
    {
    }

    public function editBrandForm($brandId)
    {
        $brandItem = BrandModel::find($brandId);
        if (!$brandItem) {
            request()->session()->flash('error', 'Brand not found');
        }
        return view('backend.brand.edit')->with('brand', $brandItem);
    }

    public function updateBrand(Request $request, $brandId)
    {
        $brandItem = BrandModel::find($brandId);
        $this->validate($request, [
            'title' => 'required|string|required',
        ]);

        $updatedData = $request->all();
        $updateStatus = $brandItem->fill($updatedData)->save();

        if ($updateStatus) {
            request()->session()->flash('success', 'Brand updated successfully');
        } else {
            request()->session()->flash('error', 'Error, Please try again');
        }

        return redirect()->route('brand.index');
    }

    public function deleteBrand($brandId)
    {
        $brandItem = BrandModel::find($brandId);
        if ($brandItem) {
            $deleteStatus = $brandItem->delete();
            if ($deleteStatus) {
                request()->session()->flash('success', 'Brand deleted successfully');
            } else {
                request()->session()->flash('error', 'Error, Please try again');
            }
            return redirect()->route('brand.index');
        } else {
            request()->session()->flash('error', 'Brand not found');
            return redirect()->back();
        }
    }
}


