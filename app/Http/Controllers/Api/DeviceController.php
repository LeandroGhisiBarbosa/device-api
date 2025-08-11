<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Device;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class DeviceController extends Controller
{
    /**
     * @OA\Get(
     *     path="/api/devices",
     *     summary="Listar dispositivos",
     *     description="Lista todos os dispositivos do usuário autenticado com filtros e paginação",
     *     operationId="listDevices",
     *     tags={"Dispositivos"},
     *     security={{"sanctum": {}}},
     *     @OA\Parameter(
     *         name="page",
     *         in="query",
     *         description="Número da página",
     *         required=false,
     *         @OA\Schema(type="integer", example=1)
     *     ),
     *     @OA\Parameter(
     *         name="per_page",
     *         in="query",
     *         description="Itens por página",
     *         required=false,
     *         @OA\Schema(type="integer", example=15)
     *     ),
     *     @OA\Parameter(
     *         name="in_use",
     *         in="query",
     *         description="Filtrar por dispositivos em uso",
     *         required=false,
     *         @OA\Schema(type="boolean")
     *     ),
     *     @OA\Parameter(
     *         name="location",
     *         in="query",
     *         description="Filtrar por localização",
     *         required=false,
     *         @OA\Schema(type="string")
     *     ),
     *     @OA\Parameter(
     *         name="date_from",
     *         in="query",
     *         description="Data inicial para filtro",
     *         required=false,
     *         @OA\Schema(type="string", format="date")
     *     ),
     *     @OA\Parameter(
     *         name="date_to",
     *         in="query",
     *         description="Data final para filtro",
     *         required=false,
     *         @OA\Schema(type="string", format="date")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Lista de dispositivos",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="message", type="string", example="Devices retrieved successfully"),
     *             @OA\Property(property="data", type="object")
     *         )
     *     )
     * )
     * 
     * Display a listing of devices
     */
    public function index(Request $request): JsonResponse
    {
        $filters = [
            'in_use' => $request->get('in_use'),
            'location' => $request->get('location'),
            'date_from' => $request->get('date_from'),
            'date_to' => $request->get('date_to'),
            'order_by' => $request->get('order_by', 'created_at'),
            'order_direction' => $request->get('order_direction', 'desc')
        ];

        $page = $request->get('page', 1);
        $perPage = $request->get('per_page', 15);

        $devices = Device::getDevices(
            Auth::id(),
            $filters,
            $perPage,
            $page
        );

        return response()->json([
            'success' => true,
            'message' => 'Devices retrieved successfully',
            'data' => $devices
        ]);
    }

    /**
     * @OA\Post(
     *     path="/api/devices",
     *     summary="Criar dispositivo",
     *     description="Cria um novo dispositivo para o usuário autenticado",
     *     operationId="createDevice",
     *     tags={"Dispositivos"},
     *     security={{"sanctum": {}}},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"name","location","purchase_date"},
     *             @OA\Property(property="name", type="string", example="iPhone 15"),
     *             @OA\Property(property="location", type="string", example="Escritório"),
     *             @OA\Property(property="purchase_date", type="string", format="date", example="2023-01-01"),
     *             @OA\Property(property="in_use", type="boolean", example=false)
     *         )
     *     ),
     *     @OA\Response(
     *         response=201,
     *         description="Dispositivo criado com sucesso",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="message", type="string", example="Device created successfully"),
     *             @OA\Property(property="data", type="object")
     *         )
     *     ),
     *     @OA\Response(
     *         response=422,
     *         description="Erro de validação",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=false),
     *             @OA\Property(property="message", type="string", example="Validation failed"),
     *             @OA\Property(property="errors", type="object")
     *         )
     *     )
     * )
     * 
     * Store a newly created device
     */
    public function store(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'location' => 'required|string|max:255',
            'purchase_date' => 'required|date|before_or_equal:today',
            'in_use' => 'boolean'
        ], [
            'name.required' => 'O nome do dispositivo é obrigatório',
            'location.required' => 'A localização é obrigatória',
            'purchase_date.required' => 'A data de compra é obrigatória',
            'purchase_date.before_or_equal' => 'A data de compra não pode ser futura'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        $data = $request->only(['name', 'location', 'purchase_date', 'in_use']);
        $data['user_id'] = Auth::id();
        $data['in_use'] = $request->get('in_use', false);

        $device = Device::create($data);

        return response()->json([
            'success' => true,
            'message' => 'Device created successfully',
            'data' => $device
        ], 201);
    }

    /**
     * @OA\Get(
     *     path="/api/devices/{id}",
     *     summary="Visualizar dispositivo",
     *     description="Obtém os detalhes de um dispositivo específico do usuário autenticado",
     *     operationId="showDevice",
     *     tags={"Dispositivos"},
     *     security={{"sanctum": {}}},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         description="ID do dispositivo",
     *         required=true,
     *         @OA\Schema(type="integer", example=1)
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Dispositivo encontrado com sucesso",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="message", type="string", example="Device retrieved successfully"),
     *             @OA\Property(property="data", type="object",
     *                 @OA\Property(property="id", type="integer", example=1),
     *                 @OA\Property(property="name", type="string", example="iPhone 15"),
     *                 @OA\Property(property="location", type="string", example="Escritório"),
     *                 @OA\Property(property="purchase_date", type="string", format="date", example="2023-09-15"),
     *                 @OA\Property(property="in_use", type="boolean", example=false),
     *                 @OA\Property(property="user_id", type="integer", example=1),
     *                 @OA\Property(property="created_at", type="string", format="datetime"),
     *                 @OA\Property(property="updated_at", type="string", format="datetime")
     *             )
     *         )
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="Dispositivo não encontrado ou acesso negado",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=false),
     *             @OA\Property(property="message", type="string", example="Device not found or access denied")
     *         )
     *     )
     * )
     * 
     * Display the specified device
     */
    public function show(int $id): JsonResponse
    {
        if (!Device::belongsToUser($id, Auth::id())) {
            return response()->json([
                'success' => false,
                'message' => 'Device not found or access denied'
            ], 404);
        }

        $device = Device::findById($id);

        if (!$device) {
            return response()->json([
                'success' => false,
                'message' => 'Device not found'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Device retrieved successfully',
            'data' => $device
        ]);
    }

    /**
     * @OA\Put(
     *     path="/api/devices/{id}",
     *     summary="Atualizar dispositivo",
     *     description="Atualiza um dispositivo existente do usuário autenticado",
     *     operationId="updateDevice",
     *     tags={"Dispositivos"},
     *     security={{"sanctum": {}}},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         description="ID do dispositivo",
     *         required=true,
     *         @OA\Schema(type="integer", example=1)
     *     ),
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"name","location","purchase_date"},
     *             @OA\Property(property="name", type="string", example="iPhone 15 Pro Max"),
     *             @OA\Property(property="location", type="string", example="Escritório Principal"),
     *             @OA\Property(property="purchase_date", type="string", format="date", example="2023-09-15"),
     *             @OA\Property(property="in_use", type="boolean", example=true)
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Dispositivo atualizado com sucesso",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="message", type="string", example="Device updated successfully"),
     *             @OA\Property(property="data", type="object")
     *         )
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="Dispositivo não encontrado ou acesso negado",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=false),
     *             @OA\Property(property="message", type="string", example="Device not found or access denied")
     *         )
     *     ),
     *     @OA\Response(
     *         response=422,
     *         description="Erro de validação",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=false),
     *             @OA\Property(property="message", type="string", example="Validation failed"),
     *             @OA\Property(property="errors", type="object")
     *         )
     *     )
     * )
     * 
     * Update the specified device
     */
    public function update(Request $request, int $id): JsonResponse
    {
        if (!Device::belongsToUser($id, Auth::id())) {
            return response()->json([
                'success' => false,
                'message' => 'Device not found or access denied'
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'location' => 'required|string|max:255',
            'purchase_date' => 'required|date|before_or_equal:today',
            'in_use' => 'boolean'
        ], [
            'name.required' => 'O nome do dispositivo é obrigatório',
            'location.required' => 'A localização é obrigatória',
            'purchase_date.required' => 'A data de compra é obrigatória',
            'purchase_date.before_or_equal' => 'A data de compra não pode ser futura'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        $data = $request->only(['name', 'location', 'purchase_date', 'in_use']);
        
        $updated = Device::updateDevice($id, $data);

        if (!$updated) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to update device'
            ], 500);
        }

        $device = Device::findById($id);

        return response()->json([
            'success' => true,
            'message' => 'Device updated successfully',
            'data' => $device
        ]);
    }

    /**
     * @OA\Delete(
     *     path="/api/devices/{id}",
     *     summary="Excluir dispositivo",
     *     description="Exclui um dispositivo do usuário autenticado (soft delete)",
     *     operationId="deleteDevice",
     *     tags={"Dispositivos"},
     *     security={{"sanctum": {}}},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         description="ID do dispositivo",
     *         required=true,
     *         @OA\Schema(type="integer", example=1)
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Dispositivo excluído com sucesso",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="message", type="string", example="Device deleted successfully")
     *         )
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="Dispositivo não encontrado ou acesso negado",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=false),
     *             @OA\Property(property="message", type="string", example="Device not found or access denied")
     *         )
     *     ),
     *     @OA\Response(
     *         response=500,
     *         description="Erro interno do servidor",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=false),
     *             @OA\Property(property="message", type="string", example="Failed to delete device")
     *         )
     *     )
     * )
     * 
     * Remove the specified device (soft delete)
     */
    public function destroy(int $id): JsonResponse
    {
        if (!Device::belongsToUser($id, Auth::id())) {
            return response()->json([
                'success' => false,
                'message' => 'Device not found or access denied'
            ], 404);
        }

        $deleted = Device::softDelete($id);

        if (!$deleted) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete device'
            ], 500);
        }

        return response()->json([
            'success' => true,
            'message' => 'Device deleted successfully'
        ]);
    }

    /**
     * @OA\Patch(
     *     path="/api/devices/{id}/use",
     *     summary="Alternar status de uso",
     *     description="Alterna o status de uso do dispositivo (em uso/não em uso)",
     *     operationId="toggleDeviceUse",
     *     tags={"Dispositivos"},
     *     security={{"sanctum": {}}},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         description="ID do dispositivo",
     *         required=true,
     *         @OA\Schema(type="integer", example=1)
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Status do dispositivo atualizado com sucesso",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="message", type="string", example="Device status updated successfully"),
     *             @OA\Property(property="data", type="object",
     *                 @OA\Property(property="id", type="integer", example=1),
     *                 @OA\Property(property="name", type="string", example="iPhone 15"),
     *                 @OA\Property(property="location", type="string", example="Escritório"),
     *                 @OA\Property(property="purchase_date", type="string", format="date", example="2023-09-15"),
     *                 @OA\Property(property="in_use", type="boolean", example=true),
     *                 @OA\Property(property="user_id", type="integer", example=1)
     *             )
     *         )
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="Dispositivo não encontrado ou acesso negado",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=false),
     *             @OA\Property(property="message", type="string", example="Device not found or access denied")
     *         )
     *     ),
     *     @OA\Response(
     *         response=500,
     *         description="Erro interno do servidor",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=false),
     *             @OA\Property(property="message", type="string", example="Failed to update device status")
     *         )
     *     )
     * )
     * 
     * Toggle device usage status
     */
    public function toggleUse(int $id): JsonResponse
    {
        if (!Device::belongsToUser($id, Auth::id())) {
            return response()->json([
                'success' => false,
                'message' => 'Device not found or access denied'
            ], 404);
        }

        $updated = Device::toggleUse($id);

        if (!$updated) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to update device status'
            ], 500);
        }

        $device = Device::findById($id);

        return response()->json([
            'success' => true,
            'message' => 'Device status updated successfully',
            'data' => $device
        ]);
    }
}
