<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Shipping;

class ShippingController extends Controller
{
    public function listAll()
    {
        $records = Shipping::orderBy('id', 'DESC')->paginate(10);
        return view('backend.shipping.index')->with('shippings', $records);
    }

    public function addForm()
    {
        return view('backend.shipping.create');
    }

    public function saveData(Request $request)
    {
        $request->validate([
            'type' => 'required|string',
            'price' => 'required|numeric',
            'status' => 'required|in:active,inactive'
        ]);

        $payload = $request->all();
        $created = Shipping::create($payload);

        $created
            ? session()->flash('success', 'Shipping created successfully')
            : session()->flash('error', 'Error, Please try again');

        return redirect()->route('shipping.index');
    }

    public function editForm($recordId)
    {
        $entry = Shipping::find($recordId);

        if (!$entry) {
            session()->flash('error', 'Shipping not found');
            return redirect()->back();
        }

        return view('backend.shipping.edit')->with('shipping', $entry);
    }

    public function modifyData(Request $request, $recordId)
    {
        $entry = Shipping::find($recordId);

        $request->validate([
            'type' => 'required|string',
            'price' => 'required|numeric',
            'status' => 'required|in:active,inactive'
        ]);

        $updatePayload = $request->all();
        $updated = $entry->fill($updatePayload)->save();

        $updated
            ? session()->flash('success', 'Shipping updated successfully')
            : session()->flash('error', 'Error, Please try again');

        return redirect()->route('shipping.index');
    }

    public function removeData($recordId)
    {
        $entry = Shipping::find($recordId);

        if (!$entry) {
            session()->flash('error', 'Shipping not found');
            return redirect()->back();
        }

        $deleted = $entry->delete();

        $deleted
            ? session()->flash('success', 'Shipping deleted successfully')
            : session()->flash('error', 'Error, Please try again');

        return redirect()->route('shipping.index');
    }
}
