<?php

namespace App\Http\Controllers\Station;

use App\Http\Controllers\Controller;
use App\Http\Traits\ApiResponse;
use App\Models\Station;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Storage;
use App\Http\Requests\Station\addNewStationRequest;
use App\Http\Requests\Station\UpdateStationRequest;
use App\Http\Resources\Station\StationResource;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Log;

class StationsManegerController extends Controller
{
    use ApiResponse;


    public function store(addNewStationRequest $request): JsonResponse
    {
        try {
            // Get validated data
            $validatedData = $request->validated();

            $imagePath = null;
            // Handle image upload if present
            if ($request->hasFile('image')) {
                // Store image in 'stations_images' directory within 'public' disk
                $imagePath = $request->file('image')->store('stations_images', 'public');
            }

            // Create the new station record
            $station = Station::create([
                'name' => $validatedData['name'],
                'location' => $validatedData['location'],
                'about' => $validatedData['about'],
                'is_active' => $validatedData['is_active'],
                'image' => $imagePath,
            ]);

            return $this->success('تمت إضافة المحطة بنجاح.', $station, 201); // 201 Created status

        } catch (\Exception $e) {
            // If image uploaded but station creation failed, delete the image
            if ($imagePath && Storage::disk('public')->exists($imagePath)) {
                Storage::disk('public')->delete($imagePath);
            }
            // Return consistent error response
            return $this->exceptionError($e, 'فشل في إضافة المحطة. يرجى المحاولة لاحقاً.');
        }
    }


    public function update(UpdateStationRequest $request, int $id): JsonResponse
    {
        try {

            $station = Station::find($id);


            if (!$station) {
                return $this->error('المحطة غير موجودة.', Response::HTTP_NOT_FOUND);
            }

            // Get validated data
            $validatedData = $request->validated();
            $oldImagePath = $station->image;

            // Handle image upload
            if ($request->hasFile('image')) {
                $newImagePath = $request->file('image')->store('stations_images', 'public');
                $validatedData['image'] = $newImagePath;

                // Delete old image if exists
                if ($oldImagePath && Storage::disk('public')->exists($oldImagePath)) {
                    Storage::disk('public')->delete($oldImagePath);
                }
            } else {
                // Keep old image or set to null if requested
                if ($request->has('image') && $request->input('image') === null) {
                    if ($oldImagePath && Storage::disk('public')->exists($oldImagePath)) {
                        Storage::disk('public')->delete($oldImagePath);
                    }
                    $validatedData['image'] = null;
                } else {
                    unset($validatedData['image']); // Don't update image if no new file
                }
            }

            // Update station data
            $station->update($validatedData);

            return $this->success('تم تحديث بيانات المحطة بنجاح.', $station->toArray());
        } catch (\Exception $e) {
            // Delete new image if update failed
            if (isset($newImagePath) && Storage::disk('public')->exists($newImagePath)) {
                Storage::disk('public')->delete($newImagePath);
            }
            return $this->exceptionError($e, 'فشل في تحديث المحطة. يرجى المحاولة لاحقاً.');
        }
    }

    public function index(): JsonResponse
    {
        try {
            Log::info('APP_URL from config: ' . Config::get('api.url'));
            // Fetch all active stations
            $stations = Station::where('is_active', true)->get();

            if ($stations->isEmpty()) {
                // Return success with station data
                return $this->error(
                    'لا توجد محطات متاحة',
               
                );
            }

            return $this->success(
                'تم استعراض المحطات بنجاح.',
                StationResource::collection($stations)
            );
        } catch (\Exception $e) {
            return $this->exceptionError($e, 'فشل في استعراض المحطات. يرجى المحاولة لاحقاً.');
        }
    }

    public function show(int $id): JsonResponse
    {
        try {

            // Find station by ID
            $station = Station::find($id);

            // Handle not found
            if (!$station) {
                return $this->error('المحطة غير موجودة.', Response::HTTP_NOT_FOUND);
            }

            // Return success with station details
            return $this->success(
                'تم استعراض تفاصيل المحطة بنجاح.',
                StationResource::collection($station)
            );
        } catch (\Exception $e) {
            return $this->exceptionError($e, 'فشل في استعراض تفاصيل المحطة. يرجى المحاولة لاحقاً.');
        }
    }

    public function destroy(int $id): JsonResponse
    {
        try {
            // Find station
            $station = Station::find($id);

            // Handle not found
            if (!$station) {
                return $this->error('المحطة غير موجودة.', Response::HTTP_NOT_FOUND);
            }

            // Delete associated image
            if ($station->image && Storage::disk('public')->exists($station->image)) {
                Storage::disk('public')->delete($station->image);
            }

            // Delete station record
            $station->delete();

            return $this->success('تم حذف المحطة بنجاح.', null, Response::HTTP_OK);
        } catch (\Exception $e) {
            return $this->exceptionError($e, 'فشل في حذف المحطة. يرجى المحاولة لاحقاً.');
        }
    }
}
