<?php

namespace App\Http\Controllers;

use App\Models\ServiceOffers;
use App\Models\Services;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ServiceOffersController extends Controller
{

    public function create(Services $service)
    {
        return view('service-offer.service-offer-add', compact('service'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'service_id' => 'required|exists:services,id',
            'name' => 'required|string|min:3|max:255',
            'duration' => 'required|integer|min:1|max:365',
        ]);


        $offerStatus = ServiceOffers::create([
            'service_id' => $request->service_id,
            'name' => $request->name,
            'duration' => $request->duration,
        ]);

        if ($offerStatus) {
            $message = 'Offer successfully added';
            $type = 'success';
        } else {
            $message = 'Oops, something went wrong. Offer not saved';
            $type = 'error';
        }

        return redirect()->route('service.show', $request->service_id)->with($type, $message);
    }

    public function show($id)
    {
        // Logic to show a specific service offer
    }

    public function edit($id, $serviceId)
    {
        $serviceOffer = ServiceOffers::where(['id' => $id])->first();
        if ($serviceOffer) {
            return view('service-offer.service-offer-edit', ['serviceOffer' => $serviceOffer]);
        } else {
            return redirect()->route('service.show', $serviceId)->with('error', 'Offer not found');
        }
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'service_id' => 'required|exists:services,id',
            'name' => 'required|string|min:3|max:255',
            'duration' => 'required|integer|min:1|max:365',
        ]);
        $serviceId = $request->service_id;

        $serviceOffer = ServiceOffers::where(['id' => $id])->first();
        if (!$serviceOffer) {
            return redirect()->route('service.show', $serviceId)->with('error', 'Offer not found.');
        }
        $input = $request->input();
        $offerStatus = $serviceOffer->update($input);
        if ($offerStatus) {
            return redirect()->route('service.show', $serviceId)->with('success', 'Offer successfully updated.');
        } else {
            return redirect()->route('service.show', $serviceId)->with('error', 'Oops something went wrong. Offer not updated');
        }
    }

    public function destroy($id)
    {
        $serviceOffer = ServiceOffers::where(['id' => $id])->first();
        $respStatus = $respMsg = '';
        if (!$serviceOffer) {
            $respStatus = 'error';
            $respMsg = 'Service offer not found';
        }
        $serviceOfferDelStatus = $serviceOffer->delete();
        if ($serviceOfferDelStatus) {
            $respStatus = 'success';
            $respMsg = 'Service offer deleted successfully';
        } else {
            $respStatus = 'error';
            $respMsg = 'Oops something went wrong. Service offer not deleted successfully';
        }
        return redirect()->route('service.show', $serviceOffer->service_id)->with($respStatus, $respMsg);
    }
}
