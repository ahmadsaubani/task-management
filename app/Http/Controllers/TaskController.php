<?php

namespace App\Http\Controllers;

use App\Helpers\ResponseHelper;
use App\Http\Requests\CreateTaskRequest;
use App\Http\Requests\StoreTaskRequest;
use App\Http\Requests\UpdateTaskRequest;
use App\Services\TaskService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;

class TaskController extends Controller
{
    public function __construct(protected TaskService $service) {}

    public function getAllTaskByUser(Request $request)
    {
        $user = Auth::user();
        try {
            $status = $request->query('status');
            $perPage = $request->query('per_page', 10);
            $result = $this->service->getTasks($user->id, $status, $perPage);

            return ResponseHelper::success('Tasks fetched successfully', $result);
        } catch (\Throwable $e) {
            return ResponseHelper::errorException($e);
        }
    }

    public function getTaskById(int $taskId)
    {
        $user = Auth::user();
        try {
            $result = $this->service->getTaskById($user->id, $taskId);
            return ResponseHelper::success('Task fetched successfully', $result);
        } catch (\Throwable $e) {
            return ResponseHelper::errorException($e);
        }
    }

    public function createTask(CreateTaskRequest $request)
    {

        $user = Auth::user();
        DB::beginTransaction();
        try {
            $result = $this->service->createTask(
                $user->id,
                $request->title,
                $request->description,
                $request->status,
                $request->due_date,
            );

            DB::commit();

            return ResponseHelper::success('Task created successfully', $result, Response::HTTP_CREATED);
        } catch (\Throwable $e) {
            DB::rollBack();
            return ResponseHelper::errorException($e);
        }
    }

    

    public function updateTaskById(UpdateTaskRequest $request, int $id)
    {
        $user = Auth::user();
        DB::beginTransaction();
        try {
            $result = $this->service->updateTask(
                $user->id,
                $id,
                $request->title,
                $request->description,
                $request->status,
                $request->due_date,
            );

            DB::commit();

            return ResponseHelper::success('Task updated successfully', $result);
        } catch (\Throwable $e) {
            DB::rollBack();

            return ResponseHelper::errorException($e);
        }
    }

    public function deleteTaskById(int $id)
    {
        DB::beginTransaction();
        $user = Auth::user();
        try {
            $result = $this->service->deleteTask($user->id, $id);

            if (!$result) {
                throw new \Exception('Delete task failed.', 500);
            }

            DB::commit();

            return ResponseHelper::success('Task deleted successfully',[]);
        } catch (\Throwable $e) {
            DB::rollBack();
            return ResponseHelper::errorException($e);
        }
    }
}