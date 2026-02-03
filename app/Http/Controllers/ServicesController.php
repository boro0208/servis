<?php

namespace App\Http\Controllers;

use App\Models\Services;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ServicesController extends Controller
{
    public function index()
    {
        $userId = Auth::user()->id;
        $services = Services::where(['user_id' => $userId])->get();
        return view('service.service', compact('services'));
    }

    public function create()
    {
        return view('service.service-add');
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => 'required|string|min:3|max:255',
            'location' => 'required|string|min:3|max:255',
            'description' => 'required|string|min:10|max:1000',
        ]);


        $serviceStatus = Services::create([
            'user_id' => Auth::user()->id,
            'name' => $request->name,
            'location' => $request->location,
            'description' => $request->description,
        ]);

        if ($serviceStatus) {
            $message = 'Service successfully added';
            $type = 'success';
        } else {
            $message = 'Oops, something went wrong. Service not saved';
            $type = 'error';
        }

        return redirect('service')->with($type, $message);
    }

    public function show($id)
    {
        $service = Services::with('serviceOffers')
            ->where('user_id', Auth::user()->id)
            ->where('id', $id)
            ->first();

        if (!$service) {
            return redirect('service.service')->with('error', 'Service not found');
        }
        return view('service.service-view', ['service' => $service]);
    }

    public function edit($id)
    {
        $userId = Auth::user()->id;
        $service = Services::where(['user_id' => $userId, 'id' => $id])->first();
        if ($service) {
            return view('service.service-edit', ['service' => $service]);
        } else {
            return redirect('service.service')->with('error', 'Service not found');
        }
    }

    public function update(Request $request, $id): RedirectResponse
    {
        $request->validate([
            'name' => 'required|string|min:3|max:255',
            'location' => 'required|string|min:3|max:255',
            'description' => 'required|string|min:10|max:1000',
        ]);

        $userId = Auth::user()->id;
        $service = Services::where(['user_id' => $userId, 'id' => $id])->first();
        if (!$service) {
            return redirect('service')->with('error', 'Service not found.');
        }
        $input = $request->input();
        $input['user_id'] = $userId;
        $serviceStatus = $service->update($input);
        if ($serviceStatus) {
            return redirect('service')->with('success', 'Service successfully updated.');
        } else {
            return redirect('service')->with('error', 'Oops something went wrong. Service not updated');
        }
    }

    public function destroy($id)
    {
        $userId = Auth::user()->id;
        $service = Services::where(['user_id' => $userId, 'id' => $id])->first();
        $respStatus = $respMsg = '';
        if (!$service) {
            $respStatus = 'error';
            $respMsg = 'Service not found';
        }
        $serviceDelStatus = $service->delete();
        if ($serviceDelStatus) {
            $respStatus = 'success';
            $respMsg = 'Service deleted successfully';
        } else {
            $respStatus = 'error';
            $respMsg = 'Oops something went wrong. Service not deleted successfully';
        }
        return redirect('service')->with($respStatus, $respMsg);
    }
}
