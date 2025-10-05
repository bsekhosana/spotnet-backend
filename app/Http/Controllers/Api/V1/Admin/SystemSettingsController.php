<?php

namespace App\Http\Controllers\API\V1\Admin;

use App\Helpers\ResponseHelper;
use App\Http\Controllers\Controller;
use App\Http\Resources\API\V1\SystemSettingResource;
use App\Models\SystemSetting;
use App\Services\SettingsService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SystemSettingsController extends Controller
{
    public function __construct(
        private SettingsService $settingsService
    ) {}

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): JsonResponse
    {
        try {
            $group = $request->query('group');

            if ($group) {
                $settings = $this->settingsService->all($group);
            } else {
                $settings = SystemSetting::orderBy('group')->orderBy('key')->get();
            }

            return ResponseHelper::success([
                'settings' => SystemSettingResource::collection($settings),
            ], 'System settings retrieved successfully');

        } catch (\Exception $e) {
            return ResponseHelper::error('Failed to retrieve settings: ' . $e->getMessage(), 500);
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): JsonResponse
    {
        try {
            $request->validate([
                'group' => 'required|string|max:50',
                'key' => 'required|string|max:100',
                'value' => 'required',
                'editable' => 'boolean',
            ]);

            $setting = SystemSetting::create([
                'group' => $request->group,
                'key' => $request->key,
                'value' => $request->value,
                'editable' => $request->boolean('editable', true),
            ]);

            // Clear cache
            $this->settingsService->clearCache();

            return ResponseHelper::success([
                'setting' => new SystemSettingResource($setting),
            ], 'System setting created successfully');

        } catch (\Exception $e) {
            return ResponseHelper::error('Failed to create setting: ' . $e->getMessage(), 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id): JsonResponse
    {
        try {
            $setting = SystemSetting::findOrFail($id);

            return ResponseHelper::success([
                'setting' => new SystemSettingResource($setting),
            ], 'System setting retrieved successfully');

        } catch (\Exception $e) {
            return ResponseHelper::error('Setting not found', 404);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id): JsonResponse
    {
        try {
            $setting = SystemSetting::findOrFail($id);

            if (!$setting->editable) {
                return ResponseHelper::error('This setting is not editable', 403);
            }

            $request->validate([
                'value' => 'required',
            ]);

            $setting->update([
                'value' => $request->value,
            ]);

            // Clear cache
            $this->settingsService->clearCache();

            return ResponseHelper::success([
                'setting' => new SystemSettingResource($setting->fresh()),
            ], 'System setting updated successfully');

        } catch (\Exception $e) {
            return ResponseHelper::error('Failed to update setting: ' . $e->getMessage(), 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id): JsonResponse
    {
        try {
            $setting = SystemSetting::findOrFail($id);

            if (!$setting->editable) {
                return ResponseHelper::error('This setting cannot be deleted', 403);
            }

            $setting->delete();

            // Clear cache
            $this->settingsService->clearCache();

            return ResponseHelper::success(null, 'System setting deleted successfully');

        } catch (\Exception $e) {
            return ResponseHelper::error('Failed to delete setting: ' . $e->getMessage(), 500);
        }
    }
}
